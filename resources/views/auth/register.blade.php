<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun Jemaat Mandiri - GKI Betlehem DOK II Jayapura</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gkiLogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    <style>
        .register-container {
            max-width: 620px;
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 36px;
            margin: 30px auto;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        @media (max-width: 600px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
            .register-container {
                padding: 24px;
                margin: 20px auto;
            }
        }
        .form-field {
            margin-bottom: 14px;
        }
        .form-field label {
            display: block;
            font-size: 0.86rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-field .req {
            color: #ef4444;
        }
        .form-field input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #1e293b;
            background-color: #fff;
            transition: all 0.2s;
            box-sizing: border-box;
        }
        .form-field input:focus {
            outline: none;
            border-color: #8C643E;
            box-shadow: 0 0 0 3px rgba(140, 100, 62, 0.15);
        }
        .error-msg {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 4px;
            display: block;
        }
        .btn-register-submit {
            width: 100%;
            background: #8C643E;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-register-submit:hover {
            background: #755232;
        }
        .info-box-nik {
            background: #fdf8f6;
            border: 1px solid #fed7aa;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.84rem;
            color: #7c2d12;
            margin-bottom: 18px;
            line-height: 1.5;
        }
    </style>
</head>

<body class="login-page" style="height: auto; min-height: 100vh; padding: 20px 0;">
    <div style="width: 100%; max-width: 660px; padding: 0 16px;">
        <div class="register-container">
            <div class="login-header" style="margin-bottom: 18px; text-align: center;">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/2.png') }}" alt="GKI Betlehem" style="max-height: 52px; margin-bottom: 10px;">
                </a>
                <h1 style="font-size: 1.4rem; margin-bottom: 4px;">Pendaftaran Akun Jemaat</h1>
                <p style="font-size: 0.88rem; color: #64748b;">
                    Aktivasi akun mandiri untuk warga jemaat GKI Betlehem DOK II Jayapura
                </p>
            </div>

            <div class="info-box-nik">
                <strong>Pemberitahuan:</strong> Pendaftaran mandiri diperuntukkan bagi jemaat yang datanya sudah tercatat di gereja. NIK Anda akan dicocokkan dengan data keanggotaan. Jika NIK belum terdaftar, silakan menghubungi Sekretariat PHMJ.
            </div>

            @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 18px; background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 14px; border-radius: 8px;">
                    <strong style="display: block; margin-bottom: 6px;">Periksa kembali data pendaftaran:</strong>
                    <ul style="margin: 0; padding-left: 18px; font-size: 0.84rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                {{-- NIK --}}
                <div class="form-field">
                    <label for="nik">Nomor Induk Kependudukan (NIK) <span class="req">*</span></label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" placeholder="Masukkan 16 digit NIK KTP Anda" required autofocus>
                    @error('nik') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                {{-- Nama Lengkap --}}
                <div class="form-field">
                    <label for="nama">Nama Lengkap <span class="req">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Sesuai data jemaat / KTP" required>
                    @error('nama') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                {{-- Email & No Telepon --}}
                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="email">Alamat Email <span class="req">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                        @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="no_hp">Nomor Telepon / WhatsApp <span class="req">*</span></label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
                        @error('no_hp') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Password & Konfirmasi --}}
                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="password">Kata Sandi (Password) <span class="req">*</span></label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                        @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="password_confirmation">Konfirmasi Kata Sandi <span class="req">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                    </div>
                </div>

                <button type="submit" class="btn-register-submit">
                    Daftar Akun Jemaat
                </button>
            </form>

            <div style="margin-top: 20px; text-align: center; font-size: 0.88rem; color: #64748b;">
                Sudah memiliki akun terdaftar? 
                <a href="{{ route('login') }}" style="color: #8C643E; font-weight: 600; text-decoration: none;">Masuk di sini</a>
            </div>
        </div>

        <div class="back-to-home" style="margin-top: 14px; text-align: center;">
            <a href="{{ url('/') }}" style="color: #64748b; font-size: 0.86rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>

</html>
