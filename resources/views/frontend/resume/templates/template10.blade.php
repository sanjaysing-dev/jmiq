@extends('frontend.layouts.template-master')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}} Resume</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/webtemplate/style.css') }}?v={{ setting('current_version') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/webtemplate/css/all.min.css') }}">
</head>
<body>
  <div class="page">
    <h1></h1>
  <div class="wrapper">
    <!-- Left Column -->
    <div class="left-column">
      <div class="left-top">
        <div class="name">{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</div>
        <div class="designation">{{$jobseeker->current_job_title ?? ''}}</div>
        <div class="profile-summary" id="introduction">
        <h3 class="_profile">Profile Summary</h3>
           {{$profile_meta->introduction ?? '',}}
        </div>
      </div>
      <div class="profile-image-border">
        <div class="profile-image"><img src="{{$profile_image}}" alt="Profile"></div>
      </div>
      <div class="contact-section" id="social_links">
 <div class="contact-item"><i class="fa-solid fa-phone"></i> +{{$user_detail->country->phonecode ?? ''}}{{$user_detail->phone ?? ''}}</div>
  <div class="contact-item"><i class="fa-solid fa-envelope"></i> {{$user_detail->email ?? ''}}</div>
  <div class="contact-item"><i class="fa-solid fa-location-dot"></i>{{$user_detail->address ?? ''}}</div>
  <div class="contact-item"><i class="fa-solid fa-palette"></i> {{$social_link['websitelink'] ?? ''}}/</div>
  <div class="contact-item"><i class="fa-brands fa-instagram"></i> {{$social_link['instagram'] ?? ''}}</div>
  <div class="contact-item"><i class="fa-brands fa-linkedin"></i> {{$social_link['linkedin'] ?? ''}}/</div>
</div>

    </div>

    <!-- Right Column -->
    <div class="right-column">
    <div class="header">
      <div class="to">
        <p><strong>To :</strong><br/>
        {{$additionalData['compant_todata'][0]['name'] ?? ''}}<br/>
        {{$additionalData['compant_todata'][0]['designation'] ?? ''}}</p>
        <p><strong><span class="to1">  {{$additionalData['compant_todata'][0]['address_1'] ?? ''}}<br/>
         {{$additionalData['compant_todata'][0]['postal_code'] ?? ''}}<br/>
        {{$additionalData['compant_todata'][0]['country'] ?? ''}}</span></p>
      </div>
      <div class="from">
        <p><strong>From :</strong><br/>
        {{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}<br/></p></br>
        <p><span class="from1">{{$user_detail->address ?? ''}}<br/>
        {{$user_detail->state->name ?? ''}} {{$user_detail->postal_code ?? ''}}<br/>
       {{$user_detail->country->name ?? ''}}</span></p></br></br>
        <div class="date">
        <p><strong>Date, {{ \Carbon\Carbon::parse($additionalData['compant_todata'][0]['date'] ?? '')->format('d F Y') }}</strong></p>
      </div>
      </div>
      
    </div>
   @if(!empty($additionalData['compant_todata']))
   @foreach($additionalData['compant_todata'] as $comp)
    <div class="letter-body">
      <p>{{ $comp['startmessage'] ?? '' }}<br/>
        <strong>{{ $comp['name'] ?? '' }}</strong><br/>
        {{ $comp['secondmessage'] ?? '' }}
      </p>
      </br>
      {!! formatDescription($comp['description'] ?? '') !!}
    </div>
    @endforeach
@endif

    <div class="signature">
      @if(!empty($profile_meta?->signature))
     <img src="{{ public_asset('public/'.$profile_meta->signature) }}" alt="Corner Icon" class="corner-img">
      @endif
      <p>{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</p>
    </div>
  </div>
  </div>
  </div>
  <div class="page page-break">
    <h1></h1>
    <div class="wrapper">
    <!-- Left Column -->
    <div class="left-column">
      <div class="left-top">
        <div class="name">{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</div>
        <div class="designation">{{($jobseeker->current_job_title) ?? ''}}</div>
        <div class="profile-summary">
          <h3 class="_profile">Profile Summary</h3>
         {{$profile_meta->introduction ?? '',}}
        </div>
      </div>
      <div class="profile-image-border">
        <div class="profile-image"><img src="{{$profile_image}}" alt="Profile"></div>
      </div>
      <div class="contact-section">
  <div class="contact-item"><i class="fa-solid fa-phone"></i> +{{$user_detail->country->phonecode ?? ''}}{{$user_detail->phone ?? ''}}</div>
  <div class="contact-item"><i class="fa-solid fa-envelope"></i> {{$user_detail->email ?? ''}}</div>
  <div class="contact-item"><i class="fa-solid fa-location-dot"></i>{{$user_detail->address ?? ''}}</div>
  <div class="contact-item"><i class="fa-solid fa-palette"></i> {{$social_link['websitelink'] ?? ''}}/</div>
  <div class="contact-item"><i class="fa-brands fa-instagram"></i> {{$social_link['instagram'] ?? ''}}</div>
  <div class="contact-item"><i class="fa-brands fa-linkedin"></i> {{$social_link['linkedin'] ?? ''}}/</div>
</div>

    </div>

    <!-- Right Column -->
    <div class="right-column imgbg">
      <div class="header-paint"></div>

   <div class="section work-experience" id="work_experience">
        <span class="section-title">Work Experience</i></span><i class="fa-solid fa-briefcase"></i>
        <div>

         @if(!empty($current_experience))
         
         {{ $current_experience['designation'] ?? '' }}<br>
           {{ $current_experience['company_name'] ?? '' }}<br>
           {{ experience_range($current_experience['joining_date'] ?? null) }}
          @if(!empty($current_experience['job_profile']))
            <ul class="custom-list">
                @foreach(explode("\n", $current_experience['job_profile']) as $point)
                    @if(trim($point) !== '')
                        @php
                            // Break long text into chunks (e.g. 80 characters)
                            $chunks = explode("\n", wordwrap(trim($point), 100, "\n", false));
                        @endphp

                        @foreach($chunks as $chunk)
                            <li><span class="bullet"></span>{{ $chunk }}</li>
                        @endforeach
                    @endif
                @endforeach
            </ul>
        @endif
         @endif
        


          @if(!empty($previous_experience))
          @foreach($previous_experience as $exp)
          
          {{ $exp->designation ?? '' }}<br>
          {{ $exp->company_name ?? '' }}<br>
          @if(isset($exp->start_date) && $exp->end_date) 
          {{ experience_years($exp->start_date, $exp->end_date) }} 
          @endif
           @if(!empty($exp->job_profile))
          <ul class="custom-list">
             @foreach(explode("\n", $exp->job_profile) as $point)
        @if(trim($point) !== '')
            @foreach(split_long_text(trim($point), 100) as $chunk)
          <li>
            <span class="bullet"></span>{{ $chunk  }}</li>
                  @endforeach
        @endif
    @endforeach
          </ul>
           @endif
          @endforeach
          @endif
        </div>
      </div>



      <div class="section education" id="education_detail">
        <span class="section-title">Education</span><i class="fa-solid fa-graduation-cap"></i>
        <div class="education-details">
          <ul class="custom-list">
             @if(!empty($education_detail))
             @foreach($education_detail as $educatrion)
            <li><span class="bullet"></span>
          {{$educatrion['course_name']}} <br>
          {{$educatrion['school']}} <br>
          {{$educatrion['passing_year']}}</li> 
           @endforeach
            @endif
        </div>
      </div>

      <div class="section skills" id="key_skills">
        <span class="section-title">Skills</span><i class="fa-solid fa-gear"></i>
        <ul class="custom-list">
           @if(!empty($skills_with_rating))
           @foreach($skills_with_rating as $skill)
          <li><span class="bullet"></span> {{ $skill['skill'] ?? '' }} </li>
           @endforeach 
           @endif
        </ul>
      </div>

      @if(!empty($additionalData['compant_todata'][0]['platforms']))
    @php
        // Convert to array, trim spaces
        $platforms = array_map('trim', explode(',',$additionalData['compant_todata'][0]['platforms']));
    @endphp

    <div class="section platform">
        <span class="section-title">Platform</span>
        <i class="fa-solid fa-laptop-code"></i>
        <div class="platform-tags">
            <ul class="custom-list">
                @foreach(array_chunk($platforms, 3) as $chunk)
                    <li>
                        <span class="bullet"></span>
                        {{ implode(', ', $chunk) }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif


    
<div class="section language">
  <span class="section-title">Language</span><i class="fa-solid fa-globe"></i>
  <div class="language-list">
     @if(!empty($language_known))
    @foreach($language_known as $language)
      @php
          // scale 0–10 → 0–100%
          $percent = isset($language->scale) 
              ? round(($language->scale / 10) * 100) 
              : 0;
      @endphp

      <div class="lang-block">
        <div class="lang-chart" style="--percent: {{ $percent }}%"></div>
        <div class="lang-title">{{ $language->language ?? '' }}</div>
      </div>
    @endforeach
    @endif
  </div>
</div>



      <!-- Bottom-right human icon -->
      <div class="bottom-icon">
        <div class="big-person"></div>
        <div class="small-person"></div>
      </div>
    </div>
  </div>
  </div>
</body>
</html>
@endsection
@if($previewCompanyModal)
    @include('frontend.resume.templates.resume-share-modal')
    @push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = new bootstrap.Modal(document.getElementById('companyFormModal'));
            modal.show();
        });
    </script>
    @endpush
@endif