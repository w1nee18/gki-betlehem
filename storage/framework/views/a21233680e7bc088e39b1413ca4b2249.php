<?php $__env->startSection('title', 'Formulir Pengajuan Pelayanan Sakramen'); ?>
<?php $__env->startSection('content'); ?>
<style>
    .sakramen-form-wrap { max-width: 860px; margin: 0 auto; }
    .sakramen-form-card { padding: 28px; border-radius: 16px; }
    .sakramen-form-card .form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    @media (max-width: 768px) {
        .sakramen-form-card { padding: 18px 16px; }
        .sakramen-form-card .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>
<div class="sakramen-form-wrap">

<?php
    $sudahBaptis = in_array(strtolower((string) $jemaat->status_baptis), ['sudah', 'sudah baptis', 'ya', '1'])
        || !empty($jemaat->berkas_baptis)
        || \App\Models\PengajuanSakramen::where('id_jemaat', $jemaat->id)->where('jenis_sakramen', 'Baptis')->whereIn('status', ['Disetujui', 'Selesai'])->exists();

    $sudahSidi = in_array(strtolower((string) $jemaat->status_sidi), ['sudah', 'sudah sidi', 'ya', '1'])
        || !empty($jemaat->berkas_sidi)
        || \App\Models\PengajuanSakramen::where('id_jemaat', $jemaat->id)->where('jenis_sakramen', 'Sidi')->whereIn('status', ['Disetujui', 'Selesai'])->exists();
?>

<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 8px;">
        <a href="<?php echo e(route('jemaat.sakramen.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">
            &larr; Kembali ke Riwayat Pelayanan Sakramen
        </a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Formulir Pengajuan Pelayanan Gerejawi</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Lengkapi data dan unggah dokumen persyaratan sesuai standar administrasi GKI di Tanah Papua</p>
</div>

<div class="admin-card sakramen-form-card">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 16px; border-radius: 8px; font-size: 0.88rem;">
            <strong>Periksa kembali isian berikut:</strong>
            <ul style="margin: 6px 0 0 0; padding-left: 20px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li><?php echo e($error); ?></li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form action="<?php echo e(route('jemaat.sakramen.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 18px; margin-bottom: 24px;">
            <div style="font-size: 0.78rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                Identitas Pemohon &amp; Status Prasyarat
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; font-size: 0.88rem; color: #334155;">
                <div><span style="color: #94a3b8;">Nama:</span> <strong><?php echo e($jemaat->nama); ?></strong></div>
                <div><span style="color: #94a3b8;">Sektor:</span> <strong><?php echo e($jemaat->sektor?->nama_wilayah ?? '-'); ?></strong></div>
                <div>
                    <span style="color: #94a3b8;">Status Baptis:</span>
                    <span class="badge <?php echo e($sudahBaptis ? 'green' : 'yellow'); ?>"><?php echo e($sudahBaptis ? 'Tercatat' : 'Belum Tercatat'); ?></span>
                </div>
                <div>
                    <span style="color: #94a3b8;">Status Sidi:</span>
                    <span class="badge <?php echo e($sudahSidi ? 'green' : 'yellow'); ?>"><?php echo e($sudahSidi ? 'Tercatat' : 'Belum Tercatat'); ?></span>
                </div>
            </div>
        </div>

        
        <div class="form-row">
            <div class="form-group">
                <label>Jenis Pelayanan Sakramen <span class="required">*</span></label>
                <select name="jenis_sakramen" id="jenis_sakramen" class="form-control" required onchange="toggleSakramenFields()">
                    <option value="">— Pilih Jenis Pelayanan —</option>
                    <option value="Baptis" <?php echo e(old('jenis_sakramen', request('jenis')) == 'Baptis' ? 'selected' : ''); ?>>1. Baptisan Kudus</option>
                    <option value="Sidi" <?php echo e(old('jenis_sakramen', request('jenis')) == 'Sidi' ? 'selected' : ''); ?>>2. Peneguhan Sidi</option>
                    <option value="Pernikahan" <?php echo e(old('jenis_sakramen', request('jenis')) == 'Pernikahan' ? 'selected' : ''); ?>>3. Pemberkatan Pernikahan</option>
                    <option value="Pemakaman" <?php echo e(old('jenis_sakramen', request('jenis')) == 'Pemakaman' ? 'selected' : ''); ?>>4. Pelayanan Kedukaan / Kematian</option>
                </select>
            </div>
            <div class="form-group">
                <label>Rencana / Usulan Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" class="form-control" value="<?php echo e(old('tanggal_pelaksanaan')); ?>">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 22px;">
            <label>Tempat / Gedung Gereja Pelaksanaan</label>
            <input type="text" name="tempat" class="form-control" placeholder="Contoh: Gedung Gereja GKI Betlehem DOK II Jayapura" value="<?php echo e(old('tempat', 'Gedung Gereja GKI Betlehem DOK II Jayapura')); ?>">
        </div>

        
        
        
        <div id="section_Baptis" class="sakramen-section" style="display: none; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px; padding: 20px; margin-bottom: 22px;">
            <h3 style="font-size: 0.98rem; font-weight: 700; color: #0369a1; margin: 0 0 14px 0;">
                1. Data &amp; Dokumen Baptisan Kudus
            </h3>

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Calon yang Dibaptis <span class="required">*</span></label>
                    <input type="text" name="nama_calon_baptis" class="form-control" data-req="Baptis" value="<?php echo e(old('nama_calon_baptis')); ?>" placeholder="Nama lengkap sesuai akta/KK">
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin Calon <span class="required">*</span></label>
                    <select name="jenis_kelamin_calon" class="form-control" data-req="Baptis">
                        <option value="">— Pilih —</option>
                        <option value="L" <?php echo e(old('jenis_kelamin_calon') == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                        <option value="P" <?php echo e(old('jenis_kelamin_calon') == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tempat Lahir <span class="required">*</span></label>
                    <input type="text" name="tempat_lahir_calon" class="form-control" data-req="Baptis" value="<?php echo e(old('tempat_lahir_calon')); ?>" placeholder="Contoh: Jayapura">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir <span class="required">*</span></label>
                    <input type="date" name="tanggal_lahir_calon" class="form-control" data-req="Baptis" value="<?php echo e(old('tanggal_lahir_calon')); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Ayah (Sesuai KK)</label>
                    <input type="text" name="nama_ayah" class="form-control" value="<?php echo e(old('nama_ayah')); ?>" placeholder="Nama lengkap ayah">
                </div>
                <div class="form-group">
                    <label>Nama Ibu (Sesuai KK)</label>
                    <input type="text" name="nama_ibu" class="form-control" value="<?php echo e(old('nama_ibu')); ?>" placeholder="Nama lengkap ibu">
                </div>
            </div>

            <div style="border-top: 1px dashed #7dd3fc; margin: 14px 0; padding-top: 14px;">
                <div style="font-size: 0.82rem; font-weight: 700; color: #0369a1; margin-bottom: 10px;">Unggah Berkas Persyaratan (PDF / JPG / PNG, Maks. 5MB)</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kartu Keluarga (KK) <span class="required">*</span></label>
                        <input type="file" name="doc_kk" class="form-control" data-req="Baptis" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="form-group">
                        <label>Akta Nikah / Akte Kawin Orang Tua <span class="required">*</span></label>
                        <input type="file" name="doc_akta_nikah_ortu" class="form-control" data-req="Baptis" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="form-group">
                    <label>Akta Kelahiran Anak (Opsional)</label>
                    <input type="file" name="doc_akta_lahir" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
        </div>

        
        
        
        <div id="section_Sidi" class="sakramen-section" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 20px; margin-bottom: 22px;">
            <h3 style="font-size: 0.98rem; font-weight: 700; color: #15803d; margin: 0 0 12px 0;">
                2. Data &amp; Dokumen Peneguhan Sidi
            </h3>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahBaptis): ?>
                <div style="background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 14px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 14px;">
                    <strong>Peringatan Prasyarat:</strong> Riwayat Baptis Anda belum tercatat di sistem induk. Anda wajib mengunggah <strong>Surat Baptis</strong> resmi pada kolom di bawah ini, atau mengajukan Baptisan Kudus terlebih dahulu.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="form-group">
                <label>Nama Lengkap Peserta Sidi <span class="required">*</span></label>
                <input type="text" name="nama_peserta_sidi" class="form-control" data-req="Sidi" value="<?php echo e(old('nama_peserta_sidi', $jemaat->nama)); ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tempat Lahir <span class="required">*</span></label>
                    <input type="text" name="tempat_lahir_sidi" class="form-control" data-req="Sidi" value="<?php echo e(old('tempat_lahir_sidi', $jemaat->tempat_lahir)); ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir <span class="required">*</span></label>
                    <input type="date" name="tanggal_lahir_sidi" class="form-control" data-req="Sidi" value="<?php echo e(old('tanggal_lahir_sidi', $jemaat->tanggal_lahir?->format('Y-m-d'))); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Nomor Surat Baptis <span class="required">*</span></label>
                    <input type="text" name="nomor_surat_baptis" class="form-control" data-req="Sidi" value="<?php echo e(old('nomor_surat_baptis')); ?>" placeholder="Nomor yang tertera pada Surat Baptis">
                </div>
                <div class="form-group">
                    <label>Tanggal Surat Baptis <span class="required">*</span></label>
                    <input type="date" name="tanggal_surat_baptis" class="form-control" data-req="Sidi" value="<?php echo e(old('tanggal_surat_baptis', $jemaat->tanggal_baptis?->format('Y-m-d'))); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Gereja Tempat Dibaptis <span class="required">*</span></label>
                    <input type="text" name="gereja_baptis" class="form-control" data-req="Sidi" value="<?php echo e(old('gereja_baptis')); ?>" placeholder="Contoh: GKI Betlehem DOK II Jayapura">
                </div>
                <div class="form-group">
                    <label>Jadwal / Angkatan Katekisasi (Opsional)</label>
                    <input type="text" name="angkatan_katekisasi" class="form-control" value="<?php echo e(old('angkatan_katekisasi')); ?>" placeholder="Contoh: Katekisasi Remaja / Dewasa 2026">
                </div>
            </div>

            <div style="border-top: 1px dashed #86efac; margin: 14px 0; padding-top: 14px;">
                <div style="font-size: 0.82rem; font-weight: 700; color: #15803d; margin-bottom: 10px;">Unggah Berkas Persyaratan (PDF / JPG / PNG, Maks. 5MB)</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Surat Baptis <span class="required">*</span></label>
                        <input type="file" name="doc_surat_baptis" class="form-control" data-req="Sidi" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="form-group">
                        <label>Kartu Keluarga (KK) <span class="required">*</span></label>
                        <input type="file" name="doc_kk" class="form-control" data-req="Sidi" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="form-group">
                    <label>Akta Kelahiran <span class="required">*</span></label>
                    <input type="file" name="doc_akta_lahir" class="form-control" data-req="Sidi" accept=".pdf,.jpg,.jpeg,.png">
                </div>
            </div>
        </div>

        
        
        
        <div id="section_Pernikahan" class="sakramen-section" style="display: none; background: #fffaf0; border: 1px solid #fed7aa; border-radius: 10px; padding: 20px; margin-bottom: 22px;">
            <h3 style="font-size: 0.98rem; font-weight: 700; color: #9a3412; margin: 0 0 12px 0;">
                3. Data &amp; Dokumen Pemberkatan Pernikahan
            </h3>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$sudahBaptis || !$sudahSidi): ?>
                <div style="background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 14px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 14px;">
                    <strong>Peringatan Prasyarat:</strong> Pemberkatan pernikahan mensyaratkan kedua calon mempelai telah <strong>Baptis dan Sidi</strong>. Pastikan Anda melampirkan Surat Baptis &amp; Surat Sidi kedua mempelai di bawah ini.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap Mempelai Pria <span class="required">*</span></label>
                    <input type="text" name="nama_mempelai_pria" class="form-control" data-req="Pernikahan" value="<?php echo e(old('nama_mempelai_pria', $jemaat->jenis_kelamin === 'L' ? $jemaat->nama : '')); ?>">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap Mempelai Wanita <span class="required">*</span></label>
                    <input type="text" name="nama_mempelai_wanita" class="form-control" data-req="Pernikahan" value="<?php echo e(old('nama_mempelai_wanita', $jemaat->jenis_kelamin === 'P' ? $jemaat->nama : '')); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>NIK Pasangan (Opsional)</label>
                    <input type="text" name="nik_pasangan" class="form-control" maxlength="16" value="<?php echo e(old('nik_pasangan')); ?>" placeholder="16 digit NIK pasangan">
                </div>
                <div class="form-group">
                    <label>Asal Gereja / Jemaat Pasangan <span class="required">*</span></label>
                    <input type="text" name="asal_gereja_pasangan" class="form-control" data-req="Pernikahan" value="<?php echo e(old('asal_gereja_pasangan')); ?>" placeholder="Contoh: GKI Betlehem / GKI Pniel Kotaraja">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Saksi Pernikahan 1 <span class="required">*</span></label>
                    <input type="text" name="nama_saksi_1" class="form-control" data-req="Pernikahan" value="<?php echo e(old('nama_saksi_1')); ?>" placeholder="Nama lengkap saksi pertama">
                </div>
                <div class="form-group">
                    <label>Nama Saksi Pernikahan 2 (Opsional)</label>
                    <input type="text" name="nama_saksi_2" class="form-control" value="<?php echo e(old('nama_saksi_2')); ?>" placeholder="Nama lengkap saksi kedua">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Domisili Pasangan</label>
                <textarea name="alamat_pasangan" class="form-control" rows="2" placeholder="Alamat lengkap pasangan saat ini..."><?php echo e(old('alamat_pasangan')); ?></textarea>
            </div>

            <div style="border-top: 1px dashed #fdba74; margin: 14px 0; padding-top: 14px;">
                <div style="font-size: 0.82rem; font-weight: 700; color: #9a3412; margin-bottom: 10px;">Unggah Kelengkapan Berkas Pernikahan (PDF / JPG / PNG, Maks. 5MB per file)</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Surat Baptis Kedua Mempelai <span class="required">*</span></label>
                        <input type="file" name="doc_surat_baptis_nikah" class="form-control" data-req="Pernikahan" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="form-group">
                        <label>Surat Sidi Kedua Mempelai <span class="required">*</span></label>
                        <input type="file" name="doc_surat_sidi_nikah" class="form-control" data-req="Pernikahan" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kartu Keluarga (KK) <span class="required">*</span></label>
                        <input type="file" name="doc_kk_nikah" class="form-control" data-req="Pernikahan" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="form-group">
                        <label>KTP Kedua Mempelai <span class="required">*</span></label>
                        <input type="file" name="doc_ktp_pasangan" class="form-control" data-req="Pernikahan" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Akta Kelahiran Kedua Mempelai <span class="required">*</span></label>
                        <input type="file" name="doc_akta_lahir_nikah" class="form-control" data-req="Pernikahan" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="form-group">
                        <label>Surat Ket. Belum Menikah (N1–N4) / Rekomendasi Gereja <span class="required">*</span></label>
                        <input type="file" name="doc_surat_n1_n4" class="form-control" data-req="Pernikahan" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="form-group">
                    <label>Pas Foto Berdampingan (4x6) — JPG / PNG <span class="required">*</span></label>
                    <input type="file" name="doc_pas_foto" class="form-control" data-req="Pernikahan" accept=".jpg,.jpeg,.png">
                </div>
            </div>
        </div>

        
        
        
        <div id="section_Pemakaman" class="sakramen-section" style="display: none; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; padding: 20px; margin-bottom: 22px;">
            <h3 style="font-size: 0.98rem; font-weight: 700; color: #334155; margin: 0 0 14px 0;">
                4. Data &amp; Dokumen Pelayanan Kedukaan / Pemakaman
            </h3>

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap Almarhum / Almarhumah <span class="required">*</span></label>
                    <input type="text" name="nama_almarhum" class="form-control" data-req="Pemakaman" value="<?php echo e(old('nama_almarhum')); ?>" placeholder="Nama lengkap almarhum/ah">
                </div>
                <div class="form-group">
                    <label>NIK Almarhum / Almarhumah (Jika ada)</label>
                    <input type="text" name="nik_almarhum" class="form-control" maxlength="16" value="<?php echo e(old('nik_almarhum')); ?>" placeholder="16 digit NIK">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal Meninggal Dunia <span class="required">*</span></label>
                    <input type="date" name="tanggal_wafat" class="form-control" data-req="Pemakaman" value="<?php echo e(old('tanggal_wafat')); ?>">
                </div>
                <div class="form-group">
                    <label>Jam Meninggal Dunia (WIT)</label>
                    <input type="time" name="jam_wafat" class="form-control" value="<?php echo e(old('jam_wafat')); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Tempat Meninggal (RS / Rumah) <span class="required">*</span></label>
                    <input type="text" name="tempat_meninggal" class="form-control" data-req="Pemakaman" value="<?php echo e(old('tempat_meninggal')); ?>" placeholder="Contoh: RSUD DOK II Jayapura / Rumah Duka">
                </div>
                <div class="form-group">
                    <label>Rencana Lokasi Ibadah &amp; Pemakaman <span class="required">*</span></label>
                    <input type="text" name="tempat_pemakaman" class="form-control" data-req="Pemakaman" value="<?php echo e(old('tempat_pemakaman')); ?>" placeholder="Contoh: TPU Tanah Hitam Abepura">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Nama Keluarga Penanggung Jawab <span class="required">*</span></label>
                    <input type="text" name="nama_penanggung_jawab" class="form-control" data-req="Pemakaman" value="<?php echo e(old('nama_penanggung_jawab', $jemaat->nama)); ?>">
                </div>
                <div class="form-group">
                    <label>No. Kontak / WhatsApp Penanggung Jawab <span class="required">*</span></label>
                    <input type="text" name="kontak_penanggung_jawab" class="form-control" data-req="Pemakaman" value="<?php echo e(old('kontak_penanggung_jawab', $jemaat->no_tlp)); ?>" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div style="border-top: 1px dashed #94a3b8; margin: 14px 0; padding-top: 14px;">
                <div style="font-size: 0.82rem; font-weight: 700; color: #334155; margin-bottom: 10px;">Unggah Berkas Kedukaan (PDF / JPG / PNG, Maks. 5MB)</div>
                <div class="form-row">
                    <div class="form-group">
                        <label>KTP / KK Almarhum <span class="required">*</span></label>
                        <input type="file" name="doc_ktp_kk_almarhum" class="form-control" data-req="Pemakaman" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="form-group">
                        <label>Surat Keterangan Kematian (RS / Kelurahan) <span class="required">*</span></label>
                        <input type="file" name="doc_surat_kematian" class="form-control" data-req="Pemakaman" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <a href="<?php echo e(route('jemaat.sakramen.index')); ?>" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e2e8f0; color: #64748b; text-decoration: none; font-size: 0.88rem; font-weight: 500;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px; font-size: 0.88rem;">
                Kirim Pengajuan &amp; Berkas
            </button>
        </div>
    </form>
</div>

</div>
<?php $__env->startPush('scripts'); ?>
<script>
    function toggleSakramenFields() {
        const jenis = document.getElementById('jenis_sakramen').value;
        document.querySelectorAll('.sakramen-section').forEach(sec => {
            sec.style.display = 'none';
        });
        document.querySelectorAll('[data-req]').forEach(el => {
            el.required = false;
        });

        if (jenis) {
            const activeSec = document.getElementById('section_' + jenis);
            if (activeSec) {
                activeSec.style.display = 'block';
            }
            document.querySelectorAll('[data-req="' + jenis + '"]').forEach(el => {
                el.required = true;
            });
        }
    }

    document.addEventListener('DOMContentLoaded', toggleSakramenFields);
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/jemaat/sakramen/create.blade.php ENDPATH**/ ?>