@extends('backend.layouts.master')
@section('title', __('Edit Subject'))
@section('content')
    <section class="oftions">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="section-title">{{__('Edit Subject') }}</h3>
                    <div class="bg-white redious-border p-20 p-sm-30">
                        <div class="row">
                            @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form action="{{ route('class-subjects.update', $classSubject) }}" method="POST">
    @csrf @method('PUT')

    <label>Classroom:</label>
    <select name="classroom_id" required>
        @foreach ($classrooms as $classroom)
            <option value="{{ $classroom->id }}" {{ $classroom->id == $classSubject->classroom_id ? 'selected' : '' }}>
                {{ $classroom->name }}
            </option>
        @endforeach
    </select>

    <label>Subject Name:</label>
    <input type="text" name="name" value="{{ $classSubject->name }}" required>


    <button type="submit"  class="btn sg-btn-primary">Update</button>
</form>


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('backend.common.gallery-modal')
    <!-- End Oftions Section -->
@endsection
@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
@endpush
@push('js_asset')
    <!--====== media.js ======-->
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
@endpush
@push('js')
    <script src="{{ static_asset('admin/js/media.js') }}"></script>
@endpush
