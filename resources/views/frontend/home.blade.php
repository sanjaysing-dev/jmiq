@extends('frontend.layouts.master')
@section('title', __('home'))
@section('base.content')

    <!--====== Start Hero Area ======-->
   
    <!--====== End Hero Area ======-->
 
    @if(request()->is('/'))
    
    @include('frontend.layouts.header.'.$section['header'])
    @include('frontend.homePage.hero_area.'.$section['heroSection'])
@else
  
    @if(Auth::check() && Auth::user()->education == 'jobseeker')
  
        @include('frontend.layouts.header.headerjobseeker')
    @else
       @include('frontend.layouts.header.'.$section['header'])
    @include('frontend.homePage.hero_area.'.$section['heroSection'])
    @endif
@endif
    
    <div class="justmy-content">
        <div class="container container-1278">
            <div class="row">
                <div class="col-md-6">
                    <div class="justmy-aucontent">
      <h2 class="justmy-aucontenttitle"><span style="">Just My IQ For Students:</span><br>
      Empowering Student Potential Through Insightful Assessment</h2>
      <p>At Just My IQ, we specialize in delivering high-quality IQ and educational assessments that help schools, parents, and professionals understand how students think, learn, and grow. Our mission is simple: to unlock every learner’s full potential through accurate, science-backed evaluation tools.</p>
   </div>
    
      <a href="/student/sign-up" class="template-btn">
      Register Now
      </a>
  
                </div>
                <div class="col-md-6">
                 <img class="" src="public/frontend/img/Heroimg.png" alt="Hero Image" width="100%">
                </div>
            </div>
        </div>
   
   
</div>
</div>
</div>
</div>
<section class="whyussec">
    <div class="container container-1278">
        <div class="row">
            <div class="col-md-3">
                <div class="whyjushead">
                    <h3>Why to Appear for JMIQ August 2025</h3>
                </div>
            </div>
            <div class="col-md-9">
                <div class="whyustextr">
                    <h5>Assessment and IQ testing are not about labeling students—they are about unlocking potential. When used appropriately, they lead to more equitable, responsive, and effective education for all learners.</h5>
                    <p>Imagine a classroom where every child’s unique abilities are recognized from the start and each lesson is tailored to help them grow. Assessments (including IQ tests) give educators and parents a roadmap to student success, revealing where each student shines and where they may need extra support.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="whyussect">
    <div class="container container-1278">
        <div class="row">
            <div class="col-md-6">
                <div class="whyussect-title">
                    <h4 class="whyussect-heading-text"><span>1</span> Identify Strengths and Talents:</h4>
                <p class="whyussect-desc-text">Assessments (including IQ tests) highlight each student’s unique abilities, allowing parents and teachers to provide enrichment and challenges in the areas where the student excels. </p></div>
                
                 <div class="whyussect-title">
                    <h4 class="whyussect-heading-text"><span>2</span> Identify Learning Needs</h4>
                <p class="whyussect-desc-text">Assessments reveal where a student may struggle or have learning differences, allowing early interventions (extra help, tutoring, or special programs). This ensures every child gets the support they need to keep up and succeed. With clear test results, parents and teachers can tailor lessons to each student’s pace and style.</p></div>
                
                 <div class="whyussect-title">
                    <h4 class="whyussect-heading-text"><span>3</span> Boost Confidence and Motivation</h4>
                <p class="whyussect-desc-text">Regular assessments give students clear milestones. Seeing their own progress builds confidence and encourages a positive, goal-oriented mindset.</p></div>
                
                 <div class="whyussect-title">
                    <h4 class="whyussect-heading-text"><span>4</span> Track Progress and Goals</h4>
                <p class="whyussect-desc-text noned">Tests provide clear benchmarks for growth. For example, studies show that using test insights to guide teaching leads to better learning outcomes.</p></div>
            </div>
            <div class="col-md-6">
                <div class="circleimgg">
                    <img src="public/frontend/img/deliberate-practice.png" alt="">
                    <p>Mastery comes with consistently applying these steps.</p>
                </div>
                
            </div>
        </div>
    </div>
</section>
    @foreach($sections as $key=> $section)
        <!--====== Start Top Courses Section ======-->
        @if($section->section == 'top_courses')
            @include('frontend.homePage.top_course')
        @endif
        <!--====== End Top Courses Section ======-->

       {{--  @if($section->section == 'fun_fact')
            <!--====== Start Achievement Section ======-->
            @include('frontend.homePage.achievment', compact('section'))
            <!--====== End Achievement Section ======-->
        @endif  --}}
        <!--====== Start Course Subject Section ======-->
        @if($section->section == 'subject')
            @include('frontend.homePage.subject')
        @endif
        <!--====== End Course Subject Section ======-->

        <!--====== Start Pricing Section ======-->
{{--        @if($section->section == 'service_pricing')--}}
{{--            @include('frontend.homePage.pricing')--}}
{{--        @endif--}}
        <!--====== End Pricing Section ======-->

        <!--====== Start Success Story Section ======-->
        @if($section->section == 'success_story')
            @include('frontend.homePage.success')
        @endif
        <!--====== End Success Story Section ======-->

        <!--====== Start Counter Section ======-->
        @if($section->section == 'counter_section')
            @include('frontend.homePage.counter')
        @endif
        <!--====== End Counter Section ======-->

        <!--====== Start Our Instructor Section ======-->
        @if($section->section == 'instructors')
            @include('frontend.homePage.instructor')
        @endif
        <!--====== End Our Instructor Section ======-->

        <!--====== Start Lesson with Mentor Section ======-->
        @if($section->section == 'lesson_with_mentor')
            @include('frontend.homePage.lesson_with_mentor')
        @endif
        <!--====== End Lesson with Mentor Section ======-->

        <!--====== Start Recent Videos Section ======-->
        @if($section->section == 'video_slider')
            @include('frontend.homePage.video', compact('section'))
        @endif
        <!--====== End Recent Videos Section ======-->
        <!--====== Start Course Lesson Section ======-->
        @if($section->section == 'single_course')
            @include('frontend.homePage.single_course')
        @endif
        <!--====== End Course Lesson Section ======-->
        <!--====== Start Featured Course Section ======-->
        @if($section->section == 'featured_course')
            @include('frontend.homePage.featured_course')
        @endif
        <!--====== End Featured Course Section ======-->

        <!--====== Start Featured Blog Section ======-->
        @if($section->section == 'blog_news')
            @include('frontend.homePage.blog_news')
        @endif
        <!--====== End Featured Blog Section ======-->

        <!--====== start Student testimonial Section ======-->
        @if($section->section == 'testimonial')
            @include('frontend.homePage.testimonial')
        @endif
        <!--====== End Student testimonial Section ======-->

        <!--====== Start Become Instructor Section ======-->
        @if(!Auth::check() || auth()->user()->role_id == 3)
            @if($section->section == 'become_instructor')
                @include('frontend.homePage.become_instructor', compact('section'))
            @endif
        @endif
        <!--====== End Become Instructor Section ======-->

        <!--====== Start Brands Section ======-->
        @if($section->section == 'partner_logo')
            @include('frontend.homePage.partner', compact('section'))
        @endif
        <!--====== End Brands Section ======-->
    @endforeach

    @include('frontend.homePage.cta')

    @include('frontend.layouts.footer') 

@endsection

    @push('js') 
    <script>
    window.wishlistConfig = {
        url: "{{ route('add.remove.wishlist') }}",
        csrf: "{{ csrf_token() }}"
    };
</script>
    <script src="{{ static_asset('frontend/js/additional.js') }}"></script>
@endpush

