@extends('backend.layouts.master')
@section('title', __('Manage Questions Options'))

@section('content')
<div class="container">
    <h2>Manage Question Options</h2>

    <a href="{{ route('manage-question-options.create') }}" class="btn btn-primary mb-3">Add Option</a>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('manage-question-options.index') }}" class="row g-2 mb-3">
        {{-- Search in option text / question text --}}
        <div class="col-md-4">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Search in option or question">
        </div>

        {{-- Filter by correctness --}}
        <div class="col-md-3">
            <select name="is_correct" class="form-select">
                <option value="">All (Correct & Wrong)</option>
                <option value="1" {{ request('is_correct') === '1' ? 'selected' : '' }}>Correct</option>
                <option value="0" {{ request('is_correct') === '0' ? 'selected' : '' }}>Wrong</option>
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
            <a href="{{ route('manage-question-options.index') }}" class="btn btn-secondary w-100">Reset</a>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Question</th>
                <th>Option Text</th>
                <th>Is Correct</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($options as $opt)
            <tr>
                <td>{{ $opt->id }}</td>
                <td class="text-break w-50">{{ $opt->question->question_text ?? 'N/A' }}</td>
                <td>{{ $opt->option_text }}</td>
                <td>
                    @if($opt->is_correct)
                        <span class="badge bg-success">Correct</span>
                    @else
                        <span class="badge bg-danger">Wrong</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('manage-question-options.edit', $opt->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('manage-question-options.destroy', $opt->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3 d-flex justify-content-end">
        @if($options instanceof \Illuminate\Pagination\AbstractPaginator)
            {{ $options->links('pagination::bootstrap-5') }}
        @endif
    </div>

    <a href="{{ route('manage-categories.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
