@extends('frontend.layouts.master')
@section('title', 'Add Subject-wise Marks')

@section('content')
<link rel="stylesheet" href="{{ static_asset('frontend/css/marks-create.css') }}?v={{ time() }}">
<div>
    <div class="row">
        {{-- Sidebar (only for non-jobseekers) --}}
        <div class="col-2">
            @if(auth()->user()->education != 'jobseeker')
            <div class="col-lg-2 col-md-3 mb-4 mb-md-0">
                @include('frontend.profile.new-sidebar')
            </div>
        @endif
        </div>

        {{-- Main Content --}}
        <div class="{{ auth()->user()->education != 'jobseeker' ? 'col-lg-10 col-md-9' : 'col-12' }}">
            <div class="row justify-content-center _markscreate">
                <div class="col-md-10 col-lg-8">
                    <div class="card shadow rounded-4">
                        <div class="card-body px-5 py-4">
                            <h3 class="card-title text-center mb-4 fw-bold">Add Subject-wise Marks</h3>

                            {{-- Validation Errors --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Add Marks Form --}}
                            <form method="POST" action="{{ route('marks.store') }}">
                                @csrf

                                {{-- Select Class --}}
                                <div class="mb-4">
                                    <label for="classroom_id" class="form-label fw-semibold">Select Class</label>
                                    <select name="classroom_id" id="classroom_id" class="form-control" required>
                                        <option value="">Choose Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Subject Input Fields (Dynamic) --}}
                                <div id="subjects-container" class="row g-3"></div>

                                {{-- Buttons --}}
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary px-4 rounded-3">Submit Marks</button>
                                    <a href="{{ route('marks') }}" class="btn btn-secondary ms-2 px-4 rounded-3">Cancel</a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div> {{-- main content col --}}
    </div> {{-- row --}}
</div> {{-- container --}}
@endsection

@push('js')
<script>
    // Pass endpoint config to JS
    window.subjectLoadConfig = {
        endpoint: '/get-subjects' 
    };
</script>

<script src="{{ static_asset('frontend/js/load_subjects.js') }}"></script>
@endpush
