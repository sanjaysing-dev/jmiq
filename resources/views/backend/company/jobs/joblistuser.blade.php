@extends('backend.layouts.companymaster')
@section('title', __('Jobs'))

<style>
    .action-dots {
    display: flex;
    flex-direction: column;
    gap: 3px;
    cursor: pointer;
    padding: 4px 6px;
}

form#userDetailsModalForm {
    width: 1222px !important;
    position: relative;
    right: 360px !important;
    margin: auto;
}
.action-dots span {
    width: 5px;
    height: 5px;
    background: #000;
    border-radius: 50%;
    display: block;
}
.three-dots-btn {
    background: transparent;
    border: none;
    cursor: pointer;
    width: 32px;              /* button ka area */
    height: 32px;
    display: flex;
    align-items: end;      /* vertically center */
    justify-content: center;  /* horizontally center */
    flex-direction: column;
    gap: 3px;
    padding: 0;
}

.three-dots-btn span {
    width: 5px;
    height: 5px;
    background: #000;
    border-radius: 50%;
    display: block;
}
.searchable-dropdown {
    position: relative;
    width: 100%;
}

.dropdown-selected {
    padding: 6px;
    border: 1px solid #ddd;
    background: #fff;
    border-radius: 6px;
    cursor: pointer;
}

.dropdown-panel {
    display: none;
    position: absolute;
    top: 45px;
    width: 100%;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    max-height: 220px;
    overflow: hidden;
}

.dropdown-search {
    width: 100%;
    padding: 8px 10px;
    border-bottom: 1px solid #ddd;
    border: none;
    outline: none;
}

.dropdown-list {
    list-style: none;
    margin: 0;
    padding: 0;
    max-height: 180px;
    overflow-y: auto;
}

.dropdown-list li {
    padding: 8px 12px;
    cursor: pointer;
}

.dropdown-list li:hover {
    background: #f0f0f0;
}


</style>
@section('content')
<section class="my-balance-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12"> {{-- Full Width on Right --}}
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4">{{ __('Job Applications') }}</h5>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- filetr -->
                        <div class="bg-white border rounded p-3 mb-3">
                            <form method="GET" action="{{ route('company.job-applications') }}" class="row g-3">

                               <div class="col-md-4">
                                    <label class="form-label">Job Title</label>

                                    <div class="searchable-dropdown">
                                        <div class="dropdown-selected" id="selectedJobTitle">
                                            {{ request('job_title') ? ucfirst(request('job_title')) : 'Select Job Title' }}
                                        </div>

                                        <div class="dropdown-panel" id="dropdownPanel">
                                            
                                            <!-- SEARCH BOX inside dropdown -->
                                            <input type="text" id="jobTitleSearch" class="dropdown-search" placeholder="Search...">

                                            <ul id="jobTitleList" class="dropdown-list">
                                                <li data-value="">All Job Titles</li>
                                                @foreach ($jobTitles as $title)
                                                    <li data-value="{{ $title }}">{{ ucfirst($title) }}</li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <input type="hidden" name="job_title" id="jobTitleHidden" value="{{ request('job_title') }}">
                                    </div>
                                </div>



                                <div class="col-md-4">
                                    <label for="filter_date" class="form-label">{{ __('Applied On') }}</label>
                                    <input type="date" name="applied_on" id="filter_date" class="form-control"
                                        value="{{ request('applied_on') }}">
                                </div>

                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success me-2">{{ __('Filter') }}</button>
                                    <a href="{{ route('company.job-applications') }}" class="btn btn-secondary">{{ __('Reset') }}</a>
                                </div>
                            </form>
                        </div>
                        <!--  -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Applicant_Details') }}</th>
                                        <th>{{ __('Job Title') }}</th>
                                        <th>{{ __('Resume') }}</th>
                                        <th>{{ __('Portfolio') }}</th>
                                        <th>{{ __('Applied On') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Interview Mode') }}</th>
                                        <th>{{ __('Interview Time&Date') }}</th>
                                        <th>{{ __('Join Interview') }}</th>
                                          <th>{{ __('Recording') }}</th>
                                          <th>{{ __('Comments') }}</th>
                                            <th>{{ __('User Query') }}</th>
                                              <th>{{ __('Interview Reschedule Query') }}</th>
                                                <th>{{ __('User Interview Confirmation') }}</th>
                                                <th>{{ __('Interview feedback') }}</th>
                                                 <th>{{ __('Interview Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse($applications as $application)
                                        
                                            
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $application->user->name }}</br>
                                            {{ $application->user->email }}
                                            </td>
                                            <td>{{ optional($application->job)->title ?? 'N/A' }}</td>

                                            <td>
                                                @if((!empty($application->user->jobseeker() )) &&  (isset($application->user->jobseeker->resume_path) && !empty($application->user->jobseeker->resume_path)))
                                                    {{-- <a href="{{ route('download.resume', $application->id) }}" class="btn btn-sm btn-outline-primary">Download</a> --}}
                                                    <button type="button"
                                                    class="btn btn-sm btn-primary details-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#userDetailsModal"
                                                    data-user-id="{{ $application->user_id }}"
                                                    data-job-id="{{ optional($application->job)->id }}"
                                                    data-application-id="{{ $application->id }}"
                                                    data-resume-template-img="{{ $resumeTemplateImg }}"
                                                    data-resume-url="{{ route('company.view.resume', $application->user->id) }}"
                                                    style="margin-top:10px">
                                                    View Resume
                                                </button>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($application->cover_letter)
                                                    <a href="{{ route('download.portfolio', $application->id) }}" class="btn btn-sm btn-outline-info">Download</a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>{{ $application->created_at->format('d M Y') }}</td>
                                            <td>
                                                 @if($application->status == 'accepted')
                                                        <strong class="text-success">Accepted</strong>

                                                    @elseif($application->status == 'rejected')
                                                        <strong class="text-danger">Rejected</strong>

                                                    @else

                                                        <div class="dropdown text-center mt-2">
                                                            <button class="btn bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown">
                                                                <div class="action-dots">
                                                                    <span></span>
                                                                    <span></span>
                                                                    <span></span>
                                                                </div>
                                                            </button>

                                                            <ul class="dropdown-menu">
                                                                <li>
                                                                    <a href="#" class="dropdown-item accept-application"
                                                                    data-application-id="{{ $application->id }}">
                                                                        Accept
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="#" class="dropdown-item reject-application"
                                                                    data-application-id="{{ $application->id }}">
                                                                        Reject
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a href="#" class="dropdown-item pending-application"
                                                                    data-application-id="{{ $application->id }}">
                                                                        Pending
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>

                                                    @endif

                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                        <button class="three-dots-btn" type="button" data-bs-toggle="dropdown">
                                                            <span></span><span></span><span></span>
                                                        </button>

                                                        <ul class="dropdown-menu p-3" style="min-width: 240px;">

                                                            {{-- TELEPHONIC INTERVIEW --}}
                                                            <li class="mb-2">
                                                                <strong>Telephonic Interview</strong><br>

                                                                @if($application->status == 'accepted')
                                                                    @if(isset($application->interview->telephonic_interview))
                                                                        <span class="text-success small">
                                                                            Scheduled at <strong>{{ $application->interview->telephonic_interview }}</strong>
                                                                        </span>
                                                                    @else
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-primary mt-1 schedule-tel-btn"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#scheduleTelInterviewModal"
                                                                            data-user-id="{{ $application->user_id }}"
                                                                            data-job-id="{{ optional($application->job)->id }}"
                                                                            data-application-id="{{ $application->id }}">
                                                                            Schedule
                                                                        </button>
                                                                    @endif
                                                                @else
                                                                    <span class="badge bg-warning">Accept First</span>
                                                                @endif
                                                            </li>

                                                            <hr>

                                                            {{-- VIDEO INTERVIEW --}}
                                                            <li>
                                                                <strong>Video Interview</strong><br>

                                                                @if($application->status == 'accepted')
                                                                    @if(isset($application->interview->scheduled_time))
                                                                        <span class="text-success small">Scheduled Successfully</span>
                                                                    @else
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-success mt-1 schedule-btn"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#scheduleInterviewModal"
                                                                            data-user-id="{{ $application->user_id }}"
                                                                            data-job-id="{{ optional($application->job)->id }}"
                                                                            data-application-id="{{ $application->id }}">
                                                                            Schedule
                                                                        </button>
                                                                    @endif
                                                                @else
                                                                    <span class="badge bg-warning">Accept First</span>
                                                                @endif
                                                            </li>

                                                        </ul>
                                                    </div>

                                                
                                            </td>
                                            
                                            <td>
                                              @if(isset($application->interview->scheduled_time))
                                             {{$application->interview->scheduled_time}}
                                              @else
                                              --
                                              @endif

                                            </td>
                                             <td>
                                              @if(isset($application->interview->room_id))
                                               <a href="{{ route('join-interview',$application->interview->room_id) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                               Join Interview
                                                </a>
                                              @else
                                              Currently Not Schedule
                                              @endif

                                            </td>

                                           <td>
                                    @if($application->recordings->isNotEmpty())
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#recordingModal-{{ $application->id }}">
                                    View Recordings
                                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="recordingModal-{{ $application->id }}" tabindex="-1" aria-labelledby="recordingModalLabel-{{ $application->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content shadow">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title" id="recordingModalLabel-{{ $application->id }}">Interview Recordings</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    @foreach($application->recordings as $recording)
                                        <div class="mb-4 border rounded p-3">
                                            <video width="100%" height="300" controls class="rounded mb-2">
                                                <source src="{{ $recording['url'] }}" type="video/webm">
                                                Your browser does not support the video tag.
                                            </video>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted">{{ $recording['name'] }}</span>
                                                <div>
                                                    <a href="{{ $recording['url'] }}" target="_blank" class="btn btn-sm btn-success me-2">Watch</a>
                                                    <a href="{{ $recording['url'] }}" download class="btn btn-sm btn-outline-secondary">Download</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <span class="text-muted">No recordings</span>
                @endif
            </td>


            <td>
                  @if($application->comments)
                  {{$application->comments}}
                  @else
                  <button type="button"
                    class="btn btn-sm btn-primary comment-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#commentsviewModal"
                    data-user-id="{{ $application->user_id }}"
                    data-job-id="{{ optional($application->job)->id }}"
                    data-application-id="{{ $application->id }}">
                    Comment
                </button>
                @endif
            </td>

                 <td>
                    @if($application->status == 'accepted')
                    @if(!empty($application->querydata))
                        <a href="{{ route('company.queries.show', ['job_id' => optional($application->job)->id, 'user_id' => $application->user_id]) }}"
                        class="btn btn-sm btn-primary">
                        View & Reply
                        </a>
                    @else
                        <span class="text-muted">No data found</span>
                    @endif
                    @endif

            </td>

             <td>
                        <div class="dropdown">
                        <button class="three-dots-btn" type="button" data-bs-toggle="dropdown">
                            <span></span><span></span><span></span>
                        </button>

                        <ul class="dropdown-menu p-3" style="min-width: 240px;">

                            {{-- PHYSICAL RESCHEDULE --}}
                            <li class="mb-2">
                                <strong>Video Interview Reschedule</strong><br>

                                @if($application->status == 'accepted')
                                    @if(!empty($application->reschedule) && $application->reschedule->user_id == $application->user_id)

                                        <button type="button"
                                            class="btn btn-sm btn-primary mt-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rescheduleActionModal"
                                            data-reschedule-id="{{ $application->reschedule->id }}"
                                            data-date="{{ $application->reschedule->preferred_date }}"
                                            data-time="{{ $application->reschedule->preferred_time }}"
                                            data-reason="{{ $application->reschedule->reason }}">
                                            View & Reply
                                        </button>

                                        {{-- Status --}}
                                        @if($application->reschedule->status == 0)
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($application->reschedule->status == 1)
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($application->reschedule->status == 2)
                                            <span class="badge bg-success mt-1">Accepted</span>
                                        @endif

                                    @else
                                        <span class="text-muted small">No data found</span>
                                    @endif

                                @else
                                    <span class="badge bg-warning">Accept First</span>
                                @endif
                            </li>

                            <hr>

                            {{-- TELEPHONIC RESCHEDULE --}}
                            <li class="mb-2">
                                <strong>Telephonic Interview Reschedule</strong><br>

                                @if($application->status == 'accepted')
                                    @if(!empty($application->telreschedule) && $application->telreschedule->user_id == $application->user_id)

                                        <button type="button"
                                            class="btn btn-sm btn-primary mt-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#telrescheduleActionModal"
                                            data-reschedule-id="{{ $application->telreschedule->id }}"
                                            data-date="{{ $application->telreschedule->preferred_date }}"
                                            data-time="{{ $application->telreschedule->preferred_time }}"
                                            data-reason="{{ $application->telreschedule->reason }}">
                                            View & Reply
                                        </button>

                                        {{-- Status --}}
                                        @if($application->telreschedule->status == 0)
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($application->telreschedule->status == 1)
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($application->telreschedule->status == 2)
                                            <span class="badge bg-success">Accepted</span>
                                        @endif

                                    @else
                                        <span class="text-muted small">No data found</span>
                                    @endif

                                @else
                                    <span class="badge bg-warning">Accept First</span>
                                @endif
                            </li>

                        </ul>
                    </div>

            </td>

             <td>

                            @if(isset($application->interviewconfirm->id))
                            @if($application->interviewconfirm->user_id == $application->user_id)
                            {{$application->interviewconfirm->availability ?? ''}}
                            @else
                            <span class="text-muted">No data found</span>
                            @endif
                            @else
                                <span class="text-muted">No data found</span>
                            @endif

            </td>
                <td>
                        @if(isset($application->interview->room_id))
                        <a href="{{ url('/company/company-feedback-interview',$application->interview->room_id) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                        Feedback
                        </a>
                        @endif

                </td>
                <td>
                    @php
                        $status = $application->interview->feedback->interview_status ?? null;

                        $label = $status ? ucfirst($status) : null;

                        $color = match($status) {
                            'shortlisted' => 'text-success fw-bold',     
                            'hold'        => 'text-warning fw-bold',     
                            'rejected'    => 'text-danger fw-bold',      
                            default       => 'text-muted'
                        };
                    @endphp

                    @if($status)
                        <span class="{{ $color }}">{{ $label }}</span>
                    @else
                        <span class="text-muted">No Status</span>
                    @endif
                </td>



            </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No applications found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

                <div class="mt-3">
                    {{ $applications->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div> {{-- end col --}}
</div>
</div>
</section>
<!--  -->

<!-- Comments Modal -->
<div class="modal fade" id="commentsviewModal" tabindex="-1" aria-labelledby="commentsviewLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('company.comments') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="user_id" id="com-user-id">
            <input type="hidden" name="job_id" id="com-job-id">
            <input type="hidden" name="application_id" id="com-application-id">

            <div class="modal-header">
                <h5 class="modal-title" id="commentsviewLabel">Write the comment here</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                   <div class="mb-3">
                        <label for="interview_time" class="form-label">Comment</label>
                        <input
                            type="text"
                            name="comment"
                            class="form-control @error('comment') is-invalid @enderror"
                            value="{{ old('comment') }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                            required
                        >
                        @error('comment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>
<!-- Telephonic Interview Modal -->
<div class="modal fade" id="scheduleTelInterviewModal" tabindex="-1" aria-labelledby="scheduleTelInterviewLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('telephonic-interview.schedule') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="user_id" id="tel-user-id">
            <input type="hidden" name="job_id" id="tel-job-id">
            <input type="hidden" name="application_id" id="tel-application-id">

            <div class="modal-header">
                <h5 class="modal-title" id="scheduleTelInterviewLabel">Schedule Telephonic Interview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                   <div class="mb-3">
                        <label for="interview_time" class="form-label">Interview Time</label>
                        <input
                            type="datetime-local"
                            name="interview_time"
                            class="form-control @error('interview_time') is-invalid @enderror"
                            value="{{ old('interview_time') }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                            required
                        >
                        @error('interview_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Schedule</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- telephonic Interview Modal -->
<div class="modal fade" id="scheduleInterviewModal" tabindex="-1" aria-labelledby="scheduleInterviewLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('interview.schedule') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="user_id" id="modal-user-id">
            <input type="hidden" name="job_id" id="modal-job-id">
            <input type="hidden" name="application_id" id="modal-application-id">

            <div class="modal-header">
                <h5 class="modal-title" id="scheduleInterviewLabel">Schedule Interview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                   <div class="mb-3">
                        <label for="interview_time" class="form-label">Interview Time</label>
                        <input
                            type="datetime-local"
                            name="interview_time"
                            class="form-control @error('interview_time') is-invalid @enderror"
                            value="{{ old('interview_time') }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                            required
                        >
                        @error('interview_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Schedule</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- User details Modal -->
<div class="modal fade" id="userDetailsModal" tabindex="-1" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="#" id="userDetailsModalForm" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="user_id" id="details-user-id">
            <input type="hidden" name="job_id" id="details-job-id">
            <input type="hidden" name="application_id" id="details-application-id">

            <div class="modal-header">
                <h5 class="modal-title" id="userDetailsModalLabel">User Resume</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <div id="resume-container">
                        <p class="text-muted">Loading...</p>
                    </div>
                </div>
            </div>



        </form>
    </div>
</div>

<div class="modal fade" id="rescheduleActionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('company.reschedule.update') }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="reschedule_id" id="modalRescheduleId">
        <input type="hidden" name="action" id="modalAction">

        <div class="modal-header">
          <h5 class="modal-title">Reschedule Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <p><strong>Preferred Date:</strong> <span id="modalRescheduleDate"></span></p>
          <p><strong>Preferred Time:</strong> <span id="modalRescheduleTime"></span></p>
          <p><strong>Reason:</strong> <span id="modalRescheduleReason"></span></p>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-danger" onclick="submitRescheduleAction('reject')">Reject</button>
          <button type="button" class="btn btn-success" onclick="submitRescheduleAction('accept')">Accept</button>
        </div>
      </form>
    </div>
  </div>
</div>



<div class="modal fade" id="telrescheduleActionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('company.telreschedule.update') }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="reschedule_id" id="telmodalRescheduleId">
        <input type="hidden" name="action" id="telmodalAction">

        <div class="modal-header">
          <h5 class="modal-title">Reschedule Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <p><strong>Preferred Date:</strong> <span id="telmodalRescheduleDate"></span></p>
          <p><strong>Preferred Time:</strong> <span id="telmodalRescheduleTime"></span></p>
          <p><strong>Reason:</strong> <span id="telmodalRescheduleReason"></span></p>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-danger" onclick="telsubmitRescheduleAction('reject')">Reject</button>
          <button type="button" class="btn btn-success" onclick="telsubmitRescheduleAction('accept')">Accept</button>
        </div>
      </form>
    </div>
  </div>
</div>

@if (session('error'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    // Initialize the toast
    var toastEl = document.getElementById('liveToast');
    var toast = new bootstrap.Toast(toastEl, { delay: 2000 });
    toast.show();
</script>
@endif

<script>
document.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;

    if (event.target.id === 'rescheduleActionModal') {
        document.getElementById('modalRescheduleId').value = button.getAttribute('data-reschedule-id');
        document.getElementById('modalRescheduleDate').textContent = button.getAttribute('data-date');
        document.getElementById('modalRescheduleTime').textContent = button.getAttribute('data-time');
        document.getElementById('modalRescheduleReason').textContent = button.getAttribute('data-reason');
    }
});

function submitRescheduleAction(action) {
    document.getElementById('modalAction').value = action;
    document.querySelector('#rescheduleActionModal form').submit();
}
</script>

<script>
document.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;

    if (event.target.id === 'telrescheduleActionModal') {
        document.getElementById('telmodalRescheduleId').value = button.getAttribute('data-reschedule-id');
        document.getElementById('telmodalRescheduleDate').textContent = button.getAttribute('data-date');
        document.getElementById('telmodalRescheduleTime').textContent = button.getAttribute('data-time');
        document.getElementById('telmodalRescheduleReason').textContent = button.getAttribute('data-reason');
    }
});

function telsubmitRescheduleAction(action) {
    document.getElementById('telmodalAction').value = action;
    document.querySelector('#telrescheduleActionModal form').submit();
}
</script>


<script>
    // comments
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.comment-btn').forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('com-user-id').value = button.getAttribute('data-user-id');
                document.getElementById('com-job-id').value = button.getAttribute('data-job-id');
                document.getElementById('com-application-id').value = button.getAttribute('data-application-id');
            });
        });
    });

    // telephonic interview shedule
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.schedule-tel-btn').forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('tel-user-id').value = button.getAttribute('data-user-id');
                document.getElementById('tel-job-id').value = button.getAttribute('data-job-id');
                document.getElementById('tel-application-id').value = button.getAttribute('data-application-id');
            });
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        // When a button with class 'schedule-btn' is clicked
        document.querySelectorAll('.schedule-btn').forEach(button => {
            button.addEventListener('click', () => {
                // Set hidden inputs before modal shows
                document.getElementById('modal-user-id').value = button.getAttribute('data-user-id');
                document.getElementById('modal-job-id').value = button.getAttribute('data-job-id');
                document.getElementById('modal-application-id').value = button.getAttribute('data-application-id');
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.querySelector('input[name="interview_time"]');
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset()); // adjust for local time
        input.min = now.toISOString().slice(0,16); // format as 'YYYY-MM-DDTHH:MM'
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.details-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('details-user-id').value = this.dataset.userId;
            document.getElementById('details-job-id').value = this.dataset.jobId;
            document.getElementById('details-application-id').value = this.dataset.applicationId;

            let resumeTemplate = this.dataset.resumeTemplateImg;
            let resumeUrl = this.dataset.resumeUrl;
            let resumeContainer = document.getElementById('resume-container');

            if (resumeUrl) {
                resumeContainer.innerHTML = `
                    <iframe src="${resumeUrl}"
                            style="width:100%; height:500px; border:0;"
                            frameborder="0"></iframe>
                `;
            }else if (resumeTemplate) {
                resumeContainer.innerHTML = `
                    <img src="/public/images/${resumeTemplate}"
                         class="img-fluid"
                         alt="Resume Template Preview">
                `;
            }  else {
                resumeContainer.innerHTML = `<p class="text-muted">No resume uploaded</p>`;
            }

        });
    });
});
</script>



<!-- Modal -->
<div class="modal fade" id="recordingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Interview Recording</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <video id="recordingPlayer" controls style="width: 100%; height: auto;"></video>
      </div>
    </div>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const recordingModal = document.getElementById('recordingModal');
        recordingModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-url');
            document.getElementById('recordingPlayer').src = url;
        });
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Handle Reject button
    document.querySelectorAll(".reject-application").forEach(button => {
        button.addEventListener("click", function () {
            let applicationId = this.getAttribute("data-application-id");

            if (confirm("Are you sure you want to reject this application?")) {
                fetch("{{ route('company.resume.change-status') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        application_id: applicationId,
                        status: "rejected"
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload(); // reload to see status updated
                })
                .catch(() => {
                    alert("Something went wrong. Please try again.");
                });
            }
        });
    });

    // Handle Accept button
    document.querySelectorAll(".accept-application").forEach(button => {
        button.addEventListener("click", function () {
            let applicationId = this.getAttribute("data-application-id");

            if (confirm("Are you sure you want to accept this application?")) {
                fetch("{{ route('company.resume.change-status') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        application_id: applicationId,
                        status: "accepted"
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(() => {
                    alert("Something went wrong. Please try again.");
                });
            }
        });
    });
});
    

</script>
<script>
    const selected = document.getElementById("selectedJobTitle");
const panel = document.getElementById("dropdownPanel");
const searchInput = document.getElementById("jobTitleSearch");
const list = document.getElementById("jobTitleList");
const hiddenInput = document.getElementById("jobTitleHidden");

// Open dropdown
selected.addEventListener("click", () => {
    panel.style.display = "block";
});

// Search inside dropdown
searchInput.addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let items = list.getElementsByTagName("li");

    for (let i = 0; i < items.length; i++) {
        let text = items[i].innerText.toLowerCase();
        items[i].style.display = text.includes(filter) ? "" : "none";
    }
});

// Select option
list.addEventListener("click", function (e) {
    if (e.target.tagName === "LI") {
        selected.innerText = e.target.innerText;
        hiddenInput.value = e.target.getAttribute("data-value");
        panel.style.display = "none";
    }
});

// Close if clicked outside
document.addEventListener("click", function (e) {
    if (!document.querySelector(".searchable-dropdown").contains(e.target)) {
        panel.style.display = "none";
    }
});

</script>

@endsection
