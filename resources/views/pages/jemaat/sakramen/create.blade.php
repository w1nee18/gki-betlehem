@extends('layouts.admin')
@section('title', 'Formulir Pengajuan Sakramen')
@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
        <a href="{{ route('jemaat.sakramen.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.9rem;">
            <i class="fas fa-arrow-left"></i> Kembali ke Riwayat Sakramen
        </a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Formulir Pengajuan Pelayanan Sakramen</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Isi formulir berikut dengan lengkap untuk ditinjau oleh Sekretariat GKI Betlehem DOK II Jayapura</p>
</div>

<div class="admin-card" style="max-width: 800px; padding: 28px;">
    @if($errors->any())
        <div style="margin-bottom: 20px; background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px;">
            <strong style="display: block; margin-bottom: 6px;"><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan validasi:</strong>
            <ul style="margin: 0; padding-left: 20px; font-size: 0.85rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jemaat.sakramen.store') }}" method="POST">
        @csrf

        {{-- Data Pemohon --}}
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
            <div style="font-size: 0.82rem; font-weight: 600; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">
                Identitas Pemohon (Sesuai Akun Terdaftar)
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; font-size: 0.9rem;">
                <div><strong>Nama:</strong> {{ $jemaat->nama }}</div>
                <div><strong>Sektor:</strong> {{ $jemaat->sektor?->nama_wilayah ?? '-' }}</div>
                <div><strong>NIK:</strong> {{ $jemaat->nik ?? '-' }}</div>
                <div><strong>No HP:</strong> {{ $jemaat->no_tlp ?? '-' }}</div>
            </div>
        </div>

        {{-- Pemilihan Sakramen --}}
        <div class="form-row">
            <div class="form-group">
                <label>Jenis Sakramen / Pelayanan <span class="required">*</span></label>
                <select name="jenis_sakramen" id="jenis_sakramen" class="form-control" required onchange="toggleSakramenFields()">
                    <option value="">-- Pilih Jenis Sakramen --</option>
                    <option value="Baptis" {{ old('jenis_sakramen') == 'Baptis' ? 'selected' : '' }}>Baptisan Kudus</option>
                    <option value="Sidi" {{ old('jenis_sakramen') == 'Sidi' ? 'selected' : '' }}>Peneguhan Sidi</option>
                    <option value="Pernikahan" {{ old('jenis_sakramen') == 'Pernikahan' ? 'selected' : '' }}>Pemberkatan Pernikahan Kudus</option>
                    <option value="Pemakaman" {{ old('jenis_sakramen') == 'Pemakaman' ? 'selected' : '' }}>Ibadah Pemakaman</option>
                </select>
            </div>
            <div class="form-group">
                <label>Usulan Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal_pelaksanaan" class="form-control" value="{{ old('tanggal_pelaksanaan') }}">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 16px;">
            <label>Usulan Tempat Pelaksanaan (Gedung Gereja / Rumah Duka / Lainnya)</label>
            <input type="text" name="tempat" class="form-control" placeholder="Contoh: Gedung Gereja GKI Betlehem DOK II" value="{{ old('tempat') }}">
        </div>

        {{-- Kolom Khusus Pernikahan --}}
        <div id="section_pernikahan" style="display: none; background: #fffaf0; border: 1px solid #fed7aa; border-radius: 8px; padding: 18px; margin-bottom: 20px;">
            <h4 style="margin: 0 0 14px 0; color: #9a3412; font-size: 0.95rem;">
                <i class="fas fa-heart"></i> Data Calon Pasangan Pernikahan
            </h4>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap Pasangan <span class="required">*</span></label>
                    <input type="text" name="nama_pasangan" id="nama_pasangan" class="form-control" placeholder="Nama lengkap calon suami/istri" value="{{ old('nama_pasangan') }}">
                </div>
                <div class="form-group">
                    <label>NIK Pasangan (16 digit)</label>
                    <input type="text" name="nik_pasangan" class="form-control" maxlength="16" placeholder="16 digit NIK pasangan" value="{{ old('nik_pasangan') }}">
                </div>
            </div>
            <div class="form-group">
                <label>Alamat Domisili Pasangan</label>
                <textarea name="alamat_pasangan" class="form-control" rows="2" placeholder="Alamat lengkap pasangan saat ini...">{{ old('alamat_pasangan') }}</textarea>
            </div>
        </div>

        {{-- Kolom Khusus Pemakaman --}}
        <div id="section_pemakaman" style="display: none; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 18px; margin-bottom: 20px;">
            <h4 style="margin: 0 0 14px 0; color: #334155; font-size: 0.95rem;">
                <i class="fas fa-cross"></i> Data Almarhum / Almarhumah
            </h4>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap Almarhum / Almarhumah <span class="required">*</span></label>
                    <input type="text" name="nama_almarhum" id="nama_almarhum" class="form-control" placeholder="Nama almarhum/almarhumah" value="{{ old('nama_almarhum') }}">
                </div>
                <div class="form-group">
                    <label>Tanggal Wafat <span class="required">*</span></label>
                    <input type="date" name="tanggal_wafat" id="tanggal_wafat" class="form-control" value="{{ old('tanggal_wafat') }}">
                </div>
            </div>
            <div class="form-group">
                <label>Rencana Lokasi Pemakaman</label>
                <input type="text" name="tempat_pemakaman" class="form-control" placeholder="Contoh: TPU Tanah Hitam Abepura" value="{{ old('tempat_pemakaman') }}">
            </div>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
            <a href="{{ route('jemaat.sakramen.index') }}" class="btn-cancel" style="padding: 10px 20px; border-radius: 8px; text-decoration: none; border: 1px solid #cbd5e1; color: #475569;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px;">
                <i class="fas fa-paper-plane"></i> Kirim Pengajuan Sakramen
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function toggleSakramenFields() {
        const jenis = document.getElementById('jenis_sakramen').value;
        const secPernikahan = document.getElementById('section_pernikahan');
        const secPemakaman = document.getElementById('section_pemakaman');
        const inputPasangan = document.getElementById('nama_pasangan');
        const inputAlmarhum = document.getElementById('nama_almarhum');
        const inputWafat = document.getElementById('tanggal_wafat');

        if (jenis === 'Pernikahan') {
            secPernikahan.style.display = 'block';
            secPemakaman.style.display = 'none';
            inputPasangan.required = true;
            inputAlmarhum.required = false;
            inputWafat.required = false;
        } else if (jenis === 'Pemakaman') {
            secPernikahan.style.display = 'none';
            secPemakaman.style.display = 'block';
            inputPasangan.required = false;
            inputAlmarhum.required = true;
            inputWafat.required = true;
        } else {
            secPernikahan.style.display = 'none';
            secPemakaman.style.display = 'none';
            inputPasangan.required = false;
            inputAlmarhum.required = false;
            inputWafat.required = false;
        }
    }

    document.addEventListener('DOMContentLoaded', toggleSakramenFields);
</script>
@endpush
@endsection
