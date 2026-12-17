<?php
namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Industry;
use App\Models\Interviewquery;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\State;
use App\Models\User;
use App\Repositories\CourseRepository;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use App\Models\RescheduleRequest;
use App\Models\InterviewConfirmation;
use App\Models\Telinterviewrescedule;
use Illuminate\Support\Facades\DB;
use Brian2694\Toastr\Facades\Toastr;


class JobUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    protected $course;

    public function __construct(CourseRepository $course)
    {
        $this->course = $course;
        //        $this->recent_view_repository = $recent_view_repository;
    }

    public function index(Request $request)
    {
        $query = JobPost::where('status', true)->where('application_deadline', '>=', Carbon::now());

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%$search%");
        }

        if ($location = $request->input('location')) {
            $query->where('location', $location);
        }

        if ($industry = $request->input('industry')) {
            $query->where('industry', $industry);
        }

        if ($jobType = $request->input('job_type')) {
            $query->where('job_type', $jobType);
        }

        $jobs          = $query->latest()->paginate(10);
        $industries    = Industry::orderBy('name')->get();
        $appliedJobIds = [];
        if (auth()->check()) {
            $appliedJobIds = JobApplication::where('user_id', auth()->id())
                ->pluck('job_id')
                ->toArray();
        }

        $related_courses = $this->course->activeCourses([
            'paginate' => 5,
            'related'  => 1,
        ]);

        return view('frontend.job.userjob', [
            'jobs'            => $jobs,
            'locations'       => JobPost::select('location')->distinct()->pluck('location'),
            'industries'      => $industries,
            'appliedJobIds'   => $appliedJobIds,
            'related_courses' => $related_courses,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $job       = JobPost::find($id);
        $udata     = Auth::user();
        $countries = Country::where('status', 1)->get();
        $states    = State::where('country_id', auth()->user()->country_id)->get();
        $cities    = City::where('state_id', auth()->user()->state_id)->get();

        return view('frontend.job.apply', compact('job', 'udata', 'countries', 'states', 'cities'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {
        $job = JobPost::find($id);
        $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'email'        => 'required|email|max:255',
            'address'      => 'required|string|max:255',
            'address2'     => 'required|string|max:255',
            'country_id'   => 'required|integer',
            'state_id'     => 'required|integer',
            'city_id'      => 'required|integer',
            'postal_code'  => 'required|string|max:20',
            'resume'       => 'required|file|mimes:pdf,doc,docx|max:2048',
            'cover_letter' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $user = new JobApplication();

        // Handle Resume Upload
        if ($request->hasFile('resume')) {
            $resumePath   = $request->file('resume')->store('uploads/resumes', 'public');
            $user->resume = $resumePath;
        }

        // Handle Cover Letter Upload
        if ($request->hasFile('cover_letter')) {
            $coverLetterPath    = $request->file('cover_letter')->store('uploads/cover_letters', 'public');
            $user->cover_letter = $coverLetterPath;
        }

        // Update User Details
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
        $user->job_id      = $id;
        $user->user_id     = Auth::user()->id;

        $user->save();

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = env('MAIL_PORT');

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->isHTML(true);
            $mail->Subject = 'New Job Application Received';

            // Email body content
            $body = "
        <p>Hello Admin,</p>

        <p>A new job application has been submitted on <strong>" . config('app.name') . "</strong>.</p>

        <p><strong>Applicant Details:</strong></p>
        <ul>
            <li><strong>Name:</strong> " . htmlspecialchars($user->first_name . ' ' . $user->last_name) . "</li>
            <li><strong>Email:</strong> " . htmlspecialchars($user->email) . "</li>
            <li><strong>Applied For:</strong> " . htmlspecialchars($job->title) . "</li>
        </ul>

        <p>You can view this application in your admin dashboard.</p>

        <p>Regards,<br>The System</p>
    ";

            $mail->Body = $body;

            // Get all admin users
            $admins = User::where('role_id', 1)->pluck('email');

            foreach ($admins as $adminEmail) {
                $mail->addAddress($adminEmail);
            }

            $mail->send();
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            \Log::error("Admin job application email failed: " . $mail->ErrorInfo);
        }

        return redirect()->route('all-jobs.index')->with('success', 'Thank you for applying. We will reach out to you shortly.');
    }

    public function applyJob(Request $request, $id)
    {

        $job = JobPost::findOrFail($id);

        $user_id     = $request->user_id;
        $userDetails = User::findOrFail($user_id);

        // Prevent duplicate application
        $alreadyApplied = JobApplication::where('job_id', $job->id)
            ->where('user_id', $user_id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()->route('all-jobs.index')
                ->with('error', 'You have already applied for this job.');
        }

        $application = new JobApplication();

        // Copy user details into application
        $application->first_name  = $userDetails->first_name;
        $application->last_name   = $userDetails->last_name;
        $application->phone       = $userDetails->phone;
        $application->email       = $userDetails->email;
        $application->address     = $userDetails->address;
        $application->address2    = $userDetails->address2;
        $application->country_id  = $userDetails->country_id;
        $application->state_id    = $userDetails->state_id;
        $application->city_id     = $userDetails->city_id;
        $application->postal_code = $userDetails->postal_code;

        $application->job_id  = $job->id;
        $application->user_id = $user_id;

        $application->save();

        sendJobNotification(
            $user_id,
            'Job Application Submitted',
            'You have successfully applied for the job: ' . $job->title
        );

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = env('MAIL_PORT');

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->isHTML(true);
            $mail->Subject = 'New Job Application Received';

            // Email body content
            $body = "
                <p>Hello Admin,</p>

                <p>A new job application has been submitted on <strong>" . config('app.name') . "</strong>.</p>

                <p><strong>Applicant Details:</strong></p>
                <ul>
                    <li><strong>Name:</strong> " . htmlspecialchars($user->first_name . ' ' . $user->last_name) . "</li>
                    <li><strong>Email:</strong> " . htmlspecialchars($user->email) . "</li>
                    <li><strong>Applied For:</strong> " . htmlspecialchars($job->title) . "</li>
                </ul>

                <p>You can view this application in your admin dashboard.</p>

                <p>Regards,<br>The System</p>
            ";

            $mail->Body = $body;

            // Get all admin users
            $admins = User::where('role_id', 1)->pluck('email');

            foreach ($admins as $adminEmail) {
                $mail->addAddress($adminEmail);
            }

            $mail->send();
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            \Log::error("Admin job application email failed: " . $mail->ErrorInfo);
        }

        return redirect()->back()->with('success', 'Thank you for applying. We will reach out to you shortly.');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $job        = JobPost::find($id);
        $industries = Industry::orderBy('name')->get();
        $appliedJobIds = [];
        if (auth()->check()) {
            $appliedJobIds = JobApplication::where('user_id', auth()->id())
                ->pluck('job_id')
                ->toArray();
        }
        if (auth()->check()) {
            $jobApp = JobApplication::where('job_id', $id)->where('user_id', Auth::user()->id)->first();
        } else {
            $jobApp = [];
        }
        return view('frontend.job.show', compact('job', 'industries', 'jobApp', 'appliedJobIds'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

   public function jobapplication(Request $request)
{
      try {
    $userId = auth()->id();

    $routeName = $request->route()->getName();
   
    $appliedjob = JobApplication::with('job')
        ->where('user_id', $userId)
        ->whereHas('job') // ✅ skip broken relations
        ->paginate(10, ['*'], 'appliedjob_page');

    $appliedJobIds = JobApplication::where('user_id', $userId)
        ->pluck('job_id')
        ->filter() // remove nulls
        ->toArray();

    $interviewScheduleJob = JobApplication::with([
        'interview', 'job', 'reschedule', 'interviewconfirm', 'telreschedule'
    ])
    ->join('interviews', 'interviews.application_id', '=', 'job_applications.id')
    ->where('interviews.user_id', $userId)
    ->whereHas('interview')
    ->select('job_applications.*', DB::raw("
        LEAST(
            COALESCE(interviews.scheduled_time, '9999-12-31 23:59:59'),
            COALESCE(interviews.telephonic_interview, '9999-12-31 23:59:59')
        ) as earliest_interview
    "))
    ->orderBy('earliest_interview', 'asc')
    ->paginate(10, ['*'], 'interviews_page');

    // 🟢 Upcoming Online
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
    ->paginate(10, ['*'], 'page_upcoming_online');




// 🔴 Expired Online
$expiredOnline = JobApplication::with(['interview', 'job', 'reschedule', 'interviewconfirm'])
    ->join('interviews', 'interviews.application_id', '=', 'job_applications.id')
    ->where('interviews.user_id', $userId)
    ->whereNotNull('interviews.scheduled_time')
    ->where('interviews.scheduled_time', '<', now()->subMinutes(10))
    ->orderBy('interviews.scheduled_time', 'desc')
    ->select('job_applications.*')
    ->paginate(10, ['*'], 'page_expired_online');

// 📞 Upcoming Telephonic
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
    ->paginate(10, ['*'], 'page_upcoming_telephonic');


// ☎️ Expired Telephonic
$expiredTelephonic = JobApplication::with(['interview', 'job', 'telreschedule', 'interviewconfirm'])
    ->join('interviews', 'interviews.application_id', '=', 'job_applications.id')
    ->where('interviews.user_id', $userId)
    ->whereNotNull('interviews.telephonic_interview')
    ->where('interviews.telephonic_interview', '<', now())
    ->orderBy('interviews.telephonic_interview', 'desc')
    ->select('job_applications.*')
    ->paginate(10, ['*'], 'page_expired_telephonic');


    $jobs = JobPost::where('status', true)
        ->where('application_deadline', '>=', Carbon::now())
        ->whereNotIn('id', $appliedJobIds)
        ->paginate(10, ['*'], 'jobs_page');

    $intqueries = Interviewquery::where('user_id', $userId)
        ->get()
        ->groupBy('job_id');

    return view('frontend.job.jobapplication', [
        'appliedjob' => $appliedjob ?? collect(),
        'jobs' => $jobs ?? collect(),
        'interviewScheduleJob' => $interviewScheduleJob ?? collect(),
        'intqueries' => $intqueries ?? collect(),
        'routeName' => $routeName,
         'upcomingOnline' => $upcomingOnline,
         'expiredOnline' => $expiredOnline,
          'upcomingTelephonic' => $upcomingTelephonic,
         'expiredTelephonic' => $expiredTelephonic,
    ]);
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


    public function querystore(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:1000',
        ]);
         $job = JobPost::findOrFail($request->job_id);
        
         if ($job) {
    Interviewquery::create([
        'user_id'    => auth()->id(),
        'job_id'     => (int) $request->job_id,
        'company_id' => $job->company_name,
        'query'      => $request->input('query'), 
    ]);
} else {
    dd('That job not available in system');
}

        if ($request->ajax()) {
        return response()->json(['success' => 'Your query has been submitted successfully.']);
    }

    return redirect()->back()->with('success', 'Your query has been submitted successfully.');
    }

public function byJob($jobId)
{
    $queries = Interviewquery::with('user') // eager load user relation
        ->where('user_id', auth()->id())
        ->where('job_id', $jobId)
        ->orderBy('created_at', 'desc')
        ->get();

    // Transform data for JSON
    $data = $queries->map(function ($q) {
        return [
            'query'      => $q->query,
            'created_at' => $q->created_at->format('d M Y h:i A'),
            'username'   => $q->user->name ?? ($q->user->first_name . ' ' . $q->user->last_name),
        ];
    });

    return response()->json($data);
}

public function reschedulestore(Request $request)
    {

        $request->validate([
            'job_id'         => 'required|integer',
            'preferred_date' => 'required',
            'preferred_time' => 'required',
            'reason'         => 'required|string|max:1000',
        ]);

        RescheduleRequest::create([
            'user_id'        => auth()->id(),
            'job_id'         => $request->job_id,
            'preferred_date' => $request->preferred_date,
            'preferred_time' => $request->preferred_time,
            'reason'         => $request->reason,
             'status'         => 0,
        ]);

        return redirect()->back()->with('success', 'Your reschedule request has been submitted.');
    }

    public function telreschedulestore(Request $request)
    {

        $request->validate([
            'job_id'         => 'required|integer',
            'preferred_date' => 'required',
            'preferred_time' => 'required',
            'reason'         => 'required|string|max:1000',
        ]);

        Telinterviewrescedule::create([
            'user_id'        => auth()->id(),
            'job_id'         => $request->job_id,
            'preferred_date' => $request->preferred_date,
            'preferred_time' => $request->preferred_time,
            'reason'         => $request->reason,
             'status'         => 0,
        ]);

        return redirect()->back()->with('success', 'Your reschedule request has been submitted.');
    }

 public function confirmationstore(Request $request)
    {
        $request->validate([
            'job_id'       => 'required|integer|exists:job_posts,id',
            'availability' => 'required|in:yes,no',
        ]);

        InterviewConfirmation::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'job_id'  => $request->job_id,
            ],
            [
                'availability' => $request->availability,
            ]
        );

        return redirect()->back()->with('success', 'Your interview availability has been saved.');
    }

}
