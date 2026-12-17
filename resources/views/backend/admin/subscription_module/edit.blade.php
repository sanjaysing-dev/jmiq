@extends('backend.layouts.master')
@section('title', __('Edit Module'))
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('Edit Module') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">
                <form class="form" action="{{ route('admin.subscriptions.update', $module->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row gx-20">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="module_name" class="form-label">{{__('Subscription Name') }}</label>
                                <input type="text" class="form-control rounded-2" id="module_name" name="module_name"
                                       value="{{ old('module_name', $module->module_name) }}" placeholder="{{ __('Enter Subscription') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('module_name') }}</p>
                                </div>
                            </div>
                        </div> 
                        
                        <div class="col-lg-6">
                            <div class="mb-4">
                            <label for="course_id" class="form-label">Select Course (Optional)</label>
                            <select name="course_id" id="course_id" class="form-select">
                                <option value="">-- None --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" 
                                        {{ (old('course_id', $module->course_id) == $course->id) ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        </div>

                        <!-- <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="price_inr" class="form-label">{{__('Price INR') }}</label>
                                <input type="number" class="form-control rounded-2" id="price_inr" name="price_inr"
                                       value="{{ old('price_inr', $module->price_inr) }}" placeholder="{{ __('Enter Price INR') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('price_inr') }}</p>
                                </div>
                            </div>
                        </div> 
                        
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="price_usd" class="form-label">{{__('Price USD') }}</label>
                                <input type="number" class="form-control rounded-2" id="price_usd" name="price_usd"
                                       value="{{ old('price_usd', $module->price_usd) }}" placeholder="{{ __('Enter Price USD') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('price_usd') }}</p>
                                </div>
                            </div>
                        </div>  -->

                        <!-- start end date -->

                        <!-- <div class="col-lg-6 mb-4">
                                <label for="start_date" class="form-label">{{ __('Start Date') }}</label>
                                <input type="datetime-local" name="start_date" id="start_date" class="form-control rounded-2"
                                    value="{{ old('start_date', $module->start_date) }}" required>
                                     <span class="text-danger start_date_error"></span>
                        </div>                    

                        <div class="col-lg-6 mb-4">
                            <label for="end_date" class="form-label">{{ __('End Date') }}</label>
                            <input type="datetime-local" name="end_date" id="end_date" class="form-control rounded-2"
                                value="{{ old('end_date', $module->end_date) }}" required>
                                    <span class="text-danger end_date_error"></span>
                        </div> -->
                         
                         <!-- Short Description -->
                            <!-- <div class="col-lg-12">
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
                                     placeholder="{{ __('enter_short_description') }}">{{ old('short_description', $module->description) }}
                                    </textarea>

                                </div>
                            </div> -->
                        <!-- End Short Description -->
                         
                        <!-- Image -->
                         <!-- <div class="col-lg-12 input_file_div">
                            <div class="mb-3">
                                <label class="form-label">{{__('Image') }}</label>
                                <label for="image" class="file-upload-text">
                                    <span class="file-btn">{{__('choose_file') }}</span>
                                </label>
                                <input class="d-none file_picker" type="file" id="image" name="image">
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('image') }}</p>
                                </div>
                            </div>
                            <div class="selected-files d-flex flex-wrap gap-20">
                                <div class="selected-files-item">
                                    @if($module->image)
                                        <img class="selected-img" src="{{ asset('storage/' . $module->image) }}" width="80" alt="Current image">
                                    @else
                                        <img class="selected-img" src="{{ getFileLink('80x80', []) }}" alt="No image">
                                    @endif
                                </div>
                            </div>
                        </div> -->
                        <!-- End Thumbnail -->

                        
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-30">
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-secondary lt-space">Cancel</a>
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