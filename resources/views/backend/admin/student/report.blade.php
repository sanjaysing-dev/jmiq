@extends('backend.layouts.master')
@section('content')
<div class="container py-4">  {{-- ✅ Container added --}}
    <h3>📘 Report for {{ $user->name }} (Tests)</h3>

    <table class="table table-bordered table-sm mt-3">
        <thead>
            <tr>
                <th>Test</th>
                <th>Score</th>
                <th>Total Questions</th>
                <th>Percentage</th>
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

        <h5 class="mt-4">📚 {{ $className }}</h5>
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Mark</th>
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
                <th>Total Test Score</th>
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
                <th>Combined Average (Tests + Subjects)</th>
                <td><strong>{{ $combinedAverage }}%</strong></td>
            </tr>
        </table>
    </div>

   <div class="mt-5">
    <h4>📝 Admin Suggestion</h4>

    <form action="{{ route('admin.student.suggestion.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <textarea name="suggestion" rows="5" class="form-control">{{ old('suggestion', $suggestion->suggestion) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Save Suggestion</button>
    </form>

    @if($suggestion->suggestion)
        <div class="mt-3 alert alert-info">
            <strong>Saved Suggestion:</strong> {{ $suggestion->suggestion }}
        </div>
    @endif
</div>

</div>
@endsection
