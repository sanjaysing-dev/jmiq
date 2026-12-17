<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $test->title ?? 'Online Test' }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    body { background: #f3f6fa; font-family: 'Segoe UI', sans-serif; margin:0; padding:0; }
    .topbar{
      background:#0f1b3a;
      color:#fff;
      padding:14px 28px;
      display:flex;
      align-items:center;
      justify-content:space-between;
    }
    .brand{display:flex;align-items:center;gap:12px;}
    .brand .logo{font-weight:700;color:#2fc18c;font-size:20px;}
    .top-actions a{color:#dbe7ff;text-decoration:none;margin-right:16px;font-size:14px;}
    .top-actions button{
      background:transparent;
      border:1px solid rgba(255,255,255,0.1);
      color:#fff;
      padding:6px 10px;
      border-radius:6px;
      cursor:pointer;
      font-size:14px;
    }

    .main-container { max-width: 1200px; margin: 30px auto; background: #fff; display: flex; min-height: 580px; overflow: hidden; box-shadow:0 6px 18px rgba(0,0,0,0.05); border-radius:10px;}
    .sidebar { width: 60px; background: #fff; border-right: 1px solid #e3e8f0; padding-top: 20px; display: flex; flex-direction: column; align-items: center; max-height: 500px; overflow-y: auto; scrollbar-width: thin; }
    .sidebar .nav-link { border-radius: 10px; width: 38px; height: 38px; text-align: center; line-height: 36px; margin-bottom: 8px; font-size: 1.1rem; color: #5367c6; border: 2px solid transparent; transition: all 0.17s; }
    .sidebar .nav-link.active { background: #fff; color: #4476ee; border: 2px solid #8caafd; }
    .sidebar .nav-link.answered { background: #4CAF50; color: #fff; border-color: #4CAF50; }
    .content-section { flex: 1; padding: 34px 48px; background: #f7fafd; }
    .question-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
    .question-title { font-weight: 700; font-size: 1.36rem; color: #314773; margin-bottom: 0; }
    .clear-btn { padding: 4px 16px; border-radius: 6px; border: 1px solid #c3d3fd; background: #f6faff; color: #5760b8; font-weight: 500; font-size: 1rem; cursor: pointer; transition: background 0.16s; }
    .clear-btn:hover { background: #e1eafd; color: #2940a1; }
    .status-icons { display: flex; gap: 8px; align-items: center; margin-bottom: 15px; }
    .status-label { color: #c0c4ca; font-size: 0.8rem; font-weight: 500; background: #fff; padding: 4px 14px; border-radius: 2px; border: 1px solid #e4e9f1; }
    .bookmark { color: #fad141; font-size: 1.2rem; margin-left: auto; cursor: pointer; }
    .question-txt { font-size: 1.07rem; color: #3b4665; margin-bottom: 14px;}
    .answer-label { font-size: 0.93rem; color: #686d7b; margin-left: 10px; }
    .answer-block { border-radius: 10px; border: 1.5px solid #ebeff7; background: #fff; margin-bottom: 18px; padding: 14px 18px; display: flex; align-items: center; font-size: 1.13rem; transition: border 0.15s, box-shadow 0.15s; cursor: pointer; }
    .answer-block:hover { border: 1.5px solid #879bf6; box-shadow: 0 2px 6px rgba(136, 155, 246, 0.07);}
    .form-check-input { margin-top: 0; margin-right: 15px; border: 2px solid #adb8d9; width: 22px; height: 22px; cursor: pointer; accent-color: #6980ec;}
    .answers-title { font-size: 1.01rem; color: #8a95a9; margin-bottom: 7px; margin-top: 18px; font-weight: 500;}
    .sidebar::-webkit-scrollbar { width: 7px; background: #f4f6fa;}
    .sidebar::-webkit-scrollbar-thumb { background: #e2e8fc; border-radius: 7px;}
    .top-actions{color:#fff;font-size:14px}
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

  <!-- 🔹 HEADER (copied from assessment page) -->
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
    {{-- <div id="attempt-info" style="color:#dbe7ff; font-size:0.9rem;">
      0/{{ $totalQuestions ?? 0 }} Questions attempted
    </div> --}}

    <!-- Help Link -->
    <a href="{{ route('help')}}" style="color:#dbe7ff; text-decoration:none; font-size:0.9rem; font-weight:500;">
      Help
    </a>
  </div>
</div>


  <!-- 🔹 MAIN QUESTION VIEW -->
  <div class="main-container">
    <nav class="sidebar nav flex-column flex-nowrap" id="question-tabs"></nav>
    <div class="content-section">
      <div id="questions-container"></div>
    </div>
  </div>

  <script>
    const testId = @json($testId);
    const questions = @json($questions);
    const selected = @json($selectedOptions ?? []);


    const urlParts = window.location.pathname.split('/');
const qIdFromUrl = Number(urlParts[urlParts.length - 3]);   
const questionNumFromUrl = Number(urlParts[urlParts.length - 1]);  

let activeIdx = questionNumFromUrl - 1;
console.log('activeIdx' , activeIdx);

    //let activeIdx = 0;

    if (!isNaN(qIdFromUrl)) {
      const foundIndex = questions.findIndex(q => q.id === qIdFromUrl);
      if (foundIndex !== -1) {
        activeIdx = foundIndex;
      }
    }

    function renderTabs(activeIdx = 0) {
      let html = "";
      for (let i = 0; i < questions.length; i++) {
        const q = questions[i];
        const answered = selected[q.id] && selected[q.id] !== "" ? "answered" : "";
        html += `<a class="nav-link ${answered} ${i===activeIdx?'active':''}" data-index="${i}" href="#">${i+1}</a>`;
      }
      document.getElementById('question-tabs').innerHTML = html;
    }

    function saveAnswerToDB(testId, questionId, selectedOption) {
      fetch("{{ route('answer') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
          test_id: testId,
          question_id: questionId,
          selected_option: selectedOption
        })
      }).then(res => res.json())
        .then(data => console.log("✅ Saved:", data))
        .catch(err => console.error("❌ Error:", err));
    }

  function renderQuestion(idx) {
  const q = questions[idx];
  if (!q) return;

  const selectedAnswer = selected[q.id] ?? null;
  let optionsHTML = "";

  // Build options based on type
  if (q.type === "mcq") {
    optionsHTML = (q.options || [])
      .map(opt => `
        <label class="answer-block">
          <input class="form-check-input" type="radio" 
                 name="q${idx}" 
                 value="${opt.option_text}" 
                 ${selectedAnswer == opt.option_text ? 'checked' : ''}>
          <span>${opt.option_text}</span>
        </label>
      `).join('');
  } 
  else if (q.type === "true_false") {
    optionsHTML = `
      <label class="answer-block">
        <input class="form-check-input" type="radio" 
               name="q${idx}" value="true"
               ${selectedAnswer === "true" ? 'checked' : ''}>
        <span>True</span>
      </label>

      <label class="answer-block">
        <input class="form-check-input" type="radio" 
               name="q${idx}" value="false"
               ${selectedAnswer === "false" ? 'checked' : ''}>
        <span>False</span>
      </label>
    `;
  } 
  else if (q.type === "short") {
    optionsHTML = `
      <input type="text" 
             class="form-control mt-2" 
             id="short-answer-${idx}" 
             value="${selectedAnswer ?? ''}"
             placeholder="Write your answer here..." />
    `;
  }

  // Navigation buttons
  const isFirst = idx === 0;
  const isLast = idx === questions.length - 1;

  const navButtons = `
      <div class="d-flex justify-content-between mt-4 mb-5">

        ${
          !isFirst 
          ? `<button class="btn btn-secondary px-4" id="prev-btn">Previous</button>` 
          : `<div></div>`
        }

        ${
          isLast
          ? `<a href="/test/${testId}/start-assessment" 
               class="btn btn-primary px-4">
               Continue to Submission Page
             </a>`
          : `<button class="btn btn-primary px-4" id="next-btn">Next</button>`
        }

      </div>
    `;

  // Fill question container
  document.getElementById('questions-container').innerHTML = `
    <div class="question-header">
      <span class="question-title">${q.title}</span>
      <button class="clear-btn" id="clear-btn">CLEAR</button>
    </div>

    <div class="status-icons mb-2">
      <span class="status-label"><i class="fa-solid fa-list-check"></i> ${q.type.toUpperCase()}</span>
      <span class="status-label"><i class="fa-solid fa-circle-info"></i> UNSOLVED</span>
      <i class="fa-regular fa-bookmark bookmark"></i>
    </div>

    <div class="question-txt">${q.question_text}</div>

    <div class="answers-title">Answer 
      <span class="answer-label">(Please choose one)</span>
    </div>

    ${optionsHTML}

    ${navButtons}
  `;


  // Handle inputs
  if (q.type === "mcq" || q.type === "true_false") {
    document.querySelectorAll(`input[name="q${idx}"]`).forEach(input => {
      input.addEventListener('change', () => {
        selected[q.id] = input.value;
        markAnswered(idx);
        saveAnswerToDB(testId, q.id, input.value);
      });
    });
  } 
  else if (q.type === "short") {
    const input = document.getElementById(`short-answer-${idx}`);
    input.addEventListener('blur', () => {
      selected[q.id] = input.value;
      markAnswered(idx);
      saveAnswerToDB(testId, q.id, input.value);
    });
  }

  // CLEAR button
  document.getElementById('clear-btn').addEventListener('click', () => {
    selected[q.id] = null;
    markAnswered(idx);
    saveAnswerToDB(testId, q.id, null);
    renderQuestion(idx);
  });

  // NEXT
  if (!isLast) {
    document.getElementById('next-btn').addEventListener('click', () => {
      const nextIdx = idx + 1;
      showQuestion(nextIdx);
    });
  }

  // PREVIOUS
  if (!isFirst) {
    document.getElementById('prev-btn').addEventListener('click', () => {
      const prevIdx = idx - 1;
      showQuestion(prevIdx);
    });
  }
}

    function markAnswered(idx) {
      const link = document.querySelector(`.nav-link[data-index="${idx}"]`);
      const q = questions[idx];
      if (selected[q.id] && selected[q.id] !== "") {
        link.classList.add('answered');
      } else {
        link.classList.remove('answered');
      }
    }

    function showQuestion(idx) {
      renderQuestion(idx);
      document.querySelectorAll('.sidebar .nav-link').forEach(el => el.classList.remove('active'));
      document.querySelector(`.nav-link[data-index="${idx}"]`).classList.add('active');
      history.replaceState(null, "", `/test/${testId}/question/${questions[idx].id}`);

    }

    renderTabs(activeIdx);
    showQuestion(activeIdx);

    document.getElementById('question-tabs').addEventListener('click', e => {
      const tab = e.target.closest('.nav-link');
      if (tab) {
        e.preventDefault();
        const idx = Number(tab.dataset.index);
        showQuestion(idx);
      }
    });
  </script>
  <script>
document.addEventListener('DOMContentLoaded', function () {
    // total duration in seconds
    
    const totalDuration = Number({{ $test->duration_seconds ?? 7200 }}); 
    const testId = {{ $testId }};
    const currentUrl = window.location.href;

    // check if timer already exists in localStorage (so it continues if user reloads)
    let endTime = localStorage.getItem('test_' + testId + '_endTime');

    if (!endTime) {
        endTime = Date.now() + totalDuration * 1000;
        localStorage.setItem('test_' + testId + '_endTime', endTime);
    } else {
        endTime = Number(endTime);
    }
    //localStorage.clear();
              //  clearInterval(timerInterval);
               // localStorage.removeItem('test_' + testId + '_endTime');



    function updateTimer() {
        const remainingMs = endTime - Date.now();
        if (remainingMs <= 0) {
            clearInterval(timerInterval);
            localStorage.removeItem('test_' + testId + '_endTime');
            submitTest();
            return;
        }

        const minutes = Math.floor((remainingMs / 1000) / 60);
        const seconds = Math.floor((remainingMs / 1000) % 60);
        document.getElementById('time-remaining').textContent =
            `${minutes.toString().padStart(2, '0')}M ${seconds.toString().padStart(2, '0')}S`;
    }

    const timerInterval = setInterval(updateTimer, 1000);
    updateTimer();

    // Auto submit when time ends
    function submitTest() {
    fetch(`/test/${testId}/submittest`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ auto_submit: true })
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
            alert(data.message || "Error submitting test automatically!");
        } else {
            alert(data.message || "⏰ Time's up! Test submitted successfully.");
            window.location.href = currentUrl;
        }
    })
    .catch(err => {
        console.error("Fetch error:", err);
        alert("Network error while submitting test automatically!");
    });
}

   

});
</script>

</body>
</html>
