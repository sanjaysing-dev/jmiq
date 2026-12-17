@extends('frontend.layouts.template-master')
  <title>{{$user_detail->first_name}} {{$user_detail->last_name}} CV</title>
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template15.fonts.css') }}">
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template15.style.css') }}">
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template15.all.min.css') }}">
@section('content')
<body>
  <div class="container">
    <div class="resume-header">
      <div class="left">
        <img src="https://i.pravatar.cc/150?img=12" alt="Profile Photo" class="profile-photo">
        <div class="info">
          <div class="hello">hello i'm</div>
          <div class="name">{{$user_detail->first_name}} <br>{{$user_detail->last_name}}<span class="job">{{($user_detail->jobseeker->current_job_title) ?? ''}}</span></div>
          <div class="contact">
            <div class="contact-item">
              <div class="icon-circle"><i class="fa fa-envelope"></i></div>
              {{$user_detail->email}}
            </div>
            <div class="contact-item">
              <div class="icon-circle"><i class="fa fa-phone"></i></div>
              +{{$user_detail->country->phonecode}} {{$user_detail->phone}}
            </div>
          </div>
        </div>
      </div>
      <div class="objective" id="introduction">
        <h3>objective</h3>
        <p>{{($user_detail->profile_meta->introduction) ?? ''}}</p>
      </div>
    </div>
    <div class="middle-sections">
      <div class="skill-wrap" id="key_skills">
        <div class="skill-title">skills</div>
        <div class="skill-section">
          <h3>SOFTWARE</h3>
          <div class="skill-grid-software">
            @if(!empty($graphic_design) && is_iterable($graphic_design))
              @foreach(array_slice($graphic_design, 0, 3) as $skill)
                  @php
                      $percentage = 0;
                      if (!empty($skill['rating'])) {
                          $percentage = ($skill['rating'] / 5) * 100;
                      }

                      // SVG circle math
                      $circleCircumference = 2 * pi() * 55; // radius = 55
                      $strokeDashoffset = $circleCircumference - ($circleCircumference * $percentage / 100);

                      // Skill short code (first 2 letters uppercase, fallback "SK")
                      $badge = strtoupper(substr($skill['skill'] ?? 'SK', 0, 2));
                  @endphp

                  <div class="skill-item">
                      <div class="skill-circle">
                          <svg width="140" height="140" viewBox="0 0 140 140">
                              <circle class="skill-dash" cx="70" cy="70" r="65"></circle>
                              <circle class="skill-ring-bg" cx="70" cy="70" r="55"></circle>
                              <circle class="skill-ring c-blue"
                                  cx="70" cy="70" r="55"
                                  stroke-dasharray="{{ $circleCircumference }}"
                                  stroke-dashoffset="{{ $strokeDashoffset }}">
                              </circle>
                          </svg>
                          <div class="skill-badge">{{ $badge }}</div>
                      </div>
                      <div class="skill-label">
                          <span class="title">{{ $skill['skill'] ?? 'Unnamed Skill' }}</span>
                          <span class="sub">{{ round($percentage) }}%</span>
                      </div>
                  </div>
              @endforeach
            @endif
          </div>

        </div>
        @if(!empty($skills_with_rating) && is_iterable($skills_with_rating))
          <div class="skill-section">
            <h3>DEVELOPMENT</h3>
            <div class="skill-grid-dev">
                @foreach(array_slice($skills_with_rating, 0, 4) as $skill)
                    @php
                        $percentage = !empty($skill['rating']) ? ($skill['rating'] / 5) * 100 : 0;

                        // Circle math (radius = 45 for dev section)
                        $circleCircumference = 2 * pi() * 45;
                        $strokeDashoffset = $circleCircumference - ($circleCircumference * $percentage / 100);

                        // Map skill names to FontAwesome icons (fallback generic)
                        $icons = [
                            'PHP'     => 'fa-brands fa-php',
                            'Python'  => 'fa-brands fa-python',
                            'MySQL'   => 'fa-solid fa-database',
                            'Node.js' => 'fa-brands fa-node-js',
                            'JavaScript' => 'fa-brands fa-js',
                            'HTML5'   => 'fa-brands fa-html5',
                            'WordPress' => 'fa-brands fa-wordpress-simple',
                            'SEO'     => 'fa-solid fa-magnifying-glass'
                        ];
                        $iconClass = $icons[$skill['skill']] ?? 'fa-solid fa-code';
                    @endphp

                    <div class="circle-skill-item">
                        <div class="circle-skill-circle">
                            <svg width="120" height="120" viewBox="0 0 120 120">
                                <circle class="circle-skill-dash" cx="60" cy="60" r="55"></circle>
                                <circle class="circle-skill-bg" cx="60" cy="60" r="45"></circle>
                                <circle class="circle-skill-ring c-yellow"
                                    cx="60" cy="60" r="45"
                                    stroke-dasharray="{{ $circleCircumference }}"
                                    stroke-dashoffset="{{ $strokeDashoffset }}">
                                </circle>
                            </svg>
                            <i class="{{ $iconClass }} circle-skill-icon"></i>
                        </div>
                        <div class="circle-skill-label">
                            {{ $skill['skill'] }} ({{ round($percentage) }}%)
                        </div>
                    </div>
                @endforeach
            </div>
          </div>
        @endif

      </div>
        @if(!empty($spring_education) && is_iterable($spring_education))
        <div class="edu-section" id="education_detail">
            <div class="edu-title">Education</div>
            <div class="timeline">
                @foreach(array_slice($spring_education, 0, 3) as $edu)
                    <div class="timeline-item">
                        <div class="year">{{ $edu['year'] ?? '' }}</div>
                        <div class="degree">{{ $edu['school'] ?? '' }}</div>
                        <div class="info">
                            {{ $edu['degree'] ?? '' }} <br>
                            GPA: {{ $edu['gpa'] ?? '' }} <br>
                            @if(!empty($edu['dean_list']))
                                Dean's List: {{ $edu['dean_list'] }} <br>
                            @endif
                            @if(!empty($edu['honors']))
                                {{ $edu['honors'] }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
       @endif
    </div>
    <div class="exp-timeline" id="work_experience">
      <h2 class="exp-title">Experience</h2>
      @if(!empty($previous_experience))
          <div class="exp-cards">
              @foreach(array_slice($previous_experience, 0, 3) as $i => $exp)
                @php
                    $startYear = !empty($exp['start_date']) ? \Carbon\Carbon::parse($exp['start_date'])->format('Y') : '';
                    $endYear   = !empty($exp['end_date']) ? \Carbon\Carbon::parse($exp['end_date'])->format('y') : ''; 
                    $expDate   = $startYear && $endYear ? $startYear . '-' . $endYear : $startYear; 
                    $startDate = !empty($exp['start_date']) ? \Carbon\Carbon::parse($exp['start_date'])->format('M Y') : '';
                    $endDate   = !empty($exp['end_date']) ? \Carbon\Carbon::parse($exp['end_date'])->format('M Y') : 'Present';
                    $tag       = $startDate && $endDate ? $startDate . ' - ' . $endDate : '';
                @endphp

                <div class="exp-card exp-card-{{ $i+1 }}">
                    <h3>{{ $exp['company_name'] ?? '' }}</h3>
                    <p>{{ $exp['designation'] ?? '' }}<br> {{ $exp['location'] ?? '' }}</p>
                    <p>{{ $exp['job_profile'] ?? '' }}</p>
                    <div class="box-col{{ $i+1 }}">
                        <span class="exp-date-box">{{ $expDate }}</span>
                        <span class="exp-tag">{{ $tag }}</span>
                    </div>
                </div>
            @endforeach
          </div>
      @endif
      <!-- Timeline Bar -->
      <div class="exp-timeline-bar">
          <div class="exp-segment exp-seg1"></div>
          <div class="exp-segment exp-seg2"></div>
          <div class="exp-segment exp-seg3"></div>
      </div>
      <!-- Years -->
      @php
          $years = [];
          foreach ($previous_experience as $exp) {
              if (!empty($exp['start_date'])) {
                  $years[] = \Carbon\Carbon::parse($exp['start_date'])->year;
              }
              if (!empty($exp['end_date'])) {
                  $years[] = \Carbon\Carbon::parse($exp['end_date'])->year;
              }
          }
          $years = array_unique($years);
          sort($years);
      @endphp

      <div class="exp-years">
          @foreach($years as $year)
              <span>{{ $year }}</span>
          @endforeach
      </div>
      <!-- Months with ticks -->
      <div class="exp-months">
          @foreach(['jan','feb','mar','apr','may','jun','jul','aug','sep','oct','nov','dec'] as $month)
              <span>{{ $month }}</span>
          @endforeach
      </div>
      
    </div>

    <div class="resume-section">
    <!-- Left side -->
    <div class="section-title" id="activities">activities</div>
      @if(!empty($new_activities) && is_iterable($new_activities))
      <div class="activities">
          @foreach(array_slice($new_activities, 0, 2) as $act)
              <div class="activity">
                  <h3>{{ $act['organization'] ?? '' }}</h3>
                  <p>{{ $act['role'] ?? '' }}</p>
                  <p>
                      {{ \Carbon\Carbon::parse($act['from_year'])->format('F Y') }}
                      –
                      {{ !empty($act['to_year']) ? \Carbon\Carbon::parse($act['to_year'])->format('F Y') : 'Present' }}
                  </p>
                  <p>{{ $act['location'] ?? '' }}</p>
                  <p class="desc">
                      {{ $act['details'] ?? '' }}
                  </p>
              </div>
          @endforeach
      </div>
      @endif


    <!-- Right side -->
    <div class="section-title">languages</div>
      @if(!empty($new_languages) && is_iterable($new_languages))
      <div class="languages">
          @foreach(array_slice($new_languages, 0, 4) as $lang)
              @php
                  $scale = (int) ($lang['scale'] ?? 0);
                  // Map scale to level text
                  $levels = [
                      1 => 'Beginner',
                      2 => 'Basic',
                      3 => 'Good',
                      4 => 'Native',
                      5 => 'Fluent',
                  ];
                  $levelText = $levels[$scale] ?? 'Unknown';
              @endphp

              <div class="language">
                  <h4>{{ $lang['language'] ?? '' }}</h4>
                  <div class="num">{{ $scale }}</div>
                  <div class="dots">
                      @for($i = 1; $i <= 5; $i++)
                          <div class="dot {{ $i <= $scale ? 'active' : '' }}"></div>
                      @endfor
                  </div>
                  <div class="level">{{ $levelText }}</div>
              </div>
          @endforeach
      </div>
      @endif
  </div>
  </div>
@endsection
