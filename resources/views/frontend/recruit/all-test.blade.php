@extends('frontend.layouts.master')
@section('title', __('recruit'))
@section('content')

  <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{static_asset('frontend/recruit/all-test.css')}}?v={{ time() }}">
    <section class="my-balance-section p-b-80 p-b-sm-50 p-t-sm-30">
        <ul class="nav nav-tabs justify-content-center bg-white shadow-sm">
  <li class="nav-item">
    <a class="nav-link active" href="#">
      <img src="{{asset('images/recruit/recruit.png')}}" alt="Recruit Home">
      Recruit Home
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">
      <img src="{{asset('images/recruit/tests.png')}}" alt="Tests">
      Tests
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">
      <img src="{{asset('images/recruit/library.png')}}" alt="Library">
      Library
    </a>
  </li>
</ul>
<div class="container-fluid my-4">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3 col-lg-2">
        <div class="sidebar">
          <h6>Test Type</h6>
          <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="testType" id="allTests" checked>
            <label class="form-check-label" for="allTests">All Tests</label>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="testType" id="langTests">
            <label class="form-check-label" for="langTests">Language Tests (English)</label>
          </div>
          <h6>Filters</h6>
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="createdByMe">
            <label class="form-check-label _tsts" for="createdByMe">Tests created by me</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="archived">
            <label class="form-check-label" for="archived">Archived tests</label>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-md-9 col-lg-10">
        <!-- Search + Create -->
        <div class="search-bar">
          <input type="text" placeholder="Search for a test...">
          <a href="#" class="btn-create"><i class="fa fa-plus-circle me-2"></i>CREATE NEW TEST</a>
        </div>

        <!-- Test List -->
        <div class="test-list">
          <div class="test-item d-flex">
            <div>
              <div class="title">Full Stack Developer (MEAN) <i class="fa fa-check-circle"></i></div>
              <div class="meta">
                <span><i class="fa-regular fa-file-lines"></i>21 problems in 2 sections</span>
                <span><i class="bi bi-clock"></i>2 hours</span>
                <span><i class="fas fa-users"></i>0 candidate</span>
                <span><i class="fas fa-th-large"></i>70 points</span>
                <span><i class="fas fa-user"></i>Yogesh Dahiya</span>
              </div>
            </div>
            <div class="actions ms-auto">
              <i class="bi bi-person-plus-fill"></i>
              <i class="bi bi-bar-chart-fill"></i>
              <i class="bi bi-three-dots-vertical"></i>
            </div>
          </div>

          <div class="test-item d-flex">
            <div>
              <div class="title">Test for Students <i class="fa fa-check-circle"></i></div>
              <div class="meta">
                <span><i class="fa-regular fa-file-lines"></i>15 problems in 3 sections</span>
                <span><i class="bi bi-clock"></i>30 minutes</span>
                <span><i class="fas fa-users"></i>2 candidates</span>
                <span><i class="fas fa-th-large"></i>113 points</span>
                <span><i class="fas fa-user"></i>Yogesh Dahiya</span>
              </div>
            </div>
            <div class="actions ms-auto">
              <i class="bi bi-person-plus-fill"></i>
              <i class="bi bi-bar-chart-fill"></i>
              <i class="bi bi-three-dots-vertical"></i>
            </div>
          </div>

          <div class="test-item d-flex">
            <div>
              <div class="title">SpeechSense (English) <i class="fa fa-check-circle"></i></div>
              <div class="meta">
                <span><i class="fa-regular fa-file-lines"></i>19 problems in 7 sections</span>
                <span><i class="bi bi-clock"></i>45 minutes</span>
                <span><i class="fas fa-users"></i>0 candidate</span>
                <span><i class="fas fa-th-large"></i>100 points</span>
                <span><i class="fas fa-user"></i>DoSelect Admin</span>
              </div>
            </div>
            <div class="actions ms-auto">
              <i class="bi bi-person-plus-fill"></i>
              <i class="bi bi-bar-chart-fill"></i>
              <i class="bi bi-three-dots-vertical"></i>
            </div>
          </div>
        </div>

        <!-- Pagination -->
       <div class="pagination-controls">
            <span class="page-center">Page: 1</span>
            <div>
                <span>Rows per page:</span>
                <select class="form-select d-inline-block w-auto ms-2">
                <option>10</option>
                <option>20</option>
                <option>50</option>
                </select>
                <span class="ms-3">1–7 of 7</span>
                <button class="btn btn-sm btn-light ms-2"><i class="fa fa-angle-left"></i></button>
                <button class="btn btn-sm btn-light"><i class="fa fa-angle-right"></i></button>
            </div>
        </div>

      </div>
    </div>
  </div>

</section>


@endsection
