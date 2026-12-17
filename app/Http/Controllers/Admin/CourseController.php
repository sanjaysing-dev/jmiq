<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\AssignmentDataTable;
use App\DataTables\CourseDataTable;
use App\DataTables\StudentDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseRequest;
use App\Models\Addtabdata;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\Resource;
use App\Models\UpcomingupdateModel;
use App\Repositories\CategoryRepository;
use App\Repositories\CourseRepository;
use App\Repositories\LanguageRepository;
use App\Repositories\LevelRepository;
use App\Repositories\LiveClassRepository;
use App\Repositories\OrganizationRepository;
use App\Repositories\SubjectRepository;
use App\Repositories\TagRepository;
use App\Repositories\UserRepository;
use App\Services\RazorpayService;
use App\Traits\ImageTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    protected $organization;

    protected $course;

    protected $liveClass;

    protected $category;

    protected $user;

    use ImageTrait;

    public function __construct(OrganizationRepository $organization, CourseRepository $course, CategoryRepository $category, UserRepository $user, LiveClassRepository $liveclass, RazorpayService $razorpay)
    {
        $this->organization = $organization;
        $this->user         = $user;
        $this->category     = $category;
        $this->course       = $course;
        $this->liveClass    = $liveclass;
        $this->razorpay     = $razorpay;
    }

    public function index(CourseDataTable $dataTable, Request $request, $org_id = null)
    {
        try {

            $organization = $this->organization->find($org_id ?? $request->organization_id);

            $instructor = $request->organization_id ? $this->user->findUsers([
                'organization_id' => $request->organization_id,
            ]) : [];

            $categories = $request->category_ids ? $this->category->activeCategories([
                'ids'  => $request->category_ids,
                'type' => 'course',
            ]) : [];

            $data = [
                'organization'    => $organization,
                'instructors'     => $instructor,
                'categories'      => $categories,
                'status'          => $request->status,
                'organization_id' => $request->organization_id,
                'instructor_ids'  => $request->instructor_ids,
            ];

            $filtered_data = [
                'instructor_ids' => $request->instructor_ids,
                'category_ids'   => $request->category_ids,
                'org_id'         => $org_id ?? $request->organization_id,
                'status'         => $request->status,
            ];

            return $dataTable->with($filtered_data)->render('backend.admin.course.index', $data);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Toastr::error($e->getMessage());

            return back()->withInput();
        }
    }

    public function create(LanguageRepository $languageRepository, LevelRepository $levelRepository, TagRepository $tagRepository, SubjectRepository $subjectRepository): \Illuminate\Contracts\View\View  | \Illuminate\Contracts\View\Factory  | \Illuminate\Http\RedirectResponse  | \Illuminate\Contracts\Foundation\Application
    {
        try {
            $data = [
                'languages'    => $languageRepository->activeLanguage(),
                'levels'       => $levelRepository->activeLevels(),
                'tags'         => $tagRepository->activeTags(),
                'category'     => $this->category->find(old('category_id')),
                'subject'      => $subjectRepository->find(old('subject_id')),
                'organization' => $this->organization->find(old('organization_id')),
                'instructors'  => old('organization_id') ? $this->user->findUsers([
                    'organization_id' => old('organization_id'),
                ]) : [],
            ];

            return view('backend.admin.course.create', $data);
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

    public function store(CourseRequest $request): \Illuminate\Http\RedirectResponse
    {
        if (config('app.demo_mode')) {
            Toastr::info(__('this_function_is_disabled_in_demo_server'));

            return back();
        }
        try {
            $input = $request->all();

            // Video file handling
            if ($request->hasFile('video_file')) {
                $video     = $request->file('video_file');
                $videoName = time() . '_' . Str::slug(pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $video->getClientOriginalExtension();

                $targetPath = public_path('uploads/videos');

                if (! file_exists($targetPath)) {
                    mkdir($targetPath, 0775, true);
                }

                if ($video->move($targetPath, $videoName)) {
                    $input['video_link'] = 'public/uploads/videos/' . $videoName;
                } else {
                    \Log::error('Failed to move uploaded video file to: ' . $targetPath);
                }
            }

            // Image icon handling
            if ($request->hasFile('image_icon')) {
                $icon     = $request->file('image_icon');
                $iconName = time() . '_' . Str::slug(pathinfo($icon->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $icon->getClientOriginalExtension();

                // Get full path
                $destinationPath = public_path('uploads/icons');
                if (! File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                // Move the file
                $icon->move($destinationPath, $iconName);

                // Save path to database
                $input['video_icon'] = 'public/uploads/icons/' . $iconName;
            }

            $course = $this->course->store($input);
            Toastr::success(__('create_successful'));

            return redirect()->route('courses.index');
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Toastr::error($e->getMessage());

            return back()->withInput();
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id, LanguageRepository $languageRepository, LevelRepository $levelRepository, TagRepository $tagRepository, SubjectRepository $subjectRepository, AssignmentDataTable $dataTable, Request $request)
    {
        try {

            $course                  = $this->course->find($id);
            $course->breadcumb_image = is_string($course->breadcumb_image) ? json_decode($course->breadcumb_image, true) : $course->breadcumb_image;
            $course->content_image   = is_string($course->content_image) ? json_decode($course->content_image, true) : $course->content_image;

            $data = [
                'sections'       => $course->sections,
                'lessons'        => $course->lessons,
                'resources'      => Resource::where('course_id', $course->id)->get(),
                'faqs'           => $course->faqs,
                'languages'      => $languageRepository->activeLanguage(),
                'levels'         => $levelRepository->activeLevels(),
                'tags'           => $tagRepository->activeTags(),
                'category'       => $this->category->find(old('category_id', $course->category_id)),
                'subject'        => old('subject_id', $course->subject_id) ? $subjectRepository->find(old('subject_id', $course->subject_id)) : $subjectRepository->find(old('subject_id')),
                'organization'   => $this->organization->find(old('organization_id', $course->organization_id)),
                'course'         => $course,
                'liveClass'      => LiveClass::where('course_id', $id)->first(),
                'request_tab'    => $request['tab'] ? $request['tab'] : 'basic',
                'instructors'    => old('organization_id', $course->organization_id) ? $this->user->findUsers([
                    'organization_id' => old('organization_id', $course->organization_id),
                ]) : [],
                'upcomingupdate' => UpcomingupdateModel::where('course_id', $course->id)->paginate(8),
                'tabdata'        => Addtabdata::where('course_id', $course->id)->paginate(8),
            ];

            return $dataTable->with('course_id', $id)->render('backend.admin.course.edit', $data);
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

    public function update(CourseRequest $request, $id): \Illuminate\Http\RedirectResponse
    {
        if (config('app.demo_mode')) {
            Toastr::info(__('this_function_is_disabled_in_demo_server'));

            return back();
        }
        try {

            $course = Course::findOrFail($id);

            $input = $request->all();

            // Video upload vs link
            if ($request->hasFile('video_file')) {
                // Delete old file if exists
                if (! empty($course->video_link) && file_exists(public_path($course->video_link))) {
                    @unlink(public_path($course->video_link));
                }
                $video     = $request->file('video_file');
                $videoName = time() . '_' . Str::slug(pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $video->getClientOriginalExtension();
                $video->move(public_path('uploads/videos'), $videoName);
                $input['video_link'] = 'public/uploads/videos/' . $videoName;
            } else {
                $input['video_link'] = $course->video_link;
            }

            // Image icon upload
            if ($request->hasFile('image_icon')) {
                if (! empty($course->video_icon) && file_exists(public_path($course->video_icon))) {
                    @unlink(public_path($course->video_icon));
                }
                $icon     = $request->file('image_icon');
                $iconName = time() . '_' . Str::slug(pathinfo($icon->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $icon->getClientOriginalExtension();
                $icon->move(public_path('uploads/icons'), $iconName);
                $input['video_icon'] = 'public/uploads/icons/' . $iconName;
            } else {
                $input['video_icon'] = $course->video_icon;
            }

            $this->course->update($input, $id);

            if ($request->course_type == 'live_class') {
                $liveClass = LiveClass::where('course_id', $id)->first();
                if ($liveClass) {
                    $this->liveClass->update($request->all(), $id);
                } else {
                    $this->liveClass->store($request->all(), $id);
                }
            }

            Toastr::success(__('update_successful'));

            return redirect()->route('courses.index');
        } catch (\Throwable $e) {
            dd($e);
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Toastr::error($e->getMessage());

            return back()->withInput();
        }
    }

    public function destroy($id): JsonResponse
    {
        if (config('app.demo_mode')) {
            $data = [
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ];

            return response()->json($data);
        }
        try {
            $this->course->destroy($id);
            Toastr::success(__('delete_successful'));
            $data = [
                'status'  => 'success',
                'message' => __('delete_successful'),
                'title'   => __('success'),
            ];

            return response()->json($data);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            $data = [
                'status'  => 'danger',
                'message' => $e->getMessage(),
                'title'   => __('error'),
            ];

            return response()->json($data);
        }
    }

    public function statusChange(Request $request): JsonResponse
    {

        if (config('app.demo_mode')) {
            $data = [
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ];

            return response()->json($data);
        }
        try {
            $course                 = $this->course->find($request->id);
            $request['category_id'] = $course->category_id;
            $request['title']       = $course->title;
            $this->course->update($request->all(), $request->id);
            $data = [
                'status'  => 'success',
                'message' => __('update_successful'),
                'title'   => 'success',
            ];

            return response()->json($data);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            $data = [
                'status'  => 'danger',
                'message' => $e->getMessage(),
                'title'   => 'error',
            ];

            return response()->json($data);
        }
    }

    public function published(Request $request): JsonResponse
    {
        if (config('app.demo_mode')) {
            $data = [
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ];

            return response()->json($data);
        }
        try {

            $this->course->published($request->id);

            $data = [
                'status'  => 'success',
                'message' => __('update_successful'),
                'title'   => 'success',
            ];

            return response()->json($data);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            $data = [
                'status'  => 'danger',
                'message' => $e->getMessage(),
                'title'   => 'error',
            ];

            return response()->json($data);
        }
    }

    public function students($id, StudentDataTable $dataTable)
    {
        try {
            $data = [
                'id' => $id,
            ];

            return $dataTable->with($data)->render('backend.admin.student.index', $data);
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

    public function upcomingstore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => ['required', 'string', 'max:255'],
            'course_id'   => ['required', 'max:255', 'exists:courses,id'],
            'description' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'upcomingl')
                ->withInput()
                ->with('tab', 'courselecture');
        }

        try {

            $request['image'] = $this->getImageWithRecommendedSize($request['image_media_id'], '402', '248', true);

            UpcomingupdateModel::updateOrCreate(
                [
                    'course_id' => $request->course_id,
                    'title'     => $request['title'],
                ],
                [
                    'description'    => $request['description'],
                    'image'          => $request['image'],
                    'image_media_id' => $request['image_media_id'],
                ]
            );

            Toastr::success(__('create_successful'));
            return redirect()->route('courses.edit', [$request->course_id, 'tab' => 'courselecture'])
                ->with('success', __('create_successful'));

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function upcomingedit($id)
    {
        try {
            $data = UpcomingupdateModel::find($id);

            return view('backend.admin.course.upcoming-updates.edit', ['data' => $data, 'course' => $data]);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function upcomingeupdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title'       => ['required', 'string', 'max:255'],
            'course_id'   => ['required', 'exists:courses,id'],
            'description' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'upcomingl')
                ->withInput();
        }

        $upcomingUpdate   = UpcomingupdateModel::findOrFail($id);
        $request['image'] = $this->getImageWithRecommendedSize($request['image_media_id'], '402', '248', true);
        $upcomingUpdate->update([
            'title'          => $request->title,
            'course_id'      => $request->course_id,
            'description'    => $request->description,
            'image'          => $request['image'],
            'image_media_id' => $request['image_media_id'],
        ]);

        Toastr::success(__('update_successful'));
        return redirect()->route('courses.edit', [$request->course_id, 'tab' => 'courselecture'])
            ->with('success', __('update_successful'));
    }

    public function upcomingdelete($id)
    {
        $upcomingUpdate = UpcomingupdateModel::findOrFail($id);
        $upcomingUpdate->delete();

        Toastr::success(__('delete_successful'));
        $data = [
            'status'  => 'success',
            'message' => __('delete_successful'),
            'title'   => __('success'),
        ];
        return response()->json($data);
    }

    public function tabdatastore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tab_name'    => ['required', 'string', 'max:255'],
            'title'       => ['required', 'string', 'max:255'],
            'course_id'   => ['required', 'max:255', 'exists:courses,id'],
            'description' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'tabl')
                ->withInput()
                ->with('tab', 'tabdata');
        }

        try {

            Addtabdata::updateOrCreate(
                [
                    'course_id' => $request->course_id,
                    'tab_name'  => $request['tab_name'],
                ],
                [
                    'description' => $request['description'],
                    'title'       => $request['title'],
                ]
            );

            Toastr::success(__('create_successful'));
            return redirect()->route('courses.edit', [$request->course_id, 'tab' => 'tabdata'])
                ->with('success', __('create_successful'));

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function tabdataedit($id)
    {
        try {
            $data = Addtabdata::find($id);

            return view('backend.admin.course.upcoming-updates.tabdataedit', ['data' => $data]);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function tabdataupdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'tab_name'    => ['required', 'string', 'max:255'],
            'title'       => ['required', 'string', 'max:255'],
            'course_id'   => ['required', 'exists:courses,id'],
            'description' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'tabl')
                ->withInput();
        }

        $upcomingUpdate = Addtabdata::findOrFail($id);

        $upcomingUpdate->update([
            'tab_name'    => $request['tab_name'],
            'title'       => $request->title,
            'course_id'   => $request->course_id,
            'description' => $request->description,
        ]);

        Toastr::success(__('update_successful'));
        return redirect()->route('courses.edit', [$request->course_id, 'tab' => 'tabdata'])
            ->with('success', __('update_successful'));
    }

    public function tabdatadelete($id)
    {
        $upcomingUpdate = Addtabdata::findOrFail($id);
        $upcomingUpdate->delete();

        Toastr::success(__('delete_successful'));
        $data = [
            'status'  => 'success',
            'message' => __('delete_successful'),
            'title'   => __('success'),
        ];
        return response()->json($data);
    }

}
