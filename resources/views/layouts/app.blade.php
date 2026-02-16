<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rent Management System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .sidebar { width: 256px; min-height: 100vh; background: #0f172a; transition: all 0.3s; position: fixed; left: 0; top: 0; z-index: 1000; }
        .main-content { margin-left: 256px; transition: all 0.3s; width: calc(100% - 256px); }
        
        @media (max-width: 768px) {
            .sidebar { left: -256px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; width: 100%; }
            .mobile-header-brand { display: flex !important; align-items: center; }
        }
        
        .nav-link { color: #94a3b8; padding: 0.75rem 1.25rem; border-radius: 0.5rem; margin-bottom: 0.25rem; display: flex; align-items: center; text-decoration: none; transition: all 0.2s; }
        .nav-link:hover { background: #1e293b; color: #fff; }
        .nav-link.active { background: #2563eb; color: #fff; }
        .nav-link i { width: 20px; margin-right: 0.75rem; }
    </style>
    @stack('styles')
</head>
<body class="text-gray-900">
    <div class="d-flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar shadow-lg">
            <div class="p-4 border-bottom border-secondary border-opacity-25">
                <h1 class="h4 fw-bold text-primary mb-0">RentPro</h1>
            </div>
            <div class="p-3">
                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> <span>{{ __('Dashboard') }}</span>
                    </a>
                    <a href="{{ route('properties.index') }}" class="nav-link {{ request()->routeIs('properties.*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i> <span>{{ __('Properties') }}</span>
                    </a>
                    <a href="{{ route('rooms.index') }}" class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                        <i class="fas fa-door-open"></i> <span>{{ __('Rooms') }}</span>
                    </a>
                    <a href="{{ route('tenants.index') }}" class="nav-link {{ request()->routeIs('tenants.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> <span>{{ __('Tenants') }}</span>
                    </a>
                    
                    <div class="mt-4 mb-2 px-3 small text-uppercase fw-bold text-secondary text-opacity-75">{{ __('Billing') }}</div>
                    <a href="{{ route('bills.index') }}" class="nav-link {{ request()->routeIs('bills.*') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice-dollar"></i> <span>{{ __('Bill History') }}</span>
                    </a>
                    <a href="{{ route('bills.generate') }}" class="nav-link {{ request()->routeIs('bills.generate') ? 'active' : '' }}">
                        <i class="fas fa-plus-circle"></i> <span>{{ __('Generate Bills') }}</span>
                    </a>
                    <a href="{{ route('attachments.index') }}" class="nav-link {{ request()->routeIs('attachments.*') ? 'active' : '' }}">
                        <i class="fas fa-paperclip"></i> <span>{{ __('Attachments') }}</span>
                    </a>
                    
                    <div class="mt-4 mb-2 px-3 small text-uppercase fw-bold text-secondary text-opacity-75">{{ __('Settings') }}</div>
                    <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i> <span>{{ __('Common Setup') }}</span>
                    </a>
                    <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i> <span>{{ __('My Profile') }}</span>
                    </a>
                </nav>
            </div>
            
            <!-- <div class="mt-5 p-3 border-top border-secondary border-opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center">
                        <i class="fas fa-sign-out-alt me-2"></i> {{ __('Logout') }}
                    </button>
                </form>
            </div> -->
        </aside>

        <!-- Main Wrapper -->
        <div class="main-content d-flex flex-column min-vh-100">
            <!-- Navbar -->
            <header class="bg-white border-bottom py-2 px-4 sticky-top">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div class="d-flex align-items-center">
                        <!-- Hamburger only visible on mobile -->
                        <button onclick="toggleSidebar()" class="btn btn-link link-dark d-md-none me-3 p-0">
                            <i class="fas fa-bars fs-4"></i>
                        </button>
                        <!-- Project Name only visible on mobile in header -->
                        <div class="mobile-header-brand d-none me-auto">
                            <h5 class="fw-bold mb-0">RentPro</h5>
                        </div>
                        <span class="text-muted d-none d-md-inline-block">{{ now()->translatedFormat('l, d M Y') }}</span>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <!-- Language Toggle -->
                        <div class="dropdown me-3">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-globe me-1"></i> {{ strtoupper(app()->getLocale()) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li><a class="dropdown-item fw-bold {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">{{ __('English') }}</a></li>
                                <li><a class="dropdown-item fw-bold {{ app()->getLocale() == 'bn' ? 'active' : '' }}" href="{{ route('lang.switch', 'bn') }}">{{ __('Bangla') }}</a></li>
                            </ul>
                        </div>

                        <div class="dropdown me-3 d-none d-sm-block">
                            <div class="d-flex align-items-center cursor-pointer" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="text-end me-3">
                                    <p class="small fw-bold mb-0 text-dark">{{ auth()->user()->name ?? 'Admin' }}</p>
                                    <p class="smaller text-muted mb-0">{{ __('Administrator') }}</p>
                                </div>
                                <img src="{{ auth()->user()->profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Admin') . '&background=0D8ABC&color=fff' }}" class="rounded-circle border shadow-sm" width="36" height="36" alt="Avatar" style="object-fit: cover;">
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="profileDropdown" style="border-radius: 1rem; min-width: 200px;">
                                <li class="p-3 border-bottom mb-2 text-center">
                                    <img src="{{ auth()->user()->profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Admin') . '&background=0D8ABC&color=fff' }}" class="rounded-circle border shadow-sm mb-2" width="60" height="60" alt="Avatar" style="object-fit: cover;">
                                    <p class="small fw-bold mb-0 text-dark">{{ auth()->user()->name }}</p>
                                    <p class="smaller text-muted mb-0">{{ auth()->user()->email }}</p>
                                </li>
                                <li>
                                    <a class="dropdown-item fw-semibold py-2 rounded-3 mx-2 w-auto" href="{{ route('profile.index') }}">
                                        <i class="fas fa-user-circle me-2 text-primary"></i> {{ __('My Profile') }}
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider mx-2"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                        @csrf
                                        <button type="submit" class="dropdown-item fw-semibold py-2 rounded-3 mx-2 w-auto text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> {{ __('Logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if(session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: "{{ session('success') }}",
                        timer: 3000,
                        showConfirmButton: false
                    });
                </script>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>

    <div id="sidebar-overlay" onclick="toggleSidebar()" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-none" style="z-index: 999;"></div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('d-none');
        }
    </script>

    @stack('scripts')
</body>
</html>
