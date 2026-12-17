@extends('backend.layouts.companymaster')
@section('title', __('Recruit Dashboard'))
 @section('content')
  <link rel="icon" type="image/png" href="favicon.png">
   <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">

<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body { background-color: #f8f9fa; font-family: system-ui, -apple-system, sans-serif; }
    .navbar { background-color: #10142d; }
    .navbar .nav-link, .navbar-brand { color: #fff !important; }
     .nav-tabs {
      border-bottom: none;
          gap: 40px;
    }
    .nav-tabs .nav-link {
      border: none;
      text-align: center;
      color: #444;
      font-weight: 500;
      font-size: 14px;
      padding: 15px 25px;
    }
    .nav-tabs .nav-link img {
      display: block;
      width: 32px;   /* image size fix */
      height: 32px;  /* image size fix */
      margin: 0 auto 5px;
    }
    .nav-tabs .nav-link.active {
      color: #5868bf;
      border: none;
      position: relative;
    }
    .nav-tabs .nav-link.active::after {
      content: "";
      position: absolute;
      left: 8%;
      right: 8%;
      bottom: 0;
      height: 3px;
      background-color: #3c53d9;
      border-radius: 2px;
    }
    .card { border-radius: 10px; margin-bottom: 1rem; border: none; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
    /* Recent Tests Section */
    .recent-tests .test-item {
      padding: 15px 20px;
      border-bottom: 1px solid #eee;
    }
    .recent-tests .test-item:last-child {
      border-bottom: none;
    }
    .recent-test-title {
      font-weight: 600; font-size: 16px; margin-bottom: 6px;
    }
    .recent-test-info {
      font-size: 14px; color: #6c757d; display: flex; flex-wrap: wrap; gap: 15px;
    }
    .recent-test-info span i { margin-right: 5px; color: #444; }
    .recent-test-footer {
      justify-content: space-between; align-items: center; margin-top: 8px;
    }
    .recent-test-footer .actions i {
      font-size: 18px; cursor: pointer; margin-left: 14px; color: #666; transition: color 0.2s;
    }
    .recent-test-footer .actions i:hover { color: #000; }
    /* Activity Feed */
    .activity-feed .feed-item { display: flex; align-items: flex-start; padding: .75rem 0; border-bottom: 1px solid #eee; }
    .activity-feed .feed-item:last-child { border-bottom: none; }
    .activity-feed .feed-icon {
      display: flex; 
      align-items: center; 
      justify-content: center; 
      margin-right: 12px;
      height: 55px;
    width: 55px;
    }
        /* Floating Button */
    .fab {
      position: fixed;
      bottom: 22px;
      right: 22px;
      background-color: #0d6efd;
      color: #fff;
      border-radius: 50%;
      width: 55px;
      height: 55px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .3);
      transition: transform 0.2s;
      z-index: 1000;
    }
    .fab:hover { transform: scale(1.1); }
    /* Floating Menu */
    .fab-menu {
      position: fixed;
      bottom: 90px;
      right: 22px;
      display: none;
      flex-direction: column;
      gap: 12px;
      z-index: 999;
    }
    .fab-option {
      border: none;
      border-radius: 25px;
      padding: 10px 20px;
      font-size: 14px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      transition: all 0.2s;
      display: flex;
      align-items: center;
      font-weight: 500;
    }
    .fab-option:hover { transform: translateX(-4px); }
    .fab-new {
      background: #fff;
    color: #3f51b5;
    border-radius: 5px;
    }
    .fab-dolq {
      background: #0d6efd;
      color: #fff;
      border-radius: 30px;
      font-weight: 600;
    }
    .fab-manual {
      background: #fff;
      color: #0d6efd;
      border: 1px solid #ddd;
      border-radius: 25px;
      font-weight: 600;
      padding: 12px 0px 12px 50px;
    }
    .badge-new {
      background: #fff;
      color: #000;
      font-size: 10px;
      margin-left: 6px;
      padding: 2px 6px;
    }
    .fab:hover { transform: scale(1.1); }
    @media (max-width: 576px) {
      .recent-test-info { flex-direction: column; gap: 8px; }
      .fab { width: 48px; height: 48px; font-size: 24px; }
    }
    .d-flex h6 {
  font-size: 16px;
  font-weight: 600;
  color: #6c757d; /* text-muted jaisa */
}
._all_test a {
  font-size: 16px;
  font-weight: 600;
  color: #5868bf;;
  text-decoration: none;
}
a.text-primary.small.fw-semibold._all_test {
    text-decoration: none;
    font-size: 16px;
    color: #3f51b5;
}
.recent-tests .test-header {
  border-bottom: 1px solid #e9ecef;
  padding-bottom: 8px;
}
  #createBtn:disabled {
    background-color: #ccc !important;
    color: #666 !important;
    border: none;
  }
  /* Enabled state */
  #createBtn.enabled {
    background-color: #3f51b5 !important;
    color: #fff !important;
    border: none;
  }

  a#newQuest {
    text-decoration: none;
    padding-right: 20px;
  }
  </style>
</head>
<body>
  <!-- Navbar -->
 
  <!-- Tabs -->
   <ul class="nav nav-tabs justify-content-center bg-white shadow-sm">
  <li class="nav-item">
    <a class="nav-link active" href="#">
      <i class="fa-solid fa-briefcase fa-2x text-primary"></i>
      <div class="mt-2 text-primary">Recruit Home</div>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ url('company/dotest/all') }}">
      <i class="fa-solid fa-clipboard-list fa-2x text-primary"></i>
      <div class="mt-2 text-primary">Tests</div>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">
      <i class="fa-solid fa-folder-open fa-2x text-primary"></i>
      <div class="mt-2 text-primary">Library</div>
    </a>
  </li>
</ul>
  <div class="container my-4">
    <!-- Recent Tests (now in ONE card) -->
    <!-- <div class="test-item"> -->
    <div class="card recent-tests">
  <div class="d-flex justify-content-between align-items-center mb-2 p-4 test-header">
    <h6 class="fw-semibold text-muted mb-0">Recent tests</h6>
    <a href="{{ url('company/dotest/all') }}" class="text-primary small fw-semibold _all_test">All tests</a>
  </div>

 @forelse($data as $test)
    <div class="test-item">
        <div class="recent-test-title d-flex align-items-center">
            <a style="text-decoration:none;" href="{{ url('company/dotest/' . $test['test_id'] . '/problems') }}">
                {{ $test['test_name'] }}
            </a>
            <i class="bi bi-check-circle-fill ms-2" style="color:#59c142;font-size:12px;"></i>
        </div>
        <div class="recent-test-info">
            <span><i class="fa-regular fa-file-lines"></i> {{ $test['total_questions'] ?? 0 }} problems in {{ $test['total_sections'] ?? 0 }} sections</span>
            <span><i class="bi bi-clock"></i> {{ $test['duration'] ?? 0 }} minutes</span>
            <span><i class="fas fa-users"></i> {{ $test['total_students'] ?? 0 }} candidates</span>
            <span><i class="fas fa-th-large"></i> {{ $test['total_points'] ?? 0 }} points</span>
            <span><i class="fas fa-user"></i>
                {{ isset($test['created_by']) ? $test['created_by'] : 'N/A' }}
            </span>
        </div>

        

        <div class="recent-test-footer d-md-flex">
          <div></div>
          <div class="position-relative d-flex align-items-center gap-2">

              {{-- Archived status label --}}
              @if($test['test_status'] == 'archived')
                  <button class="btn btn-primary btn-sm" type="button" disabled>
                      Archived
                  </button>
              @endif

              {{-- Common icons --}}
              <i class="bi bi-person-plus-fill"></i>
              <i class="bi bi-bar-chart-fill"></i>

              {{-- Always include three dots (to keep layout consistent) --}}
              <i class="bi bi-three-dots-vertical three-dots" style="cursor:pointer; position: relative;"></i>

              {{-- Dropdown (hidden by default, shown only when archived) --}}
              <div class="dropdown-custom-menu"
                  style="
                      display: none;
                      position: absolute;
                      top: 30px;
                      right: 0;
                      background: #fff;
                      border: 1px solid #ddd;
                      border-radius: 6px;
                      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                      z-index: 999;
                      min-width: 150px;
                  "
                  data-status="{{ $test['test_status'] }}">
                  
                  @if($test['test_status'] == 'archived')
                      <button class="dropdown-item unarchive-btn"
                              data-id="{{ $test['test_id'] }}"
                              style="border: none; background: none; width: 100%; text-align: left; padding: 8px 15px;">
                          <i class="fa fa-box-open"></i> Unarchive
                      </button>
                  @endif
              </div>
          </div>
        </div>

        <!--  -->
    </div>
@empty
    <p class="p-3 text-muted">No recent tests available.</p>
@endforelse

    <!-- Stats -->
    <div class="card p-4">
  <h6 class="text-muted">Stats for the past 30 days</h6>
  <h2 class="fw-bold mb-0">2</h2>
  <p class="text-muted">candidates invited</p>
  <div style="height:250px;">
    <canvas id="statsChart" width="400" height="200"></canvas>
  </div>
</div>
    <!-- Activity Feed -->
   <h6 class="mt-4 fw-semibold">Activity feed</h6>
<div class="card p-3 activity-feed">
  @forelse($activities as $activity)
    <div class="feed-item">
      <img src="{{get_media('testimg/image.png')}}" alt="feed-user" class="feed-icon">
      <div>
        <p class="mb-1">
          {!! $activity->description !!}
        </p>
        <small class="text-muted">
          {{ $activity->user->firstname ?? 'System' }} • {{ $activity->created_at->diffForHumans() }}
        </small>
      </div>
    </div>
  @empty
    <p class="text-muted">No recent activity.</p>
  @endforelse
</div>
  <!-- Floating Button -->
  <div class="fab" id="fabBtn">+</div>
  <div class="fab-menu" id="fabMenu">
    
    <button class="fab-option fab-manual" data-bs-toggle="modal" data-bs-target="#manualModal">
      CREATE NEW TEST
    </button>
    <button class="fab-option fab-dolq">
      Create with DolQ <span class="badge-new">NEW !</span>
    </button>
    <button class="fab-option fab-manual" id="newTest">
      <a href="{{route('company.manage-categories.index')}}" id="newQuest" class="btn-create btn-new-ques">
         CREATE NEW QUESTION
      </a>
    </button>
  </div>
        @include('backend.layouts.backdrop-popup');
     <!-- Create Manually Modal -->
  <div class="modal fade" id="manualModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border-radius:8px; overflow:hidden;">
        
        <!-- Header -->
        <div class="modal-header" style="background:#3f51b5; color:#fff !important; border:none;">
          <h5 class="modal-title">Create a new test</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <!-- Body -->
        <form action="{{ route('company.dotest.store') }}" method="POST">
          @csrf
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label text-muted">Name</label>
              <input type="text" name="name" id="testName" class="form-control border-0 border-bottom rounded-0 shadow-none" placeholder="Name" required>
              <small class="text-muted">A descriptive name helps</small>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Duration (in minutes)</label>
              <input type="number" name="duration" class="form-control border-0 border-bottom rounded-0 shadow-none" value="120" min="1" max="180" required>
              <small class="text-muted">Must be between 1–180. The time candidate gets to finish this test.</small>
            </div>
          </div>

          <div class="modal-footer d-flex border-0">
            <button type="button" class="btn btn-light text-danger fw-semibold" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i> CANCEL
            </button>
            <button type="submit" id="createBtn" class="btn btn-secondary fw-semibold" disabled>
              <i class="bi bi-plus-circle me-1"></i> CREATE TEST
            </button>
          </div>
        </form>
        <!-- Footer -->
        
      </div>
    </div>
  </div>
   <!-- <script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundles.min.js') }}"></script> -->
   <script src="{{ static_asset('frontend/js/jsdelivr.chart.umd.min.js') }}"></script> 

<script>
  const ctx = document.getElementById('statsChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Aug 21', 'Aug 28', 'Sep 7', 'Sep 14'],
      datasets: [{
        data: [0, 0, 2, 0],
        backgroundColor: '#3b5ddd',
        borderRadius: 6,
        barThickness: 16
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { enabled: true, backgroundColor: '#000' }
      },
      scales: {
        x: {
          grid: {
            display: false,
            drawBorder: false
          },
          ticks: { color: '#333', font: { size: 12 } }
        },
        y: {
          beginAtZero: true,
          max: 5,
          ticks: { stepSize: 1, color: '#666' },
          grid: {
            drawBorder: false,
            color: '#e5e5e5',
            borderDash: [5, 5],   // 👈 Dash pattern
            borderDashOffset: 0,  // 👈 Offset zaroori hota hai kabhi kabhi
            lineWidth: 1.5,
          }
        }
      }
    }
  });
</script>
<script>
    const fabBtn = document.getElementById("fabBtn");
    const fabMenu = document.getElementById("fabMenu");
    fabBtn.addEventListener("click", () => {
      fabMenu.style.display = fabMenu.style.display === "flex" ? "none" : "flex";
    });
  </script>
<script>
    const testName = document.getElementById('testName');
  const createBtn = document.getElementById('createBtn');
  testName.addEventListener('input', function() {
    if (this.value.trim() === "") {
      createBtn.disabled = true;
      createBtn.classList.remove("enabled");
    } else {
      createBtn.disabled = false;
      createBtn.classList.add("enabled");
    }
  });
  </script>

  <!-- unarchieved post -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Toggle dropdown menu when clicking three dots
    document.querySelectorAll('.three-dots').forEach(icon => {
        icon.addEventListener('click', function (e) {
            e.stopPropagation();

            // Close any open dropdowns
            document.querySelectorAll('.dropdown-custom-menu').forEach(menu => {
                if (menu !== icon.nextElementSibling) menu.style.display = 'none';
            });

            const menu = icon.nextElementSibling;
            if (menu.dataset.status === 'archived') {
                menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
            }
        });
    });

    // Hide dropdown when clicking outside
    document.addEventListener('click', function () {
        document.querySelectorAll('.dropdown-custom-menu').forEach(menu => menu.style.display = 'none');
    });

    // Handle unarchive action
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.unarchive-btn');
        if (!btn) return;

        const testId = btn.getAttribute('data-id');

        Swal.fire({
          title: "Are you sure?",
          text: "Do you want to unarchive this test?",
          icon: "question",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes, unarchive it!"
        }).then((result) => {
            if (result.isConfirmed) {

                const formData = new FormData();
                formData.append('_token', "{{ csrf_token() }}");
                formData.append('id', testId); // Send test ID

                fetch("{{ route('company.dotest.unarchive') }}", {
                    method: "POST",
                    body: formData
                })
                .then(res => {
                    if (!res.ok) {
                        throw new Error("HTTP " + res.status);
                    }
                    return res.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Unarchived!',
                            text: data.message || 'Test unarchived successfully!',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to unarchive test.'
                        });
                    }
                })
                .catch(err => {
                    console.error('Unarchive Error:', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to unarchive. (' + err.message + ')'
                    });
                });
            }
        });

    });
});


</script>
</body>
@endsection