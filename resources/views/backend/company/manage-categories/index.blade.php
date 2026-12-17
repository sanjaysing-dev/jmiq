@extends('backend.layouts.companymaster')
@section('title', __('categories'))

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Manage Categories</h2>
        <div>
            
            <a href="{{ route('company.manage-categories.create') }}" class="btn btn-primary me-2">
                <i class="bi bi-plus-circle"></i> Add Category
            </a>
            <a href="{{ route('company.manage-sub-categories.index') }}" class="btn btn-primary me-2">
                <i class="bi bi-plus-circle"></i> Sub Category List
            </a>
             <a href="{{ route('company.technologies.index') }}" class="btn btn-primary me-2">
                <i class="bi bi-plus-circle"></i> Add Technology
            </a>
            <a href="{{ route('company.manage-questions.create') }}" class="btn btn-primary me-2">
                <i class="bi bi-plus-square"></i> Add Questions
            </a>
             </a>
            <a href="{{ route('company.manage-questions.index') }}" class="btn btn-primary me-2">
                <i class="bi bi-plus-square"></i> Questions List
            </a>
             <a href="{{ route('company.manage-question-options.index') }}" class="btn btn-primary me-2">
                <i class="bi bi-plus-square"></i> Questions Option List
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description }}</td>
                            <td>
                                <a href="{{ route('company.manage-categories.edit', $category->id) }}" 
                                   class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('company.manage-categories.destroy', $category->id) }}" 
                                      method="POST" class="d-inline">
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
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">No Categories Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-3 d-flex justify-content-center">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
    <a href="{{ route('company.dotest.all') }}" class="btn btn-secondary">Back</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(button) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action will permanently delete this category.",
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
