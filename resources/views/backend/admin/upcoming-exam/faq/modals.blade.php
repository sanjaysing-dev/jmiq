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
