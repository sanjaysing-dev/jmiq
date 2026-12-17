@extends('frontend.layouts.template-master')
  <title>{{$user_detail->first_name}} {{$user_detail->last_name}} CV</title>
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template16.style.css') }}">
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template15.all.min.css') }}">
@section('content')
<div class="page">
  <h1></h1>
  <div class="paper-wrap">
    <div class="paper">
      <div class="resume-inner container-fluid">
        <!-- header: name + contact -->
        <div class="name-block">
          <div class="name-left">
            <h1>
              <span>{{$user_detail->first_name}}</span><br>
              <span>{{$user_detail->last_name}}</span>
            </h1>
            <div class="subtitle">{{$jobseeker->current_job_title ?? ''}}</div>
          </div>

          <div class="contact-box">
            <div class="_social"><span class="label">Phone</span><div class="value">+{{$user_detail->country->phonecode}} {{$user_detail->phone}}</div></div>
            <div class="_social"><span class="label">LinkedIn</span><div class="value">{{$social_link['linkedin'] ?? ''}}</div></div>
            <div class="_social"><span class="label">Email</span><div class="value">{{$user_detail->email ?? ''}}</div></div>
          </div>
        </div>

        <!-- Personal Profile -->
        <div class="profile-section" id="introduction">
          <div class="avatar" style="flex-shrink:0;">
            <img src="{{ $profile_image}}" alt="profile" style="border-radius:50%; width:150px; height:150px;">
          </div>
          <div class="profile-desc" style="flex:1;">
            <h2>Personal Profile</h2>
            <p>
              {{$profile_meta->introduction ?? '',}}
            </p>
          </div>
        </div>


        <!-- WORK EXPERIENCE -->
        <div class="section-pair">
          <div class="left-title">Work</br>Experience</div>
          <div>
            @foreach($previous_experience as $exp)
            @php
            $startYear = !empty($exp->start_date) ? date('Y', strtotime($exp->start_date)) : '';
            $endYear   = !empty($exp->end_date) ? date('Y', strtotime($exp->end_date)) : 'Present';
            @endphp
            <div class="work-item">
              <div class="period">
                {{ $startYear }} - {{ $endYear }}
                <div style="font-weight:600; color:var(--muted); font-size:14px;">
                  {{ $exp->company_name ?? '' }}<br>
                  <span style="color:var(--muted); font-weight:400; font-size:14px;">{{ $exp->location ?? '' }}</span>
                </div>
              </div>
              <div>
                <div class="company">{{ $exp->designation ?? '' }}</div>
                <div class="desc">
                  {{ $exp->job_profile ?? '' }}.
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>

        <!-- EDUCATION -->
        <div class="section-pair" id="new_education">
          <div class="left-title">School</br>Education</div>
          <div>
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
            <div class="edu-item">
              <div class="when">
                {{ $eduStartYear }} - {{ $eduEndYear }} <br><span class="_university">{{ $edu['school_name'] ?? '' }}</span>
              </div>
              <div>
                <div style="font-weight:700;">{{ $edu['course_name'] ?? '' }}</div>
                <div class="desc">
                  {{ $edu['education_details'] ?? '' }}
                </div>
              </div>
            </div>
            @endforeach
            @endif 
          </div>
        </div>

      </div>
    </div>
  </div>
</div>


  <div class="page page-break">
    <h1></h1>
    <div class="paper-wrap">
      <div class="paper">
        <div class="resume-inner container-fluid">

         <div class="main-grid-rows">
              <!-- SKILLS ROW -->
              <div class="left-label _labels"><div class="left-title">Skills</div></div>
              <div class="right-section">
                <div class="cv-skills">
                  <div class="cv-skills-column">
                    <div class="_personal">Personal</div>
                    @foreach($softSkills as $skill)
                        @php 
                            $ratingValue = (int) ($skill['rating'] ?? 0);
                            $percentage = ($ratingValue / 5) * 100;
                        @endphp
                       <div class="cv-skill">{{ $skill['skill'] ?? '' }}<div class="cv-progress"><div class="cv-progress-bar" style="width:{{ $percentage }}%"></div></div></div>
                    @endforeach 
                  </div>
                  <div class="cv-skills-column">
                    <div class="_professional">Professional</div>
                    @if(!empty($skills_with_rating) && is_iterable($skills_with_rating))
                    @foreach(array_slice($skills_with_rating, 0, 4) as $skill)
                    @php             
                    $percentage = 0;
                    if (!empty($skill['rating'])) {
                        $percentage = ($skill['rating'] / 5) * 100;
                    }      
                    @endphp
                    <div class="cv-skill">{{($skill['skill']) ?? ''}}<div class="cv-progress"><div class="cv-progress-bar" style="width:{{ $percentage }}%"></div></div></div>
                    @endforeach
                    @endif
                  </div>
                </div>
              </div>

              <!-- INTERESTS ROW -->
              <div class="left-label _labels"><div class="left-title">Interests</div></div>
              <div class="right-section">
                <div class="cv-interests">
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
                  <div class="cv-interest" id="hobbies">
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
              </div>

              <!-- REFERENCES ROW -->
              <div class="left-label _labels"><div class="left-title">References</div></div>
              <div class="right-section">
                <div class="cv-references" id="reference">
                    @if(!empty($references) && is_iterable($references))
                        @foreach($references as $ref)
                        <div class="cv-reference">
                            <strong>{{ $ref['person_name'] ?? '' }}</strong>
                            <span class="_mangager">{{ $ref['person_position'] ?? '' }} / {{ $ref['person_company'] ?? '' }}</span>
                            <p class="_phone">P: {{ $ref['person_mobile'] ?? '' }}</p>
                            <p class="_email">E: {{ $ref['person_email'] ?? '' }}</p>
                        </div>
                       @endforeach
                    @endif
                  
                </div>
              </div>

              <!-- FOOTER (no left label, full-width) -->
              <div class="footer-spacer"></div>
              <div class="right-section">
                <div class="cv-footer" id="social_links">
                  <div>
                    <i class="fab fa-twitter"></i>
                    <span>{{ $social_links->twitter ?? '' }}</span>
                  </div>
                  <div>
                    <i class="fab fa-pinterest"></i>
                    <span>{{ $social_links->pinterest ?? '' }}</span>
                  </div>
                  <div>
                    <i class="fab fa-skype"></i>
                    <span>{{ $social_links->skype ?? '' }}</span>
                  </div>
                </div>
              </div>
            </div>


        </div>
      </div>
    </div>
  </div>
</body>
  
@endsection
