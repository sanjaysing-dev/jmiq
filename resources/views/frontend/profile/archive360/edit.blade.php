@extends('frontend.layouts.master')
@section('title', 'Edit Marks')

@section('content')
<link rel="stylesheet" href="{{ static_asset('frontend/css/marks-edit.css') }}?v={{ time() }}">
<div>
    <div class="row">
        
      <div class="col-2">
        @if(auth()->user()->education != 'jobseeker')
            <div class="col-lg-2 col-md-3 mb-4 mb-md-0">
                @include('frontend.profile.new-sidebar')
            </div>
        @endif
       </div>
        {{-- Main Content --}}
        <div class="{{ auth()->user()->education != 'jobseeker' ? 'col-lg-10 col-md-9' : 'col-12' }}">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="card shadow">
                        <div class="card-body">
                            <h3 class="text-center mb-4">
                                Edit Marks for <strong>{{ $classroom->name }}</strong>
                            </h3>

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

                            {{-- Edit Marks Form --}}
                            <form method="POST" action="{{ route('marks.update', $classroom->id) }}">
                                @csrf
                                @method('PUT')

                                @foreach($subjects as $index => $subject)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">{{ $subject->name }}</label>
                                        
                                        {{-- Hidden subject ID field --}}
                                        <input type="hidden" 
                                               name="marks[{{ $index }}][subject_id]" 
                                               value="{{ old('marks.' . $index . '.subject_id', $subject->id) }}">

                                        {{-- Mark input --}}
                                        <input type="number"
                                               class="form-control rounded-3 shadow-sm"
                                               name="marks[{{ $index }}][mark]"
                                               value="{{ old('marks.' . $index . '.mark', $marks[$subject->id]->mark ?? '') }}"
                                               placeholder="Enter mark for {{ $subject->name }}"
                                               min="0" max="100"
                                               required>
                                    </div>
                                @endforeach

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary px-4">Update</button>
                                    <a href="{{ route('marks') }}" class="btn btn-secondary ms-2">Cancel</a>
                                </div>
                            </form>

                        </div> 
                    </div> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection
