{{-- resources/views/assessment.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $test->name ?? 'test for students' }} - Assessment</title>
  <style>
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
    html,body{height:100%;margin:0;font-family: "Segoe UI", Roboto, Arial, sans-serif;background:var(--muted);color:var(--text-dark);}
    a{color:inherit}
    /* Top nav */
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
    /* header card */
    .header-card{
      background:linear-gradient(180deg, var(--nav-bg), var(--nav-bg));
      color:#fff;
      padding:28px 48px;
    }
    .header-inner{
      display:flex;
      gap:18px;
      align-items:center;
      max-width:1100px;
      margin:0 auto;
    }
    .company-box{
      width:96px;height:96px;background:#4f5660;border-radius:6px;flex:0 0 96px;display:flex;align-items:center;justify-content:center;
    }
    .company-box svg{opacity:.12}
    .title-block h1{margin:0;font-size:30px;font-weight:600;letter-spacing:0.2px}
    .title-block p{margin:6px 0 0 0;color:#d7dbe6;font-size:14px}
    /* details card */
    .details {
      max-width:1100px;margin:-26px auto 18px auto;padding:18px;background:var(--card);box-shadow:var(--shadow);border-radius:8px;display:flex;justify-content:space-between;gap:24px;
    }
    .detail-item{flex:1;display:flex;gap:14px;align-items:center;padding:8px 12px}
    .icon-wrap{width:56px;height:56px;border-radius:8px;background:linear-gradient(180deg,#f5f7fb,#ffffff);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(16,24,40,0.04);}
    .detail-text h3{margin:0;font-size:18px;color:#2a2e6f}
    .detail-text p{margin:6px 0 0 0;color:var(--sub);font-size:13px}
    /* instructions */
    .container{
      max-width:1100px;margin:20px auto;padding:0 12px;
    }
    .card-instructions{
      background:var(--card);border-radius:8px;padding:20px 22px;box-shadow:var(--shadow);
    }
    .card-instructions h4{margin:0 0 14px 0;color:#6b7280;font-weight:600}
    .instructions ol{margin:0;padding-left:18px;color:var(--sub);line-height:1.8}
    .instructions li strong{color:#0b56a6}
    /* floating chat */
    .chat-fab{
      position:fixed;right:18px;bottom:28px;width:56px;height:56px;border-radius:30px;background:#4a66d9;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 30px rgba(74,102,217,0.18);color:white;cursor:pointer;
    }
    /* responsive */
    @media (max-width:900px){
      .details{flex-direction:column;gap:12px}
      .header-inner{padding:0 8px}
      .title-block h1{font-size:22px}
    }
  </style>
</head>
<body>

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="brand">
      
      <div style="color:#e6eef7; font-weight:600;">{{ $test->name ?? 'test for students' }}</div>
    </div>
    <div class="top-actions">
      <a href="#" style="color:#dbe7ff;text-decoration:none;margin-right:16px">Help</a>
    </div>
  </div>

  <!-- HEADER -->
  <div class="header-card">
    <div class="header-inner">
      <div class="company-box" aria-hidden="true">
        <!-- building icon -->
        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="3" y="3" width="18" height="18" rx="2" fill="#fff"/>
        </svg>
      </div>

      <div class="title-block">
        <h1>{{ $test->name ?? 'test for students' }}</h1>
       
      </div>
    </div>
  </div>

  <!-- DETAILS -->
  <div class="details" role="region" aria-label="Assessment details">
    <div class="detail-item">
      <div class="icon-wrap">
        <!-- clock svg -->
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="9" stroke="#3b4aa6" stroke-width="1.6"/>
          <path d="M12 7v6l4 2" stroke="#3b4aa6" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="detail-text">
        <h3>{{ $test->duration ?? 30 }} mins</h3>
        <p>to take this assessment</p>
      </div>
    </div>

    <div class="detail-item">
      <div class="icon-wrap">
        <!-- cards icon -->
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="3" y="6" width="18" height="12" rx="2" stroke="#3b4aa6" stroke-width="1.6"/>
          <path d="M7 9h6" stroke="#3b4aa6" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="detail-text">
        <h3>{{ $test->total_questions ?? 15 }}</h3>
        <p>problems to be solved</p>
      </div>
    </div>

    <div class="detail-item">
      <div class="icon-wrap">
        <!-- calendar icon -->
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="3" y="5" width="18" height="16" rx="2" stroke="#3b4aa6" stroke-width="1.6"/>
          <path d="M16 3v4M8 3v4M3 11h18" stroke="#3b4aa6" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="detail-text">
        <h3>
          Starts {{ $test->start_time ?? 'TBD' }}
        </h3>
        <p>
          Ends {{ $test->end_time ?? 'TBD' }}
        </p>
      </div>
    </div>
  </div>

  <!-- INSTRUCTIONS -->
   <!-- INSTRUCTIONS -->
  <div class="container">
    <div class="card-instructions">
      <h4>ASSESSMENT INSTRUCTIONS</h4>
      <div class="instructions">
       {!! html_entity_decode($test->instructions) !!}


        <!-- START BUTTON -->
        <div style="text-align:center;margin:28px 0 14px 0;">
          <button class="start-btn">▶ START ASSESSMENT</button>
        </div>

        <!-- ENVIRONMENT NOTE -->
        <div style="text-align:center;font-size:13px;color:#555;">
          <span style="font-size:14px; margin-right:6px;">⚠</span>
          Go through <a href="#" style="color:#2d6be8;text-decoration:none;">environment details</a>, 
          <a href="#" style="color:#2d6be8;text-decoration:none;">FAQs</a>, and 
          <a href="#" style="color:#2d6be8;text-decoration:none;">the help section</a> before you start taking this assessment.
        </div>
      </div>
    </div>
  </div>

  <style>
    .start-btn{
      background:#2d3ee8;
      color:#fff;
      border:none;
      font-size:15px;
      font-weight:600;
      padding:12px 34px;
      border-radius:6px;
      cursor:pointer;
      box-shadow:0 4px 10px rgba(45,62,232,0.2);
      transition:all .2s;
    }
    .start-btn:hover{
      background:#1f2bbf;
      transform:translateY(-2px);
    }
  </style>


  <!-- Floating chat -->
  <div class="chat-fab" id="chatFab" title="Chat with us">
    <!-- chat bubble svg -->
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" style="display:block">
      <path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="white" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </div>

  <script>
    // Chat FAB click (example)
    document.getElementById('chatFab').addEventListener('click', function(){
      alert('Open chat or support widget here.');
    });
    
    document.querySelector(".start-btn").addEventListener("click", function(e) {
    e.preventDefault();
   window.location.href = "{{ url('test/'.$test->id.'/system-check') }}";
});
    // Optional: hide/show behaviour for details (example click)
    // Add any interactive JS here (e.g., proceed button, countdown, etc.)
  </script>
</body>
</html>
