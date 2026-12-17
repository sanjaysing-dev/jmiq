@extends('frontend.layouts.master')
@section('title', __('about'))
@section('content')
<style>
    .small.text-muted {
    display: none;
}
</style>
    <!--====== Start Wishlist Courses Section ======-->
    <section class="wishlist-courses-section p-t-50 p-t-sm-30 p-b-50 p-b-md-20 {{ auth()->user()->education == 'jobseeker' ? 'container py-4' : '' }}">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-md-10 mx-auto">
                    <div class="wishlist-courses-wrapper">
                        @include('frontend.profile.components.wishlist_header')
                        <div class="course-items-wrap">
                            <div class="row course-items-v3">
                                @if(count($course_wishlist) > 0)
                                    @foreach($course_wishlist as $course)
                                        @include('frontend.profile.components.wishlist')
                                    @endforeach
                                @else
                                    @include('frontend.not_found',['title'=> 'course'])
                                @endif
                            </div>
                           
                            <div class="mt-4 text-center">
          {{ $course_wishlist->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Wishlist Courses Section ======-->
@endsection
@push('js')
    <script>
        // $(document).ready(function () {
        //     $(document).on('click', '.wishlist-sdfsfdicon', function () {
        //         var $this = $(this);
        //         var course_id = $this.data('course-id');
        //         var wishlist_id = $this.data('wishlist-id');
        //         var url = '{{ route('add.remove.wishlist') }}';
        //         var data = {
        //             'course_id': course_id,
        //             'wishlist_id': wishlist_id,
        //         };
        //         $.ajax({
        //             url: url,
        //             type: 'POST',
        //             data: data,
        //             success: function (response) {
        //               window.location.reload();
        //                 if (response.status == 1) {
        //             toastr.success(response.success); // Added to wishlist
        //            }
        //              else if (response.status == 0) {
        //               toastr.info(response.success); // Removed from wishlist
        //               toastr.success(response.message);
        //               setTimeout(() => window.location.reload(), 1000);
        //                 } else {
        //                     toastr.error(response.message);

        //                 }
        //             }
        //         });
        //     });
            // $(document).on('click', '.load_more', function () {
            //     var that = $('.load_more');
            //     var btn_selector = $('.course-pagination');
            //     btn_selector.find('.loading_button').removeClass('d-none');
            //     that.addClass('d-none');
            //     let url = that.data('url');
            //     let page = parseInt(that.data('page')) + 1;
            //     $.ajax({
            //         url: url,
            //         type: "GET",
            //         data: {
            //             page: page,
            //         },
            //         success: function (data) {
            //             let selector = $('.course-items-v3');
            //             selector.append(data.courses);
            //             $('.header').html(data.header);
            //             that.data('page', page);
            //             initAOS();
            //             if (data.next_page) {
            //                 btn_selector.find('.loading_button').addClass('d-none');
            //                 that.removeClass('d-none');
            //             } else {
            //                 btn_selector.find('.loading_button').addClass('d-none');
            //                 that.addClass('d-none');
            //             }
            //         }
            //     });
            // });
        // });
    </script>
@endpush
