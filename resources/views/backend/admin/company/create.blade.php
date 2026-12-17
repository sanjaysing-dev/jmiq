@extends('backend.layouts.master')
@section('title', __('Add Company'))
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('Add New Company') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">
                <form class="form" action="{{ route('company.store') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="row gx-20">
                        <h5>User Detsils </h5><br><br>
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="first_name" class="form-label">{{__('First Name') }}</label>
                                <input type="text" class="form-control rounded-2" id="first_name" name="first_name"
                                       value="{{ old('first_name') }}" placeholder="{{ __('Enter First Name') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('first_name') }}</p>
                                </div>
                            </div>
                        </div> 

                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="last_name" class="form-label">{{__('Last Name') }}</label>
                                <input type="text" class="form-control rounded-2" id="last_name" name="last_name"
                                       value="{{ old('last_name') }}" placeholder="{{ __('Enter Last Name') }}">
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('Last Name') }}</p>
                                </div>
                            </div>
                        </div> 

                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="email" class="form-label">{{__('Email') }}</label>
                                <input type="text" class="form-control rounded-2" id="email" name="email"
                                       value="{{ old('email') }}" placeholder="{{ __('Enter Email') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('email') }}</p>
                                </div>
                            </div>
                        </div>   

                        <div class="col-lg-6">
                                        @include('backend.common.tel-input',[
                                                'name' => 'phone',
                                                'value' => old('phone'),
                                                'label' => __('phone_number'),
                                                'id' => 'phoneNumber',
                                                'country_id_field' => 'phone_country_id',
                                                'country_id' => old('phone_country_id') ? : (setting('default_country') ? : 19)
                                    ])
                        </div>
                        

                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="password" class="form-label">{{__('Password') }}</label>
                                <input type="password" class="form-control rounded-2" id="password" name="password"
                                       value="{{ old('password') }}" placeholder="{{ __('Enter Password') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('password') }}</p>
                                </div>
                            </div>
                        </div> 

                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="last_name" class="form-label">{{__('Confirm Password') }}</label>
                                <input type="password" class="form-control rounded-2" id="password_confirmation" name="password_confirmation"
                                       value="{{ old('password_confirmation') }}" placeholder="{{ __('Enter Confirm Password') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('password_confirmation') }}</p>
                                </div>
                            </div>
                        </div> 

                        <h5>Company Details</h5><br><br>
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label for="company_name" class="form-label">{{__('Company Name') }}</label>
                                <input type="text" class="form-control rounded-2" id="company_name" name="company_name"
                                       value="{{ old('company_name') }}" placeholder="{{ __('Enter Company Name') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('company_name') }}</p>
                                </div>
                            </div>
                        </div> 

                        <div class="col-md-6">
                            <label for="industry" class="form-label">Select industry</label>
                            <select name="industry" id="industry" class="form-select custom-select" required>
                                <option disabled selected>Select industry</option>
                                <option value="IT" {{ old('industry', $companyDetails->industry ?? '') == 'IT' ? 'selected' : '' }}>IT</option>
                                <option value="Finance" {{ old('industry', $companyDetails->industry ?? '') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                <option value="Healthcare" {{ old('industry', $companyDetails->industry ?? '') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                                <option value="Education" {{ old('industry', $companyDetails->industry ?? '') == 'Education' ? 'selected' : '' }}>Education</option>
                                <option value="Manufacturing" {{ old('industry', $companyDetails->industry ?? '') == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="employeeRange" class="form-label">Number of employees</label>
                            <select name="number_of_employees" id="employeeRange" class="form-control custom-select" required>
                                <option disabled selected>Select range</option>
                                <option value="1-10" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '1-10' ? 'selected' : '' }}>1-10</option>
                                <option value="11-50" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '11-50' ? 'selected' : '' }}>11-50</option>
                                <option value="51-200" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '51-200' ? 'selected' : '' }}>51-200</option>
                                <option value="201-500" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '201-500' ? 'selected' : '' }}>201-500</option>
                                <option value="500+" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '500+' ? 'selected' : '' }}>500+</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="designation" class="form-label">User designation</label>
                            <input type="text" name="designation" id="designation" class="form-control" placeholder="Enter designation"
                                value="{{ old('designation', $companyDetails->designation ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="address" class="form-label">{{ __('Address Line 1') }}</label>
                            <input type="text" name="address" id="address" class="form-control"
                                value="{{ old('address', Auth()->user()->address) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="address2" class="form-label">{{ __('Address Line 2') }}</label>
                            <input type="text" name="address2" id="address2" class="form-control"
                                value="{{ old('address2', Auth()->user()->address2) }}">
                        </div>

                        <div class="col-md-6">
                            <label for="country" class="form-label">{{ __('country') }}</label>
                            <select name="country_id" id="country" class="form-control custom-select select2"
                                    onchange="getState(this,'','','');" data-url="{{ route('ajaxs.states-by-country') }}" required>
                                <option value="" disabled selected>{{ __('select_country') }}</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}"
                                        {{ old('country_id', Auth()->user()->country_id) == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="state" class="form-label">{{ __('state') }}</label>
                            <select name="state_id" id="state" class="form-select custom-select select2"
                                    onchange="getCity(this,'','','');" data-url="{{ route('ajaxs.cities-by-state') }}" required>
                                <option value="" disabled>{{ __('select_state') }}</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label">{{ __('city') }}</label>
                            <select name="city_id" id="city" class="form-select custom-select select2" required>
                                <option value="" disabled selected>{{ __('select_city') }}</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="postal_code" class="form-label">{{ __('Pin Code') }}</label>
                            <input type="text" name="postal_code" id="postal_code" class="form-control"
                                value="{{ old('postal_code', Auth()->user()->postal_code) }}" required>
                        </div>

                        
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-30">
                        <button type="submit" class="btn sg-btn-primary">{{__('Submit') }}</button>
                        @include('backend.common.loading-btn',['class' => 'btn sg-btn-primary'])
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/summernote.min.css') }}">
@endpush
@push('js')
<script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
<script src="{{ static_asset('admin/js/summernote.min.js') }}"></script>

    <script>
        $('.ai_description').summernote({
            height: 210
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#category').select2({
                placeholder: "{{ __('Select Category') }}",
                allowClear: true,
                tags: true,
                tokenSeparators: [',', ' '],
                width: '100%',
            });
        });
    </script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
<script src="{{ static_asset('admin/js/countries.js') }}"></script>
@endpush
