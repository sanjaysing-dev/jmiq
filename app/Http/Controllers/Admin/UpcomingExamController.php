<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\UpcomeingExamDataTable;
use App\Http\Controllers\Controller;
use App\Models\UpcomingExam;
use App\Models\ExamFaq;
use App\Repositories\CountryRepository;
use App\Repositories\ExamCategoryRepository;
use App\Repositories\UpcomingExamRepository;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\UpcomingExamRequest;

class UpcomingExamController extends Controller
{

    protected $category;
    protected $country;
    protected $exams;
    public function __construct(ExamCategoryRepository $category, CountryRepository $country, UpcomingExamRepository $exams)
    {

        $this->category = $category;
        $this->country  = $country;
        $this->exams    = $exams;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(UpcomeingExamDataTable $dataTable, Request $request)
    {
        try {

            return $dataTable->render('backend.admin.upcoming-exam.index');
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {
            $data = [

                'category' => $this->category->find(old('exam_category_id')),
                'country'  => $this->country->find(old('country')),
            ];

            return view('backend.admin.upcoming-exam.create', $data);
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UpcomingExamRequest $request): \Illuminate\Http\RedirectResponse
    {
        if (config('app.demo_mode')) {
            Toastr::info(__('this_function_is_disabled_in_demo_server'));

            return back();
        }
        try {
      
            $this->exams->store($request->all());

            Toastr::success(__('create_successful'));

            return redirect()->route('upcoming-exams.index');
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

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\UpcomingExam  $upcomingExam
     * @return \Illuminate\Http\Response
     */
    public function show(UpcomingExam $upcomingExam)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\UpcomingExam  $upcomingExam
     * @return \Illuminate\Http\Response
     */
    public function edit($id,Request $request): \Illuminate\Contracts\View\View  | \Illuminate\Contracts\View\Factory  | \Illuminate\Http\RedirectResponse  | \Illuminate\Contracts\Foundation\Application
    {
        try {
            $examdata = $this->exams->find($id);
            $fadData=   ExamFaq::where('exam_id',$id)->get();
            $data     = [
                'examdata'  => $examdata,
                'category'=>$examdata->category,
                'country'=>$examdata->datacountry,
                'request_tab'  => $request['tab'] ? $request['tab'] : 'basic',
                  'faqs'         =>  $fadData,
            ];
            return view('backend.admin.upcoming-exam.edit', $data);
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


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\UpcomingExam  $upcomingExam
     * @return \Illuminate\Http\Response
     */

     public function update(UpcomingExamRequest $request, $id): \Illuminate\Http\RedirectResponse
    {
        if (config('app.demo_mode')) {
            Toastr::info(__('this_function_is_disabled_in_demo_server'));

            return back();
        }
        try {
            $this->exams->update($request->all(), $id);
            Toastr::success(__('update_successful'));

            return redirect()->route('upcoming-exams.index');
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\UpcomingExam  $upcomingExam
     * @return \Illuminate\Http\Response
     */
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
            $this->exams->destroy($id);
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

    public function examAllData(){
        $exams = UpcomingExam::latest()->paginate(10); // 12 items per page
    return view('frontend.exam.exam', compact('exams'));
    }
}
