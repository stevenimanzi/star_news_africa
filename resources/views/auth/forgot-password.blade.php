<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Guhindura Ijambo Banga - Star News Africa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            background-image: url('https://images.unsplash.com/photo-1534088568595-a066f410bcda?q=80&w=2000&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.45);
            z-index: 0;
        }
        .back-btn {
            position: absolute;
            top: 24px;
            left: 24px;
            background: #ffffff;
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
            color: #0f2b5c;
        }
        .reset-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 44px 36px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
        }
        .logo-img {
            height: 44px;
            display: block;
            margin: 0 auto 20px;
            object-fit: contain;
        }
        .reset-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: #0f2b5c;
            text-align: center;
            margin-bottom: 8px;
        }
        .reset-subtitle {
            color: #64748b;
            text-align: center;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 24px;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .input-group-custom {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 4px 14px;
            transition: all 0.2s;
        }
        .input-group-custom:focus-within {
            border-color: #0f2b5c;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(15, 43, 92, 0.1);
        }
        .input-group-custom i.icon-prefix {
            color: #94a3b8;
            font-size: 14px;
            width: 20px;
        }
        .input-group-custom input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            padding: 9px 8px;
            font-size: 14px;
            color: #0f172a;
        }
        .otp-input-field {
            font-family: 'Courier New', Courier, monospace !important;
            font-size: 28px !important;
            font-weight: 800 !important;
            letter-spacing: 14px !important;
            text-align: center !important;
            padding-left: 20px !important;
            color: #0f2b5c !important;
            background: #f8fafc !important;
            border: 2px dashed #0f2b5c !important;
            border-radius: 12px !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }
        .otp-input-field:focus {
            background: #ffffff !important;
            border-style: solid !important;
            box-shadow: 0 0 0 4px rgba(15, 43, 92, 0.12) !important;
        }
        input::-ms-reveal,
        input::-ms-clear {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        .btn-submit {
            background-color: #0f2b5c;
            color: #ffffff;
            border: none;
            border-radius: 50px;
            padding: 13px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 1px;
            width: 100%;
            transition: all 0.2s;
            text-transform: uppercase;
            box-shadow: 0 4px 14px rgba(15, 43, 92, 0.22);
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #173b75;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(15, 43, 92, 0.3);
        }
        .btn-link-clean {
            color: #0f2b5c;
            font-weight: 600;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-link-clean:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <a href="{{ url('/') }}" class="back-btn">
        <i class="fa fa-arrow-left"></i> Ahabanza
    </a>

    <div class="reset-card">
        <img src="{{ asset('images/logo.png') }}" alt="Star News Africa" class="logo-img">
        
        <h1 class="reset-title" id="pageTitle">Guhindura Ijambo Banga</h1>
        <p class="reset-subtitle" id="pageSubtitle">Andika imeli yawe kugira ngo tukoherereze kode y'imibare 4 (OTP).</p>

        <div id="statusAlert" class="alert d-none py-2 px-3 small rounded-3 mb-3"></div>

        <!-- STEP 1: Enter Email & Request OTP -->
        <div id="step1Box">
            <form id="requestOtpForm" onsubmit="handleRequestOtp(event)">
                <div class="mb-4">
                    <label class="form-label">Imeli yawe</label>
                    <div class="input-group-custom">
                        <i class="fa fa-envelope icon-prefix"></i>
                        <input type="email" id="resetEmailInput" name="email" value="{{ $email }}" placeholder="Urugero: izina@email.com" required autocomplete="email" autofocus>
                    </div>
                </div>

                <button type="submit" id="requestOtpBtn" class="btn-submit mb-3">
                    OHEREZA KODE (OTP)
                </button>
            </form>
        </div>

        <!-- STEP 2: Enter & Verify OTP ONLY -->
        <div id="step2Box" class="d-none">
            <form id="verifyOtpForm" onsubmit="handleVerifyOtp(event)">
                <div class="mb-4">
                    <label class="form-label d-flex justify-content-between align-items-center mb-1">
                        <span>Kode y'imibare 4 (OTP)</span>
                        <span class="text-danger small fw-semibold" style="font-size: 11px;">Iramara iminota 15</span>
                    </label>
                    <div class="text-center">
                        <input type="text" id="otpCodeInput" name="otp" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" class="form-control otp-input-field w-100" placeholder="----" required autocomplete="one-time-code">
                    </div>
                    <div class="text-muted small mt-2 text-center" style="font-size: 12.5px;">
                        Andika kode y'imibare 4 yohererejwe kuri imeli yawe.
                    </div>
                </div>

                <button type="submit" id="verifyOtpBtn" class="btn-submit mb-3">
                    EMEZA KODE (VERIFY OTP)
                </button>

                <div class="text-center">
                    <button type="button" class="btn btn-link btn-link-clean p-0 small" onclick="backToStep1()">
                        <i class="fa fa-arrow-left me-1"></i> Hindura imeli
                    </button>
                </div>
            </form>
        </div>

        <!-- STEP 3: Enter New Password (ONLY IF OTP VERIFIED) -->
        <div id="step3Box" class="d-none">
            <form id="resetPassForm" onsubmit="handleResetPassword(event)">
                <div class="alert alert-success py-2 small mb-3 text-center rounded-3">
                    <i class="fa fa-check-circle me-1"></i> Kode yemejwe neza! Ubu shyiraho ijambo banga rishya.
                </div>

                <div class="mb-3">
                    <label class="form-label">Ijambo banga rishya (nibura 8)</label>
                    <div class="input-group-custom">
                        <i class="fa fa-lock icon-prefix"></i>
                        <input type="password" id="newPasswordInput" name="password" minlength="8" placeholder="Andika ijambo banga rishya" required autocomplete="new-password">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Emeza ijambo banga</label>
                    <div class="input-group-custom">
                        <i class="fa fa-check-circle icon-prefix"></i>
                        <input type="password" id="confirmPasswordInput" name="password_confirmation" minlength="8" placeholder="Ongera wandike ijambo banga" required autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" id="resetPassBtn" class="btn-submit mb-3">
                    HINDURA IJAMBO BANGA
                </button>

                <div class="text-center">
                    <button type="button" class="btn btn-link btn-link-clean p-0 small" onclick="backToStep2()">
                        <i class="fa fa-arrow-left me-1"></i> Subira inyuma
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center mt-3 pt-3 border-top">
            <a href="{{ route('login') }}" class="btn-link-clean">
                <i class="fa fa-sign-in-alt me-1"></i> Subira Kwinjira
            </a>
        </div>
    </div>

    <script>
        const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let verifiedEmail = '';
        let verifiedOtp = '';

        function showAlert(msg, isSuccess = false) {
            const el = document.getElementById('statusAlert');
            el.className = 'alert py-2 px-3 small rounded-3 mb-3 ' + (isSuccess ? 'alert-success' : 'alert-danger');
            el.textContent = msg;
            el.classList.remove('d-none');
        }

        function handleRequestOtp(e) {
            e.preventDefault();
            const btn = document.getElementById('requestOtpBtn');
            const emailInput = document.getElementById('resetEmailInput');
            const email = emailInput.value.trim();

            if (!email) return;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Kohereza kode...';
            document.getElementById('statusAlert').classList.add('d-none');

            fetch('/reader/forgot-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({ email: email })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    verifiedEmail = email;
                    document.getElementById('step1Box').classList.add('d-none');
                    document.getElementById('step2Box').classList.remove('d-none');
                    document.getElementById('step3Box').classList.add('d-none');
                    document.getElementById('pageTitle').textContent = 'Andika Kode (OTP)';
                    document.getElementById('pageSubtitle').textContent = 'Konti: ' + email;
                    showAlert(data.message, true);
                    const otpInput = document.getElementById('otpCodeInput');
                    otpInput.value = '';
                    otpInput.focus();
                } else {
                    showAlert(data.message || 'Habaye ikosa.');
                }
            })
            .catch(() => showAlert('Habaye ikosa mu gukoresha interineti. Ongera ugerageze.'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = 'OHEREZA KODE (OTP)';
            });
        }

        function handleVerifyOtp(e) {
            if (e) e.preventDefault();
            const btn = document.getElementById('verifyOtpBtn');
            const otp = document.getElementById('otpCodeInput').value.trim();

            if (otp.length !== 4) {
                showAlert('Nyamuneka andika kode y\'imibare 4 neza.');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Kwemeza...';
            document.getElementById('statusAlert').classList.add('d-none');

            fetch('/reader/verify-otp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({ email: verifiedEmail, otp: otp })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    verifiedOtp = otp;
                    document.getElementById('step2Box').classList.add('d-none');
                    document.getElementById('step3Box').classList.remove('d-none');
                    document.getElementById('pageTitle').textContent = 'Ijambo Banga Rishya';
                    document.getElementById('pageSubtitle').textContent = 'Konti: ' + verifiedEmail;
                    document.getElementById('statusAlert').classList.add('d-none');
                    document.getElementById('newPasswordInput').focus();
                } else {
                    showAlert(data.message || 'Kode wanditse si yo.');
                }
            })
            .catch(() => showAlert('Habaye ikosa. Ongera ugerageze.'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = 'EMEZA KODE (VERIFY OTP)';
            });
        }

        function handleResetPassword(e) {
            e.preventDefault();
            const btn = document.getElementById('resetPassBtn');
            const password = document.getElementById('newPasswordInput').value;
            const password_confirmation = document.getElementById('confirmPasswordInput').value;

            if (password !== password_confirmation) {
                showAlert('Amagambo banga yombi ntabwo ahuye.');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Guhindura...';
            document.getElementById('statusAlert').classList.add('d-none');

            fetch('/reader/reset-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({
                    email: verifiedEmail,
                    otp: verifiedOtp,
                    password: password,
                    password_confirmation: password_confirmation
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, true);
                    setTimeout(() => {
                        window.location.href = data.redirect || '/';
                    }, 1200);
                } else {
                    showAlert(data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Habaye ikosa.'));
                    btn.disabled = false;
                    btn.innerHTML = 'HINDURA IJAMBO BANGA';
                }
            })
            .catch(() => {
                showAlert('Habaye ikosa. Ongera ugerageze.');
                btn.disabled = false;
                btn.innerHTML = 'HINDURA IJAMBO BANGA';
            });
        }

        function backToStep1() {
            document.getElementById('step3Box').classList.add('d-none');
            document.getElementById('step2Box').classList.add('d-none');
            document.getElementById('step1Box').classList.remove('d-none');
            document.getElementById('pageTitle').textContent = 'Guhindura Ijambo Banga';
            document.getElementById('pageSubtitle').textContent = 'Andika imeli yawe kugira ngo tukoherereze kode y\'imibare 4 (OTP).';
            document.getElementById('statusAlert').classList.add('d-none');
        }

        function backToStep2() {
            document.getElementById('step3Box').classList.add('d-none');
            document.getElementById('step2Box').classList.remove('d-none');
            document.getElementById('pageTitle').textContent = 'Andika Kode (OTP)';
            document.getElementById('pageSubtitle').textContent = 'Konti: ' + verifiedEmail;
            document.getElementById('statusAlert').classList.add('d-none');
        }
    </script>
</body>
</html>
