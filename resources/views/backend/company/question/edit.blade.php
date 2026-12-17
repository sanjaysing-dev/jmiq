@extends('backend.layouts.companymaster')
@section('title', __('Edit Question'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="bg-white p-4 rounded">
            <h3>Edit Question for Test: {{ $question->test->title ?? '' }}</h3>

            <form action="{{ route('company.question.update', $question->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Question -->
                <div class="mb-3">
                    <label for="question" class="form-label">Question</label>
                    <textarea name="question" class="form-control" required>{{ old('question', $question->question) }}</textarea>
                </div>

                <!-- Type -->
                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" id="question-type" class="form-select" required>
                        <option value="mcq" {{ $question->type == 'mcq' ? 'selected' : '' }}>MCQ</option>
                        <option value="true_false" {{ $question->type == 'true_false' ? 'selected' : '' }}>True/False</option>
                        <option value="short_answer" {{ $question->type == 'short_answer' ? 'selected' : '' }}>Short Answer</option>
                    </select>
                </div>

                <!-- Options -->
                <div class="mb-3" id="options-box" style="{{ in_array($question->type, ['mcq', 'true_false']) ? '' : 'display:none;' }}">
                    <label class="form-label">Options</label>
                    <div id="options-container">
                        @php
                            $options = json_decode($question->options, true) ?? [];
                        @endphp
                        @foreach ($options as $index => $opt)
                            <div class="input-group mb-2">
                                <input type="text" name="options[]" class="form-control" value="{{ $opt }}">
                                <button type="button" class="btn btn-danger remove-option">X</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-primary mt-2" id="add-option">+ Add Option</button>
                </div>

                <!-- Correct Answer -->
                <div class="mb-3">
                    <label class="form-label">Correct Answer</label>
                    <input type="text" name="correct_answer" class="form-control"
                           value="{{ old('correct_answer', $question->correct_answer) }}" required>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="{{ route('company.question.index', $question->section_id) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</section>
@endsection

@push('js')
<script>
    // Toggle options visibility based on question type
    document.getElementById('question-type').addEventListener('change', function () {
        const optionsBox = document.getElementById('options-box');
        if (['mcq', 'true_false'].includes(this.value)) {
            optionsBox.style.display = 'block';
        } else {
            optionsBox.style.display = 'none';
        }
    });

    // Add new option
    document.getElementById('add-option').addEventListener('click', function () {
        const container = document.getElementById('options-container');
        const div = document.createElement('div');
        div.classList.add('input-group', 'mb-2');
        div.innerHTML = `
            <input type="text" name="options[]" class="form-control" placeholder="Option">
            <button type="button" class="btn btn-danger remove-option">X</button>
        `;
        container.appendChild(div);
    });

    // Remove option
    document.getElementById('options-container').addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-option')) {
            e.target.closest('.input-group').remove();
        }
    });
</script>
@endpush
