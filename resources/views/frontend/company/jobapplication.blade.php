@extends('frontend.layouts.master')

@section('content')
<section class="my-balance-section py-5">
    <div class="container">
        <div class="row">
            @include('components.breadcrumbs')
            @include('frontend.company.company-sidebar')



            <div class="col-md-9"> {{-- Full Width on Right --}}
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

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Applicant') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Job Title') }}</th>
                                        <th>{{ __('Resume') }}</th>
                                        <th>{{ __('Portfolio') }}</th>
                                        <th>{{ __('Applied On') }}</th>
                                        <th>{{ __('Schedule Interview') }}</th>
                                        <th>{{ __('Interview Time&Date') }}</th>
                                        <th>{{ __('Join Interview') }}</th>
                                          <th>{{ __('Recording') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($applications as $application)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $application->user->name }}</td>
                                            <td>{{ $application->user->email }}</td>
                                            <td>{{ optional($application->job)->title ?? 'N/A' }}</td>
                                            <td>
                                                @if($application->resume)
                                                    <a href="{{ route('download.resume', $application->id) }}" class="btn btn-sm btn-outline-primary">Download</a>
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
                                                 @if(isset($application->interview->scheduled_time))
                                                 Schedule Succesfully
                                                 @else
                                                <button type="button"
                                                    class="btn btn-sm btn-success schedule-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#scheduleInterviewModal"
                                                    data-user-id="{{ $application->user_id }}"
                                                    data-job-id="{{ optional($application->job)->id }}"
                                                    data-application-id="{{ $application->id }}">
                                                    Schedule
                                                </button>
                                                @endif
                                            </td>
                                            <td>
                                              @if(isset($application->interview))
                                             {{$application->interview->scheduled_time}}
                                              @else
                                              "--"
                                              @endif

                                            </td>
                                             <td>
                                              @if(isset($application->interview))
                                               <a href="{{ route('join-interview',$application->interview->room_id) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                               Join Interview
                                                </a>
                                              @else
                                              "Currently Not Schedule"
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


<!-- Interview Modal -->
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


<script>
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



@endsection
