@extends('frontend.layouts.master')
@section('title', __('Company Registration'))

@section('content')
<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">

<style>
    .custom-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        width: 100%;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        background-color: #fff;
        background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'%3E%3Cpath fill='%23000' d='M2 0L0 2h4z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 0.65em auto;
        height: 45px;
        background:none;
    }
    .form-control {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        width: 100%;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        background-color: #fff;
        background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'%3E%3Cpath fill='%23000' d='M2 0L0 2h4z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 0.65em auto;
        height: 45px;
        background:none;
    }
</style>
<div class="container my-5">
    <div class="bg-white p-4 p-md-5 rounded shadow">
        <div class="text-center mb-4 fw-semibold">
           <h4> <span class="text-success">&#10004; Basic details</span> — <span class="text-primary">Company Registration</span></h4>
        </div>

        <div class="text-center mb-4">
            <i class="bi bi-building fs-1 text-secondary"></i>
            <p class="text-muted small mt-2">
                <strong>We use this information to know about the company you're hiring for and to generate an invoice</strong>
            </p>
        </div>

        <form method="POST" action="{{ route('mycompanyProfilesave') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="companyName" class="form-label">Company</label>
                    <input type="text" name="company_name" id="companyName" class="form-control" placeholder="Enter company name" value="{{ old('company_name', $companyDetails->company_name ?? '') }}" required>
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
                    <select name="number_of_employees" id="employeeRange" class="form-select custom-select" required>
                        <option disabled selected>Select range</option>
                        <option value="1-10" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '1-10' ? 'selected' : '' }}>1-10</option>
                        <option value="11-50" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '11-50' ? 'selected' : '' }}>11-50</option>
                        <option value="51-200" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '51-200' ? 'selected' : '' }}>51-200</option>
                        <option value="201-500" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '201-500' ? 'selected' : '' }}>201-500</option>
                        <option value="500+" {{ old('number_of_employees', $companyDetails->number_of_employees ?? '') == '500+' ? 'selected' : '' }}>500+</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="designation" class="form-label">Your designation</label>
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
                    <select name="country_id" id="country" class="form-select custom-select select2"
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

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 mt-3">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Optionally include select2 CSS/JS -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('.select2').select2();
    });
</script>
@endsection


@push('js')
  <!-- Scripts -->
  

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


