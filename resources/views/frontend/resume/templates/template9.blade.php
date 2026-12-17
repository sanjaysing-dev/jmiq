@extends('frontend.layouts.template-master')
  <title>{{$user_detail->first_name}} {{$user_detail->last_name}} Resume</title>
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template9.style.css') }}?v={{ setting('current_version') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template9.all.min.css') }}">
@section('content')
  <div class="resume-container">
    <!-- Top Row -->
    <div class="top-row">
      <!-- Left Column -->
      <div class="left-column">
        <div class="name-block">
        <h1><span>{{strtoupper($user_detail->first_name)}} </span><br>{{strtoupper($user_detail->last_name)}} </h1>
        </div>
        <p class="designation">
          @if(isset($jobseeker->current_job_title))
          {{strtoupper($jobseeker->current_job_title) ?? ''}}</p>
          @endif

        <!-- About -->
        <div class="section _about" id="introduction">
          <h2><i class="fas fa-user-circle"></i> ABOUT US</h2>
          <p style="text-align: justify;">{{$profile_meta->introduction ?? ''}}</p>
        </div>

        <!-- Experience -->
        <div class="section _experience" id="work_experience">
          <h2><i class="fas fa-briefcase"></i> MY EXPERIENCES</h2>
            @foreach($previous_experience as $exp)
            @php
            $startYear = !empty($exp->start_date) ? date('Y', strtotime($exp->start_date)) : '';
            $endYear   = !empty($exp->end_date) ? date('Y', strtotime($exp->end_date)) : 'Present';
            @endphp
            <div class="experience">
                <h3>{{ $exp->company_name ?? '' }} <span>{{ $startYear }} - {{ $endYear }}</span></h3>
                <p>{{ $exp->designation ?? '' }}</p>
                <p style="text-align: justify; word-break: break-word;">{{ $exp->job_profile ?? '' }}.</p>
            </div>
            @endforeach
        </div>

        <!-- Footer Contact -->
        
      </div>

      <!-- Right Column -->
      <div class="right-column">
        <div class="profile-box _profile">
            @php 
                $image =  $user_allmaindetail->images ?? 'chris-mortin.png';
            @endphp
                <img src="{{ getFileLink('80x80', $image) }}" alt="Profile">
        </div>

        <!-- Skills -->
        <div class="section skills _skills1" id="key_skills">
          <h2><i class="fas fa-star"></i> MY SKILLS</h2>
            @if(!empty($skills_with_rating) && is_iterable($skills_with_rating))
                @foreach(array_slice($skills_with_rating, 0, 4) as $skill)
                    @php             
                    $percentage = 0;
                    if (!empty($skill['rating'])) {
                        $percentage = ($skill['rating'] / 5) * 100;
                    }      
                    @endphp 
                    <p>{{($skill['skill']) ?? ''}}</p>
                    <div class="line-skill">
                        <div style="width:{{ round($percentage) }}%"></div>
                    </div>
                @endforeach
            @endif

          <!-- Circle Skills -->
          <div class="circle-skills"> 
            @if(!empty($graphic_design) && is_iterable($graphic_design))
                @foreach(array_slice($graphic_design, 0, 6) as $skill)
                    @php             
                    $percentage = 0;
                    if (!empty($skill['rating'])) {
                        $percentage = ($skill['rating'] / 5) * 100;
                    }      
                    @endphp 
                    <div class="circle-item">
                        <div class="circle" style="--percent: {{ round($percentage) }};">
                            <span>{{ round($percentage) }}%</span>
                        </div>
                        <p>{{($skill['skill']) ?? ''}}</p>
                    </div>
                @endforeach
            @endif
          </div>

        </div>

    </div>
</div>

    <!-- Full Width Education Section -->
    <div class="education" id="education_detail">
        <h2><i class="fas fa-graduation-cap"></i> MY EDUCATION</h2>
        <div class="education-list">
            @php
                if (is_string($new_education)) {
                    $new_education = json_decode($new_education, true); 
                }
            @endphp
            @if(!empty($new_education) && is_iterable($new_education))
                @foreach(array_slice($new_education, 0, 2) as $edu)
                    @php
                        $fromYear = $edu['from_year'] ?? '';
                        $toYear   = $edu['to_year'] ?? '';
                        $eduStartYear = !empty($fromYear) ? date('Y', strtotime($fromYear)) : '';
                        $eduEndYear   = !empty($toYear) ? date('Y', strtotime($toYear)) : 'Present';
                    @endphp 
                    <div class="edu">
                        <h3>{{ $edu['school_name'] ?? '' }} <span>{{ $eduStartYear }} - {{ $eduEndYear }}</span></h3>
                        <p>{{ $edu['education_details'] ?? '' }}</p>
                    </div>
                @endforeach
            @endif 
        </div>
    </div>

    <!-- Contact Bar -->
    <div class="contact-bar">
      <div class="contact-item">
        <i class="fas fa-envelope"></i> {{$user_detail->email}}
      </div>
      <div class="contact-item" id="social_links">
        <i class="fas fa-globe"></i> {{($social_links->websitelink) ?? ''}}
      </div>
      <div class="contact-item _phone">
        <i class="fas fa-phone"></i> +{{$user_detail->country->phonecode ?? ''}} {{$user_detail->phone ?? ''}}
      </div>
    </div>
  </div>
@endsection
