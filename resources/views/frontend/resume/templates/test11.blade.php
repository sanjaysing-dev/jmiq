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
.resume {
  width: 820px;
  margin: 40px auto;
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
    gap: 155px;
    padding: 38px 55px 0 100px;
    position: relative;
    z-index: 2;
}
.profile-photo {
  width:130px; height:130px;
  border-radius:50%;
  background:#e3e3e3 url('https://via.placeholder.com/130') center/cover no-repeat;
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
    display: inline-block;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-left: 12.5px;
}

.dots span.filled {
    background: #c5a68d; /* beige filled dot */
}

.dots span.empty {
    border: 1px solid #c5a68d; /* outlined dot */
    background: transparent;
}

p.portfolio-links {
    display: inline-flex
;
}
span.xz {
    background: border-box;
    border: 1px solid #c5a68d;
}
/* .skill-row:nth-child(1) .dots span:nth-child(n+5) { background: #c5a68d;}
.skill-row:nth-child(2) .dots span:nth-child(4) { background: #c5a68d; }
.skill-row:nth-child(3) .dots span:nth-child(3) { background: #c5a68d; }
.skill-row:nth-child(4) .dots span:nth-child(2) { background: #c5a68d; } */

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

.icon-circle {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border: 1px solid #c5a68d;
  border-radius: 50%;
  padding: 6px;
  box-sizing: border-box;
}
.icon-circle svg {
  display: block;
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

@media(max-width:900px) {
  .resume { width:98%; }
  .main-content { flex-direction:column; }
  .left-side, .right-side { width:100%; }
  .profile-row { flex-direction:column; }
}
  </style>
</head>
<body>
  <div class="resume">
    <div class="blob blob-top-left"></div>
    <div class="blob blob-top-right"></div>
    <div class="blob blob-mid"></div>

    <div class="profile-row">
      <div>
        <h1>{{$user_detail->first_name}} {{$user_detail->last_name}}</h1>
        <p class="role">{{($user_detail->jobseeker->current_job_title) ?? ''}}</p>
      </div>
      <div class="profile-photo"></div>
    </div>

    <div class="main-content">
      <div class="left-side">
        <div class="section">
          <h2>Social Media</h2>
          <p>
            <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="#c5a68d" xmlns="http://www.w3.org/2000/svg">
  <path d="M20 5h-3.17l-1.83-2H9L7.17 5H4c-1.1 0-2 .9-2 2v11a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm-8 13a5 5 0 1 1 0-10 5 5 0 0 1 0 10zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/>
</svg>
</span>  {{$social_links->facebook}} <br>
            <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="#c5a68d" xmlns="http://www.w3.org/2000/svg">
  <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
</svg>
</span>  {{$social_links->twitter}}
          </p>
        </div>
       <div class="section">
    <h2>Skills</h2>
    <div class="skills">
        @foreach($skills_with_rating as $item)
            <div class="skill-row">
                <span>{{ $item['skill'] }}</span>
                <span class="dots">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $item['rating'] ? 'filled' : 'empty' }}"></span>
                    @endfor
                </span>
            </div>
        @endforeach
    </div>
</div>


        <div class="section">
    <h2>My Portfolio</h2>
    <div class="portfolio-links">
        @foreach ($portfolio as $activity) 
            <div>
                <a href="{{ $activity->portfolio ?? '' }}" target="_blank">
                    {{ $activity->portfolio ?? '' }}
                </a>
            </div>
        @endforeach
    </div>
</div>

        <div class="section">
          <h2>Contact</h2>
          <p> {{($user_detail->email) ?? ''}}<br>
            {{($user_detail->address) ?? ''}}<br>
            +{{($user_detail->country->phonecode) ?? ''}} {{($user_detail->phone)?? ''}}
          </p>
        </div>
      </div>
      <div class="right-side">
        <div class="section">
          <div class="section-title">PROFILE</div>
          <p> {{($user_detail->profile_meta->introduction) ?? '',}}</p>
        </div>
        <div class="section">
          <div class="section-title">EDUCATION</div>
          @foreach($education_detail as $educatrion)  
          <div class="education-row">
            <div class="edu-title">{{$educatrion['course_name']}}</div>
            <div class="edu-details">
              <span class="edu-institution">{{$educatrion['school']}}, {{$educatrion['course_duration']}}</span>
            </div>
          </div>
         @endforeach   
        </div>
        <div class="section">
          <div class="section-title">WORK EXPERIENCE</div>
           @foreach($previous_experience as $exp)
                @php
                    $startY = $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('Y') : '';
                    $endY   = $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('Y') : 'Present';
                    $years  = ($startY || $endY) ? "{$startY} - {$endY}" : '';
                @endphp
          <div class="work-row">
            <span class="work-title">{{ $exp->designation ?? '' }}</span>
            <span class="work-institution">{{ $exp->company_name ?? '' }}, {{ $years }}</span>
            <p>{{ $exp->job_profile ?? '' }}.</p>
          </div>
           @endforeach
        </div>
      </div>
    </div>
    <div class="blob blob-bottom-left"></div>
  </div>
</body>
</html>
