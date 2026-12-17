@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/student_dash.css')}}?v={{ time() }}">
<!--====== Start Profile Dashboard Section ======-->
<section class="profile-dashboard-section p-b-md-50 p-t-sm-30">
    <div class="container py-4">
        <div class="row _stu_dash">
            <div class="col-md-12">
                <div class="dashboard-wrapper">

                    <!-- Dashboard Header -->
                    <div class="row">
                        <div class="col-12">
                            <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                <h3>{{ __('dashboard') }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- Product Notification -->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="fas fa-bell text-primary me-2"></i>{{ __('Notifications') }}
                                </div>
                                <ul class="list-group list-group-flush">
                                    @forelse($student_notifications ?? [] as $notify)
                                    <li class="list-group-item {{ strtolower($notify->status) == 'unread' ? 'bg-light-blue' : '' }}">
                                        <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 fw-semibold _title1" style="cursor: pointer;">{{ $notify->title ?? '' }}</h6>
                                            <div class="mb-1 text-muted _description1" style="display:none;">{!! $notify->description ?? '' !!}</div>
                                        </div>
                                        <small class="badge bg-light text-dark ms-3" style="color: #0d6efd !important;">{{ ucfirst($notify->status ?? '') }}</small>
                                        </div>
                                    </li>
                                    @empty
                                    <li class="list-group-item text-muted text-center">
                                        {{ __('No notifications available') }}
                                    </li>
                                    @endforelse

                                </ul>
                                    @if(isset($student_notifications) && $student_notifications->count() > 0)
                                    <div class="text-center mt-3">
                                        <a href="{{ route('student.notifications') }}" class="btn btn-primary">
                                        {{ __('View All') }}
                                        </a>
                                    </div>
                                    @endif
                                </br>
                            </div>
                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="fas fa-compass me-2 text-primary"></i>Upcoming Tests
                                </div>
                               <div class="balance-box m-b-20">
                                

                                @php
                                    $limitedTests = $studentTestdata->take(3);
                                @endphp

                                @if($limitedTests->count())
                                    <div class="list-group" style="width: 500px;">
                                        @foreach($limitedTests as $test)
                                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                                <div class="me-6">
                                                    <h5 class="fw-bold text-dark mb-1">{{ $test->title }}</h5>
                                                    <p class="mb-1 text-secondary small">
                                                        <i class="fa fa-book me-1 text-primary"></i>Course: {{ $test->cdata->title ?? 'N/A' }}
                                                    </p>
                                                    <p class="mb-1 text-secondary small">
                                                        <i class="fa fa-clock me-1 text-primary"></i>Duration: {{ $test->sections_sum_duration ?? 'N/A' }} minutes
                                                    </p>
                                                    <small class="text-muted d-block">
                                                        <i class="fa fa-calendar me-1"></i>Available From:
                                                        {{ $test->starts_at ? $test->starts_at->format('d M Y H:i') : 'Anytime' }}
                                                    </small>
                                                    <small class="text-muted d-block">
                                                        <i class="fa fa-calendar-times me-1"></i>Ends At:
                                                        {{ $test->ends_at ? $test->ends_at->format('d M Y H:i') : 'No Limit' }}
                                                    </small>
                                                </div>

                                                <div class="text-end">
                                                    <a href="{{ route('test.startsection', [$test->id, $test->sections->first()->id ?? 1]) }}"
                                                    class="btn btn-primary btn-sm">
                                                        Start Test
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- View All Button --}}
                                    @if($studentTestdata->count() > 3)
                                        <div class="text-center mt-3">
                                            <a href="{{ route('assigned-test') }}" class="btn btn-outline-primary btn-sm">
                                                View All <i class="fa fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-info mt-3">
                                        <i class="fa fa-info-circle me-1"></i>No upcoming tests available.
                                    </div>
                                @endif
                            </div>
                          </div>
                          @php

                            $mid =  App\Models\Course::where('title', 'Achieve 360°')->first();
                            $hasSubscription = false;
                            if ($mid) {
                                $hasSubscription = hasActiveCourseAccess($mid->id);
                            }
                            $menuItemsac = [
                                ['label' => '➕ Add Marks', 'url' => 'marks'],
                                ['label' => '📊 Graphical Digital Report Card', 'url' => 'graphic-report-card'],
                                ['label' => '🎥 Online Lecture Delivery (Pre-recorded)', 'url' => 'prerecord-lecture'],
                                ['label' => '🗣 Language Training', 'url' => 'language-tranning'],
                                ['label' => '📝 Quarterly Academic Assessment Tests', 'url' => route('assigned-test', ['id' => $mid->id, 'source' => 'achieve'])],
                                ['label' => '🧠 Expert Guidance Engine', 'url' => route('expert.guidance.engine', auth()->user()->id)],
                            ];

                            @endphp

                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="fas fa-compass me-2 text-primary"></i>{{ __('Achieve  360 Features') }}
                                </div>
                                <div class="list-group list-group-flush">
                                    @foreach($menuItemsac as $item)
                                    @if($hasSubscription)
                                        <a href="{{ url($item['url']) }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center {{ Request::is($item['url']) ? 'active' : '' }}">
                                        <span>{{ $item['label'] }}</span>
                                        <i class="fas fa-arrow-right ms-auto text-muted small"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('course.details','achieve-360') }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center text-muted"
                                        title="Upgrade to unlock">
                                        <span>{{ $item['label'] }}</span>
                                        <i class="fas fa-lock ms-auto text-secondary small"></i>
                                        </a>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Classes -->
                        <div class="col-lg-6">
                            <div class="user-intro mb-4">
                                <div class="user-intro-header mb-3 d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 id="upcomingTab" class="fw-bold text-primary mb-0 me-4 d-inline-block tab-active" style="cursor:pointer;">
                                            <i class="fa fa-calendar me-2"></i>Upcoming Classes
                                        </h5>
                                        <h5 id="pastTab" class="fw-bold text-secondary mb-0 d-inline-block" style="cursor:pointer;">
                                            <i class="fa fa-calendar me-2"></i>Past Classes
                                        </h5>
                                    </div>
                                    <span class="text-muted small"><strong>Stay updated</strong></span>
                                </div>

                                @php
                                    $now = \Carbon\Carbon::now();
                                    $upcoming = $subscriptions->filter(function ($sub) use ($now) {
                                        return \Carbon\Carbon::parse($sub->prefered_date)->isFuture();
                                    });

                                    $past = $subscriptions->filter(function ($sub) use ($now) {
                                        return \Carbon\Carbon::parse($sub->prefered_date)->isPast();
                                    });
                                @endphp

                                {{-- UPCOMING CLASSES --}}
                                <div id="upcomingClasses" class="class-section">
                                    @forelse($upcoming->take(3) as $subscription)
                                        @php
                                            $class = $subscription->tutionClass;
                                            $preferredDate = $subscription->prefered_date;
                                            $preferredSlot = $subscription->prefered_slot;
                                            [$fromTime, $toTime] = explode('-', $preferredSlot . '-');
                                            $from = \Carbon\Carbon::parse("$preferredDate $fromTime");
                                            $to = \Carbon\Carbon::parse("$preferredDate $toTime");
                                            $isToday = \Carbon\Carbon::parse($preferredDate)->isToday();
                                            $canJoin = $now->between($from, $to);
                                            $formattedDate = \Carbon\Carbon::parse($preferredDate)->format('d M Y');
                                            $formattedFrom = \Carbon\Carbon::parse($from)->format('h:i A');
                                            $formattedTo = \Carbon\Carbon::parse($to)->format('h:i A');
                                        @endphp

                                        <div class="shadow-sm mb-3 p-3 rounded-3 border border-light bg-white hover-card d-flex flex-column justify-content-between">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="teacher-left me-3 flex-grow-1">
                                                    <h6 class="fw-bold text-dark mb-1">
                                                        <i class="fa fa-book-open text-primary me-2"></i>{{ $class->topic_title }}
                                                        <span class="badge bg-primary text-white small mb-2">Class {{ $class->class_id }}</span>
                                                    </h6>
                                                    <p class="mb-1 text-secondary small mt-2" style="font-size: 14px;">
                                                        <i class="fa fa-book text-primary me-1"></i>{{ $class->subject->title ?? 'N/A' }}
                                                    </p>
                                                    <a class="learn text-primary small" href="{{ route('student.class-details', $class->id) }}">Learn more</a>
                                                </div>

                                                <div class="teacher-right text-end" style="min-width: 150px;">
                                                    <div class="fw-bold mb-1 teacher-price text-align-center">₹{{ $class->price_inr }}</div>
                                                    <div class="mb-2 small teacher-duration text-align-center text-muted">{{ $class->topic_duration }} min lesson</div>
                                                </div>
                                            </div>

                                            <div class="text-center mt-3">
                                                @if($canJoin)
                                                    <a class="badge bg-success text-decoration-none px-3 py-2" href="{{ route('live-tution-classes', $class->room_id) }}" target="_blank">
                                                        Join the class
                                                    </a>
                                                @elseif($isToday && $now->lessThan($from))
                                                    <span class="badge bg-primary text-dark px-3 py-2">
                                                        You can join today between {{ $formattedFrom }} - {{ $formattedTo }}
                                                    </span>
                                                @elseif($isToday && $now->greaterThan($to))
                                                    <span class="badge bg-danger px-3 py-2">
                                                        The class link has expired
                                                    </span>
                                                @elseif($now->lessThan($from))
                                                    <span class="badge bg-primary text-dark px-3 py-2">
                                                        You can join on {{ $formattedDate }} between {{ $formattedFrom }} - {{ $formattedTo }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary px-3 py-2">
                                                        The class link has expired
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="alert alert-light border text-center text-muted mt-3">
                                            <i class="fa fa-info-circle me-1 text-primary"></i> No upcoming classes found.
                                        </div>
                                    @endforelse
                                </div>

                                {{-- PAST CLASSES --}}
                                <div id="pastClasses" class="class-section" style="display:none;">
                                    @forelse($past->take(3) as $subscription)
                                        @php
                                            $class = $subscription->tutionClass;
                                            $formattedDate = \Carbon\Carbon::parse($subscription->prefered_date)->format('d M Y');
                                        @endphp
                                        <div class="shadow-sm mb-3 p-3 rounded-3 border border-light bg-white hover-card d-flex flex-column justify-content-between">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="teacher-left me-3 flex-grow-1">
                                                    <h6 class="fw-bold text-dark mb-1">
                                                        <i class="fa fa-book-open text-primary me-2"></i>{{ $class->topic_title }}
                                                        <span class="badge bg-secondary text-white small mb-2">Past Class</span>
                                                    </h6>
                                                    <p class="mb-1 text-secondary small mt-2" style="font-size: 14px;">
                                                        <i class="fa fa-book text-primary me-1"></i>{{ $class->subject->title ?? 'N/A' }}
                                                    </p>
                                                    <span class="small text-muted">Date: {{ $formattedDate }}</span>
                                                </div>

                                                <div class="teacher-right text-end" style="min-width: 150px;">
                                                    <div class="fw-bold mb-1 teacher-price text-align-center">₹{{ $class->price_inr }}</div>
                                                    <div class="mb-2 small teacher-duration text-align-center text-muted">{{ $class->topic_duration }} min lesson</div>
                                                </div>
                                            </div>

                                            <div class="text-center mt-3">
                                                <span class="badge bg-secondary px-3 py-2">The class link has expired</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="alert alert-light border text-center text-muted mt-3">
                                            <i class="fa fa-info-circle me-1 text-primary"></i> No past classes found.
                                        </div>
                                    @endforelse
                                </div>

                                {{-- View All --}}
                                <div class="text-center mt-3">
                                    <a href="{{ route('student.subscribed-classes') }}" class="btn btn-outline-primary btn-sm">
                                        View All <i class="fa fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="user-intro m-b-20">
                                <div class="user-intro-header">
                                    <div class="user-thumb">
                                        <img src="{{ getFileLink('80x80', Auth()->user()->images) }}" alt="Profile user">
                                    </div>
                                    <div class="user-info">
                                        <h4>{{ Auth()->user()->first_name }} {{ Auth()->user()->last_name }}</h4>
                                        <span>{{ __('student') }}</span>
                                    </div>
                                    <a href="{{ route('edit.profile') }}" class="edit-profile ms-auto align-self-start">{{ __('edit') }}</a>
                                </div>
                                <ul class="user-contact-info">
                                    <li><a href="#"><i class="fa fa-phone fa-flip-horizontal text-success"></i>+{{ auth()->user()->phone_country_id }} {{ auth()->user()->phone }}</a></li>
                                    <li><a href="#"><i class="fal fa-envelope"></i>{{ auth()->user()->email }}</a></li>
                                    <li><i class="fal fa-map-marker-alt"></i>{{ auth()->user()->address }}</li>
                                </ul>
                            </div>
                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-light fw-bold">
                                    <i class="fas fa-compass me-2 text-primary"></i>{{ __('Ask Expert') }}
                                </div>
                                <div class="list-group list-group-flush">

                                        <a href="{{ url('/ask-expert/student') }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center">
                                        <span>Ask Expert</span>
                                        <i class="fas fa-arrow-right ms-auto text-muted small"></i>
                                        </a>

                                </div>
                            </div>
                               <div class="user-intro m-b-20">
                                <div class="user-intro-header">
                                    <h6>Subscribed Product</h6>
                                    <div class="course-items-wrap">
                                        <div class="row course-items-v3 course_section_wrap">
                                            @php
                                                $limitedCourses = $purchased_course->take(2);
                                            @endphp

                                            @if($limitedCourses->count() > 0)
                                                @foreach($limitedCourses as $course)
                                                    @include('frontend.profile.components.purchase_course_student')
                                                @endforeach
                                            @else
                                                @include('frontend.not_found', ['title' => 'course'])
                                            @endif
                                        </div> 

                                        {{-- View All Button --}}
                                        @if($purchased_course->count() > 2)
                                            <div class="text-center mt-3">
                                                <a href="{{ route('course.purchase') }}" class="btn btn-outline-primary btn-sm">
                                                    View All <i class="fa fa-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                   
                </div> <!-- .dashboard-wrapper -->
            </div>
        </div>
    </div>
    @include('backend.layouts.backdrop-popup');
</section>

@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const upcomingTab = document.getElementById('upcomingTab');
    const pastTab = document.getElementById('pastTab');
    const upcomingSection = document.getElementById('upcomingClasses');
    const pastSection = document.getElementById('pastClasses');

    upcomingTab.addEventListener('click', function() {
        upcomingSection.style.display = 'block';
        pastSection.style.display = 'none';
        upcomingTab.classList.replace('text-secondary', 'text-primary');
        pastTab.classList.replace('text-primary', 'text-secondary');
    });

    pastTab.addEventListener('click', function() {
        upcomingSection.style.display = 'none';
        pastSection.style.display = 'block';
        pastTab.classList.replace('text-secondary', 'text-primary');
        upcomingTab.classList.replace('text-primary', 'text-secondary');
    });
});

document.addEventListener("click", function (e) {
    // Check if user clicked on title
    if (e.target.classList.contains("_title1")) {

        // Get the parent LI
        let li = e.target.closest("li");

        // Find description inside same LI
        let desc = li.querySelector("._description1");

        // Toggle
        if (desc.style.display === "none" || desc.style.display === "") {
            desc.style.display = "block";
        } else {
            desc.style.display = "none";
        }
    }
});
</script>
