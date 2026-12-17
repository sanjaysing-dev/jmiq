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
        <p class="text-muted">Secure checkout for your class booking</p>
    </div>

    <div class="card mx-auto border-0 shadow-lg rounded-3" style="max-width: 520px;">
        <div class="card-body p-4">
            <h4 class="card-title fw-bold mb-3 text-primary">{{ $tutionClass->topic_title }}</h4>
            <p class="text-muted mb-4">{{ $tutionClass->topic_description }}</p>

            <ul class="list-group list-group-flush text-start mb-4">
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong>Preferred Date</strong></span>
                    <span>{{ \Carbon\Carbon::parse($prefered_date)->format('d M Y') }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong>Preferred Slot</strong></span>
                    <span>{{ $prefered_slot }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Class Price</span>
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

            {{-- Hidden form submitted on successful payment --}}
            <form id="payment-success-form" action="{{ route('class.paymentSuccess') }}" method="POST" style="display: none;">
                @csrf 
                <input type="hidden" name="tution_class_id" value="{{ $tutionClass->id }}">
                <input type="hidden" name="prefered_date" value="{{ $prefered_date }}">
                <input type="hidden" name="prefered_slot" value="{{ $prefered_slot }}">
                <input type="hidden" name="currency" value="{{ $currency }}">
                <input type="hidden" name="wallet_used" value="{{ $walletUsed }}">
                <input type="hidden" name="payment_method" value="{{ $method }}">
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                <input type="hidden" name="amount" value="{{ $finalAmount }}">
            </form>
        </div>
    </div>
</div>

{{-- Razorpay Checkout --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const options = {
        "key": "{{ $razorpayKey }}",
        "amount": "{{ $amountInSubunits }}",
        "currency": "{{ $currency }}",
        "name": "{{ config('app.name') }}",
        "description": "Class Booking - {{ $tutionClass->topic_title }}",
        "order_id": "{{ $razorpayOrderId }}",
        "handler": function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('payment-success-form').submit();
        },
        "prefill": {
            "name": "{{ $user->name }}",
            "email": "{{ $user->email }}"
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
