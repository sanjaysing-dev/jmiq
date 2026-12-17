<div class="modal fade" id="add_faq" tabindex="-1" aria-labelledby="add_faq" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <h6 class="sub-title create_sub_title">{{ __('add_faq') }}</h6>
            <button type="button" class="btn-close modal-close" data-bs-dismiss="modal"
                aria-label="Close"></button>
            <div class="form_div">
                <form action="{{ route('exam-faqs.store') }}" method="POST" class="form">
                    @csrf
                    <input type="hidden" name="exam_id" value="{{ $examdata->id }}">
                    <input type="hidden" class="is_modal" value="0">
                    <div class="row gx-20">
                        <div class="col-12">
                            <div class="mb-4">
                                <label for="question" class="form-label">{{ __('question') }}</label>
                                <input type="text" class="form-control rounded-2" id="question"
                                    placeholder="{{ __('enter_question') }}" name="question">
                                <div class="nk-block-des text-danger">
                                    <p class="question_error error"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="editor-wrapper mb-4">
                                <label for="answer" class="form-label">{{ __('answer') }}</label>
                                <textarea class="summernote" id="answer" placeholder="{{ __('enter_answer') }}" name="answer"></textarea>
                                <div class="nk-block-des text-danger">
                                    <p class="answer_error error"></p>
                                </div>
                            </div>
                        </div>
                        <!-- End Currency Name -->

                    </div>
                    <!-- END Permissions Tab====== -->
                    <div class="d-flex justify-content-end align-items-center mt-30">
                        <button type="submit" class="btn sg-btn-primary">{{ __('submit') }}</button>
                        @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="edit_faq" tabindex="-1" aria-labelledby="edit_faq" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <h6 class="sub-title create_sub_title">{{ __('edit_faq') }}</h6>
            <button type="button" class="btn-close modal-close" data-bs-dismiss="modal"
                aria-label="Close"></button>
            <div class="form_div">
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="add_quiz" tabindex="-1" aria-labelledby="add_quiz" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <h6 class="sub-title">{{ __('add_quiz') }}</h6>
            <button type="button" class="btn-close modal-close" data-bs-dismiss="modal"
                aria-label="Close"></button>
            <form action="{{ route('quizzes.store') }}" method="post" class="form"
                enctype="multipart/form-data">@csrf
                <div class="row gx-20">
                    <input type="hidden" name="course_id" value="{{ $examdata->id }}">
                    <input type="hidden" name="section_id" class="section_id">
                    <input type="hidden" class="is_modal" value="0">
                    <div class="col-6">
                        <div class="mb-4">
                            <label class="form-label">{{ __('title') }}</label>
                            <input type="text" name="title" class="form-control rounded-2"
                                placeholder="{{ __('enter_title') }}">
                            <div class="nk-block-des text-danger">
                                <p class="title_error error"></p>
                            </div>
                        </div>
                    </div>
                    <!-- End Lesson Title -->
                    <div class="col-6">
                        <div class="mb-4">
                            <label class="form-label">{{ __('duration') }} ({{ __('in_minutes') }})</label>
                            <input type="number" name="duration" class="form-control rounded-2"
                                placeholder="e.g.30">
                            <div class="nk-block-des text-danger">
                                <p class="duration_error error"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-4">
                            <label class="form-label">{{ __('total_marks') }}</label>
                            <input type="number" name="total_marks" class="form-control rounded-2"
                                placeholder="e.g.100">
                            <div class="nk-block-des text-danger">
                                <p class="total_marks_error error"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-4">
                            <label class="form-label">{{ __('pass_marks') }}</label>
                            <input type="number" name="pass_marks" class="form-control rounded-2"
                                placeholder="e.g.50">
                            <div class="nk-block-des text-danger">
                                <p class="pass_marks_error error"></p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-12 mb-4">
                        <label for="certificate_included">{{ __('certificate_included') }}</label>
                        <div class="setting-check">
                            <input type="checkbox" id="certificate_included" name="certificate_included"
                                value="1">
                            <label for="certificate_included"></label>
                        </div>
                    </div>
                    <div class="d-flex gap-12 mb-4 ">
                        <label for="status">{{ __('status') }}</label>
                        <div class="setting-check">
                            <input type="checkbox" id="status" name="status" value="1" checked>
                            <label for="status"></label>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn sg-btn-primary">{{ __('save') }}</button>
                        @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="add_assignment" tabindex="-1" aria-labelledby="add_assignment" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <h6 class="sub-title">{{ __('add_assignment') }}</h6>
            <button type="button" class="btn-close modal-close" data-bs-dismiss="modal"
                aria-label="Close"></button>
            <form action="{{ route('assignments.store') }}" method="post"  id="assignmentForm" class="form"
                enctype="multipart/form-data">@csrf
                <div class="row gx-20">
                    <input type="hidden" name="course_id" value="{{ $examdata->id }}">
                    <div class="col-6">
                        <div class="mb-4">
                            <label class="form-label">{{ __('title') }}</label>
                            <input type="text" name="title" class="form-control rounded-2"
                                placeholder="{{ __('enter_title') }}">
                            <div class="nk-block-des text-danger">
                                <p class="title_error error"></p>
                            </div>
                        </div>
                    </div>
                    <!-- End Lesson Title -->

                    <div class="col-6">
                        <div class="mb-4">
                            <div class="mb-20">
                                <label for="datePicker" class="form-label">{{ __('deadline') }} (m/d/Y)</label>
                                <input type="datetime-local" name="deadline"
                                    class="form-control rounded-2">
                            </div>
                            <div class="nk-block-des text-danger">
                                <p class="deadline_error error"></p>
                            </div>
                        </div>
                    </div>
                    <!-- End Video Link -->

                   