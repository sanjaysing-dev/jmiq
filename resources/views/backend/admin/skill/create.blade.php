@extends('backend.layouts.master')
@section('title', __('Add Skill'))
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('Add Pre-Recorded Lecture') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">
                <form class="form"  id="skillForm" action="{{ route('admin.skill.store') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="row gx-20">
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label for="title" class="form-label">{{__('Title') }}</label>
                                <input type="text" class="form-control rounded-2" id="title" name="title"
                                       value="{{ old('title') }}" placeholder="{{ __('Enter Title') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('title') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="mb-4">
                                <h4>{{ __('Upload video or enter vimeo video url') }}</h4>

                                <div class="form-check form-check-inline">
                                    <input type="radio" id="youtube_link" class="form-check-input video-option" name="video_option" value="youtube-link" checked>
                                    <label class="form-check-label" for="youtube_link">{{ __('Youtube Link') }}</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input type="radio" id="vimeo_link" class="form-check-input video-option" name="video_option" value="vimeo-link">
                                    <label class="form-check-label" for="vimeo_link">{{ __('Vimeo Link') }}</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input type="radio" id="video_upload" class="form-check-input video-option" name="video_option" value="upload-video">
                                    <label class="form-check-label" for="video_upload">{{ __('Upload Video') }}</label>
                                </div>
                            </div>
                        </div>


                        <!-- video section -->
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label for="videoUrl" class="form-label"><span id="video-label">Youtube</span> Link</label>
                                <input type="url" class="form-control rounded-2" id="videoUrl" name="video_url"
                                       value="{{ old('video_url') }}" placeholder="{{ __('Enter  video link') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('video_url') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- vimeo video -->
                        <div class="col-lg-12 vimeo-video-sec" style="display:none">
    <div class="mb-4">
        <label for="videoUrl" class="form-label">{{__('Upload Video') }}</label>
        <label>Video File</label>
        <input type="file" name="video" accept="video/*" class="form-control" required>
        <p>Allowed: mp4, avi, mov, mkv | Max: 500MB</p>

        <!-- Vimeo Upload Button -->
        <button type="button" id="uploadVimeoBtn" class="btn btn-success mt-2">Upload to Vimeo</button>

        <!-- Progress Bar -->
        <div class="progress my-3" style="height: 20px; display:none;">
            <div id="uploadProgressBar" class="progress-bar progress-bar-striped bg-success"
                 role="progressbar" style="width: 0%">0%</div>
        </div>
        <p id="uploadProgressText" class="text-muted" style="display:none;">Uploading video, please wait...</p>

        <!-- Hidden Vimeo URL -->
        <input type="hidden" name="video_urlvimeo" id="vimeoUrl">

        <div class="nk-block-des text-danger">
            <p class="error">{{ $errors->first('video') }}</p>
        </div>
    </div>
</div>


                        <!-- Category Field (multi-select) -->
                            {{-- Skill Categories --}}
                            <div class="col-lg-12">
                                <div class="multi-select-v2 mb-4">
                                    <label for="category" class="form-label">{{ __('Skill Categories') }}</label>
                                    <select id="category" name="category[]" multiple
                                            class="form-select with_search123" aria-label="{{ __('Select Category') }}" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ (collect(old('category'))->contains($category->id)) ? 'selected' : '' }}>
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
                                     placeholder="{{ __('enter_short_description') }}" required>{{ old('short_description') }}
                                    </textarea>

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
            $('#category').select2({
                placeholder: "{{ __('Select Category') }}",
                allowClear: true,
                tags: true,
                tokenSeparators: [',', ' '],
                width: '100%',
            });
        });
    </script>
<script>
    $(document).ready(function () {
        function toggleVideoInputs() {
            const selectedOption = $('input[name="video_option"]:checked').val();

            if (selectedOption === 'youtube-link') {
                $('#videoUrl').closest('.col-lg-12').show();
                $('#videoUrl').prop('required', true);
                $('#video-label').text('Youtube');

                $('.vimeo-video-sec').hide();
                $('input[name="video"]').prop('required', false);
            }
            else if (selectedOption === 'vimeo-link') {
                $('#videoUrl').closest('.col-lg-12').show();
                $('#videoUrl').prop('required', true);
                 $('#video-label').text('Vimeo');

                 $('.vimeo-video-sec').hide();
                $('input[name="video"]').prop('required', false);
            } else {
                $('#videoUrl').closest('.col-lg-12').hide();
                $('#videoUrl').prop('required', false);

                $('.vimeo-video-sec').show();
                $('input[name="video"]').prop('required', true);
            }
        }

        // On page load
        toggleVideoInputs();

        // On radio change
        $('.video-option').on('change', toggleVideoInputs);
    });
</script>
<script src="{{ static_asset('admin/vimeoupload/common-vimeo-upload.js') }}"></script>
<script>
$(document).ready(function () {
    initVimeoUploader({
        uploadButton: '#uploadVimeoBtn',
        saveButton: 'button[type="submit"]',
        route: "{{ route('admin.skill.vimeo.upload-link') }}"
    });
});
</script>

@endpush
