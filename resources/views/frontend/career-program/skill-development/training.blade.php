@extends('frontend.layouts.master')

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/traincourse-style.css')}}?v={{ setting('current_version') }}">
<div class="container py-4 _train">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <h2 class="mb-4 text-center">Language Training Video</h2>

    <!-- Filter Section -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-10">
            <div class="d-flex flex-wrap gap-3 justify-content-center">

            <div class="col-lg-12">
                <div class="course-filter-bar">                   
                    <input type="text" id="searchBox" class="form-control" placeholder="{{ __('Search for courses...') }}">
                     
                </div>
            </div>               

            </div>
        </div>
    </div>

    <!-- Courses Grid -->
        <div class="row" id="coursesContainer">
                @forelse($modules as $module)
                    <div class="col-md-4 mb-4 course-card" data-title="{{ strtolower($module->title) }}">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden text-center">

                            @php
                                // Vimeo ID
                                preg_match('/vimeo\.com\/(\d+)/', $module->video_path, $matches);
                                $vimeoId = $matches[1] ?? null;

                                // YouTube ID
                                $youtubeId = null;
                                if ($module->video_type === 'youtube') {
                                    if (preg_match('/(?:v=|\/shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $module->video_path, $ytMatches)) {
                                        $youtubeId = $ytMatches[1];
                                    }
                                }
                            @endphp

                            {{-- Title on Top --}}
                            <div class="card-body pb-2">
                                <h5 class="card-title mb-3">
                                    <a href="{{ url('career-language-training/' . $module->slug) }}" class="text-decoration-none text-dark">
                                        {{ $module->title }}
                                    </a>
                                </h5>
                            </div>

                            {{-- Video Preview Section --}}
                            <div class="video-preview ratio ratio-16x9 mb-2">
                                @if(($module->video_type === 'vimeo' || $module->video_type === 'upload') && $vimeoId)
                                    <iframe
                                        src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=0"
                                        frameborder="0"
                                        allow="autoplay; fullscreen"
                                        allowfullscreen
                                        class="w-100 h-100">
                                    </iframe>

                                @elseif($module->video_type === 'youtube' && $youtubeId)
                                    <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                        alt="YouTube Thumbnail"
                                        class="img-fluid w-100 h-100"
                                        style="object-fit: cover; cursor: pointer;"
                                        onclick="window.location.href='{{ url('career-language-training/' . $module->slug) }}'">
                                @endif
                            </div>

                            {{-- Watch Button --}}
                            <div class="pb-3 pt-3">
                                <a href="{{ url('career-language-training/' . $module->slug) }}" class="btn btn-primary btn-sm px-3">
                                Watch ▶
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No Training Module found.</p>
                    </div>
                @endforelse
            </div>

            <div id="noCoursesMsg" class="text-center py-4" style="display: none;">
                <h5>Courses not available</h5>
            </div>
    <!-- Pagination -->
    <div class="row">
        <div class="col-12 d-flex justify-content-center">
            {{ $modules->links() }} {{-- Laravel pagination links --}}
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function () {
    $('select').niceSelect();

    // Search input
    $('#searchBox').on('input', function () {
        console.log('search filter');
        filterCourses();
    });

    function filterCourses() {
        const searchText = $('#searchBox').val().toLowerCase();
        let visibleCount = 0;

        $('.course-card').each(function () {
            const title = $(this).data('title');

            const matchTitle = title.includes(searchText);

            const shouldShow = matchTitle;
            $(this).toggle(shouldShow);

            if (shouldShow) visibleCount++;
        });

        // Toggle "No Courses" message
        if (visibleCount === 0) {
            $('#noCoursesMsg').show();
        } else {
            $('#noCoursesMsg').hide();
        }
    }


});

</script>
@endpush
