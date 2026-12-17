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


                <div class="accordion mb-4 custom-accordion" id="lessonAccordion_{{ $section_detail->id }}">
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading_lesson_{{ $section_detail->id }}">
            <button class="accordion-button collapsed" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapse_lesson_{{ $section_detail->id }}"
                aria-expanded="false"
                aria-controls="collapse_lesson_{{ $section_detail->id }}">
                {{ $section_detail->title }}
            </button>
        </h2>
        <div id="collapse_lesson_{{ $section_detail->id }}"
            class="accordion-collapse collapse"
            aria-labelledby="heading_lesson_{{ $section_detail->id }}"
            data-bs-parent="#lessonAccordion_{{ $section_detail->id }}">
            <div class="accordion-body">
                <div class="row align-items-start">
                  
                    <div class="col-md-4 text-center">


                        <img src="{{ getFileLink('80x80', $section_detail->image) }}" alt="{{ $section_detail->title }}">
                    </div>
                   

                    <div class="col-md-8">
                         <p><strong>Description:</strong></p>
                            <div class="rich-content">
                                {!! $section_detail->description !!}
                            </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

        </div>

    </div>
</div>

@push('css')
    <link rel="stylesheet" href="{{ static_asset('frontend/css/star-rating-svg.css') }}">
@endpush

@push('js')
    <script src="{{ static_asset('frontend/js/jquery.star-rating-svg.js') }}"></script>
@endpush

@endsection
