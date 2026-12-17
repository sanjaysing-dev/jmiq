@extends('frontend.layouts.master')
@section('title', __('Skill Development Courses'))

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                <!-- Category Dropdown -->
                <select id="categoryFilter" class="form-select w-auto">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->title }}">{{ $cat->title }}</option>
                    @endforeach
                </select>

                <!-- Search Field -->
                <input type="text" id="searchBox" class="form-control w-50" placeholder="{{ __('Search for courses...') }}">

                <!-- Search Button -->
                <button class="btn btn-primary" id="searchBtn">
                    <i class="fas fa-search"></i> {{ __('Search') }}
                </button>
            </div>
        </div>

        <!-- Course Table -->
        <div class="table-responsive">
            <table class="table table-bordered" id="courseTable">
                <thead>
                    <tr>
                        <th>{{ __('Thumbnail') }}</th>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($skills as $skill)
                        <tr>
                            <td><img src="{{ asset('storage/' . $skill->thumbnail) }}" width="100" /></td>
                            <td>{{ $skill->title }}</td>
                            <td>{{ $skill->category->title ?? '-' }}</td>
                            <td>₹{{ number_format($skill->price) }}</td>
                            <td>{{ __('View') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@push('js')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        const table = $('#courseTable').DataTable({
            "paging": true,
            "info": false
        });

        // Search functionality
        $('#searchBtn').on('click', function () {
            table.search($('#searchBox').val()).draw();
        });

        // Filter by category
        $('#categoryFilter').on('change', function () {
            let selectedCategory = $(this).val();
            table.column(2).search(selectedCategory).draw();
        });
    });
</script>
@endpush
