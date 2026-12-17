@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))

@section('content')

<section class="tution-details-section text-white">

    <!-- Hero Header -->
    <div class="container-fluid py-5 text-center">
        <h2 class="fw-bold mb-3 animate-fade"><i class="fa fa-book-open me-2"></i>{{ $tutionClass->topic_title }}</h2>
    </div>

    <!-- Main Card -->
    <div class="container-fluid px-4 px-md-5 pb-5">
        <div class="card main-card mx-auto p-4 p-md-5 shadow-lg border-0 rounded-4">
            <div class="row align-items-center border-bottom pb-4 mb-4">
                <div class="col-md-8">
                    <p class="text-muted mb-0"><i class="fa fa-book me-2"></i>Subject: {{ $tutionClass->subject->title ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    Class<span class="badge fs-6 px-3 py-2 bg-gradient-primary">{{ $tutionClass->class_id }}</span>
                </div>
            </div>

            <div class="row text-center text-md-start mb-4">
                <div class="col-md-6 mb-3">
                    <p class="mb-1 text-secondary fw-semibold"><i class="fa fa-clock-o me-2"></i>Duration</p>
                    <p class="fs-5 fw-bold text-dark">{{ $tutionClass->topic_duration }} minutes</p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="mb-1 text-secondary fw-semibold"><i class="fa fa-inr me-2"></i>Price</p>
                    <p class="fs-5 fw-bold text-primary">₹{{ number_format($tutionClass->price_inr, 2) }}</p>
                </div>
            </div>

            <div class="mb-5">
                <h6 class="text-secondary fw-semibold mb-2"><i class="fa fa-align-left me-2"></i>Description</h6>
                <div class="p-4 rounded-3 shadow-sm text-muted">
                    {{ $tutionClass->topic_description }}
                </div>
            </div>

           @php
                $now = \Carbon\Carbon::now();
                $activeBookings = $bookedSlots->filter(function ($slot) use ($now) {
                    return $now->lessThan($slot['end']);
                });
            @endphp

            @if($activeBookings->isNotEmpty())
                <div class="alert alert-primary shadow-sm rounded-3">
                    <h5 class="fw-bold mb-2"><i class="fa fa-check-circle me-2"></i>Already Booked</h5>

                    <ul class="list-group list-group-flush">
                        @foreach($activeBookings as $slot)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Slot:</strong> {{ $slot['slot'] ?? 'N/A' }} <br>
                                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($slot['date'])->format('d M Y') }}
                                </div>
                                <span class="text-muted small">
                                    {{ ucfirst($slot['payment_method']) }} — ₹{{ number_format($slot['amount_paid'], 2) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <form action="{{ route('class.subscribe', $tutionClass->id) }}" method="GET">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="preferred_date" class="form-label fw-semibold text-secondary">Select Date</label>
                            <input type="date" name="preferred_date" id="preferred_date"
                                   class="form-control form-control-lg rounded-3 shadow-sm" required style="font-size: 15px;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Available Slots</label>
                            @if(!empty($slots))
                                <div class="slot-box rounded-3 p-2 border shadow-sm">
                                    @foreach($slots as $index => $slot)
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" name="preferred_slot"
                                                id="slot{{ $index }}"
                                                value="{{ $slot['from'] }} - {{ $slot['to'] }}" required>
                                            <label for="slot{{ $index }}" class="form-check-label">
                                                {{ $slot['from'] }} - {{ $slot['to'] }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No slots available</p>
                            @endif
                        </div>
                    </div>
                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-primary btn-lg px-5 py-2 shadow-glow">
                            <i class="fa fa-calendar-check-o me-2"></i>Book Now
                        </button>
                    </div>
                </form>
            @endif

        </div>
    </div>
</section>

<style>
/* 🌟 Premium Styling */
.main-card {
    max-width: 1100px;
    background: #fff;
    border-radius: 24px;
    backdrop-filter: blur(8px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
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

.slot-box {
    max-height: 200px;
    overflow-y: auto;
}
.slot-box::-webkit-scrollbar {
    width: 6px;
}
.slot-box::-webkit-scrollbar-thumb {
    background: #007bff;
    border-radius: 3px;
}

/* Hero Animation */
.animate-fade {
    animation: fadeInDown 0.8s ease both;
}
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endsection
@push('css')
<link href="{{ static_asset('frontend/fonts/fontawesome/css/all.min.css') }}" rel="stylesheet">
@endpush

@push('js')
<script>
    window.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('preferred_date');
        const now = new Date();

        // Calculate min date (3 days from now)
        const minDate = new Date(now);
        minDate.setDate(minDate.getDate() + 3);

        // Calculate max date (3 months from now)
        const maxDate = new Date(now);
        maxDate.setMonth(maxDate.getMonth() + 3);

        // Format date as YYYY-MM-DD
        function formatDate(date) {
            const pad = (n) => n.toString().padStart(2, '0');
            const year = date.getFullYear();
            const month = pad(date.getMonth() + 1);
            const day = pad(date.getDate());
            return `${year}-${month}-${day}`;
        }

        input.min = formatDate(minDate);
        input.max = formatDate(maxDate);

        console.log("Date range:", input.min, "to", input.max);
    });
</script>
@endpush
