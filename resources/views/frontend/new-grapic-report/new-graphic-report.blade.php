@extends('frontend.layouts.master')
<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template3-all.min.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="{{ static_asset('frontend/css/greport-style.css') }}?v={{ time() }}">

@section('content')
<div class="row">
  <div class="col-2">
    @include('frontend.profile.new-sidebar')
  </div>

  <div class="col-10">
    <div class="main-content position-relative">
      <div class="row">
        <div class="col-md-8">
          <div class="report-card">
            <div class="report-header">
              @php
               
                  $details = [];

                  if (!empty($student->favorite_subjects))
                      $details[] = is_array($student->favorite_subjects)
                          ? implode(', ', $student->favorite_subjects)
                          : $student->favorite_subjects;

                  if (!empty($student->known_languages))
                      $details[] = is_array($student->known_languages)
                          ? implode(', ', $student->known_languages)
                          : $student->known_languages;

                  if (!empty($student->career_target))
                      $details[] = is_array($student->career_target)
                          ? implode(', ', $student->career_target)
                          : $student->career_target;

                  if (!empty($student->learning_modes))
                      $details[] = is_array($student->learning_modes)
                          ? implode(', ', $student->learning_modes)
                          : $student->learning_modes;

                  if (!empty($student->favorite_sport))
                      $details[] = is_array($student->favorite_sport)
                          ? implode(', ', $student->favorite_sport)
                          : $student->favorite_sport;

                  if (!empty($student->hobbies))
                      $details[] = is_array($student->hobbies)
                          ? implode(', ', $student->hobbies)
                          : $student->hobbies;

                  $upcomingTarget = implode(', ', array_filter($details));
              @endphp

              @php
                  $score = round($testTimelineDataSingle->avg_score ?? 0, 1);
              @endphp

              <span>UPCOMING TARGET:
                <span class="iit">{{ $upcomingTarget ?: '' }}</span>
              </span>
              <span>Completion Status : Achieved {{ $score }}%</span>
              <span class="report-link"><a href="{{ route('digital-report-card-final') }}">View full report</a></span>
                <br>
            </div>
           <br>
            {{-- ================= Timeline Section ================= --}}
         {{-- ================= Timeline Section ================= --}}
<div class="timeline-wrapper">
  <div class="timeline-row">

    {{-- Base gray bar --}}
    <div class="timeline-bar"></div>

    @php
        $totalMonths = count($testTimelineData);
        $totalScore = max($testTimelineData->sum('avg_score'), 1);
        $cumulative = 0;
    @endphp

    @if($totalMonths > 0)
       @foreach($testTimelineData as $data)
    @php
        $month = $data->month_year;
        $score = round($data->avg_score ?? 0, 1);

        if ($score >= 80) {
            $color         = '#2ea84a';
            $positionClass = 'milestone-up milestone-excellent';
           
        } elseif ($score >= 60) {
            $color         = '#2ea84a';
            $positionClass = 'milestone-up milestone-good';
            
        } else {
            $color         = '#f4803c';
            $positionClass = 'milestone-down milestone-below';
        }

        $segmentWidth = ($score / $totalScore) * 100;
        $left  = $cumulative;
        $center = $left + ($segmentWidth / 2);
        $cumulative += $segmentWidth;
    @endphp

    <div class="progress-segment"
         style="left: {{ $left }}%; width: {{ $segmentWidth }}%; background: {{ $color }};"></div>

    <div class="milestone {{ $positionClass }}"
         style="left: calc({{ $center }}% - 50px); color: {{ $color }}">
        <div class="title">{{ $month }}</div>
        <div class="metan">{{ $score }}%</div>
        <div class="meta"></div>
        <div class="dot"></div>
        <div class="connector"></div>
       <span class="status-icon">
    @if($score < 60)
        <img src="{{ asset('public/uploads/icons/owl.png') }}" class="status-inner-icon" alt="Owl">
    @else
        <img src="{{ asset('public/uploads/icons/light.png') }}" class="status-inner-icon" alt="Light">
    @endif
</span>

    </div>
@endforeach

    @else
        <p class="text-center text-muted mt-4">No timeline data available.</p>
    @endif

  </div>
</div>


          </div>
        </div>

        {{-- Expert Advice Section --}}
    <div class="col-md-4">
  <div class="card-section side-text">
    <h6><strong>EXPERT ADVICE for {{$testTimelineDataSingle->month_year ?? ''}}</strong></h6>

    @if($askExpertData && !empty($askExpertData->reply))
      <p class="expert-text mt-2">
        <strong>Expert Advice:</strong><br>
        <strong>{{ $askExpertData->reply }}</strong>
      </p>
    @else
      <a class="btn btn-primary w-100 _view_btn mt-2" 
         href="{{ route('ask-expert.student', ['mode' => 'dashboard']) }}">
         Ask to Expert
      </a>
    @endif
  </div>
</div>


      </div>

      {{-- ========== Chart Section ========== --}}
      <div class="row new_row">
        <div class="card-section chart-card">
          <h5>{{ request('report_type') == 'test_report' ? 'TEST REPORT' : 'CLASSES REPORT' }}</h5>

          {{-- Filter Form --}}
          <form method="GET" action="{{ route('graphic-report-card') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-md-4">
              <label style="font-weight:600;">Report Type</label>
              <select name="report_type" id="report_type" onchange="toggleFilters(this.value)">
                <option value="class_report" {{ request('report_type', 'class_report') == 'class_report' ? 'selected' : '' }}>Class/Subject Report</option>
                <option value="test_report" {{ request('report_type') == 'test_report' ? 'selected' : '' }}>Test Report</option>
              </select>
            </div>

            {{-- Filters --}}
            <div id="classSubjectFilters" class="col-md-8 {{ request('report_type') == 'test_report' ? 'd-none' : 'd-flex' }}">
              <div class="col-md-6 me-2">
                <label style="font-weight:600;">Select Class</label>
                <select name="classroom_id">
                  <option value="">All Classes</option>
                  @foreach($classrooms as $class)
                    <option value="{{ $class->id }}" {{ request('classroom_id') == $class->id ? 'selected' : '' }}>
                      {{ $class->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label style="font-weight:600;">Select Subject</label>
                <select name="subject_name">
                  <option value="">All Subjects</option>
                  @foreach($subjects as $sub)
                    <option value="{{ $sub->name }}" {{ request('subject_name') == $sub->name ? 'selected' : '' }}>
                      {{ $sub->name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-4 mt-2">
              <button type="submit" class="btn btn-primary w-100 new_btn">Filter</button>
            </div>
          </form>

          {{-- Chart --}}
          <div style="background:#007bff; padding:10px 15px; color:#fff; font-weight:600; border-radius:4px 4px 0 0;">
            Class-wise Subject Marks
          </div>

          <div class="chart-container">
            @if(count($datasets))
              <canvas id="reportChart"></canvas>
            @else
              <p class="text-muted text-center">No data available for the selected filters.</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('js')
<script>
window.chartData = {
  labels: {!! json_encode($labels) !!},
  datasets: {!! json_encode($datasets) !!},
  titleText: '{{ request("report_type") == "test_report" ? "Tests" : "Classes" }}',
  textdata: '{{ request("report_type") == "test_report" ? "Attempts" : "Marks" }}',
};
</script>
<script src="{{ static_asset('frontend/js/reportgraph.js') }}"></script>
@endpush
