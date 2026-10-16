<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Star News Africa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            /* Placeholder for the sky background */
            background-image: url('https://images.unsplash.com/photo-1534088568595-a066f410bcda?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.4);
            z-index: 0;
        }
        .back-btn {
            position: absolute;
            top: 24px;
            left: 24px;
            background: white;
            color: #1e293b;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            z-index: 10;
            transition: all 0.2s;
        }
        .back-btn:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .login-card {
            background: white;
            border-radius: 24px;
            padding: 48px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
        }
        .logo-img {
            height: 48px;
            display: block;
            margin: 0 auto 24px;
        }
        .login-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            text-align: center;
            margin-bottom: 12px;
        }
        .login-subtitle {
            color: #64748b;
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 32px;
        }
        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .form-label span {
            color: #ef4444;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            font-size: 15px;
            background-color: #f8fafc;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #1a56db;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(26, 86, 219, 0.1);
        }
        input::-ms-reveal,
        input::-ms-clear {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        .password-container {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            border: none;
            background: none;
            padding: 0;
            font-size: 16px;
        }
        .password-toggle:hover {
            color: #64748b;
        }
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            margin-bottom: 32px;
        }
        .form-check-label {
            font-size: 14px;
            color: #64748b;
            cursor: pointer;
        }
        .form-check-input {
            margin-top: 0.15rem;
        }
        .forgot-link {
            font-size: 14px;
            color: #1a56db;
            text-decoration: none;
            font-weight: 500;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .btn-submit {
            background-color: #1e3a5f;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: all 0.2s;
        }
        .btn-submit:hover {
            background-color: #0f172a;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <a href="{{ url('/') }}" class="back-btn">
        <i class="fa fa-arrow-left"></i> Back to Site
    </a>

    <div class="login-card">
        <img src="{{ asset('images/logo.png') }}" alt="Star News Africa" class="logo-img">
        
        <h1 class="login-title">Welcome Back</h1>
        <p class="login-subtitle">Access your account to manage articles, track analytics, and manage your details.</p>

        @if(session('error'))
            <div class="alert alert-danger" style="border-radius: 10px; font-size: 14px;">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" style="border-radius: 10px; font-size: 14px;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            
            <div class="mb-4">
                <label class="form-label" for="email">Email<span>*</span></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Type your email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-2">
                <label class="form-label" for="password">Password<span>*</span></label>
                <div class="password-container">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Type your Password" required>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="options-row">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-submit">Sign In</button>
        </form>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fa fa-eye"></i>' : '<i class="fa fa-eye-slash"></i>';
        });
    </script>
</body>
</html>
