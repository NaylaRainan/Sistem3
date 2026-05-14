<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PT. Netsolutions Infonet') }} - {{ __('Login') }}</title>
    <meta name="description" content="Sistem Monitoring Stok dan Penjualan Real-Time PT. Netsolutions Infonet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-green: #28a745;
            --light-green: #d4edda;
            --dark-green: #155724;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-400: #ced4da;
            --gray-500: #adb5bd;
            --gray-600: #6c757d;
            --gray-700: #495057;
            --gray-800: #343a40;
            --gray-900: #212529;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-800);
        }
        
        .auth-container {
            width: 100%;
            max-width: 1200px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            display: flex;
            min-height: 600px;
            position: relative;
        }
        
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .auth-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        
        .auth-right {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--white);
        }
        
        .auth-logo {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 700;
            color: white;
        }
        
        .auth-logo i {
            margin-right: 15px;
            font-size: 2.5rem;
        }
        
        .auth-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .auth-subtitle {
            font-size: 1.1rem;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .auth-features {
            list-style: none;
            margin-bottom: 40px;
        }
        
        .auth-features li {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-size: 1rem;
        }
        
        .auth-features i {
            margin-right: 15px;
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
        }
        
        .auth-back-link {
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-weight: 500;
            opacity: 0.9;
            transition: opacity 0.3s ease;
        }
        
        .auth-back-link:hover {
            opacity: 1;
        }
        
        .auth-back-link i {
            margin-right: 8px;
        }
        
        .form-auth {
            width: 100%;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 10px;
        }
        
        .form-subtitle {
            color: var(--gray-600);
            font-size: 1rem;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .form-control {
            border: 2px solid var(--gray-300);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--gray-50);
        }
        
        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.1);
            background: var(--white);
            outline: none;
        }
        
        .input-group-text {
            background: var(--gray-100);
            border: 2px solid var(--gray-300);
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: var(--gray-600);
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
        
        .btn-auth {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px 24px;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
            color: white;
        }
        
        .btn-auth:active {
            transform: translateY(0);
        }
        
        .btn-auth::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-auth:hover::before {
            left: 100%;
        }
        
        .form-check {
            margin-bottom: 20px;
        }
        
        .form-check-input:checked {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }
        
        .form-check-label {
            color: var(--gray-700);
            font-size: 0.9rem;
        }
        
        .auth-divider {
            text-align: center;
            margin: 30px 0;
            position: relative;
        }
        
        .auth-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--gray-300);
        }
        
        .auth-divider span {
            background: var(--white);
            padding: 0 20px;
            color: var(--gray-600);
            font-size: 0.9rem;
            position: relative;
        }
        
        .social-auth {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .social-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid var(--gray-300);
            background: var(--white);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .social-btn:hover {
            border-color: var(--gray-400);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            color: var(--gray-800);
        }
        
        .social-btn i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 30px;
        }
        
        .auth-footer p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .auth-footer a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .auth-footer a:hover {
            color: var(--dark-green);
        }
        
        .alert-auth {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        
        .alert-auth.alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .alert-auth.alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-600);
            cursor: pointer;
            padding: 5px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .password-toggle:hover {
            background: var(--gray-100);
            color: var(--gray-800);
        }
        
        .form-floating {
            position: relative;
        }
        
        .form-floating > .form-control {
            padding: 20px 16px 8px;
            height: 60px;
        }
        
        .form-floating > label {
            padding: 20px 16px;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .auth-container {
                flex-direction: column;
                max-width: 500px;
                margin: 20px;
            }
            
            .auth-left {
                padding: 40px;
                min-height: 300px;
            }
            
            .auth-right {
                padding: 40px;
            }
            
            .auth-title {
                font-size: 2rem;
            }
            
            .social-auth {
                flex-direction: column;
            }
        }
        
        @media (max-width: 576px) {
            .auth-container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .auth-left,
            .auth-right {
                padding: 30px 20px;
            }
            
            .auth-title {
                font-size: 1.5rem;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
        }
        
        /* Loading Animation */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .loading-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        .spinner-auth {
            width: 40px;
            height: 40px;
            border: 4px solid var(--gray-300);
            border-top: 4px solid var(--primary-green);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Left Side - Branding & Features -->
        <div class="auth-left">
            <div class="auth-logo">
                <i class="fas fa-store"></i>
                Netsolutions
            </div>
            
            <h1 class="auth-title">Sistem Monitoring Stok & Penjualan Real-Time</h1>
            
            <p class="auth-subtitle">
                Platform modern untuk mengelola inventory dan penjualan dengan real-time updates, analytics, dan marketplace integration.
            </p>
            
            <ul class="auth-features">
                <li>
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard Real-time dengan Live Updates</span>
                </li>
                <li>
                    <i class="fas fa-box"></i>
                    <span>Manajemen Produk & Stok Otomatis</span>
                </li>
                <li>
                    <i class="fas fa-shopping-cart"></i>
                    <span>Marketplace Integration untuk Penjualan</span>
                </li>
                <li>
                    <i class="fas fa-chart-line"></i>
                    <span>Analytics & Reporting Komprehensif</span>
                </li>
                <li>
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi Real-time untuk Alerts</span>
                </li>
            </ul>
            
            <a href="{{ url('/') }}" class="auth-back-link">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Marketplace
            </a>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="auth-right">
            <div class="form-auth">
                <div class="form-header">
                    <h2 class="form-title">{{ __('Register') }}</h2>
                    <p class="form-subtitle">Buat akun baru untuk mengakses dashboard admin</p>
                </div>
                
                @if ($errors->any())
                    <div class="alert-auth alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="alert-auth alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                
                @if (session('success'))
                    <div class="alert-auth alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autocomplete="name" 
                                   autofocus
                                   placeholder="Masukkan nama lengkap">
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="email"
                                   placeholder="nama@email.com">
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="position-relative">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required 
                                       autocomplete="new-password"
                                       placeholder="Masukkan password">
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="passwordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" 
                                   class="form-control" 
                                   id="password-confirm" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   placeholder="Konfirmasi password">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-auth">
                        <span class="btn-text">Buat Akun Baru</span>
                        <i class="fas fa-user-plus ms-2"></i>
                    </button>
                </form>
                
                <div class="loading-overlay" id="loadingOverlay">
                    <div class="spinner-auth"></div>
                </div>
                
                <div class="auth-divider">
                    <span>atau</span>
                </div>
                
                <div class="social-auth">
                    <a href="#" class="social-btn">
                        <i class="fab fa-google"></i>
                        Google
                    </a>
                    <a href="#" class="social-btn">
                        <i class="fab fa-microsoft"></i>
                        Microsoft
                    </a>
                </div>
                
                <div class="auth-footer">
                    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
                    <p>Lupa password? <a href="{{ route('password.request') }}">Reset password</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }
        
        // Form submission with loading
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loadingOverlay = document.getElementById('loadingOverlay');
            const submitBtn = this.querySelector('.btn-auth');
            
            // Show loading
            loadingOverlay.classList.add('show');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sedang masuk...';
            
            // Hide loading after 3 seconds (fallback)
            setTimeout(() => {
                loadingOverlay.classList.remove('show');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span class="btn-text">Masuk ke Dashboard</span><i class="fas fa-arrow-right ms-2"></i>';
            }, 3000);
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-auth');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
        
        // Add input focus effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-group-text')?.classList.add('text-primary');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('.input-group-text')?.classList.remove('text-primary');
            });
        });
        
        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>
