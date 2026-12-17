@extends('frontend.layouts.template-master')
    <title>{{$user_detail->first_name}} {{$user_detail->last_name}} - Resume</title>
   
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template4.style.css') }}?v={{ setting('current_version') }}">
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template4.all.min.css') }}">
    
@section('content')
<div class="resume-wrapper">
<div class="container"><!-- Header -->
    <header>
<div class="header-left">
  <!-- Profile Image -->
   @php 
        $image = $user_allmaindetail->images ?? 'chris-mortin.png';
    @endphp
    <img src="{{ getFileLink('80x80', $image) }}" alt="Profile" class="profile-pic">
  <div class="profile-info">
  <h1>{{ucfirst($user_detail->first_name)}} <br />
{{ucfirst($user_detail->last_name)}}</h1>

  <p class="title">{{$jobseeker->current_job_title ?? ''}}</p>
</div>

<div class="contact-box">
  <div class="contact-item">
    <span class="circle-icon _envelop"><i class="fa-solid fa-envelope"></i></span>
    <span class="text">{{$user_detail->email}}</span>
  </div>
  <div class="contact-item">
    <span class="circle-icon">☎</span>
    <span class="text">(+{{$user_detail->country->phonecode}})   {{$user_detail->phone}}</span>
  </div>

  <div class="social-item" id="social_links">
    <span class="circle-icon _facebook">
      <!-- Facebook SVG -->
      <svg fill="white" width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M22.675 0h-21.35C.594 0 0 .59 0 1.313v21.374C0 23.41.595 24 1.326 
      24h11.495v-9.294H9.691v-3.622h3.13V8.413C12.821 5.533 
      14.66 3.938 17.2 3.938c1.235 0 
      2.365.092 2.684.133V7.04h-1.847c-1.452 
      0-1.737.691-1.737 1.707v2.24h3.48l-.454 
      3.622h-3.026V24h5.94c.73 0 
      1.324-.59 1.324-1.313V1.313C24 
      .592 23.406 0 22.675 0"/></svg>
    </span>
    <span class="text">{{ $social_links->facebook ?? '' }}</span>
  </div>

  <div class="social-item">
    <span class="circle-icon">
      <!-- Twitter SVG -->
      <svg fill="white" width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.83.656-2.825.775 
      1.014-.608 1.794-1.574 2.163-2.723-.95.564-2.005.974-3.127 
      1.195-.897-.957-2.178-1.555-3.594-1.555-2.72 
      0-4.924 2.206-4.924 4.926 0 
      .386.044.762.127 1.124-4.092-.205-7.719-2.165-10.148-5.144-.425.729-.666 
      1.577-.666 2.483 0 1.713.87 
      3.23 2.188 4.122-.807-.026-1.566-.247-2.23-.616 
      0 0 .001.021.001.031 0 2.393 1.704 
      4.392 3.965 4.846-.416.113-.854.172-1.306.172-.32 
      0-.626-.031-.927-.089.627 1.956 2.445 3.381 
      4.6 3.42-1.68 1.316-3.808 2.101-6.102 
      2.101-.396 0-.788-.023-1.175-.069 2.179 
      1.397 4.768 2.218 7.557 2.218 9.053 
      0 14.009-7.496 14.009-13.986 0-.213 
      0-.425-.015-.637.962-.695 1.797-1.562 
      2.457-2.549z"/></svg>
    </span>
    <span class="text">{{ $social_links->twitter ?? '' }}</span>
  </div>
</div>
</div>
</header>
<!-- Main Content -->

<main>
<section class="objectives-interests">
    <div class="objectives" id="introduction">
        <h2>OBJECTIVE</h2>

        <p>{{$profile_meta->introduction ?? ''}}</p>
    </div>

    <div class="interests">
        <h2>INTERESTS</h2>
        @php
            $hobbyIcons = [
                'Learning'     => 'fas fa-book-open',
                'Traveling'    => 'fas fa-plane',
                'Music'        => 'fas fa-music',
                'Photography'  => 'fas fa-camera',
                'Bicycling'    => 'fas fa-bicycle',
                'Game'         => 'fas fa-gamepad',
                'Cricket'      => 'fas fa-baseball-ball',
                'Dance'        => 'fas fa-person-running',
                'Cooking'      => 'fas fa-utensils',
                'Painting'     => 'fas fa-paint-brush',
                'Writing'      => 'fas fa-pen-nib',
            ];
        @endphp
        <div class="interest-icons">
            @if(!empty($hobbies) && is_array($hobbies))
                @foreach($hobbies as $hobb)
                    @php
                        $icon = $hobbyIcons[$hobb] ?? 'fas fa-star'; // fallback icon if not found
                    @endphp
                    <span class="icon">
                        <i class="{{ $icon }}"></i>
                    </span>
                @endforeach
            @endif
        </div>
    </div>
</section>

<aside class="skills dskills" id="key_skills">
    <h4 class="skills-title">SKILLS</h4>

    @foreach($graphic_design as $skill)
        @php 
            $skillName  = $skill['skill'] ?? '';
            $rating     = (int)($skill['rating'] ?? 0); // already 1–5 scale

            // Generate stars (FontAwesome version)
            $fullStars  = str_repeat('<i class="fa fa-star checked"></i>', $rating);
            $emptyStars = str_repeat('<i class="fa fa-star"></i>', 5 - $rating);

            // Make short code for icon letters (like PS, AI, IN)
            $abbr = strtoupper(substr($skillName, 0, 2));
        @endphp

        <div class="skill-box">
            <div class="skill-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 48 48">
                    <rect width="48" height="48" rx="4" fill="#2684c6" />
                    <text x="12" y="32" font-size="20" font-family="Arial, sans-serif" 
                          font-weight="bold" fill="#fff">{{ $abbr }}</text>
                </svg>
            </div>
            <div class="skill-info">
                <div class="skill-name">{{ $skillName }}</div>
                <div class="stars">
                    {!! $fullStars !!}{!! $emptyStars !!}
                </div>
            </div>
        </div>
    @endforeach
</aside>

</main>

<section class="education-activities">
    <div class="education" id="education_detail">
        <h2>EDUCATION</h2>
        @foreach($spring_education as $education)                    
            <div class="edu-item">
                <span class="year">{{$education['year']}}</span>
                <h3>{{$education['school']}}</h3>
                <p>{{$education['degree']}}</p>
                <p>Dean List: {{$education['dean_list']}}<br />
                {{$education['honors']}}</p>
                <p>GPA: {{$education['gpa']}}</p>
            </div>                
        @endforeach    
    </div>

<div class="activities">
    <h2>ACTIVITIES</h2>
    <ul>
        @foreach($activities as $activity)                    
        <li>
            <p><strong>{{$activity->organization}}</strong></p>
            <p class="_active">{{$activity->role}}</p>
            <p class="_active1">{{$activity->location}}</p>
        </li>
        @endforeach                
    </ul>
    <div class="languages">

    <div class="languages-section">
        <div class="lang-title">LANG-<br>UAGES</div>
        @foreach($language_known as $lang)
            @php
                $name   = strtoupper($lang->language ?? '');
                $scale  = (int)($lang->scale ?? 0);

                $rating = ceil($scale / 2);
            @endphp
            <div class="lang-item">
                {{ $rating }}<i class="fa fa-star"></i>
                <span class="lang-name">{{ $name }}</span>
            </div>
        @endforeach
    </div>
        </section>

<section class="experience">
<h2>EXPERIENCE</h2>


@php
$pre_exp = array_chunk((Array)$previous_experience, 4);
@endphp

    @if(!empty($pre_exp))
            @foreach($pre_exp as $chunk)
            <div class="exp-row">
                @foreach($chunk as $exp)

            @php
                $startY = !empty($exp->start_date) 
                    ? \Carbon\Carbon::parse($exp->start_date)->format('Y') 
                    : '';

                $endY = !empty($exp->end_date) 
                    ? \Carbon\Carbon::parse($exp->end_date)->format('Y') 
                    : 'Present';

                $years = ($startY || $endY) ? "{$startY} - {$endY}" : '';
            @endphp   

                <div><span>{{$years}}</span><br />
                <p class="_company">{{($exp->company_name) ?? '' }}</p></div>
            @endforeach
                </div>
        @endforeach

   
    @else
        <p>No previous experience found.</p>
    @endif



</section>
</div>
</div>
@endsection