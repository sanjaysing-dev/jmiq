@extends('frontend.layouts.template-master')
   <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template6.style.css') }}?v={{ setting('current_version') }}">
   <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template6.all.min.css') }}">
@section('content')
  <div class="resume-container">
    <!-- Left Column -->
    <div class="left-column dstatic">
      <h1>{{$user_detail->first_name}} 
        <span>{{$user_detail->last_name}} </span></h1>
      <div class="job-title">{{$jobseeker->current_job_title ?? ''}}</div>

      <div class="profile-photo">
        @php 
          $image = $user_allmaindetail->images ?? 'chris-mortin.png';
        @endphp
        <img src="{{ getFileLink('80x80', $image) }}" alt="Profile" class="profile-img">
      </div>

      <div class="contact-section">
        <h2 class="section-title">CONTACT</h2>

        <div class="contact-item">
          <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div class="contact-text">
            <strong>Address</strong>
            @php  
            $address =  $user_detail->address; 
            $address2 = $user_detail->address2; 
            $postal_code = $user_detail->postal_code; 
            $state = $user_detail->state->name; 
            $country = $user_detail->country->name; 

             $fulladdress =  $address2.' '.$address .'<br>' .$state. ' '.$postal_code.'<br>'.$country ;
             $address_first =  $address2.' '.$address ;
              $address_second =  $state. ' '.$postal_code.'<br>'.$country ;
            @endphp 
            <span>{!!  $address_first !!} <br> {!! $address_second !!}</span>
          </div>
        </div>

        <div class="contact-item _phone">
          <div class="contact-icon"><i class="fas fa-phone"></i></div>
          <div class="contact-text">
            <strong>Phone</strong>
            <span>+{{$user_detail->country->phonecode}} {{$user_detail->phone}}</span>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon"><i class="fas fa-envelope"></i></div>
          <div class="contact-text">
            <strong>Email</strong>
            <a href="mailto:Maggio.Mikayla@gmail.com">{{$user_detail->email}}</a>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon"><i class="fas fa-globe"></i></div>
          <div class="contact-text">
            <strong>Portfolio</strong>
            <a href="http://maggio-mikayla.com" target="_blank">{{($portfolio[0]->portfolio) ?? ''}}</a>
          </div>
        </div>

        <div class="contact-item" id="social_links">
          <div class="contact-icon"><i class="fab fa-linkedin-in"></i></div>
          <div class="contact-text">
            <strong>Linkedin</strong>
            <a href="https://linkedin.com/in/maggio-mikayla" target="_blank">{{($social_links->linkedin) ?? ''}}</a>
          </div>
        </div>
    </div>
  </div>

  <!-- Right Column -->
  <div class="right-column" id="introduction">
    <div class="about">
      <div class="section-title">About Me</div>
      <p>{{$profile_meta->introduction ?? '',}}</p>
    </div>

    <section class="experience" id="work_experience">
        <h2 class="section-title">EXPERIENCES</h2>
        <ul>                        
            @if(!empty($previous_experience) && count((array) $previous_experience) > 0)
                @foreach($previous_experience as $exp)
                    @php
                        $startMonth = !empty($exp->start_date ?? '') ? date('M', strtotime($exp->start_date)) : '';
                        $startYear  = !empty($exp->start_date ?? '') ? date('Y', strtotime($exp->start_date)) : '';
                        $endMonth   = !empty($exp->end_date ?? '') ? date('M', strtotime($exp->end_date)) : 'Present';
                        $endYear    = !empty($exp->end_date ?? '') ? date('Y', strtotime($exp->end_date)) : 'Present';
                    @endphp                            

                    <li class="icon-li">
                        <strong>{{ $exp->designation ?? '' }}</strong>
                        <p class="_com">{{ $exp->company_name ?? '' }}</p>
                        <p class="_comp">{{ $exp->job_profile ?? '' }}</p>
                        <span class="date1 _dte">
                            {{ $startMonth }} {{ $startYear }} - {{ $endMonth }} {{ $endYear }}
                        </span>                            
                    </li>
                @endforeach
            @endif            
        </ul>
    </section>
    <section class="education" id="education_detail">
        <h2 class="section-title">EDUCATION</h2>
        <ul>                        
            @php
                // Ensure $new_education is an array
                if (is_string($new_education)) {
                    $new_education = json_decode($new_education, true); // decode JSON string to array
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

                    <li class="icon-li">
                        <strong>{{ $edu['course_name'] ?? '' }}</strong>
                        <p class="_comp">{{ $edu['education_details'] ?? '' }}</p>
                        <span class="date1">
                            {{ $startMonth }} {{ $startYear }} - {{ $endMonth }} {{ $endYear }}
                        </span>                            
                    </li>
                @endforeach
            @endif
        </ul>
      </section>
      
      <div class="skills-container" id="key_skills">
          <h2 class="section-title">SKILLS</h2>
          <div class="skills-section d-flex flex-wrap">
              
              @if(!empty($graphic_design) && is_iterable($graphic_design))
                  @foreach($graphic_design as $index => $skill)
                      <div class="skills-group col-md-6 mb-3">
                          <div class="skill">
                              <div class="skill-name">{{ $skill['skill'] ?? '' }}</div>
                              <div class="stars">
                                  @for($i = 1; $i <= 5; $i++)
                                      @if($i <= ($skill['rating'] ?? 0))
                                          <span class="star">★</span>
                                      @else
                                          <span class="star filled">★</span>
                                      @endif
                                  @endfor
                              </div>
                          </div>
                      </div>
                  @endforeach
              @endif


          </div>
      </div>
                
      <section class="skills">
          <h2 class="section-title">Languages</h2>
          <div class="skill-circles">
              @if(!empty($language_known) && (is_array($language_known) || is_object($language_known)))
                @foreach($language_known as $lang)
                    @php
                        // Ensure scale is numeric
                        $scale = is_numeric($lang->scale ?? null) ? (int) $lang->scale : 0;

                        // Calculate percent based on scale (1–10 → 10–100%)
                        $percent = $scale * 10;

                        // Map proficiency labels
                        $proficiencyLabel = match(strtolower($lang->proficiency ?? '')) {
                            'beginner' => 'Native Language',
                            'intermediate' => 'Medium Level',
                            'fluent' => 'Advance Level',
                            default => $lang->proficiency ?? ''
                        };
                    @endphp
                    <div class="skill">
                        <div class="circle">
                            <svg>
                                <circle class="bg" cx="40" cy="40" r="36"></circle>
                                <circle class="progress" cx="40" cy="40" r="36" style="stroke-dasharray: {{ $percent * 2.26 }}, 226;"></circle>
                            </svg>
                            <span class="lang">{{ $lang->language ?? '' }}</span>
                            <span class="lang1">{{ $proficiencyLabel }}</span>
                        </div>
                    </div>
                @endforeach
              @endif

          </div>
      </section>
      
    </div>
</div>
@endsection
