@extends('frontend.layouts.template-master')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Aggie Agatha Resume</title>
  <meta name="viewport" content="width=820">

  <style>
    body {
      background: #f8f6f6;
      font-family: 'Montserrat', Arial, sans-serif;
      margin: 0;
    }
    .container {
      text-align: center;
      margin: 20px;
    }
    .btn-download {
      background: #4CAF50;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      margin-bottom: 20px;
    }
    .resume {
      width: 820px;
      margin: auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 5px 30px rgba(0,0,0,0.07);
      position: relative;
      overflow: hidden;
      min-height: 1040px;
      padding-bottom: 30px;
    }
    .profile-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 38px 55px 0 100px;
      position: relative;
      z-index: 2;
    }
    .profile-photo {
      width:130px; height:130px;
      border-radius:50%;
      background:#e3e3e3 url('images/profile.png') center/cover no-repeat;
      border: 7px solid #fff;
      box-shadow: 0 2px 18px #ececec;
    }
    .profile-row h1 {
      font-size:2.2em;
      letter-spacing:.08em;
      font-weight:600;
      margin:0;
    }
    .role {
      color: #b2a892;
      font-size:1.11em;
      letter-spacing:0.02em;
      margin-top:10px;
    }
    .main-content {
      display: flex;
      gap:38px;
      padding:0 55px;
      margin-top:18px;
    }
    .left-side {
      width:34%;
      display:flex;
      flex-direction:column;
      gap:26px;
    }
    .right-side {
      width:66%;
    }
    .section {
      margin-bottom:24px;
    }
    .section h2 {
      font-size:1.08em;
      color: #b1a892;
      margin-bottom:8px;
      font-weight: 600;
      letter-spacing:0.09em;
    }
    .skills .skill-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 1em;
      margin-bottom: 8px;
    }
    .dots span {
      display:inline-block;
      width:12px; height:12px;
      border-radius:50%;
      background: #c5a68d;
      margin-left:12.5px;
    }
    span.xz {
      border: 1px solid #c5a68d;
      background: none;
    }
    .portfolio-links a {
      color: #bed9cb;
      text-decoration: none;
      margin-right:13px;
      font-weight:500;
    }
    .contact p {
      margin:3px 0;
      font-size:1em;
    }
    .section-title {
      background: #eee;
      font-weight: 600;
      color: #969696;
      padding: 5px 16px;
      border-radius: 10px;
      letter-spacing: .05em;
      font-size: 1.08em;
      margin-bottom: 11px;
    }
    .education-row, .work-row {
      margin-bottom:19px;
      display:flex;
      align-items:flex-start;
      flex-direction:row;
      gap:22px;
    }
    .edu-title {
      width:105px;
      font-weight:500;
      color: #b2a892;
      flex-shrink:0;
    }
    .edu-details {
      flex:1;
    }
    .edu-institution {
      font-weight:600;
      font-style:italic;
      display:block;
    }
    .work-title {
      font-weight: 600;
      color: #b2a892;
      display:block;
      min-width:80px;
    }
    .work-institution {
      font-style:italic;
      color:#999;
      margin-left:8px;
      font-size: 0.98em;
    }
    .section p, .edu-details p, .work-row p {
      color: #3a3a3a;
      font-size: 0.98em;
      margin:7px 0 0 0;
      line-height:1.53;
    }
    /* Blobs */
    .blob {
      position: absolute;
      z-index: 1;
      opacity: 0.7;
      pointer-events:none;
    }
    .blob-top-left {
      background: #fabfb2;
      width:110px; height:90px; left:-25px; top:-30px;
      border-radius: 120px 80px 100px 120px / 90px 70px 95px 100px;
    }
    .blob-top-right {
      background: #bed9cb;
      width:32px;height:32px; left:215px;top:25px;
      border-radius:50%;
    }
    .blob-mid {
      background: #fabfb2;
      width:10px;height:10px; left:170px;top:60px;
      border-radius:50%;
    }
    .blob-bottom-left {
      background: #bed9cb;
      width:120px;height:38px; left:-24px;bottom:-13px;
      border-radius:50px 90px 100px 80px / 40px 32px 40px 24px;
    }
  </style>
</head>
<body>

<div class="container">
  <button class="btn-download" onclick="downloadResume()">Download Resume</button>
</div>

<div class="resume">
  <div class="blob blob-top-left"></div>
  <div class="blob blob-top-right"></div>
  <div class="blob blob-mid"></div>

  <div class="profile-row">
    <div>
      <h1>AGGIE AGATHA</h1>
      <p class="role">Fashion Designer</p>
    </div>
    <div class="profile-photo"></div>
  </div>

  <div class="main-content">
    <div class="left-side">
      <div class="section">
        <h2>Social Media</h2>
        <p>@your_instagram<br>@your_twitter</p>
      </div>

      <div class="section">
        <h2>Skills</h2>
        <div class="skills">
          <div class="skill-row"><span>ENGLISH</span><span class="dots"><span></span><span></span><span></span><span></span><span></span></span></div>
          <div class="skill-row"><span>GERMANY</span><span class="dots"><span></span><span></span><span></span><span></span><span class="xz"></span></span></div>
          <div class="skill-row"><span>FRANCE</span><span class="dots"><span></span><span></span><span></span><span class="xz"></span><span class="xz"></span></span></div>
          <div class="skill-row"><span>SPAIN</span><span class="dots"><span></span><span></span><span></span><span class="xz"></span><span class="xz"></span></span></div>
        </div>
      </div>

      <div class="section">
        <h2>My Portfolio</h2>
        <p class="portfolio-links">
          <a href="#">yourlink.com</a> <br>
          <a href="#">yourlink.com</a>
        </p>
      </div>

      <div class="section">
        <h2>Contact</h2>
        <p>Name@yourdomain.com<br>
           Washington Park, 40142<br>
           +23493 292 20
        </p>
      </div>
    </div>

    <div class="right-side">
      <div class="section">
        <div class="section-title">PROFILE</div>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed diam nonummy nibh euismod tincidunt.</p>
      </div>

      <div class="section">
        <div class="section-title">EDUCATION</div>
        <div class="education-row">
          <div class="edu-title">Web Designer</div>
          <div class="edu-details">
            <span class="edu-institution">University name, 2007 - 2012</span>
            <p>Lorem ipsum dolor sit amet, quam consectetur adipiscing elit.</p>
          </div>
        </div>
        <div class="education-row">
          <div class="edu-title">UI/UX Designer</div>
          <div class="edu-details">
            <span class="edu-institution">University name, 2012 - 2015</span>
            <p>Lorem ipsum dolor sit amet, quam consectetur adipiscing elit.</p>
          </div>
        </div>
      </div>

      <div class="section">
        <div class="section-title">WORK EXPERIENCE</div>
        <div class="work-row">
          <span class="work-title">Position here</span>
          <span class="work-institution">Company name, 2012 - 2014</span>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        </div>
        <div class="work-row">
          <span class="work-title">Position here</span>
          <span class="work-institution">Company name, 2014 - 2019</span>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="blob blob-bottom-left"></div>
</div>

<!-- ✅ Load html2pdf.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadResume() {
  const element = document.querySelector('.resume');
  const opt = {
    margin:       0,
    filename:     'resume.pdf',
    image:        { type: 'jpeg', quality: 0.98 },
    html2canvas:  { scale: 2 },
    jsPDF:        { unit: 'pt', format: 'a4', orientation: 'portrait' }
  };
  html2pdf().set(opt).from(element).save();
}
</script>
</body>
</html>
@endsection