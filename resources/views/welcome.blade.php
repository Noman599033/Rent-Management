<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RentPro - {{ __('Smart Property Management') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #64748b;
            --dark: #0f172a;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            background-color: #f8fafc;
        }
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 100px 0;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
            filter: blur(50px);
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        .nav-link {
            font-weight: 600;
            color: #cbd5e1 !important;
            transition: color 0.2s;
        }
        .nav-link:hover { color: white !important; }
        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1px;
            margin-bottom: 2rem;
        }
        .hero-text {
            font-size: 1.25rem;
            color: #94a3b8;
            margin-bottom: 3rem;
            max-width: 600px;
        }
        .btn-primary-custom {
            padding: 1rem 2.5rem;
            font-weight: 700;
            border-radius: 12px;
            background: var(--primary);
            border: none;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4);
        }
        .feature-card {
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: var(--primary);
        }
        .feature-icon {
            width: 60px; height: 60px;
            background: #eff6ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100 z-1">
        <div class="container py-3">
            <a class="navbar-brand text-white" href="#">RentPro</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <!-- Language Toggle -->
                <div class="dropdown">
                    <button class="btn btn-link text-white text-decoration-none dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-globe me-1"></i> {{ strtoupper(app()->getLocale()) }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item fw-bold {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">{{ __('English') }}</a></li>
                        <li><a class="dropdown-item fw-bold {{ app()->getLocale() == 'bn' ? 'active' : '' }}" href="{{ route('lang.switch', 'bn') }}">{{ __('Bangla') }}</a></li>
                    </ul>
                </div>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light rounded-pill px-4 fw-bold">{{ __('Dashboard') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">{{ __('Log in') }}</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary-custom py-2 px-4 shadow-sm">{{ __('Get Started') }}</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100 mt-md-0 mt-5">
                <div class="col-lg-7">
                    <h1 class="hero-title animate-fade-in">{{ __('Manage Your') }}<br><span class="text-primary">{{ __('Rentals') }}</span> {{ __('Like a Pro') }}</h1>
                    <p class="hero-text">{{ __('The all-in-one platform for property owners to track tenants, automate billing, and manage payments with zero effort.') }}</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary-custom btn-lg">
                            <i class="fas fa-play-circle me-2"></i> {{ __('Start Managing') }}
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg rounded-3 px-4 fw-bold border-2">{{ __('Watch Demo') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5 mt-n5 position-relative z-1">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                        <h4 class="fw-bold mb-3">{{ __('Smart Billing') }}</h4>
                        <p class="text-muted mb-0">{{ __('Automated monthly bill generation for rent, utility, and internet with one click.') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-users"></i></div>
                        <h4 class="fw-bold mb-3">{{ __('Tenant Tracking') }}</h4>
                        <p class="text-muted mb-0">{{ __('Keep records of all tenants, their NID, contact info, and movement history in one place.') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                        <h4 class="fw-bold mb-3">{{ __('Secure Payments') }}</h4>
                        <p class="text-muted mb-0">{{ __('Track partial and full payments with automated receipts and arrears management.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 bg-white border-top mt-5">
        <div class="container text-center">
            <p class="text-muted mb-0">© 2026 RentPro. {{ __('All rights reserved.') }}</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
