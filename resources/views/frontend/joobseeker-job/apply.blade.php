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
                                    <h3>{{ __('Apply Job') }}</h3>
                                </div>
                            </div>
                        </div>
                        <form method="post" action="{{ route('jobs.apply.submit',$job->id) }}" class="user-form p-0" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                            <div class="row">

                                <div class="col-sm-6">
                                    <label for="first_name">{{ __('first_name') }}</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name"
                                           placeholder="{{ __('first_name') }}"
                                           value="{{ old('first_name', Auth()->user()->first_name) }}" required>
                                    @if ($errors->has('first_name'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('first_name') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="last_name">{{ __('last_name') }}</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name"
                                           placeholder="{{ __('last_name') }}"
                                           value="{{ old('last_name', Auth()->user()->last_name) }}" required>
                                    @if ($errors->has('last_name'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('last_name') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="phone">{{ __('phone') }}</label>
                                    <input type="tel" class="form-control" name="phone" id="phone"
                                           placeholder="{{ __('phone') }}"
                                           value="{{ old('phone', Auth()->user()->phone) }}" required>
                                    @if ($errors->has('phone'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('phone') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="email">{{ __('email') }}</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                           placeholder="{{ __('email') }}"
                                           value="{{ old('email', Auth()->user()->email) }}" required>
                                    @if ($errors->has('email'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('email') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="address">{{ __('Address Line 1') }}</label>
                                    <input type="text" class="form-control" name="address" id="address"
                                           placeholder="{{ __('Address Line 1') }}"
                                           value="{{ old('address', Auth()->user()->address) }}" required>
                                    @if ($errors->has('address'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('address') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-6">
                                    <label for="address2">{{ __('Address Line 2') }}</label>
                                    <input type="text" class="form-control" name="address2" id="address2"
                                           placeholder="{{ __('Address Line 2') }}"
                                           value="{{ old('address2', Auth()->user()->address2) }}" required>
                                    @if ($errors->has('address2'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('address2') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-2 searchselectt">
                                        <label for="country" class="form-label">{{ __('country') }}</label>
                                        <select class="form-control select2 selectwithsearch" id="country" name="country_id" data-url="{{ route('ajaxs.states-by-country') }}" required>
                                            <option value="" disabled selected>{{ __('select_country') }}</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->id }}" {{ old('country_id', auth()->user()->country_id) == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('country_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-4 searchselectt">
                                        <label for="state" class="form-label">{{ __('state') }}</label>
                                        <select id="state" class="form-control select2 selectwithsearch" name="state_id" data-url="{{ route('ajaxs.cities-by-state') }}" required>
                                            <option value="" disabled selected>{{ __('select_state') }}</option>
                                            @if ($states)
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->id }}" {{ old('state_id', auth()->user()->state_id) == $state->id ? 'selected' : '' }}>
                                                        {{ $state->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-4 searchselectt">
                                        <label for="city" class="form-label">{{ __('city') }}</label>
                                        <select id="city" class="form-control select2 selectwithsearch" name="city_id" required>
                                            <option value="" disabled selected>{{ __('select_city') }}</option>
                                            @if ($cities)
                                                @foreach ($cities as $city)
                                                    <option value="{{ $city->id }}" {{ old('city_id', auth()->user()->city_id) == $city->id ? 'selected' : '' }}>
                                                        {{ $city->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <label for="postal_code">{{ __('Pin Code') }}</label>
                                    <input type="text" class="form-control" name="postal_code" id="postal_code"
                                           placeholder="{{ __('Pin Code') }}"
                                           value="{{ old('postal_code', Auth()->user()->postal_code) }}" required>
                                    @if ($errors->has('postal_code'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('postal_code') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- New Resume Upload -->
                                <div class="col-sm-6">
                                    <label for="resume">{{ __('Resume') }}</label>
                                    <input type="file" class="form-control" name="resume" id="resume" accept=".pdf,.doc,.docx">
                                    @if ($errors->has('resume'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('resume') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- New Cover Letter Upload -->
                                <div class="col-sm-6">
                                    <label for="cover_letter">{{ __('Cover Letter') }}</label>
                                    <input type="file" class="form-control" name="cover_letter" id="cover_letter" accept=".pdf,.doc,.docx">
                                    @if ($errors->has('cover_letter'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('cover_letter') }}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-12 m-t-10 text-align-center text-align-md-end">
                                    <button class="template-btn w-auto d-inline-block" type="submit">{{ __('Apply Job') }}</button>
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
        $(document).ready(function() {
            $('#country').change(function() {
                var countryId = $(this).val();
                var url = $(this).data('url');

                if (countryId) {
                    $.ajax({
                        url: url,
                        type: 'GET',
                        data: { country_id: countryId },
                        success: function(data) {
                            $('#state').empty().append('<option value="">' + 'Select State' + '</option>');
                            $('#city').empty().append('<option value="">' + 'Select City' + '</option>');

                            $.each(data, function(index, state) {
                                if (index === 0) return;
                                $('#state').append('<option value="' + state.id + '">' + state.text + '</option>');
                            });

                            $('#state').niceSelect('update');
                            $('#state').trigger('change');
                        }
                    });
                } else {
                    $('#state').empty().append('<option value="">' + 'Select State' + '</option>');
                    $('#city').empty().append('<option value="">' + 'Select City' + '</option>');
                }
            });

            $('#state').change(function() {
                var stateId = $(this).val();
                var url = $(this).data('url');

                if (stateId) {
                    $.ajax({
                        url: url,
                        type: 'GET',
                        data: { state_id: stateId },
                        success: function(data) {
                            $('#city').empty().append('<option value="">' + 'Select City' + '</option>');
                            $.each(data, function(index, city) {
                                if (index === 0) return;
                                $('#city').append('<option value="' + city.id + '">' + city.text + '</option>');
                            });
                            $('#city').niceSelect('update');
                        }
                    });
                } else {
                    $('#city').empty().append('<option value="">' + 'Select City' + '</option>');
                }
            });

            $('#state').niceSelect();
            $('#city').niceSelect();
        });
    </script>
@endsection

@push('js')
    <script src="{{ static_asset('admin/js/countries.js') }}"></script>
@endpush
