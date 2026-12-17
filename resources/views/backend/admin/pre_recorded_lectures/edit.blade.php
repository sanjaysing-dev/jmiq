@extends('backend.layouts.master')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Pre-Recorded Lecture</h4>

    <form action="{{ route('pre-recorded-lectures.update', $pre_recorded_lecture->id) }}" method="POST" enctype="multipart/form-data">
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

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $pre_recorded_lecture->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $pre_recorded_lecture->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="">Select Course</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $pre_recorded_lecture->course_id == $course->id ? 'selected' : '' }}>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Video File </label>
            <input type="text" name="video" value="{{ old('video', $pre_recorded_lecture->video_path) }}" required class="form-control">
            @if($pre_recorded_lecture->video_path)
                <small class="text-muted mt-2 d-block">
                    Current Video: <a href="{{ $pre_recorded_lecture->video_path }}" target="_blank">View on Vimeo</a>
                </small>
            @endif
        </div>

        <div class="mb-3">
            <label>Price (USD)</label>
            <input type="number" step="0.01" name="price_usd" class="form-control" value="{{ old('price_usd', $pre_recorded_lecture->price_usd) }}" required>
        </div>

        <div class="mb-3">
            <label>Price (INR)</label>
            <input type="number" step="0.01" name="price_inr" class="form-control" value="{{ old('price_inr', $pre_recorded_lecture->price_inr) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Lecture</button>
        <a href="{{ route('pre-recorded-lectures.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
