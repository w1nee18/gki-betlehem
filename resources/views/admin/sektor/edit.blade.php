@extends('layouts.admin')
@section('title', 'Edit Sektor')
@section('content')
    <div style="margin-bottom:24px;"><a href="{{ route('admin.sektor.index') }}">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:500px;">
        <div class="admin-card-header">
            <h3>Edit Sektor: {{ $sektor->nama_wilayah }}</h3>
        </div>
        <div class="form-body">
            <form action="{{ route('admin.sektor.update', $sektor) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama Wilayah <span class="required">*</span></label>
                    <input type="text" name="nama_wilayah" class="form-control"
                        value="{{ old('nama_wilayah', $sektor->nama_wilayah) }}" required>
                    @error('nama_wilayah') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Kategori Wilayah</label>
                    <input type="text" name="kategori_wilayah" class="form-control"
                        value="{{ old('kategori_wilayah', $sektor->kategori_wilayah) }}">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $sektor->deskripsi) }}</textarea>
                </div>
                @php
                    $initialKoordinatorQuery = $sektor->koordinator->nama ?? '';
                @endphp
                <div class="form-group" 
                     x-data="initSektorKoordinator('{{ old('id_phmj', $sektor->id_phmj) }}', '{{ addslashes($initialKoordinatorQuery) }}', window.PHMJ_LIST_DATA)" 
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
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.sektor.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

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
        </script>
    @endpush
@endsection
