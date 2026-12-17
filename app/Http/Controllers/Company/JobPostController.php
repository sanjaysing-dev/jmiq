<?php
namespace App\Http\Controllers\Company;

use App\DataTables\CompanyJobDataTable;
use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\Resume;
use App\Models\Test;
use App\Models\User;
use App\Models\JobseekerProfile;
use App\Models\CompanyDetails;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Interviewquery;
use App\Models\RescheduleRequest;
use App\Models\CompanyInterview;
use App\Models\Telinterviewrescedule;
use App\Models\FeedbackInterview;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;

class JobPostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(CompanyJobDataTable $dataTable)
    {
        $user = auth()->user();
        $company = CompanyDetails::where('user_id', $user->id)->first();

        if (!$company) {
            abort(404, 'Company not found');
        }

        return $dataTable
            ->with('company_name', $company->company_name)
            ->render('backend.company.jobs.index');
    }


    public function dashboard(Request $request){
        $user    = auth()->user();
        $company = CompanyDetails::where('user_id', $user->id)->first();

    if (!$company) {
        abort(404, 'Company not found');
    }

    // latest 5 jobs only
    $latestJobs = JobPost::where('company_name', $company->company_name)
        ->latest()
        ->take(5)
        ->get();
        $user_id = $user->id ;
        $company =  CompanyDetails::where('user_id', $user_id)->first();
        $companydata = CompanyDetails::where('user_id', auth()->id())->first();
        $companyName = $companydata->company_name;
        
        $resumedata = Resume::where('type', 'basic')->first();
        $resumeTemplateImg = ($resumedata && $resumedata->image) ? $resumedata->image : '';

        $applications = JobApplication::with(['user', 'job', 'interview','querydata','reschedule','interviewconfirm','telreschedule'])
            ->whereHas('job', function ($query) use ($companyName) {
                $query->where('company_name', $companyName);
            })
            ->join('job_posts', 'job_applications.job_id', '=', 'job_posts.id')
            ->orderBy('job_posts.title', 'asc')
            ->select('job_applications.*'); // avoid column conflicts

        // ✅ Filter by applicant email
        if ($request->filled('email')) {
            $applications->whereHas('user', function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
        }

        // ✅ Filter by job title
        if ($request->filled('job_title')) {
            $applications->whereHas('job', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->job_title . '%');
            });
        }

        // ✅ Filter by applied date
        if ($request->filled('applied_on')) {
            $applications->whereDate('created_at', $request->applied_on);
        }
        
        $applications = $applications->latest()->take(5)->get();

        // Get all recordings
        $files = collect(Storage::disk('public')->files('recordings'));

        // Add matched recordings to each application
        $applications->map(function ($application) use ($files) {
            $roomId = optional($application->interview)->room_id;

            if ($roomId) {
                $matchingFiles = $files->filter(function ($file) use ($roomId) {
                    return Str::startsWith(basename($file), 'interview-' . $roomId . '_');
                });

                // Add to application object
                $application->recordings = $matchingFiles->map(function ($file) {
                    return [
                        'path'     => Storage::disk('public')->path($file),
                        'relative' => 'storage/app/public/' . $file,
                        'url'      => url('storage/app/public/' . $file),
                        'name'     => basename($file),
                    ];
                });
            } else {
                $application->recordings = collect();
            }

            return $application;
        });
        return view('backend.company.dashboard', compact('company', 'user', 'applications','resumeTemplateImg', 'latestJobs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user    = auth()->user();
        $user_id = $user->id ;
        $company =  CompanyDetails::where('user_id', $user_id)->first();
        $company_name = $company->company_name;
        $industries = Industry::orderBy('name')->get();
        return view('backend.company.jobs.create', compact('industries', 'company_name'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validateJob($request);

        JobPost::create($request->all());

        Toastr::success(__('Job create successful'));

        return redirect()->route('company.jobs.index')->with('success', 'Jobs create successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function jobListUser()
    {
        $user = auth()->user();
        $company = CompanyDetails::where('user_id', $user->id)->firstOrFail();

        $job_ids = JobPost::where('company_name', $company->company_name)
            ->pluck('id')
            ->toArray();

        $applications = JobApplication::with(['user', 'job','querydata','reschedule','interviewconfirm'])
            ->whereIn('job_id', $job_ids)
            ->latest()
            ->paginate(10);
        

        return view('backend.company.jobs.joblistuser', compact('applications'));
    }

    public function userAppliedList(Request $request)
    {
        $companydata = CompanyDetails::where('user_id', auth()->id())->first();
        $companyName = $companydata->company_name;
        
        $resumedata = Resume::where('type', 'basic')->first();
        $resumeTemplateImg = ($resumedata && $resumedata->image) ? $resumedata->image : '';

        $applications = JobApplication::with(['user', 'job', 'interview','interview.feedback','querydata','reschedule','interviewconfirm','telreschedule'])
            ->whereHas('job', function ($query) use ($companyName) {
                $query->where('company_name', $companyName);
            })
            ->join('job_posts', 'job_applications.job_id', '=', 'job_posts.id')
            ->orderBy('job_posts.title', 'asc')
            ->select('job_applications.*'); 

        // ✅ Filter by applicant email
        if ($request->filled('email')) {
            $applications->whereHas('user', function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
        }
        $companydata = CompanyDetails::where('user_id', auth()->id())->first();
        $companyName = $companydata->company_name ?? null;

        $jobTitles = JobPost::where('company_name', $companyName)
                    ->select('title')
                    ->groupBy('title')
                    ->pluck('title');


        // ✅ Filter by job title
        if ($request->filled('job_title')) {
        $applications->whereHas('job', function ($q) use ($request) {
            $q->where('title', $request->job_title);
        });
    }

        // ✅ Filter by applied date
        if ($request->filled('applied_on')) {
            $applications->whereDate('created_at', $request->applied_on);
        }

        $applications = $applications->latest()->paginate(10);

        // Get all recordings
        $files = collect(Storage::disk('public')->files('recordings'));

        // Add matched recordings to each application
        $applications->map(function ($application) use ($files) {
            $roomId = optional($application->interview)->room_id;

            if ($roomId) {
                $matchingFiles = $files->filter(function ($file) use ($roomId) {
                    return Str::startsWith(basename($file), 'interview-' . $roomId . '_');
                });

                // Add to application object
                $application->recordings = $matchingFiles->map(function ($file) {
                    return [
                        'path'     => Storage::disk('public')->path($file),
                        'relative' => 'storage/app/public/' . $file,
                        'url'      => url('storage/app/public/' . $file),
                        'name'     => basename($file),
                    ];
                });
            } else {
                $application->recordings = collect();
            }

            return $application;
        });
       

        return view('backend.company.jobs.joblistuser', compact('applications','resumeTemplateImg', 'jobTitles'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(JobPost $job)
    {
        $industries = Industry::all();
        return view('backend.company.jobs.edit', compact('job', 'industries'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, JobPost $job)
    {
        $request->validate([
            'title'                => 'required|string|max:255',
            'description'          => 'required',
            'company_name'         => 'required|string|max:255',
            'job_type'             => 'required|in:Full-time,Part-time,Intern',
            'salary_range'         => 'nullable|string|max:100',
            'location'             => 'required|string|max:255',
            'industry'             => 'required|exists:industries,id',
            'experience_required'  => 'nullable|string|max:100',
            'application_deadline' => 'nullable|date',
            'contact'              => [
                'required',
                'string',
                'regex:/^((mailto:)?[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+)|(https?:\/\/[^\s]+)$/',
            ],
            'status'               => 'boolean',
             'instruction'          =>'nullable|string',
        ]);

        $job->update([
            'title'                => $request->title,
            'description'          => $request->description,
            'company_name'         => $request->company_name,
            'job_type'             => $request->job_type,
            'salary_range'         => $request->salary_range,
            'location'             => $request->location,
            'industry'             => $request->industry,
            'experience_required'  => $request->experience_required,
            'application_deadline' => $request->application_deadline,
            'contact'              => $request->contact,
            'status'               => $request->has('status'),
             'instruction'          => $request->instruction,
        ]);

        Toastr::success(__('update_successful'));
        return redirect()->route('company.jobs.index')->with('success', 'Jobs updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        $job = JobPost::findOrFail($id);
        $job->delete();
        return response()->json([
        'status'  => 'success',
        'message' => __('Job deleted successfully.')
    ]);
    }

    protected function validateJob(Request $request, $id = null)
    {
        $rules = [
            'title'                => 'required|string|min:5',
            'description'          => 'required|string|min:20',
            'company_name'         => 'required|string',
            'job_type'             => 'required|in:Full-time,Part-time,Intern',
            'salary_range'         => 'nullable|string',
            'location'             => 'required|string',
            'industry'             => 'required|string',
            'experience_required'  => 'nullable|string',
            'application_deadline' => 'required|date|after:today',
            'contact'              => [
                'required',
                'string',
                'regex:/^((mailto:)?[a-zA-Z0-9_.+-]+@[a-zA-Z0-9-]+\.[a-zA-Z0-9-.]+)|(https?:\/\/[^\s]+)$/',
            ],
            'status'               => 'required|boolean',
        ];

        Validator::make($request->all(), $rules, [
            'title.required'             => 'The job title is required.',
            'description.min'            => 'Job description must be at least 20 characters.',
            'application_deadline.after' => 'The application deadline must be a future date.',
        ])->validate();
    }

    public function changeStatus(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:job_applications,id',
            'status' => 'required|in:accepted,rejected',
        ]);

        $application = JobApplication::findOrFail($request->application_id);
        $job_id = $application->job_id;

        $application->status = $request->status;
        $application->save();

        $user = auth()->user();
        $company = CompanyDetails::where('user_id', $user->id)->first();

        $jobUrl = url('all-jobs-list/' . $job_id);
        $jobLinkHtml = ' <a href="' . $jobUrl . '" target="_blank" style="color:#0d6efd; text-decoration:underline;">Click here to view job</a>';

        if (isset($company->id)) {
            if ($request->status === 'accepted') {
                sendJobNotification(
                    $application->user_id,
                    'Profile Accepted',
                    'Congratulations! Your profile has been accepted by the recruiter (' 
                    . $company->company_name . '). Please check your job details here: ' . $jobLinkHtml
                );
            } elseif ($request->status === 'rejected') {
                sendJobNotification(
                    $application->user_id,
                    'Profile Not Selected',
                    'Unfortunately, your profile was not selected by the recruiter (' 
                    . $company->company_name . '). We encourage you to apply for other opportunities.'
                );
            }
        } else {
            if ($request->status === 'accepted') {
                sendJobNotification(
                    $application->user_id,
                    'Profile Accepted',
                    'Congratulations! Your profile has been accepted by the recruiter. '
                    . 'Please check your job details here: ' . $jobLinkHtml
                );
            } elseif ($request->status === 'rejected') {
                sendJobNotification(
                    $application->user_id,
                    'Profile Not Selected',
                    'Unfortunately, your profile was not selected by the recruiter. Keep applying for more opportunities.'
                );
            }
        }

        return response()->json([
            'message' => 'Application status updated to ' . ucfirst($request->status),
        ]);
    }


    public function comments(Request $request){        
        $request->validate([
            'application_id' => 'required|exists:job_applications,id',
            'comment' => 'required',
        ]);

        $application = JobApplication::findOrFail($request->application_id);
        $application->comments = $request->comment;
        $application->save();

        return redirect()->back()->with('success', 'Comments added successfully.');

    }
    public function downloadResume($id)
    {
        $application = JobApplication::findOrFail($id);

        if ($application->resume && Storage::disk('public')->exists($application->resume)) {
            return Storage::disk('public')->download($application->resume);
        }

        return back()->with('error', __('Resume not found.'));
    }

    public function viewResume($id)
    {
    
        $application = JobseekerProfile::where(['user_id'=>$id])->orderBy('id','asc')->first();
        
        if ($application->resume_path) {
            
             $path = public_path($application->resume_path);
            $extension = pathinfo($path, PATHINFO_EXTENSION);

            $mimeType = \Illuminate\Support\Facades\File::mimeType($path);
            return response()->file($path, [
                'Content-Type' => $mimeType,
            ]);
        }

    }


    public function downloadPortfolio($id)
    {
        $application = JobApplication::findOrFail($id);

        if ($application->cover_letter && Storage::disk('public')->exists($application->cover_letter)) {
            return Storage::disk('public')->download($application->cover_letter);
        }

        return back()->with('error', __('Portfolio not found.'));
    }
    

    public function industry(Request $request)
    {
        $search = $request->input('q'); // Select2 sends 'q' by default

        $query = Industry::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $industries = $query->get();

        return response()->json($industries->map(function ($industry) {
            return [
                'id' => $industry->id,
                'name' => $industry->name,
            ];
        }));
    }


    public function show($job_id, $user_id)
{
    // Get all queries for this job + user
    $queries = Interviewquery::with('user')
        ->where('job_id', $job_id)
        ->where('user_id', $user_id)
        ->orderBy('created_at', 'asc')
        ->get();

    $job = JobPost::findOrFail($job_id);

    return view('backend.company.jobs.query_page', compact('queries', 'job', 'user_id'));
}

public function reply(Request $request)
{
    $request->validate([
        'job_id'  => 'required|integer|exists:job_posts,id',
        'user_id' => 'required|integer|exists:users,id',
        'reply'   => 'required|string|max:1000',
    ]);

    // Store reply as a new record (or in a replies table if you prefer)
    Interviewquery::create([
        'user_id'    => $request->user_id,   // still belongs to same user
        'job_id'     => $request->job_id,
        'company_id' => auth()->id(),        // logged in company/admin
        'query'      => '[Company Reply] ' . $request->reply,
    ]);

    return back()->with('success', 'Reply submitted successfully.');
}

public function rescheduleupdate(Request $request)
    {
        $request->validate([
            'reschedule_id' => 'required|integer|exists:reschedule_requests,id',
            'action'        => 'required|in:accept,reject',
        ]);

        $reschedule = RescheduleRequest::findOrFail($request->reschedule_id);

        if ($request->action === 'accept') {
            // ✅ Update interview scheduled_time
            $interview = CompanyInterview::where('job_id', $reschedule->job_id)
                ->where('user_id', $reschedule->user_id)
                ->first();

            if ($interview) {
                if(isset($interview->scheduled_time)){
                 $interview->scheduled_time = $reschedule->preferred_date . ' ' . $reschedule->preferred_time;
                }
                $interview->save();
            }

            // Optional: mark reschedule as accepted
            $reschedule->status = 2;
            $reschedule->save();

            return back()->with('success', 'Interview rescheduled successfully.');
        }

        if ($request->action === 'reject') {
            $reschedule->status = 1;
            $reschedule->save();

            return back()->with('error', 'Reschedule request was rejected.');
        }
    }

    public function telrescheduleupdate(Request $request)
    {
        $request->validate([
            'reschedule_id' => 'required|integer|exists:telinterviewrescedules,id',
            'action'        => 'required|in:accept,reject',
        ]);

        $reschedule = Telinterviewrescedule::findOrFail($request->reschedule_id);

        if ($request->action === 'accept') {
            // ✅ Update interview scheduled_time
            $interview = CompanyInterview::where('job_id', $reschedule->job_id)
                ->where('user_id', $reschedule->user_id)
                ->first();

            if ($interview) {
                if(isset($interview->telephonic_interview)){
                 $interview->telephonic_interview = $reschedule->preferred_date . ' ' . $reschedule->preferred_time;
                }
                $interview->save();
            }

            // Optional: mark reschedule as accepted
            $reschedule->status = 2;
            $reschedule->save();

            return back()->with('success', 'Interview rescheduled successfully.');
        }

        if ($request->action === 'reject') {
            $reschedule->status = 1;
            $reschedule->save();

            return back()->with('error', 'Reschedule request was rejected.');
        }
    }

    public function feedbackinterview(Request $request, $roomId)
{
    
    
    $roomId = (string) $roomId;

    $feedbacks = FeedbackInterview::with(['sender'])
        ->where('room_id', $roomId)
        ->orderBy('created_at', 'asc')
        ->get();

    if ($feedbacks->isEmpty()) {
    return back()->with('error', 'No feedback found for this room.');
}


    // Pass to view
     return view('backend.admin.jobs.feedbackinterview', [
        'roomId' => $roomId,
        'feedbacks' => $feedbacks,
    ]);
}

    public function downloadScore($candidate_id="", $test_id=""){
    
    $userId = $candidate_id; 
    $testId = $test_id; 
    
    $test = Test::find($testId);
    $user = User::find($userId);

    $userName = $user ? ($user->first_name . ' ' . $user->last_name) : '';
    $testName = $test ? $test->title : '';


    $answers = DB::table('test_answers as ta')
    ->join('manage_questions as mq', 'ta.question_id', '=', 'mq.id')
    ->leftJoin('manage_question_options as mqo', function($join) {
        $join->on('mq.id', '=', 'mqo.question_id')
             ->where('mqo.is_correct', 1);
    })
    ->where('ta.user_id', $userId)
    ->where('ta.test_id', $testId)
    ->select(
        'mq.id as question_id',
        'mq.question_text',
        'mq.type',
        'mq.marks as question_marks',
        'ta.marks as given_marks',
        'ta.selected_option',
        'mqo.option_text as correct_option',
        DB::raw("CASE 
                    WHEN LOWER(mq.type) = 'mcq'
                         AND ta.selected_option COLLATE utf8mb4_unicode_ci = mqo.option_text COLLATE utf8mb4_unicode_ci
                    THEN mq.marks
                    ELSE 0
                 END AS auto_marks")
    )
    ->get();
    
        // 2. Load the Blade view and pass the data
        $pdf = Pdf::loadView('backend.company.score', compact('answers', 'userName', 'testName'));

        return $pdf->download('score-report-' . $testId . '.pdf');
        


        
    }

}
