@extends('frontend.layouts.master')
@section('title', 'Result Awaited')

@section('content')
<section class="py-5">
    <div class="container text-center">

        <h3 class="fw-bold mb-4 text-primary">
            Your Test Result Is Being Evaluated
        </h3>

        <div class="card shadow-lg p-4 mx-auto" style="max-width: 650px; border-radius: 12px;">

            <h4 class="fw-semibold text-dark mb-3">
                {{ $test->title }}
            </h4>

            <p class="text-muted fs-5">
                Thank you for completing your test!
                <br>
                Our instructors are currently reviewing your answers.
                <br>
                Your result will be available soon — stay tuned! 🎯
            </p>


        </div>

        <a href="{{ $backUrl }}" class="btn btn-outline-secondary mt-4 px-4">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>

        

    </div>
</section>
@endsection
