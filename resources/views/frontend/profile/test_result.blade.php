@extends('frontend.layouts.master')
@section('title', 'Test Result')

@section('content')
<section class="py-5">
    
<div class="container py-4">

    <h3 class="fw-bold mb-4">{{ $test->title }}</h3>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0 text-white">Result</h5>
        </div>
        <div class="card-body">

            <table class="table table-bordered text-center">
                <tr>
                    <th>Total Questions</th>
                    <td>{{ $totalQuestions }}</td>
                </tr>

                <tr>
                    <th>Total Attempted</th>
                    <td>{{ $totalAttempted }}</td>
                </tr>

                <tr>
                    <th>Correct Answers</th>
                    <td class="text-success fw-bold">{{ $correctAnswers }}</td>
                </tr>

                <tr>
                    <th>Result (%)</th>
                    <td class="fw-bold 
                        @if($percentage >= 50) text-success 
                        @else text-danger 
                        @endif">
                        {{ $percentage }}%
                    </td>
                </tr>
            </table>
            <div class="mb-5">
                <h6 class="text-secondary fw-semibold mb-2">Instructor Suggestion</h6>
                <div class="p-4 rounded-3 shadow-sm text-muted">{{$suggestion->suggestion}}</div>
            </div>
        </div>
    </div>
            <a href="{{ $backUrl }}" class="btn btn-outline-secondary mt-4 px-4">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

</div>

</section>
@endsection
