<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Star News Africa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-image: url('https://images.unsplash.com/photo-1499956827185-0d63ee78a910?q=80&w=2070&auto=format&fit=crop'); /* Beautiful sky background */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            position: relative;
        }

        /* Dark overlay to make the sky less harsh if needed, or keep it bright */
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255,255,255,0.2);
            z-index: 1;
        }

        .back-to-site {
            position: absolute;
            top: 30px;
            left: 30px;
            z-index: 10;
            background: rgba(255, 255, 255, 0.9);
            color: #1e3a5f;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .back-to-site:hover {
            background: #fff;
            transform: translateY(-2px);
            color: #1e3a5f;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            border-radius: 32px;
            padding: 35px 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #1e3a5f;
            margin-bottom: 20px;
        }

        .brand-logo img {
            max-height: 40px;
            margin-bottom: 10px;
        }

        .title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .form-group {
            text-align: left;
            margin-bottom: 15px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }
        .form-label span {
            color: #ef4444;
        }

        .form-control {
            background-color: #f4f7fb;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            color: #334155;
            box-shadow: none;
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #94a3b8;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
        }

        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
        }

        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-check-label {
            color: #475569;
            cursor: pointer;
        }
        
        .forgot-password {
            color: #64748b;
            text-decoration: underline;
        }
        .forgot-password:hover {
            color: #334155;
        }

        .btn-submit {
            background-color: #1e3a5f;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background-color: #13253d;
            color: #fff;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0;
            color: #94a3b8;
            font-size: 13px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .divider span {
            padding: 0 15px;
        }

        .btn-social {
            background-color: #fff;
            border: 1px solid #e2e8f0;
            color: #334155;
            border-radius: 20px;
            padding: 10px;
            width: 100%;
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-social:hover {
            background-color: #f8fafc;
            color: #334155;
        }
        .btn-social img {
            width: 18px;
            margin-right: 8px;
        }
    </style>
</head>
<body>

    <!-- Back to site button -->
    <a href="{{ url('/') }}" class="back-to-site">
        <i class="fa fa-arrow-left me-2"></i> Back to Site
    </a>

    <!-- Login Card -->
    <div class="login-card">
        
        <!-- Logo -->
        <div class="brand-logo">
            <!-- You can use the image logo or text. Using image here for branding. -->
            <img src="{{ asset('images/logo.png') }}" alt="Star News Africa">
        </div>

        <h1 class="title">Welcome Back</h1>
        <p class="subtitle">Access your account to manage articles, track analytics, and manage your details.</p>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-danger rounded-3 text-start py-2 px-3 mb-4" style="font-size: 13px;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Email<span>*</span></label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Type your email" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Password<span>*</span></label>
                <div class="password-wrapper">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Type your Password" required>
                    <i class="fa fa-eye password-toggle" onclick="togglePassword()"></i>
                </div>
            </div>

            <div class="flex-between">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>
                <a href="#" class="forgot-password">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-submit">Sign In</button>
        </form>
    </div>

    <!-- Script to toggle password visibility -->
    <script>
        function togglePassword() {
            var x = document.getElementById("password");
            var icon = document.querySelector(".password-toggle");
            if (x.type === "password") {
                x.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                x.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>
