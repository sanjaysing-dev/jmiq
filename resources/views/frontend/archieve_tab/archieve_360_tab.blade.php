@extends('frontend.layouts.master')
@section('title', __('archieve_dashboard'))
@section('content')

<style>
  .nav-tabs {
    border-bottom: none;
  }

  .nav-tabs .nav-link {
    background-color: #dcdcdc;
    color: #000;
    border: none;
    position: relative;
    border-radius: 0;
    margin-right: 2px;
    font-size: 14px;
    font-weight: 600;
  }

  .nav-tabs .nav-link.active {
    background-color: #007bff;
    color: #fff;
  }

  .notification-badge {
    position: absolute;
    top: -10px;
    right: 10px;
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
</style>

<section class="profile-dashboard-section p-t-50 p-b-80 p-b-md-50 p-t-sm-30">
  <div class="container container-1278">
    <div class="row">
      @include('frontend.profile.sidebar')

      <div class="col-md-9">
        <div class="dashboard-wrapper">

          <!-- Tabs -->
          <ul class="nav nav-tabs mt-3" id="customTab" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab-add-marks" data-bs-toggle="tab" data-bs-target="#tab-pane-add-marks" type="button" role="tab">Add Marks</button>
            </li>
            <li class="nav-item position-relative" role="presentation">
              <button class="nav-link" id="tab-graphical-report" data-bs-toggle="tab" data-bs-target="#tab-pane-graphical-report" type="button" role="tab">
                Graphical Digital Report Card
              </button>
            </li>
            <li class="nav-item position-relative" role="presentation">
              <button class="nav-link" id="tab-pre-recorded" data-bs-toggle="tab" data-bs-target="#tab-pane-pre-recorded" type="button" role="tab">
                Online Lecture Delivery (Pre-recorded)
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-language-training" data-bs-toggle="tab" data-bs-target="#tab-pane-language-training" type="button" role="tab">
                Language Training
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-quarterly-tests" data-bs-toggle="tab" data-bs-target="#tab-pane-quarterly-tests" type="button" role="tab">
                Quarterly Academic Assessment Tests
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab-expert-guidance" data-bs-toggle="tab" data-bs-target="#tab-pane-expert-guidance" type="button" role="tab">
                Expert Guidance Engine
              </button>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content p-3 border border-top-0" id="customTabContent">
            <div class="tab-pane fade show active" id="tab-pane-add-marks" role="tabpanel">
              @include('frontend.archieve_tab.add_marks')
            </div>
            <div class="tab-pane fade" id="tab-pane-graphical-report" role="tabpanel">
              @include('frontend.archieve_tab.graphical_digital_report_card')
            </div>
            <div class="tab-pane fade" id="tab-pane-pre-recorded" role="tabpanel">
              @include('frontend.archieve_tab.online_lecture_delivery')
            </div>
            <div class="tab-pane fade" id="tab-pane-language-training" role="tabpanel">
              @include('frontend.archieve_tab.language_training')
            </div>
            <div class="tab-pane fade" id="tab-pane-quarterly-tests" role="tabpanel">
              @include('frontend.archieve_tab.quarterly_academic_assessment_tests')
            </div>
            <div class="tab-pane fade" id="tab-pane-expert-guidance" role="tabpanel">
              @include('frontend.archieve_tab.expert_guidance_engine')
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<!-- Bootstrap 5 JS -->
<script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>
@endpush
