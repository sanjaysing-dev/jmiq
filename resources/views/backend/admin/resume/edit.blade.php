@extends('backend.layouts.master')
@section('title', __('Edit Resume'))
@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Resume') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('resume.update', (isset($resume->id) && !empty($resume->id)) ? $resume->id : 0) }}" method="POST" enctype="multipart/form-data" class="">
                        @csrf
                        @method('PUT')
                        <div class="row">
        <!-- Name -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="hidden" name="id" value="{{(isset($resume->id) && !empty($resume->id)) ? $resume->id : 0}}">
                <input type="text" name="name" value="{{ ($resume->name ?? '')}}" class="form-control" required placeholder="Enter name">
            </div>
        </div>

        <!-- Type -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <input type="text" name="type" value="{{$resume->type ?? '' }}" class="form-control" required placeholder="Enter type">
            </div>
        </div>

        <!-- Image -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
                @if((isset($resume->image) && !empty($resume->image)))
        <img src="{{ asset('public/images' . $resume->image) }}" width="100" class="mt-2">
    @endif
            </div>
        </div>

        <!-- Status -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="active" @php echo ((isset($resume->status) && !empty($resume->status)) &&  $resume->status=='active') ? 'selected' : '' @endphp >Active</option>
                    <option value="inactive" {{ ( (isset($resume->status) && !empty($resume->status)) && $resume->status=='inactive') ? 'selected' : ''}}>Inactive</option>
                </select>
            </div>
        </div>

        <!-- Content -->
        <div class="col-md-12">
            <div class="mb-3">
                <label for="content" class="form-label">HTML Content</label>
                <textarea name="content" id="editor">
                    {{(isset($resume->content) && !empty($resume->content)) ? $resume->content :''}}
                </textarea>

            </div>
        </div>

        <!-- necessary fields -->
         <div class="col-md-12">
            <div class="row">
                <h4>Necessary Fields</h4>
                <label for="content" class="form-label">Select fields</label>

                <div class="col-md-6">
                    <h5>Jobseeker Profile Fields</h5>
                    @foreach($jobseekerFields as $field)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                name="jobseeker_fields[]" 
                                value="{{ $field }}" 
                                id="jobseeker_{{ $field }}"
                                {{ in_array($field, $selectedJobseekerFields ?? []) ? 'checked' : '' }}>
                            <label class="form-check-label" for="jobseeker_{{ $field }}">
                                {{ ucfirst(str_replace('_', ' ', $field)) }}
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="col-md-6">
                    <h5>Profile Meta Fields</h5>
                    @foreach($profileMetaFields as $field)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                name="profilemeta_fields[]" 
                                value="{{ $field }}" 
                                id="profilemeta_{{ $field }}"
                                {{ in_array($field, $selectedProfileMetaFields ?? []) ? 'checked' : '' }}>
                            <label class="form-check-label" for="profilemeta_{{ $field }}">
                                {{ ucfirst(str_replace('_', ' ', $field)) }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>


        <!-- show graph -->
        <div class="col-md-6 mt-4">
            <div class="row">
                <h4>Show Graph </h4>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="show_graph" id="show_graph_yes" value="yes"
                        {{ $resume->show_graph === 'yes' ? 'checked' : '' }}>
                    <label class="form-check-label" for="show_graph_yes">Yes</label>
                </div>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="show_graph" id="show_graph_no" value="no"
                        {{ $resume->show_graph === 'no' ? 'checked' : '' }}>
                    <label class="form-check-label" for="show_graph_no">No</label>
                </div>
            </div>
        </div>
        <!-- show structure -->
        <div class="col-md-6 mt-4">
            <div class="row">
                <h4>Use Latest Structure </h4>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="latest_structure" id="latest_structure" value="0"
                        {{ $resume->latest_structure === 0 ? 'checked' : '' }}>
                    <label class="form-check-label" for="latest_structure_yes">No</label>
                </div>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="latest_structure" id="latest_structure" value="1"
                        {{ $resume->latest_structure === 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="latest_structure_no">Yes</label>
                </div>
            </div>
        </div>

        <!-- additional fields -->
        <div class="col-md-6 mt-4 additional-fields">
            <h4>Additional fields </h4>
            @foreach($availableAdditionalFields as $field)
            <div class="form-check">
                    <input class="form-check-input" type="checkbox" 
                        name="additional_fields[]" 
                        value="{{ $field }}" 
                        id="profilemeta_{{ $field }}"
                        {{ in_array($field, $savedAdditionalFields ?? []) ? 'checked' : '' }}>
                    <label class="form-check-label" for="profilemeta_{{ $field }}">
                        {{ ucwords(str_replace('-', ' ', $field)) }}
                    </label>
                </div>
            @endforeach
        </div>


<br>
        <div class="row">
    <h4 class="fw-bold border-bottom pb-2 mb-3 text-primary">
    Dynamic Field Validations
</h4>


    <!-- Profile Summary -->
    <div class="col-md-6">
        <div class="mb-3">
            <label for="profile_summary_min" class="form-label">Profile Summary Min Length</label>
            <input type="number" name="validation[profile_summary][min]" class="form-control" min="0"
                   value="{{ $validationRules['profile_summary']['min'] ?? '' }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="profile_summary_max" class="form-label">Profile Summary Max Length</label>
            <input type="number" name="validation[profile_summary][max]" class="form-control" min="0"
                   value="{{ $validationRules['profile_summary']['max'] ?? '' }}">
        </div>
    </div>


    <div class="col-md-6">
    <div class="mb-3">
        <label for="profile_summary_min" class="form-label">Introduction Min Length</label>
        <input type="number" name="validation[introduction][min]" class="form-control" min="0"  value="{{ $validationRules['introduction']['min'] ?? 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="profile_summary_max" class="form-label">Introduction Max Length</label>
        <input type="number" name="validation[introduction][max]" class="form-control" min="0" value="{{ $validationRules['introduction']['max'] ?? 255 }}">
    </div>
</div>



</br>
    <div class="row">
    <h5>Current Experience Validation</h5>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="current_experience_min" class="form-label">Current Experience Min Length</label>
            <input type="number" name="validation[current_experience][min]" class="form-control" min="0" value="{{ $validationRules['current_experience']['min'] ?? 0 }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="current_experience_max" class="form-label">Current Experience Max Length</label>
            <input type="number" name="validation[current_experience][max]" class="form-control" min="0"  value="{{ $validationRules['current_experience']['max'] ?? 255 }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="cuurentexcompany_name_max" class="form-label">Current Experience Company Name Max Length</label>
            <input type="number" name="validation[cuurentexcompany_name][max]" class="form-control" min="0"  value="{{ isset($validationRules['cuurentexjob_Designation']['max']) ? $validationRules['cuurentexjob_Designation']['max'] : 200 }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="cuurentexjob_Designation_max" class="form-label">Current Experience Designation Max Length</label>
            <input type="number" name="validation[cuurentexjob_Designation][max]" class="form-control" min="0"  value="{{ isset($validationRules['cuurentexjob_Designation']['max']) ? $validationRules['cuurentexjob_Designation']['max'] : 200 }}">
        </div>
    </div>
</div>


</br>

<div class="row">
<h5>Previous Experience Validation</h5>


 <div class="col-md-6">
        <div class="mb-3">
            <label for="previousexcompany_name_max" class="form-label">
                Previous Experience Company Name Max Length
            </label>
            <input type="number" name="validation[previousexcompany_name][max]" 
                   class="form-control" min="0"
                  value="{{ isset($validationRules['previousexcompany_name']['max']) ? $validationRules['previousexcompany_name']['max'] : 200 }}">
        </div>
    </div>

    <!-- Designation Max Length -->
    <div class="col-md-6">
        <div class="mb-3">
            <label for="previousexdesignation_max" class="form-label">
                Previous Experience Designation Max Length
            </label>
            <input type="number" name="validation[previousexdesignation][max]" 
                   class="form-control" min="0"
                  value="{{ isset($validationRules['previousexdesignation']['max']) ? $validationRules['previousexdesignation']['max'] : 200 }}">

        </div>
    </div>

    <!-- Location Max Length -->
    <div class="col-md-6">
        <div class="mb-3">
            <label for="previousexlocation_max" class="form-label">
                Previous Experience Location Max Length
            </label>
            <input type="number" name="validation[previousexlocation][max]" 
                   class="form-control" min="0"
                 value="{{ isset($validationRules['previousexlocation']['max']) ? $validationRules['previousexlocation']['max'] : 200 }}"

>
        </div>
    </div>

    <div class="col-md-6">
    <div class="mb-3">
        <label for="previous_experience_min" class="form-label">Previous Experience Job Profile Min Length</label>
        <input type="number" name="validation[previous_experience][min]" class="form-control" min="0" value="{{ $validationRules['previous_experience']['min'] ?? 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="previous_experience_max" class="form-label">Previous Experience Job Profile Max Length</label>
        <input type="number" name="validation[previous_experience][max]" class="form-control" min="0" value="{{ $validationRules['previous_experience']['max'] ?? 255 }}">
    </div>
</div>
   
<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Previous Exprience Min Count</label>
        <input type="number" name="validation[previousexprience_known][min]" class="form-control" min="1" value="{{ $validationRules['previousexprience_known']['min'] ?? 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Previous Exprience  Max Count</label>
        <input type="number" name="validation[previousexprience_known][max]" class="form-control" min="1" value="{{ $validationRules['previousexprience_known']['max'] ?? 255 }}">
    </div>
</div>

</div>

</br>

    
<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_min" class="form-label">Project Summary Min Length</label>
        <input type="number" name="validation[projects][min]" class="form-control" min="0"  value="{{ $validationRules['projects']['min'] ?? 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_max" class="form-label">Project Summary Max Length</label>
        <input type="number" name="validation[projects][max]" class="form-control" min="0" value="{{ $validationRules['projects']['max'] ?? 255 }}">
    </div>
</div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_min" class="form-label">Education detail Min Length</label>
        <input type="number" name="validation[education_detail][min]" class="form-control" min="0"  value="{{ $validationRules['education_detail']['min'] ?? 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_max" class="form-label">Education detail Max Length</label>
        <input type="number" name="validation[education_detail][max]" class="form-control" min="0" value="{{ $validationRules['education_detail']['max'] ?? 255 }}">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">First Name Min Length</label>
        <input type="number" name="validation[first_name][min]" class="form-control" min="0" value="{{ $validationRules['first_name']['min'] ?? 1}}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">First Name Max Length</label>
        <input type="number" name="validation[first_name][max]" class="form-control" min="0" value="{{ $validationRules['first_name']['max'] ?? 255 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">Last Name Min Length</label>
        <input type="number" name="validation[last_name][min]" class="form-control" min="0" value="{{ $validationRules['last_name']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">Last Name Max Length</label>
        <input type="number" name="validation[last_name][max]" class="form-control" min="0" value="{{ $validationRules['last_name']['max'] ?? '' }}">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">Address Min Length</label>
        <input type="number" name="validation[useraddress][min]" class="form-control" min="0" value="{{ $validationRules['useraddress']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">Address Max Length</label>
        <input type="number" name="validation[useraddress][max]" class="form-control" min="0"  value="{{ $validationRules['useraddress']['max'] ?? '' }}">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">Address 1 Min Length</label>
        <input type="number" name="validation[useraddress1][min]" class="form-control" min="0" value="{{ $validationRules['useraddress1']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">Address 1 Max Length</label>
        <input type="number" name="validation[useraddress1][max]" class="form-control" min="0" value="{{ $validationRules['useraddress1']['max'] ?? '' }}">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_max" class="form-label">Social links Min Count</label>
        <input type="number" name="validation[social_links][min]" class="form-control" min="1"  value="{{ $validationRules['social_links']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_max" class="form-label">Social links Max Count</label>
        <input type="number" name="validation[social_links][max]" class="form-control" min="1" value="{{ $validationRules['social_links']['max'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Language known Min Count</label>
        <input type="number" name="validation[language_known][min]" class="form-control" min="1" value="{{ $validationRules['language_known']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Language known Max Count</label>
        <input type="number" name="validation[language_known][max]" class="form-control" min="1" value="{{ $validationRules['language_known']['max'] ?? '' }}">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Education Min Count</label>
        <input type="number" name="validation[education_known][min]" class="form-control" min="1"  value="{{ $validationRules['education_known']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Education  Max Count</label>
        <input type="number" name="validation[education_known][max]" class="form-control" min="1" value="{{ $validationRules['education_known']['max'] ?? '' }}">
    </div>
</div>



<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Activity Min Count</label>
        <input type="number" name="validation[metaactivity][min]" class="form-control" min="1" value="{{ $validationRules['metaactivity']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Activity  Max Count</label>
        <input type="number" name="validation[metaactivity][max]" class="form-control" min="1" value="{{ $validationRules['metaactivity']['max'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Portfolio Min Count</label>
        <input type="number" name="validation[portfolio_pmeta][min]" class="form-control" min="1" value="{{ $validationRules['portfolio_pmeta']['min'] ?? '' }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Portfolio  Max Count</label>
        <input type="number" name="validation[portfolio_pmeta][max]" class="form-control" min="1" value="{{ $validationRules['portfolio_pmeta']['max'] ?? '' }}">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Professional Skills (with Ratings) Min Count</label>
        <input type="number" name="validation[skillwithrating][min]" class="form-control" min="1"  value="{{ isset($validationRules['skillwithrating']['min']) ? $validationRules['skillwithrating']['min'] : 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Professional Skills (with Ratings) Max Count</label>
        <input type="number" name="validation[skillwithrating][max]" class="form-control" min="1"  value="{{ isset($validationRules['skillwithrating']['max']) ? $validationRules['skillwithrating']['max'] : 6 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Soft Skills Min Count</label>
        <input type="number" name="validation[softskills][min]" class="form-control" min="1" value="{{ isset($validationRules['softskills']['min']) ? $validationRules['softskills']['min'] : 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Soft Skills  Max Count</label>
        <input type="number" name="validation[softskills][max]" class="form-control" min="1" value="{{ isset($validationRules['softskills']['max']) ? $validationRules['softskills']['max'] : 6 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Talent Skills Min Count</label>
        <input type="number" name="validation[talentskills][min]" class="form-control" min="1" value="{{ isset($validationRules['talentskills']['min']) ? $validationRules['talentskills']['min'] : 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Talent Skills  Max Count</label>
        <input type="number" name="validation[talentskills][max]" class="form-control" min="1" value="{{ isset($validationRules['talentskills']['max']) ? $validationRules['talentskills']['max'] : 6 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Graphic Design  Skills Min Count</label>
        <input type="number" name="validation[graphicdesignskills][min]" class="form-control" min="1" value="{{ isset($validationRules['graphicdesignskills']['min']) ? $validationRules['graphicdesignskills']['min'] : 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Graphic Design  Max Count</label>
        <input type="number" name="validation[graphicdesignskills][max]" class="form-control" min="1" value="{{ isset($validationRules['graphicdesignskills']['max']) ? $validationRules['graphicdesignskills']['max'] : 6 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">UiUx Skills Min Count</label>
        <input type="number" name="validation[uiuxskill][min]" class="form-control" min="1" value="{{ isset($validationRules['uiuxskill']['min']) ? $validationRules['uiuxskill']['min'] : 1}}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">UiUx Skills Max Count</label>
        <input type="number" name="validation[uiuxskill][max]" class="form-control" min="1" value="{{ isset($validationRules['uiuxskill']['max']) ? $validationRules['uiuxskill']['max'] : 6 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Honor Award Min Count</label>
        <input type="number" name="validation[honoraward][min]" class="form-control" min="1" value="{{ isset($validationRules['honoraward']['min']) ? $validationRules['honoraward']['min'] : 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Honor Award Max Count</label>
        <input type="number" name="validation[honoraward][max]" class="form-control" min="1" value="{{ isset($validationRules['honoraward']['max']) ? $validationRules['honoraward']['max'] : 6 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">References Min Count</label>
        <input type="number" name="validation[reference][min]" class="form-control" min="1" value="{{ isset($validationRules['reference']['min']) ? $validationRules['reference']['min'] : 1 }}">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">References Max Count</label>
        <input type="number" name="validation[reference][max]" class="form-control" min="1" value="{{ isset($validationRules['reference']['max']) ? $validationRules['reference']['max'] : 6 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Achivments Min Count</label>
        <input type="number" name="validation[achivments][min]" class="form-control" min="1" value="{{ isset($validationRules['achivments']['min']) ? $validationRules['achivments']['min'] : 1 }}">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Achivments Max Count</label>
        <input type="number" name="validation[achivments][max]" class="form-control" min="1" value="{{ isset($validationRules['achivments']['max']) ? $validationRules['achivments']['max'] : 6 }}">
    </div>
</div>



</div>



        <div class="col-md-12 mt-4">
    <h4>Section Types</h4>

    <div class="mb-3">
        <label for="work_experience_type" class="form-label">Work Experience Type</label>
        <select name="section_types[work_experience]" class="form-control">
            <option value="" {{ old('section_types.work_experience', $resume->section_types['work_experience'] ?? '') == '' ? 'selected' : '' }}>-- Select --</option>
            <option value="resume" {{ old('section_types.work_experience', $resume->section_types['work_experience'] ?? '') == 'resume' ? 'selected' : '' }}>Resume</option>
            <option value="table" {{ old('section_types.work_experience', $resume->section_types['work_experience'] ?? '') == 'table' ? 'selected' : '' }}>Table</option>
            <option value="list" {{ old('section_types.work_experience', $resume->section_types['work_experience'] ?? '') == 'list' ? 'selected' : '' }}>List</option>
            <option value="simple" {{ old('section_types.work_experience', $resume->section_types['work_experience'] ?? '') == 'simple' ? 'selected' : '' }}>Simple</option>
            <option value="cooking" {{ old('section_types.work_experience', $resume->section_types['work_experience'] ?? '') == 'cooking' ? 'selected' : '' }}>Cooking</option>
              <option value="classic" {{ old('section_types.work_experience', $resume->section_types['work_experience'] ?? '') == 'classic' ? 'selected' : '' }}>Classic</option>
          
        </select>
    </div>

      @php
    $currentWorkExpType = old(
        'section_types.current_work_experience',
        $resume->section_types['current_work_experience'] ?? 'resume' 
    );
@endphp

<div class="mb-3">
    <label for="work_experience_type" class="form-label">Current Experience Type</label>
    <select name="section_types[current_work_experience]" class="form-control">
        <option value="" {{ $currentWorkExpType == '' ? 'selected' : '' }}>-- Select --</option>
        <option value="resume" {{ $currentWorkExpType == 'resume' ? 'selected' : '' }}>Resume</option>
        <option value="table" {{ $currentWorkExpType == 'table' ? 'selected' : '' }}>Table</option>
        <option value="list" {{ $currentWorkExpType == 'list' ? 'selected' : '' }}>List</option>
        <option value="simple" {{ $currentWorkExpType == 'simple' ? 'selected' : '' }}>Simple</option>
        <option value="classic" {{ $currentWorkExpType == 'classic' ? 'selected' : '' }}>Classic</option>
    </select>
</div>


     <div class="mb-3">
        <label for="education_type" class="form-label">Education Type</label>
        <select name="section_types[education]" class="form-control">
            <option value="" {{ old('section_types.education', $resume->section_types['education'] ?? '') == '' ? 'selected' : '' }}>-- Select --</option>
            <option value="modern" {{ old('section_types.education', $resume->section_types['education'] ?? '') == 'modern' ? 'selected' : '' }}>Modern</option>
            <option value="table" {{ old('section_types.education', $resume->section_types['education'] ?? '') == 'table' ? 'selected' : '' }}>Table</option>
            <option value="compact" {{ old('section_types.education', $resume->section_types['education'] ?? '') == 'compact' ? 'selected' : '' }}>Compact</option>
            <option value="list" {{ old('section_types.education', $resume->section_types['education'] ?? '') == 'list' ? 'selected' : '' }}>List</option>
            <option value="simple" {{ old('section_types.education', $resume->section_types['education'] ?? '') == 'simple' ? 'selected' : '' }}>Simple</option>
             <option value="classic" {{ old('section_types.education', $resume->section_types['education'] ?? '') == 'classic' ? 'selected' : '' }}>Classic</option>
              <option value="two-line" {{ old('section_types.education', $resume->section_types['education'] ?? '') == 'two-line' ? 'selected' : '' }}>Two-line</option>
        </select>
    </div>


    <div class="mb-3">
        <label for="skills_type" class="form-label">Skills Type</label>
        <select name="section_types[skills]" class="form-control">
            <option value="" {{ old('section_types.skills', $resume->section_types['skills'] ?? '') == '' ? 'selected' : '' }}>-- Select --</option>
            <option value="dots" {{ old('section_types.skills', $resume->section_types['skills'] ?? '') == 'dots' ? 'selected' : '' }}>Dots</option>
            <option value="progress" {{ old('section_types.skills', $resume->section_types['skills'] ?? '') == 'progress' ? 'selected' : '' }}>Progress Bar</option>
            <option value="stars" {{ old('section_types.skills', $resume->section_types['skills'] ?? '') == 'stars' ? 'selected' : '' }}>Stars</option>
            <option value="text" {{ old('section_types.skills', $resume->section_types['skills'] ?? '') == 'text' ? 'selected' : '' }}>Text</option>
            <option value="cooking-progress" {{ old('section_types.skills', $resume->section_types['skills'] ?? '') == 'cooking-progress' ? 'selected' : '' }}>Cooking Skill Bar</option> 
             <option value="classicstar" {{ old('section_types.skills', $resume->section_types['skills'] ?? '') == 'classicstar' ? 'selected' : '' }}>Classic Star</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="portfolio_type" class="form-label">Portfolio Type</label>
        <select name="section_types[portfolio]" class="form-control">
            <option value="" {{ old('section_types.portfolio', $resume->section_types['portfolio'] ?? '') == '' ? 'selected' : '' }}>-- Select --</option>
            <option value="links" {{ old('section_types.portfolio', $resume->section_types['portfolio'] ?? '') == 'links' ? 'selected' : '' }}>Links</option>
            <option value="grid" {{ old('section_types.portfolio', $resume->section_types['portfolio'] ?? '') == 'grid' ? 'selected' : '' }}>Grid</option>
            <option value="list" {{ old('section_types.portfolio', $resume->section_types['portfolio'] ?? '') == 'list' ? 'selected' : '' }}>List</option>
        </select>
    </div>


   
    <div class="mb-3">
        <label for="social_type" class="form-label">Social Links Type</label>
        <select name="section_types[social]" class="form-control">
            <option value="" {{ old('section_types.social', $resume->section_types['social'] ?? '') == '' ? 'selected' : '' }}>-- Select --</option>
            <option value="plain" {{ old('section_types.social', $resume->section_types['social'] ?? '') == 'plain' ? 'selected' : '' }}>Plain</option>
            <option value="emoji" {{ old('section_types.social', $resume->section_types['social'] ?? '') == 'emoji' ? 'selected' : '' }}>Emoji</option>
            <option value="with_icon" {{ old('section_types.social', $resume->section_types['social'] ?? '') == 'with_icon' ? 'selected' : '' }}>SVG Icons</option>
        </select>
    </div>
</div>


        <!-- Submit -->
        <div class="col-md-12 text-end">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('js')

 <script src="//cdn.ckeditor.com/4.22.1/standard-all/ckeditor.js"></script>
    <script>
    CKEDITOR.replace('editor', {
        extraPlugins: 'sourcearea',
        allowedContent: true // Allow all HTML tags
    });
    </script>


@endpush
