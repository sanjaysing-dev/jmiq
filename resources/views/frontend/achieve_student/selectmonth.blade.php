@extends('frontend.layouts.master')

@section('title', 'Select Test Month')

@section('content')
<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>

    <div class="col-10 p-5">
        <div class="container">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header text-white text-center py-4"
                     style="background: linear-gradient(90deg, #0066ff, #3399ff);">
                    <h3 class="fw-bold mb-0 text-white">📅 Select Month to Attempt Tests</h3>
                    <small>Choose a month where your tests are not yet submitted</small>
                </div>

                <div class="card-body text-center p-5">
                    @if($availableMonths->isEmpty())
                        <p class="fs-5 text-muted">
                            <img src="data:image/svg+xml;utf8,
                                <svg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none'>
                                <rect width='24' height='24' rx='6' fill='%232196F3'/>
                                <path d='M17 9L10.5 15.5L7 12' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/>
                                </svg>" style="margin-right:6px; vertical-align:middle;" />
                            You’ve completed all available tests for your months!</p>
                    @else
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            @foreach($availableMonths as $month)
                                <a href="{{ route('monthly-test.select', ['month_year' => $month]) }}"
                                   class="btn btn-outline-primary btn-lg rounded-pill py-2">
                                    <i class="fa-solid fa-calendar-days me-2"></i> {{ $month }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
