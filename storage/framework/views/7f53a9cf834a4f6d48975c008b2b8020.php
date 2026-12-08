<?php $__env->startSection('title', 'Verifikasi Akun Jemaat'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px;">
    <h2 class="page-greeting" style="margin-bottom: 4px;">Verifikasi Pendaftaran Akun Jemaat</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Tinjau kecocokan data pendaftaran mandiri dengan data keanggotaan warga jemaat</p>
</div>


<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Menunggu Verifikasi</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;"><?php echo e($totalMenunggu); ?></div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Akun Terverifikasi (Aktif)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;"><?php echo e($totalAktif); ?></div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Pendaftaran Ditolak</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;"><?php echo e($totalDitolak); ?></div>
    </div>
</div>


<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="<?php echo e(route('admin.verifikasi-jemaat.index')); ?>" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status Akun:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="Menunggu Verifikasi" <?php echo e($status == 'Menunggu Verifikasi' ? 'selected' : ''); ?>>Menunggu Verifikasi</option>
                <option value="Aktif" <?php echo e($status == 'Aktif' ? 'selected' : ''); ?>>Aktif</option>
                <option value="Ditolak" <?php echo e($status == 'Ditolak' ? 'selected' : ''); ?>>Ditolak</option>
                <option value="" <?php echo e($status == '' ? 'selected' : ''); ?>>Semua Status</option>
            </select>
        </div>
    </form>
</div>


<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Nama Jemaat</th>
                    <th style="width: 140px;">NIK</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 130px;">Tgl Daftar</th>
                    <th style="width: 140px; text-align: center;">Status Akun</th>
                    <th style="width: 160px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $jemaatList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $stAkun = $item->status_akun ?: $item->status_keanggotaan;
                    ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($jemaatList->firstItem() + $i); ?></td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;"><?php echo e($item->nama); ?></div>
                            <div style="font-size: 0.8rem; color: #94a3b8;">
                                <i class="fas fa-envelope"></i> <?php echo e($item->user->email ?? $item->email ?? '-'); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->user?->no_hp || $item->no_tlp): ?>
                                    &bull; <i class="fas fa-phone"></i> <?php echo e($item->user?->no_hp ?? $item->no_tlp); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div style="font-size: 0.75rem; margin-top: 2px; color: <?php echo e($item->user?->email_verified_at ? '#059669' : '#d97706'); ?>;">
                                <?php echo e($item->user?->email_verified_at ? 'Email Terverifikasi' : 'Belum Verifikasi Email (OTP)'); ?>

                            </div>
                        </td>
                        <td style="font-size: 0.85rem; font-family: monospace; color: #475569; font-weight: 600;"><?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $item->nik]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item->nik)]); ?>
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
                        <td style="font-size: 0.85rem; color: #475569;"><?php echo e($item->sektor?->nama_wilayah ?? 'Jemaat Induk'); ?></td>
                        <td style="font-size: 0.85rem; color: #64748b;">
                            <?php echo e($item->user ? $item->user->created_at->format('d/m/Y H:i') : ($item->tanggal_bergabung ? \Carbon\Carbon::parse($item->tanggal_bergabung)->format('d/m/Y') : '-')); ?>

                        </td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e(match($stAkun) {
                                'Aktif' => 'green',
                                'Menunggu Verifikasi' => 'yellow',
                                'Ditolak' => 'red',
                                default => 'gray'
                            }); ?>"><?php echo e($stAkun); ?></span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 6px; align-items: center; justify-content: center;">
                                <a href="<?php echo e(route('admin.verifikasi-jemaat.show', $item)); ?>" class="btn-sm btn-info" title="Periksa Detail Pendaftaran" style="padding: 5px 10px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-eye"></i> Detail
                                </a>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($stAkun === 'Menunggu Verifikasi'): ?>
                                    <form action="<?php echo e(route('admin.verifikasi-jemaat.verifikasi', $item)); ?>" method="POST" style="display: inline;">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="status_akun" value="Aktif">
                                        <button type="submit" class="btn-sm btn-edit" title="Setujui Akun" onclick="return confirm('Setujui pendaftaran akun untuk <?php echo e($item->nama); ?>?')" style="padding: 5px 9px;">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn-sm btn-delete" title="Tolak Pendaftaran"
                                        onclick="openRejectModal('<?php echo e(route('admin.verifikasi-jemaat.verifikasi', $item)); ?>', '<?php echo e(addslashes($item->nama)); ?>')"
                                        style="padding: 5px 9px;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-user-check" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada data pendaftaran akun pada status ini.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jemaatList->hasPages()): ?>
        <div class="pagination-wrapper" style="padding: 16px;"><?php echo e($jemaatList->links()); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>


<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTolakJemaat','title' => 'Tolak Pendaftaran Akun','icon' => 'fas fa-times-circle','maxWidth' => '480px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTolakJemaat','title' => 'Tolak Pendaftaran Akun','icon' => 'fas fa-times-circle','maxWidth' => '480px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <form id="formTolakJemaat" method="POST" action="">
        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <input type="hidden" name="status_akun" value="Ditolak">
        <div class="modal-body">
            <p style="font-size: 0.9rem; color: #334155; margin-bottom: 12px;">
                Anda akan menolak pendaftaran akun untuk <strong id="rejectJemaatNama"></strong>.
            </p>
            <div class="form-group">
                <label>Alasan Penolakan <span class="required">*</span></label>
                <textarea name="catatan" class="form-control" rows="3" required
                    placeholder="Tuliskan alasan penolakan secara jelas untuk disampaikan kepada jemaat..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-admin-secondary" onclick="closeModal('modalTolakJemaat')">Batal</button>
            <button type="submit" class="btn-sm btn-hapus" style="padding: 9px 18px; border-radius: 8px;">Kirim Penolakan</button>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function openRejectModal(actionUrl, nama) {
        document.getElementById('formTolakJemaat').action = actionUrl;
        document.getElementById('rejectJemaatNama').textContent = nama;
        openModal('modalTolakJemaat');
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/verifikasi-jemaat/index.blade.php ENDPATH**/ ?>