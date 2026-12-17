@extends('backend.layouts.companymaster')
@section('title', __('Manage Questions'))

@section('content')
<div class="container">
    <h2>Add Question</h2>
    <form action="{{ route('company.manage-questions.store') }}" method="POST">
        @csrf
        <!-- Category -->
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Sub Category</label>
            <select name="sub_category_id" class="form-control" required>
                <option value="">Select Sub Category</option>
                @foreach($subCategories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="technology_ids" class="form-label">Technologies</label>
            <select name="technology_ids[]" id="technology_ids" class="form-control" multiple>
                @foreach($technologies as $tech)
                    <option value="{{ $tech->id }}">
                        {{ $tech->name }}
                    </option>
                @endforeach
            </select>
        </div>



        <!-- Title -->
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <!-- Difficulty -->
        <div class="mb-3">
            <label>Difficulty</label>
            <select name="difficulty" class="form-control" required>
                <option value="">Select Difficulty</option>
                <option value="easy">Easy</option>
                <option value="medium">Medium</option>
                <option value="hard">Hard</option>
            </select>
        </div>

        <!-- Question -->
        <div class="mb-3">
            <label>Question</label>
            <textarea name="question_text" class="form-control" required></textarea>
        </div>

        <!-- Type -->
        <div class="mb-3">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="mcq">MCQ</option>
                <option value="true_false">True/False</option>
                <option value="short">Short</option>
            </select>
        </div>

        <!-- Marks -->
        <div class="mb-3">
            <label>Marks</label>
            <input type="number" name="marks" class="form-control" min="1" required>
        </div>
        <div class="mb-3">
            <label>Time Limit (minutes)</label>
            <input type="number" name="time_limit" class="form-control" min="1" value="1" required>
        </div>

        <div class="mb-3">
    <label for="tags" class="form-label">Tags</label>
    <select name="tags[]" id="tags" class="form-control" multiple>
    </select>
</div>


        <button class="btn btn-primary">Save</button>
        <a href="{{ route('company.manage-categories.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
@push('js')
<script>
 $(document).ready(function () {
    $('#technology_ids').select2({
         tags: false,
        tokenSeparators: [','],
        placeholder: "{{ __('Enter technology') }}",
        width: '100%',
    });

     $('#tags').select2({
        tags: true,                       
        tokenSeparators: [','],
        placeholder: "Enter tags",
        width: '100%',
    });
});

</script>
@endpush
