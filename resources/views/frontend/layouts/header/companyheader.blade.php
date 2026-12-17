  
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
    padding: 0.15rem 1rem;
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
    /* padding: 0.15rem 0.5rem; */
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

    <!-- Menu Items on Right -->
    <div class="d-flex align-items-center">
        <a href="{{ url('company/dashboard') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>

        <!-- "Me" Dropdown: note we keep the dropdown as a direct child so gap spacing matches -->
        <div class="dropdown">
    <a href="#" class="dropdown-toggle nav-item d-flex align-items-center" 
       data-bs-toggle="dropdown" aria-expanded="false">
        <img src="{{ getFileLink('40x40', Auth()->user()->images) }}" 
             class="rounded-circle" width="30" height="30" alt="profile">
        <span>Me</span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="dropdown-item" href="javascript:void(0)"
                   onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="las la-sign-out-alt"></i>
                    <span>{{ __('sign_out') }}</span>
                </a>
            </form>
        </li>
    </ul>
</div>

    </div>
</nav>
<!-- Bootstrap 5 JS bundle (includes Popper) -->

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