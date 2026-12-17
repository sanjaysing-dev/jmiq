@extends('backend.layouts.master')
@section('title', __('Edit Skill'))
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('Edit Skill Course') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">
                <form class="form" action="{{ route('admin.skill.update', $skill->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row gx-20">
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label for="title" class="form-label">{{__('Title') }}</label>
                                <input type="text" class="form-control rounded-2" id="title" name="title"
                                       value="{{ old('title', $skill->title) }}" placeholder="{{ __('Enter Title') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('title') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label for="videoUrl" class="form-label">{{__('Video URL') }}</label>
                                <input type="url" class="form-control rounded-2" id="videoUrl" name="video_url"
                                       value="{{ old('video_url', $skill->video_url) }}" placeholder="{{ __('Enter Vimeo URL') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('video_url') }}</p>
                                </div>
                            </div>
                        </div>
                       

                         <!-- Category Field (multi-select) -->
                            {{-- Skill Categories --}}
                            <div class="col-lg-12">
                                <div class="multi-select-v2 mb-4">
                                    <label for="category" class="form-label">{{ __('Skill Categories') }}</label>
                                    <select id="category" name="category[]" multiple
                                            class="form-select with_search" aria-label="{{ __('Select Category') }}">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ in_array($category->id, old('category', $selectedCategories)) ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="error">{{ $errors->first('category') }}</p>
                                    </div>
                                </div>
                            </div>
                        <!-- Category End -->

                         <!-- Short Description -->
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
                                    <textarea class="form-control ai_description" id="short_description" name="short_description"
                                     placeholder="{{ __('enter_short_description') }}">{{ old('short_description', $skill->description) }}
                                    </textarea>

                                </div>
                            </div>
                        <!-- End Short Description -->
                        
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-30">
                        <button type="submit" class="btn sg-btn-primary">{{__('Update') }}</button>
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
            $('#category').select2({
                placeholder: "{{ __('Select Category') }}",
                allowClear: true
            });
            
        });
    </script>
@endpush