@extends('frontend.layouts.master')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
       
        <a href="{{ route('my-profile') }}" class="btn btn-outline-secondary">← Back</a>
    </div>
</div>
<div class="container py-5 text-center">
    <h2 class="mb-4">Complete Your Payment</h2>

    <div class="card mx-auto shadow-sm" style="max-width: 500px;">
        <div class="card-body">
            <h4 class="card-title">{{ $lecture->name }}</h4>
            <p class="card-text">Description: <strong>{{ $lecture->description }}</strong></p>
            <p class="card-text">
                Payable Amount:
                <strong>
                    {{ $currency == 'USD' ? '$' . $amount : '₹' . $amount }}
                </strong>
            </p>
            <p class="text-muted mb-3">Wallet used: {{ $currency == 'USD' ? '$' : '₹' }}{{ $user->balance }}</p>

            <button id="pay-button" class="btn btn-primary w-100">Pay with Razorpay</button>

            <form id="payment-success-form" action="{{ route('razorpay.payment.success') }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                 <input type="hidden" name="amount" value="{{ $order->amount }}">
            </form>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const options = {
        "key": "{{ $razorpayKey }}",
        "amount": "{{ $order->amount }}", // in subunits
        "currency": "{{ $currency }}",
        "name": "{{ config('app.name') }}",
        "description": "Module Payment - {{ $lecture->name }}",
        "order_id": "{{ $order['id'] }}",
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
        "theme": {
            "color": "#528FF0"
        }
    };

    const rzp = new Razorpay(options);
    document.getElementById('pay-button').onclick = function(e){
        rzp.open();
        e.preventDefault();
    }
</script>
@endsection
