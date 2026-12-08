<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/gkiLogo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>?v=<?php echo e(time()); ?>">
</head>

<body class="login-page" style="height: auto; min-height: 100vh; overflow-y: auto; padding: 20px 16px;">
    <div>
        <div class="login-wrapper">
            <div class="login-header">
                <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem">
                <h1>Verifikasi Email</h1>
                <p>Masukkan 6 digit kode OTP yang dikirim ke <strong><?php echo e($email); ?></strong></p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 18px;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li><?php echo e($error); ?></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <div class="alert alert-danger">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(app()->environment('local')): ?>
    <?php
        $devOtp = \App\Models\EmailVerification::where('id_user', Auth::id())->whereNull('verified_at')->latest('id')->first()?->otp_code;
    ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($devOtp): ?>
        <div style="background:#eff6ff; border:1px dashed #3b82f6; color:#1e40af; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:0.85rem; text-align:center;">
            <strong>[Mode Development]</strong> Kode OTP Anda: <span style="font-family:monospace; font-size:1.05rem; font-weight:700; letter-spacing:2px;"><?php echo e($devOtp); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<form action="<?php echo e(route('verification.verify')); ?>" method="POST">
                <?php echo csrf_field(); ?>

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
                <form action="<?php echo e(route('verification.resend')); ?>" method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" id="resendBtn"
                        style="background: none; border: none; color: #8C643E; font-weight: 600; font-size: 0.875rem; cursor: pointer; padding: 4px 8px;"
                        <?php echo e(($cooldownSeconds ?? 0) > 0 ? 'disabled' : ''); ?>>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($cooldownSeconds ?? 0) > 0): ?>
                            Kirim Ulang Kode OTP (<span id="cooldownCount"><?php echo e($cooldownSeconds); ?></span>d)
                        <?php else: ?>
                            Kirim Ulang Kode OTP
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>
                </form>

                <div style="margin-top: 12px;">
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" style="background: none; border: none; color: #64748b; font-size: 0.82rem; cursor: pointer;">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="back-to-home">
            <a href="<?php echo e(url('/')); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($cooldownSeconds ?? 0) > 0): ?>
        <script>
            (function () {
                let remaining = <?php echo e((int) $cooldownSeconds); ?>;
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
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>

</html>

<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/auth/verify-email.blade.php ENDPATH**/ ?>