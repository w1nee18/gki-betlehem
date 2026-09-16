<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Jemaat Mandiri - GKI Betlehem DOK II Jayapura</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gkiLogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    <style>
        .register-container {
            max-width: 760px;
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 40px;
            margin: 40px auto;
        }
        .form-section-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #8C643E;
            margin: 24px 0 14px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        @media (max-width: 640px) {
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
        .form-field input, .form-field select, .form-field textarea {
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
        .form-field input:focus, .form-field select:focus, .form-field textarea:focus {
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
            background: linear-gradient(135deg, #8C643E 0%, #6d4b29 100%);
            color: #ffffff;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-register-submit:hover {
            background: linear-gradient(135deg, #785330 0%, #56391d 100%);
            box-shadow: 0 4px 14px rgba(140, 100, 62, 0.35);
        }
    </style>
</head>

<body class="login-page" style="height: auto; min-height: 100vh; padding: 20px 0;">
    <div style="width: 100%; max-width: 800px; padding: 0 16px;">
        <div class="register-container">
            <div class="login-header" style="margin-bottom: 20px;">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/2.png') }}" alt="GKI Betlehem" style="max-height: 55px; margin-bottom: 12px;">
                </a>
                <h1 style="font-size: 1.5rem; margin-bottom: 6px;">Pendaftaran Calon Jemaat</h1>
                <p style="font-size: 0.9rem; color: #64748b;">
                    Daftarkan akun dan data diri Anda untuk menjadi bagian dari jemaat GKI Betlehem DOK II Jayapura.
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 20px; background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px;">
                    <strong style="display: block; margin-bottom: 6px;"><i class="fas fa-exclamation-triangle"></i> Mohon periksa kembali isian formulir:</strong>
                    <ul style="margin: 0; padding-left: 20px; font-size: 0.85rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                {{-- Bagian 1: Data Akun --}}
                <div class="form-section-title" style="margin-top: 0;">
                    <i class="fas fa-user-lock"></i> Informasi Akun Pengguna
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="nama">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Edwin Pratama" required>
                        @error('nama') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="username">Username Akun <span class="req">*</span></label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Contoh: edwin18" required>
                        @error('username') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="email">Alamat Email <span class="req">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="edwin@example.com" required>
                        @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="no_tlp">Nomor WhatsApp / HP</label>
                        <input type="text" id="no_tlp" name="no_tlp" value="{{ old('no_tlp') }}" placeholder="08xxxxxxxxxx">
                        @error('no_tlp') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="password">Kata Sandi (Password) <span class="req">*</span></label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                        @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="password_confirmation">Ulangi Kata Sandi <span class="req">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                    </div>
                </div>

                {{-- Bagian 2: Data Pribadi & Keanggotaan --}}
                <div class="form-section-title">
                    <i class="fas fa-id-card"></i> Data Pribadi & Wilayah Sektor
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="nik">Nomor Induk Kependudukan (NIK)</label>
                        <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" placeholder="16 digit angka KTP">
                        @error('nik') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="id_sektor">Pilih Sektor Wilayah <span class="req">*</span></label>
                        <select id="id_sektor" name="id_sektor" required>
                            <option value="">-- Pilih Wilayah Sektor --</option>
                            @foreach($sektorList as $sektor)
                                <option value="{{ $sektor->id }}" {{ old('id_sektor') == $sektor->id ? 'selected' : '' }}>
                                    {{ $sektor->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_sektor') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="jenis_kelamin">Jenis Kelamin <span class="req">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="status_perkawinan">Status Perkawinan</label>
                        <select id="status_perkawinan" name="status_perkawinan">
                            <option value="Belum Menikah" {{ old('status_perkawinan') == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                            <option value="Menikah" {{ old('status_perkawinan') == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                            <option value="Cerai" {{ old('status_perkawinan') == 'Cerai' ? 'selected' : '' }}>Cerai</option>
                            <option value="Janda" {{ old('status_perkawinan') == 'Janda' ? 'selected' : '' }}>Janda</option>
                            <option value="Duda" {{ old('status_perkawinan') == 'Duda' ? 'selected' : '' }}>Duda</option>
                        </select>
                        @error('status_perkawinan') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota kelahiran">
                        @error('tempat_lahir') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-field">
                        <label for="pekerjaan">Pekerjaan</label>
                        <input type="text" id="pekerjaan" name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Pekerjaan saat ini">
                        @error('pekerjaan') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-field">
                        <label for="pendidikan_terakhir">Pendidikan Terakhir</label>
                        <input type="text" id="pendidikan_terakhir" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir') }}" placeholder="Contoh: SMA, S1, S2">
                        @error('pendidikan_terakhir') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-field">
                    <label for="alamat">Alamat Domisili Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2" placeholder="Jalan, RT/RW, Kelurahan, Distrik">{{ old('alamat') }}</textarea>
                    @error('alamat') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn-register-submit">
                    <i class="fas fa-paper-plane"></i> KIRIM PENDAFTARAN JEMAAT
                </button>
            </form>

            <div style="margin-top: 24px; text-align: center; font-size: 0.9rem; color: #64748b;">
                Sudah memiliki akun terdaftar? 
                <a href="{{ route('login') }}" style="color: #8C643E; font-weight: 600; text-decoration: none;">Masuk di sini</a>
            </div>
        </div>

        <div class="back-to-home" style="margin-top: 16px;">
            <a href="{{ url('/') }}">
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
