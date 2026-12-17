@extends('backend.layouts.master')
@section('title', __('Add Questions to Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Add Questions for: ') }} <strong>{{ $test->title }}</strong></h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('storeQuestions', $test->id) }}" method="POST" class="form" novalidate>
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

                        <div class="col-lg-12 mb-4">
                            <label class="form-label">{{ __('Questions (Rating Type)') }}</label>
                            <div id="question-container">
                                <div class="question-item mb-2 d-flex align-items-center">
                                    <input type="text" name="questions[]" class="form-control rounded-2" placeholder="{{ __('Enter question...') }}" required>
                                    <button type="button" class="btn btn-danger ms-2 remove-question">×</button>
                                </div>
                            </div>
                            <button type="button" id="add-question" class="btn btn-outline-primary mt-2">
                                {{ __('+ Add Question') }}
                            </button>
                        </div>

                        <div class="col-lg-12 d-flex justify-content-end mt-4">
                            <button type="submit" class="btn sg-btn-primary">{{ __('Save Questions') }}</button>
                            @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('js')
<script>
document.getElementById('add-question').addEventListener('click', function() {
    const container = document.getElementById('question-container');
    const div = document.createElement('div');
    div.classList.add('question-item', 'mb-2', 'd-flex', 'align-items-center');
    div.innerHTML = `
        <input type="text" name="questions[]" class="form-control rounded-2" placeholder="Enter question..." required>
        <button type="button" class="btn btn-danger ms-2 remove-question">×</button>
    `;
    container.appendChild(div);
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-question')) {
        e.target.closest('.question-item').remove();
    }
});
</script>
@endpush
