@extends('backend.layouts.companymaster')
@section('title', __('Manage Questions Options'))


@section('content')
<div class="container">
    <h2>Edit Option</h2>
    <form action="{{ route('company.manage-question-options.update', $option->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Question</label>
            <select name="question_id" class="form-control" required>
                @foreach($questions as $q)
                    <option value="{{ $q->id }}" {{ $option->question_id == $q->id ? 'selected' : '' }}>
                        {{ $q->question_text }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Option Text</label>
            <input type="text" name="option_text" class="form-control" value="{{ $option->option_text }}" required>
        </div>

        <div class="mb-3">
            <label>Is Correct</label>
            <select name="is_correct" class="form-control" required>
                <option value="0" {{ $option->is_correct == 0 ? 'selected' : '' }}>No</option>
                <option value="1" {{ $option->is_correct == 1 ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection

