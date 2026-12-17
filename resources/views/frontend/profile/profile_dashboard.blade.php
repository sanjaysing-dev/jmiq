@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))
@section('content')
    <!--====== Start Profile Dashboard Section ======-->
    <section class="profile-dashboard-section p-t-50 p-b-80 p-b-md-50 p-t-sm-30">
        <div class="container-fluid">
            <div class="row">
                @include('frontend.profile.sidebar')
                <div class="col-md-9">
                    <div class="dashboard-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                    <h3>{{__('dashboard') }}</h3>
                                </div>
                            </div>
                        </div>
                    <div class="row">
    <!-- Left Side (col-8) -->
    <div class="col-lg-8">
        <div class="row icon-boxes-v4 gx-3 gx-lg-4 m-b-20 m-b-md-15">
            <div class="col-md-6 col-sm-6">
                <div class="dboard-icon-box">
                    <a href="{{ route('course.purchase') }}">
                        <div class="icon-box">
                            <div class="icon-box-icon box-bg-clr-1">
                                <img class="icon-clr"
                                     src="{{ static_asset('frontend/img/icons/book-2.svg') }}"
                                     alt="book">
                            </div>
                            <div class="icon-box-content">
                                <h5>{{ $purchased_course->total() }}</h5>
                                <p>{{__('purchased_course') }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            @if(addon_is_activated('book_store'))
                <div class="col-md-6 col-sm-6">
                    <div class="dboard-icon-box">
                        <a href="{{ route('book.purchase') }}">
                            <div class="icon-box">
                                <div class="icon-box-icon box-bg-clr-2">
                                    <img src="{{ static_asset('frontend/img/icons/bag.svg') }}" alt="bag">
                                </div>
                                <div class="icon-box-content">
                                    <h5>{{ $purchased_book }}</h5>
                                    <p>{{__('purchased_books') }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endif

        
            <div class="col-md-6 col-sm-6">
                <div class="dboard-icon-box">
                    <a href="{{ route('course.wishlist') }}">
                        <div class="icon-box">
                            <div class="icon-box-icon box-bg-clr-4">
                                <img src="{{ static_asset('frontend/img/icons/heart.svg') }}" alt="heart">
                            </div>
                            <div class="icon-box-content">
                                <h5>{{ $course_wishlist }}</h5>
                                <p>{{__('course') }} {{__('wishlist') }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            @if(addon_is_activated('book_store'))
                <div class="col-md-6 col-sm-6">
                    <div class="dboard-icon-box">
                        <a href="{{ route('book.wishlist') }}">
                            <div class="icon-box">
                                <div class="icon-box-icon box-bg-clr-5">
                                    <img src="{{ static_asset('frontend/img/icons/heart.svg') }}" alt="heart">
                                </div>
                                <div class="icon-box-content">
                                    <h5>{{ $book_wishlist }}</h5>
                                    <p>{{__('book_wishlist') }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endif

            <div class="col-md-6 col-sm-6">
                <div class="dboard-icon-box">
                    <a href="{{ route('meetings') }}">
                        <div class="icon-box">
                            <div class="icon-box-icon box-bg-clr-6">
                                <img src="{{ static_asset('frontend/img/icons/video-chat.svg') }}" alt="video chat">
                            </div>
                            <div class="icon-box-content">
                                <h5>{{ $total_meeting }}</h5>
                                <p>{{__('total_meeting') }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side (col-4) -->
    @if(!empty($latest_mixed) && count($latest_mixed) > 0)
    <div class="col-lg-4">
        
        <div class="pending-order">
    <h4 class="title1">{{ __('New Updates') }}</h4>
    <ul style="list-style-type: disc; padding-left: 20px;">
    @foreach($latest_mixed as $item)
        <li>
            <div>
                @if($item['type'] === 'section')
                    <a class="update-section" href="{{ url('course-lecture-data/'.$item['id']) }}">{{ $item['title'] }}</a>
                @elseif($item['type'] === 'update')
                    <a class="update-section" href="{{ url('upcoming-updates/'.$item['id']) }}">{{ $item['title'] }}</a>
                @elseif($item['type'] === 'pre_recorded')
                    <a class="update-section" href="{{ url('lecture/watch/'.$item['id']) }}">{{ $item['title'] }}</a>
                @elseif($item['type'] === 'live_lecture')
                    <a class="update-section" href="{{ $item['meeting_link'] }}" target="_blank">{{ $item['title'] }}</a>
                @elseif($item['type'] === 'test')
                    <a class="update-section" href="{{url('test/'.$item['id'].'/'.'section/'.$item['section_id'].'/start')}}">{{ $item['title'] }}</a>
                @endif
            </div>
        </li>
        @if(!$loop->last) 
            <hr class="my-1"> 
        @endif
    @endforeach
</ul>   
       </div>
       
    </div>
    @endif
</div>

                        <div class="row balance-box-v2 m-b-20 m-b-sm-30">
                            @if(setting('wallet_system'))
                                <div class="col-lg-6">
                                    <div class="balance-box m-b-20">
                                        <div class="balance-box-content">
                                            <h6>{{__('available_balance') }}</h6>
                                            <h4>{{ $balance }}</h4>
                                        </div>
                                        <div class="balance-box-icon">
                                            <img src="{{ static_asset('frontend/img/icons/wallet.svg') }} "
                                                 alt="Wallet">
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="col-lg-6">
                                <div class="user-intro m-b-20">
                                    <div class="user-intro-header">
                                        <div class="user-thumb">
                                            <img src="{{ getFileLink('80x80', Auth()->user()->images) }}"
                                                 alt="Profile user">
                                        </div>
                                        <div class="user-info">
                                            <h4>{{ Auth()->user()->first_name }} {{ Auth()->user()->last_name }}</h4>
                                            <span>{{__('student') }}</span>
                                        </div>
                                        <a href="{{ route('edit.profile') }}"
                                           class="edit-profile ms-auto align-self-start">{{__('edit') }}</a>
                                    </div>

                                    <ul class="user-contact-info">
                                        <li><a href="#"><i
                                                    class="fal fa-phone"></i>{{ auth()->user()->phone }}</a></li>
                                        <li><a href="#"><i
                                                    class="fal fa-envelope"></i> {{ auth()->user()->email }}</a></li>
                                        <li><i class="fal fa-map-marker-alt"></i> {{ auth()->user()->address }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- Upcoming Classes -->
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="user-intro mb-4">
                                    <div class="user-intro-header mb-3 d-flex align-items-center justify-content-between">
                                        <h5 class="fw-bold text-primary mb-0">
                                            <i class="fa fa-calendar me-2"></i>Upcoming Classes
                                        </h5>
                                        <span class="text-muted small"><strong>Stay updated</strong></span>
                                    </div>

                                    @php
                                        $limitedSubscriptions = $subscriptions->take(3);
                                    @endphp

                                    @forelse($limitedSubscriptions as $subscription)
                                        @php
                                            $class = $subscription->tutionClass;
                                            $now = \Carbon\Carbon::now();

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

                                        <div class="scheduled-class shadow-sm mb-3 p-3 rounded-3 d-flex justify-content-between align-items-start border border-light bg-white hover-card">
                                            <div class="teacher-left me-3 flex-grow-1">
                                                <h6 class="fw-bold text-dark mb-1">
                                                    <i class="fa fa-book-open text-primary me-2"></i>{{ $class->topic_title }}
                                                </h6>
                                                <span class="badge bg-primary text-white small mb-2">Class {{ $class->class_id }}</span>
                                                <p class="mb-1 text-secondary small mt-2" style="font-size: 14px;">
                                                    <i class="fa fa-book text-primary me-1"></i>{{ $class->subject->title ?? 'N/A' }}
                                                </p>
                                                <a class="learn text-primary small" href="{{ route('student.class-details', $class->id) }}">Learn more</a>
                                            </div>

                                            <div class="teacher-right text-end" style="min-width: 150px;">
                                                <div class="teacher-price text-success fw-bold mb-1">₹{{ $class->price_inr }}</div>
                                                <div class="teacher-duration text-muted small mb-2">{{ $class->topic_duration }} min lesson</div>

                                                @if($canJoin)
                                                    <a class="badge bg-success text-decoration-none" href="{{ route('live-tution-classes', $class->room_id) }}" target="_blank">
                                                        Join the class
                                                    </a>
                                                @elseif($isToday && $now->lessThan($from))
                                                    <span class="badge bg-warning text-dark">
                                                        You can join today between {{ $formattedFrom }} - {{ $formattedTo }}
                                                    </span>
                                                @elseif($isToday && $now->greaterThan($to))
                                                    <span class="badge bg-danger">
                                                        The class link has expired
                                                    </span>
                                                @elseif($now->lessThan($from))
                                                    <span class="badge bg-info text-dark">
                                                        You can join the class on {{ $formattedDate }} between {{ $formattedFrom }} - {{ $formattedTo }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        The class link has expired
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                    @empty
                                        <div class="alert alert-light border text-center text-muted mt-3">
                                            <i class="fa fa-info-circle me-1 text-primary"></i> No subscribed classes found.
                                        </div>
                                    @endforelse

                                    {{-- View All button --}}
                                    @if($subscriptions->count() > 3)
                                        <div class="text-center mt-3">
                                            <a href="{{ route('student.subscribed-classes') }}" class="btn btn-outline-primary btn-sm">
                                                View All <i class="fa fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                        <!--  -->
                        @if(addon_is_activated('book_store'))
                            <div class="pending-order">
                                <h4 class="title">{{__('recent_orders') }}</h4>
                                @if(count($purchased_course)>0)
                                    @foreach($purchased_course as $book)
                                        <div class="book-list-items-v3 g-0">
                                            <div class="book-list-item shadow-none">
                                                <div class="book-thumbnail">
                                                    <a href="#">
                                                        <img src="{{ getFileLink('110x150',$book->thumbnail) }}"
                                                             alt="{{ $book->title }}">
                                                    </a>
                                                </div>
                                                <div class="book-text-content">
                                                    <h6><a href="#">{{ $book->title }}</a></h6>
                                                    <p class="author">{{__('by') }} <a
                                                            href="#">{{ $book->user->first_name }}</a></p>
                                                    <p class="book-price">
                                                        <small>{{ get_price($book->price, userCurrency()) }}</small> {{ get_price($book->price, userCurrency()) }}
                                                    </p>
                                                    <div class="rating-review">
                                                        <ul class="all-rating star-3">
                                                            <li>
                                                                <div class="main-rating">
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                </div>
                                                                <div class="blank-rating">
                                                                    <i class="fal fa-star"></i>
                                                                    <i class="fal fa-star"></i>
                                                                    <i class="fal fa-star"></i>
                                                                    <i class="fal fa-star"></i>
                                                                    <i class="fal fa-star"></i>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="view-order align-self-end m-b-10">
                                                    <a href="#" class="template-btn">View Order</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    @include('frontend.not_found',$data=['title'=> 'Order'])
                                @endif
                            </div>
                        @endif
                        @if(Auth()->user()->education == 'jobseeker')
                        <div class="banner-order">
    <section class="inner-banner-wrap mb-0">
        <a href="{{ route('all-jobs.index') }}" style="display: block;">
            <div class="jobseeker-banner" style="background-image: url(../public/images/educator-img12.jpg); height: 300px; background-size: cover; border-radius: 10px;">
            </div>
        </a>
    </section>  
                        </div>
@endif


    @if(count($purchased_courseData) > 0)
      <div class="pending-order mt-5">
    <h4 class="title">{{ __('Subscribed Courses & Products') }}</h4>
        <div class="row">
            @foreach($purchased_courseData as $key => $course)
                <div class="col-lg-6 col-md-6 col-sm-12 mb-4" data-aos="fade-up" data-aos-delay="{{ 200 * $key }}">
                    <div class="course-item course-progress">
                        <a href="{{ route('user.course.tab', $course->slug) }}" class="course-item-thumb">
                            <img src="{{ getFileLink('402x248', $course->image) }}" alt="{{ __(@$course->category->title) }}">
                        </a>
                        <div class="course-item-body" id="upcoming-update">
                            <h4 class="title" style="display: inline-flex; gap: 95px;">
                                <a href="{{ route('user.course.tab', $course->slug) }}">{{ __(@$course->title) }}</a>
                                 @if(isset($course->sections) && count($course->sections) > 0)
                                        <a href="{{ route('user.course.tab', $course->slug) }}">{{ __('Upcoming Updates') }}</a>
                                    @else
                                        <span class="text-muted">{{ __('No Updates') }}</span>
                                    @endif

                            </h4>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if($purchased_course->total()>6)
        <div class="text-center mt-4">
            <a href="{{ route('course.purchase') }}" class="btn btn-primary">
                {{ __('View More') }}
            </a>
        </div>
       @endif
       </div>
    @endif


   {{-- Upcoming Updates --}}
@if(count($purchased_courseData) > 0)
    @php
        // Check if at least one course has upcoming updates
        $hasUpcomingUpdates = false;
        foreach($purchased_courseData as $course) {
            if(isset($course->upcomingUpdates) && count($course->upcomingUpdates) > 0) {
                $hasUpcomingUpdates = true;
                break;
            }
        }
    @endphp

    @if($hasUpcomingUpdates)
        <div class="pending-order mt-5">
            <h4 class="title">{{ __('Upcoming Updates') }}</h4>
            <div class="row">
                @foreach($purchased_courseData as $key => $course)
                    @if(isset($course->upcomingUpdates) && count($course->upcomingUpdates) > 0)
                        @foreach($course->upcomingUpdates as $s => $sectionList)
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-4" data-aos="fade-up" data-aos-delay="{{ 200 * $key }}">
                                <div class="course-item course-progress">
                                    <a href="{{ route('upcoming-updates.show', $sectionList->id) }}" class="course-item-thumb">
                                        <img src="{{ getFileLink('402x248', $course->image) }}" alt="{{ __(@$course->category->title) }}">
                                    </a>
                                    <div class="course-item-body">
                                        <h4 class="title" style="display: inline-flex; gap: 95px;">
                                            <a href="{{ route('upcoming-updates.show', $sectionList->id) }}">{{ __(@$sectionList->title) }}</a>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if($purchased_course->total() > 6)
                <div class="text-center mt-4">
                    <a href="{{ route('course.purchase') }}" class="btn btn-primary">
                        {{ __('View More') }}
                    </a>
                </div>
            @endif
        </div>
    @endif
@endif


    {{--Course lecture & Module  --}}
    
{{-- Course lecture & Module --}}
@if(count($purchased_courseData) > 0)
    @php
        // Check if at least one course has sections & upcomingUpdates
        $hasCourseModules = false;
        foreach($purchased_courseData as $course) {
            if(isset($course->sections) && !empty($course->upcomingUpdates) && count($course->sections) > 0) {
                $hasCourseModules = true;
                break;
            }
        }
    @endphp

    @if($hasCourseModules)
        <div class="pending-order mt-5">
            <h4 class="title">{{ __('Course Lecture & Modules') }}</h4>
            <div class="row">
                @foreach($purchased_courseData as $key => $course)
                    @if(isset($course->sections) && !empty($course->upcomingUpdates))
                        @foreach($course->sections as $s => $sectionList)
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-4" data-aos="fade-up" data-aos-delay="{{ 200 * $key }}">
                                <div class="course-item course-progress">
                                    <a href="{{ route('course-lecture-data', $sectionList->id) }}" class="course-item-thumb">
                                        <img src="{{ getFileLink('402x248', $course->image) }}" alt="{{ __(@$course->category->title) }}">
                                    </a>
                                    <div class="course-item-body">
                                        <h4 class="title" style="display: inline-flex; gap: 95px;">
                                            <a href="{{ route('course-lecture-data', $sectionList->id) }}">{{ __(@$sectionList->title) }}</a>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if($purchased_course->total() > 6)
                <div class="text-center mt-4">
                    <a href="{{ route('course.purchase') }}" class="btn btn-primary">
                        {{ __('View More') }}
                    </a>
                </div>
            @endif
        </div>
    @endif
@endif



    {{-- end   --}}
    @if(count($notpuchaseCourse) > 0)
    <div class="pending-order mt-5">
    <h4 class="title">{{ __('Explore Courses & Products') }}</h4>
        <div class="row">
            @foreach($notpuchaseCourse as $key => $course)
                <div class="col-lg-6 col-md-6 col-sm-12 mb-4" data-aos="fade-up" data-aos-delay="{{ 200 * $key }}">
                    <div class="course-item course-progress">
                        <a href="{{ route('course.details', $course->slug) }}" class="course-item-thumb">
                            <img src="{{ getFileLink('402x248', $course->image) }}" alt="{{ __(@$course->category->title) }}">
                        </a>
                        <div class="course-item-body">
                            <h4 class="title">
                                <a href="{{ route('course.details', $course->slug) }}">{{ __(@$course->title) }}</a>
                            </h4>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if(count($notpuchaseCourse)>6)
        <div class="text-center mt-4">
         
         <a href="{{ url('courses?category_ids=7') }}" class="btn btn-primary">
            {{ __('View More') }}
             </a>
                                                         
        </div>
       @endif
       </div>
    @endif



                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Profile Dashboard Section ======-->
@endsection
