@extends('frontend.layouts.template-master')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Aggie Agatha Resume</title>
  <meta name="viewport" content="width=820">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/webtemplate2/asset/style2.css') }}?v={{ setting('current_version') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/webtemplate2/asset/fonts.css') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/webtemplate2/asset/all.min.css')}}">
</head>
<body>
  <div class="resume">

    <div class="profile-row">
      <div>
        <h1>  {{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</h1>
        <p class="role">{{$jobseeker->current_job_title ?? ''}}</p>
      </div>
      <div class="profile-photo" style="background-image: url('{{ $profile_image }}');"></div>
    </div>

    <div class="main-content">
      <div class="left-side">
        <div class="section">
  <h2>Social Media</h2>
  <div class="social-icons" id="social_links">
    <div><span class="icon-circle"><i class="fab fa-twitter"></i></span>  {{$social_link['instagram'] ?? ''}}</div>
    <div><span class="icon-circle"><i class="fab fa-instagram"></i></span> {{$social_links->twitter ?? ''}}</div>
  </div>
</div>

        <div class="section _skill" id="key_skills">
  <h2>Skills</h2>
  <div class="skills-list">
    @if(!empty($skills_with_rating))
      @foreach($skills_with_rating as $item)
        <div class="skill-item" role="group" aria-label="{{ $item['skill'] }} rating {{ $item['rating'] }} of 5">
          <div class="skill-name">{{ $item['skill'] }}</div>

          <div class="skill-meter" aria-hidden="true">
            @for($i = 1; $i <= 5; $i++)
              <span class="meter-dot {{ $i <= $item['rating'] ? 'meter-dot--active' : 'meter-dot--inactive' }}"></span>
            @endfor
          </div>
        </div>
      @endforeach
    @endif
  </div>
</div>


      <div class="section">
  <h2>My Portfolio</h2>

  <div class="portfolio-list-v2">
    @if(!empty($portfolio))
      @foreach ($portfolio as $activity)
        <div class="portfolio-item-v2">
          <!-- <span class="portfolio-icon-v2" aria-hidden="true"> -->
            <i class="fab fa-dribbble"></i>
          <!-- </span> -->
          <a class="portfolio-link-v2"
             href="{{ $activity->portfolio ?? '#' }}"
             target="_blank"
             rel="noopener noreferrer">
            {{ $activity->portfolio ?? '' }}
          </a>
        </div>
      @endforeach
    @else
      <p class="portfolio-empty-v2">No portfolio links found.</p>
    @endif
  </div>
</div>

        <div class="section _contact">
          <h2>Contact</h2>
          <p class="ctext"><i>{{($user_detail->email) ?? ''}}</i></p>
            <p class="ctext"><i> {{($user_detail->address) ?? ''}}</i></p>
            <p class="ctext"><i> +{{($user_detail->country->phonecode) ?? ''}} {{($user_detail->phone)?? ''}}</i>
          </p>
        </div>
      </div>
      <div class="right-side">
        <div class="section" id="introduction">
          <div class="section-title">PROFILE</div>
          <p>{{$profile_meta->introduction ?? '',}}.</p>
        </div>
        <div class="section1">
          <div class="section-title1" id="education_detail">EDUCATION</div>
            @if(!empty($education_detail))
             @foreach($education_detail as $educatrion)  
          <div class="education-row">
            <div class="edu-title">{{$educatrion['course_name'] ?? ''}}</div>
            <div class="edu-details">
              <span class="edu-institution">{{$educatrion['school'] ?? ''}}, {{$educatrion['course_duration'] ?? ''}}</span>
              <p>{{$educatrion['details'] ?? ''}}</p>
            </div>
          </div>
            @endforeach 
            @endif  
        </div>
        <div class="section">
          <div class="section-title" id="work_experience">WORK EXPERIENCE</div>
          @if(!empty($current_experience))
          <div class="work-row">
            <span class="work-title"> {{ $current_experience['designation'] ?? '' }}</span>
            <span class="work-institution"> {{ $current_experience['company_name'] ?? '' }}, {{ experience_range($current_experience['joining_date'] ?? null) }}</span>
             @if(!empty($current_experience['job_profile']))
            <p>{{$current_experience['job_profile']}}</p>
             @endif
          </div>
           @endif
             @if(!empty($previous_experience))
            @foreach($previous_experience as $exp)
             @php
                   $startY = (isset($exp->start_date) && $exp->start_date) 
                          ? \Carbon\Carbon::parse($exp->start_date)->format('Y') 
                          : '';
              $endY   = (isset($exp->end_date) && $exp->end_date) 
                          ? \Carbon\Carbon::parse($exp->end_date)->format('Y') 
                          : 'Present';
              $years  = ($startY || $endY) ? "{$startY} - {$endY}" : '';
                @endphp
          <div class="work-row">
            <span class="work-title">{{ $exp->designation ?? '' }}</span>
            <span class="work-institution">{{ $exp->company_name ?? '' }}, {{ $years }}</span>
            <p>{{ $exp->job_profile ?? '' }}</p>
          </div>
            @endforeach
            @endif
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