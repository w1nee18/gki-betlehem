<div>
    {{-- ===== ACTIONS ROW (SEARCH, FILTER & TAMBAH) ===== --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap: 16px; flex-wrap: wrap;">
        <!-- Form Pencarian (Livewire) -->
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari konten..." 
                class="search-input-konten"
            >
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>

        <!-- Filter & Tambah Konten -->
        <div style="display:flex; align-items:center; gap:12px;">
            <!-- Dropdown Filter Jenis Konten -->
            <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                <button 
                    type="button" 
                    class="btn-filter-toggle"
                    @click="open = !open"
                    title="Filter Konten"
                >
                    <!-- Lucide list-filter icon (Modern & Professional) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list-filter">
                        <line x1="3" x2="21" y1="6" y2="6"/>
                        <line x1="6" x2="18" y1="12" y2="12"/>
                        <line x1="9" x2="15" y1="18" y2="18"/>
                    </svg>
                </button>

                <!-- Clean Dropdown Menu -->
                <div 
                    class="filter-dropdown-menu"
                    x-show="open"
                    x-transition:enter="transition-enter"
                    x-transition:enter-start="transition-enter-start"
                    x-transition:enter-end="transition-enter-end"
                    x-cloak
                >
                    <div style="padding:6px 0;">
                        <a 
                            href="javascript:void(0)"
                            wire:click="selectJenis('')"
                            @click="open = false"
                            class="filter-item {{ !$jenis ? 'filter-active' : '' }}"
                        >
                            Semua Jenis
                        </a>
                        @foreach($jenisKonten as $jenis_item)
                            <a 
                                href="javascript:void(0)"
                                wire:click="selectJenis('{{ $jenis_item }}')"
                                @click="open = false"
                                class="filter-item {{ $jenis === $jenis_item ? 'filter-active' : '' }}"
                            >
                                {{ $jenis_item }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Tombol buka modal --}}
            <button type="button" class="btn-admin-primary" id="btnTambahKonten" onclick="openModal('modalTambahKonten')" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-plus"></i> Tambah Konten
            </button>
        </div>
    </div>

    {{-- ===== TABLE ===== --}}
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="text-align: left;">Judul</th>
                        <th style="width: 150px; text-align: center;">Jenis</th>
                        <th style="width: 140px; text-align: center; white-space: nowrap;">Tanggal</th>
                        <th style="width: 130px; text-align: center;">Status</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konten as $i => $item)
                        <tr wire:key="konten-row-{{ $item->id }}">
                            <td style="text-align: center;">{{ $konten->firstItem() + $i }}</td>
                            <td class="allow-wrap">
                                <div style="font-weight:500;">{{ $item->judul_konten }}</div>
                                @if($item->dokumen)
                                    <small style="color:#64748b;"><i class="fas fa-paperclip"></i>
                                        {{ basename($item->dokumen) }}</small>
                                @endif
                            </td>
                            <td style="text-align: center;">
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
                            <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tanggal_konten)->format('d M Y') }}</td>
                            <td style="text-align: center;">
                                @if(auth()->user()->role->nama_role === 'Sekretaris')
                                    <select class="badge-select {{ $item->status == 'publish' ? 'green' : 'yellow' }}" 
                                            style="margin: 0 auto;"
                                            onchange="updateKontenStatus(this, {{ $item->id }})"
                                            data-original-val="{{ $item->status }}">
                                        <option value="draft" {{ $item->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="publish" {{ $item->status == 'publish' ? 'selected' : '' }}>Publish</option>
                                    </select>
                                @else
                                    <span class="badge {{ $item->status == 'publish' ? 'green' : 'yellow' }}" style="margin: 0 auto; display: inline-block;">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="action-cell" style="text-align: center;">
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
        <div class="pagination-wrapper">
            {{ $konten->links('livewire.custom-pagination') }}
        </div>
    </div>

    {{-- ===== MODAL EDIT KONTEN ===== --}}
    @foreach($konten as $item)
        <div wire:key="modal-edit-{{ $item->id }}">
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
        </div>
    @endforeach
</div>
