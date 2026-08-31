@extends('layouts.admin')
@section('title', $jenis ? 'Konten: ' . $jenis : 'Konten Publikasi')
@section('content')

    {{-- ===== TITLE ROW ===== --}}
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">
            @if($jenis)
                {{ $jenis }}
            @else
                Konten Publikasi
            @endif
        </h2>
    </div>

    @livewire('konten-list')

    {{-- ===== MODAL TAMBAH KONTEN ===== --}}
    <x-modal id="modalTambahKonten" title="Tambah Konten Baru">
        <form action="{{ route('admin.konten.store') }}" method="POST" enctype="multipart/form-data" id="formTambahKonten">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Konten <span class="required">*</span></label>
                        <select name="jenis_konten" class="form-control" id="modal_jenis_konten">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenisKonten as $jenis_item)
                                <option value="{{ $jenis_item }}" {{ old('jenis_konten') == $jenis_item ? 'selected' : '' }}>
                                    {{ $jenis_item }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_konten') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" id="modal_status">
                            <option value="">-- Pilih --</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="publish" {{ old('status') == 'publish' ? 'selected' : '' }}>Publish</option>
                        </select>
                        @error('status') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Judul Konten <span class="required">*</span></label>
                    <input type="text" name="judul_konten" id="modal_judul" class="form-control"
                        value="{{ old('judul_konten') }}" placeholder="Masukkan judul konten...">
                    @error('judul_konten') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="modal_deskripsi" class="form-control" rows="4"
                        placeholder="Deskripsi singkat konten (opsional)...">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_konten" id="modal_tanggal" class="form-control"
                            value="{{ old('tanggal_konten') }}">
                        @error('tanggal_konten') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Upload Dokumen / File</label>
                        <input type="file" name="dokumen" id="modal_dokumen" class="form-control">
                        <small style="color:#64748b;">PDF, Doc, Gambar, dll. Maks 10MB.</small>
                        @error('dokumen') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> Simpan Konten
                </button>
            </div>
        </form>
    </x-modal>



    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnTambah = document.getElementById('btnTambahKonten');
            if (btnTambah) {
                btnTambah.addEventListener('click', () => openModal('modalTambahKonten'));
            }
            @if($errors->any()) openModal('modalTambahKonten'); @endif
        });

        document.addEventListener('livewire:navigated', function() {
            const btnTambah = document.getElementById('btnTambahKonten');
            if (btnTambah) {
                // Ensure event is not attached multiple times by cloning or checking
                // Simple approach for livewire:navigated is to let livewire handle the DOM,
                // but re-attach event listener if needed.
                btnTambah.removeEventListener('click', () => openModal('modalTambahKonten'));
                btnTambah.addEventListener('click', () => openModal('modalTambahKonten'));
            }
            @if($errors->any()) openModal('modalTambahKonten'); @endif
        });

        function updateKontenStatus(selectElement, id) {
            const originalValue = selectElement.getAttribute('data-original-val') || selectElement.value;
            const newValue = selectElement.value;
            
            if (!selectElement.getAttribute('data-original-val')) {
                selectElement.setAttribute('data-original-val', originalValue);
            }
            
            selectElement.disabled = true;
            
            fetch(`/admin/konten/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: newValue
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Terjadi kesalahan jaringan.');
                }
                return response.json();
            })
            .then(data => {
                selectElement.disabled = false;
                if (data.success) {
                    selectElement.classList.remove('green', 'yellow');
                    if (data.status === 'publish') {
                        selectElement.classList.add('green');
                    } else {
                        selectElement.classList.add('yellow');
                    }
                    
                    selectElement.setAttribute('data-original-val', data.status);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#966838',
                        timer: 2000,
                        timerProgressBar: true
                    });
                } else {
                    throw new Error(data.message || 'Gagal memperbarui status.');
                }
            })
            .catch(error => {
                selectElement.disabled = false;
                selectElement.value = selectElement.getAttribute('data-original-val');
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message,
                    confirmButtonColor: '#966838'
                });
            });
        }
    </script>
    @endpush
@endsection