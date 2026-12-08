<?php $__env->startSection('title', 'Detail Surat Keterangan'); ?>
<?php $__env->startSection('content'); ?>

<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 10px;">
        <a href="<?php echo e(route('admin.surat-keterangan.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">
            &larr; Kembali ke Daftar
        </a>
    </div>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom: 4px;"><?php echo e($suratKeterangan->jenis_surat); ?></h2>
            <p style="color: #64748b; font-size: 0.88rem; margin: 0;">
                Diajukan <?php echo e(\Carbon\Carbon::parse($suratKeterangan->tanggal_pengajuan)->translatedFormat('d F Y')); ?>

                &mdash; <?php echo e($suratKeterangan->jemaat->nama); ?>

            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <?php
                $statusStyle = match($suratKeterangan->status) {
                    'Disetujui' => 'background:#dcfce7; color:#166534;',
                    'Menunggu'  => 'background:#fef9c3; color:#854d0e;',
                    'Ditolak'   => 'background:#fee2e2; color:#991b1b;',
                    default     => 'background:#f1f5f9; color:#64748b;',
                };
            ?>
            <span style="<?php echo e($statusStyle); ?> padding: 6px 18px; border-radius: 999px; font-size: 0.82rem; font-weight: 700;">
                <?php echo e($suratKeterangan->status); ?>

            </span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->berkas_surat): ?>
                <a href="<?php echo e(route('admin.surat-keterangan.download', $suratKeterangan)); ?>"
                    style="padding: 9px 18px; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; border-radius: 8px; font-size: 0.88rem; font-weight: 600; text-decoration: none;">
                    Unduh Surat
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <button onclick="document.getElementById('modalVerifikasi').style.display='flex'"
                style="padding: 9px 20px; background: #8C643E; color: #fff; border: none; border-radius: 8px; font-size: 0.88rem; font-weight: 600; cursor: pointer;">
                Verifikasi
            </button>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    
    <div class="admin-card" style="padding: 20px;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">Identitas Pemohon</div>
        <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
            <tr>
                <td style="padding: 6px 0; color: #64748b; width: 40%;">Nama Lengkap</td>
                <td style="padding: 6px 0; font-weight: 600; color: #1e293b;"><?php echo e($suratKeterangan->jemaat->nama); ?></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Wilayah Sektor</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($suratKeterangan->jemaat->sektor?->nama_wilayah ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">NIK</td>
                <td style="padding: 6px 0; font-family: monospace; color: #334155;"><?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $suratKeterangan->jemaat->nik ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($suratKeterangan->jemaat->nik ?? null)]); ?>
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
            <tr>
                <td style="padding: 6px 0; color: #64748b;">No. Telepon</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($suratKeterangan->jemaat->no_tlp ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Status Keanggotaan</td>
                <td style="padding: 6px 0; font-weight: 600; color: #334155;"><?php echo e($suratKeterangan->jemaat->status_keanggotaan); ?></td>
            </tr>
        </table>
    </div>

    
    <div class="admin-card" style="padding: 20px; border-left: 3px solid #8C643E;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #8C643E; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f8f3ee;">Detail Permohonan</div>
        <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
            <tr>
                <td style="padding: 6px 0; color: #64748b; width: 40%;">Jenis Surat</td>
                <td style="padding: 6px 0; font-weight: 600; color: #1e293b;"><?php echo e($suratKeterangan->jenis_surat); ?></td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->tujuan_gereja): ?>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Gereja Tujuan</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($suratKeterangan->tujuan_gereja); ?></td>
            </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->asal_gereja): ?>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Gereja Asal</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($suratKeterangan->asal_gereja); ?></td>
            </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->keterangan): ?>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Keterangan</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($suratKeterangan->keterangan); ?></td>
            </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->nomor_surat): ?>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Nomor Surat</td>
                <td style="padding: 6px 0; font-weight: 600; font-family: monospace;"><?php echo e($suratKeterangan->nomor_surat); ?></td>
            </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->tanggal_terbit): ?>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Tanggal Terbit</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e(\Carbon\Carbon::parse($suratKeterangan->tanggal_terbit)->translatedFormat('d F Y')); ?></td>
            </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </table>
    </div>
</div>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->status !== 'Menunggu'): ?>
    <div class="admin-card" style="padding: 20px; border-left: 3px solid #10b981; margin-bottom: 20px;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #065f46; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f0fdf4;">Hasil Verifikasi</div>
        <div style="font-size: 0.88rem; color: #475569; line-height: 1.7;">
            <div><span style="color: #94a3b8;">Diproses oleh:</span> <strong><?php echo e($suratKeterangan->user->nama ?? 'Sekretariat'); ?></strong></div>
            <div><span style="color: #94a3b8;">Waktu:</span> <?php echo e($suratKeterangan->updated_at->translatedFormat('d F Y, H:i')); ?> WIT</div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->catatan_verifikasi): ?>
                <div style="margin-top: 10px; background: #f8fafc; padding: 10px 14px; border-radius: 6px; border-left: 3px solid #e2e8f0; font-size: 0.85rem;">
                    <span style="color: #94a3b8; display: block; margin-bottom: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">Catatan</span>
                    <?php echo e($suratKeterangan->catatan_verifikasi); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($suratKeterangan->jenis_surat === 'Atestasi Keluar' && $suratKeterangan->status === 'Menunggu'): ?>
    <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 11px 14px; margin-bottom: 20px; font-size: 0.8rem; color: #1e40af; line-height: 1.5;">
        <strong>Perhatian:</strong> Menyetujui surat Atestasi Keluar akan otomatis mengubah status keanggotaan jemaat ini menjadi <strong>Non-Aktif</strong>.
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<div id="modalVerifikasi"
    style="display: none; position: fixed; inset: 0; z-index: 1000; align-items: center; justify-content: center; background: rgba(15,23,42,0.45);"
    onclick="if(event.target===this) this.style.display='none'">

    <div style="background: #fff; border-radius: 12px; width: 100%; max-width: 480px; margin: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-weight: 700; font-size: 1rem; color: #1e293b;">Verifikasi Surat Keterangan</div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;"><?php echo e($suratKeterangan->jenis_surat); ?> &mdash; <?php echo e($suratKeterangan->jemaat->nama); ?></div>
            </div>
            <button onclick="document.getElementById('modalVerifikasi').style.display='none'"
                style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 1.2rem;">&times;</button>
        </div>

        <form action="<?php echo e(route('admin.surat-keterangan.verifikasi', $suratKeterangan)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <div style="padding: 24px;">
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Tindakan <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="status" class="form-control" required>
                        <option value="Disetujui" <?php echo e(old('status', $suratKeterangan->status) == 'Disetujui' ? 'selected' : ''); ?>>Setujui Permohonan</option>
                        <option value="Ditolak" <?php echo e(old('status', $suratKeterangan->status) == 'Ditolak' ? 'selected' : ''); ?>>Tolak Permohonan</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control"
                            placeholder="Contoh: GKI-BTL/AT/2026/001"
                            value="<?php echo e(old('nomor_surat', $suratKeterangan->nomor_surat)); ?>">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" class="form-control"
                            value="<?php echo e(old('tanggal_terbit', $suratKeterangan->tanggal_terbit ? \Carbon\Carbon::parse($suratKeterangan->tanggal_terbit)->format('Y-m-d') : now()->format('Y-m-d'))); ?>">
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Catatan / Alasan</label>
                    <textarea name="catatan_verifikasi" class="form-control" rows="3"
                        placeholder="Catatan untuk jemaat, atau alasan jika ditolak..."><?php echo e(old('catatan_verifikasi', $suratKeterangan->catatan_verifikasi)); ?></textarea>
                </div>
            </div>

            <div style="padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button"
                    onclick="document.getElementById('modalVerifikasi').style.display='none'"
                    style="padding: 9px 20px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; border-radius: 8px; font-size: 0.88rem; cursor: pointer;">
                    Batal
                </button>
                <button type="submit" class="btn-submit" style="padding: 9px 22px; border-radius: 8px; font-size: 0.88rem; font-weight: 600;">
                    Simpan Keputusan
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/surat-keterangan/show.blade.php ENDPATH**/ ?>