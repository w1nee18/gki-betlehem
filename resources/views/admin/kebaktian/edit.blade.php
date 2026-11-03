@extends('layouts.admin')

@section('title', 'Edit Kebaktian')

@section('content')
    <div style="margin-bottom:24px;">
        <a href="{{ route('admin.kebaktian.index') }}">&larr; Kembali</a>
    </div>

    <div class="admin-card" style="max-width:700px;">
        <div class="admin-card-header">
            <h3>Form Edit Kebaktian</h3>
        </div>

        <div class="form-body">
            <form action="{{ route('admin.kebaktian.update', $kebaktian) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Kebaktian <span class="required">*</span></label>
                        <input type="text" name="nama_kebaktian" class="form-control"
                            value="{{ old('nama_kebaktian', $kebaktian->nama_kebaktian ?: ($kebaktian->jenis_kebaktian ?: '')) }}"
                            placeholder="cth: Kebaktian Minggu Pagi / HUT PW" required>
                    </div>

                    <div class="form-group">
                        <label>Status Kebaktian <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="Terjadwal" {{ old('status', $kebaktian->status ?? 'Terjadwal') == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="Selesai" {{ old('status', $kebaktian->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Kebaktian <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                            value="{{ old('tanggal_kebaktian', $kebaktian->tanggal_kebaktian ? \Carbon\Carbon::parse($kebaktian->tanggal_kebaktian)->format('Y-m-d\TH:i') : '') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Kategorial <span class="required">*</span></label>
                        <select name="id_kategorial" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach($kategorial as $kat)
                                <option value="{{ $kat->id }}" {{ old('id_kategorial', $kebaktian->id_kategorial) == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategorial }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jemaat Tuan Rumah (Opsional)</label>
                        <select name="id_jemaat" class="form-control">
                            <option value="">-- Pilih Jemaat --</option>
                            @foreach($jemaatList as $j)
                                <option value="{{ $j->id }}" {{ old('id_jemaat', $kebaktian->id_jemaat) == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama }} ({{ $j->sektor?->nama_wilayah ?? 'Tanpa Sektor' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kebaktian</label>
                        <input type="text" name="jenis_kebaktian" class="form-control"
                            value="{{ old('jenis_kebaktian', $kebaktian->jenis_kebaktian) }}"
                            placeholder="cth: Kebaktian Minggu, Kebaktian Pemuda, Kebaktian Anak">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Kebaktian <span class="required">*</span></label>
                        <input type="text" name="tempat_kebaktian" class="form-control"
                            value="{{ old('tempat_kebaktian', $kebaktian->tempat_kebaktian) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Sektor</label>
                        <select name="id_sektor" class="form-control">
                            <option value="">-- Pilih Sektor --</option>
                            @foreach($sektorList as $s)
                                <option value="{{ $s->id }}" {{ old('id_sektor', $kebaktian->id_sektor) == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $kebaktian->deskripsi) }}</textarea>
                </div>

                <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">

                <h4 style="margin-bottom:16px;">Detail Kehadiran & Persembahan</h4>

                @php $detail = $kebaktian->detail; @endphp
                <div class="form-row">
                    <div class="form-group">
                        <label>Total Jemaat</label>
                        <input type="number" name="total_jemaat" class="form-control" value="{{ old('total_jemaat', $detail->total_jemaat ?? 0) }}"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Jumlah Pria</label>
                        <input type="number" name="jumlah_pria" class="form-control" value="{{ old('jumlah_pria', $detail->jumlah_pria ?? 0) }}"
                            min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Wanita</label>
                        <input type="number" name="jumlah_wanita" class="form-control" value="{{ old('jumlah_wanita', $detail->jumlah_wanita ?? 0) }}"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" class="form-control" value="{{ old('jumlah_anak', $detail->jumlah_anak ?? 0) }}"
                            min="0">
                    </div>
                </div>

                <div class="form-group" style="max-width:300px;">
                    <label>Persembahan (Rp)</label>
                    <input type="number" name="persembahan" class="form-control" value="{{ old('persembahan', $detail->persembahan ?? 0) }}"
                        min="0">
                </div>

                <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">

                <h4 style="margin-bottom:16px;">Petugas Pelayanan</h4>

                <div id="petugas-container">
                    @forelse($kebaktian->petugasKebaktian as $idx => $pt)
                        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative;">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>PHMJ</label>
                                    <select name="petugas[{{ $idx }}][id_phmj]" class="form-control">
                                        <option value="">-- Pilih PHMJ --</option>
                                        @foreach($phmjList as $p)
                                            <option value="{{ $p->id }}" {{ $pt->id_phmj == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Pelayanan (PHMJ)</label>
                                    <input type="text" name="petugas[{{ $idx }}][pelayanan_phmj]" class="form-control"
                                        value="{{ $pt->id_phmj ? $pt->pelayanan : '' }}" placeholder="cth: Pengkhotbah">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Atau Nama Petugas (Non-PHMJ)</label>
                                    <input type="text" name="petugas[{{ $idx }}][nama_petugas]" class="form-control"
                                        value="{{ !$pt->id_phmj ? $pt->nama_petugas : '' }}" placeholder="cth: Pdt. John Doe">
                                </div>
                                <div class="form-group">
                                    <label>Pelayanan (Non-PHMJ)</label>
                                    <input type="text" name="petugas[{{ $idx }}][pelayanan_nama]" class="form-control"
                                        value="{{ !$pt->id_phmj ? $pt->pelayanan : '' }}" placeholder="cth: Firman">
                                </div>
                            </div>
                            @if($idx > 0)
                                <button type="button" onclick="this.closest('.petugas-row').remove()" style="position:absolute;right:0;top:0;color:#ef4444;background:none;border:none;cursor:pointer;font-size:1.2rem;">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            @endif
                        </div>
                    @empty
                        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px;">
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
                    @endforelse
                </div>

                <button type="button" class="btn-admin-secondary" style="margin-bottom:20px;" onclick="tambahPetugas()">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </button>

                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.kebaktian.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let petugasIndex = {{ max(count($kebaktian->petugasKebaktian), 1) }};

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
@endsection

