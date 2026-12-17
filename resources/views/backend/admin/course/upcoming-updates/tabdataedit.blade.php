@extends('backend.layouts.master')
@section('title', __('upcomingupdates_details'))

@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">Edit Upcoming Update Details</h3>
                <div class="bg-white redious-border p-20 p-sm-30">

                    <form action="{{ route('tabdata.update', $data->id) }}" method="POST" enctype="multipart/form-data" id="upcomingUpdatesForm">
                        @csrf
                        @method('PUT')

                        <div class="row gx-20">
                            <input type="hidden" name="course_id" value="{{ $data->course_id }}">

                               <div class="col-12">
                        <div class="mb-4">
                            <label class="form-label">{{ __('Tab Name') }}</label>
                            <input type="text"
                                   name="tab_name"
                                    value="{{ old('tab_name', $data->tab_name) }}"
                                   class="form-control rounded-2 @error('tab_name', 'tabl') is-invalid @enderror"
                                   placeholder="{{ __('enter_name') }}">
                            @error('tab_name', 'tabl')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                            {{-- Title --}}
                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="form-label">{{ __('title') }}</label>
                                    <input type="text"
                                        name="title"
                                        value="{{ old('title', $data->title) }}"
                                        class="form-control rounded-2 @error('title', 'tabl') is-invalid @enderror"
                                        placeholder="{{ __('enter_title') }}">
                                    @error('title', 'tabl')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <div class="editor-wrapper mb-4">
                                    <label for="description" class="form-label">{{ __('description') }}</label>
                                    <textarea class="summernote @error('description', 'tabl') is-invalid @enderror"
                                        id="description"
                                        name="description">{{ old('description', $data->description) }}</textarea>
                                    @error('description', 'tabl')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                           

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

@endsection
