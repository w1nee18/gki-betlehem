<?php $__env->startSection('title', 'Detail Pengajuan Sakramen'); ?>
<?php $__env->startSection('content'); ?>

<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 10px;">
        <a href="<?php echo e(route('admin.pengajuan-sakramen.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">
            &larr; Kembali ke Daftar
        </a>
    </div>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom: 4px;"><?php echo e($pengajuanSakramen->jenis_sakramen); ?></h2>
            <p style="color: #64748b; font-size: 0.88rem; margin: 0;">
                Diajukan <?php echo e(\Carbon\Carbon::parse($pengajuanSakramen->tanggal_pengajuan)->translatedFormat('d F Y')); ?>

                &mdash; <?php echo e($pengajuanSakramen->jemaat->nama); ?>

            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <?php
                $statusStyle = match($pengajuanSakramen->status) {
                    'Disetujui'           => 'background:#dcfce7; color:#166534;',
                    'Menunggu Verifikasi' => 'background:#fef9c3; color:#854d0e;',
                    'Ditolak'             => 'background:#fee2e2; color:#991b1b;',
                    default               => 'background:#f1f5f9; color:#64748b;',
                };
            ?>
            <span style="<?php echo e($statusStyle); ?> padding: 6px 18px; border-radius: 999px; font-size: 0.82rem; font-weight: 700;">
                <?php echo e($pengajuanSakramen->status); ?>

            </span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanSakramen->berkas_resmi): ?>
                <a href="<?php echo e(route('admin.pengajuan-sakramen.download', $pengajuanSakramen)); ?>"
                    style="padding: 9px 18px; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; border-radius: 8px; font-size: 0.88rem; font-weight: 600; text-decoration: none;">
                    Unduh Sertifikat
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            
            <button onclick="document.getElementById('modalVerifikasi').style.display='flex'"
                style="padding: 9px 20px; background: #8C643E; color: #fff; border: none; border-radius: 8px; font-size: 0.88rem; font-weight: 600; cursor: pointer;">
                Verifikasi
            </button>
        </div>
    </div>
</div>


<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <div class="admin-card" style="padding: 20px;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">Identitas Pemohon</div>
        <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
            <tr>
                <td style="padding: 6px 0; color: #64748b; width: 40%;">Nama Lengkap</td>
                <td style="padding: 6px 0; font-weight: 600; color: #1e293b;"><?php echo e($pengajuanSakramen->jemaat->nama); ?></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Wilayah Sektor</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($pengajuanSakramen->jemaat->sektor?->nama_wilayah ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">NIK</td>
                <td style="padding: 6px 0; font-family: monospace; color: #334155;"><?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $pengajuanSakramen->jemaat->nik ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pengajuanSakramen->jemaat->nik ?? null)]); ?>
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
                <td style="padding: 6px 0; color: #64748b;">No. Telepon/WA</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($pengajuanSakramen->jemaat->no_tlp ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Alamat Domisili</td>
                <td style="padding: 6px 0; color: #334155;"><?php echo e($pengajuanSakramen->jemaat->alamat ?? '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Status Baptis / Sidi</td>
                <td style="padding: 6px 0; font-size: 0.85rem;">
                    <span style="color: <?php echo e($pengajuanSakramen->jemaat->status_baptis ? '#059669' : '#94a3b8'); ?>; font-weight: 600; margin-right: 12px;">
                        Baptis: <?php echo e($pengajuanSakramen->jemaat->status_baptis ? 'Sudah' : 'Belum'); ?>

                    </span>
                    <span style="color: <?php echo e($pengajuanSakramen->jemaat->status_sidi ? '#059669' : '#94a3b8'); ?>; font-weight: 600;">
                        Sidi: <?php echo e($pengajuanSakramen->jemaat->status_sidi ? 'Sudah' : 'Belum'); ?>

                    </span>
                </td>
            </tr>
        </table>
    </div>

    
    <div>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanSakramen->jenis_sakramen === 'Pernikahan' && $pengajuanSakramen->detailPernikahan): ?>
            <div class="admin-card" style="padding: 20px; border-left: 3px solid #fed7aa;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #92400e; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #fef3c7;">Data Pasangan Pernikahan</div>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 40%;">Nama Pasangan</td>
                        <td style="padding: 6px 0; font-weight: 600; color: #1e293b;"><?php echo e($pengajuanSakramen->detailPernikahan->nama_pasangan); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">NIK Pasangan</td>
                        <td style="padding: 6px 0; font-family: monospace;"><?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $pengajuanSakramen->detailPernikahan->nik_pasangan ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pengajuanSakramen->detailPernikahan->nik_pasangan ?? null)]); ?>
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
                        <td style="padding: 6px 0; color: #64748b;">Alamat Pasangan</td>
                        <td style="padding: 6px 0;"><?php echo e($pengajuanSakramen->detailPernikahan->alamat_pasangan ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanSakramen->jenis_sakramen === 'Pemakaman' && $pengajuanSakramen->detailPemakaman): ?>
            <div class="admin-card" style="padding: 20px; border-left: 3px solid #cbd5e1;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">Data Almarhum / Almarhumah</div>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 40%;">Nama Almarhum/ah</td>
                        <td style="padding: 6px 0; font-weight: 600; color: #1e293b;"><?php echo e($pengajuanSakramen->detailPemakaman->nama_almarhum); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Tanggal Wafat</td>
                        <td style="padding: 6px 0;"><?php echo e(\Carbon\Carbon::parse($pengajuanSakramen->detailPemakaman->tanggal_wafat)->translatedFormat('d F Y')); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Lokasi Pemakaman</td>
                        <td style="padding: 6px 0;"><?php echo e($pengajuanSakramen->detailPemakaman->tempat_pemakaman ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($pengajuanSakramen->jenis_sakramen, ['Baptis', 'Sidi']) && !$pengajuanSakramen->detailPernikahan && !$pengajuanSakramen->detailPemakaman): ?>
            <div class="admin-card" style="padding: 20px; border-left: 3px solid #8C643E;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #8C643E; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f8f3ee;">Rencana Pelaksanaan</div>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 40%;">Tanggal Diusulkan</td>
                        <td style="padding: 6px 0; color: #334155;">
                            <?php echo e($pengajuanSakramen->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pengajuanSakramen->tanggal_pelaksanaan)->translatedFormat('d F Y') : 'Menunggu konfirmasi'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Tempat Diusulkan</td>
                        <td style="padding: 6px 0; color: #334155;"><?php echo e($pengajuanSakramen->tempat ?? 'Menunggu konfirmasi'); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanSakramen->status !== 'Menunggu Verifikasi'): ?>
            <div class="admin-card" style="margin-top: 20px; padding: 20px; border-left: 3px solid #10b981;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #065f46; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f0fdf4;">Hasil Verifikasi</div>
                <div style="font-size: 0.88rem; color: #475569; line-height: 1.7;">
                    <div><span style="color: #94a3b8;">Verifikator:</span> <strong><?php echo e($pengajuanSakramen->verifikator->nama ?? 'Sekretariat'); ?></strong></div>
                    <div><span style="color: #94a3b8;">Waktu Keputusan:</span> <?php echo e($pengajuanSakramen->updated_at->translatedFormat('d F Y, H:i')); ?> WIT</div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanSakramen->catatan_verifikasi): ?>
                        <div style="margin-top: 10px; background: #f8fafc; padding: 10px 14px; border-radius: 6px; border-left: 3px solid #e2e8f0; font-size: 0.85rem;">
                            <span style="color: #94a3b8; display: block; margin-bottom: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Catatan</span>
                            <?php echo e($pengajuanSakramen->catatan_verifikasi); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>



<div id="modalVerifikasi"
    style="display: none; position: fixed; inset: 0; z-index: 1000; align-items: center; justify-content: center; background: rgba(15,23,42,0.45);"
    onclick="if(event.target===this) this.style.display='none'">

    <div style="background: #fff; border-radius: 12px; width: 100%; max-width: 480px; margin: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); overflow: hidden;">

        
        <div style="padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-weight: 700; font-size: 1rem; color: #1e293b;">Keputusan Verifikasi</div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;"><?php echo e($pengajuanSakramen->jenis_sakramen); ?> &mdash; <?php echo e($pengajuanSakramen->jemaat->nama); ?></div>
            </div>
            <button onclick="document.getElementById('modalVerifikasi').style.display='none'"
                style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 1.2rem; line-height: 1; padding: 4px 8px;">&times;</button>
        </div>

        
        <form action="<?php echo e(route('admin.pengajuan-sakramen.verifikasi', $pengajuanSakramen)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <div style="padding: 24px;">

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Tindakan <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="status" class="form-control" required>
                        <option value="Disetujui" <?php echo e(old('status', $pengajuanSakramen->status) == 'Disetujui' ? 'selected' : ''); ?>>Setujui Pengajuan</option>
                        <option value="Ditolak"   <?php echo e(old('status', $pengajuanSakramen->status) == 'Ditolak'   ? 'selected' : ''); ?>>Tolak Pengajuan</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 14px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal_pelaksanaan" class="form-control"
                            value="<?php echo e(old('tanggal_pelaksanaan', $pengajuanSakramen->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pengajuanSakramen->tanggal_pelaksanaan)->format('Y-m-d') : '')); ?>">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Tempat Pelaksanaan</label>
                        <input type="text" name="tempat" class="form-control"
                            placeholder="Nama tempat..."
                            value="<?php echo e(old('tempat', $pengajuanSakramen->tempat)); ?>">
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Nomor Sertifikat
                    </label>
                    <input type="text" name="nomor_sertifikat" class="form-control"
                        placeholder="Contoh: GKI-BTL/BAP/2026/001"
                        value="<?php echo e(old('nomor_sertifikat', $pengajuanSakramen->nomor_sertifikat)); ?>">
                    <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">Isi nomor sertifikat untuk otomatis generate PDF, atau unggah scan berkas resmi di bawah.</div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Upload Sertifikat / Surat Resmi (Opsional)</label>
                    <input type="file" name="berkas_resmi" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">Format PDF, JPG, atau PNG (Maks. 5 MB).</div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Catatan / Alasan
                    </label>
                    <textarea name="catatan_verifikasi" class="form-control" rows="3"
                        placeholder="Catatan untuk jemaat, atau alasan jika ditolak..."><?php echo e(old('catatan_verifikasi', $pengajuanSakramen->catatan_verifikasi)); ?></textarea>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($pengajuanSakramen->jenis_sakramen, ['Baptis', 'Sidi'])): ?>
                    <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 11px 14px; margin-bottom: 4px; font-size: 0.8rem; color: #1e40af; line-height: 1.5;">
                        Menyetujui pengajuan ini akan otomatis memperbarui status <strong><?php echo e($pengajuanSakramen->jenis_sakramen); ?></strong> pada profil keanggotaan jemaat.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div style="padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button"
                    onclick="document.getElementById('modalVerifikasi').style.display='none'"
                    style="padding: 9px 20px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; border-radius: 8px; font-size: 0.88rem; font-weight: 500; cursor: pointer;">
                    Batal
                </button>
                <button type="submit" class="btn-submit" style="padding: 9px 22px; border-radius: 8px; font-size: 0.88rem; font-weight: 600;">
                    Simpan Keputusan
                </button>
            </div>
        </form>
    </div>
</div>



<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($pengajuanSakramen->detail_data) || !empty($pengajuanSakramen->dokumen_lampiran)): ?>
<div class="admin-card" style="margin-top: 20px; padding: 24px;">
    <h3 style="font-size: 1.02rem; font-weight: 600; color: #8C643E; margin: 0 0 16px 0; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
        Rincian Data Pelayanan &amp; Berkas Persyaratan (<?php echo e($pengajuanSakramen->jenis_sakramen); ?>)
    </h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($pengajuanSakramen->detail_data)): ?>
        <div>
            <div style="font-size: 0.82rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Data Isian Pemohon</div>
            <table style="width: 100%; border-collapse: collapse;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pengajuanSakramen->detail_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td style="padding: 7px 0; color: #64748b; font-size: 0.86rem; width: 44%;"><?php echo e($key); ?></td>
                        <td style="padding: 7px 0; color: #1e293b; font-weight: 600; font-size: 0.88rem;"><?php echo e($val ?: "-"); ?></td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </table>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($pengajuanSakramen->dokumen_lampiran)): ?>
        <div>
            <div style="font-size: 0.82rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Dokumen Persyaratan Terlampir</div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pengajuanSakramen->dokumen_lampiran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $docPath = $doc["path"] ?? "";
                        $docLabel = $doc["label"] ?? "Dokumen Lampiran";
                    ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 9px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; gap: 10px;">
                        <span style="font-size: 0.85rem; color: #334155; font-weight: 500;"><?php echo e($docLabel); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($docPath && \Illuminate\Support\Facades\Storage::disk("public")->exists($docPath)): ?>
                            <a href="<?php echo e(asset("storage/" . $docPath)); ?>" target="_blank" class="btn-sm btn-info" style="padding: 4px 10px; font-size: 0.78rem; text-decoration: none; white-space: nowrap;">
                                Lihat Berkas
                            </a>
                        <?php else: ?>
                            <span class="badge gray" style="font-size: 0.75rem;">Tidak ditemukan</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/sakramen/show.blade.php ENDPATH**/ ?>