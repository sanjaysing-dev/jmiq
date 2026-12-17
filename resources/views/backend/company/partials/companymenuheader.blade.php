<style>
.top-nav {
    background: #3f52e3;
    color: #fff;
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Desktop items */
.top-nav .nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 12px;
    color: #fff;
    text-decoration: none;
}

.top-nav .nav-item i {
    font-size: 18px;
    margin-bottom: 2px;
}

.top-nav .nav-item.active,
.top-nav .nav-item:hover {
    color: #b4cceb;
}

.top-nav .logo img {
    height: 38px;
}

/* HIDE HAMBURGER ON DESKTOP */
.hamburger {
    display: none;
}

/* ================= MOBILE SLIDE MENU ================= */
@media (max-width: 991px) {
    .d-lg-flex {
        display: none !important;
    }

    .hamburger {
  width: 28px;
  height: 22px;
  position: relative;
  border: none;
  background: none;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 0;
  z-index: 1100;
}

.hamburger span {
  display: block;
  height: 3px;
  border-radius: 3px;
  background: #000; /* color of lines */
  transition: all 0.3s ease;

}

/* make each line different width */
.hamburger span:nth-child(1) {
  width: 100%;
}
.hamburger span:nth-child(2) {
  width: 75%;
}
.hamburger span:nth-child(3) {
  width: 50%;
}

/* On hover - slight animation */
.hamburger:hover span:nth-child(2) {
  width: 90%;
}
.hamburger:hover span:nth-child(3) {
  width: 65%;
}

/* When menu is active - transform into X (optional) */
.hamburger.active span:nth-child(1) {
  transform: translateY(9px) rotate(45deg);
  width: 100%;
}
.hamburger.active span:nth-child(2) {
  opacity: 0;
}
.hamburger.active span:nth-child(3) {
  transform: translateY(-9px) rotate(-45deg);
  width: 100%;
}
.hamburger span {
    background: #fff !important;
}


    .top-nav .nav-item i {
        display: none !important; /* Remove icons in mobile */
    }
}

.mobile-slide-menu {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    opacity: 0;
    transition: opacity .3s ease;
    z-index: 1500;
}
.mobile-slide-menu.active {
    pointer-events: auto;
    opacity: 1;
}
.menu-overlay {
    background: rgba(0,0,0,0.35);
    position: absolute;
    width: 100%;
    height: 100%;
    z-index: 100;
}
.menu-content {
    background: #fff;
    width: 260px;
    max-width: 85%;
    height: 100%;
    position: absolute;
    left: -100%;
    top: 0;
    z-index: 200;
    transition: .3s ease;
    padding: 15px;
}
.mobile-slide-menu.active .menu-content {
    left: 0;
}
.menu-items a {
    display: block;
    padding: 0.8rem 0;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #eee;
}
.close-menu {
    background: none;
    border: none;
    font-size: 22px;
}

.menu-dropdown.active .menu-submenu {
    max-height: 200px;
}
.menu-submenu {
    max-height: 0;
    overflow: hidden;
    transition: .3s ease;
    padding-left: 12px;
    background: #f8f8f8;
}
.dropdown-toggle::after{
    display: none !important;
}
</style>


<nav class="top-nav d-flex justify-content-between align-items-center px-4 py-2 shadow-sm">

    <div class="logo">
        <a href="{{ route('company.dashboard') }}">
            <img src="{{ asset('public/logo.png') }}" alt="Logo">
        </a>
    </div>

    <!-- Mobile Toggle -->
    <button class="hamburger d-lg-none" id="mobileMenuBtn">
        <span></span><span></span><span></span>
    </button>

    <!-- Desktop Navigation -->
    <div class="d-none d-lg-flex align-items-center gap-4">

        <a href="{{ route('company.dashboard') }}" class="nav-item {{ request()->is('company/dashboard') ? 'active' : '' }}">
            <i class="las la-tachometer-alt"></i><span>Dashboard</span>
        </a>

        <div class="dropdown">
            <a href="#" class="nav-item dropdown-toggle" data-bs-toggle="dropdown">
                <i class="las la-user-tie"></i><span>Job Management</span>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('company.jobs.index') }}">Job List</a></li>
                <li><a class="dropdown-item" href="{{ route('company.job-applications') }}">Job Applied List</a></li>
            </ul>
        </div>

        <div class="dropdown">
            <a href="#" class="nav-item dropdown-toggle" data-bs-toggle="dropdown">
                <i class="las la-book"></i><span>Quiz Management</span>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('company.quiz.index') }}">Quiz List</a></li>
                <li><a class="dropdown-item" href="{{ route('company.invitation') }}">Quiz Invitation</a></li>
            </ul>
        </div>

        <a href="{{ route('company.dotest.index') }}" class="nav-item {{ request()->is('company/dotest*') ? 'active' : '' }}">
            <i class="las la-pen"></i><span>Do Test</span>
        </a>
        @php
            $currentUrl = url()->current();
            $education = auth()->user()->education ?? null;
            $showTutorialLink = in_array($currentUrl, [url('/company/dotest')]);
        @endphp

        @if ($showTutorialLink)
        <a href="javascript:void(0)" id="startTutorialCompany" class="view-tutorials-link nav-item">
            <i class="las la-sticky-note"></i><span>View Tutorials </span>
        </a>
        @endif

        <div class="dropdown">
            <a href="#" class="dropdown-toggle nav-item d-flex align-items-center" data-bs-toggle="dropdown">
                <img src="{{ getFileLink('40x40', Auth()->user()->images) }}" class="rounded-circle" width="30" height="30">
                <span>{{ Auth()->user()->first_name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('company.edit-profile') }}">Profile</a></li>
                <li><form method="POST" action="{{ route('logout') }}"> @csrf <button class="dropdown-item">Logout</button></form></li>
            </ul>
        </div>

    </div>
</nav>


<!-- ✅ MOBILE SLIDE MENU -->
<div class="mobile-slide-menu" id="mobileSlideMenu">
    <div class="menu-overlay"></div>
    <div class="menu-content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <img src="{{ asset('public/logo.png') }}" height="40">
            <button class="close-menu"><i class="fas fa-times"></i></button>
        </div>

        <div class="menu-items">

            <a href="{{ route('company.dashboard') }}">Dashboard</a>

            <div class="menu-dropdown">
                <a href="#" class="menu-dropdown-toggle">
                    Job Management <i class="fas fa-chevron-down dropdown-arrow"></i>
                </a>
                <div class="menu-submenu">
                    <a href="{{ route('company.jobs.index') }}">Job List</a>
                    <a href="{{ route('company.job-applications') }}">Job Applied List</a>
                </div>
            </div>

            <div class="menu-dropdown">
                <a href="#" class="menu-dropdown-toggle">
                    Quiz Management <i class="fas fa-chevron-down dropdown-arrow"></i>
                </a>
                <div class="menu-submenu">
                    <a href="{{ route('company.quiz.index') }}">Quiz List</a>
                    <a href="{{ route('company.invitation') }}">Quiz Invitation</a>
                </div>
            </div>

            <a href="{{ route('company.dotest.index') }}">Do Test</a>

            <a href="{{ route('company.edit-profile') }}">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf <a class="logout-btn">Logout</a>
            </form>

        </div>

    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", () => {
    const menu = document.getElementById("mobileSlideMenu");
    document.getElementById("mobileMenuBtn").onclick = () => menu.classList.add("active");
    menu.querySelector(".close-menu").onclick = () => menu.classList.remove("active");
    menu.querySelector(".menu-overlay").onclick = () => menu.classList.remove("active");

    document.querySelectorAll(".menu-dropdown-toggle").forEach(toggle => {
        toggle.addEventListener("click", e => {
            e.preventDefault();
            toggle.parentElement.classList.toggle("active");
        });
    });
});
</script>
