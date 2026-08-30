<style>
/* 1. Styling Icon Toggler */
.navbar-toggler,
.navbar-toggler .icon-menu {
    color: #fff !important;
}
.navbar .icon-menu:before,
.navbar .icon-menu:after {
    color: #fff !important;
}
.navbar-toggler:hover,
.navbar-toggler:focus {
    color: #fff !important;
    opacity: .85;
}

/* 2. Solusi Off-Frame / Terpotong */
.navbar-menu-wrapper {
    overflow: visible !important; /* Mencegah dropdown terpotong frame navbar */
}
.nav-item.dropdown {
    position: relative !important;
}
.navbar-dropdown {
    top: 100% !important;
    right: 0 !important;
    left: auto !important;
    margin-top: 0.5rem !important;
    z-index: 9999 !important; /* Memastikan dropdown di atas elemen lain */
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    border-radius: 8px;
    border: none;
}
</style>

<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    {{-- LOGO --}}
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="{{ route('admin.dashboard') }}">
            <strong>PAVINGBALAP</strong>
        </a>
        <a class="navbar-brand brand-logo-mini" href="{{ route('admin.dashboard') }}">
            <strong>PB</strong>
        </a>
    </div>

    {{-- NAVBAR RIGHT MENU --}}
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-between">
        {{-- Toggle Desktop Sidebar --}}
        <button class="navbar-toggler align-self-center" type="button" data-toggle="minimize" data-bs-toggle="minimize">
            <span class="icon-menu"></span>
        </button>

        {{-- Right Items (User Profile Dropdown) --}}
        <ul class="navbar-nav navbar-nav-right ms-auto ml-auto d-flex align-items-center">
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown" data-toggle="dropdown" id="profileDropdown" aria-expanded="false">
                    <span class="nav-profile-name text-white font-weight-medium me-2 mr-2">
                        {{ Auth::user()->name ?? 'Admin' }}
                    </span>
                    <i class="mdi mdi-menu-down text-white"></i>
                </a>
                
                {{-- Dropdown Menu (Menggunakan dropdown-menu-end & dropdown-menu-right untuk kompatibilitas BS4/BS5) --}}
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                    {{-- User Info Header --}}
                    <div class="dropdown-header text-center p-3">
                        <p class="mb-1 font-weight-bold text-dark">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="fw-light text-muted mb-0 small">{{ Auth::user()->email ?? '' }}</p>
                    </div>
                    <div class="dropdown-divider my-1"></div>

                    {{-- Profile Link --}}
                    @if (Route::has('profile.edit'))
                        <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                            <i class="mdi mdi-account-circle text-primary me-2 mr-2"></i>
                            Profile
                        </a>
                    @endif

                    {{-- Logout Form --}}
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" class="d-none">
                        @csrf
                    </form>
                    
                    <a class="dropdown-item py-2" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="mdi mdi-logout text-danger me-2 mr-2"></i>
                        Log Out
                    </a>
                </div>
            </li>
        </ul>

        {{-- Toggle Mobile Sidebar --}}
        <button id="sidebarToggle" class="navbar-toggler navbar-toggler-right d-lg-none align-self-center ms-2 ml-2" type="button" data-toggle="offcanvas" data-bs-toggle="offcanvas">
            <span class="icon-menu"></span>
        </button>
    </div>
</nav>