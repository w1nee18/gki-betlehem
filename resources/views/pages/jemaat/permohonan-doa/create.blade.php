@extends('layouts.admin')
@section('title', 'Kirim Permohonan Doa')
@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
        <a href="{{ route('jemaat.permohonan-doa.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.9rem;">
            <i class="fas fa-arrow-left"></i> Kembali ke Riwayat Doa
        </a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Kirim Permohonan Doa Baru</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Tim Pelayan Doa & Majelis Jemaat GKI Betlehem siap mendoakan setiap beban dan ucapan syukur Anda</p>
</div>

<div class="admin-card" style="max-width: 720px; padding: 28px;">
    @if($errors->any())
        <div style="margin-bottom: 20px; background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px;">
            <strong style="display: block; margin-bottom: 6px;"><i class="fas fa-exclamation-triangle"></i> Mohon periksa kembali isian form:</strong>
            <ul style="margin: 0; padding-left: 20px; font-size: 0.85rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jemaat.permohonan-doa.store') }}" method="POST">
        @csrf

        <div class="form-group" style="margin-bottom: 18px;">
            <label style="font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; display: block;">
                Kategori Pokok Doa
            </label>
            <select name="kategori" class="form-control" style="font-size: 0.9rem;">
                <option value="Kesehatan & Kesembuhan" {{ old('kategori') == 'Kesehatan & Kesembuhan' ? 'selected' : '' }}>Kesehatan & Kesembuhan</option>
                <option value="Keluarga & Rumah Tangga" {{ old('kategori') == 'Keluarga & Rumah Tangga' ? 'selected' : '' }}>Keluarga & Rumah Tangga</option>
                <option value="Pekerjaan & Usaha" {{ old('kategori') == 'Pekerjaan & Usaha' ? 'selected' : '' }}>Pekerjaan & Usaha</option>
                <option value="Pendidikan & Studi" {{ old('kategori') == 'Pendidikan & Studi' ? 'selected' : '' }}>Pendidikan & Studi</option>
                <option value="Ucapan Syukur" {{ old('kategori') == 'Ucapan Syukur' ? 'selected' : '' }}>Ucapan Syukur</option>
                <option value="Pergumulan Pribadi" {{ old('kategori') == 'Pergumulan Pribadi' ? 'selected' : '' }}>Pergumulan Pribadi / Rohani</option>
                <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; display: block;">
                Isi Pokok Permohonan Doa <span class="required">*</span>
            </label>
            <textarea name="isi_permohonan" class="form-control" rows="5" placeholder="Tuliskan pokok permohonan doa Anda secara rinci..." required>{{ old('isi_permohonan') }}</textarea>
            <small style="color: #64748b; margin-top: 4px; display: block;">Minimal 10 karakter.</small>
        </div>

        {{-- Opsi Privasi & Publikasi --}}
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-bottom: 24px;">
            <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; text-transform: uppercase;">
                <i class="fas fa-shield-alt" style="color: #8C643E;"></i> Pengaturan Privasi
            </div>

            <div style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px;">
                <input type="checkbox" name="is_anonim" id="is_anonim" value="1" {{ old('is_anonim') ? 'checked' : '' }} style="margin-top: 4px;">
                <label for="is_anonim" style="font-size: 0.88rem; color: #334155; cursor: pointer;">
                    <strong>Kirim sebagai Anonim</strong><br>
                    <span style="color: #64748b; font-size: 0.82rem;">Identitas nama Anda tidak akan diperlihatkan pada daftar pokok doa umum.</span>
                </label>
            </div>

            <div style="display: flex; align-items: flex-start; gap: 10px;">
                <input type="checkbox" name="is_publik" id="is_publik" value="1" {{ old('is_publik', '1') ? 'checked' : '' }} style="margin-top: 4px;">
                <label for="is_publik" style="font-size: 0.88rem; color: #334155; cursor: pointer;">
                    <strong>Tampilkan di Halaman Pokok Doa Jemaat</strong><br>
                    <span style="color: #64748b; font-size: 0.82rem;">Setelah ditinjau Majelis, permohonan doa ini dapat dibaca oleh jemaat lain di website untuk didoakan bersama-sama.</span>
                </label>
            </div>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <a href="{{ route('jemaat.permohonan-doa.index') }}" class="btn-cancel" style="padding: 10px 20px; border-radius: 8px; text-decoration: none; border: 1px solid #cbd5e1; color: #475569;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px;">
                <i class="fas fa-paper-plane"></i> Kirim Permohonan Doa
            </button>
        </div>
    </form>
</div>
@endsection
