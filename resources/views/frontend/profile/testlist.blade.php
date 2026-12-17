@extends('frontend.layouts.master')
@section('title', 'Available Tests')

@section('content')
<section class="py-5 {{ auth()->user()->education == 'jobseeker' ? 'container py-4' : '' }}">
    <div class="container py-4">
        {{-- Breadcrumb --}}
        <div class="row mb-3">
            <div class="col-12">
            </div>
        </div>

        <div class="row _testui">

            {{-- Center: Assigned Tests --}}
            <div class="col-8">
                <h4 class="mb-8">Assigned Tests</h4>

                @if($tests->count())
                    <div class="list-group">
                        @foreach($tests as $test)
                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="me-6">
                                    <h5>{{ $test->title }}</h5>
                                    <p class="mb-1">Course: {{ $test->cdata->title ?? 'N/A' }}</p>
                                    <p class="mb-1">Duration: {{ $test->sections_sum_duration ?? 'N/A' }} minutes</p>
                                    <small>Available From: {{ $test->starts_at ? $test->starts_at->format('d M Y H:i') : 'Anytime' }}</small><br>
                                    <small>Ends At: {{ $test->ends_at ? $test->ends_at->format('d M Y H:i') : 'No Limit' }}</small>
                                </div>

                                @php
                                    $attempted = \App\Models\Testattempts::where('user_id', auth()->id())
                                                ->where('course_id', $test->cdata->id)
                                                ->where('test_id', $test->id)
                                                ->first();
                                    $now = \Carbon\Carbon::now();

                                    
                                    $suggestion = \App\Models\TestUserSuggestions::where('user_id', auth()->id())
                                                    ->where('test_id', $test->id)
                                                    ->first();
                                @endphp

                                <div class="text-end">
                                    @if($attempted && $attempted->submitted)
                                        @if($suggestion && $suggestion->show_result === 'yes') 
                                            <a href="{{ route('test.result', ['test' => $test->id, 'source' => request()->get('source')]) }}" class="btn btn-outline-primary btn-sm mb-1">View Results</a>
                                        @else 
                                         <button class="btn btn-warning btn-sm mb-1" disabled>Result Awaited</button>

                                        @endif  

                                          </br> </br>
                                        <button class="btn btn-secondary btn-sm mb-1" disabled>Already Attempted</button>

                                    @elseif(($test->starts_at && $now->lt($test->starts_at)) || ($test->ends_at && $now->gt($test->ends_at)))
                                        <button class="btn btn-outline-primary btn-sm mb-1" disabled>Not Available</button>
                                    @else
                                        <a href="{{ route('test.startsection', [$test->id, $test->sections->first()->id ?? 1]) }}" class="btn btn-primary">Start Test</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div class="pagination-wrapper mt-3">
                            {{ $tests->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        No tests assigned to your role at this time.
                    </div>
                @endif
            </div>

            {{-- Right Sidebar: Related Courses --}}
            <div class="col-4">
                <h5 class="mb-3">Related Courses</h5>
                @foreach($notpuchaseCourse->take(3) as $key => $course)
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
</section>
@endsection
