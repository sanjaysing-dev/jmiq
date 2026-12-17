<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recruit Test Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
  <!-- Header/Navbar -->
  @include('frontend.layouts.header.companyheader')

  <!-- Main Content -->
  <div class="container test-title-row">
    <div class="d-flex align-items-center mb-2">
      <div class="test-title">{{ $data['test_name'] }}</div>
        <a href="{{ route('company.dotest.index') }}">
          <i class="fa fa-times-circle text-danger" style="font-size: 1.16rem;"></i>
       </a>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <!-- Left side: duration, sections, date, points -->
    <div class="test-meta">
        <i class="fa-regular fa-clock"></i> {{ $data['duration'] }} minutes

        <span class="mx-3">
            <i class="fa-solid fa-list"></i> {{ $data['total_sections'] }} sections
        </span>

        {{-- <span class="mx-3">
            <i class="fa-regular fa-calendar"></i>
            {{ \Carbon\Carbon::parse($data['start_time'])->format('h:i a, M d') }}
            -
            {{ \Carbon\Carbon::parse($data['end_time'])->format('h:i a, M d') }}
        </span> --}}

        <span class="mx-3">
            <i class="fa-solid fa-star"></i> {{ $data['total_marks'] }} points
        </span>
    </div>

    <!-- Right side: actions -->
    <div class="d-flex align-items-center">
        <button class="btn btn-option mr-2">
            <i class="fas fa-laptop"></i> TRY THIS TEST
        </button>
        <button class="btn btn-option btn-lock mr-2">
            <i class="fa fa-lock mr-2"></i> LOCK
        </button>
        <button class="btn btn-option">
            <a href="{{ url('company/dotest/'.$data['test_id'].'/invite') }}"
><i class="fa fa-user-group mr-2"></i> INVITE CANDIDATES</a>
        </button>
    </div>
</div>

    <!-- Tabs -->
    <div class="custom-tabs">
      <ul class="nav nav-tabs" id="testTabs" role="tablist">
        <li class="nav-item">
          <a class="nav-link active" id="problems-tab" data-toggle="tab" href="#problems" role="tab">PROBLEMS <span class="badge">{{$data['total_questions']}}</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link _set" id="settings-tab" data-toggle="tab" href="#settings" role="tab">GENERAL SETTINGS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link _set" id="advanced-tab" data-toggle="tab" href="#advanced" role="tab">ADVANCED SETTINGS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="candidates-tab" data-toggle="tab" href="#candidates" role="tab">CANDIDATES <span class="badge">{{$data['total_invitations']}}</span></a>
        </li>
      </ul>
      <div class="tab-content">
        
      <!-- problem section -->
       <div class="tab-pane fade show active" id="problems" role="tabpanel">
        <div class="row">
          <div class="col-md-12">

            <!-- ===================== SECTIONS LIST ===================== -->
            <div id="sectionsContainer">
              @foreach($data['sections'] as $section)
                <div class="sections-wrapper" data-id="{{ $section['section_id'] }}">
                  <div class="card problems-card">
                    <div class="card-header d-md-flex justify-content-between align-items-center">
                      <div class="_dots d-md-flex align-items-center">
                        <i class="fa fa-ellipsis-v handle me-1"></i>
                        <i class="fa fa-ellipsis-v handle me-2"></i>
                        <span class="_tests fw-semibold">{{ $section['section_name'] }}</span>
                      </div>

                      <div class="header-icons d-md-flex align-items-center">
                        <!-- Edit Section -->
                        <a href="javascript:void(0);"
                          class="editSectionBtn me-2"
                          data-toggle="modal"
                          data-target="#editSectionModal"
                          data-id="{{ $section['section_id'] }}"
                          data-name="{{ $section['section_name'] }}"
                          data-test="{{ $data['test_id'] }}">
                          <i class="fa fa-gear"></i>
                        </a>

                        <!-- Dropdown Menu -->
                        <div class="dropdown d-inline-block me-2">
                          <i class="fa fa-plus" id="plusMenu{{ $section['section_id'] }}"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                            style="cursor:pointer;"></i>

                          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="plusMenu{{ $section['section_id'] }}">
                            <a class="dropdown-item"
                              href="{{ url('company/dotest/'.$data['test_id'].'/section/'.$section['section_id'].'/add-problem') }}">
                              <i class="fa fa-plus-square"></i> Add problems in this section
                            </a>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#newSectionModal">
                              <i class="fa fa-list"></i> Add a new section in test
                            </a>
                          </div>
                        </div>

                        <i class="fas fa-chevron-up toggle-section" style="cursor:pointer;"></i>
                      </div>
                    </div>

                    <div class="adding-problems text-muted px-3 py-2 small">
                      <i class="fas fa-info-circle me-1"></i>
                      Using {{ count($section['questions']) }} of {{ count($section['questions']) }} Problems in this section
                    </div>

                    <div class="question-card px-3 pb-3">
                      @forelse($section['questions'] as $q)
                        <div class="question-block border-bottom py-2">
                          <div class="question-actions">
                            <i class="fa-solid fa-ellipsis-vertical plus-icon kk toggle-delete"></i>
                            <i class="fa-solid fa-times remove-icon text-danger d-none"
                              data-question-id="{{ $q['question']['id'] }}"
                              data-test-id="{{ $data['test_id'] }}"></i>
                          </div>
                          <h6>{{ $q['question']['title'] ?? 'Untitled Question' }}</h6>
                           <h6>Question:{{ $q['question']['qname'] ?? '-' }}</h6>
                          <p class="meta text-muted small mb-0">
                            <span><i class="fa-regular fa-list-alt"></i> {{ $q['question']['type'] ?? '-' }}</span>
                            <span><i class="fa-regular fa-circle-dot"></i> {{ $q['question']['option_type'] ?? '-' }}</span>
                            <span><i class="fa-solid fa-signal"></i> {{ $q['question']['difficulty'] ?? '-' }}</span>
                            <span><i class="fa-regular fa-clock"></i> {{ $q['question']['duration'] ?? 0 }} mins</span>
                            <span><i class="fa-solid fa-coins"></i> {{ $q['question']['points'] ?? 0 }} points</span>
                          </p>
                        </div>
                      @empty
                        <div class="no-problems text-muted px-3 py-2">No problems in this section.</div>
                      @endforelse
                    </div>
                  </div>
                </div>
              @endforeach
            </div>

            <!-- ===================== EMPTY STATE (NO SECTIONS) ===================== -->
            @if($data['sections']->count() == 0 && $data['total_questions'] == 0)
            <div class="sections-wrapper">
              <div class="card problems-card">
                <div class="card-header d-md-flex justify-content-between align-items-center">
                  <div class="header-title fw-semibold">Problems</div>

                  <div class="header-icons d-md-flex align-items-center">
                    <i class="fa fa-gear me-2"></i>

                    <div class="dropdown d-inline-block me-2">
                      <i class="fa fa-plus" id="plusMenuEmpty"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                        style="cursor:pointer;"></i>

                      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="plusMenuEmpty">
                        <a class="dropdown-item disabled" href="#">
                          <i class="fa-regular fa-square-plus"></i> Add problems in this section
                        </a>
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#newSectionModal">
                          <i class="fa-solid fa-list"></i> Add a new section in test
                        </a>
                      </div>
                    </div>

                    <i class="fas fa-chevron-up toggle-section" style="cursor:pointer;"></i>
                  </div>
                </div>

                <div class="card-body text-center py-5">
                  <div class="no-problems text-muted mb-3">No problems added yet.</div>
                  <!--  -->
                  <div class="dropdown d-inline-block me-2">
                          <i class="fa fa-plus" id="plusMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor:pointer;"></i>

                          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="plusMenu2">
                            <a class="dropdown-item disabled" href="http://127.0.0.1:8000/company/dotest/2/section/2/add-problem">
                              <i class="fa fa-plus-square"></i> Add problems in this section
                            </a>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#newSectionModal">
                              <i class="fa fa-list"></i> Add a new section in test
                            </a>
                          </div>
                        </div>
                  <!--  -->
                  <a href="#" class="add-problem-link text-primary fw-semibold">
                     ADD PROBLEMS
                  </a>
                </div>
              </div>
            </div>
            @endif

          </div>
        </div>
      </div>

      <!--  end problem section-->

        <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
      <!-- ✅ General Settings content here -->
      <div class="details-box">
    <div class="details-header">Details</div>
    <div class="details-content">

        <form id="updateTestForm">
            @csrf

            <input type="hidden" name="test_id" value="{{ $data['test_id'] }}">

            <div class="form-group">
                <div class="label">Test name</div>
                <input type="text" name="name" class="form-control"
                       value="{{ $data['test_name'] ?? '' }}">
                <div class="helper">A descriptive name helps.</div>
            </div>

            <div class="form-group">
                <div class="form-row">
                    <div class="form-group">
                        <div class="label">Duration (in minutes)</div>
                        <input type="number" name="duration" class="form-control"
                               value="{{ $data['duration'] ?? '' }}">
                        <div class="helper">Must be between 1-180. The time candidate gets to finish this test.</div>
                    </div>
                    <div class="form-group">
                        <div class="label">Cut-off percentage</div>
                        <input type="number" name="cutoff" class="form-control"
                               value="{{ $data['cutoff'] ?? '' }}">
                        <div class="helper">Candidates scoring equal to or more than this would be marked as Passed.</div>
                    </div>


                     <div class="form-group">
                        <div class="label">Total Question</div>
                        <input type="number" name="total_questions" class="form-control"
                               value="{{ $data['tq'] ?? '' }}">
                    </div>
                    
                </div>
            </div>

           <div class="form-group">
    <label class="instructions">Instructions</label>
    <div class="helper _instrut">
        Be as descriptive as possible. This will be shown on the test’s front page.
    </div>

    <!-- Quill Editor Container -->
    <div id="editor">
        {!! $data['instructions'] ?? '' !!}
    </div>

    <!-- Hidden input to send with form -->
    <input type="hidden" name="instructions" id="instructions">
</div>


            <!-- Difficulty -->
            <div class="form-group">
                <div class="label instructions">Difficulty level</div>
                <div class="helper">Proper difficulty level helps categorizing tests.</div>
                <div class="radio-row">
                    <label><input type="radio" name="difficulty" value="easy"
                        {{ ($data['difficulty'] ?? '') == 'easy' ? 'checked' : '' }}> Easy</label>
                    <label><input type="radio" name="difficulty" value="medium"
                        {{ ($data['difficulty'] ?? '') == 'medium' ? 'checked' : '' }}> Medium</label>
                    <label><input type="radio" name="difficulty" value="hard"
                        {{ ($data['difficulty'] ?? '') == 'hard' ? 'checked' : '' }}> Hard</label>
                </div>
            </div>

            <!-- Tags -->
            <div class="form-group">
                <div class="label instructions">Tags</div>
                <div class="helper tags">Tags let you organize your tests better. Add theme-based or campaign tags.</div>
                
                <input type="text" name="tags" class="form-control" value="{{ $data['tags'] ?? '' }}">
            </div>

            <button type="submit" class="save-btn">SAVE DETAILS</button>
        </form>
    </div>
</div>

        </div>

    {{--  general end --}}

    <div class="tab-pane fade" id="advanced" role="tabpanel">

  <!-- ✅ Test Scheduling -->
  <div class="container mb-4">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        Test Schedule
      </div>
      <div class="card-body">
        <form id="scheduleForm">
          @csrf
          <input type="hidden" name="test_id" value="{{ $data['test_id'] }}">

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="start_time" class="form-label fw-semibold">Start Time</label>
              <input type="datetime-local" class="form-control" name="start_time" id="start_time" 
                     value="{{ $data['start_time'] ?? '' }}">
            </div>
            <div class="col-md-6">
              <label for="end_time" class="form-label fw-semibold">End Time</label>
              <input type="datetime-local" class="form-control" name="end_time" id="end_time"
                     value="{{ $data['end_time'] ?? '' }}">
            </div>
          </div>

          <button type="submit" class="btn btn-success">
            <i class="fas fa-save me-2"></i> Save Schedule
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- ✅ Clone Test Section -->
  <div class="container mb-4">
    <div class="card shadow-sm">
      <div class="card-header">
        Actions
      </div>
      <div class="card-body">
        <div class="clone-section">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6>Clone this test</h6>
              <p class="mb-0">
                Create a duplicate of this test. All problems and sections will be copied in the new test. 
                Candidate data will not be copied.
              </p>
            </div>
            <button class="btn btn-primary clone-test" data-id="{{ $data['test_id'] }}">
              <i class="fas fa-copy me-2"></i> Clone Test
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ✅ Danger Zone -->
  <div class="container">
    <div class="danger-zone border rounded">
      
      <div class="p-3">
        <div class="action-row d-flex justify-content-between align-items-center mb-3">
          <div class="action-text">
            <h6>Archive this test</h6>
            <p>You will not be able to invite anyone to this test. You can unarchive the test later, though.</p>
          </div>
         
          @if(isset($data['test_id']) && $data['status'] == 'archived')
              <p class="text-danger mt-2 fw-semibold">This test is alreday archived.</p>
          @else 
              <button class="btn btn-outline-danger btn-archive" type="button" data-id="{{ $data['test_id'] }}">
              <i class="fas fa-archive"></i> ARCHIVE TEST
              </button>
          @endif
        </div>

        <div class="action-row d-flex justify-content-between align-items-center">
          <div class="action-text">
            <h6>Cancel this test</h6>
            <p>All pending invites to this test will be deleted. You will not be able to invite anyone to this test. The test will be archived.</p>
          </div>
         
          @if(isset($data['test_id']) && $data['is_canceled'] == 1)
              <p class="text-danger mt-2 fw-semibold">This test is alreday canceled.</p>
          @else 
               <button class="btn btn-outline-danger cancel-test" type="button" data-id="{{ $data['test_id'] }}">
                <i class="fas fa-times-circle"></i> CANCEL TEST
                </button>
          @endif
        </div>
      </div>
    </div>
  </div>

</div>
         
{{-- //new tab --}}

<!-- ===================== CANDIDATES TAB ===================== -->
  <div class="tab-pane fade" id="candidates" role="tabpanel">
        <div class="tab-content">
        <div class="tab-pane fade show active" id="candidates">
            <div class="row">
                <!-- Left Filters -->
                <div class="col-md-4">
                    <div class="filter-container">
                        <div class="filter-header">
                            <span class="filters">Filters</span>
                            <button class="clear">Clear</button>
                        </div>
                        
                        <div class="filter">
                          @php
                            $statusCounts = collect($data['invitations'] ?? [])->groupBy(function($inv) {
                                return strtolower($inv['status'] ?? 'unknown');
                            })->map->count();

                            $statuses = [
                                'accepted' => 'Accepted',
                                'rejected' => 'Rejected',
                                'pending' => 'Pending',
                                'expired' => 'Expired',
                                'currently-taking' => 'Currently Taking',
                                'completed' => 'Completed'
                            ];
                            @endphp
                            <select id="status-select" style="width:300px;">
                                <option value="">Status</option>
                                @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}" data-count="{{ $statusCounts[$key] ?? 0 }}">
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter" style="position: relative;">
                            <input type="text" id="daterange" class="daterange-input" placeholder="Invited on" />
                            <i class="fa-solid fa-caret-down"
                               style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; color: #888888; font-size: 12px;">
                            </i>
                        </div>
                        <!-- <div class="checkbox-container">
                            <label class="checkbox-label">
                                <input type="checkbox" id="invited-by-me"> Invited by me
                            </label>
                        </div> -->
                    </div>
                </div>

                <!-- Right Table -->
                <div class="col-md-8">
                    <div class="addproblem">
                        <div class="report">
                            <div class="search-bar">
                                <input type="text" placeholder="Search for a candidate..." />
                            </div>
                            <div class="download-report">
                                <button><i class="fa fa-cloud-download"></i> DOWNLOAD REPORT</button>
                            </div>
                        </div>

                        <div class="container">
                            @if($data['total_invitations'] > 0)
                                <!-- Top Actions -->
                                <div class="row table-header py-2">
                                    <div class="d-md-flex justify-content-start align-items-center mb-3 top-actions mb-5">
                                        <div class="action-item" id="send-reminders"><i class="fa-regular fa-bell"></i> SEND REMINDERS</div>
                                        <div class="action-item" id="test-duration"><i class="fa-regular fa-clock"></i> CHANGE TEST DURATION</div>
                                        <div class="action-item" id="resend-invitation"><i class="fa-regular fa-envelope"></i> RE-SEND INVITATION</div>
                                        <div class="action-item" id="delete-invitations"><i class="fa-regular fa-trash-can"></i> DELETE INVITATIONS</div>
                                        <div class="action-item"><i class="fa-solid fa-ellipsis-vertical"></i></div>
                                    </div>

                                   
                                    <!-- Header Row -->
                                    <div class="row header-row bg-light py-2 fw-bold border-bottom">
                                        <div class="col-1 d-md-flex align-items-center">
                                            <input type="checkbox" id="select-all">
                                        </div>
                                        <div class="col-3">CANDIDATE</div>
                                        <div class="col-2">STATUS</div>
                                        <div class="col-1">TIME</div>
                                        <div class="col-2">TOTAL SCORE</div>
                                        <div class="col-2">% SCORE</div>
                                        <div class="col-1 text-center">MORE</div>
                                    </div>

                                    <!-- Candidate Rows -->
                                    @foreach($data['invitations'] as $inv)
                                    <div class="row candidate-row py-3 align-items-start border-bottom"
                                        data-status="{{ strtolower($inv['status']) }}"
                                        data-invited="{{ $inv['created_at'] ? $inv['created_at']->format('Y-m-d') : '' }}"
                                        data-invited-by="{{ $inv['invited_by'] ?? '' }}"
                                        data-name="{{ strtolower($inv['name']) }}">

                                        <!-- Select -->
                                        <div class="col-1">
                                            <input type="checkbox" class="candidate-checkbox" value="{{ $inv['inviteid'] }}">
                                        </div>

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
                                        <div class="col-1">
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
                                        <div class="col-2">
                                            <span class="mobile-label d-md-none">% Score</span>
                                            @php
                                                $score = is_numeric($inv['score']) ? (float)$inv['score'] : 0;
                                                $total = is_numeric($data['total_marks']) ? (float)$data['total_marks'] : 0;
                                            @endphp
                                            @if($total > 0)
                                                {{ round(($score / $total) * 100, 1) }}%
                                            @else
                                                --
                                            @endif
                                        </div>

                                        <!-- Review -->
                                        <div class="col-1 text-center _review">
                                            <button class="btn btn-sm btn-outline-primary review-btn _score"
                                                    data-id="{{ $inv['id'] }}"
                                                    data-test-id="{{ $data['test_id'] }}">
                                                Review
                                            </button>
                                            @if($inv['id'] &&  $data['test_id'])

                                            <a href="{{route("company.download-score",['inv' => $inv['id'], 'test_id' => $data['test_id']] )}}" class="btn btn-sm btn-outline-primary download-btn _score mt-2">
                                                Download
                                            </a>
                                            @endif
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
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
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
        <div id="review-content" class="text-start" style="display:none;">
          <div id="answers-container"></div>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        @if(!empty($inv['id']) && !empty($data['test_id']))
          <div class="text-end mt-3">
            <button 
                id="submit-marks-btn" 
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

  <!-- Modal -->
  <div class="modal fade" id="newSectionModal" tabindex="-1" role="dialog" aria-labelledby="newSectionModalLabel"     aria-hidden="true">
    <div class="modal-dialog" role="document">
      <form action="{{ route('company.dotest.addSection', $data['test_id']) }}" method="POST">
        @csrf
        <div class="modal-content">
          <div class="modal-header" style="background: #3f51b5; color: #fff; border-top-left-radius: 6px; border-top-right-radius: 6px;">
            <h5 class="modal-title" id="newSectionModalLabel">Create a new section</h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>

          <div class="modal-body">
            <div class="form-group">
              <label for="sectionName" class="font-weight-bold">Name</label>
              <input type="text" class="form-control" id="sectionName" name="name" placeholder="A descriptive name helps." required>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-link text-danger font-weight-bold" data-dismiss="modal">CANCEL</button>
            <button type="submit" class="btn btn-secondary" id="createSectionBtn" disabled>CREATE SECTION</button>
          </div>
        </div>
      </form>
    </div>
  </div>

{{-- edit section --}}
<div class="modal fade" id="editSectionModal" tabindex="-1" role="dialog" aria-labelledby="editSectionModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="editSectionForm" action="{{ route('company.dotest.update_section') }}" method="POST">
      @csrf
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header" style="background: #3f51b5; color: #fff; border-top-left-radius: 6px; border-top-right-radius: 6px;">
          <h5 class="modal-title" id="editSectionModalLabel">Edit Section</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          <!-- Hidden Inputs -->
         
          <input type="hidden" id="manage_test_section_id" name="manage_test_section_id">
        
          <!-- Section Name Input -->
          <div class="form-group">
            <label for="edit_section_name" class="font-weight-bold">Section Name</label>
            <input 
              type="text" 
              class="form-control" 
              id="edit_section_name" 
              name="name" 
              placeholder="Enter section name" 
              required
            >
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-link text-danger font-weight-bold" data-dismiss="modal">
            CANCEL
          </button>
          <button type="submit" class="btn btn-secondary font-weight-bold" id="">
            UPDATE SECTION
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

 
<!-- Modal -->
<div class="modal fade" id="extendDurationModal" tabindex="-1" aria-labelledby="extendDurationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="extendDurationModalLabel">Change Test Duration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="extendDurationForm">
          <div class="mb-3">
            <label for="extraMinutes" class="form-label">Duration (in minutes)</label>
            <input type="number" class="form-control" id="extraMinutes" name="extraMinutes" max="180" placeholder="Enter minutes"   value="{{ $data['duration'] ?? '' }}" required>
            <small class="text-muted">Must be between 1–180</small>
          </div>
          <input type="hidden" name="test_id" id="test_id" value="{{ $data['test_id'] }}">
          <button type="submit" class="btn btn-primary w-100">Update Duration</button>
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
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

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

<script src="{{ static_asset('frontend/js/company-todo-problems.js') }}"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>