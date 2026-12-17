@extends('backend.layouts.companymaster')
@section('title', __('categories'))

@section('content')
<div class="container">
    <h2>Edit Category</h2>

    <form action="{{ route('company.manage-sub-categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach ($mainCategories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $category->category_id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name">Category Name</label>
            <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" class="form-control">{{ $category->description }}</textarea>
        </div>

        

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('company.manage-categories.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
