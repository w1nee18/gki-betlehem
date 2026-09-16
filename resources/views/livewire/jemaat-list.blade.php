<div>
    {{-- ===== ACTIONS ROW ===== --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap:16px; flex-wrap:wrap;">
        {{-- Search --}}
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari nama, NIK, sektor..."
                class="search-input-konten">
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>

        {{-- Filter Sektor & Status + Button --}}
        <div style="display:flex; align-items:center; gap:12px;">
            
            {{-- Group Selects --}}
            <div style="display:flex; align-items:center; gap:8px;">
                <select wire:model.live="sektorFilter" class="form-control"
                    style="min-width:160px; height:36px; font-size:0.85rem;">
                    <option value="">Semua Sektor</option>
                    @foreach($sektorList as $s)
                        <option value="{{ $s->id }}">{{ $s->nama_wilayah }}</option>
                    @endforeach
                </select>

                <select wire:model.live="statusFilter" class="form-control"
                    style="min-width:140px; height:36px; font-size:0.85rem;">
                    <option value="">Semua Status</option>
                    @foreach(['Menunggu Verifikasi','Aktif','Ditolak','Tidak Aktif','Pindah','Meninggal'] as $st)
                        <option value="{{ $st }}">{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Divider --}}
            <div style="width:1px; height:24px; background-color:#e2e8f0; margin:0 4px;"></div>

            <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahJemaat')"
                style="height:36px; padding:0 14px; font-size:0.85rem; display:inline-flex; align-items:center; gap:8px; box-shadow: 0 2px 4px rgba(140, 100, 62, 0.2);">
                <i class="fas fa-plus"></i> Tambah Jemaat
            </button>
        </div>
    </div>

    @if(session()->has('success'))
        <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:0.875rem; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-check-circle" style="color:#10b981; font-size:1.1rem;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('warning'))
        <div style="background:#fffbeb; border:1px solid #fde68a; color:#92400e; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:0.875rem; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-exclamation-triangle" style="color:#f59e0b; font-size:1.1rem;"></i>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:50px; text-align:center;">No</th>
                        <th style="text-align:left;">Nama & Akun</th>
                        <th style="width:140px; text-align:left;">NIK</th>
                        <th style="width:120px; text-align:left;">Sektor</th>
                        <th style="width:80px; text-align:center;">JK</th>
                        <th style="width:110px; text-align:center;">Status</th>
                        <th style="width:120px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jemaat as $i => $item)
                        <tr wire:key="jemaat-row-{{ $item->id }}">
                            <td style="text-align:center;">{{ $jemaat->firstItem() + $i }}</td>
                            <td style="text-align:left;">
                                <div style="font-weight:600; color:#1e293b;">{{ $item->nama }}</div>
                                @if($item->user)
                                    <div style="font-size:0.75rem; color:#059669; display:flex; align-items:center; gap:4px; margin-top:2px;">
                                        <i class="fas fa-user-check"></i> <span>Akun: <strong>{{ $item->user->username }}</strong></span>
                                    </div>
                                @else
                                    <div style="font-size:0.75rem; color:#94a3b8; display:flex; align-items:center; gap:4px; margin-top:2px;">
                                        <i class="fas fa-times-circle"></i> <span>Belum ada akun</span>
                                    </div>
                                @endif
                            </td>
                            <td style="text-align:left; font-family:monospace; font-size:0.85rem; color:#64748b;">
                                {{ $item->nik ?? '-' }}
                            </td>
                            <td style="text-align:left;">{{ $item->sektor?->nama_wilayah ?? '-' }}</td>
                            <td style="text-align:center;">
                                <span class="badge {{ $item->jenis_kelamin == 'L' ? 'blue' : 'pink' }}">
                                    {{ $item->jenis_kelamin == 'L' ? 'L' : 'P' }}
                                </span>
                            </td>
                            <td style="text-align:center;">
                                <span class="badge {{ match($item->status_keanggotaan) {
                                    'Aktif' => 'green',
                                    'Menunggu Verifikasi' => 'yellow',
                                    'Ditolak' => 'red',
                                    'Tidak Aktif' => 'gray',
                                    'Pindah' => 'blue',
                                    'Meninggal' => 'dark',
                                    default => 'gray'
                                } }}">{{ $item->status_keanggotaan }}</span>
                            </td>
                            <td class="action-cell" style="text-align:center;">
                                @if(!$item->id_user)
                                    <button type="button" class="btn-sm" style="background:#e0e7ff; color:#4338ca; border:none; border-radius:6px; padding:6px 8px; margin-right:4px;"
                                        wire:click="generateAkun({{ $item->id }})"
                                        wire:confirm="Buatkan akun login website untuk {{ $item->nama }}?"
                                        title="Buatkan Akun Login">
                                        <i class="fas fa-key"></i>
                                    </button>
                                @endif
                                <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditJemaat{{ $item->id }}')" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.jemaat.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))" title="Hapus Data">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:40px; color:#94a3b8;">
                                <i class="fas fa-users" style="font-size:2rem; display:block; margin-bottom:8px; opacity:0.4;"></i>
                                Belum ada data jemaat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $jemaat->links('livewire.custom-pagination') }}
        </div>
    </div>

    {{-- MODAL TAMBAH JEMAAT --}}
    <x-modal id="modalTambahJemaat" title="Tambah Jemaat" icon="fas fa-user-plus" maxWidth="800px">
        <form action="{{ route('admin.jemaat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                {{-- Informasi Dasar --}}
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Informasi Dasar</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Sektor <span class="required">*</span></label>
                        <select name="id_sektor" class="form-control" required>
                            <option value="">-- Pilih Sektor --</option>
                            @foreach($sektorList as $s)
                                <option value="{{ $s->id }}" {{ old('id_sektor') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_sektor') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Status Keanggotaan <span class="required">*</span></label>
                        <select name="status_keanggotaan" class="form-control" required>
                            @foreach(['Menunggu Verifikasi','Aktif','Ditolak','Tidak Aktif','Pindah','Meninggal'] as $st)
                                <option value="{{ $st }}" {{ old('status_keanggotaan', 'Aktif') == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        @error('status_keanggotaan') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                        @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>NIK (16 digit)</label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik') }}"
                            maxlength="16" placeholder="Nomor Induk Kependudukan">
                        @error('nik') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Status Perkawinan</label>
                        <select name="status_perkawinan" class="form-control">
                            <option value="">-- Pilih --</option>
                            @foreach(['Belum Menikah','Menikah','Cerai','Janda','Duda'] as $sp)
                                <option value="{{ $sp }}" {{ old('status_perkawinan') == $sp ? 'selected' : '' }}>{{ $sp }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Data Kelahiran --}}
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Kelahiran & Kontak</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_tlp" class="form-control" value="{{ old('no_tlp') }}" placeholder="cth: 08123456789">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
                </div>

                {{-- Data Gereja --}}
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Keanggotaan Gereja</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Bergabung</label>
                        <input type="date" name="tanggal_bergabung" class="form-control" value="{{ old('tanggal_bergabung') }}">
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="checkbox" name="status_baptis" value="1"
                                {{ old('status_baptis') ? 'checked' : '' }}> Sudah Baptis
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Baptis</label>
                        <input type="date" name="tanggal_baptis" class="form-control" value="{{ old('tanggal_baptis') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="checkbox" name="status_sidi" value="1"
                                {{ old('status_sidi') ? 'checked' : '' }}> Sudah Sidi
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Sidi</label>
                        <input type="date" name="tanggal_sidi" class="form-control" value="{{ old('tanggal_sidi') }}">
                    </div>
                </div>

                {{-- Pendidikan & Pekerjaan --}}
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Pendidikan & Pekerjaan</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control" value="{{ old('pekerjaan') }}">
                    </div>
                    <div class="form-group">
                        <label>Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" class="form-control">
                            <option value="">-- Pilih --</option>
                            @foreach(['SD','SMP','SMA/SMK','D3','S1','S2','S3','Lainnya'] as $pend)
                                <option value="{{ $pend }}" {{ old('pendidikan_terakhir') == $pend ? 'selected' : '' }}>{{ $pend }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </x-modal>

    {{-- MODAL EDIT JEMAAT --}}
    @foreach($jemaat as $item)
        <div wire:key="modal-edit-jemaat-{{ $item->id }}">
            <x-modal id="modalEditJemaat{{ $item->id }}" title="Edit Jemaat: {{ $item->nama }}" icon="fas fa-user-edit" maxWidth="800px">
                <form action="{{ route('admin.jemaat.update', $item) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Informasi Dasar</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Sektor <span class="required">*</span></label>
                                <select name="id_sektor" class="form-control" required>
                                    <option value="">-- Pilih Sektor --</option>
                                    @foreach($sektorList as $s)
                                        <option value="{{ $s->id }}"
                                            {{ old('id_sektor', $item->id_sektor) == $s->id ? 'selected' : '' }}>
                                            {{ $s->nama_wilayah }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_sektor') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Status Keanggotaan <span class="required">*</span></label>
                                <select name="status_keanggotaan" class="form-control" required>
                                    @foreach(['Menunggu Verifikasi','Aktif','Ditolak','Tidak Aktif','Pindah','Meninggal'] as $st)
                                        <option value="{{ $st }}"
                                            {{ old('status_keanggotaan', $item->status_keanggotaan) == $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="required">*</span></label>
                                <input type="text" name="nama" class="form-control"
                                    value="{{ old('nama', $item->nama) }}" required>
                                @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>NIK (16 digit)</label>
                                <input type="text" name="nik" class="form-control"
                                    value="{{ old('nik', $item->nik) }}" maxlength="16">
                                @error('nik') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Jenis Kelamin <span class="required">*</span></label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="L" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Status Perkawinan</label>
                                <select name="status_perkawinan" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    @foreach(['Belum Menikah','Menikah','Cerai','Janda','Duda'] as $sp)
                                        <option value="{{ $sp }}"
                                            {{ old('status_perkawinan', $item->status_perkawinan) == $sp ? 'selected' : '' }}>
                                            {{ $sp }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Kelahiran & Kontak</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="{{ old('tempat_lahir', $item->tempat_lahir) }}">
                            </div>
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', $item->tanggal_lahir?->format('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>No. Telepon</label>
                                <input type="text" name="no_tlp" class="form-control"
                                    value="{{ old('no_tlp', $item->no_tlp) }}">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $item->email) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $item->alamat) }}</textarea>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Keanggotaan Gereja</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tanggal Bergabung</label>
                                <input type="date" name="tanggal_bergabung" class="form-control"
                                    value="{{ old('tanggal_bergabung', $item->tanggal_bergabung?->format('Y-m-d')) }}">
                            </div>
                            <div class="form-group">
                                <label>Foto</label>
                                @if($item->foto)
                                    <div style="margin-bottom:8px;">
                                        <img src="{{ Storage::url($item->foto) }}" alt="Foto"
                                            style="width:80px; height:80px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0;">
                                    </div>
                                @endif
                                <input type="file" name="foto" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                                    <input type="checkbox" name="status_baptis" value="1"
                                        {{ old('status_baptis', $item->status_baptis) ? 'checked' : '' }}> Sudah Baptis
                                </label>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Baptis</label>
                                <input type="date" name="tanggal_baptis" class="form-control"
                                    value="{{ old('tanggal_baptis', $item->tanggal_baptis?->format('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                                    <input type="checkbox" name="status_sidi" value="1"
                                        {{ old('status_sidi', $item->status_sidi) ? 'checked' : '' }}> Sudah Sidi
                                </label>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Sidi</label>
                                <input type="date" name="tanggal_sidi" class="form-control"
                                    value="{{ old('tanggal_sidi', $item->tanggal_sidi?->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Pendidikan & Pekerjaan</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control"
                                    value="{{ old('pekerjaan', $item->pekerjaan) }}">
                            </div>
                            <div class="form-group">
                                <label>Pendidikan Terakhir</label>
                                <select name="pendidikan_terakhir" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    @foreach(['SD','SMP','SMA/SMK','D3','S1','S2','S3','Lainnya'] as $pend)
                                        <option value="{{ $pend }}"
                                            {{ old('pendidikan_terakhir', $item->pendidikan_terakhir) == $pend ? 'selected' : '' }}>
                                            {{ $pend }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn-admin-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </x-modal>
        </div>
    @endforeach
</div>
