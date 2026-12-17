<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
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
use App\Models\Course;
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
use App\Models\User;
use App\Models\UserAnswer;
use App\Models\UserQuizAttempts;
use App\Models\Wishlist;
use App\Models\ClassSubscription;
use App\Models\TutionClass;
use App\Models\TestUserSuggestions;
use App\Models\StudentNotification;
use App\Repositories\AssignmentRepository;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\CertificateRepository;
use App\Repositories\CourseRepository;
use App\Repositories\CustomNotificationRepository;
use App\Repositories\LiveClassRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\OfflineMethodRepository;
use App\Repositories\QuizRepository;
use App\Repositories\SettingRepository;
use App\Repositories\SubmitedAssignmentRepository;
use App\Repositories\UserRepository;
use App\Repositories\WalletRepository;
use App\Traits\PaymentTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Razorpay\Api\Api;
use App\Models\Resume;
use Illuminate\Support\Facades\Log;
use App\Models\SkillCategory;
use App\Models\JobseekerNotification;
use Vimeo\Vimeo;

class ProfileController extends Controller
{
    use PaymentTrait;

    protected $course;

    protected $book;

    protected $user;

    public function __construct(CourseRepository $course, BookRepository $book, UserRepository $user, CategoryRepository $categoryRepository)
    {
        $this->course       = $course;
        $this->book         = $book;
        $this->user         = $user;
        $this->catRepositry = $categoryRepository;
    }

    public function myProfile()
    {

        // dd(session()->get('carts'));
        if (Auth::user()->user_first_time == 0) {
            return redirect()->route('first-time-registration');
        } else {
            try {
                $purchased_course = $this->course->activeCourses([
                    'my_course' => 1,
                    'user_id'   => Auth::user()->id,
                    'paginate'  => 6,
                ]);
                $courceId = $this->course->activeCoursesIDs([
                    'my_course' => 1,
                    'user_id'   => Auth::user()->id,
                ]);

                $notpuchaseCourse = $this->course->notbuyCource([
                    $courceId,

                ]);
                $categories = $this->catRepositry->activeCategories([
                    'parent_id'  => 1,
                    'take'       => 10,
                    'type'       => 'course',
                    'top_course' => '1',
                ], ['language']);

                $ids      = collect($courceId)->flatten()->toArray();
                $Lectures = Lecture::with('course')
                    ->whereIn('course_id', $ids)
                    ->paginate(10);
                $testdata = Test::with('cdata')
                     ->withSum('sections', 'duration')
                    ->whereIn('course_id', $ids)->where('audience', Auth::user()->education)
                    ->paginate(10);

                    $now = Carbon::now();
                    $userId = Auth::id();
                    $userEducation = Auth::user()->education;

                    $studentTestdata = Test::with(['cdata'])
                                ->withSum('sections', 'duration')
                                ->whereIn('course_id', $ids)
                                // ->where('audience', $userEducation)
                                ->where(function ($query) use ($now) {
                                    $query->whereNull('starts_at')
                                        ->orWhere('starts_at', '<=', $now);
                                })
                                ->where(function ($query) use ($now) {
                                    $query->whereNull('ends_at')
                                        ->orWhere('ends_at', '>=', $now);
                                })
                                ->whereDoesntHave('attempts', function ($q) use ($userId) {
                                    $q->where('user_id', $userId)
                                    ->where('submitted', true);
                                })
                                ->paginate(10);

                $latest_mixed = collect(); 
 
                foreach ($purchased_course as $course) {

                    // Sections
                    if (! empty($course->sections)) {
                        foreach ($course->sections as $section) {
                            $latest_mixed->push([
                                'type'       => 'section',
                                'id'         => $section->id,
                                'title'      => $section->title,
                                'created_at' => $section->created_at,
                            ]);

                        }
                    }

                    // Upcoming updates
                    if (! empty($course->upcomingUpdates)) {
                        foreach ($course->upcomingUpdates as $update) {
                            $latest_mixed->push([
                                'type'       => 'update',
                                'id'         => $update->id,
                                'title'      => $update->title,
                                'created_at' => $update->created_at,
                            ]);
                        }
                    }

                    // Pre-recorded lectures
                    if (! empty($course->preRecordedLectures)) {
                        foreach ($course->preRecordedLectures as $lecture) {
                            $latest_mixed->push([
                                'type'       => 'pre_recorded',
                                'id'         => $lecture->id,
                                'title'      => $lecture->title,
                                'created_at' => $lecture->created_at,
                            ]);
                        }
                    }
                    // Live lectures
                    if (! empty($course->lectures)) {
                        foreach ($course->lectures as $live) {
                            $latest_mixed->push([
                                'type'         => 'live_lecture',
                                'id'           => $live->id,
                                'title'        => $live->title,
                                'created_at'   => $live->created_at,
                                'meeting_link' => $live->meeting_link,
                            ]);
                        }
                    }
// Tests
                    if (! empty($course->tests)) {
                        foreach ($course->tests as $test) {

                            $latest_mixed->push([
                                'type'       => 'test',
                                'id'         => $test->id,
                                'title'      => $test->title,
                                'section_id' => optional($test->sections->first())->id,
                                'created_at' => $test->created_at,
                            ]);
                        }
                    }

                }

                $latest_mixed    = $latest_mixed->sortByDesc('created_at')->take(5);
                $jobpostData     = JobPost::where('status', true)->where('application_deadline', '>=', Carbon::now())->latest()->paginate(3);
                $appliedJobdata  = JobApplication::with('job')->where('user_id', auth()->id())->latest()->paginate(3);
                $totalInterviews = JobApplication::where('user_id', auth()->id())->whereHas('interview')->count();
            
                if(checkModuleSubscriptionstatus('Career 360 Full Package')) {
                    $skillsdevelop      = SkillDevelopmentCourse::latest()->paginate(5);
                    $carLanTranning     = CareerLanguageTraining::latest()->paginate(5);
                    $carLanTranningData = CareerLanguageTraining::latest()->paginate(5);
                    $subscrption=true;
                    $categoryindata = SkillCategory::where('title', 'Industry & Technology Lectures')->first();
                    if(isset($categoryindata->id)){
                     $skillswithcategory = SkillDevelopmentCourse::whereJsonContains('category', (string) $categoryindata->id)->paginate(5);
                    }else{
                     $skillswithcategory      = collect();   
                    }
               
                } else {
                    $skillsdevelop      = collect();
                    $carLanTranning     = collect();
                    $carLanTranningData = collect();
                     $subscrption=false;
                     $skillswithcategory = collect();
                      $categoryindata=collect();
                }
             
                $reumeCount = Resume::where(['status' => 'active'])->get();
                 $reumedata = Resume::where('status', 'active')
                   ->orderBy('id', 'desc')
                   ->limit(10)
                   ->get();


            $userId = auth()->id();

            // session-stored timestamp of last dashboard visit (nullable)
            $lastChecked = session('notifications_last_checked_at');

            // If we have a last-checked timestamp, mark notifications that were visible
            // on the previous visit as read (created_at <= lastChecked)
            if ($lastChecked) {
                JobseekerNotification::where('user_id', $userId)
                    ->where('is_deleted', 'no')
                    ->where('status', 'unread')
                    ->where('created_at', '<=', Carbon::parse($lastChecked))
                    ->update(['status' => 'read']);
            }

            // Now fetch the latest notifications to display (after marking)
            $notifications = JobseekerNotification::where('user_id', $userId)
                ->where('is_deleted', 'no')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Update the session timestamp to now — this represents "what the user has seen"
            session()->put('notifications_last_checked_at', Carbon::now()->toDateTimeString());

            $profile_image = (! empty(Auth::user()->images['original_image'])
                ? asset('public/' . ltrim(Auth::user()->images['original_image'], '/'))
                : asset('public/images/default/user.jpg')
        );


    $applicationsInterview = JobApplication::with('job') 
    ->join('interviews as i', 'i.application_id', '=', 'job_applications.id')
    ->crossJoin(DB::raw('(SELECT 1 AS n UNION SELECT 2) AS n'))
    ->where('i.user_id', auth()->id())
    ->where(function ($query) {
        $query
            ->where(function ($q1) {
                $q1->where('n.n', 1)
                    ->whereNotNull('i.scheduled_time')
                    ->where('i.scheduled_time', '>=', now());
            })
            ->orWhere(function ($q2) {
                $q2->where('n.n', 2)
                    ->whereNotNull('i.telephonic_interview')
                    ->where('i.telephonic_interview', '>=', now());
            });
    })
    ->select([
        'job_applications.*',
        'i.id as interview_id',
        DB::raw("
            CASE 
                WHEN n.n = 1 THEN 'video interview'
                WHEN n.n = 2 THEN 'telephonic_interview'
            END AS interview_type
        "),
        DB::raw("
            CASE 
                WHEN n.n = 1 THEN i.scheduled_time
                WHEN n.n = 2 THEN i.telephonic_interview
            END AS interview_time
        ")
    ])
    ->orderBy('interview_time', 'asc')
    ->paginate(10);

    $upcomingOnline = JobApplication::with(['interview', 'job', 'reschedule', 'interviewconfirm'])
    ->join('interviews', 'interviews.application_id', '=', 'job_applications.id')
    ->where('interviews.user_id', $userId)
    ->whereNotNull('interviews.scheduled_time')
    ->where('interviews.scheduled_time', '>', now()->subMinutes(10))
    ->select('job_applications.*', DB::raw("
        LEAST(
            COALESCE(interviews.scheduled_time, '9999-12-31 23:59:59'),
            COALESCE(interviews.telephonic_interview, '9999-12-31 23:59:59')
        ) as earliest_interview
    "))
    ->orderBy('earliest_interview', 'asc')
    ->count();

    $upcomingTelephonic = JobApplication::with(['interview', 'job', 'telreschedule', 'interviewconfirm'])
    ->join('interviews', 'interviews.application_id', '=', 'job_applications.id')
    ->where('interviews.user_id', $userId)
    ->whereNotNull('interviews.telephonic_interview')
    ->where('interviews.telephonic_interview', '>', now())
    ->select('job_applications.*', DB::raw("
        LEAST(
            COALESCE(interviews.scheduled_time, '9999-12-31 23:59:59'),
            COALESCE(interviews.telephonic_interview, '9999-12-31 23:59:59')
        ) as earliest_interview
    "))
    ->orderBy('earliest_interview', 'asc')
    ->count();
    
    $totinterview=$upcomingOnline + $upcomingTelephonic;

                $currentUser = auth()->user();
                $userSubscriptions = ClassSubscription::where('user_id', $currentUser->id)->pluck('tution_class_id')->toArray();
                $tutionClass = TutionClass::with('subject')
                    ->whereIn('id', $userSubscriptions)
                    ->get();

                $subscriptions = ClassSubscription::with(['tutionClass.subject'])
                                ->where('user_id', $currentUser->id)
                                ->get();
                
                
                $student_notifications = StudentNotification::where('user_id', $currentUser->id)
                                        ->where('is_deleted', 'no')
                                        ->orderBy('created_at', 'desc')
                                        ->take(10)
                                        ->get();
                
                // automatic read student notification
                $lastCheckedStudent = session('student_notifications_last_checked_at');

                if ($lastCheckedStudent) {
                    $cutoff = Carbon::now();

                    StudentNotification::where('user_id', $currentUser->id)
                        ->where('is_deleted', 'no')
                        ->where('status', 'unread')
                        ->where('created_at', '<=', $cutoff)
                        ->update(['status' => 'read']);
                }

                session()->put('student_notifications_last_checked_at', Carbon::now()->toDateTimeString());
                

                $data = [
                    'purchased_course'     => $purchased_course,
                    'purchased_courseData' => $purchased_course,
                    'notpuchaseCourse'     => $notpuchaseCourse,
                    'lectures'             => $Lectures,
                    'categories'           => $categories,
                    'studentTestdata'      => $studentTestdata,
                    'tests'                => $testdata,
                    'student_notifications' => $student_notifications,
                    'purchased_book'       => 0,
                    'course_wishlist'      => Wishlist::where('user_id', auth()->id())->where('wishable_type', Course::class)->count(),
                    'book_wishlist'        => addon_is_activated('book_store') ? Wishlist::where('user_id', auth()->id())->where('wishable_type', Book::class)->count() : 0,
                    'assignment'           => 0,
                    'balance'              => auth()->user()->balance,
                    'total_meeting'        => Meeting::whereJsonContains('invitation_ids', (string) auth()->id())->count(),
                    'latest_mixed'         => $latest_mixed,
                    'jobpostData'          => $jobpostData,
                    'appliedJobdata'       => $appliedJobdata,
                    'totalInterviews'      => $totalInterviews,
                    'skillsdevelop'        => $skillsdevelop,
                    'carLanTranning'       => $carLanTranning,
                    'carLanTranningData'   => $carLanTranningData,
                    'reumeCount'           => $reumeCount,
                    'subscrption'          => $subscrption,
                    'reumedata'            => $reumedata,
                    'applicationsInterview'=>$applicationsInterview,
                    'skillswithcategory'  =>$skillswithcategory,
                    'categoryindata'      =>$categoryindata,
                    'notifications'       =>$notifications,
                    'profile_image'      =>$profile_image,
                    'tutionClass'        =>$tutionClass,
                    'userSubscriptions'      =>$userSubscriptions,
                    'subscriptions'      =>$subscriptions,
                    'totinterview'    =>$totinterview,
                ];
               
                if (auth()->user()->education == 'jobseeker') {
                    return view('frontend.profile.jobseeker_profile_dashboard', $data);
                } 
                else {
                 return view('frontend.profile.profile_dashboard_student', $data);   
                }
            } catch (\Throwable $e) {
                Toastr::error($e->getMessage());

                return back();
            }
        }
    }

    public function allCourseInfo(){

        if (Auth::user()->user_first_time == 0) {
            return redirect()->route('first-time-registration');
        } else {
            try {
                $purchased_course = $this->course->activeCourses([
                    'my_course' => 1,
                    'user_id'   => Auth::user()->id,
                    'paginate'  => 6,
                ]);
                $courceId = $this->course->activeCoursesIDs([
                    'my_course' => 1,
                    'user_id'   => Auth::user()->id,
                ]);

                $notpuchaseCourse = $this->course->notbuyCource([
                    $courceId,

                ]);
                $categories = $this->catRepositry->activeCategories([
                    'parent_id'  => 1,
                    'take'       => 10,
                    'type'       => 'course',
                    'top_course' => '1',
                ], ['language']);


                $data = [
                    'purchased_course'     => $purchased_course,
                    'purchased_courseData' => $purchased_course,
                    'notpuchaseCourse'     => $notpuchaseCourse,
                    'categories'           => $categories,
                    
                ];
               
                
                    return view('frontend.profile.courses-jobseeker', $data);
            
            } catch (\Throwable $e) {
                Toastr::error($e->getMessage());

                return back();
            }
        }

    }

    public function ulecture()
    {

        try {
            $purchased_course = $this->course->activeCourses([
                'my_course' => 1,
                'user_id'   => Auth::user()->id,
                'paginate'  => 10,
            ]);
            $courceId = $this->course->activeCoursesIDs([
                'my_course' => 1,
                'user_id'   => Auth::user()->id,
            ]);

            $notpuchaseCourse = $this->course->notbuyCource([
                $courceId,

            ]);
            $categories = $this->catRepositry->activeCategories([
                'parent_id'  => 1,
                'take'       => 10,
                'type'       => 'course',
                'top_course' => '1',
            ], ['language']);

            $ids      = collect($courceId)->flatten()->toArray();
            $lectures = Lecture::with('course')
                ->whereIn('course_id', $ids)
                ->paginate(10);

            // NotificationBadge::firstOrCreate([
            //     'user_id'     => Auth::id(),
            //     'module_name' => 'upcoming-lectures',
            //     'module_id'   => $lecture_id,
            // ]);

            $badgeCount = NotificationBadge::where('user_id', Auth::id())
                ->where('module_name', 'upcoming-lectures') // or whatever module
                ->count();
            $data = [
                'purchased_course'     => $purchased_course,
                'purchased_courseData' => $purchased_course,
                'notpuchaseCourse'     => $notpuchaseCourse,
                'lectures'             => $lectures,
                'categories'           => $categories,
                'purchased_book'       => 0,
                'course_wishlist'      => Wishlist::where('user_id', auth()->id())->where('wishable_type', Course::class)->count(),
                'book_wishlist'        => addon_is_activated('book_store') ? Wishlist::where('user_id', auth()->id())->where('wishable_type', Book::class)->count() : 0,
                'assignment'           => 0,
                'balance'              => auth()->user()->balance,
                'total_meeting'        => Meeting::whereJsonContains('invitation_ids', (string) auth()->id())->count(),
                'badgeCount'           => $badgeCount,
            ];

            return view('frontend.profile.lecture_with_cource', $data);
        } catch (\Throwable $e) {
    
            Toastr::error($e->getMessage());

            return back();
        }
    }

    public function selectedCourse($id)
    {
        $user     = Auth::user();
        $userdata = $user->load('country');

        $currency = ($userdata->country->name ?? '') === 'India' ? 'INR' : 'USD';

        $lectures = Lecture::where('course_id', $id)->paginate(10);

        $purchasedLectureIds = LectureSubscription::where('user_id', $user->id)
            ->where('course_id', $id)
            ->pluck('lecture_id')
            ->toArray();

        return view('frontend.profile.selected_lecture', compact('lectures', 'purchasedLectureIds', 'currency'));
    }

    public function lectureSubscribe(Request $request, $id)
    {
        $user          = auth()->user();
        $walletBalance = $user->balance;
        $userdata      = User::with('country')->find($user->id);
        $lecture       = Lecture::findOrFail($id);

        // Determine currency and amount
        $isIndia  = ($userdata->country->name ?? '') === 'India';
        $currency = $isIndia ? 'INR' : 'USD';
        $amount   = $isIndia ? $lecture->price_inr : $lecture->price_usd;

        // Initialize default values
        $method         = 'razorpay';
        $walletUsed     = 0;
        $razorpayAmount = $amount;
        $finalAmount    = $amount;

        // Check if wallet can cover the full amount
        if ($walletBalance >= $amount) {
            $user->balance -= $amount;
            $user->save();

            // Directly create subscription without Razorpay
            LectureSubscription::create([
                'user_id'          => $user->id,
                'lecture_id'       => $lecture->id,
                'course_id'        => $lecture->course_id,
                'preferred_date'   => $request->preferred_date,
                'payment_method'   => 'wallet',
                'amount_paid'      => $amount,
                'wallet_used'      => $amount,
                'currency'         => $currency,
                'order_id'         => null,
                'payment_status'   => 'paid',
                'payment_id'       => null,
                'payment_response' => null,
            ]);

            return redirect()->route('upcoming-lecture')->with('success', 'Lecture purchased using wallet successfully!');
        }

        // Wallet partially used, remaining via Razorpay
        if ($walletBalance > 0) {
            $method         = 'wallet+razorpay';
            $walletUsed     = $walletBalance;
            $razorpayAmount = $amount - $walletBalance;
            $finalAmount    = $amount - $walletUsed;
        }

        $amountInSubunits = $razorpayAmount * 100;

        // Create Razorpay Order
        $api   = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $order = $api->order->create([
            'receipt'         => Str::uuid(),
            'amount'          => $amountInSubunits,
            'currency'        => $currency,
            'payment_capture' => 1,
        ]);

        return view('frontend.profile.lecture_subscribe', [
            'lecture'          => $lecture,
            'currency'         => $currency,
            'amount'           => $amount,
            'finalAmount'      => $finalAmount,
            'amountInSubunits' => $amountInSubunits,
            'walletUsed'       => $walletUsed,
            'method'           => $method,
            'user'             => $user,
            'razorpayKey'      => env('RAZORPAY_KEY'),
            'razorpayOrderId'  => $order['id'],
            'preferred_date'   => $request->preferred_date,
        ]);
    }

    // Razor Payment
    public function paymentSuccess(Request $request)
    {
        $user = auth()->user();

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Log::error('Razorpay verification failed', ['error' => $e->getMessage()]);
            return back()->withErrors('Payment verification failed.');
        }

        // Deduct wallet balance if used
        $walletUsed = floatval($request->wallet_used);
        if ($walletUsed > 0 && $user->balance >= $walletUsed) {
            $user->balance -= $walletUsed;
            $user->save();
        }

        // Create subscription record
        LectureSubscription::create([
            'user_id'          => $user->id,
            'lecture_id'       => $request->lecture_id,
            'course_id'        => $request->course_id,
            'preferred_date'   => $request->preferred_date,
            'payment_method'   => $request->payment_method ?? 'razorpay',
            'amount_paid'      => $request->amount,
            'wallet_used'      => $walletUsed,
            'currency'         => $request->currency ?? 'INR',
            'order_id'         => $request->razorpay_order_id,
            'payment_status'   => 'paid',
            'payment_id'       => $request->razorpay_payment_id,
            'payment_response' => json_encode($request->all()),
        ]);

        return redirect()->route('upcoming-lecture')->with('success', 'Payment successful and lecture purchased!');
    }

    public function atest($id=null)
    {

        if (Auth::user()->user_first_time == 0) {
            return redirect()->route('first-time-registration');
        } else {
            try {
                $purchased_course = $this->course->activeCourses([
                    'my_course' => 1,
                    'user_id'   => Auth::user()->id,
                    'paginate'  => 6,
                ]);
                $courceId = $this->course->activeCoursesIDs([
                    'my_course' => 1,
                    'user_id'   => Auth::user()->id,
                ]);
               

                $notpuchaseCourse = $this->course->notbuyCource([
                    $courceId,

                ]);
                $categories = $this->catRepositry->activeCategories([
                    'parent_id'  => 1,
                    'take'       => 10,
                    'type'       => 'course',
                    'top_course' => '1',
                ], ['language']);

                $ids      = collect($courceId)->flatten()->toArray();
                $Lectures = Lecture::with('course')
                    ->whereIn('course_id', $ids)
                    ->paginate(10);

                if(isset($id)){
                 $ids      = collect($id)->flatten()->toArray();
               $testdata = Test::with('cdata')
                    ->withSum('sections', 'duration')
                    ->whereIn('course_id', $ids)->where('audience', Auth::user()->education)
                    ->paginate(10);
                }else{
                $testdata = Test::with('cdata')
                    ->withSum('sections', 'duration')
                    ->whereIn('course_id', $ids)->where('audience', Auth::user()->education)
                    ->paginate(10);
                }
                $data = [
                    'purchased_course'     => $purchased_course,
                    'purchased_courseData' => $purchased_course,
                    'notpuchaseCourse'     => $notpuchaseCourse,
                    'lectures'             => $Lectures,
                    'categories'           => $categories,
                    'tests'                => $testdata,
                    'purchased_book'       => 0,
                    'course_wishlist'      => Wishlist::where('user_id', auth()->id())->where('wishable_type', Course::class)->count(),
                    'book_wishlist'        => addon_is_activated('book_store') ? Wishlist::where('user_id', auth()->id())->where('wishable_type', Book::class)->count() : 0,
                    'assignment'           => 0,
                    'balance'              => auth()->user()->balance,
                    'total_meeting'        => Meeting::whereJsonContains('invitation_ids', (string) auth()->id())->count(),
                    // 'badgeCount4'          => $badgeCount4,
                ];

                return view('frontend.profile.testlist', $data);
            } catch (\Throwable $e) {
                Toastr::error($e->getMessage());

                return back();
            }
        }
    }

    // company-quiz
    public function companyQuiz()
    {

        if (Auth::user()->user_first_time == 0) {
            return redirect()->route('first-time-registration');
        } else {
            try {

                $courceId = $this->course->activeCoursesIDs([
                    'my_course' => 1,
                    'user_id'   => Auth::user()->id,
                ]);

                $notpuchaseCourse = $this->course->notbuyCource([
                    $courceId,

                ]);
                $categories = $this->catRepositry->activeCategories([
                    'parent_id'  => 1,
                    'take'       => 10,
                    'type'       => 'course',
                    'top_course' => '1',
                ], ['language']);

                $ids = collect($courceId)->flatten()->toArray();

                $Lectures = Lecture::with('course')
                    ->whereIn('course_id', $ids)
                    ->paginate(10);

                $userId = Auth::id();
                $today  = Carbon::today();
                $now    = now();

                $quizzes = CompanyQuiz::whereIn('id', function ($q) use ($userId) {
                    $q->select('quiz_id')
                        ->from('company_quiz_invitation')
                        ->where('user_id', $userId);
                })
                    ->where('starts_at', '<=', $now)
                    ->where('ends_at', '>=', $now)
                    ->with(['sections' => fn($q) => $q->with('questions')])
                    ->withSum('sections', 'duration')
                    ->paginate(10);

                $data = [

                    'notpuchaseCourse' => $notpuchaseCourse,
                    'lectures'         => $Lectures,
                    'categories'       => $categories,
                    'quizzes'          => $quizzes,
                    'purchased_book'   => 0,
                    'course_wishlist'  => Wishlist::where('user_id', auth()->id())->where('wishable_type', Course::class)->count(),
                    'book_wishlist'    => addon_is_activated('book_store') ? Wishlist::where('user_id', auth()->id())->where('wishable_type', Book::class)->count() : 0,
                    'assignment'       => 0,
                    'balance'          => auth()->user()->balance,
                    'total_meeting'    => Meeting::whereJsonContains('invitation_ids', (string) auth()->id())->count(),
                ];

                return view('frontend.profile.company-quiz', $data);
            } catch (\Throwable $e) {
                Toastr::error($e->getMessage());

                return back();
            }
        }

    }

     /**
 * Helper: finalize expired sections for a user/test.
 * Uses ends_at if present, otherwise computes from started_at + duration.
 */
protected function autoSubmitExpiredTestSections(Test $test, $user)
{
    $pending = TestUserSection::where('user_id', $user->id)
        ->where('test_id', $test->id)
        ->whereNotNull('started_at')
        ->whereNull('submitted_at')
        ->get();

    foreach ($pending as $ps) {
        // prefer loaded section metadata from $test if available
        $sectionModel = $test->sections->firstWhere('id', $ps->section_id) ?: TestSection::find($ps->section_id);
        if (! $sectionModel) {
            Log::warning('autoSubmitExpiredTestSections: missing section metadata', [
                'test_id' => $test->id,
                'section_id' => $ps->section_id,
            ]);
            continue;
        }

        // authoritative end: use ends_at if set, else compute
        $end = $ps->ends_at ? Carbon::parse($ps->ends_at) : Carbon::parse($ps->started_at)->addMinutes($sectionModel->duration ?? 5);

        if (now()->gte($end)) {
            $ps->submitted_at = $end;
            $ps->break_started_at = $end;
            $ps->save();

            Log::info('Auto-submitted expired section', [
                'user_section_id' => $ps->id,
                'test_id' => $test->id,
                'section_id' => $ps->section_id,
                'user_id' => $user->id,
            ]);
        }
    }
}

/**
 * Start/resume a test section.
 * - Ensures ends_at is set on TestUserSection (DB authoritative).
 * - Prevents resuming a submitted section.
 * - Redirects to first unsubmitted/active section if appropriate.
 */
public function starttest($testId, $sectionId)
{
    $test = Test::with(['sections.questions'])->findOrFail($testId);
    $user = Auth::user();

    // Ensure requested section belongs to this test
    $requestedSection = $test->sections->firstWhere('id', $sectionId);
    if (! $requestedSection) {
        return redirect()->route('assigned-test')->with('error', 'Section not found.');
    }

    // 1) Auto-submit expired sections (server-side sweep)
    $this->autoSubmitExpiredTestSections($test, $user);

    // 2) If there's an in-progress (started & not submitted) section, force resume it
    $inProgress = TestUserSection::where('user_id', $user->id)
        ->where('test_id', $test->id)
        ->whereNotNull('started_at')
        ->whereNull('submitted_at')
        ->orderBy('started_at', 'desc')
        ->first();

    if ($inProgress) {
        // If the inProgress record corresponds to a section that still has time left,
        // redirect the user to that section to prevent two concurrent active sections.
        $activeSectionModel = $test->sections->firstWhere('id', $inProgress->section_id) ?: TestSection::find($inProgress->section_id);
        if ($activeSectionModel) {
            $activeEnd = $inProgress->ends_at ? Carbon::parse($inProgress->ends_at) : Carbon::parse($inProgress->started_at)->addMinutes($activeSectionModel->duration ?? 5);

            if (now()->lt($activeEnd) && $inProgress->section_id != $sectionId) {
                return redirect()->route('test.startsection', [$testId, $inProgress->section_id]);
            }
            // if expired, the autoSubmitExpiredTestSections() should have submitted it above
        }
    }

    // 3) If the requested section is already submitted, redirect to the next unsubmitted section
    $existingUserSection = TestUserSection::where('user_id', $user->id)
        ->where('test_id', $test->id)
        ->where('section_id', $sectionId)
        ->first();

    if ($existingUserSection && $existingUserSection->submitted_at) {
        // find next unsubmitted section (if any)
        $sections = $test->sections->sortBy('order')->values();
        $currIdx = $sections->search(fn($s) => $s->id == $sectionId);
        $next = $sections[$currIdx + 1] ?? null;

        if ($next) {
            return redirect()->route('test.startsection', [$testId, $next->id]);
        }

        // no next -> redirect to result
        return redirect()->route('test.result', $testId);
    }

    // 4) Create or resume a TestUserSection
    DB::transaction(function () use ($user, $testId, $sectionId, &$existingUserSection, $requestedSection) {
        // Use firstOrCreate; if row exists we fetch it; else create with started_at now
        $existingUserSection = TestUserSection::firstOrCreate(
            [
                'user_id' => $user->id,
                'test_id' => $testId,
                'section_id' => $sectionId,
            ],
            ['started_at' => now()]
        );

        // Defensive: ensure started_at exists
        if (! $existingUserSection->started_at) {
            $existingUserSection->started_at = now();
            $existingUserSection->save();
        }

        // Ensure ends_at is set in DB for consistent authoritative timing
        if (! $existingUserSection->ends_at) {
            $duration = $requestedSection->duration ?? 5;
            $existingUserSection->ends_at = Carbon::parse($existingUserSection->started_at)->addMinutes($duration);
            $existingUserSection->save();
        }
    });

    // 5) Recompute authoritative end using ends_at (if present) or computed
    $end = $existingUserSection->ends_at ? Carbon::parse($existingUserSection->ends_at) : Carbon::parse($existingUserSection->started_at)->addMinutes($requestedSection->duration ?? 5);

    // 6) If section already expired (between creation and now) auto-submit and redirect
    if (now()->gte($end)) {
        if (! $existingUserSection->submitted_at) {
            $existingUserSection->submitted_at = $end;
            $existingUserSection->break_started_at = $end;
            $existingUserSection->save();
        }

        $sections = $test->sections->sortBy('order')->values();
        $currIdx = $sections->search(fn($s) => $s->id == $sectionId);
        if (isset($sections[$currIdx + 1])) {
            return redirect()->route('test.section.break', [$testId, $sections[$currIdx + 1]->id]);
        }

        return redirect()->route('test.result', $testId);
    }

    // 7) Create notification badge (existing behavior)
    NotificationBadge::firstOrCreate([
        'user_id' => $user->id,
        'module_name' => 'assignes-test',
        'module_id' => $testId,
    ]);
    $badgeCount4 = NotificationBadge::where('user_id', $user->id)
        ->where('module_name', 'assignes-test')
        ->count();

    // 8) Render view with authoritative end and serverNow timestamp for client sync
    return view('frontend.profile.startsection', [
        'test' => $test,
        'section' => $requestedSection,
        'questions' => $requestedSection->questions,
        'end' => $end,
        'badgeCount4' => $badgeCount4,
        'serverNow' => now(),
    ]);
}


    public function startquiz($quizId, $sectionId)
    {

        $quiz = CompanyQuiz::with(['sections.questions'])->findOrFail($quizId);

        $section = $quiz->sections->where('id', $sectionId)->first();
        if (! $section) {
            return redirect()->route('company-quiz')->with('error', 'Section not found.');
        }

        $user = auth()->user();

        NotificationBadge::firstOrCreate([
            'user_id'     => $user->id,
            'module_name' => 'company-quiz',
            'module_id'   => $sectionId,
        ]);

        $badgeCount4 = NotificationBadge::where('user_id', $user->id)
            ->where('module_name', 'company-quiz')
            ->count();

        $userSection = CompanyQuizUserSection::firstOrCreate(
            [
                'user_id'    => $user->id,
                'quiz_id'    => $quizId,
                'section_id' => $sectionId,
            ],
            ['started_at' => now()]
        );

        $durationInMinutes = $section->duration ?? 5;
        $start             = \Carbon\Carbon::parse($userSection->started_at);
        $end               = $start->copy()->addMinutes($durationInMinutes);

        return view('frontend.profile.startQuiz', [
            'quiz'        => $quiz,
            'section'     => $section,
            'questions'   => $section->questions,
            'end'         => $end,
            'badgeCount4' => $badgeCount4,
            'serverNow'   => now(),
        ]);
    }

    /**
 * Submit a section: handles answers, server-side expiry enforcement, concurrency-safe.
 */
public function submitSection(Request $req, $testId, $sectionId)
{
    $user = Auth::user();

    // Load test sections
    $test = Test::with('sections')->findOrFail($testId);

    // Get user section record
    $userSection = TestUserSection::where('user_id', $user->id)
        ->where('test_id', $testId)
        ->where('section_id', $sectionId)
        ->firstOrFail();

    // Prevent double submission
    if ($userSection->submitted_at) {
        return redirect()->route('assigned-test')->with('error', 'You have already submitted this section.');
    }

    // Get section model
    $section = $test->sections->firstWhere('id', $sectionId);
    if (! $section) {
        return redirect()->route('assigned-test')->with('error', 'Section not found.');
    }

    // compute authoritative end: prefer ends_at column
    $endTime = $userSection->ends_at ? Carbon::parse($userSection->ends_at) : Carbon::parse($userSection->started_at)->addMinutes($section->duration ?? 5);

    // Use transaction + lockForUpdate to avoid race conditions (multiple tabs)
    DB::transaction(function () use ($req, $user, $test, $userSection, $section, $endTime, $testId, $sectionId) {

        // Re-fetch and lock
        $userSection = TestUserSection::where('id', $userSection->id)->lockForUpdate()->first();

        if ($userSection->submitted_at) {
            // already submitted by another process/tab
            return;
        }

        // If expired on server, mark submitted and skip saving late answers
        if (now()->gte($endTime)) {
            $userSection->submitted_at = $endTime;
            $userSection->break_started_at = $endTime;
            $userSection->save();
            Log::info('submitSection: section expired server-side; auto-submitted', [
                'user_section_id' => $userSection->id,
                'user_id' => $user->id,
                'test_id' => $testId,
                'section_id' => $sectionId,
            ]);
            return;
        }

        // Otherwise, within allowed time: save answers (unless auto_submit flag set)
        if (($req->input('auto_submit') != 1) && $req->filled('answers') && is_array($req->answers)) {
            foreach ($req->answers as $qid => $ans) {
                UserAnswer::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'question_id' => $qid,
                        'test_id' => $testId,
                    ],
                    ['answer' => $ans]
                );
            }
        }

        // Mark section submitted now
        $userSection->submitted_at = now();
        $userSection->break_started_at = now();
        $userSection->save();

        Log::info('submitSection: section submitted', [
            'user_section_id' => $userSection->id,
            'user_id' => $user->id,
            'test_id' => $testId,
            'section_id' => $sectionId,
        ]);
    });

    // Decide next step: if next section exists -> break screen; else -> test result
    $sections = $test->sections->sortBy('order')->values();
    $currIdx = $sections->search(fn($s) => $s->id == $sectionId);
    $nextSection = $sections[$currIdx + 1] ?? null;

    if ($nextSection) {
        return redirect()->route('test.section.break', [$testId, $nextSection->id]);
    }

    // If no next section, verify all sections submitted and mark test attempt submitted
    $remaining = TestUserSection::where('user_id', $user->id)
        ->where('test_id', $testId)
        ->whereNull('submitted_at')
        ->count();

    if ($remaining === 0) {
        Testattempts::updateOrCreate(
            [
                'user_id' => $user->id,
                'test_id' => $testId,
                'course_id' => $test->course_id,
            ],
            ['submitted' => true]
        );

        try {
            $formattedTime = now()->format('d M Y, h:i A');
            $message = 'Great job! You have successfully completed the test "' . $test->title . '" on ' . $formattedTime . 
                       '. Your responses have been submitted for evaluation. You can view your results once they are published in your dashboard under "My Tests".';

            sendStudentNotification(
                $user->id,
                'Test Submitted Successfully',
                $message
            );
        } catch (\Throwable $e) {
            \Log::error('Failed to send student notification on test submit', [
                'message' => $e->getMessage(),
                'user_id' => $user->id,
                'test_id' => $testId,
            ]);
        }
    } else {
        // Defensive log: should not normally happen
        Log::warning('submitSection: No next section but remaining sections > 0', [
            'user_id' => $user->id,
            'test_id' => $testId,
            'remaining' => $remaining,
        ]);
    }

    return redirect()->route('test.result', $testId);

}

    public function submitQuizSection(Request $req, $quizId, $sectionId)
    {
        $quiz = CompanyQuiz::findOrFail($quizId);
        $user = auth()->user();

        $userSection = CompanyQuizUserSection::where('user_id', $user->id)
            ->where('quiz_id', $quizId)
            ->where('section_id', $sectionId)
            ->firstOrFail();

        if ($userSection->submitted_at) {
            return redirect()->route('company-quiz')->with('error', 'You have already submitted this section.');
        }

        if ($req->filled('answers') && is_array($req->answers)) {
            foreach ($req->answers as $qid => $ans) {
                CompanyQuizAnswer::updateOrCreate([
                    'user_id'     => $user->id,
                    'question_id' => $qid,
                    'quiz_id'     => $quizId,
                ], ['answer' => $ans]);
            }
        }

        $userSection->update([
            'submitted_at'     => now(),
            'break_started_at' => now(),
        ]);

        $quiz     = CompanyQuiz::with('sections')->findOrFail($quizId);
        $sections = $quiz->sections->sortBy('order')->values();
        $currIdx  = $sections->search(fn($s) => $s->id == $sectionId);

        if (isset($sections[$currIdx + 1])) {
            UserQuizAttempts::updateOrCreate([
                'user_id' => $user->id,
                'quiz_id' => $quizId,
            ], ['submitted' => true]);
            return redirect()->route('quiz.section.break', [$quizId, $sections[$currIdx + 1]->id]);
        }

        // If no more sections, mark test as submitted
        UserQuizAttempts::updateOrCreate([
            'user_id' => $user->id,
            'quiz_id' => $quizId,
        ], ['submitted' => true]);

        Toastr::success(__('Test Submitted Successfully'));

        return redirect()->route('company-quiz');

    }

    public function breakScreen($testId, $nextSectionId)
    {
        $user = auth()->user();
        $test = Test::findOrFail($testId);

        $userPrevSection = TestUserSection::where('user_id', $user->id)
            ->where('test_id', $testId)
            ->where('section_id', '!=', $nextSectionId)
            ->whereNotNull('break_started_at')
            ->latest('break_started_at')
            ->first();

        if (! $userPrevSection || ! $userPrevSection->break_started_at) {
            return redirect()->route('assigned-test')->with('error', 'Break not initiated.');
        }

        $breakStart = \Carbon\Carbon::parse($userPrevSection->break_started_at);
        $breakEnd   = $breakStart->copy()->addMinutes(5);
        $now        = now();

        if ($now->gte($breakEnd)) {
            // Break over, go to next section
            return redirect()->route('test.startsection', [$testId, $nextSectionId]);
        }

        return view('frontend.profile.break', [
            'test'        => $test,
            'nextSection' => TestSection::findOrFail($nextSectionId),
            'breakEnd'    => $breakEnd,
            'serverNow'   => $now,
        ]);
    }

    public function breakQuizzScreen($testId, $nextSectionId)
    {
        $user = auth()->user();
        $test = CompanyQuiz::findOrFail($testId);

        $userPrevSection = CompanyQuizUserSection::where('user_id', $user->id)
            ->where('quiz_id', $testId)
            ->where('section_id', '!=', $nextSectionId)
            ->whereNotNull('break_started_at')
            ->latest('break_started_at')
            ->first();

        if (! $userPrevSection || ! $userPrevSection->break_started_at) {
            return redirect()->route('company-quiz')->with('error', 'Break not initiated.');
        }

        $breakStart = \Carbon\Carbon::parse($userPrevSection->break_started_at);
        $breakEnd   = $breakStart->copy()->addMinutes(5);
        $now        = now();

        if ($now->gte($breakEnd)) {
            // Break over, go to next section
            return redirect()->route('quiz.startsection', [$testId, $nextSectionId]);
        }

        return view('frontend.profile.break-quiz', [
            'test'        => $test,
            'nextSection' => CompanySectionQuiz::findOrFail($nextSectionId),
            'breakEnd'    => $breakEnd,
            'serverNow'   => $now,
        ]);
    }

    public function now()
    {
        return response()->json(['server_time' => now()->timestamp]);
    }


    public function showResult($testId)
    {
        
        $user = auth()->user();

        $test = Test::with([
            'sections.questions.userAnswer',
        ])->findOrFail($testId);

        NotificationBadge::firstOrCreate([
            'user_id' => $user->id,
            'module_name' => 'assignes-test',
            'module_id' => $testId,
        ]);

        $totalQuestions = 0;
        $totalAttempted = 0;
        $correctAnswers = 0;

        foreach ($test->sections as $section) {
            foreach ($section->questions as $q) {

                $totalQuestions++;

                $userAns = $q->userAnswer->answer ?? null;
                $correct = trim(strtolower($q->correct_answer));

                if ($userAns) {
                    $totalAttempted++;
                }

                if ($userAns && trim(strtolower($userAns)) == $correct) {
                    $correctAnswers++;
                }
            }
        }

        $percentage = $totalQuestions > 0
            ? round(($correctAnswers / $totalQuestions) * 100, 2)
            : 0;

        $suggestion = TestUserSuggestions::where('user_id', $user->id)
                        ->where('test_id', $testId)
                        ->first();

        
        $mid360 = Course::where('title', 'Career 360')->first();
        $mid    = Course::where('title', 'Achieve 360°')->first();

        if ($user->education == 'jobseeker') {
            $backUrl = route('assigned-test', ['id' => $mid360->id, 'source' => 'career']);
        } else { 
            $backUrl = route('assigned-test', ['id' => $mid->id, 'source' => 'achieve']);
        }

        if ($suggestion && $suggestion->show_result === 'yes') {
            return view('frontend.profile.test_result', compact(
                'test',
                'totalQuestions',
                'totalAttempted',
                'correctAnswers',
                'percentage',
                'suggestion',
                'backUrl',
            ));
        }


        return view('frontend.profile.result-awaited', compact('test', 'backUrl'));

    }


    public function showQuizResult($testId)
    {
        $user = auth()->user();

        $test = CompanyQuiz::with([
            'sections.questions.userAnswer',
        ])->findOrFail($testId);

        return view('frontend.profile.quiz_result', compact('test'));
    }

    public function purchaseCourses(Request $request): View | Factory | JsonResponse | RedirectResponse | Application
    {
        try {
            $courses = $this->course->activeCourses([
                'purchase_course' => 1,
                'user_id'   => auth()->id(),
                'paginate'  => setting('paginate'),
            ], ['enrolls']);
            if ($courses->previousPageUrl()) {
                if ($courses->onLastPage()) {
                    $total_results = $courses->total();
                } else {
                    $total_results = $request->page * $courses->perPage();
                }
            }

            if ($courses->onFirstPage()) {
                $total_results = $courses->count();
            }

            if (request()->ajax()) {
                $course_view = '';
                foreach ($courses as $key => $course) {
                    $vars = [
                        'course' => $course,
                        'key'    => $key,
                    ];
                    $course_view .= view('frontend.profile.components.purchase_course', $vars)->render();
                }

                return response()->json([
                    'success'       => true,
                    'html'          => $course_view,
                    'next_page'     => $courses->nextPageUrl(),
                    'total_results' => $total_results ?? 0,
                    'total_courses' => $courses->total(),
                ]);
            }

            $data = [
                'courses'       => $courses,
                'total_courses' => $courses->total(),
                'total_results' => $total_results ?? 0,
            ];

            return view('frontend.profile.purchase_courses', $data);
        } catch (\Throwable $e) {
            if (\request()->ajax()) {
                return response()->json([
                    'error' => $e->getMessage(),
                ]);
            } else {
                Toastr::error($e->getMessage());

                return back();
            }
        }
    }

    /* public function recentlyViewedCourses(RecentViewRepository $recent_view_repository)
    {
         $recent_view_courses = $recent_view_repository->all([
            'user_id'        => auth()->user()->id,
            'type'           => 'course'
        ]);

         return view('frontend.profile.recently_viewed_courses', compact('recent_view_courses'));
     }*/

    public function purchaseBook()
    {
        return view('frontend.profile.purchase_book');
    }

    public function recentlyViewedBook()
    {
        return view('frontend.profile.recently_viewed_book');
    }

    public function wishlistBook()
    {
        return view('frontend.profile.wishlist_book');
    }

    public function notification(NotificationRepository $notification, CustomNotificationRepository $cnotification)
    {

        $role_id = auth()->user()->role_id;

        $notifications = $notification->all([
            'user_id'  => auth()->user()->id,
            'paginate' => setting('paginate'),
        ]);

        if (auth()->user()->education == 'jobseeker') {

            $role_id = 6;

        }
        $cnotifications = $cnotification->CustomNotification([
            'role_id'  => $role_id,
            'paginate' => setting('paginate'),
        ]);

        $total_notifications = $notification->UserNotification([
            'user_id' => $role_id,
        ])->count();

        $total_cnotifications = $cnotification->CustomNotification([
            'role_id' => $role_id,
        ])->count();

        $tot_notification = $total_notifications + $total_cnotifications;

        $data = [
            'notifications'       => $notifications,
            'total_notifications' => $tot_notification,
            'cnotifications'      => $cnotifications,
        ];

        return view('frontend.profile.notification', $data);
    }

    public function notificationUpdate(Request $request, NotificationRepository $notification, CustomNotificationRepository $cnotification)
    {
        $selected_ids    = ($request->selected_id) ?? '';
        $cselected_ids   = ($request->cselected_id) ?? '';
        $data            = [];
        $data['is_read'] = $request->update_type;

        try {

            if (! empty($selected_ids)) {

                $notification->update($data, $selected_ids);
            } else {

                $updateArray = [
                    'user_id'           => auth()->user()->id,
                    'notification_type' => 'custome',
                    'is_read'           => 1,
                ];
                $cnotification->updateStatus($updateArray, $cselected_ids);

            }
            $response = [
                'status'  => 200,
                'title'   => 'success',
                'message' => __('update_successful'),
            ];

            return response()->json($response);
        } catch (\Throwable $e) {
            $response = [
                'status'  => 400,
                'title'   => 'error',
                'message' => __($e->getMessage()),
            ];

            return response()->json($response);
        }
    }

    public function notificationDelete(Request $request, NotificationRepository $notification, CustomNotificationRepository $cnotification): JsonResponse | RedirectResponse
    {

        $selected_ids      = $request->selectedNotifications;
        $notification_type = $request->input('notification_type');
        if (! $selected_ids) {
            $response = [
                'status'  => 400,
                'title'   => 'error',
                'message' => __('item_not_found'),
            ];

            return response()->json($response);
        }
        $data = [];
        try {

            foreach ($selected_ids['custom_notification'] as $k => $ids) {

                $deleteArr = [
                    'notification_id'   => $ids,
                    'user_id'           => auth()->user()->id,
                    'notification_type' => $notification_type,
                    'is_deleted'        => 1,
                ];

                NotificationStatus::create($deleteArr);

            }
            $response = [
                'status'  => 200,
                'title'   => 'success',
                'message' => __('delete_successful'),
            ];

            return response()->json($response);
        } catch (\Throwable $e) {
            $response = [
                'status'  => 400,
                'title'   => 'error',
                'message' => __($e->getMessage()),
            ];

            return response()->json($response);
        }
    }

    public function profileSetting()
    {
        return view('frontend.profile.setting');
    }

    public function systemStatus(Request $request, SettingRepository $setting): JsonResponse | \Illuminate\Routing\Redirector  | RedirectResponse | Application
    {
        if (config('app.demo_mode')) {
            $data = [
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ];

            return response()->json($data);
        }
        try {
            if (array_key_exists('maintenance_secret', $request->all())) {
                $command = $request['maintenance_secret'];
                if ($setting->update($request)) {
                    Artisan::call('down --refresh=15 --secret=' . $command);
                    Toastr::success(__('Updated Successfully'));

                    return redirect('/' . $command);
                } else {
                    Toastr::error(__('Something went wrong, please try again'));

                    return back();
                }
            }
            if (config('app.demo_mode')) {
                $response['message'] = __('This function is disabled in demo server.');
                $response['title']   = __('Ops..!');
                $response['status']  = 'error';

                return response()->json($response);
            }
            if ($setting->statusChange($request->data)) {
                if ($request['data']['name'] == 'maintenance_mode') {
                    Artisan::call('up');
                }

                if ($request['data']['name'] == 'migrate_web') {
                    if (is_dir('resources/views/admin/store-front')) {
                        envWrite('MOBILE_MODE', 'off');
                        Artisan::call('optimize:clear');
                    } else {
                        $response['message'] = __('migrate_permission');
                        $response['title']   = __('error');
                        $response['status']  = 'error';
                        $response['type']    = 'migrate_error';

                        return response()->json($response);
                    }
                }

                $response['message'] = __('Updated Successfully');
                $response['title']   = __('Success');
                $response['status']  = 'success';
            } else {
                $response['message'] = __('Something went wrong, please try again');
                $response['title']   = __('Ops..!');
                $response['status']  = 'error';
            }

            return response()->json($response);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            $response['message'] = $e->getMessage();
            $response['title']   = __('Ops..!');
            $response['status']  = 'error';

            return response()->json($response);
        }
    }

    public function accountDelete(Request $request, UserRepository $user): JsonResponse
    {
        if (config('app.demo_mode')) {
            $data = [
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ];

            return response()->json($data);
        }

        $user_id     = $request->id;
        $logged_user = $user->find($user_id);
        if ($logged_user->is_deleted == 0) {
            try {
                $user->userDelete($user_id);
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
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
        } else {
            $data = [
                'status'  => 'danger',
                'message' => __('you_account_has_been_deleted'),
                'title'   => __('error'),
            ];

            return response()->json($data);
        }
    }

    public function editProfile()
    {
        $countries = Country::where(['status' => 1])->get();
        $jobseeker = JobseekerProfile::where('user_id', auth()->user()->id)->first();
        $data      = SchoolStudentForm::where('user_id', auth()->user()->id)->first();
        $skills    = [
            ["name" => "PHP"],
            ["name" => "JavaScript"],
            ["name" => "Python"],
            ["name" => "HTML"],
            ["name" => "CSS"],
        ];

        $have_skill = [];
        if (isset($jobseeker->key_skills) && ! empty($jobseeker->key_skills)) {

            $have_skill = explode(",", $jobseeker->key_skills);
        }
        session()->forget('message');

        return view('frontend.profile.edit_profile', compact('countries', 'jobseeker', 'skills', 'have_skill', 'data'));
    }

    public function wallet(WalletRepository $wallet, Request $request, OfflineMethodRepository $offlineMethodRepository): View | Factory | JsonResponse | RedirectResponse | Application
    {
        if (! setting('wallet_system')) {
            abort(404);
        }
        try {
            $wallets = $wallet->all([
                'paginate' => 5,
                'user_id'  => \auth()->id(),
            ]);

            if (request()->ajax()) {
                $view = '';
                foreach ($wallets as $key => $wallet) {
                    $view_vars = [
                        'key'     => $key,
                        'wallet'  => $wallet,
                        'wallets' => $wallets,
                    ];
                    $view .= view('frontend.profile.components.wallet', $view_vars)->render();
                }

                return response()->json([
                    'html'      => $view,
                    'next_page' => $wallets->nextPageUrl(),
                ]);
            }

            $image = 'https://lms.spagreen.net/public/frontend/img/logo.png';
            if (setting('dark_logo') && @is_file_exists(setting('dark_logo')['original_image'])) {
                $image = get_media(setting('dark_logo')['original_image']);
            } elseif (setting('light_logo') && @is_file_exists(setting('light_logo')['original_image'])) {
                $image = get_media(setting('light_logo')['original_image']);
            }

            $data = [
                'wallets'         => $wallets,
                'token'           => $request->token,
                'trx_id'          => Str::random(12),
                'amount'          => 0,
                'gh_price'        => 0,
                'image'           => $image,
                'post_data'       => $this->jazzCashPayment(),
                'offline_methods' => $offlineMethodRepository->activeMethods(),
            ];

            return view('frontend.profile.my_wallet', $data);
        } catch (\Throwable $e) {
            Toastr::error($e->getMessage());

            return back();
        }
    }

    public function walletRecharge(Request $request, WalletRepository $wallet): JsonResponse | RedirectResponse
    {
        if (! setting('wallet_system')) {
            abort(404);
        }
        try {
            $inputs = $request->all();

            if ($request->opt_b) {
                $inputs['user_id']      = $request->opt_d;
                $inputs['trx_id']       = $request->opt_b;
                $inputs['payment_type'] = 'aamarpay';
            } else {
                $inputs['user_id']      = auth()->id();
                $inputs['trx_id']       = $request->trx_id;
                $inputs['payment_type'] = $request->payment_type;
            }

            $data = [
                'success'   => 'Recharge Successful',
                'wallet'    => $wallet->walletRecharge($inputs),
                'url'       => route('wallet'),
                'route'     => route('wallet'),
                'is_reload' => true,
            ];
            if ($request->token) {
                return redirect()->route('api.payment.success');
            } elseif ($request->ajax()) {
                return response()->json($data);
            } else {
                Toastr::success($data['success']);

                return redirect()->route('wallet');
            }
        } catch (\Throwable $e) {
            dd($e);
            if ($request->token) {
                return redirect()->route('api.payment.error');
            } elseif ($request->ajax()) {
                return response()->json([
                    'error' => $e->getMessage(),
                ]);
            } else {
                Toastr::error($e->getMessage());

                return redirect()->route('wallet');
            }
        }
    }

    public function meeting(LiveClassRepository $liveClassRepository)
    {
        $courses = $this->course->activeCoursesIDs([
            'my_course' => 1,
            'user_id'   => auth()->id(),
            'paginate'  => setting('paginate'),
        ], ['enrolls']);

        $my_meeting = $liveClassRepository->myMeeting($courses);
        $data       = [
            'my_meeting' => $my_meeting,
        ];

        return view('frontend.profile.meeting', $data);
    }

    public function updateProfile(Request $request)
{
    $validate = $request->validate(
        [
            'first_name' => 'required|string',
            'phone'      => 'required|numeric|unique:users,phone,' . request()->user_id,
            'email'      => 'required|email|unique:users,email,' . request()->user_id,
            'image'      => 'mimes:jpeg,jpg,png|max:1024',
            'videoadd'   => 'nullable|mimes:mp4,avi,mov,mkv|max:51200', // 50 MB
        ],
        [], // custom messages if needed
        [   // nice field names
            'first_name' => 'First Name',
            'phone'      => 'Phone Number',
            'email'      => 'Email Address',
            'image'      => 'Profile Image',
            'videoadd'   => 'Video',
        ]
    );

    $id = Auth::user()->id;

    try {
        $this->user->update($request->all(), $id);

        $JobseekerProfile = JobseekerProfile::where('user_id', $id)->first();
        $message='';
        if (isset($JobseekerProfile->id)) {
            if ($request->hasFile('videoadd') && $request->file('videoadd')->isValid()) {
                $file = $request->file('videoadd');

                // Init Vimeo client
                $vimeo = new Vimeo(
                    env('VIMEO_CLIENT_ID'),
                    env('VIMEO_CLIENT_SECRET'),
                    env('VIMEO_ACCESS_TOKEN') // must include "upload" scope
                );

                    // Upload to Vimeo
                    $videoUri = $vimeo->upload($file->getPathname(), [
                        'name'        => 'Jobseeker Intro',
                        'description' => '',
                    ]);

                    // Get Vimeo link
                    $videoData = $vimeo->request($videoUri . '?fields=link');
                    $videoLink = $videoData['body']['link'] ?? null;

                    if ($videoLink) {
                        $JobseekerProfile->video_path = $videoLink;
                    }
        
            session()->put('message', 'Profile updated. Your video is uploading, please wait it take some time to publish');
            }else{
              session()->put('message', 'Profile updated.');
            }

            // Save profile (with or without video update)
            $JobseekerProfile->save();
             
        }

        Toastr::success(__('update_successful'));
       return redirect()->to(url()->previous());


    } catch (\Throwable $e) {
        Toastr::warning($e->getMessage());
        return redirect()->back();
    }
}

    public function myAssignment(Request $request, CourseRepository $course)
    {
        $assignments = Assignment::where('status', 1)->CourseAssignment()->paginate(setting('paginate'));

        if ($assignments->previousPageUrl()) {
            $input['total_results'] = $request->page * $assignments->perPage();
        }

        if ($assignments->onFirstPage()) {
            $input['total_results'] = $assignments->count();
        }
        $input['total_assignments'] = $assignments->total();
        if (request()->ajax()) {
            return response()->json($this->ajaxFilter($assignments, $input));
        }

        //$due_assignments = Assignment::where('status', 1)->CourseAssignment()->count();
        $my_assignments = Assignment::where('status', 1)->CourseAssignment()->pluck('id');

        //$due_assignments = Assignment::where('status', 1)->CourseAssignment()->count();
        $my_assignments = Assignment::where('status', 1)->CourseAssignment()->pluck('id');

        $submited_assignment = SubmitedAssignment::whereIn('assignment_id', $my_assignments)->count();
        $due_assignments     = $my_assignments->count() - $submited_assignment;
        $complete_assignment = SubmitedAssignment::whereIn('assignment_id', $my_assignments)->where('status', 1)->count();
        $failed_assignment   = SubmitedAssignment::whereIn('assignment_id', $my_assignments)->where('status', 2)->count();

        $data = [
            'assignments'         => $assignments,
            'due_assignments'     => $due_assignments,
            'complete_assignment' => $complete_assignment,
            'failed_assignment'   => $failed_assignment,
        ];

        return view('frontend.profile.my_assignment', $data);
    }

    protected function ajaxFilter($assignments, $input): array
    {
        try {
            $assignment_view = '';
            foreach ($assignments as $key => $assignment) {
                $vars = [
                    'assignment' => $assignment,
                    'key'        => $key,
                ];

                $assignment_view .= view('frontend.profile.my_assignment_load_more', $vars)->render();
            }

            return [
                'assignments' => $assignment_view,
                'next_page'   => $assignments->nextPageUrl(),
            ];
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return [];
        }
    }

    public function assignmentDetails($slug, AssignmentRepository $assignmentRepository)
    {
        $assignment           = Assignment::where('slug', $slug)->first();
        $submitted_assignment = SubmitedAssignment::where('user_id', auth()->user()->id)->where('assignment_id', $assignment->id)->first();
        $data                 = [
            'assignment'           => $assignment,
            'submitted_assignment' => $submitted_assignment,
        ];

        return view('frontend.profile.submit_assignment', $data);
    }

    public function assignmentSubmit(Request $request, SubmitedAssignmentRepository $submitedAssignmentRepository)
    {

        $request->validate([
            'submitted_file' => 'required|mimes:pdf,zip',
        ]);
        try {
            $submitted_assignment = SubmitedAssignment::where('user_id', auth()->user()->id)->where('assignment_id', $request->assignment_id)->first();

            if (blank($submitted_assignment)) {
                $request['user_id'] = auth()->user()->id;
                $submitedAssignmentRepository->store($request->all());
                Toastr::success(__('submitted_successful'));

                return response()->json(['success' => __('submitted_successful'), 'is_reload' => true]);

            } elseif ($submitted_assignment->status == 0) {
                $request['user_id']       = auth()->user()->id;
                $request['assignment_id'] = $request->assignment_id;
                $submitedAssignmentRepository->update($request->all(), $submitted_assignment->id);
                Toastr::success(__('submitted_successful'));

                return response()->json(['success' => __('submitted_successful'), 'is_reload' => true]);
            } else {
                Toastr::success(__('not_allowed'));

                return response()->json(['error' => __('not_allowed')]);
            }
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    public function submittedAssignmentDelete(Request $request, SubmitedAssignmentRepository $submitedAssignmentRepository)
    {

        $submitted_id = $request->id;
        try {
            $submitedAssignmentRepository->delete($submitted_id);
            $response = [
                'status'  => 'success',
                'title'   => __('success'),
                'message' => __('delete_successful'),
            ];

            return response()->json($response);
        } catch (\Throwable $e) {
            $response = [
                'status'  => 400,
                'title'   => 'error',
                'message' => __($e->getMessage()),
            ];

            return response()->json($response);
        }
    }

    public function certificate(Request $request, CertificateRepository $certificateRepository, CourseRepository $courseRepository, QuizRepository $quizRepository)
    {
        $user_id             = auth()->user()->id;
        $courses_certificate = $courseRepository->activeCourses([
            'my_course'   => 1,
            'user_id'     => $user_id,
            'paginate'    => '',
            'course_view' => setting('course_view_percent'),
        ], ['enrolls'])->count();
        $total_field_quiz = 0;
        $total_pass_quiz  = 0;
        $answers          = QuizAnswer::where('user_id', $user_id)->groupBy('quiz_id')->get();
        foreach ($answers as $answer) {
            $quiz           = $quizRepository->find($answer->quiz_id);
            $correct_answer = QuizAnswer::where([
                ['user_id', $user_id],
                ['quiz_id', $quiz->id],
            ])->whereRaw(DB::raw('answers = correct_answer'))->where('answers', '!=', null)->count();
            $question_mark = ($quiz->total_marks / count($quiz->questions));
            $found_mark    = ($correct_answer * $question_mark);
            if ($quiz->pass_marks <= $found_mark) {
                $total_pass_quiz = +1;
            }
            if ($quiz->pass_marks > $found_mark) {
                $total_field_quiz = +1;
            }
        }

        $courses = $this->course->activeCourses([
            'my_course'   => 1,
            'user_id'     => auth()->id(),
            'paginate'    => setting('paginate'),
            'course_view' => setting('course_view_percent'),
        ], ['enrolls']);

        if ($courses->previousPageUrl()) {
            if ($courses->onLastPage()) {
                $total_results = $courses->total();
            } else {
                $total_results = $request->page * $courses->perPage();
            }
        }

        if ($courses->onFirstPage()) {
            $total_results = $courses->count();
        }

        if (request()->ajax()) {
            $course_view = '';
            foreach ($courses as $course) {
                $vars = [
                    'course' => $course,
                ];
                $course_view .= view('frontend.profile.components.certificate_course', $vars)->render();
            }

            return response()->json([
                'success'       => true,
                'html'          => $course_view,
                'next_page'     => $courses->nextPageUrl(),
                'total_results' => $total_results ?? 0,
                'total_courses' => $courses->total(),
            ]);
        }

        $updatedCourses = [];

        foreach ($courses as $course) {
            if ($course->progress > setting('course_view_percent')) {
                $updatedCourses[] = $course;
            }
        }

        $data = [
            'nextPageUrl'         => $courses->nextPageUrl(),
            'currentPage'         => $courses->currentPage(),
            'courses'             => $updatedCourses,
            'courses_certificate' => $courses_certificate,
            'total_courses'       => $courses->total(),
            'total_results'       => $total_results ?? 0,
            'total_pass_quiz'     => $total_pass_quiz,
            'total_field_quiz'    => $total_field_quiz,
        ];

        return view('frontend.certificate', $data);
    }

    public function certificateShow($id)
    {
        try {

            $course = $this->course->find($id);
            $data   = [
                'course' => $course,
            ];

            return view('frontend.course_certificate', $data);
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

    public function certificateDownload($id, CertificateRepository $certificateRepository)
    {
        try {
            $certificate = $certificateRepository->findCertificate($id);
            if ($certificate) {
                $pdf      = Pdf::loadView('backend.admin.certificate.download_certificate', compact('certificate'));
                $pdf_name = $certificate->title . '.pdf';

                return $pdf->download($pdf_name);
            } else {
                Toastr::warning(__('certificate_not_found'));

                return redirect()->back();
            }
        } catch (\Matrix\Exception $e) {
            Toastr::warning($e->getMessage());

            return redirect()->back();
        }
    }

    public function resourceDownload($id): \Symfony\Component\HttpFoundation\BinaryFileResponse  | RedirectResponse
    {
        try {
            $resource = Resource::whereHas('course', function ($query) {
                $query->whereHas('enrolls.checkout', function ($query) {
                    $query->where('user_id', auth()->id());
                });
            })->find($id);
            if (! $resource) {
                abort(404);
            }
            $file_path = public_path($resource->source);
            $extension = explode('.', $file_path)[1];

            return response()->download($file_path, $resource->slug . ".$extension");
        } catch (\Throwable $e) {
            Toastr::error($e->getMessage());

            return back();
        }
    }

    public function oneSignalSubscribe(Request $request): JsonResponse
    {
        try {
            $user = auth()->user();

            if ($request->player_id) {
                $user->onesignal_player_id = $request->player_id;
            }

            $user->is_onesignal_subscribed = $request->subscribed;
            $user->save();

            return response()->json([
                'success' => 'OneSignal subscription status updated successfully.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function email_verified()
    {
        return view('frontend.email-verified');
    }

    public function email_already_verify()
    {
        return view('frontend.email-already-verified');
    }
    public function email_otp_verify(Request $request)
    {
        $message      = '';
        $encryptedOtp = $request->query('link');
        try {
            // Decrypt the OTP
            $userType = 'student';
            $otp      = Crypt::decryptString($encryptedOtp);
            $user     = User::where('verification_code', $otp)->first();

            // Check if the user is already verified
            if ($user && $user->email_verified_at) {
                return redirect()->route('email-already-verify');
            } elseif ($user === null) {
                $message = 'Invalid Email Link';
            } else {
                $userType                = $user->user_type;
                $user->email_verified_at = now();
                $user->update(); // Save the updated user record
                $message = 'Your account is activate!';
                session()->forget('email_link');
                session()->forget('user_name');
            }
        } catch (DecryptException $e) {
            $message = 'Invalid Email Link';
        }
        return view('frontend.email-verified', compact('message', 'userType'));
    }

    public function first_time_registration(Request $request)
    {$countries = Country::where('status', 1)->get();
        $states                               = State::where('status', 1)->get();

        return view('frontend.first-time-registration.after-registration', compact('countries', 'states'));}

    public function school_student_form(Request $request)
    {
        $data      = SchoolStudentForm::where('user_id', auth()->user()->id)->first();
        $countries = Country::where('status', 1)->get();
        $city      = City::where('status', 1)->get();
        return view('frontend.first-time-registration.school-student-form', compact('data', 'countries', 'city'));
    }

    public function college_student_form(Request $request)
    {
        $data   = CollegeStudentForm::where('user_id', auth()->user()->id)->first();
        $skills = [
            // Technical Skills
            ["name" => "PHP"], ["name" => "JavaScript"], ["name" => "Python"], ["name" => "HTML"], ["name" => "CSS"],
            ["name" => "SQL"], ["name" => "MySQL"], ["name" => "Git"], ["name" => "Docker"], ["name" => "React"],
            ["name" => "Node.js"], ["name" => "Java"], ["name" => "C#"], ["name" => "Linux"], ["name" => "AWS"],

            // Soft Skills
            ["name" => "Communication"],
            ["name" => "Teamwork"],
            ["name" => "Problem Solving"],
            ["name" => "Critical Thinking"],
            ["name" => "Time Management"],
            ["name" => "Leadership"],
            ["name" => "Adaptability"],
            ["name" => "Creativity"],
            ["name" => "Work Ethic"],
            ["name" => "Attention to Detail"],

            // Office & Productivity
            ["name" => "Microsoft Excel"],
            ["name" => "Microsoft Word"],
            ["name" => "PowerPoint"],
            ["name" => "Google Docs"],
            ["name" => "Google Sheets"],
            ["name" => "Trello"],
            ["name" => "Slack"],
            ["name" => "Zoom"],
            ["name" => "Notion"],

            // Design & Creative
            ["name" => "Adobe Photoshop"],
            ["name" => "Adobe Illustrator"],
            ["name" => "Figma"],
            ["name" => "UI/UX Design"],
            ["name" => "Canva"],
            ["name" => "Video Editing"],
            ["name" => "3D Modeling"],

            // Marketing & Business
            ["name" => "Digital Marketing"],
            ["name" => "SEO"],
            ["name" => "Content Writing"],
            ["name" => "Email Marketing"],
            ["name" => "Market Research"],
            ["name" => "Sales Strategy"],
            ["name" => "Customer Relationship Management (CRM)"],

            // Languages
            ["name" => "English"],
            ["name" => "Spanish"],
            ["name" => "French"],
            ["name" => "Hindi"],
            ["name" => "Mandarin"],
            ["name" => "Arabic"],
            ["name" => "German"],

            // Industry-specific Skills
            ["name" => "Accounting"],
            ["name" => "Project Management"],
            ["name" => "Data Analysis"],
            ["name" => "Nursing"],
            ["name" => "Teaching"],
            ["name" => "Event Planning"],
            ["name" => "Legal Research"],
            ["name" => "Construction Safety"],

            // Tools
            ["name" => "Jira"],
            ["name" => "Salesforce"],
            ["name" => "HubSpot"],
            ["name" => "QuickBooks"],
            ["name" => "AutoCAD"],
            ["name" => "SPSS"],

            // Others
            ["name" => "Typing"],
            ["name" => "Public Speaking"],
            ["name" => "Report Writing"],
            ["name" => "Negotiation"],
            ["name" => "Conflict Resolution"],
            ["name" => "Other"],
        ];

        return view('frontend.first-time-registration.joobseeker-registration', compact('data', 'skills'));
    }

    public function first_time_registration_update(Request $request)
    {
        $validate = $request->validate([
            'first_name'       => 'required|string',
            'last_name'        => 'required|string',
            'address'          => 'required',
            'select_education' => 'required',
            'phone'            => 'required|numeric|unique:users,phone,' . Request()->user_id,
            'email'            => 'required|email|unique:users,email,' . Request()->user_id,
            'address2'         => 'required',
            'postal_code'      => 'required',
            'city_id'          => 'required',
            'state_id'         => 'required',
        ],
            ['city_id.required' => 'please select city',
                'state_id.required' => 'please select state']
        );

        $id = Auth::user()->id;
        try {
            $user              = User::where('id', $id)->first();
            $user->first_name  = $request->first_name;
            $user->last_name   = $request->last_name;
            $user->phone       = $request->phone;
            $user->email       = $request->email;
            $user->address     = $request->address;
            $user->address2    = $request->address2;
            $user->country_id  = $request->country_id;
            $user->state_id    = $request->state_id;
            $user->city_id     = $request->city_id;
            $user->postal_code = $request->postal_code;
            $user->education   = $request->select_education;
            $user->update();
            Toastr::success(__('update_successful'));

            if ($user->education == 'student') {
                return redirect()->route('school-student-form');
            } else {
                return redirect()->route('jobseeker-form');
            }
        } catch (\Throwable $e) {
            Toastr::warning(__($e->getMessage()));

            return redirect()->back();
        }
    }
    /**
     * author: kalpana
     * params:
     *
     */
    public function updateEditProfile(Request $request)
    {

        $request->validate([
            'address_1'             => 'required',
            'address2'              => 'required',
            'postal_code'           => 'required',
            'city_id'               => 'required',
            'state_id'              => 'required',
            'highest_qualification' => 'required|string|max:100',
            'graduation_year'       => 'required|digits:4|integer|min:1950|max:' . date('Y'),
            'university'            => 'required|string|max:255',
            'specialization'        => 'required|string|max:100',
            'employment_status'     => 'required|in:employed,unemployed,fresher',
            'preferred_job_roles'   => 'nullable|string|max:255',
            'preferred_industry'    => 'nullable|string|max:255',
            'preferred_locations'   => 'nullable|string|max:255',
            'key_skills'            => 'nullable',
            'languages_known'       => 'nullable|string|max:255',
            'resume'                => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'willing_to_relocate'   => 'required',
            'country_id'            => 'required',

        ]);

        try {

            $user              = user::find($request->user_id);
            $user->address     = $request->address_1;
            $user->address2    = $request->address2;
            $user->postal_code = $request->postal_code;
            $user->city_id     = $request->city_id;
            $user->state_id    = $request->state_id;
            $user->country_id  = $request->country_id;
            $user->save();

            // jobseeker table update

            $jobseeker = JobseekerProfile::where('user_id', $user->id)->first();

            $jobseeker->highest_qualification = $request->highest_qualification;
            $jobseeker->graduation_year       = $request->graduation_year;
            $jobseeker->university            = $request->university;
            $jobseeker->specialization        = $request->specialization;
            $jobseeker->work_experience       = $request->work_experience;
            $jobseeker->current_job_title     = $request->current_job_title;
            $jobseeker->current_company       = $request->current_company;
            $jobseeker->preferred_job_roles   = $request->preferred_job_roles;
            $jobseeker->preferred_industry    = $request->preferred_industry;
            $jobseeker->preferred_locations   = $request->preferred_locations;
            $jobseeker->employment_status     = $request->employment_status;
            $jobseeker->willing_to_relocate   = $request->willing_to_relocate;
            $jobseeker->notice_period         = $request->notice_period;
            $jobseeker->expected_salary       = $request->expected_salary;
            $jobseeker->certifications        = $request->certifications;
            $jobseeker->languages_known       = $request->languages_known;

            $jobseeker->key_skills = $request->has('key_skills')
            ? implode(',', $request->input('key_skills'))
            : null;

            if ($request->hasFile('resume') && $request->file('resume')->isValid()) {
                $file            = $request->file('resume');
                $fileName        = time() . '_' . $file->getClientOriginalName(); 
                $destinationPath = public_path('resumes');                       
                $file->move($destinationPath, $fileName);                        
                $filenames = 'resumes/' . $fileName;                             
            } else {
                $filenames = '';
            }

            $jobseeker->resume_path = !empty($filenames) ? $filenames : $jobseeker->resume_path;

            if ($jobseeker->save()) {

                Toastr::success(__('update_successful'));

                return redirect()->route('my-profile');

            } else {

                Toastr::warning(__($e->getMessage()));

                return redirect()->back();

            }

        } catch (\Throwable $e) {
            Toastr::warning(__($e->getMessage()));

            return redirect()->back();
        }

    }

    public function studentupdateEditProfile(Request $request)
    {
        $validate = $request->validate([
            'school_name'   => 'required|string',
            'country_id'    => 'required|string',
            'state_id'      => 'required',
            'city_id'       => 'required',
            'current_class' => 'required',
            // 'specialization' => 'required',
        ]);
        $data = SchoolStudentForm::where('user_id', auth()->user()->id)->first();

        if ($data) {
            $data->school_name    = $request->school_name;
            $data->country        = $request->country_id;
            $data->state          = $request->state_id;
            $data->city           = $request->city_id;
            $data->current_class  = $request->current_class;
            $data->specialization = $request->specialization;
            $data->postal_code    = $request->postal_code;

            $data->save();

        }

        Toastr::success(__('update_successfully'));
        return redirect()->route('my-profile');

    }

    /**
     * end
     */
    public function school_student_form_store(Request $request)
    {
        $validate = $request->validate([
            'school_name'   => 'required|string',
            'country'       => 'required|string',
            'state'         => 'required',
            'city'          => 'required',
            'current_class' => 'required',
            // 'specialization' => 'required',
        ]);
        $new_update = SchoolStudentForm::where('user_id', auth()->user()->id)->first();
        if ($new_update) {
            $new_update->school_name    = $request->school_name;
            $new_update->country        = $request->country;
            $new_update->state          = $request->state;
            $new_update->city           = $request->city;
            $new_update->current_class  = $request->current_class;
            $new_update->specialization = $request->specialization;
            $new_update->postal_code    = $request->postal_code;
            $new_update->update();
        } else {
            $data                 = new SchoolStudentForm();
            $data->user_id        = $request->user_id;
            $data->school_name    = $request->school_name;
            $data->country        = $request->country;
            $data->state          = $request->state;
            $data->city           = $request->city;
            $data->current_class  = $request->current_class;
            $data->specialization = $request->specialization;
            $data->postal_code    = $request->postal_code;
            $data->save();
        }

        $user                  = User::where('id', auth()->user()->id)->first();
        $user->user_first_time = 1;
        $user->update();
        Toastr::success(__('Saved successfully'));
        return redirect()->route('my-profile');
    }

    //  public function college_student_form_store(Request $request)
    // {
    //      $validate = $request->validate([
    //         'school_name' => 'required|string',
    //         'country' => 'required|string',
    //         'state' => 'required',
    //         'city' => 'required',
    //          'class' => 'required',
    //         'stream' => 'required',
    //     ]);
    //      $new_update= CollegeStudentForm::where('user_id', auth()->user()->id)->first();
    //     if($new_update)
    //     {
    //      $new_update->school_name = $request->school_name;
    //     $new_update->country = $request->country;
    //     $new_update->state = $request->state;
    //      $new_update->city = $request->city;
    //     $new_update->class = $request->class;
    //     $new_update->stream = $request->stream;
    //     $new_update->update();
    //     }
    //     else
    //     {
    //      $data = new CollegeStudentForm ();
    //     $data->user_id = $request->user_id;
    //     $data->school_name = $request->school_name;
    //     $data->country = $request->country;
    //     $data->state = $request->state;
    //      $data->city = $request->city;
    //     $data->class = $request->class;
    //     $data->stream = $request->stream;
    //     $data->save();
    //     }

    //     $user = User::where('id', auth()->user()->id)->first();
    //     $user->user_first_time = 1;
    //     $user->update();
    //     Toastr::success(__('add_successful'));
    //     return redirect()->route('my-profile');
    // }

    public function college_student_form_store(Request $request)
    {
        $validatedData = $request->validate([
            'highest_qualification' => 'required|string|max:100',
            'graduation_year'       => 'required|digits:4|integer|min:1950|max:' . date('Y'),
            'university'            => 'required|string|max:255',
            'specialization'        => 'required|string|max:100',
            'employment_status'     => 'required|in:employed,unemployed,fresher',
            'preferred_job_roles'   => 'nullable|string|max:255',
            'preferred_industry'    => 'nullable|string|max:255',
            'preferred_locations'   => 'nullable|string|max:255',
            'key_skills'            => 'required|nullable|array',
            'key_skills.*'          => 'string|max:100',
            'languages_known'       => 'nullable|string|max:255',
            'resume'                => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'willing_to_relocate'   => 'required',
             'videoadd' => 'nullable|mimes:mp4,avi,mov,mkv|max:51200', // 50 MB
        ]);

         try {
        // Handle resume upload
        $filenames = '';
        if ($request->hasFile('resume') && $request->file('resume')->isValid()) {
            $file            = $request->file('resume');
            $fileName        = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('resumes');
            $file->move($destinationPath, $fileName);
            $filenames = 'resumes/' . $fileName;
        }

        $videofilenames='';
    
      if ($request->hasFile('videoadd') && $request->file('videoadd')->isValid()) {
        $file = $request->file('videoadd');

        // Init Vimeo client
        $vimeo = new Vimeo(
            env('VIMEO_CLIENT_ID'),
            env('VIMEO_CLIENT_SECRET'),
            env('VIMEO_ACCESS_TOKEN') // must include "upload" scope
        );

        try {
            // Upload to Vimeo
            $videoUri = $vimeo->upload($file->getPathname(), [
                'name'        => 'Jobseeker Intro',
                'description' => '',

            ]);

            // Get Vimeo link
            $videoData = $vimeo->request($videoUri . '?fields=link');
            $videofilenames = $videoData['body']['link'] ?? null;

        } catch (\Exception $e) {
            dd($e);
        }

    }
        
    
        // Check if profile exists; create new if not
        $profile = JobseekerProfile::firstOrNew(['user_id' => auth()->user()->id]);

        // Fill or update profile data
        $profile->highest_qualification = $request->highest_qualification;
        $profile->graduation_year       = $request->graduation_year;
        $profile->university            = $request->university;
        $profile->specialization        = $request->specialization;
        $profile->employment_status     = $request->employment_status;
        $profile->work_experience       = $request->work_experience;
        $profile->current_job_title     = $request->current_job_title;
        $profile->current_company       = $request->current_company;
        $profile->preferred_job_roles   = $request->preferred_job_roles;
        $profile->preferred_industry    = $request->preferred_industry;
        $profile->preferred_locations   = $request->preferred_locations;
        $profile->key_skills            = implode(',', $request->key_skills ?? []);
        $profile->languages_known       = $request->languages_known;
        $profile->certifications        = $request->certifications;
        $profile->willing_to_relocate   = $request->willing_to_relocate;
        $profile->notice_period         = $request->notice_period ?? '';
        $profile->expected_salary       = $request->expected_salary;

        if ($filenames !== '') {
            $profile->resume_path = $filenames;
        }

        if ($videofilenames !== '') {
            $profile->video_path = $videofilenames;
        }

        $profile->save();

        // Update user flag
        $user                  = auth()->user();
        $user->user_first_time = 1;
        $user->save();

        Toastr::success(__('Saved successfully'));
        return redirect()->route('my-profile');
         } catch (\Exception $e) {
            dd($e);
        }
    }

    public function qanswer(Request $request)
    {
        $activeClassId   = $request->integer('class');
        $activeSubjectId = $request->integer('subject');
        $activeTopicId   = $request->integer('topic');

        // all classes
        $classes = Classroom::orderBy('id', 'desc')->get(['id', 'name']);

        // subjects grouped by class
        $subjects = ClassSubject::orderBy('name')
            ->get(['id', 'name', 'classroom_id'])
            ->groupBy('classroom_id');

                             // ✅ topics filtered
        $topics = collect(); // empty by default
        if ($activeClassId && ! $activeSubjectId) {
            // if only class is selected → load topics for that class
            $topics = Topic::where('classroom_id', $activeClassId)
                ->orderBy('name')
                ->get(['id', 'name']);
        } elseif ($activeClassId && $activeSubjectId) {
            // if class + subject selected → load topics for that subject
            $topics = Topic::where('classroom_id', $activeClassId)
                ->where('class_subject_id', $activeSubjectId)
                ->orderBy('name')
                ->get(['id', 'name']);
        }

        // build Q&A query
        $qaQuery = QuestionAnswer::with([
            'classrooms:id,name',
            'subjects:id,name',
            'topics:id,name',
        ])->latest();

        if ($activeClassId) {
            $qaQuery->whereHas('classrooms', fn($q) =>
                $q->where('classrooms.id', $activeClassId)
            );
        }

        if ($activeSubjectId) {
            $qaQuery->whereHas('subjects', fn($q) =>
                $q->where('class_subjects.id', $activeSubjectId)
            );
        }

        if ($activeTopicId) {
            $qaQuery->whereHas('topics', fn($q) =>
                $q->where('topics.id', $activeTopicId)
            );
        }

        $questions = $qaQuery->paginate(10)->withQueryString();

        // subjects list for sidebar
        $subjectListForSelectedClass = $activeClassId
        ? ClassSubject::where('classroom_id', $activeClassId)->orderBy('name')->get(['id', 'name'])
        : collect();

        return view('frontend.profile.archive360.questionanswer', [
            'classes'                     => $classes,
            'subjectsByClass'             => $subjects,
            'questions'                   => $questions,
            'activeClassId'               => $activeClassId,
            'activeSubjectId'             => $activeSubjectId,
            'activeTopicId'               => $activeTopicId,
            'subjectListForSelectedClass' => $subjectListForSelectedClass,
            'topics'                      => $topics, // ✅ only filtered topics
        ]);
    }

    public function getSubjects(Request $request)
    {
        $subjects = ClassSubject::whereIn('classroom_id', $request->classes)->get();
        return response()->json($subjects);
    }

    public function getQuestions(Request $request)
    {
        $questions = QuestionAnswer::whereHas('classrooms', fn($q) => $q->whereIn('classroom_id', $request->classes))
            ->when($request->subjects, fn($q) => $q->whereHas('subjects', fn($s) => $s->whereIn('class_subject_id', $request->subjects)))
            ->with('subjects', 'classrooms')
            ->get();

        return response()->json($questions);
    }

    public function show(Request $request, $slug)
    {
        $qa              = QuestionAnswer::with(['classrooms', 'subjects', 'topics'])->where('slug', $slug)->first();
        $classes         = Classroom::all();
        $subjectsByClass = ClassSubject::all()->groupBy('classroom_id');

        $activeClassId   = $request->get('class') ?? $qa->classrooms->first()->id ?? null;
        $activeSubjectId = $request->get('subject') ?? $qa->subjects->first()->id ?? null;
        $activeTopicId   = $request->get('topic') ?? $qa->topics->first()->id ?? null;

        $topics = collect();
        if ($activeSubjectId) {
            $topics = Topic::whereJsonContains('class_subject_id', $activeSubjectId)->get();
        }

        // Related questions → same class/subject/topic
        $related = QuestionAnswer::whereHas('classrooms', function ($q) use ($qa) {
            $q->whereIn('classrooms.id', $qa->classrooms->pluck('id'));
        })
            ->where('id', '!=', $qa->id)
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.profile.archive360.answershow', compact('qa',
            'classes',
            'subjectsByClass',
            'topics',
            'activeClassId',
            'activeSubjectId',
            'activeTopicId',
            'related'
        ));
    }

    public function servertimenow()
{
    return response()->json([
        'server_time' => now()->timestamp,
        'formatted'   => now()->format('d M Y, h:i A'),
    ]);
}


}
