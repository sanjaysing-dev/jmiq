@extends('backend.layouts.companymaster')
@section('title', __('categories'))

@section('content')
<div class="container">
    <h2>Add New Sub Category</h2>

    <form action="{{ route('company.manage-sub-categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name">Sub Category Name</label>
            <input type="text" name="name" class="form-control" required>
            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

    

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('company.manage-sub-categories.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
