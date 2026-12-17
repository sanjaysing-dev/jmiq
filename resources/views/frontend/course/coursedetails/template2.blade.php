
@extends('frontend.layouts.master')
@section('title', $course->title)
@section('content')

<link rel="stylesheet" href="{{asset('public/frontend/css/coursetype/course-style.css')}}?v={{ setting('current_version') }}">
<section class="course-details-area p-b-50">
   <div class="course-details-header-wrapper _inner-banner p-t-60 p-b-95 p-t-md-40 p-b-md-50" 
     style="background-image: url('../public/frontend/img/inner-banner.jpg'); background-size: cover !important; background-repeat: no-repeat !important; background-position: center; background: #f2f6fd;">
     
  <div class="container posrell">
    
    <div class="row align-items-start">
      
      <!-- Left Column: col-lg-8 -->
      <div class="col-lg-8">
        <div class="course-details-header color-white contentbanner">
          <h2 class="title text-white">{!! $course->title !!}</h2>
          <p class="desc">{!! ($course->short_description) !!}</p>
        </div>

        <p class="mb-3 fw-semibold mt-3" style="font-size: 28px; color: #151414; filter: brightness(100%);">
          @if($course->payment_type === 'subscription' && !empty($course->subscription_prices))

          @elseif($course->payment_type === 'one_time' && !empty($course_price))
          Fee:
          <span style="color: #151414;">₹{{ $course_price }}/-</span>
          @if($is_discount)
          <span class="ms-2" style="color: #151414; font-size: 20px;">
            <strike>₹{{ $course->price }}</strike>
          </span>
          @endif
          @endif
        </p>

        @if(auth()->check() && auth()->user()->user_type == 'student')
        <div class="enroll-and-share d-flex d-lg-block gap-3 align-items-center">
          <div class="course-enroll cart_area d-flex align-items-center gap-4">
            @if($is_enrolled)
            <a href="{{ route('user.course.tab', $course->slug) }}" class="template-btn course-btn">
              {{__('go_to_course')}} <i class="fal fa-long-arrow-right"></i>
            </a>
            @else
            <a href="javascript:void(0)" class="course-btn template-btn added_to_cart {{ $is_added_to_cart ? '' : 'd-none' }}">
              {{__('added_to_cart')}}
            </a>
            @if($course->payment_type != 'subscription')
            <a href="javascript:void(0)" class="course-btn template-btn add_to_cart {{ $is_added_to_cart ? 'd-none' : '' }}"
               data-id="{{ $course->id }}" data-type="course" data-quantity="1" data-route="{{ route('add.cart') }}">
              {{__('enroll_now')}}
            </a>
             @endif
            @endif

            @include('components.frontend_loading_btn', ['class' => 'course-btn template-btn w-30'])
          </div>
        </div>

        @elseif(!auth()->check())
          @if($course->payment_type == 'one_time' && !empty($course_price))
        <div class="d-flex mt-3">
          <a href="/login" class="course-btn template-btn add_to_cart">
            {{ __('enroll_now') }}
          </a>
        </div>
          @endif
        @endif
      </div>

      <!-- Right Column: col-lg-4 -->
       
      @if(!empty($course->video_link))
      <div class="col-lg-4 justify-content-center align-items-start pt-3">
  <div class="video-wrapper" style="position: relative; width: 100%; cursor: pointer; max-width: 100%;">
    <video
      id="courseVideo"
      preload="none"
      controls
      style="width:100%; height:auto; display: block;"
      @if($course->video_icon) poster="{{ $course->video_icon }}" @endif
      data-src="{{ $course->video_link }}"
    >
      <source src="{{ asset($course->video_link) }}" type="video/mp4">
      Your browser does not support the video tag.
    </video>

    @if($course->video_icon)
      <div class="video-overlay" id="videoOverlay" style="position:absolute; inset:0; background:rgba(0,0,0,0.35); display:flex; align-items:center; justify-content:center; flex-direction:column; gap:8px;">
        <img src="{{ asset($course->video_icon) }}" alt="Video thumbnail" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; filter:brightness(0.65);">
        <div style="z-index:1; display:flex; flex-direction:column; align-items:center; gap:6px;">
          <div aria-label="Play" style="font-size:30px; color:#fff; background:rgba(0,0,0,0.6); border-radius:50%; width:80px; height:80px; line-height:80px; text-align:center;">
            &#9658;
          </div>
          <div style="color:#fff; font-size:14px;">Click to play</div>
        </div>
      </div>
    @endif

  </div>

  <p class="mt-2 fw-semibold fs-6" style="filter: brightness(100);color: #000 !important;">
    Watch video to know How and why to Register for {!! $course->title !!}
  </p>
</div>
@endif
    </div>
  </div>
</div>

   {{-- </div>
   </div>
   </div>
   </div> --}}
   <div class="container">
  <div class="row text-center info-card">
    
    <div class="col">      
        <div class="info-label" style="font-size: 14px;">Date</div>
        <div class="info-sub" style="font-size: 12px; line-height: normal;">
          {{ $course->date_course ? \Carbon\Carbon::parse($course->date_course)->format('F d, Y') : '' }}
        </div>
    </div>

    <div class="col">
      
    <div class="info-label" style="font-size: 14px;">
        Category
      </div>
      <div class="info-sub" style="font-size: 12px;
    line-height: normal;">{{$course->category->title}}</div>
    </div>
    <div class="col">      
        <div class="info-label" style="font-size: 14px;">Language</div>
        <div class="info-sub" style="font-size: 12px;line-height: normal;">
          {{ $course->language['id'] == $course->language_id ? $course->language['name'] : 'N/A' }}
        </div>
    </div>
    <div class="col">      
      <div class="info-label" style="font-size: 14px;">Duration</div>
        <div class="info-sub" style="font-size: 12px;line-height: normal;">{{$course->duration}}
      </div>
    </div>
    
    <div class="col">
      <div class="info-label _fsm" style="font-size: 14px;">Mode</div>
      <div class="info-sub">{{$course->mode}}</div>
    </div>
  </div>
</div>
<div class="container">
  <nav class="_custom-menu mb-3">
    <a href="#about" class="active">About</a>
    <a href="#course">Courses</a>
    <a href="#testimonial">Testimonials</a>
    <a href="#faq">Frequently Asked Questions</a>
  </nav>
</div>

   <div class="course-sec p-3 mt-5" id="about">
      <div class="container">
         <div class="course-details-info">
            
                  <div class="row">
                     <div class="col-md-8 fs-6">
                        {!!  $course->content ?? null  !!}
                   </br>
                        <div class="container">
  <!-- Skills Section -->
   @php
  $skills = [];
  if (!empty($course->skill)) {
      $skills = array_filter(array_map('trim', explode(',', $course->skill)));
  }
@endphp

@if(count($skills))
  <h5 class="fw-bold mb-3" style="font-family: sans-serif;
    font-size: 14px;
    line-height: 1.6;">Skills you'll gain</h5>
  <div class="d-flex flex-wrap gap-2 mb-5">
    @foreach($skills as $skill)
      <span class="badge1 bg-light text-dark border">{{ $skill }}</span>
    @endforeach
  </div>
@endif


  <!-- Details Section -->
   <h5 class="fw-bold mb-3" style="font-family: sans-serif;
    font-size: 14px;
    line-height: 1.6;">Details to know</h5>
  <div class="row" style="font-family: sans-serif;
    font-size: 12px;
    line-height: 1.6;">
    <div class="col-md-6 d-flex">
      <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" width="30" height="30" class="me-3" alt="LinkedIn">
      <div>
        <div class="fw-bold">Shareable certificate</div>
        <div class="text-muted">Add to your LinkedIn profile</div>
      </div>
    </div>
    <div class="col-md-6 d-flex mt-4 mt-md-0">
      <div class="me-3 fs-4">🧾</div>
      <div>
        <div class="fw-bold">Taught in English</div>
        <a href="#" class="text-primary text-decoration-none small">31 languages available</a>
      </div>
    </div>
  </div>
</div>
                     </div>
            @if($course->payment_type == 'subscription' && !empty($course->subscription_prices))
                     <div class="col-md-4 fs-6 _price">
                    
                     <div class="pricing-box">
        @php
            $plans = collect($course->subscription_prices)
                ->filter(fn($price) => !empty($price) && $price > 0);

            $labels = [
                'weekly'      => 'Weekly',
                'monthly'     => 'Monthly',
                'quarterly'   => 'Quarterly',
                'semi_yearly' => 'Semi-Yearly',
                'yearly'      => 'Yearly',
            ];
        @endphp

        @if($plans->count() > 0)
            <h6>
                Start your pack as low as
                <b>₹ {{ $plans->min() }}</b>
            </h6>

            <!-- call the simple function on change -->
            <select id="subscription-plan-select"
                    class="custom-select-box w-100 mb-3 p-3"
                    onchange="updatePrice(this)">
                @foreach($plans as $duration => $price)
                    <option value="{{ $duration }}" data-price="{{ $price }}"
                        {{ $loop->first ? 'selected' : '' }}>
                        {{ $labels[$duration] ?? ucfirst(str_replace('_',' ', $duration)) }}
                    </option>
                @endforeach
            </select>

            <div class="price" id="subscription-plan-price">₹ 0 /-</div>
       

    <form id="" action="{{ route('subscription.checkout') }}" method="post">
  @csrf
  <input type="hidden" name="id" value="{{ $course->id }}">
  <input type="hidden" name="type" value="course">
  <input type="hidden" name="quantity" value="1">
  <input type="hidden" id="subscription_value_input" name="subscription_value" value="">
    <input type="hidden" id="subscription_value" name="subscriptionval" value="">
   @if(auth()->check())
    @if(!$is_enrolled)
    <button type="submit" class="course-btn template-btn add_to_cart">Subscribe Now</button>
    @endif
</form>
@endif

 @if(auth()->check() && auth()->user()->user_type == 'student')
       
            @if($is_enrolled)
            <a href="{{ route('user.course.tab', $course->slug) }}" class="template-btn course-btn">
              {{__('go_to_course')}} <i class="fal fa-long-arrow-right"></i>
            </a>
            @else
           @if($course->payment_type != 'subscription')
            <a href="javascript:void(0)"
     id="submit-cart"
     class="course-btn template-btn add_to_cart {{ $is_added_to_cart ? 'd-none' : '' }}">
     {{ __('enroll_now') }}
  </a>
             @endif
              @endif
            @include('components.frontend_loading_btn', ['class' => 'course-btn template-btn w-30'])
          
        @elseif(!auth()->check())
      
          <a href="/login" class="template-btn course-btn text-center">
            {{ __('enroll_now') }}
          </a>
      
        @endif

</div>
   
        </div>
         @endif
    @endif
                  
            </div>
         </div>
      </div>
   </div>
   {{-- business-section-end --}}
{{-- four-image-row-start --}}
<div class="container py-5">
  <h3 class="text-center mb-5">Product – It includes</h3>
  <div class="row g-4">

    <!-- Card 1 -->
    <div class="col-md-3 col-sm-6">
      <div class="product-card-wrapper">
        <a href="#digital" class="product-link">
          <div class="product-card" style="background:url('{{ asset('public/frontend/360page/1.png') }}') center/cover;">
            
            <!-- Normal state content -->
            <div class="top-section">
              <div class="small-title">/ 01 product</div>
              <div class="product-title">Digital Resume</div>
            </div>
            <div class="product-icon"><i class="fas fa-file-alt"></i></div>

            <!-- Hover overlay -->
            <div class="product-overlay">
              <div class="overlay-text">
                <h4 class="_head">Stand Out. Get Hired.</h4>
                 Create a professional digital resume that highlights your skills, achievements, and potential to recruiters.
              </div>
              <div class="overlay-icon">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-3 col-sm-6">
      <div class="product-card-wrapper">
        <a href="#_skill" class="product-link">
          <div class="product-card" style="background:url('{{ asset('public/frontend/360page/2.png') }}') center/cover;">
            
            <!-- Normal state content -->
            <div class="top-section">
              <div class="small-title">/ 02 product</div>
              <div class="product-title">Career-Ready Skills</div>
            </div>
            <div class="product-icon"><i class="fas fa-chalkboard-teacher"></i></div>

            <!-- Hover overlay -->
            <div class="product-overlay">
              <div class="overlay-text">
                <h4 class="_head">Skills That Get You Hired</h4>
                Gain practical, job-focused skills to start your career with confidence and stand out from day one.
              </div>
              <div class="overlay-icon">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>

    

    <!-- Card 4 -->
    <div class="col-md-3 col-sm-6">
      <div class="product-card-wrapper">
        <a href="#score" class="product-link">
          <div class="product-card" style="background:url('{{ asset('public/frontend/360page/4.png') }}') center/cover;">
            
            <!-- Normal state content -->
            <div class="top-section">
              <div class="small-title">/ 03 product</div>
              <div class="product-title"> Industry & Technology Updates</div>
            </div>
            <div class="product-icon"><i class="fas fa-chart-line"></i></div>

            <!-- Hover overlay -->
            <div class="product-overlay">
              <div class="overlay-text">
                <h4 class="_head">Stay Ahead of the Curve</h4>
                Get the latest insights, trends, and innovations shaping businesses and careers worldwide.
              </div>
              <div class="overlay-icon">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    <!-- Card 3 -->
    <div class="col-md-3 col-sm-6">
      <div class="product-card-wrapper">
        <a href="#training" class="product-link">
          <div class="product-card" style="background:url('{{ asset('public/frontend/360page/3.png') }}') center/cover;">
            
            <!-- Normal state content -->
            <div class="top-section">
              <div class="small-title">/ 04 product</div>
              <div class="product-title">Communication & Language Training</div>
            </div>
            <div class="product-icon"><i class="fas fa-comments"></i></div>

            <!-- Hover overlay -->
            <div class="product-overlay">
              <div class="overlay-text">
                <h4 class="_head">Speak with Confidence, Succeed with Clarity </h4>
                Build fluency, boost confidence, and master workplace communication skills for a global career.
              </div>
              <div class="overlay-icon">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    

  </div>
</div>

{{-- four-image-row-end --}}

{{-- row column start --}}
<div class="container">
  <div class="resume-section row align-items-center" id="digital">
    <!-- Image Left -->
    <div class="col-md-6">
      <img src="{{asset('public/frontend/360page/1.png')}}" alt="Digital Resume">
    </div>
    <!-- Text Right -->
    <div class="col-md-6">
      <h2 class="resume-title">Digital Resume</h2>
      <p>
        Digital Resume by <strong>Just My IQ</strong> is a next-generation career tool that empowers jobseekers 
        to showcase verified skills, certifications, and achievements—helping them secure better career opportunities 
        faster and with greater confidence.
      </p>

      <h5>Key Features & Benefits</h5>
      <ul>
        <li>1. Stand out to employers - Showcase verified skills, certifications, and achievements.</li>
        <li>2. Speed up recruitment with clear & seamless communication with employers.</li>
        <li>3. Go beyond resumes with an online portfolio of skills, projects, and milestones with graphical view.</li>
        <li>4. Boost job opportunities with integrated video interviews & communication.</li>
        <li>5. Keep your profile dynamically updated with every new skill or achievement.</li>
      </ul>
    </div>
  </div>
</div>
{{-- row column end --}}


<div class="container my-5">
   
    <section>
  <h4 class="section-title mb-3">Digital Resume Templates</h4>

  <div class="resume-box">
    @if(count($reumeCount)>0)
    <button class="nav-arrow left" onclick="scrollSlider(-1)">&#10094;</button>
    @endif
    <div class="resume-slider" id="resumeSlider">
      @forelse($reumeCount as $index => $res)
        <div class="resume-card">
          <img src="{{ static_asset('public/images/' . $res->image) }}"
               alt="Resume {{ $index + 1 }}" class="resume-img" />
          <div class="overlay">
            <a href="#"
               data-bs-toggle="modal"
               data-type="{{ $res->type }}"
               data-url="{{ url('preview-resume/' . $res->type) }}"
               data-bs-target="#_resume_preview"
               class="btn btn-preview">Preview</a>
          </div>
        </div>
      @empty
        <div class="col-12 text-center"><p>No Resume Templates Found.</p></div>
      @endforelse
    </div>
    @if(count($reumeCount)>0)
    <button class="nav-arrow right" onclick="scrollSlider(1)">&#10095;</button>
    @endif
  </div>
</section>
</div>

<!-- Resume Preview Modal -->
<div class="modal fade" id="_resume_preview" tabindex="-1" aria-labelledby="resumePreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resumePreviewLabel">Resume Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="position: relative;">
                <div class="loader" style="display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">Loading...</div>
                <iframe id="iframeContent" style="width: 100%; height: 80vh; border: none;"></iframe>
            </div>
           
        </div>
    </div>
</div>

 


<div class="container py-5">

  <!-- Row 1 : Content Left, Image Right -->
  <div class="career-section row align-items-center" id="_skill">
    <div class="col-md-6">
      <h2 class="career-title">Career-Ready Skills</h2>
      <p>
        Career 360 keeps you equipped with job-ready skills, industry insights, and the latest technology updates—
        helping jobseekers gain a competitive edge. It bridges skill gaps, boosts confidence, and ensures candidates are 
        fully career-ready and highly employable in today’s competitive job market.
      </p>
      <h5>Features & Benefits</h5>
      <ul>
        <li>1. Builds career-ready skills demanded by top employers</li>
        <li>2. Increased employability with verified certifications and real experience</li>
        <li>3. Prepares learners for interviews, internships, and global job opportunities</li>
        <li>4. Provides confidence to handle workplace challenges effectively</li>
        <li>5. Keeps jobseeker future-ready with knowledge of the latest industry trends</li>
      </ul>
    </div>
    <div class="col-md-6">
      <img src="{{asset('public/frontend/360page/2.png')}}" alt="Skill Development">
    </div>
  </div>

  <!-- Row 2 : Image Left, Content Right -->
  <div class="career-section row align-items-center flex-md-row-reverse" id="training">
    <div class="col-md-6">
      <h2 class="career-title">Communication & Language Training</h2>
      <p>
        Strong communication skills and knowledge of multiple languages give jobseekers a powerful edge when applying 
        to MNCs. Career 360 helps build English proficiency, corporate communication, public speaking skills, and offers 
        foreign language training like French and Spanish to enhance global career opportunities.
      </p>
      <h5>Features & Benefits</h5>
      <ul>
        <li>1. Improves communication skills with English and foreign language proficiency for global careers.</li>
        <li>2. Builds confidence for interviews, public speaking, and workplace communication.</li>
        <li>3. Opens doors to international job opportunities and higher-paying roles.</li>
        <li>4. Enhances professional etiquette and cross-cultural communication skills.</li>
        <li>5. English proficiency for academics, careers, and global opportunities.</li>
      </ul>
    </div>
    <div class="col-md-6">
      <img src="{{asset('public/frontend/360page/3.png')}}" alt="Language Training">
    </div>
  </div>

  <!-- Row 3 : Content Left, Image Right -->
  <div class="career-section row align-items-center" id="score">
    <div class="col-md-6">
      <h2 class="career-title"> Industry & Technology Updates</h2>
      <p>
        The Global Employability Test by <strong>JustMyIQ.com</strong> allows jobseekers to self-assess their career 
        readiness and identify skill gaps. With the Global Employability Score Card, they can showcase verified skills 
        and career potential, while employers gain an instant, reliable snapshot of candidate strengths—making hiring 
        decisions faster and more effective.
      </p>
      <h5>Features & Benefits</h5>
      <ul>
        <li>1. Complete Career Readiness Check</li>
        <li>2. Identify Skill Gaps for better preparation of interviews</li>
        <li>3. Faster Hiring Decisions by employers</li>
        <li>4. Personalized Career Guidance based on result</li>
        <li>5. Competitive Edge from other candidates with a data-driven employability profile</li>
      </ul>
    </div>
    <div class="col-md-6">
      <img src="{{asset('public/frontend/360page/4.png')}}" alt="Employability Score Card">
    </div>
  </div>

</div>

{{-- remaining row col end --}}
   <div class="container my-5">
  <div class="_company-section row align-items-center">
    
    <!-- Left Text Content -->
    <div class="col-md-6 mb-4 mb-md-0">
      <h4>Smarter Choices Start Here.</h4>
      <p>From classrooms to careers, we help you understand how you think, learn, and work best.</p>
    </div>

    <!-- Right Logos -->
    <div class="col-md-6 ms-md-5" style="width: 400px;
    height: 180px;">
      <img src="{{asset('public/images/20250811161230_original__media_234.jpg')}}" alt="Petrobras" style="border-radius: 10px;">
    </div>

  </div>
</div>
 
{{-- business-section-end --}}
{{-- carrer section start --}}
 
{{-- carrer-section end --}}
   <div class="mt-0 course-sec">
   <div class="container">
      <div class="row">
         <!-- Left Side: Course Content -->
         <div class="col-lg-8">
            @if(!empty($course->description))
            <div class="card feature-sec mt-5">
                <div class="m-3">{!! $course->description !!}</div>
            </div>
            @endif

               <div class="d-flex mb-3 mt-4">
                  <div class="icon-box me-3">
                     <img src="https://img.icons8.com/ios-filled/50/graduation-cap.png" alt="Degree Icon"/>
                  </div>
                  <div>
                     <h5 class="mb-1" style="font-size: 14px;font-family: sans-serif;line-height: 1.6;">Build toward a degree</h5>
                     <p class="mb-1" style="font-size: 13px;">{!! $course->build_toward_content !!}</p>
                  </div>
               </div>
            </div>
         </div>

         <!-- Right Side: Login (Only for Guest) -->
         <div class="col-lg-4 login-m">
            {{-- @guest
            <div class="course-details-info mt-5">
               <div class="card feature-sec">
                  <div class="card-body">
                     <div class="form-title">
                        <h2>{{__('Log in to your Account') }}</h2>
                     </div>
                     <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="row">
                           <!-- Email -->
                           <div class="col-12">
                              <label for="email">{{__('email') }}<span class="text-danger">*</span></label>
                              <input type="email" class="form-control p-4" name="email" id="email" placeholder="{{ __('email') }}">
                              <p class="email_error text-danger">{{ $errors->first('email') }}</p>
                           </div>

                           <!-- Password -->
                           <div class="col-12 password-input">
                              <label for="password">{{ __('password') }}</label>
                              <div class="position-relative">
                                 <input type="password" class="form-control p-4 pr-5" name="password" id="password" placeholder="{{ __('enter_password') }}">
                                 <span class="fa fa-eye toggle-password position-absolute eye-icon"></span>
                              </div>
                           </div>

                           <!-- Remember -->
                           <div class="col-12 mt-2">
                              <div class="remember-password">
                                 <input type="checkbox" id="stayLoggedIn" checked name="remember">
                                 <label for="stayLoggedIn">{{__('stay_logged_in')}}</label>
                              </div>
                           </div>

                           <!-- reCAPTCHA -->
                           @if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
                           <div id="recaptcha1"></div>
                           <input type="hidden" name="recaptcha1" value="">
                           <p class="recaptcha_error text-danger">{{ $errors->first('recaptcha1') }}</p>
                           @endif

                           <!-- Submit -->
                           <div class="col-12 mt-3">
                              <button class="template-btn m-b-25 w-100" type="submit">{{__('login') }}</button>
                              @include('components.frontend_loading_btn',['class' => 'template-btn m-b-25'])
                           </div>

                           <!-- Links -->
                           <div class="col-12 text-center">
                              <p>{{__('forgot_password') }} <a href="{{ route('password.forgot') }}">{{__('password') }}?</a></p>
                              <p>{{__('new_user') }}? <a href="{{ route('student.sign_up') }}">{{__('create_an_account') }}</a></p>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
            @endguest --}}
         </div>
      </div>
   </div>
</div>


@foreach($coursedataall->sections as $section)
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="fw-bold mb-3" style="font-family: sans-serif; font-size: 22px; line-height: 1.6;">
                Course Lectures & Modules: {{ $section->title }}
            </h1>

            <!-- Lessons Section -->
            @if($section->lessons && count($section->lessons) > 0)
            <h3 class="fw-bold mb-2" style="font-family: sans-serif; font-size: 14px; line-height: 1.6;">
                Lessons
            </h3>
            @foreach($section->lessons as $lsn)
            <div class="accordion mb-2 custom-accordion" id="lessonAccordion_{{ $lsn->id }}">
                <div class="accordion-item border-0 border-bottom">
                    <h2 class="accordion-header" id="heading_lesson_{{ $lsn->id }}">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse_lesson_{{ $lsn->id }}"
                                aria-expanded="false"
                                aria-controls="collapse_lesson_{{ $lsn->id }}"
                                style="font-family: sans-serif; font-size: 14px; font-weight: 600; border: none; outline: none; box-shadow: none;">
                            <span class="faq-arrow"></span>
                            {{ $lsn->title }}
                        </button>
                    </h2>
                    <div id="collapse_lesson_{{ $lsn->id }}"
                         class="accordion-collapse collapse"
                         aria-labelledby="heading_lesson_{{ $lsn->id }}"
                         data-bs-parent="#lessonAccordion_{{ $lsn->id }}">
                        <div class="accordion-body pt-0 px-4 pb-4">
                            <div class="row align-items-start">
                                <div class="col-md-{{ !empty($lsn->image) ? '8' : '12' }}">
                                    <h6 class="fw-bold mb-2" style="font-family: sans-serif; font-size: 12px; line-height: 1.6;">
                                        Description
                                    </h6>
                                    <div class="rich-content" style="font-family: sans-serif; font-size: 12px; line-height: 1.6;">
                                        {!! $lsn->description !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @endif

        </div>
    </div>
</div>
@endforeach

<div class="container mt-5">
    
    <div class="accordion custom-accordion" id="tabDataAccordion">
        @forelse($tabdata as $index => $tab)
            @php
                $collapseId = 'collapse' . $tab->id;
                $isFirst = $index === 0;
            @endphp
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="heading{{ $tab->id }}">
                    <button class="accordion-button collapsed d-flex align-items-center gap-2 w-100 {{ $isFirst ? '' : 'collapsed' }}"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $collapseId }}"
                            aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                            aria-controls="{{ $collapseId }}"
                            style="font-family: sans-serif; font-size: 14px; font-weight: 600; border: none; outline: none; box-shadow: none;">
                        <span class="faq-arrow"></span>
                        <div class="w-100">
                            <div class="fw-bold" style="font-size: 18px;">{{ $tab->tab_name }}</div>
                            <div class="text-muted small">Module {{ $index + 1 }} • {{ $tab->title }}</div>
                        </div>
                    </button>
                </h2>
                <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}"
                     aria-labelledby="heading{{ $tab->id }}"
                     data-bs-parent="#tabDataAccordion">
                    <div class="accordion-body pt-0 px-4 pb-4">
                        <div class="rich-content" style="font-family: sans-serif; font-size: 12px; line-height: 1.6;">
                            {!! $tab->description !!}
                        </div>
                    </div>
                </div>
            </div>
        @empty
          
        @endforelse
    </div>
</div>

 
   @if(!empty($testimonials) && count($testimonials) > 0)
<div class="container" id="testimonial">
    <h3 class="mb-4 m-t-100" style="font-size: 22px; font-family: sans-serif; line-height: 1.6;">
        Why people choose JMIQ for their career
    </h3>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner d-flex align-items-center">
            @foreach($testimonials as $testimonial)
            <div class="carousel-item @if($loop->first) active @endif">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <img src="{{ getFileLink('500x400', $testimonial->image) }}"
                             alt="{{ $testimonial->testimonial_name ?: $testimonial->name }}"
                             style="border-radius: 10px;">
                    </div>
                    <div class="col-md-6">
                        <p class="quote">{{ $testimonial->lang_description }}</p>
                        <p class="name mb-0">{{ $testimonial->lang_name }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>

        <div class="carousel-indicators">
            @foreach($testimonials as $index => $testimonial)
            <button type="button"
                    data-bs-target="#testimonialCarousel"
                    data-bs-slide-to="{{ $index }}"
                    class="@if($loop->first) active @endif"
                    @if($loop->first) aria-current="true" @endif
                    aria-label="Slide {{ $index + 1 }}">
            </button>
            @endforeach
        </div>
    </div>
</div>
@endif

   
   @if(setting('hide_faq_from_course_details') != '1' && !empty($faqs) && count($faqs) > 0)
<div class="p-3 mt-5" id="faq">
    <div class="container">
        <div class="course-details-info">
            <div class="row">
                <div class="col-8 _faq-8">
                    <div class="card feature-sec">
                        <div class="card-body">
                            <div class="faq-tab m-b-55 m-b-lg-35">
                                <h3 class="title">{{ __('frequently_asked_questions') }}</h3>
                                <div class="accordion accordion-flush" id="faqAccordion">
                                    @foreach($faqs as $key => $faq)
                                        <div class="accordion-item border-0 border-bottom">
                                            <div class="accordion-header" id="heading{{ $key }}">
                                                <button class="accordion-button d-flex align-items-center gap-2 {{ $key == 0 ? '' : 'collapsed' }}"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#collapse{{ $key }}"
                                                        aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                                        aria-controls="collapse{{ $key }}"
                                                        style="font-family: sans-serif; font-size: 14px; font-weight: 600;">
                                                    <span class="faq-arrow"></span>
                                                    {{ $faq->question }}
                                                </button>
                                            </div>
                                            <div id="collapse{{ $key }}"
                                                 class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                                 aria-labelledby="heading{{ $key }}"
                                                 data-bs-parent="#faqAccordion">
                                                <div class="accordion-body">
                                                    {!! $faq->answer !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="col-4 _faq-4">
                    <div class="card feature-sec">
                        <div class="card-body">
                            <div class="container help-box">
                                <div class="mb-2">
                                    <!-- icon -->
                                    <span class="help-heading">More questions</span>
                                </div>
                                <div>
                                    <a href="https://dev.justmyiq.com/page/learn-more" class="help-link" target="_blank">Visit the learner help center</a>
                                </div>
                                <hr>
                                <div class="subtext">
                                    Financial aid available, <a href="https://dev.justmyiq.com/page/learn-more" target="_blank">learn more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Right Column --}}
            </div>
        </div>
    </div>
</div>
@endif


   </div>
   
   </div>
   </div>
   
</section>
<input type="hidden" class="text_copied" value="{{ __('text_copied') }}">
<input type="hidden" class="text_copied_fail" value="{{ __('text_copied_fail') }}">
<!--====== End Course Details Area ======-->
{{--  
<section class="about_us pt_120 xs_pt_80 pb_120 xs_pb_80">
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
                  Sed et viverra leo in pellentesque varius. 
               </p>
               <p>Aliquet suspendisse elementum feugiat sit vel
                  scelerisque. Pellentesque elit purus vel viverra rhoncus. Tempus eget dolor feugiat
                  porttitor. Et gravida tortor vel venenatis varius odio vivamus. Quam sed egestas amet vel.
                  Sed et viverra leo in pellentesque varius. 
               </p>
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
                     We are committed to learn
                  </p>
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
                     We are committed to learn
                  </p>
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
                     We are committed to learn
                  </p>
               </div>
            </div>
         </div>
      </div>
      <div class="feature-shape21">
         <img src="../public/images/feature-shape21.png" alt="shape">
      </div>
   </div>
</section>
--}}
@if($hasEnrolled)
      <div class="container">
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

@endif
@if(setting('disable_related_course_from_course_details') !='1' && count($related_courses) > 0)
<!--====== Start Related Course ======-->
<section class="related-courses-section color-bg-off-white p-t-70 p-b-50 p-t-sm-50 p-b-sm-20 p-4 pb-0">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-6">
            <div class="common-heading text-center m-b-40">
               <h3>{{__('related_course')}}</h3>
            </div>
         </div>
      </div>
      <div class="_course-items-wrap">
         <div class="row course-items-v3 course-slider"
            dir="{{ systemLanguage() ? systemLanguage()->text_direction : 'ltr' }}">
            @foreach($related_courses as $key => $course)
            @include('frontend.course.component',['col' => 'col-lg-4'])
            @endforeach
         </div>
         @if(!$related_courses->nextPageUrl())
         <div class="text-center">
            <a class="template-btn _see_more"
               href="{{ route('courses',['category_ids' => $course->category_id]) }}">{{__('see_more')}}</a>
         </div>
         @endif
      </div>
   </div>
</section>
@endif
@endsection
@push('js')
@if(setting('is_recaptcha_activated') && setting('recaptcha_Site_key') && setting('recaptcha_secret'))
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async
   defer></script> 
<script>
   var recaptchaWidget1, recaptchaWidget2;

function onloadCallback() {
    // First widget
    var el1 = document.getElementById('recaptcha1');
    if (el1) {
        recaptchaWidget1 = grecaptcha.render(el1, {
            'sitekey': '{{ setting('recaptcha_Site_key') }}',
            'callback': function(token) {
                document.querySelector('input[name="recaptcha1"]').value = token;
            }
        });
    }

    // Second widget
    var el2 = document.getElementById('recaptcha2');
    if (el2) {
        recaptchaWidget2 = grecaptcha.render(el2, {
            'sitekey': '{{ setting('recaptcha_Site_key') }}',
            'callback': function(token) {
                document.querySelector('input[name="recaptcha2"]').value = token;
            }
        });
    }
}

</script>
@endif
@endpush
@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/star-rating-svg.css') }}">
@endpush
@push('js')
<script src="{{ asset('frontend/js/jquery.star-rating-svg.js') }}"></script>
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

<script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>

<script>
function scrollSlider(direction) {
    let slider = document.getElementById('resumeSlider');
    let card = slider.querySelector('.resume-card');
    if (card) {
        let scrollAmount = card.offsetWidth + 20; // card width + gap
        slider.scrollBy({
            left: direction * scrollAmount,
            behavior: 'smooth'
        });
    }
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const iframeModal = document.getElementById('_resume_preview');
    const loader = document.querySelector('.loader');
    
    if (iframeModal) {
    iframeModal.addEventListener('show.bs.modal', function (event) {
        loader.style.display = 'block';
        const button = event.relatedTarget;
        const type  = button.getAttribute('data-type');
    @if(Auth::user())
        const share_url = "{{ url('resume/preview/' . Auth::user()->id) }}" + '/' + type;
    @else
        const share_url = "";
    @endif
const url = button.getAttribute('data-url');


        // ✅ set iframe
        const iframe = document.getElementById('iframeContent');
        iframe.style.display = 'none';
        iframe.src = url;
        iframe.onload = function () {
            loader.style.display = 'none';
            iframe.style.display = 'block';
        };
    });
  
    iframeModal.addEventListener('hidden.bs.modal', function () {
        const iframe = document.getElementById('iframeContent'); // fix: wrong id used
        iframe.src = '';
    });
  }
});


window.addEventListener('message', function (event) {
    if (event.data.action === 'closeModal') {
        $('#_resume_preview').modal('hide');
    }
});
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
<link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/firebase-ui-auth.css') }}"/>
@endpush
@push('js')
<script src="{{ asset('frontend/js/firebase-app.js') }}"></script>
<script src="{{ asset('frontend/js/firebase-auth.js') }}"></script>
<script src="{{ asset('frontend/js/firebase-ui-auth.js') }}"></script>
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
<script>
   $(document).on('click', '.toggle-password', function () {
   const input = $(this).siblings('input');
   const type = input.attr('type') === 'password' ? 'text' : 'password';
   input.attr('type', type);
   $(this).toggleClass('fa-eye fa-eye-slash');
   });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isEnrolled = document.getElementById('user-enrolled-flag');
        const section = document.getElementById('curriculum-section');
        const warning = document.getElementById('purchase-warning');

        if (isEnrolled) {
            section.style.display = 'block';
            if (warning) warning.style.display = 'none';
        } else {
          if(section){
            section.style.display = 'none';
            if (warning) warning.style.display = 'block';
          }
        }
    });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const video = document.getElementById('courseVideo');
    const overlay = document.getElementById('videoOverlay');

    // Lazy-load the video src (if you are deferring load)
    if (video && video.dataset.src) {
      const source = video.querySelector('source');
      if (source && !source.src) {
        source.src = video.dataset.src;
        video.load();
      }
    }

    const playVideo = () => {
      if (overlay) overlay.style.display = 'none';
      video.play().catch(e => {
        // Autoplay might be blocked; user can use controls
        console.warn('Playback prevented:', e);
      });
    };

    if (overlay) {
      overlay.addEventListener('click', playVideo);
      video.addEventListener('play', () => {
        if (overlay) overlay.style.display = 'none';
      });
      video.addEventListener('ended', () => {
        if (overlay) overlay.style.display = '';
      });
    }
  });
</script>

<script>
  // simple, safe updater
  function parsePrice(raw) {
    if (raw == null) return NaN;
    const cleaned = String(raw).replace(/[^\d.]/g, '');
    return Number(cleaned);
  }

  function formatINR(n) {
    if (!isFinite(n)) return '₹ 0 /-';
    return new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(n) + ' /-';
  }

  function updatePrice(selectEl) {
    try {
      var option = selectEl.options[selectEl.selectedIndex];
      var raw = option ? option.getAttribute('data-price') : null;
      var price = parsePrice(raw ?? option?.value);

      // update price display
      var priceDiv = document.getElementById('subscription-plan-price');
      if (priceDiv) {
        priceDiv.innerText = formatINR(price);
      }

      // update Add to Cart button attributes
      if (option) {
      var valueInput = document.getElementById('subscription_value_input');
       var valueprice = document.getElementById('subscription_value');

      if (valueInput) valueInput.value = option.value; 
       if (valueprice) valueprice.value = price; 
    
    }
    } catch (e) {
      console.error('updatePrice error:', e);
    }
  }

  // Initialize on DOMContentLoaded so initial selected option shows correct price
  document.addEventListener('DOMContentLoaded', function () {
    var sel = document.getElementById('subscription-plan-select');
    if (sel) {
      updatePrice(sel);
      sel.addEventListener('change', function () {
        updatePrice(sel);
      });
    }
  });
</script>

@endpush