<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gkiLogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>

<body class="login-page" style="height: auto; min-height: 100vh; overflow-y: auto; padding: 20px 16px;">
    <div>
        <div class="login-wrapper">
            <div class="login-header">
                <img src="{{ asset('images/2.png') }}" alt="GKI Betlehem">
                <h1>Verifikasi Email</h1>
                <p>Masukkan 6 digit kode OTP yang dikirim ke <strong>{{ $email }}</strong></p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(app()->environment('local'))
    @php
        $devOtp = \App\Models\EmailVerification::where('id_user', Auth::id())->whereNull('verified_at')->latest('id')->first()?->otp_code;
    @endphp
    @if($devOtp)
        <div style="background:#eff6ff; border:1px dashed #3b82f6; color:#1e40af; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:0.85rem; text-align:center;">
            <strong>[Mode Development]</strong> Kode OTP Anda: <span style="font-family:monospace; font-size:1.05rem; font-weight:700; letter-spacing:2px;">{{ $devOtp }}</span>
        </div>
    @endif
@endif
<form action="{{ route('verification.verify') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="otp_code" class="form-label">Kode OTP (6 Digit)</label>
                    <input type="text" id="otp_code" name="otp_code" class="form-input"
                        style="padding-left: 14px; text-align: center; font-size: 1.25rem; font-weight: 700; letter-spacing: 6px; font-family: monospace;"
                        maxlength="6" inputmode="numeric" autocomplete="one-time-code"
                        placeholder="000000" required autofocus>
                </div>

                <button type="submit" class="btn-submit">
                    VERIFIKASI EMAIL
                </button>
            </form>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; text-align: center;">
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 10px;">
                    Belum menerima kode OTP?
                </p>
                <form action="{{ route('verification.resend') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" id="resendBtn"
                        style="background: none; border: none; color: #8C643E; font-weight: 600; font-size: 0.875rem; cursor: pointer; padding: 4px 8px;"
                        {{ ($cooldownSeconds ?? 0) > 0 ? 'disabled' : '' }}>
                        @if(($cooldownSeconds ?? 0) > 0)
                            Kirim Ulang Kode OTP (<span id="cooldownCount">{{ $cooldownSeconds }}</span>d)
                        @else
                            Kirim Ulang Kode OTP
                        @endif
                    </button>
                </form>

                <div style="margin-top: 12px;">
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: #64748b; font-size: 0.82rem; cursor: pointer;">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="back-to-home">
            <a href="{{ url('/') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    @if(($cooldownSeconds ?? 0) > 0)
        <script>
            (function () {
                let remaining = {{ (int) $cooldownSeconds }};
                const btn = document.getElementById('resendBtn');
                const counter = document.getElementById('cooldownCount');
                if (!btn || !counter) return;

                btn.style.opacity = '0.55';
                btn.style.cursor = 'not-allowed';

                const timer = setInterval(function () {
                    remaining--;
                    if (remaining <= 0) {
                        clearInterval(timer);
                        btn.disabled = false;
                        btn.style.opacity = '1';
                        btn.style.cursor = 'pointer';
                        btn.textContent = 'Kirim Ulang Kode OTP';
                    } else {
                        counter.textContent = remaining;
                    }
                }, 1000);
            })();
        </script>
    @endif
</body>

</html>

