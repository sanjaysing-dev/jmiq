@extends('frontend.layouts.master')
@section('title', __('Pre Recorded Lecture'))
@section('content')
 <section class="purchase-courses-section p-t-50 p-b-50 p-b-md-20 p-t-sm-30">
    <div class="container-fluid">
        <div class="row">
                @include('frontend.profile.sidebar')
                <div class="col-md-8">
                    <div class="purchase-courses-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-20">
                                    <h3>{{__('Lectures of Purchased Courses') }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="course-items-wrap">
                            @foreach ($courses as $course)
                                <div class="col-lg-6 col-sm-6">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $course->title }}</h5>
                                            <p class="card-text">{{ Str::limit($course->short_description, 100) }}</p>
                                            <p><strong>{{ $course->pre_recorded_lectures_count }}</strong> Lectures</p>

                                            @if ($course->pre_recorded_lectures_count > 0)
                                                <a href="{{ route('prerecord-lecture-cource',$course->id) }}" class="btn btn-primary">View Lectures</a>
                                            @else
                                                <button class="btn btn-secondary" disabled>No Lectures</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
        </div>
    </div>
</section>
@endsection
