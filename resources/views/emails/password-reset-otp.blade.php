<!DOCTYPE html>
<html lang="rw">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kode yo guhindura ijambo banga - Star News Africa</title>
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
      max-width: 560px;
      margin: 0 auto;
      background-color: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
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
      font-weight: 800;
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
      margin-bottom: 14px;
    }
    .text {
      font-size: 15px;
      line-height: 1.6;
      color: #475569;
      margin-top: 0;
      margin-bottom: 24px;
    }
    .otp-card {
      text-align: center;
      background: #f8fafc;
      border: 2px dashed #0f2b5c;
      border-radius: 12px;
      padding: 22px 16px;
      margin: 28px 0;
    }
    .otp-label {
      font-size: 12px;
      text-transform: uppercase;
      font-weight: 700;
      color: #64748b;
      letter-spacing: 1.5px;
      margin-bottom: 8px;
    }
    .otp-code {
      font-family: 'Courier New', Courier, monospace;
      font-size: 38px;
      font-weight: 800;
      color: #0f2b5c;
      letter-spacing: 14px;
      margin: 0;
      padding-left: 14px; /* balance letter-spacing */
    }
    .badge-warning {
      display: inline-block;
      background: #fffbeb;
      border: 1px solid #fef3c7;
      color: #b45309;
      font-size: 13px;
      padding: 8px 14px;
      border-radius: 8px;
      font-weight: 600;
      margin-bottom: 20px;
    }
    .notice {
      font-size: 13px;
      color: #94a3b8;
      line-height: 1.5;
      border-top: 1px solid #f1f5f9;
      padding-top: 20px;
      margin-top: 24px;
    }
    .footer {
      background-color: #f8fafc;
      border-top: 1px solid #e2e8f0;
      padding: 22px 32px;
      text-align: center;
      font-size: 12px;
      color: #64748b;
      line-height: 1.6;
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
              <div class="brand-subtitle">Amakuru yihuse kandi yizewe</div>
            </td>
          </tr>

          <!-- Content -->
          <tr>
            <td class="body">
              <p class="greeting">Muraho{{ !empty($name) ? ' ' . e($name) : '' }},</p>
              
              <p class="text">
                Twakiriye ubusabe bwo guhindura ijambo banga rya konti yawe kuri <strong>Star News Africa</strong>. Koresha iyi kode y'imibare 4 iri hasi kugira ngo ukomeze iki gikorwa:
              </p>

              <!-- OTP Code Display -->
              <div class="otp-card">
                <div class="otp-label">Kode yawe y'umutekano (OTP)</div>
                <div class="otp-code">{{ $otp }}</div>
              </div>

              <div style="text-align: center;">
                <span class="badge-warning">
                  ⏱️ Iyi kode iramara <strong>iminota 15 gusa</strong>
                </span>
              </div>

              <p class="text" style="font-size: 14px; margin-bottom: 0;">
                Ntugasangize iyi kode undi muntu uwo ari we wese. Abakozi ba Star News Africa ntibazigera bagusaba kode yawe.
              </p>

              <div class="notice">
                Niba atari wowe wasabye guhindura ijambo banga, nta cyo ugomba gukora. Konti yawe iracyatekanye, kandi ushobora kwirengagiza iyi baruwa.
              </div>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td class="footer">
              Iyi baruwa yoherejwe mu buryo bwikora na <strong>Star News Africa</strong>.<br>
              Niba ufite ikibazo, twandikire kuri <a href="mailto:support@starnewsafrica.com" style="color: #0f2b5c; text-decoration: underline;">support@starnewsafrica.com</a>.<br>
              &copy; 2026 Star News Africa. Kigali, Rwanda. Uburenganzira bwose burabitswe.
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
