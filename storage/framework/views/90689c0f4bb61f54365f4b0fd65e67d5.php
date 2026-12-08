<?php $__env->startSection('title', 'Detail Verifikasi Akun Jemaat'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
    <div>
        <a href="<?php echo e(route('admin.verifikasi-jemaat.index')); ?>" style="color: #64748b; text-decoration: none; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 6px;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Verifikasi
        </a>
        <h2 class="page-greeting" style="margin: 0;">Detail Verifikasi Akun: <?php echo e($jemaat->nama); ?></h2>
    </div>
    <div>
        <?php
            $currentStatus = $jemaat->status_akun ?: $jemaat->status_keanggotaan;
        ?>
        <span class="badge <?php echo e(match($currentStatus) {
            'Aktif' => 'green',
            'Menunggu Verifikasi' => 'yellow',
            'Ditolak' => 'red',
            default => 'gray'
        }); ?>" style="font-size: 0.95rem; padding: 6px 14px;">
            Status Akun: <?php echo e($currentStatus); ?>

        </span>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    
    <div class="admin-card" style="padding: 24px;">
        <h3 style="font-size: 1.05rem; font-weight: 600; color: #8C643E; margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
            <i class="fas fa-user-lock"></i> Informasi Akun Login (User)
        </h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem; width: 38%;">Nama Akun</td>
                <td style="padding: 8px 0; font-weight: 600; color: #1e293b; font-size: 0.9rem;"><?php echo e($jemaat->user->nama ?? '-'); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Username</td>
                <td style="padding: 8px 0; font-family: monospace; color: #1e293b; font-size: 0.9rem;"><?php echo e($jemaat->user->username ?? '-'); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Email Login</td>
                <td style="padding: 8px 0; color: #1e293b; font-size: 0.9rem;">
                    <?php echo e($jemaat->user->email ?? '-'); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jemaat->user?->email_verified_at): ?>
                        <span class="badge green" style="margin-left: 6px; font-size: 0.72rem;">Terverifikasi OTP</span>
                    <?php else: ?>
                        <span class="badge yellow" style="margin-left: 6px; font-size: 0.72rem;">Belum Verifikasi Email</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">No. Telepon Akun</td>
                <td style="padding: 8px 0; color: #1e293b; font-size: 0.9rem;"><?php echo e($jemaat->user->no_hp ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Waktu Pendaftaran</td>
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">
                    <?php echo e($jemaat->user ? $jemaat->user->created_at->translatedFormat('d F Y, H:i') : '-'); ?> WIT
                </td>
            </tr>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jemaat->catatan_verifikasi): ?>
            <div style="margin-top: 20px; background: #fef2f2; border: 1px solid #fee2e2; border-radius: 8px; padding: 12px 14px;">
                <div style="font-size: 0.82rem; font-weight: 600; color: #b91c1c; margin-bottom: 4px;">
                    <i class="fas fa-exclamation-circle"></i> Catatan Penolakan:
                </div>
                <div style="font-size: 0.88rem; color: #7f1d1d;"><?php echo e($jemaat->catatan_verifikasi); ?></div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="admin-card" style="padding: 24px;">
        <h3 style="font-size: 1.05rem; font-weight: 600; color: #8C643E; margin-top: 0; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
            <i class="fas fa-id-card"></i> Data Keanggotaan Jemaat Terdaftar
        </h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem; width: 38%;">NIK KTP</td>
                <td style="padding: 8px 0; font-family: monospace; font-weight: 600; color: #1e293b; font-size: 0.9rem;"><?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $jemaat->nik]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($jemaat->nik)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c59ca4d47e316cc9ee80020ed553423)): ?>
<?php $attributes = $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423; ?>
<?php unset($__attributesOriginal3c59ca4d47e316cc9ee80020ed553423); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c59ca4d47e316cc9ee80020ed553423)): ?>
<?php $component = $__componentOriginal3c59ca4d47e316cc9ee80020ed553423; ?>
<?php unset($__componentOriginal3c59ca4d47e316cc9ee80020ed553423); ?>
<?php endif; ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Nama Tercatat</td>
                <td style="padding: 8px 0; font-weight: 600; color: #1e293b; font-size: 0.9rem;"><?php echo e($jemaat->nama); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Wilayah Sektor</td>
                <td style="padding: 8px 0; color: #1e293b; font-size: 0.9rem;"><?php echo e($jemaat->sektor?->nama_wilayah ?? 'Jemaat Induk'); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Jenis Kelamin</td>
                <td style="padding: 8px 0; color: #1e293b; font-size: 0.9rem;"><?php echo e($jemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">TTL</td>
                <td style="padding: 8px 0; color: #1e293b; font-size: 0.9rem;">
                    <?php echo e($jemaat->tempat_lahir ?? '-'); ?>, <?php echo e($jemaat->tanggal_lahir ? $jemaat->tanggal_lahir->translatedFormat('d F Y') : '-'); ?>

                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f8fafc;">
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Status Keanggotaan</td>
                <td style="padding: 8px 0; color: #1e293b; font-size: 0.9rem;">
                    <span class="badge green"><?php echo e($jemaat->status_keanggotaan); ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-size: 0.88rem;">Alamat Domisili</td>
                <td style="padding: 8px 0; color: #1e293b; font-size: 0.9rem;"><?php echo e($jemaat->alamat ?? '-'); ?></td>
            </tr>
        </table>
    </div>
</div>


<div class="admin-card" style="margin-top: 20px; padding: 24px;">
    <h3 style="font-size: 1rem; font-weight: 600; color: #1e293b; margin-top: 0; margin-bottom: 16px;">
        <i class="fas fa-check-double"></i> Tindakan Verifikasi Sekretaris
    </h3>

    <div style="display: flex; gap: 14px; align-items: flex-start; flex-wrap: wrap;">
        
        <form action="<?php echo e(route('admin.verifikasi-jemaat.verifikasi', $jemaat)); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="status_akun" value="Aktif">
            <button type="submit" class="btn-admin-primary" style="padding: 10px 22px; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px;" onclick="return confirm('Apakah Anda yakin menyetujui akun login untuk jemaat <?php echo e($jemaat->nama); ?>?')">
                <i class="fas fa-check-circle"></i> Setujui Akun Jemaat
            </button>
        </form>

        
        <button type="button" class="btn-sm btn-hapus" style="padding: 10px 20px; font-size: 0.9rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px;" onclick="document.getElementById('rejectBox').style.display = 'block'">
            <i class="fas fa-times-circle"></i> Tolak Pendaftaran
        </button>
    </div>

    
    <div id="rejectBox" style="display: none; margin-top: 20px; background: #fff5f5; border: 1px solid #fed7d7; border-radius: 10px; padding: 18px;">
        <form action="<?php echo e(route('admin.verifikasi-jemaat.verifikasi', $jemaat)); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="status_akun" value="Ditolak">
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.88rem; font-weight: 600; color: #9b2c2c; margin-bottom: 6px;">
                    Alasan Penolakan Pendaftaran: <span style="color: #e53e3e;">*</span>
                </label>
                <textarea name="catatan" class="form-control" rows="3" placeholder="Tuliskan alasan penolakan secara jelas untuk disampaikan kepada jemaat..." required style="width: 100%; box-sizing: border-box;"></textarea>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-sm btn-hapus" style="padding: 8px 18px; font-size: 0.88rem; border-radius: 6px;">
                    <i class="fas fa-paper-plane"></i> Kirim Penolakan
                </button>
                <button type="button" class="btn-admin-secondary" style="padding: 8px 16px; font-size: 0.88rem; border-radius: 6px;" onclick="document.getElementById('rejectBox').style.display = 'none'">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/verifikasi-jemaat/show.blade.php ENDPATH**/ ?>