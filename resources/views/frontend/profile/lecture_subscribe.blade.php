@extends('frontend.layouts.master')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('my-profile') }}" class="btn btn-outline-secondary">
            ← Back
        </a>
    </div>
</div>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">💳 Complete Your Payment</h2>
        <p class="text-muted">Secure checkout for your lecture booking</p>
    </div>

    <div class="card mx-auto border-0 shadow-lg rounded-3" style="max-width: 520px;">
        <div class="card-body p-4">
            <h4 class="card-title fw-bold mb-3 text-primary">{{ $lecture->title }}</h4>
            <p class="text-muted mb-4">{{ $lecture->description }}</p>

            <ul class="list-group list-group-flush text-start mb-4">
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong>Preferred Date</strong></span>
                    <span>{{ \Carbon\Carbon::parse($preferred_date)->format('d M Y h:i A') }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Lecture Price</span>
                    <span class="fw-bold">
                        {{ $currency == 'USD' ? '$' . number_format($amount, 2) : '₹' . number_format($amount, 2) }}
                    </span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Wallet Used</span>
                    <span class="fw-bold text-danger">
                        {{ $currency == 'USD' ? '$' : '₹' }}{{ number_format($walletUsed, 2) }}
                    </span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong>Payable via Razorpay</strong></span>
                    <span class="fw-bold text-success">
                        {{ $currency == 'USD' ? '$' : '₹' }}{{ number_format($finalAmount, 2) }}
                    </span>
                </li>
            </ul>

            <button id="pay-button" class="btn btn-primary w-100 py-2 fs-5">
                🔒 Pay Securely with Razorpay
            </button>

            <form id="payment-success-form" action="{{ route('lecture.paymentSuccess') }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="lecture_id" value="{{ $lecture->id }}">
                <input type="hidden" name="course_id" value="{{ $lecture->course_id }}">
                <input type="hidden" name="preferred_date" value="{{ $preferred_date }}">
                <input type="hidden" name="currency" value="{{ $currency }}">
                <input type="hidden" name="wallet_used" value="{{ $walletUsed }}">
                <input type="hidden" name="payment_method" value="{{ $method }}">
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                <input type="hidden" name="amount" value="{{ $amount }}">
            </form>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const options = {
        "key": "{{ $razorpayKey }}",
        "amount": "{{ $amountInSubunits }}",
        "currency": "{{ $currency }}",
        "name": "{{ config('app.name') }}",
        "description": "Lecture Payment - {{ $lecture->title }}",
        "order_id": "{{ $razorpayOrderId }}",
        "handler": function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('payment-success-form').submit();
        },
        "prefill": {
            "name": "{{ $user->name }}",
            "email": "{{ $user->email }}",
        },
        "theme": { "color": "#528FF0" }
    };

    const rzp = new Razorpay(options);
    document.getElementById('pay-button').onclick = function(e){
        rzp.open();
        e.preventDefault();
    }
</script>
@endsection
