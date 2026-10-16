<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $otp }} is your Star News Africa verification code</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f1f5f9;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      color: #1e293b;
      -webkit-font-smoothing: antialiased;
    }
    .wrapper {
      width: 100%;
      table-layout: fixed;
      background-color: #f1f5f9;
      padding: 40px 16px;
    }
    .container {
      max-width: 540px;
      margin: 0 auto;
      background-color: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
      border: 1px solid #e2e8f0;
    }
    .header {
      background-color: #0f2b5c;
      padding: 28px 32px;
      text-align: center;
    }
    .brand-title {
      color: #ffffff;
      font-size: 22px;
      font-weight: 850;
      letter-spacing: 1px;
      margin: 0;
      text-transform: uppercase;
    }
    .brand-subtitle {
      color: #93c5fd;
      font-size: 12px;
      margin-top: 4px;
      letter-spacing: 0.5px;
    }
    .body {
      padding: 36px 32px;
    }
    .greeting {
      font-size: 18px;
      font-weight: 700;
      color: #0f172a;
      margin-top: 0;
      margin-bottom: 12px;
    }
    .text {
      font-size: 15px;
      line-height: 1.6;
      color: #475569;
      margin-top: 0;
      margin-bottom: 20px;
    }
    .otp-wrapper {
      text-align: center;
      background: #f8fafc;
      border: 1.5px solid #e2e8f0;
      border-radius: 14px;
      padding: 24px 20px 20px;
      margin: 26px 0;
    }
    .otp-label {
      font-size: 11px;
      text-transform: uppercase;
      font-weight: 700;
      color: #64748b;
      letter-spacing: 1.8px;
      margin-bottom: 14px;
    }
    .digit-box {
      width: 52px;
      height: 60px;
      background-color: #0f2b5c;
      border-radius: 10px;
      text-align: center;
      vertical-align: middle;
      font-family: 'Courier New', Courier, monospace;
      font-size: 32px;
      font-weight: 800;
      color: #ffffff;
      letter-spacing: 0;
      box-shadow: 0 4px 10px rgba(15, 43, 92, 0.22);
    }
    .badge-expiry {
      display: inline-block;
      background: #fffbeb;
      border: 1px solid #fef3c7;
      color: #b45309;
      font-size: 12.5px;
      padding: 6px 14px;
      border-radius: 50px;
      font-weight: 600;
      margin-top: 14px;
    }
    .security-card {
      background-color: #f8fafc;
      border-left: 3px solid #0f2b5c;
      border-radius: 0 8px 8px 0;
      padding: 14px 16px;
      margin-top: 24px;
      font-size: 13px;
      color: #64748b;
      line-height: 1.55;
    }
    .security-title {
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 4px;
      display: flex;
      align-items: center;
    }
    .footer {
      background-color: #f8fafc;
      border-top: 1px solid #e2e8f0;
      padding: 24px 32px;
      text-align: center;
      font-size: 12px;
      color: #64748b;
      line-height: 1.65;
    }
    .footer a {
      color: #0f2b5c;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <table class="wrapper" role="presentation" cellpadding="0" cellspacing="0" width="100%">
    <tr>
      <td align="center">
        <table class="container" role="presentation" cellpadding="0" cellspacing="0" width="100%">
          
          <!-- Header -->
          <tr>
            <td class="header">
              <h1 class="brand-title">Star News Africa</h1>
              <div class="brand-subtitle">Africa's Premier Trusted Digital News Platform</div>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td class="body">
              <p class="greeting">Hello{{ !empty($name) ? ' ' . e($name) : '' }},</p>
              
              <p class="text">
                We received a request to reset your password for your <strong>Star News Africa</strong> account. Enter the 4-digit verification code below to proceed:
              </p>

              <!-- 4-Digit OTP Box -->
              <div class="otp-wrapper">
                <div class="otp-label">One-Time Verification Code (OTP)</div>

                @php
                  $digits = str_split(str_pad($otp, 4, '0', STR_PAD_LEFT));
                @endphp

                <table role="presentation" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto;">
                  <tr>
                    @foreach($digits as $i => $d)
                      <td class="digit-box">{{ $d }}</td>
                      @if($i < count($digits) - 1)
                        <td style="width: 10px;"></td>
                      @endif
                    @endforeach
                  </tr>
                </table>

                <div>
                  <span class="badge-expiry">
                    ⏱️ Code expires in <strong>15 minutes</strong>
                  </span>
                </div>
              </div>

              <p class="text" style="font-size: 14px; margin-bottom: 0;">
                Enter this code in your open browser window. Once verified, you will be prompted to create your new password.
              </p>

              <!-- Security Notice -->
              <div class="security-card">
                <div class="security-title">🛡️ Security Reminder</div>
                Never share this code with anyone. Star News Africa staff will never ask for your verification code. If you did not make this request, you can safely ignore this email — your account remains fully secure.
              </div>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td class="footer">
              This automated notification was sent by <strong>Star News Africa</strong>.<br>
              Need assistance? Contact our support desk at <a href="mailto:support@starnewsafrica.com">support@starnewsafrica.com</a>.<br>
              &copy; 2026 Star News Africa Ltd. Kigali, Rwanda. All rights reserved.
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
