@extends('backend.layouts.master')
@section('title', __('Create New Quiz'))

@section('content')
<div class="container">
    <h2>Create Section for Quiz</h2>

    <!-- Show global validation errors -->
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

    <form action="{{ route('company.quiz-section.store', $quiz_id) }}" method="POST">
        @csrf

        <input type="hidden" name="quiz_id" value="{{ $quiz_id }}">

        <div class="mb-3">
            <label for="title" class="form-label">Section Title</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title') }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration (in minutes)</label>
            <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror"
                   value="{{ old('duration') }}" required>
            @error('duration')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="question_count" class="form-label">{{ __('Number of Questions') }}</label>
            <input type="number" name="question_count" id="question_count"
                   class="form-control rounded-2 @error('question_count') is-invalid @enderror"
                   value="{{ old('question_count') }}" placeholder="e.g., 10" required>
            @error('question_count')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="order" class="form-label">Section Order</label>
            <input type="number" name="order" class="form-control @error('order') is-invalid @enderror"
                   value="{{ old('order', 1) }}" required>
            @error('order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Create Section</button>
    </form>
</div>
@endsection
