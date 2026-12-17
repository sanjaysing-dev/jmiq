@extends('frontend.layouts.master')

@section('title', __('Available Tests'))

@section('content')
<section>
    <div>
        <div class="row">
            <div class="col-2">
                @if(auth()->user()->education != 'jobseeker')
                <div class="col-lg-2 col-md-3 mb-4 mb-md-0">
                    @include('frontend.profile.new-sidebar')
                </div>
                @endif
            </div>
        <div class="col-10 p-l-100 p-r-100">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Available Tests</h2>
            <p class="text-muted fs-6">
                Hello, <strong>{{ $student->full_name ?? ''}}</strong> — here are your available tests for <strong>{{ $monthYear }}</strong>.
            </p>
        </div>

        @if($tests->isEmpty())
            <div class="alert alert-info text-center shadow-sm rounded-3 py-4">
                <i class="bi bi-info-circle-fill me-2 text-primary"></i>
                No available tests for this month. You’ve either completed them all or none are assigned yet.
            </div>
        @else
            <div class="row g-4">
                @foreach($tests as $test)
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100 test-card">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="fw-bold text-dark mb-2">{{ $test->title }}</h5>

                                    @if($test->categoryData)
                                        <p class="category-badge">
                                            <i class="bi bi-tag me-1"></i>
                                           category: {{ $test->categoryData->name }}
                                        </p>
                                    @endif
                                       </br>
                                    <p class="card-text text-muted small mb-3">
                                        {{ Str::limit($test->description, 120) }}
                                    </p>
                                </div>

                                <div class="mt-auto">
                                    <a href="{{ route('frontend.tests.start', [$student->id, $test->id,$monthYear]) }}" 
                                       class="btn btn-outline-primary w-100 fw-semibold rounded-pill">
                                        <i class="bi bi-pencil-square me-1"></i> Start Test
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- ✅ Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $tests->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
    </div>
    </div>
</section>

@push('styles')
<style>
    .tests-section {
        background-color: #f9fafc;
        min-height: 80vh;
    }

    .test-card {
        border-radius: 16px;
        transition: all 0.3s ease-in-out;
        background-color: #fff;
        color: #0d6efd !important
    }

    .test-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
    }

    .test-card .card-body {
        padding: 1.5rem;
    }

    .btn-outline-primary {
        border-width: 2px;
        transition: all 0.2s ease;
    }

    .btn-outline-primary:hover {
        background-color: #0d6efd;
        color: #fff !important;
        transform: scale(1.03);
    }

    .card-title {
        color: #0d6efd;
    }

    /* Category badge */
 .category-badge {
    display: inline-block;
    padding: 5px 10px;
    background-color: #0d6efd;
    color: #fff !important;
    font-size: 11px;
    margin-left: 15px;
    border-radius: 12px;
    font-weight: 500;
}



    @media (max-width: 767px) {
        .tests-section h2 {
            font-size: 1.5rem;
        }
        .test-card {
            border-radius: 12px;
        }
    }
</style>
@endpush
@endsection
