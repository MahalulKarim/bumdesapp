<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - BUMDes POS System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top right, #f3f4f6 0%, #e5e7eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            color: #1f2937;
        }
        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            padding: 40px 30px;
            color: #ffffff;
            text-align: center;
            position: relative;
        }
        /* Aksen lingkaran dekoratif modern di header */
        .login-header::before {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        .login-header h4 {
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }
        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }
        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
            padding-left: 16px;
            padding-right: 16px;
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }
        .form-control {
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
            padding: 12px 16px;
            border-color: #cbd5e1;
            font-size: 0.9rem;
            color: #334155;
            transition: all 0.2s ease-in-out;
        }
        .form-control::placeholder {
            color: #94a3b8;
            font-weight: 300;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .form-check-input {
            border-radius: 6px;
            border-color: #cbd5e1;
        }
        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }
        .btn-modern {
            background: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }
        .btn-modern:hover {
            background: #1e293b;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.12);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center px-3">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5">
            
            <div class="card login-card">
                <div class="login-header">
                    <h4><i class="fa-solid fa-lock me-2"></i>{{ __('Sistem Masuk') }}</h4>
                    <p class="text-white-50 small mb-0 mt-2" style="font-weight: 300;">Silakan masukkan akun kasir Anda yang terdaftar</p>
                </div>

                <div class="card-body p-4 p-sm-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('ALAMAT EMAIL') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Masukkan email aktif">
                                
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('KATA SANDI') }}</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                                
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-secondary small" for="remember" style="font-size: 0.85rem;">
                                    {{ __('Ingat Saya') }}
                                </label>
                            </div>
                            
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none small text-primary fw-medium" href="{{ route('password.request') }}" style="font-size: 0.85rem;">
                                    {{ __('Lupa Sandi?') }}
                                </a>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-modern">
                                {{ __('Masuk Aplikasi') }} <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-muted small" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                    &copy; 2026 MKDev Webapps. Seluruh Hak Cipta Dilindungi.
                </p>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>