@extends('backend.layouts.master')
@section('title', __('Create New Lecture'))
@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Create Resume') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('resume.store') }}" method="POST" class="" enctype="multipart/form-data">
                        @csrf
                        {{-- @method('PUT') --}}
                        <div class="row">
        <!-- Name -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required placeholder="Enter name">
                @error('name')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Type -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <input type="text" name="type" class="form-control @error('type') is-invalid @enderror" required placeholder="Enter type">
                @error('type')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Image -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                @error('image')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Status -->
        <div class="col-md-6">
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>

        <!-- Content -->
        <div class="col-md-12">
            <div class="mb-3">
                <label for="content" class="form-label">HTML Content</label>
                
                <textarea name="content" id="editor" class="@error('content') is-invalid @enderror"></textarea>
                @error('content')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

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
                                id="jobseeker_{{ $field }}">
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
                                id="profilemeta_{{ $field }}">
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
                <h4>Show Graph</h4>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="show_graph" id="show_graph_yes" value="yes">
                    <label class="form-check-label" for="show_graph_yes">Yes</label>
                </div>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="show_graph" id="show_graph_no" value="no" checked>
                    <label class="form-check-label" for="show_graph_no">No</label>
                </div>
            </div>
        </div>       

        <!-- show structure -->
        <div class="col-md-6 mt-4">
            <div class="row">
                <h4>Use Latest Structure </h4>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="latest_structure" id="latest_structure" value="0" checked>
                    <label class="form-check-label" for="latest_structure_yes">No</label>
                </div>
                <div class="form-check form-check-inline ms-3">
                    <input class="form-check-input" type="radio" name="latest_structure" id="latest_structure" value="1">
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
                        id="profilemeta_{{ $field }}">
                    <label class="form-check-label" for="profilemeta_{{ $field }}">
                        {{ ucwords(str_replace('-', ' ', $field)) }}
                    </label>
                </div>
            @endforeach
        </div>
<br><br>

        <div class="row">
                <h4>Dynamic Field Validations</h4>

        <div class="col-md-6">
    <div class="mb-3">
        <label for="profile_summary_min" class="form-label">Profile Summary Min Length</label>
        <input type="number" name="validation[profile_summary][min]" class="form-control" min="0" value="4">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="profile_summary_max" class="form-label">Profile Summary Max Length</label>
        <input type="number" name="validation[profile_summary][max]" class="form-control" min="0" value="500">
    </div>
</div>

 <div class="col-md-6">
    <div class="mb-3">
        <label for="profile_summary_min" class="form-label">Introduction Min Length</label>
        <input type="number" name="validation[introduction][min]" class="form-control" min="0" value="3">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="profile_summary_max" class="form-label">Introduction Max Length</label>
        <input type="number" name="validation[introduction][max]" class="form-control" min="0" value="500">
    </div>
</div>


</br>

<div class="row">
    <h5>Current Experience Validation</h5>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="current_experience_min" class="form-label">Current Experience Min Length</label>
            <input type="number" name="validation[current_experience][min]" class="form-control" min="0" value="{{ $validation['current_experience']['min'] ?? 0 }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="current_experience_max" class="form-label">Current Experience Max Length</label>
            <input type="number" name="validation[current_experience][max]" class="form-control" min="0" value="{{ $validation['current_experience']['max'] ?? 500 }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="cuurentexcompany_name_max" class="form-label">Current Experience Company Name Max Length</label>
            <input type="number" name="validation[cuurentexcompany_name][max]" class="form-control" min="0" value="{{ $validation['cuurentexcompany_name']['max'] ?? 255 }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="cuurentexjob_Designation_max" class="form-label">Current Experience Designation Max Length</label>
            <input type="number" name="validation[cuurentexjob_Designation][max]" class="form-control" min="0" value="{{ $validation['cuurentexjob_Designation']['max'] ?? 1000 }}">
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
                   value="{{ $validation['previousexcompany_name']['max'] ?? 255 }}">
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
                   value="{{ $validation['previousexdesignation']['max'] ?? 255 }}">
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
                   value="{{ $validation['previousexlocation']['max'] ?? 255 }}">
        </div>
    </div>

    <div class="col-md-6">
    <div class="mb-3">
        <label for="previous_experience_min" class="form-label">Previous Experience Job Profile Min Length</label>
        <input type="number" name="validation[previous_experience][min]" class="form-control" min="0" value="3">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="previous_experience_max" class="form-label">Previous Experience Job Profile Max Length</label>
        <input type="number" name="validation[previous_experience][max]" class="form-control" min="0" value="500">
    </div>
</div>
   
<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Previous Exprience Min Count</label>
        <input type="number" name="validation[previousexprience_known][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Previous Exprience  Max Count</label>
        <input type="number" name="validation[previousexprience_known][max]" class="form-control" min="1" value="5">
    </div>
</div>

</div>

</br>


<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_min" class="form-label">Project Summary Min Length</label>
        <input type="number" name="validation[projects][min]" class="form-control" min="0" value="10">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="current_experience_max" class="form-label">Project Summary Max Length</label>
        <input type="number" name="validation[projects][max]" class="form-control" min="0" value="500">
    </div>
</div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">Education detail Min Length</label>
        <input type="number" name="validation[education_detail][min]" class="form-control" min="0" value="3">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">Education detail Max Length</label>
        <input type="number" name="validation[education_detail][max]" class="form-control" min="0" value="500">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">First Name Min Length</label>
        <input type="number" name="validation[first_name][min]" class="form-control" min="0" value="2">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">First Name Max Length</label>
        <input type="number" name="validation[first_name][max]" class="form-control" min="0" value="20">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">Last Name Min Length</label>
        <input type="number" name="validation[last_name][min]" class="form-control" min="0" value="2">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">Last Name Max Length</label>
        <input type="number" name="validation[last_name][max]" class="form-control" min="0" value="20">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">Address Min Length</label>
        <input type="number" name="validation[useraddress][min]" class="form-control" min="0" value="2">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">Address Max Length</label>
        <input type="number" name="validation[useraddress][max]" class="form-control" min="0" value="50">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_min" class="form-label">Address 1 Min Length</label>
        <input type="number" name="validation[useraddress1][min]" class="form-control" min="0" value="2">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="education_detail_max" class="form-label">Address 1 Max Length</label>
        <input type="number" name="validation[useraddress1][max]" class="form-control" min="0" value="50">
    </div>
</div>




<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Social links Min Count</label>
        <input type="number" name="validation[social_links][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Social links Max Count</label>
        <input type="number" name="validation[social_links][max]" class="form-control" min="1" value="5">
    </div>
</div>



<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Professional Skills (with Ratings) Min Count</label>
        <input type="number" name="validation[skillwithrating][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Professional Skills (with Ratings) Max Count</label>
        <input type="number" name="validation[skillwithrating][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Soft Skills Min Count</label>
        <input type="number" name="validation[softskills][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">PSoft Skills (with Ratings) Max Count</label>
        <input type="number" name="validation[softskills][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Talent Skills Min Count</label>
        <input type="number" name="validation[talentskills][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Talent Skills (with Ratings) Max Count</label>
        <input type="number" name="validation[talentskills][max]" class="form-control" min="1" value="5">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Language known Min Count</label>
        <input type="number" name="validation[language_known][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Language known Max Count</label>
        <input type="number" name="validation[language_known][max]" class="form-control" min="1" value="5">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Education Min Count</label>
        <input type="number" name="validation[education_known][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Education  Max Count</label>
        <input type="number" name="validation[education_known][max]" class="form-control" min="1" value="5">
    </div>
</div>



<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Activity Min Count</label>
        <input type="number" name="validation[metaactivity][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Activity  Max Count</label>
        <input type="number" name="validation[metaactivity][max]" class="form-control" min="1" value="5">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Portfolio Min Count</label>
        <input type="number" name="validation[portfolio_pmeta][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Portfolio  Max Count</label>
        <input type="number" name="validation[portfolio_pmeta][max]" class="form-control" min="1" value="5">
    </div>
</div>



<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Professional Skills (with Ratings) Min Count</label>
        <input type="number" name="validation[skillwithrating][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Professional Skills (with Ratings) Max Count</label>
        <input type="number" name="validation[skillwithrating][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Soft Skills Min Count</label>
        <input type="number" name="validation[softskills][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Soft Skills  Max Count</label>
        <input type="number" name="validation[softskills][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Talent Skills Min Count</label>
        <input type="number" name="validation[talentskills][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Talent Skills  Max Count</label>
        <input type="number" name="validation[talentskills][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Graphic Design  Skills Min Count</label>
        <input type="number" name="validation[graphicdesignskills][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Graphic Design  Max Count</label>
        <input type="number" name="validation[graphicdesignskills][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">UiUx Skills Min Count</label>
        <input type="number" name="validation[uiuxskill][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">UiUx Skills Max Count</label>
        <input type="number" name="validation[uiuxskill][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Honor Award Min Count</label>
        <input type="number" name="validation[honoraward][min]" class="form-control" min="1" value="1">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Honor Award Max Count</label>
        <input type="number" name="validation[honoraward][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">References Min Count</label>
        <input type="number" name="validation[reference][min]" class="form-control" min="1" value="1">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">References Max Count</label>
        <input type="number" name="validation[reference][max]" class="form-control" min="1" value="5">
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_min" class="form-label">Achivments Min Count</label>
        <input type="number" name="validation[achivments][min]" class="form-control" min="1" value="1">
    </div>
</div>


<div class="col-md-6">
    <div class="mb-3">
        <label for="social_links_max" class="form-label">Achivments Max Count</label>
        <input type="number" name="validation[achivments][max]" class="form-control" min="1" value="5">
    </div>
</div>


     
       
        
     <div class="col-md-12 mt-4">
    <h4>Section Types</h4>

    <div class="mb-3">
            <label for="work_experience_type" class="form-label">Work Experience Type</label>
            <select name="section_types[work_experience]" class="form-control">
                 <option value="">-- Select --</option>
                <option value="resume">Resume</option>
                <option value="table">Table</option>
                <option value="list">List</option>
                <option value="simple">Simple</option>
                <option value="cooking">Cooking</option>
                <option value="classic">Classic</option>
            </select>
        </div>

      <div class="mb-3">
            <label for="work_experience_type" class="form-label">Current Work Experience Type</label>
            <select name="section_types[current_work_experience]" class="form-control">
                 <option value="">-- Select --</option>
                <option value="resume">Resume</option>
                <option value="table">Table</option>
                <option value="list">List</option>
                <option value="simple">Simple</option>
                 <option value="classic">Classic</option>
            </select>
        </div>  

        <div class="mb-3">
            <label for="education_type" class="form-label">Education Type</label>
            <select name="section_types[education]" class="form-control">
                 <option value="">-- Select --</option>
                <option value="modern">Modern</option>
                <option value="table">Table</option>
                <option value="compact">Compact</option>
                <option value="list">List</option>
                <option value="simple">Simple</option>
                <option value="cooking">Cooking</option>
                <option value="classic">Classic</option>
                 <option value="two-line">Two-line</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="skills_type" class="form-label">Skills Type</label>
            <select name="section_types[skills]" class="form-control">
                  <option value="">-- Select --</option>
                <option value="dots">Dots</option>
                <option value="bar">Progress Bar</option>
                <option value="stars">Stars</option>
                <option value="text">Text</option>
                 <option value="classicstar">Classic Star</option>
                <option value="cooking-progress">Cooking Skill Bar</option> 
            </select>
        </div>
        <div class="mb-3">
            <label for="portfolio_type" class="form-label">Portfolio Type</label>
            <select name="section_types[portfolio]" class="form-control">
                 <option value="">-- Select --</option>
                <option value="links">Links</option>
                <option value="grid">Grid</option>
                <option value="classic">classic</option>
                <option value="list">List</option>
            </select>
        </div>
        
       
        <div class="mb-3">
            <label for="social_type" class="form-label">Social Links Type</label>
            <select name="section_types[social]" class="form-control">
                 <option value="">-- Select --</option>
                <option value="plain">Plain</option>
                <option value="emoji">Emoji</option>
                <option value="with_icon">SVG Icons</option>
            </select>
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

@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
@endpush
@push('js_asset')
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
@endpush
@push('js')
    <script src="//cdn.ckeditor.com/4.22.1/standard-all/ckeditor.js"></script>
    <script>
    CKEDITOR.replace('editor', {
        extraPlugins: 'sourcearea',
        allowedContent: true // Allow all HTML tags
    });
    </script>


    <script src="{{ static_asset('admin/js/media.js') }}"></script>

    <script>
        $(document).ready(function () {
            searchCategory($('#select_category'));
        });
    </script>
@endpush
