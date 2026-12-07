<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Jemaat - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/gkiLogo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>?v=<?php echo e(time()); ?>">
    <style>
        body.login-page.register-page {
            height: auto;
            min-height: 100vh;
            overflow-y: auto;
            align-items: flex-start;
            padding: 32px 16px;
        }
        .register-shell {
            width: 100%;
            max-width: 640px;
            margin: auto;
        }
        .login-page .register-container {
            max-width: 640px;
            padding: 2.5rem 2.25rem;
        }
        .section-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 18px 4px;
            margin-bottom: 18px;
            background: #f8fafc;
        }
        .section-heading {
            font-size: 0.9rem;
            font-weight: 700;
            color: #8C643E;
            margin: 0 0 14px 0;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .form-field {
            margin-bottom: 14px;
        }
        .form-field label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-field .req {
            color: #dc2626;
        }
        .form-field input,
        .form-field select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #1e293b;
            background-color: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
        }
        .form-field input:focus,
        .form-field select:focus {
            outline: none;
            border-color: #8C643E;
            box-shadow: 0 0 0 3px rgba(140, 100, 62, 0.14);
        }
        .error-msg {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 4px;
            display: block;
        }
        .info-box-nik {
            background: #fdf8f6;
            border: 1px solid #e7d3bf;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.84rem;
            color: #6b4423;
            margin-bottom: 18px;
            line-height: 1.5;
        }
        @media (max-width: 600px) {
            body.login-page.register-page {
                padding: 18px 10px;
            }
            .login-page .register-container {
                padding: 1.75rem 1.25rem;
            }
            .form-grid-2 {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body class="login-page register-page">
    <div class="register-shell">
        <div class="login-wrapper register-container">
            <div class="login-header" style="margin-bottom: 1.5rem;">
                <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem">
                <h1>Daftar Akun Jemaat</h1>
                <p>Aktivasi akun mandiri untuk warga jemaat GKI Betlehem DOK II Jayapura</p>
            </div>

            <div class="info-box-nik">
                <strong>Catatan:</strong> Pendaftaran mandiri ditujukan bagi jemaat yang sudah tercatat di gereja. NIK akan dicocokkan dengan data keanggotaan, lalu kode OTP dikirim ke email Anda.
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="alert alert-danger" style="margin-bottom: 18px;">
                    <ul style="margin: 0; padding-left: 18px;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li><?php echo e($error); ?></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form action="<?php echo e(route('register.post')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                
                <div class="section-box">
                    <h2 class="section-heading">1. Data Jemaat (Verifikasi Keanggotaan)</h2>

                    <div class="form-field">
                        <label for="nik">Nomor Induk Kependudukan (NIK) <span class="req">*</span></label>
                        <input type="text" id="nik" name="nik" value="<?php echo e(old('nik')); ?>" maxlength="16"
                            inputmode="numeric" placeholder="Masukkan 16 digit NIK sesuai data jemaat" required autofocus>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-field">
                            <label for="nama">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" id="nama" name="nama" value="<?php echo e(old('nama')); ?>"
                                placeholder="Sesuai data jemaat / KTP" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="id_sektor">Wilayah Sektor (Konfirmasi)</label>
                            <select id="id_sektor" name="id_sektor">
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

                
                <div class="section-box">
                    <h2 class="section-heading">2. Data Akun Login</h2>

                    <div class="form-grid-2">
                        <div class="form-field">
                            <label for="email">Alamat Email <span class="req">*</span></label>
                            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                                placeholder="nama@email.com" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="no_hp">No. Telepon / WhatsApp <span class="req">*</span></label>
                            <input type="text" id="no_hp" name="no_hp" value="<?php echo e(old('no_hp')); ?>"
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
                    </div>

                    <div class="form-field">
                        <label for="username">Username (Opsional)</label>
                        <input type="text" id="username" name="username" value="<?php echo e(old('username')); ?>"
                            placeholder="Kosongkan untuk dibuat otomatis dari email">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-field">
                            <label for="password">Password <span class="req">*</span></label>
                            <input type="password" id="password" name="password"
                                placeholder="Minimal 6 karakter" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="error-msg"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="form-field">
                            <label for="password_confirmation">Konfirmasi Password <span class="req">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit" style="margin-top: 4px;">
                    DAFTAR &amp; KIRIM KODE OTP
                </button>
            </form>

            <div style="margin-top: 22px; padding-top: 16px; border-top: 1px solid #f1f5f9; text-align: center;">
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 6px;">Sudah memiliki akun?</div>
                <a href="<?php echo e(route('login')); ?>" style="display: inline-block; font-size: 0.9rem; color: #8C643E; font-weight: 600; text-decoration: none;"
                    onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                    Masuk di sini
                </a>
            </div>
        </div>

        <div class="back-to-home" style="margin-top: 1.5rem;">
            <a href="<?php echo e(url('/')); ?>">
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
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/auth/register.blade.php ENDPATH**/ ?>