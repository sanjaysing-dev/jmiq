@extends('frontend.layouts.master')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">{{ $lecture->title }}</h2>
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
   
 

    <div class="row">
        {{-- Video --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    @if($vimeoId)
                        <div class="ratio ratio-16x9">
                            <iframe
                                src="https://player.vimeo.com/video/{{ $vimeoId }}?autoplay=0&title=0&byline=0&portrait=0"
                                frameborder="0"
                                allow="autoplay; fullscreen"
                                allowfullscreen>
                            </iframe>
                        </div>
                    @else
                        <div class="p-3 text-center text-muted">Video not available.</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Chat & Participants --}}
        <div class="col-lg-4">
            {{-- Chat --}}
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
                            <button class="btn btn-primary" type="submit"><i class="bi bi-arrow-up fs-6"></i></button>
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

                    <form method="POST" id="addParticipantTranningForm" action="{{ route('training.participant.add', $lecture->id) }}">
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
        </div>
    </div>
</div>
@push('css')
<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}" rel="stylesheet">
<style>
    .form-control {
    padding: 1.375rem .75rem !important;
    }
</style>
@endpush

@endsection
@push('js')
<script>
    window.lectureData = {
        lectureId: {{ $lecture->id }},
        groupId: "{{ $groupId }}",
        auth: {
            id: {{ auth()->id() }},
            name: "{{ auth()->user()->name }}"
        },
        csrf: "{{ csrf_token() }}",
        messageUrl: "{{ route('training.message.send', $lecture->id) }}",
        participantUrl: "{{ route('training.participant.add', $lecture->id) }}",
        socketServer: (window.location.hostname === "localhost")
            ? "http://localhost:3001"
            : window.location.hostname + ":3001"
    };
</script>

<script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script src="{{ static_asset('frontend/js/lecture_chat.js') }}"></script>
@endpush