@extends('backend.layouts.master')
@section('title', __('Manage Questions'))

@section('content')
<div class="container">
    <h2>Manage Questions</h2>
    <a href="{{ route('manage-questions.create') }}" class="btn btn-primary mb-3">Add Question</a>
    <a href="{{ route('manage-question-options.index') }}" class="btn btn-primary mb-3">Question Options</a>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('manage-questions.index') }}" class="row g-2 mb-3">
        {{-- Search by question text --}}
        <div class="col-md-4">
            <input type="text"
                   name="question"
                   value="{{ request('question') }}"
                   class="form-control"
                   placeholder="Search question...">
        </div>

        {{-- (Optional) Category filter --}}
        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Per page / Show all --}}
        <div class="col-md-2">
            <select name="per_page" class="form-select">
                <option value="10"  {{ request('per_page') == 10  ? 'selected' : '' }}>10 / page</option>
                <option value="25"  {{ request('per_page') == 25  ? 'selected' : '' }}>25 / page</option>
                <option value="50"  {{ request('per_page') == 50  ? 'selected' : '' }}>50 / page</option>
                <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Show All</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit">Filter</button>
        </div>

        <div class="col-md-1">
            <a href="{{ route('manage-questions.index') }}" class="btn btn-secondary w-100">Reset</a>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Question</th>
                <th>Type</th>
                <th>Marks</th>
                <th>Created By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($questions as $q)
            <tr>
                <td>{{ $q->id }}</td>
                <td>{{ $q->category->name ?? 'N/A' }}</td>
                <td>{{ $q->question_text }}</td>
                <td>{{ $q->type }}</td>
                <td>{{ $q->marks }}</td>
                <td>{{ $q->created_by }}</td>
                <td>
                    <a href="{{ route('manage-questions.edit', $q->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('manage-questions.destroy', $q->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('manage-categories.index') }}" class="btn btn-secondary">Back</a>
</div>

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-center">
    @if($questions instanceof \Illuminate\Pagination\AbstractPaginator)
        {{ $questions->links('pagination::bootstrap-5') }}
    @endif
</div>
@endsection
