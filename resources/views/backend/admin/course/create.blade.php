@extends('backend.layouts.master')
@section('title', __('add_new_course'))
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('add_new_course') }}</h3>
            @php
            $step_1_error = false;
            $step_2_error = false;
            $step_3_error = false;
            $step_1_errors = ['title', 'category_id', 'subject_id', 'organization_id', 'language_id', 'level_id',
            'instructor_ids', 'duration','level','flexible-schedule_content','build_toward_content'];
            $step_2_errors = ['video', 'video_file', 'image_icon','addskill'];
            $step_3_errors = ['price','coursePriceusd', 'discount_type', 'discount', 'discount_period', 'renew_after'];

            foreach ($step_1_errors as $step1) {
            if ($errors->has($step1)) {
            $step_1_error = true;
            break;
            }
            }

            foreach ($step_2_errors as $step2) {
            if ($errors->has($step2)) {
            $step_2_error = true;
            break;
            }
            }


            foreach ($step_3_errors as $step3) {
            if ($errors->has($step3)) {
            $step_3_error = true;
            break;
            }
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
                        <a class="nav-link {{ $step_2_error ? 'active text-danger' : '' }}" id="mediaImages"
                            data-bs-toggle="pill" data-bs-target="#courseMediaImages" role="tab"
                            aria-controls="courseMediaImages" aria-selected="false">
                            <span
                                class="default-tab-count {{ $step_2_error ? 'bg-danger text-white' : '' }}">{{ __('2') }}</span>{{ __('media_images') }}</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link {{ $step_3_error && !$step_2_error ? 'active text-danger' : '' }}"
                            id="pricing" data-bs-toggle="pill" data-bs-target="#coursePricing" role="tab"
                            aria-controls="coursePricing" aria-selected="false">
                            <span
                                class="default-tab-count {{ $step_3_error && !$step_2_error ? 'bg-danger text-white' : '' }}">{{ __('3') }}</span>{{ __('pricing') }}</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="seo" data-bs-toggle="pill" data-bs-target="#courseSEO" role="tab"
                            aria-controls="courseSEO" aria-selected="false">
                            <span class="default-tab-count">{{ __('4') }}</span>{{ __('seo') }}</a>
                    </li>
                </ul>
                <!-- End Add New Course tab menu -->

                <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">@csrf
                    <div class="tab-content" id="mgCourse-tabContent">
                        <div class="tab-pane fade {{ $step_2_error || $step_3_error ? '' : 'show active' }}"
                            id="basicCourseInformation" role="tabpanel" aria-labelledby="basicInformation" tabindex="0">
                            <div class="row gx-20">
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label for="courseTitle" class="form-label">{{ __('course_title') }}</label>
                                        <input type="text" value="{{ old('title') }}"
                                            class="form-control rounded-2 ai_content_name" id="courseTitle" name="title"
                                            placeholder="{{ __('enter_course_title') }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="error">{{ $errors->first('title') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Course Title -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="select_category"
                                                class="form-label">{{ __('select_category') }}</label>
                                            <select id="select_category" name="category_id"
                                                data-route="{{ route('ajax.categories') }}"
                                                placeholder="{{ __('select_category') }}"
                                                class="multiple-select-1 form-select-lg rounded-0 mb-3"
                                                aria-label=".form-select-lg example">
                                                @if ($category)
                                                <option value="{{ $category->id }}" selected>
                                                    {{ $category->title }}</option>
                                                @endif
                                            </select>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('category_id') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Course Category -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="courseType" class="form-label">{{ __('course_type') }}</label>
                                            <select id="courseType" name="course_type"
                                                class="form-select form-select-lg mb-3 without_search"
                                                aria-label=".form-select-lg">
                                                <option value="course"
                                                    {{ old('course_type') == 'course' ? 'selected' : '' }}>
                                                    {{ __('course') }}</option>
                                                <option value="live_class"
                                                    {{ old('course_type') == 'live_class' ? 'selected' : '' }}>
                                                    {{ __('live_class') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Course Type -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="language_id" class="form-label">{{ __('language') }}</label>
                                            <select id="language_id" class="form-select form-select-lg mb-3 with_search"
                                                name="language_id">
                                                <option value="">{{ __('select_language') }}</option>
                                                @foreach ($languages as $language)
                                                <option value="{{ $language->id }}"
                                                    {{ old('language_id') == $language->id ? 'selected' : '' }}>
                                                    {{ $language->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('language_id') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Language -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="select_subject"
                                                class="form-label">{{ __('select_subject') }}</label>
                                            <select id="select_subject" name="subject_id"
                                                placeholder="{{ __('select_subject') }}"
                                                data-route="{{ route('ajax.subjects') }}"
                                                class="multiple-select-1 form-select-lg rounded-0 mb-3"
                                                aria-label=".form-select-lg example">
                                                @if ($subject)
                                                <option value="{{ $subject->id }}" selected>
                                                    {{ $subject->title }}</option>
                                                @endif
                                            </select>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('subject_id') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Subject -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="courseLevel" class="form-label">{{ __('course_level') }}</label>
                                            <select id="courseLevel" class="form-select form-select-lg mb-3 with_search"
                                                name="level_id" aria-label=".form-select-lg">
                                                <option value="">{{ __('select_level') }}</option>
                                                @foreach ($levels as $level)
                                                <option value="{{ $level->id }}"
                                                    {{ old('level_id') == $level->id ? 'selected' : '' }}>
                                                    {{ $level->title }}</option>
                                                @endforeach
                                            </select>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('level_id') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Level -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="ins_by_org"
                                                class="form-label">{{ __('select_organization') }}</label>
                                            <select id="ins_by_org" name="organization_id"
                                                data-route="{{ route('ajax.organizations') }}"
                                                class="form-select-lg rounded-0 mb-3 with_search"
                                                aria-label=".form-select-lg example"
                                                data-url="{{ route('ajax.instructors') }}">
                                                <option value="">{{ __('select_organization') }}</option>
                                                @if ($organization)
                                                <option value="{{ $organization->id }}" selected>
                                                    {{ $organization->org_name }}</option>
                                                @endif
                                            </select>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('organization_id') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Organisation -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="instructor_ids"
                                                class="form-label">{{ __('instructor') }}</label>
                                            <select id="instructor_ids" name="instructor_ids[]" multiple
                                                class="form-select form-select-lg mb-3 without_search"
                                                aria-label=".form-select-lg">
                                                @foreach ($instructors as $instructor)
                                                <option value="{{ $instructor->id }}"
                                                    {{ old('instructor_ids') && in_array($instructor->id, old('instructor_ids')) ? 'selected' : '' }}>
                                                    {{ $instructor->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('instructor_ids') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Instructor -->

                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label for="courseDuration"
                                            class="form-label">{{ __('course_duration') }}</label>
                                        <input type="text" class="form-control rounded-2" id="courseDuration"
                                            name="duration" placeholder="{{ __('72_hours') }}"
                                            value="{{ old('duration') }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="error">{{ $errors->first('duration') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Course Duration -->
                                <div class="col-lg-6">
                                    <div class="multi-select-v2 mb-4">
                                        <label for="tag" class="form-label">{{ __('course_tag') }}</label>
                                        <select id="tag" multiple class="form-select form-select-lg mb-3 with_search"
                                            name="tags[]" aria-label=".form-select-lg"
                                            placeholder="{{ __('select_tags') }}">
                                            @foreach ($tags as $tag)
                                            <option value="{{ $tag->id }}"
                                                {{ old('tags') && in_array($tag->id, old('tags')) ? 'selected' : '' }}>
                                                {{ $tag->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="multi-select-v2 mb-4">
                                        <label for="tag" class="form-label">{{ __('Date') }}</label>
                                        <input type="date" class="form-control rounded-2" id="courseDuration"
                                            name="date_course" placeholder="{{ __('72_hours') }}"
                                            value="{{ old('date_course') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="multi-select-v2 mb-4">
                                        <label for="tag" class="form-label">{{ __('Mode') }}</label>
                                        <input type="text" class="form-control rounded-2" id="courseDuration"
                                            name="mode" placeholder="{{ __('Mode') }}" value="{{ old('mode') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="multi-select-v2 mb-4">
                                        <label for="tag" class="form-label">{{ __('Who Can Apply') }}</label>
                                        <input type="text" class="form-control rounded-2" id="courseDuration"
                                            name="who_can_apply" placeholder="{{ __('Who Can Apply') }}"
                                            value="{{ old('who_can_apply') }}">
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
                                        <textarea class="form-control ai_description" name="short_description"
                                            placeholder="{{ __('enter_short_description') }}">{{ old('short_description') }}</textarea>
                                    </div>
                                </div>
                                <!-- End Short Description -->
                                <div class="col-lg-6">
                                    <div class="multi-select-v2 mb-4">
                                        <label for="tag" class="form-label">{{ __('Breadcumb Button Name') }}</label>
                                        <input type="text" class="form-control rounded-2" id="courseDuration"
                                            name="breadcumb_button_name" placeholder="{{ __('Breadcumb Button Name') }}"
                                            value="{{ old('breadcumb_button_name') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="multi-select-v2 mb-4">
                                        <label for="tag" class="form-label">{{ __('Breadcumb Button Link') }}</label>
                                        <input type="text" class="form-control rounded-2" id="courseDuration"
                                            name="breadcumb_button_link" placeholder="{{ __('Breadcumb Button Link') }}"
                                            value="{{ old('breadcumb_button_link') }}">
                                    </div>
                                </div>

                                @include('backend.common.media-input', [
                                'title' => 'Image',
                                'name' => 'content_image_media_id',
                                'col' => 'col-12',
                                'size' => '(402x248)',
                                'image' => old('content_image_media_id'),
                                'label' => __('Breadcumb Background Image'),
                                ])

                                <div class="editor-wrapper">
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label mb-1">{{ __('Content') }}</label>
                                        @include('backend.common.ai_btn', [
                                        'name' => 'ai_description',
                                        'length' => '259',
                                        'topic' => 'ai_content_name',
                                        'use_case' => 'long description for course',
                                        'long_description' => 1,
                                        ])
                                    </div>
                                    <textarea class="ai_description" name="content"></textarea>
                                </div>

                                <div class="col-lg-6">
                                    <div class="multi-select-v2 mb-4">
                                        <label for="tag" class="form-label">{{ __('Last Date Of Application') }}</label>
                                        <input type="date" class="form-control rounded-2" id="courseDuration"
                                            name="last_date" placeholder="{{ __('Last Date Of Application') }}"
                                            value="{{ old('last_date') }}">
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="editor-wrapper">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label mb-1">{{ __('description') }}</label>
                                            @include('backend.common.ai_btn', [
                                            'name' => 'ai_description',
                                            'length' => '259',
                                            'topic' => 'ai_content_name',
                                            'use_case' => 'long description for course',
                                            'long_description' => 1,
                                            ])
                                        </div>
                                        <textarea id="product-update-editor" class="ai_description"
                                            name="description">{!! old('description') !!}</textarea>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-lg-6">
                                            <div class="multi-select-v2 mb-4">
                                                <label for="tag" class="form-label">{{ __('Button Name') }}</label>
                                                <input type="text" class="form-control rounded-2" id="courseDuration"
                                                    name="button_name" placeholder="{{ __('Button Name') }}"
                                                    value="{{ old('button_name') }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="multi-select-v2 mb-4">
                                                <label for="tag" class="form-label">{{ __('Button Link') }}</label>
                                                <input type="text" class="form-control rounded-2" id="courseDuration"
                                                    name="button_link" placeholder="{{ __('Button Link') }}"
                                                    value="{{ old('button_link') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="editor-wrapper">
                                        <div class="d-flex justify-content-between">
                                            <label class="form-label mb-1">{{ __('Content 2') }}</label>
                                            @include('backend.common.ai_btn', [
                                            'name' => 'ai_description',
                                            'length' => '259',
                                            'topic' => 'ai_content_name',
                                            'use_case' => 'long description for course',
                                            'long_description' => 1,
                                            ])
                                        </div>
                                        <textarea class="ai_description"
                                            name="content2">{!! old('content2') !!}</textarea>
                                    </div>


                                    <div class="col-lg-6">
                                        <div class="multi-select-v2 mt-3">
                                            <label for="tag" class="form-label">{{ __('Title') }}</label>
                                            <input type="text" class="form-control rounded-2" id="courseDuration"
                                                name="titles" placeholder="{{ __('Title') }}"
                                                value="{{ old('titles') }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="mt-3">
                                            <div class="d-flex justify-content-between">
                                                <label for="shortDescription"
                                                    class="form-label">{{ __('Subtitle') }}</label>
                                                @include('backend.common.ai_btn', [
                                                'name' => 'ai_short_description',
                                                'length' => '200',
                                                'topic' => 'ai_content_name',
                                                'use_case' => 'short description for course',
                                                ])
                                            </div>
                                            <textarea class="form-control" name="subtitle" id="shortDescription"
                                                placeholder="{{ __('Subtitle') }}">{{ old('subtitle') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="multi-select-v2 mt-3">
                                            <label for="tag" class="form-label">{{ __('Title 2') }}</label>
                                            <input type="text" class="form-control rounded-2" id="courseDuration"
                                                name="titles2" placeholder="{{ __('Title') }}"
                                                value="{{ old('titles2') }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="mt-3">
                                            <div class="d-flex justify-content-between">
                                                <label for="shortDescription"
                                                    class="form-label">{{ __('Subtitle2') }}</label>
                                                @include('backend.common.ai_btn', [
                                                'name' => 'ai_short_description',
                                                'length' => '200',
                                                'topic' => 'ai_content_name',
                                                'use_case' => 'short description for course',
                                                ])
                                            </div>
                                            <textarea class="form-control" name="subtitle2" id="shortDescription"
                                                placeholder="{{ __('Subtitle 2') }}">{{ old('subtitle2') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="multi-select-v2 mt-3">
                                            <label for="tag" class="form-label">{{ __('Title 3') }}</label>
                                            <input type="text" class="form-control rounded-2" id="courseDuration"
                                                name="titles3" placeholder="{{ __('Title') }}"
                                                value="{{ old('titles3') }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="mt-3">
                                            <div class="d-flex justify-content-between">
                                                <label for="shortDescription"
                                                    class="form-label">{{ __('Subtitle 3') }}</label>
                                                @include('backend.common.ai_btn', [
                                                'name' => 'ai_short_description',
                                                'length' => '200',
                                                'topic' => 'ai_content_name',
                                                'use_case' => 'short description for course',
                                                ])
                                            </div>
                                            <textarea class="form-control" name="subtitle3" id="shortDescription"
                                                placeholder="{{ __('Subtitle') }}">{{ old('subtitle3') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="multi-select-v2 mt-3">
                                            <label for="tag" class="form-label">{{ __('Title 4') }}</label>
                                            <input type="text" class="form-control rounded-2" id="courseDuration"
                                                name="titles4" placeholder="{{ __('Title') }}"
                                                value="{{ old('titles4') }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="mt-3">
                                            <div class="d-flex justify-content-between">
                                                <label for="shortDescription"
                                                    class="form-label">{{ __('Subtitle') }}</label>
                                                @include('backend.common.ai_btn', [
                                                'name' => 'ai_short_description',
                                                'length' => '200',
                                                'topic' => 'ai_content_name',
                                                'use_case' => 'short description for course',
                                                ])
                                            </div>
                                            <textarea class="form-control" name="subtitle4" id="shortDescription"
                                                placeholder="{{ __('enter_short_description') }}">{{ old('subtitle4') }}</textarea>
                                        </div>
                                    </div>


                                    <div class="row mt-3">
                                        <div class="col-lg-6">
                                            <div class="multi-select-v2 mb-4">
                                                <label for="tag" class="form-label">{{ __('Select Level') }}</label>
                                                <select id="levelType" name="level"
                                                    class="form-select form-select-lg mb-3 without_search"
                                                    aria-label=".form-select-lg">
                                                    <option value="Beginner level"
                                                        {{ old('level') == 'Beginner level' ? 'selected' : '' }}>
                                                        {{ __('Beginner level') }}</option>
                                                    <option value="Intermediate level"
                                                        {{ old('level') == 'Intermediate level' ? 'selected' : '' }}>
                                                        {{ __('Intermediate level') }}</option>
                                                    <option value="Advanced level"
                                                        {{ old('level') == 'Advanced level' ? 'selected' : '' }}>
                                                        {{ __('Advanced level') }}</option>
                                                </select>
                                                <div class="nk-block-des text-danger">
                                                    <p class="error">{{ $errors->first('level') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="multi-select-v2 mb-4">
                                                <label for="tag"
                                                    class="form-label">{{ __('Flexible Schedule Content') }}</label>
                                                <input type="text" class="form-control rounded-2"
                                                    id="f_schedule_content" name="flexible_schedule_content"
                                                    placeholder="{{ __('flexible schedule content') }}"
                                                    value="{{ old('flexible_schedule_content') }}">
                                                <div class="nk-block-des text-danger">
                                                    <p class="error">{{ $errors->first('flexible_schedule_content') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="mt-3">
                                            <div class="d-flex justify-content-between">
                                                <label for="shortDescription"
                                                    class="form-label">{{ __('Build Toward Content') }}</label>
                                                @include('backend.common.ai_btn', [
                                                'name' => 'build_toward_content',
                                                'length' => '200',
                                                'topic' => 'build_toward_content',
                                                'use_case' => 'short description for build toward content',
                                                ])

                                            </div>
                                            <textarea class="form-control" name="build_toward_content"
                                                id="shortDescription"
                                                placeholder="{{ __('build toward content') }}">{{ old('build_toward_content') }}</textarea>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('build_toward_content') }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-lg-6">
                                            <div class="multi-select-v2 mb-4">
                                                <label for="tag"
                                                    class="form-label">{{ __('Choose Template Structure') }}</label>
                                                <select name="template"
                                                    class="form-select form-select-lg mb-3 without_search"
                                                    aria-label=".form-select-lg">
                                                    <option value="template1"
                                                        {{ old('template') == 'template1' ? 'selected' : '' }}>
                                                        {{ __('Template 1') }}</option>
                                                    <option value="template2"
                                                        {{ old('template') == 'template2' ? 'selected' : '' }}>
                                                        {{ __('Template 2') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mt-3">
                                        <div class="custom-checkbox mt-12 col-6">
                                            <label>
                                                <input type="checkbox" value="1" name="is_private"
                                                    {{ old('is_private') == 1 ? 'checked' : '' }}>
                                                <span>{{ __('private_course') }}</span>
                                            </label>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <label class="col-6 text-end px-4"
                                                for="course_status">{{__('change_status')}}</label>
                                            <div class="col-6">
                                                <select name="status" id="course_status"
                                                    class="form-control form-select form-select-lg mb-3 without_search">
                                                    <option value="draft">Draft
                                                    </option>
                                                    <option value="in_review">In Review
                                                    </option>
                                                    <option value="rejected">Rejected
                                                    </option>
                                                    <option value="approved">Approved
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- End Description -->

                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-end align-items-center mt-30">
                                        <a href="#" type="button" class="btn sg-btn-primary btn_action"
                                            data-bs-toggle="tab" data-bs-target="#mediaImages">{{ __('next') }}</a>
                                    </div>
                                </div>
                                <!-- End Next Page BTN -->
                            </div>
                        </div>
                        <!-- End Basic Course Information -->

                        <div class="tab-pane fade {{ $step_2_error ? 'show active' : '' }}" id="courseMediaImages"
                            role="tabpanel" aria-labelledby="mediaImages" tabindex="0">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <div class="select-type-v2">
                                            <label for="video_source"
                                                class="form-label">{{ __('video_source') }}</label>
                                            <select id="video_source"
                                                class="form-select form-select-lg mb-3 without_search"
                                                name="video_source">
                                                <option value="">{{ __('select_video_source') }}</option>
                                                <option value="upload"
                                                    {{ old('video_source') == 'upload' ? 'selected' : '' }}>
                                                    {{ __('upload') }}</option>

                                                <option value="youtube"
                                                    {{ old('video_source') == 'youtube' ? 'selected' : '' }}>
                                                    {{ __('youtube') }}</option>
                                                <option value="vimeo"
                                                    {{ old('video_source') == 'vimeo' ? 'selected' : '' }}>
                                                    {{ __('vimeo') }}</option>
                                                <option value="mp4"
                                                    {{ old('video_source') == 'mp4' ? 'selected' : '' }}>
                                                    {{ __('mp4') }}</option>
                                            </select>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('video_source') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Video Source -->
                                <div class="col-lg-6 upload_div {{ old('video_source') == 'upload' ? '' : 'd-none' }}">
                                    <div class="mb-3">
                                        <label for="thumbnailFile" class="form-label">{{ __('upload_video') }}</label>
                                        <label for="thumbnailFile" class="file-upload-text">
                                            <p class="file_name">{{ __('video') }}</p>
                                            <span class="file-btn">{{ __('choose_file') }}</span>
                                        </label>
                                        <input class="d-none thumb_picker" name="video" type="file" id="thumbnailFile">
                                        <div class="nk-block-des text-danger">
                                            <p class="error">{{ $errors->first('video') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- End Upload Video -->
                                <div
                                    class="col-lg-6 video_link {{ old('video_source') && old('video_source') != 'upload' ? '' : 'd-none' }}">
                                    <div class="mb-4">
                                        <label for="videoLink" class="form-label">{{ __('video_link') }}</label>
                                        <input type="text" class="form-control rounded-2" name="video_link"
                                            id="videoLink" placeholder="{{ __('enter_video_link') }}"
                                            value="{{ old('video') }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="error">{{ $errors->first('video_link') }}</p>
                                        </div>
                                    </div>
                                </div>

                                @include('backend.common.media-input', [
                                'title' => 'Slider Image',
                                'name' => 'image_media_id',
                                'col' => 'col-12',
                                'size' => '(402x248)',
                                'image' => old('image_media_id'),
                                'label' => __('thumbnail'),
                                ])
                                <div class="col-lg-6">
                                    <div class="custom-checkbox mt-20">
                                        <label>
                                            <input type="checkbox" value="1"
                                                {{ old('is_downloadable') == 1 ? 'checked' : '' }}>
                                            <span class="">{{ __('downloadable') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <br> </br>
                                <div class="col-md-12">
                                    <label for="videoLink" class="form-label">{{ __('Image Icon') }}</label>
                                    <div class="d-flex gap-3 align-items-center flex-wrap">
                                        <div id="icon-file-name" class="small text-muted">
                                        </div>
                                    </div>
                                    <input type="file" name="image_icon" id="image_icon" value="{{ old('image_icon') }}"
                                        accept="image/*" class="form-control rounded-2">
                                    @error('image_icon')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <br></br>
                                <div class="col-md-12">
                                    <label for="videoLink" class="form-label">{{ __('Upload Video') }}</label>
                                    <div class="d-flex gap-3 align-items-center flex-wrap">
                                        <div id="icon-file-name" class="small text-muted">
                                        </div>
                                    </div>
                                    <input type="file" name="video_file" id="video_file" value="{{ old('video_file') }}"
                                        accept="video/*" class="form-control rounded-2">
                                    @error('video_file')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <br> </br>
                                @php
                                $selectedSkills = old('addskill', []); // Default to empty array if no old input
                                @endphp

                                <div class="addskill_classcol-12 mt-4">
                                    <div class="mb-4">
                                        <label for="skill" class="form-label">{{ __('Add Skill') }}</label>
                                        <select id="skill" name="addskill[]" class="form-control rounded-2"
                                            multiple="multiple">
                                            @foreach($selectedSkills as $skill)
                                            <option value="{{ $skill }}" selected>{{ $skill }}</option>
                                            @endforeach
                                        </select>
                                        @error('addskill')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>




                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between align-items-center mt-30">
                                        <a href="#" type="button" class="btn sg-btn-outline-primary btn_action"
                                            data-bs-toggle="tab" data-bs-target="#basicInformation">{{ __('back') }}</a>

                                        <a href="#" type="button" class="btn sg-btn-primary btn_action"
                                            data-bs-toggle="tab" data-bs-target="#pricing">{{ __('next') }}</a>
                                    </div>
                                </div>
                                <!-- End Next Page BTN -->
                            </div>
                        </div>
                        <!-- End Course Media Images -->

                        <div class="tab-pane fade {{ $step_3_error && !$step_2_error ? 'show active' : '' }}"
                            id="coursePricing" role="tabpanel" aria-labelledby="pricing" tabindex="0">
                            <div class="row gx-20">
                                <div class="col-lg-6">
                                    <div class="price-checkbox d-flex gap-12 mb-4">
                                        <label for="is_free">{{ __('free_course') }}</label>
                                        <div class="setting-check">
                                            <input type="checkbox" id="is_free" name="is_free" value="1"
                                                {{ old('is_free') == 1 ? 'checked' : '' }}>
                                            <label for="is_free"></label>
                                        </div>
                                    </div>
                                    <div
                                        class="price-checkbox d-flex gap-12 mb-4 not_free_div {{ old('is_free') == 1 ? 'd-none' : '' }}">
                                        <label for="discountable_course">{{ __('discountable_course') }}</label>
                                        <div class="setting-check">
                                            <input type="checkbox" id="discountable_course" name="is_discountable"
                                                value="1" {{ old('is_discountable') == 1 ? 'checked' : '' }}>
                                            <label for="discountable_course"></label>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-6 not_free_div {{ old('is_free') == 1 ? 'd-none' : '' }}">
                                    <div class="col-lg-6">
                                        <div class="mb-4">
                                            <label for="payment_type"
                                                class="form-label">{{ __('Payment Type') }}</label>
                                            <select id="payment_type" name="payment_type" class="form-select rounded-2">
                                                <option value="one_time"
                                                    {{ old('payment_type') == 'one_time' ? 'selected' : '' }}>
                                                    {{ __('One Time Payment') }}
                                                </option>
                                                <option value="subscription"
                                                    {{ old('payment_type') == 'subscription' ? 'selected' : '' }}>
                                                    {{ __('Subscription Payment') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                               <div id="one_time_price_section"
     class="{{ old('payment_type') === 'subscription' ? 'd-none' : '' }}">
    <div class="col-lg-6 not_free_div {{ old('is_free') == 1 ? 'd-none' : '' }}">
        <div class="mb-4">
            <label for="coursePrice" class="form-label">{{ __('course_price') }}</label>
            <input type="text" class="form-control rounded-2" id="coursePrice"
                   name="price" value="{{ old('price') }}"
                   placeholder="{{ __('enter_course_price') }}">
            <div class="nk-block-des text-danger">
                <p class="error">{{ $errors->first('price') }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-6 not_free_div {{ old('is_free') == 1 ? 'd-none' : '' }}">
        <div class="mb-4">
            <label for="coursePriceusd" class="form-label">{{ __('Course Price Usd') }}</label>
            <input type="text" class="form-control rounded-2" id="coursePriceusd"
                   name="coursePriceusd" value="{{ old('coursePriceusd') }}"
                   placeholder="{{ __('Enter Course Price Usd') }}">
            <div class="nk-block-des text-danger">
                <p class="error">{{ $errors->first('coursePriceusd') }}</p>
            </div>
        </div>
    </div>
</div>


                               <div id="subscription_price_section"
     class="{{ old('payment_type') === 'one_time' || !old('payment_type') ? 'd-none' : '' }}">
    <div class="col-lg-6 not_free_div {{ old('is_free') == 1 ? 'd-none' : '' }}">
        <div class="col-lg-6 mb-3">
            <label class="form-label">{{ __('Weekly Price (INR)') }}</label>
            <input type="number" class="form-control" name="subscription_prices[weekly]"
                   value="{{ old('subscription_prices.weekly') ?? '' }}">
        </div>
        <div class="col-lg-6 mb-3">
            <label class="form-label">{{ __('Monthly Price (INR)') }}</label>
            <input type="number" class="form-control" name="subscription_prices[monthly]"
                   value="{{ old('subscription_prices.monthly') ?? '' }}">
        </div>
        <div class="col-lg-6 mb-3">
            <label class="form-label">{{ __('Quarterly Price (INR)') }}</label>
            <input type="number" class="form-control" name="subscription_prices[quarterly]"
                   value="{{ old('subscription_prices.quarterly') ?? '' }}">
        </div>
        <div class="col-lg-6 mb-3">
            <label class="form-label">{{ __('Semi-Yearly Price (INR)') }}</label>
            <input type="number" class="form-control" name="subscription_prices[semi_yearly]"
                   value="{{ old('subscription_prices.semi_yearly') ?? '' }}">
        </div>
        <div class="col-lg-6 mb-3">
            <label class="form-label">{{ __('Yearly Price (INR)') }}</label>
            <input type="number" class="form-control" name="subscription_prices[yearly]"
                   value="{{ old('subscription_prices.yearly') ?? '' }}">
        </div>
    </div>
</div>



                                <div
                                    class="col-lg-6 discountable_div {{ old('is_discountable') == 1 ? '' : 'd-none' }}">
                                    <div class="">
                                        <label for="discountType" class="form-label">{{ __('discount') }}</label>

                                        <div class="customDiscountField">
                                            <input type="text" class="form-control rounded-2" placeholder="e.g.20"
                                                id="discountType" name="discount" value="{{ old('discount') }}">

                                            <div class="select-type-v2 selectField">
                                                <select class="form-select form-select-lg mb-3 without_search"
                                                    name="discount_type">
                                                    <option value="">{{ __('select_discount_type') }}</option>
                                                    <option value="percent"
                                                        {{ old('discount_type') == 'percent' ? 'selected' : 'd-none' }}>
                                                        {{ __('percent') }}</option>
                                                    <option value="amount"
                                                        {{ old('discount_type') == 'amount' ? 'selected' : 'd-none' }}>
                                                        {{ __('amount') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="nk-block-des text-danger">
                                            <p class="error">{{ $errors->first('discount') }}</p>
                                        </div>
                                        <div class="nk-block-des text-danger">
                                            <p class="error">{{ $errors->first('discount_type') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Discount Type -->

                                <div
                                    class="col-lg-6 discountable_div {{ old('is_discountable') == 1 ? '' : 'd-none' }}">
                                    <div class="mb-20">
                                        <label for="dateRangePicker"
                                            class="form-label">{{ __('discount_period') }}</label>
                                        <input id="dateRangePicker" name="discount_period" type="text"
                                            class="form-control rounded-2" value="{{ old('discount_period') }}"
                                            placeholder="{{ __('select_date') }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="dateRange_error error">{{ $errors->first('price') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Date Range Picker -->

                                <div class="col-lg-6 renewable_div {{ old('is_renewable') == 1 ? '' : 'd-none' }}">
                                    <div class="">
                                        <div class="select-type-v2">
                                            <label for="renew_after"
                                                class="form-label">{{ __('access_validity') }}</label>
                                            <input type="number" class="form-control rounded-2" id="renew_after"
                                                name="renew_after" value="{{ old('renew_after') }}"
                                                placeholder="e.g.90">
                                            <div class="nk-block-des text-danger">
                                                <p class="dateRange_error error">{{ $errors->first('renew_after') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Access Validity -->

                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between align-items-center mt-30">
                                        <a href="#" type="button" class="btn sg-btn-outline-primary btn_action"
                                            data-bs-toggle="tab" data-bs-target="#mediaImages">{{ __('back') }}</a>

                                        <a href="#" type="button" class="btn sg-btn-primary btn_action"
                                            data-bs-toggle="tab" data-bs-target="#seo">{{ __('next') }}</a>
                                    </div>
                                </div>
                                <!-- End Next Page BTN -->
                            </div>
                            <!-- End Product images section -->
                        </div>
                        <!-- End Course Pricing -->

                        <div class="tab-pane fade" id="courseSEO" role="tabpanel" aria-labelledby="seo" tabindex="0">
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
                                @php
use App\Models\ManageTest;

// ✅ Fetch all To-Do Tests
$tests = ManageTest::orderBy('name')->get();

// ✅ Determine selected test (for edit mode)
$selectedTest = '';
if (isset($course) && $course->todotest_ids) {
    $decoded = json_decode($course->todotest_ids, true);
    $selectedTest = is_array($decoded) ? ($decoded[0] ?? '') : $course->todotest_ids;
}
@endphp

<div class="col-lg-12 mt-4">
    <h5 class="mb-3">{{ __('To Do Test') }}</h5>
    <p class="text-muted">{{ __('Select the test associated with this course (optional)') }}</p>

    @if($tests->isEmpty())
        <p class="text-danger">{{ __('No tests found in ManageTest model.') }}</p>
    @else
        <div class="form-group">
            <label for="todotestSelect" class="form-label fw-bold">{{ __('Select Test') }}</label>
            <select name="todotest_ids"
                    id="todotestSelect"
                    class="form-select form-select-lg mb-3 with_search">
                <option value="">{{ __('-- Select Test --') }}</option>
                @foreach($tests as $test)
                    <option value="{{ $test->id }}"
                        {{ old('todotest_ids', $selectedTest) == $test->id ? 'selected' : '' }}>
                        {{ $test->name }}
                    </option>
                @endforeach
            </select>
        </div>
    @endif
</div>
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between align-items-center mt-30">
                                        <a href="#" class="btn sg-btn-outline-primary btn_action" data-bs-toggle="tab"
                                            data-bs-target="#pricing">{{ __('back') }}</a>
                                        <button type="submit" class="btn sg-btn-primary">{{ __('submit') }}</button>
                                    </div>
                                </div>
                                <!-- End Next Page BTN -->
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
$(document).ready(function() {
    $('#skill').select2({
        tags: true,
        tokenSeparators: [','],
        placeholder: "{{ __('Enter meta keywords') }}",
        width: '100%',
    });
});
</script>
<script>
    $(document).ready(function () {
        function togglePaymentSections() {
            let type = $('#payment_type').val();

            if ($('#is_free').is(':checked')) {
                $('#one_time_price_section, #subscription_price_section').addClass('d-none');
            } else {
                if (type === 'one_time') {
                    $('#one_time_price_section').removeClass('d-none');
                    $('#subscription_price_section').addClass('d-none');
                } else if (type === 'subscription') {
                    $('#one_time_price_section').addClass('d-none');
                    $('#subscription_price_section').removeClass('d-none');
                }
            }
        }

        togglePaymentSections();

        $('#payment_type').on('change', togglePaymentSections);
        $('#is_free').on('change', togglePaymentSections);
    });
</script>

<script>
$(document).ready(function() {
    // ✅ Enhance dropdown with Select2 (optional)
    $('#todotestSelect').select2({
        placeholder: "Select a To-Do Test",
        allowClear: true,
        width: '100%'
    });
});
</script>

@endpush