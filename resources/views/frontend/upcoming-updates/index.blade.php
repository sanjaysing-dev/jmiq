@extends('frontend.layouts.master')
@section('title', "Upcoming Updates")
@section('content')
<style>
    .custom-accordion .accordion-button {
        background-color: #0336a1;
        color: white;
    }

    .custom-accordion .accordion-button:not(.collapsed) {
        background-color: #0336a1;
        color: white;
        box-shadow: none;
    }

    .custom-accordion .accordion-body {
        background-color: #f8f9fa; /* optional: light background for content */
        color: #333;
    }
    .accordion-body .row > div {
        padding: 10px;
    }

    /* Change arrow color to white */
    .custom-accordion .accordion-button::after {
        filter: brightness(0) invert(1); /* turns arrow white */
    }
</style>

<div class="container mt-5 pb-5">
    <div class="row">
        
        <div class="columns" style="margin: 25px 0 0 0px;">
            <h1> Upcoming Update : {{ $section_detail->title }} </h1>
           @if($lessons && count($lessons) > 0)
            <h3 style="margin: 25px 0 0 0px;">Lessons : </h3>
            @foreach($lessons as $d => $lsn)
                <div class="accordion mb-4 custom-accordion" id="lessonAccordion_{{ $lsn->id }}">
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading_lesson_{{ $lsn->id }}">
            <button class="accordion-button collapsed" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapse_lesson_{{ $lsn->id }}"
                aria-expanded="false"
                aria-controls="collapse_lesson_{{ $lsn->id }}">
                {{ $lsn->title }}
            </button>
        </h2>
        <div id="collapse_lesson_{{ $lsn->id }}"
            class="accordion-collapse collapse"
            aria-labelledby="heading_lesson_{{ $lsn->id }}"
            data-bs-parent="#lessonAccordion_{{ $lsn->id }}">
            <div class="accordion-body">
                <div class="row align-items-start">
                    @if(!empty($lsn->image))
                    <div class="col-md-4 text-center">
                        @php
                            $originalImage = '';

                            if (is_array($lsn->image)) {
                                foreach ($lsn->image as $img) {
                                    if (Str::contains($img, 'original')) {
                                        $originalImage = $img;
                                        break;
                                    }
                                }
                            } else {
                                $originalImage = $lsn->image;
                            }
                        @endphp

                       
                            <img src="{{ asset($originalImage) }}" alt="Sample" class="img-fluid rounded mb-3" style="max-height: 250px;">
                    </div>
                    @endif

                    <div class="col-md-8">
                         <p><strong>Description:</strong></p>
                            <div class="rich-content">
                                {!! $lsn->description !!}
                            </div>
                     @if(!empty($lsn->source_data))
                        <hr>
                        <h6><strong>Highlights:</strong></h6>
                        <ul>
                            <li>
                            @if(is_array($lsn->source_data))
                                @foreach($lsn->source_data as $s=>$file)
                                                        @php
                                                            $parts = explode('/', $file);
                                                            $last = end($parts);

                                                        @endphp
                                    @if($s!='storage')

                                            <a href="{{ route('download.file', ['filename' => $lsn->id]) }}" class="d-block mb-1">
                                                <i class="fas fa-download"></i> {{ $last }}
                                            </a>
                                    @endif
                                @endforeach
                            @else
                                <a href="{{$lsn->source_data}}" target="_blank">
                                    <i class="fas fa-download"></i> {{ $lsn->source_data }}
                                </a>
                            @endif
                            </li>
                        </ul>
                        
                     @endif 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


            @endforeach
            @endif
        </div>
        @if($quizes && count($quizes) > 0)
        <div class="columns" style="margin: 50px 0 0 0px;">
            <h3>Quiz :</h3>
            @foreach($quizes as $q => $quiz)
                <div class="accordion mb-4 custom-accordion" id="quizAccordion_{{ $quiz->id }}">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading_quiz_{{ $quiz->id }}">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse_quiz_{{ $quiz->id }}"
                                aria-expanded="false"
                                aria-controls="collapse_quiz_{{ $quiz->id }}">
                                {{ $quiz->title }}
                            </button>
                        </h2>
                        <div id="collapse_quiz_{{ $quiz->id }}"
                            class="accordion-collapse collapse"
                            aria-labelledby="heading_quiz_{{ $quiz->id }}"
                            data-bs-parent="#quizAccordion_{{ $quiz->id }}">
                            <div class="accordion-body">
                                <p><strong> Marks: </strong> {{ $quiz->total_marks }}</p>
                                <p><strong>Pass Marks: </strong> {{ $quiz->pass_marks }}</p>
                                <p><strong>Certifications Any: </strong>{{ $quiz->certificate_included == 1 ? 'Yes' : 'No' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>
        @endif
    </div>
</div>

@push('css')
    <link rel="stylesheet" href="{{ static_asset('frontend/css/star-rating-svg.css') }}">
@endpush

@push('js')
    <script src="{{ static_asset('frontend/js/jquery.star-rating-svg.js') }}"></script>
@endpush

@endsection
