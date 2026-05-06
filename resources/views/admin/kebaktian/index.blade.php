@extends('layouts.admin')
@section('title', 'Jadwal Kebaktian')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kebaktian</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahKebaktian">
            <i class="fas fa-plus"></i> Tambah Kebaktian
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
                        <th>Sektor</th>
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
                            <td>{{ $item->sektor ?? '-' }}</td>
                            <td>{{ $item->detail->total_jemaat ?? 0 }}</td>
                            <td class="action-cell">
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditKebaktian{{ $item->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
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
                            <td colspan="7" class="text-center">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">{{ $kebaktian->links() }}</div>
    </div>

    {{-- MODAL TAMBAH KEBAKTIAN --}}
    <x-modal id="modalTambahKebaktian" title="Tambah Jadwal Kebaktian" icon="fas fa-plus-circle" maxWidth="720px">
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
                        <label>Jumlah Pria</label>
                        <input type="number" name="jumlah_pria" class="form-control" value="{{ old('jumlah_pria', 0) }}"
                            min="0">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Wanita</label>
                        <input type="number" name="jumlah_wanita" class="form-control" value="{{ old('jumlah_wanita', 0) }}"
                            min="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" class="form-control" value="{{ old('jumlah_anak', 0) }}"
                            min="0">
                    </div>
                    <div class="form-group">
                        <label>Persembahan</label>
                        <div style="display:flex; align-items:center;">
                            <span
                                style="background:#f1f5f9; padding:8px 12px; border:1px solid #cbd5e1; border-right:none; border-radius:6px 0 0 6px; color:#64748b;">Rp</span>
                            <input type="text" name="persembahan" class="form-control mask-money"
                                style="border-radius:0 6px 6px 0;"
                                value="{{ number_format(old('persembahan', 0), 0, ',', '.') }}" placeholder="0">
                        </div>
                    </div>
                </div>

                {{-- Petugas --}}
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                <div id="petugasContainer">
                    <div class="petugas-row"
                        style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[0][id_phmj]" class="form-control">
                                    <option value="">-- Pilih PHMJ --</option>
                                    @foreach($phmjList as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[0][pelayanan_phmj]" class="form-control"
                                    placeholder="cth: Liturgi">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Atau Nama Petugas (Non-PHMJ)</label>
                                <input type="text" name="petugas[0][nama_petugas]" class="form-control"
                                    placeholder="cth: Pdt. John Doe">
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[0][pelayanan_nama]" class="form-control"
                                    placeholder="cth: Firman">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;" onclick="tambahPetugasModal()">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </button>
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

    {{-- MODAL EDIT KEBAKTIAN --}}
    @foreach($kebaktian as $item)
        <x-modal id="modalEditKebaktian{{ $item->id }}" title="Edit Jadwal Kebaktian" icon="fas fa-edit" maxWidth="720px">
            <form action="{{ route('admin.kebaktian.update', $item) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Kebaktian <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                                value="{{ old('tanggal_kebaktian', $item->tanggal_kebaktian ? \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('Y-m-d\TH:i') : '') }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Kategorial <span class="required">*</span></label>
                            <select name="id_kategorial" class="form-control" required>
                                @foreach($kategorial as $kat)
                                    <option value="{{ $kat->id }}" {{ old('id_kategorial', $item->id_kategorial) == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategorial }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tempat Kebaktian <span class="required">*</span></label>
                            <input type="text" name="tempat_kebaktian" class="form-control"
                                value="{{ old('tempat_kebaktian', $item->tempat_kebaktian) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Sektor</label>
                            <input type="text" name="sektor" class="form-control" value="{{ old('sektor', $item->sektor) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            rows="2">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                    </div>

                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Detail Kehadiran & Persembahan</h4>
                    @php $detail = $item->detail; @endphp
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah Pria</label>
                            <input type="number" name="jumlah_pria" class="form-control"
                                value="{{ old('jumlah_pria', $detail->jumlah_pria ?? 0) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label>Jumlah Wanita</label>
                            <input type="number" name="jumlah_wanita" class="form-control"
                                value="{{ old('jumlah_wanita', $detail->jumlah_wanita ?? 0) }}" min="0">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" class="form-control"
                                value="{{ old('jumlah_anak', $detail->jumlah_anak ?? 0) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label>Persembahan</label>
                            <div style="display:flex; align-items:center;">
                                <span
                                    style="background:#f1f5f9; padding:8px 12px; border:1px solid #cbd5e1; border-right:none; border-radius:6px 0 0 6px; color:#64748b;">Rp</span>
                                <input type="text" name="persembahan" class="form-control mask-money"
                                    style="border-radius:0 6px 6px 0;"
                                    value="{{ number_format(old('persembahan', $detail->persembahan ?? 0), 0, ',', '.') }}"
                                    placeholder="0">
                            </div>
                        </div>
                    </div>

                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                    <div id="petugasContainerEdit{{ $item->id }}">
                        {{-- Because Edit mode loads individual records, we group them into single blocks where applicable, but
                        to keep it simple, we just generate one block per record --}}
                        @foreach($item->petugasKebaktian as $idx => $pt)
                            <div class="petugas-row"
                                style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>PHMJ</label>
                                        <select name="petugas[{{ $idx }}][id_phmj]" class="form-control">
                                            <option value="">-- Pilih PHMJ --</option>
                                            @foreach($phmjList as $p)
                                                <option value="{{ $p->id }}" {{ $pt->id_phmj == $p->id ? 'selected' : '' }}>{{ $p->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[{{ $idx }}][pelayanan_phmj]" class="form-control"
                                            value="{{ $pt->id_phmj ? $pt->pelayanan : '' }}">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Atau Nama Petugas (Non-PHMJ)</label>
                                        <input type="text" name="petugas[{{ $idx }}][nama_petugas]" class="form-control"
                                            value="{{ old('petugas.' . $idx . '.nama_petugas', $pt->nama_petugas) }}"
                                            placeholder="cth: Pdt. John Doe">
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[{{ $idx }}][pelayanan_nama]" class="form-control"
                                            value="{{ !$pt->id_phmj ? $pt->pelayanan : '' }}">
                                    </div>
                                    @if($idx > 0)
                                        <button type="button" onclick="this.closest('.petugas-row').remove()"
                                            style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        @if($item->petugasKebaktian->count() == 0)
                            <div class="petugas-row"
                                style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>PHMJ</label>
                                        <select name="petugas[0][id_phmj]" class="form-control">
                                            <option value="">-- Pilih PHMJ --</option>
                                            @foreach($phmjList as $p)
                                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[0][pelayanan_phmj]" class="form-control">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Atau Nama Petugas (Non-PHMJ)</label>
                                        <input type="text" name="petugas[0][nama_petugas]" class="form-control"
                                            placeholder="cth: Pdt. John Doe">
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[0][pelayanan_nama]" class="form-control">
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;"
                        onclick="tambahPetugasEditModal({{ $item->id }}, {{ $item->petugasKebaktian->count() ?: 1 }})">
                        <i class="fas fa-plus"></i> Tambah Petugas
                    </button>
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
    @endforeach

    <script>
        document.getElementById('btnTambahKebaktian').addEventListener('click', () => openModal('modalTambahKebaktian'));
            @if($errors->any()) openModal('modalTambahKebaktian'); @endif

        let petugasIdx = 1;
        function tambahPetugasModal() {
            const container = document.getElementById('petugasContainer');
            const firstSelect = container.querySelector('select');
            const opts = firstSelect ? firstSelect.innerHTML : '';
            const i = petugasIdx;
            const html = `
                    <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[${i}][id_phmj]" class="form-control">${opts}</select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_phmj]" class="form-control" placeholder="cth: Liturgi">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Atau Nama Petugas (Non-PHMJ)</label>
                                <input type="text" name="petugas[${i}][nama_petugas]" class="form-control" placeholder="cth: Pdt. John Doe">
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_nama]" class="form-control" placeholder="cth: Firman">
                            </div>
                            <button type="button" onclick="this.closest('.petugas-row').remove()"
                                style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>`;
            container.insertAdjacentHTML('beforeend', html);
            petugasIdx++;
        }

        const petugasEditIndices = {};
        function tambahPetugasEditModal(itemId, initialCount) {
            if (petugasEditIndices[itemId] === undefined) {
                petugasEditIndices[itemId] = initialCount;
            }
            const container = document.getElementById('petugasContainerEdit' + itemId);
            const firstSelect = container.querySelector('select');
            const opts = firstSelect ? firstSelect.innerHTML : '';
            const i = petugasEditIndices[itemId];
            const html = `
                    <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[${i}][id_phmj]" class="form-control">${opts}</select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_phmj]" class="form-control" placeholder="cth: Liturgi">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Atau Nama Petugas (Non-PHMJ)</label>
                                <input type="text" name="petugas[${i}][nama_petugas]" class="form-control" placeholder="cth: Pdt. John Doe">
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_nama]" class="form-control" placeholder="cth: Firman">
                            </div>
                            <button type="button" onclick="this.closest('.petugas-row').remove()"
                                style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>`;
            container.insertAdjacentHTML('beforeend', html);
            petugasEditIndices[itemId]++;
        }

        // Rupiah Masking
        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('mask-money')) {
                let value = e.target.value.replace(/[^0-9]/g, '');
                if (value === '') value = '0';
                e.target.value = new Intl.NumberFormat('id-ID').format(parseInt(value));
            }
        });
    </script>
@endsection