@extends('frontend.layouts.master')
@section('title', 'My Marks by Class')

@section('content')
<link rel="stylesheet" href="{{ static_asset('frontend/css/achieve-course-style.css') }}?v={{ time() }}">

<div>
    <div class="row">
        <div class="col-2">
        {{-- Sidebar (only for non-jobseekers) --}}
        
                @include('frontend.profile.new-sidebar')
            
        </div>
        <div class="col-9">
        {{-- Main content --}}
        <div class="{{ auth()->user()->education != 'jobseeker' ? 'col-lg-12 col-md-9 p-l-100' : 'col-12 p-l-100' }}">
            <div class="d-md-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Classes with Your Marks</h2>
                <div>
                    <a href="{{ route('marks.create') }}" class="btn btn-primary">Add Marks</a>
                </div>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" id="success-alert" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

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
            @endif

            {{-- Class Cards --}}
            @forelse($classes as $class)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center m-2">
                        <h5 class="mb-0">{{ $class->name }}</h5>
                        <div class="dropdown dropup">
                            <button class="btn btn-link text-secondary p-0" type="button" id="marksAction{{ $class->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v fa-lg"></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="marksAction{{ $class->id }}">
                                <li>
                                    <a href="{{ route('marks.edit', $class->id) }}" class="dropdown-item">
                                        <i class="fas fa-edit me-2"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('marks.destroy', $class->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="dropdown-item btn-delete">
                                            <i class="fas fa-trash-alt me-2"></i> Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No marks entered yet.</p>
            @endforelse
        </div>
      </div>
    </div>
</div>

{{-- SweetAlert Delete Confirmation --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: "Delete all marks for this class?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endsection
