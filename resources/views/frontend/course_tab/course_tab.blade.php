@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))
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
      position: relative;
      top: -50px;
      left: 115px;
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
    .custom-wide-tabs {
    display: flex !important;
    justify-content: space-between;
    width: 100%;
}

.custom-wide-tabs .nav-item {
    flex: 1 !important;
}

.custom-wide-tabs .nav-link {
    text-align: center !important;
    width: 98% !important;
}

  .bg-custom {
    background: #efe6e6bf !important;
  }
  </style>

<section class="profile-dashboard-section p-t-50 p-b-80 p-b-md-50 p-t-sm-30 {{ auth()->user()->education == 'jobseeker' ? 'container py-4' : '' }}">
        <div class="container-fluid">
            <div class="row">
                
                 <div class="col-md-10 mx-auto">
                    <div class="dashboard-wrapper">
<div class="container mt-5">
  <h4><strong>{!! $course->title !!}</strong></h4>

  <!-- Tabs -->
  <ul class="nav nav-tabs mt-3 {{ auth()->user()->education == 'jobseeker' ? 'custom-wide-tabs' : '' }}" id="customTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="updates-tab" data-bs-toggle="tab" data-bs-target="#updates" type="button" role="tab">Upcoming Lectures</button>
      @if((isset($upcoming_update_badge_ulectures) && !empty($upcoming_update_badge_ulectures)) &&  $upcoming_update_badge_ulectures > 0)

        <span class="notification-badge" id="badge-count">{{ ($upcoming_update_badge_ulectures) ?? '' }}</span>

      @endif
    </li>
    <li class="nav-item position-relative" role="presentation">
      <button class="nav-link" id="live-tab" data-bs-toggle="tab" data-bs-target="#live" type="button" role="tab">
        Prerecord Lecture
      </button>
      @if((isset($upcoming_pletures_badge) && !empty($upcoming_pletures_badge)) &&  $upcoming_pletures_badge > 0)

        <span class="notification-badge">{{ ($upcoming_pletures_badge) ?? '' }}</span>

      @endif
    </li>
    <li class="nav-item position-relative" role="presentation">
      <button class="nav-link" id="pre-recorded-tab" data-bs-toggle="tab" data-bs-target="#pre-recorded" type="button" role="tab">
        Upcoming Updates
      </button>
      @if((isset($upcoming_update_badge) && !empty($upcoming_update_badge)) &&  $upcoming_update_badge > 0)

        <span class="notification-badge">{{ ($upcoming_update_badge) ?? '' }}</span>

      @endif

    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="more-updates-tab" data-bs-toggle="tab" data-bs-target="#more-updates" type="button" role="tab">Assigned Tests</button>
      @if((isset($upcoming_atest_badge) && !empty($upcoming_atest_badge)) &&  $upcoming_atest_badge > 0)

        <span class="notification-badge">{{ ($upcoming_atest_badge) ?? '' }}</span>

      @endif
    </li>
    {{-- <li class="nav-item" role="presentation">
      <button class="nav-link" id="more-updates-tab1" data-bs-toggle="tab" data-bs-target="#more-updates1" type="button" role="tab">My Assignment</button>
    </li> --}}
  </ul>

  <!-- Tab Content -->
  <div class="tab-content p-3 border border-top-0" id="customTabContent">
    <div class="tab-pane fade show active" id="updates" role="tabpanel">

      @include('frontend.course_tab.upcoming_lecture')

    </div>
    <div class="tab-pane fade" id="live" role="tabpanel">
          @include('frontend.course_tab.prerecorded_lecture')

    </div>
    <div class="tab-pane fade" id="pre-recorded" role="tabpanel">
            @include('frontend.course_tab.upcoming_updates')
    </div>
    <div class="tab-pane fade" id="more-updates" role="tabpanel">
            @include('frontend.course_tab.assigned_test')
    </div>
     {{-- <div class="tab-pane fade" id="more-updates1" role="tabpanel">
            @include('frontend.course_tab.my_assignment')
     </div> --}}
  </div>
</div>
            </div>
            </div>
            </div>
        </div>
    </section>

    <script>
document.addEventListener("DOMContentLoaded", function () {
    // If URL has a hash like #pre-recorded, activate that tab.
    const hash = window.location.hash;
    if (hash) {
        // Find the tab trigger matching the hash (data-bs-target)
        const trigger = document.querySelector(`[data-bs-target="${hash}"]`);
        if (trigger && typeof bootstrap !== "undefined") {
            // Use Bootstrap's Tab API to show it
            const tab = new bootstrap.Tab(trigger);
            tab.show();
        }
    }
});
</script>

    @endsection