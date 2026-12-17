@extends('frontend.layouts.master')
@section('title', __('Question Answers'))
<link rel="stylesheet" href="{{static_asset('frontend/css/qa-style.css')}}?v={{ setting('current_version') }}">
@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<section class="blog-area py-5">
    <div class="container">

        {{-- Breadcrumb-like heading --}}
        <div class="row">
            <div class="col-12 mb-4">
                <h2 class="fw-bold">
                    @if($activeClassId)
                        {{ optional($classes->firstWhere('id',$activeClassId))->name }} {{ __('Question Answers') }}
                        @if($activeSubjectId)
                            — {{ optional(optional($subjectsByClass->get($activeClassId))->firstWhere('id',$activeSubjectId))->name }}
                        @endif
                        @if($activeTopicId)
                            — {{ optional($topics->firstWhere('id', $activeTopicId))->name }}
                        @endif
                    @else
                        {{ __('All Question Answers') }}
                    @endif
                </h2>
            </div>
        </div>

        {{-- TOP FILTERS --}}
        <div class="row">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2 align-items-center sticky-top bg-white shadow-sm p-3 rounded-3 mb-4"
                     style="top:70px; z-index:2;">

                    {{-- Loop Classes --}}
                    @foreach($classes as $class)
                        <div class="dropdown">
                            <button class="btn btn-outline-primary rounded-pill px-3 dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('For') }} {{ $class->name }}
                            </button>
                            <ul class="dropdown-menu shadow" style="max-height:320px; overflow:auto;">
                                @forelse(($subjectsByClass->get($class->id) ?? collect()) as $sub)
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('question-answer', ['class' => $class->id, 'subject' => $sub->id]) }}">
                                            {{ $class->name }} - {{ $sub->name }}
                                        </a>
                                    </li>
                                @empty
                                    <li><span class="dropdown-item text-muted">{{ __('No subjects') }}</span></li>
                                @endforelse
                            </ul>
                        </div>
                    @endforeach

                    {{-- Topics Dropdown --}}
                    @if($activeSubjectId && $topics->count())
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary rounded-pill px-3 dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ $activeTopicId
                                    ? optional($topics->firstWhere('id',$activeTopicId))->name
                                    : __('Select Topic') }}
                            </button>
                            <ul class="dropdown-menu shadow" style="max-height:320px; overflow:auto;">
                                @foreach($topics as $topic)
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('question-answer', ['class' => $activeClassId, 'subject' => $activeSubjectId, 'topic' => $topic->id]) }}">
                                            {{ $topic->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <div class="row">
            {{-- LEFT: Q&A LIST --}}
            <div class="col-lg-8 _qa">
                <div class="row g-3">
                    @forelse($questions as $qa)
                        <div class="col-12">
                            <div class="card h-100 shadow-sm border-0 rounded-3 hover-shadow">
                                <div class="card-body">
                                    {{-- Make question clickable --}}
                                    <h5 class="card-title mb-2">
                                        <a href="{{ route('question-answer.show',$qa->slug) }}"
                                           class="stretched-link text-decoration-none text-dark fw-semibold">
                                            {{ Str::limit(strip_tags($qa->question), 160) }}
                                        </a>
                                    </h5>

                                    {{-- Answer Preview --}}
                                    @if($qa->answer)
                                        <p class="card-text text-muted mb-2">
                                          {{ Str::limit(html_entity_decode(strip_tags($qa->answer)), 220) }}

                                        </p>
                                    @else
                                        <p class="text-muted"><em>{{ __('No answer yet') }}</em></p>
                                    @endif

                                    {{-- Meta --}}
                                    <div class="d-flex flex-wrap gap-2 mt-3">
                                        @foreach($qa->classrooms as $c)
                                            <span class="badge rounded-pill badge bg-black text-dark border">{{ $c->name }}</span>
                                        @endforeach
                                        @foreach($qa->subjects as $s)
                                            <span class="badge rounded-pill badge bg-info text-dark">Subject: {{ $s->name }}</span>
                                        @endforeach
                                        @foreach($qa->topics as $t)
                                            <span class="badge rounded-pill badge bg-warning text-dark">Topic: {{ $t->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        @include('frontend.not_found', ['title'=> 'Question'])
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-center">
                    {{ $questions->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>

            {{-- RIGHT: Sidebar --}}
            <div class="col-lg-4">
                <div class="blog-sidebar">
                    @if($activeClassId)
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-warning-subtle fw-bold">
                                {{ __('Subject Wise Question Answers ') }}{{ optional($classes->firstWhere('id',$activeClassId))->name }}
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width:70px;">#</th>
                                                <th>{{ __('Subjects') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($subjectListForSelectedClass as $i => $sub)
                                                <tr>
                                                    <td class="fw-semibold">{{ $i + 1 }}</td>
                                                    <td>
                                                        <a href="{{ route('question-answer', ['class' => $activeClassId, 'subject' => $sub->id]) }}"
                                                           class="text-decoration-none">
                                                            {{ $sub->name }}
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="2" class="text-center text-muted p-3">
                                                        {{ __('No subjects found') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary-subtle fw-bold">
                                {{ __('Browse by Class') }}
                            </div>
                            <div class="list-group list-group-flush">
                                @foreach($classes as $c)
                                    <a href="{{ route('question-answer', ['class' => $c->id]) }}"
                                       class="list-group-item list-group-item-action">
                                        {{ $c->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
