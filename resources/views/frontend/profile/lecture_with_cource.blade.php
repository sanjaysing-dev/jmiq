@extends('frontend.layouts.master')
@section('title', __('Upcoming Lecture'))

@section('content')
<section class="purchase-courses-section py-5">
    <div class="container-fluid">
        <div class="row">
       
           <div class="col-md-10 mx-auto"> 
                <div class="purchase-courses-wrapper">
                    @if($purchased_course->count())
                        <div class="row g-4 course_section_wrap">
                            @foreach($purchased_course as $key => $course)
                                <div class="col-lg-6 col-sm-6" data-aos="fade-up" data-aos-delay="{{ 200 * $key }}">
                                    <div class="course-item course-progress">
                                        <a href="{{ route('selected-course',$course->id) }}" class="course-item-thumb">
                                            <img src="{{getFileLink('402x248', $course->image) }}" alt="{{__(@$course->category->title) }}">
                                        </a>
                                        <div class="course-item-body">
                                            <h4 class="title">
                                                <a href="{{ route('selected-course',$course->id) }}">{{__(@$course->title) }}</a>
                                            </h4>
                                        </div>                                        
                                    </div>
                                </div>

                            @endforeach

                        </div>
                    @else
                        <div class="alert alert-info mt-4">
                            {{ __('You have not purchased any course.') }}
                        </div>
                    @endif

                    <!-- Pagination -->
                    <div class="row">
                        <div class="col-12 d-flex justify-content-center">
                            {{ $purchased_course->links() }}
                        </div>
                    </div>
                    <!--  -->
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('js')
<script>
    let page = 2;

    $(document).on('click', '.load_more', function () {
        let button = $(this);
        let url = button.data('url');
        let wrapper = button.closest('.course-pagination');

        button.addClass('d-none');
        wrapper.find('.loading_button').removeClass('d-none');

        $.ajax({
            url: url,
            type: "GET",
            data: { page },
            success: function (data) {
                wrapper.find('.loading_button').addClass('d-none');

                if (data.success) {
                    if (data.next_page) button.removeClass('d-none');
                    $('.course_section_wrap').append(data.html);
                    $('.total_results').text(data.total_results);
                    $('.total_courses').text(data.total_courses);
                    page++;
                } else {
                    button.removeClass('d-none');
                    toastr.error(data.error);
                }
            }
        });
    });
</script>
@endpush
