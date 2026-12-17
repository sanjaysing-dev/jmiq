@extends('frontend.layouts.master')
@section('title', __('exam'))
@section('content')

<div class="container mt-5">
    <div class="row">
        <!-- Left Column: Main Content -->
        <div class="col-lg-8">
            <!-- Exam Title and Tagline -->
            <h1>{{ $exam->title }}</h1>
            <h5 class="text-muted">{{ $exam->tagline }}</h5>
            <p><strong>Exam Date:</strong> {{ \Carbon\Carbon::parse($exam->exam_date)->format('F d, Y') }}</p>

            <!-- Navigation Tabs -->
            <ul class="nav nav-tabs mt-4" id="examTab" role="tablist" style="
    position: static;
    position: sticky;
    top: 90px;
    z-index: 1000;
    background-color: white; 
    border-bottom: 1px solid #dee2e6;';;
">
                <li class="nav-item"><a class="nav-link active" href="#overview">Overview</a></li>
                <li class="nav-item"><a class="nav-link" href="#prepare">How to Prepare</a></li>
                <li class="nav-item"><a class="nav-link" href="#dates">Important Dates</a></li>
                <li class="nav-item"><a class="nav-link" href="#links">Important Links</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQs</a></li>
            </ul>

            <!-- Core Sections -->
            <div id="overview" class="mt-4">
                <h4>Test Structure</h4>
                <p>{!! $exam->overview !!}</p>
            </div>

            <div id="prepare" class="mt-4">
                <h4>How to Prepare</h4>
                <p>{!! $exam->how_to_prepare !!}</p>
            </div>

            <div id="dates" class="mt-4">
                <h4>Important Dates</h4>
                <ul>
                    <li>{!!$exam->important_dates !!}</li>
                  
                </ul>
            </div>

            <div id="links" class="mt-4">
                <h4>Important Links</h4>
                <p> {!! $exam->important_links !!}</p>
            </div>

            <div id="faq" class="mt-4">
                <h4>Frequently Asked Questions</h4>
                @if(isset($exam->faqs))
                @foreach($exam->faqs as $faq)
                    <div class="accordion mb-2" id="faqAccordion{{ $loop->index }}">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $loop->index }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $loop->index }}">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                            <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    {!! $faq->answer !!}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                @endif
            </div>
        </div>

        <!-- Right Column: Sidebar -->
        <div class="col-lg-4">
            <img src="{{ getFileLink('original_image', $exam->image) }}" class="img-fluid mb-3" alt="{{ $exam->title }}">
            
        </div>
    </div>
</div>
<br></br>
<!-- Optional: Smooth Scrolling -->


@endsection

@push('js')
<script src="{{ static_asset('frontend/js/exam_detail.js') }}"></script>
@endpush

