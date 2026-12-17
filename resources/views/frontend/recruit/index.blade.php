@extends('frontend.layouts.master')
@section('title', __('recruit'))
@section('content')

<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{static_asset('frontend/recruit/style.css')}}?v={{ setting('current_version') }}">
    <section class="my-balance-section p-b-80 p-b-sm-50 p-t-sm-30">
        <ul class="nav nav-tabs justify-content-center bg-white shadow-sm">
  <li class="nav-item">
    <a class="nav-link active" href="#">
      <img src="{{asset('images/recruit/recruit.png')}}" alt="Recruit Home">
      Recruit Home
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">
      <img src="{{asset('images/recruit/tests.png')}}" alt="Tests">
      Tests
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">
      <img src="{{asset('images/recruit/library.png')}}" alt="Library">
      Library
    </a>
  </li>
</ul>

  <div class="container my-4">
    <!-- Recent Tests (now in ONE card) -->
    <!-- <div class="test-item"> -->
    <div class="card recent-tests">
      <div class="d-flex justify-content-between align-items-center mb-2 p-4 test-header">
  <h6 class="fw-semibold text-muted mb-0">Recent tests</h6>
  <a href="#" class="text-primary small fw-semibold _all_test">All tests</a>
  
</div>
      <div class="test-item">
        <div class="recent-test-title d-flex align-items-center">
          Full Stack Developer (MEAN)
          <i class="bi bi-check-circle-fill ms-2" style="color:#59c142;font-size:12px;"></i>
        </div>
        <div class="recent-test-info">
          <span><i class="fa-regular fa-file-lines"></i>21 problems in 2 sections</span>
          <span><i class="bi bi-clock"></i>2 hours</span>
          <span><i class="fas fa-users"></i>0 candidate</span>
          <span><i class="fas fa-th-large"></i>70 points</span>
          <span><i class="fas fa-user"></i>Yogesh Dahiya</span>
        </div>
        <div class="recent-test-footer">
          <div></div>
          <div class="actions">
            <i class="bi bi-person-plus-fill"></i>
            <i class="bi bi-bar-chart-fill"></i>
            <i class="bi bi-three-dots-vertical"></i>
          </div>
        </div>
      </div>

      <div class="test-item">
        <div class="recent-test-title">Full Stack Developer (MEAN)
          <i class="bi bi-check-circle-fill ms-2" style="color:#59c142;font-size:12px;"></i>
        </div>
        <div class="recent-test-info">
          <span><i class="fa-regular fa-file-lines"></i>21 problems in 2 sections</span>
          <span><i class="bi bi-clock"></i>2 hours</span>
          <span><i class="fas fa-users"></i>1 candidate</span>
          <span><i class="fas fa-th-large"></i>70 points</span>
          <span><i class="fas fa-user"></i>Yogesh Dahiya</span>
        </div>
        <div class="recent-test-footer">
          <div></div>
          <div class="actions">
            <i class="bi bi-person-plus-fill"></i>
            <i class="bi bi-bar-chart-fill"></i>
            <i class="bi bi-three-dots-vertical"></i>
          </div>
        </div>
      </div>

      <div class="test-item">
        <div class="recent-test-title">Test for Students
          <i class="bi bi-check-circle-fill ms-2" style="color:#59c142;font-size:12px;"></i>
        </div>
        <div class="recent-test-info">
          <span><i class="fa-regular fa-file-lines"></i>15 problems in 3 sections</span>
          <span><i class="bi bi-clock"></i>30 minutes</span>
          <span><i class="fas fa-users"></i>2 candidates</span>
          <span><i class="fas fa-th-large"></i>113 points</span>
          <span><i class="fas fa-user"></i>Yogesh Dahiya</span>
        </div>
        <div class="recent-test-footer">
          <div></div>
          <div class="actions">
            <i class="bi bi-person-plus-fill"></i>
            <i class="bi bi-bar-chart-fill"></i>
            <i class="bi bi-three-dots-vertical"></i>
          </div>
        </div>
      </div>
    </div>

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
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You purchased the test <b>Full Stack Developer (MEAN)</b> from marketplace.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
      <div class="feed-item">
        <img src="{{asset('images/recruit/user.png')}}" alt="feed-user" class="feed-icon">
        <div>
          <p class="mb-1">You locked the test <b>Just My IQ</b>.</p>
          <small class="text-muted">2 days ago</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Floating Button -->
  <div class="fab1" id="fabBtn">+</div>
  <div class="fab-menu" id="fabMenu">
    <button class="fab-option fab-new">
      <i class="bi bi-plus-circle me-2"></i> CREATE NEW TEST
    </button>
    <button class="fab-option fab-dolq">
      Create with DolQ <span class="badge-new">NEW !</span>
    </button>
    <button class="fab-option fab-manual">
      Create Manually
    </button>
  </div>
    </section>


@endsection

@push('js')
<script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>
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
            borderDash: [5, 5],  
            borderDashOffset: 0, 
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
@endpush