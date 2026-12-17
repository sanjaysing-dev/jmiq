@extends('frontend.layouts.master')
@section('title', __('course'))
@section('content')
    <!--====== Start Course Area ======-->
    <section class="course-area p-t-50 p-b-80 p-t-sm-30 p-b-sm-50">
        <div class="container-fluid">
            <div class="row">
                @include('frontend.course.header')
            </div>
            <div class="row _course_list">
                <div class="col-lg-8">
                    <div class="course-items-wrap">
                        <div class="row course_section_wrap {{ $style == 'list' ? 'course-items-v3 list-view' : 'course-items-v3 grid-view course-list' }}">
                            @if(count($courses)>0)
                                @foreach($courses as $key => $course)
                                    @include('frontend.course.component',['col' => 'col-lg-6',
                                    'course' => $course,
                                   'wishlistCourseIds' => $wishlistCourseIds ?? []
                                    ])
                                @endforeach
                            @else
                                @include('frontend.not_found',$data=['title'=> 'courses'])
                            @endif
                        </div>

                        @if($courses->nextPageUrl())
                            <div class="course-pagination text-align-center text-align-lg-start m-t-sm-10">
                                <a data-page="{{ $courses->currentPage() }}" href="javascript:void(0)"
                                   class="template-btn load_more">{{__('more_course') }}
                                    <i class="fas fa-long-arrow-right d-none d-sm-inline-block"></i></a>
                                @include('components.frontend_loading_btn', ['class' => 'template-btn see-more'])
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4">
                    @include('frontend.course.sidebar')
                </div>
            </div>
        </div>
    </section>
    <!--====== End Course Area ======-->

    <!--====== Start Course Lesson Section ======-->
    @if($single_course_section)
        <section class="course-lesson-section color-bg-off-white p-t-80 p-b-80 p-b-sm-40 p-t-sm-40">
            <div class="container container-1278">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="common-heading m-b-35 m-b-sm-25 text-center">
                            <h3>{{__("single_course_with_lesson") }}</h3>
                            <p>{{ $single_course_section->contents['sub_title'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="row course-lesson-v2 course-lesson-slider-v2 slider-primary" data-aos="fade-up"
                     data-aos-delay="200" dir="{{ systemLanguage() ? systemLanguage()->text_direction : 'ltr' }}">
                    @if(count($single_course)>0)
                        @foreach($single_course as $key=> $course)
                            @include('frontend.course.single_course_component')
                        @endforeach
                    @else
                        @include('frontend.not_found',$data=['title'=> 'single course'])
                    @endif
                </div>
            </div>
        </section>
    @endif
    <!--====== End Course Lesson Section ======-->
@endsection
@push('js')
    <script>
    window.courseConfig = {
        styleType: "{{ $style }}",
        filterUrl: "{{ route('courses') }}",
        wishlistUrl: "{{ route('add.remove.wishlist') }}",
        csrf: "{{ csrf_token() }}"
    };
</script>
<script src="{{ static_asset('frontend/js/course_page.js') }}"></script>
@endpush
