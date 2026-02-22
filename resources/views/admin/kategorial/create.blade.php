@extends('layouts.admin')
@section('title', 'Tambah Kategorial')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.kategorial.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:550px;">
        <div class="admin-card-header">
            <h3>Form Tambah Kategorial</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.kategorial.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama Kategorial <span class="required">*</span></label>
                    <input type="text" name="nama_kategorial" class="form-control" value="{{ old('nama_kategorial') }}"
                        required>
                    @error('nama_kategorial') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan</button>
                    <a href="{{ route('admin.kategorial.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection