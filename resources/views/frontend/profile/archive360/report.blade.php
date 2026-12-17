@extends('frontend.layouts.master')
@section('content')

<link rel="stylesheet" href="{{ static_asset('frontend/css/resume-templateindex.css') }}?v={{ time() }}">

<div class="_report">
  <div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>

    <div class="col-10 p-l-100 p-b-100">

    {{-- Main Content --}}
    <div class="{{ auth()->user()->education != 'jobseeker' ? 'col-lg-11 col-md-9' : 'col-12' }}">
      
      <div class="d-md-flex justify-content-between align-items-center mb-4">
        <!-- <div class="ms-auto">
          <a href="{{ route('marks.create') }}" class="btn btn-primary">Add Marks</a>
        </div> -->
      </div>

      {{-- Filter Form --}}
      <form method="GET" action="{{ route('graphic-report') }}" class="row g-3 align-items-end mb-4">
        <div class="col-md-4">
          <label for="report_type" class="form-label fw-bold">Report Type</label>
          <select name="report_type" id="report_type" class="custom-select" onchange="toggleFilters(this.value)">
            <option value="class_report" {{ request('report_type', 'class_report') == 'class_report' ? 'selected' : '' }}>Class/Subject Report</option>
            <option value="test_report" {{ request('report_type') == 'test_report' ? 'selected' : '' }}>Test Report</option>
          </select>
        </div>

        {{-- Class and Subject Filters --}}
        <div id="classSubjectFilters" class="col-md-8 {{ request('report_type') == 'test_report' ? 'd-none' : 'd-flex' }}">
          <div class="col-md-6 me-2">
            <label for="classroom_id" class="form-label fw-bold">Select Class</label>
            <select name="classroom_id" class="custom-select">
              <option value="">All Classes</option>
              @foreach($classrooms as $class)
                <option value="{{ $class->id }}" {{ request('classroom_id') == $class->id ? 'selected' : '' }}>
                  {{ $class->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label for="subject_name" class="form-label fw-bold">Select Subject</label>
            <select name="subject_name" class="custom-select">
              <option value="">All Subjects</option>
              @foreach($subjects as $sub)
                <option value="{{ $sub->name }}" {{ request('subject_name') == $sub->name ? 'selected' : '' }}>
                  {{ $sub->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="col-md-4 mt-3">
          <button type="submit" class="btn btn-primary w-100" style="height: 45px;">Filter</button>
        </div>
      </form>

      {{-- Chart Section --}}
      <div class="card mb-4">
        <div class="card-header bg-primary text-white fw-bold">
          {{ request('report_type') == 'test_report' ? 'Test Report Chart' : 'Class-wise Subject Marks' }}
        </div>
        <div class="card-body" style="height: 300px;">
          @if(count($datasets))
            <canvas id="reportChart" style="max-height: 100%;"></canvas>
          @else
            <p class="text-muted">No data available for the selected filters.</p>
          @endif
        </div>
      </div>

      {{-- GPA Table Section --}}
      @if(request('report_type') != 'test_report')
        <div class="card">
          <div class="card-header bg-success text-white fw-bold">
            GPA Summary
          </div>
          <div class="card-body">
            @if(count($gpaByClass))
              <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                  <tr>
                    <th class="fw-bold">Classes</th>
                    <th class="fw-bold">GPA</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($gpaByClass as $class => $gpa)
                    <tr>
                      <td>{{ $class }}</td>
                      <td>{{ number_format($gpa, 2) }}</td>
                    </tr>
                  @endforeach
                  <tr class="table-info fw-bold">
                    <td>Overall GPA</td>
                    <td>{{ number_format($overallGpa, 2) }}</td>
                  </tr>
                </tbody>
              </table>
            @else
              <p class="text-muted text-center">No GPA data available.</p>
            @endif
          </div>
        </div>
      @endif
    </div>
    </div> {{-- main content --}}
  </div> {{-- row --}}
</div> {{-- container --}}

<script src="{{ static_asset('frontend/js/jsdelivr.chart.js') }}"></script>
<script>
  window.chartData = {
    labels: {!! json_encode($labels) !!},
    datasets: {!! json_encode($datasets) !!},
    titleText: '{{ request("report_type") == "test_report" ? "Tests" : "Classes" }}',
    textdata: '{{ request("report_type") == "test_report" ? "Attempts" : "Marks" }}',
  };
</script>

@endsection
@push('css')
<style>
.nice-select .list {
    max-height: 200px;
    overflow-y: auto;
}
</style>
@endpush
@push('js')
  <script src="{{ static_asset('frontend/js/reportgraph.js') }}"></script>
@endpush
