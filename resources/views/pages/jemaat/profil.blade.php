@extends('layouts.admin')
@section('title', 'Profil & Ubah Password Jemaat - GKI Betlehem DOK II Jayapura')
@section('content')
<div style="max-width: 960px;">
    <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h1 style="font-size: 1.65rem; font-weight: 800; color: #1e293b; margin: 0 0 4px 0;">Profil &amp; Keamanan Akun Jemaat</h1>
            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Perbarui informasi kontak Anda dan ganti password sementara dari Sekretariat Gereja.</p>
        </div>
        <a href="{{ route('jemaat.status') }}" style="padding: 9px 16px; border-radius: 8px; border: 1px solid #cbd5e1; color: #334155; text-decoration: none; font-size: 0.86rem; font-weight: 600;">
            &larr; Kembali ke Portal Jemaat
        </a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 22px;">
        {{-- Kartu Informasi Jemaat & Kontak --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 4px 16px rgba(15,23,42,0.04);">
            <h2 style="font-size: 1.05rem; font-weight: 700; color: #7C5832; margin: 0 0 16px 0; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                Data Keanggotaan &amp; Kontak
            </h2>

            @if(session('success'))
                <div style="margin-bottom: 14px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 8px; font-size: 0.85rem;">
                    {{ session('success') }}
                </div>
            @endif

            <div style="background: #faf7f4; border: 1px solid #efe6dc; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; font-size: 0.85rem; line-height: 1.6;">
                <div><span style="color: #64748b;">Nama Lengkap:</span> <strong>{{ $jemaat->nama ?? $user->nama }}</strong></div>
                <div><span style="color: #64748b;">NIK:</span> <span style="font-family: monospace;">{{ $jemaat->nik ?? '-' }}</span></div>
                <div><span style="color: #64748b;">Wilayah Sektor:</span> {{ $jemaat?->sektor?->nama_wilayah ?? 'Jemaat Induk' }}</div>
                <div><span style="color: #64748b;">Status Keanggotaan:</span> <strong style="color: #059669;">{{ $jemaat->status_keanggotaan ?? 'Aktif' }}</strong></div>
            </div>

            <form method="POST" action="{{ route('jemaat.profil.update') }}">
                @csrf
                @method('PATCH')
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Email Login</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                    @error('email') <small style="color: #dc2626;">{{ $message }}</small> @enderror
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp ?? $jemaat?->no_tlp) }}" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Alamat Domisili</label>
                    <textarea name="alamat" rows="2" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">{{ old('alamat', $jemaat?->alamat ?? $user->alamat) }}</textarea>
                </div>
                <button type="submit" style="width: 100%; padding: 10px; background: #7C5832; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; font-size: 0.88rem; cursor: pointer;">
                    Simpan Perubahan Kontak
                </button>
            </form>
        </div>

        {{-- Kartu Ubah Password --}}
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 4px 16px rgba(15,23,42,0.04);">
            <h2 style="font-size: 1.05rem; font-weight: 700; color: #7C5832; margin: 0 0 16px 0; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                Ubah Password Akun
            </h2>

            <div style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 10px 14px; border-radius: 8px; font-size: 0.82rem; line-height: 1.5; margin-bottom: 16px;">
                Jika Anda baru saja mendapatkan akun dari Sekretariat Gereja, masukkan <strong>Password Sementara</strong> pada kolom <em>Password Saat Ini</em>, lalu buat password pribadi Anda yang baru.
            </div>

            @if(session('success_password'))
                <div style="margin-bottom: 14px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 8px; font-size: 0.85rem;">
                    {{ session('success_password') }}
                </div>
            @endif

            <form method="POST" action="{{ route('jemaat.profil.password') }}">
                @csrf
                @method('PATCH')
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Password Saat Ini / Sementara <span style="color: #dc2626;">*</span></label>
                    <input type="password" name="current_password" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                    @error('current_password') <small style="color: #dc2626;">{{ $message }}</small> @enderror
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Password Baru (Min. 6 Karakter) <span style="color: #dc2626;">*</span></label>
                    <input type="password" name="password" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                    @error('password') <small style="color: #dc2626;">{{ $message }}</small> @enderror
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 4px;">Konfirmasi Password Baru <span style="color: #dc2626;">*</span></label>
                    <input type="password" name="password_confirmation" required style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem;">
                </div>
                <button type="submit" style="width: 100%; padding: 10px; background: #1e293b; color: #ffffff; border: none; border-radius: 8px; font-weight: 600; font-size: 0.88rem; cursor: pointer;">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection