@extends('backend.layouts.companymaster')
@section('title', __('Edit Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Test') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('company.quiz.update', $quiz->id) }}" method="POST" class="form" novalidate>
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
                                <label for="title" class="form-label">{{ __('Test Title') }}</label>
                                <input type="text" id="title" name="title" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Title') }}" value="{{ old('title', $quiz->title) }}" required>
                            </div>

                            <!-- Description -->
                            <div class="col-lg-12 mb-4">
                                <label for="description" class="form-label">{{ __('Description') }}</label>
                                <textarea name="description" id="description" class="form-control rounded-2" rows="4" required>{{ old('description', $quiz->description) }}</textarea>
                            </div>

                            <!-- Start Time -->
                            <div class="col-lg-6 mb-4">
                                <label for="starts_at" class="form-label">{{ __('Start Time') }}</label>
                                <input type="datetime-local" name="starts_at" id="starts_at" class="form-control rounded-2"
                                    value="{{ old('starts_at', \Carbon\Carbon::parse($quiz->starts_at)->format('Y-m-d\TH:i')) }}" required>
                                     <span class="text-danger starts_at_error"></span>
                            </div>

                            <!-- End Time -->
                            <div class="col-lg-6 mb-4">
                                <label for="ends_at" class="form-label">{{ __('End Time') }}</label>
                                <input type="datetime-local" name="ends_at" id="ends_at" class="form-control rounded-2"
                                    value="{{ old('ends_at', \Carbon\Carbon::parse($quiz->ends_at)->format('Y-m-d\TH:i')) }}" required>
                                    <span class="text-danger ends_at_error"></span>
                            </div>

                            <!-- Audience -->                            

                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <a href="{{route('company.quiz.index')}}" class="btn btn-secondary lt-space">{{ __('Cancel') }}</a>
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
