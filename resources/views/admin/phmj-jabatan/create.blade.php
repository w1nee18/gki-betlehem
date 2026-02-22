@extends('layouts.admin')
@section('title', 'Tambah Jabatan')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.phmj-jabatan.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:500px;">
        <div class="admin-card-header">
            <h3>Form Tambah Jabatan</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.phmj-jabatan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Jabatan <span class="required">*</span></label>
                    <input type="text" name="nama_jabatan" class="form-control" value="{{ old('nama_jabatan') }}" required>
                    @error('nama_jabatan') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan</button>
                    <a href="{{ route('admin.phmj-jabatan.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection