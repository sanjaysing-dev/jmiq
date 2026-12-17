@extends('backend.layouts.master')

@section('content')

<div class="container py-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <h3 class="mb-4">
        📘 Test Result for {{ $user->name }} — <strong>{{ $test->title }}</strong>
    </h3>

    <table class="table table-bordered">
        <tr>
            <th>Total Sections</th>
            <td>{{ $sections->count() }}</td>
        </tr>
        <tr>
            <th>Total Questions</th>
            <td>{{ $totalQuestions }}</td>
        </tr>
        <tr>
            <th>Attempted</th>
            <td>{{ $attempted }}</td>
        </tr>
        <tr>
            <th>Correct Answers</th>
            <td>{{ $correct }}</td>
        </tr>
        <tr>
            <th>Total Percentage</th>
            <td><strong>{{ $percentage }}%</strong></td>
        </tr>
    </table>

    <hr>

    
    <form action="{{ route('test.suggestion.save') }}" method="POST">
        @csrf
        
        <input type="hidden" name="test_id" value="{{ $test->id }}">
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        
        <div class="form-group mb-3">
            <label for="result_category"><strong>Result Category</strong></label>
            <select name="result_category" id="result_category" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ isset($suggestion->result_category_id) && $suggestion->result_category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-3">
            <label for="show_result"><strong>Show result to user</strong></label><br>
            <label class="me-3">
                <input type="radio" name="show_result" value="yes"
                    {{ isset($suggestion->show_result) && $suggestion->show_result == 'yes' ? 'checked' : '' }}>
                Yes
            </label>
            <label>
                <input type="radio" name="show_result" value="no"
                    {{ !isset($suggestion->show_result) || $suggestion->show_result == 'no' ? 'checked' : '' }}>
                No
            </label>
        </div>

         <h4>📝 Admin Suggestion</h4>
        <textarea name="suggestion" rows="4"  class="form-control" required>{{ $suggestion->suggestion ?? '' }}</textarea>
        <button class="btn btn-primary mt-3">Save Result</button>
    </form>

    @if(!empty($suggestion))
        <div class="alert alert-info mt-3">
            <strong>Saved Suggestion:</strong> {{ $suggestion->suggestion }}
        </div>
    @endif

    <a href="{{ route('test-report.view', $test->id) }}" class="btn btn-secondary mt-4">Back</a>


</div>

@endsection
