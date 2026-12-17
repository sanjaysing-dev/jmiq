@extends('frontend.layouts.master')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ $course->title }} - Lectures</h2>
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
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">

                            {{-- Lecture Title with Lock/Unlock Icon --}}
                            <h5 class="card-title">
                                {{ $lecture->title }}
                                @if(count($purchased)>0)
                                    <i class="fas fa-unlock text-success" title="Purchased"></i>
                                @else
                                    <i class="fas fa-lock text-danger" title="Locked"></i>
                                @endif
                            </h5>

                            {{-- Vimeo Video Preview --}}
                            @php
                                preg_match('/vimeo\.com\/(\d+)/', $lecture->video_path, $matches);
                                $vimeoId = $matches[1] ?? null;
                            @endphp

                            @if($vimeoId)
                                <div class="position-relative" style="height: 200px; overflow: hidden;">
                                    <iframe
                                        src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=0"
                                        frameborder="0"
                                        allow="autoplay; fullscreen"
                                        allowfullscreen
                                        style="width: 100%; height: 100%; pointer-events: 'auto';">
                                    </iframe>

                                </div>
                            @endif

                             </br>
                            @if(count($purchased)>0)
                               <a href="{{ route('lecture.watch', $lecture->id) }}" class="btn btn-success">Watch Now</a>
                            @endif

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
