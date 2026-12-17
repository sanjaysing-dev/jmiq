<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Repositories\CartRepository;
use App\Repositories\CourseRepository;
use App\Traits\GetUserBrowser;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Repositories\PageRepository;
use App\Repositories\UserRepository;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Models\Assignment;
use App\Models\Book;
use App\Models\CareerLanguageTraining;
use App\Models\City;
use App\Models\Classroom;
use App\Models\ClassSubject;
use App\Models\CollegeStudentForm;
use App\Models\CompanyQuiz;
use App\Models\CompanyQuizAnswer;
use App\Models\CompanyQuizUserSection;
use App\Models\CompanySectionQuiz;
use App\Models\Country;
use App\Models\CustomNotification;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\JobseekerProfile;
use App\Models\Lecture;
use App\Models\LectureSubscription;
use App\Models\Meeting;
use App\Models\NotificationBadge;
use App\Models\NotificationStatus;
use App\Models\ProfileMeta;
use App\Models\QuestionAnswer;
use App\Models\QuizAnswer;
use App\Models\Resource;
use App\Models\SchoolStudentForm;
use App\Models\SkillDevelopmentCourse;
use App\Models\State;
use App\Models\SubmitedAssignment;
use App\Models\Test;
use App\Models\Testattempts;
use App\Models\TestSection;
use App\Models\TestUserSection;
use App\Models\Topic;
use App\Models\UserAnswer;
use App\Models\UserQuizAttempts;
use App\Models\Wishlist;
use App\Models\ClassSubscription;
use App\Models\TutionClass;
use App\Models\StudentNotification;
use App\Repositories\AssignmentRepository;
use App\Repositories\CertificateRepository;
use App\Repositories\CustomNotificationRepository;
use App\Repositories\LiveClassRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\OfflineMethodRepository;
use App\Repositories\QuizRepository;
use App\Repositories\SettingRepository;
use App\Repositories\SubmitedAssignmentRepository;
use App\Repositories\WalletRepository;
use App\Traits\PaymentTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Models\Resume;
use Illuminate\Support\Facades\Log;
use App\Models\SkillCategory;
use App\Models\JobseekerNotification;
use Vimeo\Vimeo;

class AuthenticatedSessionController extends Controller
{
    use GetUserBrowser;

    protected $courseRepository;

    protected $cartRepository;

    public function __construct(CourseRepository $courseRepository, CartRepository $cartRepository, BookRepository $book, UserRepository $user, CategoryRepository $categoryRepository)
    {
        $this->courseRepository = $courseRepository;
        $this->cartRepository   = $cartRepository;
         $this->book         = $book;
        $this->user         = $user;
        $this->catRepositry = $categoryRepository;
          $this->course       = $courseRepository;
    }

    public function create(PageRepository $pageRepository): View
    {      
         $privacy = $pageRepository->get(setting('privacy_agreement'));
        $terms   = $pageRepository->get(setting('terms_agreement'));
        $data    = [
            'privacy_url'     => $privacy ? url('page/'.$privacy->link) : '#',
            'terms_condition' => $terms ? url('page/'.$terms->link) : '#',
        ];
        return view('frontend.auth.sign_in', $data);
    }
    
     public function admin_create(): View
    {      
        return view('frontend.auth.admin_sign_in');
    }
    
    public function admin_store(LoginRequest $request)
    {   
        if ($this->activityLog($request)) { 
            $is_array_returned = $request->authenticate();
            $request->session()->regenerate();
            if (Auth::user()->role_id == 1 || Auth::user()->role_id == 4) {
                $url = RouteServiceProvider::ADMIN;
                return redirect()->route('admin.dashboard');
            } else {
                Auth::logout();
            return redirect()->route('admin-login');

            }
        }
        return response()->json([
        'success'   => true,
        'is_reload' => 1,
        'route'     => url()->previous(),
        ]);
        
    }

    // public function store(LoginRequest $request)
    // { 
    //     $post =  $request->all();
    //     $is_sharable = ($post['resume_shareable']) ?? '';

    //  if ($this->activityLog($request)) {
    //     $url = RouteServiceProvider::STUDENT;
            
    //     $is_array_returned = $request->authenticate();
    //     $request->session()->regenerate();
     
    //     if (Auth::user()->role_id == 2) {
    //         // URL for Instructors
    //         $url = RouteServiceProvider::INSTRUCTOR;
    //     } elseif (Auth::user()->role_id == 3) {
    //         // Perform action for role 3
    //         if (session()->has('carts')) {
    //             $this->storeToServer();
    //         }
    //     } elseif (Auth::user()->role_id == 5) {
    //         // URL for Organizations
    //         $url = RouteServiceProvider::ORGANIZATION;
    //     } elseif (Auth::user()->role_id == 7) {
    //         // URL for Company
    //         $url = RouteServiceProvider::COMPANY;
    //     } else {
            
    //         Auth::logout();
    //        return redirect()->route('login');
    //     } 

    //     if(Auth::user()->user_first_time == 0)
    //     {
    //         return redirect()->route('first-time-registration');
    //     }
        
    
    //    if($is_sharable){
    //         return back();
    //    }else{
    //        try {
    //             $purchased_course = $this->course->activeCourses([
    //                 'my_course' => 1,
    //                 'user_id'   => Auth::user()->id,
    //                 'paginate'  => 6,
    //             ]);
    //             $courceId = $this->course->activeCoursesIDs([
    //                 'my_course' => 1,
    //                 'user_id'   => Auth::user()->id,
    //             ]);

    //             $notpuchaseCourse = $this->course->notbuyCource([
    //                 $courceId,

    //             ]);
    //             $categories = $this->catRepositry->activeCategories([
    //                 'parent_id'  => 1,
    //                 'take'       => 10,
    //                 'type'       => 'course',
    //                 'top_course' => '1',
    //             ], ['language']);

    //             $ids      = collect($courceId)->flatten()->toArray();
    //             $Lectures = Lecture::with('course')
    //                 ->whereIn('course_id', $ids)
    //                 ->paginate(10);
    //             $testdata = Test::with('cdata')
    //                  ->withSum('sections', 'duration')
    //                 ->whereIn('course_id', $ids)->where('audience', Auth::user()->education)
    //                 ->paginate(10);

    //                 $now = Carbon::now();
    //                 $userId = Auth::id();
    //                 $userEducation = Auth::user()->education;

    //                 $studentTestdata = Test::with(['cdata'])
    //                             ->withSum('sections', 'duration')
    //                             ->whereIn('course_id', $ids)
    //                             // ->where('audience', $userEducation)
    //                             ->where(function ($query) use ($now) {
    //                                 $query->whereNull('starts_at')
    //                                     ->orWhere('starts_at', '<=', $now);
    //                             })
    //                             ->where(function ($query) use ($now) {
    //                                 $query->whereNull('ends_at')
    //                                     ->orWhere('ends_at', '>=', $now);
    //                             })
    //                             ->whereDoesntHave('attempts', function ($q) use ($userId) {
    //                                 $q->where('user_id', $userId)
    //                                 ->where('submitted', true);
    //                             })
    //                             ->paginate(10);

    //             $latest_mixed = collect(); 
 
    //             foreach ($purchased_course as $course) {

    //                 // Sections
    //                 if (! empty($course->sections)) {
    //                     foreach ($course->sections as $section) {
    //                         $latest_mixed->push([
    //                             'type'       => 'section',
    //                             'id'         => $section->id,
    //                             'title'      => $section->title,
    //                             'created_at' => $section->created_at,
    //                         ]);

    //                     }
    //                 }

    //                 // Upcoming updates
    //                 if (! empty($course->upcomingUpdates)) {
    //                     foreach ($course->upcomingUpdates as $update) {
    //                         $latest_mixed->push([
    //                             'type'       => 'update',
    //                             'id'         => $update->id,
    //                             'title'      => $update->title,
    //                             'created_at' => $update->created_at,
    //                         ]);
    //                     }
    //                 }

    //                 // Pre-recorded lectures
    //                 if (! empty($course->preRecordedLectures)) {
    //                     foreach ($course->preRecordedLectures as $lecture) {
    //                         $latest_mixed->push([
    //                             'type'       => 'pre_recorded',
    //                             'id'         => $lecture->id,
    //                             'title'      => $lecture->title,
    //                             'created_at' => $lecture->created_at,
    //                         ]);
    //                     }
    //                 }
                   
    //                 if (! empty($course->lectures)) {
    //                     foreach ($course->lectures as $live) {
    //                         $latest_mixed->push([
    //                             'type'         => 'live_lecture',
    //                             'id'           => $live->id,
    //                             'title'        => $live->title,
    //                             'created_at'   => $live->created_at,
    //                             'meeting_link' => $live->meeting_link,
    //                         ]);
    //                     }
    //                 }

    //                 if (! empty($course->tests)) {
    //                     foreach ($course->tests as $test) {

    //                         $latest_mixed->push([
    //                             'type'       => 'test',
    //                             'id'         => $test->id,
    //                             'title'      => $test->title,
    //                             'section_id' => optional($test->sections->first())->id,
    //                             'created_at' => $test->created_at,
    //                         ]);
    //                     }
    //                 }

    //             }

    //             $latest_mixed    = $latest_mixed->sortByDesc('created_at')->take(5);
    //             $jobpostData     = JobPost::where('status', true)->where('application_deadline', '>=', Carbon::now())->latest()->paginate(3);
    //             $appliedJobdata  = JobApplication::with('job')->where('user_id', auth()->id())->latest()->paginate(3);
    //             $totalInterviews = JobApplication::where('user_id', auth()->id())->whereHas('interview')->count();
            
    //             if(checkModuleSubscriptionstatus('Career 360 Full Package')) {
    //                 $skillsdevelop      = SkillDevelopmentCourse::latest()->paginate(5);
    //                 $carLanTranning     = CareerLanguageTraining::latest()->paginate(5);
    //                 $carLanTranningData = CareerLanguageTraining::latest()->paginate(5);
    //                 $subscrption=true;
    //                 $categoryindata = SkillCategory::where('title', 'Industry & Technology Lectures')->first();
    //                 if(isset($categoryindata->id)){
    //                  $skillswithcategory = SkillDevelopmentCourse::whereJsonContains('category', (string) $categoryindata->id)->paginate(5);
    //                 }else{
    //                  $skillswithcategory      = collect();   
    //                 }
               
    //             } else {
    //                 $skillsdevelop      = collect();
    //                 $carLanTranning     = collect();
    //                 $carLanTranningData = collect();
    //                  $subscrption=false;
    //                  $skillswithcategory = collect();
    //                   $categoryindata=collect();
    //             }
             
    //             $reumeCount = Resume::where(['status' => 'active'])->get();
    //              $reumedata = Resume::where('status', 'active')
    //                ->orderBy('id', 'desc')
    //                ->limit(10)
    //                ->get();


    //         $userId = auth()->id();

    //         // session-stored timestamp of last dashboard visit (nullable)
    //         $lastChecked = session('notifications_last_checked_at');

    //         // If we have a last-checked timestamp, mark notifications that were visible
    //         // on the previous visit as read (created_at <= lastChecked)
    //         if ($lastChecked) {
    //             JobseekerNotification::where('user_id', $userId)
    //                 ->where('is_deleted', 'no')
    //                 ->where('status', 'unread')
    //                 ->where('created_at', '<=', Carbon::parse($lastChecked))
    //                 ->update(['status' => 'read']);
    //         }

    //         // Now fetch the latest notifications to display (after marking)
    //         $notifications = JobseekerNotification::where('user_id', $userId)
    //             ->where('is_deleted', 'no')
    //             ->orderBy('created_at', 'desc')
    //             ->limit(10)
    //             ->get();

    //         // Update the session timestamp to now — this represents "what the user has seen"
    //         session()->put('notifications_last_checked_at', Carbon::now()->toDateTimeString());

    //         $profile_image = (! empty(Auth::user()->images['original_image'])
    //             ? asset('public/' . ltrim(Auth::user()->images['original_image'], '/'))
    //             : asset('public/images/default/user.jpg')
    //     );


    // $applicationsInterview = JobApplication::with('job') 
    // ->join('interviews as i', 'i.application_id', '=', 'job_applications.id')
    // ->crossJoin(DB::raw('(SELECT 1 AS n UNION SELECT 2) AS n'))
    // ->where('i.user_id', auth()->id())
    // ->where(function ($query) {
    //     $query
    //         ->where(function ($q1) {
    //             $q1->where('n.n', 1)
    //                 ->whereNotNull('i.scheduled_time')
    //                 ->where('i.scheduled_time', '>=', now());
    //         })
    //         ->orWhere(function ($q2) {
    //             $q2->where('n.n', 2)
    //                 ->whereNotNull('i.telephonic_interview')
    //                 ->where('i.telephonic_interview', '>=', now());
    //         });
    // })
    // ->select([
    //     'job_applications.*',
    //     'i.id as interview_id',
    //     DB::raw("
    //         CASE 
    //             WHEN n.n = 1 THEN 'video interview'
    //             WHEN n.n = 2 THEN 'telephonic_interview'
    //         END AS interview_type
    //     "),
    //     DB::raw("
    //         CASE 
    //             WHEN n.n = 1 THEN i.scheduled_time
    //             WHEN n.n = 2 THEN i.telephonic_interview
    //         END AS interview_time
    //     ")
    // ])
    // ->orderBy('interview_time', 'asc')
    // ->paginate(10);


    //             $currentUser = auth()->user();
    //             $userSubscriptions = ClassSubscription::where('user_id', $currentUser->id)->pluck('tution_class_id')->toArray();
    //             $tutionClass = TutionClass::with('subject')
    //                 ->whereIn('id', $userSubscriptions)
    //                 ->get();

    //             $subscriptions = ClassSubscription::with(['tutionClass.subject'])
    //                             ->where('user_id', $currentUser->id)
    //                             ->get();
                
                
    //             $student_notifications = StudentNotification::where('user_id', $currentUser->id)
    //                                     ->where('is_deleted', 'no')
    //                                     ->orderBy('created_at', 'desc')
    //                                     ->take(10)
    //                                     ->get();
                
    //             // automatic read student notification
    //             $lastCheckedStudent = session('student_notifications_last_checked_at');

    //             if ($lastCheckedStudent) {
    //                 $cutoff = Carbon::now();

    //                 StudentNotification::where('user_id', $currentUser->id)
    //                     ->where('is_deleted', 'no')
    //                     ->where('status', 'unread')
    //                     ->where('created_at', '<=', $cutoff)
    //                     ->update(['status' => 'read']);
    //             }

    //             session()->put('student_notifications_last_checked_at', Carbon::now()->toDateTimeString());
                

    //             $data = [
    //                 'purchased_course'     => $purchased_course,
    //                 'purchased_courseData' => $purchased_course,
    //                 'notpuchaseCourse'     => $notpuchaseCourse,
    //                 'lectures'             => $Lectures,
    //                 'categories'           => $categories,
    //                 'studentTestdata'      => $studentTestdata,
    //                 'tests'                => $testdata,
    //                 'student_notifications' => $student_notifications,
    //                 'purchased_book'       => 0,
    //                 'course_wishlist'      => Wishlist::where('user_id', auth()->id())->where('wishable_type', Course::class)->count(),
    //                 'book_wishlist'        => addon_is_activated('book_store') ? Wishlist::where('user_id', auth()->id())->where('wishable_type', Book::class)->count() : 0,
    //                 'assignment'           => 0,
    //                 'balance'              => auth()->user()->balance,
    //                 'total_meeting'        => Meeting::whereJsonContains('invitation_ids', (string) auth()->id())->count(),
    //                 'latest_mixed'         => $latest_mixed,
    //                 'jobpostData'          => $jobpostData,
    //                 'appliedJobdata'       => $appliedJobdata,
    //                 'totalInterviews'      => $totalInterviews,
    //                 'skillsdevelop'        => $skillsdevelop,
    //                 'carLanTranning'       => $carLanTranning,
    //                 'carLanTranningData'   => $carLanTranningData,
    //                 'reumeCount'           => $reumeCount,
    //                 'subscrption'          => $subscrption,
    //                 'reumedata'            => $reumedata,
    //                 'applicationsInterview'=>$applicationsInterview,
    //                 'skillswithcategory'  =>$skillswithcategory,
    //                 'categoryindata'      =>$categoryindata,
    //                 'notifications'       =>$notifications,
    //                 'profile_image'      =>$profile_image,
    //                 'tutionClass'        =>$tutionClass,
    //                 'userSubscriptions'      =>$userSubscriptions,
    //                 'subscriptions'      =>$subscriptions,
    //             ];
               
    //             if (auth()->user()->education == 'jobseeker') {
    //                 return view('frontend.profile.jobseeker_profile_dashboard', $data);
    //             } 
    //             else {
    //                  if(checkModuleSubscriptionstatus('Achieve 360 Full Package')){
    //                  return redirect()->route('graphic-report-card');
    //                  }else{
    //                   return view('frontend.profile.profile_dashboard_student', $data);  
    //                  }
    //             }
    //         } catch (\Throwable $e) {
    //             Toastr::error($e->getMessage());

    //             return back();
    //         }
    //    } 
       
    // }
    // return response()->json([
    //     'success'   => true,
    //     'is_reload' => 1,
    //     'route'     => url()->previous(),
    // ]);
    // }

      public function store(LoginRequest $request)
    { 
        $post =  $request->all();
        $is_sharable = ($post['resume_shareable']) ?? '';

     if ($this->activityLog($request)) {
        $url = RouteServiceProvider::STUDENT;
            
        $is_array_returned = $request->authenticate();
        $request->session()->regenerate();
     
        if (Auth::user()->role_id == 2) {
            // URL for Instructors
            $url = RouteServiceProvider::INSTRUCTOR;
        } elseif (Auth::user()->role_id == 3) {
            // Perform action for role 3
            if (session()->has('carts')) {
                $this->storeToServer();
            }
        } elseif (Auth::user()->role_id == 5) {
            // URL for Organizations
            $url = RouteServiceProvider::ORGANIZATION;
        } elseif (Auth::user()->role_id == 7) {
            // URL for Company
            $url = RouteServiceProvider::COMPANY;
        } else {
            
            Auth::logout();
           return redirect()->route('login');
        } 
        if(Auth::user()->user_first_time == 0)
        {
            return redirect()->route('first-time-registration');
        }

       if($is_sharable){
            return back();
       }else{
           //return redirect()->route('my-profile');
           return redirect()->route($url);
       } 
       
    }
    return response()->json([
        'success'   => true,
        'is_reload' => 1,
        'route'     => url()->previous(),
    ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $userType = $user->user_type;

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if($userType == "company")
        {
            return redirect()->route('company.login');
        }
        else
        {
            return redirect()->route('login');            
        }
    }
    
    public function admin_destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin-login');
    }

    public function activityLog(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (blank($user)) {
            Toastr::warning(__('user_not_found'));

            return redirect()->back();
        } else {
            if ($user->status == 0) {
                Toastr::warning(__('your_account_is_inactive'));

                return false;
            } elseif ($user->is_deleted == 1) {
                Toastr::warning(__('you_account_has_been_deleted'));

                return false;
            } else {
                try {
                    $log             = [];
                    $log['url']      = $request->fullUrl();
                    $log['method']   = $request->method();
                    $log['ip']       = $request->ip();
                    $log['browser']  = $this->getBrowser($request->header('user-agent'));
                    $log['platform'] = $this->getPlatForm($request->header('user-agent'));
                    $log['user_id']  = $user->id;
                    ActivityLog::create($log);

                    return true;
                } catch (\Throwable $e) {
                    Toastr::warning(__($e->getMessage()));

                    return redirect()->back();
                }
            }
        }
    }

    public function storeToServer()
    {

        $total_items    = session()->get('carts');
        $course_ids     = [];

        foreach ($total_items as $item) {
            if ($item['type'] == 'course') {
                $course_ids[] = $item['id'];
            }
        }
        $sessionCourses = $this->courseRepository->findCourses($course_ids);

        $user_id        = auth()->id();

        foreach ($sessionCourses as $course) {
            $this->cartRepository->store([
                'instructor_id' => $course->instructor_ids,
                'user_id'       => $user_id,
                'quantity'      => 1,
                'price'         => $course->is_free ? 0 : $course->price,
                'discount'      => $course->discount_check,
                'trx_id'        => Str::random(),
                'tax'           => 0,
                'sub_total'     => $course->is_free ? 0 : $course->price,
                'total_amount'  => $course->is_free ? 0 : $course->price,
                'shipping_cost' => 0,
                'cartable_id'   => $course->id,
                'cartable_type' => Course::class]);
        }
    }
}
