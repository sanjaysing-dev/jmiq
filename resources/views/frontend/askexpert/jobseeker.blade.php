@extends('frontend.layouts.master')
@section('title', __('home'))
@section('content')
<link rel="stylesheet" href="{{static_asset('frontend/css/ask-style.css')}}?v={{ setting('current_version') }}">

    <section class="blog-area p-t-sm-30 p-b-md-30">
        <section class="banner">
            <div class="container">
                <div class="row align-items-center">
                    
                    <!-- Left Content -->
                    <div class="col-md-7">
                        <div class="banner-box">
                            <!-- Updated Banner Content -->
                            <div class="content1">Jobseekers?</div>

                            <div class="content2 fw-bold fs-3">
                                Your Career Doubts, Solved by Experts—Smart,
                                Simple, and Fast!
                            </div>

                            <div class="content3 mt-3">
                                Because the right career guidance today can build the future you deserve, 
                                with confidence and direction. At <strong>Just My IQ</strong>, our 
                                <strong>career coaches</strong>, <strong>HR professionals</strong>, and 
                                <strong>industry experts</strong> help jobseekers with 
                                <strong>resume building</strong>, <strong>skill development</strong>, 
                                <strong>interview preparation</strong>, and 
                                <strong>job search strategies</strong>.
                            </div>
                        </div>
                    </div>

                    <!-- Right Image -->
                    <div class="col-md-5 text-center">
                        <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=500&q=60" alt="Banner Image">
                    </div>
                </div>
            </div>
        </section>

        <div class="container py-5">
            <div class="row g-4">

                <!-- Left Section: Tabs + Forms -->
                <div class="col-md-8">
                    <div class="query-box">

                        <!-- Tabs -->
                        <ul class="nav nav-tabs" id="queryTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="expert-tab" data-bs-toggle="tab" data-bs-target="#expert" type="button" role="tab">
                                    Ask Expert
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="ai-tab" data-bs-toggle="tab" data-bs-target="#ai" type="button" role="tab">
                                    Ask AI Career Assistant
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content">
                            
                            <!-- Tab 1: Ask Expert -->
                            <div class="tab-pane fade show active" id="expert" role="tabpanel">
                                <small class="text-muted">(Response Time: 2 working days)</small>
                                
                                <form id="askJobseekerForm" method="POST" action="/ask-expert/start-chat" class="p-4 border rounded shadow-sm bg-white mt-3">
                                    @csrf
                                    <input type="hidden" name="role" value="jobseeker">
                                    <input type="hidden" name="form_type" value="expert">
                                    <div class="mb-3">
                                        <input type="text" 
                                               class="form-control p-3" 
                                               name="name" 
                                               placeholder="Enter your name" 
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <input type="email" 
                                               class="form-control p-3" 
                                               name="email" 
                                               placeholder="Enter your email" 
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <input type="tel" 
                                               class="form-control p-3" 
                                               name="phone" 
                                               placeholder="Enter your phone number"
                                               pattern="[0-9+\-\s()]{7,20}" 
                                               maxlength="20" 
                                               required>
                                    </div>

                                    <!-- New Question Field -->
                                    <div class="mb-3">
                                        <textarea class="form-control p-3" 
                                                  name="question" 
                                                  rows="4" 
                                                  placeholder="Enter your question here..." 
                                                  required></textarea>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            Start Chat
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Tab 2: Ask AI Career Assistant -->
                            <div class="tab-pane fade" id="ai" role="tabpanel">
                                <small class="text-muted">(Response Time: Immediate)</small>
                                
                                <form method="POST" action="/ask-expert/start-chat" class="p-4 border rounded shadow-sm bg-white mt-3">
                                    @csrf
                                    <input type="hidden" name="role" value="jobseeker">
                                    <input type="hidden" name="form_type" value="ai">
                                    <div class="mb-3">
                                        <input type="text" 
                                               class="form-control p-3" 
                                               name="name" 
                                               placeholder="Enter your name" 
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <input type="email" 
                                               class="form-control p-3" 
                                               name="email" 
                                               placeholder="Enter your email" 
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <input type="tel" 
                                               class="form-control p-3" 
                                               name="phone" 
                                               placeholder="Enter your phone number"
                                               pattern="[0-9+\-\s()]{7,20}" 
                                               maxlength="20" 
                                               required>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-success">
                                            Start Chat
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Section: Banner Ads -->
                <div class="col-md-4 banner-img">
                    <div class="banner-ads">
                        <img src="https://justmyiq.com/public/images/20251103191629_original__media_186.png" alt="student" class="ads">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('js')
 <script src="{{ static_asset('frontend/js/jsdelivr.sweetalert2.js') }}"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("askJobseekerForm");
    if (!form) return;

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        let formData = new FormData(form);

        fetch(form.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": form.querySelector("[name=_token]").value,
                "Accept": "application/json"
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.json();
        })
        .then(data => {
            if (data.status === "success") {
                Swal.fire({
                    icon: "success",
                    title: "Success!",
                    text: data.message,
                    confirmButtonColor: "#3085d6"
                });
                form.reset();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Something went wrong!"
                });
            }
        })
        .catch(error => {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error!",
                text: "Something went wrong. Please try again."
            });
        });
    });
});
</script>

@endpush