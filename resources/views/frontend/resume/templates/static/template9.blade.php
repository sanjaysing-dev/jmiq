<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resume Design</title>
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template9.style.css') }}?v={{ setting('current_version') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/resume/templates/style/template9.all.min.css') }}">

</head>
<body>
  <div class="resume-container">
    <!-- Top Row -->
    <div class="top-row">
      <!-- Left Column -->
      <div class="left-column">
        <div class="name-block">
        <h1><span>SARAH</span><br>EZKEBAN</h1>
        </div>
        <p class="designation">GRAPHIC DESIGNER</p>

        <!-- About -->
        <div class="section">
          <h2><i class="fas fa-user-circle"></i> ABOUT US</h2>
          <p style="text-align: justify;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
        </div>

        <!-- Experience -->
        <div class="section">
          <h2><i class="fas fa-briefcase"></i> MY EXPERIENCES</h2>
          <div class="experience">
            <h3>Borcelle Studio <span>2015 - 2018</span></h3>
            <p>Graphic Designer</p>
            <p style="text-align: justify;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
          </div>
          <div class="experience">
            <h3>Faucipt Company <span>2012 - 2015</span></h3>
            <p>Graphic Designer</p>
            <p style="text-align: justify;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
          </div>
        </div>

        <!-- Footer Contact -->
        
      </div>

      <!-- Right Column -->
      <div class="right-column">
        <div class="profile-box">
          <img src="{{public_asset('public/images/resume/temp-11.png')}}" alt="Profile">

        </div>

        <!-- Skills -->
        <div class="section skills">
          <h2><i class="fas fa-star"></i> MY SKILLS</h2>
          
          <p>Description</p>
          <div class="line-skill"><div style="width:75%"></div></div>
          
          <p>Description</p>
          <div class="line-skill"><div style="width:70%"></div></div>

          <p>Description</p>
          <div class="line-skill"><div style="width:60%"></div></div>

          <!-- Circle Skills -->
          <div class="circle-skills">
            <div class="circle-item">
              <div class="circle" style="--percent: 75;">
                <span>75%</span>
              </div>
              <p>Description</p>
            </div>
            <div class="circle-item">
              <div class="circle" style="--percent: 70;">
                <span>70%</span>
              </div>
              <p>Description</p>
            </div>
            <div class="circle-item">
              <div class="circle" style="--percent: 60;">
                <span>60%</span>
              </div>
              <p>Description</p>
            </div>
            <div class="circle-item">
              <div class="circle" style="--percent: 80;">
                <span>80%</span>
              </div>
              <p>Description</p>
            </div>
            <div class="circle-item">
              <div class="circle" style="--percent: 50;">
                <span>50%</span>
              </div>
              <p>Description</p>
            </div>
            <div class="circle-item">
              <div class="circle" style="--percent: 90;">
                <span>90%</span>
              </div>
              <p>Description</p>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Full Width Education Section -->
    <div class="education">
      <h2><i class="fas fa-graduation-cap"></i> MY EDUCATION</h2>
      <div class="education-list">
        <div class="edu">
          <h3>International School <span>2015 - 2018</span></h3>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
        </div>
        <div class="edu">
          <h3>International School <span>2015 - 2018</span></h3>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
        </div>
      </div>
    </div>

    <!-- Contact Bar -->
    <div class="contact-bar">
      <div class="contact-item">
        <i class="fas fa-envelope"></i> mail@address.com
      </div>
      <div class="contact-item">
        <i class="fas fa-globe"></i> yourwebsite.com
      </div>
      <div class="contact-item">
        <i class="fas fa-phone"></i> +123 456 7890
      </div>
    </div>
  </div>
</body>
</html>
