@extends('backend.layouts.master')
@section('title', __('Recruit Test Page'))
 @section('content')
  <!-- Bootstrap CSS v4+ -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Font Awesome v6+ -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
  <link href="{{ static_asset('frontend/css/jsdelivr.daterangepicker.css') }}" rel="stylesheet">

  <link href="{{ static_asset('frontend/css/jsdelivr.select2.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ static_asset('frontend/css/company-style.css') }}?v={{ time() }}">
</head>
<body>
  

  <!-- Main Content -->
  <div class="container test-title-row">
    <div class="d-flex align-items-center mb-2">
      <div class="test-title">{{ $data['test_name'] }}</div>

    </div>

    <div class="d-flex justify-content-end mt-3">
    <lebal class="p-lg-12">First select range </lebal>
    <select id="percentage-filter" class="form-select" style="width: 20%;">
        <option value="">Select Percentage Range</option>
        <option value="0-5">0% - 5%</option>
        <option value="5-10">5% - 10%</option>
        <option value="10-15">10% - 15%</option>
        <option value="15-20">15% - 20%</option>
        <option value="20-25">20% - 25%</option>
        <option value="25-30">25% - 30%</option>
        <option value="30-35">30% - 35%</option>
        <option value="35-40">35% - 40%</option>
        <option value="40-45">40% - 45%</option>
        <option value="45-50">45% - 50%</option>
        <option value="50-55">50% - 55%</option>
        <option value="55-60">55% - 60%</option>
        <option value="60-65">60% - 65%</option>
        <option value="65-70">65% - 70%</option>
        <option value="70-75">70% - 75%</option>
        <option value="75-80">75% - 80%</option>
        <option value="80-85">80% - 85%</option>
        <option value="85-90">85% - 90%</option>
        <option value="90-95">90% - 95%</option>
        <option value="95-100">95% - 100%</option>
    </select>

    <button id="askExpertBtn" class="btn btn-primary ms-3" disabled>
        Ask Expert
    </button>
</div>

<div id="no-data-message" class="text-center mt-3" style="display:none; font-weight:600; color:#d9534f;">
    No candidates found in this percentage range.
</div>


    <!-- Tabs -->
    <div class="custom-tabs">
      <ul class="nav nav-tabs" id="testTabs" role="tablist">
        <li class="nav-item">
          <a class="nav-link" id="candidates-tab" data-toggle="tab" href="#candidates" role="tab">CANDIDATES <span class="badge">{{$data['total_invitations']}}</span></a>
        </li>
      </ul>
      
      <div class="tab-content">
        

        
    {{--  general end --}}

    

</div>
                        <div class="container">
                            @if($data['total_invitations'] > 0)
                                <!-- Top Actions -->
                                <div class="row table-header py-2">

                                   
                                    <!-- Header Row -->
                                    <div class="row header-row bg-light py-2 fw-bold border-bottom">
                                        <div class="col-3">CANDIDATE</div>
                                        <div class="col-2">STATUS</div>
                                        <div class="col-3">TIME</div>
                                        <div class="col-2">TOTAL SCORE</div>
                                        <div class="col-2">% SCORE</div>
                                    </div>

                                    <!-- Candidate Rows -->
                                    @foreach($data['invitations'] as $inv)
                                    <div class="row candidate-row py-3 align-items-start border-bottom"
                                    data-id="{{ $inv['inviteid'] }}"
                                        data-status="{{ strtolower($inv['status']) }}"
                                        data-invited="{{ $inv['created_at'] ? $inv['created_at']->format('Y-m-d') : '' }}"
                                        data-invited-by="{{ $inv['invited_by'] ?? '' }}"
                                        data-name="{{ strtolower($inv['name']) }}">
                            

                                        <!-- Name / Email -->
                                        <div class="col-3">
                                            <span class="mobile-label d-md-none">Candidate</span>
                                            <div class="candidate-name fw-bold">
                                                {{ $inv['name'] ?? 'N/A' }}
                                            </div>
                                            <div class="candidate-info small text-muted" style="word-break: break-all;">
                                                <i class="fas fa-envelope me-1"></i> {{ $inv['email'] ?? '--' }}<br>
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $inv['created_at'] ? $inv['created_at']->format('M d, Y h:i A') : '--' }}
                                            </div>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-2">
                                            <span class="mobile-label d-md-none">Status</span>
                                            @php
                                                $status = strtolower($inv['status']);
                                                $badgeClass = match($status) {
                                                    'completed' => 'bg-success',
                                                    'currently-taking' => 'bg-primary',
                                                    'pending' => 'bg-warning text-dark',
                                                    'expired' => 'bg-secondary',
                                                    'rejected' => 'bg-danger',
                                                    default => 'bg-light text-dark'
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ ucfirst($inv['status']) }}</span>
                                        </div>

                                        <!-- Time -->
                                        <div class="col-3">
                                            <span class="mobile-label d-md-none">Time</span>
                                            @if(!empty($inv['submitted_at']))
                                                {{ \Carbon\Carbon::parse($inv['submitted_at'])->format('M d, Y h:i A') }}
                                            @else
                                                --
                                            @endif
                                        </div>

                                        <!-- Total Score -->
                                        <div class="col-2">
                                            <span class="mobile-label d-md-none">Total Score</span>
                                            {{ $inv['score'] ?? '--' }}
                                        </div>

                                        <!-- Percentage -->
                                        @php
                                            $score = is_numeric($inv['score']) ? (float)$inv['score'] : 0;
                                            $total = is_numeric($data['total_marks']) ? (float)$data['total_marks'] : 0;
                                            $percent = $total > 0 ? round(($score / $total) * 100, 1) : 0;
                                        @endphp

                                        <div class="col-2 percent-score" data-percent="{{ $percent }}">
                                            <span class="mobile-label d-md-none">% Score</span>
                                            {{ $total > 0 ? $percent.'%' : '--' }}
                                        </div>

                                    </div>
                                    @endforeach


                                @if($data['total_invitations'] > 0)
                                    <div class="mt-4 d-flex justify-content-center">
                                        {!! $data['links'] !!}
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-info text-center mt-4">No candidates to show.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== Review Modal ============== -->
<div class="modal fade" id="reviewModal_admin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Review Candidate Submission</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div id="loader" class="py-4">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2">Fetching candidate answers...</p>
        </div>
        <div id="review-content-admin" class="text-start" style="display:none;">
          <div id="answers-container"></div>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        @if(!empty($inv['id']) && !empty($data['test_id']))
          <div class="text-end mt-3">
            <button 
                id="submit-marks-btn-admin" 
                class="btn btn-success" 
                data-ids="{{ $inv['id'] }}" 
                data-test-ids="{{ $data['test_id'] }}">
                <i class="fa fa-check-circle"></i> Approve & Submit Marks
            </button>
        </div>
        @endif

      </div>
    </div>
  </div>
</div>

  </div>
   </div>


        <div class="tab-pane fade" id="settings" role="tabpanel"></div>
        <div class="tab-pane fade" id="advanced" role="tabpanel"></div>
        <div class="tab-pane fade" id="candidates" role="tabpanel"></div>
      </div>
    </div>
  </div>

<div class="modal fade" id="expertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title">Send Email to Candidates</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="expertForm">

                    <input type="hidden" id="candidate_ids" name="candidate_ids" />

                    <input type="hidden" id="sendEmailUrl" value="{{ route('admin.send.expert.email') }}">
                    <div class="mb-3">
                        <label>Email Message</label>
                        <textarea class="form-control" name="message" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success">Send</button>

                </form>
            </div>

        </div>
    </div>
</div>


<!-- Loader Overlay -->
<div id="ajax-loader" style="
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(255, 255, 255, 0.7);
    z-index: 9999;
    justify-content: center;
    align-items: center;">
    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>


  <!-- Scripts -->
{{-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> --}}

<script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundles.min.js') }}"></script>
<script src="{{ static_asset('frontend/js/jsdelivr-select2.min.js') }}"></script>
<script src="{{ static_asset('frontend/js/jsdelivr.moment.min.js') }}"></script>
<script src="{{ static_asset('frontend/js/jsdelivr.daterangepicker.min.js') }}"></script>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="{{ static_asset('frontend/js/jsdelivr.sweetalert2.js') }}"></script>

<script>
    window.APP = {
        baseUrl: "{{ url('/') }}",
        csrfToken: "{{ csrf_token() }}"
    };
</script>
<script>
document.getElementById("percentage-filter").addEventListener("change", function () {

    let range = this.value;
    let noDataMsg = document.getElementById("no-data-message");
    let rows = document.querySelectorAll(".candidate-row");
    let askBtn = document.getElementById("askExpertBtn");

    noDataMsg.style.display = "none";

    let selectedCandidates = [];

    if (!range) {
        rows.forEach(r => r.style.display = "");
        askBtn.disabled = true;
        askBtn.removeAttribute("data-ids");
        return;
    }

    let [min, max] = range.split("-").map(Number);
    let matchCount = 0;

    rows.forEach(row => {
        let percentBox = row.querySelector(".percent-score");
        let percent = Number(percentBox.dataset.percent);
        let candidateId = row.dataset.id;

        if (!isNaN(percent) && percent >= min && percent <= max) {
            row.style.display = "";
            matchCount++;
            selectedCandidates.push(candidateId);
        } else {
            row.style.display = "none";
        }
    });

    if (matchCount === 0) {
        noDataMsg.style.display = "block";
        askBtn.disabled = true;
        askBtn.removeAttribute("data-ids");
    } else {
        askBtn.disabled = false;
        askBtn.setAttribute("data-ids", selectedCandidates.join(","));
    }
});



// Ask Expert Button → Open Modal
document.getElementById("askExpertBtn").addEventListener("click", function () {
    let ids = this.getAttribute("data-ids");
    document.getElementById("candidate_ids").value = ids;

    let modal = new bootstrap.Modal(document.getElementById("expertModal"));
    modal.show();
});


// Submit Email Form
let SEND_URL = document.getElementById("sendEmailUrl").value;

document.getElementById("expertForm").addEventListener("submit", function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch(SEND_URL, {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        Swal.fire("Success", "Email sent successfully!", "success");
        let modalEl = document.getElementById("expertModal");
        let modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        // Form reset (optional)
        document.getElementById("expertForm").reset();
    })
    .catch(err => {
        Swal.fire("Error", "Unable to send email!", "error");
    });
});


</script>



<script src="{{ static_asset('frontend/js/company-todo-problems.js') }}"></script>

{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}

</body>
@endsection