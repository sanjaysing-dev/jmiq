@extends('frontend.layouts.master')
@section('title', 'Job Listings')

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/alljobs.css')}}?v={{ setting('current_version') }}">
<div class="container py-5">
    <h2 class="fw-bold mb-4 text-center text-dark">Job Listings</h2>

    <form method="GET" action="{{ route('all-jobs-list.index') }}">
        <div class="job-filter-bar-custom">
            <div class="row job-filter-row-custom">
                <div class="col-xl-3 col-lg-4 col-md-6 job-filter-col-custom">
                    <input type="text" name="search" class="job-filter-input-custom" placeholder="e.g. Developer, Marketing" value="{{ request('search') }}">
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6 job-filter-col-custom">
                    <select name="location" class="job-filter-select-custom">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" @selected(request('location') == $loc)>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6 job-filter-col-custom">
                    <div name="industry" id="industry-select"></div>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6 job-filter-col-custom">
                    <select name="job_type" class="job-filter-select-custom">
                        <option value="">All Types</option>
                        @foreach(['Full-time', 'Part-time', 'Intern'] as $type)
                            <option value="{{ $type }}" @selected(request('job_type') == $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-12 job-filter-col-custom">
                    <button type="submit" class="job-filter-button-custom">Apply Filters</button>
                </div>
            </div>
        </div>
    </form>

    @if(session('success'))
        <div id="flash-message" class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

   <div class="container">
    <div class="row">
        {{-- LEFT SIDE – Job Listings (List-style with logo) --}}
        <div class="col-8">
            <div class="m-4 mt-5">
               @forelse($jobs as $job)
    <a href="{{ route('all-jobs-list.show', $job->id) }}">
      <div class="card job-card p-3 mb-3">
    <div class="d-md-flex align-items-md-start">
        {{-- ✅ Logo --}}
        <div class="me-3" style="width: 80px; height: 80px; flex-shrink: 0;">
            <img
                src="{{ (setting('dark_logo') && @is_file_exists(setting('dark_logo')['original_image']) ? get_media(setting('dark_logo')['original_image']) : get_media('images/default/logo/logo-green-black.png')) }}"
                alt="{{ $job->company_name }}"
                class="img-fluid rounded"
                style="max-height: 80px; object-fit: contain;">
        </div>

        {{-- ✅ Job Info --}}
        <div class="flex-grow-1">
            <h5 class="text-primary mb-1">
                {{ $job->title }}
                @if(in_array($job->id, $appliedJobIds))
                    <span class="badge bg-success">Already Applied</span>
                @endif
            </h5>
            <p class="text-muted small mb-1">{{ $job->company_name }} — {{ $job->location }}</p>
            <p class="small mb-1">
                <strong>Type:</strong> {{ $job->job_type }} |
                <strong>Industry:</strong>
                @foreach($industries as $industry)
                    @if($job->industry == $industry->id)
                        {{ $industry->name ?? 'N/A' }}
                    @endif
                @endforeach
            </p>
            <p class="text-muted small mb-1">
                {{ Str::limit(strip_tags($job->description), 100) }}
            </p>

            {{-- ✅ Buttons: Right-aligned --}}
            <div class="d-flex justify-content-end align-items-center mt-2 gap-2">
                @if(!in_array($job->id, $appliedJobIds))
                    <form method="POST" action="{{ route('jobs.direct.apply', $job->id) }}" class="p-0" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" value="{{ Auth()->id() }}" name="user_id">
                        <button type="submit"
                            style="background-color: #003366; border-color: #003366;"
                            class="btn btn-primary btn-sm">
                            Apply Now
                        </button>
                    </form>
                @endif
                <a href="{{ route('all-jobs-list.show', $job->id) }}" class="btn btn-outline-primary btn-sm rounded-pill">
                    Details
                </a>
            </div>
        </div>
    </div>
</div>

    </a>
@empty
    <div class="alert alert-warning text-center">No jobs found.</div>
@endforelse

            </div>
        </div>

        {{-- RIGHT SIDE – Related Courses --}}
        <div class="col-4">
            <h3 class="mb-4">Related Courses</h3>
            <div class="row course-items-v3 no-slider">
                @foreach($related_courses->take(3) as $key => $course)
                    <div class="col-12 mb-4">
                        <div class="course-item" data-aos="fade-up" data-aos-delay="{{ $key * 100 }}">
                            <!-- Course Thumbnail -->
                            <a href="{{ route('course.details', $course->slug) }}" target="_blank" class="course-item-thumb">
                                <img src="{{ getFileLink('295x248', $course->image) }}" alt="{{ $course->title }}">
                            </a>

                            <!-- Course Content -->
                            <div class="course-item-body">
                                <div class="course-item-header d-flex flex-wrap justify-content-between align-items-center">
                                    <div>
                                        <ul class="course-category list-unstyled mb-1 d-flex flex-wrap gap-2">
                                            @if($course->category)
                                                <li><a href="javascript:void(0)">{{ $course->category->lang_title ?? '' }}</a></li>
                                            @endif
                                        </ul>
                                    </div>

                                    @if($course->total_rating)
                                        <div class="rating-review mb-1">
                                            <span class="total-review"><i class="fas fa-star"></i>{{ number_format($course->total_rating, 2) }}</span>
                                        </div>
                                    @endif
                                </div>

                                <h4 class="title">
                                    <a href="{{ route('course.details', $course->slug) }}">{{ $course->title }}</a>
                                </h4>

                                <ul class="course-item-info {{ !$course->total_lesson && $course->total_enrolled == 0 ? 'mb-3' : '' }}">
                                    @if($course->total_lesson)
                                        <li><i class="fal fa-file-alt"></i> {{ $course->total_lesson }} {{ __('lessons') }}</li>
                                    @endif
                                    @if($course->total_enrolled > 0)
                                        <li><i class="fal fa-user-friends"></i> {{ $course->total_enrolled }} {{ __('enroll') }}</li>
                                    @endif
                                </ul>

                                <!-- Footer -->
                                <div class="course-item-footer d-flex justify-content-between align-items-center">
                                    @if($course->is_free == 1 || $course->price == 0)
                                        <div class="course-price">{{ __('free') }}</div>
                                    @elseif($course->is_discount)
                                        <div class="course-price">
                                            {{ get_price($course->discount_amount, userCurrency()) }}
                                            <small class="text-muted text-decoration-line-through">
                                                {{ get_price($course->price, userCurrency()) }}
                                            </small>
                                        </div>
                                    @else
                                        <div class="course-price">{{ get_price($course->price, userCurrency()) }}</div>
                                    @endif

                                    <a href="{{ route('course.details', $course->slug) }}" class="template-btn btn-sm">{{ __('details') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

    <div class="d-flex justify-content-center mt-4">
        {{ $jobs->withQueryString()->links() }}
    </div>
</div>
@endsection

@push('js')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 -->
<link href="{{ static_asset('frontend/css/jsdelivr.select2.min.css') }}" rel="stylesheet">
<script src="{{ static_asset('frontend/js/jsdelivr-select2.min.js') }}"></script>

<script>
    window.jobListConfig = {
        industryApiUrl: '/api/get-industry',
        selectedIndustry: '{{ request('industry') }}'
    };
</script>
<script src="{{ static_asset('frontend/js/additional.js') }}"></script>

@endpush
