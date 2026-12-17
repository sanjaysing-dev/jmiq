<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - IIT Report</title>
  <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template3-all.min.css') }}">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="{{static_asset('frontend/css/greport1-style.css')}}?v={{ time() }}">
</head>
<body>
  <div class="sidebar">
    <a href="#">Dashboard</a>
    <a href="#">Expert Advice</a>
    <a href="#">Career Target</a>
    <a href="#">Classes Report</a>
    <a href="#">Sports Performance</a>
    <a href="#">Language Mastery</a>
    <a href="#">Global Rank</a>
    <a href="#">Extra Activities</a>
    <a href="#">Focus %</a>
  </div>

  <div class="main-content position-relative">

    <div class="row">
        <div class="container">
    <!-- Left Card -->
    <div class="card">
      <h2>SPORTS PERFORMANCE</h2>
      <p>Sharing up soon</p>
    </div>

    <!-- Right Card -->
    <div class="card">
      <h2>LANGUAGE MASTERY</h2>
      <div class="language-grid">
        <div>
          <div class="progress-circle english">
            <div class="progress-value">95%</div>
          </div>
          <div class="label">English</div>
        </div>

        <div>
          <div class="progress-circle french">
            <div class="progress-value">75%</div>
          </div>
          <div class="label">French</div>
        </div>

        <div>
          <div class="progress-circle hindi">
            <div class="progress-value">55%</div>
          </div>
          <div class="label">Hindi</div>
        </div>

        <div>
          <div class="progress-circle german">
            <div class="progress-value">50%</div>
          </div>
          <div class="label">German</div>
        </div>
      </div>
    </div>
  </div>
</div>
    <div class="row new_row">
        <div class="col-6">
          <h1>Extra Curriculum Activities</h1>
          <div class="wrapper">

            <!-- Yellow Donut (Left) -->
            <div class="donut yellow">
              <svg width="150" height="150">
                <circle cx="75" cy="75" r="60" stroke="#c6c3c3" stroke-width="17" fill="none"/>
                <!-- Rotate yellow fill to start from LEFT -->
                <circle cx="75" cy="75" r="60" stroke="#f6c23e" stroke-width="17" fill="none"
                stroke-dasharray="94.2 377" stroke-dashoffset="0" stroke-linecap="round"
                transform="rotate(180 75 75)"/>
              </svg>
              <span class="donut-value">25%</span>
            </div>

            <svg class="conn-yellow" width="60" height="40">
              <polyline points="70,30 45,0 0,0" style="fill:none;stroke:#f6c23e;stroke-width:2"/>
              <circle cx="70" cy="30" r="3" fill="#f6c23e"/>
            </svg>
            <div class="label-yellow">LOREMIPSUM</div>
            <div class="desc-yellow">Lorem ipsum dolor sit amet,<br>sectetuer adipiscing elit,<br>sed diam</div>

            <!-- Red Donut (Right) -->
            <div class="donut red">
              <svg width="150" height="150">
                <circle cx="75" cy="75" r="60" stroke="#c6c3c3" stroke-width="17" fill="none"/>
                <circle cx="75" cy="75" r="60" stroke="#c95e4a" stroke-width="17" fill="none"
                stroke-dasharray="100.1 377" stroke-dashoffset="0" stroke-linecap="round"
                transform="rotate(-90 75 75)"/>
              </svg>
              <span class="donut-value">12,5%</span>
            </div>

            <svg class="conn-red" width="70" height="40">
              <polyline points="0,30 35,0 70,0" style="fill:none;stroke:#c95e4a;stroke-width:2"/>
              <circle cx="0" cy="30" r="3" fill="#c95e4a"/>
            </svg>
            <div class="label-red">LOREMIPSUM</div>
            <div class="desc-red">Lorem ipsum dolor sit amet,<br>sectetuer adipiscing elit,<br>sed diam um Lorem</div>

            <!-- Green Donut (Bottom Center) -->
            <div class="donut green">
              <svg width="150" height="150">
                <circle cx="75" cy="75" r="60" stroke="#c6c3c3" stroke-width="17" fill="none"/>
                <circle cx="75" cy="75" r="60" stroke="#4a9b8d" stroke-width="17" fill="none"
                stroke-dasharray="235.6 141.4" stroke-dashoffset="0" stroke-linecap="round"
                transform="rotate(-90 75 75)"/>
              </svg>
              <span class="donut-value">62,5%</span>
            </div>

            <svg class="conn-green" width="100" height="35">
              <polyline points="0,45 50,0 100,0" style="fill:none;stroke:#4a9b8d;stroke-width:2"/>
              <circle cx="0" cy="45" r="3" fill="#4a9b8d"/>
            </svg>
            <div class="label-green">LOREMIPSUM</div>
            <div class="desc-green">Lorem ipsum Lorem ipsum<br>Lorem ipsum Lorem ipsum.</div>

          </div>
        </div>
        <div class="col-6">
          <h1>AI Expert Advice</h1>
        </div>
  </div>

  <script>
    const ctx = document.getElementById('classChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Class 1','Class 2','Class 3','Class 4','Class 5','Class 6','Class 7','Class 8','Class 9','Class 10'],
        datasets: [
          { label: 'Computer', data: [70,80,65,75,90,85,78,82,70,88], backgroundColor: '#ff9800' },
          { label: 'Computer Science', data: [60,70,68,72,80,75,73,70,65,78], backgroundColor: '#03a9f4' },
          { label: 'English', data: [80,85,75,88,90,92,85,80,83,86], backgroundColor: '#8bc34a' },
          { label: 'Maths', data: [70,78,82,85,88,90,87,84,83,85], backgroundColor: '#f44336' },
          { label: 'Science', data: [68,72,75,80,85,90,86,82,81,88], backgroundColor: '#9c27b0' },
          { label: 'Social Studies', data: [60,65,68,70,75,78,80,72,76,79], backgroundColor: '#795548' },
          { label: 'Space Science', data: [55,60,58,65,70,72,75,70,68,74], backgroundColor: '#607d8b' }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, max: 100 } }
      }
    });
  </script>
</body>
</html>