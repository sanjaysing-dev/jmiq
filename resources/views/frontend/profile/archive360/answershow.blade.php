@extends('frontend.layouts.master')
@section('title', __('Question Answer'))

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<section class="blog-area p-t-40 p-b-40">
    <div class="container-fluid">

        {{-- Breadcrumb / Heading --}}
        <div class="row mb-3">
            <div class="col-12">
                <h2 class="fw-bold mb-2">{{ __('Question Answer') }}</h2>
                <p class="text-muted small mb-0">
                    {{ __('Find answers related to your class, subject, and topic.') }}
                </p>
            </div>
        </div>

        {{-- FILTERS (same style as main page) --}}
      
        
                    <a href="{{ route('question-answer') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        ← {{ __('Back to All Questions') }}
                    </a>
              
      

        {{-- Main Content --}}
        <div class="row g-4">
            {{-- LEFT: Main Q&A --}}
            <div class="col-lg-8">
                <div class="p-4 shadow-sm bg-white rounded-3 h-100">
                    <h3 class="fw-semibold mb-3">{{ $qa->question }}</h3>

                    {{-- Meta Info --}}
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($qa->classrooms as $c)
                            <span class="badge bg-black text-white">Class: {{ $c->name }}</span>
                        @endforeach
                        @foreach($qa->subjects as $s)
                            <span class="badge bg-info text-dark">Subject: {{ $s->name }}</span>
                        @endforeach
                        @foreach($qa->topics as $t)
                            <span class="badge bg-warning text-dark">Topic: {{ $t->name }}</span>
                        @endforeach
                    </div>

                    {{-- Answer --}}
                    @if($qa->answer)
                        <div class="mb-4 lh-lg fs-6 text-dark">
                            {!! $qa->answer !!}
                        </div>
                    @else
                        <p class="text-muted"><em>{{ __('No answer yet') }}</em></p>
                    @endif
                </div>
            </div>

            {{-- RIGHT: Related --}}
            <div class="col-lg-4">
                <div class="blog-sidebar">
                    <div class="widget p-4 shadow-sm bg-white rounded-3">
                        <h5 class="widget-title-v2 mb-3 fw-semibold">{{ __('Related Questions') }}</h5>
                        <ul class="list-unstyled mb-0">
                            @forelse($related as $r)
                                <li class="mb-2">
                                    <a href="{{ route('question-answer.show', $r->slug) }}" 
                                       class="text-decoration-none text-dark d-block p-2 rounded hover-bg-light">
                                        {{ Str::limit(strip_tags($r->question), 80) }}
                                    </a>
                                </li>
                            @empty
                                <li><span class="text-muted small">{{ __('No related questions found') }}</span></li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
    .hover-bg-light:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection
