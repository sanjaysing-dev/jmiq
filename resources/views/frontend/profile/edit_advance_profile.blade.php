    <style>
        input[type="file"].form-control {
        padding: 14px 0;     
        background-color: transparent;
        box-shadow: none;
        margin-top: 12px;   
        }
    </style>
    <!--====== Start Edit Profile Section ======-->
    <div class="accordion mb-4 mt-3" id="advanceProfileAccordion">
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingAdvance">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdvance" aria-expanded="false" aria-controls="collapseAdvance">
                {{ __('Advance Profile Fields update') }}
            </button>
        </h2>
        <div id="collapseAdvance" class="accordion-collapse collapse" aria-labelledby="headingAdvance" data-bs-parent="#advanceProfileAccordion">
            <div class="accordion-body">

                <form method="post" action="{{ route('user-profile.update') }}" class="user-form p-0"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                            <div class="row">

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
                                    <option value="fresher" {{ $selectedStatus == 'fresher' ? 'selected' : '' }}>{{ __('Fresher') }}</option>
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
                                        <option value="{{ $skill['name'] }}" {{ (collect(old('key_skills'))->contains($skill['name']) ||  in_array($skill['name'],$have_skill))  ? 'selected' : '' }}>{{ $skill['name'] }}</option>
                                    @endforeach
                                </select>
                                <small>{{ __('Type or select multiple skills') }}</small>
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
                                <input type="file" class="form-control" name="resume" id="resume" accept=".pdf,.doc,.docx" {{ old('resume_path', (isset($jobseeker->resume_path) && !empty($jobseeker->resume_path))  ? $jobseeker->resume_path : '' ) }}>
                               @if(isset($jobseeker->resume_path) && !empty($jobseeker->resume_path) )
                                <div class="mt-2">
           <a href="{{ asset('public/' . $jobseeker->resume_path) }}" download>
                <i class="fas fa-download"></i> Download Current Resume
            </a>
            <br>
            <span class="text-muted">
                Last Update Date and Time: {{ $jobseeker->updated_at->format('d M Y H:i') }}
            </span>
        </div>
    @endif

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
                                    <option value="yes" {{ $selectedRelocate == 'yes' ? 'selected' : '' }}>{{ __('Yes') }}</option>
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
                                    <button class="template-btn w-auto d-inline-block"
                                            type="submit">{{__('update_profile') }}</button>
                                </div>
                        </form> 
            </div>
        </div>
    </div>
</div>


    <!--====== End Edit Profile Section ======-->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <!--<input type="hidden" id="selectStateText" value="{{ __('Select Stadddddte') }}">-->
 <!--   <input type="hidden" id="selectCityText" value="{{ __('Select City') }}">-->

   <script>
$(document).ready(function() {

    var selected_country   = $('#country').val();

    var data_url = $("#country").attr('data-url');
    
    var stateId = $("#state").val(); 


    const oldStateId = '{{ old("state_id") }}';
    const defaultStateId = '{{ (isset(Auth::user()->state_id) && !empty(Auth::user()->state_id)) ? Auth::user()->state_id  : ($state["id"]) ?? "" }}';
    
    const selectedStateId = oldStateId || defaultStateId;
    

    if(selected_country!=='' || selected_country!==null){
        
        console.log("stateId",selectedStateId);

        getState("",selected_country,data_url,selectedStateId);
    }

    var url =  $("#state").attr('data-url');


    const oldCityId = '{{ old("city_id") }}';
    const defaultCityId = '{{ (isset(Auth::user()->city_id) && !empty(Auth::user()->city_id)) ? Auth::user()->city_id  : ($city["id"]) ?? "" }}';
    
    const selectedCityId = oldCityId || defaultCityId;
    

    if(stateId!=='' || stateId!==null){

     //   getCity("",stateId,url,selectedCityId);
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
    
        
        
        console.log("selected_city",selected_city);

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

@push('js')
    <script src="{{ static_asset('admin/js/countries.js') }}"></script>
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
@endpush

