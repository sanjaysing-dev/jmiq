@extends('frontend.layouts.template-master')
    <title>{{$user_detail->first_name}} {{$user_detail->last_name}} Resume</title>
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template5.style.css') }}?v={{ setting('current_version') }}">
    <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template5.all.min.css') }}">
@section('content')

  <div class="page">
    <h1></h1>
    <div class="resume-container">
        <div class="header">
            <div class="photo">
                @php 
                    $image = $user_allmaindetail->images ?? 'chris-mortin.png';
                @endphp
                <img src="{{ getFileLink('80x80', $image) }}" alt="Profile" class="profile-img">
            </div>
            <div class="header-info">
                <h1 class="color: #fff;">{{$user_detail->first_name}} {{$user_detail->last_name}}</h1>
                <p class="subtitle">{{$jobseeker->current_job_title ?? ''}}</p>
                <div class="contact contact-space">
                  <div class="row _main_row">
                    <div class="col-6">
                      <!-- Address -->
                      <div class="contact-item">
                        <span class="icon-circle dynamic_icon">
                          <!-- Location Icon -->
                          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="20" fill="none" viewBox="0 0 24 24">
                            <path d="M12 21s-7-6.27-7-11a7 7 0 0 1 14 0c0 4.73-7 11-7 11z" stroke="#1b685d" stroke-width="2"/>
                            <circle cx="12" cy="10" r="3" stroke="#1b685d" stroke-width="2"/>
                          </svg>
                        </span>
                        <div style="margin: 0 -120px 0 0px;">
                            @php  
                            $address =  $user_detail->address; 
                            $address2 = $user_detail->address2; 
                            $postal_code = $user_detail->postal_code; 
                            $state = $user_detail->state->name; 
                            $country = $user_detail->country->name; 

                            $fulladdress =  $address2.' '.$address .'<br>' .$state. ' '.$postal_code.' '.$country ;
                            $address_first =  $address2.' '.$address ;
                            $address_second =  $state. ' '.$postal_code.' '.$country ;
                            @endphp 
                          <strong>Address :</strong><br>
                          {{ $address_first }} <br> {{ $address_second }}
                        </div>
                      </div>

                      <!-- Email -->
                      <div class="contact-item">
                        <span class="icon-circle dynamic_icon">
                          <!-- Email Icon -->
                          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="20" fill="none" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="#1b685d" stroke-width="2"/>
                            <path d="M3 7l9 7 9-7" stroke="#1b685d" stroke-width="2"/>
                          </svg>
                        </span>
                        <div>
                          <strong>Email :</strong><br>
                          {{$user_detail->email}}
                        </div>
                      </div>
                    </div>

                    <div class="col-6">
                      <!-- Phone -->
                      <div class="contact-item">
                        <span class="icon-circle dynamic_icon">
                          <!-- Phone Icon -->
                          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="20" fill="none" viewBox="0 0 24 24">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.1 5.18 2 2 0 0 1 5 3h3a2 2 0 0 1 2 1.72c.12.81.37 1.61.72 2.35a2 2 0 0 1-.45 2.18L9.1 10.9a16 16 0 0 0 4 4l1.65-1.17a2 2 0 0 1 2.18-.45c.74.35 1.54.6 2.35.72A2 2 0 0 1 22 16.92z" 
                                  stroke="#1b685d" stroke-width="2"/>
                          </svg>
                        </span>
                        <div class="_telephone">
                          <strong>Phone :</strong><br>
                          +{{$user_detail->country->phonecode}} {{$user_detail->phone}}
                        </div>
                      </div>

                      <!-- Website -->
                      <div class="contact-item website">
                        <span class="icon-circle dynamic_icon">
                          <!-- Globe Icon -->
                          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="20" fill="none" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke="#1b685d" stroke-width="2"/>
                            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20M12 2a15.3 15.3 0 0 0 0 20" 
                                  stroke="#1b685d" stroke-width="2"/>
                          </svg>
                        </span>
                        <div class="_website">
                          <strong>Website :</strong><br>
                          {{($social_links->websitelink) ?? ''}}
                        </div>
                      </div>
                    </div>
                  </div>

                </div>


            </div>
          </div>

          <div class="main">
            <div class="column left">
                <section class="profile" id="introduction">
                    <h2>MY PROFILE</h2>
                    <p>{{$profile_meta->introduction ?? ''}}</p>
                </section>
                <section class="social" id="social_links">
                    <h2>MY SOCIAL MEDIA</h2>
                    <ul>
                        <li><span class="icon"><i class="fab fa-facebook-f"></i></span> {{($social_links->facebook) ?? ''}}</li>
                        <li><span class="icon"><i class="fab fa-twitter"></i></span> {{($social_links->twitter) ?? ''}} </li>
                        <li><span class="icon"><i class="fab fa-behance"></i></span> {{($behance) ?? ''}} </li>
                    </ul>
                </section>
                <section class="reference">
                    <h2>REFERENCE</h2>
                    <ul>
                        @if(!empty($references) && is_iterable($references))
                          @foreach($references as $ref)
                              <li>
                                  <p class="rname">{{ $ref['person_name'] ?? '' }}</p>
                                  <p><i>{{ $ref['person_position'] ?? '' }} of {{ $ref['person_company'] ?? '' }}</i></p>
                                  <p>{{ $ref['person_mobile'] ?? '' }}</p>
                              </li>
                          @endforeach
                      @endif
                       
                    </ul>
                </section>

                <section class="language">
                    <h2>LANGUAGE</h2>
                    <ul>
                        @foreach($language_known as $lang)
                            @php
                                $scale = !empty($lang->scale) ? (int)$lang->scale : 0; // ensure integer
                                $percentage = ($scale / 10) * 100;
                            @endphp
                            <li>
                                <span>{{ $lang->language ?? '' }}</span>
                                <div class="bar">
                                    <div style="width: {{ $percentage }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

            </div>
            <div class="column right">
                <section class="skills" id="key_skills"> 
                    <h2>PERSONAL SKILL</h2>
                    <div class="skill-circles">
                        @foreach(array_slice($skills_with_rating, 0, 5) as $skill)
                           @php
                                $percentage = 0;
                                $pClass = '';

                                if (!empty($skill['rating'])) {
                                    $percentage = ($skill['rating'] / 5) * 100;
                                    $pClass = 'p' . round($percentage);
                                }
                            @endphp
                            <div class="skill">
                                <label>{{($skill['skill']) ?? ''}}</label>
                                <div class="circle">
                                    <svg>
                                        <circle class="bg" cx="40" cy="40" r="36"></circle>
                                        <circle class="progress" cx="40" cy="40" r="36" style="stroke-dasharray: {{ $percentage * 2.26 }}, 226;"></circle>
                                    </svg>
                                    <span>{{ round($percentage) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(count($skills_with_rating) > 5)
                    <div class="skill-circles">
                        @foreach(array_slice($skills_with_rating, 0, 5) as $skill)
                            @php
                                $percentage = ($skill['rating'] / 5) * 100; 
                                $pClass = 'p' . round($percentage);        
                            @endphp
                            <div class="skill">
                                <label>{{ $skill['skill'] }}</label>
                                <div class="circle">
                                    <svg>
                                        <circle class="bg" cx="40" cy="40" r="36"></circle>
                                        <circle class="progress" cx="40" cy="40" r="36" style="stroke-dasharray: {{ $percentage * 2.26 }}, 226;"></circle>
                                    </svg>
                                    <span>{{ round($percentage) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @endif
                </section>


                <section class="experience" id="work_experience">
                    <h2>WORK EXPERIENCE</h2>
                    <ul>
                        @foreach($previous_experience as $exp)
                            @php
                                $startYear = !empty($exp->start_date) ? date('Y', strtotime($exp->start_date)) : '';
                                $endYear   = !empty($exp->end_date) ? date('Y', strtotime($exp->end_date)) : 'Present';
                            @endphp
                            <li class="icon-li">
                                <strong>{{ $exp->designation ?? '' }}</strong> <br>
                                <i>{{ $exp->company_name ?? '' }}</i><br>
                                <p>{{ $exp->job_profile ?? '' }}</p>
                                <span class="date1">{{ $startYear }} - {{ $endYear }}</span>
                            </li>
                        @endforeach

                    </ul>
                </section>
                
                <section class="education" id="education_detail">
                    <h2>EDUCATIONAL BACKGROUND</h2>
                    <ul>                        
                        @if(!empty($new_education) && is_iterable($new_education))
                            @foreach($new_education as $edu)
                              @php
                                  $startYear = !empty($edu['from_year']) ? date('Y', strtotime($edu['from_year'])) : '';
                                  $endYear   = !empty($edu['to_year']) ? date('Y', strtotime($edu['to_year'])) : '';
                              @endphp
                                <li class="icon-li">
                                    <strong>{{ $edu['course_name'] ?? '' }}</strong> <br>
                                    <i>{{ $edu['school_name'] ?? '' }}</i> <br>
                                    <p>{{ $edu['education_details'] ?? '' }}</p>
                                    <span class="date1">{{ $startYear }} - {{ $endYear }}</span>
                                </li>
                            @endforeach
                        @endif

                    </ul>
                </section>


            </div>
          </div>
    </div>
     </div>
     <div class="page page-break">
    <h1></h1>
    <div class="resume-container">
        <div class="header">
              <div class="photo">
                  @php 
                    $image = $user_allmaindetail->images ?? 'chris-mortin.png';
                @endphp
                <img src="{{ getFileLink('80x80', $image) }}" alt="Profile" class="profile-img">
              </div>
            <div class="header-info">
                <h1 class="color: #fff;">{{$user_detail->first_name}} {{$user_detail->last_name}}</h1>
                <p class="subtitle">{{$jobseeker->current_job_title ?? ''}}</p>
                <div class="contact contact-space">
                    <div class="row _main_row">
                      <div class="col-6">
                        <!-- Address -->
                        <div class="contact-item">
                          <span class="icon-circle dynamic_icon">
                            <!-- Location Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="42" height="20" fill="none" viewBox="0 0 24 24">
                              <path d="M12 21s-7-6.27-7-11a7 7 0 0 1 14 0c0 4.73-7 11-7 11z" stroke="#1b685d" stroke-width="2"/>
                              <circle cx="12" cy="10" r="3" stroke="#1b685d" stroke-width="2"/>
                            </svg>
                          </span>
                          <div style="margin: 0 -74px 0 0px;">
                            @php  
                                $address =  $user_detail->address; 
                                $address2 = $user_detail->address2; 
                                $postal_code = $user_detail->postal_code; 
                                $state = $user_detail->state->name; 
                                $country = $user_detail->country->name; 

                                $fulladdress =  $address2.' '.$address .'<br>' .$state. ' '.$postal_code.' '.$country ;
                                $address_first =  $address2.' '.$address ;
                                $address_second =  $state. ' '.$postal_code.' '.$country ;
                            @endphp 
                            <strong>Address :</strong><br>
                            {{ $address_first }} <br> {{ $address_second }}
                          </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-item">
                          <span class="icon-circle dynamic_icon">
                            <!-- Email Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24">
                              <rect x="3" y="5" width="18" height="14" rx="2" stroke="#1b685d" stroke-width="2"/>
                              <path d="M3 7l9 7 9-7" stroke="#1b685d" stroke-width="2"/>
                            </svg>
                          </span>
                          <div>
                            <strong>Email :</strong><br>
                            {{$user_detail->email}}
                          </div>
                        </div>
                      </div>

                      <div class="col-6">
                        <!-- Phone -->
                        <div class="contact-item">
                          <span class="icon-circle dynamic_icon">
                            <!-- Phone Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24">
                              <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.1 5.18 2 2 0 0 1 5 3h3a2 2 0 0 1 2 1.72c.12.81.37 1.61.72 2.35a2 2 0 0 1-.45 2.18L9.1 10.9a16 16 0 0 0 4 4l1.65-1.17a2 2 0 0 1 2.18-.45c.74.35 1.54.6 2.35.72A2 2 0 0 1 22 16.92z" 
                                    stroke="#1b685d" stroke-width="2"/>
                            </svg>
                          </span>
                          <div class="_telephone">
                            <strong>Phone :</strong><br>
                            +{{$user_detail->country->phonecode}} {{$user_detail->phone}}
                          </div>
                        </div>

                        <!-- Website -->
                        <div class="contact-item website">
                          <span class="icon-circle dynamic_icon">
                            <!-- Globe Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24">
                              <circle cx="12" cy="12" r="10" stroke="#1b685d" stroke-width="2"/>
                              <path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20M12 2a15.3 15.3 0 0 0 0 20" 
                                    stroke="#1b685d" stroke-width="2"/>
                            </svg>
                          </span>
                          <div class="_website">
                            <strong>Website :</strong><br>
                             {{($social_links->websitelink) ?? ''}}
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>


            </div>
        </div>
        <div class="main">
           <div class="left">
                <h3>TO</h3>
                  <p><strong>{{($cover_letter_to['name']) ?? ''}}</strong><br>
                    {{($cover_letter_to['designation']) ?? ''}} </p>
                     
              
                    <p class="address">
  {{ $cover_letter_to['company'] ?? '' }}<br>
  <span class="add1">
    {{
        trim(
            preg_replace(
                '/\s+/', 
                ' ',
                implode(
                    ', ',
                    array_filter([
                        $cover_letter_to['address'] ?? '',

                    ])
                )
            )
        )
    }}
  </span>
</p>

               

                <div class="quote">
                    <span class="quote1">“</span>{{($quote) ?? ''}} ”
                </div>

                <div class="_date">
                    <h3>DATE</h3>
                    <p>{{ \Carbon\Carbon::now()->translatedFormat('l d / m / y') }}</p>
                </div>

                <div class="thanks">
                    <h3>THANK YOU</h3>
                    <p>For Accepting My Cover Letter</p>
                </div>

            </div>

            <!-- Right Column -->
            <div class="right">
                <h2>{{($cover_letter_body['heading']) ?? ''}} 
                  <span class="right-span">{{($cover_letter_body['language']) ?? ''}}</span>
                </h2>
                <p><strong>{{($cover_letter_body['intro']) ?? ''}}</strong></p>

                <p> {{($cover_letter_body['content']) ?? ''}}</p>            

                <div class="signature">
                    <p>Sincerely,</p>
                    <h3>{{$user_detail->first_name}} {{$user_detail->last_name}}</h3>
                    <p>{{$jobseeker->current_job_title ?? ''}}</p>
                </div>

                <div class="social1">
                    <h2>MY SOCIAL MEDIA</h2>
                    <ul>          
                        <li><span class="icon"><i class="fab fa-facebook-f"></i></span> {{($social_links->facebook) ?? ''}} </li>
                        <li><span class="icon"><i class="fab fa-twitter"></i></span> {{($social_links->twitter) ?? ''}} </li>
                        <li><span class="icon"><i class="fab fa-behance"></i></span> {{($behance) ?? ''}} </li>
                    </ul>
                </div>
            </div> 
        </div>
    </div>
</div>
@endsection
