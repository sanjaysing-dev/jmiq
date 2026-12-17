@extends('backend.layouts.companymaster')
@section('title', __('create-test'))
@section('content')
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{static_asset('frontend/recruit/create-test.css')}}?v={{ setting('current_version') }}">
<section class="my-balance-section p-b-80 p-b-sm-50 p-t-sm-30">

  <!-- Main Content -->
  <div class="container test-title-row">
    <div class="d-flex align-items-center mb-2">
      <div class="test-title">testttt</div>
      <i class="fa-solid fa-circle-xmark text-danger" style="font-size:1.16rem;"></i>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <!-- Left side: duration and points -->
      <div class="test-meta">
        <i class="fa-regular fa-clock"></i> 2 hours
        <span class="mx-3"><i class="fa-solid fa-table-cells"></i> 0 point</span>
      </div>
      <!-- Right side: actions -->
      <div class="d-flex align-items-center">
        <button class="btn btn-option mr-2">
          <i class="fa-solid fa-laptop"></i> TRY THIS TEST
        </button>
        <button class="btn btn-option btn-lock mr-2">
          <i class="fa-solid fa-lock mr-2"></i> LOCK
        </button>
        <button class="btn btn-option">
          <i class="fa-solid fa-user-group mr-2"></i> INVITE CANDIDATES
        </button>
      </div>
    </div>

    <!-- Tabs -->
    <div class="custom-tabs">
      <ul class="nav nav-tabs" id="testTabs" role="tablist">
        <li class="nav-item">
          <a class="nav-link active" id="problems-tab" data-toggle="tab" href="#problems" role="tab">PROBLEMS <span class="badge">0</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link _link" id="settings-tab" data-toggle="tab" href="#settings" role="tab">GENERAL SETTINGS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link _link" id="advanced-tab" data-toggle="tab" href="#advanced" role="tab">ADVANCED SETTINGS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="candidates-tab" data-toggle="tab" href="#candidates" role="tab">CANDIDATES <span class="badge">0</span></a>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="problems" role="tabpanel">
          <div class="card problems-card">
            <div class="card-header">
              Problems
              <div class="header-icons">
                <i class="fa-solid fa-gear"></i>
                
                <!-- Dropdown for + -->
                <div class="dropdown d-inline-block">
                  <i class="fa-solid fa-plus" id="plusMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="cursor:pointer;"></i>
                  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="plusMenu">
                      <a class="dropdown-item" href="#"><i class="fa-regular fa-square-plus"></i> Add problems in this section</a>
                      <a class="dropdown-item" href="#" data-toggle="modal" data-target="#newSectionModal">
                      <i class="fa-solid fa-list"></i> Add a new section in test
                      </a>
                  </div>
                </div>

                <i class="fa-solid fa-chevron-up"></i>
              </div>
            </div>
            <div class="card-body">
              <div class="no-problems">No problems added yet.</div>
              <a href="#" class="add-problem-link">ADD PROBLEMS</a>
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
  <div class="modal fade" id="newSectionModal" tabindex="-1" role="dialog" aria-labelledby="newSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content _modal">

        <!-- Modal Header -->
        <div class="modal-header _test">
          <h5 class="modal-title text-white" id="newSectionModalLabel">Create a new section</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
          <div class="form-group">
            <label for="sectionName" class="font-weight-bold">Name</label>
            <input type="text" class="form-control" id="sectionName" placeholder="A descriptive name helps.">
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-link text-danger font-weight-bold" data-dismiss="modal">CANCEL</button>
          <button type="button" class="btn btn-secondary" id="createSectionBtn" disabled>CREATE SECTION</button>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('js')
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
 <script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>
<script>
  const sectionInput = document.getElementById("sectionName");
  const createBtn = document.getElementById("createSectionBtn");

  sectionInput.addEventListener("input", function() {
    createBtn.disabled = !this.value.trim();
  });
</script>
@endpush
