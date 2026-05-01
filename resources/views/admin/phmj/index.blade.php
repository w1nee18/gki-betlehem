@extends('layouts.admin')
@section('title', 'Data PHMJ')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar PHMJ</h2>
        <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.phmj-jabatan.index') }}" class="btn-admin-secondary">
                <i class="fas fa-briefcase"></i> Kelola Jabatan
            </a>
            <button type="button" class="btn-admin-primary" id="btnTambahPhmj">
                <i class="fas fa-plus"></i> Tambah PHMJ
            </button>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($phmj as $i => $item)
                        <tr>
                            <td>{{ $phmj->firstItem() + $i }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->jabatan->nama_jabatan ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->periode_mulai)->format('Y') }} -
                                {{ $item->periode_selesai ? \Carbon\Carbon::parse($item->periode_selesai)->format('Y') : 'Sekarang' }}
                            </td>
                            <td><span class="badge {{ $item->status == 'Aktif' ? 'green' : 'yellow' }}">{{ $item->status }}</span>
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('admin.phmj.edit', $item) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.phmj.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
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
        <div class="pagination-wrapper">{{ $phmj->links() }}</div>
    </div>

    {{-- MODAL TAMBAH PHMJ --}}
    <div class="modal-overlay" id="modalTambahPhmj" role="dialog" aria-modal="true" aria-labelledby="modalPhmjTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalPhmjTitle"><i class="fas fa-plus-circle"></i> Tambah Data PHMJ</h3>
                <button type="button" class="modal-close-btn" id="btnClosePhmj" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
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
                    <button type="button" class="btn-admin-secondary" id="btnCancelPhmj">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const overlay   = document.getElementById('modalTambahPhmj');
            const btnOpen   = document.getElementById('btnTambahPhmj');
            const btnClose  = document.getElementById('btnClosePhmj');
            const btnCancel = document.getElementById('btnCancelPhmj');

            function openModal()  { overlay.classList.add('active');    document.body.style.overflow = 'hidden'; }
            function closeModal() { overlay.classList.remove('active'); document.body.style.overflow = ''; }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);
            overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal(); });

            @if($errors->any()) openModal(); @endif
        })();
    </script>
@endsection