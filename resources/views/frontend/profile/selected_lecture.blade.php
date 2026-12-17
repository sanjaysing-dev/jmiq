@extends('frontend.layouts.master')
@section('title', __('my_purchase_course'))

@section('content')
<section class="purchase-courses-section py-5">
    <div class="container-fluid">
        <div class="row">
            @if(auth()->user()->education !== 'jobseeker')
            @include('frontend.profile.sidebar')
            @endif

           <div class="{{ auth()->user()->education == 'jobseeker' ? 'col-md-10 mx-auto' : 'col-md-8' }}">
                <div class="purchase-courses-wrapper">
                    @if(count($lectures) > 0)
                        <div class="row g-4 course_section_wrap">
                            @foreach($lectures as $key => $lecture)
                                <div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-up" data-aos-delay="{{ 100 * $key }}">
                                    <div class="card h-100 shadow-sm border-0 rounded-3">
                                    <form action="{{ route('lecture.subscribe', $lecture->id) }}" method="GET" class="mt-auto1 d-flex flex-column">
                                                @csrf
                                                
                                        <a href="{{ route('course.details', $lecture->course->slug) }}" class="card-img-top overflow-hidden">
                                            <img src="{{ getFileLink('402x248', $lecture->course->image) }}" class="img-fluid w-100" alt="{{ __($lecture->course->title) }}">
                                        </a>
                                        <div class="card-body">
                                            <h5 class="card-title text-primary">
                                                <a href="{{ route('course.details', $lecture->course->slug) }}" class="text-decoration-none">
                                                    {{ __($lecture->course->title) }}
                                                </a>
                                            </h5>
                                            <ul class="list-unstyled small text-muted mb-0">
                                                <li><strong>Lectures:</strong> {{ __($lecture->title) }}</li>
                                                <li><strong>Scheduled At:</strong> {{ $lecture->scheduled_at }}</li>
                                                <li><strong>Method:</strong> {{ __($lecture->meeting_method) }}</li>
                                                <li><strong>Link:</strong> <a href="{{ $lecture->meeting_link }}" target="_blank">{{ $lecture->meeting_link }}</a></li>
                                                <li><strong>Meeting ID:</strong> {{ $lecture->meeting_id }}</li>
                                                <li><strong>Password:</strong> {{ $lecture->meeting_password }}</li>
                                                <li><strong>Description:</strong> {{ __($lecture->description) }}</li>
                                            </ul>
                                            <div class="lecture-price">
                                                <h6>
                                                    Price: 
                                                    @if($currency == 'INR')
                                                        ₹{{ $lecture->price_inr }}
                                                    @else
                                                        ${{ $lecture->price_usd }}
                                                    @endif
                                                </h6>
                                            </div>
                                            <div class="prefered-date-sec">
                                                <div class="col-lg-6 mb-4">                                                    
                                                    @if(in_array($lecture->id, $purchasedLectureIds))
                                                        <h6 class="text-primary d-block mt-2">Already Purchased</h6>
                                                    @else
                                                    <h6>Select a Preferred Slot</h6>
                                                        <input type="datetime-local" name="preferred_date" id="preferred_date" class="form-control rounded-2" value="{{ old('preferred_date') }}" required>
                                                        <span class="text-danger preferred_date_errorstyle"></span>
                                                        <button type="submit" class="btn btn-primary w-100 mt-2">Buy Now</button>
                                                    @endif
                                                </div>
                                            </div>
                                          

                                        </div>

                                    </form>
                                    </div>
                                </div>
                            @endforeach

                          <div class="pagination-wrapper">
                            {{ $lectures->appends(request()->query())->links('pagination::bootstrap-5') }}

                            </div>

                        </div>
                    @else
                        <div class="alert alert-info mt-4">
                            {{ __('No lectures found for your purchased courses.') }}
                        </div>
                    @endif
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
<!-- prefreed date -->
<script>
    window.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('preferred_date');

        const now = new Date();

        // Calculate min date (3 days from now)
        const minDate = new Date(now);
        minDate.setDate(minDate.getDate() + 3);

        // Calculate max date (3 months from now)
        const maxDate = new Date(now);
        maxDate.setMonth(maxDate.getMonth() + 3);

        // Helper to format date as YYYY-MM-DDTHH:MM
        function formatDateTime(date) {
            const pad = (n) => n.toString().padStart(2, '0');
            const year = date.getFullYear();
            const month = pad(date.getMonth() + 1);
            const day = pad(date.getDate());
            const hours = pad(date.getHours());
            const minutes = pad(date.getMinutes());
            return `${year}-${month}-${day}T${hours}:${minutes}`;
        }

        input.min = formatDateTime(minDate);
        input.max = formatDateTime(maxDate);
    });
</script>
@endpush
