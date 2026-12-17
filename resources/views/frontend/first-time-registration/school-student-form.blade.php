@extends('frontend.layouts.master')
@section('title', __('home'))
@section('content')
<!--====== Start Edit Profile Section ======-->
<section class="edit-profile-section p-t-50 p-t-sm-30 p-b-md-50 p-b-80">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="edit-profile-wrapper">
                    <div class="row">
                        <div class="col-12">
                            <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                <h3>{{ __('School Students Form') }}</h3>
                            </div>
                        </div>
                    </div>

                    <form method="post" action="{{ route('school-student-form-store') }}" class="user-form p-0" enctype="multipart/form-data">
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
                                    <select class="select2 selectwithsearch" id="country" name="country" data-url="{{ route('ajaxs.states-by-country') }}" required>
                                        <option value="">{{ __('select_country') }}</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-4 searchselectt">
                                    <label for="state" class="form-label">{{ __('School State') }}</label>
                                    <select id="state" class="select2 selectwithsearch" name="state" data-url="{{ route('ajaxs.cities-by-state') }}" required>
                                        <option value="">{{ __('select_state') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-4 searchselectt">
                                    <label for="city" class="form-label">{{ __('School City') }}</label>
                                    <select id="city" class="select2 selectwithsearch" name="city" required>
                                        <option value="">{{ __('select_city') }}</option>
                                    </select>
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
                            

                            <div class="col-12 m-t-10 text-align-center text-align-md-end">
                                <button class="template-btn w-auto d-inline-block" type="submit">{{ __('update') }}</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End Edit Profile Section ======-->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    $('#country').change(function () {
        var countryId = $(this).val();
        var url = $(this).data('url');
        if (countryId) {
            $.ajax({
                url: url,
                type: 'GET',
                data: { country_id: countryId },
                success: function (data) {
                    $('#state').empty().append('<option value="">{{ __("Select State") }}</option>');
                    $('#city').empty().append('<option value="">{{ __("Select City") }}</option>');
                    $.each(data, function (index, state) {
                        if (index === 0) return;
                        $('#state').append('<option value="' + state.id + '">' + state.text + '</option>');
                    });
                    $('#state').niceSelect('update');
                    $('#state').trigger('change');
                }
            });
        } else {
            $('#state').empty().append('<option value="">{{ __("Select State") }}</option>');
            $('#city').empty().append('<option value="">{{ __("Select City") }}</option>');
        }
    });

    $('#state').change(function () {
        var stateId = $(this).val();
        var url = $(this).data('url');
        if (stateId) {
            $.ajax({
                url: url,
                type: 'GET',
                data: { state_id: stateId },
                success: function (data) {
                    $('#city').empty().append('<option value="">{{ __("Select City") }}</option>');
                    $.each(data, function (index, city) {
                        if (index === 0) return;
                        $('#city').append('<option value="' + city.id + '">' + city.text + '</option>');
                    });
                    $('#city').niceSelect('update');
                }
            });
        } else {
            $('#city').empty().append('<option value="">{{ __("Select City") }}</option>');
        }
    });

    $('#state').niceSelect();
    $('#state').change(function () {
        $('#state').niceSelect('update');
    });
    $('#city').niceSelect();

    function toggleSpecializationBox() {
        const currentClass = document.getElementById('current_class').value;
        const specBox = document.getElementById('specialization_box');
        if (currentClass === '11' || currentClass === '12') {
            specBox.style.display = 'block';
        } else {
            specBox.style.display = 'none';
            const select = specBox.querySelector('select');
            if (select) select.value = '';
        }
    }

    toggleSpecializationBox();
    $('#current_class').on('change', function () {
        toggleSpecializationBox();
    });
});
</script>
@endsection

@push('js')
<script src="{{ static_asset('admin/js/countries.js') }}"></script>
@endpush
