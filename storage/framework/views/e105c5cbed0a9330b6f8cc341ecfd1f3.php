<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/gkiLogo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>?v=<?php echo e(time()); ?>">
</head>

<body class="login-page">
    <div class="login-container">
        <!-- Left Side - Logo (Now White Background) -->
        <div class="login-left">
            <div class="logo-container">
                <a href="<?php echo e(url('/')); ?>" title="Kembali ke Beranda">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="GKI Betlehem Logo">
                </a>
            </div>
        </div>

        <!-- Right Side - Login Form (Now Gradient Background) -->
        <div class="login-right">
            <div class="login-card">
                <div class="login-header">
                    <h1>Halo!</h1>
                    <p>Masuk ke Area Jemaat</p>
                </div>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="alert alert-success">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <form action="#" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <div class="input-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <input type="email" name="email" class="form-input" placeholder="Email Address" required
                                value="<?php echo e(old('email')); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input type="password" name="password" class="form-input" placeholder="Password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-login-submit">Login</button>
                </form>

                <div class="forgot-password">
                    <a href="#">Lupa Password?</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/auth/login.blade.php ENDPATH**/ ?>