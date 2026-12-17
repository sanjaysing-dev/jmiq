@extends('frontend.layouts.master')
@section('title', __('home'))
@section('content')
  
  <link rel="stylesheet" href="{{static_asset('frontend/css/interview-list-style.css')}}?v={{ time() }}">

<div class="container my-4 _interview">
  <div class="mb-3">
</div>

  <!-- Upcoming Interviews -->
  <div class="card-body d-md-flex justify-content-md-between align-items-md-center">
  <h4 class="section-title">Upcoming Interviews</h4>
  <p class="time">Current Date Time: <span id="server-time">{{ now()->format('d M Y, h:i A') }}</span></p>
</div>
    </br>

<div class="tab-container mt-4">

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="interviewTabs" role="tablist">
        <li class="nav-item fw-bold">
            <button class="nav-link active" id="upcoming-online-tab" data-bs-toggle="tab" data-bs-target="#upcoming-online" type="button" role="tab">
                🟢 Upcoming Video Interview
            </button>
        </li>
        <li class="nav-item fw-bold">
            <button class="nav-link" id="expired-online-tab" data-bs-toggle="tab" data-bs-target="#expired-online" type="button" role="tab">
                🔴 Expired Video Interview
            </button>
        </li>
        <li class="nav-item fw-bold">
            <button class="nav-link" id="upcoming-telephonic-tab" data-bs-toggle="tab" data-bs-target="#upcoming-telephonic" type="button" role="tab">
                📞 Upcoming Telephonic Interview
            </button>
        </li>
        <li class="nav-item fw-bold">
            <button class="nav-link" id="expired-telephonic-tab" data-bs-toggle="tab" data-bs-target="#expired-telephonic" type="button" role="tab">
                ☎️ Expired Telephonic Interview
            </button>
        </li>
    </ul>

    <div class="tab-content mt-3" id="interviewTabsContent">

        {{-- 🟢 UPCOMING Video  --}}
        <div class="tab-pane fade show active" id="upcoming-online" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Interview Date</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Mode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                      @forelse($upcomingOnline as $schedulejob)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($schedulejob->interview->scheduled_time)->format('d F Y h:i A') }}</td>
                            <td>{{ $schedulejob->job->title ?? '' }}</td>
                            <td>{{ $schedulejob->job->company_name ?? '' }}</td>
                            <td>
                                <span class="countdown text-muted"
                                      data-countdown="{{ \Carbon\Carbon::parse($schedulejob->interview->scheduled_time)->timestamp }}"
                                      data-join-url="{{ route('join-interview', $schedulejob->interview->room_id) }}">
                                    Loading...
                                </span>
                            </td>
                            <td><span class="badge bg-success">Upcoming</span></td>
                        </tr>
                  
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No upcoming online interviews</td></tr>
                @endforelse
            </tbody>
                </table>
                <div class="d-flex justify-content-end mt-3">
    {{ $upcomingOnline->withQueryString()->links('pagination::bootstrap-5') }}
</div>
            </div>
        </div>

        {{-- 🔴 EXPIRED ONLINE --}}
        <div class="tab-pane fade" id="expired-online" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Interview Date</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                           @forelse($expiredOnline as $schedulejob)
                                <tr class="text-muted bg-light">
                                      <td>{{ \Carbon\Carbon::parse($schedulejob->interview->scheduled_time)->format('d F Y h:i A') }}</td>
                                    <td>{{ $schedulejob->job->title ?? '' }}</td>
                                    <td>{{ $schedulejob->job->company_name ?? '' }}</td>
                                    <td>Online</td>
                                    <td><span class="badge bg-secondary">Expired</span></td>
                                     <td class="text-center">
                                        <div class="dropdown d-inline">
                                            <button class="btn btn-sm p-0" type="button" id="dropdownMenu{{ $schedulejob->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a href="#" class="dropdown-item"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#queryModal"
                                                    data-jobid="{{ $schedulejob->job->id ?? '' }}">
                                                        Submit Query
                                                    </a>
                                                </li>

                                                @if(isset($schedulejob->interview->room_id))
                                                    @if(isset($schedulejob->reschedule->id))
                                                        @if($schedulejob->reschedule->status == 0)
                                                            <li><span class="dropdown-item disabled">Reschedule Pending</span></li>
                                                        @elseif($schedulejob->reschedule->status == 1)
                                                            <li><span class="dropdown-item disabled">Reschedule Rejected</span></li>
                                                        @elseif($schedulejob->reschedule->status == 2)
                                                            <li><span class="dropdown-item disabled">Reschedule Accepted</span></li>
                                                        @endif
                                                    @else
                                                        <li>
                                                            <a href="#" class="dropdown-item"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#rescheduleModal"
                                                            data-jobid="{{ $schedulejob->job->id ?? '' }}">
                                                                Request to Reschedule
                                                            </a>
                                                        </li>
                                                    @endif
                                                @endif

                                                @if(isset($schedulejob->interviewconfirm->id))
                                                    <li><span class="dropdown-item disabled">Confirmation Sent</span></li>
                                                @else
                                                    <li>
                                                        <a href="#" class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmModal"
                                                        data-jobid="{{ $schedulejob->job->id ?? '' }}">
                                                        Confirm Availability
                                                        </a>
                                                    </li>
                                                @endif

                                            </ul>
                                        </div>
                                    </td>

</tr>

{{-- ✅ Extra row only for "View Queries" --}}
<tr>
    <td colspan="8">
        @if(isset($intqueries[$schedulejob->job->id]) && $intqueries[$schedulejob->job->id]->count() > 0)
            <button class="btn btn-info btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#viewQueriesModal"
                    data-jobid="{{ $schedulejob->job->id }}">
                View Queries
            </button>
        @endif
    </td>
</tr>
                                </tr>
                           
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No expired online interviews</td></tr>
                        @endforelse
                      
                    </tbody>
                </table>
                <div class="d-flex justify-content-end mt-3">
    {{ $expiredOnline->withQueryString()->links('pagination::bootstrap-5') }}
</div>
            </div>
        </div>

        {{-- 📞 UPCOMING TELEPHONIC --}}
        <div class="tab-pane fade" id="upcoming-telephonic" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Interview Date</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Mode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                      @forelse($upcomingTelephonic as $schedulejob)
        <tr>
            <td>{{ \Carbon\Carbon::parse($schedulejob->interview->telephonic_interview)->format('d F Y h:i A') }}</td>
            <td>{{ $schedulejob->job->title ?? '' }}</td>
            <td>{{ $schedulejob->job->company_name ?? '' }}</td>
            <td>Telephonic</td>
            <td><span class="badge bg-success">Upcoming</span></td>
        </tr>
   
@empty
    <tr><td colspan="6" class="text-center text-muted">No upcoming telephonic interviews</td></tr>
@endforelse

                    </tbody>
                </table>
              <div class="d-flex justify-content-end mt-3">
    {{ $upcomingTelephonic->withQueryString()->links('pagination::bootstrap-5') }}
</div>

            </div>
        </div>

        {{-- ☎️ EXPIRED TELEPHONIC --}}
        <div class="tab-pane fade" id="expired-telephonic" role="tabpanel">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Interview Date</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                       @forelse($expiredTelephonic as $schedulejob)
                          
                                <tr class="text-muted bg-light">
                                    <td>{{ \Carbon\Carbon::parse($schedulejob->interview->telephonic_interview)->format('d F Y h:i A') }}</td>
                                    <td>{{ $schedulejob->job->title ?? '' }}</td>
                                    <td>{{ $schedulejob->job->company_name ?? '' }}</td>
                                    <td>Telephonic</td>
                                    <td><span class="badge bg-secondary">Expired</span></td>
                                    <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-link text-secondary p-0" type="button" id="actionMenu{{ $schedulejob->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v fa-lg"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionMenu{{ $schedulejob->id }}">
                                        <li>
                                            <button class="dropdown-item"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#queryModal"
                                                    data-jobid="{{ $schedulejob->job->id ?? '' }}">
                                            Submit Query
                                            </button>
                                        </li>

                                        @if(isset($schedulejob->interview->telephonic_interview))
                                            @if(isset($schedulejob->telreschedule->id))
                                            @if($schedulejob->telreschedule->status == 0)
                                                <li><span class="dropdown-item">Pending Telephonic</span></li>
                                            @elseif($schedulejob->telreschedule->status == 1)
                                                <li><span class="dropdown-item">Rejected Telephonic</span></li>
                                            @elseif($schedulejob->telreschedule->status == 2)
                                                <li><span class="dropdown-item">Accepted Telephonic</span></li>
                                            @endif
                                            @else
                                            <li>
                                                <button class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#telrescheduleModal"
                                                        data-jobid="{{ $schedulejob->job->id ?? '' }}">
                                                Request to Reschedule Telephonic
                                                </button>
                                            </li>
                                            @endif
                                        @endif

                                        @if(isset($schedulejob->interviewconfirm->id))
                                            <li><span class="dropdown-item text-info">Confirmation Sent</span></li>
                                        @else
                                            <li>
                                            <button class="dropdown-item"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#confirmModal"
                                                    data-jobid="{{ $schedulejob->job->id ?? '' }}">
                                                Confirm Availability
                                            </button>
                                            </li>
                                        @endif
                                        </ul>
                                    </div>
                                    </td>

</tr>

{{-- ✅ Extra row only for "View Queries" --}}
<tr>
    <td colspan="8">
        @if(isset($intqueries[$schedulejob->job->id]) && $intqueries[$schedulejob->job->id]->count() > 0)
            <button class="btn btn-info btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#viewQueriesModal"
                    data-jobid="{{ $schedulejob->job->id }}">
                View Queries
            </button>
        @endif
    </td>
</tr>
                                </tr>
                          
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No expired telephonic interviews</td></tr>
                        @endforelse
                    </tbody>
                   
                </table>
             <div class="d-flex justify-content-end mt-3">
    {{ $expiredTelephonic->withQueryString()->links('pagination::bootstrap-5') }}
</div>
            </div>
        </div>

    </div>
</div>

  <!-- Applied Jobs -->
   @if($routeName != 'interview-list')
  <h4 class="section-title">Applied Jobs</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th class="fw-bold">Job Title</th>
          <th class="fw-bold">Applied On</th>
          <th class="fw-bold">Status</th>
        </tr>
      </thead>
     <tbody>
    @forelse($appliedjob as $applied)
        <tr>
            <td>{{ $applied->job->title ?? '' }}</td>
            <td> {{ \Carbon\Carbon::parse($applied->created_at ?? '')->format('d F Y h:i A') }}</td>
             @if($applied->status == 'accepted')
    <td><span class="badge bg-success">{{ ucfirst($applied->status ?? '') }}</span></td>
@elseif($applied->status == 'pending')
 <td><span class="badge bg-warning">{{ ucfirst($applied->status ?? '') }}</span></td>
@else
    <td><span class="badge bg-danger">{{ ucfirst($applied->status ?? '') }}</span></td>
@endif

        </tr>
    @empty
        <tr>
            <td colspan="3" class="text-center text-muted">No applied jobs available</td>
        </tr>
    @endforelse
     
</tbody>

    </table>
     {{ $appliedjob->withQueryString()->links('pagination::bootstrap-5') }}
  </div>



 @if(session('success'))
    <div class="alert alert-success" id="success-message">
        {{ session('success') }}
    </div>

    <script>
        // Hide after 3 seconds (3000 ms)
        setTimeout(function() {
            const el = document.getElementById('success-message');
            if (el) {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500); // remove from DOM after fade
            }
        }, 3000);
    </script>
@endif

@endif

<!-- Jobs for You -->
  <h4 class="section-title">Jobs for You</h4>
  <div class="row">
     @forelse($jobs as $job)
    <div class="col-md-6">
      <div class="job-card">
        <h6>{{ $job->title ?? ''}}</h6>
        <p><strong>Salary:</strong> {{ $job->salary_range ?? ''}}</p>
        <p><strong>Location:</strong> {{ $job->location ?? ''}}</p>
        <p><strong>Company:</strong> {{ $job->company_name ?? ''}}</p>
      </div>
    </div>
      
     @empty
         <div class="job-card">
            <td colspan="3" class="text-center text-muted">No  jobs available</td>
         </div>
    @endforelse
    {{ $jobs->withQueryString()->links('pagination::bootstrap-5') }}
  </div>
</div>
 


<!-- Submit Query Modal -->
<div class="modal fade" id="queryModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('queries.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Submit Query</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Your Query</label>
            <textarea name="query" class="form-control" rows="4" placeholder="Write your query..." required></textarea>
          </div>
          {{-- hidden job/interview id if needed --}}
          <input type="hidden" name="job_id" id="modalJobId" value="">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Request to Reschedule Modal -->
<div class="modal fade" id="telrescheduleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('telreschedule.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Request to Reschedule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="job_id" id="telrescheduleJobId">

          <div class="mb-3">
            <label class="form-label">Preferred Date</label>
            <input type="date" name="preferred_date" class="form-control" required  min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" >
          </div>

          <div class="mb-3">
            <label class="form-label">Preferred Time</label>
            <input type="time" name="preferred_time" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Reason</label>
            <textarea name="reason" class="form-control" rows="3" placeholder="Enter reason..." required></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-warning">Request</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Request to Telephonic Reschedule Modal -->
<div class="modal fade" id="rescheduleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('reschedule.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Request to Reschedule</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="job_id" id="rescheduleJobId">

          <div class="mb-3">
            <label class="form-label">Preferred Date</label>
            <input type="date" name="preferred_date" class="form-control" required  min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" >
          </div>

          <div class="mb-3">
            <label class="form-label">Preferred Time</label>
            <input type="time" name="preferred_time" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Reason</label>
            <textarea name="reason" class="form-control" rows="3" placeholder="Enter reason..." required></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Request</button>
        </div>
      </form>
    </div>
  </div>
</div>



<!-- Confirm Availability Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('confirm.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Confirm Availability</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="job_id" id="confirmJobId">

          <p>Are you available for the interview on <strong>selected date & time</strong>?</p>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="availability" id="availableYes" value="yes" checked>
            <label class="form-check-label" for="availableYes">Yes, I am available</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="availability" id="availableNo" value="no">
            <label class="form-check-label" for="availableNo">No, I am not available</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success">Confirm</button>
        </div>
      </form>
    </div>
  </div>
</div>


<div class="modal fade" id="viewQueriesModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Your Submitted Queries</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="queriesContent">
          <!-- Queries will be injected here -->
        </div>
      </div>
    </div>
  </div>
</div>


<script>
    // When any modal is opened, set job_id from button
    document.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Button that triggered the modal
        var jobId = button.getAttribute('data-jobid'); // Extract job id
        var modal = event.target; // The modal itself

        // Find hidden input and set its value
        var input = modal.querySelector('#modalJobId');
        if (input) {
            input.value = jobId;
        }

        if (modal.id === 'rescheduleModal') {
        var input = modal.querySelector('#rescheduleJobId');
        if (input) input.value = jobId;
       }

        if (modal.id === 'telrescheduleModal') {
        var input = modal.querySelector('#telrescheduleJobId');
        if (input) input.value = jobId;
       }

       if (modal.id === 'confirmModal') {
        var input = modal.querySelector('#confirmJobId');
        if (input) input.value = jobId;
    }
    });
</script>

<script>
document.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var modal = event.target;

    // Handle Submit Query modal (set hidden job_id)
    if (modal.id === 'queryModal') {
        var jobId = button.getAttribute('data-jobid');
        var input = modal.querySelector('#modalJobId');
        if (input) input.value = jobId;
    }

    // Handle View Queries modal
   if (modal.id === 'viewQueriesModal') {
    var jobId = button.getAttribute('data-jobid');
    var queriesContent = modal.querySelector('#queriesContent');

    queriesContent.innerHTML = '<p class="text-muted">Loading...</p>';

    fetch('/queries/by-job/' + jobId)
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                queriesContent.innerHTML = '<p class="text-muted">No queries found.</p>';
            } else {
                let html = '<ul class="list-group">';
                data.forEach(q => {
                    html += `<li class="list-group-item">
                                <strong>${q.username}</strong>: ${q.query}
                                <small class="d-block text-muted">${q.created_at}</small>
                             </li>`;
                });
                html += '</ul>';
                queriesContent.innerHTML = html;
            }
        })
        .catch(() => {
            queriesContent.innerHTML = '<p class="text-danger">Failed to load queries.</p>';
        });
}

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let rescheduleModal = document.getElementById('rescheduleModal');

    rescheduleModal.addEventListener('hidden.bs.modal', function () {
        // Reset the form fields
        rescheduleModal.querySelector('form').reset();

        // Also clear hidden job_id if needed
        document.getElementById('rescheduleJobId').value = '';
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let modalJobId = document.getElementById('queryModal');

    modalJobId.addEventListener('hidden.bs.modal', function () {
        // Reset the form fields
        modalJobId.querySelector('form').reset();

        // Also clear hidden job_id if needed
        document.getElementById('modalJobId').value = '';
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let rescheduleModal = document.getElementById('telrescheduleModal');

    rescheduleModal.addEventListener('hidden.bs.modal', function () {
        // Reset the form fields
        rescheduleModal.querySelector('form').reset();

        // Also clear hidden job_id if needed
        document.getElementById('telrescheduleJobId').value = '';
    });
});
</script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const serverTimeEl = document.getElementById("server-time");
    const countdownEls = document.querySelectorAll(".countdown");

    function refreshFromServer() {
        fetch("{{ route('server.time.all') }}", { cache: "no-store" })
            .then(res => res.json())
            .then(data => {
                // ✅ update formatted server time
                serverTimeEl.textContent = data.formatted;

                // ✅ update countdowns based on pure server time
                const nowMs = data.server_time * 1000;

                countdownEls.forEach(el => {
                    const target = parseInt(el.dataset.countdown) * 1000;
                    const distance = target - nowMs;
                    const joinUrl = el.dataset.joinUrl;

                    if (distance <= -600000) {
                        el.className = "countdown text-danger fw-bold";
                        el.textContent = "Expired";
                    } else if (distance <= 60000) {
                        el.className = "countdown";
                        el.innerHTML = `<a href="${joinUrl}" target="_blank" class="btn btn-sm btn-success fw-bold">Join Interview</a>`;
                    } else {
                        const hours = Math.floor(distance / (1000 * 60 * 60));
                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                        let text = hours > 0 ? `${hours}h ${minutes}m left` : `${minutes}m ${seconds}s left`;
                        el.className = "countdown text-warning fw-semibold";
                        el.textContent = text;
                    }
                });
            })
            .catch(err => console.error("Server time fetch failed:", err));
    }

    // poll every second from server
    setInterval(refreshFromServer, 1000);
    refreshFromServer();
});
</script>


<!-- TAB PERSISTENCE & MODAL JOB-ID helper (no server changes) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const TAB_KEY = 'activeInterviewTab_v1';
    const tabButtons = document.querySelectorAll('#interviewTabs button[data-bs-toggle="tab"]');

    function safeSet(key, val) {
        try { localStorage.setItem(key, val); } catch (e) { /* ignore */ }
    }
    function safeGet(key) {
        try { return localStorage.getItem(key); } catch (e) { return null; }
    }

    // Save active tab on shown.bs.tab (when actually activated)
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', (e) => {
            safeSet(TAB_KEY, e.target.id);
        });
        // also save on click (helps before navigation)
        btn.addEventListener('click', () => safeSet(TAB_KEY, btn.id));
    });

    // Restore tab on page load (if set)
    const saved = safeGet(TAB_KEY);
    if (saved) {
        const targetBtn = document.getElementById(saved);
        if (targetBtn) {
            // show via bootstrap API
            try {
                bootstrap.Tab.getOrCreateInstance(targetBtn).show();
            } catch (e) { /* ignore if bootstrap not ready */ }
        }
    }

    // When any pagination link is clicked, store current active tab (so reload retains)
    document.querySelectorAll('.pagination a').forEach(a => {
        a.addEventListener('click', () => {
            const active = document.querySelector('#interviewTabs .nav-link.active');
            if (active && active.id) safeSet(TAB_KEY, active.id);
        });
    });

    // When query modal is shown, populate hidden job id input from triggering button
    const queryModal = document.getElementById('queryModal');
    if (queryModal) {
        queryModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            const jobId = trigger && trigger.getAttribute ? trigger.getAttribute('data-jobid') : '';
            const input = queryModal.querySelector('#modalJobId');
            if (input) input.value = jobId || '';

            // also save active tab (in case modal submit triggers a reload)
            const active = document.querySelector('#interviewTabs .nav-link.active');
            if (active && active.id) safeSet(TAB_KEY, active.id);
        });
    }

    // Before modal form submit (if form exists), save active tab
    if (queryModal) {
        const form = queryModal.querySelector('form');
        if (form) {
            form.addEventListener('submit', function () {
                const active = document.querySelector('#interviewTabs .nav-link.active');
                if (active && active.id) safeSet(TAB_KEY, active.id);
            });
        }
    }

    // Also save active tab when other modals related to interview actions are opened (reschedule/confirm/telreschedule)
    ['rescheduleModal','telrescheduleModal','confirmModal','viewQueriesModal'].forEach(id => {
        const m = document.getElementById(id);
        if (m) {
            m.addEventListener('show.bs.modal', function () {
                const active = document.querySelector('#interviewTabs .nav-link.active');
                if (active && active.id) safeSet(TAB_KEY, active.id);
            });
        }
    });
});
</script>

</br>
@endsection


