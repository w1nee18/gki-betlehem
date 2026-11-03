<div>
    {{-- ===== ACTIONS ROW (SEARCH, FILTER & TAMBAH) ===== --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap: 16px; flex-wrap: wrap;">
        <!-- Form Pencarian (Livewire) -->
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari kebaktian..." 
                class="search-input-konten"
            >
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>

        <!-- Filter & Tambah Kebaktian -->
        <div style="display:flex; align-items:center; gap:12px;">
            <!-- Dropdown Filter Sektor -->
            <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                <button 
                    type="button" 
                    class="btn-filter-toggle"
                    @click="open = !open"
                    title="Filter Sektor"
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
                            wire:click="selectSektor('')"
                            @click="open = false"
                            class="filter-item {{ !$sektorFilter ? 'filter-active' : '' }}"
                        >
                            Semua Sektor
                        </a>
                        @foreach($sektorList as $sek)
                            <a
                                href="javascript:void(0)"
                                wire:click="selectSektor('{{ $sek->id }}')"
                                @click="open = false"
                                class="filter-item {{ $sektorFilter == $sek->id ? 'filter-active' : '' }}"
                            >
                                {{ $sek->nama_wilayah }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Tombol buka modal (khusus Sekretaris) --}}
            @if(Auth::user()->role->nama_role === 'Sekretaris')
                <button type="button" class="btn-admin-primary" id="btnTambahKebaktian" onclick="openModal('modalTambahKebaktian')" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
                    <i class="fas fa-plus"></i> Tambah Kebaktian
                </button>
            @endif
        </div>
    </div>

    {{-- ===== TABLE ===== --}}
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th style="width: 135px; text-align: center; white-space: nowrap;">Tanggal</th>
                        <th style="text-align: left;">Nama / Jenis Kebaktian</th>
                        <th style="text-align: left;">Tempat &amp; Sektor</th>
                        <th style="width: 100px; text-align: center;">Status</th>
                        <th style="width: 125px; text-align: right;">Persembahan</th>
                        <th style="width: 130px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kebaktian as $i => $item)
                        <tr wire:key="kebaktian-row-{{ $item->id }}">
                            <td style="text-align: center;">{{ $kebaktian->firstItem() + $i }}</td>
                            <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y H:i') }}</td>
                            <td style="text-align: left;">
                                <div style="font-weight: 600; color: #1e293b;">
                                    {{ $item->nama_kebaktian ?: ($item->jenis_kebaktian ?: ($item->kategorial->nama_kategorial ?? 'Kebaktian')) }}
                                </div>
                                @if($item->kategorial || $item->jenis_kebaktian)
                                    <div style="font-size: 0.75rem; color: #64748b;">
                                        {{ $item->kategorial->nama_kategorial ?? '' }} {{ $item->jenis_kebaktian ? '• ' . $item->jenis_kebaktian : '' }}
                                    </div>
                                @endif
                            </td>
                            <td style="text-align: left;">
                                <div>{{ $item->tempat_kebaktian }}</div>
                                @if($item->sektor)
                                    <div style="font-size: 0.75rem; color: #64748b;">Sektor {{ $item->sektor->nama_wilayah }}</div>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if(($item->status ?? 'Terjadwal') === 'Selesai')
                                    <span style="display:inline-block; padding:3px 8px; border-radius:4px; font-size:0.75rem; font-weight:600; background:#dcfce7; color:#15803d;">
                                        Selesai
                                    </span>
                                @else
                                    <div style="display:inline-flex; flex-direction:column; align-items:center; gap:4px;">
                                        <span style="display:inline-block; padding:2px 6px; border-radius:4px; font-size:0.72rem; font-weight:600; background:#fef3c7; color:#b45309;">
                                            Terjadwal
                                        </span>
                                        @if(Auth::user()->role->nama_role === 'Sekretaris')
                                            <button type="button" wire:click="updateStatus({{ $item->id }}, 'Selesai')"
                                                style="border:1px solid #bbf7d0; background:#f0fdf4; color:#15803d; border-radius:4px; font-size:0.7rem; padding:2px 6px; cursor:pointer;"
                                                title="Ubah status menjadi Selesai">
                                                <i class="fas fa-check"></i> Selesai
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td style="text-align: right; font-weight: 600; color: #15803d;">
                                Rp {{ number_format($item->total_persembahan, 0, ',', '.') }}
                            </td>
                            <td class="action-cell" style="text-align: center;">
                                <button type="button" class="btn-sm btn-read"
                                    onclick="openModal('modalShowKebaktian{{ $item->id }}')" title="Detail Kebaktian">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if(Auth::user()->role->nama_role === 'Sekretaris')
                                    <button type="button" class="btn-sm btn-edit"
                                        onclick="openModal('modalEditKebaktian{{ $item->id }}')" title="Edit Kebaktian">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.kebaktian.destroy', $item) }}" method="POST"
                                        style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn-sm btn-delete"
                                            onclick="confirmDelete(this.closest('form'))" title="Hapus Kebaktian"><i class="fas fa-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data kebaktian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $kebaktian->links('livewire.custom-pagination') }}
        </div>
    </div>

    {{-- ===== MODAL EDIT KEBAKTIAN ===== --}}
    @foreach($kebaktian as $item)
        <div wire:key="modal-edit-kebaktian-{{ $item->id }}">
            <x-modal id="modalEditKebaktian{{ $item->id }}" title="Edit Jadwal Kebaktian" icon="fas fa-edit" maxWidth="720px">
                <form action="{{ route('admin.kebaktian.update', $item) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Kebaktian <span class="required">*</span></label>
                                <input type="text" name="nama_kebaktian" class="form-control"
                                    value="{{ old('nama_kebaktian', $item->nama_kebaktian ?: ($item->jenis_kebaktian ?: '')) }}"
                                    placeholder="cth: Kebaktian Minggu Pagi / HUT PW" required>
                            </div>
                            <div class="form-group">
                                <label>Status Kebaktian <span class="required">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="Terjadwal" {{ old('status', $item->status ?? 'Terjadwal') == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                                    <option value="Selesai" {{ old('status', $item->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tanggal Kebaktian <span class="required">*</span></label>
                                <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                                    value="{{ old('tanggal_kebaktian', $item->tanggal_kebaktian ? \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('Y-m-d\TH:i') : '') }}"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Kategorial <span class="required">*</span></label>
                                <select name="id_kategorial" class="form-control" required>
                                    @foreach($kategorial as $kat)
                                        <option value="{{ $kat->id }}" {{ old('id_kategorial', $item->id_kategorial) == $kat->id ? 'selected' : '' }}>
                                            {{ $kat->nama_kategorial }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @php
                            $currentJemaatName = $item->jemaatTuanRumah ? ($item->jemaatTuanRumah->nama . ' (' . ($item->jemaatTuanRumah->sektor?->nama_wilayah ?? '-') . ')') : '';
                        @endphp
                        <div class="form-group">
                            <label>Jemaat Tuan Rumah (Opsional)</label>
                            <div class="gki-autocomplete" data-type="jemaat">
                                <div class="gki-autocomplete-wrap">
                                    <i class="fas fa-search gki-autocomplete-icon"></i>
                                    <input type="text" 
                                           class="form-control gki-autocomplete-input" 
                                           placeholder="Ketik nama jemaat atau sektor (cth: Edwin / Galilea)..." 
                                           autocomplete="off"
                                           value="{{ $currentJemaatName }}">
                                    <button type="button" class="gki-autocomplete-clear" title="Hapus pilihan" style="{{ $currentJemaatName ? 'display:flex;' : 'display:none;' }}"><i class="fas fa-times"></i></button>
                                </div>
                                <input type="hidden" name="id_jemaat" class="gki-autocomplete-hidden-id" value="{{ old('id_jemaat', $item->id_jemaat) }}">
                                <div class="gki-autocomplete-dropdown"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kebaktian</label>
                            <input type="text" name="jenis_kebaktian" class="form-control"
                                value="{{ old('jenis_kebaktian', $item->jenis_kebaktian) }}"
                                placeholder="cth: Kebaktian Minggu, Kebaktian Pemuda, Kebaktian Anak">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tempat Kebaktian <span class="required">*</span></label>
                                <input type="text" name="tempat_kebaktian" class="form-control"
                                    value="{{ old('tempat_kebaktian', $item->tempat_kebaktian) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Sektor</label>
                                <select name="id_sektor" class="form-control">
                                    <option value="">-- Pilih Sektor --</option>
                                    @foreach($sektorList as $s)
                                        <option value="{{ $s->id }}"
                                            {{ old('id_sektor', $item->id_sektor) == $s->id ? 'selected' : '' }}>
                                            {{ $s->nama_wilayah }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"
                                rows="2">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Detail Kehadiran & Persembahan</h4>
                        @php $detail = $item->detail; @endphp
                        <div class="form-row">
                            <div class="form-group">
                                <label>Jumlah Pria</label>
                                <input type="number" name="jumlah_pria" class="form-control"
                                    value="{{ old('jumlah_pria', $detail->jumlah_pria ?? 0) }}" min="0">
                            </div>
                            <div class="form-group">
                                <label>Jumlah Wanita</label>
                                <input type="number" name="jumlah_wanita" class="form-control"
                                    value="{{ old('jumlah_wanita', $detail->jumlah_wanita ?? 0) }}" min="0">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Jumlah Anak</label>
                                <input type="number" name="jumlah_anak" class="form-control"
                                    value="{{ old('jumlah_anak', $detail->jumlah_anak ?? 0) }}" min="0">
                            </div>
                            <div class="form-group">
                                <label>Persembahan</label>
                                <div style="display:flex; align-items:center;">
                                    <span
                                        style="background:#f1f5f9; padding:8px 12px; border:1px solid #cbd5e1; border-right:none; border-radius:6px 0 0 6px; color:#64748b;">Rp</span>
                                    <input type="text" name="persembahan" class="form-control mask-money"
                                        style="border-radius:0 6px 6px 0;"
                                        value="{{ number_format(old('persembahan', $detail->persembahan ?? 0), 0, ',', '.') }}"
                                        placeholder="0">
                                </div>
                            </div>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                        <div id="petugasContainerEdit{{ $item->id }}">
                            @foreach($item->petugasKebaktian as $idx => $pt)
                                @include('admin.kebaktian.partials.petugas-row', [
                                    'idx' => $idx,
                                    'pt' => $pt,
                                    'showRemoveButton' => $idx > 0
                                ])
                            @endforeach
                            @if($item->petugasKebaktian->count() == 0)
                                @include('admin.kebaktian.partials.petugas-row', [
                                    'idx' => 0,
                                    'showRemoveButton' => false
                                ])
                            @endif
                        </div>
                        <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;"
                            onclick="tambahPetugasEditModal({{ $item->id }}, {{ $item->petugasKebaktian->count() ?: 1 }})">
                            <i class="fas fa-plus"></i> Tambah Petugas
                        </button>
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

    {{-- ===== MODAL DETAIL KEBAKTIAN ===== --}}
    @foreach($kebaktian as $item)
        <div wire:key="modal-show-kebaktian-{{ $item->id }}">
            <x-modal id="modalShowKebaktian{{ $item->id }}" title="Detail Jadwal Kebaktian" icon="fas fa-info-circle" maxWidth="600px">
                <div class="modal-body" style="padding: 24px; color: #1e293b; text-align: left;">
                    
                    {{-- Row 1: Informasi Utama --}}
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Nama Kebaktian</span>
                            <span style="font-size:0.95rem; font-weight:700; color:#1e293b;">
                                {{ $item->nama_kebaktian ?: ($item->jenis_kebaktian ?: 'Kebaktian Jemaat') }}
                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Status Kebaktian</span>
                            @if(($item->status ?? 'Terjadwal') === 'Selesai')
                                <span style="display:inline-block; padding:3px 8px; border-radius:4px; font-size:0.75rem; font-weight:600; background:#dcfce7; color:#15803d;">
                                    Selesai
                                </span>
                            @else
                                <span style="display:inline-block; padding:3px 8px; border-radius:4px; font-size:0.75rem; font-weight:600; background:#fef3c7; color:#b45309;">
                                    Terjadwal
                                </span>
                            @endif
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Tanggal Kebaktian</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                {{ \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y, H:i') }} WIT
                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Kategorial / Unsur</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                {{ $item->kategorial->nama_kategorial ?? '-' }}
                            </span>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Jenis Kebaktian</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                {{ $item->jenis_kebaktian ?? '-' }}
                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Tuan Rumah</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                {{ $item->jemaatTuanRumah->nama ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Tempat Kebaktian</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                {{ $item->tempat_kebaktian }}
                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Sektor Pelayanan</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                {{ $item->sektor?->nama_wilayah ? 'Sektor ' . $item->sektor->nama_wilayah : '-' }}
                            </span>
                        </div>
                    </div>

                    <div style="margin-bottom: 24px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Deskripsi / Keterangan</span>
                        <div style="font-size:0.875rem; line-height:1.6; color:#334155; border-left:3px solid var(--admin-primary); padding-left:12px; margin:0; background:#fdfbf9; padding-top:6px; padding-bottom:6px; padding-right:12px; border-radius:0 6px 6px 0;">
                            {{ $item->deskripsi ?? 'Tidak ada keterangan tambahan.' }}
                        </div>
                    </div>

                    {{-- Row 2: Detail Kehadiran & Persembahan --}}
                    <div style="border-top: 1px solid #f1f5f9; padding-top: 20px; margin-bottom: 24px;">
                        <h4 style="margin:0 0 12px 0; font-size:0.8rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Kehadiran &amp; Persembahan</h4>
                        
                        @php $detail = $item->detail; @endphp
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; text-align: center; margin-bottom: 16px;">
                            <div style="background:#ffffff; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Pria</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#1e293b;">{{ $detail->jumlah_pria ?? 0 }}</span>
                            </div>
                            <div style="background:#ffffff; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Wanita</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#1e293b;">{{ $detail->jumlah_wanita ?? 0 }}</span>
                            </div>
                            <div style="background:#ffffff; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Anak</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#1e293b;">{{ $detail->jumlah_anak ?? 0 }}</span>
                            </div>
                            <div style="background:#f8fafc; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:700; color:#475569; text-transform:uppercase; margin-bottom:4px;">Total</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#0f172a;">{{ $detail->total_jemaat ?? 0 }}</span>
                            </div>
                        </div>

                        <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:12px 18px; border-radius:8px;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:0.875rem; font-weight:600; color:#475569;">
                                    <i class="fas fa-money-bill-wave" style="margin-right:8px; color:#94a3b8;"></i>Total Persembahan
                                </span>
                                <span style="font-size:1.1rem; font-weight:700; color:var(--admin-primary);">
                                    Rp {{ number_format($item->total_persembahan, 0, ',', '.') }}
                                </span>
                            </div>
                            @if($item->keuangan && $item->keuangan->count() > 0)
                                <div style="margin-top:10px; padding-top:8px; border-top:1px dashed #cbd5e1; font-size:0.8rem;">
                                    <span style="font-weight:600; color:#64748b; display:block; margin-bottom:4px;">Catatan Bendahara:</span>
                                    @foreach($item->keuangan as $kTrx)
                                        <div style="display:flex; justify-content:space-between; color:#334155; padding:2px 0;">
                                            <span>{{ $kTrx->kategoriKeuangan->nama_kategori ?? 'Persembahan' }}</span>
                                            <span style="font-weight:600;">Rp {{ number_format($kTrx->jumlah, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Row 3: Petugas Pelayanan --}}
                    <div style="border-top: 1px solid #f1f5f9; padding-top: 20px;">
                        <h4 style="margin:0 0 12px 0; font-size:0.8rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Petugas Pelayanan</h4>
                        
                        @if($item->petugasKebaktian && $item->petugasKebaktian->count() > 0)
                            <div style="display:flex; flex-direction:column; gap:4px;">
                                @foreach($item->petugasKebaktian as $pt)
                                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding:8px 0;">
                                        <span style="font-size:0.875rem; font-weight:500; color:#334155;">
                                            {{ $pt->id_phmj ? ($pt->phmj->nama ?? '-') : $pt->nama_petugas }}
                                            <small style="color:#94a3b8; margin-left:6px; font-weight:400;">
                                                ({{ $pt->id_phmj ? 'PHMJ' : 'Non-PHMJ' }})
                                            </small>
                                        </span>
                                        <span style="font-size:0.75rem; font-weight:600; color:var(--admin-primary); background:#fdfbf9; border:1px solid rgba(140, 100, 62, 0.1); padding:4px 10px; border-radius:6px; text-transform:uppercase;">
                                            {{ $pt->pelayanan }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="text-align:center; padding:16px; background:#f8fafc; border-radius:8px; color:#94a3b8; font-size:0.85rem;">
                                Belum ada data petugas pelayanan.
                            </div>
                        @endif
                    </div>

                </div>
                <div class="modal-footer" style="background:#fafafa; border-top:1px solid #f1f5f9; padding:12px 24px;">
                    <button type="button" class="btn-admin-secondary" onclick="closeModal('modalShowKebaktian{{ $item->id }}')" style="margin:0;">
                        Tutup
                    </button>
                </div>
            </x-modal>
        </div>
    @endforeach

    @php
        $gkiJemaatJson = ($jemaatList ?? collect())->map(function ($j) {
            return [
                'id' => $j->id,
                'nama' => $j->nama,
                'sektor' => $j->sektor?->nama_wilayah ?? 'Tanpa Sektor',
            ];
        })->values();

        $gkiPhmjJson = ($phmjList ?? collect())->map(function ($p) {
            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'jabatan' => $p->jabatan?->nama_jabatan ?? 'PHMJ',
            ];
        })->values();
    @endphp

    <script>
        window.GKI_DATA = {
            jemaat: {!! json_encode($gkiJemaatJson) !!},
            phmj: {!! json_encode($gkiPhmjJson) !!}
        };
        if (typeof window.initGkiAutocompletes === 'function') {
            window.initGkiAutocompletes();
        }
    </script>
</div>
