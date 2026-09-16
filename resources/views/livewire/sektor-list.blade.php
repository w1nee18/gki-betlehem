<div>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap:16px; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari sektor..."
                class="search-input-konten"
            >
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>
        <div style="display:flex; align-items:center; gap:12px;">
            <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahSektor')"
                style="height:36px; padding:0 12px; font-size:0.85rem; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-plus"></i> Tambah Sektor
            </button>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:50px; text-align:center;">No</th>
                        <th style="text-align:left;">Nama Wilayah</th>
                        <th style="text-align:left;">Kategori Wilayah</th>
                        <th style="text-align:left;">Koordinator</th>
                        <th style="width:100px; text-align:center;">Jumlah Jemaat</th>
                        <th style="width:100px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sektor as $i => $item)
                        <tr wire:key="sektor-row-{{ $item->id }}">
                            <td style="text-align:center;">{{ $sektor->firstItem() + $i }}</td>
                            <td style="text-align:left; font-weight:500;">{{ $item->nama_wilayah }}</td>
                            <td style="text-align:left; color:#64748b;">{{ $item->kategori_wilayah ?? '-' }}</td>
                            <td style="text-align:left; color:#64748b;">
                                {{ $item->koordinator->nama ?? '-' }}
                            </td>
                            <td style="text-align:center;">
                                <span class="badge blue">{{ $item->jemaat_count }} Jemaat</span>
                            </td>
                            <td class="action-cell" style="text-align:center;">
                                <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditSektor{{ $item->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.sektor.destroy', $item) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:#94a3b8;">
                                <i class="fas fa-map-marker-alt" style="font-size:2rem; display:block; margin-bottom:8px; opacity:0.4;"></i>
                                Belum ada data sektor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $sektor->links('livewire.custom-pagination') }}
        </div>
    </div>

    @foreach($sektor as $item)
        <div wire:key="modal-edit-sektor-{{ $item->id }}">
            <x-modal id="modalEditSektor{{ $item->id }}" title="Edit Sektor: {{ $item->nama_wilayah }}" icon="fas fa-edit" maxWidth="500px">
                <form action="{{ route('admin.sektor.update', $item) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Wilayah <span class="required">*</span></label>
                            <input type="text" name="nama_wilayah" class="form-control"
                                value="{{ old('nama_wilayah', $item->nama_wilayah) }}" required>
                            @error('nama_wilayah') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Kategori Wilayah</label>
                            <input type="text" name="kategori_wilayah" class="form-control"
                                value="{{ old('kategori_wilayah', $item->kategori_wilayah) }}">
                            @error('kategori_wilayah') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                            @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        @php
                            $initialKoordinatorQuery = $item->koordinator->nama ?? '';
                        @endphp
                        <div class="form-group" 
                             x-data="initSektorKoordinator('{{ old('id_phmj', $item->id_phmj) }}', '{{ addslashes($initialKoordinatorQuery) }}', window.PHMJ_LIST_DATA)" 
                             @click.outside="open = false">
                            <label>Koordinator Sektor</label>
                            <div class="gki-autocomplete">
                                <div class="gki-autocomplete-wrap">
                                    <i class="fas fa-search gki-autocomplete-icon"></i>
                                    <input type="text" 
                                           class="form-control gki-autocomplete-input" 
                                           placeholder="Ketik nama koordinator sektor..." 
                                           autocomplete="off"
                                           x-model="query"
                                           @focus="open = true"
                                           @input="open = true; selectedId = ''">
                                    <button type="button" 
                                            class="gki-autocomplete-clear" 
                                            title="Hapus pilihan" 
                                            x-show="query.length > 0" 
                                            @click="clear()" 
                                            style="display: flex;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="id_phmj" :value="selectedId">
                                <div class="gki-autocomplete-dropdown" :style="open ? 'display: block !important;' : 'display: none !important;'">
                                    <template x-if="filteredItems.length === 0">
                                        <div class="gki-autocomplete-empty">Data tidak ditemukan</div>
                                    </template>
                                    <template x-for="item in filteredItems" :key="item.id">
                                        <div class="gki-autocomplete-item" @click="select(item)">
                                            <div class="item-title">
                                                <span x-text="item.nama"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            @error('id_phmj') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn-admin-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </x-modal>
        </div>
    @endforeach

    <script>
        window.PHMJ_LIST_DATA = @js($phmjListJson);
        if (typeof window.initSektorKoordinator !== 'function') {
            window.initSektorKoordinator = function(initialId, initialQuery, items) {
                return {
                    open: false,
                    query: initialQuery || '',
                    selectedId: initialId || '',
                    items: items || (window.PHMJ_LIST_DATA || []),
                    get filteredItems() {
                        if (!this.query.trim()) return this.items;
                        const q = this.query.toLowerCase();
                        return this.items.filter(item => 
                            item.nama && item.nama.toLowerCase().includes(q)
                        );
                    },
                    select(item) {
                        this.selectedId = item.id;
                        this.query = item.nama;
                        this.open = false;
                    },
                    clear() {
                        this.selectedId = '';
                        this.query = '';
                        this.open = false;
                    }
                };
            };
        }
    </script>
</div>
