@extends('layouts.admin')
@section('title', 'Edit Role')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.role.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:450px;">
        <div class="admin-card-header">
            <h3>Edit: {{ $role->nama_role }}</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.role.update', $role) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nama Role <span class="required">*</span></label>
                    <input type="text" name="nama_role" class="form-control"
                        value="{{ old('nama_role', $role->nama_role) }}" required>
                    @error('nama_role') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="{{ route('admin.role.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection