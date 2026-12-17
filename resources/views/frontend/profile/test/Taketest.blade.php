{{-- resources/views/assessment.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background-color: #f5f6fa;
        }
        .header {
            background-color: #0e0e3f;
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .dashboard {
            font-size: 14px;
            text-decoration: none;
            color: white;
        }
        .assessment-card {
            background-color: #0e0e3f;
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
        }
        .assessment-info h2 {
            margin: 0;
            font-size: 22px;
        }
        .assessment-info p {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #cccccc;
        }
        .details-card {
            background-color: white;
            margin: -20px 20px 20px 20px;
            padding: 20px;
            display: flex;
            justify-content: space-around;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-radius: 6px;
        }
        @media screen and (max-width: 767px) {
        .details-card {
            margin: 25px 20px 20px 20px;
        }
    }
        .detail-item {
            text-align: center;
        }
        .detail-item h3 {
            margin: 5px 0 0 0;
            font-size: 18px;
            color: #2e2e7b;
        }
        .detail-item p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #555;
        }
        .form-section {
            background-color: white;
            margin: 0 20px 20px 20px;
            padding: 20px;
            border-radius: 6px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .form-section h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #444;
        }
        .form-section .email {
            color: #0073e6;
            font-weight: bold;
        }
        .form-section label {
            display: block;
            text-align: left;
            margin: 15px 0 5px 0;
            font-size: 13px;
            color: #555;
        }
        .form-section input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .terms {
            margin-top: 15px;
            font-size: 12px;
            color: #555;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .terms input[type="checkbox"] {
            margin-right: 6px;
        }
        .terms a {
            color: #0073e6;
            text-decoration: none;
        }
        .proceed-btn {
            margin-top: 15px;
            padding: 10px 20px;
            background: #0e0e3f;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .proceed-btn:hover {
            background: #1a1a5e;
        }
        .alert {
            background-color: #fff;
            color: #e74c3c;
            margin: 0 20px 20px 20px;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        #startTutorialTest {
            text-decoration: none;
            color: #0073e6;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="#" class="dashboard">DASHBOARD</a>
    </div>

    <div class="assessment-card">
        <div class="assessment-info">
            <h2>{{ $test->name ?? 'Test for Students' }}</h2>
            <p>By {{ $test->organization ?? 'Pudvi Investment Solutions (P) Ltd' }}</p>
        </div>
    </div>

    <div class="details-card">
        <div class="detail-item">
            <h3>{{ $test->duration }} minutes</h3>
            <p>to take this assessment</p>
        </div>
        <div class="detail-item">
            <h3>{{ $test->total_questions }}</h3>
            <p>problems to be solved</p>
        </div>
        <div class="detail-item">
            Starts: {{ $test->start_time?->format('d M Y, h:i A') }} <br>
            Ends: {{ $test->end_time?->format('d M Y, h:i A') }}
        </div>
        <div class="backdrop-popup">
            <a href="javascript:void(0)" id="startTutorialTest" class="view-tutorials-link nav-item">
                <i class="las la-sticky-note"></i><span>View Tutorials </span>
            </a>
        </div>
    </div>

    @if($test->start_time && $test->end_time && now()->between($test->start_time, $test->end_time))
        {{-- ✅ FORM VISIBLE WHEN TEST IS LIVE --}}
        <div class="form-section col-md-4">
            <h4>This assessment invitation was sent to 
                <span class="email">{{ $userEmail ?? 'y.jobsbull@gmail.com' }}</span>
            </h4>
            <p>Please enter some details to proceed.</p>

            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="{{ $userName ?? 'N/A' }}">

            <div class="terms">
                <input type="checkbox" checked>
                <span>
                    By proceeding, you are agreeing to our 
                    <a href="#">Terms of Service</a> and 
                    <a href="#">Privacy Policy</a>.
                </span>
            </div>

            <button class="proceed-btn">Proceed</button>
        </div>
    @else
        {{-- 🚀 WAITING SECTION (BEFORE TEST STARTS) --}}
        <div id="test-wait-section" style="text-align:center; margin-top: 50px;">
            <div class="loader"
                 style="border: 6px solid #e5e7eb;
                        border-top: 6px solid #2563eb;
                        border-radius: 50%;
                        width: 60px;
                        height: 60px;
                        animation: spin 1s linear infinite;
                        display: inline-block;
                        margin-bottom: 15px;">
            </div>
            <div class="title"
                 style="font-family:Poppins, sans-serif; font-size:1.4rem; font-weight:600; color:#1e293b;">
                Your test will start soon...
            </div>
            <div id="countdown"
                 data-start-time="{{ $test->start_time }}"
                 style="font-size:1.2rem; font-weight:500; color:#1d4ed8; margin-top:5px;">
                 --:--
            </div>
            <div class="small"
                 style="font-size:0.85rem; color:#475569; margin-top:6px;">
                 The page will refresh automatically when the test starts.
            </div>
        </div>

        <div class="alert">
            ❌ This assessment is not live at the moment. <br>
            You will be able to take it only within the specified time. <br>
            Please contact the administrator if needed.
        </div>
    @endif

     @include('backend.layouts.backdrop-popup');
    <script>
        // 🧠 Countdown + Auto Reload Logic
        const countdownEl = document.getElementById("countdown");
        if (countdownEl && countdownEl.dataset.startTime) {
            const testStartTime = countdownEl.dataset.startTime;

            function updateCountdown() {
                const now = new Date().getTime();
                const target = new Date(testStartTime).getTime();
                const diff = target - now;

                if (diff <= 0) {
                    countdownEl.textContent = "00:00";
                    const title = document.querySelector(".title");
                    if (title) title.textContent = "Starting your test...";
                    setTimeout(() => location.reload(), 1000);
                    return;
                }

                const totalSec = Math.floor(diff / 1000);
                const mm = String(Math.floor(totalSec / 60)).padStart(2, "0");
                const ss = String(totalSec % 60).padStart(2, "0");
                countdownEl.textContent = `${mm}:${ss}`;
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        }

        // 🚪 Proceed Button Redirect
        const proceedBtn = document.querySelector(".proceed-btn");
        if (proceedBtn) {
            proceedBtn.addEventListener("click", function (e) {
                e.preventDefault();
                window.location.href = "{{ url('test/'.$test->id.'/instruction') }}";
            });
        }
    </script>
</body>
</html>
