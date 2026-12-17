<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\JobDataTable;
use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Models\JobApplication;
use App\Models\JobPost;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\CompanyDetails;
use App\DataTables\JobApplicationDataTable;
use Str;
use App\Models\Resume;
use App\Models\FeedbackInterview;

class JobPostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(JobDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.jobs.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $industries = Industry::orderBy('name')->get();
        $cDetails=CompanyDetails::all();
        return view('backend.admin.jobs.create', compact('industries','cDetails'));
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

        return redirect()->route('jobs.index')->with('success', 'Jobs create successfully.');
    }

    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
//   public function jobListUser(JobApplicationDataTable $dataTable)
// {
//     $jobs = JobPost::orderBy('title')->pluck('title', 'id'); // for dropdown
//     $selectedJobId = request('job_id'); // if redirected from applications count
//     return $dataTable->render('backend.admin.jobs.joblistuser', compact('jobs', 'selectedJobId'));
// }


    public function jobListUser(Request $request)
    {
        // Default resume template image
     $resumedata = Resume::where('type', 'basic')->first();
        $resumeTemplateImg = ($resumedata && $resumedata->image) ? $resumedata->image : '';
        // ✅ Admin gets ALL applications (no company filter)
        $applications = JobApplication::with(['user', 'job', 'interview','querydata','reschedule','interviewconfirm','telreschedule'])
            ->join('job_posts', 'job_applications.job_id', '=', 'job_posts.id')
            ->orderBy('job_posts.title', 'asc')
            ->select('job_applications.*');

        // ✅ Filters (email, job title, applied date)
        if ($request->filled('email')) {
            $applications->whereHas('user', function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
        }

        if ($request->filled('job_title')) {
            $applications->whereHas('job', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->job_title . '%');
            });
        }

        if ($request->filled('applied_on')) {
            $applications->whereDate('job_applications.created_at', $request->applied_on);
        }

        $applications = $applications->latest()->paginate(10);

        $jobTitles = JobPost::select('title')
                    ->groupBy('title')
                    ->pluck('title');

        // ✅ Attach recordings
        $files = collect(Storage::disk('public')->files('recordings'));

        $applications->map(function ($application) use ($files) {
            $roomId = optional($application->interview)->room_id;

            if ($roomId) {
                $matchingFiles = $files->filter(function ($file) use ($roomId) {
                    return Str::startsWith(basename($file), 'interview-' . $roomId . '_');
                });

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

        return view('backend.admin.jobs.joblist', compact('applications','resumeTemplateImg','jobTitles'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(JobPost $job)
    {
          $cDetails=CompanyDetails::all();
        $industries = Industry::all();
        return view('backend.admin.jobs.edit', compact('job', 'industries','cDetails'));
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
        return redirect()->route('jobs.index')->with('success', 'Jobs updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        $question = JobPost::findOrFail($id);
        $question->delete();

        return redirect()->route('jobs.index')->with('success', 'Jobs deleted successfully.');
    }

    protected function validateJob(Request $request)
    {
      
        $rules = [
            'title'                => 'required|string|min:5',
            'description'          => 'required|string|min:20',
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
            'instruction'          =>'nullable|string',
        ];

        Validator::make($request->all(), $rules, [
            'title.required'             => 'The job title is required.',
            'description.min'            => 'Job description must be at least 20 characters.',
            'application_deadline.after' => 'The application deadline must be a future date.',
        ])->validate();
    }

    public function downloadResume($id)
    {
        $application = JobApplication::findOrFail($id);

        if ($application->resume && Storage::disk('public')->exists($application->resume)) {
            return Storage::disk('public')->download($application->resume);
        }

        return back()->with('error', __('Resume not found.'));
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

}
