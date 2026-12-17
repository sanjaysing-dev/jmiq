@extends('backend.layouts.master')
@section('title', __('Create New Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Create New Test') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('category-test.store') }}" method="POST" class="form" novalidate>
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row gx-20 add-coupon">
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="category" class="form-label">{{ __('Category') }}</label>

                                    <!-- ✅ Enhanced searchable select -->
                                    <select name="category" id="category" class="form-control rounded-2 category-select" required>
                                        <option value="">{{ __('Select Category') }}</option>
                                        @foreach(App\Models\CategoryAllTest::orderBy('name')->get() as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>

                                    <div class="nk-block-des text-danger">
                                        <p class="category_error text-danger"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Title -->
                            <div class="col-lg-12 mb-4">
                                <label for="title" class="form-label">{{ __('Test Title') }}</label>
                                <input type="text" id="title" name="title" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Title') }}" value="{{ old('title') }}" required>
                                <span class="text-danger title_error"></span>
                            </div>

                            <!-- Description -->
                            <div class="col-lg-12 mb-4">
                                <label for="description" class="form-label">{{ __('Description') }}</label>
                                <textarea name="description" id="description" class="form-control rounded-2" rows="4" required>{{ old('description') }}</textarea>
                                <span class="text-danger description_error"></span>
                            </div>

                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn sg-btn-primary">{{ __('Submit') }}</button>
                                @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('css_asset')
    {{-- ✅ Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('js_asset')
    {{-- ✅ Select2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        // ✅ Initialize Select2
        $('#category').select2({
            placeholder: "Select Category",
            allowClear: true,
            width: '100%',
            dropdownAutoWidth: true
        });

        // ✅ Limit dropdown height (scrollable)
        $('.select2-results__options').css({
            'max-height': '250px',
            'overflow-y': 'auto'
        });
    });
</script>
@endpush
