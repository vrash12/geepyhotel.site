{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Geepy Hotal') }}</title>
    <meta name="theme-color" content="#0d6efd">

    <!-- Google Fonts: Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Global font + hotel UI polish -->
    <style>
        :root{
            --brand:#0d6efd;
            --brand-600:#0b5ed7;
            --brand-50:#e7f1ff;
            --bs-body-font-family:"Montserrat",system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans","Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";
        }
        html,body{font-family:var(--bs-body-font-family)!important;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}
        h1,h2,h3,h4,h5,h6{font-weight:600;letter-spacing:.2px}
        .topbar{font-size:.875rem;background:linear-gradient(90deg,#000,#222);color:#fff}
        .topbar a{color:#bfc4cc;text-decoration:none}
        .topbar .dot{width:4px;height:4px;background:#6c757d;border-radius:50%}
        .navbar-brand{font-weight:700;letter-spacing:.3px}
        .mainnav{backdrop-filter:saturate(180%) blur(8px);transition:box-shadow .2s ease, background-color .2s ease}
        .mainnav.scrolled{box-shadow:0 6px 20px rgba(0,0,0,.08)}
        .mainnav .nav-link{font-weight:500;padding:.5rem .9rem}
        .mainnav .nav-link.active{position:relative}
        .mainnav .nav-link.active::after{content:"";position:absolute;left:.9rem;right:.9rem;bottom:.35rem;height:2px;background:currentColor;opacity:.45;border-radius:2px}
        .btn-book{border-radius:50rem;padding:.5rem 1rem;font-weight:600}
        .btn-primary{--bs-btn-bg:var(--brand);--bs-btn-border-color:var(--brand);--bs-btn-hover-bg:var(--brand-600);--bs-btn-hover-border-color:var(--brand-600)}
        .offcanvas-hotel .list-group-item{border:0;border-radius:.5rem}
        .offcanvas-hotel .list-group-item:hover{background:#f5f7fb}
        .footer{background:#f8f9fb}
        .footer .muted-link{color:#6c757d;text-decoration:none}
        .footer .muted-link:hover{color:#343a40}
        /* Toasts */
        .toast-container{z-index:1080}
    </style>

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Top info bar -->
    <div class="topbar py-1">
        <div class="container-xxl d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <span class="opacity-75"><i class="bi bi-telephone"></i> +63 2 1234 5678</span>
                <span class="dot d-none d-md-inline-block"></span>
                <a href="mailto:reservations@geepyhotel.test"><i class="bi bi-envelope"></i> reservations@geepyhotel.test</a>
            </div>
            <div class="text-white-50">
                {{ now('Asia/Manila')->format('M j, Y · g:i A') }} Manila
            </div>
        </div>
    </div>

    <!-- Context (auth/role, URLs) -->
    @php
        $user = Auth::user();
        $role = $user->role ?? null;
        $isStaff = in_array($role, ['admin','receptionist'], true);
        $isGuestRole = $role === 'guest';
        $roomsUrl = \Illuminate\Support\Facades\Route::has('rooms.index') ? route('rooms.index') : url('/rooms');
        $bookUrl = auth()->check() && $isGuestRole
            ? route('guest.reservations.create')
            : (\Illuminate\Support\Facades\Route::has('login') ? route('login') : $roomsUrl);
    @endphp

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top mainnav" aria-label="Primary">
        <div class="container-xxl">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle border" style="width:32px;height:32px;">🏨</span>
                {{ config('app.name', 'Geepy Hotal') }}
            </a>

            <!-- Mobile menu button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Desktop nav -->
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    @if(! $isStaff)
                        <li class="nav-item"><a class="nav-link {{ request()->is('rooms*') ? 'active' : '' }}" href="{{ $roomsUrl }}">Rooms</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    @endif

                    {{-- Authenticated links --}}
                    @auth
                        @if($isGuestRole)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('guest/reservations*') ? 'active' : '' }}" href="{{ route('guest.reservations.index') }}">
                                    My Reservations
                                </a>
                            </li>
                        @else
                            {{-- Staff common --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                            {{-- Admin-only dropdown: Reservations, Rooms, Users (+Rates if available) --}}
                            @if($role === 'admin')
                                @php $onAdmin = request()->routeIs('admin.*'); @endphp
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ $onAdmin ? 'active' : '' }}" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Admin
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminMenu">
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}"
                                               href="{{ route('admin.reservations.index') }}">
                                                <i class="bi bi-clipboard-check me-2"></i>Reservations
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}"
                                               href="{{ route('admin.rooms.index') }}">
                                                <i class="bi bi-door-open me-2"></i>Rooms
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                               href="{{ route('admin.users.index') }}">
                                                <i class="bi bi-people me-2"></i>Users
                                            </a>
                                        </li>
                                        @if (\Illuminate\Support\Facades\Route::has('admin.rates.calendar'))
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item {{ request()->routeIs('admin.rates.*') ? 'active' : '' }}"
                                                   href="{{ route('admin.rates.calendar') }}">
                                                    <i class="bi bi-cash-coin me-2"></i>Rates
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                        @endif
                    @endauth

                    {{-- Book button (public/guest only) --}}
                    @if(! $isStaff)
                        <li class="nav-item ms-lg-2 my-2 my-lg-0">
                            <a class="btn btn-primary btn-book" href="{{ $bookUrl }}"><i class="bi bi-calendar-check me-1"></i>Book Now</a>
                        </li>
                    @endif

                    {{-- Auth controls --}}
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item ms-lg-2"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                        @endif
                        @if (Route::has('register'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                        @endif
                    @else
                        <li class="nav-item dropdown ms-lg-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="rounded-circle bg-light border me-2 d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;">
                                    <i class="bi bi-person"></i>
                                </span>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                @if (Route::has('profile.edit'))
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i>Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mobile Offcanvas -->
    <div class="offcanvas offcanvas-end offcanvas-hotel" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
        <div class="offcanvas-header">
            <h5 id="mobileNavLabel" class="mb-0">{{ config('app.name', 'Geepy Hotal') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <div>
                <div class="list-group list-group-flush">
                    @if(! $isStaff)
                        <a class="list-group-item" href="{{ $roomsUrl }}"><i class="bi bi-door-open me-2"></i>Rooms</a>
                        <a class="list-group-item" href="{{ route('about') }}"><i class="bi bi-info-circle me-2"></i>About</a>
                    @endif

                    @auth
                        @if($isGuestRole)
                            <a class="list-group-item" href="{{ route('guest.reservations.index') }}"><i class="bi bi-journal-check me-2"></i>My Reservations</a>
                        @else
                            <a class="list-group-item" href="{{ url('/dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>

                            {{-- Admin-only quick links on mobile --}}
                            @if($role === 'admin')
                                <div class="mt-3 mb-1 small text-uppercase text-muted">Admin</div>
                                <a class="list-group-item" href="{{ route('admin.reservations.index') }}"><i class="bi bi-clipboard-check me-2"></i>Reservations</a>
                                <a class="list-group-item" href="{{ route('admin.rooms.index') }}"><i class="bi bi-door-open me-2"></i>Rooms</a>
                                <a class="list-group-item" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i>Users</a>
                                @if (\Illuminate\Support\Facades\Route::has('admin.rates.calendar'))
                                    <a class="list-group-item" href="{{ route('admin.rates.calendar') }}"><i class="bi bi-cash-coin me-2"></i>Rates</a>
                                @endif
                            @endif
                        @endif
                    @endauth
                </div>
            </div>

            <div class="pt-3 border-top">
                @if(! $isStaff)
                    <a class="btn btn-primary w-100 mb-2" href="{{ $bookUrl }}"><i class="bi bi-calendar-check me-1"></i> Book Now</a>
                @endif

                @guest
                    @if (Route::has('login'))
                        <a class="btn btn-outline-secondary w-100 mb-2" href="{{ route('login') }}">Log in</a>
                    @endif
                    @if (Route::has('register'))
                        <a class="btn btn-outline-secondary w-100" href="{{ route('register') }}">Register</a>
                    @endif
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <main class="py-4 flex-grow-1">
        <div class="container-xxl">
            {{-- Optional breadcrumb slot --}}
            @hasSection('breadcrumb')
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif

            {{-- Toasts for flash & errors --}}
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                @if (session('success'))
                    <div class="toast align-items-center text-bg-success border-0" role="status" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="bi bi-check2-circle me-2"></i>{{ session('success') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="toast align-items-center text-bg-danger border-0" role="status" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="toast align-items-center text-bg-warning border-0" role="status" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="bi bi-exclamation-triangle me-2"></i>Please review the highlighted fields.
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Main slot/content --}}
            @isset($slot) {{ $slot }} @endisset
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer border-top mt-auto py-4">
        <div class="container-xxl">
            <div class="row g-4">
                <div class="col-md-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle border" style="width:32px;height:32px;">🏨</span>
                        <strong>{{ config('app.name') }}</strong>
                    </div>
                    <p class="text-muted mb-2">A modern city stay with warm service and easy booking.</p>
                    <div class="small text-muted">© {{ now('Asia/Manila')->year }} {{ config('app.name') }}. All rights reserved.</div>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-semibold">Contact</h6>
                    <ul class="list-unstyled mb-0 small">
                        <li><a class="muted-link" href="mailto:reservations@geepyhotel.test"><i class="bi bi-envelope me-1"></i> reservations@geepyhotel.test</a></li>
                        <li class="mt-1"><span class="text-muted"><i class="bi bi-telephone me-1"></i> +63 2 1234 5678</span></li>
                        <li class="mt-1"><span class="text-muted"><i class="bi bi-geo-alt me-1"></i> Manila, Philippines</span></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-semibold">Links</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><a class="muted-link" href="{{ $roomsUrl }}">Rooms</a></li>
                        <li><a class="muted-link" href="{{ route('about') }}">About</a></li>
                        @auth
                            @if($isGuestRole)
                                <li><a class="muted-link" href="{{ route('guest.reservations.index') }}">My Reservations</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar shadow on scroll
        (function () {
            const nav = document.querySelector('.mainnav');
            const onScroll = () => {
                if (window.scrollY > 12) nav.classList.add('scrolled');
                else nav.classList.remove('scrolled');
            };
            onScroll(); // initial
            window.addEventListener('scroll', onScroll, {passive:true});
        })();

        // Auto-show flash toasts
        (function () {
            document.querySelectorAll('.toast-container .toast').forEach((el) => {
                const t = new bootstrap.Toast(el, { delay: 4000 });
                t.show();
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
