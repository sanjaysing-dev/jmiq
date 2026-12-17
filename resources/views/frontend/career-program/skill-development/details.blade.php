@extends('frontend.layouts.master')

@section('content')
    <section class="purchase-courses-section py-5">
        <div class="container">
            <!-- Back to Profile Button -->
            <div class="d-flex justify-content-between align-items-center mb-4">
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <!-- Video and Course Details -->
                <div class="col-md-8">
                    <!-- Video Player -->
                    <div class="video-box">
                        @if (($course->video_type === 'vimeo' || $course->video_type === 'upload') && isset($vimeoId) && !empty($vimeoId))
                            {{-- Vimeo / Uploaded Video (stored on Vimeo) --}}
                            <div class="ratio ratio-16x9">
                                <iframe
                                    src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&title=0&byline=0&portrait=0"
                                    frameborder="0"
                                    allow="autoplay; fullscreen"
                                    allowfullscreen>
                                </iframe>
                            </div>

                        @elseif ($course->video_type === 'youtube' && !empty($course->video_url))
                            {{-- YouTube Video --}}
                            @php
                                function getYoutubeId($url) {
                                    // Match both watch?v= and shorts/ formats
                                    if (preg_match('/(?:v=|\/shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
                                        return $matches[1];
                                    }
                                    return null;
                                }

                                $youtubeId = getYoutubeId($course->video_url);
                            @endphp

                            @if ($youtubeId)
                                <div class="ratio ratio-16x9">
                                    <iframe
                                        src="https://www.youtube.com/embed/{{ $youtubeId }}?rel=0"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @endif
                        @endif

                    </div>



                    <!-- Course Details -->
                    @if (isset($course))
                        <div class="mt-4">
                            <h3>{{ $course->title ?? 'Course Title Unavailable' }}</h3>
                            <p>{{ $course->description ?? 'No description available.' }}</p>
                        </div>
                    @endif

                    <!-- Download Writeup -->
                    @if (isset($documents) && !empty($documents->documents))
                        <div class="mt-4">
                            <a href="{{ asset($documents->documents) }}"
                               target="_blank"
                               class="btn btn-primary download-btn">
                                Download Writeup about Skill Development
                            </a>
                        </div>
                    @endif

                    <!-- FAQs -->
                    @if (!empty($skillFAQ))
                        <h5 class="mt-5">FAQs</h5>
                        <div class="accordion" id="faqAccordion">
                            @foreach ($skillFAQ as $faq)
                                @php $faqId = 'faq' . $loop->index; @endphp
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="{{ $faqId }}-heading">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $faqId }}"
                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                aria-controls="{{ $faqId }}">
                                            {{ $faq->faq_title ?? 'Untitled FAQ' }}
                                        </button>
                                    </h2>
                                    <div id="{{ $faqId }}"
                                         class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                         aria-labelledby="{{ $faqId }}-heading"
                                         data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            {!! $faq->faq_description ?? 'No description provided.' !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Jobs You Can Apply -->
                    @if (!empty($jobs))
                        <div class="jobs-btn mt-5">
                            <h3 class="apply-job-h3">Jobs You Can Apply</h3>
                            <p>Here are some jobs relevant to this skill:</p>
                            <div class="row">
                                @foreach ($jobs as $job)
                                    <div class="col-md-12 mb-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title m-0">{{ $job->title ?? 'Untitled Job' }}</h5>
                                                @if (isset($appliedJobIds) && in_array($job->id, $appliedJobIds))
                                                    <span class="badge bg-success m-0">Already Applied</span>
                                                @endif
                                                <h6 class="card-subtitle mb-2 text-muted mt-2">
                                                    {{ $job->company_name ?? 'Unknown Company' }} — {{ $job->location ?? 'Unknown Location' }}
                                                </h6>
                                                <p class="card-text">
                                                    <strong>Type:</strong> {{ $job->job_type ?? 'N/A' }} |
                                                    <strong>Industry:</strong>
                                                    {{ $industries->firstWhere('id', $job->industry)->name ?? 'N/A' }}
                                                </p>
                                                <a href="{{ route('all-jobs.show', $job->id) }}"
                                                   class="btn btn-outline-primary btn-sm rounded-pill mt-2">
                                                    Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Latest Questions and Query -->
                <div class="col-md-4">
                    <!-- Latest Questions -->
                    @if (!empty($skillDiscussion))
                        <h5 class="mb-3">Latest Questions (About this Skill)</h5>
                        @if ($skillDiscussion->count() > 0)
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                @foreach ($skillDiscussion as $discussion)
                                    <div class="mb-3">
                                        <h6 class="question-title">{{ $discussion->question ?? 'Untitled Question' }}</h6>
                                        <p class="mb-1">{{ $discussion->answer ?? 'No answer provided.' }}</p>
                                        @if (!$loop->last)
                                            <hr>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @endif
                    <!-- Query Submission -->
                    <h5 class="mb-3 mt-5">Query</h5>
                    <p><strong>Submit Your Query about Skill</strong></p>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            @if (isset($query))
                                <div class="alert alert-info">
                                    <strong>You have already submitted a query for this skill.</strong><br>
                                    <em>Your query:</em> <br>
                                    {{ $query->query }}
                                </div>
                            @elseif (auth()->check())
                                <form class="form" action="{{ route('skill.query') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                    <input type="hidden" name="skill_id" value="{{ $course_id ?? '' }}">
                                    <input type="hidden" name="skill_slug" value="{{ $slug ?? '' }}">
                                    <div class="mb-3">
                                        <textarea id="query" name="query" class="form-control" rows="5"
                                                  placeholder="Write your query here..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary text-white w-100">Submit</button>
                                </form>
                            @else
                                <div class="alert alert-warning">
                                    Please <a href="{{ route('login') }}">log in</a> to submit a query.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection