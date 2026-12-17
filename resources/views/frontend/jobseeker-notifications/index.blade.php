@extends('frontend.layouts.master')  
@section('title', __('Notification'))

@section('content')
<style>
     .bg-light-blue {
        background-color: #dcd6f7 !important;  /* light purple/blue */
    }
    i.fas.fa-ellipsis-v {
    transform: rotate(90deg);
}

@media screen and (max-width: 767px) {
.job-ui {
    padding-bottom: 170px;
}
}
</style>
<section class="py-5 {{ auth()->user()->education == 'jobseeker' ? 'container py-4' : '' }}">
    <div class="container-fluid">

        <div class="row job-ui">
            {{-- Sidebar --}}
                @if(auth()->user()->education !== 'jobseeker')
                @include('frontend.profile.sidebar')
                @endif

            {{-- Main content --}}
            <div class="{{ auth()->user()->education == 'jobseeker' ? 'col-12' : 'col-md-9' }}">
                <h3>Your Notifications</h3>

                @if(session('success'))
                    <div class="alert alert-success" id="success-alert">{{ session('success') }}</div>
                @endif

                <div class="mb-3">
                    @if($notifications->isNotEmpty())
                        <form method="POST" 
                            action="{{ $hasUnread ? route('jobseeker.notifications.markAllRead') : route('jobseeker.notifications.markAllUnRead') }}" 
                            class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-primary">
                                Mark All {{ $hasUnread ? 'Read' : 'Unread' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('jobseeker.notifications.deleteAll') }}" 
      class="d-inline delete-all-form">
    @csrf
    <button type="button" class="btn btn-sm btn-secondary btn-delete-all">
        Delete All
    </button>
</form>

                    @endif
                </div>


                <ul class="list-group">
                    @forelse($notifications as $notification)
                        <li class="list-group-item d-flex justify-content-between align-items-center {{ strtolower($notification->status) == 'unread' ? 'bg-light-blue' : '' }}">
                            <div>
                                <strong>{{ $notification->title }}</strong>
                                <p>{!! $notification->description !!}</p>
                                <small>Status: {{ ucfirst($notification->status) }}</small>
                            </div>

                            <div>
                                

                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm" type="button" id="dropdownMenu{{ $notification->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i> {{-- 3 dot icon --}}
                                    </button>

                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenu{{ $notification->id }}">
                                        <li>
                                            <form method="POST" action="{{ route('jobseeker.notifications.destroy', $notification->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-secondary" style="color: #212529 !important; font-size: 14px;">
                                                    <i class="fas fa-trash-alt me-2"></i> Delete
                                                </button>
                                            </form>
                                            <form method="POST" 
                                                action="{{ route('jobseeker.notifications.changeStatus', [$notification->id, $notification->status === 'unread' ? 'read' : 'unread']) }}" 
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-sm border-0 bg-transparent shadow-none m-l-10 d-flex align-items-center gap-1 text-decoration-none 
                                                            {{ $notification->status === 'unread' ? 'text-success' : 'text-secondary' }}" style="color: #212529 !important; font-size: 14px; padding: 0 0 0 6px;">
                                                    <i class="fa {{ $notification->status === 'unread' ? 'fa-envelope-open' : 'fa-envelope' }}"></i>
                                                    <span style="padding: 0 0 0 7px;">
                                                        Mark as {{ $notification->status === 'unread' ? 'Read' : 'Unread' }}
                                                    </span>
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
 <script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButton = document.querySelector('.btn-delete-all');
    const deleteForm = document.querySelector('.delete-all-form');

    deleteButton.addEventListener('click', function () {
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to delete all notifications. This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete all',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                deleteForm.submit();
            }
        });
    });
});
</script>
@endpush
