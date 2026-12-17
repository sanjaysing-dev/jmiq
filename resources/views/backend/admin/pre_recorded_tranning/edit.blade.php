@extends('backend.layouts.master')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Pre-Recorded Tranning</h4>

    <form action="{{ route('pre-recorded-tranning.update', $pre_recorded_tranning->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $pre_recorded_tranning->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $pre_recorded_tranning->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-control">
                <option value="">Select Course</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $pre_recorded_tranning->course_id == $course->id ? 'selected' : '' }}>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>


        <div class="mb-3">
            <label>Video File </label>
            <input type="text" name="video" value="{{ old('video', $pre_recorded_tranning->video_path) }}" required class="form-control">
            @if($pre_recorded_tranning->video_path)
                <small class="text-muted mt-2 d-block">
                    Current Video: <a href="{{ $pre_recorded_tranning->video_path }}" target="_blank">View on Vimeo</a>
                </small>
            @endif
        </div>



        <button type="submit" class="btn btn-primary">Update Lecture</button>
        <a href="{{ route('pre-recorded-tranning.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
