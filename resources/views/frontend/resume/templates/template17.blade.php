@extends('frontend.layouts.template-master')
  <title>Resume — {{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}} (sample)</title>
   <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template17-1.style.css') }}?v={{ setting('current_version') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template17.all.min.css') }}?v={{ setting('current_version') }}">

  @section('content')
  <div class="resume17">
  <div class="page">
    <h1></h1>
  <div class="resume-wrapper">
    
    <!-- Header -->
    <div class="resume-header">
      <div class="photo">
        <img src="{{ $profile_image}}" alt="Profile" width="350" height="400">
      </div>
      <div class="info">
        <h2>{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</h2>
        <p>{{$jobseeker->current_job_title ?? ''}}</p>
      </div>
    </div>

    <!-- Contact -->
    <div class="contact-bar">
        <div class="col-5 mt-5">
            <div class="heading">RESUME</div>
        </div>
        <div class="col-7 _contact">
        <div class="head _head1">
      <div class="site"><i class="fa fa-phone"></i> +{{$user_detail->country->phonecode ?? ''}} {{$user_detail->phone ?? ''}}</div>
      <div class="site"  id="social_links"><i class="fa fa-globe"></i>  {{($social_links->websitelink) ?? ''}}</div>
      </div>
      <div class="head1">
      <div class="site"><i class="fa fa-envelope"></i> {{$user_detail->email ?? ''}}</div>
      <div class="site"><i class="fa fa-map-marker-alt"></i> {{$user_detail->address ?? ''}} ,{{$user_detail->city->name ?? ''}}</div>
      </div>
      </div>
    </div>

    <!-- Body -->
    <div class="resume-body">
      <div class="row">
        <!-- Left Column -->
        <div class="col-md-6">
          <h6 class="section-title">Profile</h6>
          <p class="_profile"  id="introduction"> {{$profile_meta->introduction ?? '',}}</p>

          <h6 class="section-title mt-5"  id="honors_awards">Award</h6>
           @foreach($honors_awards ?? [] as $awards)
          <p class="_award1"><b>{{$awards['title'] ?? ''}} | {{$awards['year'] ?? ''}}</b></p>
          <p class="_award">{{$awards['description'] ?? ''}}</p>
             @endforeach  

          <h6 class="section-title mt-5">Skill</h6>
          <ul class="skills">
             @foreach(explode(',', $jobseeker->key_skills ?? '') as $skill)
             @if(trim($skill) != '')
            <li>{{ trim($skill) }}</li>
           @endif
            @endforeach
          </ul>

          @php
                $have_skill = [];

                if ($profile_meta && isset($profile_meta->additional_fields)) {

                    $decoded = json_decode($profile_meta->additional_fields, true) ?? [];

                    $have_skill = $decoded['expertise_skill'] ?? [];
                }
            @endphp

          <h6 class="section-title mt-5" id="key_skills">Expertise</h6>
          <ul class="expertise">
            @foreach($have_skill as $skill)
        @if(trim($skill) !== '')
            <li>{{ trim($skill) }}</li>
        @endif
    @endforeach
          </ul>
        </div>

        <!-- Right Column -->
        <div class="col-md-6">
          <h6 class="section-title">Education</h6>
          @foreach($new_education ?? [] as $education)
            <div class="edu-exp-item">
              <div class="edu-exp-date"> {{ !empty($education['from_year']) ? date('Y', strtotime($education['from_year'])) : '' }} -
  {{ date('Y', strtotime($education['to_year'])) }}</div>
              <div class="edu-exp-content">
                <b>  {{$education['course_name']}}</b><br>
                <small>{{$education['school_name']}}</small>
              </div>
            </div>
              @endforeach
           

          <h6 class="section-title mt-5">Experience</h6>
        
           @if(!empty($current_experience))
          
            <div class="edu-exp-item">
              <div class="edu-exp-date"> {{ !empty($current_experience['joining_date']) ? date('Y', strtotime($current_experience['joining_date'])) : '' }} -{{ 'Present' }}</div>
              <div class="edu-exp-content">
                <b>{{ $current_experience['company_name'] ?? '' }}</b><br>
                <small>  {{ $current_experience['designation'] ?? '' }}</small>
                <p>{{$current_experience['job_profile']}}</p>
              </div>
            </div>
             @endif
          

           @foreach($previous_experience ?? [] as $exp)
            <div class="edu-exp-item">
              <div class="edu-exp-date"> {{ !empty($exp->start_date) ? date('Y', strtotime($exp->start_date)) : '' }} -
  {{ !empty($exp->end_date) ? date('Y', strtotime($exp->end_date)) : 'Present' }}</div>
              <div class="edu-exp-content">
                <b>{{ $exp->company_name ?? '' }}</b><br>
                <small>{{ $exp->designation ?? '' }}</small>
                <p>{{ $exp->job_profile ?? '' }}</p>
              </div>
            </div>
             @endforeach
        
          <!-- Language Section -->
          <h6 class="section-title mt-5">Language</h6>
          <div class="language" id="language_known">
            <div class="row" style="flex-wrap: wrap !important; gap: 5px;">
                @foreach($language_known ?? [] as $language)
             @php
           $percent = isset($language->scale) ? ($language->scale * 10) : 0;
             @endphp
              <div class="col-md-6" style="flex: 0 0 45%; max-width: 50%; box-sizing: border-box;">
                <div class="language-item">
                  <b>{{ $language->language ?? 'Unknown' }}</b>: {{ $percent }}%
                </div>
              </div>
                @endforeach
            </div>
          </div>

          <!-- Reference Section -->
          <h6 class="section-title mt-5">Reference</h6>
          <div class="reference">
            <div class="row">
                 @foreach($references ?? [] as $ref)
              <div class="col-md-6">
                  <p><b>Reference Name</b></p>
                <p><b>{{ $ref['person_name'] ?? '' }}</b></p>
                  <p>{{ $ref['person_company'] ?? '' }}</p>
                  <p>P: +{{ $ref['person_mobile'] ?? '' }}</p>
                  <p>M: {{ $ref['person_email'] ?? '' }}</p>
              </div>
               @endforeach
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

  <div class="page page-break">
    <h1></h1>
    <div class="resume-wrapper">
  <div class="resume-header">
      <div class="photo">
        <img src="{{ $profile_image}}" alt="Profile" width="350" height="400">
      </div>
      <div class="info">
        <h2>{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</h2>
        <p>{{$jobseeker->current_job_title ?? ''}}</p>
      </div>
    </div>

    <!-- Contact -->
    <div class="contact-bar">
        <div class="col-5 mt-5">
            <div class="heading">RESUME</div>
        </div>
       <div class="col-7 _contact">
        <div class="head">
      <div class="site"><i class="fa fa-phone"></i> +{{$user_detail->country->phonecode ?? ''}} {{$user_detail->phone ?? ''}}</div>
      <div class="site"><i class="fa fa-globe"></i>  {{($social_links->websitelink) ?? ''}}</div>
      </div>
      <div class="head1">
      <div class="site"><i class="fa fa-envelope"></i> {{$user_detail->email ?? ''}}</div>
      <div class="site"><i class="fa fa-map-marker-alt"></i> {{$user_detail->address ?? ''}} ,{{$user_detail->city->name ?? ''}}</div>
      </div>
      </div>
    </div>
  <!-- Body -->
  <div class="resume-body">
      @foreach($projects ?? [] as $proj)
    <div class="project-wrapper" id="project">
        <div class="project-info">
          <h6 class="section-title">{{$proj['project_title'] ?? ""}}</h6>
          <p>{{$proj['details'] ?? ""}}</p>
        </div>
       
        <div class="project-img">
           @if(isset($proj['image']))
          <img src="{{ asset('storage/projects/' . ($proj['image'] ?? '')) }}" alt="Project Image">
          @else
          <img src="{{public_asset('public/images/resume/pro2.png')}}" alt="Project Image">
          @endif
        </div>
      </div>
   @endforeach
  </div>

</div>
</div>

  <div class="page page-break">
    <h1></h1>
    <div class="resume-wrapper">
  <div class="resume-header">
      <div class="photo">
        <img src="{{ $profile_image}}" alt="Profile" width="350" height="400">
      </div>
      <div class="info">
        <h2>{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</h2>
        <p>{{$jobseeker->current_job_title ?? ''}}</p>
      </div>
    </div>

    <!-- Contact -->
    <div class="contact-bar">
        <div class="col-5 mt-5">
            <div class="heading">RESUME</div>
        </div>
       <div class="col-7 _contact">
        <div class="head">
      <div class="site"><i class="fa fa-phone"></i> +{{$user_detail->country->phonecode ?? ''}} {{$user_detail->phone ?? ''}}</div>
      <div class="site"><i class="fa fa-globe"></i>  {{($social_links->websitelink) ?? ''}}</div>
      </div>
      <div class="head1">
      <div class="site"><i class="fa fa-envelope"></i> {{$user_detail->email ?? ''}}</div>
      <div class="site"><i class="fa fa-map-marker-alt"></i> {{$user_detail->address ?? ''}} ,{{$user_detail->city->name ?? ''}}</div>
      </div>
      </div>
    </div>
  <!-- Body -->
  <div class="resume-body">
     
   <div class="cover-letter-wrapper">
  <div class="cover-letter-content">
    <!-- Left Column -->
    <div class="cover-left">
      <p><strong>TO</strong><br>
        {{($cover_letter_to['designation']) ?? ''}}<br>
        {{ $cover_letter_to['company'] ?? '' }}<br>
        {{ $cover_letter_to['address'] ?? ''}}<br>
        {{ isset($cover_letter_to['date']) ? date('d F Y', strtotime($cover_letter_to['date'])) : '' }}</p>

      <p><strong>FROM</strong><br>
        {{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}<br>
        {{$jobseeker->current_job_title ?? ''}}</p>
    </div>

    <!-- Right Column -->
    <div class="cover-right">
      <h6 class="section-title">COVER LETTER</h6>
      <p>{{ $cover_letter_body['content'] ?? ''}} </p>
     

      <p class="signature">Sincerely</p>
      <h4 class="cover-name">{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</h4>
      <p class="cover-role">{{$user_detail->first_name ?? ''}} {{$user_detail->last_name ?? ''}}</p>
    </div>
  </div>
</div>
  </div>

</div>
  </div>
  </div>

@endsection
