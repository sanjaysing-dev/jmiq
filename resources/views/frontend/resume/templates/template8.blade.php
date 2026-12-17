@extends('frontend.layouts.template-master')
    <title>{{$user_detail->first_name}} {{$user_detail->last_name}} Resume</title>
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template8.style.css') }}?v={{ setting('current_version') }}">
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template8.all.min.css') }}">
@section('content')
  <div class="page">
    <h1></h1>
  <div class="resume-container">
    <div class="resume-header">
    <div class="profile-pic">
      @php 
          $image = $user_allmaindetail->images ?? 'chris-mortin.png';
      @endphp
      <img src="{{ getFileLink('80x80', $image) }}" alt="Profile">

    </div>
    <div class="name-title">
      <h1 class="name">{{$user_detail->first_name}} </h1>
      <p class="title">{{$user_detail->last_name}}</p>
      <h2 class="profession">{{$jobseeker->current_job_title ?? ''}}</h2>
    </div>
  </div>

  <!-- Body -->
  <div class="resume-body">
    <!-- Left Column -->
    <div class="left-col">
      <div class="contact-card">
    <div class="contact-header">
      <i class="fas fa-map-marker-alt"></i>
      <h3>CONTACT</h3>
    </div>
    <div class="contact-info">
      
      <div>
        <span>{{$user_detail->email}}</span>
        <span>+{{$user_detail->country->phonecode}} {{$user_detail->phone}}</span>
        @php  
        $address =  $user_detail->address; 
        $address2 = $user_detail->address2; 
        $postal_code = $user_detail->postal_code; 
        $state = $user_detail->state->name; 
        $country = $user_detail->country->name; 

        $fulladdress =  $address.' '.$address2 .'<br>' .$postal_code. ' '.$state.' '.$country ;
        $address_first =  $address.' '.$address2 ;
        $address_second =  $state.' '.$country ;
        @endphp
        <span>{{ $address }}</span>
        <span>{{ $address_second }}</span>
      </div>
    </div>
  </div>
    <div class="work-experience _wexperience" id="work_experience">
        <div class="experience-header">
          <i class="fas fa-briefcase"></i>
          <h3>WORK EXPERIENCE</h3>
        </div>
    
        @if(!empty($previous_experience) && count((array) $previous_experience) > 0)
            @foreach($previous_experience as $exp)
                @php
                    $startYear  = !empty($exp->start_date ?? '') ? date('Y', strtotime($exp->start_date)) : '';
                    $endYear    = !empty($exp->end_date ?? '') ? date('Y', strtotime($exp->end_date)) : 'Present';
                @endphp                            

                <div class="job">
                    <div class="job-title">{{ $exp->designation ?? '' }}</div>
                    <div class="company">{{ $exp->company_name ?? '' }} <br>( {{ $startYear }} - {{ $endYear }} )</div>
                    <div class="description d-des">
                        {{ $exp->job_profile ?? '' }}
                    </div>
                </div>

            @endforeach
        @endif   
    </div>


       <div class="social-card">
          <div class="social-header">
            <i class="fas fa-globe"></i>
            <h3>SOCIAL MEDIA'S</h3>
          </div>

          <div class="social-links" id="social_links">
            <div class="social-item">
              <i class="fab fa-facebook"></i> {{($social_links->facebook) ?? ''}}
            </div>
            <div class="social-item">
              <i class="fab fa-youtube"></i> {{($you_tube) ?? ''}}
            </div>
            <div class="social-item">
              <i class="fab fa-instagram"></i> {{($social_links->instagram) ?? ''}}
            </div>
            <div class="social-item">
              <i class="fab fa-twitter"></i> {{($social_links->twitter) ?? ''}}
            </div>
          </div>

        </div>
    </div>

    <!-- Right Column -->
    <div class="right-col">
        <div class="section1 _edu_sec" id="education_detail">
            <div class="edu-header">
                <i class="fas fa-graduation-cap"></i>
                <h3>MY EDUCATION</h3>
            </div>
            @php
                if (is_string($new_education)) {
                    $new_education = json_decode($new_education, true); 
                }
            @endphp

            @if(!empty($new_education) && is_iterable($new_education))
                @foreach($new_education as $edu)
                    @php
                        $fromYear = $edu['from_year'] ?? '';
                        $toYear   = $edu['to_year'] ?? '';

                        $startMonth = !empty($fromYear) ? date('M', strtotime($fromYear)) : '';
                        $startYear  = !empty($fromYear) ? date('Y', strtotime($fromYear)) : '';
                        $endMonth   = !empty($toYear) ? date('M', strtotime($toYear)) : '';
                        $endYear    = !empty($toYear) ? date('Y', strtotime($toYear)) : '';
                    @endphp 
                    <div class="education-row">
                        <div class="edu-title _eduu">{{ $edu['course_name'] ?? '' }}</div>
                        <div class="edu-details">
                        <span class="edu-institution">{{ $edu['school_name'] ?? '' }}, {{ $startYear }} - {{ $endYear }}</span>
                            <p class="edu_para">{{ $edu['education_details'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            @endif                             
        </div>

      <div class="skills-card _scard" id="key_skills">
        <div class="skills-header">
            <i class="fas fa-sliders-h"></i>
            <h3>SKILLS</h3>
        </div>
        @if(!empty($skills_with_rating) && is_iterable($skills_with_rating))
        @foreach($skills_with_rating as $skill)
            @php             
              $percentage = 0;
              $pClass = '';

              if (!empty($skill['rating'])) {
                  $percentage = ($skill['rating'] / 5) * 100;
                  $pClass = 'p' . round($percentage);
              }      
            @endphp 
                   
            <div class="skill">
                <div class="skill-name">{{($skill['skill']) ?? ''}}</div>
                    <div class="progress-bar">
                        <div class="progress" style="width: {{ round($percentage) }}%;"></div>
                    </div>
                <div class="percentage">{{ round($percentage) }}%</div>
            </div>
        @endforeach
        @endif

    </div>
    </div>
  </div>

  <!-- Footer -->
  
  </div>
  </div>
     <div class="page page-break">
    <h1></h1>
    <div class="resume-container">
    <div class="letter-container">
    <!-- Header -->
    <div class="letter-header" id="cover_letter">
      <div>
        <div class="letter-info">
          <h1>{{$user_detail->first_name}} </h1>
          <h2>{{$user_detail->last_name}}</h2>
          <p>{{$jobseeker->current_job_title ?? ''}}</p>
        </div>
      </div>
      <div class="letter-date">{{ \Carbon\Carbon::now()->translatedFormat('M d, Y') }}</div>
    </div>

    <!-- Body -->
    <div class="letter-body">
      <p>{{ $letter_to['name'] ?? '' }}, </p>
      <p>{{ $letter_to['content'] ?? '' }}</p>
    </div>

    <!-- Footer -->
    <div class="letter-footer">
      <p>Regards,</p>
      <div class="signature"><img src="/{{'public/'.$signature_link}}" alt="Profile" class="_sign_image"></div>
      <div class="sender">{{$user_detail->first_name}} {{$user_detail->last_name}}</div>
    </div>
  </div>  
  </div>
     </div>
     
@endsection