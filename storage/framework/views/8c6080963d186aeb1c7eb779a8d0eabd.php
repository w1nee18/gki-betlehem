<?php $__env->startSection('title', 'Ajukan Surat Keterangan - GKI Betlehem DOK II'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .sk-create-wrap {
        max-width: 920px;
        margin: 0 auto;
    }
    .sk-top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .sk-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #7C5832;
        text-decoration: none;
        padding: 6px 13px;
        border-radius: 999px;
        background: #FAF7F2;
        border: 1px solid #E5DDD2;
        transition: all 0.16s ease;
    }
    .sk-back-link:hover {
        background: #F3ECE2;
        border-color: #8C643E;
        transform: translateX(-2px);
    }
    .sk-header {
        margin-bottom: 18px;
    }
    .sk-header h1 {
        margin: 0 0 4px 0;
        font-size: 1.48rem;
        font-weight: 800;
        color: #1E293B;
        letter-spacing: -0.02em;
    }
    .sk-header p {
        margin: 0;
        font-size: 0.88rem;
        color: #64748B;
    }
    .sk-card {
        background: #FFFFFF;
        border: 1px solid #E5DDD2;
        border-radius: 18px;
        padding: 24px 28px;
        box-shadow: 0 10px 28px -12px rgba(60, 42, 24, 0.1);
    }
    .applicant-box {
        background: linear-gradient(180deg, #FAF7F2 0%, #F6EFE6 100%);
        border: 1px solid #E5DDD2;
        border-left: 4px solid #7C5832;
        border-radius: 13px;
        padding: 16px 18px;
        margin-bottom: 22px;
    }
    .applicant-box-title {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #7C5832;
        margin: 0 0 12px 0;
    }
    .applicant-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }
    .applicant-item {
        background: rgba(255, 255, 255, 0.75);
        border: 1px solid #EAE2D6;
        border-radius: 10px;
        padding: 9px 12px;
    }
    .applicant-label {
        display: block;
        font-size: 0.73rem;
        font-weight: 600;
        color: #64748B;
        margin-bottom: 3px;
    }
    .applicant-value {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1E293B;
        word-break: break-word;
    }
    .sk-field {
        margin-bottom: 18px;
    }
    .sk-label {
        display: block;
        font-size: 0.86rem;
        font-weight: 700;
        color: #1E293B;
        margin-bottom: 7px;
    }
    .sk-label .req {
        color: #DC2626;
    }
    .sk-select,
    .sk-textarea {
        width: 100%;
        border: 1.5px solid #CBD5E1;
        border-radius: 11px;
        font-family: inherit;
        font-size: 0.92rem;
        color: #1E293B;
        background-color: #FFFFFF;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
        box-sizing: border-box;
    }
    .sk-select {
        height: 44px;
        padding: 0 14px;
        cursor: pointer;
    }
    .sk-textarea {
        min-height: 112px;
        padding: 12px 14px;
        line-height: 1.55;
        resize: vertical;
    }
    .sk-select:focus,
    .sk-textarea:focus {
        outline: none;
        border-color: #7C5832;
        box-shadow: 0 0 0 3.5px rgba(124, 88, 50, 0.14);
    }
    .sk-hint {
        display: block;
        margin-top: 5px;
        font-size: 0.78rem;
        color: #64748B;
    }
    .sk-error {
        display: block;
        margin-top: 5px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #DC2626;
    }
    .sk-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #F1ECE4;
    }
    .btn-sk-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 20px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1.5px solid #CBD5E1;
        color: #475569;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.16s ease;
    }
    .btn-sk-cancel:hover {
        background: #F8FAFC;
        border-color: #94A3B8;
        color: #1E293B;
    }
    .btn-sk-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 24px;
        border-radius: 10px;
        background: linear-gradient(135deg, #7C5832 0%, #5E4123 100%);
        border: none;
        color: #FFFFFF;
        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 18px -6px rgba(124, 88, 50, 0.55);
        transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
    }
    .btn-sk-submit:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
        box-shadow: 0 12px 22px -6px rgba(124, 88, 50, 0.65);
    }
    .btn-sk-submit:active {
        transform: translateY(0);
    }

    @media (max-width: 860px) {
        .applicant-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 540px) {
        .sk-card {
            padding: 18px 16px;
        }
        .applicant-grid {
            grid-template-columns: 1fr;
        }
        .sk-actions {
            flex-direction: column-reverse;
        }
        .btn-sk-cancel,
        .btn-sk-submit {
            width: 100%;
        }
    }
</style>

<div class="sk-create-wrap">
    <div class="sk-top-bar">
        <a href="<?php echo e(route('jemaat.surat-keterangan.index')); ?>" wire:navigate class="sk-back-link">
            <i data-lucide="arrow-left" style="width:15px; height:15px;"></i>
            Kembali ke Riwayat
        </a>
    </div>

    <div class="sk-header">
        <h1>Formulir Pengajuan Surat Keterangan</h1>
        <p>Isi formulir berikut untuk ditinjau dan diterbitkan oleh Sekretariat GKI Betlehem DOK II</p>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:12px 16px; border-radius:12px; font-size:0.85rem; margin-bottom:16px;">
            <ul style="margin:0; padding-left:18px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li><?php echo e($error); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="sk-card">
        
        <div class="applicant-box">
            <div class="applicant-box-title">
                <i data-lucide="user-check" style="width:15px; height:15px;"></i>
                Identitas Pemohon (Otomatis dari Data Jemaat)
            </div>
            <div class="applicant-grid">
                <div class="applicant-item">
                    <span class="applicant-label">Nama Lengkap</span>
                    <div class="applicant-value"><?php echo e($jemaat->nama ?? Auth::user()->nama ?? '-'); ?></div>
                </div>
                <div class="applicant-item">
                    <span class="applicant-label">Wilayah Sektor</span>
                    <div class="applicant-value"><?php echo e($jemaat->sektor->nama_wilayah ?? $jemaat->sektor->nama_sektor ?? '-'); ?></div>
                </div>
                <div class="applicant-item">
                    <span class="applicant-label">NIK KTP</span>
                    <div class="applicant-value"><?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $jemaat->nik ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($jemaat->nik ?? null)]); ?>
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
<?php endif; ?></div>
                </div>
                <div class="applicant-item">
                    <span class="applicant-label">No. Telepon / WA</span>
                    <div class="applicant-value"><?php echo e($jemaat->no_tlp ?? $jemaat->no_hp ?? Auth::user()->no_hp ?? '-'); ?></div>
                </div>
            </div>
        </div>

        <form action="<?php echo e(route('jemaat.surat-keterangan.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="sk-field">
                <label for="jenis_surat" class="sk-label">
                    Jenis Surat Keterangan <span class="req">*</span>
                </label>
                <select id="jenis_surat" name="jenis_surat" class="sk-select" required>
                    
                <option value="">— Pilih Jenis Surat —</option>
                <option value="Atestasi Keluar" <?php echo e(old('jenis_surat') == 'Atestasi Keluar' ? 'selected' : ''); ?>>Surat Atestasi Keluar (Pindah Gereja)</option>
                <option value="Atestasi Masuk" <?php echo e(old('jenis_surat') == 'Atestasi Masuk' ? 'selected' : ''); ?>>Surat Atestasi Masuk (Dari Gereja Lain)</option>
                <option value="Keterangan Aktif" <?php echo e(old('jenis_surat') == 'Keterangan Aktif' ? 'selected' : ''); ?>>Surat Keterangan Anggota Aktif</option>
                <option value="Keterangan Lain" <?php echo e(old('jenis_surat') == 'Keterangan Lain' ? 'selected' : ''); ?>>Surat Keterangan Lainnya</option>
            
                </select>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['jenis_surat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="sk-error"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="sk-field">
                <label for="keterangan" class="sk-label">
                    Keterangan / Keperluan Pengajuan
                </label>
                <textarea id="keterangan" name="keterangan" class="sk-textarea"
                    placeholder="Jelaskan tujuan atau keperluan penggunaan surat keterangan ini (opsional)..."><?php echo e(old('keterangan')); ?></textarea>
                <span class="sk-hint">Contoh: Untuk keperluan administrasi pernikahan, pindah domisili gereja, atau persyaratan instansi.</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="sk-error"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="sk-actions">
                <a href="<?php echo e(route('jemaat.surat-keterangan.index')); ?>" wire:navigate class="btn-sk-cancel">
                    Batal
                </a>
                <button type="submit" class="btn-sk-submit">
                    <i data-lucide="send" style="width:16px; height:16px;"></i>
                    <span>Kirim Pengajuan</span>
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/jemaat/surat-keterangan/create.blade.php ENDPATH**/ ?>