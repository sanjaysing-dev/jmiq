@extends('backend.layouts.master')
@section('title', __('Edit Question Answer'))
@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Question Answer') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('qandanswer.update', $qandanswer->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row gx-20 add-coupon">

                            <!-- Class Single Select -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="classroom_id" class="form-label">{{ __('Class') }}</label>
                                    <select name="classroom_id" id="classroom_id" class="form-control select2">
                                        <option value="">{{ __('Select Class') }}</option>
                                        @foreach($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}"
                                                {{ $selectedClass == $classroom->id ? 'selected' : '' }}>
                                                {{ $classroom->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Subject Single Select -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="class_subject_id" class="form-label">{{ __('Subject') }}</label>
                                    <select name="class_subject_id" id="class_subject_id" class="form-control select2">
                                        <option value="">{{ __('Select Subject') }}</option>
                                        {{-- dynamically loaded --}}
                                    </select>
                                </div>
                            </div>

                            <!-- Topic Single Select -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_id" class="form-label">{{ __('Topic') }}</label>
                                    <select name="topic_id" id="topic_id" class="form-control select2">
                                        <option value="">{{ __('Select Topic') }}</option>
                                        {{-- dynamically loaded --}}
                                    </select>
                                </div>
                            </div>

                            <!-- Question -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="question" class="form-label">{{ __('Question') }}</label>
                                    <textarea class="form-control" id="question" name="question" rows="3">{{ old('question', $qandanswer->question) }}</textarea>
                                </div>
                            </div>

                            <!-- Answer -->
                            <div class="editor-wrapper">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label mb-1">{{ __('Answer') }}</label>
                                    @include('backend.common.ai_btn', [
                                        'name' => 'answer',
                                        'length' => '259',
                                        'topic' => 'answer',
                                        'use_case' => 'long answer',
                                        'long_description' => 1,
                                    ])
                                </div>
                                <textarea class="answer_description"
                                          name="answer">{!! old('answer', $qandanswer->answer) !!}</textarea>
                            </div>

                            <!-- Keywords -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="keywords" class="form-label">{{ __('Keywords') }}</label>
                                    <input type="text" class="form-control rounded-2" id="keywords" name="keywords"
                                           value="{{ old('keywords', $qandanswer->keywords) }}" placeholder="e.g. algebra, equations, math">
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn sg-btn-primary">{{ __('Update') }}</button>
                            </div>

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
    $(document).ready(function () {
        $('.select2').select2({ width: '100%' });

        let selectedSubject = "{{ $selectedSubject }}";
        let selectedTopic   = "{{ $selectedTopic }}";

        // Load subjects when class changes
        $('#classroom_id').on('change', function () {
            let classId = $(this).val();
            selectedSubject = ""; // reset if user changes class
            selectedTopic   = ""; // reset topic too

            if (classId) {
                $.ajax({
                    url: "{{ route('get.subjects.by.class') }}",
                    type: "GET",
                    data: { class_id: classId },
                    success: function (data) {
                        $('#class_subject_id').empty().append('<option value="">{{ __("Select Subject") }}</option>');
                        $('#topic_id').empty().append('<option value="">{{ __("Select Topic") }}</option>');
                        $.each(data, function (key, subject) {
                            $('#class_subject_id').append('<option value="' + subject.id + '">' + subject.name + '</option>');
                        });
                    }
                });
            } else {
                $('#class_subject_id').empty().append('<option value="">{{ __("Select Subject") }}</option>');
                $('#topic_id').empty().append('<option value="">{{ __("Select Topic") }}</option>');
            }
        });

        // Load topics when subject changes
        $('#class_subject_id').on('change', function () {
            let subjectId = $(this).val();
            let classId   = $('#classroom_id').val();
            selectedTopic = ""; // reset topic if subject changes

            if (subjectId) {
                $.ajax({
                    url: "{{ route('get.topics.by.subject') }}",
                    type: "GET",
                    data: { subject_id: subjectId, class_id: classId },
                    success: function (data) {
                        $('#topic_id').empty().append('<option value="">{{ __("Select Topic") }}</option>');
                        $.each(data, function (key, topic) {
                            $('#topic_id').append('<option value="' + topic.id + '">' + topic.name + '</option>');
                        });
                    }
                });
            } else {
                $('#topic_id').empty().append('<option value="">{{ __("Select Topic") }}</option>');
            }
        });

        // -------- Initial Load (for edit) --------
       // -------- Initial Load (for edit) --------
let initClassId = $('#classroom_id').val();
if (initClassId) {
    $.ajax({
        url: "{{ route('get.subjects.by.class') }}",
        type: "GET",
        data: { class_id: initClassId },
        success: function (data) {
            $('#class_subject_id').empty().append('<option value="">{{ __("Select Subject") }}</option>');
            $.each(data, function (key, subject) {
                let selected = (subject.id == selectedSubject) ? 'selected' : '';
                $('#class_subject_id').append('<option value="' + subject.id + '" ' + selected + '>' + subject.name + '</option>');
            });

            // ✅ If a subject is already selected, load topics for it
            if (selectedSubject) {
                $.ajax({
                    url: "{{ route('get.topics.by.subject') }}",
                    type: "GET",
                    data: { subject_id: selectedSubject, class_id: initClassId },
                    success: function (topics) {
                        $('#topic_id').empty().append('<option value="">{{ __("Select Topic") }}</option>');
                        $.each(topics, function (key, topic) {
                            let selected = (topic.id == selectedTopic) ? 'selected' : '';
                            $('#topic_id').append('<option value="' + topic.id + '" ' + selected + '>' + topic.name + '</option>');
                        });
                    }
                });
            } else {
                $('#topic_id').empty().append('<option value="">{{ __("Select Topic") }}</option>');
            }
        }
    });
}


        $('.answer_description').summernote({ height: 210 });
    });

</script>
@endpush

@push('css_asset')
 <script src="{{ static_asset('frontend/css/jsdelivr.select2.min.css') }}"></script>
@endpush

@push('js_asset')
 <script src="{{ static_asset('frontend/js/jsdelivr-select2.min.js') }}"></script>
@endpush
