@extends('layouts.admin')
@section('title', 'Data Sektor')
@section('content')
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Data Sektor</h2>
    </div>

    @livewire('sektor-list')

    {{-- MODAL TAMBAH SEKTOR --}}
    <x-modal id="modalTambahSektor" title="Tambah Sektor" icon="fas fa-map-marker-alt" maxWidth="500px">
        <form action="{{ route('admin.sektor.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Wilayah <span class="required">*</span></label>
                    <input type="text" name="nama_wilayah" class="form-control"
                        value="{{ old('nama_wilayah') }}" placeholder="cth: Betania">
                    @error('nama_wilayah') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kategori Wilayah</label>
                    <input type="text" name="kategori_wilayah" class="form-control"
                        value="{{ old('kategori_wilayah') }}" placeholder="cth: Wilayah Utara">
                    @error('kategori_wilayah') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"
                        placeholder="Keterangan tambahan...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </x-modal>

    @push('scripts')
        <script>
            @if($errors->any())
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof window.openModal === 'function') {
                        window.openModal('modalTambahSektor');
                    }
                });
            @endif
        </script>
    @endpush
@endsection
