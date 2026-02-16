<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rent Management</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
            overflow: hidden;
        }
        .login-header {
            background: #2563eb;
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: none;
        }
        .btn-login {
            border-radius: 0.75rem;
            padding: 0.75rem;
            font-weight: 700;
            background: #2563eb;
            border: none;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="login-header">
            <h1 class="h2 fw-bold mb-1">RentPro</h1>
            <p class="mb-0 text-white text-opacity-75">{{ __('Sign in to manage rentals') }}</p>
        </div>
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">{{ __('Email Address') }}</label>
                    <input type="email" name="email" required class="form-control" placeholder="admin@rent.com">
                    @error('email')
                        <div class="text-danger smaller mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">{{ __('Password') }}</label>
                    <input type="password" name="password" required class="form-control" placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-login shadow-sm">
                    {{ __('Enter Dashboard') }}
                </button>
            </form>
        </div>
        <div class="card-footer bg-light border-0 py-3 text-center">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted smaller mb-0">© 2026 RentPro</p>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('lang.switch', 'en') }}" class="btn btn-outline-secondary py-0 {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                    <a href="{{ route('lang.switch', 'bn') }}" class="btn btn-outline-secondary py-0 {{ app()->getLocale() == 'bn' ? 'active' : '' }}">BN</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
