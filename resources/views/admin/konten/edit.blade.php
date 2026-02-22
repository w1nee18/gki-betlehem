@extends('layouts.admin')
@section('title', 'Edit Konten')
@section('content')
    <div style="margin-bottom:24px;">
        <a href="{{ route('admin.konten.index') }}">&larr; Kembali ke Daftar Konten</a>
    </div>
    <div class="admin-card" style="max-width:650px;">
        <div class="admin-card-header">
            <h3>Edit: {{ $konten->judul_konten }}</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.konten.update', $konten) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Konten <span class="required">*</span></label>
                        <select name="jenis_konten" class="form-control" required>
                            <option value="Berita" {{ old('jenis_konten', $konten->jenis_konten) == 'Berita' ? 'selected' : '' }}>
                                Berita</option>
                            <option value="Pengumuman" {{ old('jenis_konten', $konten->jenis_konten) == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            <option value="Artikel" {{ old('jenis_konten', $konten->jenis_konten) == 'Artikel' ? 'selected' : '' }}>Artikel</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="draft" {{ old('status', $konten->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="publish" {{ old('status', $konten->status) == 'publish' ? 'selected' : '' }}>Publish
                            </option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Judul Konten <span class="required">*</span></label>
                    <input type="text" name="judul_konten" class="form-control"
                        value="{{ old('judul_konten', $konten->judul_konten) }}" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="5">{{ old('deskripsi', $konten->deskripsi) }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_konten" class="form-control"
                            value="{{ old('tanggal_konten', $konten->tanggal_konten ? \Carbon\Carbon::parse($konten->tanggal_konten)->format('Y-m-d\TH:i') : '') }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Dokumen (file)</label>
                        <input type="file" name="dokumen" class="form-control">
                        @if($konten->dokumen) <small>File saat ini: {{ basename($konten->dokumen) }}</small> @endif
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="{{ route('admin.konten.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection