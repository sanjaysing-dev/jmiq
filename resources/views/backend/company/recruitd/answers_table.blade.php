<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Question</th>
            <th>Type</th>
            <th>Your Answer</th>
            <th>Correct Answer</th>
            <th>Total Marks</th>
            <th>Given Marks</th>
        </tr>
    </thead>
    <tbody>
        @foreach($answers as $index => $item)
            @php
                $isObjective = strtolower($item->type ?? '') === 'objective' || strtolower($item->type ?? '') === 'mcq';
                $isCorrect = trim($item->selected_option) === trim($item->correct_option);
                $givenMarks = $item->given_marks ?? $item->auto_marks ?? '';
            @endphp

            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{!! $item->question_text !!}</td>
                <td>
                    <span class="badge bg-info text-dark">
                        {{ ucfirst($item->type ?? 'N/A') }}
                    </span>
                </td>
                <td>
                    @if($item->selected_option)
                        <span class="fw-bold {{ $isCorrect ? 'text-success' : 'text-danger' }}">
                            {{ $item->selected_option }}
                        </span>
                    @else
                        <span class="text-muted">Not Attempted</span>
                    @endif
                </td>
                <td>
                    {{ $item->correct_option ?? '—' }}
                </td>
                <td>{{ $item->question_marks ?? '—' }}</td>
                <td>
                    <input 
                        type="number"
                        class="form-control form-control-sm"
                        name="marks[{{ $item->question_id }}]"
                        min="0"
                        max="{{ $item->question_marks ?? 10 }}"
                        step="0.5"
                        value="{{ $givenMarks }}"
                        {{ $isObjective && $isCorrect ? 'readonly' : '' }}
                    >
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
