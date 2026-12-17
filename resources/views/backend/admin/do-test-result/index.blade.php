@extends('backend.layouts.master')
@section('title', __('Recruit Dashboard'))
 @section('content')
  <link rel="icon" type="image/png" href="favicon.png">
   {{-- <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet"> --}}

<link href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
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
  <h3 class="section-title m-lg-20">All Test List</h3>
 
  <div class="container my-4">
    <!-- Recent Tests (now in ONE card) -->
    <!-- <div class="test-item"> -->
    <div class="card recent-tests">

 @forelse($data as $test)
    <div class="test-item">
        <div class="recent-test-title d-flex align-items-center">
            <a style="text-decoration:none;" href="{{ url('admin/dotest/' . $test['test_id'] . '/result') }}">
                {{ $test['test_name'] }}
            </a>
            <i class="bi bi-check-circle-fill ms-2" style="color:#59c142;font-size:12px;"></i>
        </div>

        

        <div class="recent-test-footer d-md-flex">
          <div></div>
          <div class="position-relative d-flex align-items-center gap-2">
            
          </div>
        </div>

        <!--  -->
    </div>
@empty
    <p class="p-3 text-muted">No recent tests available.</p>
@endforelse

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