@extends('layouts.admin')
@section('title', $jenis ? 'Konten: ' . $jenis : 'Konten Publikasi')
@section('content')

    {{-- ===== HEADER ROW ===== --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom:4px;">
                @if($jenis)
                    {{ $jenis }}
                @else
                    Konten Publikasi
                @endif
            </h2>
        </div>
        {{-- Tombol buka modal --}}
        <button type="button" class="btn-admin-primary" id="btnTambahKonten">
            <i class="fas fa-plus"></i> Tambah Konten
        </button>
    </div>

    {{-- ===== TABLE ===== --}}
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konten as $i => $item)
                        <tr>
                            <td>{{ $konten->firstItem() + $i }}</td>
                            <td>
                                <div style="font-weight:500;">{{ $item->judul_konten }}</div>
                                @if($item->dokumen)
                                    <small style="color:#64748b;"><i class="fas fa-paperclip"></i>
                                        {{ basename($item->dokumen) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge
                                                                            @if($item->jenis_konten === 'Warta Jemaat') badge-blue
                                                                            @elseif($item->jenis_konten === 'Tata Ibadah') badge-purple
                                                                            @elseif($item->jenis_konten === 'Formulir Lainnya') badge-orange
                                                                            @elseif($item->jenis_konten === 'Berita') badge-green
                                                                            @elseif($item->jenis_konten === 'Event') badge-yellow-dark
                                                                            @else gray @endif">
                                    {{ $item->jenis_konten }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_konten)->format('d M Y') }}</td>
                            <td>
                                @if(auth()->user()->role->nama_role === 'Sekretaris')
                                    <select class="badge-select {{ $item->status == 'publish' ? 'green' : 'yellow' }}" 
                                            onchange="updateKontenStatus(this, {{ $item->id }})"
                                            data-original-val="{{ $item->status }}">
                                        <option value="draft" {{ $item->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="publish" {{ $item->status == 'publish' ? 'selected' : '' }}>Publish</option>
                                    </select>
                                @else
                                    <span class="badge {{ $item->status == 'publish' ? 'green' : 'yellow' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="action-cell">
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditKonten{{ $item->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.konten.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                <div style="padding:30px 0;">
                                    <i class="fas fa-inbox"
                                        style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:8px;"></i>
                                    Belum ada konten {{ $jenis ? '"' . $jenis . '"' : '' }}.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">{{ $konten->links() }}</div>
    </div>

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

    {{-- ===== MODAL EDIT KONTEN ===== --}}
    @foreach($konten as $item)
        <x-modal id="modalEditKonten{{ $item->id }}" title="Edit Konten" icon="fas fa-edit" maxWidth="800px">
            <form action="{{ route('admin.konten.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jenis Konten <span class="required">*</span></label>
                            <select name="jenis_konten" class="form-control" required>
                                @foreach($jenisKonten as $jenis_item)
                                    <option value="{{ $jenis_item }}" {{ old('jenis_konten', $item->jenis_konten) == $jenis_item ? 'selected' : '' }}>
                                        {{ $jenis_item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="draft" {{ old('status', $item->status) == 'draft' ? 'selected' : '' }}>Draft
                                </option>
                                <option value="publish" {{ old('status', $item->status) == 'publish' ? 'selected' : '' }}>Publish
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Judul Konten <span class="required">*</span></label>
                        <input type="text" name="judul_konten" class="form-control"
                            value="{{ old('judul_konten', $item->judul_konten) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            rows="4">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_konten" class="form-control"
                                value="{{ old('tanggal_konten', $item->tanggal_konten ? \Carbon\Carbon::parse($item->tanggal_konten)->format('Y-m-d\TH:i') : '') }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Upload Dokumen / File</label>
                            <input type="file" name="dokumen" class="form-control">
                            @if($item->dokumen) <small style="display:block; margin-top:6px; color:#64748b;">File saat ini:
                            {{ basename($item->dokumen) }}</small> @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Perbarui
                    </button>
                </div>
            </form>
        </x-modal>
    @endforeach

    <script>
        document.getElementById('btnTambahKonten').addEventListener('click', () => openModal('modalTambahKonten'));
        @if($errors->any()) openModal('modalTambahKonten'); @endif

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
@endsection