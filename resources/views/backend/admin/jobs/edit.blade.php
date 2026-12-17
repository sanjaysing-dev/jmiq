@extends('backend.layouts.master')
@section('title', 'Edit Job')

@section('content')
<div class="container">
    <h3>Edit Job</h3>

    <form method="POST" action="{{ route('jobs.update', $job->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Job Title</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $job->title) }}" placeholder="Enter job title">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Job Description</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5"
                      placeholder="Describe the job">{{ old('description', $job->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

      <div class="mb-3">
    <label for="company_name" class="form-label">Company Name</label>
    <select class="form-control @error('company_name') is-invalid @enderror" name="company_name" id="company_name">
        <option value="">Select Company</option>
        @foreach($cDetails as $company)
           <option value="{{ $company->company_name }}"
    {{ old('company_name', $job->company_name ?? '') == $company->company_name ? 'selected' : '' }}>
    {{ $company->company_name }}
</option>

        @endforeach
    </select>
    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>


        <div class="mb-3">
            <label for="job_type" class="form-label">Job Type</label>
            <select name="job_type" class="form-select @error('job_type') is-invalid @enderror">
                <option value="">-- Select Type --</option>
                @foreach(['Full-time', 'Part-time', 'Intern'] as $type)
                    <option value="{{ $type }}" {{ old('job_type', $job->job_type) == $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
            @error('job_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="salary_range" class="form-label">Salary Range</label>
            <input type="text" name="salary_range" class="form-control @error('salary_range') is-invalid @enderror"
                   value="{{ old('salary_range', $job->salary_range) }}" placeholder="e.g. 30K–50K">
            @error('salary_range')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                   value="{{ old('location', $job->location) }}" placeholder="Location">
            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="industry" class="form-label">Industry</label>
            <select name="industry" class="form-select @error('industry') is-invalid @enderror">
                <option value="">Select Industry</option>
                @foreach($industries as $industry)
                    <option value="{{ $industry->id }}"
                        {{ old('industry', $job->industry) == $industry->id ? 'selected' : '' }}>
                        {{ $industry->name }}
                    </option>
                @endforeach
            </select>
            @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="experience_required" class="form-label">Experience Required</label>
            <input type="text" name="experience_required" class="form-control @error('experience_required') is-invalid @enderror"
                   value="{{ old('experience_required', $job->experience_required) }}" placeholder="e.g. 1-3 years">
            @error('experience_required')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="application_deadline" class="form-label">Application Deadline</label>
            <input type="date" name="application_deadline" class="form-control @error('application_deadline') is-invalid @enderror"
                   value="{{ old('application_deadline', $job->application_deadline ? $job->application_deadline : '') }}">
            @error('application_deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="contact" class="form-label">Contact Email / Apply URL</label>
            <input type="text" name="contact" class="form-control @error('contact') is-invalid @enderror"
                   value="{{ old('contact', $job->contact) }}" placeholder="Enter email or URL">
            @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="instruction" class="form-label">Job Instruction</label>
            <textarea  name="instruction" class="form-control" id="instruction" rows="5" placeholder="add instruction">{{ old('instruction', $job->instruction) }}</textarea>
        </div>

        <div class="form-check form-switch mb-3">
            <input type="checkbox" class="form-check-input" name="status" id="status" value="1"
                {{ old('status', $job->status) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Active</label>
        </div>

        <button type="submit" class="btn btn-primary">Update Job</button>
    </form>
</div>
@endsection
