<?php $__env->startSection('title', 'Formulir Surat Keterangan'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 8px;">
        <a href="<?php echo e(route('jemaat.surat-keterangan.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">&larr; Kembali ke Riwayat</a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Formulir Pengajuan Surat Keterangan</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Isi formulir berikut untuk ditinjau dan diverifikasi oleh Sekretariat GKI Betlehem</p>
</div>

<div class="admin-card" style="max-width: 760px; padding: 28px;">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 8px; font-size: 0.88rem;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 0; padding-left: 20px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?> <li><?php echo e($error); ?></li> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 24px;">
        <div style="font-size: 0.78rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">Identitas Pemohon</div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; font-size: 0.88rem; color: #334155;">
            <div><span style="color: #94a3b8;">Nama:</span> <strong><?php echo e($jemaat->nama); ?></strong></div>
            <div><span style="color: #94a3b8;">Sektor:</span> <strong><?php echo e($jemaat->sektor?->nama_wilayah ?? '-'); ?></strong></div>
            <div><span style="color: #94a3b8;">NIK:</span> <strong><?php echo e($jemaat->nik ?? '-'); ?></strong></div>
            <div><span style="color: #94a3b8;">No HP:</span> <strong><?php echo e($jemaat->no_tlp ?? '-'); ?></strong></div>
        </div>
    </div>

    <form action="<?php echo e(route('jemaat.surat-keterangan.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="form-group" style="margin-bottom: 16px;">
            <label>Jenis Surat <span class="required">*</span></label>
            <select name="jenis_surat" id="jenis_surat" class="form-control" required onchange="toggleSuratFields()">
                <option value="">— Pilih Jenis Surat —</option>
                <option value="Atestasi Keluar" <?php echo e(old('jenis_surat') == 'Atestasi Keluar' ? 'selected' : ''); ?>>Surat Atestasi Keluar (Pindah Gereja)</option>
                <option value="Atestasi Masuk" <?php echo e(old('jenis_surat') == 'Atestasi Masuk' ? 'selected' : ''); ?>>Surat Atestasi Masuk (Dari Gereja Lain)</option>
                <option value="Keterangan Aktif" <?php echo e(old('jenis_surat') == 'Keterangan Aktif' ? 'selected' : ''); ?>>Surat Keterangan Anggota Aktif</option>
                <option value="Keterangan Lain" <?php echo e(old('jenis_surat') == 'Keterangan Lain' ? 'selected' : ''); ?>>Surat Keterangan Lainnya</option>
            </select>
        </div>

        
        <div id="section_keluar" style="display: none; background: #fffaf0; border: 1px solid #fed7aa; border-radius: 8px; padding: 18px; margin-bottom: 20px;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #92400e; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 14px;">Gereja Tujuan Pindah</div>
            <div class="form-group">
                <label>Nama Gereja Tujuan <span class="required">*</span></label>
                <input type="text" name="tujuan_gereja" id="tujuan_gereja" class="form-control" placeholder="Contoh: GKI Yasmin Bogor" value="<?php echo e(old('tujuan_gereja')); ?>">
            </div>
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; padding: 10px 14px; font-size: 0.8rem; color: #991b1b; margin-top: 10px;">
                <strong>Perhatian:</strong> Jika disetujui, status keanggotaan Anda di GKI Betlehem akan otomatis menjadi <strong>Non-Aktif</strong>.
            </div>
        </div>

        
        <div id="section_masuk" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 18px; margin-bottom: 20px;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #166534; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 14px;">Gereja Asal</div>
            <div class="form-group">
                <label>Nama Gereja Asal <span class="required">*</span></label>
                <input type="text" name="asal_gereja" id="asal_gereja" class="form-control" placeholder="Contoh: HKBP Balikpapan" value="<?php echo e(old('asal_gereja')); ?>">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>Keterangan / Keperluan</label>
            <textarea name="keterangan" class="form-control" rows="3" placeholder="Jelaskan keperluan surat ini (opsional)..."><?php echo e(old('keterangan')); ?></textarea>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <a href="<?php echo e(route('jemaat.surat-keterangan.index')); ?>" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e2e8f0; color: #64748b; text-decoration: none; font-size: 0.88rem;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px; font-size: 0.88rem;">Kirim Pengajuan</button>
        </div>
    </form>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function toggleSuratFields() {
        const jenis = document.getElementById('jenis_surat').value;
        document.getElementById('section_keluar').style.display = jenis === 'Atestasi Keluar' ? 'block' : 'none';
        document.getElementById('section_masuk').style.display = jenis === 'Atestasi Masuk' ? 'block' : 'none';
        document.getElementById('tujuan_gereja').required = jenis === 'Atestasi Keluar';
        document.getElementById('asal_gereja').required = jenis === 'Atestasi Masuk';
    }
    document.addEventListener('DOMContentLoaded', toggleSuratFields);
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\pages\jemaat\surat-keterangan\create.blade.php ENDPATH**/ ?>