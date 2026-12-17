@extends('backend.layouts.master')
@section('title', 'Edit Section')

@section('content')
<div class="container">
    <h2>Edit Section – {{ $section->title }}</h2>

    <!-- Show Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('company.quiz-section.update', $section->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="quiz_id" value="{{ $section->quiz_id }}">

        <div class="mb-3">
            <label for="title" class="form-label">Section Title</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $section->title) }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration (in minutes)</label>
            <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror"
                   value="{{ old('duration', $section->duration) }}" required>
            @error('duration')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="question_count" class="form-label">Number of Questions</label>
            <input type="number" name="question_count" class="form-control @error('question_count') is-invalid @enderror"
                   value="{{ old('question_count', $section->question_count) }}" required>
            @error('question_count')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="order" class="form-label">Section Order</label>
            <input type="number" name="order" class="form-control @error('order') is-invalid @enderror"
                   value="{{ old('order', $section->order) }}" required>
            @error('order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a href="{{ route('company.quiz-section', $section->quiz_id) }}" class="btn btn-secondary">Back</a>
        <button type="submit" class="btn btn-primary">Update Section</button>
    </form>
</div>
@endsection
