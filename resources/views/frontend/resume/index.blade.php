@extends('frontend.layouts.master')
@section('title', 'Available Tests')
@section('content')

<link rel="stylesheet" href="{{ static_asset('frontend/css/resume-templateindex.css') }}">
<section class="py-5 {{ auth()->user()->education == 'jobseeker' ? 'container py-4' : '' }}">
    <div class="container-fluid">
        <div class="row">
           

            <div class="col-md-10 mx-auto">
                <h4 class="mb-4">Resume Templates</h4>
                <div class="row mobres">
                    @if($showFormModal)
                    <div style="background: #ffdddd; border:1px solid #cc0000; padding:15px; margin-bottom:20px;">
        <marquee behavior="scroll" direction="left" scrollamount="6" style="color:red; font-weight:bold; font-size:16px;">
            ⚠️ Please complete your profile before generating resume! 
            Without completing these fields, you cannot see your resume. 
            If you closed the form, please refresh this page to continue filling your profile.
        </marquee>
    </div>
    @endif
                   
                    @foreach ($resume as $res)
                        <div class="{{ auth()->user()->education == 'jobseeker' ? 'col-12 col-sm-6 col-md-4 _resume' : 'col-12 col-sm-6 col-md-6 col-lg-6 mb-4' }}">
                            <div class="course-item course-progress">
                                <div class="resume-preview-wrapper position-relative h-100">
                                     @if($showFormModal)
                                     <img src="{{ static_asset('public/images/'.$res->image) }}" class="img-fluid" alt="">
                                    <div class="overlay">
                                        <a href="" data-bs-toggle="modal" data-type="{{$res->type}}" data-url="#" data-bs-target="#_resume_preview" class="btn btn-primary">Preview</a>
                                    </div>
                                </div>
                                <div class="course-item-body">
                                    <h4 class="title">
                                        <a href="" data-bs-toggle="modal" data-type="{{$res->type}}" data-url="#" data-bs-target="#_resume_preview">{{$res->name}}</a>
                                    </h4>
                                </div>
                                    @else
                                    <img src="{{ static_asset('public/images/'.$res->image) }}" class="img-fluid" alt="">
                                    <div class="overlay">
                                        <a href="" data-bs-toggle="modal" data-type="{{$res->type}}" data-url="{{url('preview-resume/'.$res->type)}}" data-bs-target="#_resume_preview" class="btn btn-primary">Preview</a>
                                    </div>
                                </div>
                               
                                <div class="course-item-body">
                                    <h4 class="title">
                                        <a href="" data-bs-toggle="modal" data-type="{{$res->type}}" data-url="{{url('preview-resume/'.$res->type)}}" data-bs-target="#_resume_preview">{{$res->name}}</a>
                                    </h4>
                                </div>
                                 @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@if($showFormModal)
<!-- Resume Modal -->
<div class="modal fade show" id="jobseekerFormModal" tabindex="-1" aria-labelledby="jobseekerFormModalLabel" style="display: block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Complete Profile') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
            <form id="resumeForm" class="user-form p-0"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="first_name">{{__('first_name') }}</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name"
                                           placeholder="{{__('first_name') }}"
                                           value="{{ old('first_name', Auth()->user()->first_name) }}">
                                    @if ($errors->has('first_name'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('first_name') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="last_name">{{__('last_name') }}</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name"
                                           placeholder="{{__('last_name') }}"
                                           value="{{ old('last_name', Auth()->user()->last_name) }}">
                                    @if ($errors->has('last_name'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('last_name') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="phone">{{__('phone') }}</label>
                                    <input type="tel" class="form-control" name="phone" id="phone"
                                           placeholder="{{__('phone') }}"
                                           value="{{ old('phone', Auth()->user()->phone) }}">
                                    @if ($errors->has('phone'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('phone') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    <label for="email">{{__('email') }}</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                           placeholder="{{__('email') }}"
                                           value="{{ old('email', Auth()->user()->email) }}">
                                    @if ($errors->has('email'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('email') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="address">{{__('Address Line 1') }}</label>
                                    <input type="text" class="form-control" name="address_1" id="address"
                                           placeholder="{{__('Address Line 1') }}"
                                           value="{{ old('address', Auth()->user()->address) }}" >
                                    @if ($errors->has('address_1'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('address_1') }}</p>
                                        </div>
                                    @endif
                                </div>
                                 <div class="col-sm-6">
                                    <label for="address">{{__('Address Line 2') }}</label>
                                    <input type="text" class="form-control" name="address2" id="address2"
                                           placeholder="{{__('Address Line 2') }}"
                                           value="{{ old('address2', Auth()->user()->address2) }}" >
                                    @if ($errors->has('address2'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('address2') }}</p>
                                        </div>
                                    @endif
                                </div>
                                {{-- <div class="col-sm-6">
                                    <label for="designation">{{__('designation') }}</label>
                                    <input type="text" class="form-control" name="designation" id="designation"
                                           placeholder="{{__('designation') }}">
                                    @if ($errors->has('designation'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('designation') }}</p>
                                        </div>
                                    @endif
                                </div> --}}
                                <div class="col-lg-6">
                                <div class="mb-2 searchselectt">
                                    <label for="country" class="form-label">{{__('country') }}</label>
                                    <select class="form-control select2 selectwithsearch" onchange="getState(this,'','','');" id="country" name="country_id" data-url="{{ route('ajaxs.states-by-country') }}" >
                                        <option value="" disabled selected>{{ __('select_country') }}</option>
                                        @foreach($countries as $country)
                                            <option
                                                value="{{ ($country->id) }}"  {{ (old('country_id') == $country->id || ( Auth::check() && Auth::user()->country_id == $country->id) ) ? 'selected' : ''  }}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                     @error('country_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4 searchselectt">
                                    <label for="state" class="form-label">{{__('state') }}</label>
                                    <select id="state" class="form-control select2 selectwithsearch @error('state_id') is-invalid @enderror" onchange="getCity(this,'','','');" name="state_id" data-url="{{ route('ajaxs.cities-by-state') }}">
                                             <option value=""  disabled >{{ __('select_state') }}</option>

                                    </select>

                                     @error('state_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4 searchselectt">
                                    <label for="city" class="form-label">{{ __('city') }}</label>
                                    <select id="city" class="form-control select2 selectwithsearch @error('city_id') is-invalid @enderror" name="city_id">
                                        <option value="" disabled selected>{{ __('select_city') }}</option>
                                        <!-- Populate cities dynamically here if needed -->
                                    </select>

                                    @error('city_id')
                                        <div class="text-danger mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                                  <div class="col-sm-6">
                                    <label for="address">{{__('Pin Code') }}</label>
                                    <input type="text" class="form-control" name="postal_code" id="postal_code"
                                           placeholder="{{__('Pin Code') }}"
                                           value="{{ old('postal_code', Auth()->user()->postal_code) }}">
                                    @if ($errors->has('postal_code'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('postal_code') }}</p>
                                        </div>
                                    @endif
                                </div>

                            </div>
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
                                    <input type="{{ $name === 'graduation_year' ? 'number' : 'text' }}" class="form-control" name="{{ $name }}" id="{{ $name }}" value="{{ old($name,$jobseeker->$name ?? '') }}" placeholder="{{ __($label) }}" {{ in_array($name, ['current_job_title', 'current_company']) ? '' : '' }}>
                                    @error($name)
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endforeach

                            <!-- Employment Status -->
                            @php
                                $selectedStatus = old('employment_status', $jobseeker->employment_status ?? '');
                            @endphp

                            <div class="col-sm-6 mb-3">
                                <label for="employment_status">{{ __('Current Employment Status') }}</label>
                                <select class="form-control" name="employment_status" id="employment_status">
                                    <option value="" disabled {{ $selectedStatus == '' ? 'selected' : '' }}>{{ __('Select Status') }}</option>
                                    <option value="employed" {{ $selectedStatus == 'employed' ? 'selected' : '' }}>{{ __('Employed') }}</option>
                                    <option value="unemployed" {{ $selectedStatus == 'unemployed' ? 'selected' : '' }}>{{ __('Unemployed') }}</option>
                                    <option value="fresher" selected {{ $selectedStatus == 'fresher' ? 'selected' : '' }}>{{ __('Fresher') }}</option>
                                </select>
                                @error('employment_status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                        <!-- Skillset -->
                        <h4>{{ __('Skillset') }}</h4>
                        <div class="row mb-4">
    <div class="col-sm-6 mb-3">
        <label for="key_skills">{{ __('Key Skills') }}</label>
       <select class="form-control select2" name="key_skills[]" id="key_skills" multiple>
                                    @foreach ($skills as $skill)
                                        <option value="{{ $skill['name'] }}">{{ $skill['name'] }}</option>
                                    @endforeach
                                </select>
        <small class="form-text text-muted">{{ __('Type or select multiple skills') }}</small>
        @error('key_skills')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>
</div>

                            <div class="col-sm-6 mb-3">
                                <label for="languages_known">{{ __('Languages Known') }}</label>
                                <input type="text"
                                    class="form-control"
                                    name="languages_known"
                                    id="languages_known"
                                    value="{{ old('languages_known', $jobseeker->languages_known ?? '') }}"
                                    placeholder="{{ __('Languages Known') }}">
                                <small>{{ __('Enter comma-separated languages') }}</small>
                                @error('languages_known')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="col-12 mb-3">
                                <label for="certifications">{{ __('Certifications') }}</label>
                                <textarea class="form-control"
                                        name="certifications"
                                        id="certifications"
                                        placeholder="{{ __('Certifications (if any)') }}">{{ old('certifications', $jobseeker->certifications ?? '') }}</textarea>
                            </div>


                            <div class="col-12 mb-3">
                                <label for="resume">{{ __('Resume Upload (PDF, DOC format)') }}</label>
                                <input type="file" class="form-control" name="resume" id="resume" accept=".pdf,.doc,.docx" {{ old('resume_path', $jobseeker->resume_path ?? '') }}>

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
                                <select class="form-control" name="willing_to_relocate" id="willing_to_relocate">
                                    @php
                                        $selectedRelocate = old('willing_to_relocate', $jobseeker->willing_to_relocate ?? '');
                                    @endphp
                                    <option value="" disabled {{ $selectedRelocate == '' ? 'selected' : '' }}>{{ __('Select Option') }}</option>
                                    <option value="yes" selected {{ $selectedRelocate == 'yes' ? 'selected' : '' }}>{{ __('Yes') }}</option>
                                    <option value="no" {{ $selectedRelocate == 'no' ? 'selected' : '' }}>{{ __('No') }}</option>
                                </select>
                                @error('willing_to_relocate')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="col-sm-6 mb-3">
                                <label for="notice_period">{{ __('Notice Period') }}</label>
                                @php
                                    $selectedNotice = old('notice_period', $jobseeker->notice_period ?? '');
                                @endphp
                                <select class="form-control" name="notice_period" id="notice_period">
                                    <option value="" disabled {{ $selectedNotice == '' ? 'selected' : '' }}>{{ __('Select Notice Period') }}</option>
                                    <option value="immediate" {{ $selectedNotice == 'immediate' ? 'selected' : '' }}>{{ __('Immediate') }}</option>
                                    <option value="15_days" {{ $selectedNotice == '15_days' ? 'selected' : '' }}>{{ __('15 Days') }}</option>
                                    <option value="30_days" {{ $selectedNotice == '30_days' ? 'selected' : '' }}>{{ __('30 Days') }}</option>
                                    <option value="60_days" {{ $selectedNotice == '60_days' ? 'selected' : '' }}>{{ __('60 Days') }}</option>
                                    <option value="negotiable" {{ $selectedNotice == 'negotiable' ? 'selected' : '' }}>{{ __('Negotiable') }}</option>
                                </select>
                                @error('notice_period')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="col-sm-6 mb-3">
                                <label for="expected_salary">{{ __('Expected Salary (optional)') }}</label>
                                <input type="text"
                                    class="form-control"
                                    name="expected_salary"
                                    id="expected_salary"
                                    value="{{ old('expected_salary', $jobseeker->expected_salary ?? '') }}"
                                    placeholder="{{ __('Expected Salary (optional)') }}">
                            </div>

                        </div>
                        <div class="col-12 m-t-10 text-align-center text-align-md-end">
                                    <button id="_updateResume" data-url="" class="template-btn w-auto d-inline-block"
                                            type="submit">{{__('update_profile') }}</button>
                                </div>
                        </form>
            </div>
        </div>
    </div>
</div>


@else
@include('frontend.resume.modal')
@endif
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const iframeModal = document.getElementById('_resume_preview');
    const loader = document.querySelector('.loader');
    let subsription = "{{ $subscrption }}";

    iframeModal.addEventListener('show.bs.modal', function (event) {
        loader.style.display = 'block';
        const button = event.relatedTarget;
        const type  = button.getAttribute('data-type');

        const share_url = "{{ url('resume/preview/' . Auth::user()->id) }}" + '/' + type;
        const url = button.getAttribute('data-url');
         const download_url = "{{ url('resume-download') }}" + '/' + type;

        if(subsription){
        const share = document.getElementById('_share');
        const download = document.getElementById('_download');
        const usethis = document.getElementById('_usethis');
       

        const usethis_url  = "{{ url('edit-resume') }}" + '/' + type;

        // ✅ set attributes
        usethis.setAttribute('href', usethis_url);
        //share.setAttribute('data-url', share_url);
        //  download.setAttribute('href', download_url);
        }

       const iframe = document.getElementById('iframeContent');
        iframe.style.display = 'none';
        iframe.src = 'about:blank'; // reset first

        // Small async delay avoids blank bug
        setTimeout(() => {
            iframe.src = url;
        }, 100);

        // On load, show iframe
        iframe.onload = function () {
            loader.style.display = 'none';
            iframe.style.display = 'block';
        };

        // ✅ Retry if still blank after 2s
        setTimeout(() => {
            if (iframe.contentDocument && iframe.contentDocument.body.innerHTML.trim() === '') {
                console.warn('Iframe blank, retrying load...');
                iframe.src = url;
            }
        }, 2000);
    });

    iframeModal.addEventListener('hidden.bs.modal', function () {
        const iframe = document.getElementById('iframeContent');
        iframe.src = ''; // clear to free memory
    });
});

$("#_editResume").on('click', function() {
    var url = $(this).attr('data-url');
    const iframe = $('#iframeContent');
    iframe.hide();
    $(".loader").show();
    iframe.attr("src", url);
    iframe.on('load', function() {
        $(".loader").hide();
        iframe.show();
    });
});
window.addEventListener('message', function (event) {
    if (event.data.action === 'closeModal') {
        $('#_resume_preview').modal('hide');
    }
});
</script>


@if($showFormModal)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = new bootstrap.Modal(document.getElementById('jobseekerFormModal'));
        modal.show();
    });
</script>
@endif



   <script>
$(document).ready(function() {

    var selected_country   = $('#country').val();

    var data_url = $("#country").attr('data-url');

    var stateId = $("#state").val();


    const oldStateId = '{{ old("state_id") }}';
    const defaultStateId = '{{ (isset(Auth::user()->state_id) && !empty(Auth::user()->state_id)) ? Auth::user()->state_id  : ($state["id"]) ?? "" }}';

    const selectedStateId = oldStateId || defaultStateId;


    if(selected_country!=='' || selected_country!==null){

        getState("",selected_country,data_url,selectedStateId);
    }

    var url =  $("#state").attr('data-url');


    const oldCityId = '{{ old("city_id") }}';
    const defaultCityId = '{{ (isset(Auth::user()->city_id) && !empty(Auth::user()->city_id)) ? Auth::user()->city_id  : ($city["id"]) ?? "" }}';

    const selectedCityId = oldCityId || defaultCityId;


    if(stateId!=='' || stateId!==null){

    }

    // Initialize nice-select on state dropdown
    $('#state').niceSelect();

    // Ensure nice-select is updated when state is changed manually (e.g., selecting state)
    $('#state').change(function() {
        $('#state').niceSelect('update');
    });

    // Ensure nice-select is updated when city dropdown is populated
    $('#city').niceSelect();
});



    function getState(input,selected_country="",data_url="",stateId=""){

        var countryId = $(input).val();
        if (selected_country !== '' && selected_country !== null) {
            countryId = selected_country;
        }
        var url = $(input).data('url');
        if (data_url !== '' && data_url !== null) {
            url = data_url;
        }


        if (countryId) {
            $.ajax({
                url: url,
                type: 'GET',
                data: { country_id: countryId },
                success: function(data) {
                    // Empty the state dropdown before adding new options
                    $('#state').empty().append('<option value="">' + 'Select State' + '</option>');

                    // Add new state options
                    $.each(data, function(index, state) {
                        if (index === 0) return;

                         let selected = stateId == state.id ? 'selected' : '';

                        $('#state').append('<option value="' + state.id + '" '+selected+'>' + state.text + '</option>');
                    });

                    // Reinitialize nice-select to update the state dropdown
                    $('#state').niceSelect('update');

                    // Trigger state change to load cities if needed
                    $('#state').trigger('change');
                }
            });
        } else {
            // Empty state and city dropdowns if no country selected
            $('#state').empty().append('<option value="">' + 'Select State' + '</option>');
            $('#city').empty().append('<option value="">' + 'Select City' + '</option>');
        }

    }



    /**
     * @Author : Kalpana Gupta
     * @return : html
     * @pram   : string
     * */

      function getCity(input,state_id="",state_url="",selected_city=""){

        const oldCityId = '{{ old("city_id") }}';

        const  defaultCityId  = '{{ (isset(Auth::user()->city_id) && !empty(Auth::user()->city_id)) ? Auth::user()->city_id  : ($city["id"]) ?? "" }}';

         selected_city = oldCityId || defaultCityId;


        var stateId = $(input).val();

        if (state_id !== '' && state_id !== null) {
            stateId = state_id;
        }
        var url = $(input).data('url');
        if (state_url !== '' && state_url !== null) {
            url = state_url;
        }

         if (stateId) {
            $.ajax({
                url: url,
                type: 'GET',
                data: { state_id: stateId },
                success: function(data) {
                    // Empty the city dropdown before adding new options
                    $('#city').empty().append('<option value="">' + 'Select City' + '</option>');

                    // Add new city options
                    $.each(data, function(index, city) {
                        if (index === 0) return;

                        let selected = selected_city == city.id ? 'selected' : '';



                        $('#city').append('<option value="' + city.id + '" '+selected+'>' + city.text + '</option>');
                    });

                    // Reinitialize nice-select to update the city dropdown
                    $('#city').niceSelect('update');
                }
            });
        } else {
            // Empty city dropdown if no state selected
            $('#city').empty().append('<option value="">' + 'Select City' + '</option>');
        }

    }

    // end


</script>

<script src="{{ static_asset('frontend/js/jsdelivr-select2.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $('#key_skills').select2({
            placeholder: "{{ __('Select or type skills') }}",
            tags: true,
            tokenSeparators: [',', ' '],
            width: '100%',
            dropdownParent: $('#jobseekerFormModal') // 👈 This is the key fix!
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

{{-- ajax resume update --}}
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}

<script>
$(document).ready(function () {

    $('#resumeForm').on('submit', function (e) {
        e.preventDefault(); // prevent default form submission

        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('add-student-profile-withform') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                var url = $("#_resume_preview").attr('data-url');
                $("#iframeContent").attr("src", url);

                Swal.fire({
                    title: "Resume updated successfully!",
                    icon: "success"
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload(); // optional: remove this if you don’t want a reload
                    }
                });
            },
            error: function (xhr) {
                let response = xhr.responseJSON || {};
                let message = '';

                // Clear old error highlights
                $('#resumeForm input, #resumeForm select, #resumeForm textarea').removeClass('is-invalid');

                if (xhr.status === 422 && response.errors) {
                    // Laravel validation errors
                    $.each(response.errors, function (field, msgs) {
                        let label = field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                        message += '<b>' + label + ':</b> ' + msgs.join(', ') + '<br>';

                        // Highlight invalid fields
                        $('[name="' + field + '"]').addClass('is-invalid');
                    });
                } else if (response.message) {
                    message = response.message;
                } else {
                    message = "An unexpected error occurred. Please check your input and try again.";
                }

                Swal.fire({
                    title: "Error",
                    html: message,
                    icon: "error"
                });
            }
        });
    });

});


</script>

<!-- ✅ html2pdf.js -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const downloadBtn = document.getElementById('_download');

    if (!downloadBtn) return;

    downloadBtn.addEventListener('click', function (e) {
        e.preventDefault();

        const iframe = document.getElementById('iframeContent');
        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
       const resumeElement = iframeDoc.body;

        if (!resumeElement) {
            alert("Resume content not found.");
            return;
        }

        // ✅ Fix images globally (keep aspect ratio)
        resumeElement.querySelectorAll("img").forEach(img => {
            img.style.height = "auto";
            img.style.maxWidth = "100%";
            img.style.objectFit = "cover";
            img.style.objectPosition = "center";
        });

        // ✅ Inline computed styles so fonts/design are preserved
        const allElems = resumeElement.querySelectorAll("*");
        allElems.forEach(el => {
            const computed = iframeDoc.defaultView.getComputedStyle(el);
            const inlineStyles = `
                font-family:${computed.fontFamily};
                font-size:${computed.fontSize};
                font-weight:${computed.fontWeight};
                color:${computed.color};
                line-height:${computed.lineHeight};
            `;
            el.setAttribute("style", (el.getAttribute("style") || "") + inlineStyles);
        });

        // ✅ Save original button content (icon)
        const originalHTML = downloadBtn.innerHTML;
        downloadBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
        downloadBtn.disabled = true;

        // ✅ PDF options
        const opt = {
            margin: [5, 0, 5, 0], // small top/bottom gap
            filename: 'resume-preview.pdf',
            image: { type: 'jpeg', quality: 1 },
            html2canvas: { scale: 2, useCORS: true, letterRendering: true, scrollY: 0 },
            jsPDF: { unit: 'pt', format: 'a4', orientation: 'portrait' },
            pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
        };

        // ✅ Export only modal content
        html2pdf().set(opt).from(resumeElement).save().then(() => {
            downloadBtn.innerHTML = originalHTML;
            downloadBtn.disabled = false;
        });
    });
});
</script>

@endsection
