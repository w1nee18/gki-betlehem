@extends('layouts.admin')
@section('title', 'Edit Jabatan')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.phmj-jabatan.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:500px;">
        <div class="admin-card-header">
            <h3>Edit: {{ $jabatan->nama_jabatan }}</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.phmj-jabatan.update', $jabatan) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nama Jabatan <span class="required">*</span></label>
                    <input type="text" name="nama_jabatan" class="form-control"
                        value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3">{{ old('deskripsi', $jabatan->deskripsi) }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="{{ route('admin.phmj-jabatan.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection