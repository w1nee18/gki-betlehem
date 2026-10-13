@extends('layouts.admin')
@section('title', 'Tambah Kegiatan')
@section('content')
<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 8px;">
        <a href="{{ route('admin.kegiatan.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">&larr; Kembali</a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Tambah Kegiatan Baru</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Buat kegiatan gereja baru yang dapat diikuti oleh jemaat</p>
</div>

<div class="admin-card" style="max-width: 760px; padding: 28px;">
    @if($errors->any())
        <div style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 8px; font-size: 0.88rem;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group" style="margin-bottom: 16px;">
            <label>Nama Kegiatan <span class="required">*</span></label>
            <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan') }}" required placeholder="Contoh: Retret Pemuda 2026">
        </div>
        <div class="form-group" style="margin-bottom: 16px;">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Informasi detail mengenai kegiatan ini...">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Mulai <span class="required">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai') }}" required>
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai') }}">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tempat</label>
                <input type="text" name="tempat" class="form-control" value="{{ old('tempat') }}" placeholder="Lokasi kegiatan...">
            </div>
            <div class="form-group">
                <label>Kuota Peserta</label>
                <input type="number" name="kuota" class="form-control" value="{{ old('kuota') }}" min="1" placeholder="Kosongkan jika tanpa batas">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" class="form-control" required>
                    <option value="Pendaftaran Dibuka" {{ old('status') == 'Pendaftaran Dibuka' ? 'selected' : '' }}>Pendaftaran Dibuka</option>
                    <option value="Ditutup" {{ old('status') == 'Ditutup' ? 'selected' : '' }}>Ditutup</option>
                    <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label>Poster</label>
                <input type="file" name="poster" class="form-control" accept="image/*">
            </div>
        </div>
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <a href="{{ route('admin.kegiatan.index') }}" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e2e8f0; color: #64748b; text-decoration: none; font-size: 0.88rem;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px; font-size: 0.88rem;">Simpan Kegiatan</button>
        </div>
    </form>
</div>
@endsection
