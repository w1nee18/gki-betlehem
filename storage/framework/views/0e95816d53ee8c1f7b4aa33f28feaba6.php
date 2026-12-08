<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem - GKI Betlehem DOK II</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/gkiLogo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bronze: #7C5832;
            --bronze-dark: #5E4123;
            --bronze-light: #9A7248;
            --linen: #FAF7F2;
            --sand: #F3ECE2;
            --border: #E5DDD2;
            --ink: #1E293B;
            --muted: #64748B;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--linen);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        .auth-shell {
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background:
                radial-gradient(circle at 12% 18%, rgba(124, 88, 50, 0.08) 0%, transparent 42%),
                radial-gradient(circle at 88% 82%, rgba(124, 88, 50, 0.07) 0%, transparent 40%),
                var(--linen);
        }

        .auth-card {
            width: 100%;
            max-width: 960px;
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 22px 48px -16px rgba(60, 42, 24, 0.14);
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            overflow: hidden;
        }

        /* ── Panel Kiri (Visual & Identitas Gereja) ── */
        .auth-brand-panel {
            background: linear-gradient(155deg, #6E4D2B 0%, #8C643E 58%, #A2784E 100%);
            color: #FFFFFF;
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .auth-brand-panel::before {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.14);
            top: -110px;
            right: -110px;
            pointer-events: none;
        }

        .auth-brand-panel::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            bottom: -80px;
            left: -70px;
            pointer-events: none;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            width: fit-content;
        }

        .brand-hero {
            margin: 28px 0;
            position: relative;
            z-index: 1;
        }

        .brand-hero h2 {
            margin: 0 0 12px 0;
            font-size: 1.72rem;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .brand-hero p {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.88);
        }

        .brand-features {
            display: grid;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .brand-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 0.84rem;
            font-weight: 500;
        }

        .brand-feature-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ── Panel Kanan (Form Login) ── */
        .auth-form-panel {
            padding: 40px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .back-home-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--linen);
            border: 1px solid var(--border);
            transition: all 0.18s ease;
        }

        .back-home-pill:hover {
            color: var(--bronze);
            border-color: var(--bronze-light);
            background: var(--sand);
        }

        .security-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.74rem;
            font-weight: 600;
            color: #15803D;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .login-logo-box {
            margin-bottom: 18px;
        }

        .login-logo-box img {
            height: 52px;
            width: auto;
            object-fit: contain;
        }

        .login-heading h1 {
            margin: 0 0 6px 0;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.02em;
        }

        .login-heading p {
            margin: 0 0 22px 0;
            font-size: 0.9rem;
            color: var(--muted);
        }

        .alert-box {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 0.84rem;
            margin-bottom: 18px;
            line-height: 1.45;
        }

        .alert-danger {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 18px;
        }

        .alert-success {
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            color: #166534;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 7px;
        }

        .field-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--ink);
        }

        .forgot-link {
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--bronze);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-leading-icon {
            position: absolute;
            left: 14px;
            width: 18px;
            height: 18px;
            color: #94A3B8;
            pointer-events: none;
            transition: color 0.18s ease;
        }

        .field-input {
            width: 100%;
            height: 46px;
            padding: 0 42px 0 42px;
            border: 1.5px solid #CBD5E1;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.94rem;
            color: var(--ink);
            background: #FFFFFF;
            transition: all 0.18s ease;
        }

        .field-input::placeholder {
            color: #94A3B8;
        }

        .field-input:focus {
            outline: none;
            border-color: var(--bronze);
            box-shadow: 0 0 0 3.5px rgba(124, 88, 50, 0.14);
        }

        .input-box:focus-within .input-leading-icon {
            color: var(--bronze);
        }

        .toggle-pass-btn {
            position: absolute;
            right: 12px;
            background: transparent;
            border: none;
            color: #64748B;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .toggle-pass-btn:hover {
            color: var(--bronze);
            background: var(--linen);
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--bronze);
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            height: 48px;
            background: linear-gradient(135deg, var(--bronze) 0%, var(--bronze-dark) 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 20px -8px rgba(124, 88, 50, 0.55);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .btn-login:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 14px 24px -8px rgba(124, 88, 50, 0.65);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .register-footer {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #F1F5F9;
            text-align: center;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .register-footer a {
            display: inline-block;
            margin-top: 4px;
            color: var(--bronze);
            font-weight: 700;
            text-decoration: none;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        /* ── Responsif Tablet & Ponsel ── */
        @media (max-width: 860px) {
            .auth-card {
                grid-template-columns: 1fr;
                max-width: 460px;
            }
            .auth-brand-panel {
                display: none;
            }
            .auth-form-panel {
                padding: 32px 28px;
            }
        }

        @media (max-width: 440px) {
            .auth-shell {
                padding: 14px 12px;
            }
            .auth-form-panel {
                padding: 26px 20px;
            }
            .login-heading h1 {
                font-size: 1.32rem;
            }
            .login-logo-box img {
                height: 44px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-shell">
        <div class="auth-card">
            
            <section class="auth-brand-panel" aria-hidden="true">
                <div>
                    <div class="brand-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        Portal Resmi Jemaat &amp; Majelis
                    </div>

                    <div class="brand-hero">
                        <h2>Sistem Informasi Pelayanan GKI Betlehem</h2>
                        <p>
                            Terhubung dalam pelayanan, administrasi keanggotaan, pengajuan sakramen,
                            dan informasi kegiatan jemaat GKI Betlehem RSUD DOK II Jayapura.
                        </p>
                    </div>
                </div>

                <div class="brand-features">
                    <div class="brand-feature-item">
                        <span class="brand-feature-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </span>
                        <span>Pembaruan Data &amp; Status Keanggotaan</span>
                    </div>
                    <div class="brand-feature-item">
                        <span class="brand-feature-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                        </span>
                        <span>Pengajuan Sakramen &amp; Surat Keterangan</span>
                    </div>
                    <div class="brand-feature-item">
                        <span class="brand-feature-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </span>
                        <span>Jadwal Kebaktian &amp; Warta Kegiatan</span>
                    </div>
                </div>
            </section>

            
            <section class="auth-form-panel">
                <div class="auth-top-nav">
                    <a href="<?php echo e(url('/')); ?>" class="back-home-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Beranda
                    </a>
                    <span class="security-pill" title="Dilindungi enkripsi & pembatasan percobaan masuk">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        Koneksi Aman
                    </span>
                </div>

                <div class="login-logo-box">
                    <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem RSUD DOK II">
                </div>

                <div class="login-heading">
                    <h1>Selamat Datang</h1>
                    <p>Masuk menggunakan email dan kata sandi akun Anda.</p>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div class="alert-box alert-danger">
                        <ul>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><?php echo e($error); ?></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                    <div class="alert-box alert-danger">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                    <div class="alert-box alert-success">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form action="<?php echo e(route('login.post')); ?>" method="POST" autocomplete="on">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_auth_ts" value="<?php echo e(\Illuminate\Support\Facades\Crypt::encryptString((string) time())); ?>">
                    <input type="hidden" name="_browser_fp" class="browser-fp-field" value="">

                    
                    <div style="position:absolute; left:-9999px; opacity:0; pointer-events:none;" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="field-group">
                        <div class="field-header">
                            <label for="email" class="field-label">Alamat Email</label>
                        </div>
                        <div class="input-box">
                            <svg class="input-leading-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <input type="email" id="email" name="email" class="field-input"
                                placeholder="nama@email.com" required autofocus value="<?php echo e(old('email')); ?>">
                        </div>
                    </div>

                    <div class="field-group">
                        <div class="field-header">
                            <label for="password" class="field-label">Kata Sandi</label>
                            <a href="javascript:void(0)" onclick="openForgotModal()" class="forgot-link">
                                Lupa Password?
                            </a>
                        </div>
                        <div class="input-box">
                            <svg class="input-leading-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input type="password" id="password" name="password" class="field-input"
                                placeholder="Masukkan kata sandi" required>
                            <button type="button" class="toggle-pass-btn" onclick="toggleLoginPassword()"
                                aria-label="Tampilkan atau sembunyikan kata sandi" title="Tampilkan / Sembunyikan Kata Sandi">
                                <svg id="loginEyeOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="loginEyeOff" style="display:none;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="remember-row">
                        <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                        <span>Ingat sesi masuk saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="btn-login">
                        <span>MASUK KE PORTAL</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <div class="register-footer">
                    <div>Belum memiliki akun pelayanan jemaat?</div>
                    <a href="<?php echo e(route('register')); ?>">Daftar Akun Jemaat Baru →</a>
                </div>
            </section>
        </div>
    </main>

    
    <div id="forgotPasswordModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.48); backdrop-filter: blur(4px); z-index: 999; align-items: center; justify-content: center; padding: 16px;">
        <div style="background: #ffffff; border: 1px solid #E5DDD2; border-radius: 18px; max-width: 410px; width: 100%; padding: 26px; box-shadow: 0 24px 36px -10px rgba(0, 0, 0, 0.16); text-align: center;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: #FAF7F2; border: 1px solid #E5DDD2; color: #7C5832; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 14px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h3 style="margin: 0 0 8px 0; font-size: 1.08rem; font-weight: 700; color: #1E293B;">Lupa Password Akun?</h3>
            <p style="margin: 0 0 20px 0; font-size: 0.88rem; color: #64748B; line-height: 1.55;">
                Untuk menjaga keamanan data jemaat, permohonan reset kata sandi dapat diajukan langsung kepada <strong>Sekretariat PHMJ GKI Betlehem DOK II</strong> atau melalui Koordinator Sektor Anda.
            </p>
            <button type="button" onclick="closeForgotModal()" style="width: 100%; padding: 11px; background: #7C5832; color: #ffffff; border: none; border-radius: 10px; font-weight: 700; font-size: 0.9rem; cursor: pointer;">
                Mengerti
            </button>
        </div>
    </div>

    <script>
        function toggleLoginPassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('loginEyeOpen');
            const eyeOff = document.getElementById('loginEyeOff');
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.style.display = 'none';
                eyeOff.style.display = 'inline';
            } else {
                input.type = 'password';
                eyeOpen.style.display = 'inline';
                eyeOff.style.display = 'none';
            }
        }

        function openForgotModal() {
            document.getElementById('forgotPasswordModal').style.display = 'flex';
        }
        function closeForgotModal() {
            document.getElementById('forgotPasswordModal').style.display = 'none';
        }
        document.getElementById('forgotPasswordModal')?.addEventListener('click', function (e) {
            if (e.target === this) closeForgotModal();
        });
    </script>
<script>document.querySelectorAll(".browser-fp-field").forEach(function(el){el.value=btoa(navigator.userAgent+"|"+screen.width+"x"+screen.height+"|"+Intl.DateTimeFormat().resolvedOptions().timeZone).slice(0,48);});</script>
</body>

</html>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/auth/login.blade.php ENDPATH**/ ?>