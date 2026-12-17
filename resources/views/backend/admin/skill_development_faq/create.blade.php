@extends('backend.layouts.master')
@section('title', __('Add Skill FAQ'))
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('Add FAQ') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">
                <form class="form" action="{{ route('skill-faqs.store') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="row gx-20">
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label for="title" class="form-label">{{__('Title') }}</label>
                                <input type="text" class="form-control rounded-2" id="faq_title" name="faq_title"
                                       value="{{ old('title') }}" placeholder="{{ __('Enter Title') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('faq_title') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- skill Field (multi-select) -->
                            <div class="col-lg-12">
                                <div class="multi-select-v2 mb-4">
                                    <label for="skill_id" class="form-label">{{ __('Selected Skill') }}</label>
                                    <select id="skill_id" name="skill_id[]" multiple
                                            class="form-select with_search123" aria-label="{{ __('Select Category') }}">
                                        @foreach ($skills as $skill)
                                            <option value="{{ $skill->id }}">
                                                {{ $skill->title }}
                                            </option>
                                        @endforeach
                                       
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="error">{{ $errors->first('skill_id') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- skill -->

                            <!-- Short Description -->
                                <div class="col-lg-12">
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between">
                                            <label for="faq_description" class="form-label">{{ __('Description') }}</label>
                                            @include('backend.common.ai_btn', [
                                                'name' => 'ai_short_description',
                                                'length' => '200',
                                                'topic' => 'ai_content_name',
                                                'use_case' => 'FAQ description for course',
                                            ])
                                        </div>
                                        <textarea class="form-control ai_description" id="faq_description" name="faq_description"
                                            placeholder="{{ __('Enter short description') }}">{{ old('faq_description', $faq->faq_description ?? '') }}</textarea>
                                    </div>
                                </div>
                            <!-- End Short Description -->

                        
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-30">
                        <button type="submit" class="btn sg-btn-primary">{{__('Save') }}</button>
                        @include('backend.common.loading-btn',['class' => 'btn sg-btn-primary'])
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/summernote.min.css') }}">
@endpush
@push('js')
<script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
<script src="{{ static_asset('admin/js/summernote.min.js') }}"></script>

    <script>
        $('.ai_description').summernote({
            height: 210
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#skill_id').select2({
                placeholder: "{{ __('Select Skill') }}",
                allowClear: true,
                tags: true,
                tokenSeparators: [',', ' '],
                width: '100%',
            });
        });
    </script>

@endpush
