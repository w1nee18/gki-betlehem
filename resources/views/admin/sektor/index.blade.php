@extends('layouts.admin')
@section('title', 'Data Sektor')
@section('content')
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Data Sektor</h2>
    </div>

    @livewire('sektor-list')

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
                <div class="form-group" 
                     x-data="initSektorKoordinator('{{ old('id_phmj') }}', '', window.PHMJ_LIST_DATA)" 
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
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </x-modal>

    @push('scripts')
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
