<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Johnathan Doe CV</title>
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template15.fonts.css') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template15.style.css') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template15.all.min.css') }}">
  
</head>
<body>
  <div class="container">
    <div class="resume-header">
      <div class="left">
        <img src="{{public_asset('public/images/resume/jonathan-doe.jpg')}}" alt="Profile">
        <div class="info">
          <div class="hello">hello i'm</div>
          <div class="name">Johnathan<br>doe<span class="job">Web & App Developer</span></div>
          <div class="contact">
            <div class="contact-item">
              <div class="icon-circle"><i class="fa fa-envelope"></i></div>
              johndoe@sample.com
            </div>
            <div class="contact-item">
              <div class="icon-circle"><i class="fa fa-phone"></i></div>
              (785) 979-5555
            </div>
          </div>
        </div>
      </div>
      <div class="objective">
        <h3>objective</h3>
        <p>This is Photoshop's version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor, nisi elit consequat ipsum.</p>
      </div>
    </div>
    <div class="middle-sections">
      <div class="skill-wrap">
        <div class="skill-title">skills</div>
        <div class="skill-section">
          <h3>SOFTWARE</h3>
          <div class="skill-grid-software">
            <div class="skill-item">
              <div class="skill-circle">
                <svg width="140" height="140" viewBox="0 0 140 140">
                  <circle class="skill-dash" cx="70" cy="70" r="65"></circle>
                  <circle class="skill-ring-bg" cx="70" cy="70" r="55"></circle>
                  <circle class="skill-ring c-blue" cx="70" cy="70" r="55" stroke-dasharray="345.5" stroke-dashoffset="70"></circle>
                </svg>
                <div class="skill-badge">PS</div>
              </div>
              <div class="skill-label">
                <span class="title">Adobe Photoshop</span>
                <span class="sub">85%</span>
              </div>
            </div>
            <div class="skill-item">
              <div class="skill-circle">
                <svg width="140" height="140" viewBox="0 0 140 140">
                  <circle class="skill-dash" cx="70" cy="70" r="65"></circle>
                  <circle class="skill-ring-bg" cx="70" cy="70" r="55"></circle>
                  <circle class="skill-ring c-orange" cx="70" cy="70" r="55" stroke-dasharray="345.5" stroke-dashoffset="103.5"></circle>
                </svg>
                <div class="skill-badge">AI</div>
              </div>
              <div class="skill-label">
                <span class="title">Adobe Illustrator</span>
                <span class="sub">70%</span>
              </div>
            </div>
            <div class="skill-item">
              <div class="skill-circle">
                <svg width="140" height="140" viewBox="0 0 140 140">
                  <circle class="skill-dash" cx="70" cy="70" r="65"></circle>
                  <circle class="skill-ring-bg" cx="70" cy="70" r="55"></circle>
                  <circle class="skill-ring c-yellow" cx="70" cy="70" r="55" stroke-dasharray="345.5" stroke-dashoffset="138.2"></circle>
                </svg>
                <div class="skill-badge">MS</div>
              </div>
              <div class="skill-label">
                <span class="title">Microsoft Office</span>
                <span class="sub">60%</span>
              </div>
            </div>
          </div>
        </div>
        <div class="skill-section">
          <h3>DEVELOPMENT</h3>
          <div class="skill-grid-dev">
            <div class="circle-skill-item">
              <div class="circle-skill-circle">
                <svg width="120" height="120" viewBox="0 0 120 120">
                  <circle class="circle-skill-dash" cx="60" cy="60" r="55"></circle>
                  <circle class="circle-skill-bg" cx="60" cy="60" r="45"></circle>
                  <circle class="circle-skill-ring c-yellow" cx="60" cy="60" r="45" stroke-dasharray="282.7" stroke-dashoffset="70.7"></circle>
                </svg>
                <i class="fa-solid fa-display circle-skill-icon"></i>
              </div>
              <div class="circle-skill-label">Web Designing</div>
            </div>
            <div class="circle-skill-item">
              <div class="circle-skill-circle">
                <svg width="120" height="120" viewBox="0 0 120 120">
                  <circle class="circle-skill-dash" cx="60" cy="60" r="55"></circle>
                  <circle class="circle-skill-bg" cx="60" cy="60" r="45"></circle>
                  <circle class="circle-skill-ring c-yellow" cx="60" cy="60" r="45" stroke-dasharray="282.7" stroke-dashoffset="98.9"></circle>
                </svg>
                <i class="fa-brands fa-html5 circle-skill-icon"></i>
              </div>
              <div class="circle-skill-label">HTML5</div>
            </div>
            <div class="circle-skill-item">
              <div class="circle-skill-circle">
                <svg width="120" height="120" viewBox="0 0 120 120">
                  <circle class="circle-skill-dash" cx="60" cy="60" r="55"></circle>
                  <circle class="circle-skill-bg" cx="60" cy="60" r="45"></circle>
                  <circle class="circle-skill-ring c-yellow" cx="60" cy="60" r="45" stroke-dasharray="282.7" stroke-dashoffset="127.2"></circle>
                </svg>
                <i class="fa-brands fa-wordpress-simple circle-skill-icon"></i>
              </div>
              <div class="circle-skill-label">WordPress</div>
            </div>
            <div class="circle-skill-item">
              <div class="circle-skill-circle">
                <svg width="120" height="120" viewBox="0 0 120 120">
                  <circle class="circle-skill-dash" cx="60" cy="60" r="55"></circle>
                  <circle class="circle-skill-bg" cx="60" cy="60" r="45"></circle>
                  <circle class="circle-skill-ring c-yellow" cx="60" cy="60" r="45" stroke-dasharray="282.7" stroke-dashoffset="141.3"></circle>
                </svg>
                <i class="fa-solid fa-magnifying-glass circle-skill-icon"></i>
              </div>
              <div class="circle-skill-label">SEO</div>
            </div>
          </div>
        </div>
      </div>
      <div class="edu-section">
        <div class="edu-title">education</div>
        <div class="timeline">
          <div class="timeline-item">
            <div class="year">2013</div>
            <div class="degree">University of Illinoisia at Urbana-Myth</div>
            <div class="info">
              Masters of Science in Computer Science <br>
              GPA: 3.67/4.00 <br>
              Dean's List: Fall 2009, Spring 2010 <br>
              Gates Millennium Scholarship
            </div>
          </div>
          <div class="timeline-item">
            <div class="year">2011</div>
            <div class="degree">College of Illinoisia at Urbana-Myth</div>
            <div class="info">
              Bachelor of Science in Computer Science <br>
              GPA: 3.67/4.00 <br>
              Dean's List: Fall 2009, Spring 2010 <br>
              Gates Millennium Scholarship
            </div>
          </div>
          <div class="timeline-item">
            <div class="year">2009</div>
            <div class="degree">HighSchool of Illinois</div>
            <div class="info">
              Graduation in Science <br>
              GPA: 3.67/4.00 <br>
              Dean's List: Fall 2009, Spring 2010 <br>
              Gates Millennium Scholarship
            </div>
          </div>
        </div>
      </div>
    </div>
   <div class="exp-timeline">
    <h2 class="exp-title">experience</h2>

    <div class="exp-cards">
      <div class="exp-card exp-card-1">
        <h3>ABC Corporation</h3>
        <p>Lead Developer<br> Glenview, IL</p>
        <p>This is Photoshop’s version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet.</p>
        <div class="box-col1">
          <span class="exp-date-box">2008-08</span>
          <span class="exp-tag">Jan - Oct</span>
        </div>
      </div>

      <div class="exp-card exp-card-2">
        <h3>Marketing Corporation</h3>
        <p>SEO Analyst<br> Glenview, IL</p>
        <p>This is Photoshop’s version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet.</p>
        <div class="box-col2">
          <span class="exp-date-box">2008-09</span>
          <span class="exp-tag">Oct - Apr</span>
        </div>
      </div>

      <div class="exp-card exp-card-3">
        <h3>Distant Village Solutions</h3>
        <p>Freelance Developer<br> Glenview, IL</p>
        <p>This is Photoshop’s version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet.</p>
        <div class="box-col3">
          <span class="exp-date-box">2009-10</span>
          <span class="exp-tag">Apr - Dec</span>
        </div>
      </div>
    </div>

    <!-- Timeline Bar -->
    <div class="exp-timeline-bar">
      <div class="exp-segment exp-seg1"></div>
      <div class="exp-segment exp-seg2"></div>
      <div class="exp-segment exp-seg3"></div>
    </div>

    <!-- Years -->
    <div class="exp-years">
      <span>2008</span>
      <span>2009</span>
      <span>2010</span>
    </div>

    <!-- Months with ticks -->
    <div class="exp-months">
      <span>jan</span><span>feb</span><span>mar</span><span>apr</span>
      <span>may</span><span>jun</span><span>jul</span><span>aug</span>
      <span>sep</span><span>oct</span><span>nov</span><span>dec</span>
    </div>
  </div>
    <div class="resume-section">
    <!-- Left side -->
    <div class="section-title">activities</div>
    <div class="activities">
      <div class="activity">
        <h3>Wonderland Culture Association</h3>
        <p>Active Member</p>
        <p>August 2009–Present</p>
        <p>Champaign, IL</p>
        <p class="desc">
          This is Photoshop’s version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor.
        </p>
      </div>

      <div class="activity">
        <h3>Wonderland Culture Association</h3>
        <p>Active Member</p>
        <p>August 2009–Present</p>
        <p>Champaign, IL</p>
        <p class="desc">
          This is Photoshop’s version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor.
        </p>
      </div>
    </div>

    <!-- Right side -->
    <div class="section-title">languages</div>
    <div class="languages">
      <div class="language">
        <h4>English</h4>
        <div class="num">5</div>
        <div class="dots">
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot active"></div>
        </div>
        <div class="level">Fluent</div>
      </div>

      <div class="language">
        <h4>Arabic</h4>
        <div class="num">4</div>
        <div class="dots">
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot"></div>
        </div>
        <div class="level">Native</div>
      </div>

      <div class="language">
        <h4>Persian</h4>
        <div class="num">1</div>
        <div class="dots">
          <div class="dot active"></div>
          <div class="dot"></div>
          <div class="dot"></div>
          <div class="dot"></div>
          <div class="dot"></div>
        </div>
        <div class="level">Beginner</div>
      </div>

      <div class="language">
        <h4>Spanish</h4>
        <div class="num">3</div>
        <div class="dots">
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot active"></div>
          <div class="dot"></div>
          <div class="dot"></div>
        </div>
        <div class="level">Good</div>
      </div>
    </div>
  </div>
  </div>
</body>
</html>