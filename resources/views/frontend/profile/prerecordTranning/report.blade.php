@extends('frontend.layouts.master')

@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/achieve-course-style.css')}}?v={{ time() }}">
<div class="container-fluid py-4">
</div>

<div class="container py-4 _reportui">  {{-- ✅ Container added --}}
    <h3>📘 Report for {{ $user->name }} (Tests)</h3>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th class="fw-bold">Test</th>
                <th class="fw-bold">Score</th>
                <th class="fw-bold">Total Questions</th>
                <th class="fw-bold">Percentage</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attempts as $attempt)
                <tr>
                    <td>{{ $attempt['test'] }}</td>
                    <td>{{ $attempt['score'] }}</td>
                    <td>{{ $attempt['total'] }}</td>
                    <td>{{ $attempt['percentage'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>🎓 Subject Marks for {{ $user->name }}</h3>

    @foreach($marks as $classroomId => $classMarks)
        @php
            $className = optional($classMarks->first()->classroom)->name ?? "Class $classroomId";
        @endphp

        <h5 class="mt-4 fw-bold">📚 {{ $className }}</h5>
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th class="fw-bold w-75">Subject</th>
                    <th class="fw-bold">Mark</th>
                </tr>
            </thead>
            <tbody>
                @foreach($classMarks as $mark)
                    <tr>
                        <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                        <td>{{ $mark->mark }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="mt-5">
        <h4>📊 Overall Performance Summary</h4>
        <table class="table table-bordered table-sm">
            <tr>
                <th class="w-75">Total Test Score</th>
                <td>{{ $totalTestScore }}</td>
            </tr>
            <tr>
                <th>Total Test Questions</th>
                <td>{{ $totalTestQuestions }}</td>
            </tr>
            <tr>
                <th>Average Test Percentage</th>
                <td>{{ $averageTestPercentage }}%</td>
            </tr>
            <tr>
                <th>Total Subject Marks</th>
                <td>{{ $totalClassMarks }}</td>
            </tr>
            <tr>
                <th>Average Subject Marks</th>
                <td>{{ $averageClassMarks }}</td>
            </tr>
            <tr>
                <th class="text-break" style="max-width: 200px;">Combined Average (Tests + Subjects)</th>
                <td><strong>{{ $combinedAverage }}%</strong></td>
            </tr>
        </table>
    </div>

    <div class="mt-5">
        <h4>📝 Admin Suggestion</h4>

        @if($suggestion && $suggestion->suggestion)
            <div class="mt-3 alert alert-info">
                <strong>Saved Suggestion:</strong> {{ $suggestion->suggestion }}
            </div>
        @else
            <p>No suggestion available.</p>
        @endif
    </div>
</div>
@endsection
