<!-- Top Navigation (icons updated only; Home unchanged) -->
 <?php
    
    $mid =  App\Models\Course::where('title', 'Achieve 360°')->first();
    $hasSubscription = false;
if ($mid) {
    $hasSubscription = hasActiveCourseAccess($mid->id);
}


        $mid360 =  App\Models\Course::where('title', 'Career 360')->first();
    $hasSubscription360 = false;
if($mid360) {
    $hasSubscription360 = hasActiveCourseAccess($mid360->id);
}   

 $checktempltehistory = App\Models\Checkusertemplatehistory::where('user_id', auth()->id())
                     ->orderBy('id', 'desc')
                        ->first();
    
?>
<style>
<style>
.top-nav {
    background: #fff;
    border-bottom: 1px solid #e5e5e5;
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Desktop nav items */
.top-nav .nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 12px;
    color: #555;
    text-decoration: none;
    position: relative;
    padding: 0.15rem 0.5rem;
}

.top-nav .nav-item i {
    font-size: 18px;
    margin-bottom: 2px;
}

.top-nav .nav-item.active,
.top-nav .nav-item:hover {
    color: #0073b1;
}

.top-nav .nav-item .badge {
    position: absolute;
    top: -2px;
    right: -10px;
    background: red;
    color: white;
    font-size: 11px;
    border-radius: 50%;
    padding: 2px 6px;
}

.top-nav .logo img {
    height: 36px;
}

/* Desktop dropdown alignment fix */
.top-nav > .d-flex > .dropdown {
    display: flex;
    align-items: center;
}

.top-nav .dropdown > .nav-item {
    flex-direction: column;
    align-items: center;
}

/* ================= MOBILE FIXES ================= */
@media (max-width: 991px) {

    /* ✅ Hide Desktop Nav Full */
    .top-nav .d-lg-flex {
        display: none !important;
    }

    /* ✅ Remove Icons on Mobile completely */
    .top-nav .nav-item i {
        display: none !important;
    }

    .top-nav .nav-item {
        flex-direction: row !important;
        font-size: 13px !important;
        gap: 6px;
        padding: 0.3rem 0.4rem;
    }

    /* ✅ Logo inside slide menu only one time */
    .mobile-slide-menu .logo {
        display: none !important;
    }

    /* ✅ Left Slide Menu animation */
    .mobile-slide-menu {
        left: 0;
        right: auto;
        width: 100%;
        pointer-events: none;
    }

    .mobile-slide-menu.active {
        pointer-events: auto;
    }

    .menu-content {
        left: -100%;
        right: auto;
        width: 270px;
        max-width: 85%;
        transition: 0.3s ease-in-out;
        height: 100%;
        padding: 15px;
    }

    .mobile-slide-menu.active .menu-content {
        left: 0; /* ✅ Slide in from left */
    }

    /* ✅ Close Button Align */
    .menu-header .close-menu {
        border: none;
        background: transparent;
        font-size: 23px;
        margin-left: auto;
        color: #000;
    }
}

/* ================= MOBILE SLIDE MENU COMMON ================= */
.mobile-slide-menu {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;  /* ✅ No interaction when closed */
    opacity: 0;            /* ✅ Completely hidden */
    transition: opacity .3s ease;
    z-index: 1500;
}

/* ✅ Only visible when active */
.mobile-slide-menu.active {
    pointer-events: auto;
    opacity: 1;
}

.menu-overlay {
    opacity: 0;
    transition: opacity .3s ease;
}

/* ✅ Overlay visible only when menu active */
.mobile-slide-menu.active .menu-overlay {
    opacity: 1;
}

.menu-overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.25);
    opacity: 1;
    z-index: 100;
}

.menu-content {
    position: absolute;
    top: 0;
    background: #fff;
    z-index: 200;
    height: 100%;
}

.menu-items a,
.menu-dropdown-toggle {
  display: flex;
  justify-content: space-between;
  padding: 0.75rem 0;
  color: #333;
  text-decoration: none;
  border-bottom: 1px solid #eee;
}

.menu-dropdown.active .dropdown-arrow {
  transform: rotate(180deg);
}

/* Submenu */
.menu-submenu {
  max-height: 0;
  overflow: hidden;
  background: #f9f9f9;
  transition: max-height 0.3s ease;
  padding-left: 0.9rem;
}

.menu-dropdown.active .menu-submenu {
  max-height: 200px;
}

.logout-btn {
  width: 100%;
  background: none;
  border: none;
  text-align: left;
  padding: 0.7rem 0;
  color: #333;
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
.hamburger span {
    background: #fff !important;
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
</style>

<nav class="top-nav d-flex justify-content-between align-items-center px-4 py-2 shadow-sm">
    
    <!-- Company Logo on Left -->
    <div class="logo">
        <a href="{{url('/')}}">
            <img
                src="{{ (setting('dark_logo') && @is_file_exists(setting('dark_logo')['original_image']) ? get_media(setting('dark_logo')['original_image']) : get_media('images/default/logo/logo-green-black.png')) }}"
                alt="logo">
        </a>
    </div>

    <button class="hamburger d-lg-none" id="mobileMenuBtn" aria-label="Open Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <!-- Desktop Menu -->
    <div class="d-none d-lg-flex align-items-center gap-4">
        <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>


        <a href="{{route('student.upcoming-classes')}}" class="nav-item">
            <i class="fas fa-book-open"></i>
            <span>Upcoming  Classes</span>
        </a>
       
        @if($hasSubscription)
        <a href="{{ url('prerecord-lecture') }}" class="nav-item">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Achieve 360</span>
        </a>
        @else
         <a href="{{ route('course.details','achieve-360') }}" class="nav-item">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Achieve 360</span>
        </a>
      @endif

        <a href="{{ route('all-course-info') }}" class="nav-item">
            <i class="fas fa-briefcase"></i>
            <span>Products</span>
        </a>

        <a href="{{ url('student-notifications') }}" class="nav-item position-relative">
            <i class="fas fa-bell"></i>
            <span>Notifications</span>
        </a>

        <a href="{{ route('student-support') }}" class="nav-item">
            <i class="fas fa-briefcase"></i>
            <span>Support</span>
        </a>

        <!-- "Me" Dropdown: note we keep the dropdown as a direct child so gap spacing matches -->
        <div class="dropdown">
            <a href="#" class="dropdown-toggle nav-item d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ getFileLink('40x40', Auth()->user()->images) }}" class="rounded-circle" width="30" height="30" alt="profile">
                <span>Me</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('edit.profile') }}">Profile</a></li>
                  <li><a class="dropdown-item" href="{{ route('my-profile') }}">Dashboard</a></li>
                <li>
                    <form method="POST" action="{{ route('student.logout') }}">
                        @csrf
                        <button class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ====== MOBILE SLIDE MENU ====== -->
<!-- ====== MOBILE SLIDE MENU ====== -->
<div class="mobile-slide-menu" id="mobileSlideMenu">
    <div class="menu-overlay"></div>
    <div class="menu-content">
        <!-- Header -->
        <div class="menu-header d-flex justify-content-between align-items-center">
            <a href="{{url('/')}}">
                <img
                    src="{{ (setting('dark_logo') && @is_file_exists(setting('dark_logo')['original_image']) ? get_media(setting('dark_logo')['original_image']) : get_media('images/default/logo/logo-green-black.png')) }}"
                    alt="logo" height="40">
            </a>
            <button class="close-menu" aria-label="Close Menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Menu Items -->
        <div class="menu-items mt-4">
            <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
            <span>Home</span>
        </a>


        <a href="{{route('student.upcoming-classes')}}" class="nav-item">
            <span>Upcoming  Classes</span>
        </a>
       
        @if($hasSubscription)
        <a href="{{ url('prerecord-lecture') }}" class="nav-item">
            <span>Achieve 360</span>
        </a>
        @else
         <a href="{{ route('course.details','achieve-360') }}" class="nav-item">
            <span>Achieve 360</span>
        </a>
      @endif

        <a href="{{ route('all-course-info') }}" class="nav-item">
            <span>Products</span>
        </a>

        <a href="{{ url('student-notifications') }}" class="nav-item position-relative">
            <span>Notifications</span>
        </a>

        <a href="{{ route('student-support') }}" class="nav-item">
            <span>Support</span>
        </a>

        <!-- "Me" Dropdown: note we keep the dropdown as a direct child so gap spacing matches -->
        <div class="dropdown">
            <a href="#" class="dropdown-toggle nav-item d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                <span>Me</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('edit.profile') }}">Profile</a></li>
                  <li><a class="dropdown-item" href="{{ route('my-profile') }}">Dashboard</a></li>
                <li>
                    <form method="POST" action="{{ route('student.logout') }}">
                        @csrf
                        <button class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
        </div>
    </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const navItems = document.querySelectorAll(".top-nav .nav-item");

    // Load saved active item from localStorage (if any)
    const savedActive = localStorage.getItem("activeNav");
    if (savedActive) {
      navItems.forEach(item => {
        if (item.getAttribute("href") === savedActive) {
          item.classList.add("active");
        } else {
          item.classList.remove("active");
        }
      });
    }

    // Handle click on nav items
    navItems.forEach(item => {
      item.addEventListener("click", function () {
        navItems.forEach(i => i.classList.remove("active"));
        this.classList.add("active");

        // Save clicked link to localStorage
        if (this.getAttribute("href")) {
          localStorage.setItem("activeNav", this.getAttribute("href"));
        }
      });
    });
  });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const menuBtn = document.getElementById("mobileMenuBtn");
  const slideMenu = document.getElementById("mobileSlideMenu");
  const overlay = slideMenu.querySelector(".menu-overlay");
  const closeBtn = slideMenu.querySelector(".close-menu");
  const dropdownToggles = slideMenu.querySelectorAll(".menu-dropdown-toggle");

  // open/close full menu
  const toggleMenu = (show) => slideMenu.classList.toggle("active", show);
  menuBtn.addEventListener("click", () => toggleMenu(true));
  closeBtn.addEventListener("click", () => toggleMenu(false));
  overlay.addEventListener("click", () => toggleMenu(false));

  // dropdown submenus toggle
  dropdownToggles.forEach(toggle => {
    toggle.addEventListener("click", (e) => {
      e.preventDefault();
      const parent = toggle.closest(".menu-dropdown");
      parent.classList.toggle("active");

      // optional: close others when one opens
      dropdownToggles.forEach(t => {
        if (t !== toggle) t.closest(".menu-dropdown").classList.remove("active");
      });
    });
  });
});
</script>