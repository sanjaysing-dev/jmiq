<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ActivityLogDataTable;
use App\DataTables\CheckoutDataTable;
use App\DataTables\InstructorDataTable;
use App\DataTables\StudentDataTable;
use App\DataTables\StudentQueryDataTable;
use App\Http\Controllers\Controller;
use App\Models\StudentQuery;
use App\Repositories\CertificateRepository;
use App\Repositories\CityRepository;
use App\Repositories\CountryRepository;
use App\Repositories\CourseRepository;
use App\Repositories\StateRepository;
use App\Repositories\StudentRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matrix\Exception;

class StudentController extends Controller
{
    protected $student;

    public function __construct(StudentRepository $student)
    {
        $this->student = $student;
    }

    public function index(StudentDataTable $dataTable)
    {
        try {
            return $dataTable->render('backend.admin.student.index');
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

    public function create(CountryRepository $countryRepository): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {
        try {
            $data = [
                'countries' => $countryRepository->activeCountries(),
            ];

            return view('backend.admin.student.create', $data);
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

    public function store(Request $request): JsonResponse
    {
        if (config('app.demo_mode')) {
            $data = [
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ];

            return response()->json($data);
        }
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
            'phone'      => 'required|unique:users,phone',
        ]);
        DB::beginTransaction();
        try {
            $this->student->store($request->all());
            DB::commit();
            Toastr::success(__('create_successful'));

            return response()->json([
                'success' => __('create_successful'),
                'route'   => route('students.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function show($id, CourseRepository $repository): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {
        try {
            $user    = $this->student->find($id);
            $courses = $repository->activeCourses([
                'user_id'   => $id,
                'paginate'  => setting('paginate'),
                'my_course' => 1,
            ]);

            $data    = [
                'user'    => $user,
                'courses' => $courses,
            ];

            return view('backend.admin.student.profile', $data);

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

    public function loadCourses(Request $request, CourseRepository $repository): JsonResponse
    {
        try {
            $courses = $repository->activeCourses([
                'user_id'   => $request->id,
                'paginate'  => setting('paginate'),
                'my_course' => 1,
            ]);

            return response()->json([
                'success'       => true,
                'next_page_url' => $courses->nextPageUrl(),
                'courses'       => view('backend.admin.course.component_with_progress', compact('courses'))->render(),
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

    public function certificates($id, CertificateRepository $certificateRepository, CourseRepository $courseRepository): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {

        try {
            $user    = $this->student->find($id);
            $courses = $courseRepository->activeCourses([
                'my_course'   => 1,
                'user_id'     => $user->id,
                'paginate'    => setting('paginate'),
                'course_view' => setting('course_view_percent'),
            ], ['enrolls']);
            $data    = [
                'user'    => $user,
                'courses' => $courses,
            ];

            return view('backend.admin.student.profile', $data);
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

    public function loadCertificates(Request $request, CertificateRepository $certificateRepository, CourseRepository $courseRepository): JsonResponse
    {
        try {
            $courses = $courseRepository->activeCourses([
                'my_course'   => 1,
                'user_id'     => $request->id,
                'paginate'    => setting('paginate'),
                'course_view' => setting('course_view_percent'),
            ], ['enrolls']);

            return response()->json([
                'success'       => true,
                'next_page_url' => $courses->nextPageUrl(),
                'certificates'  => view('backend.admin.certificate.component', compact('courses'))->render(),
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

    public function instructors($id, InstructorDataTable $dataTable)
    {
        try {
            $user = $this->student->find($id);
            $data = [
                'user' => $user,
            ];

            return $dataTable->with([
                'user_id'   => $id,
                'following' => 1,
            ])->render('backend.admin.student.profile', $data);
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

    public function payments($id, CheckoutDataTable $dataTable)
    {
        try {
            $user = $this->student->find($id);

            $data = [
                'user' => $user,
            ];

            return $dataTable->with([
                'user_id' => $id,
                'payment' => 1,
            ])->render('backend.admin.student.profile', $data);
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

    public function logs($id, ActivityLogDataTable $dataTable)
    {
        try {
            $user = $this->student->find($id);

            $data = [
                'user' => $user,
            ];

            return $dataTable->with([
                'user_id' => $id,
            ])->render('backend.admin.student.profile', $data);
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

    public function emailVerification($id){
        $user = $this->student->find($id);
        $data = [
                'user' => $user,
            ];

        return view('backend.admin.student.profile', $data);
    }

    public function verifyUserEmail(Request $request)
    {
        $userId = $request->user_id ;
        $user = $this->student->find($userId);
        $user->email_verified_at = now();
        $user->save();

        Toastr::success(__('Email has been verified successfully'));
        return redirect()->back()->with('success', 'Email has been verified successfully.');

    }

    public function unverifyUserEmail(Request $request)
    {
        $userId = $request->user_id ;
        $user = $this->student->find($userId);
        $user->email_verified_at = null;
        $user->save();

        Toastr::success(__('Email has been unverified successfully'));
        return redirect()->back()->with('success', 'Email has been unverified successfully.');

    }

    public function edit($id, CountryRepository $repository, StateRepository $stateRepository, CityRepository $cityRepository): \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Contracts\Foundation\Application
    {
        try {
            $user = $this->student->find($id);
            $data = [
                'countries' => $repository->activeCountries(),
                'states'    => $stateRepository->stateByCountry($user->country_id),
                'cities'    => $cityRepository->cityByState($user->state_id),
                'user'      => $user,
            ];

            return view('backend.admin.student.edit', $data);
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

    public function update(Request $request, $id): JsonResponse
    {
        if (config('app.demo_mode')) {
            $data = [
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ];

            return response()->json($data);
        }
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email|unique:users,email,'.$id,
            'phone'      => 'required|unique:users,email,'.$id,
        ]);
        DB::beginTransaction();
        try {
            $this->student->update($request->all(), $id);
            DB::commit();
            Toastr::success(__('update_successful'));

            return response()->json([
                'success' => __('update_successful'),
                'route'   => route('students.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function certificateDownload($id, CertificateRepository $certificateRepository)
    {

        try {
            $certificate = $certificateRepository->findCertificate($id);
            if ($certificate) {
                $pdf      = Pdf::loadView('backend.admin.certificate.download_certificate', compact('certificate'));

                $pdf_name = $certificate->title.'.pdf';

                return $pdf->download($pdf_name);
            } else {
                Toastr::warning(__('certificate_not_found'));

                return redirect()->back();
            }

        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Toastr::warning($e->getMessage());

            return redirect()->back();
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
            $this->student->destroy($id);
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

    public function studentQuery(StudentQueryDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.student-dashboard.student_query');
    }
    
    public function destroyQuery($id)
    {
        $query = studentQuery::findOrFail($id);
        $query->delete();

        return response()->json([
                'success' => __('Query deleted successfully'),
                'route'   => route('student.query'),
        ]);
    }
}
