@extends('backend.layouts.master')
@section('title', __('Create New Question Answer'))
@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Create New Question Answer') }}</h3>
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

                    <form action="{{ route('qandanswer.store') }}" method="POST">
                        @csrf

                        <div class="row gx-20 add-coupon">

                            <!-- Class Single Select -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="classroom_id" class="form-label">{{ __('Class') }}</label>
                                    <select name="classroom_id" id="classroom_id" class="form-control select2">
                                        <option value="">{{ __('Select Class') }}</option>
                                        @foreach($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}"
                                                {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}>
                                                {{ $classroom->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="classroom_id_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Subjects Single Select (Dynamic) -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="class_subject_id" class="form-label">{{ __('Subjects') }}</label>
                                    <select name="class_subject_id" id="class_subject_id" class="form-control select2">
                                        <option value="">{{ __('Select Subject') }}</option>
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="class_subject_id_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Topics Single Select (Dynamic) -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_id" class="form-label">{{ __('Topics') }}</label>
                                    <select name="topic_id" id="topic_id" class="form-control select2">
                                        <option value="">{{ __('Select Topic') }}</option>
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_id_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Question -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="question" class="form-label">{{ __('Question') }}</label>
                                    <textarea class="form-control" id="question" name="question" rows="3">{{ old('question') }}</textarea>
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
                                          name="answer">{!! old('answer') !!}</textarea>
                            </div>

                            <!-- Keywords -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="keywords" class="form-label">{{ __('Keywords') }}</label>
                                    <input type="text" class="form-control rounded-2" id="keywords" name="keywords"
                                           value="{{ old('keywords') }}" placeholder="e.g. algebra, equations, math">
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn sg-btn-primary">{{ __('Submit') }}</button>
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
        $('.select2').select2({
            placeholder: "Select option",
            allowClear: true,
            width: '100%'
        });

        // Load Subjects when Class changes
        $('#classroom_id').on('change', function () {
            let classId = $(this).val();
            if (classId) {
                $.ajax({
                    url: "{{ route('get.subjects.by.class') }}",
                    type: "GET",
                    data: { class_id: classId },
                    success: function (data) {
                        $('#class_subject_id').empty().append('<option value="">{{ __("Select Subject") }}</option>');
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

        // Load Topics when Subject changes
        $('#class_subject_id').on('change', function () {
            let subjectId = $(this).val();
            let classId   = $('#classroom_id').val();
            if (subjectId) {
                $.ajax({
                    url: "{{ route('get.topics.by.subject') }}",
                    type: "GET",
                    data: { subject_id: subjectId,class_id: classId},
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
    });

    $('.answer_description').summernote({
        height: 210
    });
</script>
@endpush

@push('css_asset')
 <script src="{{ static_asset('frontend/css/jsdelivr.select2.min.css') }}"></script>
@endpush

@push('js_asset')
 <script src="{{ static_asset('frontend/js/jsdelivr-select2.min.js') }}"></script>
@endpush
