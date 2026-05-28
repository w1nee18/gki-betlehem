<div>
    {{-- ===== ACTIONS ROW (SEARCH & BUTTONS) ===== --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap: 16px; flex-wrap: wrap;">
        <!-- Form Pencarian (Livewire) -->
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari PHMJ..." 
                class="search-input-konten"
            >
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>

        <!-- Tombol Aksi (Diperkecil) -->
        <div style="display:flex; align-items:center; gap:12px;">
            <a href="{{ route('admin.phmj-jabatan.index') }}" class="btn-admin-secondary" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-briefcase"></i> Kelola Jabatan
            </a>
            <button type="button" class="btn-admin-primary" id="btnTambahPhmj" onclick="openModal('modalTambahPhmj')" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-plus"></i> Tambah PHMJ
            </button>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="text-align: left;">Nama</th>
                        <th style="width: 180px; text-align: left;">Jabatan</th>
                        <th style="width: 140px; text-align: center;">Periode</th>
                        <th style="width: 100px; text-align: center;">Status</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($phmj as $i => $item)
                        <tr wire:key="phmj-row-{{ $item->id }}">
                            <td style="text-align: center;">{{ $phmj->firstItem() + $i }}</td>
                            <td style="text-align: left;">{{ $item->nama }}</td>
                            <td style="text-align: left;">{{ $item->jabatan->nama_jabatan ?? '-' }}</td>
                            <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->periode_mulai)->format('Y') }} -
                                {{ $item->periode_selesai ? \Carbon\Carbon::parse($item->periode_selesai)->format('Y') : 'Sekarang' }}
                            </td>
                            <td style="text-align: center;"><span
                                    class="badge {{ $item->status == 'Aktif' ? 'green' : 'yellow' }}">{{ $item->status }}</span>
                            </td>
                            <td class="action-cell" style="text-align: center;">
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditPhmj{{ $item->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.phmj.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $phmj->links('livewire.custom-pagination') }}
        </div>
    </div>

    {{-- MODAL TAMBAH PHMJ --}}
    <x-modal id="modalTambahPhmj" title="Tambah Data PHMJ" icon="fas fa-plus-circle">
        <form action="{{ route('admin.phmj.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}"
                        placeholder="Nama lengkap...">
                    @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jabatan <span class="required">*</span></label>
                        <select name="id_phmj_jabatan" class="form-control">
                            <option value="">-- Pilih --</option>
                            @foreach($jabatan as $jbt)
                                <option value="{{ $jbt->id }}" {{ old('id_phmj_jabatan') == $jbt->id ? 'selected' : '' }}>
                                    {{ $jbt->nama_jabatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_phmj_jabatan') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control">
                            <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Periode Mulai <span class="required">*</span></label>
                        <input type="date" name="periode_mulai" class="form-control" value="{{ old('periode_mulai') }}">
                        @error('periode_mulai') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Periode Selesai</label>
                        <input type="date" name="periode_selesai" class="form-control" value="{{ old('periode_selesai') }}">
                        @error('periode_selesai') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"
                        placeholder="Deskripsi (opsional)...">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small style="color:#64748b;">Format: JPG, PNG. Maks 2MB.</small>
                    @error('foto') <span class="form-error">{{ $message }}</span> @enderror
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

    {{-- MODAL EDIT PHMJ --}}
    @foreach($phmj as $item)
        <div wire:key="modal-edit-phmj-{{ $item->id }}">
            <x-modal id="modalEditPhmj{{ $item->id }}" title="Edit Data PHMJ" icon="fas fa-edit">
                <form action="{{ route('admin.phmj.update', $item) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama <span class="required">*</span></label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Jabatan <span class="required">*</span></label>
                                <select name="id_phmj_jabatan" class="form-control" required>
                                    @foreach($jabatan as $jbt)
                                        <option value="{{ $jbt->id }}" {{ old('id_phmj_jabatan', $item->id_phmj_jabatan) == $jbt->id ? 'selected' : '' }}>
                                            {{ $jbt->nama_jabatan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Status <span class="required">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="Aktif" {{ old('status', $item->status) == 'Aktif' ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="Nonaktif" {{ old('status', $item->status) == 'Nonaktif' ? 'selected' : '' }}>
                                        Nonaktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Periode Mulai <span class="required">*</span></label>
                                <input type="date" name="periode_mulai" class="form-control"
                                    value="{{ old('periode_mulai', $item->periode_mulai ? \Carbon\Carbon::parse($item->periode_mulai)->format('Y-m-d') : '') }}"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Periode Selesai</label>
                                <input type="date" name="periode_selesai" class="form-control"
                                    value="{{ old('periode_selesai', $item->periode_selesai ? \Carbon\Carbon::parse($item->periode_selesai)->format('Y-m-d') : '') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"
                                rows="3">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Foto</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            @if($item->foto) <small style="display:block; margin-top:6px; color:#64748b;">File saat ini:
                            {{ basename($item->foto) }}</small> @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn-admin-primary">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                    </div>
                </form>
            </x-modal>
        </div>
    @endforeach
</div>
