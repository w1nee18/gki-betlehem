

<?php $__env->startSection('title', 'Login - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section section-light"
        style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
        <div class="container" style="width: 100%; max-width: 400px;">
            <div class="card"
                style="padding: 2.5rem; background-color: var(--bg-white); box-shadow: var(--shadow-lg); border-radius: var(--radius-lg); border: 1px solid var(--border-color);">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <h1 class="section-title"
                        style="margin-bottom: 0.5rem; font-size: 2rem; border-bottom: none; padding-bottom: 0;">Login</h1>
                    <style>
                        .section-title::after {
                            display: none;
                        }
                    </style> <!-- Quick override to remove the underline from section-title -->
                    <p style="color: var(--text-muted);">Masuk ke area jemaat</p>
                </div>

                <form action="#" method="POST">
                    <?php echo csrf_field(); ?>
                    <div style="margin-bottom: 1.5rem;">
                        <label for="email"
                            style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-dark);">Email</label>
                        <input type="email" id="email" name="email" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.3s;"
                            onfocus="this.style.borderColor='var(--primary-color)'"
                            onblur="this.style.borderColor='var(--border-color)'">
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <label for="password"
                            style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-dark);">Password</label>
                        <input type="password" id="password" name="password" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 1rem; outline: none; transition: border-color 0.3s;"
                            onfocus="this.style.borderColor='var(--primary-color)'"
                            onblur="this.style.borderColor='var(--border-color)'">
                    </div>

                    <button type="submit" class="btn btn-primary"
                        style="width: 100%; padding: 0.8rem; font-size: 1rem; cursor: pointer;">Masuk</button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="#" style="font-size: 0.9rem; color: var(--text-muted); text-decoration: underline;">Lupa
                        Password?</a>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/auth/login.blade.php ENDPATH**/ ?>