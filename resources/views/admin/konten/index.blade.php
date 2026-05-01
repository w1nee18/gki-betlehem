@extends('layouts.admin')
@section('title', $jenis ? 'Konten: ' . $jenis : 'Konten Publikasi')
@section('content')
    {{-- ===== HEADER ROW ===== --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom:4px;">
                @if($jenis)
                    @if($jenis === 'Warta Jemaat') <i class="fas fa-scroll" style="color:#0ea5e9;"></i>
                    @elseif($jenis === 'Tata Ibadah') <i class="fas fa-book-open" style="color:#a855f7;"></i>
                    @elseif($jenis === 'Formulir Lainnya') <i class="fas fa-file-signature" style="color:#f97316;"></i>
                    @elseif($jenis === 'Berita') <i class="fas fa-rss" style="color:#22c55e;"></i>
                    @elseif($jenis === 'Event') <i class="fas fa-calendar-star" style="color:#f59e0b;"></i>
                    @endif
                    {{ $jenis }}
                @else
                    <i style="color:#1D3557;"></i> Konten Publikasi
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
                                <span class="badge {{ $item->status == 'publish' ? 'green' : 'yellow' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('admin.konten.edit', $item) }}" class="btn-sm btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.konten.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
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
    <div class="modal-overlay" id="modalTambahKonten" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-box">
            {{-- Header --}}
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-plus-circle"></i> Tambah Konten Baru</h3>
                <button type="button" class="modal-close-btn" id="btnCloseModal" aria-label="Tutup modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            {{-- Form Body --}}
            <form action="{{ route('admin.konten.store') }}" method="POST" enctype="multipart/form-data" id="formTambahKonten">
                @csrf
                <div class="modal-body">

                    <div class="form-row">
                        {{-- Jenis Konten --}}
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

                        {{-- Status --}}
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

                    {{-- Judul --}}
                    <div class="form-group">
                        <label>Judul Konten <span class="required">*</span></label>
                        <input type="text" name="judul_konten" id="modal_judul" class="form-control"
                            value="{{ old('judul_konten') }}"
                            placeholder="Masukkan judul konten...">
                        @error('judul_konten') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="modal_deskripsi" class="form-control" rows="4"
                            placeholder="Deskripsi singkat konten (opsional)...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-row">
                        {{-- Tanggal --}}
                        <div class="form-group">
                            <label>Tanggal <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_konten" id="modal_tanggal" class="form-control"
                                value="{{ old('tanggal_konten') }}">
                            @error('tanggal_konten') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Dokumen --}}
                        <div class="form-group">
                            <label>Upload Dokumen / File</label>
                            <input type="file" name="dokumen" id="modal_dokumen" class="form-control">
                            <small style="color:#64748b;">PDF, Doc, Gambar, dll. Maks 10MB.</small>
                            @error('dokumen') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" id="btnCancelModal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Simpan Konten
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== SCRIPT MODAL ===== --}}
    <script>
        (function () {
            const overlay   = document.getElementById('modalTambahKonten');
            const btnOpen   = document.getElementById('btnTambahKonten');
            const btnClose  = document.getElementById('btnCloseModal');
            const btnCancel = document.getElementById('btnCancelModal');

            function openModal() {
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);

            // Tutup saat klik di luar modal-box
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeModal();
            });

            // Tutup dengan tombol Escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal();
            });

            // Buka otomatis jika ada error validasi (kembali dari POST)
            @if($errors->any())
                openModal();
            @endif
        })();
    </script>
@endsection