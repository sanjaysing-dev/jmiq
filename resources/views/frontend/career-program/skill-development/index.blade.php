@extends('frontend.layouts.master')
<link rel="stylesheet" href="{{ static_asset('frontend/css/skill-development-style.css') }}">
@section('content')
<div class="container py-4">
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <div class="row mb-4">
        <div class="col-12 col-md-6 offset-md-6">
            <div class="row gx-2 gy-2 gap-4"> <!-- gx = horizontal gap -->
                <div class="col-12 col-sm-6 col-md-6">
                    <input type="text" id="searchBox" class="form-control"
                        placeholder="{{ __('Search for courses...') }}">
                </div>
                <div class="col-12 col-sm-6 col-md-5">
                    <select id="categoryFilter" class="form-control category-filter" size="8">
                        <option value="">{{ __('All Categories') }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ strtolower(trim($cat->title)) }}">{{ $cat->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <h3 class="section-title">Latest Skill Development Videos</h3>
    <div class="row skillUI">
      <!-- Left Column -->
        <div class="col-lg-9">
            
            @forelse($skills as $skill)
                @php
                    $catIds = is_array($skill->category) ? $skill->category : json_decode($skill->category, true);
                    $catTitles = collect($categories)
                        ->whereIn('id', $catIds)
                        ->pluck('title')
                        ->toArray();
                @endphp

                <div class="video-card course-card"
                    data-title="{{ strtolower($skill->title) }}"
                    data-category="{{ strtolower(implode(',', $catTitles)) }}">
                    
                    <div class="row g-3">
                        <div>
                            <h5 class="card-title mb-3 text-align-center">{{ $skill->title }}</h5>
                            @php
                                // Vimeo ID
                                preg_match('/vimeo\.com\/(\d+)/', $skill->video_url, $matches);
                                $vimeoId = $matches[1] ?? null;

                                // YouTube ID
                                $youtubeId = null;
                                if ($skill->video_type === 'youtube') {
                                    if (preg_match('/(?:v=|\/shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $skill->video_url, $ytMatches)) {
                                        $youtubeId = $ytMatches[1];
                                    }
                                }
                            @endphp

                            @if($skill->video_type === 'vimeo' && $vimeoId || $skill->video_type === 'upload')
                                {{-- Vimeo Thumbnail (still using iframe preview) --}}
                                <div class="video-thumb">
                                    <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=0"
                                            frameborder="0"
                                            allow="autoplay; fullscreen"
                                            allowfullscreen
                                            style="width: 100%; height: 100%; pointer-events: auto;">
                                    </iframe>
                                </div>
                            @elseif($skill->video_type === 'youtube' && $youtubeId)
                                {{-- YouTube Thumbnail --}}
                                <div class="video-thumb">
                                    <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                        alt="YouTube Thumbnail"
                                        style="width: 100%; height: 160px; cursor: pointer;">
                                </div>
                            @endif
                        </div>

                        <div class="col-md-12 video-info">
                            
                            <p class="description text-align-center">{{ $skill->description }}</p>
                            <div class="text-center">
                            <a href="{{ url('skill-development-details/' . $skill->slug) }}" class="btn btn-primary btn-sm px-3">Watch ▶</a>
                            </div>
                        </div>
                    </div>

                    <div class="meta-row">
                        <span><strong>Date:</strong> {{ $skill->created_at->format('d F Y') }}</span>
                        <span><strong>Category:</strong> {{ implode(', ', $catTitles) }}</span>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center" id="noCoursesMsg">
                    <p>No skill development courses found.</p>
                </div>
            @endforelse
        </div>
        <!-- Right Column -->
        <div class="col-lg-3">
            <div class="sidebar-box">
                <h5>Latest Jobs</h5>
                @foreach($jobs as $job)
                <div class="card mb-3">
                    <div class="card-body">
                    <h6 class="card-title fw-bold">
                        <a href="{{ route('all-jobs.show', $job->id) }}">
                            {{$job->title}}
                        </a>
                    </h6>
                     @if(in_array($job->id, $appliedJobIds))
                        <span class="badge bg-success m-0">Already Applied</span>
                    @endif
                    </div>
                </div> 
                @endforeach               
            </div>
        </div>

    </div>
</div>
@endsection
@push('js')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchBox = document.getElementById("searchBox");
    const categoryFilter = document.getElementById("categoryFilter");
    const courseCards = document.querySelectorAll(".course-card");
    const noCoursesMsg = document.getElementById("noCoursesMsg");

    function filterCourses() {
        const searchText = searchBox.value.toLowerCase();
        const selectedCategory = categoryFilter.value.toLowerCase().trim();
        let visibleCount = 0;

        courseCards.forEach(card => {
            const title = card.getAttribute("data-title") || "";
            const categoryString = card.getAttribute("data-category") || "";
            const categories = categoryString
                .split(",")
                .map(s => s.trim().toLowerCase())
                .filter(Boolean);

            const matchTitle = title.includes(searchText);
            const matchCategory = !selectedCategory || categories.includes(selectedCategory);
            const shouldShow = matchTitle && matchCategory;

            card.style.display = shouldShow ? "" : "none";
            if (shouldShow) visibleCount++;
        });

        if (noCoursesMsg) {
            noCoursesMsg.style.display = visibleCount === 0 ? "block" : "none";
        }
    }

    // Search box works normally
    if (searchBox) {
        searchBox.addEventListener("input", filterCourses);
    }

    // Watch the fake nice-select dropdown
    const niceSelect = document.querySelector(".nice-select.category-filter");
    if (niceSelect) {
        niceSelect.addEventListener("click", function (e) {
            const option = e.target.closest(".option");
            if (option) {
                const value = option.getAttribute("data-value");
                categoryFilter.value = value; // update real select
                console.log("Category changed:", value);
                filterCourses();
            }
        });
    }
});

</script>
