@extends('backend.layouts.master')
@section('title', __('Edit Exam'))
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Exam') }}</h3>

                 @php
                    $step_1_error = false;
                    $step_2_error = false;
                    $step_3_error = false;
                    $step_4_error = false;
                    $step_1_errors = ['title', 'tagline', 'test_date', 'country', 'exam_category_id', 'overview', 'how_to_prepare', 'important_dates', 'important_links','image'];
                    

                    foreach ($step_1_errors as $step1) {
                        if ($errors->has($step1)) {
                            $step_1_error = true;
                            break;
                        }
                    }


                    if ($errors->has('image')) {
                        $step_2_error = true;
                    }


                @endphp

                <div class="default-tab-list bg-white redious-border p-20 p-sm-30">
                    <ul class="nav justify-content-center pb-40 mb-0" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link tab_change {{ $request_tab == 'basic' ? 'active ' : '' }}{{ $step_1_error ? 'text-danger' : '' }}"
                               data-tab="basic" id="basicInformation" data-bs-toggle="pill"
                               data-bs-target="#basicCourseInformation" role="tab"
                               aria-controls="basicCourseInformation" aria-selected="true">
                                <span
                                    class="default-tab-count {{ $step_1_error ? 'bg-danger text-white' : '' }}">1</span>{{ __('basic_information') }}
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link tab_change {{ $request_tab == 'mediaImages' ? 'active' : '' }}"
                               data-tab="mediaImages" id="mediaImages" data-bs-toggle="pill"
                               data-bs-target="#courseMediaImages" role="tab" aria-controls="courseMediaImages"
                               aria-selected="false">
                                <span
                                    class="default-tab-count {{ $step_2_error  ? 'bg-danger text-white' : '' }}">2</span>{{ __('media_images') }}
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link tab_change {{ $request_tab == 'seo' ? 'active' : '' }} {{ $step_1_error || $step_2_error || $step_3_error }}"
                               data-tab="seo" id="seo" data-bs-toggle="pill" data-bs-target="#courseSEO"
                               role="tab" aria-controls="courseSEO" aria-selected="false">
                                <span class="default-tab-count">3</span>{{ __('seo') }}</a>
                        </li>

                         <li class="nav-item " role="presentation">
                            <a class="nav-link tab_change {{ $step_1_error || $step_2_error || $step_3_error }} {{ $request_tab == 'faq' ? 'active' : '' }}"
                               data-tab="faq" id="faq" data-bs-toggle="pill" data-bs-target="#faqlink"
                               role="tab" aria-controls="faqlink" aria-selected="false">
                                <span class="default-tab-count coursefaqIndex">
                                        {{ 4 }}
                                </span>
                                {{-- <span class="default-tab-count num_live">8</span> --}}
                                {{ __('faq') }}
                            </a>
                        </li>
                       
                    </ul>
                    <!-- End Add New Course tab menu -->

                     <form action="{{ route('upcoming-exams.update',$examdata->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                         @method('PUT')
                        <div class="tab-content" id="mgCourse-tabContent">
                             <div
                                class="tab-pane fade {{ $request_tab == 'basic' ? 'show active' : '' }} {{ $step_1_error ? 'show active' : '' }}"
                                id="basicCourseInformation" role="tabpanel" aria-labelledby="basicInformation"
                                tabindex="0">
                                <div class="row gx-20">
                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            <label for="courseTitle" class="form-label">{{ __('title') }}</label>
                                            <input type="text" value="{{ old('title',$examdata->title) }}"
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
                                               value="{{ $examdata->tagline }}">
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('tagline') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Course Duration -->
                                   
                                    
                                     <div class="col-lg-6">
                                        <div class="multi-select-v2 mb-4">
                                            <label for="tag" class="form-label">{{ __('test_date') }}</label>
                                            <input type="date" class="form-control rounded-2" id="courseDuration"
                                                name="test_date" placeholder="{{ __('72_hours') }}"
                                                value="{{ $examdata->test_date }}">
                                        </div>
                                    </div>


                                     <div class="col-lg-6">
                                        <div class="mb-4">
                                            <div class="select-type-v2">
                                                <label for="select_subject"
                                                    class="form-label">{{ __('select_country') }}</label>
                                                <select id="select_subject" name="country"
                                                    placeholder="{{ __('select_subject') }}"
                                                    data-route="{{ route('ajax.country-data') }}"
                                                    class="multiple-select-1 form-select-lg rounded-0 mb-3"
                                                    aria-label=".form-select-lg example">
                                                    @if ($country)
                                                        <option value="{{ $examdata->country }}" selected>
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
                                                        <option value="{{ $examdata->exam_category_id }}" selected>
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
                                                    class="form-label">{{ __('short_description') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_short_description',
                                                    'length' => '200',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'short description for course',
                                                ])
                                            </div>
                                            <textarea class="form-control ai_description" name="overview" 
                                                placeholder="{{ __('enter_short_description') }}">{{ old('short_description',$examdata->overview) }}</textarea>
                                        </div>
                                    </div>
                                    <!-- End Short Description -->
                                    
                                     
                                    <div class="editor-wrapper">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label mb-1">{{ __('Content') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_description',
                                                    'length' => '259',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'long description  for course',
                                                    'long_description' => 1,
                                                ])
                                            </div>
                                            <textarea class="ai_description"
                                                      name="how_to_prepare">{{ old('how_to_prepare',$examdata->how_to_prepare) }}</textarea>
                                        </div>
                                    
                                 
                                    
                                    <div class="col-lg-12">
                                        <div class="editor-wrapper">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label mb-1">{{ __('description') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_description',
                                                    'length' => '259',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'long description  for course',
                                                    'long_description' => 1,
                                                ])
                                            </div>
                                            <textarea id="product-update-editor" class="ai_description" name="important_dates">{!! old('important_dates',$examdata->important_dates) !!}</textarea>
                                        </div>
                                        
                                          
                                        <div class="editor-wrapper">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label mb-1">{{ __('Content 2') }}</label>
                                                @include('backend.common.ai_btn', [
                                                    'name' => 'ai_description',
                                                    'length' => '259',
                                                    'topic' => 'ai_content_name',
                                                    'use_case' => 'long description  for course',
                                                    'long_description' => 1,
                                                ])
                                            </div>
                                            <textarea class="ai_description"
                                                      name="important_links">{!! old('important_links',$examdata->important_links) !!}</textarea>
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

                            <div
                                class="tab-pane fade {{ $request_tab == 'mediaImages' ? 'show active' : '' }} {{ $step_1_error || $step_2_error }}"
                                id="courseMediaImages" role="tabpanel" aria-labelledby="mediaImages" tabindex="0">
                                <div class="row">

                                    @include('backend.common.media-input', [
                                        'title' => 'Slider Image',
                                        'name' => 'image_media_id',
                                        'col' => 'col-12',
                                        'size' => '(402x248)',
                                        'image' => old('image_media_id', $examdata->image_media_id),
                                        'label' => __('thumbnail'),
                                        'edit' => $examdata,
                                        'image_object' => $examdata->image,
                                        'media_id' => $examdata->image_media_id,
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

                                <div
                                class="tab-pane fade tab-pane fade {{ $request_tab == 'seo' ? 'show active' : '' }} {{ $step_1_error || $step_2_error || $step_3_error }}"
                                id="courseSEO" role="tabpanel" aria-labelledby="seo" tabindex="0">
                                <div class="row gx-20">
                                      @include('components.meta-fields', [
                                        'meta_title_class' => 'col-lg-6 col-md-6',
                                        'meta_description_class' => 'col-lg-12',
                                        'meta_keywords_class' => 'col-lg-6',
                                        'meta_image_class' => 'col-lg-12',
                                        'meta_title' => old('meta_title', $examdata->meta_title),
                                        'meta_keywords' => old('meta_keywords', $examdata->meta_keywords),
                                        'meta_description' => old('meta_description', $examdata->meta_description),
                                        'meta_image' => $examdata->meta_image,
                                        'edit' => $examdata,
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

                           
                             <div
                                class="tab-pane fade {{ $request_tab == 'faq' ? 'show active' : '' }} {{ $step_1_error || $step_2_error || $step_3_error }}"
                                id="faqlink" role="tabpanel" aria-labelledby="faq" tabindex="0">
                                 <div class="row">
                                    <div class="col-lg-12">
                                     <!-- Hidden FAQ Template (do NOT include Summernote initialization here) -->
                                    <div class="row">
                                    <div class="col-lg-12">
                                        <div class="oftions-content-right mb-20">
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#add_faq"
                                               class="button-default">{{ __('add_faq') }} <i
                                                    class="las la-plus"></i></a>
                                        </div>
                                        <div class="accordion accordion-v2" id="faqsContent">
                                            @if($faqs)
                                            @foreach ($faqs as $key => $faq)
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header" id="faq{{ $key }}">
                                                        <button class="accordion-button" type="button"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#faq{{ $key }}Collapse"
                                                                aria-expanded="true"
                                                                aria-controls="faq{{ $key }}Collapse">
                                                            {{ $faq->question }}
                                                            <ul class="d-flex align-items-center gap-20">
                                                                <li data-bs-toggle="modal"
                                                                    data-bs-target="#faqsEditModal">
                                                                    <a class="icon edit_modal" href="javascript:void(0)"
                                                                       data-fetch_url="{{ route('exam-faqs.edit', $faq->id) }}"
                                                                       data-route="{{ route('exam-faqs.update', $faq->id) }}"
                                                                       data-modal="edit_faq"
                                                                       data-bs-custom-class="custom-tooltip"
                                                                       data-bs-toggle="tooltip" data-bs-placement="top"
                                                                       data-bs-title="{{ __('edit') }}"><i
                                                                            class="lar la-edit"></i></a>
                                                                </li>

                                                                <li><a href="javascript:void(0)"
                                                                       onclick="delete_row('{{ route('exam-faqs.destroy', $faq->id) }}',null,true)"
                                                                       data-toggle="tooltip"
                                                                       data-original-title="{{ __('delete') }}"
                                                                       class="icon" data-bs-toggle="tooltip"
                                                                       data-bs-placement="top"
                                                                       data-bs-title="{{ __('delete') }}"><i
                                                                            class="las la-times"></i></a></li>
                                                            </ul>
                                                        </button>
                                                    </h2>
                                                    <div id="faq{{ $key }}Collapse"
                                                         class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                                         aria-labelledby="faq{{ $key }}"
                                                         data-bs-parent="#faqsContent">
                                                        <div class="accordion-body">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="faqAns">
                                                                        <p>{!! $faq->answer !!}</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            @endif
                                        </div>
                                    </div>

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

   <div class="modal fade" id="addMedia" tabindex="-1" aria-labelledby="addMediaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <!-- <h6 class="sub-title">Upload New File</h6> -->


            <div class="col-lg-12">
                <div class="default-tab-list default-tab-list-v2 media-modal-tab">
                    <ul class="nav pb-12 mb-20" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active ps-0" id="mediaFiles" data-bs-toggle="pill"
                                data-bs-target="#mediaLibraryFiles" role="tab" aria-controls="mediaLibraryFiles"
                                aria-selected="true">{{ __('media_files') }}</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="uploadMedia" data-bs-toggle="pill"
                                data-bs-target="#uploadMediaLibrary" role="tab" aria-controls="uploadMediaLibrary"
                                aria-selected="false">{{ __('upload_media') }}</a>
                        </li>
                      
                        <li class="ms-auto">
                            <div class="oftions-content-search">
                                <input type="search" name="search" id="search" placeholder="Search">
                                <button type="button"><img src="{{ static_asset('admin/img/icons/search.svg') }}"
                                        alt="{{ __('search') }}"></button>
                            </div>
                        </li>
                    </ul>
                      <button type="button" class="btn-close modal-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    <!-- End Media Library Tab -->

                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="mediaLibraryFiles" role="tabpanel"
                            aria-labelledby="mediaFiles" tabindex="0">
                            <div class="media-flies-wrapper simplebar" id="simplebar">
                                <div class="row gx-20 gy-20" id="media_files">

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="d-sm-flex justify-content-center mt-30">
                                        <button type="button"
                                            class="btn sg-btn-outline-primary load-button d-none">{{ __('load_more') }}</button>
                                        <button class="btn loading-button d-none"><img
                                                src="{{ static_asset('images/default/loading.gif') }}" alt="loading.gif"
                                                width="30"></button>
                                    </div>
                                    <div class="d-sm-flex justify-content-between align-items-center mt-30">
                                        <span><span class="file_counter">0</span> {{ __('files_selected') }}</span>
                                        <button type="button"
                                            class="btn sg-btn-primary add-selected">{{ __('add') }}</button>
                                    </div>
                                </div>
                            </div>
                            <!-- End Media File BTN -->
                        </div>
                        <!-- END Media Files Tab====== -->

                        <div class="tab-pane fade" id="uploadMediaLibrary" role="tabpanel" aria-labelledby="uploadMedia"
                            tabindex="0">
                            <form
                                action="{{ auth()->user()->role_id == 2 ? route('instructor.media-library.store') : route('media-library.store') }}"
                                method="post" enctype="multipart/form-data">@csrf
                                <div class="row gx-20">
                                    <div class="col-12">
                                        <div class="media-uploader dropzone dropzone-multiple p-0 text-center">
                                            <div class="media-message">
                                                <h6 class="d-block">{{ __('drop_file_to_upload') }}</h6>
                                                <span class="d-block">{{ __('or') }}</span>
                                                <button type="button"
                                                    class="btn sg-btn-outline-primary">{{ __('select_file') }}</button>
                                                <span class="d-block">{{ __('maximum_upload_file_size') }} : 10
                                                    {{ __('mb') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- END Upload Media Tab====== -->
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- END Modal For Add Media======================== -->

@if (auth()->user()->role_id == 2)
    <input type="hidden" class="media_index_route" value="{{ route('instructor.media-library.index') }}">
    <input type="hidden" class="media_store_route" value="{{ route('instructor.media-library.store') }}">

@elseif(auth()->user()->role_id == 5)
    <input type="hidden" class="media_index_route" value="{{ route('organization.media-library.index') }}">
    <input type="hidden" class="media_store_route" value="{{ route('organization.media-library.store') }}">

@else
    <input type="hidden" class="media_index_route" value="{{ route('media-library.index') }}">
    <input type="hidden" class="media_store_route" value="{{ route('media-library.store') }}">

@endif
     @include('backend.admin.upcoming-exam.modals')
     @include('backend.common.delete-script')
     @include('backend.common.gallery-modal')
@endsection
@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ static_asset('admin/css/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ static_asset('admin/css/bootstrap-datepicker.min.css') }}">
@endpush
@push('js_asset')
    <!--====== media.js ======-->
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/moment.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/daterangepicker.js') }}"></script>
    <script src="{{ static_asset('admin/js/sortable.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/bootstrap-datepicker.min.js') }}"></script>
    < <script src="{{ static_asset('admin/js/axios.min.js') }}"></script> 
@endpush
@push('js')
   
     <script src="{{ static_asset('admin/js/media.js') }}"></script>

    <script>
        let section_id = '';
        var numbeonelive = 7;
        var numbeone = 6;
        var numbertwoLive = 8;
        var numbertwo = 7;
        var numberthreeLive = 9;
        var numberThree = 8;
        $(document).ready(function () {
            searchCategory($('#select_category'));
            searchOrganization($('#ins_by_org'));
            searchSubjects($('#select_subject'));
            $(document).on('click', "#mgCourse-tabContent a.btn_action", function () {
                const triggerTab = $(this).data('bs-target');
                const tabInstance = new bootstrap.Tab(triggerTab)
                tabInstance.show()
            });


            $(document).on('click', '.tab_change', function () {
                var tab = $(this).attr('data-tab');
                changeUrl('tab', tab);
            });
            
           
        });

        function changeUrl(type, val) {
            var url = new URL(window.location.href);
            var params = new URLSearchParams(url.search);

            params.set(type, val);

            var newUrl = url.origin + url.pathname + '?' + params.toString();
            window.history.pushState({
                path: newUrl
            }, '', newUrl);
        }
    </script>
    
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
    <script>
        $('.ai_description').summernote({
            height: 210
        });
       
    </script>
@endpush