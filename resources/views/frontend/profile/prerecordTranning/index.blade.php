@extends('frontend.layouts.master')

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/achieve1-course-style.css')}}?v={{ time() }}">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    @if($lectures->isEmpty())
        <div class="alert alert-info">No lectures available for this course.</div>
    @else
        <div class="row">
            @foreach($lectures as $lecture)
                <div class="col-md-4 mb-4 course-card">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">

                            {{-- Lecture Title with Lock/Unlock Icon --}}
                            <h5 class="card-title mb-3">
                                {{ $lecture->title }}
                              
                                    <i class="fas fa-unlock text-primary" title="Purchased"></i>
                               
                            </h5>

                            {{-- Vimeo Video Preview --}}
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

                             </br>
                                <div class="pb-3 text-align-center">
                               <a href="{{ route('tranning.watch', $lecture->id) }}" class="btn btn-primary btn-sm px-3">Watch ▶</a>
                                </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
<script>
    setTimeout(() => {
        let alert = document.querySelector('.alert');
        if (alert) alert.remove();
    }, 4000);
</script>

@endsection
