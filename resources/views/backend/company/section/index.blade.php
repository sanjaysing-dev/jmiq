@extends('backend.layouts.master')
@section('title', 'Sections for ' . $sections->title)

@section('content')
<div class="container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Sections for: {{ $sections->title }}</h3>
        <a href="{{ route('company.quiz.index') }}" class="btn btn-outline-secondary">← Back to Quiz</a>
    </div>

    <!-- Add Section -->
    <a href="{{ route('company.quiz-section.create', ['quiz_id' => $sections->id]) }}" class="btn btn-primary mb-3">
        ➕ Add New Section
    </a>

    <!-- Sections List -->
      @if($sections->sections->count())
        <ul class="list-group">
            @foreach($sections->sections as $section)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $section->title }}</strong> – {{ $section->duration }} mins
                    </div>

                    <div class="btn-group" role="group">
                        <a href="{{ route('company.question.index', ['section_id' => $section->id]) }}" class="btn btn-sm btn-secondary">Manage Questions</a>
                        <a href="{{ route('company.quiz-section.edit', ['section_id' => $section->id]) }}" class="btn btn-sm btn-warning">Edit</a>                       
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $section->id }})">Delete</button>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p>No sections yet.</p>
    @endif
    
</div>
@endsection
@push('js')
<script>
    function confirmDelete(sectionId) {
        if (!confirm('Are you sure you want to delete this section?')) {
            return;
        }

        $.ajax({
            url: '{{ url("/company/quiz-section/delete") }}/' + sectionId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                toastr.success(response.success); // show toaster
                setTimeout(function () {
                    window.location.href = response.route;
                }, 1000);
            },
            error: function (xhr) {
                toastr.error('Something went wrong. Please try again.');
            }
        });
    }
</script>
@endpush
