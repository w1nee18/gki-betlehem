@extends('layouts.admin')
@section('title', 'Edit PHMJ')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.phmj.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:600px;">
        <div class="admin-card-header">
            <h3>Edit: {{ $phmj->nama }}</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.phmj.update', $phmj) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nama <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $phmj->nama) }}" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jabatan <span class="required">*</span></label>
                        <select name="id_phmj_jabatan" class="form-control" required>
                            @foreach($jabatan as $jbt)
                                <option value="{{ $jbt->id }}" {{ old('id_phmj_jabatan', $phmj->id_phmj_jabatan) == $jbt->id ? 'selected' : '' }}>
                                    {{ $jbt->nama_jabatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="Aktif" {{ old('status', $phmj->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status', $phmj->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Periode Mulai <span class="required">*</span></label>
                        <input type="date" name="periode_mulai" class="form-control"
                            value="{{ old('periode_mulai', $phmj->periode_mulai ? $phmj->periode_mulai->format('Y-m-d') : '') }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Periode Selesai</label>
                        <input type="date" name="periode_selesai" class="form-control"
                            value="{{ old('periode_selesai', $phmj->periode_selesai ? $phmj->periode_selesai->format('Y-m-d') : '') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3">{{ old('deskripsi', $phmj->deskripsi) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    @if($phmj->foto) <small>File saat ini: {{ basename($phmj->foto) }}</small> @endif
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="{{ route('admin.phmj.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection