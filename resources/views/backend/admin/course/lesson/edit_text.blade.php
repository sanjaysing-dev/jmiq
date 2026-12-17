<form action="{{ route('lessons.update', $lesson->id) }}" method="POST" class="form" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row gx-20">
        <input type="hidden" name="course_id" value="{{ $lesson->course_id }}">
        <input type="hidden" name="section_id" class="section_id" value="{{ $lesson->section_id }}">
        <input type="hidden" class="is_modal" value="0">
        <input type="hidden" name="lesson_type" value="text">
        <div class="{{ $lesson->lesson_type == 'doc' ? 'col-12' : 'col-6' }}">
            <div class="mb-4">
                <label class="form-label">{{ __('title') }}</label>
                <input type="text" name="title" class="form-control rounded-2" id="videoLessonTitle"
                    placeholder="{{ __('enter_title') }}" value="{{ $lesson->title }}">
                <div class="nk-block-des text-danger">
                    <p class="title_error error"></p>
                </div>
            </div>
        </div>
        <!-- End Lesson Title -->



        <div class="col-lg-12">
            <div class="mb-4">
                <label class="form-label">{{ __('description') }}</label>
                <textarea class="form-control ai_description" name="description" placeholder="{{ __('enter_description') }}">{{ $lesson->description }}</textarea>
            </div>
        </div>
        <!-- End Course Description -->

        <div class="col-lg-12 p-0">
            <div class="custom-checkbox">
                <label>
                    <input type="checkbox" name="is_free" value="1" {{ $lesson->is_free == 1 ? 'checked' : '' }}>
                    <span class="ms-12">{{ __('free') }}</span>
                </label>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn sg-btn-primary">{{ __('save') }}</button>
            @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
        </div>
    </div>
</form>
