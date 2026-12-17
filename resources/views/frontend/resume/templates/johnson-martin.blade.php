@extends('frontend.layouts.template-master')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Johnson Martin - Resume</title>
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/johnson-martin.css') }}">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div class="header-left">
                <!-- Profile Image -->
                <img src="{{ getFileLink('80x80', auth()->user()->images) }}" alt="Profile" class="profile-pic">
            <div class="profile-info">
                <h1>{{$user_detail->first_name}}<br>{{$user_detail->last_name}}</h1>
                <p class="title">{{($user_detail->jobseeker->current_job_title) ?? ''}}</p>
            </div>
            <div class="contacts">
                <p><span class="icon">&#9993;</span> {{$user_detail->email}}</p>
                <p><span class="icon">&#9742;</span> {{$user_detail->country->phonecode}}  {{$user_detail->phone}}</p>
        <!-- Main Content -->
                <div class="social">
    <span>
        <!-- Facebook SVG icon, 18x18px -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="#FFA400" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right:6px;">
            <path d="M22.675 0h-21.35C.594 0 0 .59 0 1.313v21.374C0 23.41.595 24 1.326 24h11.495v-9.294H9.691v-3.622h3.13V8.413C12.821 5.533 14.66 3.938 17.2 3.938c1.235 0 2.365.092 2.684.133V7.04h-1.847c-1.452 0-1.737.691-1.737 1.707v2.24h3.48l-.454 3.622h-3.026V24h5.94c.73 0 1.324-.59 1.324-1.313V1.313C24 .592 23.406 0 22.675 0"/>
        </svg>
        {{$social_links->facebook}}
    </span>
    <span>
        <!-- Twitter SVG icon, 18x18px -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="#FFA400" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right:6px;">
            <path d="M24 4.557c-.883.392-1.83.656-2.825.775
            1.014-.608 1.794-1.574 2.163-2.723-.95.564-2.005.974-3.127 1.195
            -.897-.957-2.178-1.555-3.594-1.555-2.72 0-4.924 2.206-4.924 4.926
            0 .386.044.762.127 1.124-4.092-.205-7.719-2.165-10.148-5.144-.425.729-.666
            1.577-.666 2.483 0 1.713.87 3.23 2.188 4.122-.807-.026-1.566-.247-2.23-.616
            0 0 .001.021.001.031 0 2.393 1.704 4.392 3.965 4.846-.416.113-.854.172
            -1.306.172-.32 0-.626-.031-.927-.089.627 1.956 2.445 3.381 4.6 3.42
            -1.68 1.316-3.808 2.101-6.102 2.101-.396 0-.788-.023-1.175-.069
            2.179 1.397 4.768 2.218 7.557 2.218 9.053 0 14.009-7.496
            14.009-13.986 0-.213 0-.425-.015-.637
            .962-.695 1.797-1.562 2.457-2.549z"/>
        </svg>
        {{$social_links->twitter}}
    </span>
</div>

            </div>
        </header>
        
        <!-- Main Content -->
        <main>
            <section class="objectives-interests">
                <div class="objectives">
                    <h2>OBJECTIVE</h2>
                    <p>{{($user_detail->profile_meta->introduction) ?? ''}}</p>
                </div>
                <div class="interests">
                    <h2>INTERESTS</h2>
                    <div class="interest-icons">
                        @foreach($hobbies as $hobb)
                            <li><span>{{$hobb}}</span></li>
                        @endforeach   
                    </div>
                </div>
            </section>

            <aside class="skills">
                <h2>SKILLS</h2>
                <ul>                    
                    @foreach($skills_with_rating as $skill)
                        @php 
                            $skillName = $skill['skill'] ?? '' ;
                            $rating    = (int)$skill['rating'];

                            $starsOutOf5 = $rating / 2;

                            $fullStars  = floor($starsOutOf5);
                            $halfStar   = ($starsOutOf5 - $fullStars) >= 0.5 ? 1 : 0;
                            $emptyStars = 5 - $fullStars - $halfStar;

                            $stars  = str_repeat('★', $fullStars);
                            $stars .= $halfStar ? '⯪' : '';
                            $stars .= str_repeat('☆', $emptyStars);
                        @endphp                        
                        <li>{{ $skillName }}  
                            <span class="stars">{{ $stars }}</span>
                        </li>                        
                    @endforeach                     
                </ul>

            </aside>
        </main>
        <section class="education-activities">
            <div class="education">
                <h2>EDUCATION</h2>
                @foreach($education_detail as $educatrion)                    
                    <div class="edu-item">
                        <span class="year">{{$educatrion['passing_year']}}</span>
                        <h3>{{$educatrion['school']}}</h3>
                        <p>{{$educatrion['course_name']}}</p>
                        <p>{{$educatrion['course_duration']}}</p>
                        <p>{{$educatrion['marks']}}</p>
                    </div>
                @endforeach                
                
            </div>
            <div class="activities">
                <h2>ACTIVITIES</h2>
                <ul>                    
                    @foreach($activities as $activity)
                        <li>
                            <strong>{{$activity->organization}}</strong><br>
                            {{$activity->role}}<br>
                            {{$activity->location}}
                        </li>
                    @endforeach                    
                </ul>
                <div class="languages">
                    <h2>Languages</h2>                    
                    @foreach($language_known as $language)
                        @php
                            $convertedScale = round(($language->scale / 10) * 5);
                        @endphp                       
                        <span class="lang">
                            <strong>{{$language->language}}</strong><br>
                            <span class="lang-stars">{{$convertedScale}}★</span>
                        </span>
                    @endforeach                      
                </div>
            </div>
        </section>
        <section class="experience">
            <h2>EXPERIENCE</h2>
            <div class="exp-row">
                @foreach($previous_experience as $exp)
                @php
                    $startY = $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('Y') : '';
                    $endY   = $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('Y') : 'Present';
                    $years  = ($startY || $endY) ? "{$startY} - {$endY}" : '';
                @endphp
                
                <div><span>{{ $years }}</span><br>{{ $exp->designation ?? '' }}</div>
                
                @endforeach
            </div>            
        </section>
    </div>
</body>
</html>
@endsection