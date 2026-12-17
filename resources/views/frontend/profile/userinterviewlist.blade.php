@extends('frontend.layouts.master')

@section('content')
<section class="my-balance-section py-5 {{ auth()->user()->education == 'jobseeker' ? 'container py-4' : '' }}">
    <div class="container">
        <div class="row">
              @if(auth()->user()->education !== 'jobseeker')
                @include('frontend.profile.sidebar')
                @endif

            <div class="{{ auth()->user()->education == 'jobseeker' ? 'col-12' : 'col-md-9' }}"> {{-- Full Width on Right --}}
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4">{{ __('Job Applications') }}</h5>
                      <p>Current Time: {{ now()->format('d M Y, h:i A') }}</p>
                      <br>
                        @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Job Title') }}</th>
                                        <th>{{ __('Applied On') }}</th>
                                         <th>{{ __('Interview Time&Date') }}</th>
                                          <th>{{ __('Telephonic Interview Time&Date') }}</th>
                                         <th>{{ __('Mode') }}</th>
                                         <th>{{ __('Company name') }}</th>
                                        <th>{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($applications as $application)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ optional($application->job)->title ?? 'N/A' }}</td>
                                            <td>{{ $application->created_at->format('d M Y') }}</td>
                                             <td>
                                              @if(isset($application->interview) && $application->interview->scheduled_time)
                                                {{ \Carbon\Carbon::parse($application->interview->scheduled_time)->format('d M Y, h:i A')  }}
                                              @else
                                              --
                                              @endif
                                               
                                            </td>
                                              <td>
                                              @if(isset($application->interview) && $application->interview->telephonic_interview)
                                                {{ \Carbon\Carbon::parse($application->interview->telephonic_interview)->format('d M Y, h:i A')  }}
                                              @else
                                              --
                                              @endif
                                               
                                            </td>
                                             <td>
    <div class="d-flex gap-3">
        @if(isset($application->interview->room_id))
            <span>Online</span>
        @endif
        @if(isset($application->interview->telephonic_interview))
            <span>Telephonic</span>
        @endif
    </div>
</td>

                                               <td>{{ optional($application->job)->company_name ?? 'N/A' }}</td>
                                            <td>
                                           
    @if(isset($application->interview) && $application->interview->scheduled_time)
        <span class="countdown text-muted"
              data-countdown="{{ \Carbon\Carbon::parse($application->interview->scheduled_time)->toIso8601String() }}"
              data-room="{{ $application->interview->room_id }}">
            Loading...
        </span>
    @else
        <span class="text-danger">Not Scheduled</span>
    @endif
</td>

                                               
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">No applications found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $applications->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div> {{-- end col --}}
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Get server time once
    fetch("{{ route('server.time') }}")
        .then(res => res.json())
        .then(data => {
            const serverTime = data.server_time * 1000; // ms
            const localTime = new Date().getTime();
            const offset = serverTime - localTime; // correction

            const countdowns = document.querySelectorAll(".countdown");

            countdowns.forEach(el => {
                const targetTime = new Date(el.dataset.countdown).getTime();
                const roomId = el.dataset.room;

                function updateCountdown() {
                    const now = new Date().getTime() + offset;
                    const distance = targetTime - now;

                    if (distance <= -60000) {
                        // Interview expired (more than 1 min past scheduled time)
                        el.className = "countdown text-danger fw-bold";
                        el.innerHTML = "Expired";
                        clearInterval(timer);
                    } 
                    else if (distance <= 60000) {
                        // Interview can be joined
                        el.className = "countdown";
                        el.innerHTML = `<a href="/join-interview/${roomId}" 
                                          target="_blank" 
                                          class="btn btn-sm btn-success fw-bold">
                                          Join Interview
                                        </a>`;
                        clearInterval(timer);
                    } 
                    else {
                        // Show countdown
                        const hours = Math.floor(distance / (1000 * 60 * 60));
                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                        let timeLeft = "";
                        if (hours > 0) {
                            timeLeft = `${hours}h ${minutes}m left`;
                        } else {
                            timeLeft = `${minutes}m ${seconds}s left`;
                        }

                        el.className = "countdown text-warning fw-semibold";
                        el.innerHTML = timeLeft;
                    }
                }

                const timer = setInterval(updateCountdown, 1000);
                updateCountdown();
            });
        })
        .catch(err => {
            console.error("Server time fetch error:", err);
        });
});
</script>

@endsection
