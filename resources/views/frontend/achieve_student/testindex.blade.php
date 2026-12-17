@extends('frontend.layouts.master')

@section('title', 'My Test History')

@section('content')
<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>

    <div class="col-10 p-5">
        <div class="container">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                {{-- Header --}}
                <div class="card-header text-white text-center py-4"
                     style="background: linear-gradient(90deg, #0066ff, #3399ff);">
                    <h3 class="fw-bold mb-0 text-white">My Test History</h3>
                    <small class="opacity-75">Select a month to view your test results and reports</small>
                </div>

                {{-- Body --}}
                <div class="card-body p-4">
                    @if($records->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">No test results found yet.</p>
                        </div>
                    @else
                        <div class="list-group">
                            @foreach($records as $rec)
                                <div class="list-group-item shadow-sm rounded-3 mb-3 p-3 d-flex justify-content-between align-items-center flex-wrap"
                                     style="border: 1px solid #e0e7ff;">

                                    {{-- Left: Month --}}
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fa-solid fa-calendar-days text-primary fs-4"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-semibold text-primary mb-0">{{ $rec->month_year }}</h5>
                                            <small class="text-muted">Test results summary</small>
                                        </div>
                                    </div>

                                    {{-- Right: Action buttons --}}
                                    <div class="d-flex gap-2 mt-3 mt-md-0">
                                        <a href="{{ route('test.results.view', urlencode($rec->month_year)) }}"
                                           class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                                            <i class="fa-solid fa-list me-1"></i> View Results
                                        </a>

                                        <a href="{{ route('digital-report-card-final', ['month_year' => $rec->month_year]) }}"
                                           class="btn btn-primary btn-sm px-3 rounded-pill">
                                            <i class="fa-solid fa-chart-pie me-1"></i> View Report
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
