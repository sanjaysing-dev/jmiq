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
.top-nav {
    background: #fff;
    border-bottom: 1px solid #e5e5e5;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.top-nav .nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 12px;
    color: #555;
    text-decoration: none;
    position: relative;
    padding: 0.15rem 0.5rem; /* small vertical padding to align with dropdown */
}

.top-nav .nav-item i {
    font-size: 18px;
    margin-bottom: 2px;
}

.top-nav .nav-item.active,
.top-nav .nav-item:hover {
    color: #0073b1; /* LinkedIn blue */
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

/* === NEW: ensure dropdown is treated like other nav items so gap is equal === */
.top-nav > .d-flex > .dropdown {
    /* make dropdown a direct flex child so the parent gap applies evenly */
    display: flex;
    align-items: center;
}

/* Make dropdown behave like nav-item */
.top-nav .dropdown > .nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    font-size: 12px;
    color: #555;
    text-decoration: none;
    padding: 0.15rem 0.5rem;
}

.top-nav .dropdown > .nav-item i {
    font-size: 18px;
    margin-bottom: 2px;
}

/* Match hover/active style */
.top-nav .dropdown > .nav-item.active,
.top-nav .dropdown > .nav-item:hover {
    color: #0073b1;
}

/* ===== MOBILE SLIDE MENU ===== */
.mobile-slide-menu {
  position: fixed;
  top: 0;
  left: 0;
  height: 100%;
  width: 0;
  overflow: hidden;
  z-index: 2000;
  transition: width 0.3s ease;
}

.mobile-slide-menu.active {
  width: 100%;
}

.menu-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.45);
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s;
}

.mobile-slide-menu.active .menu-overlay {
  opacity: 1;
  visibility: visible;
}

.menu-content {
  position: absolute;
  top: 0;
  left: 0;
  background: #fff;
  width: 260px;
  height: 100%;
  transform: translateX(-100%);
  transition: transform 0.3s ease;
  padding: 1.5rem;
  box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.mobile-slide-menu.active .menu-content {
  transform: translateX(0);
}

.menu-header img {
  height: 38px;
}

.menu-header .close-menu {
  background: none;
  border: none;
  font-size: 22px;
  color: #333;
}

.menu-items a {
  display: block;
  padding: 0.75rem 0;
  color: #333;
  font-weight: 500;
  text-decoration: none;
  border-bottom: 1px solid #f0f0f0;
}

.menu-items a:hover {
  color: #0073b1;
}

/* ===== MOBILE MENU WITH DROPDOWNS ===== */
.menu-items a,
.menu-dropdown-toggle {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 0;
  color: #333;
  font-weight: 500;
  text-decoration: none;
  border-bottom: 1px solid #f0f0f0;
  transition: color 0.2s ease;
}

.menu-items a:hover,
.menu-dropdown-toggle:hover {
  color: #0073b1;
}

.menu-dropdown {
  border-bottom: 1px solid #f0f0f0;
}

.dropdown-arrow {
  font-size: 0.9rem;
  transition: transform 0.3s ease;
}

.menu-dropdown.active .dropdown-arrow {
  transform: rotate(180deg);
}

.menu-submenu {
  max-height: 0;
  overflow: hidden;
  background: #f9f9f9;
  transition: max-height 0.3s ease;
  padding-left: 0.8rem;
}

.menu-dropdown.active .menu-submenu {
  max-height: 200px; /* adjust if more submenu items */
}

.menu-submenu a {
  display: flex;
  align-items: center;
  padding: 0.6rem 0;
  font-size: 14px;
  color: #444;
  border-bottom: none;
}

.menu-submenu a:hover {
  color: #0073b1;
}

.logout-btn {
  background: none;
  border: none;
  color: #444;
  padding: 0.6rem 0;
  font-size: 14px;
  text-align: left;
  width: 100%;
  display: flex;
  align-items: center;
}

.logout-btn:hover {
  color: #0073b1;
}

/* Custom Stylish Hamburger Icon */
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


</style>

<nav class="top-nav d-flex justify-content-between align-items-center px-4 py-2 shadow-sm">
    <!-- Company Logo -->
    <div class="logo">
        <a href="{{url('/')}}">
            <img
                src="{{ (setting('dark_logo') && @is_file_exists(setting('dark_logo')['original_image']) ? get_media(setting('dark_logo')['original_image']) : get_media('images/default/logo/logo-green-black.png')) }}"
                alt="logo">
        </a>
    </div>

    <!-- Hamburger Icon -->
    <button class="hamburger d-lg-none" id="mobileMenuBtn" aria-label="Open Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <!-- Desktop Menu -->
    <div class="d-none d-lg-flex align-items-center gap-4">
        <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Home</span>
        </a>

        <div class="dropdown">
            <a href="#" class="nav-item dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-id-card"></i><span>Resume</span>
            </a>
            <ul class="dropdown-menu">
                <li>
                    @if(isset($checktempltehistory->id))
                    <a class="dropdown-item" href="{{ url('resume-view/' . $checktempltehistory->template_type) }}" target="_blank">
                        <i class="fas fa-user me-2"></i> My Resume
                    </a>
                    @else
                    <a class="dropdown-item" href="{{ url('resume-view/template2') }}" target="_blank">
                        <i class="fas fa-user me-2"></i> My Resume
                    </a>
                    @endif
                </li>
                <li><a class="dropdown-item" href="{{ url('resume-template') }}"><i class="fas fa-th-large me-2"></i> All Template Resume</a></li>
            </ul>
        </div>

        @if($hasSubscription360)
        <a href="{{ url('skill-development') }}" class="nav-item">
            <i class="fas fa-chalkboard-teacher"></i><span>Career 360</span>
        </a>
        @else
        <a href="{{ route('course.details','career-360') }}" class="nav-item">
            <i class="fas fa-chalkboard-teacher"></i><span>Career 360</span>
        </a>
        @endif

        <a href="{{ url('all-jobs-list') }}" class="nav-item"><i class="fas fa-briefcase"></i><span>Jobs & Interviews</span></a>
        <a href="{{ route('all-course-info') }}" class="nav-item"><i class="fas fa-book-open"></i><span>Courses & Products</span></a>

        @php $unread = getUnreadNotificationsCount(); @endphp
        <a href="{{ url('jobseeker-notifications') }}" class="nav-item position-relative">
            <i class="fas fa-bell"></i><span>Notifications</span>
            @if($unread > 0)<span class="badge">{{ $unread }}</span>@endif
        </a>

        <div class="dropdown">
            <a href="#" class="dropdown-toggle nav-item d-flex align-items-center" data-bs-toggle="dropdown">
                <img src="{{ getFileLink('40x40', Auth()->user()->images) }}" class="rounded-circle" width="30" height="30">
                <span>Me</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('edit.profile') }}">Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('my-profile') }}">Dashboard</a></li>
                <li>
                    <form method="POST" action="{{ route('student.logout') }}">@csrf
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
            <a href="{{ url('/dashboard') }}"> Home</a>

            <!-- Resume dropdown -->
            <div class="menu-dropdown">
                <a href="#" class="menu-dropdown-toggle">
                    Resume
                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                </a>
                <div class="menu-submenu">
                    @if(isset($checktempltehistory->id))
                    <a href="{{ url('resume-view/' . $checktempltehistory->template_type) }}" target="_blank">
                        My Resume
                    </a>
                    @else
                    <a href="{{ url('resume-view/template2') }}" target="_blank">
                        My Resume
                    </a>
                    @endif
                    <a href="{{ url('resume-template') }}">
                        All Template Resume
                    </a>
                </div>
            </div>

            @if($hasSubscription360)
            <a href="{{ url('skill-development') }}"> Career 360</a>
            @else
            <a href="{{ route('course.details','career-360') }}">Career 360</a>
            @endif

            <a href="{{ url('all-jobs-list') }}">Jobs & Interviews</a>
            <a href="{{ route('all-course-info') }}">Courses & Products</a>

            @php $unread = getUnreadNotificationsCount(); @endphp
            <a href="{{ url('jobseeker-notifications') }}" class="position-relative">
                Notifications
                @if($unread > 0)
                <span class="badge">{{ $unread }}</span>
                @endif
            </a>

            <!-- Me dropdown -->
            <div class="menu-dropdown">
                <a href="#" class="menu-dropdown-toggle">
                    Me
                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                </a>
                <div class="menu-submenu">
                    <a href="{{ route('edit.profile') }}">Edit Profile</a>
                    <a href="{{ route('my-profile') }}">Dashboard</a>
                    <form method="POST" action="{{ route('student.logout') }}">@csrf
                        <button class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", () => {
  const navItems = Array.from(document.querySelectorAll('.top-nav .nav-item'));
  const dropdownMenuItems = Array.from(document.querySelectorAll('.top-nav .dropdown-menu .dropdown-item'));

  const normalizePath = (href) => {
    if (!href) return null;
    href = href.trim();
    if (href === '#' || href.toLowerCase().startsWith('javascript:')) return null;
    try {
      const u = new URL(href, location.origin);
      return (u.pathname || '/').replace(/\/+$/, '') || '/';
    } catch (e) {
      return null;
    }
  };

  const clearActive = () => navItems.forEach(i => i.classList.remove('active'));
  const setActiveElement = (el) => { if (!el) return; clearActive(); el.classList.add('active'); };

  const currentPath = (location.pathname || '/').replace(/\/+$/, '') || '/';
  let activated = false;

  // Hierarchy rules (prefix matching)
  const hierarchyRules = [
    {
      label: "Career 360",
      prefixes: [
        "/career-360",
        "/job-application",
        "/skill-development",
        "/skill-development-details",
        "/career-language-training",
        "/assigned-test",
      ]
    },
    {
      label: "Resume",
      prefixes: [
        "/resume-template",
        "/resume-view",
        "/resume-download",
        "/preview-resume",
        "/edit-resume",
        "/update-resume",
        "/add-student-profile",
        "/resume/upload"
      ]
    },
     {
      label: "Notifications",
      prefixes: ["/jobseeker-notifications"]
    },
    {
      label: "Jobs & Interviews",
      prefixes: [
        "/all-jobs",
        "/all-jobs-list",
        "/jobs",
        "/user-interview",
        "/interview-test",
        "/join-interview"
      ]
    },
    {
      label: "Courses & Products",
      prefixes: [
        "/courses",
        "/all-course-info",
        "/category",
        "/course",
        "/my-course",
        "/my-quiz"
      ]
    },
   
    {
      label: "Home",
      prefixes: ["/dashboard", "/"]
    },
    {
      label: "Me",
      prefixes: [
        "/my-profile",
        "/edit-profile",
        "/profile",
        "/setting",
        "/wallet",
        "/student-support",
        "/notification",
        "/dashboard"
      ]
    }
  ];

  // Match against rules
  hierarchyRules.forEach(rule => {
    if (activated) return;
    const match = rule.prefixes.some(p => currentPath.startsWith(p));
    if (match) {
      const item = navItems.find(i => i.querySelector("span")?.textContent.trim() === rule.label);
      if (item) {
        setActiveElement(item);
        activated = true;
      }
    }
  });

  // If nothing matches → clear all active
  if (!activated) clearActive();

  // Click listeners to store active state
  navItems.forEach(item => {
    const href = item.getAttribute('href');
    const isToggle = item.classList.contains('dropdown-toggle') || item.dataset.bsToggle || href === '#' || !href;
    if (!isToggle) {
      item.addEventListener('click', () => {
        const path = normalizePath(href);
        if (path) localStorage.setItem('activeNav', path);
        setActiveElement(item);
      });
    }
  });

  dropdownMenuItems.forEach(mi => {
    mi.addEventListener('click', () => {
      const parentToggle = mi.closest('.dropdown')?.querySelector('.nav-item');
      if (parentToggle) setActiveElement(parentToggle);
      dropdownMenuItems.forEach(it => it.classList.remove('active'));
      mi.classList.add('active');
      const path = normalizePath(mi.getAttribute('href'));
      if (path) localStorage.setItem('activeNav', path);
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
