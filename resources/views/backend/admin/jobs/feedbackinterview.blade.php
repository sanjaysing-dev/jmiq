@php
    $layout = (auth()->user()->role_id == 7)
        ? 'backend.layouts.companymaster'
        : 'backend.layouts.master';
@endphp

@extends($layout)

@section('title', 'Interview Feedback - Room ' . ($roomId ?? ''))

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Interview Feedback <small class="text-muted">Room: {{ $roomId }}</small></h4>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>

    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @if($feedbacks->isEmpty())
        <div class="alert alert-warning">
            No feedback found for this room.
        </div>
    @else
        <div class="list-group">
            @foreach($feedbacks as $fb)
                <div class="list-group-item mb-3 shadow-sm">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            {{-- sender avatar (if available) --}}
                            @if(optional($fb->sender)->avatar)
                                <img src="{{ getFileLink('80x80', $fb->sender->avatar) }}" alt="Avatar" class="rounded-circle" width="56" height="56">
                            @else
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                                    {{ optional($fb->sender)->first_name ? strtoupper(substr($fb->sender->first_name,0,1)) : 'U' }}
                                </div>
                            @endif
                        </div>

                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ optional($fb->sender)->first_name }} {{ optional($fb->sender)->last_name }}</strong>
                                    <small class="text-muted"> • {{ ucfirst($fb->receiver_role) ?? '' }}</small>
                                </div>
                                <div class="text-end text-muted small">
                                    {{ $fb->created_at->format('Y-m-d H:i') }}
                                </div>
                            </div>

                            <div class="mt-2">
                                <p class="mb-1" style="white-space: pre-wrap;">{{ $fb->feedback }}</p>
                            </div>

                          
                            <div class="mt-2">
                                <small class="text-muted">Room ID: {{ $fb->room_id }}</small>
                               
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
