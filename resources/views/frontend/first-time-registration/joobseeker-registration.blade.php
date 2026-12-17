<style>
 input[type="file"] {
    padding: 14px 10px !important;
}

</style>
@extends('frontend.layouts.master')
@section('title', __('Jobseeker Profile'))
@section('content')
<section class="jobseeker-profile-section p-t-50 p-b-80">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="jobseeker-profile-wrapper">
                    <div class="row">
                        <div class="col-12">
                            <div class="section-title-v3 color-dark m-b-40">
                                <h3>{{ __('Update Jobseeker Profile') }}</h3>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('college-student-form-store') }}" class="user-form p-0" enctype="multipart/form-data" novalidate>
                        @csrf
                        <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Professional Details -->
                        <h4>{{ __('Professional Details') }}</h4>
                        <div class="row mb-4">
                            @foreach ([
                                'highest_qualification' => 'Highest Qualification',
                                'graduation_year' => 'Year of Graduation',
                                'university' => 'University/Institute Name',
                                'specialization' => 'Specialization / Stream',
                                'work_experience' => 'Total Work Experience',
                                'current_job_title' => 'Current Job Title',
                                'current_company' => 'Current Company',
                                'preferred_job_roles' => 'Preferred Job Role(s)',
                                'preferred_industry' => 'Preferred Industry / Sector',
                                'preferred_locations' => 'Preferred Work Location(s)'
                            ] as $name => $label)
                                <div class="col-sm-6 mb-3">
                                    <label for="{{ $name }}">{{ __($label) }}</label>
                                    <input type="{{ $name === 'graduation_year' ? 'number' : 'text' }}" class="form-control" name="{{ $name }}" id="{{ $name }}" value="{{ old($name) }}" placeholder="{{ __($label) }}" {{ in_array($name, ['current_job_title', 'current_company']) ? '' : 'required' }}>
                                    @error($name)
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endforeach

                            <!-- Employment Status -->
                            <div class="col-sm-6 mb-3">
                                <label for="employment_status">{{ __('Current Employment Status') }}</label>
                                <select class="form-control" name="employment_status" id="employment_status" required>
                                    <option value="" disabled {{ old('employment_status') ? '' : 'selected' }}>{{ __('Select Status') }}</option>
                                    <option value="employed" {{ old('employment_status') == 'employed' ? 'selected' : '' }}>{{ __('Employed') }}</option>
                                    <option value="unemployed" {{ old('employment_status') == 'unemployed' ? 'selected' : '' }}>{{ __('Unemployed') }}</option>
                                    <option value="fresher" {{ old('employment_status') == 'fresher' ? 'selected' : '' }}>{{ __('Fresher') }}</option>
                                </select>
                                @error('employment_status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Skillset -->
                        <h4>{{ __('Skillset') }}</h4>
                        <div class="row mb-4">
                            <div class="col-sm-6 mb-3">
                               <label for="key_skills">{{ __('Key Skills') }}</label>
                                <div class="select2-wrapper">
                                    <select class="form-control select2" name="key_skills[]" id="key_skills" multiple>
                                        @foreach ($skills as $skill)
                                            <option value="{{ $skill['name'] }}" {{ collect(old('key_skills'))->contains($skill['name']) ? 'selected' : '' }}>
                                                {{ $skill['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <small>{{ __('Type or select multiple skills') }}</small>
                                @error('key_skills') 
                                    <span class="text-danger">{{ $message }}</span> 
                                @enderror
                            </div>

                            <div class="col-sm-6 mb-3">
                                <label for="languages_known">{{ __('Languages Known') }}</label>
                                <input type="text" class="form-control" name="languages_known" id="languages_known" value="{{ old('languages_known') }}" placeholder="{{ __('Languages Known') }}" required>
                                <small>{{ __('Enter comma-separated languages') }}</small>
                                @error('languages_known')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="certifications">{{ __('Certifications') }}</label>
                                <textarea class="form-control" name="certifications" id="certifications" placeholder="{{ __('Certifications (if any)') }}">{{ old('certifications') }}</textarea>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="resume">{{ __('Resume Upload (PDF, DOC format)') }}</label>
                                <input type="file" class="form-control" name="resume" id="resume" accept=".pdf,.doc,.docx">
                                <small>{{ __('Upload PDF or DOC file') }}</small>
                                @error('resume')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Availability -->
                        <h4>{{ __('Availability') }}</h4>
                        <div class="row mb-4">
                            <div class="col-sm-6 mb-3">
                                <label for="willing_to_relocate">{{ __('Willing to Relocate') }}</label>
                                <select class="form-control" name="willing_to_relocate" id="willing_to_relocate" required>
                                    <option value="" disabled {{ old('willing_to_relocate') ? '' : 'selected' }}>{{ __('Select Option') }}</option>
                                    <option value="yes" {{ old('willing_to_relocate') == 'yes' ? 'selected' : '' }}>{{ __('Yes') }}</option>
                                    <option value="no" {{ old('willing_to_relocate') == 'no' ? 'selected' : '' }}>{{ __('No') }}</option>
                                </select>
                                @error('willing_to_relocate')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-sm-6 mb-3">
                                <label for="notice_period">{{ __('Notice Period') }}</label>
                                <select class="form-control" name="notice_period" id="notice_period" required>
                                    <option value="" disabled {{ old('notice_period') ? '' : 'selected' }}>{{ __('Select Notice Period') }}</option>
                                    <option value="immediate" {{ old('notice_period') == 'immediate' ? 'selected' : '' }}>{{ __('Immediate') }}</option>
                                    <option value="15_days" {{ old('notice_period') == '15_days' ? 'selected' : '' }}>{{ __('15 Days') }}</option>
                                    <option value="30_days" {{ old('notice_period') == '30_days' ? 'selected' : '' }}>{{ __('30 Days') }}</option>
                                    <option value="60_days" {{ old('notice_period') == '60_days' ? 'selected' : '' }}>{{ __('60 Days') }}</option>
                                    <option value="negotiable" {{ old('notice_period') == 'negotiable' ? 'selected' : '' }}>{{ __('Negotiable') }}</option>
                                </select>
                                @error('notice_period')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                           <div class="container mt-4">
    <h4>{{ __('Video Introduction') }}</h4>

    <div class="mt-4">
        <label class="form-label">Upload Your Introduction Video</label>
        <input
            type="file"
            name="videoadd"
            id="videoadd"
            class="form-control"
            accept="video/*">
        <small class="text-muted">Allowed: mp4, avi, mov, wmv | Max: 50MB</small>

        <div id="video-error" class="text-danger mt-2" style="display:none;"></div>
    </div>
</div>


                            <div class="col-sm-6 mb-3">
                                <label for="expected_salary">{{ __('Expected Salary (optional)') }}</label>
                                <input type="text" class="form-control" name="expected_salary" id="expected_salary" value="{{ old('expected_salary') }}" placeholder="{{ __('Expected Salary (optional)') }}">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-12 text-align-center text-align-md-end">
                            <button class="template-btn w-auto d-inline-block" type="submit">{{ __('Update Profile') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('css')
<link href="{{ static_asset('frontend/css/jsdelivr.select2.min.css') }}" rel="stylesheet">

@endpush

@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ static_asset('frontend/js/jsdelivr-select2.min.js') }}"></script>
<script>
   $(document).ready(function () {
        $('#key_skills').select2({
            placeholder: "{{ __('Select or type skills') }}",
            tags: true,
            tokenSeparators: [',', ' '],
            width: '100%',
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const errorField = document.querySelector('.text-danger');
        if (errorField) {
            errorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>

<script>
document.getElementById('videoadd').addEventListener('change', function() {
    const file = this.files[0];
    const errorDiv = document.getElementById('video-error');
    errorDiv.style.display = 'none';
    errorDiv.textContent = '';

    if (file) {
        const allowedExtensions = ['mp4', 'avi', 'mov', 'wmv'];
        const fileSizeMB = file.size / 1024 / 1024; // size in MB
        const extension = file.name.split('.').pop().toLowerCase();

        // Validate extension
        if (!allowedExtensions.includes(extension)) {
            errorDiv.textContent = "Only MP4, AVI, MOV, WMV formats are allowed.";
            errorDiv.style.display = 'block';
            this.value = ''; // clear input
            return;
        }

        // Validate size (50 MB max)
        if (fileSizeMB > 50) {
            errorDiv.textContent = "The file size must not exceed 50 MB.it large";
            errorDiv.style.display = 'block';
            this.value = ''; // clear input
            return;
        }
    }
});
</script>

@endpush
