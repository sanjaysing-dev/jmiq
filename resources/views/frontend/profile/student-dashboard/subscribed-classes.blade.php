@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))

@section('content')

<section class="tution-details-section text-white">

    <!-- Header -->
    <div class="container-fluid py-3 text-center">
        <h2 class="fw-bold mb-3 animate-fade">
            <i class="fa fa-book-open me-2"></i>Subscribed Classes
        </h2>
    </div>

    <!-- Tabs -->
    <div class="container-fluid text-center mb-4">
        <div class="d-inline-flex gap-4 border-bottom pb-2">
            <h5 id="upcomingTab" class="fw-bold text-primary mb-0" style="cursor:pointer;">
                Upcoming Classes
            </h5>
            <h5 id="pastTab" class="fw-bold text-secondary mb-0" style="cursor:pointer;">
                Past Classes
            </h5>
        </div>
    </div>

    @php
        $now = \Carbon\Carbon::now();

        $upcoming = $subscriptions->filter(function ($sub) use ($now) {
            [$fromTime, $toTime] = explode('-', $sub->prefered_slot . '-');
            $endTime = \Carbon\Carbon::parse("{$sub->prefered_date} {$toTime}");
            return $endTime->isFuture();
        });

        $past = $subscriptions->filter(function ($sub) use ($now) {
            [$fromTime, $toTime] = explode('-', $sub->prefered_slot . '-');
            $endTime = \Carbon\Carbon::parse("{$sub->prefered_date} {$toTime}");
            return $endTime->isPast();
        });
    @endphp

    <!-- Upcoming Classes -->
    <div id="upcomingClasses" class="container-fluid px-4 px-md-5 pb-5">
        @forelse($upcoming as $subscription)
            @php
                $class = $subscription->tutionClass;
                $preferredDate = $subscription->prefered_date;
                $preferredSlot = $subscription->prefered_slot;
                [$fromTime, $toTime] = explode('-', $preferredSlot . '-');
                $from = \Carbon\Carbon::parse("$preferredDate $fromTime");
                $to = \Carbon\Carbon::parse("$preferredDate $toTime");
                $isToday = \Carbon\Carbon::parse($preferredDate)->isToday();
                $canJoin = $now->between($from, $to);
                $formattedDate = \Carbon\Carbon::parse($preferredDate)->format('d M Y');
                $formattedFrom = \Carbon\Carbon::parse($from)->format('h:i A');
                $formattedTo = \Carbon\Carbon::parse($to)->format('h:i A');
            @endphp

            <div class="card main-card mx-auto p-4 p-md-5 shadow-lg border-0 rounded-4 mb-5" data-id="{{$subscription->id}}">
                <div class="row align-items-center border-bottom pb-4 mb-4">
                    <div class="col-md-8">
                        <h5>{{ $class->topic_title }}</h5>
                        <p class="text-muted mb-0">
                            <i class="fa fa-book me-2"></i>Subject: {{ $class->subject->title ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        Class
                        <span class="badge fs-6 px-3 py-2 bg-primary">{{ $class->class_id }}</span>
                    </div>
                </div>

                <div class="row text-center text-md-start mb-4">
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-secondary fw-semibold"><i class="fa fa-clock-o me-2"></i>Duration</p>
                        <p class="fs-5 fw-bold text-dark">{{ $class->topic_duration }} minutes</p>
                    </div>
                    <div class="col-md-6 mb-3 text-md-end">
                        <p class="mb-1 text-secondary fw-semibold"><i class="fa fa-inr me-2"></i>Price</p>
                        <p class="fs-5 fw-bold">₹{{ number_format($class->price_inr, 2) }}</p>
                    </div>
                </div>

                <div class="mb-5">
                    <h6 class="text-secondary fw-semibold mb-2"><i class="fa fa-align-left me-2"></i>Description</h6>
                    <div class="p-4 rounded-3 shadow-sm text-muted">{{ $class->topic_description }}</div>
                </div>

                <div class="text-center">
                    @if($canJoin)
                        <a class="btn btn-success btn-lg px-5 py-2 shadow-glow" href="{{ route('live-tution-classes', $class->room_id) }}" target="_blank">
                            <i class="fa fa-play-circle me-2"></i>Join the Class
                        </a>
                    @elseif($isToday && $now->lessThan($from))
                        <div class="alert alert-primary shadow-sm rounded-3 d-inline-block px-4 py-3">
                            You can join today between {{ $formattedFrom }} - {{ $formattedTo }}
                        </div>
                    @elseif($now->lessThan($from))
                        <div class="alert alert-primary shadow-sm rounded-3 d-inline-block px-4 py-3">
                            Class scheduled for {{ $formattedDate }} between {{ $formattedFrom }} - {{ $formattedTo }}
                        </div>
                    @else
                        <div class="alert alert-secondary shadow-sm rounded-3 d-inline-block px-4 py-3">
                            The class link has expired
                        </div>
                    @endif
                    <input type="hidden" name="current-time" value="{{$now }}">
                </div>
            </div>
        @empty
            <div class="alert alert-light border text-center text-muted mt-5">
                <i class="fa fa-info-circle me-1 text-primary"></i> No upcoming classes found.
            </div>
        @endforelse
    </div>

    <!-- Past Classes -->
    <div id="pastClasses" class="container-fluid px-4 px-md-5 pb-5" style="display:none;">
        @forelse($past as $subscription)
            @php
                $class = $subscription->tutionClass;
                $formattedDate = \Carbon\Carbon::parse($subscription->prefered_date)->format('d M Y');
            @endphp

            <div class="card main-card mx-auto p-4 p-md-5 shadow-lg border-0 rounded-4 mb-5" data-id="{{$subscription->id}}">
                <div class="row align-items-center border-bottom pb-4 mb-4">
                    <div class="col-md-8">
                        <h5>{{ $class->topic_title }}</h5>
                        <p class="text-muted mb-0">
                            <i class="fa fa-book me-2"></i>Subject: {{ $class->subject->title ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        Class
                        <span class="badge fs-6 px-3 py-2 bg-secondary">Past</span>
                    </div>
                </div>

                <div class="row text-center text-md-start mb-4">
                    <div class="col-md-6 mb-3">
                        <p class="mb-1 text-secondary fw-semibold"><i class="fa fa-clock-o me-2"></i>Duration</p>
                        <p class="fs-5 fw-bold text-dark">{{ $class->topic_duration }} minutes</p>
                    </div>
                    <div class="col-md-6 mb-3 text-align-end">
                        <p class="mb-1 text-secondary fw-semibold"><i class="fa fa-inr me-2"></i>Price</p>
                        <p class="fs-5 fw-bold">₹{{ number_format($class->price_inr, 2) }}</p>
                    </div>
                </div>

                <div class="mb-5">
                    <h6 class="text-secondary fw-semibold mb-2"><i class="fa fa-align-left me-2"></i>Description</h6>
                    <div class="p-4 rounded-3 shadow-sm text-muted">{{ $class->topic_description }}</div>
                </div>

                <div class="text-center">
                    <div class="alert alert-secondary shadow-sm rounded-3 d-inline-block px-4 py-3">
                        The class link has expired ({{ $formattedDate }})
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-light border text-center text-muted mt-5">
                <i class="fa fa-info-circle me-1 text-primary"></i> No past classes found.
            </div>
        @endforelse
    </div>
</section>




<style>
  
.main-card {
    max-width: 950px;
    background: #fff;
    border-radius: 24px;
    backdrop-filter: blur(8px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
._badge {
    padding: 5px 12px 5px 12px !important;
}
.main-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff, #00c6ff);
}

.shadow-glow {
    transition: all 0.3s ease;
}
.shadow-glow:hover {
    transform: scale(1.03);
}

.animate-fade {
    animation: fadeInDown 0.8s ease both;
}
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-15px); }
    to { opacity: 1; transform: translateY(0); }
}
a.rounded-circle {
    padding: 10px 0 0 0;
}
</style>
@endsection

@push('css')
<link href="{{ static_asset('frontend/fonts/fontawesome/css/all.min.css') }}" rel="stylesheet">
@endpush

<script>
document.addEventListener("DOMContentLoaded", function() {
    const upcomingTab = document.getElementById('upcomingTab');
    const pastTab = document.getElementById('pastTab');
    const upcomingSection = document.getElementById('upcomingClasses');
    const pastSection = document.getElementById('pastClasses');

    upcomingTab.addEventListener('click', function() {
        upcomingSection.style.display = 'block';
        pastSection.style.display = 'none';
        upcomingTab.classList.replace('text-secondary', 'text-primary');
        pastTab.classList.replace('text-primary', 'text-secondary');
    });

    pastTab.addEventListener('click', function() {
        upcomingSection.style.display = 'none';
        pastSection.style.display = 'block';
        pastTab.classList.replace('text-secondary', 'text-primary');
        upcomingTab.classList.replace('text-primary', 'text-secondary');
    });
});
</script>
