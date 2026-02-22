@extends('layouts.admin')
@section('title', 'Tambah Konten')
@section('content')
    <div style="margin-bottom:24px;">
        <a href="{{ route('admin.konten.index') }}">&larr; Kembali ke Daftar Konten</a>
    </div>
    <div class="admin-card" style="max-width:650px;">
        <div class="admin-card-header">
            <h3>Form Tambah Konten</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.konten.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Konten <span class="required">*</span></label>
                        <select name="jenis_konten" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Berita" {{ old('jenis_konten') == 'Berita' ? 'selected' : '' }}>Berita</option>
                            <option value="Pengumuman" {{ old('jenis_konten') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman
                            </option>
                            <option value="Artikel" {{ old('jenis_konten') == 'Artikel' ? 'selected' : '' }}>Artikel</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="publish" {{ old('status') == 'publish' ? 'selected' : '' }}>Publish</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Judul Konten <span class="required">*</span></label>
                    <input type="text" name="judul_konten" class="form-control" value="{{ old('judul_konten') }}" required>
                    @error('judul_konten') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="5">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_konten" class="form-control"
                            value="{{ old('tanggal_konten') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Dokumen (file)</label>
                        <input type="file" name="dokumen" class="form-control">
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan</button>
                    <a href="{{ route('admin.konten.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection