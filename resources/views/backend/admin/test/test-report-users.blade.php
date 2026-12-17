@extends('backend.layouts.master')
@section('title', __('View Report'))

@section('content')

<div class="card">
    <div class="card-header">
        <h4 class="mb-0">
            Test Report – {{ $test->title }}
        </h4>
    </div>

    <div class="card-body">

        @if($attempts->count() > 0)
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User Name</th>
                        <th>User Email</th>
                        <th>Attempted At</th>
                        <th>Result</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($attempts as $key => $att)
                        <tr>
                            <td>{{ $attempts->firstItem() + $key }}</td>
                            <td>{{ $att->user->name ?? 'N/A' }}</td>
                            <td>{{ $att->user->email ?? 'N/A' }}</td>
                            <td>{{ $att->created_at ? $att->created_at->format('d M Y h:i A') : '---' }}</td>
                            <td>
                                <a href="{{ route('test-report.user-result', [$test_id, $att->user->id]) }}"
                                    class="btn btn-outline-primary btn-sm">
                                        View Result
                                </a>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $attempts->links('pagination::bootstrap-5') }}
            </div>

        @else
            <p class="text-center text-muted">No users have attempted this test yet.</p>
        @endif


        <div class="mb-3">
            <a href="{{ route('test-report') }}" class="btn btn-secondary">Back to Test Report</a>
        </div>
    </div>
</div>

@endsection
