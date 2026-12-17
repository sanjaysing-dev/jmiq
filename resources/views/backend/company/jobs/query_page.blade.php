@extends('backend.layouts.master')
@section('title', __('Jobs'))


@section('content')
<div class="container my-4">
    <h3 class="mb-3">Queries for {{ $job->title }} ({{ $job->company_name }})</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Reply form -->
    <div class="card mb-4">
        <div class="card-header">Reply to Candidate</div>
        <div class="card-body">
            <form method="POST" action="{{ route('company.queries.reply') }}">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <input type="hidden" name="user_id" value="{{ $user_id }}">

                <div class="mb-3">
                    <label class="form-label">Reply</label>
                    <textarea name="reply" class="form-control" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Send Reply</button>
            </form>
        </div>
    </div>

    <!-- List all queries -->
    <h5>All Queries</h5>
    <ul class="list-group">
        @forelse($queries as $q)
            <li class="list-group-item">
                <strong>{{ $q->user->name ?? 'User' }}</strong>: {{ $q->query }}
                <small class="d-block text-muted">{{ $q->created_at->format('d M Y h:i A') }}</small>
            </li>
        @empty
            <li class="list-group-item text-muted">No queries found</li>
        @endforelse
    </ul>
</div>
@endsection
