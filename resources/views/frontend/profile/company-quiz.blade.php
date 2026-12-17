@extends('frontend.layouts.master')
@section('title', 'Available Tests')

@section('content')
<section class="py-5">
    <div class="container-fluid">
        {{-- Breadcrumb --}}
        <div class="row mb-3">
            <div class="col-12">
            </div>
        </div>

        <div class="row">
            @include('frontend.profile.sidebar')

            <div class="col-md-6">
                <h4 class="mb-8">Company Quiz</h4>

                @if($quizzes->count())
                    <div class="list-group">
                        @foreach($quizzes as $quiz)
                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="me-6">
                                    <h5>{{ $quiz->title }}</h5>
                                    <p class="mb-1">{{ $quiz->description ?? '' }}</p>
                                    <p class="mb-1">Duration: {{ $quiz->sections_sum_duration ?? 'N/A' }} minutes</p>
                                    <small>Available From: {{ $quiz->starts_at ? $quiz->starts_at->format('d M Y H:i') : 'Anytime' }}</small><br>
                                    <small>Ends At: {{ $quiz->ends_at ? $quiz->ends_at->format('d M Y H:i') : 'No Limit' }}</small>                                   
                                </div>

                                 @php
                                    $attempted = \App\Models\UserQuizAttempts::where('user_id', auth()->id())
                                                ->where('quiz_id', $quiz->id)
                                                ->first();
                                    $now = \Carbon\Carbon::now();
                                @endphp

                                <div class="text-end">
                                    @if($attempted && $attempted->submitted)
                                        <a href="{{ route('quiz.result', $quiz->id) }}" class="btn btn-outline-primary btn-sm mb-1">View Results</a>
                                          </br> </br>
                                        <button class="btn btn-secondary btn-sm mb-1" disabled>Already Attempted</button>
                                    @elseif(($quiz->starts_at && $now->lt($quiz->starts_at)) || ($quiz->ends_at && $now->gt($quiz->ends_at)))
                                        <button class="btn btn-warning btn-sm" disabled>Not Available</button>
                                    @else
                                        <a href="{{ route('quiz.startsection', [$quiz->id, $quiz->sections->first()->id ?? 1]) }}" class="btn btn-primary">Start Test</a>
                                    @endif
                                </div>                              
                            </div>
                        @endforeach

                        <div class="pagination-wrapper mt-3">
                            {{ $quizzes->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        No quizzes assigned at this time.
                    </div>
                @endif
            </div>

            <!-- company quiz -->

            {{-- Right Sidebar: Related Courses --}}
            <div class="col-md-3">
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
