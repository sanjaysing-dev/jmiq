@extends('backend.layouts.companymaster')
@section('title', __('categories'))

@section('content')
<div class="container">
    <h2>Add New Category</h2>

    <form action="{{ route('company.manage-categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name">Category Name</label>
            <input type="text" name="name" class="form-control" required>
            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

    

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('company.manage-categories.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
