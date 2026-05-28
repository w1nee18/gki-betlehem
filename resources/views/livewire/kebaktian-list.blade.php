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
                        @foreach(['Sikhem', 'Moria', 'Galilea', 'Kalvari', 'Betania'] as $sek)
                            <a 
                                href="javascript:void(0)"
                                wire:click="selectSektor('{{ $sek }}')"
                                @click="open = false"
                                class="filter-item {{ $sektorFilter === $sek ? 'filter-active' : '' }}"
                            >
                                {{ $sek }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Tombol buka modal --}}
            <button type="button" class="btn-admin-primary" id="btnTambahKebaktian" onclick="openModal('modalTambahKebaktian')" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-plus"></i> Tambah Kebaktian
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
                        <th style="width: 160px; text-align: center; white-space: nowrap;">Tanggal</th>
                        <th style="text-align: left;">Kategorial</th>
                        <th style="text-align: left;">Tempat</th>
                        <th style="width: 120px; text-align: center;">Sektor</th>
                        <th style="width: 100px; text-align: center;">Jemaat</th>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kebaktian as $i => $item)
                        <tr wire:key="kebaktian-row-{{ $item->id }}">
                            <td style="text-align: center;">{{ $kebaktian->firstItem() + $i }}</td>
                            <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y H:i') }}</td>
                            <td style="text-align: left;">{{ $item->kategorial->nama_kategorial ?? '-' }}</td>
                            <td style="text-align: left;">{{ $item->tempat_kebaktian }}</td>
                            <td style="text-align: center;">{{ $item->sektor ?? '-' }}</td>
                            <td style="text-align: center;">{{ $item->detail->total_jemaat ?? 0 }}</td>
                            <td class="action-cell" style="text-align: center;">
                                <button type="button" class="btn-sm btn-read"
                                    onclick="openModal('modalShowKebaktian{{ $item->id }}')" title="Detail Kebaktian">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditKebaktian{{ $item->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.kebaktian.destroy', $item) }}" method="POST"
                                    style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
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
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tempat Kebaktian <span class="required">*</span></label>
                                <input type="text" name="tempat_kebaktian" class="form-control"
                                    value="{{ old('tempat_kebaktian', $item->tempat_kebaktian) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Sektor</label>
                                <input type="text" name="sektor" class="form-control" value="{{ old('sektor', $item->sektor) }}">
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
                                <div class="petugas-row"
                                    style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>PHMJ</label>
                                            <select name="petugas[{{ $idx }}][id_phmj]" class="form-control">
                                                <option value="">-- Pilih PHMJ --</option>
                                                @foreach($phmjList as $p)
                                                    <option value="{{ $p->id }}" {{ $pt->id_phmj == $p->id ? 'selected' : '' }}>{{ $p->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelayanan</label>
                                            <input type="text" name="petugas[{{ $idx }}][pelayanan_phmj]" class="form-control"
                                                value="{{ $pt->id_phmj ? $pt->pelayanan : '' }}">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Atau Nama Petugas (Non-PHMJ)</label>
                                            <input type="text" name="petugas[{{ $idx }}][nama_petugas]" class="form-control"
                                                value="{{ old('petugas.' . $idx . '.nama_petugas', $pt->nama_petugas) }}"
                                                placeholder="cth: Pdt. John Doe">
                                        </div>
                                        <div class="form-group">
                                            <label>Pelayanan</label>
                                            <input type="text" name="petugas[{{ $idx }}][pelayanan_nama]" class="form-control"
                                                value="{{ !$pt->id_phmj ? $pt->pelayanan : '' }}">
                                        </div>
                                        @if($idx > 0)
                                            <button type="button" onclick="this.closest('.petugas-row').remove()"
                                                style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                                                <i class="fas fa-times-circle"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            @if($item->petugasKebaktian->count() == 0)
                                <div class="petugas-row"
                                    style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>PHMJ</label>
                                            <select name="petugas[0][id_phmj]" class="form-control">
                                                <option value="">-- Pilih PHMJ --</option>
                                                @foreach($phmjList as $p)
                                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelayanan</label>
                                            <input type="text" name="petugas[0][pelayanan_phmj]" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>Atau Nama Petugas (Non-PHMJ)</label>
                                            <input type="text" name="petugas[0][nama_petugas]" class="form-control"
                                                placeholder="cth: Pdt. John Doe">
                                        </div>
                                        <div class="form-group">
                                            <label>Pelayanan</label>
                                            <input type="text" name="petugas[0][pelayanan_nama]" class="form-control">
                                        </div>
                                    </div>
                                </div>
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
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Tempat Kebaktian</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                {{ $item->tempat_kebaktian }}
                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Sektor Pelayanan</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                Sektor {{ $item->sektor ?? '-' }}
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

                        <div style="display:flex; justify-content:space-between; align-items:center; background:#f8fafc; border:1px solid #e2e8f0; padding:12px 18px; border-radius:8px;">
                            <span style="font-size:0.875rem; font-weight:600; color:#475569;"><i class="fas fa-money-bill-wave" style="margin-right:8px; color:#94a3b8;"></i>Total Persembahan</span>
                            <span style="font-size:1.1rem; font-weight:700; color:var(--admin-primary);">Rp {{ number_format($detail->persembahan ?? 0, 0, ',', '.') }}</span>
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
</div>
