@extends('frontend.layouts.template-master')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>LÉONARD ALLARD - French Chef Resume</title>
<link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/cooking-style.css') }}">


</head>
<body>
  <div class="container">
    <div class="left">
      <h1>{{$user_detail->first_name}} {{$user_detail->last_name}}</h1>
      <div class="subtitle">{{($user_detail->jobseeker->current_job_title) ?? ''}}</div>
      <div class="address-contact">
        <div>
        @php  
            $address =  $user_detail->address; 
            $address2 = $user_detail->address2; 
            $postal_code = $user_detail->postal_code; 
            $state = $user_detail->state->name; 
            $country = $user_detail->country->name; 

            $fulladdress =  $address.' '.$address2.' '.$postal_code. ' '.$state.' '.$country ;
        @endphp
          <span>Address</span><br>
          {{ $fulladdress }}
        </div>
        <div style="margin-top:11px;">
          <span>Contact</span><br>
          {{$user_detail->email}}<br>
          +{{$user_detail->country->phonecode}} {{$user_detail->phone}}
        </div>
      </div>
      <div class="section">
        <div class="section-title">About Me</div>
        <div class="about-box">
          <img alt="Profile" class="profile-pic" src="{{ getFileLink('80x80', auth()->user()->images) }}" />
          {{($user_detail->profile_meta->introduction) ?? '',}}
        </div>
      </div>
      <div class="section">
        <div class="section-title">Educational Background</div>
        <ul class="edu-list">
        @foreach($education_detail as $educatrion)
          <li>{{$educatrion['passing_year']}} <br><strong>{{$educatrion['school']}}</strong> <br>{{$educatrion['course_name']}} — {{$educatrion['course_duration']}}</li>
        @endforeach
        </ul>
      </div>
      <div class="section">
        <div class="section-title">Achievements</div>
        <ul class="achieve-list">
        @foreach($achievements as $ach)
        
          <li>{{$ach['year']}} {{ucwords(str_replace('-', ' ', $ach['medal']));}} — {{$ach['competition']}} · {{$ach['location']}}</li>
        @endforeach
        </ul>
      </div>
    <div class="exp-section">
        <div class="exp-title">EXPERIENCE</div>

        <div class="timeline-row">
            <div class="timeline-line"></div>

            @foreach($previous_experience as $exp)
                @php
                    $startY = $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('Y') : '';
                    $endY   = $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('Y') : 'Present';
                    $years  = ($startY || $endY) ? "{$startY} - {$endY}" : '';
                @endphp

                <div class="timeline-entry">
                    <div class="timeline-dot"></div>
                    <div class="timeline-period">{{ $years }}</div>
                    <div class="timeline-title">{{ $exp->designation ?? '' }}</div>
                    <div class="timeline-place">{{ $exp->location ?? '' }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

    <div class="right">

        <div class="section">
            <div class="section-title">Personal Skills</div>
            @foreach($skills_with_rating as $skill)
                @php 
                    $ratingValue = (int) ($skill['rating'] ?? 0);
                    $percentage = ($ratingValue / 5) * 100;
                @endphp

                <div class="bar-label">
                    {{ $skill['skill'] ?? '' }} 
                    <span style="float:right;">{{ round($percentage) }}%</span>
                </div>
                <div class="bar-container">
                    <div class="bar" style="width: {{ $percentage }}%"></div>
                </div>
            @endforeach                
        </div>

      <div class="section">
        <div class="section-title">Soft Skills</div>
        
        @foreach($softSkills as $skill)
            @php 
                $ratingValue = (int) ($skill['rating'] ?? 0);
                $percentage = ($ratingValue / 5) * 100;
            @endphp

            <div class="bar-label">
                {{ $skill['skill'] ?? '' }} 
                <span style="float:right;">{{ round($percentage) }}%</span>
            </div>
            <div class="bar-container">
                <div class="bar" style="width: {{ $percentage }}%"></div>
            </div>
        @endforeach 
        
      </div>      
      <div class="section">
        <div class="section-title">Hobbies & Interest</div>
        <div class="hobbies">
          <ul>
          @foreach($hobbies as $hobb)
            <li><span>{{$hobb}}</span></li>
          @endforeach          
          </ul>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

@endsection
