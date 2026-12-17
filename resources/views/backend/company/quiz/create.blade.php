@extends('backend.layouts.companymaster')
@section('title', __('Create New Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Create New Test') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('company.quiz.store') }}" method="POST" class="form" novalidate>
                        @csrf
                        <input type="hidden" name="company_id" value="{{$company_id}}">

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

                    
                            <!-- Start Time -->
                            <div class="col-lg-6 mb-4">
                                <label for="starts_at" class="form-label">{{ __('Start Time') }}</label>
                                <input type="datetime-local" name="starts_at" id="starts_at" class="form-control rounded-2"
                                    value="{{ old('starts_at') }}" required>
                                     <span class="text-danger starts_at_error"></span>
                            </div>

                            <!-- End Time -->
                            <div class="col-lg-6 mb-4">
                                <label for="ends_at" class="form-label">{{ __('End Time') }}</label>
                                <input type="datetime-local" name="ends_at" id="ends_at" class="form-control rounded-2"
                                    value="{{ old('ends_at') }}" required>
                                      <span class="text-danger ends_at_error"></span>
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
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
@endpush
@push('js_asset')
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
@endpush
@push('js')
    <script src="{{ static_asset('admin/js/media.js') }}"></script>

@endpush
