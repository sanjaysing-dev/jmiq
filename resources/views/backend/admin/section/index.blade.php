@extends('backend.layouts.master')
@section('title', 'Sections for ' . $test->title)

@section('content')
<div class="container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Sections for: {{ $test->title }}</h3>
        <a href="{{ route('test.index') }}" class="btn btn-outline-secondary">← Back to Tests</a>
    </div>

    <!-- Add Section -->
    <a href="{{ route('sections.create', ['test' => $test->id]) }}" class="btn btn-primary mb-3">
        ➕ Add New Section
    </a>

    <!-- Sections List -->
    @if($test->sections->count())
        <ul class="list-group">
            @foreach($test->sections as $section)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $section->title }}</strong> – {{ $section->duration }} mins
                    </div>

                    <div class="btn-group" role="group">
                        <a href="{{ route('question.index', $section->id) }}" class="btn btn-sm btn-secondary">Manage Questions</a>
                        <a href="{{ route('testsections.edit', $section->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p>No sections yet.</p>
    @endif
</div>
@endsection
