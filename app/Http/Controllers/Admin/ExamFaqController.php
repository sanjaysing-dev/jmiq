<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamFaq;
use App\Models\UpcomingExam;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExamFaqController extends Controller
{
    // Display a listing of the FAQs
    public function index()
    {
        $faqs = ExamFaq::with('exam')->latest()->paginate(10);
        return view('examfaqs.index', compact('faqs'));
    }

    // Show the form for creating a new FAQ
    public function create()
    {
        $exams = UpcomingExam::pluck('title', 'id');
        return view('examfaqs.create', compact('exams'));
    }

    // Store a newly created FAQ
    public function store(Request $request)
    {
         $request->validate([
            'question' => ['required', Rule::unique('eaxm_faq')->where(function ($query) use ($request) {
                $query->where('exam_id', $request->exam_id);
            })->ignore('id')],
            'answer'   => 'required',
        ]);

        try {
            ExamFaq::create($request->all());
            Toastr::success(__('create_successful'));
            session()->flash('faq', 1);

            return response()->json([
                'success' => __('create_successful'),
                'route'   => route('upcoming-exams.edit', [$request->exam_id, 'tab' => 'faq']),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            return response()->json(['error' => $e->getMessage()]);
        }

    }

    // Display the specified FAQ
    public function show(ExamFaq $examfaq)
    {
        return view('examfaqs.show', compact('examfaq'));
    }

    // Show the form for editing the specified FAQ
    public function edit($id): \Illuminate\Http\JsonResponse
    {
        try {
            $faq  = ExamFaq::find($id);
            $data = [
                'html' => view('backend.admin.upcoming-exam.faq.edit', compact('faq'))->render(),
            ];

            return response()->json($data);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            return response()->json(['error' => $e->getMessage()]);
        }

    }

    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'question' => ['required', Rule::unique('eaxm_faq')->where(function ($query) use ($request, $id) {
                $query->where('exam_id', $request->exam_id)->where('id', '!=', $id);
            })->ignore('id')],
            'answer'   => 'required',
        ]);
        if (config('app.demo_mode')) {
            $data = [
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ];

            return response()->json($data);
        }

        try {
            $validated = $request->validate([
                'question' => 'required|string',
                'answer'   => 'required|string',
                'exam_id'  => 'required',
            ]);

            $faq = ExamFaq::findOrFail($id);
            $faq->update($validated);
            Toastr::success(__('update_successful'));
            session()->flash('faq', 1);

            return response()->json([
                'success' => __('update_successful'),
                'route'   => route('upcoming-exams.edit', [$request->exam_id, 'tab' => 'faq']),
            ]);
        } catch (\Throwable $e) {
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
            $data = [
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ];

            return response()->json($data);
        }
        try {
            $faq = ExamFaq::find($id);
            if ($faq) {
                $faq->delete();
            }

            Toastr::success(__('delete_successful'));
            $data = [
                'status'  => 'success',
                'message' => __('delete_successful'),
                'title'   => __('success'),
            ];
            session()->flash('faq', 1);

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
}
