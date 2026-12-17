
@extends('backend.layouts.master')
@section('title', 'Add New Job')

@section('content')
<div class="container">
    <h3>Add New Job</h3>
    <form method="POST" action="{{ route('jobs.store') }}">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Job Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" placeholder="Enter job title" value="{{ old('title') }}">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Job Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" rows="5" placeholder="Describe the job responsibilities and requirements">{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
    <label for="company_name" class="form-label">Company Name</label>
    <select class="form-control" name="company_name" id="company_name">
         <option value="">Select Any One </option>
        @foreach($cDetails as $company)
            <option value="{{ $company->company_name }}" {{ old('company_name') == $company->company_name ? 'selected' : '' }}>
    {{ $company->company_name }}
</option>
        @endforeach
    </select>
    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>


        <div class="mb-3"> 
            <label for="job_type" class="form-label">Job Type</label>
            <select name="job_type" id="job_type" class="form-select @error('job_type') is-invalid @enderror">
                <option value="">-- Select Type --</option>
                <option value="Full-time" {{ old('job_type') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                <option value="Part-time" {{ old('job_type') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                <option value="Intern" {{ old('job_type') == 'Intern' ? 'selected' : '' }}>Intern</option>
            </select>
            @error('job_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="salary_range" class="form-label">Salary Range</label>
            <input type="text" class="form-control @error('salary_range') is-invalid @enderror" name="salary_range" id="salary_range" placeholder="e.g. 30K–50K per month" value="{{ old('salary_range') }}">
            @error('salary_range')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control @error('location') is-invalid @enderror" name="location" id="location" placeholder="Enter location" value="{{ old('location') }}">
            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="industry" class="form-label">Industry</label>
            <select name="industry" id="industry" class="form-select @error('industry') is-invalid @enderror">
                <option value="">Select Industry</option>
                @foreach($industries as $industry)
        <option value="{{ $industry->id }}" {{ old('industry') == $industry->name ? 'selected' : '' }}>
            {{ $industry->name }}
        </option>
    @endforeach
            </select>
            @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="experience_required" class="form-label">Experience Required</label>
            <input type="text" class="form-control @error('experience_required') is-invalid @enderror" name="experience_required" id="experience_required" placeholder="e.g. 1-3 years" value="{{ old('experience_required') }}">
            @error('experience_required')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="application_deadline" class="form-label">Application Deadline</label>
            <input type="date" class="form-control @error('application_deadline') is-invalid @enderror" name="application_deadline" id="application_deadline" value="{{ old('application_deadline') }}">
            @error('application_deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="contact" class="form-label">Contact Email / Apply URL</label>
            <input type="text" class="form-control @error('contact') is-invalid @enderror" name="contact" id="contact" placeholder="Enter email or URL" value="{{ old('contact') }}">
            @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="instruction" class="form-label">Job Instruction</label>
            <textarea  name="instruction" class="form-control"  id="instruction" rows="5" placeholder="add instruction">{{ old('instruction') }}</textarea>
        </div>

        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ old('status', true) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Active</label>
        </div>


        <button type="submit" class="btn btn-success">Create Job</button>
    </form>
</div>
@endsection
