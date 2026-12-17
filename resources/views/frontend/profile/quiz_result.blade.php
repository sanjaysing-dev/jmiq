@extends('frontend.layouts.master')
@section('title', 'Test Result')

@section('content')
<section class="py-5">
    <div class="container">
        <h3>{{ $test->title }} - Result</h3>

        @foreach($test->sections as $section)
            <div class="card my-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 text-white">{{ $section->title }} ({{ $section->duration }} mins)</h5>
                </div>
                <div class="card-body">
                    @if($section->questions->count())
                        @foreach($section->questions as $index => $question)
                            @php
                                $answer = $question->userAnswer?->answer;

                                $correct = $question->correct_answer;
                                $options = $question->type !== 'short_answer'
                                    ? json_decode($question->options, true)
                                    : [];
                            @endphp

                            <div class="mb-4">
                                <p><strong>Q{{ $index + 1 }}:</strong> {{ $question->question }}</p>

                                @if($question->type === 'short_answer')
                                    <p>
                                        <strong>Your Answer:</strong>
                                        @if($answer)
                                            <span class="{{ strtolower(trim($answer)) == strtolower(trim($correct)) ? 'text-success' : 'text-danger' }}">
                                                {{ $answer }}
                                            </span>
                                        @else
                                            <span class="text-danger">Not Answered</span>
                                        @endif
                                    </p>
                                    <p><strong>Correct Answer:</strong> {{ $correct }}</p>
                                @else
                                    <ul class="list-unstyled">
                                        @foreach($options as $opt)
                                            <li>
                                                <label class="d-block">
                                                    @if($opt === $correct)
                                                        <span class="text-success fw-bold">✔ {{ $opt }} (Correct)</span>
                                                    @elseif($opt === $answer)
                                                        <span class="text-danger">✖ {{ $opt }} (Your Answer)</span>
                                                    @else
                                                        {{ $opt }}
                                                    @endif
                                                </label>
                                            </li>
                                        @endforeach
                                    </ul>

                                    @if(!$answer)
                                        <p class="text-danger">Not Answered</p>
                                    @endif
                                @endif
                            </div>
                            <hr>
                        @endforeach
                    @else
                        <p>No questions in this section.</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
