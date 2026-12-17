@extends('backend.layouts.companymaster')
@section('title', __('Edit Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Technology') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('company.technologies.update', $technology->id) }}" method="POST" class="form" novalidate>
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
                              
                            <!-- Title -->
                            <div class="col-lg-12 mb-4">
                                <label for="title" class="form-label">{{ __('Name') }}</label>
                                <input type="text" id="name" name="name" class="form-control rounded-2"
                                    placeholder="{{ __('Enter name') }}" value="{{ old('name', $technology->name) }}" required>
                                     <span class="text-danger name_error"></span>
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
