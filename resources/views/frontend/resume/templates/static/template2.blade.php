<meta charset="UTF-8">
<title></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="style.css" rel="stylesheet" />
<style type="text/css">body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f6f8;
            color: #222;
        }
        .container {
            display: flex;
            width: 90%;
            margin: 30px auto;
            gap: 24px;
        }
        .left-content, .right-content {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
            padding: 24px;
        }
        .left-content {
            flex: 2.2;
        }
        .right-content {
            flex: 1.3;
            display: flex;
      flex-direction: column;
      gap: 16px;
        }
        .profile-header {
            position: relative;
            margin-bottom: 32px;
        }
        .header-bg {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
        }
        .profile-img {
            position: absolute;
            top: 160px;
            left: 24px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 5px solid #fff;
            background-color: #eee;
        }
        .profile-details {
            display: flex;
    align-items: center;
    justify-content: space-between; /* pushes logo to the right */
    margin-left: 24px;
    margin-top: 66px;
    gap: 16px;
    width: 90%; /* adjust as needed */
        }
        .company-logo {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #ddd;
}

.profile-info {
    display: flex;
    flex-direction: column;
}
        .profile-details h2 {
            margin: 0;
            font-size: 1.8em;
        }
        .profile-details p {
            color: #666;
            margin: 8px 0 0 0;
        }
        .profile-details a {
            color: #1277d3;
            text-decoration: none;
            font-size: 0.97em;
        }
        .card-section {
            margin: 60px 0 0 0;
            flex-wrap: wrap;
            gap: 24px;
        }
        .card {
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(26,34,81,0.08);
            border-radius: 14px;
            padding: 24px 20px 20px 20px;
            margin-bottom: 16px;
            flex: 1 1 260px;
            min-width: 260px;
        }
        .card-title {
            font-weight: 700;
            font-size: 1.17em;
            margin-bottom: 17px;
            color: #223055;
            
        }
        .card-title1 {
            font-weight: 700;
            font-size: 1.17em;
            margin-bottom: 17px;
            color: #223055;
            position: relative;
            bottom: 320px;
        }
        /* Timeline Styles for Experience */
        .timeline-exp-list {
            position: relative;
            margin-left: 0;
            padding-left: 32px;
            list-style: none;
            border-left: 2px solid #d7dde5;
        }
        .timeline-exp-list li {
            position: relative;
            margin-bottom: 32px;
            padding-bottom: 8px;
        }
        .timeline-exp-list li:last-child {
            margin-bottom: 0;
        }
        .exp-dot {
            position: absolute;
            left: -44px;
            top: 8px;
            width: 16px;
            height: 16px;
            background: #216be0 !important;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 1px 4px rgba(34,34,34,0.13);
            z-index: 10;
        }
        .role-title {
            font-weight: 700;
            color: #1d2a4b;
        }
        .company, .duration, .location {
            font-size: 0.98em;
            color: #555;
        }
        /* Education Styles */
        .edu-list {
            padding: 0;
            margin: 0 0 0 4px;
            list-style: none;
        }
        .edu-list li {
            display: flex;
            align-items: flex-start;
            position: relative;
            margin-bottom: 0;
            padding-bottom: 16px;
        }
        .edu-list li .edu-icon {
            min-width: 28px;
            min-height: 28px;
            width: 28px;
            height: 28px;
            background: #e8edf3;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 13px;
            margin-top: 2px;
        }
        .edu-list li .edu-icon svg {
            width: 18px;
            height: 18px;
            fill: #216be0;
        }
        .edu-list li .edu-details {
            flex: 1;
        }
        .edu-list li:not(:last-child)::after {
            content: "";
            display: block;
            height: 1px;
            background: #eaeaea;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 4px;
            margin-top: 7px;
        }
        /* Skills endorsements */
        .skills-list { list-style: none; padding: 0; margin: 0; }
        .skills-list li { margin-bottom: 8px; font-size: 1em; color: #444; }
        .endorsement-box {
            display: inline-block;
            background: #e8edf3;
            border-radius: 14px;
            padding: 3px 9px;
            font-size: 0.92em;
            margin-left: 8px;
            color: #444;
        }
        /* Video Introduction */
    .video-intro {
      position: relative;
      width: 100%;
      height: 250px;
      border-radius: 14px;
      overflow: hidden;
      background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?fit=crop&w=600&q=80') center/cover no-repeat;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .video-intro-text {
      position: absolute;
      bottom: 47px;
    left: 95px;
    color: #fff;
    padding: 4px 14px;
    font-weight: 700;
    font-size: 2.1em;
    border-radius: 8px;
    letter-spacing: 0.07em;
    user-select: none;
    }
        /* Separate card for video introduction */
    .video-card {
      border-radius: 14px;
      overflow: hidden;
      height: 250px;
      background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?fit=crop&w=600&q=80') center/cover no-repeat;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
      position: relative;
      padding: 0;
    }
    .video-label {
      position: absolute;
    bottom: 14px;
    left: 65px;
    color: #fff;
    padding: 6px 16px;
    font-weight: 700;
    font-size: 2.1em;
    border-radius: 8px;
    letter-spacing: 0.07em;
    user-select: none;
    }
    /* Single card for all other right sidebar content */
    .sidebar-main-card {
      padding: 24px 20px 20px 20px;
      border-radius: 14px;
      box-shadow: 0 2px 8px rgba(26,34,81,0.08);
      background: #fff;
      display: flex;
      flex-direction: column;
      gap: 22px;
    }
    .card-title {
      font-weight: 700;
      font-size: 1.17em;
      margin-bottom: 14px;
      color: #223055;
    }
    /* Skill progress bars with percentage inside */
    .skill-bar {
      display: flex;
      align-items: center;
      margin-bottom: 8px;
      gap: 12px;
    }
    .skill-label {
      width: 70px;
      font-size: 0.98em;
      color: #223055;
      flex-shrink: 0;
    }
    .skill-bar-inner {
      background: #f0d0dc;
      border-radius: 8px;
      height: 22px;
      flex: 1;
      position: relative;
      overflow: hidden;
    }
    .skill-bar-fill {
      background: #d84079;
      height: 100%;
      border-radius: 8px;
      width: 90%; /* Default width, overridden inline */
      display: flex;
      align-items: center;
      justify-content: flex-end;
      padding-right: 8px;
      box-sizing: border-box;
      color: white;
      font-weight: 600;
      font-size: 0.9em;
      white-space: nowrap;
    }
    /* Sidebar skill chart card */
    .skill-chart-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: left;
      margin: 50px 0 0 0;
    }
    .skill-chart-card p {
      margin: 0 0 14px 0;
      font-size: 0.95em;
      color: #444;
    }
    .skill-chart-card1 {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: left;
      margin: 50px 0 0 0;
      position: relative;
    bottom: 180px;
    }
    .skill-chart-card1 p {
      margin: 0 0 40px 0;
      font-size: 0.95em;
      color: #444;
    }
    .pie-chart {
      width: 160px;
      height: 160px;
      border-radius: 50%;
      margin: 12px auto 20px 130px;
      background: conic-gradient(
        #f47c6d 0% 30%,       /* Photoshop */
        #faae6b 30% 50%,      /* Illustrator */
        #ffd36b 50% 65%,      /* InDesign */
        #f88f6d 65% 75%,      /* After Effects */
        #d6856a 75% 85%,      /* Premier */
        #7b5d4c 85% 100%      /* Edge */
      );
    }
    .legend {
      list-style: none;
    padding: 0;
    width: 100%;
    position: relative;
    bottom: 195px;
    }
    .legend li {
      display: flex;
      align-items: center;
      font-size: 0.9em;
      margin-bottom: 8px;
      color: #444;
    }
    .legend span {
      display: inline-block;
      width: 14px;
      height: 14px;
      margin-right: 8px;
      border-radius: 3px;
    }
    .legend .photoshop { background: #f47c6d; }
    .legend .illustrator { background: #faae6b; }
    .legend .indesign { background: #ffd36b; }
    .legend .after-effects { background: #f88f6d; }
    .legend .premier { background: #d6856a; }
    .legend .edge { background: #7b5d4c; }

    .legend .wireframing { background: #15803d; }
    .legend .prototyping { background: #c81d4f; }
    .legend .persona { background: #0d9488; }
    .legend .storyboarding { background: #2563eb; }
    .legend .sketching { background: #f3c6bb; }
    .legend .interviews { background: #7b5d4c; }
    
    .honor-list {
      list-style: none;
      margin: 0 0 0 8px;
      padding: 0;
      color: #444;
      position: relative;
    bottom: 330px;
    }
    .honor-list li {
      margin-bottom: 8px;
      font-size: 0.95em;
      font-weight: 600;
    }
    .honor-list li span {
      font-size: 0.9em;
      color: #777;
      display: block;
      margin-top: 2px;
      font-weight: 400;
    }
    @media (max-width: 950px) {
      .container {
        flex-direction: column;
      }
      .right-content {
        margin-top: 18px;
      }
    }
      /* --- Square Block Skill Chart --- */
    .block-skill-chart {
      position: relative;
    bottom: 165px;
    }
    .block-skill-chart p {
      margin: 0 0 16px 0;
      font-size: 0.95em;
      color: #444;
    }
    .block-row {
      display: flex;
      align-items: center;
      margin-bottom: 6px;
    }
    .block-row .label {
      width: 90px;
      font-size: 0.92em;
      color: #333;
      flex-shrink: 0;
    }
    .block-row .blocks {
      display: flex;
      gap: 3px;
      flex-wrap: wrap;
    }
    .block {
      width: 14px;
      height: 14px;
      background: #d87093; /* default pink shade */
      border-radius: 2px;
    }
    /* Color variations */
    .block.lipsum { background: #dc4eac; }
    .block.aliquip { background: #dc4eac; }
    .block.eiusmod { background: #dc4eac; }
    .block.consequat { background: #dc4eac; }
    .block.voluptate { background: #dc4eac; }
    .block.excepteur { background: #dc4eac; }

    /* --- Pie Chart Skill Design --- */
    .skill-chart-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: left;
      margin-top: 40px;
    }
    .skill-chart-card p {
      margin: 0 0 14px 0;
      font-size: 0.95em;
      color: #444;
    }
    .donut {
      width: 170px;
    height: 170px;
      border-radius: 50%;
      background: conic-gradient(
        #c81d4f 0% 30%,
        #0d9488 30% 55%,
        #2563eb 55% 75%,
        #f3c6bb 75% 85%,
        #15803d 85% 100%
      );
      position: relative;
      margin: 0 0 0 135px;
    }

    /* Inner white circle to make donut effect */
    .donut::after {
      content: "";
      position: absolute;
      top: 20%;
    left: 20%;
    width: 60%;
    height: 60%;
      background: #fff;
      border-radius: 50%;
    }

    .custom-skill-box {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      max-width: 600px;
    }

    .custom-skill-box h3 {
      font-size: 18px;
      margin-bottom: 15px;
    }

    .custom-skill-item {
      border-bottom: 1px solid #eee;
      padding: 12px 0;
    }

    .custom-skill-item:last-child {
      border-bottom: none;
    }

    .custom-skill-title {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .custom-skill-endorsement {
      font-size: 14px;
      color: #555;
      margin-bottom: 5px;
    }

    .custom-skill-count {
      font-size: 13px;
      color: #777;
    }

    .custom-skill-showall {
      display: block;
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
      color: #0073b1;
      cursor: pointer;
      text-decoration: none;
    }

    .custom-skill-showall:hover {
      text-decoration: underline;
    }
</style>
<div class="container">
<div class="left-content">
<div class="profile-header">
  <img alt="Header Background" class="header-bg" src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?fit=crop&amp;w=600&amp;q=80" /> 
  <img alt="Profile Picture" class="profile-img" src="{{ public_asset('public/images/resume/chris-mortin.png') }}" />
</div>

<div class="profile-details">
<div class="profile-info">
<h2>Chrish Martin</h2>

<p>Executive Director @ Beta soft Solution</p>

<p>chrish.martin@gmail.com</p>

<p>+1 98245706514</p>

<p>California, USA</p>
</div>
</div>

<div class="card-section"><!-- Experience Timeline Card -->
<div class="card">
<div class="card-title">Experience</div>

<ul class="timeline-exp-list">
	<li><span class="exp-dot"></span><span class="role-title">Executive Director</span> <span class="company">@ Just My IQ</span>

	<div class="duration">Oct 2023 &ndash; Present &middot; 1 yr 10 mos</div>

	<div class="location">South San Francisco, California(CA)</div>
	</li>
	<li><span class="exp-dot"></span><span class="role-title">Executive Director</span> <span class="company">@ Just My IQ</span>
	<div class="duration">Jan 2023 &ndash; Present &middot; 2 yrs 7 mos</div>
	</li>
	<li><span class="exp-dot"></span><span class="role-title">Director</span> <span class="company">@ India Web Support</span>
	<div class="duration">Jun 2011 &ndash; Present &middot; 14 yrs 2 mos</div>
	</li>
</ul>
</div>
<!-- Education Card with Icon and Separator -->

<div class="card">
<div class="card-title">Education</div>

<ul class="edu-list">
	<li><span class="edu-icon"><!-- University Icon SVG --> <svg viewbox="0 0 24 24"> <path d="M12 3L2 9l10 6 10-6-10-6zm8 8v7c0 .553-.447 1-1 1h-3v-4H8v4H5c-.553 0-1-.447-1-1v-7"></path> </svg> </span>

	<div class="edu-details"><span class="role-title">University of San Francisco’s </span>

	<div class="company">Marketing &amp; HR</div>
	</div>
	</li>
	<li><span class="edu-icon"><!-- University Icon SVG --> <svg viewbox="0 0 24 24"> <path d="M12 3L2 9l10 6 10-6-10-6zm8 8v7c0 .553-.447 1-1 1h-3v-4H8v4H5c-.553 0-1-.447-1-1v-7"></path> </svg> </span>
	<div class="edu-details"><span class="role-title">HIM</span></div>
	</li>
</ul>
</div>
<!-- Skills Card -->

<div class="custom-skill-box">
<h3>Skills</h3>

<div class="custom-skill-item">
<div class="custom-skill-title">Talent Acquisition</div>

<div class="custom-skill-endorsement">Endorsed by Abdul Haseem, Mohamed and 2 others who are highly skilled at this</div>

<div class="custom-skill-count">⭐ 32 endorsements</div>
</div>

<div class="custom-skill-item">
<div class="custom-skill-title">Recruiting</div>

<div class="custom-skill-endorsement">Endorsed by Abdul Haseem, Mohamed and 2 others who are highly skilled at this</div>

<div class="custom-skill-count">⭐ 11 endorsements</div>
</div>
</div>
</div>
</div>

<div class="right-content">
<div class="video-card">
<div class="video-label">Video Introduction</div>
</div>

<div class="sidebar-main-card">
<div class="card-title">Skills</div>

<div>I am familiar with <b>HTML5, CSS3, JavaScript and PHP.</b></div>

<div>
<div class="skill-bar">
<div class="skill-label">CSS3</div>

<div class="skill-bar-inner">
<div class="skill-bar-fill" style="width: 98%;">98%</div>
</div>
</div>

<div class="skill-bar">
<div class="skill-label">HTML5</div>

<div class="skill-bar-inner">
<div class="skill-bar-fill" style="width: 95%;">95%</div>
</div>
</div>

<div class="skill-bar">
<div class="skill-label">JavaScript</div>

<div class="skill-bar-inner">
<div class="skill-bar-fill" style="width: 90%;">90%</div>
</div>
</div>

<div class="skill-bar">
<div class="skill-label">PHP</div>

<div class="skill-bar-inner">
<div class="skill-bar-fill" style="width: 85%;">85%</div>
</div>
</div>
</div>

<div class="skill-chart-card">
<p>I am familiar with <b>Photoshop, Illustrator, InDesign, After Effects, Premier and Edge.</b></p>

<div class="pie-chart">&nbsp;</div>

<ul class="legend">
	<li><span class="photoshop"></span> Photoshop</li>
	<li><span class="illustrator"></span> Illustrator</li>
	<li><span class="indesign"></span> InDesign</li>
	<li><span class="after-effects"></span> After Effects</li>
	<li><span class="premier"></span> Premier</li>
	<li><span class="edge"></span> Edge</li>
</ul>
</div>

<div class="block-skill-chart">
<p>I am a native speaker of <b>Lipsum</b>. Furthermore, I can speak a little bit of <b>Aliquip, Eiusmod, Consequat, Voluptate</b> and <b>Excepteur</b>.</p>

<div class="block-row">
<div class="label">Lipsum</div>

<div class="blocks">
<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>

<div class="block lipsum">&nbsp;</div>
</div>
</div>

<div class="block-row">
<div class="label">Aliquip</div>

<div class="blocks">
<div class="block aliquip">&nbsp;</div>

<div class="block aliquip">&nbsp;</div>

<div class="block aliquip">&nbsp;</div>

<div class="block aliquip">&nbsp;</div>

<div class="block aliquip">&nbsp;</div>

<div class="block aliquip">&nbsp;</div>

<div class="block aliquip">&nbsp;</div>
</div>
</div>

<div class="block-row">
<div class="label">Eiusmod</div>

<div class="blocks">
<div class="block eiusmod">&nbsp;</div>

<div class="block eiusmod">&nbsp;</div>

<div class="block eiusmod">&nbsp;</div>

<div class="block eiusmod">&nbsp;</div>

<div class="block eiusmod">&nbsp;</div>
</div>
</div>

<div class="block-row">
<div class="label">Consequat</div>

<div class="blocks">
<div class="block consequat">&nbsp;</div>

<div class="block consequat">&nbsp;</div>

<div class="block consequat">&nbsp;</div>

<div class="block consequat">&nbsp;</div>
</div>
</div>

<div class="block-row">
<div class="label">Voluptate</div>

<div class="blocks">
<div class="block voluptate">&nbsp;</div>

<div class="block voluptate">&nbsp;</div>

<div class="block voluptate">&nbsp;</div>
</div>
</div>

<div class="block-row">
<div class="label">Excepteur</div>

<div class="blocks">
<div class="block excepteur">&nbsp;</div>

<div class="block excepteur">&nbsp;</div>
</div>
</div>
</div>
<!-- Pie Chart Skills -->

<div class="skill-chart-card1">
<p>I have a well-rounded skill set in <b>UI / UX design</b>.</p>

<div class="donut">&nbsp;</div>

<ul class="legend">
	<li><span class="wireframing"></span> Wireframing</li>
	<li><span class="prototyping"></span> Prototyping</li>
	<li><span class="persona"></span> Persona</li>
	<li><span class="storyboarding"></span> Storyboarding</li>
	<li><span class="sketching"></span> Sketching</li>
	<li><span class="interviews"></span> User Interviews</li>
</ul>
</div>

<div class="card-title1" style="margin-top:20px;">Honors and Awards</div>

<ul class="honor-list">
	<li>Best Design Award<br />
	<span>Web Design Competition 2013</span></li>
	<li>2013 Outstanding Student<br />
	<span>Fantastic University</span></li>
	<li>University Scholarship<br />
	<span>Incredible University</span></li>
	<li>First Prize<br />
	<span>Swimming Competition</span></li>
</ul>
</div>
</div>
</div>
