@if(request('style') == 'list')
    <div class="col-md-12 col-sm-6">
        <div class="course-item" data-aos="fade-up" data-aos-delay="{{ $key+=100 }}">
            <a href="{{ route('exam.details', $exam->seo_title) }}" target="_blank" class="course-item-thumb">
                <img src="{{ getFileLink('295x248', $exam->image) }}" alt="{{ $exam->title }}">
            </a>
            <div class="course-item-body">
                <div class="course-item-header">
                    <ul class="course-category">
                        <li>
                          {{ $exam->category->lang_title ?? '' }}
                        </li>
                    </ul>
                    @if($exam->total_rating)
                        <div class="rating-review">
                            <span class="total-review"><i class="fas fa-star"></i>{{ number_format($exam->total_rating,2) }}</span>
                        </div>
                    @endif
                </div>

                {{-- Title + Details button aligned --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="title mb-0">
                        <a href="{{ route('exam.details', $exam->seo_title) }}">{{ $exam->title }}</a>
                    </h4>
                    <a href="{{ route('exam.details', $exam->seo_title) }}" class="template-btn btn-sm">{{ __('details') }}</a>
                </div>

                <ul class="course-item-info mt-2">
                    @if($exam->total_question)
                        <li><i class="fal fa-file-alt"></i> {{ $exam->total_question }} {{__('questions') }}</li>
                    @endif
                    @if($exam->total_enrolled > 0)
                        <li><i class="fal fa-user-friends"></i> {{ $exam->total_enrolled }} {{__('attempts') }}</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
@else
    <div class="{{ $col }} col-sm-6" data-aos="fade-up" data-aos-delay="{{ 200 * $key + 1 }}">
        <div class="course-item _height_exam">
            <a href="{{ route('exam.details', $exam->seo_title) }}" class="course-item-thumb">
                <img src="{{ getFileLink('402x248', $exam->image) }}" alt="{{ $exam->title }}">
            </a>
            <div class="course-item-body p-0">
                <div class="course-item-body-inner">
                    <div class="course-item-header course-item-info justify-content-end">
                        <ul class="course-category">
                            <li>{{ $exam->category->lang_title ?? '' }}</li>
                        </ul>
                        @if($exam->total_rating)
                            <ul class="course-item-info justify-content-end">
                                <li class="rating-review">
                                    <span class="total-review"><i class="fas fa-star"></i>{{ number_format($exam->total_rating,2) }}</span>
                                </li>
                            </ul>
                        @endif
                    </div>

                    {{-- Title + Details button aligned --}}
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h4 class="title mb-0">
                            <a href="{{ route('exam.details', $exam->seo_title) }}">{{ $exam->title }}</a>
                        </h4>
                        <a href="{{ route('exam.details', $exam->seo_title) }}" class="template-btn btn-sm">{{ __('details') }}</a>
                    </div>

                    <ul class="course-item-info mt-2">
                        @if($exam->total_question)
                            <li><i class="fal fa-file-alt"></i> {{ $exam->total_question }} {{__('questions') }}</li>
                        @endif
                        @if($exam->total_enrolled > 0)
                            <li><i class="fal fa-user-friends"></i> {{ $exam->total_enrolled }} {{__('attempts') }}</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
