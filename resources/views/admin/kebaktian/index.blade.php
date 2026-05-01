@extends('layouts.admin')
@section('title', 'Jadwal Kebaktian')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kebaktian</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahKebaktian">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategorial</th>
                        <th>Tempat</th>
                        <th>Jemaat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kebaktian as $i => $item)
                        <tr>
                            <td>{{ $kebaktian->firstItem() + $i }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y H:i') }}</td>
                            <td>{{ $item->kategorial->nama_kategorial ?? '-' }}</td>
                            <td>{{ $item->tempat_kebaktian }}</td>
                            <td>{{ $item->detail->total_jemaat ?? 0 }}</td>
                            <td class="action-cell">
                                <a href="{{ route('admin.kebaktian.edit', $item) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.kebaktian.destroy', $item) }}" method="POST"
                                    style="display:inline;">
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
        <div class="pagination-wrapper">{{ $kebaktian->links() }}</div>
    </div>

    {{-- MODAL TAMBAH KEBAKTIAN --}}
    <div class="modal-overlay" id="modalTambahKebaktian" role="dialog" aria-modal="true"
        aria-labelledby="modalKebaktianTitle">
        <div class="modal-box" style="max-width:720px;">
            <div class="modal-header">
                <h3 id="modalKebaktianTitle"><i class="fas fa-plus-circle"></i> Tambah Jadwal Kebaktian</h3>
                <button type="button" class="modal-close-btn" id="btnCloseKebaktian" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.kebaktian.store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    {{-- Info Dasar --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Kebaktian <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                                value="{{ old('tanggal_kebaktian') }}">
                            @error('tanggal_kebaktian') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Kategorial <span class="required">*</span></label>
                            <select name="id_kategorial" class="form-control">
                                <option value="">-- Pilih --</option>
                                @foreach($kategorial as $kat)
                                    <option value="{{ $kat->id }}" {{ old('id_kategorial') == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategorial }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kategorial') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tempat Kebaktian <span class="required">*</span></label>
                            <input type="text" name="tempat_kebaktian" class="form-control"
                                value="{{ old('tempat_kebaktian') }}" placeholder="cth: Gedung Utama">
                            @error('tempat_kebaktian') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Sektor</label>
                            <input type="text" name="sektor" class="form-control" value="{{ old('sektor') }}"
                                placeholder="cth: Sektor A">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"
                            placeholder="Keterangan tambahan (opsional)...">{{ old('deskripsi') }}</textarea>
                    </div>

                    {{-- Detail Kehadiran --}}
                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Detail Kehadiran &amp; Persembahan
                    </h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Total Jemaat</label>
                            <input type="number" name="total_jemaat" class="form-control"
                                value="{{ old('total_jemaat', 0) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label>Jumlah Pria</label>
                            <input type="number" name="jumlah_pria" class="form-control" value="{{ old('jumlah_pria', 0) }}"
                                min="0">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah Wanita</label>
                            <input type="number" name="jumlah_wanita" class="form-control"
                                value="{{ old('jumlah_wanita', 0) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label>Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" class="form-control" value="{{ old('jumlah_anak', 0) }}"
                                min="0">
                        </div>
                    </div>
                    <div class="form-group" style="max-width:50%;">
                        <label>Persembahan (Rp)</label>
                        <input type="number" name="persembahan" class="form-control" value="{{ old('persembahan', 0) }}"
                            min="0">
                    </div>

                    {{-- Petugas --}}
                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                    <div id="petugasContainer">
                        <div class="form-row petugas-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[0][id_phmj]" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    @foreach($phmjList as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[0][pelayanan]" class="form-control"
                                    placeholder="cth: Pengkhotbah">
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;"
                        onclick="tambahPetugasModal()">
                        <i class="fas fa-plus"></i> Tambah Petugas
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" id="btnCancelKebaktian">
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
            const overlay = document.getElementById('modalTambahKebaktian');
            const btnOpen = document.getElementById('btnTambahKebaktian');
            const btnClose = document.getElementById('btnCloseKebaktian');
            const btnCancel = document.getElementById('btnCancelKebaktian');

            function openModal() { overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
            function closeModal() { overlay.classList.remove('active'); document.body.style.overflow = ''; }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);
            overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal(); });

                @if($errors->any()) openModal(); @endif
            })();

        let petugasIdx = 1;
        function tambahPetugasModal() {
            const container = document.getElementById('petugasContainer');
            const firstSelect = container.querySelector('select');
            const opts = firstSelect ? firstSelect.innerHTML : '';
            const html = `<div class="form-row petugas-row" style="position:relative;">
                    <div class="form-group">
                        <label>PHMJ</label>
                        <select name="petugas[${petugasIdx}][id_phmj]" class="form-control">${opts}</select>
                    </div>
                    <div class="form-group">
                        <label>Pelayanan</label>
                        <input type="text" name="petugas[${petugasIdx}][pelayanan]" class="form-control" placeholder="cth: Pengkhotbah">
                    </div>
                    <button type="button" onclick="this.closest('.petugas-row').remove()"
                        style="align-self:flex-end;margin-bottom:16px;color:#ef4444;background:none;border:none;cursor:pointer;font-size:1.2rem;">
                        <i class="fas fa-times-circle"></i>
                    </button>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            petugasIdx++;
        }
    </script>
@endsection