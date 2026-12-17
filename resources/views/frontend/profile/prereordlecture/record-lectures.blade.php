@extends('frontend.layouts.master')

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/achieve-course-style.css')}}?v={{ time() }}">
<div class="container py-4 _lectures">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lectures</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- course filter -->
    @if($lectures->isNotEmpty())
    <div class="row mb-4">
        <div class="col-lg-4">
            <select id="courseFilter" class="form-select123 course-filter-prevideo">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif

    <div id="noLecturesMsg" class="alert alert-info" style="display:none;">
        No lectures available for selected course.
    </div>

    @if($lectures->isEmpty())
        <div class="alert alert-info">No lectures available on your profile.</div>
    @else
        <div class="row mt-5" id="lectureGrid">
        @foreach($lectures as $lecture)
            <div class="col-md-4 mb-4 lecture-card course-card" data-course-id="{{ $lecture->course_id }}">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                       
                        @php
                            preg_match('/vimeo\.com\/(\d+)/', $lecture->video_path, $matches);
                            $vimeoId = $matches[1] ?? null;
                        @endphp

                        @if($vimeoId)
                            <div class="position-relative" style="height: 200px; overflow: hidden;">
                                <div class="video-preview ratio ratio-16x9 mb-2">
                                <iframe
                                    src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=0"
                                    frameborder="0"
                                    allow="autoplay; fullscreen"
                                    allowfullscreen
                                    style="width: 100%; height: 100%; pointer-events: 'auto';">
                                </iframe>
                                </div>
                            </div>
                        @endif

                        <br>
                        <div class="watch-now-wrap">
                             <h6 class="fw-bold mb-3">{{ $lecture->title }}</h6>
                             <div class="pb-3 text-align-center">
                            <a href="{{ route('lecture.watch', $lecture->id) }}" class="btn btn-primary btn-sm px-3">Watch ▶</a>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
     <div class="d-flex justify-content-center mt-4">
            {{ $lectures->links() }}
        </div>
    @endif
</div>
@endsection
@push('js')
<script src="{{ static_asset('frontend/js/additional.js') }}"></script>
@endpush



