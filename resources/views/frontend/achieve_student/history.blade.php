@extends('frontend.layouts.master')

@section('title', 'My Monthly Achievements')

@section('content')
<link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template3-all.min.css') }}">
<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>
    <div class="col-10">
        <div class="container-fluid py-5">
    <div class="mx-auto" style="max-width: 800px;">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header text-white text-center py-4" 
                 style="background: #0d6efd !important;">
                <h3 class="fw-bold mb-0 text-white">📅 My Monthly Achievements</h3>
                <small class="opacity-75">View your previous submissions or fill this month’s form</small>
            </div>

            <div class="card-body p-4">
                {{-- 🔹 Current Month Block --}}
                <div class="card border-0 shadow-sm mb-4 rounded-3 p-3 d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h5 class="fw-semibold mb-1 text-primary">🗓 {{ $currentMonth }}</h5>
                        @if($hasCurrentMonth)
                            <small class="text-primary fw-semibold">
                                <img src="data:image/svg+xml;utf8,
                                <svg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none'>
                                <rect width='24' height='24' rx='6' fill='%232196F3'/>
                                <path d='M17 9L10.5 15.5L7 12' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/>
                                </svg>" style="margin-right:6px; vertical-align:middle;" /> 
                                Already Submitted
                                </small>
                        @else
                            <small class="text-muted">No data submitted yet for this month.</small>
                        @endif
                    </div>

                    @if(!$hasCurrentMonth)
                        <a href="{{ route('achieve.student.form') }}" 
                           class="btn btn-primary rounded-pill px-4 mt-3 mt-md-0">
                            <i class="fas fa-plus" style="color: #fff;"></i>
                                 Fill Details
                        </a>
                    @else
                        <a href="{{ route('achieve.student.view', urlencode($currentMonth)) }}" 
                           class="btn btn-outline-primary rounded-pill px-4 mt-3 mt-md-0">
                            👁 View
                        </a>
                    @endif
                </div>

                {{-- 🔹 Previous Month Records --}}
                @if($records->isEmpty())
                    <div class="text-center">
                        <p class="text-muted fs-5 mb-3">No previous records available.</p>
                    </div>
                @else
                    <div class="list-group">
                        @foreach($records as $rec)
                            @continue($rec->month_year === $currentMonth) {{-- skip current month since shown above --}}
                            <a href="{{ route('achieve.student.view', urlencode($rec->month_year)) }}"
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center shadow-sm rounded-3 mb-3 p-3">
                                <div>
                                    <h6 class="fw-semibold mb-1 text-primary">{{ $rec->month_year }}</h6>
                                    <small class="text-muted">Submitted on {{ $rec->created_at->format('d M Y') }}</small>
                                </div>
                                <span class="badge text-white px-3 py-2" 
                                      style="background: #0d6efd;">
                                      View →
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card-footer text-center bg-light py-3">
              
            </div>
        </div>
    </div>
</div>
    </div>
</div>

@endsection

@push('css')
<style>
.card, .card * {
    font-family: "{{ setting('body_font') }}", sans-serif !important;
    font-size: 15.5px !important;
}
.text-primary {
    color: #0066ff !important;
}
.btn-primary {
    background: #0d6efd !important;
    border: none;
}
.btn-primary:hover {
    filter: brightness(1.1);
}
.btn-outline-primary {
    border-color: #0066ff !important;
    color: #0066ff !important;
}
.btn-outline-primary:hover {
    background: #0066ff !important;
    color: #fff !important;
}
.card-header {
    background: linear-gradient(90deg, #0066ff, #3399ff) !important;
}
.list-group-item {
    transition: all 0.2s ease;
}
.list-group-item:hover {
    transform: translateY(-3px);
    background-color: #f6f9ff;
}
</style>
@endpush
