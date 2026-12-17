@extends('backend.layouts.master')
@section('title', 'Add Questions')

@section('content')
<div class="container mt-4">
    <h3>Add Questions to: {{ $test->title }}</h3>
    
    <p class="text-muted">Maximum Questions Allowed: <strong>{{ $secData->question_count }}</strong></p>

    <div id="question-limit-alert" class="alert alert-warning d-none">
        You can only add up to {{ $secData->question_count }} questions.
    </div>

    <form action="{{ route('company.question.store', $secData->id) }}" method="POST">
        @csrf
       @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div id="questions-wrapper">
            <!-- First Question Block -->
            <div class="question-block border p-3 rounded mb-4">
                <div class="mb-3">
                    <label>Question</label>
                    <input type="text" name="questions[0][question]" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <select name="questions[0][type]" class="form-control type-select" required>
                        <option value="mcq">MCQ</option>
                        <option value="true_false">True/False</option>
                        <option value="short_answer">Short Answer</option>
                    </select>
                </div>

                <div class="options-section mb-3">
                    <label>Options</label>
                    <div class="input-group mb-2">
                        <input type="text" name="questions[0][options][]" class="form-control" placeholder="Option 1">
                        <button type="button" class="btn btn-danger remove-option">×</button>
                    </div>
                    <div class="input-group mb-2">
                        <input type="text" name="questions[0][options][]" class="form-control" placeholder="Option 2">
                        <button type="button" class="btn btn-danger remove-option">×</button>
                    </div>
                    <button type="button" class="btn btn-sm btn-primary add-option">Add Option</button>
                </div>

                <div class="mb-3">
                    <label>Correct Answer</label>
                    <input type="text" name="questions[0][correct_answer]" class="form-control" required>
                </div>

                <button type="button" class="btn btn-danger remove-question">Remove Question</button>
            </div>
        </div>

        <button type="button" class="btn btn-secondary mb-3" id="add-question">+ Add Another Question</button>
        <br>
        <button type="submit" class="btn btn-success">Submit All Questions</button>
        <a href="{{ route('company.question.index', $secData->id) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

@push('js')
<script>
    let questionIndex = 1;
    const maxQuestions = {{ $secData->question_count }};

    document.getElementById('add-question').addEventListener('click', function () {
        const wrapper = document.getElementById('questions-wrapper');
        const currentCount = wrapper.querySelectorAll('.question-block').length;

        if (currentCount >= maxQuestions) {
            document.getElementById('question-limit-alert').classList.remove('d-none');
            return;
        }

        document.getElementById('question-limit-alert').classList.add('d-none');

        const questionBlock = document.createElement('div');
        questionBlock.classList.add('question-block', 'border', 'p-3', 'rounded', 'mb-4');

        questionBlock.innerHTML = `
            <div class="mb-3">
                <label>Question</label>
                <input type="text" name="questions[${questionIndex}][question]" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Type</label>
                <select name="questions[${questionIndex}][type]" class="form-control type-select" required>
                    <option value="mcq">MCQ</option>
                    <option value="true_false">True/False</option>
                    <option value="short_answer">Short Answer</option>
                </select>
            </div>
            <div class="options-section mb-3">
                <label>Options</label>
                <div class="input-group mb-2">
                    <input type="text" name="questions[${questionIndex}][options][]" class="form-control" placeholder="Option 1">
                    <button type="button" class="btn btn-danger remove-option">×</button>
                </div>
                <div class="input-group mb-2">
                    <input type="text" name="questions[${questionIndex}][options][]" class="form-control" placeholder="Option 2">
                    <button type="button" class="btn btn-danger remove-option">×</button>
                </div>
                <button type="button" class="btn btn-sm btn-primary add-option">Add Option</button>
            </div>
            <div class="mb-3">
                <label>Correct Answer</label>
                <input type="text" name="questions[${questionIndex}][correct_answer]" class="form-control" required>
            </div>
            <button type="button" class="btn btn-danger remove-question">Remove Question</button>
        `;

        wrapper.appendChild(questionBlock);
        questionIndex++;
    });

    // Handle dynamic options & removals
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('add-option')) {
            const parent = e.target.closest('.options-section');
            const index = parent.closest('.question-block').querySelector('input[name^="questions"]').name.match(/\d+/)[0];

            const inputGroup = document.createElement('div');
            inputGroup.classList.add('input-group', 'mb-2');
            inputGroup.innerHTML = `
                <input type="text" name="questions[${index}][options][]" class="form-control" placeholder="Option">
                <button type="button" class="btn btn-danger remove-option">×</button>
            `;
            parent.insertBefore(inputGroup, e.target);
        }

        if (e.target.classList.contains('remove-option')) {
            e.target.closest('.input-group').remove();
        }

        if (e.target.classList.contains('remove-question')) {
            e.target.closest('.question-block').remove();
            document.getElementById('question-limit-alert').classList.add('d-none');
        }
    });

    // Show/hide options section based on type
    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('type-select')) {
            const type = e.target.value;
            const optionsSection = e.target.closest('.question-block').querySelector('.options-section');
            if (['mcq', 'true_false'].includes(type)) {
                optionsSection.style.display = 'block';
            } else {
                optionsSection.style.display = 'none';
            }
        }
    });
</script>
@endpush