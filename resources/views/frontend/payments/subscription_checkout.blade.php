
<div class="container text-center mt-5">
    <p>Please wait, Razorpay checkout will open automatically.</p>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    window.onload = function() {
        var options = {
            "key": "{{ $razorpay_key }}",
            "subscription_id": "{{ $subscription->id }}",
            "name": "{{ config('app.name') }}",
            "description": "Course Subscription",
            "handler": function (response){
                // Redirect to GET success route
                window.location.href = "{{ route('subscription.checkout.success') }}"
                    + "?razorpay_payment_id=" + response.razorpay_payment_id
                    + "&razorpay_subscription_id=" + response.razorpay_subscription_id
                    + "&course_id={{ $course->id }}"
                    + "&planId={{ $planId }}"
                    + "&price={{ $subprice }}"
                    + "&type={{ $type }}"
                    + "&razorpay_signature=" + response.razorpay_signature;
            },
            "prefill": {
                "name": "{{ auth()->user()->name }}",
                "email": "{{ auth()->user()->email }}",
                "contact": "{{ auth()->user()->phone ?? '' }}"
            },
            "theme": {
                "color": "#3399cc"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    }
</script>

