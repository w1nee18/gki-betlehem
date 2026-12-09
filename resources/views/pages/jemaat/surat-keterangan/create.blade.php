@extends('layouts.admin')

@section('title', 'Ajukan Surat Keterangan - GKI Betlehem DOK II')

@section('content')
<style>
    .sk-create-wrap {
        max-width: 920px;
        margin: 0 auto;
    }
    .sk-top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .sk-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #7C5832;
        text-decoration: none;
        padding: 6px 13px;
        border-radius: 999px;
        background: #FAF7F2;
        border: 1px solid #E5DDD2;
        transition: all 0.16s ease;
    }
    .sk-back-link:hover {
        background: #F3ECE2;
        border-color: #8C643E;
        transform: translateX(-2px);
    }
    .sk-header {
        margin-bottom: 18px;
    }
    .sk-header h1 {
        margin: 0 0 4px 0;
        font-size: 1.48rem;
        font-weight: 800;
        color: #1E293B;
        letter-spacing: -0.02em;
    }
    .sk-header p {
        margin: 0;
        font-size: 0.88rem;
        color: #64748B;
    }
    .sk-flow-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 18px;
    }
    .sk-flow-step {
        background: #FFFFFF;
        border: 1px solid #E5DDD2;
        border-radius: 12px;
        padding: 11px 14px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .sk-flow-step.active {
        background: #FAF7F2;
        border-color: #8C643E;
    }
    .sk-flow-num {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: #E2E8F0;
        color: #475569;
        font-size: 0.78rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .sk-flow-step.active .sk-flow-num {
        background: #7C5832;
        color: #FFFFFF;
    }
    .sk-flow-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #1E293B;
        margin-bottom: 2px;
    }
    .sk-flow-desc {
        font-size: 0.75rem;
        color: #64748B;
        line-height: 1.4;
    }
    .sk-card {
        background: #FFFFFF;
        border: 1px solid #E5DDD2;
        border-radius: 18px;
        padding: 24px 28px;
        box-shadow: 0 10px 28px -12px rgba(60, 42, 24, 0.1);
    }
    .applicant-box {
        background: linear-gradient(180deg, #FAF7F2 0%, #F6EFE6 100%);
        border: 1px solid #E5DDD2;
        border-left: 4px solid #7C5832;
        border-radius: 13px;
        padding: 16px 18px;
        margin-bottom: 22px;
    }
    .applicant-box-title {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #7C5832;
        margin: 0 0 12px 0;
    }
    .applicant-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }
    .applicant-item {
        background: rgba(255, 255, 255, 0.75);
        border: 1px solid #EAE2D6;
        border-radius: 10px;
        padding: 9px 12px;
    }
    .applicant-label {
        display: block;
        font-size: 0.73rem;
        font-weight: 600;
        color: #64748B;
        margin-bottom: 3px;
    }
    .applicant-value {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1E293B;
        word-break: break-word;
    }
    .sk-field {
        margin-bottom: 18px;
    }
    .sk-label {
        display: block;
        font-size: 0.86rem;
        font-weight: 700;
        color: #1E293B;
        margin-bottom: 7px;
    }
    .sk-label .req {
        color: #DC2626;
    }
    .sk-input,
    .sk-select,
    .sk-textarea {
        width: 100%;
        border: 1.5px solid #CBD5E1;
        border-radius: 11px;
        font-family: inherit;
        font-size: 0.92rem;
        color: #1E293B;
        background-color: #FFFFFF;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
        box-sizing: border-box;
    }
    .sk-input,
    .sk-select {
        height: 44px;
        padding: 0 14px;
    }
    .sk-select {
        cursor: pointer;
    }
    .sk-textarea {
        min-height: 112px;
        padding: 12px 14px;
        line-height: 1.55;
        resize: vertical;
    }
    .sk-input:focus,
    .sk-select:focus,
    .sk-textarea:focus {
        outline: none;
        border-color: #7C5832;
        box-shadow: 0 0 0 3.5px rgba(124, 88, 50, 0.14);
    }
    .sk-hint {
        display: block;
        margin-top: 5px;
        font-size: 0.78rem;
        color: #64748B;
    }
    .sk-error {
        display: block;
        margin-top: 5px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #DC2626;
    }
    .sk-alert-info {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: 0.82rem;
        line-height: 1.5;
        margin-bottom: 18px;
    }
    .sk-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #F1ECE4;
    }
    .btn-sk-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 20px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1.5px solid #CBD5E1;
        color: #475569;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.16s ease;
    }
    .btn-sk-cancel:hover {
        background: #F8FAFC;
        border-color: #94A3B8;
        color: #1E293B;
    }
    .btn-sk-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 24px;
        border-radius: 10px;
        background: linear-gradient(135deg, #7C5832 0%, #5E4123 100%);
        border: none;
        color: #FFFFFF;
        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 18px -6px rgba(124, 88, 50, 0.55);
        transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
    }
    .btn-sk-submit:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
        box-shadow: 0 12px 22px -6px rgba(124, 88, 50, 0.65);
    }
    .btn-sk-submit:active {
        transform: translateY(0);
    }

    @media (max-width: 860px) {
        .applicant-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .sk-flow-bar {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 540px) {
        .sk-card {
            padding: 18px 16px;
        }
        .applicant-grid {
            grid-template-columns: 1fr;
        }
        .sk-actions {
            flex-direction: column-reverse;
        }
        .btn-sk-cancel,
        .btn-sk-submit {
            width: 100%;
        }
    }
</style>

<div class="sk-create-wrap">
    <div class="sk-top-bar">
        <a href="{{ route('jemaat.surat-keterangan.index') }}" class="sk-back-link">
            <i data-lucide="arrow-left" style="width:15px; height:15px;"></i>
            Kembali ke Riwayat
        </a>
    </div>

    <div class="sk-header">
        <h1>Formulir Pengajuan Surat Keterangan</h1>
        <p>Lengkapi jenis surat dan kebutuhan Anda untuk diverifikasi oleh Sekretariat GKI Betlehem DOK II</p>
    </div>

    {{-- Alur Pengajuan 3 Langkah --}}
    <div class="sk-flow-bar">
        <div class="sk-flow-step active">
            <span class="sk-flow-num">1</span>
            <div>
                <div class="sk-flow-title">Isi &amp; Kirim Permohonan</div>
                <div class="sk-flow-desc">Pilih jenis surat dan lengkapi gereja terkait atau keperluan.</div>
            </div>
        </div>
        <div class="sk-flow-step">
            <span class="sk-flow-num">2</span>
            <div>
                <div class="sk-flow-title">Verifikasi Sekretariat</div>
                <div class="sk-flow-desc">Sekretaris memeriksa data keanggotaan dan memberi nomor surat resmi.</div>
            </div>
        </div>
        <div class="sk-flow-step">
            <span class="sk-flow-num">3</span>
            <div>
                <div class="sk-flow-title">Surat Terbit (PDF)</div>
                <div class="sk-flow-desc">Setelah disetujui, surat resmi langsung dapat diunduh dari riwayat.</div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:12px 16px; border-radius:12px; font-size:0.85rem; margin-bottom:16px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="sk-card">
        <div class="applicant-box">
            <div class="applicant-box-title">
                <i data-lucide="user-check" style="width:15px; height:15px;"></i>
                Identitas Pemohon (Otomatis dari Data Jemaat)
            </div>
            <div class="applicant-grid">
                <div class="applicant-item">
                    <span class="applicant-label">Nama Lengkap</span>
                    <div class="applicant-value">{{ $jemaat->nama ?? Auth::user()->nama ?? '-' }}</div>
                </div>
                <div class="applicant-item">
                    <span class="applicant-label">Wilayah Sektor</span>
                    <div class="applicant-value">{{ $jemaat->sektor->nama_wilayah ?? $jemaat->sektor->nama_sektor ?? '-' }}</div>
                </div>
                <div class="applicant-item">
                    <span class="applicant-label">NIK KTP</span>
                    <div class="applicant-value"><x-masked-nik :nik="$jemaat->nik ?? null" /></div>
                </div>
                <div class="applicant-item">
                    <span class="applicant-label">No. Telepon / WA</span>
                    <div class="applicant-value">{{ $jemaat->no_tlp ?? $jemaat->no_hp ?? Auth::user()->no_hp ?? '-' }}</div>
                </div>
            </div>
        </div>

        <form action="{{ route('jemaat.surat-keterangan.store') }}" method="POST">
            @csrf

            <div class="sk-field">
                <label for="jenis_surat" class="sk-label">
                    Jenis Surat Keterangan <span class="req">*</span>
                </label>
                <select id="jenis_surat" name="jenis_surat" class="sk-select" required onchange="toggleGerejaFields()">
                    <option value="">— Pilih Jenis Surat —</option>
                    <option value="Keterangan Aktif" {{ old('jenis_surat') == 'Keterangan Aktif' ? 'selected' : '' }}>Surat Keterangan Anggota Aktif</option>
                    <option value="Atestasi Keluar" {{ old('jenis_surat') == 'Atestasi Keluar' ? 'selected' : '' }}>Surat Atestasi Keluar (Pindah Gereja)</option>
                    <option value="Atestasi Masuk" {{ old('jenis_surat') == 'Atestasi Masuk' ? 'selected' : '' }}>Surat Atestasi Masuk (Dari Gereja Lain)</option>
                    <option value="Keterangan Belum Menikah" {{ old('jenis_surat') == 'Keterangan Belum Menikah' ? 'selected' : '' }}>Surat Keterangan Belum Menikah / Numpang Nikah</option>
                    <option value="Keterangan Baptis / Sidi" {{ old('jenis_surat') == 'Keterangan Baptis / Sidi' ? 'selected' : '' }}>Surat Keterangan Telah Dibaptis / Sidi</option>
                    <option value="Keterangan Aktif Pelayanan" {{ old('jenis_surat') == 'Keterangan Aktif Pelayanan' ? 'selected' : '' }}>Surat Keterangan Aktif Pelayanan (Komisi / Majelis)</option>
                    <option value="Keterangan Lain" {{ old('jenis_surat') == 'Keterangan Lain' ? 'selected' : '' }}>Surat Keterangan Lainnya (RT / Dukcapil / Pilkada / Umum)</option>
                </select>
                <span class="sk-hint" id="jenisSuratGuide">Pilih jenis surat yang sesuai dengan kebutuhan administrasi gerejawi maupun instansi Anda.</span>
                @error('jenis_surat')
                    <span class="sk-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Field Dinamis Atestasi Keluar --}}
            <div class="sk-field" id="wrapTujuanGereja" style="display: none;">
                <label for="tujuan_gereja" class="sk-label">
                    Nama Gereja Tujuan <span class="req">*</span>
                </label>
                <input type="text" id="tujuan_gereja" name="tujuan_gereja" class="sk-input"
                    value="{{ old('tujuan_gereja') }}"
                    placeholder="Contoh: GKI Klasis Kota Jayapura / GKI Pondok Indah Jakarta">
                <span class="sk-hint">Tuliskan nama lengkap gereja tujuan perpindahan keanggotaan jemaat.</span>
                @error('tujuan_gereja')
                    <span class="sk-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="sk-alert-info" id="alertAtestasiKeluar" style="display: none;">
                <strong>Catatan Atestasi Keluar:</strong> Apabila permohonan Atestasi Keluar disetujui dan surat diterbitkan oleh Sekretariat, status keanggotaan Anda di GKI Betlehem DOK II akan otomatis berubah menjadi <strong>Non-Aktif</strong>.
            </div>

            {{-- Field Dinamis Atestasi Masuk --}}
            <div class="sk-field" id="wrapAsalGereja" style="display: none;">
                <label for="asal_gereja" class="sk-label">
                    Nama Gereja Asal <span class="req">*</span>
                </label>
                <input type="text" id="asal_gereja" name="asal_gereja" class="sk-input"
                    value="{{ old('asal_gereja') }}"
                    placeholder="Contoh: GKI Sion Sentani / HKBP Ressort Jayapura">
                <span class="sk-hint">Tuliskan nama gereja asal tempat Anda terdaftar sebelumnya.</span>
                @error('asal_gereja')
                    <span class="sk-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="sk-field">
                <label for="keterangan" class="sk-label" id="labelKeterangan">
                    Keterangan / Keperluan Pengajuan
                </label>
                <textarea id="keterangan" name="keterangan" class="sk-textarea"
                    placeholder="Jelaskan tujuan atau keperluan penggunaan surat keterangan ini...">{{ old('keterangan') }}</textarea>
                <span class="sk-hint" id="keteranganHint">Contoh: Untuk keperluan administrasi RT/Dukcapil, Pilkada, persyaratan sekolah/instansi, atau detail posisi pelayanan.</span>
                @error('keterangan')
                    <span class="sk-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="sk-actions">
                <a href="{{ route('jemaat.surat-keterangan.index') }}" class="btn-sk-cancel">
                    Batal
                </a>
                <button type="submit" class="btn-sk-submit">
                    <i data-lucide="send" style="width:16px; height:16px;"></i>
                    <span>Kirim Pengajuan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleGerejaFields() {
        const jenis = document.getElementById('jenis_surat').value;
        const wrapTujuan = document.getElementById('wrapTujuanGereja');
        const inputTujuan = document.getElementById('tujuan_gereja');
        const alertKeluar = document.getElementById('alertAtestasiKeluar');
        const wrapAsal = document.getElementById('wrapAsalGereja');
        const inputAsal = document.getElementById('asal_gereja');
        const labelKet = document.getElementById('labelKeterangan');
        const inputKet = document.getElementById('keterangan');
        const hintKet = document.getElementById('keteranganHint');
        const guideEl = document.getElementById('jenisSuratGuide');

        const isKeluar = jenis === 'Atestasi Keluar';
        const isMasuk  = jenis === 'Atestasi Masuk';
        const isLain   = jenis === 'Keterangan Lain';

        wrapTujuan.style.display  = isKeluar ? 'block' : 'none';
        alertKeluar.style.display = isKeluar ? 'block' : 'none';
        inputTujuan.required      = isKeluar;

        wrapAsal.style.display    = isMasuk ? 'block' : 'none';
        inputAsal.required        = isMasuk;

        inputKet.required = isLain;
        labelKet.innerHTML = isLain
            ? 'Keterangan / Keperluan Pengajuan <span class="req">*</span>'
            : 'Keterangan / Keperluan Pengajuan';

        const guides = {
            'Keterangan Aktif': 'Digunakan untuk bukti keanggotaan jemaat aktif (syarat beasiswa, sekolah, atau instansi).',
            'Atestasi Keluar': 'Digunakan untuk perpindahan keanggotaan resmi dari GKI Betlehem DOK II ke gereja tujuan.',
            'Atestasi Masuk': 'Digunakan untuk pendaftaran/penerimaan anggota jemaat pindahan dari gereja asal.',
            'Keterangan Belum Menikah': 'Digunakan sebagai syarat administrasi pemberkatan nikah di gereja lain atau catatan sipil.',
            'Keterangan Baptis / Sidi': 'Digunakan sebagai surat keterangan resmi status Baptis/Sidi untuk syarat nikah atau administrasi gerejawi.',
            'Keterangan Aktif Pelayanan': 'Digunakan untuk menerangkan keaktifan sebagai pengurus komisi, pemuda, atau majelis jemaat.',
            'Keterangan Lain': 'Wajib jelaskan keperluan spesifik surat (misal: pengantar RT, Dukcapil, Pilkada, atau keperluan umum).'
        };
        guideEl.textContent = guides[jenis] || 'Pilih jenis surat yang sesuai dengan kebutuhan administrasi gerejawi maupun instansi Anda.';

        const placeholders = {
            'Keterangan Belum Menikah': 'Contoh: Untuk syarat pemberkatan pernikahan di GKI Sion / pengurusan Catatan Sipil.',
            'Keterangan Baptis / Sidi': 'Contoh: Untuk melengkapi berkas administrasi pernikahan / piagam fisik sedang dalam pengurusan.',
            'Keterangan Aktif Pelayanan': 'Contoh: Aktif melayani sebagai Pengurus Komisi Pemuda / Majelis Jemaat periode 2024–2027.',
            'Keterangan Lain': 'Contoh: Surat pengantar keterangan domisili jemaat untuk keperluan RT / Dukcapil / Pilkada.'
        };
        inputKet.placeholder = placeholders[jenis] || 'Jelaskan tujuan atau keperluan penggunaan surat keterangan ini...';
        if (hintKet && placeholders[jenis]) {
            hintKet.textContent = placeholders[jenis];
        }
    }

    document.addEventListener('DOMContentLoaded', toggleGerejaFields);
</script>
@endsection