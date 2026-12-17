@extends('frontend.layouts.master')

@section('title', 'Student Achievement Form')

@section('content')
<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>
    <div class="col-10">
    <div class="container py-5">
        <div class="mx-auto" style="max-width: 980px;">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header text-white text-center py-4" style="background: #0d6efd;">
                    <h3 class="fw-bold mb-0" style="color: #fff !important;">🎓 Student Achievement Profile</h3>
                    <small class="opacity-75" style="color: #fff !important;">Complete all 2 steps to personalize your journey</small>
                </div>

                <div class="card-body p-5">
                    <div class="progress mb-5 rounded-pill" style="height: 20px;">
                        <div class="progress-bar bg-success" id="formProgress" style="width: 50%;">Step 1 of 2</div>
                    </div>

                    {{-- STEP 1 --}}
                    <div class="step" id="step1">
                        <h5 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Personal Information</h5>
                        <form id="form1" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="step" value="1">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name </label>
                                    <input type="text" name="full_name" class="form-control form-control-lg rounded-3"
                                        value="{{ old('full_name', optional($student)->full_name) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Class / Grade </label>
                                    <select name="class_grade" class="form-select form-select-lg rounded-3">
                                        <option value="">Select</option>
                                        @foreach(range(3,12) as $grade)
                                            <option value="{{ $grade }}" {{ (old('class_grade', optional($student)->class_grade) == $grade) ? 'selected' : '' }}>
                                                Class {{ $grade }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">School Name</label>
                                    <input type="text" name="school_name" class="form-control form-control-lg rounded-3"
                                        value="{{ old('school_name', optional($student)->school_name) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control form-control-lg rounded-3"
                                        value="{{ old('dob', optional($student)->dob ? \Carbon\Carbon::parse($student->dob)->format('Y-m-d') : null) }}">
                                </div>

                            <div class="col-md-6">
        <label class="form-label d-block">Gender </label>
        @php $selectedGender = old('gender', optional($student)->gender); @endphp
        <div class="d-flex align-items-center gap-4 mt-1">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male"
                    {{ $selectedGender === 'Male' ? 'checked' : '' }}>
                <label class="form-check-label" for="genderMale">Male</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female"
                    {{ $selectedGender === 'Female' ? 'checked' : '' }}>
                <label class="form-check-label" for="genderFemale">Female</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" id="genderOther" value="Other"
                    {{ $selectedGender === 'Other' ? 'checked' : '' }}>
                <label class="form-check-label" for="genderOther">Other</label>
            </div>
        </div>
    </div>



                                <div class="col-md-6">
                                    <label class="form-label">Parent / Guardian Name</label>
                                    <input type="text" name="parent_name" class="form-control form-control-lg rounded-3"
                                        value="{{ old('parent_name', optional($student)->parent_name) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Parent Contact No. </label>
                                    <input type="text" name="parent_contact" class="form-control form-control-lg rounded-3"
                                        value="{{ old('parent_contact', optional($student)->parent_contact) }}" placeholder="e.g. 9876543210">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control form-control-lg rounded-3"
                                        value="{{ old('email', optional($student)->email) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">City / State</label>
                                    <input type="text" name="city_state" class="form-control form-control-lg rounded-3"
                                        value="{{ old('city_state', optional($student)->city_state) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Profile Photo</label>
                                    <input type="file" name="profile_photo" class="form-control form-control-lg rounded-3">
                                    @if(optional($student)->profile_photo)
                                        <small class="text-muted">Current: <a href="{{ asset('storage/' . $student->profile_photo) }}" target="_blank">View</a></small>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-lg btn-primary rounded-pill px-4 nextBtn">Next →</button>
                            </div>
                        </form>
                    </div>

                    {{-- STEP 2 --}}
               {{-- STEP 2 --}}
<div class="step" id="step2">
    <h5 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Interests & Targets</h5>

    <form id="form2">@csrf
        <input type="hidden" name="step" value="2">

         <div class="row g-3">
                             <div class="col-md-12">
                                    <label class="form-label">Month / Year</label>
                                    <input type="text" name="month_year" class="form-control form-control-lg rounded-3"
                                        value="{{ old('month_year', optional($student)->month_year ?? now()->format('M Y')) }}" readonly>
                                </div>
                             </div>
                            </br>

        {{-- ================= SUBJECT SECTION ================= --}}
        <div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
            <h6 class="fw-bold text-primary mb-3"><span class="blue-circle"></span> Subjects</h6>

            {{-- Favorite Subjects --}}
            <div class="mb-4">
                <label class="form-label">Favorite Subjects</label>
                @php $fav = old('favorite_subjects', optional($student)->favorite_subjects ?? []); @endphp
                <div class="checkbox-grid mt-2" id="fav-subjects-box">
                    @foreach(['Math','Science','English','Computers','Arts'] as $sub)
                        <label>
                            <input type="checkbox" name="favorite_subjects[]" value="{{ $sub }}"
                                   {{ in_array($sub, (array)$fav) ? 'checked' : '' }}> {{ $sub }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Interested Subjects --}}
           @php
    $subjects = \App\Models\CategoryAllTest::where('type', 'subject')
        ->orderBy('name')->pluck('name')->toArray();
    $selectedSubjects = old('interested_subject', $student->interested_subject ?? []);
@endphp


            <div class="mb-4">
                <label class="form-label">Interested Subject(s)</label>
                <select name="interested_subject[]" id="interested_subject" class="form-select select2" multiple style="width:100%">
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}" {{ in_array($subject, $selectedSubjects) ? 'selected' : '' }}>
                            {{ $subject }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Dynamic Study Hours per Subject --}}
            <div id="subjectHoursContainer" class="row g-2 mt-2">
    @if(is_array($selectedSubjects))
        @foreach($selectedSubjects as $sub)
            <div class="col-md-6 dynamic-field" data-item="{{ $sub }}">
                <label class="form-label small fw-semibold text-muted">{{ $sub }} - Hours Per Day</label>
                <input type="number" name="subject_hours[{{ $sub }}]" min="0" max="24"
                       class="form-control"
                       value="{{ old('subject_hours.'.$sub, $student->subject_hours[$sub] ?? '') }}">
            </div>
        @endforeach
    @endif
</div>

</br>
            {{-- Least Favorite Subjects --}}
<div class="mb-4">
    <label class="form-label">Least Favorite Subjects</label>
    @php
        $leastFav = old('least_favorite_subjects', $student->least_favorite_subjects ?? []);
        if (!is_array($leastFav)) {
            $leastFav = json_decode($leastFav, true) ?? (array)$leastFav;
        }
    @endphp

    <div class="checkbox-grid mt-2">
        @foreach(['Math','Science','English','Computers','Arts'] as $sub)
            <label>
                <input type="checkbox" name="least_favorite_subjects[]" value="{{ $sub }}"
                       {{ in_array($sub, (array)$leastFav) ? 'checked' : '' }}>
                {{ $sub }}
            </label>
        @endforeach
    </div>
</div>

        </div>

        {{-- ================= LANGUAGE SECTION ================= --}}
        <div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
            <h6 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Languages</h6>

            @php $langs = old('known_languages', optional($student)->known_languages ?? []); @endphp
            <div class="checkbox-grid mb-3">
                @foreach(['English','Hindi','French','German'] as $lang)
                    <label>
                        <input type="checkbox" name="known_languages[]" value="{{ $lang }}"
                               {{ in_array($lang, (array)$langs) ? 'checked' : '' }}> {{ $lang }}
                    </label>
                @endforeach
            </div>

            <label class="form-label">Language Improvement Goal</label>
            <input type="text" name="language_goal" class="form-control"
                   placeholder="e.g. Improve English speaking"
                   value="{{ old('language_goal', optional($student)->language_goal) }}">
        </div>

        {{-- ================= CAREER SECTION ================= --}}
        <div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
    <h6 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Career Goals</h6>

    {{-- Career Target --}}
    @php
    // Define your possible targets
    $careerTargets = ['IIT Engineer','Doctor','Artist','Sportsperson','Entrepreneur','Scientist','Lawyer','Teacher','Designer','Civil Servant'];

    // Retrieve saved or old selections (always as array)
    $selectedTargets = old('career_target', $student->career_target ?? []);
@endphp

<div class="mb-4">
    <label class="form-label">Career Target(s)</label>
    <select name="career_target[]" id="career_target" class="form-select select2" multiple style="width:100%">
        @foreach($careerTargets as $target)
            <option value="{{ $target }}" {{ in_array($target, (array)$selectedTargets) ? 'selected' : '' }}>
                {{ $target }}
            </option>
        @endforeach
    </select>
</div>


    {{-- Career Interest Level --}}
    <div class="mb-4">
        <label class="form-label fw-semibold mb-2">
            Career Interest Level <small class="text-muted">(1–10)</small>
        </label>

        <div class="range-wrapper position-relative">
            <input type="range" name="career_interest_level" id="career_interest_level"
                   min="1" max="10"
                   class="form-range w-100"
                   value="{{ old('career_interest_level', optional($student)->career_interest_level ?? 5) }}">

            {{-- Value Badge --}}
            <span id="career_interest_value"
                  class="badge bg-primary rounded-pill position-absolute top-50 translate-middle-y">
                {{ old('career_interest_level', optional($student)->career_interest_level ?? 5) }}
            </span>
        </div>
    </div>
</div>


{{-- Preferred Learning Modes --}}
<div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
    <h6 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Preferred Learning Modes</h6>

    @php
        $learningModes = old('learning_modes', $student->learning_modes ?? []);
        if (!is_array($learningModes)) {
            $learningModes = json_decode($learningModes, true) ?? (array)$learningModes;
        }
    @endphp

    <div class="checkbox-grid">
        @foreach(['Reading', 'Watching Videos', 'Practicing', 'Listening'] as $mode)
            <label>
                <input type="checkbox" name="learning_modes[]" value="{{ $mode }}"
                       {{ in_array($mode, (array)$learningModes) ? 'checked' : '' }}>
                {{ $mode }}
            </label>
        @endforeach
    </div>
</div>

        {{-- ================= SPORTS & HOBBIES ================= --}}
       @php
    $sports = \App\Models\CategoryAllTest::where('type', 'sport')->pluck('name')->toArray();
    $selectedSports = old('favorite_sport', $student->favorite_sport ?? []);
@endphp

        <div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
            <h6 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Sports & Activities</h6>

            <div class="mb-4">
                <label class="form-label">Favorite Sport(s)</label>
                <select name="favorite_sport[]" id="favorite_sport" class="form-select select2" multiple style="width:100%">
                    @foreach($sports as $sport)
                        <option value="{{ $sport }}" {{ in_array($sport, $selectedSports) ? 'selected' : '' }}>
                            {{ $sport }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Dynamic Sport Hours per Sport --}}
           <div id="sportHoursContainer" class="row g-2 mt-2">
    @if(is_array($selectedSports))
        @foreach($selectedSports as $sport)
            <div class="col-md-6 dynamic-field" data-item="{{ $sport }}">
                <label class="form-label small fw-semibold text-muted">{{ $sport }} - Hours/Week</label>
                <input type="number" name="sport_hours[{{ $sport }}]" min="0" max="40"
                       class="form-control"
                       value="{{ old('sport_hours.'.$sport, $student->sport_hours[$sport] ?? '') }}">
            </div>
        @endforeach
    @endif
</div>

        </div>

        {{-- ================= HOBBIES / SKILLS ================= --}}
@php
    $hobbiesList = \App\Models\CategoryAllTest::where('type', 'hobby')->orderBy('name')->pluck('name')->toArray();
    $selectedHobbies = old('hobbies', $student->hobbies ?? []);
@endphp

<div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
    <h6 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Hobbies & Skills</h6>

    <div class="mb-4">
        <label class="form-label">Select Your Hobbies / Skills</label>
        <div id="hobbiesContainer" class="checkbox-grid mt-2">
            @foreach($hobbiesList as $hobby)
                <label>
                    <input type="checkbox" name="hobbies[]" value="{{ $hobby }}"
                           class="hobby-check"
                           {{ in_array($hobby, (array)$selectedHobbies) ? 'checked' : '' }}>
                    {{ $hobby }}
                </label>
            @endforeach
        </div>
    </div>

    <div id="hobbyHoursContainer" class="row g-2 mt-3">
    @if(is_array($selectedHobbies))
        @foreach($selectedHobbies as $hobby)
            <div class="col-md-6 dynamic-field" data-item="{{ $hobby }}">
                <label class="form-label small fw-semibold text-muted">{{ $hobby }} - Hours/Week</label>
                <input type="number" name="hobby_hours[{{ $hobby }}]" min="0" max="40"
                       class="form-control"
                       value="{{ old('hobby_hours.'.$hobby, $student->hobby_hours[$hobby] ?? '') }}">
            </div>
        @endforeach
    @endif
</div>

</div>

        {{-- ================= MOTIVATION & SELF RATINGS ================= --}}
        <div class="border rounded-4 p-4 mb-5 bg-light-subtle shadow-sm">
            <h6 class="fw-semibold text-primary mb-4"><span class="blue-circle"></span> Motivation & Self Assessment</h6>

            <div class="mb-3">
                <label class="form-label">What motivates you to study hard?</label>
                <textarea name="motivation_reason" class="form-control auto-expand" rows="2"
                          placeholder="e.g. To achieve my dream, make my parents proud, or help society.">{{ old('motivation_reason', optional($student)->motivation_reason) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Who inspires you?</label>
                <input type="text" name="inspiration" class="form-control"
                       placeholder="e.g. My father, teacher, or a famous personality"
                       value="{{ old('inspiration', optional($student)->inspiration) }}">
            </div>

            {{-- Self Ratings --}}
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Confidence (1–10)</label>
                    <input type="range" name="confidence" id="confidence" min="1" max="10"
                           class="form-range"
                           value="{{ old('confidence', optional($student)->confidence ?? 5) }}">
                    <span id="confidence_val" class="badge bg-primary rounded-pill px-3">5</span>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Time Management (1–10)</label>
                    <input type="range" name="time_management" id="time_management" min="1" max="10"
                           class="form-range"
                           value="{{ old('time_management', optional($student)->time_management ?? 5) }}">
                    <span id="time_management_val" class="badge bg-primary rounded-pill px-3">5</span>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stress Level (1–10)</label>
                    <input type="range" name="stress_level" id="stress_level" min="1" max="10"
                           class="form-range"
                           value="{{ old('stress_level', optional($student)->stress_level ?? 5) }}">
                    <span id="stress_val" class="badge bg-primary rounded-pill px-3">5</span>
                </div>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="d-flex justify-content-between mt-5">
            <button type="button" class="btn btn-lg btn-outline-secondary rounded-pill px-4 prevBtn">← Previous</button>
           <button type="button" class="btn btn-lg btn-primary rounded-pill px-4 submitBtn">Submit</button>

        </div>
    </form>
</div>


                </div> <!-- card-body -->
            </div>
        </div>
    </div>
</div>
</div>


@push('js')
<script>
$(document).ready(function () {
    let currentStep = 1;

    function showStep(step) {
        $('.step').hide().removeClass('active');
        $('#step' + step).fadeIn(300).addClass('active');
        updateProgress(step);
        $('html, body').animate({ scrollTop: 0 }, 300);
    }

   function updateProgress(step) {
    const percent = Math.round((step / 2) * 100);
    $('#formProgress').css('width', percent + '%').text('Step ' + step + ' of 2');
}


    showStep(currentStep);

   function handleValidation(errors) {
    const firstField = Object.keys(errors)[0];
    const message = errors[firstField][0];

    // Match backend validation step groups
    const step1 = [
        'full_name', 'class_grade', 'school_name', 'dob', 'gender',
        'parent_name', 'parent_contact', 'email', 'city_state', 'profile_photo'
    ];

    const step2 = [
        'favorite_subjects', 'least_favorite_subjects', 'career_target',
        'career_interest_level', 'learning_modes', 'study_hours_per_day',
        'known_languages', 'language_goal', 'favorite_sport', 'sport_hours_week',
        'hobbies', 'extra_activity_hours', 'motivation_reason', 'inspiration',
        'confidence', 'time_management', 'stress_level'
    ];

   
    // Determine which step caused validation error
    if (step1.includes(firstField)) currentStep = 1;
    else if (step2.includes(firstField)) currentStep = 2;
   

    showStep(currentStep);

    // Find invalid field(s)
    const field = $(`[name="${firstField}"], [name="${firstField}[]"]`);
    if (field.length) {
        // Highlight depending on field type
        if (field.is(':checkbox') || field.is(':radio')) {
            field.closest('div').addClass('invalid-field-group');
        } else {
            field.addClass('invalid-field');
        }

        // Scroll into view
        $('html, body').animate({
            scrollTop: field.first().offset().top - 150
        }, 400);

        // Remove highlight after 3s
        setTimeout(() => {
            field.removeClass('invalid-field');
            field.closest('div').removeClass('invalid-field-group');
        }, 3000);
    }

    // SweetAlert message
    Swal.fire({
        icon: 'warning',
        title: 'Validation Error',
        html: `<div style="font-size:15px;">${message}</div>`,
        confirmButtonColor: '#4e54c8',
        confirmButtonText: 'Okay'
    });
}



    function sendStep(formElem, onSuccess, onError) {
        const fd = new FormData(formElem[0]);
        $.ajax({
            url: "{{ route('achieve.student.store') }}",
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.next) onSuccess(res);
                else if (res.success) onSuccess(res);
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON.errors) onError(xhr.responseJSON.errors);
                else Swal.fire('Error', 'Unexpected error occurred.', 'error');
            }
        });
    }

    $('.nextBtn').on('click', function () {
    const formElem = $('#form' + currentStep);
    sendStep(formElem, function (res) {
        if (res.next) {
            currentStep = res.next;
            showStep(currentStep);
        }
    }, handleValidation);
});


    $('.prevBtn').on('click', function () {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });

    $('.submitBtn').on('click', function () {
        const formElem = $('#form2');
        sendStep(formElem, function (res) {
            if (res.success) {
                 Swal.fire({
                icon: 'success',
                title: '🎉 Profile Submitted',
                text: res.message,
                confirmButtonColor: '#198754',
                confirmButtonText: 'Go to History'
            }).then(() => {
                if (res.redirect) {
                    window.location.href = res.redirect;
                }
            });
            }
        }, handleValidation);
    });

    // 🔧 FIX: initialize dropdown after rendering
    setTimeout(() => {
        $('select').niceSelect();
        $('.nice-select').each(function () {
            $(this)
                .addClass('form-select form-select-lg rounded-3 shadow-sm border')
                .css({
                    'height': '48px',
                    'line-height': '46px',
                    'padding': '0 40px 0 15px',
                    'font-size': '1rem',
                    'color': '#212529',
                    'border-color': '#ced4da',
                    'background-color': '#fff',
                    'display': 'block'
                });
        });
    }, 300);
});

$(document).ready(function(){
    const sliders = [
        {id: '#career_interest_level', label: '#career_interest_value'},
        {id: '#confidence', label: '#confidence_val'},
        {id: '#time_management', label: '#time_management_val'},
        {id: '#stress_level', label: '#stress_val'},
    ];
    sliders.forEach(({id, label}) => {
        const input = $(id);
        const badge = $(label);
        badge.text(input.val());
        input.on('input change', function(){
            badge.text($(this).val());
        });
    });
});

$(document).on('input', 'textarea.auto-expand', function () {
    this.style.height = 'auto';
    this.style.height = (this.scrollHeight) + 'px';
});

/**
 * ✅ Dynamic Hours Input Generator (Duplicate-proof, works with DB prefill)
 * Works for Subjects, Sports, and Hobbies
 */
function setupDynamicHours(selectId, containerId, inputName, labelText) {
    const select = $('#' + selectId);
    const container = $('#' + containerId);

    // Make sure event isn't bound multiple times
    select.off('change.dynamicHours').on('change.dynamicHours', function () {
        const selectedItems = $(this).val() || [];

        // Collect existing fields from Blade (already rendered from DB)
        const existingItems = [];
        container.find('.dynamic-field').each(function () {
            existingItems.push($(this).data('item'));
        });

        // Collect values before changing anything
        const savedValues = {};
        container.find('input').each(function () {
            savedValues[$(this).attr('name')] = $(this).val();
        });

        // 1️⃣ Remove fields that are no longer selected
        container.find('.dynamic-field').each(function () {
            const item = $(this).data('item');
            if (!selectedItems.includes(item)) {
                $(this).remove();
            }
        });

        // 2️⃣ Add only new fields that are not already present
        selectedItems.forEach(item => {
            if (!existingItems.includes(item)) {
                const value = savedValues[`${inputName}[${item}]`] || '';
                container.append(`
                    <div class="col-md-6 dynamic-field" data-item="${item}">
                        <label class="form-label small fw-semibold text-muted">${item} - ${labelText}</label>
                        <input type="number" class="form-control"
                            name="${inputName}[${item}]"
                            min="0" max="40" required
                            value="${value}" placeholder="Hours for ${item}">
                    </div>
                `);
            }
        });
    });

    // 🔄 Initialize — ensure we don’t re-add existing items
    const alreadyRendered = [];
    container.find('.dynamic-field').each(function () {
        alreadyRendered.push($(this).data('item'));
    });

    // Set select2 value if missing from DB fields (sync)
    const currentSelected = select.val() || [];
    const merged = [...new Set([...alreadyRendered, ...currentSelected])];
    select.val(merged).trigger('change.select2');
}

$(document).ready(function () {
    // 🧮 Subjects
    setupDynamicHours('interested_subject', 'subjectHoursContainer', 'subject_hours', 'Hours/Week');

    // ⚽ Sports
    setupDynamicHours('favorite_sport', 'sportHoursContainer', 'sport_hours', 'Hours/Week');

    // 🎨 Hobbies (checkbox version)
    $(document).off('change.hobbyDynamic').on('change.hobbyDynamic', '.hobby-check', function () {
        const container = $('#hobbyHoursContainer');
        const selected = $('.hobby-check:checked').map(function () {
            return $(this).val();
        }).get();

        const existingItems = [];
        container.find('.dynamic-field').each(function () {
            existingItems.push($(this).data('item'));
        });

        const savedValues = {};
        container.find('input').each(function () {
            savedValues[$(this).attr('name')] = $(this).val();
        });

        // Remove unselected hobbies
        container.find('.dynamic-field').each(function () {
            const hobby = $(this).data('item');
            if (!selected.includes(hobby)) $(this).remove();
        });

        // Add only missing hobbies
        selected.forEach(hobby => {
            if (!existingItems.includes(hobby)) {
                const value = savedValues[`hobby_hours[${hobby}]`] || '';
                container.append(`
                    <div class="col-md-6 dynamic-field" data-item="${hobby}">
                        <label class="form-label small fw-semibold text-muted">${hobby} - Hours/Week</label>
                        <input type="number" class="form-control"
                               name="hobby_hours[${hobby}]"
                               min="0" max="40" required
                               value="${value}" placeholder="Hours for ${hobby}">
                    </div>
                `);
            }
        });
    });

    // Trigger change once to sync prefilled data (without duplication)
    $('#interested_subject').trigger('change');
    $('#favorite_sport').trigger('change');
    $('.hobby-check:checked').trigger('change');
});


    $(function(){
        $('.select2').select2({
            placeholder: 'Select favorite sports',
            allowClear: true,
            width: 'resolve'
        });
    });

</script>

<style>
/* ✅ Single clean border and arrow fix */
/* ✅ Single clean border and arrow fix */
.nice-select {
    position: relative;
    width: 100% !important;
    background: #fff !important;
}
.nice-select:after {
    content: '';
    position: absolute;
    top: 50%;
    right: 16px;
    width: 8px;
    height: 8px;
    border-right: 2px solid #0066ff;
    border-bottom: 2px solid #0066ff;
    transform: translateY(-50%) rotate(45deg);
    pointer-events: none;
}
.nice-select.open:after {
    transform: translateY(-50%) rotate(-135deg);
}
.nice-select .list {
    width: 100% !important;
    border-radius: 0.5rem !important;
    border: 1px solid #ccc !important;
    margin-top: 2px !important;
}
.nice-select .option.focus,
.nice-select .option.selected.focus,
.nice-select .option:hover {
    background-color: #f1f7ff !important;
    color: #0066ff !important;
}
.form-check-input[type="radio"] {
    width: 20px;
    height: 20px;
    margin-top: 0;
}
.form-check-label {
    font-size: 1rem;
    font-weight: 500;
    color: #333;
}
.form-check {
    display: flex;
    align-items: center;
    gap: 6px;
}
.card, 
.card * ,
.step, 
.step * ,
#step1, #step2, #step3,
#step1 *, #step2 *, #step3 * {
    font-family: "{{ setting('body_font') }}", sans-serif !important;
    font-size: 15.5px !important;
    line-height: 1.6 !important;
    letter-spacing: 0.2px;
    box-sizing: border-box;
}

/* 🪶 Labels */
.form-label {
    font-weight: 600 !important;
    color: #2c2c2c !important;
}

/* 🧱 Inputs & Selects */
.form-control, .form-select, .nice-select {
    font-family: "{{ setting('body_font') }}", sans-serif !important;
    font-size: 15.5px !important;
    border-radius: 0.6rem !important;
    height: 48px !important;
    border: 1px solid #ced4da !important;
    transition: all 0.25s ease-in-out;
}
.form-control:focus, .form-select:focus {
    border-color: #0066ff !important;
    box-shadow: 0 0 0 0.2rem rgba(0, 102, 255, 0.1) !important;
}

/* 🎚 Range Sliders */
.form-range {
    height: 6px;
}
.form-range {
    width: 55% !important;
}
.form-range::-webkit-slider-thumb {
    background-color: #0066ff !important;
}

/* ⚪ Radio Buttons */
.form-check-input[type="radio"] {
    width: 18px;
    height: 18px;
    border: 2px solid #0066ff;
    cursor: pointer;
}
.form-check-input[type="radio"]:checked {
    background-color: #0066ff;
}
.form-check-label {
    font-size: 15px !important;
    color: #333 !important;
}

/* 🧭 Progress Bar */
.progress {
    background: #f0f4ff !important;
    border-radius: 20px !important;
    height: 20px !important;
}
.progress-bar {
    background: linear-gradient(90deg, #0066ff, #3399ff) !important;
    font-family: "{{ setting('body_font') }}", sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #fff !important;
}

/* ✨ Buttons */
.btn {
    font-family: "{{ setting('body_font') }}", sans-serif !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    border-radius: 50px !important;
    letter-spacing: 0.3px;
    transition: all 0.2s ease-in-out;
}
.btn-primary {
    background: #0d6efd;
    border: none;
}
.btn-primary:hover {
    filter: brightness(1.08);
}
.btn-outline-secondary:hover {
    background: #f6f9ff !important;
    color: #0066ff !important;
    border-color: #0066ff !important;
}

/* 🧩 STEP 2 Styling & Alignment Enhancements */
#step2 .checkbox-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 10px 30px;
  align-items: center;
}

#step2 .checkbox-grid label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-weight: 500;
  cursor: pointer;
  white-space: nowrap;
}
#step2 input[type="checkbox"],
#step2 input[type="radio"] {
  accent-color: #0066ff;
  transform: scale(1.15);
}
#step2 .form-select,
#step2 .form-control {
  height: 48px;
  font-size: 15.5px;
  border-radius: 10px;
}
#step2 .form-range {
  accent-color: #0066ff;
}
.invalid-field {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.15rem rgba(220,53,69,0.25) !important;
    transition: all 0.3s ease;
}

.invalid-field-group {
    border: 2px solid #dc3545 !important;
    border-radius: 10px;
    padding: 8px 10px;
    background: rgba(255, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.invalid-feedback {
  font-size: 0.875rem;
  color: #dc3545;
  margin-top: 4px;
}

/* 🧩 Smooth, minimal textarea styling */
textarea.auto-expand {
  resize: none !important;
  overflow-y: hidden !important;
  min-height: 48px !important;
  transition: height 0.25s ease;
  font-family: "{{ setting('body_font') }}", sans-serif !important;
  font-size: 15.5px !important;
  line-height: 1.6 !important;
  border-radius: 10px !important;
  padding-top: 10px !important;
  padding-bottom: 10px !important;
}

.bg-light-subtle {
    background-color: #f9fbff;
}
#subjectHoursContainer input,
#sportHoursContainer input {
    border-color: #d0e3ff;
}
#step2 h6 {
    font-size: 1rem;
    margin-bottom: 0.75rem;
}
/* 🎯 Career Interest Level Alignment Fix */
.range-wrapper {
    padding-right: 60px; /* space for badge */
}
.range-wrapper input[type=range] {
    width: 100%;
    appearance: none;
    height: 6px;
    background: #e9ecef;
    border-radius: 10px;
}
.range-wrapper input[type=range]::-webkit-slider-thumb {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #0d6efd;
    cursor: pointer;
    border: none;
}
.range-wrapper input[type=range]:focus::-webkit-slider-thumb {
    box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
}
.range-wrapper span.badge {
    right: 0;
    font-size: 0.9rem;
    padding: 0.4rem 0.7rem;
    line-height: 1;
}

#hobbiesContainer label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-weight: 500;
}
#hobbiesContainer input[type="checkbox"] {
    accent-color: #198754;
    transform: scale(1.1);
}
#hobbyHoursContainer input {
    border-color: #bfe3cc;
}



/* 📱 Mobile optimization */
@media (max-width: 768px) {
    .card, .step {
        font-size: 14.5px !important;
    }
    .form-label {
        font-size: 14px !important;
    }
    .btn {
        font-size: 15px !important;
    }
}
.form-range::-webkit-slider-runnable-track {
    background-color: #dee9f6;
    height: 6px;
    border-radius: 4px;
}
.form-range::-moz-range-track {
    background-color: #dee9f6;
    height: 6px;
    border-radius: 4px;
}

span.blue-circle {
    display: inline-block;
    width: 12px;
    height: 12px;
    background: #0d6efd;
    margin-right: 8px;
    vertical-align: middle;
}
</style>
@endpush



@endsection  