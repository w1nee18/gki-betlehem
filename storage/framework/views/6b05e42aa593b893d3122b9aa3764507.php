<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Jemaat - GKI Betlehem DOK II</title>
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

        .reg-shell {
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 16px;
            background:
                radial-gradient(circle at 10% 15%, rgba(124, 88, 50, 0.08) 0%, transparent 42%),
                radial-gradient(circle at 90% 85%, rgba(124, 88, 50, 0.07) 0%, transparent 40%),
                var(--linen);
        }

        .reg-card {
            width: 100%;
            max-width: 1140px;
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 22px 48px -16px rgba(60, 42, 24, 0.14);
            display: grid;
            grid-template-columns: 330px 1fr;
            overflow: hidden;
        }

        /* ── Panel Kiri (Panduan & Identitas) ── */
        .reg-brand-panel {
            background: linear-gradient(160deg, #6E4D2B 0%, #8C643E 58%, #A2784E 100%);
            color: #FFFFFF;
            padding: 30px 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .reg-brand-panel::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.14);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .reg-brand-panel::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            bottom: -65px;
            left: -55px;
            pointer-events: none;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            width: fit-content;
        }

        .brand-hero {
            margin: 18px 0;
            position: relative;
            z-index: 1;
        }

        .brand-hero h2 {
            margin: 0 0 8px 0;
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .brand-hero p {
            margin: 0;
            font-size: 0.84rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.88);
        }

        .step-list {
            display: grid;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 10px 12px;
            border-radius: 12px;
        }

        .step-num {
            width: 23px;
            height: 23px;
            border-radius: 50%;
            background: #FFFFFF;
            color: var(--bronze-dark);
            font-size: 0.74rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .step-text strong {
            display: block;
            font-size: 0.8rem;
            margin-bottom: 1px;
        }

        .step-text span {
            display: block;
            font-size: 0.74rem;
            line-height: 1.4;
            color: rgba(255, 255, 255, 0.84);
        }

        /* ── Panel Kanan (Form Pendaftaran Ringkas) ── */
        .reg-form-panel {
            padding: 20px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .reg-top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .back-home-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            padding: 5px 11px;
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
            font-size: 0.72rem;
            font-weight: 600;
            color: #15803D;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .reg-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .reg-header img {
            height: 40px;
            width: auto;
            object-fit: contain;
            flex-shrink: 0;
        }

        .reg-header h1 {
            margin: 0 0 2px 0;
            font-size: 1.26rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.02em;
        }

        .reg-header p {
            margin: 0;
            font-size: 0.81rem;
            color: var(--muted);
        }

        .info-banner {
            display: flex;
            align-items: center;
            gap: 9px;
            background: var(--linen);
            border: 1px solid var(--border);
            border-left: 3.5px solid var(--bronze);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.78rem;
            color: #5B4229;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .alert-danger {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 0.79rem;
            margin-bottom: 12px;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 16px;
        }

        .form-section {
            background: #FCFAF7;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 12px 16px 4px;
            margin-bottom: 12px;
        }

        .form-section-title {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.81rem;
            font-weight: 700;
            color: var(--bronze);
            margin: 0 0 10px 0;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--border);
        }

        .section-badge {
            background: var(--bronze);
            color: #FFFFFF;
            font-size: 0.68rem;
            font-weight: 800;
            width: 18px;
            height: 18px;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: 1.15fr 1fr 0.95fr;
            gap: 12px;
        }

        .field-group {
            margin-bottom: 9px;
        }

        .field-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 4px;
        }

        .req {
            color: #DC2626;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .field-control {
            width: 100%;
            height: 38px;
            padding: 0 11px;
            border: 1.5px solid #CBD5E1;
            border-radius: 9px;
            font-family: inherit;
            font-size: 0.86rem;
            color: var(--ink);
            background: #FFFFFF;
            transition: all 0.18s ease;
        }

        .field-control.has-toggle {
            padding-right: 36px;
        }

        .field-control::placeholder {
            color: #94A3B8;
        }

        .field-control:focus {
            outline: none;
            border-color: var(--bronze);
            box-shadow: 0 0 0 3px rgba(124, 88, 50, 0.14);
        }

        .toggle-pass-btn {
            position: absolute;
            right: 8px;
            background: transparent;
            border: none;
            color: #64748B;
            cursor: pointer;
            padding: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .toggle-pass-btn:hover {
            color: var(--bronze);
            background: var(--linen);
        }

        .error-msg {
            color: #DC2626;
            font-size: 0.74rem;
            font-weight: 500;
            margin-top: 3px;
            display: block;
        }

        .btn-register {
            width: 100%;
            height: 42px;
            margin-top: 2px;
            background: linear-gradient(135deg, var(--bronze) 0%, var(--bronze-dark) 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 11px;
            font-family: inherit;
            font-size: 0.9rem;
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

        .btn-register:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 14px 24px -8px rgba(124, 88, 50, 0.65);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .login-footer {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #F1F5F9;
            text-align: center;
            font-size: 0.83rem;
            color: var(--muted);
        }

        .login-footer a {
            color: var(--bronze);
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* ── Responsif Tablet & Ponsel ── */
        @media (max-width: 980px) {
            .reg-card {
                grid-template-columns: 1fr;
                max-width: 680px;
            }
            .reg-brand-panel {
                display: none;
            }
            .reg-form-panel {
                padding: 26px 24px;
            }
            .grid-3 {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 620px) {
            .reg-shell {
                padding: 16px 12px;
            }
            .reg-form-panel {
                padding: 22px 16px;
            }
            .grid-2, .grid-3 {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .reg-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .field-control {
                height: 42px;
            }
        }
    </style>
</head>

<body>
    <main class="reg-shell">
        <div class="reg-card">
            
            <section class="reg-brand-panel" aria-hidden="true">
                <div>
                    <div class="brand-badge">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                        </svg>
                        Aktivasi Mandiri Jemaat
                    </div>

                    <div class="brand-hero">
                        <h2>Bergabung dalam Portal Jemaat Digital</h2>
                        <p>
                            Daftarkan akun pribadi Anda untuk mengakses riwayat keanggotaan, pengajuan sakramen,
                            dan surat keterangan gereja secara online.
                        </p>
                    </div>
                </div>

                <div class="step-list">
                    <div class="step-item">
                        <span class="step-num">1</span>
                        <div class="step-text">
                            <strong>Verifikasi NIK &amp; Tanggal Lahir</strong>
                            <span>Sistem mencocokkan identitas Anda dengan data induk jemaat GKI Betlehem.</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <span class="step-num">2</span>
                        <div class="step-text">
                            <strong>Konfirmasi Kode OTP Email</strong>
                            <span>Kode verifikasi 6 digit dikirimkan ke alamat email aktif Anda.</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <span class="step-num">3</span>
                        <div class="step-text">
                            <strong>Langsung Siap Digunakan</strong>
                            <span>Akun otomatis terhubung dengan profil keanggotaan Anda setelah verifikasi OTP.</span>
                        </div>
                    </div>
                </div>
            </section>

            
            <section class="reg-form-panel">
                <div class="reg-top-nav">
                    <a href="<?php echo e(url('/')); ?>" class="back-home-pill">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        Beranda
                    </a>
                    <span class="security-pill">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        Verifikasi OTP Aman
                    </span>
                </div>

                <div class="reg-header">
                    <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem">
                    <div>
                        <h1>Daftar Akun Jemaat</h1>
                        <p>Aktivasi akun mandiri warga jemaat GKI Betlehem DOK II Jayapura</p>
                    </div>
                </div>

                <div class="info-banner">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7C5832" stroke-width="2.2" style="flex-shrink:0;">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <div>
                        <strong>Pencocokan Otomatis:</strong> Pastikan <strong>NIK (16 digit)</strong> dan <strong>Tanggal Lahir</strong> sesuai data induk jemaat agar akun langsung aktif setelah verifikasi OTP.
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div class="alert-danger">
                        <ul>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><?php echo e($error); ?></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form action="<?php echo e(route('register.post')); ?>" method="POST" autocomplete="on">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_auth_ts" value="<?php echo e(\Illuminate\Support\Facades\Crypt::encryptString((string) time())); ?>">
                    <input type="hidden" name="_browser_fp" class="browser-fp-field" value="">

                    
                    <div style="position:absolute; left:-9999px; opacity:0; pointer-events:none;" aria-hidden="true">
                        <label for="company_website">Company Website</label>
                        <input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
                    </div>

                    
                    <div class="form-section">
                        <h2 class="form-section-title">
                            <span class="section-badge">1</span>
                            Data Jemaat (Verifikasi Keanggotaan)
                        </h2>

                        <div class="grid-2">
                            <div class="field-group">
                                <label for="nik">Nomor Induk Kependudukan (NIK) <span class="req">*</span></label>
                                <input type="text" id="nik" name="nik" class="field-control"
                                    value="<?php echo e(old('nik')); ?>" maxlength="16" inputmode="numeric"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16)"
                                    placeholder="16 digit NIK sesuai KTP" required autofocus>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="field-group">
                                <label for="tanggal_lahir">Tanggal Lahir <span class="req">*</span></label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="field-control"
                                    value="<?php echo e(old('tanggal_lahir')); ?>" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="field-group">
                                <label for="nama">Nama Lengkap <span class="req">*</span></label>
                                <input type="text" id="nama" name="nama" class="field-control"
                                    value="<?php echo e(old('nama')); ?>" placeholder="Sesuai data jemaat / KTP" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="field-group">
                                <label for="id_sektor">Wilayah Sektor (Konfirmasi)</label>
                                <select id="id_sektor" name="id_sektor" class="field-control">
                                    <option value="">-- Pilih Sektor (Opsional) --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sektor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($sektor->id); ?>" <?php echo e(old('id_sektor') == $sektor->id ? 'selected' : ''); ?>>
                                            <?php echo e($sektor->nama_wilayah); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_sektor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="form-section">
                        <h2 class="form-section-title">
                            <span class="section-badge">2</span>
                            Data Akun &amp; Keamanan Login
                        </h2>

                        <div class="grid-3">
                            <div class="field-group">
                                <label for="email">Alamat Email Aktif <span class="req">*</span></label>
                                <input type="email" id="email" name="email" class="field-control"
                                    value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="field-group">
                                <label for="no_hp">No. Telepon / WA <span class="req">*</span></label>
                                <input type="tel" id="no_hp" name="no_hp" class="field-control"
                                    value="<?php echo e(old('no_hp')); ?>" inputmode="tel"
                                    placeholder="08xxxxxxxxxx" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="field-group">
                                <label for="username">Username (Opsional)</label>
                                <input type="text" id="username" name="username" class="field-control"
                                    value="<?php echo e(old('username')); ?>" placeholder="Otomatis dari email">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="field-group">
                                <label for="password">Kata Sandi <span class="req">*</span></label>
                                <div class="input-wrap">
                                    <input type="password" id="password" name="password" class="field-control has-toggle"
                                        placeholder="Min. 8 karakter (Huruf & Angka)" required>
                                    <button type="button" class="toggle-pass-btn" onclick="toggleRegPassword('password', this)"
                                        aria-label="Tampilkan atau sembunyikan kata sandi">
                                        <svg class="eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="eye-off" style="display:none;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/>
                                        </svg>
                                    </button>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="field-group">
                                <label for="password_confirmation">Konfirmasi Kata Sandi <span class="req">*</span></label>
                                <div class="input-wrap">
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="field-control has-toggle" placeholder="Ulangi kata sandi" required>
                                    <button type="button" class="toggle-pass-btn" onclick="toggleRegPassword('password_confirmation', this)"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                                        <svg class="eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        <svg class="eye-off" style="display:none;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-register">
                        <span>DAFTAR &amp; KIRIM KODE OTP</span>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <div class="login-footer">
                    <span>Sudah memiliki akun jemaat?</span>
                    <a href="<?php echo e(route('login')); ?>">Masuk di sini →</a>
                </div>
            </section>
        </div>
    </main>

    <script>
        function toggleRegPassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const eyeOpen = btn.querySelector('.eye-open');
            const eyeOff = btn.querySelector('.eye-off');

            if (input.type === 'password') {
                input.type = 'text';
                if (eyeOpen) eyeOpen.style.display = 'none';
                if (eyeOff) eyeOff.style.display = 'inline';
            } else {
                input.type = 'password';
                if (eyeOpen) eyeOpen.style.display = 'inline';
                if (eyeOff) eyeOff.style.display = 'none';
            }
        }
    </script>
<script>document.querySelectorAll(".browser-fp-field").forEach(function(el){el.value=btoa(navigator.userAgent+"|"+screen.width+"x"+screen.height+"|"+Intl.DateTimeFormat().resolvedOptions().timeZone).slice(0,48);});</script>
</body>

</html>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/auth/register.blade.php ENDPATH**/ ?>