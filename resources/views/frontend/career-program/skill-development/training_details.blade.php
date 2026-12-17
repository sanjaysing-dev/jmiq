@extends('frontend.layouts.master')
@section('content')
<link rel="stylesheet" href="{{ static_asset('frontend/css/language-training-style.css') }}?v={{ time() }}">
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
    </div>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <script>

        setTimeout(function () {
            let alert = document.getElementById('success-alert');
            if (alert) {

                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);
    </script>
    @endif


    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <div class="container my-4">
        <div class="row _moduleui">
            <!-- Video Section -->
            <div class="col-md-8 mt-5">
                <div class="video-box mt-3">
                    @if (($lecture->video_type === 'vimeo' || $lecture->video_type === 'upload') && isset($vimeoId) && !empty($vimeoId))
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&title=0&byline=0&portrait=0"
                                frameborder="0"
                                allow="autoplay; fullscreen"
                                allowfullscreen
                                style="width:100%; height:100%; object-fit:contain;">
                            </iframe>
                        </div>

                    @elseif ($lecture->video_type === 'youtube' && !empty($lecture->video_path))
                        @php
                            function getYoutubeId($url) {
                                // Match watch?v=, shorts/, or youtu.be/
                                if (preg_match('/(?:v=|\/shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
                                    return $matches[1];
                                }
                                return null;
                            }

                            $youtubeId = getYoutubeId($lecture->video_path);
                        @endphp

                        @if ($youtubeId)
                            <div class="ratio ratio-16x9">
                                <iframe
                                    src="https://www.youtube.com/embed/{{ $youtubeId }}?rel=0"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                    style="width:100%; height:100%; object-fit:contain;">
                                </iframe>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Heading + Description + Download -->
                <div class="heading-section row mt-5 pt-4">
                    <h3>{{ $lecture->title ?? '' }}</h3>
                    <p>{{ $lecture->description ?? '' }}</p>
                    @if ($document)
                        <a href="{{ asset($document->documents) }}" class="btn btn-primary _download w-50 mt-5">
                            Download Document / PDF
                        </a>
                    @endif
                </div>
            </div>


            <!-- Right Column -->
            <div class="col-md-4">
            <!-- Latest Discussions -->
                <div class="latest-discussions">
                    <h5>Latest Discussions</h5>
                    <div class="card shadow-sm mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><strong><i class="bi bi-chat-dots me-1"></i> Live Chat</strong></span>
                        </div>
                        <div class="card-body p-3 bg-light" style="max-height: 400px; overflow-y: auto;" id="chatBox">
                            @foreach ($messages as $msg)
                                <div class="d-flex mb-2 {{ $msg->user_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                                    <div class="p-2 rounded shadow-sm" style="max-width: 75%; background-color: {{ $msg->user_id === auth()->id() ? '#d1e7dd' : '#f8f9fa' }};">
                                        <strong class="text-primary">{{ $msg->user->name }}:</strong>
                                        <div>{{ $msg->message }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="card-footer p-2">
                            <form id="chatForm">
                                @csrf
                                <div class="input-group">
                                    <input type="text" id="chatInput" name="message" class="form-control" placeholder="Type your message..." autocomplete="off">
                                    <button class="btn btn-primary" type="submit"><i class="bi bi-send"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    {{-- Participants --}}
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <strong><i class="bi bi-people-fill me-1"></i> Participants</strong>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-3">
                                @foreach($participants as $user)
                                    <li><i class="bi bi-person-fill text-secondary me-1"></i>{{ $user->name }}</li>
                                @endforeach
                            </ul>

                            <form method="POST" id="addParticipantCareerForm" action="{{ route('training.participant.add.career', $lecture->id) }}">
                                @csrf
                                <input type="hidden" name="user_id" id="selectedUserId">
                                 <input type="hidden" name="lecturetitle" id="lectureTitle"  value="{{$lecture->title ?? ''}}">

                                <div class="d-flex gap-2">
                                    <div class="dropdown flex-grow-1">
                                        <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="userDropdownBtn">
                                            Add a user
                                        </button>
                                        <ul class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto;">
                                            @foreach ($availableUsers as $user)
                                                <li>
                                                    <a class="dropdown-item user-option" href="#" data-id="{{ $user->id }}">
                                                        <i class="bi bi-person-circle me-2"></i>{{ $user->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="bi bi-person-plus-fill"></i>
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                    <!--  -->
                </div>

                <!-- Service Banner -->
                <div class="service-banner">
                    <img src="https://picsum.photos/400/220" alt="Service Banner">
                </div>
            </div>
        </div>
    </div>
<!--  -->
</div>
@push('css')
<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}" rel="stylesheet">
<link href="{{ static_asset('frontend/css/bootstrap-icons.css') }}" rel="stylesheet">

<style>
    .form-control {
    padding: 1.375rem .75rem !important;
    }
</style>
@endpush
@endsection
@push('js')
<script>
    window.careerLectureData = {
        lectureId: {{ $lecture->id }},
        groupId: "{{ $groupId }}",
        auth: {
            id: {{ auth()->id() }},
            name: "{{ auth()->user()->name }}"
        },
        csrf: "{{ csrf_token() }}",
        messageUrl: "{{ route('training.message.send.career', $lecture->id) }}",
        participantUrl: "{{ route('training.participant.add.career', $lecture->id) }}",
        socketServer: (window.location.hostname === "localhost")
            ? "http://localhost:3001"
            : window.location.hostname + ":3001",
        invitationType: "career"
    };
</script>

<script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script src="{{ static_asset('frontend/js/career_chat.js') }}"></script>
@endpush
