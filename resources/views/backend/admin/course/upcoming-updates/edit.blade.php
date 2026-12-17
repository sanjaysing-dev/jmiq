@extends('backend.layouts.master')
@section('title', __('upcomingupdates_details'))

@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">Edit Upcoming Update Details</h3>
                <div class="bg-white redious-border p-20 p-sm-30">

                    <form action="{{ route('upcoming-updates.update', $data->id) }}" method="POST" enctype="multipart/form-data" id="upcomingUpdatesForm">
                        @csrf
                        @method('PUT')

                        <div class="row gx-20">
                            <input type="hidden" name="course_id" value="{{ $data->course_id }}">

                            {{-- Title --}}
                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="form-label">{{ __('title') }}</label>
                                    <input type="text"
                                        name="title"
                                        value="{{ old('title', $data->title) }}"
                                        class="form-control rounded-2 @error('title', 'upcomingl') is-invalid @enderror"
                                        placeholder="{{ __('enter_title') }}">
                                    @error('title', 'upcomingl')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <div class="editor-wrapper mb-4">
                                    <label for="description" class="form-label">{{ __('description') }}</label>
                                    <textarea class="summernote @error('description', 'upcomingl') is-invalid @enderror"
                                        id="description"
                                        name="description">{{ old('description', $data->description) }}</textarea>
                                    @error('description', 'upcomingl')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                           

                            @include('backend.common.media-input', [
                                        'title' => 'Image',
                                        'name' => 'image_media_id',
                                        'col' => 'col-12',
                                        'size' => '(402x248)',
                                        'image' => old('image_media_id', $data->image_media_id),
                                        'label' => __('Image'),
                                        'edit' => $data,
                                        'image_object' => $data->image,
                                        'media_id' => $data->image_media_id,
                                    ])
                           

                            {{-- Buttons --}}
                            <div class="text-end">
                                <button type="submit" class="btn sg-btn-primary">{{ __('save') }}</button>
                                @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>


    @include('backend.common.delete-script')
    @include('backend.common.gallery-modal')
      @push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
@endpush
@push('js_asset')
    <!--====== media.js ======-->
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/moment.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/axios.min.js') }}"></script>
@endpush
@push('js')
    <script src="{{ static_asset('admin/js/media.js?ver=1.0.0') }}"></script>
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
    @endpush
@endsection
