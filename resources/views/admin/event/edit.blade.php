@extends('layouts.admin')
@section('title', 'Edit Event Gereja')
@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
        <a href="{{ route('admin.event.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.9rem;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Event
        </a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Edit Event: {{ $event->nama_event }}</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Perbarui informasi, jadwal, kuota, atau status kegiatan</p>
</div>

<div class="admin-card" style="max-width: 800px; padding: 28px;">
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

    <form action="{{ route('admin.event.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-bottom: 16px;">
            <label>Nama Kegiatan / Event <span class="required">*</span></label>
            <input type="text" name="nama_event" class="form-control" value="{{ old('nama_event', $event->nama_event) }}" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Tanggal & Jam Mulai <span class="required">*</span></label>
                <input type="datetime-local" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', $event->tanggal_mulai ? \Carbon\Carbon::parse($event->tanggal_mulai)->format('Y-m-d\TH:i') : '') }}" required>
            </div>
            <div class="form-group">
                <label>Tanggal & Jam Selesai</label>
                <input type="datetime-local" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', $event->tanggal_selesai ? \Carbon\Carbon::parse($event->tanggal_selesai)->format('Y-m-d\TH:i') : '') }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Lokasi / Tempat Pelaksanaan</label>
                <input type="text" name="tempat" class="form-control" value="{{ old('tempat', $event->tempat) }}">
            </div>
            <div class="form-group">
                <label>Batas Kuota Peserta <small style="color: #64748b;">(Kosongkan jika tanpa batas)</small></label>
                <input type="number" name="kuota" class="form-control" min="1" value="{{ old('kuota', $event->kuota) }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Status Publikasi <span class="required">*</span></label>
                <select name="status" class="form-control" required>
                    <option value="Draft" {{ old('status', $event->status) == 'Draft' ? 'selected' : '' }}>Draft (Konsep)</option>
                    <option value="Publish" {{ old('status', $event->status) == 'Publish' ? 'selected' : '' }}>Publish (Dibuka)</option>
                    <option value="Selesai" {{ old('status', $event->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label>Ganti Poster / Banner <small style="color: #64748b;">(Kosongkan jika tidak diganti)</small></label>
                <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/jpg">
                @if($event->foto)
                    <div style="margin-top: 6px;">
                        <img src="{{ asset('storage/' . $event->foto) }}" alt="Poster" style="height: 50px; border-radius: 4px;">
                    </div>
                @endif
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 24px;">
            <label>Deskripsi & Informasi Lengkap Kegiatan</label>
            <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $event->deskripsi) }}</textarea>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <a href="{{ route('admin.event.index') }}" class="btn-cancel" style="padding: 10px 20px; border-radius: 8px; text-decoration: none; border: 1px solid #cbd5e1; color: #475569;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px;">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
