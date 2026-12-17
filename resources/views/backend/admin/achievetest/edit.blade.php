@extends('backend.layouts.master')
@section('title', __('Edit Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Test') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('category-test.update', $categoryTest->id) }}" method="POST" class="form" novalidate>
                        @csrf
                        @method('PUT')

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
    <label for="category_id" class="form-label">{{ __('Category') }}</label>
    <select id="category" class="form-control rounded-2" disabled>
        @foreach(App\Models\CategoryAllTest::orderBy('name')->get() as $cat)
            <option value="{{ $cat->id }}"
                {{ (old('category', $categoryTest->category ?? '') == $cat->id) ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
     <input type="hidden" name="category"
        value="{{ old('category', $categoryTest->category ?? '') }}">

    <div class="nk-block-des text-danger">
        <p class="category_error error"></p>
    </div>
</div>

                            </div>
                            <!-- Title -->
                            <div class="col-lg-12 mb-4">
                                <label for="title" class="form-label">{{ __('Test Title') }}</label>
                                <input type="text" id="title" name="title" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Title') }}" value="{{ old('title', $categoryTest->title) }}" required>
                            </div>

                            <!-- Description -->
                            <div class="col-lg-12 mb-4">
                                <label for="description" class="form-label">{{ __('Description') }}</label>
                                <textarea name="description" id="description" class="form-control rounded-2" rows="4" required>{{ old('description', $categoryTest->description) }}</textarea>
                            </div>

                          
                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn sg-btn-primary">{{ __('Update') }}</button>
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
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
@endpush
@push('js_asset')
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
@endpush
@push('js')
    <script src="{{ static_asset('admin/js/media.js') }}"></script>
@endpush
