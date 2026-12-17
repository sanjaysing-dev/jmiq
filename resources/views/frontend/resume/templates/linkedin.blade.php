@extends('frontend.layouts.template-master')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{$user_detail->first_name}} {{$user_detail->last_name}} - LinkedIn Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/linked-in-style.css') }}">

</head>
<body>
    <div class="container">
        <div class="left-content">
            <div class="profile-header">
                <img class="header-bg" src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?fit=crop&w=600&q=80" alt="Header Background">
                <img class="profile-img" src="https://dev.justmyiq.com/public/images/20250822110027_original__media_275.png" alt="Profile Picture">
            </div>
            <div class="profile-details">
              <div class="profile-info">
                @php  
                    $address =  $user_detail->address; 
                    $address2 = $user_detail->address2; 
                    $postal_code = $user_detail->postal_code; 
                    $state = $user_detail->state->name; 
                    $country = $user_detail->country->name; 

                    $fulladdress =  $address.' '.$address2.' '.$postal_code. ' '.$state.' '.$country ;
                @endphp
                  <h2>{{$user_detail->first_name}} {{$user_detail->last_name}}</h2>
                  <p>{{($user_detail->jobseeker->current_job_title) ?? ''}} @ {{($user_detail->jobseeker->current_company) ?? ''}} </p>
                  <p>{{$user_detail->email}}</p>
                  <p>+{{$user_detail->country->phonecode}} {{$user_detail->phone}}</p>
                  <p>{{$fulladdress}} </p>
              </div>    
            </div>

            <div class="card-section">
                <!-- Experience Timeline Card -->
                <div class="card">
                    <div class="card-title">Experience</div>
                    <ul class="timeline-exp-list">                        
                        @foreach($previous_experience as $exp)
                            @php
                                $start = $exp->start_date ? \Carbon\Carbon::parse($exp->start_date) : null;
                                $endDate = $exp->end_date ? \Carbon\Carbon::parse($exp->end_date) : null;

                                if (!$endDate || $endDate->isToday() || $endDate->greaterThan(\Carbon\Carbon::today())) {
                                    $endFormatted = 'Present';
                                    $end = \Carbon\Carbon::now();
                                } else {
                                    $endFormatted = $endDate->format('M Y');
                                    $end = $endDate;
                                }

                                $startFormatted = $start ? $start->format('M Y') : '';

                                // Calculate duration
                                $diff = $start ? $start->diff($end) : null;
                                $years = $diff ? $diff->y : 0;
                                $months = $diff ? $diff->m : 0;
                                $duration = '';
                                if($years > 0) {
                                    $duration .= $years . ' yr' . ($years > 1 ? 's ' : ' ');
                                }
                                if($months > 0) {
                                    $duration .= $months . ' mo' . ($months > 1 ? 's' : '');
                                }
                            @endphp

                            <li>
                                <span class="exp-dot"></span>
                                <span class="role-title">{{ $exp->designation ?? '' }}</span> 
                                <span class="company">@ {{ $exp->company_name ?? '' }}</span>
                                <div class="duration">
                                    {{ $startFormatted }} – {{ $endFormatted }} 
                                    @if($duration) · {{ trim($duration) }} @endif
                                </div>
                                <div class="location">{{ $exp->location ?? '' }}</div>
                            </li>
                        @endforeach                        
                    </ul>

                </div>
                <!-- Education Card with Icon and Separator -->
                <div class="card">
                    <div class="card-title">Education</div>
                    <ul class="edu-list">                        
                        @foreach($education_detail as $educatrion)                        
                        <li>
                            <span class="edu-icon">
                                <!-- University Icon SVG -->
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 3L2 9l10 6 10-6-10-6zm8 8v7c0 .553-.447 1-1 1h-3v-4H8v4H5c-.553 0-1-.447-1-1v-7"/>
                                </svg>
                            </span>
                            <div class="edu-details">
                                <span class="role-title">{{$educatrion['school']}}</span>
                                <div class="company">{{$educatrion['course_name']}}</div>
                            </div>
                        </li>
                        @endforeach                        
                    </ul>
                </div>
                <!-- Skills Card -->
                <div class="custom-skill-box">
                    <h3>Skills</h3>
                    @foreach($talent_acquisition as $talent)
                    <div class="custom-skill-item">
                    <div class="custom-skill-title">{{$talent['title']}}</div>
                    <div class="custom-skill-endorsement">
                        {{$talent['description']}}
                    </div>
                    <div class="custom-skill-count">⭐ {{$talent['endorsements']}} endorsements</div>
                    </div>
                    @endforeach                                      
                </div>
            </div>
        </div>
        <div class="right-content">
            <div class="video-card">
                <div class="video-label">Video Introduction</div>
                <!-- Video Introduction -->
                @if($vimeoId)
                    <div class="video-section my-4">
                        <h4 class="video-title text-center mb-3">🎥 Video Introduction</h4>
                        <div class="video-wrapper">
                            <iframe
                                src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&title=0&byline=0&portrait=0"
                                frameborder="0"
                                allow="autoplay; fullscreen"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                @else
                    <div class="video-section my-4 text-center text-muted">
                        <h4 class="video-title mb-3">🎥 Video Introduction</h4>
                        <p>Video not available.</p>
                    </div>
                @endif
            </div>
            <div class="sidebar-main-card">
                <div class="card-title">Skills</div>
                <div>
                    I am familiar with 
                    <b>
                        @foreach($skills_with_rating as $skill)
                            {{ $skill['skill'] ?? '' }}@if(!$loop->last), @endif
                        @endforeach
                    </b>
                </div>
                <div>                    
                    @foreach($skills_with_rating as $skill)
                        @php 
                            $ratingValue = (int) ($skill['rating'] ?? 0);
                            $percentage = ($ratingValue / 5) * 100;
                        @endphp
                        <div class="skill-bar">
                            <div class="skill-label"> {{ $skill['skill'] ?? '' }} </div>
                            <div class="skill-bar-inner"><div class="skill-bar-fill" style="width: {{ round($percentage) }}%;">{{ round($percentage) }} %</div></div>
                        </div>
                    @endforeach  
                </div>
                <div class="skill-chart-card">
                    <p>
                        I am familiar with 
                        <b>
                            @foreach($graphic_design as $design)
                                @if($loop->last && !$loop->first)
                                    and {{ $design['skill'] ?? '' }}
                                @elseif($loop->remaining == 1)
                                    {{ $design['skill'] ?? '' }}
                                @else
                                    {{ $design['skill'] ?? '' }},
                                @endif
                            @endforeach
                        </b>
                    </p>

                    <!-- pie chart -->
                    @php
                        $total = array_sum(array_column($graphic_design, 'rating'));
                        $colors = ['#f47c6d', '#faae6b', '#ffd36b', '#f88f6d', '#d6856a', '#7b5d4c'];

                        $start = 0;
                        $gradientParts = [];

                        foreach ($graphic_design as $index => $design) {
                            $percentage = ($design['rating'] / $total) * 100;
                            $end = $start + $percentage;
                            $gradientParts[] = "{$colors[$index % count($colors)]} {$start}% {$end}%";
                            $start = $end;
                        }

                        $gradient = implode(", ", $gradientParts);
                    @endphp

                    <div class="pie-chart" style="background: conic-gradient({{ $gradient }});"></div>
                    <!-- pie chart end -->

                    <!-- Legend -->
                    <ul class="legend">
                        @foreach($graphic_design as $index => $design)
                            <li>
                                <span style="background-color: {{ $colors[$index % count($colors)] }};"></span>
                                {{ $design['skill'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>

            
                <div class="block-skill-chart">
                    @php
                        $language_known = collect($language_known)->sortByDesc('scale')->values();

                        $firstLang = $language_known->first()->language ?? '';
                        $otherLangs = $language_known->skip(1)->pluck('language')->toArray();
                    @endphp

                    <p>
                        I am a native speaker of <b>{{ $firstLang }}</b>.
                        @if(count($otherLangs) > 0)
                            Furthermore, I can speak a little bit of 
                            <b>
                                @foreach($otherLangs as $index => $lang)
                                    {{ $lang }}@if($index < count($otherLangs) - 2), @elseif($index == count($otherLangs) - 2) and @endif
                                @endforeach
                            </b>.
                        @endif
                    </p>

                    @foreach($language_known as $language)                        
                        <div class="block-row">
                            <div class="label">{{ ucfirst($language->language) }}</div>
                            <div class="blocks">
                                @for($i = 0; $i < (int) $language->scale; $i++)  
                                    <div class="block lipsum"></div>
                                @endfor 
                            </div>
                        </div>
                    @endforeach

                    
                    
                    
                    
                    
                </div>

                <!-- UI/UX Design Chart -->
                <div class="skill-chart-card1">
                    <p>I have a well-rounded skill set in <b>UI / UX design</b>.</p>

                    @php
                        $total = array_sum(array_column($uiux_design, 'rating'));

                        $colors = ['#c81d4f', '#0d9488', '#2563eb', '#f3c6bb', '#15803d', '#7b5d4c'];

                        $start = 0;
                        $gradientParts = [];

                        foreach ($uiux_design as $index => $design) {
                            $percentage = ($design['rating'] / $total) * 100;
                            $end = $start + $percentage;
                            $gradientParts[] = "{$colors[$index % count($colors)]} {$start}% {$end}%";
                            $start = $end;
                        }

                        $gradient = implode(", ", $gradientParts);
                    @endphp

                    <!-- Dynamic Donut -->
                    <div class="donut" style="background: conic-gradient({{ $gradient }});"></div>

                    <ul class="legend">
                        @foreach($uiux_design as $design)
                            <li>
                                <span class="{{ strtolower(str_replace(' ', '-', $design['skill'])) }}"></span>
                                {{ $design['skill'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>


                <!-- honours and awards -->
                <div class="card-title1" style="margin-top:20px;">Honors and Awards</div>
                    <ul class="honor-list">
                    @foreach($honors_awards as $awards)
                        <li>{{$awards['title']}}<br /><span>{{$awards['organization']}} {{$awards['year']}}</span></li>
                     @endforeach                       
                    </ul>
                </div>
            </div>
       
        </div>
        </div>
        </div>
</body>
</html>
@endsection