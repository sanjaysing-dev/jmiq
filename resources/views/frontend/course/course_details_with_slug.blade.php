@extends('frontend.layouts.master')
@section('title', $course->title)
@section('content')
<style>
        /* Align the form and button to the right */
        .course-details-header-wrapper .d-flex.flex-column {
            align-items: flex-end !important; /* Force right alignment */
        }

        /* Ensure the button stays at the right edge */
        .btn-primary.w-100 {
            margin-right: 0;
            width: auto; /* Optional: Remove full width if desired */
        }

        /* Add the new media query */
        @media (min-width: 992px) {
            .ps-lg-5 {
                padding-left: 9rem !important;
            }
        }
    </style>
<link rel="stylesheet" href="../public/frontend/css/detail.css">
    <section class="course-details-area p-b-50">
        <div class="course-details-header-wrapper inner-banner p-t-60 p-b-95 p-t-md-40 p-b-md-50" 
     style="background-image: url('../public/frontend/img/inner-banner.jpg'); background-size: cover !important; background-repeat: no-repeat !important; background-position: center; background: #f2f6fd;"> 

    <div class="container container-1278 posrell"> 
        <div class="row">
        
            <!-- Left Content -->
            <div class="col-lg-8">
                <div class="course-details-header color-white contentbanner">
                    <h2 class="title text-white">{!! $course->title !!}</h2>
                    <p class="desc">{!! ($course->short_description) !!}</p>
                </div>
            </div>

            <!-- Right Button at top-left -->
            <div class="col-lg-4 d-flex flex-column justify-content-start align-items-start pt-3 ps-lg-5">
    
                            @php
                                $userCountry = auth()->user()->country->name ?? null;
                                $isIndia = strtolower($userCountry) === 'india';
                                $currencySymbol = $isIndia ? '₹' : '$';
                                $basePrice = $isIndia ? $course->price : $course->coursePriceusd;
                            @endphp   
    <!-- Fee -->
    {{-- @if($is_discount)
    <p><strike>{{ $basePrice }}</strike></p>
    @endif --}}

    <p class="mb-3 fw-semibold" style="font-size: 28px; color: white; filter: brightness(100%);">
    Fee:
    <span style="color: white;"> {{$currencySymbol}} {{ $basePrice }}/-</span>
    @if($is_discount)
        <span class="ms-2" style="color: white; font-size: 20px;">
            <strike>
            {{$currencySymbol}} {{ $basePrice }}</strike>
        </span>
    @endif
</p>

</div>
</div>
</div>
</div>
</div>

        <div class="course-sec m-5">
    <div class="container-fluid">
        <div class="course-details-info">
                                        <div class="card feature-sec">
                                            <div class="card-body">
      <div class="row">
        
                  <div class="col-md-8 fs-6">
                       {!!  $course->content ?? null  !!}
                       @if(auth()->check())
                            <div class="col-lg-4 d-flex flex-column justify-content-start align-items-start pt-3" bis_skin_checked="1">    
                            <form action="{{(isset($mid->id) && !empty($mid->id)) ?  route('subscription.subscribe', $mid->id)  : ''}}" method="GET" class="mt-auto d-flex flex-column">
                                 @csrf
                                <div class="mb-2">
                                    <label for="years_{{ ($mid->id) ?? '' }}" class="form-label"><strong>Select Duration:</strong></label>
                                    <select name="years" id="years_{{ ($mid->id) ?? '' }}">
                                        <option value="1">
                                      {{ __(' 1 Year') }} {{$currencySymbol}} {{ $basePrice }}
                                        </option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    {{ __(' Subscribe Now') }}
                                </button>                     
                        </form>
                    </div>
          
                @endif
                     </div>
                     <div class="col-md-4">
                  <div class="imgr">   
                    <img src="{{ getFileLink('295x248',$course->content_image) ?? 'https://justmyiq.com/public/images/20250515070209image_406x240-344.png' }}" alt="" class="img-fluid rounded">
                  </div>
                  </div>
      </div>
      
        </div>
        </div>
      </div>
    </div>
        </div>
        <div class="course-sec">
    <div class="container container-1278">
      <div class="row">
        <div class="col-lg-8 col-md-7 p-b-md-40 order-sm-1 order-lg-1 widthon800 include-secpinkbullet">
          <div class="card overview-sec">
                             <div class="row">
                  
                       <h4 class="lastapp">Last Date of Application -  {{ \Carbon\Carbon::parse($course->last_date)->format('F j, Y') ?? null }}</h4>
                     </div>
                             
                            <div class="course-details-overview-content fs-6">
                                @if($course->description)
                                    <!--<h4>{{__('about_this_course')}}</h4>-->
                                    <div class="">{!! $course->description !!}</div>
                                @endif
                                @if(setting('hide_instructor_from_course_details') !='1')
                                    @if(count($instructors) > 0)
                                        <h4 class="p-t-lg-15">{{__('course_instructor')}}</h4>
                                        <div class="row gx-3 gx-lg-4 team-member-items-v3">
                                            @foreach($instructors as $user)
                                                <div class="col-sm-6">
                                                    <div class="team-member-item">
                                                        <a href="{{ route('instructor.details', $user->instructor->slug) }}"
                                                           class="member-img">
                                                            <img src="{{ getFileLink('80x80',$user->images) }}"
                                                                 alt="Team member">
                                                        </a>
                                                        <div class="member-content">
                                                            <h5 class="title">
                                                                <a href="{{ route('instructor.details', $user->instructor->slug) }}">{{ $user->name }}</a>
                                                                <span>{{ $user->tagline }}</span>
                                                            </h5>
                                                            <p>{{ $user->instructor->designation }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                                
                                <p class="m-0"><a href="{{  $course->button_link ?? '/student/sign-up'  }}" class="template-btn contnetbtn">
                              
                              </a></p>
                               {!!  $course->content2 ?? null  !!}
                            
                                    <div class="row">
                                        @if($course->titles && $course->subtitle)
                                   <div class="col-md-6">
                                       <div class="contnet_boxes">
                                           <div class="iconhead">
                                               <i class="fa fa-book"></i> <span> {{  $course->titles ?? null  }}</span></div>
                                               <p>{{  $course->subtitle ?? null  }}</p>
                                           </div>
                                       </div>
                                       @endif
                                    @if($course->titles2 && $course->subtitle2)
                                   <div class="col-md-6">
                                       <div class="contnet_boxes">
                                           <div class="iconhead">
                                               <i class="fa fa-book"></i> <span> {{  $course->titles2 ?? null  }}</span></div>
                                               <p>{{  $course->subtitle2 ?? null  }}</p>
                                           </div>
                                       </div>
                                       @endif
                                   @if($course->titles3 && $course->subtitle3)
                                   <div class="col-md-6">
                                       <div class="contnet_boxes">
                                           <div class="iconhead">
                                               <i class="fa fa-book"></i> <span> {{  $course->titles3 ?? null  }}</span></div>
                                               <p>{{  $course->subtitle3 ?? null  }}</p>
                                           </div>
                                       </div>
                                       @endif
                                    @if($course->titles4 && $course->subtitle4)
                                   <div class="col-md-6">
                                       <div class="contnet_boxes">
                                           <div class="iconhead">
                                               <i class="fa fa-book"></i> <span> {{  $course->titles4 ?? null  }}</span></div>
                                               <p>{{  $course->subtitle4 ?? null  }}</p>
                                           </div>
                                       </div>
                                       @endif
                               </div>
                               
                                @if(setting('hide_curriculum_from_course_details') !='1')
                                    <div class="curriculum-tab m-t-30 m-t-lg-15 m-b-55 m-b-lg-35">
                                        @if($hasEnrolled)
                                            <h3 class="title">{{__('course_syllabus')}}</h3>
                                            <div class="col-md-9">
                                                <div class="line-progress">
                                                    <p class="d-flex align-items-center justify-content-end mb-2"><span>{{$hasEnrolled->complete_count}}% {{__('done')}}</span>
                                                    </p>
                                                    <div data-progress="{{$hasEnrolled->complete_count}}"></div>
                                                </div>
                                            </div>
                                        @endif
                                        @if($is_enrolled)
                                        <h5 id="curriculum-updates-title" class="mb-3">
    @if(isset($course->sections) && count($course->sections) > 0)
        <a href="{{ route('upcoming-updates.show', $course->sections[0]->id) }}?back={{ urlencode(request()->fullUrl()) }}#curriculum-updates-title" class="text-decoration-underline">
            {{ __('Upcoming Updates') }}
        </a>
    @else
        <span class="text-muted">{{ __('No Updates') }}</span>
    @endif
</h5>

                                    <div class="accordion accordion-flush" id="curriculumAccordion">
                                        <div class="accordion accordion-flush" id="curriculumAccordion">
                                                                            @if(count($sections) > 0)
                                                                                @foreach($sections as $key=> $section)
                                                                                    <div class="accordion-item">
                                                                                        <div class="accordion-header"
                                                                                            id="course-curriculum-heading{{$key}}">
                                                                                            <div class="accordion-button" role="button"
                                                                                                data-bs-toggle="collapse"
                                                                                                data-bs-target="#course-curriculum-collapse{{$key}}"
                                                                                                {{ $key == 0 && (count($lessons->where('section_id',$section->id)) > 0 || count($section->quizzes) > 0) ? 'aria-expanded="true"' : 'aria-expanded="false"' }}
                                                                                                aria-controls="course-curriculum-collapse{{$key}}">
                                                                                                {{ $section->title }}
                                                                                            </div>
                                                                                        </div>
                                                                                        <div id="course-curriculum-collapse{{$key}}" class="accordion-collapse collapse {{ $key == 0 && (count($lessons->where('section_id',$section->id)) > 0 || count($section->quizzes) > 0) ? 'show' : '' }}"
                                                                                            aria-labelledby="course-curriculum-heading{{$key}}"
                                                                                            data-bs-parent="#curriculumAccordion">
                                                                                            <div class="accordion-body">
                                                                                                @if(count($lessons) > 0)
                                                                                                    <div class="course-playlist">
                                                                                                        <ul>
                                                                                                            @foreach($lessons->where('section_id',$section->id) as $k => $lesson)
                                                                                                                <li>
                                                                                                                    <a
                                                                                                                    class="{{ $lesson->is_free == 1 ? 'player-src' : '' }}"
                                                                                                                    @if($lesson->is_free == 1)
                                                                                                                        data-poster="{{ $lesson->image ? getFileLink('402x238', $lesson->image) : ($course->image ? getFileLink('402x248', $course->image) : '') }}"
                                                                                                                    data-type="{{ $lesson->lesson_type }}"
                                                                                                                    data-source="{{ $lesson->source }}"
                                                                                                                    data-video="{{ getVideoId($lesson->source, $lesson->source_data) }}"
                                                                                                                        @endif
                                                                                                                    >
                                                                                                                        <div class="title">
                                                                                                                            <div
                                                                                                                                class="checkbox-default">
                                                                                                                                @if($lesson->is_free == 1)
                                                                                                                                    <svg width="20px"
                                                                                                                                        height="20px"
                                                                                                                                        viewBox="0 0 24 24"
                                                                                                                                        fill="none"
                                                                                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                                                                                        <g id="SVGRepo_bgCarrier"
                                                                                                                                        stroke-width="0"/>
                                                                                                                                        <g id="SVGRepo_tracerCarrier"
                                                                                                                                        stroke-linecap="round"
                                                                                                                                        stroke-linejoin="round"/>
                                                                                                                                        <g id="SVGRepo_iconCarrier">
                                                                                                                                            <path
                                                                                                                                                d="M2 16C2 13.1716 2 11.7574 2.87868 10.8787C3.75736 10 5.17157 10 8 10H16C18.8284 10 20.2426 10 21.1213 10.8787C22 11.7574 22 13.1716 22 16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H8C5.17157 22 3.75736 22 2.87868 21.1213C2 20.2426 2 18.8284 2 16Z"
                                                                                                                                                stroke="var(--color-secondary-4)"
                                                                                                                                                stroke-width="1.5"/>
                                                                                                                                            <circle
                                                                                                                                                cx="12"
                                                                                                                                                cy="16"
                                                                                                                                                r="2"
                                                                                                                                                stroke="var(--color-secondary-4)"
                                                                                                                                                stroke-width="1.5"/>
                                                                                                                                            <path
                                                                                                                                                d="M6 10V8C6 4.68629 8.68629 2 12 2C14.7958 2 17.1449 3.91216 17.811 6.5"
                                                                                                                                                stroke="var(--color-secondary-4)"
                                                                                                                                                stroke-width="1.5"
                                                                                                                                                stroke-linecap="round"/>
                                                                                                                                        </g>
                                                                                                                                    </svg>
                                                                                                                                @else
                                                                                                                                    <svg width="20px"
                                                                                                                                        height="20px"
                                                                                                                                        viewBox="0 0 24 24"
                                                                                                                                        fill="none"
                                                                                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                                                                                        <path
                                                                                                                                            d="M2 16C2 13.1716 2 11.7574 2.87868 10.8787C3.75736 10 5.17157 10 8 10H16C18.8284 10 20.2426 10 21.1213 10.8787C22 11.7574 22 13.1716 22 16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H8C5.17157 22 3.75736 22 2.87868 21.1213C2 20.2426 2 18.8284 2 16Z"
                                                                                                                                            stroke="var(--color-secondary-4)"
                                                                                                                                            stroke-width="1.5"/>
                                                                                                                                        <circle cx="12"
                                                                                                                                                cy="16"
                                                                                                                                                r="2"
                                                                                                                                                stroke="var(--color-secondary-4)"
                                                                                                                                                stroke-width="1.5"/>
                                                                                                                                        <path
                                                                                                                                            d="M6 10V8C6 4.68629 8.68629 2 12 2C15.3137 2 18 4.68629 18 8V10"
                                                                                                                                            stroke="var(--color-secondary-4)"
                                                                                                                                            stroke-width="1.5"
                                                                                                                                            stroke-linecap="round"/>
                                                                                                                                    </svg>
                                                                                                                                @endif
                                                                                                                            </div>
                                                                                                                            @if($lesson->lesson_type == 'video')
                                                                                                                                <svg width="12"
                                                                                                                                    height="12"
                                                                                                                                    viewBox="0 0 9 10"
                                                                                                                                    fill="none"
                                                                                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                                                                                    <path
                                                                                                                                        d="M7.44337 5.50769L2.06976 8.89219C1.67021 9.14384 1.15 8.85669 1.15 8.3845L1.15 1.6155C1.15 1.14331 1.67021 0.856158 2.06976 1.10781L7.44337 4.49231C7.81702 4.72765 7.81702 5.27235 7.44337 5.50769Z"
                                                                                                                                        stroke="var(--color-secondary-4)"
                                                                                                                                        stroke-width="0.8"/>
                                                                                                                                </svg>
                                                                                                                            @elseif($lesson->lesson_type == 'audio')
                                                                                                                                <svg width="10"
                                                                                                                                    height="14"
                                                                                                                                    viewBox="0 0 10 14"
                                                                                                                                    fill="none"
                                                                                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                                                                                    <path
                                                                                                                                        d="M5.00065 9.66827C6.62565 9.66827 7.91732 8.37349 7.91732 6.74457V3.40319C7.91732 1.77427 6.62565 0.479492 5.00065 0.479492C3.37565 0.479492 2.08398 1.77427 2.08398 3.40319V6.74457C2.08398 8.37349 3.37565 9.66827 5.00065 9.66827ZM2.91732 3.40319C2.91732 2.23371 3.83398 1.31484 5.00065 1.31484C6.16732 1.31484 7.08398 2.23371 7.08398 3.40319V6.74457C7.08398 7.91405 6.16732 8.83293 5.00065 8.83293C3.83398 8.83293 2.91732 7.91405 2.91732 6.74457V3.40319Z"
                                                                                                                                        fill="#FDCC0D"/>
                                                                                                                                    <path
                                                                                                                                        d="M10 6.74414H9.16667C9.16667 9.04133 7.29167 10.9209 5 10.9209C2.70833 10.9209 0.833333 9.04133 0.833333 6.74414H0C0 9.37547 2 11.5056 4.58333 11.7144V13.0092H3.33333C3.08333 13.0092 2.91667 13.1763 2.91667 13.4269C2.91667 13.6775 3.08333 13.8446 3.33333 13.8446H6.66667C6.91667 13.8446 7.08333 13.6775 7.08333 13.4269C7.08333 13.1763 6.91667 13.0092 6.66667 13.0092H5.41667V11.7144C8 11.5056 10 9.37547 10 6.74414Z"
                                                                                                                                        fill="#FDCC0D"/>
                                                                                                                                </svg>
                                                                                                                            @else
                                                                                                                                <svg width="11"
                                                                                                                                    height="13"
                                                                                                                                    viewBox="0 0 11 13"
                                                                                                                                    fill="none"
                                                                                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                                                                                    <path
                                                                                                                                        fill-rule="evenodd"
                                                                                                                                        clip-rule="evenodd"
                                                                                                                                        d="M7.81718 0.579102C9.72106 0.579102 11 1.88602 11 3.83091V9.41308C11 11.375 9.76042 12.6509 7.842 12.6631L3.18343 12.6649C1.27955 12.6649 0 11.358 0 9.41308V3.83091C0 1.86841 1.23958 0.593063 3.158 0.58153L7.81657 0.579102H7.81718ZM7.81718 1.48963L3.16102 1.49206C1.75128 1.50056 0.90834 2.37467 0.90834 3.83091V9.41308C0.90834 10.879 1.75915 11.7544 3.18282 11.7544L7.83898 11.7525C9.24872 11.744 10.0917 10.8687 10.0917 9.41308V3.83091C10.0917 2.36496 9.24145 1.48963 7.81718 1.48963ZM7.70036 8.75792C7.95107 8.75792 8.15453 8.96188 8.15453 9.21318C8.15453 9.46449 7.95107 9.66845 7.70036 9.66845H3.32822C3.07752 9.66845 2.87405 9.46449 2.87405 9.21318C2.87405 8.96188 3.07752 8.75792 3.32822 8.75792H7.70036ZM7.70036 6.21663C7.95107 6.21663 8.15453 6.42058 8.15453 6.67189C8.15453 6.9232 7.95107 7.12716 7.70036 7.12716H3.32822C3.07752 7.12716 2.87405 6.9232 2.87405 6.67189C2.87405 6.42058 3.07752 6.21663 3.32822 6.21663H7.70036ZM4.99636 3.68122C5.24706 3.68122 5.45053 3.88518 5.45053 4.13649C5.45053 4.38779 5.24706 4.59175 4.99636 4.59175H3.32804C3.07734 4.59175 2.87387 4.38779 2.87387 4.13649C2.87387 3.88518 3.07734 3.68122 3.32804 3.68122H4.99636Z"
                                                                                                                                        fill="var(--color-secondary-4)"/>
                                                                                                                                </svg>
                                                                                                                            @endif
                                                                                                                            <h6>{{ $lesson->title }}
                                                                                                                                @if($lesson->is_free == 1)
                                                                                                                                    <span
                                                                                                                                        class="badge">{{ __('free') }}</span>
                                                                                                                                @endif
                                                                                                                            </h6>
                                                                                                                        </div>
                                                                                                                        <span
                                                                                                                            class="course-length">{{ $lesson->duration }}</span>
                                                                                                                    </a>
                                                                                                                </li>
                                                                                                            @endforeach
                                                                                                        </ul>
                                                                                                    </div>
                                                                                                @endif
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endif
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        {{ __('Please purchase this course to view the curriculum.') }}
                                    </div>
                                @endif



                                        
                                @if(setting('hide_faq_from_course_details') !='1')
                                    @if(count($faqs) > 0)
                                        <div class="faq-tab m-b-55 m-b-lg-35">
                                            <h3 class="title">{{__('frequently_asked_questions')}}</h3>
                                            <div class="accordion accordion-flush" id="faqAccordion">
                                                @foreach($faqs as $key=> $faq)
                                                    <div class="accordion-item">
                                                        <div class="accordion-header"
                                                             id="course-faq-headingOne{{$key}}">
                                                            <div
                                                                class="accordion-button {{ $key == 0 ? '' : 'collapsed' }}"
                                                                role="button" data-bs-toggle="collapse"
                                                                data-bs-target="#course-faq-collapse{{$key}}"
                                                                aria-expanded="true"
                                                                aria-controls="course-faq-collapse{{$key}}">
                                                                {{ $faq->question }}
                                                            </div>
                                                        </div>
                                                        <div id="course-faq-collapse{{$key}}"
                                                             class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                                             aria-labelledby="course-faq-heading{{$key}}"
                                                             data-bs-parent="#faqAccordion">
                                                            <div class="accordion-body">
                                                                {!! $faq->answer !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>

                            @if(setting('hide_review_from_course_details') !='1' && $course->total_rating > 0)
                                <div class="rating-summary-wrapper m-b-55 m-b-md-25">
                                    <h4 class="border-bottom-soft-white p-b-10 m-b-25 fw-semibold fz-18">{{__('reviews')}}</h4>
                                    <div class="rating-summary">
                                        <div class="rating-summary-content">
                                            <div class="total-rating">
                                                <h4>{{ round($course->total_rating,2) }}</h4>
                                                <p>{{__('out_of_5')}}</p>
                                            </div>
                                            <div class="rating-details">
                                                <div class="star-count-progress">
                                                    <div class="rating-star">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                    </div>
                                                    <div class="line-progress">
                                                        <div data-progress="{{ $ratings['five_star'] }}"
                                                             class="animate-progress"
                                                             style="--animate-progress:{{ $ratings['five_star'] }}%;"></div>
                                                        <p>{{ $ratings['five_star'] }}%</p>
                                                    </div>
                                                </div>
                                                <div class="star-count-progress">
                                                    <div class="rating-star">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                    </div>
                                                    <div class="line-progress">
                                                        <div data-progress="{{ $ratings['four_star'] }}"
                                                             class="animate-progress"
                                                             style="--animate-progress:{{ $ratings['four_star'] }}%;"></div>
                                                        <p>{{ $ratings['four_star'] }}%</p>
                                                    </div>
                                                </div>
                                                <div class="star-count-progress">
                                                    <div class="rating-star">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                    </div>
                                                    <div class="line-progress">
                                                        <div data-progress="{{ $ratings['three_star'] }}"
                                                             class="animate-progress"
                                                             style="--animate-progress:{{ $ratings['three_star'] }}%;"></div>
                                                        <p>{{ $ratings['three_star'] }}%</p>
                                                    </div>
                                                </div>
                                                <div class="star-count-progress">
                                                    <div class="rating-star">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                    </div>
                                                    <div class="line-progress">
                                                        <div data-progress="{{ $ratings['two_star'] }}"
                                                             class="animate-progress"
                                                             style="--animate-progress:{{ $ratings['two_star'] }}%;"></div>
                                                        <p>{{ $ratings['two_star'] }}%</p>
                                                    </div>
                                                </div>
                                                <div class="star-count-progress">
                                                    <div class="rating-star">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                        <i class="fal fa-star"></i>
                                                    </div>
                                                    <div class="line-progress">
                                                        <div data-progress="{{ $ratings['one_star'] }}"
                                                             class="animate-progress"
                                                             style="--animate-progress:{{ $ratings['one_star'] }}%;"></div>
                                                        <p>{{ $ratings['one_star'] }}%</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if(setting('disable_write_review') !='1' && $can_review)
                                            <div class="write-review">
                                                <a href="#comment-respond"></a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            @if(setting('disable_write_review') !='1')
                                <div class="comments-template comments-template-v2">
                                    @if($can_review)
                                        <div class="comments-respond" id="comment-respond">
                                            <h4 class="template-title template-title mt-0 mb-3 mb-lg-4">
                                                <span>{{__('Write_a_review')}}</span>
                                            </h4>
                                            <div class="rating-review rating_comment m-b-40 m-b-md-25 all-rating"></div>
                                            <span class="live-rating"></span>
                                            <form action="{{ route('store.comment') }}" method="post">
                                                @csrf
                                                <div class="input-field m-b-20">
                                                    <textarea name="comment"></textarea>
                                                    <input type="hidden" name="id" value="{{ $course->id }}">
                                                    <input type="hidden" name="slug" value="{{ $course->slug }}">
                                                    <input type="hidden" name="type" value="course">
                                                    <input type="hidden" name="rating" class="give_rating">
                                                </div>
                                                <div class="input-field">
                                                    <button type="submit"
                                                            class="template-btn">{{__('post_review')}}</button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                    @if(count($reviews) > 0)
                                        <ul class="comments-list">
                                            @foreach($reviews as $review)
                                                @include('frontend.review_component')
                                            @endforeach
                                        </ul>
                                        @if($reviews->nextPageUrl())
                                            <div class="less-more m-t-30 m-t-sm-10">
                                                <button class="less-more-btn" data-page="{{ $reviews->currentPage() }}"
                                                        data-url="{{ route('load.reviews') }}">{{__('see_more')}}
                                                </button>
                                                @include('components.frontend_loading_btn', ['class' => 'btn'])
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-4 order-1 order-lg-2">
                        
                                {{-- for login --}}
                                @guest
                                <div class="col-lg-12">
                                    <div class="course-details-info">
                                        <div class="card feature-sec">
                                              <div class="card-body">
                                        
                                          <div class="form-title">
                                <h2>{{__('Log in to your Account') }}</h2>
                            </div>
                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-12">
                                        <label for="email">{{__('email') }}<span
                                                class="text-danger">*</span></label>
                                        <input type="email" class="form-control p-4" name="email" id="email"
                                               placeholder="{{ __('email') }}"
                                               value="">
                                        <div class="nk-block-des text-danger mb-4">
                                            <p class="email_error error">{{ $errors->first('email') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-12 password-input">
                                        <label for="password">{{ __('password') }}</label>
                                        <div class="position-relative">
                                            <input type="password" class="form-control p-4 pr-5" name="password" id="password"
                                                placeholder="{{ __('enter_password') }}" data-lpignore="true">
                                            <span class="fa fa-eye toggle-password position-absolute eye-icon"></span>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="remember-password m-b-15">
                                            <input type="checkbox" id="stayLoggedIn" checked="" name="remember">
                                            <label for="stayLoggedIn">{{__('stay_logged_in')}}</label>
                                        </div>
                                    </div>
                                    @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
                                   <div id="recaptcha1"></div>
                                    <input type="hidden" name="recaptcha1" value="">

                                    <div class="nk-block-des text-danger">
                                        <p class="recaptcha_error error">{{ $errors->first('recaptcha1') }}</p>
                                    </div>

                                    @endif
                                    <div class="col-12  mt-3">
                                        <button class="template-btn m-b-25 w-100" type="submit">{{__('login') }}</button>
                                        @include('components.frontend_loading_btn',['class' => 'template-btn m-b-25'])
                                    </div>
                                    <div class="col-12">
                                        <div class="forgot-pass-btn m-b-20 text-center">
                                            {{__('forgot_password') }} <a
                                                href="{{ route('password.forgot') }}">{{__('password') }}?</a>
                                        </div>
                                        <div class="forgot-pass-btn m-b-0 text-center">
                                            {{__('new_user') }}? <a
                                                href="{{ route('student.sign_up') }}">{{__('create_an_account') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row gx-3">
                                    @if(setting('is_google_login_activated') == 1 || setting('is_facebook_login_activated') == 1 || setting('is_twitter_login_activated') == 1)
                                        <div class="col-12">
                                            <div id="firebaseui-auth-container">

                                            </div>
                                        </div>

                                    @endif
                                    @if(config('app.demo_mode'))
                                        <div class="login-as">
                                            <h6>{{ __('login_as') }}</h6>
                                            <ul class="login-BTN ">
                                                <li>
                                                    <a href="javascript:void(0)" class="input_filler template-btn bordered-btn-secondary" data-type="admin">{{ __('admin') }}</a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)" class="input_filler template-btn bordered-btn-secondary" data-type="instructor">{{ __('instructor') }}</a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)" class="input_filler template-btn bordered-btn-secondary" data-type="staff">{{ __('admin_staff') }}</a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)" class="input_filler template-btn bordered-btn-secondary" data-type="organization">{{ __('organization') }}</a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)" class="input_filler template-btn bordered-btn-secondary" data-type="student">{{ __('student') }}</a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)" class="input_filler template-btn bordered-btn-secondary" data-type="organization-staff">{{ __('organization_staff') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </form>     
                                    </div>
                                    </div>
                                    </div>
                                </div>
                                @endguest
                                {{-- end login --}}

                             
                                {{-- course list start --}}
                                <h3 class="mb-4 m-t-40">Related Courses</h3>
                                <div class="row course-items-v3 no-slider">
                                @foreach($related_courses->take(3) as $key => $course)


                                <div class="col-12 mb-4">
                                    <div class="course-item" data-aos="fade-up" data-aos-delay="{{ $key * 100 }}">
                                        
                                        <!-- Course Thumbnail -->
                                        <a href="{{ route('course.details', $course->slug) }}" target="_blank" class="course-item-thumb">
                                            <img src="{{ getFileLink('295x248', $course->image) }}" alt="{{ $course->title }}">
                                        </a>

                                        <!-- Course Content -->
                                        <div class="course-item-body">
                                            <div class="course-item-header d-flex flex-wrap justify-content-between align-items-center">
                                                            <div>
                                                                <ul class="course-category list-unstyled mb-1 d-flex flex-wrap gap-2">
                                                                    @if($course->category)
                                                                        <li><a href="javascript:void(0)">{{ $course->category->lang_title ?? '' }}</a></li>
                                                                    @endif
                                                                </ul>
                                                            </div>

                                                            @if($course->total_rating)
                                                                <div class="rating-review mb-1">
                                                                    <span class="total-review"><i class="fas fa-star"></i>{{ number_format($course->total_rating, 2) }}</span>
                                                                </div>
                                                            @endif
                                                        </div>


                                                    <h4 class="title">
                                                        <a href="{{ route('course.details', $course->slug) }}">{{ $course->title }}</a>
                                                    </h4>

                                                    <ul class="course-item-info {{ !$course->total_lesson && $course->total_enrolled == 0 ? 'mb-3' : '' }}">
                                                        @if($course->total_lesson)
                                                            <li><i class="fal fa-file-alt"></i> {{ $course->total_lesson }} {{ __('lessons') }}</li>
                                                        @endif
                                                        @if($course->total_enrolled > 0)
                                                            <li><i class="fal fa-user-friends"></i> {{ $course->total_enrolled }} {{ __('enroll') }}</li>
                                                        @endif
                                                    </ul>

                                                    <!-- Footer -->
                                                    <div class="course-item-footer d-flex justify-content-between align-items-center">
                                                        @if($course->is_free == 1 || $course->price == 0)
                                                            <div class="course-price">{{ __('free') }}</div>
                                                        @elseif($course->is_discount)
                                                            <div class="course-price">
                                                                {{ get_price($course->discount_amount, userCurrency()) }}
                                                                <small class="text-muted text-decoration-line-through">
                                                                    {{ get_price($course->price, userCurrency()) }}
                                                                </small>
                                                            </div>
                                                        @else
                                                            <div class="course-price">{{ get_price($course->price, userCurrency()) }}</div>
                                                        @endif

                                                        <a href="{{ route('course.details', $course->slug) }}" class="template-btn btn-sm">{{ __('details') }}</a>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                

                                 {{-- close course list --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <input type="hidden" class="text_copied" value="{{ __('text_copied') }}">
    <input type="hidden" class="text_copied_fail" value="{{ __('text_copied_fail') }}">
    <!--====== End Course Details Area ======-->
   {{--  <section class="about_us pt_120 xs_pt_80 pb_120 xs_pb_80">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-xl-5 col-md-9 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                    <div class="about_us_img">
                        <div class="img_1">
                            <img src="../public/images/about-_img_1.jpg" alt="about us" class="img-fluid w-100">
                        </div>
                        <div class="img_2">
                            <img src="../public/images/about-_img_2.jpg" alt="about us" class="img-fluid w-100">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 wow fadeInRight" data-wow-duration="1s">
                    <div class="about_us_text">
                        <div class="section_heading mb_25">
                            <h2>We do great things together</h2>
                        </div>
                        <p>Lorem ipsum dolor sit amet consectetur. Aliquet suspendisse elementum feugiat sit vel
                            scelerisque. Pellentesque elit purus vel viverra rhoncus. Tempus eget dolor feugiat
                            porttitor. Et gravida tortor vel venenatis varius odio vivamus. Quam sed egestas amet vel.
                            Sed et viverra leo in pellentesque varius. </p>
                            
                        <p>Aliquet suspendisse elementum feugiat sit vel
                            scelerisque. Pellentesque elit purus vel viverra rhoncus. Tempus eget dolor feugiat
                            porttitor. Et gravida tortor vel venenatis varius odio vivamus. Quam sed egestas amet vel.
                            Sed et viverra leo in pellentesque varius. </p>
                        <ul class="d-flex flex-wrap">
                            <li>
                                <span>
                                    <i class="fas fa-star"></i>
                                </span>
                                <h4>Build your career</h4>
                                <p>Online course quickly from anywhere.</p>
                            </li>
                            <li>
                                <span>
                                    <i class="fas fa-pencil-ruler"></i>
                                </span>
                                <h4>Grow your skill</h4>
                                <p>Online course quickly from anywhere.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="feature-area style-two">
	<div class="container">
		<div class="row">
			<div class="col-xl-4 col-lg-6 col-md-6">
				<div class="single-feature-box box-1">
					<div class="feature-icon">
						<img src="../public/images/feature-icon21.png" alt="feature-icon">
					</div>
					<div class="feature-content">
						<h4 class="feature-title">Scholarship Facility</h4>
						<p class="feature-desc">The ultimate destination knowledge
							We are committed to learn</p>
					</div>
				</div>
			</div>
			<div class="col-xl-4 col-lg-6 col-md-6">
				<div class="single-feature-box box-2">
					<div class="feature-icon">
						<img src="../public/images/feature-icon22.png" alt="feature-icon">
					</div>
					<div class="feature-content">
						<h4 class="feature-title">Book & Library Store</h4>
						<p class="feature-desc">The ultimate destination knowledge
							We are committed to learn</p>
					</div>
				</div>
			</div>
			<div class="col-xl-4 col-lg-6 col-md-6">
				<div class="single-feature-box box-3">
					<div class="feature-icon">
						<img src="../public/images/feature-icon23.png" alt="feature-icon">
					</div>
					<div class="feature-content">
						<h4 class="feature-title">Easily Online Learning</h4>
						<p class="feature-desc">The ultimate destination knowledge
							We are committed to learn</p>
					</div>
				</div>
			</div>
		</div>
		<div class="feature-shape21">
			<img src="../public/images/feature-shape21.png" alt="shape">
		</div>
	</div>
</section>  --}}
    @if(setting('disable_related_course_from_course_details') !='1' && count($related_courses) > 0)
        <!--====== Start Related Course ======-->
        <section class="related-courses-section color-bg-off-white p-t-70 p-b-50 p-t-sm-50 p-b-sm-20">
            <div class="container container-1278">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="common-heading text-center m-b-40">
                            <h3>{{__('related_course')}}</h3>
                            <p>{{__('Lorem Ipsum is not the simply random text')}}</p>
                        </div>
                    </div>
                </div>
                <div class="course-items-wrap">
                    <div class="row course-items-v3 course-slider"
                         dir="{{ systemLanguage() ? systemLanguage()->text_direction : 'ltr' }}">
                        @foreach($related_courses as $key => $course)
                            @include('frontend.course.component',['col' => 'col-lg-4'])
                        @endforeach
                    </div>
                    @if(!$related_courses->nextPageUrl())
                        <div class="text-center">
                            <a class="template-btn"
                               href="{{ route('courses',['category_ids' => $course->category_id]) }}">{{__('see_more')}}</a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif
    
    
@endsection
@push('css')
    <link rel="stylesheet" href="{{ static_asset('frontend/css/star-rating-svg.css') }}">
@endpush
@push('js')
    <script src="{{ static_asset('frontend/js/jquery.star-rating-svg.js') }}"></script>
    <script>
        $(document).ready(function () {
            initiateRating();
            let player = new Plyr('.yt_player');
            $(".rating_comment").starRating({
                totalStars: 5,
                starShape: 'rounded',
                activeColor: 'salmon',
                starSize: 20,
                emptyColor: 'lightgray',
                hoverColor: '#fdcc0d',
                initialRating: 1,
                strokeWidth: 0,
                useGradient: false,
                disableAfterRate: false,
                minRating: 1,
                useFullStars: true,
                onHover: function (currentIndex, currentRating, $el) {
                    $('.live-rating').text(currentIndex);
                },
                onLeave: function (currentIndex, currentRating, $el) {
                    $('.live-rating').text(currentRating);
                },
                callback: function (currentRating, $el) {
                    $('.give_rating').val(currentRating);
                }
            });
            $(document).on('click', '.less-more-btn', function () {
                let that = this;
                let page = parseInt($(this).data('page')) + 1;
                let url = $(this).data('url');
                let selector = $(this).closest('.less-more');
                $(that).addClass('d-none');
                $(selector).find('.loading_button').removeClass('d-none');
                $.ajax({
                    url: url,
                    type: "GET",
                    data: {
                        page: page,
                        id: '{{ $id }}',
                        type: 'course'
                    },
                    success: function (data) {
                        if (data.success) {
                            $('.comments-list').append(data.html);
                        } else {
                            toastr.error(data.error);
                        }
                        $(that).data('page', page);
                        initiateRating();
                        if (data.next_page_url) {
                            selector.find('.loading_button').addClass('d-none');
                            $(that).removeClass('d-none');
                        } else {
                            selector.find('.loading_button').addClass('d-none');
                            $(that).addClass('d-none');
                        }
                    }
                });
            });
            $(document).on("click", ".copy_text", function () {
                let text = $(this).data("text");
                let success_txt = $(".text_copied").val();
                let error_txt = $(".text_copied_fail").val();
                navigator.clipboard
                    .writeText(text)
                    .then(() => {
                        toastr["success"](success_txt);
                    })
                    .catch((err) => {
                        toastr["error"](error_txt + ": ", err);
                    });
            });
            $(document).on('click', '.player-src', function () {
                let provider = $(this).data("source");
                let video = $(this).data("video");
                let type = $(this).data("type");
                let poster = $(this).data("poster");

                if (provider == 'upload' || provider == 'mp4') {
                    player.source = {
                        type: type,
                        title: 'Example title',
                        sources: [
                            {
                                src: video,
                                type: 'video/mp4',
                                size: 720,
                            }
                        ],
                        poster: poster,
                    };
                } else {
                    player.source = {
                        type: type,
                        poster: poster,
                        sources: [
                            {
                                src: video,
                                provider: provider,

                            },
                        ],
                    };
                }
                player.on('ready', (event) => {
                    player.play();
                });

            });
        });

        function initiateRating() {
            $(".review_list").starRating({
                starShape: 'rounded',
                starSize: 20,
                readOnly: true,
                activeColor: '#fdcc0d',
                useGradient: false
            });
        }
    </script>

@endpush
@push('js')
    <script>
      
      $.ajax({
    url: '/login',
    method: 'POST', 
    success: function(data) {
        // Handle success
        if (data.success) {
            // Handle successful response
            console.log('Request succeeded:', data);
        } else {
            // Handle case where response indicates failure
            alert(data.message);
        }
    },
    error: function(xhr, status, error) {
        // Handle error
        if (xhr.status === 401) { // Unauthorized status code
            alert('Unauthorized access. Please log in as an admin.');
            // Optionally, redirect to the login page
            window.location.href = '/login';
        } else {
            console.log('Error:', error);
        }
    }
});


    </script>
    @endpush
@if((setting('api_key') && setting('api_key') && setting('project_id') && setting('storage_bucket') && setting('messaging_sender_id') && setting('app_id') && setting('measurement_id') ||
   (setting('is_google_login_activated') == 1 || setting('is_facebook_login_activated') == 1 || setting('is_twitter_login_activated') == 1)))
    @push('css')
        <link type="text/css" rel="stylesheet" href="{{ static_asset('frontend/css/firebase-ui-auth.css') }}"/>
    @endpush
    @push('js')
        <script src="{{ static_asset('frontend/js/firebase-app.js') }}"></script>
        <script src="{{ static_asset('frontend/js/firebase-auth.js') }}"></script>
        <script src="{{ static_asset('frontend/js/firebase-ui-auth.js') }}"></script>
    @endpush
    @push('js')
        <script>
            const firebaseConfig = {
                apiKey: "{{ setting('api_key') }}",
                authDomain: "{{ setting('auth_domain') }}",
                projectId: "{{ setting('project_id') }}",
                storageBucket: "{{ setting('storage_bucket') }}",
                messagingSenderId: "{{ setting('messaging_sender_id') }}",
                appId: "{{ setting('app_id') }}",
                measurementId: "{{ setting('measurement_id') }}"
            };

            // Initialize Firebase
            firebase.initializeApp(firebaseConfig);

            var ui = new firebaseui.auth.AuthUI(firebase.auth());
            var uiConfig = {
                callbacks: {
                    signInSuccessWithAuthResult: function (authResult, redirectUrl) {
                        let response = authResult.additionalUserInfo.profile;
                        if (authResult.additionalUserInfo.providerId == 'facebook.com') {
                            var data = {
                                uid: authResult.user.uid,
                                name: response.name,
                                birthday: response.birthday,
                                gender: response.gender,
                                email: response.email,
                                image: response.picture.data.url,
                                phone: authResult.user.phoneNumber,
                                _token: '{{ csrf_token() }}',
                            };
                        } else if (authResult.additionalUserInfo.providerId == 'google.com') {
                            var data = {
                                uid: authResult.user.uid,
                                name: response.name,
                                email: response.email,
                                image: response.picture,
                                phone: authResult.user.phoneNumber,
                                _token: '{{ csrf_token() }}',
                            };
                        } else {
                            var data = {
                                uid: authResult.user.uid,
                                name: authResult.user.displayName,
                                email: authResult.user.email,
                                image: authResult.user.photoURL,
                                phone: authResult.user.phoneNumber,
                                _token: '{{ csrf_token() }}',
                            };
                        }

                        $.ajax({
                            url: "{{ route('social.login') }}",
                            type: 'POST',
                            data: data,
                            success: function (response) {
                                window.location.href = response.route;
                                toastr.success(response.success);
                            }
                        });
                        return true;
                    }
                },
                signInFlow: 'popup',
                signInSuccessUrl: '#',
                signInOptions: [
                        @if(setting('is_google_login_activated') == 1)
                    {
                        provider: firebase.auth.GoogleAuthProvider.PROVIDER_ID,
                        scopes: [
                            'https://www.googleapis.com/auth/contacts.readonly',
                            'https://www.googleapis.com/auth/user.birthday.read',
                            'https://www.googleapis.com/auth/user.gender.read',
                            'https://www.googleapis.com/auth/user.phonenumbers.read'
                        ],
                    },
                        @endif
                        @if(setting('is_facebook_login_activated') == 1)
                    {
                        provider: firebase.auth.FacebookAuthProvider.PROVIDER_ID,
                        scopes: [
                            'public_profile',
                            'email',
                            'user_likes',
                            'user_friends'
                        ],
                    },
                        @endif
                        @if(setting('is_twitter_login_activated') == 1)
                    {
                        provider: firebase.auth.TwitterAuthProvider.PROVIDER_ID,
                    }
                    @endif
                ]
            };
            ui.start('#firebaseui-auth-container', uiConfig);
        </script>
    @endpush
@endif
@push('js')
    @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
        <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async
                defer></script> 
        <script>
    var recaptchaWidget1, recaptchaWidget2;

    function onloadCallback() {
        recaptchaWidget1 = grecaptcha.render('recaptcha1', {
            'sitekey': '{{ setting('recaptcha_Site_key') }}',
            'callback': function(token) {
                document.querySelector('input[name="recaptcha1"]').value = token;
            }
        });

        recaptchaWidget2 = grecaptcha.render('recaptcha2', {
            'sitekey': '{{ setting('recaptcha_Site_key') }}',
            'callback': function(token) {
                document.querySelector('input[name="recaptcha2"]').value = token;
            }
        });
    }
</script>
    @endif
@push('js')
    <script>
        $(document).on('click', '.toggle-password', function () {
    const input = $(this).siblings('input');
    const type = input.attr('type') === 'password' ? 'text' : 'password';
    input.attr('type', type);
    $(this).toggleClass('fa-eye fa-eye-slash');
});
    </script>
@endpush
