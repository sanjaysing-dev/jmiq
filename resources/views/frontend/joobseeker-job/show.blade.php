@extends('frontend.layouts.master')
@section('title', $job->title)

@section('content')
<div class="container py-5">
    <div class="card p-4 shadow-sm rounded">

        {{-- ✅ Top: Job Header with Apply/Login Button --}}
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h2 class="text-primary mb-1">{{ $job->title }}</h2>
                <p class="mb-1"><strong>Company:</strong> {{ $job->company_name }}</p>
                <p class="mb-1"><strong>Location:</strong> {{ $job->location }}</p>
                <p class="mb-1"><strong>Type:</strong> {{ $job->job_type }}</p>
                <p class="mb-1"><strong>Salary Range:</strong> {{ $job->salary_range }}</p>
                <p class="mb-1">
                    <strong>Industry:</strong>
                    {{ optional($industries->firstWhere('id', $job->industry))->name ?? 'N/A' }}
                </p>
                <p class="mb-0"><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->application_deadline)->format('d M Y') }}</p>
            </div>

            {{-- ✅ Top-right Button --}}
            <div>
                @auth
                    @if(isset($jobApp->id))
                        <span class="badge bg-success p-2">✅ Applied Successfully</span>
                    @else                        
                        @if(!in_array($job->id, $appliedJobIds))
                            <form method="POST" action="{{ route('jobs.direct.apply', $job->id) }}" class="p-0" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" value="{{ Auth()->id() }}" name="user_id">
                                <button type="submit"
                                    style="background-color: #003366; border-color: #003366;"
                                    class="btn btn-primary btn-sm">
                                    Apply Now
                                </button>
                            </form>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary" style="background-color: #003366; border-color: #003366; color: white;">
                        Login to Apply
                    </a>
                @endauth
            </div>
        </div>

        <hr>

        {{-- ✅ Description --}}
        <h5>Description</h5>
        <div>{!! nl2br(e($job->description)) !!}</div>

        {{-- ✅ Bottom Button --}}
        <div class="mt-4 text-end">
            @auth
                @if(isset($jobApp->id))
                    <p style="color: green; font-weight: bold;">
                        ✅ {{ __('Applied Successfully') }}
                    </p>
                @else
                    @if(!in_array($job->id, $appliedJobIds))
                        <form method="POST" action="{{ route('jobs.direct.apply', $job->id) }}" class="p-0" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ Auth()->id() }}" name="user_id">
                            <button type="submit"
                                style="background-color: #003366; border-color: #003366;"
                                class="btn btn-primary btn-sm">
                                Apply Now
                            </button>
                        </form>
                    @endif
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary" style="background-color: #003366; border-color: #003366; color: white;">
                    Login to Apply
                </a>
            @endauth
        </div>

    </div>
</div>
@endsection
