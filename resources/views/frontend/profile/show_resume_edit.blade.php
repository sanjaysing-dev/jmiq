@extends('frontend.layouts.master')
@section('title', __('home'))
@section('content')
<br>
<link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/resume-edit-style.css') }}?v={{ time() }}">

<div class="preview-temp">
    @php
    use Illuminate\Support\Facades\Crypt;

    $encryptedId = Crypt::encryptString(Auth::id());
    $encryptedType = Crypt::encryptString($type);
    @endphp
  
    <a href="{{url('resume-view', $type)}}" target="_blank" class="btn btn-primary">Preview Template</a>
    <button type="button" id="_share"
        data-url="{{ url('resume/preview/' . $shortId . '/' . $shortType) }}"
        class="btn btn-outline-primary _shareableLink" title="Share">
        <i class="fa fa-share-alt"></i>
    </button>
</div>
</br>
<div class="container mt-4">
    <div class="card border border-secondary shadow-sm">
        <div class="card-header bg-light text-dark d-flex justify-content-between align-items-center" style="background: blue !important;">
            <h5 class="mb-0" style="color: #fff;">
                <i class="fa fa-file-upload me-2"></i> Upload Resume <small class="text-muted" style="color: #fff;">(optional)</small>
            </h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-sm-12">
                    <label for="resumeFile" class="form-label text-muted">
                        Uploading a resume can help autofill some details
                    </label>
                    <input type="file" name="file" id="resumeFile" class="form-control" accept=".pdf,.doc,.docx">
                    <div class="form-text text-muted">
                        Supported formats: PDF, DOC, DOCX. Max size: 5MB
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="resumeSpinner" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:white;padding:10px 20px;border:1px solid #ccc;border-radius:5px;z-index:9999;">
  Loading... Please wait
</div>



<!--====== Start Edit Profile Section ======-->
<div class="container mobui">
    <div class="alert-section">
        @if(request('error') === 'missing_fields' && session('resume_missing_fields'))
        @php
        $fields = session('resume_missing_fields');
        $formattedFields = array_map(function ($field) {
        return ucwords(str_replace('_', ' ', str_replace('-', ' ', $field)));
        }, $fields);
        @endphp

        <div class="alert alert-danger">
            Please complete the following fields before generating resume:
            {{ implode(', ', $formattedFields) }}
        </div>
        @endif


        @if(session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
        @else
        <div class="alert alert-success mt-3" style="display:none"> No error found </div>
        @endif
        @error('field_name')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

        <div class=" mb-4 mt-3" id="">
        <div class="">

            <div id="collapseAdvance" class="" aria-labelledby="headingAdvance" data-bs-parent="#advanceProfileAccordion">
                <div class="accordion-body mt-5">
                    <form id="resumeForm" method="POST" action="{{ route('update-resume') }}" class="user-form p-0"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" value="{{ Auth()->user()->id }}" name="user_id">
                        <input type="hidden" value="{{ $type }}" name="resume_type">
                        <input type="hidden" value="yes" name="show_graph">
                        <div class="card">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4>{{ __('Introduction') }}</h4>
                            </div>
                            <div class="row uprow">
                                <div class="col-sm-6">
                                    <label for="first_name">{{__('first_name') }}</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name"
                                        placeholder="{{__('first_name') }}"
                                        value="{{ old('first_name', $user_detail->first_name) }}">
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
                                        value="{{ old('last_name', $user_detail->last_name) }}">
                                    @if ($errors->has('last_name'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('last_name') }}</p>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    <label for="phone">{{ __('phone') }}</label>
                                    <input type="tel"
                                        class="form-control"
                                        name="phone"
                                        id="phone"
                                        placeholder="{{ __('phone') }}"
                                        value="{{ old('phone', $user_detail->phone) }}"
                                        maxlength="12"
                                        pattern="[0-9]{1,12}"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12)">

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
                                        value="{{ old('email', $user_detail->email) }}">
                                    @if ($errors->has('email'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('email') }}</p>
                                    </div>
                                    @endif
                                </div>


                                @if(in_array('introduction', $necessary_profile_meta_fields))
                                <div class="col-12 mb-3">
                                    <label for="Introduction">{{ __('About Your Self') }}</label>
                                    <textarea class="form-control"
                                        name="introduction"
                                        id="introduction"
                                        placeholder="{{ __('Profile headline') }}">{{ old('introduction', $profile_meta->introduction ?? '') }}</textarea>
                                    @if ($errors->has('introduction'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('introduction') }}</p>
                                    </div>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>

                        @if(in_array('social_links', $necessary_profile_meta_fields))
                        <div class="card mt-5">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4>Social Links </h4>
                            </div>
                            <div class="row uprow">
                                <div class="col-sm-4">
                                    <label for="social-links">{{__('FaceBook') }}</label>
                                    <input type="text" class="form-control" name="social_links[facebook]" id="social_links"
                                        placeholder="{{__('Facebook Link') }}"
                                        value="{{ old('social_links', $social_links['facebook'] ?? '') }}">
                                    @if ($errors->has('social_links'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('social_links') }}</p>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-sm-4">
                                    <label for="social-links">{{__('Twitter') }}</label>
                                    <input type="text" class="form-control" name="social_links[twitter]" id="social_links_twitter"
                                        placeholder="{{__('Twitter') }}"
                                        value="{{ old('social_links', $social_links['twitter'] ?? '') }}">
                                </div>
                                <div class="col-sm-4">
                                    <label for="social-links">{{__('Instagram') }}</label>
                                    <input type="text" class="form-control" name="social_links[instagram]" id="social_links_instagram"
                                        placeholder="{{__('Instagram Link') }}"
                                        value="{{ old('social_links', $social_links['instagram'] ?? '') }}">
                                </div>
                                <div class="col-sm-4">
                                    <label for="social-links">{{__(' Pinterest') }}</label>
                                    <input type="text" class="form-control" name="social_links[pinterest]" id="social_links"
                                        placeholder="{{__('Pinterest Link') }}"
                                        value="{{ old('social_links', $social_links['pinterest'] ?? '') }}">
                                </div>
                                <div class="col-sm-4">
                                    <label for="social-links">{{__('Skype') }}</label>
                                    <input type="text" class="form-control" name="social_links[skype]" id="social_links"
                                        placeholder="{{__('Skype Link') }}"
                                        value="{{ old('social_links', $social_links['skype'] ?? '') }}">
                                </div>
                                <div class="col-sm-4">
                                    <label for="social-links">{{__('Linkedin') }}</label>
                                    <input type="text" class="form-control" name="social_links[linkedin]" id="social_links"
                                        placeholder="{{__('linkedin') }}"
                                        value="{{ old('social_links', $social_links['linkedin'] ?? '') }}">
                                    @if ($errors->has('social_links'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('social_links') }}</p>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-sm-4">
                                    <label for="social-links">{{__('Website Link') }}</label>
                                    <input type="text" class="form-control" name="social_links[websitelink]" id="social_links_websitelink"
                                        placeholder="{{__('Website Link') }}"
                                        value="{{ old('social_links', $social_links['websitelink'] ?? '') }}">
                                    @if ($errors->has('social_links'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('social_links') }}</p>
                                    </div>
                                    @endif
                                </div>
                                @if(in_array('behance', $necessary_additional_fields))

                                <div class="col-sm-4">
                                    <label for="additional_fields_behance">{{ __('Behance') }}</label>
                                    <input type="text"
                                        class="form-control"
                                        name="additional_fields[behance]"
                                        id="additional_fields_behance"
                                        placeholder="{{ __('Behance Link') }}"
                                        value="{{ old('additional_fields.behance', $behance ?? '') }}">
                                </div>
                                @endif
                                @if(in_array('you-tube', $necessary_additional_fields))
                                <div class="col-sm-4">
                                    <label for="additional_fields_you_tube">{{ __('YouTube') }}</label>
                                    <input type="text"
                                        class="form-control"
                                        name="additional_fields[you_tube]"
                                        id="additional_fields_you_tube"
                                        placeholder="{{ __('YouTube Link') }}"
                                        value="{{ old('additional_fields.you_tube', $you_tube ?? '') }}">
                                </div>
                                @endif
                            </div>



                        </div>
                        @endif
                        <div class="user-address mt-10">
                            <div class="card mt-5">


                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Address </h4>
                                </div>
                                <div class="row uprow">
                                    <div class="col-sm-6">
                                        <label for="address">{{__('Address Line 1') }}</label>
                                        <input type="text" class="form-control" name="address" id="address"
                                            placeholder="{{__('Address Line 1') }}"
                                            value="{{ old('address', $user_detail->address) }}">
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
                                            value="{{ old('address2', $user_detail->address2) }}">
                                        @if ($errors->has('address2'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('address2') }}</p>
                                        </div>
                                        @endif
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="mb-2 searchselectt">
                                            <label for="country" class="form-label">{{__('country') }}</label>
                                            <select class="form-control select2 selectwithsearch" onchange="getState(this,'','','');" id="country" name="country_id" data-url="{{ route('ajaxs.states-by-country') }}">
                                                <option value="" disabled selected>{{ __('select_country') }}</option>
                                                @foreach($countries as $country)
                                                <option
                                                    value="{{ ($country->id) }}" {{ (old('country_id') == $country->id || ( Auth::check() && Auth::user()->country_id == $country->id) ) ? 'selected' : ''  }}>{{ $country->name }}</option>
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
                                                <option value="" disabled>{{ __('select_state') }}</option>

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
                                        <label for="postal_code">{{ __('Pin Code') }}</label>
                                        <input type="text"
                                            class="form-control"
                                            name="postal_code"
                                            id="postal_code"
                                            placeholder="{{ __('Pin Code') }}"
                                            value="{{ old('postal_code',  $user_detail->postal_code) }}"
                                            maxlength="6"
                                            pattern="[0-9]{6}"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,6)">

                                        @if ($errors->has('postal_code'))
                                        <div class="nk-block-des text-danger">
                                            <p>{{ $errors->first('postal_code') }}</p>
                                        </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                        @php
                        $professionArray   = array(
                            'highest_qualification',
                            'graduation_year',
                            'university',
                            'specialization',
                            'employment_status',
                            'work_experience',
                            'current_job_title',
                            'current_company',
                            'preferred_job_roles',
                            'preferred_industry',
                            'preferred_locations',
                        );
                        @endphp
                        @if(!empty(array_intersect($professionArray,$necessary_jobseeker_profiles_fields)) )
                        <div class="card mt-5">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4>{{ __('Professional Details') }}</h4>
                            </div>
                            <div class="row uprow">
                                @php
                                $fields = [
                                'highest_qualification' => 'Highest Qualification',
                                'graduation_year' => 'Year of Graduation',
                                'university' => 'University/Institute Name',
                                'specialization' => 'Specialization / Stream',
                                ];
                                @endphp

                                @if(array_intersect(array_keys($fields), $necessary_jobseeker_profiles_fields))

                                @foreach ($fields as $name => $label)
                                @if(in_array($name, $necessary_jobseeker_profiles_fields))
                                <div class="col-sm-6 mb-3">
                                    <label for="{{ $name }}">{{ __($label) }}</label>
                                    <input
                                        type="{{ $name === 'graduation_year' ? 'number' : 'text' }}"
                                        class="form-control"
                                        name="{{ $name }}"
                                        id="{{ $name }}"
                                        value="{{ old($name, $jobseeker->$name ?? '') }}"
                                        placeholder="{{ __($label) }}">
                                    @error($name)
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                @endif
                                @endforeach
                                @endif

                            </div>

                            <!-- Employment Status -->

                            <div class="row uprow1">
                                <div class="row mb-4">
                                    @foreach ([
                                    'work_experience' => 'Total Work Experience',
                                    'current_job_title' => 'Current Job Title',
                                    'current_company' => 'Current Company',
                                    'preferred_job_roles' => 'Preferred Job Role(s)',
                                    'preferred_industry' => 'Preferred Industry / Sector',
                                    'preferred_locations' => 'Preferred Work Location(s)'
                                    ] as $name => $label)

                                    @if(in_array($name, $necessary_jobseeker_profiles_fields))

                                    <div class="col-sm-6 mb-3">
                                        <label for="{{ $name }}">{{ __($label) }}</label>
                                        <input type="{{ $name === 'graduation_year' ? 'number' : 'text' }}" class="form-control" name="{{ $name }}" id="{{ $name }}" value="{{ old($name,$jobseeker->$name ?? '') }}" placeholder="{{ __($label) }}" {{ in_array($name, ['current_job_title', 'current_company']) ? '' : '' }}>
                                        @error($name)
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    @endif
                                    @endforeach
                                </div>

                                @php
                                $selectedStatus = old('employment_status', $jobseeker->employment_status ?? '');
                                @endphp

                                @if(in_array('employment_status', $necessary_jobseeker_profiles_fields))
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
                                @endif

                                @if(in_array('nature_of_job', $necessary_profile_meta_fields))
                                <div class="col-sm-6 mb-3">
                                    <label for="nature_of_job">{{ __('Nature of job') }}</label>
                                    <select class="form-control" name="nature_of_job" id="nature_of_job">
                                        <option value="" disabled {{ old('nature_of_job', $profile_meta->nature_of_job ?? '') == '' ? 'selected' : '' }}>
                                            {{ __('Select Status') }}
                                        </option>
                                        <option value="full_time" {{ old('nature_of_job', $profile_meta->nature_of_job ?? '') == 'full time' ? 'selected' : '' }}>
                                            {{ __('Full Time') }}
                                        </option>
                                        <option value="part_time" {{ old('nature_of_job', $profile_meta->nature_of_job ?? '') == 'part time' ? 'selected' : '' }}>
                                            {{ __('Part Time') }}
                                        </option>
                                    </select>
                                    @error('nature_of_job')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                @endif



                                @if(in_array('preferred_shift', $necessary_profile_meta_fields))
                                <div class="col-sm-6 mb-3">
                                    <label for="preferred_shift">{{ __('Preferred shift') }}</label>
                                    <select class="form-control" name="preferred_shift" id="preferred_shift">
                                        <option value="" disabled {{ old('preferred_shift', $profile_meta->preferred_shift ?? '') == '' ? 'selected' : '' }}>
                                            {{ __('Select Shift') }}
                                        </option>
                                        <option value="day" {{ old('preferred_shift', $profile_meta->preferred_shift ?? '') == 'day' ? 'selected' : '' }}>
                                            {{ __('Day') }}
                                        </option>
                                        <option value="night" {{ old('preferred_shift', $profile_meta->preferred_shift ?? '') == 'night' ? 'selected' : '' }}>
                                            {{ __('Night') }}
                                        </option>
                                    </select>
                                    @error('preferred_shift')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                @endif

                                @if(in_array('current_salary', $necessary_profile_meta_fields))
                                @php
                                $current_salary = old('current_salary', $profile_meta->current_salary ?? '');
                                @endphp
                                <div class="col-sm-6">
                                    <label for="email">{{__('Current salary') }}</label>
                                    <input type="text" class="form-control" name="current_salary" id="current_salary"
                                        placeholder="{{__('current salary') }}"
                                        value="{{ old($current_salary,$profile_meta->current_salary ?? '') }}">
                                    @if ($errors->has('current_salary'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('current_salary') }}</p>
                                    </div>
                                    @endif
                                </div>
                                @endif
                                @if(in_array('current_city', $necessary_profile_meta_fields))
                                @php
                                $current_city = old('current_city', $profile_meta->current_city ?? '');
                                @endphp
                                <div class="col-sm-6">
                                    <label for="current_city">{{__('Current City') }}</label>
                                    <input type="text" class="form-control" name="current_city" id="current_city"
                                        placeholder="{{__('current city') }}"
                                        value="{{ old($current_city,$profile_meta->current_city ?? '') }}">
                                    @if ($errors->has('current_city'))
                                    <div class="nk-block-des text-danger">
                                        <p>{{ $errors->first('current_city') }}</p>
                                    </div>
                                    @endif
                                </div>
                                @endif
                                <!-- current_salary -->

                                @if(in_array('notice_period', $necessary_jobseeker_profiles_fields))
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
                                @endif
                            </div>
                        </div>
                        @endif

                        @php
                        $professionArray2   = array(
                            'current_experience',
                            
                            
                        );
                        @endphp
                     
                        @if(!empty(array_intersect($professionArray2,$necessary_profile_meta_fields)) )

                        <div class="card mt-5">

                            @if(in_array('current_experience', $necessary_profile_meta_fields))
                            <div class="mb-4">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0">{{ __('Current Experience') }}</h4>
                                </div>
                                <div class="row g-3 uprow">
                                    <div class="col-md-4">
                                        <label class="form-label">Joining Date</label>
                                        <input type="date" name="current_experience[joining_date]" class="form-control"
                                            value="{{ old('current_experience.joining_date', $current_experience->joining_date ?? '') }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Company Name</label>
                                        <input type="text" name="current_experience[company_name]" class="form-control"
                                            value="{{ old('current_experience.company_name', $current_experience->company_name ?? '') }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Designation</label>
                                        <input type="text" name="current_experience[designation]" class="form-control"
                                            value="{{ old('current_experience.designation', $current_experience->designation ?? '') }}">
                                    </div>
                                </div>

                                <div class="mt-3 uprow1">
                                    <label class="form-label">Job Profile (small writeup)</label>
                                    <textarea class="form-control"
                                        name="current_experience[job_profile]"
                                        rows="3"
                                        placeholder="Describe your job role briefly">{{ old('current_experience.job_profile', $current_experience->job_profile ?? '') }}</textarea>
                                </div>
                            </div>
                            @endif

                            <div class="row mb-4 uprow1">
                                @if(in_array('current_industry', $necessary_profile_meta_fields))
                                <div class="col-sm-6 mb-3">
                                    <label for="current_industry">{{ __('Current Industry') }}</label>

                                    <select class="form-control" name="current_industry" id="current_industry">
                                        <option value="" disabled>{{ __('Select Industry') }}</option>
                                        <option value="IT">{{ __('IT') }}</option>
                                        <option value="Medical">{{ __('Medical') }}</option>
                                        <option value="Finance">{{ __('Finance') }}</option>
                                        <option value="Education">{{ __('Education') }}</option>
                                        <option value="Manufacturing">{{ __('Manufacturing') }}</option>
                                        <option value="Retail">{{ __('Retail') }}</option>
                                        <option value="Hospitality">{{ __('Hospitality') }}</option>
                                        <option value="Other">{{ __('Other') }}</option>
                                    </select>
                                    @error('current_industry')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                @endif

                                @if(in_array('current_department', $necessary_profile_meta_fields))
                                <div class="col-sm-6 mb-3">
                                    <label for="current_department">{{ __('Current Department') }}</label>

                                    <select class="form-control" name="current_department" id="current_department">
                                        <option value="" disabled>{{ __('Select Department') }}</option>
                                        <option value="Software Development">{{ __('Software Development') }}</option>
                                        <option value="HR">{{ __('HR') }}</option>
                                        <option value="Sales">{{ __('Sales') }}</option>
                                        <option value="Marketing">{{ __('Marketing') }}</option>
                                        <option value="Operations">{{ __('Operations') }}</option>
                                        <option value="Customer Support">{{ __('Customer Support') }}</option>
                                        <option value="Administration">{{ __('Administration') }}</option>
                                        <option value="Other">{{ __('Other') }}</option>
                                    </select>
                                    @error('current_department')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                        <!-- Skillset -->
                        @php
                        $professionArray3   = array(
                            'key_skills',
                        
                            
                        );
                        @endphp
                        @if(!empty(array_intersect($professionArray3,$necessary_jobseeker_profiles_fields)) )
                        <div class="card mt-5">

                            @php
                            $have_skill = explode(",", $jobseeker->key_skills ?? '');
                            @endphp

                            @if(in_array('key_skills', $necessary_jobseeker_profiles_fields))
                            <!-- Simple Multi-select Skills -->
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4>{{ __('Professional Skills') }}</h4>
                            </div>
                            <div class="row mb-4 uprow">
                                <div class="col-sm-12 mb-3">
                                    <label for="key_skills">{{ __('Key Skills') }}</label>
                                    <select class="form-control select2" name="key_skills[]" id="key_skills" multiple>
                                        @foreach ($skills as $skill)
                                        <option value="{{ $skill['name'] }}"
                                            {{ (collect(old('key_skills'))->contains($skill['name']) || in_array($skill['name'], $have_skill)) ? 'selected' : '' }}>
                                            {{ $skill['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <small>{{ __('Type or select multiple skills') }}</small>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        @php
                        $professionArray4   = array(
                            'skills_with_rating',
                        
                            
                        );
                        @endphp
                        @if(!empty(array_intersect($professionArray4,$necessary_jobseeker_profiles_fields)) )
                        <div class="card mt-5">

                            @if(in_array('skills_with_rating', $necessary_jobseeker_profiles_fields))
                            @php
                            $skillsData = old('key_skills', json_decode($jobseeker->skills_with_rating ?? '[]', true));
                            @endphp
                            <!-- Skill Graph Section -->

                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                @if($type == 'template15')
                                <h4>{{ __('DEVELOPMENT') }}</h4>
                                <p>(Please add max 4)</p>
                                @else

                                <h4>{{ __('Professional Skills (with Ratings)') }}</h4>

                                @endif
                            </div>
                            <div class="mt-3">
                                <button type="button" id="addSkill" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                            </div>
                            <div id="skillsWrapper" class="mt-4">
                                @if(!empty($skillsData) && count($skillsData) > 0)
                                @foreach($skillsData as $index => $sk)
                                <div class="row g-3 align-items-end skill-row mb-2 uprow">
                                    <div class="col-md-5">
                                        <label class="form-label">Skill</label>
                                        <select class="form-control selectpicker" data-live-search="true" data-size="8" name="skills_with_rating[{{ $index }}][skill]">
                                            <option value="">Select Skill</option>
                                            @foreach ($skills as $skill)
                                            <option value="{{ $skill['name'] }}"
                                                {{ ($sk['skill'] ?? '') == $skill['name'] ? 'selected' : '' }}>
                                                {{ $skill['name'] }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">Rate Yourself (1-5)</label>
                                        <select class="form-control" name="skills_with_rating[{{ $index }}][rating]">
                                            <option value="">Select</option>
                                            @for($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}" {{ ($sk['rating'] ?? '') == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                                </option>
                                                @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-grid">
                                        <button type="button" class="btn btn-danger remove-skill w-50 _lang {{ $index == 0 ? 'd-none' : '' }}" style="padding: 0px 23px 0 23px !important; width: 5% !important;">-</button>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <!-- Default blank row -->
                                <div class="row g-3 align-items-end skill-row mb-2 uprow">
                                    <div class="col-md-5">
                                        <label class="form-label">Skill</label>
                                        <select class="form-control selectpicker" data-live-search="true" data-size="8" name="skills_with_rating[0][skill]">
                                            <option value="">Select Skill</option>
                                            @foreach ($skills as $skill)
                                            <option value="{{ $skill['name'] }}">{{ $skill['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">Rate Yourself (1-5)</label>
                                        <select class="form-control" name="skills_with_rating[0][rating]">
                                            <option value="">Select</option>
                                            @for($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-grid">
                                        <button type="button" class="btn btn-danger remove-skill w-50 _lang d-none" style="padding: 0px 23px 0 23px !important; width: 5% !important;">-</button>
                                    </div>
                                </div>
                                @endif
                            </div>


                            <!-- Add new skill button -->


                            @endif
                        </div>
                        @endif
                        <!-- cooking-skill -->
                        @if(in_array('cooking-skill', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Cooking Skills') }}</h4>
                                </div>
                                <div class="row mb-4 uprow">
                                    <div class="col-sm-12 mb-3">
                                        <label for="cooking_skills">{{ __('Select Cooking Skills') }}</label>
                                        <select class="form-control select2" name="additional_fields[cooking_skill][]" id="cooking_skills" multiple>
                                            @foreach ($availableCookingSkills as $key => $label)
                                            <option value="{{ $key }}"
                                                {{ (collect(old('additional_fields.cooking_skill', $cooking_skills ?? []))->contains($key)) ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                            @endforeach
                                        </select>

                                        <small>{{ __('Choose one or more cooking skills') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(in_array('expertise-skill', $necessary_additional_fields))
                        <div class="card mt-5">
    @php
        $have_skill = [];
        if ($profile_meta && $profile_meta->additional_fields) {
            $decoded = json_decode($profile_meta->additional_fields, true);
            $have_skill = $decoded['expertise_skill'] ?? [];
        }
    @endphp

    
        <!-- Professional Skills Section -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4>{{ __('Expertise Skill') }}</h4>
        </div>

        <div class="card-body">
            <div class="row mb-4 uprow">
                <div class="col-sm-12 mb-3">
                    <label for="expertise-skill" class="form-label">{{ __('Key Skills') }}</label>
                    <select class="form-control select2" 
                            name="additional_fields[expertise_skill][]" 
                            id="expertise-skill" 
                            multiple>
                        @foreach ($availableexpertSkills as $skill)
                           <option value="{{ $skill }}"
    {{ (collect(old('additional_fields.expertise_skill', $have_skill))->contains($skill)) ? 'selected' : '' }}>
    {{ $skill }}
</option>

                        @endforeach
                    </select>
                    <small class="form-text text-muted">{{ __('Type or select multiple skills') }}</small>
                </div>
            </div>
        </div>
</div>
 @endif

                        <!-- soft skill -->
                        @if(in_array('soft-skills', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Soft Skills') }}</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="addSoftSkill" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                                </div>
                                <div id="softSkillsWrapper" class="mt-4">
                                    @if(!empty($softSkills) && count($softSkills) > 0)
                                    @foreach($softSkills as $index => $ss)
                                    <div class="row g-3 align-items-end soft-skill-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Skill</label>
                                            <select class="form-control"
                                                name="additional_fields[soft_skills][{{ $index }}][skill]">
                                                <option value="">Select Soft Skill</option>
                                                @foreach($availableSoftSkill as $skill)
                                                <option value="{{ $skill }}" {{ ($ss['skill'] ?? '') == $skill ? 'selected' : '' }}>
                                                    {{ $skill }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Rate Yourself (1-5)</label>
                                            <select class="form-control"
                                                name="additional_fields[soft_skills][{{ $index }}][rating]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ ($ss['rating'] ?? '') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                    </option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button"
                                                class="btn btn-danger _lang remove-soft-skill w-50 {{ $loop->first ? 'd-none' : '' }}">
                                                -
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end soft-skill-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Skill</label>
                                            <select class="form-control" name="additional_fields[soft_skills][0][skill]">
                                                <option value="">Select Soft Skill</option>
                                                @foreach($availableSoftSkill as $skill)
                                                <option value="{{ $skill }}">{{ $skill }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Rate Yourself (1-5)</label>
                                            <select class="form-control" name="additional_fields[soft_skills][0][rating]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger _lang remove-soft-skill w-50 d-none">-</button>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Add new soft skill button -->

                            </div>
                        </div>
                        @endif

                        <!-- talent-acquisition -->
                        @if(in_array('talent-acquisition', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4>{{ __('Talent Skills') }}</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="addTalenAcquisition" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+ </button>
                                    
                            <div id="addTalenAcquisitionWrapper" class="mt-4">
                                @if(!empty($talent_acquisition) && count($talent_acquisition) > 0)
                                @foreach($talent_acquisition as $index => $ss)
                                <div class="row g-3 talent-acquisition-row align-items-end mb-2 uprow">
                                    <div class="col-md-4">
                                        <label class="form-label">Title</label>
                                        <input type="text"
                                            name="additional_fields[talent_acquisition][{{ $index }}][title]"
                                            class="form-control"
                                            value="{{ $ss['title'] ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Description</label>
                                        <input type="text" name="additional_fields[talent_acquisition][{{ $index }}][description]" class="form-control" value="{{ $ss['description'] ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Total Endorsements</label>
                                        <input type="number" name="additional_fields[talent_acquisition][{{ $index }}][endorsements]" class="form-control" max="9999" value="{{ $ss['endorsements'] ?? '' }}">
                                    </div>
                                    <div class="col-md-2 d-grid">
                                        <button type="button" class="btn btn-danger remove-talent-acquisition w-50 {{ $loop->first ? 'd-none' : '' }}">-</button>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <!-- Default blank row -->
                                <div class="row g-3 align-items-end mb-2 uprow">
                                    <div class="col-md-4">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="additional_fields[talent_acquisition][0][title]" class="form-control" value="">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Description</label>
                                        <input type="text" name="additional_fields[talent_acquisition][0][description]" class="form-control" value="">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Total Endorsements</label>
                                        <input type="number" name="additional_fields[talent_acquisition][0][endorsements]" class="form-control" maxlength="4"
                                            oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,4)">
                                    </div>
                                    <div class="col-md-2 d-grid">
                                        <button type="button" class="btn btn-danger remove-talent-acquisition w-50 d-none" style="padding: 0; margin: 0px 0 25px 0;">-</button>
                                    </div>
                                </div>
                                @endif

                            </div>
                            

                            <!-- Add Talent skill button -->
                                </div>
                        </div>
                        @endif

                        <!-- graphic-design -->
                        @if(in_array('graphic-design', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                @if($type == 'template15')
                                <h4>{{ __('SOFTWARE') }}</h4>
                                <p>(Please add max 3)</p>
                                @else

                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Graphic Design') }}</h4>
                                </div>
                                @endif

                                <button type="button" id="addGraphicDesign" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>

                                <div id="graphicDesignWrapper" class="mt-4">
                                    @if(!empty($graphic_design) && count($graphic_design) > 0)
                                    @foreach($graphic_design as $index => $gd)
                                    <div class="row g-3 align-items-end graphic-design-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Graphic Skill</label>
                                            <select class="form-control"
                                                name="additional_fields[graphic_design][{{ $index }}][skill]">
                                                <option value="">Select Graphic Design Skill</option>
                                                @foreach($availableGraphicDesign as $skill)
                                                <option value="{{ $skill }}" {{ ($gd['skill'] ?? '') == $skill ? 'selected' : '' }}>
                                                    {{ $skill }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Rate Yourself (1-5)</label>
                                            <select class="form-control"
                                                name="additional_fields[graphic_design][{{ $index }}][rating]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ ($gd['rating'] ?? '') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                    </option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button"
                                                class="btn btn-danger remove-graphic-design w-50 _lang {{ $loop->first ? 'd-none' : '' }}" style="padding: 0 21px 0 21px !important; width: 5% !important;">
                                                -
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end graphic-design-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Graphic Skill</label>
                                            <select class="form-control" name="additional_fields[graphic_design][0][skill]">
                                                <option value="">Select Graphic Design Skill</option>
                                                @foreach($availableGraphicDesign as $skill)
                                                <option value="{{ $skill }}">{{ $skill }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Rate Yourself (1-5)</label>
                                            <select class="form-control" name="additional_fields[graphic_design][0][rating]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger remove-graphic-design w-50 _lang d-none" style="padding: 0 21px 0 21px !important; width: 5% !important;">-</button>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Add new graphic design button -->

                            </div>
                        </div>
                        @endif

                        <!-- uiux-design -->
                        @if(in_array('uiux-design', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('UI/UX Design') }}</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="addUiuxDesign" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                                </div>
                                <div id="uiuxDesignWrapper" class="mt-4">
                                    @if(!empty($uiux_design) && count($uiux_design) > 0)
                                    @foreach($uiux_design as $index => $ud)
                                    <div class="row g-3 align-items-end uiux-design-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Skill</label>
                                            <select class="form-control"
                                                name="additional_fields[uiux_design][{{ $index }}][skill]">
                                                <option value="">Select UI/UX Skill</option>
                                                @foreach($availableUiuxDesign as $skill)
                                                <option value="{{ $skill }}" {{ ($ud['skill'] ?? '') == $skill ? 'selected' : '' }}>
                                                    {{ $skill }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Rate Yourself (1-5)</label>
                                            <select class="form-control"
                                                name="additional_fields[uiux_design][{{ $index }}][rating]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ ($ud['rating'] ?? '') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                    </option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button"
                                                class="btn btn-danger remove-uiux-design w-50 _lang {{ $loop->first ? 'd-none' : '' }}" style="padding: 0 21px 0 21px !important; width: 5% !important;">
                                                -
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end uiux-design-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Skill</label>
                                            <select class="form-control" name="additional_fields[uiux_design][0][skill]">
                                                <option value="">Select UI/UX Skill</option>
                                                @foreach($availableUiuxDesign as $skill)
                                                <option value="{{ $skill }}">{{ $skill }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Rate Yourself (1-5)</label>
                                            <select class="form-control" name="additional_fields[uiux_design][0][rating]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger remove-uiux-design w-50 _lang d-none" style="padding: 0 21px 0 21px !important; width: 5% !important;">-</button>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Add new uiux skill button -->

                            </div>
                        </div>
                        @endif

                        <!-- honors-awards -->
                       @if(in_array('honors-awards', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Honors & Awards') }}</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="addHonorAward" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                                </div>
                                <div id="honorsAwardsWrapper" class="mt-4">
                                    @if(!empty($honors_awards) && count($honors_awards) > 0)
                                    @foreach($honors_awards as $index => $award)
                                    <div class="row g-3 align-items-end honors-awards-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[honors_awards][{{ $index }}][title]"
                                                value="{{ $award['title'] ?? '' }}"
                                                placeholder="e.g., Best Design Award">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Organization / Event</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[honors_awards][{{ $index }}][organization]"
                                                value="{{ $award['organization'] ?? '' }}"
                                                placeholder="e.g., Fantastic University">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Year</label>
                                            <input type="number" class="form-control"
                                                name="additional_fields[honors_awards][{{ $index }}][year]"
                                                value="{{ $award['year'] ?? '' }}"
                                                maxlength="4"
                                                oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,4)"
                                                placeholder="YYYY">
                                        </div>
                                          <div class="col-md-12">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control"
                                            name="additional_fields[honors_awards][{{ $index }}][description]"
                                            rows="3">
                                            @if(isset($award['description']))
                                            {{ $award['description'] ?? '' }}
                                            @endif
                                            </textarea>
                                         </div>

                                        <div class="col-md-1 d-grid">
                                            <button type="button"
                                                class="btn btn-danger remove-honor-award w-50 {{ $loop->first ? 'd-none' : '' }}" style="padding: 0 21px 0 21px; width: 5% !important; margin: 0 0 22px 0;">
                                                -
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end honors-awards-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[honors_awards][0][title]"
                                                placeholder="e.g., Best Design Award">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Organization / Event</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[honors_awards][0][organization]"
                                                placeholder="e.g., Fantastic University">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Year</label>
                                            <input type="number" class="form-control"
                                                name="additional_fields[honors_awards][0][year]"
                                                maxlength="4"
                                                oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,4)"
                                                placeholder="YYYY">
                                        </div>
                                         <div class="col-md-12">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control"
                                            name="additional_fields[honors_awards][{{ $index }}][description]"
                                            rows="3">
                                            </textarea>
                                         </div>
                                        <div class="col-md-1 d-grid">
                                            <button type="button" class="btn btn-danger remove-honor-award w-50 d-none" style="padding: 0 21px 0 21px; width: 5% !important; margin: 0 0 22px 0;">-</button>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Add new award button -->

                            </div>
                        </div>
                        @endif

                        <!-- Video Introduction -->
                        @if(in_array('video-introduction', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Video Introduction') }}</h4>
                                </div>
                                <div class="mt-4 uprow">
                                    <label class="form-label">Upload Your Introduction Video</label>
                                    <input
                                        type="file"
                                        name="additional_fields[video_introduction]"
                                        class="form-control"
                                        accept="video/*">
                                </div>

                                @if(!empty($video_introduction))
                                <label class="form-label uprow">Preview:</label>
                                <div class="mt-1 uprow">

                                    <video width="320" height="240" controls>
                                        <source src="{{ asset('storage/' . $video_introduction) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- references -->
                        @if(in_array('reference', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('References') }}</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="addReference" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                                </div>
                                <div id="referencesWrapper" class="mt-4">
                                    @if(!empty($references) && count($references) > 0)
                                    @foreach($references as $index => $ref)
                                    <div class="row g-3 align-items-end reference-row mb-2 uprow">
                                        <div class="col-sm-3">
                                            <label class="form-label">Person Name</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[references][{{ $index }}][person_name]"
                                                value="{{ $ref['person_name'] ?? '' }}"
                                                placeholder="e.g., Mr. Jordan Leonard">
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label">Company </label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[references][{{ $index }}][person_company]"
                                                value="{{ $ref['person_company'] ?? '' }}"
                                                placeholder="e.g.,  XYZ Company">
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label">Position</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[references][{{ $index }}][person_position]"
                                                value="{{ $ref['person_position'] ?? '' }}"
                                                placeholder="e.g., Senior Manager">
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label">Mobile</label>
                                            <input type="tel"
                                                class="form-control"
                                                name="additional_fields[references][{{ $index }}][person_mobile]"
                                                placeholder="{{ __('phone') }}"
                                                value="{{ $ref['person_mobile'] ?? '' }}"
                                                maxlength="12"
                                                pattern="[0-9]{1,12}"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12)">
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label">Email</label>
                                            <input type="email"
                                                class="form-control"
                                                name="additional_fields[references][{{ $index }}][person_email]"
                                                placeholder="{{ __('email') }}"
                                                value="{{ $ref['person_email'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1 d-grid">
                                            <button type="button"
                                                class="btn btn-danger remove-reference w-50 {{ $loop->first ? 'd-none' : '' }}" style="padding: 0 21px 0 21px; width: 5% !important; margin: 0 0 22px 0;">
                                                -
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end reference-row mb-2 uprow">
                                        <div class="col-md-3">
                                            <label class="form-label">Person Name</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[references][0][person_name]"
                                                placeholder="e.g., Mr. Jordan Leonard">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Company </label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[references][0][person_company]"
                                                placeholder="e.g., XYZ Company">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Position</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[references][0][person_position]"
                                                placeholder="e.g., Senior Manager">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Mobile</label>
                                            <input type="tel"
                                                class="form-control"
                                                name="additional_fields[references][0][person_mobile]"
                                                placeholder="{{ __('phone') }}"
                                                value="{{ $ref['person_mobile'] ?? '' }}"
                                                maxlength="12"
                                                pattern="[0-9]{1,12}"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12)">
                                        </div>
                                        <div class="col-sm-2">
                                            <label class="form-label">Email</label>
                                            <input type="email"
                                                class="form-control"
                                                name="additional_fields[references][0][person_email]"
                                                placeholder="{{ __('email') }}"
                                                value="{{ $ref['person_email'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1 d-grid">
                                            <button type="button" class="btn btn-danger remove-reference w-50 d-none" style="padding: 0 21px 0 21px; width: 5% !important; margin: 0 0 22px 0;">-</button>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Add new reference button -->

                        </div>
                        @endif

                        <!-- cover-letter-to -->
                        @if(in_array('cover-letter', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Letter To') }}</h4>
                                </div>
                                <div id="coverLetterToWrapper" class="mt-4">
                                    <div class="row g-3 align-items-end cover-letter-to-row mb-2 uprow">
                                        <div class="col-md-6">
                                            <label class="form-label">Recipient Name</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[cover_letter_to][name]"
                                                value="{{ $cover_letter_to['name'] ?? '' }}"
                                                placeholder="e.g., Mr. Emeher Jordane">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Designation</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[cover_letter_to][designation]"
                                                value="{{ $cover_letter_to['designation'] ?? '' }}"
                                                placeholder="e.g., Manager Of Design Template">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Company</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[cover_letter_to][company]"
                                                value="{{ $cover_letter_to['company'] ?? '' }}"
                                                placeholder="e.g., Gerrios Studios.co">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Address</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[cover_letter_to][address]"
                                                value="{{ $cover_letter_to['address'] ?? '' }}"
                                                placeholder="e.g., Main Street – 500, 09003 London, UK">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Date</label>
                                            <input type="date" class="form-control"
                                                name="additional_fields[cover_letter_to][date]"
                                              value="{{ isset($cover_letter_to['date']) ? $cover_letter_to['date'] : '' }}"
                                                placeholder="e.g., 2016">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- quote -->
                        @if(in_array('quote', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Quote') }}</h4>
                                </div>
                                <div class="row g-3 align-items-end uprow">
                                    <div class="col-12">
                                        <label class="form-label">Enter Quote</label>
                                        <textarea class="form-control"
                                            name="additional_fields[quote]"
                                            rows="3"
                                            placeholder="e.g., Lighten up, just enjoy life, smile more, laugh more, and don’t get so worked up about things" style="border: none; box-shadow: none;">{{ $quote ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- cover letter body -->
                        @if(in_array('cover-letter-body', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Cover Letter Body') }}</h4>
                                </div>
                                <div class="row g-3 uprow">
                                    <!-- Heading / Salutation -->
                                    <div class="col-md-6">
                                        <label class="form-label">Heading / Salutation</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[cover_letter_body][heading]"
                                            value="{{ $cover_letter_body['heading'] ?? '' }}"
                                            placeholder="e.g., TO WHOM IT MAY CONCERN">
                                    </div>

                                    <!-- Language -->
                                    <div class="col-md-6">
                                        <label class="form-label">Language</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[cover_letter_body][language]"
                                            value="{{ $cover_letter_body['language'] ?? '' }}"
                                            placeholder="e.g., Portuguese">
                                    </div>

                                    <!-- Introduction -->
                                    <div class="col-12">
                                        <label class="form-label">Introduction</label>
                                        <textarea class="form-control" rows="2"
                                            name="additional_fields[cover_letter_body][intro]"
                                            placeholder="e.g., Brief opening statement">{{ $cover_letter_body['intro'] ?? '' }}</textarea>
                                    </div>

                                    <!-- Body Content -->
                                    <div class="col-12">
                                        <label class="form-label">Body Content</label>
                                        <textarea class="form-control" rows="8"
                                            name="additional_fields[cover_letter_body][content]"
                                            placeholder="e.g., Main letter body with multiple paragraphs">{{ $cover_letter_body['content'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Send letter -->
                        @if(in_array('letter-to', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Quote') }}</h4>
                                </div>
                                <div class="row g-3 align-items-end uprow">
                                    <div class="col-md-6">
                                        <label class="form-label">Recipient Name</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[letter_to][name]"
                                            value="{{ $letter_to['name'] ?? '' }}"
                                            placeholder="e.g., Mr. Emeher Jordane">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Enter Quote</label>
                                        <textarea class="form-control"
                                            name="additional_fields[letter_to][content]"
                                            rows="3"
                                            placeholder="e.g., Lighten up, just enjoy life, smile more, laugh more, and don’t get so worked up about things">{{ $letter_to['content'] ?? '' }}
                                        </textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- new education section -->
                        @if(in_array('new-education', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Educational Background') }}</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="addNewEducation" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                                </div>
                                <div id="newEducationWrapper" class="mt-4">
                                    @if(!empty($new_education) && count($new_education) > 0)
                                    @foreach($new_education as $index => $edu)
                                    <div class="row g-3 align-items-end new-education-row mb-2 uprow">
                                        <div class="col-md-6">
                                            <label class="form-label">Course Name</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_education][{{ $index }}][course_name]"
                                                value="{{ $edu['course_name'] ?? '' }}"
                                                placeholder="e.g., Design Communication">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">School / College</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_education][{{ $index }}][school_name]"
                                                value="{{ $edu['school_name'] ?? '' }}"
                                                placeholder="e.g., Jakarta State School">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">From</label>
                                            <input type="date" class="form-control"
                                                name="additional_fields[new_education][{{ $index }}][from_year]"
                                                value="{{ $edu['from_year'] ?? '' }}"
                                                placeholder="e.g., 2016">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">To</label>
                                            <input type="date" class="form-control"
                                                name="additional_fields[new_education][{{ $index }}][to_year]"
                                                value="{{ $edu['to_year'] ?? '' }}"
                                                placeholder="e.g., 2018">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Marks</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_education][{{ $index }}][marks]"
                                                value="{{ $edu['marks'] ?? '' }}"
                                                placeholder="e.g., 75%">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Education Details</label>
                                            <textarea class="form-control" rows="2"
                                                name="additional_fields[new_education][{{ $index }}][education_details]"
                                                placeholder="e.g., Learned fundamentals of design, communication, etc.">{{ $edu['education_details'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-md-12 d-flex">
                                            <button type="button"
                                                class="btn btn-danger remove-new-education w-50 {{ $loop->first ? 'd-none' : '' }}" style="width: 5% !important; padding: 0;">
                                                -
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end new-education-row mb-2 uprow">
                                        <div class="col-md-6">
                                            <label class="form-label">Course Name</label>
                                            <input type="text" class="form-control" name="additional_fields[new_education][0][course_name]" placeholder="e.g., Design Communication">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">School / College</label>
                                            <input type="text" class="form-control" name="additional_fields[new_education][0][school_name]" placeholder="e.g., Jakarta State School">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">From </label>
                                            <input type="date" class="form-control" name="additional_fields[new_education][0][from_year]" placeholder="e.g., 2016">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">To</label>
                                            <input type="date" class="form-control" name="additional_fields[new_education][0][to_year]" placeholder="e.g., 2018">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Marks</label>
                                            <input type="text" class="form-control" name="additional_fields[new_education][0][marks]" placeholder="e.g., 75%">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label">Education Details</label>
                                            <textarea class="form-control" rows="2" name="additional_fields[new_education][0][education_details]" placeholder="e.g., Learned fundamentals of design, communication, etc."></textarea>
                                        </div>

                                        <div class="col-md-12 d-flex justify-content-end">
                                            <button type="button" class="btn btn-danger remove-new-education d-none" style="width: 5% !important; padding: 0;">-</button>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Add new education button -->

                            </div>
                        </div>
                        @endif

                        <!-- spring education -->
                        @if(in_array('spring-education', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0">{{ __('Spring Education') }}</h4>
                                </div>
                                <button type="button" id="addSpringEducation" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>

                                <div id="springEducationWrapper" class="mt-4">
                                    @if(!empty($spring_education) && count($spring_education) > 0)
                                    @foreach($spring_education as $index => $edu)
                                    <div class="row g-3 align-items-end spring-education-row mb-2" data-exp-item style="padding: 8px 40px 26px 40px;">

                                        <div class="col-md-6">
                                            <label class="form-label">Year</label>
                                            <input type="number" class="form-control"
                                                name="additional_fields[spring_education][{{ $index }}][year]"
                                                value="{{ $edu['year'] ?? '' }}"
                                                placeholder="e.g., 2008"
                                                min="1900" max="2099"
                                                oninput="this.value = this.value.slice(0,4)">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">School / University</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[spring_education][{{ $index }}][school]"
                                                value="{{ $edu['school'] ?? '' }}"
                                                placeholder="e.g., University of Illinois at Urbana-Myth">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Course / Degree</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[spring_education][{{ $index }}][degree]"
                                                value="{{ $edu['degree'] ?? '' }}"
                                                placeholder="e.g., Masters of Science in Computer Science">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">GPA</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[spring_education][{{ $index }}][gpa]"
                                                value="{{ $edu['gpa'] ?? '' }}"
                                                placeholder="e.g., 3.67/4.0">
                                        </div>

                                        <!-- Dean's List Fields -->
                                        <div class="col-md-6">
                                            <label class="form-label">Dean's List</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[spring_education][{{ $index }}][dean_list]"
                                                value="{{ $edu['dean_list'] ?? '' }}"
                                                placeholder="Fall 2009, Spring 2010">
                                        </div>

                                        <!-- Honors -->
                                        <div class="col-md-6">
                                            <label class="form-label">Honors / Scholarships</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[spring_education][{{ $index }}][honors]"
                                                value="{{ $edu['honors'] ?? '' }}"
                                                placeholder="e.g., Gates Millennium Scholarship">
                                        </div>

                                        <div class="col-md-12 d-flex justify-content-end">
                                            <button type="button" class="btn btn-danger remove-spring-education" style="width: 5% !important; padding: 0;">-</button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <!-- Default blank row -->
                                <div class="row g-3 align-items-end spring-education-row mb-2" data-exp-item style="padding: 8px 40px 26px 40px;">
                                    <div class="col-md-6">
                                        <label class="form-label">Year</label>
                                        <input type="number" class="form-control"
                                            name="additional_fields[spring_education][0][year]"
                                            placeholder="e.g., 2008"
                                            min="1900" max="2099"
                                            oninput="this.value = this.value.slice(0,4)">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">School / University</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[spring_education][0][school]"
                                            placeholder="e.g., University of Illinois at Urbana-Myth">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Course / Degree</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[spring_education][0][degree]"
                                            placeholder="e.g., Masters of Science in Computer Science">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">GPA</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[spring_education][0][gpa]"
                                            placeholder="e.g., 3.67/4.0">
                                    </div>

                                    <!-- Dean's List Fields -->
                                    <div class="col-md-6">
                                        <label class="form-label">Dean's List</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[spring_education][0][dean_list]"
                                            placeholder="Fall 2009, Spring 2010">
                                    </div>


                                    <!-- Honors -->
                                    <div class="col-md-6">
                                        <label class="form-label">Honors / Scholarships</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[spring_education][0][honors]"
                                            placeholder="e.g., Gates Millennium Scholarship">
                                    </div>

                                    <div class="col-md-12 d-flex justify-content-end">
                                        <button type="button" class="btn btn-danger remove-spring-education" style="width: 5% !important; padding: 0;">-</button>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Add new education button -->
                            {{-- <div class="mt-3">
                                <button type="button" id="addSpringEducation" class="btn btn-success w-auto">+ Add Education</button>
                            </div> --}}
                        </div>
                        @endif





                        @if(in_array('company-data', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h4>To Company Data</h4>
                            </div>

                            <div id="companyDataWrapper">
                                @if(!empty($compant_todata))
                                @foreach($compant_todata as $i => $comp)
                                <div class="mb-4 border p-3 rounded company-data-row">
                                    <div class="row g-3 uprow">
                                        <div class="col-md-4">
                                            <label class="form-label">Date</label>
                                            <input type="date" name="additional_fields[compant_todata][{{ $i }}][date]" class="form-control"
                                                value="{{ $comp['date'] ?? '' }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Owner Name</label>
                                            <input type="text" name="additional_fields[compant_todata][{{ $i }}][name]" class="form-control"
                                                value="{{ $comp['name'] ?? '' }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Designation</label>
                                            <input type="text" name="additional_fields[compant_todata][{{ $i }}][designation]" class="form-control"
                                                value="{{ $comp['designation'] ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control"
                                            name="additional_fields[compant_todata][{{ $i }}][description]"
                                            rows="3">{{ $comp['description'] ?? '' }}</textarea>
                                    </div>

                                    <div class="row g-3 mt-2 uprow1">
                                        <div class="col-md-6">
                                            <label class="form-label">Start Message</label>
                                            <input type="text" name="additional_fields[compant_todata][{{ $i }}][startmessage]" class="form-control"
                                                value="{{ $comp['startmessage'] ?? '' }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Second Message</label>
                                            <input type="text" name="additional_fields[compant_todata][{{ $i }}][secondmessage]" class="form-control"
                                                value="{{ $comp['secondmessage'] ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-2 uprow1">
                                        <div class="col-md-12">
                                            <label class="form-label">Platform</label>
                                            <input type="text" name="additional_fields[compant_todata][0][platforms]" class="form-control" value="{{ $comp['platforms'] ?? '' }}">
                                        </div>

                                    </div>
                                </div>

                                <div class="user-address mt-10">
                                    <div class="row uprow">
                                        <h4>Company Owner Address </h4>
                                        <div class="col-sm-6">
                                            <label for="address">{{__('Address') }}</label>
                                            <input type="text" class="form-control" name="additional_fields[compant_todata][{{ $i }}][address_1]" name="address_1" id="address"
                                                placeholder="{{__('Address Line 1') }}"
                                                value="{{ $comp['address_1'] ?? '' }}">

                                        </div>
                                        <div class="col-sm-6">
                                            <label for="address">{{__('Country') }}</label>
                                            <input type="text" class="form-control" name="additional_fields[compant_todata][{{ $i }}][country]" id="country"
                                                placeholder="{{__('country') }}"
                                                value="{{ $comp['country'] ?? '' }}">

                                        </div>


                                        <div class="col-sm-6">
                                            <label for="address">{{__('Pin Code') }}</label>
                                            <input type="text" class="form-control" name="additional_fields[compant_todata][{{ $i }}][postal_code]" id="postal_code"
                                                placeholder="{{__('Pin Code') }}"
                                                value="{{ $comp['postal_code'] ?? '' }}">

                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <!-- Default empty block if no data -->
                                <div class="mb-4 border p-3 rounded company-data-row">
                                    <div class="row g-3 uprow1">
                                        <div class="col-md-4">
                                            <label class="form-label">Date</label>
                                            <input type="date" name="additional_fields[compant_todata][0][date]" class="form-control" value="">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Owner Name</label>
                                            <input type="text" name="additional_fields[compant_todata][0][name]" class="form-control" value="">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Designation</label>
                                            <input type="text" name="additional_fields[compant_todata][0][designation]" class="form-control" value="">
                                        </div>
                                    </div>

                                    <div class="mt-3 uprow1">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control"
                                            name="additional_fields[compant_todata][0][description]"
                                            rows="3"></textarea>
                                    </div>

                                    <div class="row g-3 mt-2 uprow1">
                                        <div class="col-md-4">
                                            <label class="form-label">Start Message</label>
                                            <input type="text" name="additional_fields[compant_todata][0][startmessage]" class="form-control" value="">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Second Message</label>
                                            <input type="text" name="additional_fields[compant_todata][0][secondmessage]" class="form-control" value="">
                                        </div>

                                    </div>

                                    <div class="row g-3 mt-2 uprow1">
                                        <div class="col-md-4">
                                            <label class="form-label">Platform</label>
                                            <input type="text" name="additional_fields[compant_todata][0][platforms]" class="form-control" value="">
                                        </div>

                                    </div>
                                </div>
                                <div class="user-address mt-10">
                                    <div class="row uprow">
                                        <h4>Company Owner Address </h4>
                                        <div class="col-sm-6">
                                            <label for="address">{{__('Address') }}</label>
                                            <input type="text" class="form-control" name="additional_fields[compant_todata][0][address_1]" name="address_1" id="address"
                                                placeholder="{{__('Address Line 1') }}"
                                                value="">

                                        </div>
                                        <div class="col-sm-6">
                                            <label for="address">{{__('Country') }}</label>
                                            <input type="text" class="form-control" name="additional_fields[compant_todata][0][country]" id="country"
                                                placeholder="{{__('country') }}"
                                                value="{{ $comp['country'] ?? '' }}">

                                        </div>


                                        <div class="col-sm-6">
                                            <label for="address">{{__('Pin Code') }}</label>
                                            <input type="text" class="form-control" name="additional_fields[compant_todata][0][postal_code]" id="postal_code"
                                                placeholder="{{__('Pin Code') }}"
                                                value="">

                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        </div>
                        @endif

                        <!-- achievements -->
                        @if(in_array('achievements', $necessary_additional_fields))
                        <div class="card mt-5">
                            <div id="achievements-wrapper">

                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4 class="mb-3">Achievements</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="add-achievement" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 75px 15px 0 0px !important;">+</button>
                                </div>

                                @if(!empty($achievements) && count($achievements) > 0)
                                @foreach($achievements as $index => $ach)
                                <div class="row g-3 align-items-end achievement-row mb-2 uprow">
                                    <div class="col-md-2">
                                        <label class="form-label">Year</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[achievements][{{ $index }}][year]"
                                            value="{{ $ach['year'] ?? '' }}" placeholder="2015">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Medal</label>
                                        <select class="form-control"
                                            name="additional_fields[achievements][{{ $index }}][medal]">
                                            <option value="">Select Medal</option>
                                            <option value="silver" {{ ($ach['medal'] ?? '') == 'silver' ? 'selected' : '' }}>Silver Medal</option>
                                            <option value="bronze" {{ ($ach['medal'] ?? '') == 'bronze' ? 'selected' : '' }}>Bronze Medal</option>
                                            <option value="silver-gold" {{ ($ach['medal'] ?? '') == 'silver-gold' ? 'selected' : '' }}>Silver and Gold Medal</option>
                                            <option value="gold" {{ ($ach['medal'] ?? '') == 'gold' ? 'selected' : '' }}>Gold Medal</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Competition</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[achievements][{{ $index }}][competition]"
                                            value="{{ $ach['competition'] ?? '' }}" placeholder="Salon Culinaire">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control"
                                            name="additional_fields[achievements][{{ $index }}][location]"
                                            value="{{ $ach['location'] ?? '' }}" placeholder="Bali">
                                    </div>

                                    <div class="col-md-1 d-grid">
                                        <button type="button"
                                            class="btn btn-danger remove-achievement w-50 {{ $loop->first ? 'd-none' : '' }}" style="width: 5% !important; padding: 0 23px 0 23px !important; margin: 0px 0 25px 0 !important;">
                                            -
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                {{-- Default empty row --}}
                                <div class="row g-3 align-items-end achievement-row mb-2 uprow">
                                    <div class="col-md-2">
                                        <label class="form-label">Year</label>
                                        <input type="text" class="form-control" name="additional_fields[achievements][0][year]" placeholder="2015">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Medal</label>
                                        <select class="form-control" name="additional_fields[achievements][0][medal]">
                                            <option value="">Select Medal</option>
                                            <option value="silver">Silver Medal</option>
                                            <option value="bronze">Bronze Medal</option>
                                            <option value="silver-gold">Silver and Gold Medal</option>
                                            <option value="gold">Gold Medal</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Competition</label>
                                        <input type="text" class="form-control" name="additional_fields[achievements][0][competition]" placeholder="Salon Culinaire">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control" name="additional_fields[achievements][0][location]" placeholder="Bali">
                                    </div>

                                    <div class="col-md-1 d-grid">
                                        <button type="button" class="btn btn-danger remove-achievement w-50 d-none" style="width: 5% !important; padding: 0 23px 0 23px !important; margin: 0px 0 25px 0 !important;">-</button>
                                    </div>
                                </div>
                                @endif
                            </div>


                        </div>
                        @endif

                        @if(in_array('previous_experience', $necessary_profile_meta_fields))
                        <div class="card mt-5">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">{{ __('Previous Experience') }}</h4>
                            </div>
                            <div id="experiencesWrapper">
                                @php
                                $experiences = is_array($previous_experience) ? $previous_experience : (array) $previous_experience;
                                @endphp
                                @if(!empty($experiences) && count($experiences) > 0)
                                @foreach($experiences as $i => $exp)
                                <div class="exp-card bg-white mb-3 p-lg-5" data-exp-item>
                                    <div class="exp-actions">
                                        <button type="button" id="addExperience" class="btn btn-primary mt-4 btn-add {{ $i != 0 ? 'd-none' : '' }}" data-add-exp style="padding: 0px 28px 0px 18px;">
                                            +
                                        </button>

                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Company name</label>
                                            <input type="text" class="form-control"
                                                name="previous_experience[{{ $i }}][company_name]"
                                                value="{{ old("previous_experience.$i.company_name", $exp->company_name ?? '') }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Designation</label>
                                            <input type="text" class="form-control"
                                                name="previous_experience[{{ $i }}][designation]"
                                                value="{{ old("previous_experience.$i.designation", $exp->designation ?? '') }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Start date</label>
                                            <input type="date" class="form-control"
                                                name="previous_experience[{{ $i }}][start_date]"
                                                value="{{ old("previous_experience.$i.start_date", $exp->start_date ?? '') }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">End date</label>
                                            <input type="date" class="form-control"
                                                name="previous_experience[{{ $i }}][end_date]"
                                                value="{{ old("previous_experience.$i.end_date", $exp->end_date ?? '') }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Location</label>
                                            <input type="text" class="form-control"
                                                name="previous_experience[{{ $i }}][location]"
                                                value="{{ old("previous_experience.$i.location", $exp->location ?? '') }}">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Job profile (small writeup)</label>
                                            <textarea class="form-control" name="previous_experience[{{ $i }}][job_profile]" rows="3">{{ old("previous_experience.$i.job_profile", $exp->job_profile ?? '') }}</textarea>
                                        </div>

                                    </div>
                                    <button type="button" class="btn btn-danger btn-remove position-absolute bottom-0 end-0 mb-2 me-2 {{ $i == 0 ? 'd-none' : '' }}" data-remove-exp style="width: 5% !important; padding: 0;">−</button>
                                </div>
                                @endforeach
                            </div>
                            @else
                            {{-- Default empty experience card if no data --}}
                            <div class="exp-card bg-white mb-3 p-lg-5" data-exp-item>
                                <div class="exp-actions">
                                    <button type="button" id="addExperience" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="padding: 0 20px 0 18px; margin: 36px 19px 0 0px !important;" data-add-exp>
                                        +
                                    </button>
                                    <div class="col-md-12">
                                        <button type="button" class="circle-btn btn-remove position-absolute d-none" data-remove-exp style="bottom: 0; bottom: 15px; right: 40px; width: 5% !important; padding: 0;">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Company name</label>
                                        <input type="text" class="form-control" name="previous_experience[0][company_name]" placeholder="e.g., Acme Pvt Ltd" value="{{ old('previous_experience.0.company_name') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Designation</label>
                                        <input type="text" class="form-control" name="previous_experience[0][designation]" placeholder="e.g., Software Engineer" value="{{ old('previous_experience.0.designation') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Start date</label>
                                        <input type="date" class="form-control" name="previous_experience[0][start_date]" value="{{ old('previous_experience.0.start_date') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">End date</label>
                                        <input type="date" class="form-control" name="previous_experience[0][end_date]" value="{{ old('previous_experience.0.end_date') }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control"
                                            name="previous_experience[0][location]"
                                            value="{{ old('previous_experience.0.location') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Job profile (small writeup)</label>
                                        <textarea class="form-control" name="previous_experience[0][job_profile]" rows="3">{{ old('previous_experience.0.job_profile') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        @if(in_array('project', $necessary_profile_meta_fields))
                        <div class="container mt-5">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Projects</h4>
                                </div>
                                <div class="card shadow-sm rounded-3">
                                    <div class="card-header bg-white border-0 d-flex justify-content-end gap-2">
                                        <button type="button" class="btn action-btn add-btn" id="addProject" style="padding: 0px 22px 0px 20px; height: 5%;">+</button>
                                    </div>
                                    <div class="card-body" id="projectsWrapper">

                                        @if(!empty($projects) && count($projects) > 0)
                                        @foreach($projects as $i => $project)
                                        <!-- Project Item -->
                                        <div class="project-item rounded p-3 mb-3 position-relative">
                                            <div class="d-flex justify-content-end mb-2">
                                                <button type="button" class="btn action-btn delete-btn {{ $i == 0 ? 'd-none' : '' }}">−</button>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Project Title</label>
                                                    <input type="text" class="form-control"
                                                        name="projects[{{ $i }}][project_title]"
                                                        value="{{ old("projects.$i.project_title", $project['project_title'] ?? '') }}"
                                                        placeholder="Enter project title">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Client</label>
                                                    <input type="text" class="form-control"
                                                        name="projects[{{ $i }}][client]"
                                                        value="{{ old("projects.$i.client", $project['client'] ?? '') }}"
                                                        placeholder="Enter client name">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Duration (Start Date)</label>
                                                    <input type="date" class="form-control"
                                                        name="projects[{{ $i }}][start_date]"
                                                        value="{{ old("projects.$i.start_date", $project['start_date'] ?? '') }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Duration (End Date)</label>
                                                    <input type="date" class="form-control"
                                                        name="projects[{{ $i }}][end_date]"
                                                        value="{{ old("projects.$i.end_date", $project['end_date'] ?? '') }}">
                                                </div>
                                                
                                                  <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Location</label>
                                                    <input type="text" class="form-control"
                                                        name="projects[{{ $i }}][location]"
                                                        value="{{ old("projects.$i.location", $project['location'] ?? '') }}">
                                                </div>

                                                
                                <div class="col-md-6">
                                    <label class="form-label">Project Image</label>
                                    <input type="file" class="form-control"
                                        name="projects[{{ $i }}][image]"
                                        accept="image/*">
                                    @if(!empty($project['image']))
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/projects/' . $project['image']) }}"
                                                 alt="Project Image"
                                                 class="img-thumbnail"
                                                 width="120">
                                        </div>
                                    @endif
                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Detail of Project</label>
                                                <textarea class="form-control" name="projects[{{ $i }}][details]" rows="3" placeholder="Describe the project">{{ old("projects.$i.details", $project['details'] ?? '') }}</textarea>
                                            </div>
                                        </div>

                                       

                                        <!-- End Project Item -->
                                        @endforeach
                                        @else
                                        <!-- Default blank project card -->
                                        <div class="project-item rounded p-3 mb-3 position-relative">
                                            <div class="d-flex justify-content-end mb-2">
                                                <button type="button" class="btn action-btn delete-btn d-none">−</button>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Project Title</label>
                                                    <input type="text" class="form-control" name="projects[0][project_title]" placeholder="Enter project title" value="{{ old('projects.0.project_title') }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Client</label>
                                                    <input type="text" class="form-control" name="projects[0][client]" placeholder="Enter client name" value="{{ old('projects.0.client') }}">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Duration (Start Date)</label>
                                                    <input type="date" class="form-control" name="projects[0][start_date]" value="{{ old('projects.0.start_date') }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Duration (End Date)</label>
                                                    <input type="date" class="form-control" name="projects[0][end_date]" value="{{ old('projects.0.end_date') }}">
                                                </div>
                                            </div>

                                              <div class="row mb-3">
                                            <div class="col-md-6">
                                                    <label class="form-label">Location</label>
                                                    <input type="text" class="form-control"
                                                        name="projects[0][location]"
                                                        value="{{ old('projects.0.location') }}">
                                                </div>

                                               <div class="col-md-6">
                                <label class="form-label">Project Image</label>
                                <input type="file" class="form-control" name="projects[0][image]" accept="image/*">
                            </div>
                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Detail of Project</label>
                                                <textarea class="form-control" name="projects[0][details]" rows="3" placeholder="Describe the project">{{ old('projects.0.details') }}</textarea>
                                            </div>
                                        </div>

                                        <!-- End Default Project Item -->
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        @endif

                        @if(in_array('education_detail', $necessary_profile_meta_fields))
                        <div class="container mt-5">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Education Details</h4>
                                </div>
                                <div class="card shadow-sm rounded-3">
                                    <div class="card-header bg-white border-0 d-flex justify-content-end gap-2">
                                        <button type="button" class="btn edu-action edu-add" id="addEducation" style="padding: 0px 22px 0px 20px;
                                height: 5%;">+</button>
                                    </div>
                                    <div class="card-body" id="educationWrapper">

                                        @if(!empty($education_detail) && count($education_detail) > 0)
                                        @foreach($education_detail as $i => $edu)
                                        <!-- Education Block -->
                                        <div class="edu-block rounded p-3 mb-3">
                                            <div class="d-flex justify-content-end mb-2">
                                                <button type="button" class="btn btn-danger edu-action edu-remove {{ $i == 0 ? 'd-none' : '' }}">−</button>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">School / University</label>
                                                    <input type="text" class="form-control"
                                                        name="education_detail[{{ $i }}][school]"
                                                        value="{{ old("education_detail.$i.school", $edu['school'] ?? '') }}"
                                                        placeholder="Enter school/university">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Board</label>
                                                    <input type="text" class="form-control"
                                                        name="education_detail[{{ $i }}][board]"
                                                        value="{{ old("education_detail.$i.board", $edu['board']?? '') }}"
                                                        placeholder="Enter board">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Passing Out Year</label>
                                                    <input type="number" class="form-control"
                                                        name="education_detail[{{ $i }}][passing_year]"
                                                        value="{{ old("education_detail.$i.passing_year", $edu['passing_year'] ?? '') }}"
                                                        placeholder="YYYY">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Course Name</label>
                                                    <input type="text" class="form-control"
                                                        name="education_detail[{{ $i }}][course_name]"
                                                        value="{{ old("education_detail.$i.course_name", $edu['course_name'] ?? '') }}"
                                                        placeholder="Enter course name">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Course Type</label>
                                                    <select name="education_detail[{{ $i }}][course_type]" class="form-select">
                                                        <option value="">Select type</option>
                                                        <option value="fulltime" {{ old("education_detail.$i.course_type", $edu['course_type'] ?? '') == 'fulltime' ? 'selected' : '' }}>Fulltime</option>
                                                        <option value="online" {{ old("education_detail.$i.course_type", $edu['course_type']  ?? '') == 'online' ? 'selected' : '' }}>Online</option>
                                                        <option value="distance" {{ old("education_detail.$i.course_type", $edu['course_type']  ?? '') == 'distance' ? 'selected' : '' }}>Distance Learning</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Course Duration</label>
                                                    <input type="text" class="form-control"
                                                        name="education_detail[{{ $i }}][course_duration]"
                                                        value="{{ old("education_detail.$i.course_duration", $edu['course_duration'] ?? '') }}"
                                                        placeholder="e.g. 3 years, 6 months">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <label class="form-label">Marks (Percentage / Grade)</label>
                                                    <input type="text" class="form-control"
                                                        name="education_detail[{{ $i }}][marks]"
                                                        value="{{ old("education_detail.$i.marks", $edu['marks'] ?? '') }}"
                                                        placeholder="Enter marks in % or Grade">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="col-md-12">
                                                    <label class="form-label">Detail</label>
                                                    <textarea class="form-control" name="education_detail[{{ $i }}][details]" rows="3" placeholder="Provide some details">{{$edu['details'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Education Block -->
                                        @endforeach
                                        @else
                                        <!-- Default blank education block -->
                                        <div class="edu-block rounded p-3 mb-3">
                                            <div class="d-flex justify-content-end mb-2">
                                                <button type="button" class="btn edu-action edu-remove d-none">−</button>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">School / University</label>
                                                    <input type="text" class="form-control" name="education_detail[0][school]" value="{{ old('education_detail.0.school') }}" placeholder="Enter school/university">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Board</label>
                                                    <input type="text" class="form-control" name="education_detail[0][board]" value="{{ old('education_detail.0.board') }}" placeholder="Enter board">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Passing Out Year</label>
                                                    <input type="number" class="form-control" name="education_detail[0][passing_year]" value="{{ old('education_detail.0.passing_year') }}" placeholder="YYYY">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Course Name</label>
                                                    <input type="text" class="form-control" name="education_detail[0][course_name]" value="{{ old('education_detail.0.course_name') }}" placeholder="Enter course name">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Course Type</label>
                                                    <select name="education_detail[0][course_type]" class="form-select">
                                                        <option value="">Select type</option>
                                                        <option value="fulltime">Fulltime</option>
                                                        <option value="online">Online</option>
                                                        <option value="distance">Distance Learning</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Course Duration</label>
                                                    <input type="text" class="form-control" name="education_detail[0][course_duration]" value="{{ old('education_detail.0.course_duration') }}" placeholder="e.g. 3 years, 6 months">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-12">
                                                    <label class="form-label">Marks (Percentage / Grade)</label>
                                                    <input type="text" class="form-control" name="education_detail[0][marks]" value="{{ old('education_detail.0.marks') }}" placeholder="Enter marks in % or Grade">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="col-md-12">
                                                <label class="form-label">Detail</label>
                                                <textarea class="form-control" name="education_detail[0][details]" rows="3" placeholder="Provide some details">{{ old('education_detail.0.details') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Default Education Block -->
                                    @endif

                                </div>
                            </div>
                        </div>
                        @endif

                        @if(in_array('disability_status', $necessary_profile_meta_fields) || in_array('career_break', $necessary_profile_meta_fields))
                        <div class="card mt-5">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4 class="mb-3">Diversity & Inclusion</h4>
                            </div>
                            <div class="row mb-3 uprow">
                                @if(in_array('disability_status', $necessary_profile_meta_fields))
                                <div class="col-md-6">
                                    <label class="form-label">Disability Status</label>
                                    <select class="form-select" name="disability_status">
                                        <option value="">Select</option>
                                        <option value="yes" {{ old('disability_status', $profile_meta->disability_status ?? '') == 1 ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('disability_status', $profile_meta->disability_status ?? '') == 0 ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                                @endif

                                @if(in_array('career_break', $necessary_profile_meta_fields))
                                <div class="col-md-6">
                                    <label class="form-label">Career Break</label>
                                    <select class="form-select" name="career_break">
                                        <option value="">Select</option>
                                        <option value="yes" {{ old('career_break', $profile_meta->career_break ?? '') == 1 ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ old('career_break', $profile_meta->career_break ?? '') == 0 ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif


                        @if(in_array('language_known', $necessary_profile_meta_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Languages</h4>
                                </div>
                                <button type="button" id="addLanguage" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                                <div id="languageWrapper" class="mt-4">
                                    @php
                                    $languages = old('languages', $languages ?? []);
                                    @endphp

                                    @if(!empty($languages) && count($languages) > 0)
                                    @foreach($languages as $index => $lang)
                                    <div class="row g-3 align-items-end language-row mb-2 uprow">
                                        <div class="col-md-4">
                                            <label class="form-label">Language</label>
                                            <input type="text" class="form-control"
                                                name="language_known[{{ $index }}][language]"
                                                value="{{ $lang['language'] ?? '' }}"
                                                placeholder="Enter language">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Proficiency</label>
                                            <select class="form-control" name="language_known[{{ $index }}][proficiency]">
                                                <option value="">Select</option>
                                                <option value="Beginner" {{ ($lang['proficiency'] ?? '') == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                                                <option value="Intermediate" {{ ($lang['proficiency'] ?? '') == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                <option value="Fluent" {{ ($lang['proficiency'] ?? '') == 'Fluent' ? 'selected' : '' }}>Fluent</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Scale (0-10)</label>
                                            <input type="number" class="form-control"
                                                name="language_known[{{ $index }}][scale]"
                                                value="{{ $lang['scale'] ?? '' }}"
                                                min="1" max="10"
                                                placeholder="0-10">

                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger remove-lang w-50 _lang {{ $index == 0 ? 'd-none' : '' }}" style="padding: 0;">-</button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end language-row mb-2 uprow">
                                        <div class="col-md-4">
                                            <label class="form-label">Language</label>
                                            <input type="text" class="form-control" name="language_known[0][language]" placeholder="Enter language">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Proficiency</label>
                                            <select class="form-control" name="language_known[0][proficiency]">
                                                <option value="">Select</option>
                                                <option value="Beginner">Beginner</option>
                                                <option value="Intermediate">Intermediate</option>
                                                <option value="Fluent">Fluent</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Scale (0-10)</label>
                                            <input type="number" class="form-control"
                                                name="language_known[0][scale]"
                                                placeholder="1-10"
                                                min="1" max="10">
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger remove-lang w-50 d-none" style="padding: 0;">-</button>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Add new language button -->

                            </div>
                        </div>
                        @endif

                        <!-- new languages -->
                        @if(in_array('new-languages', $necessary_additional_fields))
                        <div class="mt-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Languages</h4>
                                </div>
                                <div class="mt-3">
                                    <button type="button" id="addNewLanguage" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">+</button>
                                </div>
                                <div id="new-languageWrapper" class="mt-4">
                                    @php
                                    $new_languages = old('new_languages', $new_languages ?? []);
                                    @endphp

                                    @if(!empty($new_languages) && count($new_languages) > 0)
                                    @foreach($new_languages as $index => $lang)
                                    <div class="row g-3 align-items-end language-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Language</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_languages][{{ $index }}][language]"
                                                value="{{ $lang['language'] ?? '' }}"
                                                placeholder="Enter language">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Scale</label>
                                            <select class="form-control" name="additional_fields[new_languages][{{ $index }}][scale]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ (isset($lang['scale']) && $lang['scale'] == $i) ? 'selected' : '' }}>
                                                    {{ $i }}
                                                    </option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger remove-lang w-50 {{ $index == 0 ? 'd-none' : '' }}" style="padding: 0 21px 0 21px; width: 5% !important;">-</button>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default blank row -->
                                    <div class="row g-3 align-items-end language-row mb-2 uprow">
                                        <div class="col-md-5">
                                            <label class="form-label">Language</label>
                                            <input type="text" class="form-control" name="additional_fields[new_languages][0][language]" placeholder="Enter language">
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Scale</label>
                                            <select class="form-control" name="additional_fields[new_languages][0][scale]">
                                                <option value="">Select</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                    @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-2 d-grid">
                                            <button type="button" class="btn btn-danger remove-new-lang w-50 d-none" style="padding: 0 21px 0 21px; width: 5% !important;">-</button>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Add new language button -->

                            </div>
                        </div>
                        @endif

                        @php
                        $professionArray1   = array(
                            'certifications',
                            'resume_path',
                            
                        );
                        @endphp
                        @if(!empty(array_intersect($professionArray1,$necessary_jobseeker_profiles_fields)) )

                        <div class="card mt-5">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">{{ __('Certifications & Resume') }}</h4>
                            </div>

                            @if(in_array('certifications', $necessary_jobseeker_profiles_fields))

                            <div class="col-12 mb-3 mt-5 uprow">
                                <label for="certifications">{{ __('Certifications') }}</label>
                                <textarea class="form-control"
                                    name="certifications"
                                    id="certifications"
                                    placeholder="{{ __('Certifications (if any)') }}">{{ old('certifications', $jobseeker->certifications ?? '') }}</textarea>
                            </div>
                            @endif

                            <div class="mt-4">
                                @if(in_array('resume_path', $necessary_jobseeker_profiles_fields))
                                <div class="col-12 mb-3 uprow2">
                                    <label for="resume">{{ __('Resume Upload (PDF, DOC format)') }}</label>
                                    <input type="file" class="form-control" name="resume" id="resume" accept=".pdf,.doc,.docx" {{ old('resume_path', $jobseeker->resume_path ?? '') }}>
                                    @if(isset($jobseeker->resume_path) && !empty($jobseeker->resume_path))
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
                                @endif
                            </div>
                        </div>
                        @endif
                        <!-- Hobbies -->
                        @if(in_array('hobbies', $necessary_profile_meta_fields))
                        <div class="col-sm-12 mb-3 mt-5">
                            <div class="card">
                                <!-- Card Header -->
                                <div class="card-header bg-primary text-white">
                                    <h4 for="hobbies">{{ __('Hobbies') }}</h4>
                                </div>
                                <select id="hobbies" name="hobbies[]" class="form-control rounded-2" multiple="multiple">
                                    @php
                                    // Make sure $hobbies is an array
                                    $selectedHobbies = is_array($hobbies) ? $hobbies : explode(',', $hobbies);

                                    // Merge default hobbies with user hobbies (remove duplicates)
                                    $mergedHobbies = array_unique(array_merge($allHobbies, $selectedHobbies));
                                    @endphp

                                    @foreach($mergedHobbies as $hobby)
                                    <option value="{{ $hobby }}"
                                        {{ in_array($hobby, $selectedHobbies) ? 'selected' : '' }}>
                                        {{ $hobby }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif


                        <!-- Activities -->
                        @if(in_array('activities', $necessary_profile_meta_fields))
                        <div class="activity-section">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Activities</h4>
                                </div>
                                <button type="button" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" id="add-activity" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;">
                                    +
                                </button>
                                <div id="activities-wrapper">
                                    @if(!empty($activities) && count($activities) > 0)
                                    @foreach($activities as $i => $activity)
                                    <div class="activity-block mb-3">
                                        <div class="row uprow activity-row">
                                            <div class="col-md-4">
                                                <label>Organization</label>
                                                <input type="text" class="form-control"
                                                    name="activities[{{ $i }}][organization]"
                                                    value="{{ $activity->organization ?? '' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Role</label>
                                                <input type="text" class="form-control"
                                                    name="activities[{{ $i }}][role]"
                                                    value="{{ $activity->role ?? '' }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Location</label>
                                                <input type="text" class="form-control"
                                                    name="activities[{{ $i }}][location]"
                                                    value="{{ $activity->location ?? '' }}">
                                            </div>
                                            <div class="col-md-1 d-grid">
                                                <button type="button" class="btn btn-danger remove-act w-50 _lang">-</button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default empty block if no activities -->
                                    <div class="activity-block mb-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>Organization</label>
                                                <input type="text" class="form-control"
                                                    name="activities[0][organization]">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Role</label>
                                                <input type="text" class="form-control"
                                                    name="activities[0][role]">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Location</label>
                                                <input type="text" class="form-control"
                                                    name="activities[0][location]">
                                            </div>
                                            <div class="col-md-1 d-grid">
                                                <button type="button" class="btn btn-danger remove-act w-50 _lang">-</button>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Add Button -->

                        </div>
                        @endif

                        <!-- new activity -->
                        @if(in_array('new-activities', $necessary_additional_fields))
                        <div class="new-activity-section">
                            <h4>Activities</h4>

                            <div id="new-activities-wrapper">
                                @if(!empty($new_activities) && count($activities) > 0)
                                @foreach($new_activities as $i => $activity)
                                <div class="activity-block mb-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>Organization</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][{{ $i }}][organization]"
                                                value="{{ $activity['organization'] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label>Role</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][{{ $i }}][role]"
                                                value="{{ $activity['role'] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">From</label>
                                            <input type="date" class="form-control"
                                                name="additional_fields[new_activities][{{ $i }}][from_year]"
                                                value="{{ $activity['from_year'] ?? '' }}"
                                                placeholder="e.g., 2016">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">To</label>
                                            <input type="date" class="form-control"
                                                name="additional_fields[new_activities][{{ $i }}][to_year]"
                                                value="{{ $activity['to_year'] ?? '' }}"
                                                placeholder="e.g., 2018">
                                        </div>
                                        <div class="col-md-4">
                                            <label>Location</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][{{ $i }}][location]"
                                                value="{{ $activity['location'] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label>Details</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][{{ $i }}][details]"
                                                value="{{ $activity['details'] ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <!-- Default empty block if no activities -->
                                <div class="activity-block mb-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>Organization</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][0][organization]">
                                        </div>
                                        <div class="col-md-4">
                                            <label>Role</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][0][role]">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">From</label>
                                            <input type="date" class="form-control"
                                                name="additional_fields[new_activities][0][from_year]"
                                                value="{{ $activity['from_year'] ?? '' }}"
                                                placeholder="e.g., 2016">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">To</label>
                                            <input type="date" class="form-control"
                                                name="additional_fields[new_activities][0][to_year]"
                                                value="{{ $activity['to_year'] ?? '' }}"
                                                placeholder="e.g., 2018">
                                        </div>
                                        <div class="col-md-4">
                                            <label>Location</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][0][location]">
                                        </div>
                                        <div class="col-md-4">
                                            <label>Details</label>
                                            <input type="text" class="form-control"
                                                name="additional_fields[new_activities][0][details]">
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Add Button -->
                            <button type="button" class="btn btn-sm btn-primary w-auto" id="add-new-activity">
                                + Add Activity
                            </button>
                        </div>

                        <br>
                                @endif

                        <!-- Portfolio -->
                        @if(!empty($necessary_profile_meta_fields) && is_array($necessary_profile_meta_fields) && in_array('portfolio', $necessary_profile_meta_fields))
                        <div class="activity-section mt-5">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Portfolio</h4>
                                </div>
                                <button type="button" class="btn btn-primary w-auto position-absolute top-0 end-0 mb-2 me-2" style="width: 5% !important; padding: 0; margin: 60px 15px 0 0px !important;" id="add-portfolio">
                                    +
                                </button>
                                <div id="portfolio-wrapper">
                                    @if(!empty($portfoliodata) && count($portfoliodata) > 0)
                                    @foreach($portfoliodata as $i => $activity)
                                    <div class="activity-block mb-3">
                                        <div class="row uprow portfolio-row">
                                            <div class="col-md-11">
                                                <label>Portfolio Link</label>
                                                <input type="text" class="form-control"
                                                    name="portfolio[{{ $i }}][portfolio]"
                                                    value="{{ $activity->portfolio ?? '' }}">
                                            </div>
                                            <div class="col-md-1 d-grid">
                                                <button type="button" class="btn btn-danger remove-port w-50 _lang">-</button>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default empty block if no activities -->
                                    <div class="activity-block mb-3">
                                        <div class="row uprow">
                                            <div class="col-md-11">
                                                <label>Portfolio Link</label>
                                                <input type="text" class="form-control"
                                                    name="portfolio[0][portfolio]">
                                            </div>
                                            <div class="col-md-1 d-grid">
                                                <button type="button" class="btn btn-danger remove-port w-50 _lang">-</button>
                                            </div>

                                        </div>
                                    </div>
                                    @endif

                                </div>

                            </div>
                        </div>
                        @endif
                        <br>

                        <!-- Portfolio -->
                        @if(!empty($necessary_profile_meta_fields) && is_array($necessary_profile_meta_fields) && in_array('reference', $necessary_profile_meta_fields))
                        <div class="activity-section">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>Reference</h4>
                                </div>
                                <div id="reference-wrapper">
                                    @if(!empty($refrence) && count($refrence) > 0)
                                    @foreach($refrence as $i => $ref)
                                    <div class="activity-block mb-3">
                                        <div class="row uprow">
                                            <div class="col-md-4">
                                                <label>Name with Designation</label>
                                                <input type="text" class="form-control"
                                                    name="reference[{{ $i }}][name]"
                                                    value="{{ $ref['name'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Phone Number</label>
                                                <input type="text" class="form-control"
                                                    name="reference[{{ $i }}][phone]"
                                                    value="{{ $ref['phone'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Email Address</label>
                                                <input type="email" class="form-control"
                                                    name="reference[{{ $i }}][email]"
                                                    value="{{ $ref['email'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Default empty block if no references -->
                                    <div class="activity-block mb-3">
                                        <div class="row uprow">
                                            <div class="col-md-4">
                                                <label>Name with Designation</label>
                                                <input type="text" class="form-control" name="reference[0][name]">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Phone Number</label>
                                                <input type="text" class="form-control" name="reference[0][phone]">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Email Address</label>
                                                <input type="email" class="form-control" name="reference[0][email]">
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif


                        <!-- Availability -->
                        @if(in_array('willing_to_relocate', $necessary_jobseeker_profiles_fields) || in_array('expected_salary', $necessary_jobseeker_profiles_fields) || in_array('current_city', $necessary_jobseeker_profiles_fields))
                        <div class="card mt-5">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4>{{ __('Availability') }}</h4>
                            </div>
                            <div class="row uprow">
                                @if(in_array('willing_to_relocate', $necessary_jobseeker_profiles_fields))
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
                                @endif

                                @if(in_array('expected_salary', $necessary_jobseeker_profiles_fields))
                                <div class="col-sm-6 mb-3">
                                    <label for="expected_salary">{{ __('Expected Salary (optional)') }}</label>
                                    <input type="text"
                                        class="form-control"
                                        name="expected_salary"
                                        id="expected_salary"
                                        value="{{ old('expected_salary', $jobseeker->expected_salary ?? '') }}"
                                        placeholder="{{ __('Expected Salary (optional)') }}">
                                </div>
                                @endif
                                @if(in_array('current_city', $necessary_jobseeker_profiles_fields))
                                <div class="col-sm-6 mb-3">
                                    <label for="expected_salary">{{ __('Current City (optional)') }}</label>
                                    <input type="text"
                                        class="form-control"
                                        name="current_city"
                                        id="current_city"
                                        value="{{ old('current_city', $profile_meta->current_city ?? '') }}"
                                        placeholder="{{ __('Current City (optional)') }}">
                                </div>
                                @endif

                            </div>
                        </div>
                        @endif


                        @if(in_array('profile_summary', $necessary_profile_meta_fields))
                        <div class="col-12 mb-3 mt-5">
                            <div class="card">
                                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                    <h4>{{ __('Profile Summary') }}</h4>
                                </div>
                                <textarea class="form-control"
                                    name="profile_summary"
                                    id="profile_summary"
                                    placeholder="{{ __('Enter Here') }}">{{ old('profile_summary', $profile_meta->profile_summary ?? '') }}</textarea>
                                @if ($errors->has('profile_summary'))
                                <div class="nk-block-des text-danger">
                                    <p>{{ $errors->first('profile_summary') }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        @if(in_array('signature', $necessary_profile_meta_fields))
                        <div class="card">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">{{ __('Upload Signature') }}</h4>
                            </div>
                            <div class="col-md-12 mt-4 m-2">
                                <div class="form-group d-flex align-items-center">
                                    <label for="signatureInput" class="form-label mb-0 me-3">Upload Signature</label>
                                    <input type="file" id="signatureInput" name="signature" class="form-control w-80"
                                        accept="image/png, image/jpeg">
                                </div>


                                {{-- Preview existing signature --}}
                                @if(!empty($profile_meta?->signature))
                                <div class="mt-3">
                                    <p>Current Signature:</p>
                                    <img src="{{ asset('public/'.$profile_meta->signature) }}"
                                        alt="Signature"
                                        style="max-width: 200px; height: auto;">
                                </div>
                                @endif

                                {{-- Preview new uploaded signature --}}
                                <div id="signaturePreviewContainer" class="mt-3" style="display: none;">
                                    <p>Preview:</p>
                                    <img id="signaturePreview" src="" alt="Signature Preview"
                                        style="max-width: 200px; height: auto;">
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(in_array('background_image', $necessary_profile_meta_fields))
                        <div class="card mt-5">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h4 class="mb-0">{{ __('Background Image') }}</h4>
                            </div>
                            <div class="col-md-12 mt-4 m-2">
                                <div class="form-group d-flex align-items-center">
                                    <label for="backgroundimgInput" class="form-label mb-0 me-3">Background Image</label>
                                    <input type="file" id="backgroundimgeInput" name="background_image" class="form-control w-80"
                                        accept="image/png, image/jpeg">
                                </div>

                                @if(!empty($profile_meta?->background_image))
                                <div class="mt-3">
                                    <p>Current Background Image:</p>
                                    <img src="{{ asset('public/'.$profile_meta->background_image) }}"
                                        alt="background"
                                        class="img-fluid rounded border"
                                        style="max-width: 200px; height: auto;">
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif


                        <div class="col-12 m-t-10 text-align-center text-align-md-end">
                            <button id="_updateResume" data-url="" class="template-btn w-auto d-inline-block"
                                type="submit">{{__('update_profile') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
</div>
     <br>
    @endsection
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
    $(document).ready(function () {
        $('#cooking_skills').select2({
            placeholder: "{{ __('Select or type skills') }}",
            tags: true,
            tokenSeparators: [',', ' '],
            width: '100%',
        });
    });

     $(document).ready(function () {
        $('#expertise-skill').select2({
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

{{-- ajax resume update --}}
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}


<script>
$(document).ready(function () {
  let fieldDisplayIndexMap = {};

  $('#resumeForm').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    $.ajax({
      url: "{{ route('update-resume') }}",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,

      success: function () {
        Swal.fire({
          title: "Success",
          text: "Resume updated successfully!",
          icon: "success"
        }).then(() => {
          window.parent.postMessage({ action: 'closeModal' }, '*');
          location.reload();
        });
      },

      error: function (xhr) {
        if (xhr.status !== 422) {
          Swal.fire({
            title: "Error",
            html: (xhr.responseJSON && xhr.responseJSON.message) || "An error occurred. Please try again.",
            icon: "error"
          });
          return;
        }

        // Clear previous highlights
        $('input, select, textarea').removeClass('field-error');
        $('.select2-container, .bootstrap-select .dropdown-toggle, .nice-select').removeClass('field-error');

        const response = xhr.responseJSON || {};
        const groupedErrors = {};
        fieldDisplayIndexMap = {};

        if (!response.errors) {
          Swal.fire({ title:"Error", html: response.message || "Validation failed.", icon:"error" });
          return;
        }

        // Group + normalize
        $.each(response.errors, function (rawKey, messages) {
          const { field, index, subfield } = parseKeySmart(rawKey);
          const groupKey = field + (subfield ? "." + subfield : "");

          if (!groupedErrors[groupKey]) {
            groupedErrors[groupKey] = { field, subfield, indexes: [], messages: [] };
          }
          if (index !== null) groupedErrors[groupKey].indexes.push(index);

          messages.forEach(m => groupedErrors[groupKey].messages.push(cleanMessage(m)));

          // highlight
          highlightField(rawKey);
        });

        // Build display list
        const shown = new Set();
        const out = [];

        $.each(groupedErrors, function (_, item) {
          const uniqueMsgs = [...new Set(item.messages)];

          if (item.indexes && item.indexes.length > 0) {
            const sortedIdx = [...new Set(item.indexes)].sort((a,b)=>a-b);

            sortedIdx.forEach((originalIndex, orderIndex) => {
              if (!fieldDisplayIndexMap[item.field]) fieldDisplayIndexMap[item.field] = {};
              if (fieldDisplayIndexMap[item.field][originalIndex] === undefined) {
                fieldDisplayIndexMap[item.field][originalIndex] = orderIndex + 1; // 1-based, per-group
              }
              const displayNumber = fieldDisplayIndexMap[item.field][originalIndex];

              uniqueMsgs.forEach(msg => {
                const label = formatLabel(item, displayNumber);
                const sig = label + "|" + msg;
                if (!shown.has(sig)) {
                  shown.add(sig);
                  out.push(`${label}: ${msg}`);
                }
              });
            });
          } else {
            const label = formatLabel(item, null);
            uniqueMsgs.forEach(msg => {
              const sig = label + "|" + msg;
              if (!shown.has(sig)) {
                shown.add(sig);
                out.push(`${label}: ${msg}`);
              }
            });
          }
        });

        showErrorModal(out);
      }
    });
  });

  /**
   * Parse any backend key smartly, including:
   * - additional_fields.achievements.0.year
   * - skills_with_rating.0.skill
   * - projects.0.details
   * - preferred_industry
   */
  function parseKeySmart(key) {
    const parts = key.split('.');
    let field = parts[0];
    let startIdx = 1;

    // Special handling: collapse "additional_fields.X" so field becomes X
    if (field === 'additional_fields' && parts.length >= 2) {
      field = parts[1];
      startIdx = 2;
    }

    // Find first numeric segment after startIdx as the index
    let index = null;
    let firstNumPos = -1;
    for (let i = startIdx; i < parts.length; i++) {
      if (!isNaN(parts[i])) { firstNumPos = i; break; }
    }

    let subfield = null;
    if (firstNumPos !== -1) {
      index = parseInt(parts[firstNumPos], 10);
      // subfield is everything after the numeric segment
      if (firstNumPos + 1 < parts.length) {
        subfield = parts.slice(firstNumPos + 1).join(' ');
      }
    } else if (parts.length > startIdx) {
      // no index: subfield is everything after field
      subfield = parts.slice(startIdx).join(' ');
    }

    return { field, index, subfield };
  }

  /**
   * Clean backend messages into short, natural phrasing
   */
  function cleanMessage(msg) {
    let m = (msg || '').toString();

    m = m
      .replace(/^The\s*[\w\.\_\[\]]+\s*/i, '')         // strip "The field.name"
      .replace(/^Fields\./i, '')                       // strip "Fields."
      .replace(/\s+field\s+/i, ' ')                    // remove " field "
      .replace(/^additional_fields\.?/i, '')           // strip prefix
      .replace(/cover\s*cover\s*letter/gi, 'Cover Letter')
      .replace(/cover\s*letter\s*to/gi, 'Cover Letter To')
      .replace(/letter\s*to/gi, 'Cover Letter To')
      .replace(/letter\s*body/gi, 'Cover Letter Body')
      .replace(/compant\s*todata/gi, 'Company Data')
      .replace(/\s+/g, ' ')
      .trim();

    // Normalize common phrases
    m = m
      .replace(/\bis required\b/i, 'is required')
      .replace(/must be at least (\d+) characters/i, 'must be at least $1 characters')
      .replace(/must be (\d+) digits/i, 'must be $1 digits')
      .replace(/must be at least (\d+)/i, 'must be at least $1');

    // Ensure spacing before "is required" / "must ..."
    m = m.replace(/([a-z0-9])(?=(\s?is required|\s?must))/i, '$1 ');

    // Capitalize first letter
    return m.charAt(0).toUpperCase() + m.slice(1);
  }

  /**
   * Add red highlight to the real input (supports select2, bootstrap-select, nice-select)
   */
  function highlightField(key) {
    function keyToName(k) {
      const parts = k.split('.');
      // keep original name mapping, including array brackets
      let name = parts[0];
      for (let i = 1; i < parts.length; i++) {
        name += `[${parts[i]}]`;
      }
      return name;
    }

    const inputName = keyToName(key);
    const escaped = inputName.replace(/([\[\]])/g, '\\$1');

    let $field = $("[name='" + escaped + "']");
    if ($field.length === 0) $field = $("[name='" + escaped + "[]']");

    if (!$field.length) return;

    if ($field.hasClass("select2-hidden-accessible")) {
      $field.next('.select2').find('.select2-selection').addClass('field-error');
    } else if ($field.hasClass("selectpicker")) {
      $field.closest('.bootstrap-select').find('.dropdown-toggle').addClass('field-error');
    } else if ($field.next('.nice-select').length) {
      $field.next('.nice-select').addClass('field-error');
    } else {
      $field.addClass('field-error');
    }

    // Smooth scroll to the first error only
    if ($('.field-error').length === 1) {
      $field[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

  /**
   * Turn grouped key parts into a nice label, with index shown 1-based
   */
  function formatLabel(item, displayNumber) {
    function pretty(str) {
      return (str || '')
        .replace(/\.\d+$/,'')
        .replace(/_/g, ' ')
        .replace(/\./g, ' ')
        .replace(/linkedin/gi, 'LinkedIn')
        .replace(/uiux/gi, 'UI/UX')
        .replace(/compant\s*todata/gi, 'Company Data')
        .replace(/nature\s*of\s*job/gi, 'Nature of Job')
        .replace(/gpa/gi, 'GPA')
        .replace(/websitelink/gi, 'Website Link')
        .replace(/\s+/g, ' ')
        .trim()
        .replace(/\w\S*/g, w => w.charAt(0).toUpperCase() + w.slice(1));
    }

    const fieldName = pretty(item.field.replace(/^additional_fields$/i, ''));
    const subfieldName = pretty(item.subfield);

    const indexPart = (displayNumber && !isNaN(displayNumber)) ? ` (${displayNumber})` : '';

    // If fieldName ended empty (because it was only "additional_fields"), use subfield only.
    if (!fieldName && subfieldName) return `${subfieldName}${indexPart}`;
    if (fieldName && !subfieldName) return `${fieldName}${indexPart}`;
    if (fieldName && subfieldName) return `${fieldName}${indexPart} - ${subfieldName}`;
    return ''; // fallback (shouldn't happen)
  }

  /**
   * SweetAlert renderer with scroll
   */
  function showErrorModal(messages) {
    Swal.fire({
      title: '⚠️ Please fix the following errors',
      html: `
        <div class="error_modal"style="max-height:400px; overflow-y:auto; text-align:left; font-size:16px; line-height:1.6; font-family:Arial, sans-serif; color: #ca2121d1;">
          <ul style="padding-left:20px; list-style:disc; margin:0;">
            ${messages.map(m => `<li style="margin-bottom:10px;">${m}</li>`).join('')}
          </ul>
        </div>
      `,
      icon: 'error',
      width: 700,
      confirmButtonText: 'OK',
      scrollbarPadding: false
    });
  }
});


document.addEventListener("DOMContentLoaded", function() {
  const container = document.getElementById("experiencesWrapper");
  const addBtn = document.getElementById("addExperience"); // yeh button ka ID hona chahiye
  let projectIndex = {{ !empty($experiences) ? count($experiences) : 0 }};

  function getProjectTemplate(index, exp = {}) {
  return `
    <div class="exp-card bg-white mb-3 p-lg-5" data-exp-item>
      <div class="exp-actions">
        <button type="button" class="btn btn-danger _edu_remove btn-remove ${index === 0 ? 'd-none' : ''}" data-remove-exp>−</button>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Company name</label>
          <input type="text" class="form-control"
                 name="previous_experience[${index}][company_name]"
                 value="${exp.company_name ?? ''}"
                 placeholder="e.g., Acme Pvt Ltd">
        </div>
        <div class="col-md-6">
          <label class="form-label">Designation</label>
          <input type="text" class="form-control"
                 name="previous_experience[${index}][designation]"
                 value="${exp.designation ?? ''}"
                 placeholder="e.g., Software Engineer">
        </div>
        <div class="col-md-6">
          <label class="form-label">Start date</label>
          <input type="date" class="form-control"
                 name="previous_experience[${index}][start_date]"
                 value="${exp.start_date ?? ''}">
        </div>
        <div class="col-md-6">
          <label class="form-label">End date</label>
          <input type="date" class="form-control"
                 name="previous_experience[${index}][end_date]"
                 value="${exp.end_date ?? ''}">
        </div>
        <div class="col-md-6">
          <label class="form-label">Location</label>
          <input type="text" class="form-control"
                 name="previous_experience[${index}][location]"
                 value="${exp.location ?? ''}">
        </div>
        <div class="col-12">
          <label class="form-label">Job profile (small writeup)</label>
          <textarea class="form-control"
                    name="previous_experience[${index}][job_profile]"
                    rows="3">${exp.job_profile ?? ''}</textarea>
        </div>
      </div>
    </div>
  `;
}
// Add More
addBtn.addEventListener("click", function() {
  projectIndex++;
  container.insertAdjacentHTML("beforeend", getProjectTemplate(projectIndex));
});
// Delete project
 // Delete + Reindex
  container.addEventListener("click", function(e) {
    if (e.target.closest("[data-remove-exp]")) {
      e.target.closest("[data-exp-item]").remove();

      // 🟢 Reindex all remaining exp-cards after delete
      const items = container.querySelectorAll("[data-exp-item]");
      items.forEach((item, newIndex) => {
        item.querySelectorAll("input, textarea").forEach(input => {
          const name = input.getAttribute("name");
          if (name) {
            const newName = name.replace(/previous_experience\[\d+\]/, `previous_experience[${newIndex}]`);
            input.setAttribute("name", newName);
          }
        });
      });


      projectIndex = items.length - 1;
    }
  });
});
//END experience


document.addEventListener("DOMContentLoaded", function() {
  const addBtn = document.getElementById("addProject");
  const container = document.getElementById("projectsWrapper"); // yaha projects append honge
  let projectIndex = {{ !empty($projects) ? count($projects) : 1 }};


  // Template banate hain function se
  function getProjectTemplate(index) {
    return `
      <div class="project-item rounded p-3 mb-3 position-relative">
        <div class="d-flex justify-content-end mb-2">
          <button type="button" class="btn btn-danger btn-sm delete-btn ${index === 0 ? 'd-none' : ''}">−</button>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Project Title</label>
            <input type="text" class="form-control" name="projects[${index}][project_title]" placeholder="Enter project title">
          </div>
          <div class="col-md-6">
            <label class="form-label">Client</label>
            <input type="text" class="form-control" name="projects[${index}][client]" placeholder="Enter client name">
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Duration (Start Date)</label>
            <input type="date" name="projects[${index}][start_date]" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Duration (End Date)</label>
            <input type="date" name="projects[${index}][end_date]" class="form-control">
          </div>
        </div>


          <div class="row mb-3">
                                            <div class="col-md-6">
                                                    <label class="form-label">Location</label>
                                                    <input type="text" class="form-control"
                                                        name=projects[${index}][location]"
                                                       >
                                                </div>

                                               <div class="col-md-6">
                                <label class="form-label">Project Image</label>
                                <input type="file" class="form-control" name="projects[${index}][image]" accept="image/*">
                            </div>
                            </div>

        <div class="mb-3">
          <label class="form-label">Detail of Project</label>
          <textarea class="form-control" name="projects[${index}][details]" rows="3" placeholder="Describe the project"></textarea>
        </div>
      </div>
    `;
  }

  // Pehla project by default add karein
//  container.insertAdjacentHTML("beforeend", getProjectTemplate(projectIndex));
if(addBtn){
  // Add More
  addBtn.addEventListener("click", function() {

    projectIndex++;
    container.insertAdjacentHTML("beforeend", getProjectTemplate(projectIndex));
  });
}
if(container){
    // Delete project
    container.addEventListener("click", function(e) {
        if (e.target.classList.contains("delete-btn")) {
        e.target.closest(".project-item").remove();
        }
    });
}
});


// ADD EDUCATION SECTIONS

document.addEventListener("DOMContentLoaded", function() {
    const addBtn = document.getElementById("addEducation");
    const wrapper = document.getElementById("educationWrapper");
    let projectIndex = {{ !empty($education_detail) ? count($education_detail) : 1 }};


    // Template function
    function getProjectTemplate(index) {
        return `
        <div class="edu-block rounded p-3 mb-3">
        <div class="d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-danger edu-action edu-remove ${index === 0 ? 'd-none' : ''}">−</button>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
            <label class="form-label">School / University</label>
            <input type="text" class="form-control" name="education_detail[${index}][school]" placeholder="Enter school/university">
            </div>
            <div class="col-md-6">
            <label class="form-label">Board</label>
            <input type="text" class="form-control" name="education_detail[${index}][board]" placeholder="Enter board">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
            <label class="form-label">Passing Out Year</label>
            <input type="number" class="form-control" name="education_detail[${index}][passing_year]" placeholder="YYYY">
            </div>
            <div class="col-md-6">
            <label class="form-label">Course Name</label>
            <input type="text" class="form-control" name="education_detail[${index}][course_name]" placeholder="Enter course name">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
            <label class="form-label">Course Type</label>
            <select name="education_detail[${index}][course_type]" class="form-select">
                <option value="">Select type</option>
                <option value="fulltime">Fulltime</option>
                <option value="online">Online</option>
                <option value="distance">Distance Learning</option>
            </select>
            </div>
            <div class="col-md-6">
            <label class="form-label">Course Duration</label>
            <input type="text" name="education_detail[${index}][course_duration]" class="form-control" placeholder="e.g. 3 years, 6 months">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
            <label class="form-label">Marks (Percentage / Grade)</label>
            <input type="text" class="form-control" name="education_detail[${index}][marks]" placeholder="Enter marks in % or Grade">
        </div>
        <div class="mb-3">
            <div class="col-md-12">
                <label class="form-label">Detail</label>
                <textarea class="form-control" name="education_detail[${index}][details]" rows="3" placeholder="Provide some details"></textarea>
            </div>
        </div>

        </div>
        </div>
    `;
    }

    // Add button click
    if(addBtn){
        addBtn.addEventListener("click", function() {
            projectIndex++;
            wrapper.insertAdjacentHTML("beforeend", getProjectTemplate(projectIndex));

            // re-init niceSelect for the new dropdown(s) in the newly inserted row
            if (window.jQuery && $.fn.niceSelect) {
                const newRow = wrapper.lastElementChild; // the edu-block we just appended
                $(newRow).find("select").niceSelect();
            }
        });
    }

    // Remove button click
    if(wrapper){
        wrapper.addEventListener("click", function(e) {
            if (e.target.closest(".edu-remove")) {
                e.target.closest(".edu-block").remove();
            }
        });
    }
});


//Language start
document.addEventListener("DOMContentLoaded", function() {
  const container = document.getElementById("languageWrapper");
  const addBtn = document.getElementById("addLanguage");
  let projectIndex = {{ !empty($languages) ? count($languages) : 1 }};

  function getProjectTemplate(index) {
    return `
      <div class="row g-3 align-items-end language-row uprow1">
        <div class="col-md-4">
          <label class="form-label">Language</label>
          <input type="text" class="form-control" name="language_known[${index}][language]" placeholder="Enter language">
        </div>
        <div class="col-md-4">
          <label class="form-label">Proficiency</label>
          <select class="form-control p-b-45 m-b-20" name="language_known[${index}][proficiency]">
            <option value="">Select</option>
            <option>Beginner</option>
            <option>Intermediate</option>
            <option>Fluent</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Scale (0-10)</label>
          <input type="number" class="form-control" name="language_known[${index}][scale]" placeholder="0-10" min="1" max="10">
        </div>
        <div class="col-md-2 d-grid">
          <button type="button" class="btn btn-danger _language1 remove-lang w-25 m-b-20">-</button>
        </div>
      </div>
    `;
  }

  // Add new row
   if(addBtn){
        addBtn.addEventListener("click", function() {
        projectIndex++;
        container.insertAdjacentHTML("beforeend", getProjectTemplate(projectIndex));
        if (window.jQuery && $.fn.niceSelect) {
                const newRow = container.lastElementChild;
                $(newRow).find("select").niceSelect();
        }
  });
}

  // Remove row
   if(container){
  container.addEventListener("click", function(e) {
    if (e.target.closest(".remove-lang")) {
      e.target.closest(".language-row").remove();
    }
  });
}
});


//Language END
</script>
<!-- add skills -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    let skillIndex = document.querySelectorAll("#skillsWrapper .skill-row").length;
     if (skillIndex) {
    document.getElementById("addSkill").addEventListener("click", function() {
        let wrapper = document.getElementById("skillsWrapper");

        let newRow = document.createElement("div");
        newRow.classList.add("row", "g-3", "align-items-end", "skill-row", "mb-2", "uprow1");
        newRow.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Skill</label>
                <select class="form-control" name="skills_with_rating[${skillIndex}][skill]">
                    <option value="">Select Skill</option>
                    ${skillsList.map(skill => `<option value="${skill}">${skill}</option>`).join('')}
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Rate Yourself (1-5)</label>
                    <select class="form-control" name="skills_with_rating[${skillIndex}][rating]">
                        <option value="">Select</option>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-danger remove-skill w-50 _lang">-</button>
            </div>
        `;
        wrapper.appendChild(newRow);

         // re-initialize nice-select on the new dropdowns
        $(newRow).find("select").niceSelect();

        skillIndex++;
    });
}

    document.addEventListener("click", function(e) {
        if (e.target.classList.contains("remove-skill")) {
            e.target.closest(".skill-row").remove();
        }
    });
});

// Pass skills list from PHP to JS
let skillsList = @json(array_column($skills, 'name'));

</script>

<script>
    $(document).ready(function () {
        $('#hobbies').niceSelect('destroy');
        $('#hobbies').select2({
            tags: true,
            tokenSeparators: [','],
            placeholder: "{{ __('Enter Hobbies') }}",
            width: '100%',
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let activityIndex = {{ !empty($activities) ? count($activities) : 1 }};
        const wrapper = document.getElementById("activities-wrapper");
        const addBtn = document.getElementById("add-activity");
         if (addBtn && wrapper) {
        addBtn.addEventListener("click", function () {
            const block = document.createElement("div");
            block.classList.add("activity-block", "mb-3");
            block.innerHTML = `
                <div class="row uprow1 activity-row">
                    <div class="col-md-4">
                        <label>Organization</label>
                        <input type="text" class="form-control"
                               name="activities[${activityIndex}][organization]">
                    </div>
                    <div class="col-md-4">
                        <label>Role</label>
                        <input type="text" class="form-control"
                               name="activities[${activityIndex}][role]">
                    </div>
                    <div class="col-md-3">
                        <label>Location</label>
                        <input type="text" class="form-control"
                               name="activities[${activityIndex}][location]">
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-danger remove-act w-50 _lang">-</button>
                    </div>
                </div>
            `;
            wrapper.appendChild(block);
            activityIndex++;
        });
    }

    document.addEventListener("click", function(e) {
        if (e.target.classList.contains("remove-act")) {
            e.target.closest(".activity-row").remove();
        }
    });

    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById("portfolio-wrapper");
    const addBtn = document.getElementById("add-portfolio");

    // Define variable outside so it's accessible globally in this function
    let portfolioIndex = 0;

    if (wrapper) {
        // Count existing items, start after them
        portfolioIndex = wrapper.querySelectorAll(".activity-block").length;
    }

    if (addBtn && wrapper) {
        addBtn.addEventListener("click", function () {
            const block = document.createElement("div");
            block.classList.add("activity-block", "mb-3");
            block.innerHTML = `
                <div class="row portfolio-row uprow1">
                    <div class="col-md-11">
                        <label>Portfolio Link</label>
                        <input type="text" class="form-control"
                               name="portfolio[${portfolioIndex}][portfolio]">
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-danger remove-port w-50 _lang">-</button>
                    </div>
                </div>
            `;
            wrapper.appendChild(block);
            portfolioIndex++;
        });
    }
    document.addEventListener("click", function(e) {
        if (e.target.classList.contains("remove-port")) {
            e.target.closest(".portfolio-row").remove();
        }
    });
});
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        let achievementIndex = {{ !empty($achievements) ? count($achievements) : 1 }};
        const wrapper = document.getElementById("achievements-wrapper");
        const addBtn = document.getElementById("add-achievement");

        if (addBtn && wrapper) {
            addBtn.addEventListener("click", function () {
                const block = document.createElement("div");
                block.classList.add("row", "g-3", "align-items-end", "achievement-row", "mb-2", "uprow");
                block.innerHTML = `
                    <div class="col-md-2">
                        <label class="form-label">Year</label>
                        <input type="text" class="form-control" name="additional_fields[achievements][${achievementIndex}][year]">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Medal</label>
                        <select class="form-control select-medal" name="additional_fields[achievements][0][medal]">
                                        <option value="">Select Medal</option>
                                        <option value="silver">Silver Medal</option>
                                        <option value="bronze">Bronze Medal</option>
                                        <option value="silver-gold">Silver and Gold Medal</option>
                                        <option value="gold">Gold Medal</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Competition</label>
                        <input type="text" class="form-control" name="additional_fields[achievements][${achievementIndex}][competition]">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" name="additional_fields[achievements][${achievementIndex}][location]">
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-danger remove-achievement w-50" style="width: 5% !important; padding: 0 23px 0 23px !important; margin: 0px 0 25px 0 !important;">-</button>
                    </div>
                `;
                wrapper.appendChild(block);
                achievementIndex++;

                $(block).find("select").niceSelect();
            });

            wrapper.addEventListener("click", function (e) {
                if (e.target.classList.contains("remove-achievement")) {
                    e.target.closest(".achievement-row").remove();
                }
            });

        }
    });

/* softSkills  */
document.addEventListener("DOMContentLoaded", function () {
    let softSkillIndex = {{ !empty($softSkills) ? count($softSkills) : 1 }};
    const wrapper = document.getElementById("softSkillsWrapper");
    const addBtn = document.getElementById("addSoftSkill");

    const availableSoftSkill = @json($availableSoftSkill);

    if (addBtn && wrapper) {
        addBtn.addEventListener("click", function () {
            const options = availableSoftSkill.map(skill => `<option value="${skill}">${skill}</option>`).join('');
            const block = document.createElement("div");
            block.classList.add("row", "g-3", "align-items-end", "soft-skill-row", "mb-2", "uprow");
            block.innerHTML = `
                <div class="col-md-5">
                    <label class="form-label">Soft Skill</label>
                    <select class="form-control" name="additional_fields[soft_skills][${softSkillIndex}][skill]">
                        <option value="">Select Soft Skill</option>
                        ${options}
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Rate Yourself (1-5)</label>
                    <select class="form-control" name="additional_fields[soft_skills][${softSkillIndex}][rating]">
                        <option value="">Select</option>
                        ${[1,2,3,4,5].map(i => `<option value="${i}">${i}</option>`).join('')}
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" class="btn btn-danger _lang remove-soft-skill w-50">-</button>
                </div>
            `;
            wrapper.appendChild(block);
            softSkillIndex++;

             $(block).find("select").niceSelect();
        });

        wrapper.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-soft-skill")) {
                e.target.closest(".soft-skill-row").remove();
            }
        });
    }
});

/* addTalenAcquisition */
document.addEventListener("DOMContentLoaded", function () {
    let TalenAcquisitionIndex = {{ !empty($talent_acquisition) ? count($talent_acquisition) : 1 }};
    const wrapper = document.getElementById("addTalenAcquisitionWrapper");
    const addBtn = document.getElementById("addTalenAcquisition");

    if (addBtn && wrapper) {
        addBtn.addEventListener("click", function () {
            const block = document.createElement("div");
            block.classList.add("row", "g-3", "align-items-end", "talent-acquisition", "mb-2", "uprow1");
            block.innerHTML = `
                <div class="col-md-4">
                    <label class="form-label">Title</label>
                    <input type="text" name="additional_fields[talent_acquisition][${TalenAcquisitionIndex}][title]" class="form-control" value="">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="additional_fields[talent_acquisition][${TalenAcquisitionIndex}][description]" class="form-control" value="">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Endorsements</label>
                    <input type="number" name="additional_fields[talent_acquisition][${TalenAcquisitionIndex}][endorsements]"
                           class="form-control"
                           oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,4)">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" class="btn btn-danger remove-talent-acquisition w-50" style="padding: 0; margin: 0px 0 25px 0;">-</button>
                </div>
            `;
            wrapper.appendChild(block);
            TalenAcquisitionIndex++;
        });

        // Correct remove handler
        wrapper.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-talent-acquisition")) {
                e.target.closest(".talent-acquisition").remove();
                TalenAcquisitionIndex = Math.max(0, TalenAcquisitionIndex - 1);
            }
        });
    }
});

/* graphicDesign */
document.addEventListener("DOMContentLoaded", function () {
    let graphicDesignIndex = {{ !empty($graphic_design) ? count($graphic_design) : 1 }};
    const wrapper = document.getElementById("graphicDesignWrapper");
    const addBtn = document.getElementById("addGraphicDesign");

    if (addBtn && wrapper) {
        // Add new row
        addBtn.addEventListener("click", function () {
            const options = @json($availableGraphicDesign).map(skill =>
                `<option value="${skill}">${skill}</option>`
            ).join('');

            const block = document.createElement("div");
            block.classList.add("row", "g-3", "align-items-end", "graphic-design-row", "mb-2", "uprow1");
            block.innerHTML = `
                <div class="col-md-5">
                    <label class="form-label">Graphic Skill</label>
                    <select class="form-control" name="additional_fields[graphic_design][${graphicDesignIndex}][skill]">
                        <option value="">Select Graphic Design Skill</option>
                        ${options}
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Rate Yourself (1-5)</label>
                    <select class="form-control" name="additional_fields[graphic_design][${graphicDesignIndex}][rating]">
                        <option value="">Select</option>
                        ${[1,2,3,4,5].map(i => `<option value="${i}">${i}</option>`).join('')}
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" class="btn btn-danger remove-graphic-design w-50 _lang">-</button>
                </div>
            `;

            wrapper.appendChild(block);
            graphicDesignIndex++;

            // reapply niceSelect if needed
            $(block).find("select").niceSelect();
        });

        // Remove row
        wrapper.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-graphic-design")) {
                e.target.closest(".graphic-design-row").remove();
                graphicDesignIndex = Math.max(0, graphicDesignIndex - 1);

            }
        });
    }
});

/* uiuxDesign */
document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById("uiuxDesignWrapper");
    const addBtn = document.getElementById("addUiuxDesign");
    let uiuxDesignIndex = {{ !empty($uiux_design) ? count($uiux_design) : 1 }};

    if (addBtn && wrapper) {
        addBtn.addEventListener("click", function () {
            // Prepare options same as graphic design
            const options = `
                @foreach($availableUiuxDesign as $skill)
                    <option value="{{ $skill }}">{{ $skill }}</option>
                @endforeach
            `;

            const block = document.createElement("div");
            block.classList.add("row", "g-3", "align-items-end", "uiux-design-row", "mb-2", "uprow1");
            block.innerHTML = `
                <div class="col-md-5">
                    <label class="form-label">Skill</label>
                    <select class="form-control" name="additional_fields[uiux_design][${uiuxDesignIndex}][skill]">
                        <option value="">Select UI/UX Skill</option>
                        ${options}
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Rate Yourself (1-5)</label>
                    <select class="form-control" name="additional_fields[uiux_design][${uiuxDesignIndex}][rating]">
                        <option value="">Select</option>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" class="btn btn-danger remove-uiux-design _lang w-50">-</button>
                </div>
            `;
            wrapper.appendChild(block);
            uiuxDesignIndex++;

            $(block).find("select").niceSelect();
        });

        wrapper.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-uiux-design")) {
                e.target.closest(".uiux-design-row").remove();
            }
        });
    }
});

/* honors and Awards */
document.addEventListener("DOMContentLoaded", function () {
    let honorsAwardsIndex = {{ !empty($honors_awards) ? count($honors_awards) : 1 }};
    const wrapper = document.getElementById("honorsAwardsWrapper");
    const addBtn = document.getElementById("addHonorAward");

    // Add new award row
    if (addBtn && wrapper) {
        addBtn.addEventListener("click", function () {
            const block = document.createElement("div");
            block.classList.add("row", "g-3", "align-items-end", "honors-awards-row", "mb-2", "uprow1");
            block.innerHTML = `
                <div class="col-md-5">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control"
                           name="additional_fields[honors_awards][${honorsAwardsIndex}][title]"
                           placeholder="e.g., Best Design Award">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Organization / Event</label>
                    <input type="text" class="form-control"
                           name="additional_fields[honors_awards][${honorsAwardsIndex}][organization]"
                           placeholder="e.g., Fantastic University">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Year</label>
                    <input type="number" class="form-control"
                           name="additional_fields[honors_awards][${honorsAwardsIndex}][year]"
                           maxlength="4"
                           oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,4)"
                           placeholder="YYYY">
                </div>
                 <div class="col-md-12">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control"
                                            name="additional_fields[honors_awards][${honorsAwardsIndex}][description]"
                                            rows="3">
                                            </textarea>
                                         </div>
                <div class="col-md-1 d-grid">
                    <button type="button" class="btn btn-danger remove-honor-award _lang w-50">-</button>
                </div>
            `;
            wrapper.appendChild(block);
            honorsAwardsIndex++;
        });

        // Remove award row
        wrapper.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-honor-award")) {
                e.target.closest(".honors-awards-row").remove();
            }
        });
    }
});

/* references */
document.addEventListener("DOMContentLoaded", function () {
    let referenceIndex = {{ !empty($references) ? count($references) : 1 }};
    const wrapper = document.getElementById("referencesWrapper");
    const addBtn = document.getElementById("addReference");

    // Add new reference row
    if (addBtn && wrapper) {
        addBtn.addEventListener("click", function () {
            const block = document.createElement("div");
            block.classList.add("row", "g-3", "align-items-end", "reference-row", "mb-2", "uprow1");
            block.innerHTML = `
                <div class="col-md-3">
                    <label class="form-label">Person Name</label>
                    <input type="text" class="form-control"
                        name="additional_fields[references][${referenceIndex}][person_name]"
                        placeholder="e.g., Mr. Jordan Leonard">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Company</label>
                    <input type="text" class="form-control"
                        name="additional_fields[references][${referenceIndex}][person_company]"
                        placeholder="e.g., XYZ Company">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Position</label>
                    <input type="text" class="form-control"
                        name="additional_fields[references][${referenceIndex}][person_position]"
                        placeholder="e.g., Senior Manager">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Mobile</label>
                        <input type="tel" 
                            class="form-control" 
                            name="additional_fields[references][${referenceIndex}][person_mobile]" 
                            placeholder="{{ __('phone') }}"
                            maxlength="12"
                            pattern="[0-9]{1,12}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12)">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Email</label>
                        <input type="email" 
                            class="form-control" 
                            name="additional_fields[references][${referenceIndex}][person_email]" 
                            placeholder="{{ __('email') }}">
                </div>
                <div class="col-md-1 d-grid">
                    <button type="button" class="btn btn-danger _lang remove-reference w-50">-</button>
                </div>
            `;
            wrapper.appendChild(block);
            referenceIndex++;
        });

        // Remove reference row
        wrapper.addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-reference")) {
                e.target.closest(".reference-row").remove();
            }
        });
    }
});

/* new education */
document.addEventListener("DOMContentLoaded", function () {
    let eduIndex = {{ !empty($new_education) ? count($new_education) : 1 }};

    const addNewEducationBtn = document.getElementById("addNewEducation");
  if (addNewEducationBtn) {
    // Add new education row
    document.getElementById("addNewEducation").addEventListener("click", function () {
        let wrapper = document.getElementById("newEducationWrapper");

        let newRow = document.createElement("div");
        newRow.classList.add("row", "g-3", "align-items-end", "new-education-row", "mb-2", "uprow1");

        newRow.innerHTML = `
            <div class="col-md-6">
                <label class="form-label">Course Name</label>
                <input type="text" class="form-control"
                       name="additional_fields[new_education][${eduIndex}][course_name]"
                       placeholder="e.g., Design Communication">
            </div>
            <div class="col-md-6">
                <label class="form-label">School / College</label>
                <input type="text" class="form-control"
                       name="additional_fields[new_education][${eduIndex}][school_name]"
                       placeholder="e.g., Jakarta State School">
            </div>
            <div class="col-md-4">
                <label class="form-label">From Year</label>
                <input type="date" class="form-control" name="additional_fields[new_education][${eduIndex}][from_year]"
                       placeholder="e.g., 2016">
            </div>
            <div class="col-md-4">
                <label class="form-label">To Year</label>
                <input type="date" class="form-control" name="additional_fields[new_education][${eduIndex}][to_year]"
                       placeholder="e.g., 2018">
            </div>
            <div class="col-md-4">
                <label class="form-label">Marks</label>
                <input type="text" class="form-control"
                       name="additional_fields[new_education][${eduIndex}][marks]"
                       placeholder="e.g., 75%">
            </div>
            <div class="col-md-12">
                <label class="form-label">Education Details</label>
                <textarea class="form-control" rows="2"
                          name="additional_fields[new_education][${eduIndex}][education_details]"
                          placeholder="e.g., Learned fundamentals of design, communication, etc."></textarea>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-danger remove-new-education w-50">-</button>
            </div>
        `;

        wrapper.appendChild(newRow);
        eduIndex++;
    });

    // Remove education row (event delegation)
    document.getElementById("newEducationWrapper").addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-new-education")) {
            e.target.closest(".new-education-row").remove();
        }
    });
}
});

/* spring education */
document.addEventListener("DOMContentLoaded", function () {
    let addBtn = document.getElementById("addSpringEducation");
    if (!addBtn) {
        return; 
    }

    let springEduIndex = {{ !empty($spring_education) ? count($spring_education) : 1 }};

    // Add new spring education row
    document.getElementById("addSpringEducation").addEventListener("click", function () {
        let wrapper = document.getElementById("springEducationWrapper");

        let newRow = document.createElement("div");
        newRow.classList.add("row", "g-3", "align-items-end", "spring-education-row", "mb-2", "uprow1");

        newRow.innerHTML = `
            <div class="col-md-4">
                <label class="form-label">Year</label>
                    <input type="number" class="form-control"
                       name="additional_fields[spring_education][${springEduIndex}][year]"
                       placeholder="e.g., 2008"
                       min="1900" max="2099"
                       oninput="this.value = this.value.slice(0,4)">
            </div>
            <div class="col-md-8">
                <label class="form-label">School / University</label>
                <input type="text" class="form-control"
                       name="additional_fields[spring_education][${springEduIndex}][school]"
                       placeholder="e.g., University of Illinois at Urbana-Myth">
            </div>
            <div class="col-md-6">
                <label class="form-label">Course / Degree</label>
                <input type="text" class="form-control"
                       name="additional_fields[spring_education][${springEduIndex}][degree]"
                       placeholder="e.g., Masters of Science in Computer Science">
            </div>
            <div class="col-md-6">
                <label class="form-label">GPA</label>
                <input type="text" class="form-control"
                       name="additional_fields[spring_education][${springEduIndex}][gpa]"
                       placeholder="e.g., 3.67/4.0">
            </div>

            <!-- Dean's List Fields -->

            <div class="col-md-6">
                <label class="form-label">Dean's List</label>
                <input type="text" class="form-control"
                    name="additional_fields[spring_education][${springEduIndex}][dean_list]"
                    placeholder="Fall 2009, Spring 2010">
            </div>

            <!-- Honors -->
            <div class="col-md-6">
                <label class="form-label">Honors / Scholarships</label>
                <input type="text" class="form-control"
                       name="additional_fields[spring_education][${springEduIndex}][honors]"
                       placeholder="e.g., Gates Millennium Scholarship">
            </div>

            <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-danger remove-spring-education1 remove-spring-education w-50">-</button>
            </div>
        `;

        wrapper.appendChild(newRow);
        springEduIndex++;
    });

    // Remove spring education row (event delegation)
    document.getElementById("springEducationWrapper").addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-spring-education")) {
            e.target.closest(".spring-education-row").remove();
        }
    });
});

/* new activities */
document.addEventListener("DOMContentLoaded", function () {

    let addBtn = document.getElementById("add-new-activity");
    if (!addBtn) {
        return; 
    }

    let activityIndex = {{ !empty($activities) ? count($activities) : 1 }};

    // Add new activity row
    document.getElementById("add-new-activity").addEventListener("click", function () {
        let wrapper = document.getElementById("new-activities-wrapper");

        let newBlock = document.createElement("div");
        newBlock.classList.add("activity-block", "mb-3");

        newBlock.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <label>Organization</label>
                    <input type="text" class="form-control"
                           name="additional_fields[new_activities][${activityIndex}][organization]">
                </div>
                <div class="col-md-4">
                    <label>Role</label>
                    <input type="text" class="form-control"
                           name="additional_fields[new_activities][${activityIndex}][role]">
                </div>
                <div class="col-md-4">
                    <label class="form-label">From</label>
                    <input type="date" class="form-control"
                           name="additional_fields[new_activities][${activityIndex}][from_year]"
                           placeholder="e.g., 2016">
                </div>
                <div class="col-md-4">
                    <label class="form-label">To</label>
                    <input type="date" class="form-control"
                           name="additional_fields[new_activities][${activityIndex}][to_year]"
                           placeholder="e.g., 2018">
                </div>
                <div class="col-md-4">
                    <label>Location</label>
                    <input type="text" class="form-control"
                           name="additional_fields[new_activities][${activityIndex}][location]">
                </div>
                <div class="col-md-4">
                    <label>Details</label>
                    <input type="text" class="form-control"
                           name="additional_fields[new_activities][${activityIndex}][details]">
                </div>
                <div class="col-md-2 d-grid mt-3">
                    <button type="button" class="btn btn-danger remove-activity">-</button>
                </div>
            </div>
        `;

        wrapper.appendChild(newBlock);
        activityIndex++;
    });

    // Remove activity row (event delegation)
    document.getElementById("new-activities-wrapper").addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-activity")) {
            e.target.closest(".activity-block").remove();
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let addBtn = document.getElementById("addNewLanguage");
    if (!addBtn) {
        return; 
    }    let langIndex = {{ !empty($new_languages) ? count($new_languages) : 1 }};

    // Add new language row
    document.getElementById("addNewLanguage").addEventListener("click", function () {
        let wrapper = document.getElementById("new-languageWrapper");

        let newRow = document.createElement("div");
        newRow.classList.add("row", "g-3", "align-items-end", "language-row", "mb-2", "uprow1");

        newRow.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Language</label>
                <input type="text" class="form-control"
                    name="additional_fields[new_languages][${langIndex}][language]"
                    placeholder="Enter language">
            </div>
            <div class="col-md-5">
                <label class="form-label">Scale</label>
                <select class="form-control"
                    name="additional_fields[new_languages][${langIndex}][scale]">
                    <option value="">Select</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" class="btn btn-danger remove-lang _lang w-50">-</button>
            </div>
        `;

        $(newRow).find("select").niceSelect();
        wrapper.appendChild(newRow);
        langIndex++;
    });

    // Remove language row (event delegation)
    document.getElementById("new-languageWrapper").addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-lang")) {
            e.target.closest(".language-row").remove();
        }
    });
});


$(document).ready(function () {
    $(document).on('click', '._shareableLink', function () {
        const url = $(this).data('url');
        window.open(url, '_blank');
    });
});

</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let input = document.getElementById('signatureInput');
    if (input) {
        input.addEventListener('change', function(event) {
            let previewContainer = document.getElementById('signaturePreviewContainer');
            let previewImage = document.getElementById('signaturePreview');
            let file = event.target.files[0];

            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = "block";
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.style.display = "none";
                previewImage.src = "";
            }
        });
    }
});

</script>


<!-- External libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>
<script>
  if (window.pdfjsLib) {
    pdfjsLib.GlobalWorkerOptions.workerSrc =
      "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.worker.min.js";
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/mammoth@1.6.0/mammoth.browser.min.js"></script>
<script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>

<!-- ✅ Use the browser-compatible Chrono version -->
<script src="https://cdn.jsdelivr.net/gh/wanasit/chrono@v2.3.3/dist/chrono.min.js"></script>


<!-- ✅ Now load your main parser -->
<!-- <script src="{{ static_asset('frontend/js/resumeparse.js') }}"></script> -->
 <script>
/* =========================
   🧾 Confirmation Modal
========================= */
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('resumeFile');
    const spinner = document.getElementById('resumeSpinner');

    if (!fileInput) {
        console.warn('⚠️ resumeFile input not found.');
        return;
    }

    console.log('✅ Resume upload script loaded.');

    // ===== Helper: Confirmation modal =====
    function showConfirmationModal(message, onConfirm, onCancel) {
        let modal = document.getElementById('resumeConfirmModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'resumeConfirmModal';
            modal.innerHTML = `
                <div class="modal-backdrop" style="position: fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:1000;">
                    <div class="modal-content bg-white p-4 rounded shadow" style="max-width: 400px; width: 90%; text-align:center;">
                        <p id="resumeConfirmText" class="mb-3"></p>
                        <div>
                            <button id="resumeConfirmBtn" class="btn btn-success me-2">Confirm</button>
                            <button id="resumeCancelBtn" class="btn btn-danger">Cancel</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        document.getElementById('resumeConfirmText').textContent = message;
        modal.style.display = 'flex';

        document.getElementById('resumeConfirmBtn').onclick = () => {
            modal.style.display = 'none';
            if (onConfirm) onConfirm();
        };
        document.getElementById('resumeCancelBtn').onclick = () => {
            modal.style.display = 'none';
            if (onCancel) onCancel();
        };
    }

    // ===== Helper: Generic field setters =====
    function setValue(selector, value) {
        const el = document.querySelector(selector);
        if (!el) return;
        el.value = value || '';
        el.dispatchEvent(new Event('input', { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function setBlockValue(block, selector, value) {
        const el = block.querySelector(selector);
        if (el) {
            el.value = value || '';
            el.dispatchEvent(new Event('input', { bubbles: true }));
        }
    }

    // ===== Core upload logic =====
    fileInput.addEventListener('change', function (e) {
        if (!e.target.files.length) return;

        const file = e.target.files[0];
        const formData = new FormData();
        formData.append('resume', file);

        if (spinner) spinner.style.display = 'block';

        console.log('📤 Uploading resume:', file.name);

        fetch('/resume/upload', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(res => res.json())
        .then(data => {
            if (spinner) spinner.style.display = 'none';

            if (!data.success) {
                alert(`❌ ${data.message || 'Failed to Extract resume. Please try again.'}`);
                return;
            }


            showConfirmationModal(
                '✅ Resume extract successfully. Do you want to fill the form with this data?',
                () => fillFormWithResumeData(data.parsed),
                () => console.log('Cancelled filling form.')
            );
        })
        .catch(err => {
            if (spinner) spinner.style.display = 'none';
            e.target.value = '';
            alert('❌ Error uploading resume. Please try again.');
        });
    });

    // ===== Fill form fields from parsed data =====
    function fillFormWithResumeData(data) {
        try {
            fillBasicInfo(data);
            fillEducation(data.education || []);
           const experiences = Array.isArray(data.workExperience) ? data.workExperience : [];
           const currentExp = experiences.length > 0 ? experiences[0] : null;
           const previousExp = experiences.length > 1 ? experiences.slice(1) : [];

            fillCurrentExperience(currentExp);
            fillPreviousExperience(previousExp);
            fillProjects(data.projects || []);
            fillSkills(data.skills || []);
            fillSelect2Hobbies(data.hobbies || []);
            fillSelect2Languages(data.languages || []);
            fillSocialLinks(data.social_links);



            Swal.fire({ icon: 'success', title: 'Extraced', text: 'Resume sections were auto-filled.' });
        } catch (err) {
            console.error(err);
             Swal.fire({ icon: 'error', title: 'Error', text: 'Error filling the form. Please check the resume data.' });
    
        }
    }

    function fillBasicInfo(data) {
        setValue('[name="first_name"]', data.name?.first || '');
        setValue('[name="last_name"]', data.name?.last || '');
        setValue('[name="email"]', (data.emails && data.emails[0]) || '');
        setValue('[name="phone"]', (data.phoneNumbers && data.phoneNumbers[0]) || '');
        setValue('[name="city"]', data.location?.city || '');
        setValue('[name="introduction"]', data.summary || '');

        if (data.linkedin) setValue('[name="social_links[linkedin]"]', data.linkedin);
        if (data.websites?.length > 0) setValue('[name="social_links[websitelink]"]', data.websites[0]);
    }

    function fillEducation(education) {
        const wrapper = document.getElementById('educationWrapper');
        if (!wrapper) return;

        const blocks = wrapper.querySelectorAll('.edu-block');
        blocks.forEach((b, i) => { if (i > 0) b.remove(); });
        const firstBlock = blocks[0];
        if (!firstBlock) return;

        education.forEach((edu, index) => {
            const block = index === 0 ? firstBlock : firstBlock.cloneNode(true);
            if (index !== 0) {
                block.querySelectorAll('input, textarea, select').forEach(i => i.value = '');
                block.querySelector('.edu-remove')?.classList.remove('d-none');
                wrapper.appendChild(block);
            }

            setBlockValue(block, '[name*="[school]"]', edu.school || '');
            setBlockValue(block, '[name*="[course_name]"]', edu.course_name || '');
            setBlockValue(block, '[name*="[passing_year]"]', edu.passing_year || '');
            setBlockValue(block, '[name*="[marks]"]', edu.marks || '');
        });

       const edu = education[0] || {};
  setValue('[name="highest_qualification"]', edu.course_name || '');
  setValue('[name="graduation_year"]', edu.passing_year || '');
  setValue('[name="university"]', edu.school || '');
  setValue('[name="specialization"]', edu.details || '');
    }

   function fillCurrentExperience(exp) {
    if (!exp) return;

    setValue('[name="current_experience[joining_date]"]', exp.start_date || '');
    setValue('[name="current_experience[company_name]"]', exp.company_name || '');
    setValue('[name="current_experience[designation]"]', exp.designation || '');
    setValue('[name="current_experience[job_profile]"]', exp.job_profile || '');

     setValue('[name="current_company"]', exp.company_name || '');
      setValue('[name="current_job_title"]', exp.designation || '');
      setValue('[name="preferred_job_roles"]', exp.designation || '');
}

function fillPreviousExperience(experiences) {
    const wrapper = document.getElementById('experiencesWrapper');
    if (!wrapper) return;

    const blocks = wrapper.querySelectorAll('[data-exp-item]');
    blocks.forEach((b, i) => { if (i > 0) b.remove(); });
    const firstBlock = blocks[0];
    if (!firstBlock) return;

    experiences.forEach((exp, index) => {
        const block = index === 0 ? firstBlock : firstBlock.cloneNode(true);
        if (index !== 0) {
            block.querySelectorAll('input, textarea').forEach(i => i.value = '');
            block.querySelector('[data-remove-exp]')?.classList.remove('d-none');
            wrapper.appendChild(block);
        }

        setBlockValue(block, '[name*="[company_name]"]', exp.company_name || '');
        setBlockValue(block, '[name*="[designation]"]', exp.designation || '');
        setBlockValue(block, '[name*="[start_date]"]', exp.start_date || '');
        setBlockValue(block, '[name*="[end_date]"]', exp.end_date || '');
        setBlockValue(block, '[name*="[location]"]', exp.location || '');
        setBlockValue(block, '[name*="[job_profile]"]', exp.job_profile || '');
    });
}


    function fillProjects(projects) {
        const wrapper = document.getElementById('projectsWrapper');
        if (!wrapper) return;

        const blocks = wrapper.querySelectorAll('.project-item');
        blocks.forEach((b, i) => { if (i > 0) b.remove(); });
        const firstBlock = blocks[0];
        if (!firstBlock) return;

        projects.forEach((proj, index) => {
            const block = index === 0 ? firstBlock : firstBlock.cloneNode(true);
            if (index !== 0) {
                block.querySelectorAll('input, textarea').forEach(i => i.value = '');
                block.querySelector('.delete-btn')?.classList.remove('d-none');
                wrapper.appendChild(block);
            }

            setBlockValue(block, '[name*="[project_title]"]', proj.project_title || '');
            setBlockValue(block, '[name*="[client]"]', proj.client || '');
            setBlockValue(block, '[name*="[details]"]', proj.details || '');
        });
    }

   function fillSkills(skills) {
  try {
    if (!skills || !Array.isArray(skills)) return;

    // Check if Select2 and jQuery are available
    if (window.jQuery && jQuery.fn.select2) {
      const $skillsSelect = jQuery('#key_skills');
      if ($skillsSelect.length) {
        // Clear old options
        $skillsSelect.find('option').remove();

        // Add new skill options dynamically
        skills.forEach(skill => {
          if (skill && typeof skill === 'string') {
            const option = new Option(skill, skill, true, true);
            $skillsSelect.append(option);
          }
        });

        // Update Select2 UI
        $skillsSelect.val(skills).trigger('change.select2');
      } else {
        console.warn('⚠️ #key_skills element not found.');
      }
    } else {
      console.warn('⚠️ jQuery or Select2 not loaded — fallback to plain input.');
      const el = document.querySelector('#key_skills');
      if (el) el.value = (skills || []).join(', ');
    }
  } catch (err) {
    console.error('❌ Error filling skills:', err);
  }
}


    function fillSelect2Hobbies(hobbies) {
    if (!Array.isArray(hobbies) || hobbies.length === 0) return;

    const $sel = window.jQuery ? jQuery('#hobbies') : null;
    if (!$sel || !$sel.length) {
        console.warn('⚠️ Hobbies select element (#hobbies) not found.');
        return;
    }

    // Clear old options
    $sel.empty();

    // Add new ones
    hobbies.forEach(h => {
        const cleanHobby = h.trim();
        if (!cleanHobby) return;
        const option = new Option(cleanHobby, cleanHobby, true, true);
        $sel.append(option);
    });

    // Set values & trigger Select2 update
    $sel.val(hobbies).trigger('change.select2');
}
function fillSelect2Languages(langs) {
  if (!langs || !Array.isArray(langs) || langs.length === 0) return;

  const wrapper = document.getElementById('languageWrapper');
  const addBtn = document.getElementById('addLanguage');
  if (!wrapper) {
    console.warn('⚠️ #languageWrapper not found.');
    return;
  }

  // Clear extra rows first
  const rows = wrapper.querySelectorAll('.language-row');
  rows.forEach((row, i) => {
    if (i > 0) row.remove();
  });

  // Ensure enough rows exist for languages
  if (addBtn) {
    for (let i = 1; i < langs.length; i++) addBtn.click();
  }

  // ✅ Helper to fill values once inputs exist
  const fillFields = () => {
    langs.forEach((lang, index) => {
      const nameLang = `language_known[${index}][language]`;
      const nameProf = `language_known[${index}][proficiency]`;
      const nameScale = `language_known[${index}][scale]`;

      const langInput = document.querySelector(`[name="${CSS.escape(nameLang)}"]`);
      const profSelect = document.querySelector(`[name="${CSS.escape(nameProf)}"]`);
      const scaleInput = document.querySelector(`[name="${CSS.escape(nameScale)}"]`);

      if (langInput) {
        langInput.value = lang.language || '';
        langInput.dispatchEvent(new Event('input', { bubbles: true }));
      }

      if (profSelect) {
        profSelect.value = lang.proficiency || '';
        profSelect.dispatchEvent(new Event('change', { bubbles: true }));
      }

      if (scaleInput) {
        scaleInput.value = lang.scale || '';
        scaleInput.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });
  };

  // ✅ If DOM is already ready, fill immediately
  setTimeout(fillFields, 300);

  // ✅ Extra safety: Watch for DOM changes and fill once all rows appear
  const observer = new MutationObserver(() => {
    const currentRows = wrapper.querySelectorAll('.language-row').length;
    if (currentRows >= langs.length) {
      fillFields();
      observer.disconnect();
    }
  });
  observer.observe(wrapper, { childList: true, subtree: true });
}

function setByName(name, value) {
  if (!name) return;
  const el = document.querySelector(`[name="${CSS.escape(name)}"]`);
  if (el) {
    el.value = value || '';
    el.dispatchEvent(new Event('input', { bubbles: true }));
    el.dispatchEvent(new Event('change', { bubbles: true }));
  } else {
  }
}

function fillSocialLinks(social) {
  if (!social) return;
  setByName('social_links[facebook]', social.facebook);
  setByName('social_links[twitter]', social.twitter);
  setByName('social_links[instagram]', social.instagram);
  setByName('social_links[pinterest]', social.pinterest);
  setByName('social_links[skype]', social.skype);
  setByName('social_links[linkedin]', social.linkedin);
  setByName('social_links[websitelink]', social.websitelink);
}


});

</script>
