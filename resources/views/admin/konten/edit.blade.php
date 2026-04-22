@extends('layouts.admin')
@section('title', 'Edit Konten')
@section('content')
    <div style="margin-bottom:24px;">
        <a href="{{ route('admin.konten.index', ['jenis' => $konten->jenis_konten]) }}">&larr; Kembali ke {{ $konten->jenis_konten }}</a>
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
                            @foreach($jenisKonten as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_konten', $konten->jenis_konten) == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_konten') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="draft" {{ old('status', $konten->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="publish" {{ old('status', $konten->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                        </select>
                        @error('status') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Judul Konten <span class="required">*</span></label>
                    <input type="text" name="judul_konten" class="form-control"
                        value="{{ old('judul_konten', $konten->judul_konten) }}" required>
                    @error('judul_konten') <span class="form-error">{{ $message }}</span> @enderror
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
                        @error('tanggal_konten') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Dokumen / File Baru</label>
                        <input type="file" name="dokumen" class="form-control">
                        @if($konten->dokumen)
                            <small style="color:#64748b;margin-top:4px;display:block;">
                                <i class="fas fa-paperclip"></i>
                                File saat ini: <strong>{{ basename($konten->dokumen) }}</strong>
                            </small>
                        @endif
                        @error('dokumen') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary"><i class="fas fa-save"></i> Perbarui</button>
                    <a href="{{ route('admin.konten.index', ['jenis' => $konten->jenis_konten]) }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection