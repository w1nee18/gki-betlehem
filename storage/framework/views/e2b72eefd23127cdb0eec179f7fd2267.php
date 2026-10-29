<?php $__env->startSection('title', 'Formulir Pengajuan Sakramen'); ?>
<?php $__env->startSection('content'); ?>

<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 8px;">
        <a href="<?php echo e(route('jemaat.sakramen.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">
            &larr; Kembali ke Riwayat Sakramen
        </a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Formulir Pengajuan Sakramen</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Isi formulir berikut untuk ditinjau dan diverifikasi oleh Sekretariat GKI Betlehem</p>
</div>

<div class="admin-card" style="max-width: 760px; padding: 28px;">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 8px; font-size: 0.88rem;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 0; padding-left: 20px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li><?php echo e($error); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form action="<?php echo e(route('jemaat.sakramen.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 24px;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">Identitas Pemohon</div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; font-size: 0.88rem; color: #334155;">
                <div><span style="color: #94a3b8;">Nama:</span> <strong><?php echo e($jemaat->nama); ?></strong></div>
                <div><span style="color: #94a3b8;">Sektor:</span> <strong><?php echo e($jemaat->sektor?->nama_wilayah ?? '-'); ?></strong></div>
                <div><span style="color: #94a3b8;">NIK:</span> <strong><?php echo e($jemaat->nik ?? '-'); ?></strong></div>
                <div><span style="color: #94a3b8;">No HP:</span> <strong><?php echo e($jemaat->no_tlp ?? '-'); ?></strong></div>
            </div>
        </div>

        
        <div class="form-row">
            <div class="form-group">
                <label>Jenis Sakramen <span class="required">*</span></label>
                <select name="jenis_sakramen" id="jenis_sakramen" class="form-control" required onchange="toggleSakramenFields()">
                    <option value="">— Pilih Jenis —</option>
                    <option value="Baptis" <?php echo e(old('jenis_sakramen') == 'Baptis' ? 'selected' : ''); ?>>Baptisan Kudus</option>
                    <option value="Sidi" <?php echo e(old('jenis_sakramen') == 'Sidi' ? 'selected' : ''); ?>>Peneguhan Sidi</option>
                    <option value="Pernikahan" <?php echo e(old('jenis_sakramen') == 'Pernikahan' ? 'selected' : ''); ?>>Pemberkatan Pernikahan</option>
                    <option value="Pemakaman" <?php echo e(old('jenis_sakramen') == 'Pemakaman' ? 'selected' : ''); ?>>Ibadah Pemakaman</option>
                </select>
            </div>
            <div class="form-group">
                <label>Usulan Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" class="form-control" value="<?php echo e(old('tanggal_pelaksanaan')); ?>">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>Usulan Tempat Pelaksanaan</label>
            <input type="text" name="tempat" class="form-control" placeholder="Contoh: Gedung Gereja GKI Betlehem DOK II" value="<?php echo e(old('tempat')); ?>">
        </div>

        
        <div id="section_pernikahan" style="display: none; background: #fffaf0; border: 1px solid #fed7aa; border-radius: 8px; padding: 18px; margin-bottom: 20px;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #92400e; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 14px;">Data Calon Pasangan</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap Pasangan <span class="required">*</span></label>
                    <input type="text" name="nama_pasangan" id="nama_pasangan" class="form-control" placeholder="Nama lengkap calon suami/istri" value="<?php echo e(old('nama_pasangan')); ?>">
                </div>
                <div class="form-group">
                    <label>NIK Pasangan</label>
                    <input type="text" name="nik_pasangan" class="form-control" maxlength="16" placeholder="16 digit NIK" value="<?php echo e(old('nik_pasangan')); ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Alamat Domisili Pasangan</label>
                <textarea name="alamat_pasangan" class="form-control" rows="2" placeholder="Alamat lengkap pasangan saat ini..."><?php echo e(old('alamat_pasangan')); ?></textarea>
            </div>
        </div>

        
        <div id="section_pemakaman" style="display: none; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 18px; margin-bottom: 20px;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 14px;">Data Almarhum / Almarhumah</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap Almarhum/ah <span class="required">*</span></label>
                    <input type="text" name="nama_almarhum" id="nama_almarhum" class="form-control" placeholder="Nama almarhum/almarhumah" value="<?php echo e(old('nama_almarhum')); ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Wafat <span class="required">*</span></label>
                    <input type="date" name="tanggal_wafat" id="tanggal_wafat" class="form-control" value="<?php echo e(old('tanggal_wafat')); ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Rencana Lokasi Pemakaman</label>
                <input type="text" name="tempat_pemakaman" class="form-control" placeholder="Contoh: TPU Tanah Hitam Abepura" value="<?php echo e(old('tempat_pemakaman')); ?>">
            </div>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <a href="<?php echo e(route('jemaat.sakramen.index')); ?>" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e2e8f0; color: #64748b; text-decoration: none; font-size: 0.88rem; font-weight: 500;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px; font-size: 0.88rem;">
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function toggleSakramenFields() {
        const jenis = document.getElementById('jenis_sakramen').value;
        const secPernikahan = document.getElementById('section_pernikahan');
        const secPemakaman  = document.getElementById('section_pemakaman');
        const inputPasangan = document.getElementById('nama_pasangan');
        const inputAlmarhum = document.getElementById('nama_almarhum');
        const inputWafat    = document.getElementById('tanggal_wafat');

        secPernikahan.style.display = jenis === 'Pernikahan' ? 'block' : 'none';
        secPemakaman.style.display  = jenis === 'Pemakaman'  ? 'block' : 'none';

        inputPasangan.required = jenis === 'Pernikahan';
        inputAlmarhum.required = jenis === 'Pemakaman';
        inputWafat.required    = jenis === 'Pemakaman';
    }

    document.addEventListener('DOMContentLoaded', toggleSakramenFields);
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\pages\jemaat\sakramen\create.blade.php ENDPATH**/ ?>