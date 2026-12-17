<!--====== Start Edit Profile Section ======-->
    <div class="accordion mb-4 mt-3" id="advanceProfileAccordion">
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingAdvance">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdvance" aria-expanded="false" aria-controls="collapseAdvance">
                {{ __('Advance Student Profile Fields update') }}
            </button>
        </h2>
        <div id="collapseAdvance" class="accordion-collapse collapse" aria-labelledby="headingAdvance" data-bs-parent="#advanceProfileAccordion">
            <div class="accordion-body">

                 <form method="post" action="{{ route('student-profile.update') }}" class="user-form p-0" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="school_name">{{ __('School Name') }}</label>
                                <input type="text" class="form-control" name="school_name" id="school_name"
                                    placeholder="{{ __('School Name') }}" value="{{ $data->school_name ?? null }}" required>
                                @if ($errors->has('school_name'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('school_name') }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-4 searchselectt">
                                    <label for="country" class="form-label">{{ __('School Country') }}</label>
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
                                    <label for="state" class="form-label">{{ __('School State') }}</label>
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
                                    <label for="city" class="form-label">{{ __('School City') }}</label>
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
                                <label for="postal_code">{{ __('Pin Code') }}</label>
                                <input type="text" class="form-control" name="postal_code" id="postal_code"
                                    placeholder="{{ __('Pin Code') }}" value="{{ $data->postal_code ?? null }}" required>
                                @if ($errors->has('postal_code'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('postal_code') }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="col-sm-6 searchselectt">
                                <label for="current_class">{{ __('Current Class') }}</label>
                                <select class="select2 selectwithsearch" id="current_class" name="current_class">
                                    <option value="" disabled selected>Choose Option...</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ isset($data) && $data->current_class == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-sm-6 searchselectt" id="specialization_box" style="display: none;">
                                <label for="specialization">{{ __('Specialization') }}</label>
                                <select class="select2 selectwithsearch" name="specialization">
                                    <option value="" disabled selected>Choose Option...</option>
                                    <option value="Arts" {{ isset($data) && $data->specialization == 'Arts' ? 'selected' : '' }}>Arts</option>
                                    <option value="Commerce" {{ isset($data) && $data->specialization == 'Commerce' ? 'selected' : '' }}>Commerce</option>
                                    <option value="Medical" {{ isset($data) && $data->specialization == 'Medical' ? 'selected' : '' }}>Medical</option>
                                    <option value="Non-Medical_and_Combinations" {{ isset($data) && $data->specialization == 'Non-Medical_and_Combinations' ? 'selected' : '' }}>Non-Medical & Combinations</option>
                                </select>
                                @if ($errors->has('specialization'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('specialization') }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Resume Upload -->
                            <!-- <div class="col-sm-6">
                                <label for="resume">{{ __('Upload Resume') }}</label>
                                <input type="file" class="form-control" name="resume" id="resume" accept=".pdf,.doc,.docx" required>
                                @if ($errors->has('resume'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('resume') }}</p>
                                    </div>
                                @endif
                            </div> -->

                            <!-- Cover Letter Upload -->
                            <!-- <div class="col-sm-6">
                                <label for="cover_letter">{{ __('Upload Cover Letter') }}</label>
                                <input type="file" class="form-control" name="cover_letter" id="cover_letter" accept=".pdf,.doc,.docx" required>
                                @if ($errors->has('cover_letter'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('cover_letter') }}</p>
                                    </div>
                                @endif
                            </div> -->

                            <div class="col-12 m-t-10 text-align-center text-align-md-end">
                                <button class="template-btn w-auto d-inline-block" type="submit">{{ __('update') }}</button>
                            </div>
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