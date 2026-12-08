<?php $__env->startSection('title', 'Edit Kebaktian'); ?>

<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;">
        <a href="<?php echo e(route('admin.kebaktian.index')); ?>">&larr; Kembali</a>
    </div>

    <div class="admin-card" style="max-width:700px;">
        <div class="admin-card-header">
            <h3>Form Edit Kebaktian</h3>
        </div>

        <div class="form-body">
            <form action="<?php echo e(route('admin.kebaktian.update', $kebaktian)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Kebaktian <span class="required">*</span></label>
                        <input type="text" name="nama_kebaktian" class="form-control"
                            value="<?php echo e(old('nama_kebaktian', $kebaktian->nama_kebaktian ?: ($kebaktian->jenis_kebaktian ?: ''))); ?>"
                            placeholder="cth: Kebaktian Minggu Pagi / HUT PW" required>
                    </div>

                    <div class="form-group">
                        <label>Status Kebaktian <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="Terjadwal" <?php echo e(old('status', $kebaktian->status ?? 'Terjadwal') == 'Terjadwal' ? 'selected' : ''); ?>>Terjadwal</option>
                            <option value="Selesai" <?php echo e(old('status', $kebaktian->status) == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Kebaktian <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                            value="<?php echo e(old('tanggal_kebaktian', $kebaktian->tanggal_kebaktian ? \Carbon\Carbon::parse($kebaktian->tanggal_kebaktian)->format('Y-m-d\TH:i') : '')); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kategorial <span class="required">*</span></label>
                        <select name="id_kategorial" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategorial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($kat->id); ?>" <?php echo e(old('id_kategorial', $kebaktian->id_kategorial) == $kat->id ? 'selected' : ''); ?>>
                                    <?php echo e($kat->nama_kategorial); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jemaat Tuan Rumah (Opsional)</label>
                        <select name="id_jemaat" class="form-control">
                            <option value="">-- Pilih Jemaat --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jemaatList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($j->id); ?>" <?php echo e(old('id_jemaat', $kebaktian->id_jemaat) == $j->id ? 'selected' : ''); ?>>
                                    <?php echo e($j->nama); ?> (<?php echo e($j->sektor?->nama_wilayah ?? 'Tanpa Sektor'); ?>)
                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kebaktian</label>
                        <input type="text" name="jenis_kebaktian" class="form-control"
                            value="<?php echo e(old('jenis_kebaktian', $kebaktian->jenis_kebaktian)); ?>"
                            placeholder="cth: Kebaktian Minggu, Kebaktian Pemuda, Kebaktian Anak">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Kebaktian <span class="required">*</span></label>
                        <input type="text" name="tempat_kebaktian" class="form-control"
                            value="<?php echo e(old('tempat_kebaktian', $kebaktian->tempat_kebaktian)); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Sektor</label>
                        <select name="id_sektor" class="form-control">
                            <option value="">-- Pilih Sektor --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($s->id); ?>" <?php echo e(old('id_sektor', $kebaktian->id_sektor) == $s->id ? 'selected' : ''); ?>>
                                    <?php echo e($s->nama_wilayah); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?php echo e(old('deskripsi', $kebaktian->deskripsi)); ?></textarea>
                </div>

                <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">

                <h4 style="margin-bottom:16px;">Detail Kehadiran & Persembahan</h4>

                <?php $detail = $kebaktian->detail; ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Total Jemaat</label>
                        <input type="number" name="total_jemaat" class="form-control" value="<?php echo e(old('total_jemaat', $detail->total_jemaat ?? 0)); ?>"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Jumlah Pria</label>
                        <input type="number" name="jumlah_pria" class="form-control" value="<?php echo e(old('jumlah_pria', $detail->jumlah_pria ?? 0)); ?>"
                            min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Wanita</label>
                        <input type="number" name="jumlah_wanita" class="form-control" value="<?php echo e(old('jumlah_wanita', $detail->jumlah_wanita ?? 0)); ?>"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" class="form-control" value="<?php echo e(old('jumlah_anak', $detail->jumlah_anak ?? 0)); ?>"
                            min="0">
                    </div>
                </div>

                <div class="form-group" style="max-width:300px;">
                    <label>Persembahan (Rp)</label>
                    <input type="number" name="persembahan" class="form-control" value="<?php echo e(old('persembahan', $detail->persembahan ?? 0)); ?>"
                        min="0">
                </div>

                <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">

                <h4 style="margin-bottom:16px;">Petugas Pelayanan</h4>

                <div id="petugas-container">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kebaktian->petugasKebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative;">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>PHMJ</label>
                                    <select name="petugas[<?php echo e($idx); ?>][id_phmj]" class="form-control">
                                        <option value="">-- Pilih PHMJ --</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($p->id); ?>" <?php echo e($pt->id_phmj == $p->id ? 'selected' : ''); ?>><?php echo e($p->nama); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Pelayanan (PHMJ)</label>
                                    <input type="text" name="petugas[<?php echo e($idx); ?>][pelayanan_phmj]" class="form-control"
                                        value="<?php echo e($pt->id_phmj ? $pt->pelayanan : ''); ?>" placeholder="cth: Pengkhotbah">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Atau Nama Petugas (Non-PHMJ)</label>
                                    <input type="text" name="petugas[<?php echo e($idx); ?>][nama_petugas]" class="form-control"
                                        value="<?php echo e(!$pt->id_phmj ? $pt->nama_petugas : ''); ?>" placeholder="cth: Pdt. John Doe">
                                </div>
                                <div class="form-group">
                                    <label>Pelayanan (Non-PHMJ)</label>
                                    <input type="text" name="petugas[<?php echo e($idx); ?>][pelayanan_nama]" class="form-control"
                                        value="<?php echo e(!$pt->id_phmj ? $pt->pelayanan : ''); ?>" placeholder="cth: Firman">
                                </div>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($idx > 0): ?>
                                <button type="button" onclick="this.closest('.petugas-row').remove()" style="position:absolute;right:0;top:0;color:#ef4444;background:none;border:none;cursor:pointer;font-size:1.2rem;">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px;">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>PHMJ</label>
                                    <select name="petugas[0][id_phmj]" class="form-control">
                                        <option value="">-- Pilih PHMJ --</option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($p->id); ?>"><?php echo e($p->nama); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Pelayanan (PHMJ)</label>
                                    <input type="text" name="petugas[0][pelayanan_phmj]" class="form-control"
                                        placeholder="cth: Pengkhotbah">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Atau Nama Petugas (Non-PHMJ)</label>
                                    <input type="text" name="petugas[0][nama_petugas]" class="form-control"
                                        placeholder="cth: Pdt. John Doe">
                                </div>
                                <div class="form-group">
                                    <label>Pelayanan (Non-PHMJ)</label>
                                    <input type="text" name="petugas[0][pelayanan_nama]" class="form-control"
                                        placeholder="cth: Firman">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <button type="button" class="btn-admin-secondary" style="margin-bottom:20px;" onclick="tambahPetugas()">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </button>

                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan Perubahan</button>
                    <a href="<?php echo e(route('admin.kebaktian.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let petugasIndex = <?php echo e(max(count($kebaktian->petugasKebaktian), 1)); ?>;

        function tambahPetugas() {
            const container = document.getElementById('petugas-container');
            const firstSelect = container.querySelector('select');
            const options = firstSelect ? firstSelect.innerHTML : '';

            const html = `
                    <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[${petugasIndex}][id_phmj]" class="form-control">
                                    ${options}
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan (PHMJ)</label>
                                <input type="text" name="petugas[${petugasIndex}][pelayanan_phmj]" class="form-control" placeholder="cth: Liturgi">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Atau Nama Petugas (Non-PHMJ)</label>
                                <input type="text" name="petugas[${petugasIndex}][nama_petugas]" class="form-control" placeholder="cth: Pdt. John Doe">
                            </div>
                            <div class="form-group">
                                <label>Pelayanan (Non-PHMJ)</label>
                                <input type="text" name="petugas[${petugasIndex}][pelayanan_nama]" class="form-control" placeholder="cth: Firman">
                            </div>
                        </div>
                        <button 
                            type="button" 
                            onclick="this.closest('.petugas-row').remove()" 
                            style="position:absolute;right:0;top:0;color:#ef4444;background:none;border:none;cursor:pointer;font-size:1.2rem;"
                        >
                            <i class="fas fa-times-circle"></i>
                        </button>
                    </div>
                `;

            container.insertAdjacentHTML('beforeend', html);
            petugasIndex++;
        }
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/kebaktian/edit.blade.php ENDPATH**/ ?>