@extends('backend.layouts.companymaster')
@section('title', __('Create New Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Create New Technology') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('company.technologies.store') }}" method="POST" class="form" novalidate>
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
                            
                            <!-- Title -->
                            <div class="col-lg-12 mb-4">
                                <label for="title" class="form-label">{{ __('Name') }}</label>
                                <input type="text" id="title" name="name" class="form-control rounded-2"
                                    placeholder="{{ __('Enter name') }}" value="{{ old('name') }}" required>
                                   <span class="text-danger name_error"></span>
                            </div>

                    
                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-between align-items-center mt-4 w-100">
                                <a href="{{ url()->previous() }}" class="btn btn-danger">
                                    ← Back
                                </a>

                                <div class="d-flex">
                                    <button type="submit" class="btn sg-btn-primary me-2">{{ __('Submit') }}</button>
                                    @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
                                </div>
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
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
@endpush
@push('js')
    <script src="{{ static_asset('admin/js/media.js') }}"></script>

@endpush
