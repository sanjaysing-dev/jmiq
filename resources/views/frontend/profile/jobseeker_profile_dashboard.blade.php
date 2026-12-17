@extends('frontend.layouts.master')
<link rel="stylesheet" href="{{ static_asset('frontend/css/joobseeker-dashbord.css') }}?v={{ time() }}">
@section('title', __('profile_dashboard'))
@section('content')
<?php use Illuminate\Support\Facades\Auth; ?>

@php
 $checktempltehistory = App\Models\Checkusertemplatehistory::where('user_id', auth()->id())
                     ->orderBy('id', 'desc')
                        ->first();
@endphp


<div class="container py-4 career-dashboard">
  <!-- Header -->

  <!-- PAGE 1 -->
  <div id="page1">
    <div class="row g-4">
      <!-- Left -->
      <div class="col-lg-8">
        <!-- Notifications -->
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-light fw-bold">
            <i class="fas fa-bell text-primary me-2"></i>{{ __('Notifications') }}
          </div>
          <ul class="list-group list-group-flush">
            @forelse($notifications ?? [] as $notify)
              <li class="list-group-item {{ strtolower($notify->status) == 'unread' ? 'bg-light-blue' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h6 class="mb-1 fw-semibold _title" style="cursor: pointer;">{{ $notify->title ?? '' }}</h6>
                    <div class="mb-1 text-muted _description" style="display:none;">
                        {!! $notify->description ?? '' !!}
                    </div>

                  </div>
                  <small class="badge bg-light text-dark ms-3" style="color: #0d6efd !important;">{{ ucfirst($notify->status ?? '') }}</small>
                </div>
              </li>
            @empty
              <li class="list-group-item text-muted text-center">
                {{ __('No notifications available') }}
              </li>
            @endforelse

          </ul>
            @if(isset($notifications) && $notifications->count() > 0)
          <div class="text-center mt-3">
            <a href="{{ url('jobseeker-notifications') }}" class="btn btn-primary">
              {{ __('View All') }}
            </a>
          </div>
        @endif
         </br>
        </div>

        <!-- Quick Actions -->
       <div class="d-flex flex-wrap gap-3 mb-4">
    @if(isset($checktempltehistory->id))
        <a class="card cd-card-box flex-fill shadow-sm text-decoration-none text-dark"
           href="{{ url('resume-view/' . $checktempltehistory->template_type) }}"
           target="_blank">
            <i class="fas fa-file-alt fa-2x mb-2"></i> My Resume
        </a>
    @else
        <a class="card cd-card-box flex-fill shadow-sm text-decoration-none text-dark"
           href="{{ url('resume-view/template2') }}"
           target="_blank">
            <i class="fas fa-file-alt fa-2x mb-2"></i> My Resume
        </a>
    @endif
          <!-- <a href="{{ url('resume-template') }}" class="card cd-card-box flex-fill shadow-sm text-decoration-none text-dark" target="_blank">
            <i class="fas fa-file-alt fa-2x mb-2"></i>{{ __('My Resume') }}
          </a> -->
          <a href="{{ route('all-course-info') }}" class="card cd-card-box flex-fill shadow-sm text-decoration-none text-dark">
            <i class="fas fa-shopping-cart fa-2x mb-2"></i>{{ __('Purchased Courses') }}
          </a>
          <a href="{{ route('jobs.application') }}" class="card cd-card-box flex-fill shadow-sm text-decoration-none text-dark">
            <i class="fas fa-video fa-2x mb-2"></i>{{ __('Upcoming Interviews') }} <span class="badge">{{ $totinterview }}</span>
          </a>
          <a href="{{ route('course.wishlist') }}" class="card cd-card-box flex-fill shadow-sm text-decoration-none text-dark">
            <i class="fas fa-heart fa-2x mb-2"></i>{{ __('Wishlist') }}
          </a>
        </div>

        <!-- Jobs -->
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-light fw-bold">
            <i class="fas fa-briefcase me-2 text-primary"></i>{{ __('Jobs') }}
          </div>
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead class="table-light">
                <tr><th>{{ __('Title') }}</th><th>{{ __('Location') }}</th><th>{{ __('Company') }}</th></tr>
              </thead>
              <tbody>
                @forelse($jobpostData ?? [] as $job)
                  <tr>
                    <td><a href="{{ route('all-jobs-list.show', $job->id) }}" class="_link">{{ $job->title ?? '--' }}</a></td>
                    <td><a href="{{ route('all-jobs-list.show', $job->id) }}" class="_link">{{ $job->location ?? '--' }}</a></td>
                    <td><a href="{{ route('all-jobs-list.show', $job->id) }}" class="_link">{{ $job->company_name ?? '--' }}</a></td>
                  </tr>
                @empty
                  <tr><td colspan="3" class="text-center text-muted">{{ __('No jobs available') }}</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <!-- Career 360 -->
        <div class="card shadow-sm">
          <div class="card-header bg-light fw-bold">
            <i class="fas fa-graduation-cap me-2 text-primary"></i>Career 360
          </div>
          <div class="card-body">
            <!-- Resume Templates Slider -->
            <p class="fw-semibold">{{ __('Resume Templates') }}</p>
            <div class="resume-wrapper mb-4">
              <div class="resume-slider d-flex" id="resumeSlider">
                @forelse($reumedata as $index => $res)
                  <div class="resume-card me-3">
                    <img src="{{ static_asset('public/images/' . $res->image) }}" alt="Resume {{ $index + 1 }}">
                    <div class="overlay">
                      <a href="javascript:void(0)"
                         data-bs-toggle="modal"
                         data-type="{{ $res->type }}"
                         data-url="{{ url('preview-resume/'.$res->type) }}"
                         data-bs-target="#_resume_preview"
                         class="btn btn-light btn-sm fw-bold">
                         {{ __('Preview') }}
                      </a>
                    </div>
                  </div>
                @empty
                  <div class="text-center w-100">
                    <p class="text-muted">{{ __('No Resume Templates Found.') }}</p>
                  </div>
                @endforelse
              </div>
              @if(count($reumedata) > 0)
                <div class="nav-arrowsall d-flex justify-content-between mt-2">
                  <button class="btn btn-light btn-sm" onclick="scrollSlider(-1)">&#10094;</button>
                  <button class="btn btn-light btn-sm" onclick="scrollSlider(1)">&#10095;</button>
                </div>
              @endif
            </div>

            <!-- Skill Development Slider -->
            <p class="fw-semibold">{{ __('Skill Development') }}</p>
            <div class="resume-wrapper mb-2">
              <div class="resume-slider d-flex" id="skillSlider">
                @forelse($skillsdevelop ?? [] as $skill)
                  @php
                    preg_match('/vimeo\.com\/(\d+)/', $skill->video_url, $matches);
                    $vimeoId = $matches[1] ?? null;
                  @endphp
                  <div class="resume-card me-3 position-relative">
                    <!-- Vimeo Video -->
                    <div class="ratio ratio-16x9">
                      @php
                      // Vimeo ID
                      preg_match('/vimeo\.com\/(\d+)/', $skill->video_url, $matches);
                      $vimeoId = $matches[1] ?? null;

                      // YouTube ID
                      $youtubeId = null;
                      if ($skill->video_type === 'youtube') {
                          if (preg_match('/(?:v=|\/shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $skill->video_url, $ytMatches)) {
                              $youtubeId = $ytMatches[1];
                          }
                      }
                      @endphp

                      @if($skill->video_type === 'vimeo' && $vimeoId || $skill->video_type === 'upload')
                          {{-- Vimeo Thumbnail (still using iframe preview) --}}
                          <div class="video-thumb">
                              <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=1&title=0&byline=0&portrait=0"
                                      frameborder="0"
                                      allow="autoplay; fullscreen"
                                      allowfullscreen
                                      style="width: 100%; height: 100%; pointer-events: auto;">
                              </iframe>
                          </div>
                      @elseif($skill->video_type === 'youtube' && $youtubeId)
                          {{-- YouTube Thumbnail --}}
                          <div class="video-thumb position-relative" style="cursor: pointer;">
                              <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                  alt="YouTube Thumbnail"
                                  style="width: 100%; height: auto; display: block;">

                              {{-- Play Icon Overlay --}}
                              <div class="position-absolute top-50 start-50 translate-middle"
                                  style="font-size: 3rem; color: white; text-shadow: 0 0 10px rgba(0,0,0,0.7);">
                                  <i class="fas fa-play-circle"></i>
                              </div>
                          </div>
                      @endif
                    </div>

                    <!-- Transparent overlay link (click anywhere opens new tab) -->
                    <a href="{{ url('skill-development-details/' . $skill->slug) }}"
                      target="_blank"
                      class="overlay-link"></a>

                    <!-- Title -->
                    <div class="skill-title">
                      {{ $skill->title ?? '' }}
                    </div>
                  </div>


                @empty
                  <div class="text-center w-100">
                    <p class="text-muted">{{ __('No Skill Development Lectures Found.') }}</p>
                  </div>
                @endforelse
              </div>
              @if(isset($skillsdevelop) && count($skillsdevelop) > 0)
               <div class="nav-arrowsall">
                <button onclick="scrollSkill(-1)">&#10094;</button>
               <button onclick="scrollSkill(1)">&#10095;</button>
               </div>

              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Right -->
      <div class="col-lg-4">
        <!-- Profile -->
        <div class="card shadow-sm mb-4">
  <div class="card-body d-flex gap-3 align-items-center">
    <!-- Profile Picture -->
    <div class="cd-profile-pic overflow-hidden d-flex align-items-center justify-content-center"
         style="width: 70px; height: 70px; border-radius: 50%; background:#f1f3f5;">
      <img src="{{ $profile_image }}"
           alt="{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}"
           class="img-fluid w-100 h-100"
           style="object-fit: cover;">
    </div>

    <!-- User Info -->
    <div>
      <h6 class="mb-0 fw-bold">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h6>
      <small class="text-muted d-block">{{ __('Jobseeker') }}</small>

      <p class="mt-2 mb-1">
        <i class="fas fa-envelope me-1 text-primary"></i> {{ Auth::user()->email }}
      </p>
      <p class="mb-1" id="step2">
        <i class="fas fa-phone me-1 text-success rotate-phone"></i>
        +{{ Auth::user()->country->phonecode ?? ''}} {{ Auth::user()->phone ?? '--' }}
      </p>
      <p class="mb-0">
        <i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ Auth::user()->address ?? '--' }}
      </p>
        <a href="{{ route('edit.profile') }}"
         class="edit-profile ms-auto align-self-start">{{__('edit') }}</a>
    </div>
  </div>
</div>


        <!-- Balance -->
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-semibold">{{ __('Available Balance') }}</span>
              <span class="badge bg-success fs-6" id="balance">{{ $balance ?? 0 }}</span>
            </div>
            <a class="btn btn-sm btn-outline-primary mt-2 w-100" href="{{ route('wallet') }}">
              <i class="fas fa-plus-circle me-1"></i>{{ __('Add Balance') }}
            </a>
          </div>
        </div>

        <div class="card shadow-sm mb-4">
  <div class="card-header bg-light fw-bold">
    <i class="fas fa-compass me-2 text-primary"></i>{{ __('Personal Tutoring') }}
  </div>
  <div class="list-group list-group-flush">

        <a href="{{ url('upcoming-lecture') }}"
           class="list-group-item list-group-item-action d-flex align-items-center">
          <span>Personal Tutoring</span>
          <i class="fas fa-arrow-right ms-auto text-muted small"></i>
        </a>

  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header bg-light fw-bold">
    <i class="fas fa-compass me-2 text-primary"></i>{{ __('Job Application History') }} 
  </div>
  <div class="list-group list-group-flush">

        <a href="{{ url('job-application') }}"
           class="list-group-item list-group-item-action d-flex align-items-center">
          <span>Job Application & Interview</span>  <span class="badge">{{ $totinterview }}</span>
          <i class="fas fa-arrow-right ms-auto text-muted small"></i>
        </a>

  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header bg-light fw-bold" id="step3">
    <i class="fas fa-compass me-2 text-primary"></i>{{ __('Ask Expert') }}
  </div>
  <div class="list-group list-group-flush">

        <a href="{{ url('/ask-expert/jobseeker') }}"
           class="list-group-item list-group-item-action d-flex align-items-center">
          <span>Ask Expert</span>
          <i class="fas fa-arrow-right ms-auto text-muted small"></i>
        </a>

  </div>
</div>

        @php

        $mid360 =  App\Models\Course::where('title', 'Career 360')->first();
    $hasSubscription360 = false;
if($mid360) {
    $hasSubscription360 = hasActiveCourseAccess($mid360->id);
}
    $menuItems = [
        ['label' => '🧾 Graphical Digital Resume with Video Introduction', 'url' => 'resume-template'],
        ['label' => '📹 Video Interview Module <span class="badge bg-primary ms-2">'. $totinterview .'</span>', 'url' => 'interview-list'],
        ['label' => '🎓 Skill Development Courses (Pre-recorded)', 'url' => 'skill-development'],
        ['label' => '🗣 Language Training', 'url' => 'career-language-training'],
       ['label' => '📝 Monthly Online Employability Test', 'url' => route('assigned-test', ['id' => $mid360->id, 'source' => 'career'])],
    ];
@endphp
<!-- Career 360 Links -->
<div class="card shadow-sm mb-4">
  <div class="card-header bg-light fw-bold" id="step4">
    <i class="fas fa-compass me-2 text-primary"></i>{{ __('Career 360 Features') }}
  </div>
  <div class="list-group list-group-flush">
    @foreach($menuItems as $item)
      @if($hasSubscription360)
        <a href="{{ url($item['url']) }}"
           class="list-group-item list-group-item-action d-flex align-items-center {{ Request::is($item['url']) ? 'active' : '' }}">
         <span>{!! $item['label'] !!}</span>
          <i class="fas fa-arrow-right ms-auto text-muted small"></i>
        </a>
      @else
        <a href="{{ route('course.details','career-360') }}"
           class="list-group-item list-group-item-action d-flex align-items-center text-muted"
           title="Upgrade to unlock">
        <span>{!! $item['label'] !!}</span>
          <i class="fas fa-lock ms-auto text-secondary small"></i>
        </a>
      @endif
    @endforeach
  </div>
</div>

              @php

    $mid =  App\Models\Course::where('title', 'Achieve 360°')->first();
    $hasSubscription = false;
if ($mid) {
    $hasSubscription = hasActiveCourseAccess($mid->id);
}
                 $menuItemsac = [
                    ['label' => '➕ Add Marks', 'url' => 'marks'],
                    ['label' => '📊 Graphical Digital Report Card', 'url' => 'graphic-report-card'],
                    ['label' => '🎥 Online Lecture Delivery (Pre-recorded)', 'url' => 'prerecord-lecture'],
                    ['label' => '🗣 Language Training', 'url' => 'language-tranning'],
                    ['label' => '📝 Quarterly Academic Assessment Tests', 'url' => route('assigned-test', ['id' => $mid->id, 'source' => 'achieve'])],
                    ['label' => '🧠 Expert Guidance Engine', 'url' => route('expert.guidance.engine', auth()->user()->id)],
                ];

            @endphp

            <div class="card shadow-sm mb-4">
  <div class="card-header bg-light fw-bold" id="step5">
    <i class="fas fa-compass me-2 text-primary"></i>{{ __('Achieve  360 Features') }}
  </div>
  <div class="list-group list-group-flush">
    @foreach($menuItemsac as $item)
      @if($hasSubscription)
        <a href="{{ url($item['url']) }}"
           class="list-group-item list-group-item-action d-flex align-items-center {{ Request::is($item['url']) ? 'active' : '' }}">
          <span>{{ $item['label'] }}</span>
          <i class="fas fa-arrow-right ms-auto text-muted small"></i>
        </a>
      @else
        <a href="{{ route('course.details','achieve-360') }}"
           class="list-group-item list-group-item-action d-flex align-items-center text-muted"
           title="Upgrade to unlock">
          <span>{{ $item['label'] }}</span>
          <i class="fas fa-lock ms-auto text-secondary small"></i>
        </a>
      @endif
    @endforeach
  </div>
</div>



        <!-- Interviews -->
        <div class="card shadow-sm">
  <div class="card-header bg-light fw-bold">
    <i class="fas fa-video me-2 text-primary"></i>{{ __('Upcoming Interviews') }} 
  </div>
  <div class="card-body">
    @if(isset($applicationsInterview) && $applicationsInterview->count() > 0)
      <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>{{ __('Job Title') }}</th>
              <th>{{ __('Mode') }}</th>
            </tr>
          </thead>
          <tbody>
           
            @foreach($applicationsInterview as $index => $application)
             
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ optional($application->job)->title ?? 'N/A' }}</td>
               <td>
    <span>
        {{ \Illuminate\Support\Str::of($application->interview_type)->replace('_', ' ')->title() }}
    </span>
    <br>
    {{ \Carbon\Carbon::parse($application->interview_time)->format('d F Y h:i A') }}
</td>


              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <p class="text-muted mb-0">{{ __('No upcoming interviews') }}</p>
    @endif
     </div>
        </div>
      </div>
    </div>
    <!-- Next -->
  </div>
  <!-- PAGE 2 -->
  <div id="page2">
    <!-- Language Lectures -->
    <div class="card shadow-sm mb-4 mt-5">
      <div class="card-header bg-light fw-bold">
        <i class="fas fa-language me-2 text-primary"></i>{{ __('Language Lectures') }}
      </div>
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-start gap-3">
          @forelse($carLanTranning ?? [] as $skill)
            @php
              preg_match('/vimeo\.com\/(\d+)/', $skill->video_path, $matches);
              $vimeoId = $matches[1] ?? null;
              $detailUrl = url('career-language-training/' . $skill->slug);
            @endphp

            <div class="flex-fill" style="max-width: 250px; min-width: 220px;">
              <div class="course-item course-progress w-100 position-relative">

                <div class="ratio ratio-16x9">
                  @if($vimeoId)
                    <!-- Vimeo -->
                    <!-- <iframe
                      src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=1&title=0&byline=0&portrait=0&badge=0&pip=0&dnt=1"
                      frameborder="0"
                      allow="autoplay; fullscreen"
                      allowfullscreen>
                    </iframe> -->
                  @endif
                        @php
                            // Vimeo ID
                            preg_match('/vimeo\.com\/(\d+)/', $skill->video_path, $matches);
                            $vimeoId = $matches[1] ?? null;

                            // YouTube ID
                            $youtubeId = null;
                            if ($skill->video_type === 'youtube') {
                                if (preg_match('/(?:v=|\/shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $skill->video_path, $ytMatches)) {
                                    $youtubeId = $ytMatches[1];
                                }
                            }
                        @endphp

                        @if(($skill->video_type === 'vimeo' || $skill->video_type === 'upload') && $vimeoId)
                            {{-- Vimeo / Uploaded Video Preview --}}
                            <div>
                                <iframe
                                    src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=0"
                                    frameborder="0"
                                    allow="autoplay; fullscreen"
                                    allowfullscreen
                                    style="width: 100%; height: 100%; pointer-events: auto;">
                                </iframe>
                            </div>

                        @elseif($skill->video_type === 'youtube' && $youtubeId)
                            {{-- YouTube Thumbnail --}}
                            <div>
                                <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                    alt="YouTube Thumbnail"
                                    style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">
                            </div>
                        @endif
                </div>

                <!-- Title -->
                <div class="mt-2 fw-semibold small text-center">
                  {{ \Illuminate\Support\Str::limit($skill->title ?? '', 30, '...') }}

                </div>

                <!-- Overlay link (click anywhere on card) -->
                <a href="{{ $detailUrl }}" target="_blank" class="overlay-link"></a>
              </div>
            </div>

          @empty
            <div class="text-center w-100">
              <p class="text-muted">{{ __('No Language Training Lectures Found.') }}</p>
            </div>
          @endforelse
        </div>

        @if(isset($carLanTranning) && $carLanTranning->count() > 0)
          <div class="text-center mt-3">
            <a href="{{ url('career-language-training') }}" class="btn btn-primary">
              {{ __('View All') }}
            </a>
          </div>
        @endif
      </div>
    </div>

    <!-- Industry Lectures -->
    <div class="card shadow-sm mb-4">
  <div class="card-header bg-light fw-bold">
    <i class="fas fa-industry me-2 text-primary"></i>{{ __('Industry & Technology Lectures') }}
  </div>

  <div class="card-body cd-scroll-row">
    @forelse($skillswithcategory ?? [] as $skill)
      @php
        preg_match('/vimeo\.com\/(\d+)/', $skill->video_url, $matches);
        $vimeoId = $matches[1] ?? null;
        $detailUrl = url('skill-development-details/' . $skill->slug);
      @endphp

      <div class="resume-card me-3 position-relative">
        <div class="ratio ratio-16x9">
          @if($vimeoId)
            <!-- Vimeo -->
            <iframe
              src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=1&title=0&byline=0&portrait=0"
              frameborder="0"
              allow="autoplay; fullscreen"
              allowfullscreen>
            </iframe>
          @endif
        </div>
        <div class="ratio ratio-16x9">
          @php
          // Vimeo ID
          preg_match('/vimeo\.com\/(\d+)/', $skill->video_url, $matches);
          $vimeoId = $matches[1] ?? null;

          // YouTube ID
          $youtubeId = null;
          if ($skill->video_type === 'youtube') {
              if (preg_match('/(?:v=|\/shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $skill->video_url, $ytMatches)) {
                  $youtubeId = $ytMatches[1];
              }
          }
          @endphp

          @if($skill->video_type === 'vimeo' && $vimeoId || $skill->video_type === 'upload')
              {{-- Vimeo Thumbnail (still using iframe preview) --}}
              <div class="video-thumb">
                  <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&controls=1&title=0&byline=0&portrait=0"
                          frameborder="0"
                          allow="autoplay; fullscreen"
                          allowfullscreen
                          style="width: 100%; height: 100%; pointer-events: auto;">
                  </iframe>
              </div>
          @elseif($skill->video_type === 'youtube' && $youtubeId)
              {{-- YouTube Thumbnail --}}
              <div class="video-thumb position-relative" style="cursor: pointer;">
                  <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                      alt="YouTube Thumbnail"
                      style="width: 100%; height: auto; display: block;">

                  {{-- Play Icon Overlay --}}
                  <div class="position-absolute top-50 start-50 translate-middle"
                      style="font-size: 3rem; color: white; text-shadow: 0 0 10px rgba(0,0,0,0.7);">
                      <i class="fas fa-play-circle"></i>
                  </div>
              </div>
          @endif
        </div>

        <!-- Title -->
        <div class="p-4 text-center fw-semibold small mt-2">
          {{ $skill->title ?? '' }}
        </div>

        <!-- Overlay link (click anywhere on card) -->
        <a href="{{ $detailUrl }}" target="_blank" class="overlay-link"></a>
      </div>
    @empty
      <div class="text-center w-100">
        <p class="text-muted">{{ __('No Lectures Found.') }}</p>
      </div>
    @endforelse

    @if(isset($skillswithcategory) && $skillswithcategory->count() > 0)
      <div class="text-center mt-3">
        <a href="{{ url('skill-development', $categoryindata->id) }}" class="btn btn-primary">
          {{ __('View All') }}
        </a>
      </div>
    @endif
  </div>
</div>

    <!-- Updates -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-light fw-bold">
        <i class="fas fa-bullhorn me-2 text-primary"></i>{{ __('Other Updates') }}
      </div>
      <div class="card-body text-muted">
        @forelse($carLanTranningData as $item)
          <p><a class="update-section text-decoration-none" href="{{ url('career-language-training/' . $item['slug']) }}">{{ $item['title'] }}</a></p>
        @empty
          {{ __('No updates available') }}
        @endforelse
      </div>
    </div>

    <!-- Tests -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-light fw-bold">
        <i class="fas fa-file-alt me-2 text-primary"></i>{{ __('Upcoming Tests') }}
      </div>
      <div class="table-responsive">
        <table class="table table-striped mb-0 align-middle">
          <thead class="table-light">
            <tr><th>Course Name</th><th>Test Name</th><th>Start Date</th><th>End Date</th><th>Duration</th></tr>
          </thead>
          <tbody>
            @forelse($tests ?? [] as $t)
              <tr>
                <td><a href="{{ route('test.startsection', [$t->id, $t->sections->first()->id ?? 1]) }}" class="_link">{{ $t->cdata->title ?? '---' }}</a></td>
                <td><a href="{{ route('test.startsection', [$t->id, $t->sections->first()->id ?? 1]) }}" class="_link">{{ $t->title ?? '---' }}</a></td>
                <td><a href="{{ route('test.startsection', [$t->id, $t->sections->first()->id ?? 1]) }}" class="_link">{{ $t->starts_at ? $t->starts_at->format('d M Y H:i') : 'Anytime' }}</a></td>
                <td><a href="{{ route('test.startsection', [$t->id, $t->sections->first()->id ?? 1]) }}" class="_link">{{ $t->ends_at ? $t->ends_at->format('d M Y H:i') : 'No Limit' }}</a></td>
                <td><a href="{{ route('test.startsection', [$t->id, $t->sections->first()->id ?? 1]) }}" class="_link">{{ $t->sections_sum_duration ?? 'N/A' }} minutes</a></td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted">{{ __('No tests scheduled') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<!-- Resume Preview Modal -->
<div class="modal fade" id="_resume_preview" tabindex="-1" aria-labelledby="resumePreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="resumePreviewLabel">{{ __('Resume Preview') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
      </div>
      <div class="modal-body position-relative">
        <div class="loader d-none position-absolute top-50 start-50 translate-middle">Loading...</div>
        <iframe id="iframeContent" style="width: 100%; height: 80vh; border: none;"></iframe>
         <div class="text-align-center">
          @if($subscrption)
           <a href="" id="_usethis1" target="_blank" class="btn btn-primary">Use This Template</a>
          
          @else
          <a href="{{ route('course.details','career-360') }}"  target="_blank" class="btn btn-primary">Use This Template</a>
         
          @endif

        </div>
      </div>
    </div>
  </div>
</div>

    @include('backend.layouts.backdrop-popup');

@endsection
@push('js')
<script>
    window.jobseekerData = {
        subscrption: "{{ $subscrption }}",
        usethisBaseUrl: "{{ url('edit-resume') }}",
    };
</script>
<script src="{{ static_asset('frontend/js/jobseekerprofile.js') }}"></script>
@endpush
