@extends('backend.layouts.companymaster')
@section('title', __('Manage Questions'))

@section('content')
<div class="container">
    <h2>Edit Question</h2>
    <form action="{{ route('company.manage-questions.update', $question->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Category -->
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $question->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Sub Category</label>
            <select name="sub_category_id" class="form-control" required>
                <option value="">Select Sub Category</option>
                @foreach($subCategories as $cat)
                    <option value="{{ $cat->id }}" {{ $question->sub_category_id  == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

          <div class="mb-3">
    <label for="technology_ids" class="form-label">Technologies</label>
    <select name="technology_ids[]" id="technology_ids" class="form-control" multiple>
        @foreach($technologies as $tech)
            <option value="{{ $tech->id }}"
                @if(!empty($question->technology_ids) && in_array($tech->id, $question->technology_ids)) selected @endif>
                {{ $tech->name }}
            </option>
        @endforeach
    </select>
</div>


        <!-- Title -->
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" 
                   value="{{ $question->title }}" required>
        </div>

        <!-- Difficulty -->
        <div class="mb-3">
            <label>Difficulty</label>
            <select name="difficulty" class="form-control" required>
                <option value="easy" {{ $question->difficulty == 'easy' ? 'selected' : '' }}>Easy</option>
                <option value="medium" {{ $question->difficulty == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="hard" {{ $question->difficulty == 'hard' ? 'selected' : '' }}>Hard</option>
            </select>
        </div>

        <!-- Question -->
        <div class="mb-3">
            <label>Question</label>
            <textarea name="question_text" class="form-control" required>{{ $question->question_text }}</textarea>
        </div>

        <!-- Type -->
        <div class="mb-3">
            <label>Type</label>
            <select name="type" class="form-control" required>
                <option value="mcq" {{ $question->type == 'mcq' ? 'selected' : '' }}>MCQ</option>
                <option value="true_false" {{ $question->type == 'true_false' ? 'selected' : '' }}>True/False</option>
                <option value="short" {{ $question->type == 'short' ? 'selected' : '' }}>Short</option>
            </select>
        </div>

        <!-- Marks -->
        <div class="mb-3">
            <label>Marks</label>
            <input type="number" name="marks" class="form-control" 
                   value="{{ $question->marks }}" min="1" required>
        </div>

        <div class="mb-3">
            <label>Time Limit (minutes)</label>
            <input type="number" name="time_limit" class="form-control" value="{{ $question->time_limit }}" min="1" required>
        </div>

        <div class="mb-3">
    <label for="tags" class="form-label">Tags</label>
    <select name="tags[]" id="tags" class="form-control" multiple>
        @if(isset($question))
            @foreach($question->tags ?? [] as $tag)
                <option value="{{ $tag }}" selected>{{ $tag }}</option>
            @endforeach
        @endif
    </select>
</div>


        <button class="btn btn-success">Update</button>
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
