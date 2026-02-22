@extends('layouts.admin')
@section('title', 'Edit Kategorial')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.kategorial.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:550px;">
        <div class="admin-card-header">
            <h3>Edit: {{ $kategorial->nama_kategorial }}</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.kategorial.update', $kategorial) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nama Kategorial <span class="required">*</span></label>
                    <input type="text" name="nama_kategorial" class="form-control"
                        value="{{ old('nama_kategorial', $kategorial->nama_kategorial) }}" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="4">{{ old('deskripsi', $kategorial->deskripsi) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    @if($kategorial->foto) <small>File saat ini: {{ basename($kategorial->foto) }}</small> @endif
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="{{ route('admin.kategorial.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection