@extends('frontend.layouts.master')
@section('title', 'Start Test')

@section('content')
<section class="py-5">
    <div class="container">
        <h4>{{ $testData->title }}</h4>

        {{-- Show errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <p><strong>Time Remaining:</strong> <span id="timer"></span></p>

        <form id="testForm" method="POST" action="{{ route('test.submit', $testData->id) }}">
            @csrf

            <div id="question-container">
                @foreach($qdata as $index => $question)
                    @php
                        $isAnswered = \App\Models\UserAnswer::where('user_id', auth()->id())
                            ->where('question_id', $question->id)
                            ->exists();

                        $existingAnswer = \App\Models\UserAnswer::where('user_id', auth()->id())
                            ->where('question_id', $question->id)
                            ->first();

                        $options = $question->type !== 'short_answer'
                            ? json_decode($question->options, true)
                            : [];
                    @endphp

                    <div class="question-box mb-4 p-3 border rounded" style="{{ $index !== 0 ? 'display:none;' : '' }}" data-index="{{ $index }}">
                        <h5>Q{{ $index + 1 }}: {{ $question->question }}</h5>

                        @if($question->type === 'short_answer')
                            <div class="form-group">
                                <input type="text" class="form-control short-answer"
                                       name="answers[{{ $question->id }}]"
                                       value="{{ $existingAnswer?->answer }}"
                                       {{ $isAnswered ? 'readonly' : '' }}>
                            </div>
                        @else
                            @foreach($options as $option)
                                <div class="form-check">
                                    <input class="form-check-input answer-input"
                                           type="radio"
                                           name="answers[{{ $question->id }}]"
                                           value="{{ $option }}"
                                           {{ ($existingAnswer?->answer === $option) ? 'checked' : '' }}
                                           {{ $isAnswered ? 'disabled' : '' }}>
                                    <label class="form-check-label">{{ $option }}</label>
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" id="prevBtn" disabled>Previous</button>
                <button type="button" class="btn btn-primary" id="nextBtn">Next</button>
            </div>

            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary">Submit Test</button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('js')
<script>
    const testId = "{{ $testData->id }}";
    const userId = "{{ auth()->id() }}";
    const form = document.getElementById('testForm');
    const timerElement = document.getElementById('timer');
    const duration = {{ $testData->duration }} * 60 * 1000; // Convert minutes to milliseconds

    let questions = document.querySelectorAll('.question-box');
    let currentIndex = 0;
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    function showQuestion(index) {
        questions.forEach((q, i) => {
            q.style.display = i === index ? 'block' : 'none';
        });
        prevBtn.disabled = index === 0;
        nextBtn.style.display = index === questions.length - 1 ? 'none' : 'inline-block';
    }

    prevBtn.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex--;
            showQuestion(currentIndex);
        }
    });

    nextBtn.addEventListener('click', () => {
        if (currentIndex < questions.length - 1) {
            currentIndex++;
            showQuestion(currentIndex);
        }
    });

    showQuestion(currentIndex);

    function getStorageKey(qId) {
        return `answer_${userId}_${testId}_${qId}`;
    }

    function autoSave(qId, val) {
        localStorage.setItem(getStorageKey(qId), val);

        // fetch("{{ route('test.saveAnswer') }}", {
        //     method: 'POST',
        //     headers: {
        //         'X-CSRF-TOKEN': "{{ csrf_token() }}",
        //         'Content-Type': 'application/json'
        //     },
        //     body: JSON.stringify({
        //         test_id: testId,
        //         question_id: qId,
        //         answer: val
        //     })
        // }).catch(() => {
        //     console.warn('Offline: answer saved locally');
        // });
    }

    document.querySelectorAll('.answer-input, .short-answer').forEach(input => {
        input.addEventListener('change', function () {
            const qId = this.name.match(/\d+/)[0];
            autoSave(qId, this.value);
        });
    });

    window.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.answer-input, .short-answer').forEach(input => {
            const qId = input.name.match(/\d+/)[0];
            const saved = localStorage.getItem(getStorageKey(qId));
            if (saved) {
                if (input.type === 'radio' && input.value === saved) {
                    input.checked = true;
                } else if (input.tagName.toLowerCase() === 'input') {
                    input.value = saved;
                }
            }
        });
    });

    // Countdown based on server time and duration
    let startTime = null;
    let interval = null;

    function clearStorage() {
        Object.keys(localStorage).forEach(key => {
            if (key.startsWith(`answer_${userId}_${testId}_`)) {
                localStorage.removeItem(key);
            }
        });
    }

    function startTimer() {
        interval = setInterval(() => {
            fetch("{{ route('server.time') }}")
                .then(res => res.json())
                .then(data => {
                    if (!startTime) startTime = data.now;
                    const elapsed = data.now - startTime;
                    const remaining = duration - elapsed;

                    if (remaining <= 0) {
                        clearInterval(interval);
                        timerElement.innerHTML = "Time Over";
                        alert("Time is up! Submitting test...");
                        clearStorage();
                        form.submit();
                    } else {
                        const minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((remaining % (1000 * 60)) / 1000);
                        timerElement.innerHTML = `${minutes}m ${seconds < 10 ? '0' + seconds : seconds}s`;
                    }
                });
        }, 1000);
    }

    startTimer();

    form.addEventListener('submit', () => {
        clearStorage();
    });
</script>
@endpush
