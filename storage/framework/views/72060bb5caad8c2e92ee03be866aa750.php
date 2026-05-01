<?php $__env->startSection('title', $jenis ? 'Konten: ' . $jenis : 'Konten Publikasi'); ?>
<?php $__env->startSection('content'); ?>
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom:4px;">
                <?php if($jenis): ?>
                    <?php if($jenis === 'Warta Jemaat'): ?> <i class="fas fa-scroll" style="color:#0ea5e9;"></i>
                    <?php elseif($jenis === 'Tata Ibadah'): ?> <i class="fas fa-book-open" style="color:#a855f7;"></i>
                    <?php elseif($jenis === 'Formulir Lainnya'): ?> <i class="fas fa-file-signature" style="color:#f97316;"></i>
                    <?php elseif($jenis === 'Berita'): ?> <i class="fas fa-rss" style="color:#22c55e;"></i>
                    <?php elseif($jenis === 'Event'): ?> <i class="fas fa-calendar-star" style="color:#f59e0b;"></i>
                    <?php endif; ?>
                    <?php echo e($jenis); ?>

                <?php else: ?>
                    <i style="color:#1D3557;"></i> Konten Publikasi
                <?php endif; ?>
            </h2>
        </div>
        
        <button type="button" class="btn-admin-primary" id="btnTambahKonten">
            <i class="fas fa-plus"></i> Tambah Konten
        </button>
    </div>

    
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $konten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($konten->firstItem() + $i); ?></td>
                            <td>
                                <div style="font-weight:500;"><?php echo e($item->judul_konten); ?></div>
                                <?php if($item->dokumen): ?>
                                    <small style="color:#64748b;"><i class="fas fa-paperclip"></i>
                                        <?php echo e(basename($item->dokumen)); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge
                                                    <?php if($item->jenis_konten === 'Warta Jemaat'): ?> badge-blue
                                                    <?php elseif($item->jenis_konten === 'Tata Ibadah'): ?> badge-purple
                                                    <?php elseif($item->jenis_konten === 'Formulir Lainnya'): ?> badge-orange
                                                    <?php elseif($item->jenis_konten === 'Berita'): ?> badge-green
                                                    <?php elseif($item->jenis_konten === 'Event'): ?> badge-yellow-dark
                                                    <?php else: ?> gray <?php endif; ?>">
                                    <?php echo e($item->jenis_konten); ?>

                                </span>
                            </td>
                            <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_konten)->format('d M Y')); ?></td>
                            <td>
                                <span class="badge <?php echo e($item->status == 'publish' ? 'green' : 'yellow'); ?>">
                                    <?php echo e(ucfirst($item->status)); ?>

                                </span>
                            </td>
                            <td class="action-cell">
                                <a href="<?php echo e(route('admin.konten.edit', $item)); ?>" class="btn-sm btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo e(route('admin.konten.destroy', $item)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                <div style="padding:30px 0;">
                                    <i class="fas fa-inbox"
                                        style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:8px;"></i>
                                    Belum ada konten <?php echo e($jenis ? '"' . $jenis . '"' : ''); ?>.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper"><?php echo e($konten->links()); ?></div>
    </div>

    
    <div class="modal-overlay" id="modalTambahKonten" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-box">
            
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-plus-circle"></i> Tambah Konten Baru</h3>
                <button type="button" class="modal-close-btn" id="btnCloseModal" aria-label="Tutup modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            
            <form action="<?php echo e(route('admin.konten.store')); ?>" method="POST" enctype="multipart/form-data" id="formTambahKonten">
                <?php echo csrf_field(); ?>
                <div class="modal-body">

                    <div class="form-row">
                        
                        <div class="form-group">
                            <label>Jenis Konten <span class="required">*</span></label>
                            <select name="jenis_konten" class="form-control" id="modal_jenis_konten">
                                <option value="">-- Pilih Jenis --</option>
                                <?php $__currentLoopData = $jenisKonten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis_item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($jenis_item); ?>" <?php echo e(old('jenis_konten') == $jenis_item ? 'selected' : ''); ?>>
                                        <?php echo e($jenis_item); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['jenis_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select name="status" class="form-control" id="modal_status">
                                <option value="">-- Pilih --</option>
                                <option value="draft" <?php echo e(old('status') == 'draft' ? 'selected' : ''); ?>>Draft</option>
                                <option value="publish" <?php echo e(old('status') == 'publish' ? 'selected' : ''); ?>>Publish</option>
                            </select>
                            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    
                    <div class="form-group">
                        <label>Judul Konten <span class="required">*</span></label>
                        <input type="text" name="judul_konten" id="modal_judul" class="form-control"
                            value="<?php echo e(old('judul_konten')); ?>"
                            placeholder="Masukkan judul konten...">
                        <?php $__errorArgs = ['judul_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="modal_deskripsi" class="form-control" rows="4"
                            placeholder="Deskripsi singkat konten (opsional)..."><?php echo e(old('deskripsi')); ?></textarea>
                    </div>

                    <div class="form-row">
                        
                        <div class="form-group">
                            <label>Tanggal <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_konten" id="modal_tanggal" class="form-control"
                                value="<?php echo e(old('tanggal_konten')); ?>">
                            <?php $__errorArgs = ['tanggal_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="form-group">
                            <label>Upload Dokumen / File</label>
                            <input type="file" name="dokumen" id="modal_dokumen" class="form-control">
                            <small style="color:#64748b;">PDF, Doc, Gambar, dll. Maks 10MB.</small>
                            <?php $__errorArgs = ['dokumen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" id="btnCancelModal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Simpan Konten
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <script>
        (function () {
            const overlay   = document.getElementById('modalTambahKonten');
            const btnOpen   = document.getElementById('btnTambahKonten');
            const btnClose  = document.getElementById('btnCloseModal');
            const btnCancel = document.getElementById('btnCancelModal');

            function openModal() {
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);

            // Tutup saat klik di luar modal-box
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeModal();
            });

            // Tutup dengan tombol Escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal();
            });

            // Buka otomatis jika ada error validasi (kembali dari POST)
            <?php if($errors->any()): ?>
                openModal();
            <?php endif; ?>
        })();
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\konten\index.blade.php ENDPATH**/ ?>