@extends('frontend.layouts.master')

@section('title', 'View Student Achievement')

@section('content')
<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>

    <div class="col-10">
        <div class="container py-5">
            <div class="mx-auto" style="max-width: 980px;">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    
                    {{-- Header --}}
                    <div class="card-header text-white text-center py-4" style="background: linear-gradient(90deg, #0d6efd, #4e9bff);">
                        <h3 class="fw-bold mb-0">🎓 Student Achievement Profile</h3>
                        <small class="text-light opacity-75">Submitted data — read-only view</small>
                    </div>

                    <div class="card-body p-5 bg-light-subtle">
                        <div class="progress mb-5 rounded-pill" style="height: 20px;">
                            <div class="progress-bar bg-success fw-semibold" style="width: 100%;">Profile Completed</div>
                        </div>

                        {{-- 🧍 STEP 1: Personal Information --}}
                        <section class="mb-5">
                            <h5 class="fw-bold text-primary mb-3">🧍 Personal Information</h5>
                            <div class="info-grid">
                                <div><span>Month / Year</span><p>{{ $student->month_year }}</p></div>
                                <div><span>Full Name</span><p>{{ $student->full_name }}</p></div>
                                <div><span>Class / Grade</span><p>{{ $student->class_grade }}</p></div>
                                <div><span>School Name</span><p>{{ $student->school_name }}</p></div>
                                <div><span>Date of Birth</span><p>{{ optional($student->dob) ? \Carbon\Carbon::parse($student->dob)->format('d M Y') : '' }}</p></div>
                                <div><span>Gender</span><p>{{ $student->gender }}</p></div>
                                <div><span>Parent / Guardian</span><p>{{ $student->parent_name }}</p></div>
                                <div><span>Parent Contact</span><p>{{ $student->parent_contact }}</p></div>
                                <div><span>Email</span><p>{{ $student->email }}</p></div>
                                <div><span>City / State</span><p>{{ $student->city_state }}</p></div>
                                <div><span>Profile Photo</span>
                                    @if($student->profile_photo)
                                        <a href="{{ asset('storage/app/public/' . $student->profile_photo) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill mt-1">View Photo</a>
                                    @else
                                        <p class="text-muted">Not uploaded</p>
                                    @endif
                                </div>
                            </div>
                        </section>

                        {{-- 🎯 STEP 2: Interests & Targets --}}
                        <section class="mb-5">
                            <h5 class="fw-bold text-primary mb-3">🎯 Interests & Targets</h5>

                            {{-- 📘 Subjects --}}
                            <div class="info-card mb-4">
                                <h6 class="fw-semibold text-primary mb-3">📘 Subjects</h6>
                                <div class="info-list">
                                    <div><span>Favorite Subjects</span><p>{{ implode(', ', (array)$student->favorite_subjects) }}</p></div>
                                    <div><span>Interested Subjects</span><p>{{ implode(', ', (array)$student->interested_subject) }}</p></div>
                                    <div><span>Least Favorite Subjects</span><p>{{ implode(', ', (array)$student->least_favorite_subjects) }}</p></div>
                                </div>
                                @if(!empty($student->subject_hours))
                                    <div class="mt-3">
                                        <h6 class="text-muted fw-semibold mb-2">Subject Hours (per week)</h6>
                                        <ul class="list-group small">
                                            @foreach($student->subject_hours as $sub => $hrs)
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>{{ $sub }}</span>
                                                    <strong>{{ $hrs }} hrs</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            {{-- 🗣️ Languages --}}
                            <div class="info-card mb-4">
                                <h6 class="fw-semibold text-primary mb-3">🗣️ Languages</h6>
                                <div class="info-list">
                                    <div><span>Known Languages</span><p>{{ implode(', ', (array)$student->known_languages) }}</p></div>
                                    <div><span>Language Goal</span><p>{{ $student->language_goal }}</p></div>
                                </div>
                            </div>

                            {{-- 🏆 Career Goals --}}
                            <div class="info-card mb-4">
                                <h6 class="fw-semibold text-primary mb-3">🏆 Career Goals</h6>
                                <div class="info-list">
                                    <div><span>Career Target(s)</span><p>{{ is_array($student->career_target) ? implode(', ', $student->career_target) : $student->career_target }}</p></div>
                                    <div><span>Interest Level</span><p>{{ $student->career_interest_level }}/10</p></div>
                                </div>
                            </div>

                            {{-- 📖 Learning Modes --}}
                            <div class="info-card mb-4">
                                <h6 class="fw-semibold text-primary mb-3">📖 Learning Modes</h6>
                                <p>{{ implode(', ', (array)$student->learning_modes) }}</p>
                            </div>

                            {{-- 🏃‍♂️ Sports --}}
                            <div class="info-card mb-4">
                                <h6 class="fw-semibold text-primary mb-3">🏃‍♂️ Sports & Activities</h6>
                                <div class="info-list">
                                    <div><span>Favorite Sport(s)</span><p>{{ implode(', ', (array)$student->favorite_sport) }}</p></div>
                                </div>
                                @if(!empty($student->sport_hours))
                                    <div class="mt-3">
                                        <h6 class="text-muted fw-semibold mb-2">Sport Hours (per week)</h6>
                                        <ul class="list-group small">
                                            @foreach($student->sport_hours as $sport => $hrs)
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>{{ $sport }}</span>
                                                    <strong>{{ $hrs }} hrs</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            {{-- 🎨 Hobbies --}}
                            <div class="info-card mb-4">
                                <h6 class="fw-semibold text-primary mb-3">🎨 Hobbies & Skills</h6>
                                <div class="info-list">
                                    <div><span>Hobbies</span><p>{{ implode(', ', (array)$student->hobbies) }}</p></div>
                                </div>
                                @if(!empty($student->hobby_hours))
                                    <div class="mt-3">
                                        <h6 class="text-muted fw-semibold mb-2">Hobby Hours (per week)</h6>
                                        <ul class="list-group small">
                                            @foreach($student->hobby_hours as $hobby => $hrs)
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>{{ $hobby }}</span>
                                                    <strong>{{ $hrs }} hrs</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            {{-- 💭 Motivation --}}
                            <div class="info-card">
                                <h6 class="fw-semibold text-primary mb-3">💭 Motivation & Self Ratings</h6>
                                <div class="info-list mb-3">
                                    <div><span>Motivation</span><p>{{ $student->motivation_reason }}</p></div>
                                    <div><span>Inspiration</span><p>{{ $student->inspiration }}</p></div>
                                </div>
                                <div class="ratings-grid">
                                    <div><span>Confidence</span><strong>{{ $student->confidence }}/10</strong></div>
                                    <div><span>Time Mgmt</span><strong>{{ $student->time_management }}/10</strong></div>
                                    <div><span>Stress</span><strong>{{ $student->stress_level }}/10</strong></div>
                                </div>
                            </div>
                        </section>

                        {{-- Footer --}}
                        <div class="d-flex justify-content-between mt-5">
                            <a href="{{ route('achieve.student.history') }}" class="btn btn-outline-primary rounded-pill px-4">← Back to History</a>
                            <small class="text-muted align-self-center">Submitted: {{ optional($student->created_at)->format('d M Y, h:i A') }}</small>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
body {
    background: #f7faff;
}
.card, .card * {
    font-family: "{{ setting('body_font') }}", sans-serif !important;
    font-size: 15.5px;
}
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px 24px;
}
.info-grid div span {
    display: block;
    font-weight: 600;
    color: #555;
    font-size: 14px;
}
.info-grid div p {
    margin: 2px 0 0;
    color: #111;
}
.info-card {
    background: #fff;
    border-radius: 15px;
    border: 1px solid #e2ecff;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(13,110,253,0.08);
}
.info-card h6 {
    font-size: 1rem;
}
.info-list div {
    margin-bottom: 8px;
}
.info-list span {
    font-weight: 600;
    color: #444;
    font-size: 14px;
}
.info-list p {
    margin: 2px 0 0;
    color: #222;
}
.bg-light-subtle {
    background-color: #f8fbff !important;
}
.list-group-item {
    border: none;
    border-bottom: 1px solid #f0f4ff;
}
.list-group-item:last-child {
    border-bottom: none;
}
.ratings-grid {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    margin-top: 10px;
}
.ratings-grid div span {
    display: block;
    font-size: 14px;
    color: #555;
}
.ratings-grid div strong {
    font-size: 16px;
    color: #0d6efd;
}
.progress {
    background: #eaf2ff !important;
}
.progress-bar {
    background: linear-gradient(90deg, #0d6efd, #3399ff);
    font-size: 14px;
    font-weight: 600;
}
.btn-outline-primary {
    border-color: #0d6efd;
    color: #0d6efd;
}
.btn-outline-primary:hover {
    background: #0d6efd;
    color: #fff;
}
.text-purple {
    color: #7e57c2 !important;
}
</style>
@endpush
