@extends('frontend.layouts.master')
@section('title', __('home'))
@section('content')
    <!--====== Start Edit Profile Section ======-->
    <section class="edit-profile-section p-t-50 p-t-sm-30 p-b-md-50 p-b-80">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-md-6">
                    <div class="edit-profile-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                    <h3>
                                      {{__('Update Profile') }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <form method="post" action="{{ route('first-time-registration-update') }}" class="user-form p-0"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                            <div class="row">
                           
                             <div class="col-sm-12 position-relative">
                                    <label><strong>{{__('Select Education') }}</strong></label>
                                    <div class="row">
                                        <div class="col-md-6">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="select_education" id="flexRadioDefault1" value="student" checked>
                                      <label class="form-check-label" for="flexRadioDefault1">
                                        I am a student
                                      </label>
                                    </div>
                                    </div>
                                     <div class="col-md-6">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="select_education" id="flexRadioDefault2" value="jobseeker">
                                      <label class="form-check-label" for="flexRadioDefault2">
                                        I am a Jobseeker
                                      </label>
                                    </div>
                                    </div>
                                    </div>
                                    @if ($errors->has('select_education'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('select_education') }}</p>
                                        </div>
                                    @endif
                                </div>
                                 </br>

                                <div class="col-sm-6">
                                    <label for="first_name">{{__('first_name') }}</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name"
                                           placeholder="{{__('first_name') }}"
                                           value="{{ old('first_name', Auth()->user()->first_name) }}" required> 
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
                                           value="{{ old('last_name', Auth()->user()->last_name) }}" required>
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
                                     @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="email">{{__('email') }}</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                           placeholder="{{__('email') }}"
                                           value="{{ old('email', Auth()->user()->email) }}" required>
                                    @if ($errors->has('email'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('email') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    <label for="address">{{__('Address Line 1') }}</label>
                                    <input type="text" class="form-control" name="address" id="address"
                                           placeholder="{{__('Address Line 1') }}"
                                           value="{{ old('address', Auth()->user()->address) }}" required>
                                    @if ($errors->has('address'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('address') }}</p>
                                        </div>
                                    @endif
                                </div>
                                 <div class="col-sm-6">
                                    <label for="address">{{__('Address Line 2') }}</label>
                                    <input type="text" class="form-control" name="address2" id="address2"
                                           placeholder="{{__('Address Line 2') }}"
                                           value="{{ old('address2', Auth()->user()->address2) }}" required>
                                    @if ($errors->has('address2'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('address2') }}</p>
                                        </div>
                                    @endif
                                </div>
                               <div class="col-lg-6">
                                <div class="mb-2 searchselectt">
                                    <label for="country" class="form-label">{{__('country') }}</label>
                                    <select class="form-control select2 selectwithsearch" onchange="getState(this,'','','');" id="country" name="country_id" data-url="{{ route('ajaxs.states-by-country') }}" required>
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
                               
                                <div class="col-12 m-t-10 ">
                                    <button class="template-btn w-auto d-inline-block sg-btn-primary"
                                            type="submit">{{__('update_profile') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- promotion image -->
                <div class="promo-container text-center p-4">
                    <h3 class="text-white mb-3">Excited to have you with us at</h3>
                    <img src="{{ asset('public/images/20250502101316-light_logo214.png') }}" alt="JustMyIQ Logo" class="promo-logo mb-4">

                    <div class="promo-steps">
                        <div class="step">
                            <h4 class="step-title">Step – 1</h4>
                            <p>Start Your Personalized Journey<br>Student or Jobseeker?</p>
                        </div>
                        <div class="step">
                            <h4 class="step-title">Step – 2</h4>
                            <p>Get Started by<br>Updating Your Profile</p>
                        </div>
                        <div class="step">
                            <h4 class="step-title">Step – 3</h4>
                            <p>Discover Courses and<br>Smart Learning Products</p>
                        </div>
                        <div class="step">
                            <h4 class="step-title">Step – 4</h4>
                            <p>Choose a Plan, Subscribe &<br>Pay with Confidence</p>
                        </div>
                        <div class="step">
                            <h4 class="step-title">Step – 5</h4>
                            <p>Start Learning &<br>Enrich your Career Journey with</p>
                        </div>
                    </div>

                    <img src="{{ asset('public/images/20250502101316-light_logo214.png') }}" alt="JustMyIQ Logo" class="promo-logo mt-4">
                </div>
                <!---- -->

            </div>
        </div>
    </section>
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

@endsection
@push('js')
    <script src="{{ static_asset('admin/js/countries.js') }}"></script>
@endpush
