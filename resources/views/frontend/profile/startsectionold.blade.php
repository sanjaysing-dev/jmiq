@extends('frontend.layouts.master')
@section('title', "{$test->title} – {$section->title}")

@section('content')
<section class="py-4 bg-light">
    <div class="container">
        <!-- Section Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <div>
                <h3 class="mb-1">{{ $test->title }}</h3>
                <h5 class="text-muted">{{ $section->title }}</h5>
            </div>
            <div class="bg-white border px-3 py-2 rounded shadow-sm text-center">
                <strong>Time Left:</strong><br>
                <span id="timer" class="fw-bold text-primary fs-5">--:--</span>
            </div>
        </div>
        <div class="alert alert-lightblue py-2 px-3 small mb-3" style="background-color: #D6ECFF !important;">
    <strong>⚠️ Please do not leave this page.</strong>
    Your progress may be lost.
</div>

        <!-- Question Form -->
        <form id="sectionForm" method="POST" action="{{ route('test.section.submit', [$test->id, $section->id]) }}">
            @csrf
            <input type="hidden" name="auto_submit" id="auto_submit_flag" value="0">

            @foreach($questions as $idx => $q)
                <div class="card mb-4 shadow-sm question-block" style="display: none;">
                    <div class="card-body">
                        <h5 class="mb-3">Q{{ $idx + 1 }}. {!! nl2br(e($q->question)) !!}</h5>

                        @if($q->type == 'short_answer')
                            <input type="text" name="answers[{{ $q->id }}]" class="form-control" placeholder="Type your answer here...">
                        @else
                            @foreach(json_decode($q->options) as $opt)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="q_{{ $q->id }}_{{ $loop->index }}" name="answers[{{ $q->id }}]" type="radio" value="{{ $opt }}">
                                    <label class="form-check-label" for="q_{{ $q->id }}_{{ $loop->index }}">{{ $opt }}</label>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Navigation Buttons -->
            <div class="d-flex justify-content-between mt-4" id="navButtons">
                <button type="button" id="prevBtn" class="btn btn-outline-secondary">Previous</button>
                <button type="button" id="nextBtn" class="btn btn-outline-primary">Next</button>
                <button type="submit" id="submitBtn" class="btn btn-success d-none">Submit Section</button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('js')
<script>
    let isSubmitted = false;
    const sectionEndTimestamp = {{ $end->timestamp * 1000 }}; // milliseconds

    function getServerTime(callback) {
        fetch("{{ route('server.time') }}")
            .then(res => res.json())
            .then(data => {
                if (data.server_time) {
                    callback(parseInt(data.server_time) * 1000);
                }
            });
    }

    function startTimer() {
        getServerTime(function(serverNow) {
            const interval = setInterval(function() {
                const remaining = sectionEndTimestamp - serverNow;

                if (remaining <= 0 && !isSubmitted) {
                    isSubmitted = true;
                    clearInterval(interval);
                    document.getElementById('auto_submit_flag').value = '1';
                    document.getElementById('sectionForm').requestSubmit();
                } else {
                    const m = Math.floor(remaining / 60000);
                    const s = Math.floor((remaining / 1000) % 60);
                    document.getElementById('timer').innerText = `${m}m ${s < 10 ? '0' : ''}${s}s`;
                    serverNow += 1000;
                }
            }, 1000);
        });
    }

    startTimer();

    // One question at a time logic
    const questions = document.querySelectorAll('.question-block');
    const totalQuestions = questions.length;
    let currentIndex = 0;

    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    function showQuestion(index) {
        questions.forEach((q, i) => {
            q.style.display = (i === index) ? 'block' : 'none';
        });

        if (totalQuestions === 1) {
            prevBtn.style.display = 'none';
            nextBtn.style.display = 'none';
            submitBtn.classList.remove('d-none');
        } else {
            prevBtn.style.display = index === 0 ? 'none' : 'inline-block';
            nextBtn.style.display = index === totalQuestions - 1 ? 'none' : 'inline-block';
            submitBtn.classList.toggle('d-none', index !== totalQuestions - 1);
        }
    }

    prevBtn.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex--;
            showQuestion(currentIndex);
        }
    });

    nextBtn.addEventListener('click', () => {
        if (currentIndex < totalQuestions - 1) {
            currentIndex++;
            showQuestion(currentIndex);
        }
    });

    showQuestion(currentIndex); // show the first question
</script>
@endpush
