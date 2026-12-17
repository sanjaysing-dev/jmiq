@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))
@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/achieve-course-style.css')}}?v={{ time() }}">
    <!--====== Start Profile Dashboard Section ======-->
    <section class="profile-dashboard-section p-t-50 p-b-80 p-b-md-50 p-t-sm-30">
        <div class="container py-4">
            <div class="row support-ui">
                <div class="col-md-12">
                    <div class="dashboard-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                    <h3>{{ __('Support') }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-8">
                                <form method="post" action="{{route('submit-query')}}" class="form" id="student_query_form">
                                    @csrf
                                    <div class="balance-box m-b-20">
                                        <div class="balance-box-content">
                                            <h5>{{ __('Raise a ticket') }}</h5>
                                        </div> 
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="title" class="form-label">Title (max 150 charater)</label>
                                                <input type="text" class="form-control query-title" 
                                                        name="title" id="title"
                                                        placeholder="Enter title" maxlength="150">
                                            </div>
                                        </div>

                                        <!-- Content -->
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="query" class="form-label">Query (max 500 charater)</label>
                                                <textarea name="query" id="query" class="form-control" placeholder="Enter your query" maxlength="500"></textarea>
                                            </div>
                                        </div>
                                        <div class="query-btn-row">
                                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-lg-4">
                                <div class="user-intro m-b-20">
                                    <div class="user-intro-header">
                                        <h6>Previous Queries</h6>
                                    </div>
                                    @if(!empty($studentQuery) && count($studentQuery) > 0)
                                    <div class="previous query">
                                         @foreach($studentQuery as $num => $query)
                                            <div class="query-list">
                                                <h5>Query {{$num + 1}}: {{$query['title']}}</h5>
                                            </div>
                                         @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Profile Dashboard Section ======-->
@endsection

@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    // Ensure only one submit handler
    $('#student_query_form').off('submit').on('submit', function (e) {
        e.preventDefault(); 

        let title = $('#title').val().trim();
        let query = $('#query').val().trim();

        if (title.length > 150) {
            Swal.fire("Validation Error", "Title cannot exceed 150 characters.", "error");
            return false;
        }

        if (query.length > 500) {
            Swal.fire("Validation Error", "Query cannot exceed 500 characters.", "error");
            return false;
        }

        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('submit-query') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                Swal.fire({
                    title: "Success!",
                    text: 'Query submitted successfully',
                    icon: "success"
                }).then(() => {
                    location.reload();
                });
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    let message = '';
                    $.each(errors, function (key, val) {
                        message += val + '<br>';
                    });
                    Swal.fire("Validation Error", message, "error");
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    Swal.fire("Error", xhr.responseJSON.message, "error");
                } else {
                    Swal.fire("Error", "An error occurred. Please try again.", "error");
                }
            }
        });

        return false; // Extra safety
    });
});
</script>
@endpush