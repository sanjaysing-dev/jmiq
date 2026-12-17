<!-- ===== Resume Header ===== -->
<style>
/* Top blue bar */
.resume-header .topbar {
  background: #004aad;
  color: #fff;
  font-size: 13px;
  height: 32px;
  display: flex;
  align-items: center;
}
.resume-header .topbar .contact-info {
  list-style: none; margin: 0; padding: 0;
}
.resume-header .topbar .contact-info li {
  display: inline-flex; align-items: center; gap: 6px;
}

/* White header */
.resume-header .main-header {
  background: #fff;
  border-bottom: 4px solid #0073e6;
  height: 60px;
  display: flex; align-items: center;
  padding: 10px 0 21px 0;
}
.resume-header .logo h2 {
  font-size: 18px;
  font-weight: bold;
  color: #000;
  margin: 1px;
}
.resume-header .logo span {
  font-size: 14px;
  font-weight: normal;
}
.resume-header .logo img {
  height: 28px;
  vertical-align: middle;
  margin-left: 27px;
}

/* Nav menu */
.resume-header .resume-nav ul { list-style: none; margin: 0; padding: 0; }
.resume-header .resume-nav a {
  text-decoration: none; font-weight: 600; color: #333;
  padding: 4px 6px; font-size: 14px; display: inline-block;
}
.resume-header .resume-nav a.active,
.resume-header .resume-nav a:hover {
  color: #004aad; border-bottom: 2px solid #004aad;
}

/* User dropdown */
.resume-header .user {
  font-size: 13px; color: #333;
  display: flex; align-items: center; gap: 6px;
  position: relative; cursor: pointer;
}
.resume-header .user img { border: 1px solid #ddd; border-radius: 50%; width: 26px; height: 26px; }
.resume-header .user .dropdown-menu {
  position: absolute; top: 110%; right: 0; min-width: 150px;
  background: #fff; border: 1px solid #ddd; border-radius: 6px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  display: none; flex-direction: column; z-index: 1000;
}
.resume-header .user.open .dropdown-menu { display: flex; }
.resume-header .user .dropdown-menu a,
.resume-header .user .dropdown-menu button {
  padding: 8px 12px; font-size: 14px; color: #333;
  text-align: left; border: none; background: transparent;
}
.resume-header .user .dropdown-menu a:hover,
.resume-header .user .dropdown-menu button:hover {
  background: #f5f5f5; color: #004aad;
}
i.fa.fa-phone.fa-flip-horizontal {
    transform: rotate(95deg) !important;
}
a._logo:hover {
    color: #000 !important;
}
</style>

<div class="resume-header">

  <!-- Top Blue Bar -->
  <div class="topbar">
    <div class="container d-flex justify-content-end align-items-center">
      <ul class="contact-info d-flex gap-4 mb-0">
        <li><i class="fa fa-envelope"></i> contact@justmyiq.com</li>
        <li><i class="fab fa-whatsapp"></i> | <i class="fa fa-phone fa-flip-horizontal"></i> +91 7497079050</li>
      </ul>
    </div>
  </div>

  <!-- Main White Header -->
  <div class="main-header">
    <div class="container d-flex justify-content-between align-items-center">

      <!-- Left: Text + Logo -->
       <a href="{{ route('my-profile') }}">
      <div class="logo">
        <h2>
          <a href="{{ url('/dashboard') }}" class="_logo">Resume <span>by</span><br>
          @if(config('app.demo_mode'))
            @php
              $logo        = isHome() ? get_media('images/default/logo/'.setting('theme_color').'/logo-white-text.png')
                                      : get_media('images/default/logo/'.setting('theme_color').'/logo-black-text.png');
            @endphp
            <img src="{{ $logo }}" alt="logo">
          @else
            <img src="{{ (setting('dark_logo') && @is_file_exists(setting('dark_logo')['original_image'])
                          ? get_media(setting('dark_logo')['original_image'])
                          : get_media('images/default/logo/logo-green-black.png')) }}" alt="logo">
          @endif
          </a>
        </h2>
      </div>
     </a>
      <!-- Center: Dynamic Menu -->
      <nav class="resume-nav">
        <ul class="d-flex gap-4 mb-0">
          <li><a href="#home" class="active">Home</a></li>
           @if(isset($headerMenuItems))
          @foreach($headerMenuItems as $id => $label)
            <li><a href="#{{ $id }}">{{ $label }}</a></li>
          @endforeach
          @endif
        </ul>
      </nav>

      <!-- Right: User -->
      <div class="user" id="userDropdown">
        <i class="fas fa-lock"></i>
        @if(auth()->check())
          <img src="{{ getFileLink('40x40', Auth()->user()->images) }}" alt="user">
          <span class="fw-semibold">{{ Auth()->user()->first_name }}</span>
        <div class="dropdown-menu">
          <a href="{{ route('my-profile') }}">Dashboard</a>
          <form method="POST" action="{{ route('student.logout') }}">
            @csrf
            <button type="submit">Logout</button>
          </form>
        </div>
        @endif

      </div>

    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const user = document.getElementById("userDropdown");
  user.addEventListener("click", function (e) {
    e.stopPropagation();
    this.classList.toggle("open");
  });
  document.addEventListener("click", function () {
    user.classList.remove("open");
  });
});
</script>
