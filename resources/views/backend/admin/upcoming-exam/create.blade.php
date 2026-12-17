@extends('backend.layouts.master')
@section('title', __('Add New Exam'))
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Add New Exam') }}</h3>

                 @php
                    $step_1_error = false;
                    $step_2_error = false;
                    $step_3_error = false;
                    $step_4_error = false;
                    $step_1_errors = ['title', 'tagline', 'test_date', 'country', 'exam_category_id', 'overview', 'how_to_prepare', 'important_dates', 'important_links','image'];
                     $step_4_errors = ['question', 'answer'];

                    foreach ($step_1_errors as $step1) {
                        if ($errors->has($step1)) {
                            $step_1_error = true;
                            break;
                        }
                    }

                    foreach ($step_4_errors as $step1) {
                        if ($errors->has($step1)) {
                            $step_4_error = true;
                            break;
                        }
                    }

                    if ($errors->has('image_media_id')) {
                        $step_2_error = true;
                    }


                @endphp

                <div class="default-tab-list bg-white redious-border p-20 p-sm-30">
                    <ul class="nav justify-content-center pb-40 mb-0" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $step_2_error || $step_3_error ? '' : 'active' }} {{ $step_1_error ? 'text-danger' : '' }}"
                                id="basicInformation" data-bs-toggle="pill" data-bs-target="#basicCourseInformation"
                                role="tab" aria-controls="basicCourseInformation" aria-selected="true">
                                <span
                                    class="default-tab-count {{ $step_1_error ? 'bg-danger text-white' : '' }}">{{ __('1') }}</span>{{ __('basic_information') }}</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $step_2_error ? 'active text-danger' : '' }} {{ $step_2_error ? 'text-danger' : '' }}"  id="mediaImages"
                                data-bs-toggle="pill" data-bs-target="#courseMediaImages" role="tab"
                                aria-controls="courseMediaImages" aria-selected="false">
                                <span
                                    class="default-tab-count {{ $step_2_error ? 'bg-danger text-white' : '' }}">{{ __('2') }}</span>{{ __('media_images') }}</a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="seo" data-bs-toggle="pill" data-bs-target="#courseSEO"
                                role="tab" aria-controls="courseSEO" aria-selected="false">
                                <span class="default-tab-count">{{ __('3') }}</span>{{ __('seo') }}</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="faq" data-bs-toggle="pill" data-bs-target="#faqlink"
                                role="tab" aria-controls="faqlink" aria-selected="false">
                                <span class="default-tab-count">{{ __('4') }}</span>{{ __('faq') }}</a>
                        </li>
                    </ul>
                    <!-- End Add New Course tab menu -->

                    <form action="{{ route('upcoming-exams.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="tab-content" id="mgCourse-tabContent">
                            <div class="tab-pane fade {{ $step_2_error || $step_3_error ? '' : 'show active' }}"
                                id="basicCourseInformation" role="tabpanel" aria-labelledby="basicInformation"
                                tabindex="0">
                                <div class="row gx-20">
                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            <label for="courseTitle" class="form-label">{{ __('title') }}</label>
                                            <input type="text" value="{{ old('title') }}"
                                                class="form-control rounded-2 ai_content_name" id="courseTitle"
                                                name="title" placeholder="{{ __('title') }}">
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('title') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Course Title -->



                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            <label for="courseDuration"
                                                class="form-label">{{ __('tagline') }}</label>
                                            <input type="text" class="form-control rounded-2" id="courseDuration"
                                                name="tagline" placeholder="{{ __('tagline') }}"
                                                value="{{ old('duration') }}">
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('tagline') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Course Duration -->


                                     <div class="col-lg-6">
                                        <div class="multi-select-v2 mb-4">
                                            <label for="tag" class="form-label">{{ __('Test Date') }}</label>
                                            <input type="date" class="form-control rounded-2" id="courseDuration"
                                                name="test_date" placeholder="{{ __('72_hours') }}"
                                                value="{{ old('test_date') }}">
                                                 <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('test_date') }}</p>
                                            </div>
                                        </div>
                                    </div>


                                     <div class="col-lg-6">
                                        <div class="mb-4">
                                            <div class="select-type-v2">
                                                <label for="select_subject"
                                                    class="form-label">{{ __('select_country') }}</label>
                                                <select id="select_subject" name="country"
                                                    placeholder="{{ __('select_country') }}"
                                                    data-route="{{ route('ajax.country-data') }}"
                                                    class="multiple-select-1 form-select-lg rounded-0 mb-3"
                                                    aria-label=".form-select-lg example">
                                                    @if ($country)
                                                        <option value="{{ $country->id }}" selected>
                                                            {{ $country->name }}</option>
                                                    @endif
                                                    
                                                </select>
                                                <div class="nk-block-des text-danger">
                                                    <p class="error">{{ $errors->first('country') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                     <div class="col-lg-6">
                                        <div class="mb-4">
                                            <div class="select-type-v2">
                                                <label for="select_category"
                                                    class="form-label">{{ __('Category') }}</label>
                                                <select id="select_category" name="exam_category_id"
                                                    data-route="{{ route('ajax.exam-category-data') }}"
                                                    placeholder="{{ __('select_category') }}"
                                                    class="multiple-select-1 form-select-lg rounded-0 mb-3"
                                                    aria-label=".form-select-lg example">

                                                       @if ($category)
                                                        <option value="{{ $category->id }}" selected>
                                                            {{ $category->name }}</option>
                                                    @endif

                                                </select>
                                                <div class="nk-block-des text-danger">
                                                    <p class="error">{{ $errors->first('exam_category_id') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                    <!-- End Course Tag -->

                                    <div class="col-lg-12">
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between">
                                                <label for="shortDescription"
                                                    class="form-label">{{ __('Overview') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_short_description',
                                                    'length' => '200',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'short description for course',
                                                ])
                                            </div>
                                            <textarea class="form-control ai_description" name="overview"
                                                placeholder="{{ __('enter_short_description') }}">{{ old('overview') }}</textarea>
                                        </div>
                                          <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('overview') }}</p>
                                            </div>
                                    </div>
                                    <!-- End Short Description -->


                                    <div class="editor-wrapper">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label mb-1">{{ __('How To Prepare') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_description',
                                                    'length' => '259',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'long description  for course',
                                                    'long_description' => 1,
                                                ])
                                            </div>
                                            <textarea class="ai_description"
                                                      name="how_to_prepare">{{ old('how_to_prepare') }}</textarea>
                                                       <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('how_to_prepare') }}</p>
                                            </div>
                                        </div>



                                    <div class="col-lg-12">
                                        <div class="editor-wrapper">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label mb-1">{{ __('Important Dates') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_description',
                                                    'length' => '259',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'long description  for course',
                                                    'long_description' => 1,
                                                ])
                                            </div>
                                            <textarea id="product-update-editor" class="ai_description" name="important_dates">{!! old('important_dates') !!}</textarea>
                                              <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('important_dates') }}</p>
                                            </div>
                                        </div>


                                        <div class="editor-wrapper">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label mb-1">{{ __('Important Links') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_description',
                                                    'length' => '259',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'long description  for course',
                                                    'long_description' => 1,
                                                ])
                                            </div>
                                            <textarea class="ai_description"
                                                      name="important_links">{!! old('important_links') !!}</textarea>
                                                        <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('important_links') }}</p>
                                            </div>
                                        </div>


                                        <div class="row mt-3">

                                        <div class="col-6 d-flex align-items-center">


                                            </div>
                                             </div>
                                    </div>
                                    <!-- End Description -->

                                    <div class="col-lg-12">
                                        <div class="d-flex justify-content-end align-items-center mt-30">
                                            <a href="#" type="button" class="btn sg-btn-primary btn_action"
                                                data-bs-toggle="tab"
                                                data-bs-target="#mediaImages">{{ __('next') }}</a>
                                        </div>
                                    </div>
                                    <!-- End Next Page BTN -->
                                </div>
                            </div>
                            <!-- End Basic Course Information -->

                            <div class="tab-pane fade {{ $step_2_error ? 'show active' : '' }}" id="courseMediaImages"
                                role="tabpanel" aria-labelledby="mediaImages" tabindex="0">
                                <div class="row">

                                    <!-- End Upload Video -->


                                    @include('backend.common.media-input', [
                                        'title' => 'Slider Image',
                                        'name' => 'image_media_id',
                                        'col' => 'col-12',
                                        'size' => '(402x248)',
                                        'image' => old('image_media_id'),
                                        'label' => __('Image'),
                                    ])

                                    <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('image_media_id') }}</p>
                                            </div>

                                    <div class="col-lg-12">
                                        <div class="d-flex justify-content-between align-items-center mt-30">
                                            <a href="#" type="button"
                                                class="btn sg-btn-outline-primary btn_action" data-bs-toggle="tab"
                                                data-bs-target="#basicInformation">{{ __('back') }}</a>

                                           <a href="#" type="button" class="btn sg-btn-primary btn_action"
                                                data-bs-toggle="tab" data-bs-target="#seo">{{ __('next') }}</a>
                                        </div>
                                    </div>
                                    <!-- End Next Page BTN -->
                                </div>
                            </div>
                            <!-- End Course Media Images -->




                            <div class="tab-pane fade" id="courseSEO" role="tabpanel" aria-labelledby="faq"
                                tabindex="0">
                                <div class="row gx-20">
                                      @include('components.meta-fields', [
                                        'meta_title_class' => 'col-lg-6',
                                        'meta_description_class' => 'col-lg-12',
                                        'meta_keywords_class' => 'col-lg-6',
                                        'meta_image_class' => 'col-lg-12',
                                        'meta_title' => old('meta_title'),
                                        'meta_keywords' => old('meta_keywords'),
                                        'meta_description' => old('meta_description'),
                                        'meta_image' => old('meta_image'),
                                        'edit' => true,
                                    ])
                                    <div class="col-lg-12">
                                        <div class="d-flex justify-content-between align-items-center mt-30">
                                            <a href="#" class="btn sg-btn-outline-primary btn_action"
                                                data-bs-toggle="tab" data-bs-target="#mediaImages">{{ __('back') }}</a>

                                           <a href="#" type="button" class="btn sg-btn-primary btn_action"
                                                data-bs-toggle="tab" data-bs-target="#faq">{{ __('next') }}</a>
                                        </div>
                                    </div>
                                    <!-- End Next Page BTN -->
                                </div>
                            </div>

                             <div class="tab-pane fade" id="faqlink" role="tabpanel" aria-labelledby="faqlink"
                                tabindex="0">
                                 <div class="row">
                                    <div class="col-lg-12">
                                     <!-- Hidden FAQ Template (do NOT include Summernote initialization here) -->
<div id="faq-template" class="d-none">

    <div class="faq-item row gx-20 mb-3">
        <div class="col-12">
            <label class="form-label">Question</label>
            <input type="text" class="form-control" name="question[]" placeholder="Enter question">


        </div>
        <div class="col-12">
            <label class="form-label">Answer</label>
            <textarea class="form-control faq-answer" name="answer[]"></textarea>


        </div>
        <div class="col-12 text-end">
            <button type="button" class="btn btn-danger remove-faq">Remove</button>
            <hr>
        </div>
    </div>

</div>
<div class="faq-group"></div>

<!-- Add Button -->
<button type="button" class="btn btn-primary mt-2" id="addFaqBtn">Add FAQ</button>




                                    <div class="accordion accordion-v2" id="faqsContent">

                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="d-flex justify-content-between align-items-center mt-30">
                                            <a href="#" type="button"
                                               class="btn sg-btn-outline-primary btn_action" data-bs-toggle="tab"
                                               data-bs-target="#seo">{{ __('back') }}</a>


                                            <div class="d-flex align-items-center gap-3">
                                                <button type="submit"
                                                        class="btn sg-btn-primary mr-1">{{ __('save') }}</button>


                                            </div>


                                            @include('backend.common.loading-btn', [
                                                'class' => 'btn sg-btn-primary',
                                            ])
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- End Course SEO -->
                        </div>
                    </form>
                </div>
                <!-- End Default Tab List -->

            </div>
        </div>
    </div>

    @include('backend.common.gallery-modal')
@endsection
@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ static_asset('admin/css/daterangepicker.css') }}">
@endpush
@push('js_asset')
    <!--====== media.js ======-->
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/moment.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/daterangepicker.js') }}"></script>
@endpush
@push('js')
    <script src="{{ static_asset('admin/js/media.js') }}"></script>
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#dateRangePicker').daterangepicker({
                autoUpdateInput: false
            });

            searchCategory($('#select_category'));
            searchSubjects($('#select_subject'));
            searchOrganization($('#ins_by_org'));
            $(document).on('click', "#mgCourse-tabContent a.btn_action", function() {
                const triggerTab = $(this).data('bs-target');
                const tabInstance = new bootstrap.Tab(triggerTab)
                tabInstance.show()
            });
            $(document).on('change', "#video_source", function() {
                let video_source = $(this).val();

                if (!video_source) {
                    $('.video_link').addClass('d-none');
                    $('.upload_div').addClass('d-none');
                } else if (video_source == 'upload') {
                    $('.video_link').addClass('d-none');
                    $('.upload_div').removeClass('d-none');
                } else {
                    $('.video_link').removeClass('d-none');
                    $('.upload_div').addClass('d-none');
                }
            });
            $(document).on('change', "#is_free", function() {
                let is_free = $(this).is(':checked');

                if (is_free) {
                    $('.not_free_div').addClass('d-none');
                    $('.discountable_div').addClass('d-none');
                    $('.renewable_div').addClass('d-none');
                    $("#discountable_course").prop('checked', false);
                } else {
                    $('.not_free_div').removeClass('d-none');
                }
            });
            $(document).on('change', "#discountable_course", function() {
                let is_discountable = $(this).is(':checked');
                if (is_discountable) {
                    $('.discountable_div').removeClass('d-none');
                } else {
                    $('.discountable_div').addClass('d-none');
                }
            });
        });
    </script>
     <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
    <script>
        $('.ai_description').summernote({
            height: 210
        });
    </script>
<script>
    $(document).ready(function () {
        // Reusable Summernote init
        function initSummernote(context) {
            $(context).find('.faq-answer').summernote({
                height: 100,
                placeholder: 'Enter answer here...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['codeview']]
                ]
            });
        }

        // Add FAQ
        $('#addFaqBtn').click(function () {
            const faqTemplate = $('#faq-template').html();
            const newFaq = $(faqTemplate);
            $('.faq-group').append(newFaq);
            initSummernote(newFaq); // Init Summernote on the cloned element
        });

        // Remove FAQ
        $(document).on('click', '.remove-faq', function () {
            const $faqItem = $(this).closest('.faq-item');
            // Destroy Summernote before removing
            $faqItem.find('.faq-answer').summernote('destroy');
            $faqItem.remove();
        });
    });
</script>


@endpush
