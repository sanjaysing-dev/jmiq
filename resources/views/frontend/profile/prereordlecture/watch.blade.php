@extends('frontend.layouts.master')

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/achieve-course-style.css')}}?v={{ time() }}">
<div class="container p-b-30">
    <div class="row _watchvid">
        <!-- Left Section: Video + Description -->
        <div class="col-lg-8">
            @if($vimeoId)
                <div class="embed-responsive embed-responsive-16by9 mb-4 shadow-sm rounded overflow-hidden" style="border-radius: 12px;">
                    <iframe
                    class="video-responsive"
                        src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=1&title=0&byline=0&portrait=0"
                        frameborder="0"
                        allow="autoplay; fullscreen"
                        allowfullscreen
                    ></iframe>
                </div>
            @else
                <div class="alert alert-danger">Video not available.</div>
            @endif

            <h2 class="fw-bold mb-3">{{ $lecture->title }}</h2>
            <p class="text-muted">{{ $lecture->description }}</p>
        </div>

        <!-- Right Section: Info Panel -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4 p-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Lecture Details</h5>

                    <ul class="list-unstyled mb-4">
                        <li><i class="fas fa-clock text-primary me-2"></i> Duration: <strong>{{ $duration ?? 'N/A' }}</strong></li>
                        <li><i class="fas fa-tag text-primary me-2"></i> Course: <strong>{{ $lecture->course->title ?? 'N/A' }}</strong></li>
                        <li><i class="fas fa-calendar-alt text-primary me-2"></i> Published: <strong>{{ $lecture->created_at->format('M d, Y') }}</strong></li>
                    </ul>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
