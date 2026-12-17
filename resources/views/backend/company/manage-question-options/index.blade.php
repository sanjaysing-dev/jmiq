@extends('backend.layouts.companymaster')
@section('title', __('Manage Questions Options'))

@section('content')
<div class="container">
    <h2>Manage Question Options</h2>
  

    <a href="{{ route('company.manage-question-options.create') }}" class="btn btn-primary mb-3">Add Option</a>
    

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
                    <a href="{{ route('company.manage-question-options.edit', $opt->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('company.manage-question-options.destroy', $opt->id) }}" method="POST" style="display:inline;">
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
    {{-- Pagination --}}
   <div class="mt-3 d-flex justify-content-end">
    {{ $options->links('pagination::bootstrap-5') }}
</div>
 <a href="{{ route('company.manage-categories.index') }}" class="btn btn-secondary">Back</a>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(button) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action will permanently delete this option.",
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
