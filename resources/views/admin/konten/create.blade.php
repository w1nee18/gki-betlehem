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
                        <select name="jenis_konten" class="form-control">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenisKonten as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_konten') == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_konten') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="publish" {{ old('status') == 'publish' ? 'selected' : '' }}>Publish</option>
                        </select>
                        @error('status') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Judul Konten <span class="required">*</span></label>
                    <input type="text" name="judul_konten" class="form-control" value="{{ old('judul_konten') }}"
                        placeholder="Masukkan judul konten...">
                    @error('judul_konten') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="5"
                        placeholder="Deskripsi singkat konten (opsional)...">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_konten" class="form-control"
                            value="{{ old('tanggal_konten') }}">
                        @error('tanggal_konten') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Upload Dokumen / File</label>
                        <input type="file" name="dokumen" class="form-control">
                        <small style="color:#64748b;">PDF, Doc, Gambar, dll. Maks 10MB.</small>
                        @error('dokumen') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary"><i class="fas fa-save"></i> Simpan</button>
                    <a href="{{ route('admin.konten.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection