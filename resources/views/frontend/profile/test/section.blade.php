<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>{{ $test->title ?? 'Assessment Section Design' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    body {
      background: none;
      font-family: "Segoe UI", sans-serif;
      margin: 0;
      padding: 0;
    }
    .assessment-container {
      border-radius: 15px;
      margin: 30px auto;
      padding: 32px;
      width: 90%;
    }
    .section-row {
      font-size: 1.05rem;
      font-weight: 600;
      color: #3c3f42;
      background: none;
      border-top: 1px solid #e1e4e8;
    }
    .section-title { float: left; }
    .attempt-info {
      float: right;
      color: #687287;
      font-size: 0.95rem;
    }
    .table {
      background: none !important;
    }
    .table th, .table td {
      vertical-align: middle !important;
      background: none !important;
    }
    .problem-name {
      font-size: 0.9rem;
      color: #3b4856;
    }
    .type-tag {
      font-size: 0.9rem;
      color: #5a6b7c;
      border-radius: 8px;
      padding: 5px 11px;
      font-weight: 500;
    }
    .status-tag {
      font-size: 0.8rem;
      color: #858990;
      background: #fff;
      border-radius: 2px;
      padding: 5px 14px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      border: 1px solid #dbdfea;
      font-weight: 600;
      letter-spacing: 0.3px;
    }
    .solve-btn {
      background: #5373f6;
      color: #fff;
      font-weight: 600;
      border-radius: 7px;
      padding: 7px 60px;
      transition: background 0.19s;
      border: none;
      font-size: 0.8rem;
    }
    .solve-btn:hover { background: #385fe2; }
    .fa-bookmark {
      color: #ffc107;
      font-size: 1rem;
      margin-right: 8px;
    }
    .action-bar {
      margin-top: 20px;
      display: flex;
      gap: 18px;
      justify-content: center;
    }
    .btn-submit-assessment {
      background: #fff;
      color: #fa5a6d;
      border: 2px solid #fa5a6d;
      font-weight: 600;
      border-radius: 7px;
      padding: 10px 22px;
      transition: background 0.17s;
    }
    .btn-submit-assessment:hover { background: #d2334c; color:#fff; }
    .btn-back {
      background: #fff;
      color: #4b6ad1;
      font-weight: 500;
      border-radius: 7px;
      padding: 10px 22px;
      transition: background 0.18s;
      border: 2px solid #4b6ad1;
    }
    .btn-back:hover { background: #e0e5ff; color: #233099; }

    :root{
      --nav-bg:#0f1b3a;
      --accent:#2fc18c;
      --muted:#e9eef2;
      --card:#ffffff;
      --text-dark:#23233a;
      --sub:#5c6b7b;
      --shadow: 0 6px 18px rgba(16,24,40,0.08);
      --radius:8px;
    }
    html,body{
      height:100%;
      margin:0;
      font-family:"Segoe UI", Roboto, Arial, sans-serif;
      background:var(--muted);
      color:var(--text-dark);
    }
    a{color:inherit}
    .topbar{
      background:var(--nav-bg);
      color:#fff;
      padding:14px 28px;
      display:flex;
      align-items:center;
      justify-content:space-between;
    }
    .brand{display:flex;gap:14px;align-items:center}
    .brand .logo {
      width:40px;height:28px;font-weight:700;color:var(--accent);font-size:20px;letter-spacing:0.5px;
    }
    .top-actions{color:#fff;font-size:14px}
    .topbar {
  background: #0f1b3a;
  color: #fff;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}
.top-actions div,
.top-actions a {
  display: flex;
  align-items: center;
}
#timer i {
  color: #6cb2ff;
}
#time-remaining {
  font-weight: 600;
  font-size: 0.95rem;
  margin-left: 4px;
}

  </style>
</head>
<body>
   <div class="topbar d-flex align-items-center justify-content-between px-4 py-2" style="background:#0f1b3a; color:#fff;">
  <!-- Left: Test Name / Brand -->
  <div class="brand d-flex align-items-center">
    <div style="font-size:1.1rem; font-weight:600; color:#e6eef7;">
      {{ $test->name ?? 'Test for Students' }}
    </div>
  </div>

  <!-- Right: Timer + Attempt Info + Help -->
  <div class="top-actions d-flex align-items-center gap-4">
    <!-- Timer -->
    <div id="timer" class="d-flex align-items-center" style="color:#dbe7ff; font-weight:600;">
      <i class="fa-regular fa-clock me-1" style="font-size:1rem;"></i>
      <span id="time-remaining">00M 00S</span>
    </div>

    <!-- Attempt Info -->

    <!-- Help Link -->
    <a href="{{ route('help')}}" style="color:#dbe7ff; text-decoration:none; font-size:0.9rem; font-weight:500;">
      Help
    </a>
  </div>
</div>


  <div class="assessment-container">
    <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th style="width: 6%;">#</th>
          <th style="width: 36%;">Problem Name</th>
          <th style="width: 8%;">Type</th>
          <th style="width: 15%;">Status</th>
          <th style="width: 15%;"></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($sections as $sectionIndex => $section)
          <tr class="section-row">
            <td colspan="6">
              <div class="d-flex justify-content-between">
                <div class="section-title">
                  Section {{ $sectionIndex + 1 }}: {{ $section->name ?? 'Untitled Section' }}
                </div>
                <div class="attempt-info">
                  Attempted 
                  {{ $section->questions->where('is_solved', true)->count() }}
                  out of {{ $section->questions->count() }}
                </div>
              </div>
            </td>
          </tr>

          @foreach ($section->questions as $index => $testQuestion)
            @php $question = $testQuestion->question; @endphp
            <tr>
              <td><i class="fa-solid fa-bookmark"></i>{{ $index + 1 }}</td> 
              <td class="problem-name">
                <a href="{{ route('question', [
        'testId' => $test->id,
        'questionId' => $question->id,
        'questionNum' => $index + 1
    ]) }}">
        {{ $question->question_text ?? 'No question text' }}
    </a>
              </td>

              <td>
                <span class="type-tag">{{ strtoupper($question->type ?? 'MCQ') }}</span>
              </td>

              <td>
                @if ($testQuestion->is_solved)
                  <span class="status-tag" style="color:#2fc18c;border-color:#2fc18c;">
                    <i class="fa-solid fa-check-circle"></i> SOLVED
                  </span>
                @else
                  <span class="status-tag">
                    <i class="fa-solid fa-circle-info"></i> UNSOLVED
                  </span>
                @endif
              </td>

              

              <td>
                <a href="{{ route('question', [
    'testId' => $test->id,
    'questionId' => $question->id,
    'questionNum' => $index + 1
]) }}" class="btn solve-btn">
    SOLVE
</a>

              </td>
            </tr>
          @endforeach
        @endforeach
      </tbody>
    </table>
    </div>
    <div class="action-bar">
      <button class="btn-submit-assessment">SUBMIT ASSESSMENT</button>
      <button id="backToInstructions" class="btn-back">BACK TO INSTRUCTIONS</button>
    </div>
  </div>
</body>
</html>

<!-- Add SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const totalDuration = Number({{ $test->duration_seconds ?? 7200 }});
    const testId = {{ $test->id }};
    const currentUrl = window.location.href;

    // ✅ check existing timer (persist on reload)
    let endTime = localStorage.getItem('test_' + testId + '_endTime');

    if (!endTime) {
        endTime = Date.now() + totalDuration * 1000;
        localStorage.setItem('test_' + testId + '_endTime', endTime);
    } else {
        endTime = Number(endTime);
    }

    let timerInterval;

    function updateTimer() {
        const remainingMs = endTime - Date.now();
        if (remainingMs <= 0) {
            clearInterval(timerInterval);
            localStorage.removeItem('test_' + testId + '_endTime');
            submitTest(true); // ✅ Auto submit on time end
            return;
        }

        const minutes = Math.floor((remainingMs / 1000) / 60);
        const seconds = Math.floor((remainingMs / 1000) % 60);
        document.getElementById('time-remaining').textContent =
            `${minutes.toString().padStart(2, '0')}M ${seconds.toString().padStart(2, '0')}S`;
    }

    timerInterval = setInterval(updateTimer, 1000);
    updateTimer();


    // ✅ Manual submit (creates DB entry + SweetAlert)
    document.querySelector('.btn-submit-assessment')?.addEventListener('click', function () {
        clearInterval(timerInterval);
        localStorage.removeItem('test_' + testId + '_endTime');

        Swal.fire({
            title: 'Are you sure?',
            text: "Once submitted, you can't change your answers.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, submit now!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                submitTest(false); // manual submit entry
            }
        });
    });


    // ✅ Common submit function (handles auto & manual)
    function submitTest(isAuto = false) {
        fetch(`/test/${testId}/submittest`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ auto_submit: isAuto })
        })
        .then(async response => {
            let data;
            try {
                data = await response.json();
            } catch (e) {
                data = { message: "Unknown response format" };
            }

            if (!response.ok) {
                console.error("Server responded with:", response.status, data);
                Swal.fire({
                    icon: 'error',
                    title: '❌ Submission Failed',
                    text: data.message || "Something went wrong while submitting your test."
                });
            } else {
                clearInterval(timerInterval);
                localStorage.removeItem('test_' + testId + '_endTime');

                Swal.fire({
                    icon: 'success',
                    title: isAuto ? '⏰ Time\'s Up!' : '✅ Test Submitted!',
                    text: data.message || (isAuto ? 'Your test was automatically submitted.' : 'Your test has been successfully submitted.'),
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = "{{ url('test/'.$test->id.'/testdone') }}";
                });
            }
        })
        .catch(err => {
            console.error("Fetch error:", err);
            Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Could not submit your test. Please check your connection.'
            });
        });
    }

    document.querySelector('#backToInstructions')?.addEventListener('click', function () {
      window.location.href = "{{ url('test/' . $test->id . '/system-check') }}";
  });

});


</script>



