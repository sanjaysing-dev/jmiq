@extends('frontend.layouts.master')
@section('title', __('profile_dashboard'))
@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/uclass-style.css')}}?v={{ setting('current_version') }}">
    <!--====== Start Profile Dashboard Section ======-->
    <section class="profile-dashboard-section p-t-50 p-b-80 p-b-md-50 p-t-sm-30">
        <div class="container py-4">
            <div class="row">
                @if(session('success'))
                    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="col-md-12">
                    <div class="dashboard-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="section-title-v3 color-dark m-b-40 m-b-sm-15">
                                    <h4 class="mb-3">Upcoming Classes List</h4>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                             <div class="col-lg-12 mb-4">
                                <h4>Filter Upcoming Classes</h4>
                                <form method="GET" class="filter-form" action="{{ route('student.upcoming-classes') }}">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-3 object-center">
                                                <label for="class_id" class="form-label"><strong>Class</strong></label>
                                                <select name="class_id" id="class_id" class="form-control rounded-2">
                                                    <option value="">{{ __('Select Class') }}</option>
                                                    @for ($i = 1; $i <= 12; $i++)
                                                        <option value="{{ $i }}" {{ request('class_id') == $i ? 'selected' : '' }}>
                                                            {{ $i }}
                                                        </option>
                                                    @endfor
                                                </select>
                                        </div>

                                        <div class="col-md-3 object-center">
                                            <label for="subject_id" class="form-label"><strong>Subject</strong></label>
                                            <select name="subject_id" id="subject_id" class="rounded-2">
                                                <option value="">All Subjects</option>
                                                @foreach($subjects as $subject)
                                                    <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                                        {{ $subject->title ?? $subject->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3 object-center">
                                            <label for="topic_title" class="form-label"><strong>Topic Name</strong></label>
                                            <input type="text" name="topic_title" id="topic_title" value="{{ request('topic_title') }}" class="form-control" placeholder="Enter topic">
                                        </div>

                                        {{-- Filter Button --}}
                                        <div class="col-md-3 d-flex gap-2">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-search me-1"></i> Filter
                                            </button>
                                            <a href="{{ route('student.upcoming-classes') }}" class="btn btn-secondary w-100">
                                                <i class="fas fa-undo me-1"></i> Reset
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!--  -->
                        <div class="container teacher-wrapper">
                            @forelse($tutionClass as $class)
                                @php
                                    $slots = json_decode($class->booking_slots, true);
                                @endphp
                                <div class="teacher-card mt-5">
                                    <!-- LEFT SIDE -->
                                    <div class="teacher-left">
                                        
                                         @if(!empty($class->topic_image))
                                            <img src="{{ asset('public/' . $class->topic_image) }}" alt="Topic Image" class="img-thumbnail" width="180" id="preview-existing">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1502685104226-ee32379fefbe?w=300" alt="Teacher" class="teacher-img">
                                        @endif
                                        <div>
                                            <div class="d-flex align-items-center mb-1">
                                                <h6 class="teacher-name mb-0">{{ $class->topic_title }}
                                                  <span class="teacher-badge">Class {{ $class->class_id }}</span>
                                                </h6>
                                            </div>
                                            

                                            <p class="teacher-lang mb-1">
                                                <i class="fa fa-book-open me-2"></i>
                                                {{ $class->subject->title ?? 'N/A' }}
                                            </p>

                                            <p class="teacher-desc mb-2">
                                                {{ Str::limit($class->topic_description, 200, '...') }}
                                            </p>
                                            <a class="learn" href="{{ route('student.class-details', $class->id) }}">Learn more</a>
                                        </div>
                                    </div>

                                    <!-- RIGHT SIDE -->
                                    <div class="teacher-right">
                                        <div class="d-flex align-items-start mb-2">
                                            <div>
                                                <div class="teacher-price">₹{{ $class->price_inr }}</div>
                                                <div class="teacher-duration">{{ $class->topic_duration }}-min lesson</div>
                                            </div>
                                        </div>

                                        @php
                                            $now = \Carbon\Carbon::now();

                                            $isBooked = isset($bookedClasses[$class->id]);
                                            $booking = $isBooked ? $bookedClasses[$class->id] : null;

                                            $shouldShowBooked = $isBooked && $now->lessThan($booking['end']);
                                        @endphp

                                        @if($shouldShowBooked)
                                            <span class="btn btn-trial mb-2 bg-success-bl">Already Booked</span>
                                        @else
                                            <a href="{{ route('student.class-details', $class->id) }}" class="btn btn-trial mb-2">Book lesson</a>
                                        @endif


                                        
                                    </div>
                                </div>
                            @empty
                                 <div class="teacher-card mt-5">
                                    <p>No upcoming classes found.</p>
                                 </div>
                            @endforelse
                        </div>


<!--  -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Profile Dashboard Section ======-->
@endsection
@push('css')
<link href="{{ static_asset('frontend/fonts/fontawesome/css/all.min.css') }}" rel="stylesheet">
@endpush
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