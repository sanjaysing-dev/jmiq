<?php
namespace App\Http\Controllers\Admin;

use App\Models\Subject;
use App\DataTables\LectureDataTable;
use App\Models\TutionClass;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LectureRequest;
use App\Http\Requests\Admin\ClassRequest;
use App\Repositories\CourseRepository;
use App\Repositories\LanguageRepository;
use App\Repositories\LectureRepository;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LectureController extends Controller
{
    protected $category;
    protected $cource;

    public function __construct(LectureRepository $category, CourseRepository $cource)
    {
        $this->category = $category;
        $this->cource   = $cource;
    }

    public function index(LectureDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.lecture.index');
    }

 
    public function create()
    {
        $subjects = Subject::where('status', 1)->get(); // only active subjects
        $data = [
            'cources' => $this->cource->all(),
            'subjects' => $subjects,
        ];

        return view('backend.admin.lecture.create', $data);
    }

    public function store(ClassRequest $request)
    {
        if (config('app.demo_mode')) {
            return redirect()->back()->withErrors([
                'demo' => __('this_function_is_disabled_in_demo_server'),
            ]);
        }

        if (!$request->hasFile('topic_image')) {
            dd('No image file received');
        }

        try {
            DB::beginTransaction();

            $uploadPath = public_path('admin/tution-classes');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $fileName = null;

            if ($request->hasFile('topic_image')) {
                $file = $request->file('topic_image');
                $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $fileName);
                $fileName = 'admin/tution-classes/' . $fileName;
            }

            $roomId = Str::uuid(); 

            $tutionClass = TutionClass::create([
                'class_id'          => $request->class_id,
                'subject_id'        => $request->subject_id,
                'topic_title'       => $request->topic_title,
                'topic_description' => $request->topic_description,
                'topic_tags'        => json_encode($request->topic_tags),
                'topic_image'       => $fileName,
                'topic_duration'    => $request->topic_duration,
                'price_inr'         => $request->price_inr,
                'price_usd'         => $request->price_usd,
                'room_id'           => $roomId,
                'booking_slots'     => json_encode($request->booking_slots),
            ]);

            DB::commit();

            Toastr::success(__('Class created successfully.'));
            return response()->json([
                'success' => __('Class created successfully'),
                'route'   => route('lecture.index'),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );

            Toastr::error($e->getMessage());
            return back()->withInput();
        }
    }

    public function edit($id, LanguageRepository $language, Request $request)
    {
        try {
            $tutionClass = TutionClass::findOrFail($id);

            $lang = $request->lang ?? app()->getLocale();

            $data = [
                'languages'   => $language->all(),
                'tutionClass' => $tutionClass,
                'subjects'    => Subject::where('status', 1)->get(), 
            ];

            return view('backend.admin.lecture.edit', $data);

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );

            Toastr::error($e->getMessage());
            return back();
        }
    }


    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ]);
        }

        // Validate request
        $request->validate([
            'class_id'          => 'required|integer',
            'subject_id'        => 'required|integer',
            'topic_title'       => 'required|string|max:255',
            'topic_description' => 'required|string',
            'topic_tags'        => 'required|array|min:1',
            'topic_duration'    => 'required|numeric|min:0',
            'price_inr'         => 'required|numeric|min:0',
            'price_usd'         => 'required|numeric|min:0',

            'booking_slots'         => 'required|array|min:1',
            'booking_slots.*.from'  => 'required|date_format:H:i',
            'booking_slots.*.to'    => 'required|date_format:H:i',

            'topic_image'       => 'nullable|bail|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        foreach ($request->booking_slots as $index => $slot) {
            if (isset($slot['from'], $slot['to'])) {
                $from = strtotime($slot['from']);
                $to = strtotime($slot['to']);

                if ($to <= $from) {
                    return response()->json([
                        'status' => 'error',
                        'errors' => [
                            "booking_slots.$index.to" => "Slot " . ($index + 1) . " end time must be after start time."
                        ]
                    ], 422);
                }

                if (($to - $from) < 1800) {
                    return response()->json([
                        'status' => 'error',
                        'errors' => [
                            "booking_slots.$index.to" => "Slot " . ($index + 1) . " must be at least 30 minutes long."
                        ]
                    ], 422);
                }
            }
        }


        DB::beginTransaction();
        try {
            $tutionClass = TutionClass::findOrFail($id);

            $uploadPath = public_path('admin/tution-classes');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $fileName = $tutionClass->topic_image; 

            if ($request->hasFile('topic_image')) {
                $file = $request->file('topic_image');
                $newFileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $newFileName);

                $newPath = 'admin/tution-classes/' . $newFileName;

                if (!empty($tutionClass->topic_image) && file_exists(public_path($tutionClass->topic_image))) {
                    @unlink(public_path($tutionClass->topic_image));
                }

                $fileName = $newPath;
            }

            $tutionClass->update([
                'class_id'          => $request->class_id,
                'subject_id'        => $request->subject_id,
                'topic_title'       => $request->topic_title,
                'topic_description' => $request->topic_description,
                'topic_tags'        => json_encode($request->topic_tags),
                'topic_image'       => $fileName,
                'topic_duration'    => $request->topic_duration,
                'price_inr'         => $request->price_inr,
                'price_usd'         => $request->price_usd,
                'booking_slots'     => json_encode($request->booking_slots),
            ]);

            DB::commit();
            Toastr::success(__('update_successful'));

            return response()->json([
                'success' => __('update_successful'),
                'route'   => route('lecture.index'),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );

            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ]);
        }

        try {
            $tutionClass = TutionClass::findOrFail($id);
            $tutionClass->delete();

            Toastr::success(__('delete_successful'));

            return response()->json([
                'status'  => 'success',
                'message' => __('delete_successful'),
                'title'   => __('success'),
            ]);

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );

            return response()->json([
                'status'  => 'danger',
                'message' => $e->getMessage(),
                'title'   => __('error'),
            ]);
        }
    }

}
