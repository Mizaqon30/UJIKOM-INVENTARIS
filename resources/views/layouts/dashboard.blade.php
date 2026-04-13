<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Inventory Management</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        .mega-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: #274092;
            height: 70px;
            z-index: 1100;
            display: flex;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 4px 20px rgba(39, 64, 146, 0.3);
            backdrop-filter: blur(10px);
        }

        .mega-nav .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
        }

        .mega-nav .nav-tabs {
            display: flex;
            margin-left: 40px;
            gap: 0;
        }

        .mega-nav .nav-link {
            color: #ffffff !important;
            padding: 15px 25px !important;
            font-weight: 500;
            border: none !important;
            border-radius: 0;
            transition: all 0.3s ease;
            position: relative;
        }

        .mega-nav .nav-link:hover, .mega-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1) !important;
            border-bottom: 3px solid #ffffff !important;
        }

        .mega-nav .search-container {
            margin-left: auto;
            position: relative;
            margin-right: 20px;
        }

        .mega-nav .search-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            padding: 8px 15px 8px 40px;
            border-radius: 25px;
            width: 250px;
        }

        .mega-nav .search-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .mega-nav .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
        }

        /* Drawer Toggle Button */
        .drawer-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            padding: 10px;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-left: 10px;
        }

        .drawer-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        #right-drawer {
            position: fixed;
            top: 0;
            right: -300px;
            width: 300px;
            height: 100vh;
            background-color: #274092;
            z-index: 1200;
            transition: right 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display: flex;
            flex-direction: column;
            box-shadow: -10px 0 30px rgba(39, 64, 146, 0.5);
            backdrop-filter: blur(20px);
        }

        #right-drawer.open {
            right: 0;
        }

        .drawer-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1199;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s;
        }

        .drawer-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .drawer-header {
            padding: 25px 20px;
            text-align: center;
            font-size: 1.4rem;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            background: #274092;
            z-index: 10;
        }

        .drawer-nav {
            padding: 20px 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-category-drawer {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 600;
        }

        .drawer-nav a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #ffffff;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 1rem;
            border-left: 3px solid transparent;
        }

        .drawer-nav a i {
            margin-right: 18px;
            font-size: 1.2rem;
            width: 25px;
        }

        .drawer-nav a:hover, .drawer-nav a.active {
            background-color: rgba(255, 255, 255, 0.15);
            border-left-color: #ffffff;
            transform: translateX(5px);
        }

        .drawer-nav a.active {
            font-weight: 600;
            box-shadow: inset 4px 0 0 #ffffff;
        }

        .app-wrapper {
            padding-top: 70px;
            padding-bottom: 80px;
            min-height: 100vh;
        }

        .hero-section {
            background: linear-gradient(135deg, rgba(39, 64, 146, 0.1), rgba(244, 246, 249, 0.5));
            padding: 60px 40px;
            text-align: center;
            margin-bottom: 40px;
            border-radius: 24px;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-welcome h1 {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #274092, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .hero-date {
            font-size: 1.2rem;
            color: rgba(39, 64, 146, 0.8);
            font-weight: 500;
        }

        .content-grid {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .glass-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.15);
        }

        .glass-card:nth-child(1) { animation-delay: 0.1s; }
        .glass-card:nth-child(2) { animation-delay: 0.2s; }
        .glass-card:nth-child(3) { animation-delay: 0.3s; }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .bottom-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 70px;
            background-color: #274092;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            z-index: 1000;
            box-shadow: 0 -4px 20px rgba(39, 64, 146, 0.3);
        }

        .footer-nav {
            display: flex;
            gap: 20px;
        }

        .footer-link {
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 12px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .footer-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.05);
        }

        .profile-dropdown .dropdown-menu {
            background: rgba(39, 64, 146, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            margin-top: 15px;
        }

        .profile-dropdown .dropdown-item {
            color: #ffffff !important;
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .profile-dropdown .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            transform: translateX(5px);
        }

        @media (max-width: 992px) {
            .mega-nav .nav-tabs {
                display: none;
            }

            .mega-nav .search-container {
                width: 200px;
            }

            #right-drawer {
                width: 280px;
                right: -280px;
            }

            .content-grid {
                padding: 0 20px;
            }

            .hero-section {
                padding: 40px 20px;
            }

            .hero-welcome h1 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            .mega-nav {
                padding: 0 20px;
            }

            .mega-nav .search-input {
                width: 150px;
            }

            .drawer-toggle {
                order: -1;
            }
        }

        .role-dropdown .dropdown-menu {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            margin-left: 25px;
        }

        .role-dropdown .dropdown-item {
            color: #ffffff;
            padding: 10px 15px;
        }
    </style>
</head>
<body>

    <nav class="mega-nav">
        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}" class="logo">
            WIKRAMA
        </a>

        <ul class="nav-tabs mb-0">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}">
                    <i class="bi bi-grid me-2"></i>Dashboard
                </a>
            </li>
            @if(Auth::user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-collection me-2"></i>Categories
                </a>
            </li>
            @elseif(Auth::user()->role === 'staff')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('staff.items') ? 'active' : '' }}" href="{{ route('staff.items') }}">
                    <i class="bi bi-box me-2"></i>Items
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('staff.lendings.*') ? 'active' : '' }}" href="{{ route('staff.lendings.index') }}">
                    <i class="bi bi-arrow-left-right me-2"></i> Lending
                </a>
            </li>
            @endif
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people me-2"></i>Users
                </a>
            </li>
        </ul>

        <div class="search-container">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Quick search...">
        </div>

        <button class="drawer-toggle" onclick="toggleDrawer()">
            <i class="bi bi-list"></i>
        </button>

        <div class="dropdown profile-dropdown">
            <button class="btn text-white fw-bold" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                {{ Auth::user()->name ?? ucfirst(Auth::user()->role) . ' Wikrama' }}
            </button>
            <ul class="dropdown-menu">
                <li>
                    <form action="{{ url('/logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="drawer-overlay" id="drawer-overlay" onclick="toggleDrawer()"></div>

    <nav id="right-drawer">
        <div class="drawer-header">
            Quick Menu
            <button class="btn-close btn-close-white float-end" onclick="toggleDrawer()"></button>
        </div>
        <div class="drawer-nav">
            <div class="nav-category-drawer">Main</div>
            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') || request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <div class="nav-category-drawer">Items Data</div>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-collection"></i> Categories
                </a>
                <a href="{{ route('admin.items.index') }}" class="{{ request()->routeIs('admin.items.*') ? 'active' : '' }}">
                    <i class="bi bi-box"></i> Items
                </a>
            @elseif(Auth::user()->role === 'staff')
                <a href="{{ route('staff.items') }}" class="{{ request()->routeIs('staff.items') ? 'active' : '' }}">
                    <i class="bi bi-box"></i> Items
                </a>
                <a href="{{ route('staff.lendings.index') }}" class="{{ request()->routeIs('staff.lendings.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Lending
                </a>
                <div class="nav-category-drawer">Staff User</div>
                <div class="role-dropdown dropdown">
                    <a href="#" class="dropdown-toggle text-white text-decoration-none d-flex align-items-center gap-3 py-2 px-4" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i> Users
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('staff.profile.edit') }}"><i class="bi bi-pencil me-2"></i>Edit Profile</a></li>
                    </ul>
                </div>
            @endif

            <div class="nav-category-drawer">Accounts</div>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users
            </a>
        </div>
    </nav>

    <!-- App Wrapper -->
    <div class="app-wrapper">
        <!-- New Hero Section -->
        <section class="hero-section">
            <div class="hero-welcome">
                <h1>Dashboard Central</h1>
                <div class="hero-date">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</div>
            </div>
        </section>

        <!-- Content Grid -->
        <div class="content-grid">
            <div class="glass-card">
                <!-- Page Specific Content -->
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        function toggleDrawer() {
            const drawer = document.getElementById('right-drawer');
            const overlay = document.getElementById('drawer-overlay');
            drawer.classList.toggle('open');
            overlay.classList.toggle('show');
        }

        // Auto-hide drawer on route change (for SPA feel)
        window.addEventListener('popstate', function() {
            document.getElementById('right-drawer').classList.remove('open');
            document.getElementById('drawer-overlay').classList.remove('show');
        });

        // Observe content changes for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        });

        document.querySelectorAll('.glass-card').forEach(card => {
            observer.observe(card);
        });
    </script>
    @stack('scripts')
</body>
</html>
