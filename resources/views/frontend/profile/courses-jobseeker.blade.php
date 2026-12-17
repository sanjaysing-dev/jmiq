@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))
@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/puchase-course-style.css')}}?v={{ setting('current_version') }}">
    <!--====== Start Profile Dashboard Section ======-->
    <section class="profile-dashboard-section p-t-50 p-b-80 p-b-md-50 p-t-sm-30 container py-4">
        <div class="container-fluid">
            <div class="row course-ui">
                <div class="col-md-12">
                    <div class="dashboard-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-sm-15">
                                    <h3>{{__('All Courses Info') }}</h3>
                                </div>
                            </div>
                        </div>
                    <div class="row">
    <!-- Left Side (col-8) -->
        
    <!-- Right Side (col-4) -->
                    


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
