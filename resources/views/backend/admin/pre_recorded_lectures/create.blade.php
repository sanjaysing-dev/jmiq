@extends('backend.layouts.master')

@section('content')
<div class="container-fluid py-4">
    <h4>Add Pre-Recorded Lecture</h4>

    <form action="{{ route('pre-recorded-lectures.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="3" id="short_description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="">Select Course</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>
        </div>

         <div class="col-lg-12 vimeo-video-sec">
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
        <input type="hidden" name="videourl" id="vimeoUrl">

        <div class="nk-block-des text-danger">
            <p class="error">{{ $errors->first('video') }}</p>
        </div>
    </div>
</div>

        <div class="mb-3">
            <label>Price (USD)</label>
            <input type="number" step="0.01" name="price_usd" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price (INR)</label>
            <input type="number" step="0.01" name="price_inr" class="form-control" required>
        </div>

    <div class="d-flex justify-content-end align-items-center mt-30">
                        <button type="submit" class="btn sg-btn-primary"  id="saveBtn" disabled>{{__('Save') }}</button>
                        @include('backend.common.loading-btn',['class' => 'btn sg-btn-primary'])
                    </div>
    </form>
</div>

@endsection

@push('js')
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
