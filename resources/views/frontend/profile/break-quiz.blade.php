@extends('frontend.layouts.master')
@section('title', 'Break Time')

@section('content')
<section class="py-5 bg-light text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <h2 class="mb-3 text-primary">Break Time 🕒</h2>

                        <p class="lead">Take a short break before the next section.</p>

                        <div class="alert alert-warning mt-4 mb-4" role="alert">
                            <strong>⚠️ Do not refresh or leave this screen.</strong><br>
                            The next section will automatically begin once the break ends.
                        </div>

                        <div class="my-4">
                            <h5 class="text-muted">Upcoming Section:</h5>
                            <h4 class="fw-bold text-dark">{{ $nextSection->title }}</h4>
                        </div>

                        <div class="my-4">
                            <p class="text-secondary mb-1">Auto-starting in</p>
                            <h1 id="breakTimer" class="display-4 fw-bold text-danger">05:00</h1>
                        </div>

                        <a href="{{ route('quiz.startsection', [$test->id, $nextSection->id]) }}" id="autoRedirectLink" class="btn btn-success btn-lg px-4">Start Now</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@push('js')
<script>
    let serverNow = {{ $serverNow->timestamp }} * 1000;
    let breakEnd = {{ $breakEnd->timestamp }} * 1000;

    function updateTimer() {
        let now = serverNow;
        let remaining = Math.floor((breakEnd - now) / 1000);

        if (remaining <= 0) {
            clearInterval(timerInterval); 
            document.getElementById('autoRedirectLink').click();
            return;
        }

        const m = Math.floor(remaining / 60);
        const s = remaining % 60;
        document.getElementById('breakTimer').innerText =
            `${m < 10 ? '0' : ''}${m}:${s < 10 ? '0' : ''}${s}`;

        serverNow += 1000;
    }

    let timerInterval = setInterval(updateTimer, 1000);
    updateTimer();

</script>
@endpush
