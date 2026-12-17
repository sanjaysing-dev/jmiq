@extends('frontend.layouts.template-master')
<link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template3-style.css') }}?v={{ setting('current_version') }}">
   <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template3-fonts.css') }}">
   <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template3-all.min.css') }}">
@section('content')
<div class="resume-template">
  <div class="container">

    <div class="left">
      <h1>{{$user_detail->first_name}} {{$user_detail->last_name}}</h1>
      <div class="subtitle">{{$jobseeker->current_job_title ?? ''}}</div>
      
      <div class="section">
        <div class="section-title">About Me</div>
        <div class="about-box" id="introduction">
          @php 
              $image = $user_allmaindetail->images ?? 'chris-mortin.png';
          @endphp
                <img src="{{ getFileLink('80x80', $image) }}" alt="Profile" class="profile-pic">
          @if(isset($profile_meta->introduction))
          {{$profile_meta->introduction ?? ''}}
          @endif
        </div>
      </div>

      <div class="section">
        <div class="section-title" id="education_detail">Educational Background</div>
        <ul class="edu-list">           
          @foreach($education_detail as $educatrion)            
            <li>
            <span class="year">{{$educatrion['passing_year']}}</span>
            <h4>{{$educatrion['school']}}</h4>
            <p>{{$educatrion['course_name']}} — {{$educatrion['course_duration']}}</p>
          </li>
          @endforeach          
        </ul>
      </div>

      <div class="section">
        <div class="section-title" id="achievements">Achievements</div>
        <ul class="achieve-list">          
          @foreach($achievements as $ach)                
            <li>
                <span class="year">{{ $ach['year'] ?? '' }}</span>
                <h4>{{ ucwords(str_replace('-', ' ', $ach['medal'] ?? '')) }}</h4>
                <p>{{ $ach['competition'] ?? '' }} · {{ $ach['location'] ?? '' }}</p>
            </li>
          @endforeach          
        </ul>
      </div>

      
    </div><!-- left section -->

    <div class="right">
      
      <div class="address-contact">
        @php  
            $address =  $user_detail->address; 
            $address2 = $user_detail->address2; 
            $postal_code = $user_detail->postal_code; 
            $state = $user_detail->state->name; 
            $country = $user_detail->country->name; 

            $fulladdress =  $address.' '.$address2 .'<br>' .$postal_code. ' '.$state.' '.$country ;
            $address_first =  $address.' '.$address2 ;
            $address_second =  $postal_code. ' '.$state.' '.$country ;
        @endphp          
        <div>
          <span>Address</span>
          <p>{{ $address_first }} <br> {{ $address_second }} </p>
        </div>
        <div class="contact">
          <span>Contact</span>
          <p>{{$user_detail->email}}<br>
          +{{$user_detail->country->phonecode}} {{$user_detail->phone}}</p>
        </div>
      </div>
      
      <!-- cooking skill -->
      <div class="section"> 
        <div class="section-title">Cooking Skills</div>
        <div class="icon-row">
            <div class="food-icons">
              @php
                  // map cooking skill keys to font awesome icons
                  $cookingIcons = [
                      'dine'         => 'fas fa-utensils',
                      'burger'       => 'fas fa-burger',
                      'rice'         => 'fa-solid fa-bowl-rice',
                      'soup'         => 'fa-solid fa-bowl-food',
                      'bake'         => 'fa-solid fa-plate-wheat',
                      'meat'         => 'fa-solid fa-drumstick-bite',
                      'presentation' => 'fas fa-hotdog',
                      'veggie'       => 'fa-solid fa-carrot',
                      'organic'      => 'fa-solid fa-leaf',
                      'vegan'        => 'fas fa-seedling',
                  ];
              @endphp
            
                @if(!empty($cooking_skill))
                    @foreach($cooking_skill as $skill)
                        @if(isset($cookingIcons[$skill]))
                            <span class="circle">
                                <i class="{{ $cookingIcons[$skill] }}"></i>
                            </span>
                        @endif
                    @endforeach
                @else
                    <p class="text-muted">No cooking skills added.</p>
                @endif
            </div>
        </div>
      </div>
       <!--  -->

      <div class="section">
        <div class="section-title" id="key_skills">Personal Skills</div>
        @foreach($skills_with_rating as $skill)
          @php 
              $ratingValue = (int) ($skill['rating'] ?? 0);
              $percentage = ($ratingValue / 5) * 100;
          @endphp                
          <div class="skill">
            <div class="bar-label">{{ $skill['skill'] ?? '' }} <span>{{ round($percentage) }}%</span></div>
            <div class="bar-container">
              <div class="bar" style="width:{{ $percentage }}%"></div>
            </div>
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
            <div class="skill">
              <div class="bar-label">{{ $skill['skill'] ?? '' }}  <span>{{ round($percentage) }}%</span></div>
              <div class="bar-container">
                <div class="bar" style="width:{{ $percentage }}%"></div>
              </div>
            </div>
        @endforeach 
      </div>

      <div class="section">
        <div class="section-title">Hobbies & Interest</div>
        <div class="hobbies">
          <ul>      
            @foreach($hobbies as $hobb)
                  <li>{{$hobb}}</li>
            @endforeach  
          </ul>
        </div>
      </div>
      
    </div> <!-- right section -->
    <div class="col-12 _experience">
      <div class="exp-section _esection">
        <div class="exp-title" id="work_experience">EXPERIENCE</div>

     @php
      $pre_exp = array_chunk(json_decode(json_encode($previous_experience), true), 3);
      @endphp

       @if(!empty($pre_exp)) 
       
        @foreach($pre_exp as $chunk)
            <div class="timeline-row">
                <div class="timeline-line"></div>

                @foreach($chunk as $exp)
                    @php
                        $startY = (isset($exp['start_date']) && $exp['start_date']) 
                                    ? \Carbon\Carbon::parse($exp['start_date'])->format('Y') 
                                    : '';
                        $endY   = (isset($exp['end_date']) && $exp['end_date']) 
                                    ? \Carbon\Carbon::parse($exp['end_date'])->format('Y') 
                                    : 'Present';
                        $years  = ($startY || $endY) ? "{$startY} - {$endY}" : '';
                    @endphp

                    <div class="timeline-entry">
                        <div class="timeline-dot"></div>
                        <div class="timeline-period">{{ $years }}</div>
                        <div class="timeline-title">{{ $exp['designation'] ?? '' }}</div>
                        <div class="timeline-place">{{ $exp['location'] ?? '' }}</div>
                    </div>
                @endforeach
            </div>
        @endforeach
      @endif



      </div>

    </div>
  </div><!-- container -->
  </div>
@endsection