@extends('backend.layouts.companymaster')
@section('title', __('Manage Questions'))

@section('content')
<div class="container">
    <h2>Manage Questions</h2>
    <a href="{{ route('company.manage-questions.create') }}" class="btn btn-primary mb-3">Add Question</a>
    <a href="{{ route('company.manage-question-options.index') }}" class="btn btn-primary mb-3">Question Options</a>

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
                    <a href="{{ route('company.manage-questions.edit', $q->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('company.manage-questions.destroy', $q->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" 
                                class="btn btn-danger btn-sm"
                                onclick="confirmDelete(this)">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
  
            <a href="{{ route('company.manage-categories.index') }}" class="btn btn-secondary">Back</a>

</div>
  {{-- Pagination --}}
  <div class="mt-3 d-flex justify-content-center">
    {{ $questions->links('pagination::bootstrap-5') }}
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(button) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action will permanently delete this question.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            button.closest('form').submit();
        } 
    });
}
</script>
@endsection
