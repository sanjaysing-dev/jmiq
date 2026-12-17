@extends('backend.layouts.companymaster')
@section('title', __('Manage Questions Options'))

@section('content')
<div class="container">
    <h2>Add Options</h2>
    <form action="{{ route('company.manage-question-options.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Question</label>
            <select name="question_id" class="form-control" required>
                <option value="">Select Question</option>
                @foreach($questions as $q)
                    <option value="{{ $q->id }}">{{ $q->question_text }}</option>
                @endforeach
            </select>
        </div>

        <div id="options-wrapper">
            <div class="option-group mb-3 border p-3 rounded">
                <label>Option Text</label>
                <input type="text" name="options[0][option_text]" class="form-control mb-2" required>

                <label>Is Correct</label>
                <select name="options[0][is_correct]" class="form-control">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>
        </div>

       <div class="d-flex justify-content-start gap-2 mt-3">
    <button type="button" class="btn btn-dark" onclick="addOption()">+ Add Option</button>
    
    <button type="submit" class="btn btn-primary">Save</button>
    
    <a href="{{ route('company.manage-question-options.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

    </form>
</div>

<!-- JS for adding more options -->
<script>
    let optionIndex = 1;

    function addOption() {
        const wrapper = document.getElementById('options-wrapper');

        const html = `
            <div class="option-group mb-3 border p-3 rounded">
                <label>Option Text</label>
                <input type="text" name="options[${optionIndex}][option_text]" class="form-control mb-2" required>

                <label>Is Correct</label>
                <select name="options[${optionIndex}][is_correct]" class="form-control">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
                <button type="button" class="btn btn-danger mt-2" onclick="this.parentElement.remove()">Remove</button>
            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', html);
        optionIndex++;
    }
</script>
@endsection
