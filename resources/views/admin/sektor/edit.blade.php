@extends('layouts.admin')
@section('title', 'Edit Sektor')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.sektor.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:500px;">
        <div class="admin-card-header">
            <h3>Edit Sektor: {{ $sektor->nama_wilayah }}</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.sektor.update', $sektor) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama Wilayah <span class="required">*</span></label>
                    <input type="text" name="nama_wilayah" class="form-control"
                        value="{{ old('nama_wilayah', $sektor->nama_wilayah) }}" required>
                    @error('nama_wilayah') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kategori Wilayah</label>
                    <input type="text" name="kategori_wilayah" class="form-control"
                        value="{{ old('kategori_wilayah', $sektor->kategori_wilayah) }}">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $sektor->deskripsi) }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.sektor.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
