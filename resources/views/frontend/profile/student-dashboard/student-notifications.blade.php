@extends('frontend.layouts.master')  
@section('title', __('Notification'))

@section('content')
<style>
     .bg-light-blue {
        background-color: #dcd6f7 !important;  
    }
    i.fas.fa-ellipsis-v {
        transform: rotate(90deg);
    }
    @media screen and (max-width: 767px) {
    .stu-ui {
    width: 200px;
}
.stu-mob{
    padding-bottom: 160px;
}
}


</style>
<section class="py-5 {{ auth()->user()->education == 'student' ? 'container py-4' : '' }}">
    <div class="container-fluid">

        <div class="row stu-mob">
            {{-- Main content --}}
            <div class="{{ auth()->user()->education == 'student' ? 'col-12' : 'col-md-9' }}">
                <h3>Your Notifications</h3>

                @if(session('success'))
                    <div class="alert alert-success" id="success-alert">{{ session('success') }}</div>
                @endif

                <div class="mb-3">
                    @if($notifications->isNotEmpty())
                        <form method="POST" 
                            action="{{ $hasUnread ? route('student.notifications.markAllRead') : route('student.notifications.markAllUnRead') }}" 
                            class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-primary">
                                Mark All {{ $hasUnread ? 'Read' : 'Unread' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('student.notifications.deleteAll') }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-secondary">Delete All</button>
                        </form>
                    @endif
                </div>


                <ul class="list-group">
                    @forelse($notifications as $notification)
                        <li class="list-group-item d-flex justify-content-between align-items-center {{ strtolower($notification->status) == 'unread' ? 'bg-light-blue' : '' }}">
                            <div class="stu-ui">
                                <strong>{{ $notification->title }}</strong>
                                <p>{!! $notification->description !!}</p>
                                <small>Status: {{ ucfirst($notification->status) }}</small>
                            </div>

                            <div>
                                

                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm" type="button" id="dropdownMenu{{ $notification->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenu{{ $notification->id }}">
                                        
                                        <!-- Delete -->
                                        <li>
                                            <form method="POST" action="{{ route('student.notifications.destroy', $notification->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-trash-alt me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>

                                        <!-- Mark Read/Unread -->
                                        <li>
                                            <form method="POST" action="{{ route('student.notifications.changeStatus', [$notification->id, $notification->status === 'unread' ? 'read' : 'unread']) }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-envelope me-2"></i>
                                                    Mark as {{ $notification->status === 'unread' ? 'Read' : 'Unread' }}
                                                </button>
                                            </form>
                                        </li>

                                    </ul>
                                </div>


                            </div>
                        </li>
                    @empty
                        <li class="list-group-item">No notifications found.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        
    </div>
</section>
@endsection
@push('js')
 <script>
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500); 
            }
        }, 5000); 
 </script>
@endpush
