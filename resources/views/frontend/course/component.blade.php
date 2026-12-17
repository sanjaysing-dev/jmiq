@php
    $purchasedIds = [];
@endphp

@if(auth()->check())
    @php
        $courseRepo = app(\App\Repositories\CourseRepository::class);
        $purchasedIds = $courseRepo->activeCoursesIDs([
            'my_course' => 1,
            'user_id'   => auth()->id(),
        ]);
    @endphp
@endif

@if(isset($style) && $style == 'list')
    <div class="col-md-12 col-sm-6">
        <div class="course-item" data-aos="fade-up" data-aos-delay="{{ $key+=100 }}">
            <a href="{{ route('course.details', $course->slug) }}" target="_blank" class="course-item-thumb">
                <img src="{{ getFileLink('295x248', $course->image) }}" alt="{{ $course->title }}">
            </a>
            <div class="course-item-body">
                <div class="course-item-header">
                    <ul class="course-category">
                        <li>
                            <a href="javascript:void(0)">{{ $course->category->lang_title }}</a>
                        </li>
                    </ul>
                    @if($course->course_type)
                        <ul class="course-category mt-2">
                            <li>
                                <a href="javascript:void(0)">{{ $course->course_type }}</a>
                            </li>
                        </ul>
                    @endif
                    @if($course->total_rating)
                        <div class="rating-review">
                            <span class="total-review"><i class="fas fa-star"></i>{{ number_format($course->total_rating,2) }}</span>
                        </div>
                    @endif
                </div>
                <h4 class="title">
                    <a href="{{ route('course.details', $course->slug) }}">{{ $course->title }}</a>
                </h4>
                <ul class="course-item-info {{ !$course->total_lesso && $course->total_enrolled == 0 ? 'mb-20' : '' }}">
                    @if($course->total_lesson)
                        <li><i class="fal fa-file-alt"></i> {{ $course->total_lesson }} {{__('lessons') }}</li>
                    @endif
                    @if($course->total_enrolled > 0)
                        <li><i class="fal fa-user-friends"></i> {{ $course->total_enrolled }} {{__('enroll') }}</li>
                    @endif
                </ul>
                <div class="course-item-footer">  

                             @php
    // Free flag
    $isFree = (int) ($course->is_free ?? 0) === 1 || (isset($course->price) && (float) $course->price === 0.0);

    // Prepare subscription plans once
    $plans = collect($course->subscription_prices ?? [])
        ->filter(fn($price) => !empty($price) && $price > 0);

    $minPlan = $plans->count() ? $plans->min() : null;
@endphp

@if($course->payment_type === 'subscription')
    @if($minPlan === null)
        {{-- No valid subscription prices → treat as free --}}
        <div class="course-price">{{ __('free') }}</div>
    @else
        @if(!empty($course->is_discount))
            <div class="course-price">
                ₹{{ getdiscountprice($course, $minPlan) }}
                <small>{{ get_price($minPlan, userCurrency()) }}</small>
            </div>
        @else
            <div class="course-price">
                {{ get_price($minPlan, userCurrency()) }}
            </div>
        @endif
    @endif

@elseif($isFree)
    <div class="course-price">{{ __('free') }}</div>

@elseif($course->payment_type === 'one_time')
    @if(!empty($course->is_discount))
        <div class="course-price">
            {{ get_price($course->discount_amount, userCurrency()) }}
            <small>{{ get_price($course->price, userCurrency()) }}</small>
        </div>
    @else
        <div class="course-price">
            {{ get_price($course->price, userCurrency()) }}
        </div>
    @endif

@else
    {{-- Fallback for unknown payment type --}}
    <div class="course-price">{{ __('price_unavailable') }}</div>
@endif



                    <div class="course-lesson">
                        <a href="{{ route('course.details', $course->slug) }}"
                           class="template-btn">{{__('details') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="{{ $col }} col-sm-6" data-aos="fade-up" data-aos-delay="{{ 200 * $key +1}}">
        <div class="course-item">
            <a href="{{ route('course.details', $course->slug) }}"
               class="course-item-thumb">
                <img src="{{ getFileLink('402x248', $course->image) }}"
                     alt="Course Thumbnail">
                {{-- <span class="course-badge">{{ $course->category->lang_title }}</span> --}}
            </a>
            <div class="course-item-body p-0">
                <div class="course-item-body-inner">
                    <div class="course-item-header course-item-info justify-content-end">
                        <ul class="course-category">
                            <li>
                                <a href="#">{{ $course->category->lang_title }}</a>
                            </li>
                        </ul>
                        @if($course->total_rating)
                            <ul class="course-item-info justify-content-end">
                                <li class="rating-review">
                                    <span class="total-review"><i class="fas fa-star"></i>{{ number_format($course->total_rating,2) }}</span>
                                </li>
                            </ul>
                        @endif
                    </div>
                    <h4 class="title d-flex justify-content-between align-items-center">
                        <a href="{{ route('course.details', $course->slug) }}" class="mb-0 text-dark">
                            {{ $course->title }}
                        </a>
        
                         @if(auth()->check() && !$purchasedIds->contains($course->id))
                        <svg
                            class="heart-stk wishlist-icon {{ isset($wishlistCourseIds) && in_array($course->id, $wishlistCourseIds) ? 'active' : '' }}"
                            data-id="{{ $course->id }}"
                            xmlns="http://www.w3.org/2000/svg"
                            width="50"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#000"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            style="cursor: pointer; vertical-align: middle;"
                        >
                            <path d="M12 21C12 21 5 13.812 5 9.5C5 6.462 7.462 4 10.5 4C12.152 4 13.668 4.928 14.25 6.237C14.832 4.928 16.348 4 18 4C21.038 4 23.5 6.462 23.5 9.5C23.5 13.812 17 21 17 21H12Z" />
                        </svg>
                        @endif
                    </h4>

                    <ul class="course-item-info {{ !$course->total_lesso && $course->total_enrolled == 0 ? 'mb-20' : '' }}">
                        @if($course->total_lesson)
                            <li>
                                <i class="fal fa-file-alt"></i> {{ $course->total_lesson }} {{__('lessons') }}
                            </li>
                        @endif
                        @if($course->total_enrolled > 0)
                            <li>
                                <i class="fal fa-user-friends"></i> {{ $course->total_enrolled }} {{__('enroll') }}
                            </li>
                        @endif
                    </ul>
                </div>  
                <div class="course-item-footer">

                           @php
    $isFree = (int) ($course->is_free ?? 0) === 1 || (isset($course->price) && (float) $course->price === 0.0);

    // Prepare subscription plans once (safe)
    $plans = collect($course->subscription_prices ?? [])
        ->filter(fn($price) => !empty($price) && $price > 0);

    $minPlan = $plans->count() ? $plans->min() : null;
@endphp

@if($course->payment_type === 'subscription' && $minPlan !== null)
    {{-- Subscription shown first (if plans exist) --}}
    @if(!empty($course->is_discount))
        <div class="course-price">
            {{-- keep your helper for discounted subscription price --}}
            ₹{{ getdiscountprice($course, $minPlan) }}
            <small>{{ get_price($minPlan, userCurrency()) }}</small>
        </div>
    @else
        <div class="course-price">
            {{ get_price($minPlan, userCurrency()) }}
        </div>
    @endif

@elseif($isFree)
    {{-- Free courses (fallback if price 0 or flagged free) --}}
    <div class="course-price">{{ __('free') }}</div>

@elseif($course->payment_type === 'one_time')
    {{-- One-time payment cases --}}
    @if(!empty($course->is_discount))
        <div class="course-price">
            {{ get_price($course->discount_amount, userCurrency()) }}
            <small>{{ get_price($course->price, userCurrency()) }}</small>
        </div>
    @else
        <div class="course-price">
            {{ get_price($course->price, userCurrency()) }}
        </div>
    @endif

@elseif($course->payment_type === 'subscription' && $minPlan === null)
    {{-- Subscription but no valid plan found -> treat as free or fallback --}}
    <div class="course-price">{{ __('free') }}</div>

@else
    {{-- Fallback for unknown/other cases --}}
    <div class="course-price">{{ __('price_unavailable') }}</div>
@endif

                    <ul>
                        <li>
                            <a href="{{ route('course.details', $course->slug) }}"
                               class="template-btn">{{__('details') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
