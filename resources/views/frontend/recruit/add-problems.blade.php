@extends('frontend.layouts.master')
@section('title', __('add-problems'))
@section('content')

  <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{static_asset('frontend/recruit/add-problems.css')}}?v={{ setting('current_version') }}">
    <section class="my-balance-section p-b-80 p-b-sm-50 p-t-sm-30">
        <div class="container-fluid p-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
      <!-- Available libraries -->
      <div class="sidebar">
        <h6>Available libraries</h6>
        <a href="#"><i class="fa-solid fa-cart-shopping"></i> DoSelect questions</a>
        <a href="#"><i class="fa-regular fa-file-lines"></i> My company questions</a>
      </div>

      <!-- Filters Card -->
      <div class="sidebar1">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0 fw-semibold text-secondary">Filters</h6>
          <button class="clear-btn">CLEAR ALL</button>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <label class="toggle-label mb-0" for="aiToggle">
            AI Evaluated Questions Only
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#114378" viewBox="0 0 24 24" style="margin-left:6px;">
              <path d="M8 12l-2 4-4 2 4 2 2 4 2-4 4-2-4-2-2-4zm8-12l-2 4-4 2 4 2 2 4 2-4 4-2-4-2-2-4zm2 12l-1 2-2 1 2 1 1 2 1-2 2-1-2-1-1-2z"/>
            </svg>
          </label>
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" id="aiToggle">
          </div>
        </div>
      </div>

      <!-- Problem Type Card -->
      <div class="sidebar">
        <h6 class="fw-bold mb-2">Problem type</h6>
        <div class="d-flex flex-wrap">
          <span class="badge-filter">All</span>
          <span class="badge-filter">Coding</span>
          <span class="badge-filter">Language-specific</span>
          <span class="badge-filter">Data Science</span>
          <span class="badge-filter">DataScience Jupyter NoteBook</span>
          <span class="badge-filter">Database</span>
        </div>
      </div>

      <!-- New Sections -->
      <div class="input-card">
        <h6 class="fw-semibold mb-2">Technology</h6>
        <input type="text" placeholder="Search for a technology...">
      </div>

      <div class="input-card">
        <h6 class="fw-semibold mb-2">Tags</h6>
        <input type="text" placeholder="Search for a tag...">
      </div>

      <div class="input-card">
        <h6 class="fw-semibold mb-2">Other filters</h6>
        <div class="d-flex justify-content-between align-items-center">
          <span class="fw-medium">Level</span>
          <select>
            <option>All</option>
            <option>Easy</option>
            <option>Medium</option>
            <option>Hard</option>
          </select>
        </div>
      </div>

    </div>

    <!-- Main Content -->
    <div class="col-md-9">
      <!-- Search bar -->
      <div class="search-bar">
        <div class="input-group">
          <span class="input-group-text bg-white border-0">
            <i class="fa-solid fa-magnifying-glass text-muted"></i>
          </span>
          <input type="text" class="form-control border-0 shadow-none" placeholder="Search for a technology, type or level...">
        </div>
      </div>

      <!-- Question Cards -->
      <div class="question-card">
        <i class="fa-solid fa-plus plus-icon"></i>
        <h6>GenAi User: Safety-critical</h6>
        <p class="meta">
          <span><i class="fa-regular fa-list-alt"></i> MCQ</span>
          <span><i class="fa-regular fa-circle-dot"></i> Single</span>
          <span><i class="fa-solid fa-signal" style="color: #6c757d; font-size: 13px;"></i> Easy</span>
          <span><i class="fa-regular fa-clock"></i> 3 mins</span>
          <span><i class="fa-solid fa-coins"></i> 5 points</span>
        </p>
        <div>
          <span class="tag">List of Do's and Don'ts</span>
          <span class="tag">GenAi User</span>
          <span class="tag">CHT</span>
          <span class="tag">Reverified</span>
          <span class="tag">Ethical and Responsible AI</span>
        </div>
        <p class="mt-2 mb-0 _para">Which of the following represents a critical "DON'T" when deploying AI in safety-critical applications?</p>
      </div>

      <div class="question-card">
        <i class="fa-solid fa-plus plus-icon"></i>
        <h6>GenAi User: Nested</h6>
        <p class="meta">
          <span><i class="fa-regular fa-list-alt"></i> MCQ</span>
          <span><i class="fa-regular fa-circle-dot"></i> Single</span>
          <span><i class="fa-solid fa-signal" style="color: #6c757d; font-size: 13px;"></i> Easy</span>
          <span><i class="fa-regular fa-clock"></i> 3 mins</span>
          <span><i class="fa-solid fa-coins"></i> 5 points</span>
        </p>
        <div>
          <span class="tag">Delimiters Prompting</span>
          <span class="tag">GenAi User</span>
          <span class="tag">CHT</span>
          <span class="tag">Reverified</span>
          <span class="tag">Prompt Engineering</span>
        </div>
        <p class="mt-2 mb-0 _para">How do nested delimiters affect model interpretation compared to single-level separation?</p>
      </div>

      <div class="question-card">
        <i class="fa-solid fa-plus plus-icon"></i>
        <h6>GenAi User: Test Report Structuring</h6>
        <p class="meta">
          <span><i class="fa-regular fa-list-alt"></i> MCQ</span>
          <span><i class="fa-regular fa-circle-dot"></i> Single</span>
          <span><i class="fa-solid fa-signal" style="color: #6c757d; font-size: 13px;"></i> Medium</span>
          <span><i class="fa-regular fa-clock"></i> 3 mins</span>
          <span><i class="fa-solid fa-coins"></i> 5 points</span>
        </p>
        <div>
          <span class="tag">Delimiters Prompting</span>
          <span class="tag">GenAi User</span>
          <span class="tag">CHT</span>
          <span class="tag">Reverified</span>
          <span class="tag">Prompt Engineering</span>
        </div>
        <p class="mt-2 mb-0 _para">
          Your automotive testing team requires AI assistance for generating test reports that integrate execution logs, 
          failure analysis data, performance metrics, and compliance verification results. Current AI outputs mix these 
          elements, making it difficult to extract specific information for regulatory submissions...
        </p>
      </div>
    </div>
  </div>
</div>

</section>


@endsection
