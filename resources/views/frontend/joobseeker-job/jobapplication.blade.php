@extends('frontend.layouts.master')
@section('title', __('home'))
@section('content')
  
  <style>
    body {
      background: #f8f9fa;
    }
    .section-title {
      font-size: 20px;
      font-weight: 600;
      margin: 25px 0 15px;
      padding-bottom: 5px;
    }
    .job-card {
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 15px;
      background: #fff;
      margin-bottom: 20px;
    }
    .job-card h6 {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 8px;
    }
    .job-card p {
      margin: 0;
      font-size: 14px;
      color: #555;
    }
    .btn-sm {
      font-size: 13px;
    }
    table th, table td {
      font-size: 14px;
      vertical-align: middle;
    }
    td .btn {
    margin: 5px 5px 5px 8px !important;
}
  </style>


<div class="container my-4">
  
  <!-- Applied Jobs -->
  <h4 class="section-title">Applied Jobs</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>Job Title</th>
          <th>Applied On</th>
          <th>Status</th>
        </tr>
      </thead>
     <tbody>
    @forelse($appliedjob as $applied)
        <tr>
            <td>{{ $applied->job->title ?? '' }}</td>
            <td>{{ $applied->created_at ?? '' }}</td>
            @if($applied->status == 'accepted')
    <td><span class="badge bg-success">{{ ucfirst($applied->status ?? '') }}</span></td>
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

  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
  <!-- Upcoming Interviews -->
  <h4 class="section-title">Upcoming Interviews</h4>
 <p>Current Time: <span id="server-time">{{ now()->format('d M Y, h:i A') }}</span></p>
                        <br>
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>Interview Date</th>
          <th>Time</th>
          <th>Job Title</th>
          <th>Company Name</th>
           <th>Interview Mode</th>
            <th>Online Interview Link</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
   @forelse($interviewScheduleJob as $schedulejob)
<tr>
    <td>{{ \Carbon\Carbon::parse($schedulejob->interview->scheduled_time)->format('d M Y') }}</td>
    <td>{{ \Carbon\Carbon::parse($schedulejob->interview->scheduled_time)->format('h:i A') }}</td>
    <td>{{ $schedulejob->job->title ?? ''}}</td>
    <td>{{ $schedulejob->job->company_name ?? ''}}</td>
    <td>
      <div class="d-flex gap-3">
        @if(isset($schedulejob->interview->room_id))
            <span>Online</span>
        @endif
        @if(isset($schedulejob->interview->telephonic_interview))
            <span>Telephonic</span>
        @endif
    </div> 
     <td>
                                           
                             @if(isset($schedulejob->interview) && $schedulejob->interview->scheduled_time)
                                                    <span class="countdown text-muted"
                                                          data-countdown="{{ \Carbon\Carbon::parse($schedulejob->interview->scheduled_time)->timestamp }}"
                                                          data-join-url="{{ route('join-interview', $schedulejob->interview->room_id) }}">
                                                        Loading...
                                                    </span>
                                                @else
                                                    <span class="text-danger">Not Scheduled</span>
                                                @endif
</td> 
    <td>
        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#queryModal" data-jobid="{{ $schedulejob->job->id ?? '' }}">Submit Query</button>
         @if(isset($schedulejob->interview->room_id))
        @if(isset($schedulejob->reschedule->id))
    @if($schedulejob->reschedule->status == 0)
        <span class="badge bg-warning text-dark">Pending</span>
    @elseif($schedulejob->reschedule->status == 1)
        <span class="badge bg-danger">Rejected</span>
    @elseif($schedulejob->reschedule->status == 2)
        <span class="badge bg-success">Accepted</span>
    @endif
@else
    <button class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#rescheduleModal"
            data-jobid="{{ $schedulejob->job->id ?? '' }}">
        Request to Reschedule
    </button>
@endif
@endif

 @if(isset($schedulejob->interview->telephonic_interview))
 @if(isset($schedulejob->telreschedule->id))
    @if($schedulejob->telreschedule->status == 0)
        <span class="badge bg-warning text-dark">Pending Telephonic</span>
    @elseif($schedulejob->telreschedule->status == 1)
        <span class="badge bg-danger">Rejected Telephonic</span>
    @elseif($schedulejob->telreschedule->status == 2)
        <span class="badge bg-success">Accepted Telephonic</span>
    @endif
@else
    <button class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#telrescheduleModal"
            data-jobid="{{ $schedulejob->job->id ?? '' }}">
        Request to Reschedule Telephonic
    </button>
@endif
@endif




@if(isset($schedulejob->interviewconfirm->id))
    <span class="badge bg-info">Confirmation Sent</span>
@else
    <button class="btn btn-sm btn-success"
            data-bs-toggle="modal"
            data-bs-target="#confirmModal"
            data-jobid="{{ $schedulejob->job->id ?? '' }}">
        Confirm Availability
    </button>
@endif

         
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
  
@empty
<tr>
    <td colspan="5" class="text-center text-muted">No schedule any interview</td>
</tr>
@endforelse

      </tbody>
    </table>
      {{ $interviewScheduleJob->withQueryString()->links('pagination::bootstrap-5') }}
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
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Request</button>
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



@endsection


