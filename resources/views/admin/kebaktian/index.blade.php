@extends('layouts.admin')
@section('title', 'Jadwal Kebaktian')
@section('content')
    {{-- ===== TITLE ROW ===== --}}
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Daftar Kebaktian</h2>
    </div>

    @livewire('kebaktian-list')

    {{-- MODAL TAMBAH KEBAKTIAN --}}
    <x-modal id="modalTambahKebaktian" title="Tambah Jadwal Kebaktian" icon="fas fa-plus-circle" maxWidth="720px">
        <form action="{{ route('admin.kebaktian.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                {{-- Info Dasar --}}
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Kebaktian <span class="required">*</span></label>
                        <input type="text" name="nama_kebaktian" class="form-control"
                            value="{{ old('nama_kebaktian') }}"
                            placeholder="cth: Kebaktian Minggu Pagi / HUT PW" required>
                        @error('nama_kebaktian') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Status Kebaktian <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="Terjadwal" {{ old('status', 'Terjadwal') == 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Kebaktian <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                            value="{{ old('tanggal_kebaktian') }}" required>
                        @error('tanggal_kebaktian') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Kategorial <span class="required">*</span></label>
                        <select name="id_kategorial" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @foreach($kategorial as $kat)
                                <option value="{{ $kat->id }}" {{ old('id_kategorial') == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategorial }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategorial') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Jemaat Tuan Rumah (Opsional)</label>
                    <div class="gki-autocomplete" data-type="jemaat">
                        <div class="gki-autocomplete-wrap">
                            <i class="fas fa-search gki-autocomplete-icon"></i>
                            <input type="text" 
                                   class="form-control gki-autocomplete-input" 
                                   placeholder="Ketik nama jemaat atau sektor (cth: Edwin / Galilea)..." 
                                   autocomplete="off"
                                   value="">
                            <button type="button" class="gki-autocomplete-clear" title="Hapus pilihan"><i class="fas fa-times"></i></button>
                        </div>
                        <input type="hidden" name="id_jemaat" class="gki-autocomplete-hidden-id" value="{{ old('id_jemaat') }}">
                        <div class="gki-autocomplete-dropdown"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jenis Kebaktian</label>
                    <input type="text" name="jenis_kebaktian" class="form-control"
                        value="{{ old('jenis_kebaktian') }}"
                        placeholder="cth: Kebaktian Minggu, Kebaktian Pemuda, Kebaktian Anak">
                    @error('jenis_kebaktian') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Kebaktian <span class="required">*</span></label>
                        <input type="text" name="tempat_kebaktian" class="form-control"
                            value="{{ old('tempat_kebaktian') }}" placeholder="cth: Gedung Utama">
                        @error('tempat_kebaktian') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Sektor</label>
                        <select name="id_sektor" class="form-control">
                            <option value="">-- Pilih Sektor --</option>
                            @foreach($sektorList as $s)
                                <option value="{{ $s->id }}" {{ old('id_sektor') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"
                        placeholder="Keterangan tambahan (opsional)...">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Detail Kehadiran --}}
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Detail Kehadiran &amp; Persembahan
                </h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Pria</label>
                        <input type="number" name="jumlah_pria" class="form-control" value="{{ old('jumlah_pria', 0) }}"
                            min="0">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Wanita</label>
                        <input type="number" name="jumlah_wanita" class="form-control" value="{{ old('jumlah_wanita', 0) }}"
                            min="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" class="form-control" value="{{ old('jumlah_anak', 0) }}"
                            min="0">
                    </div>
                    <div class="form-group">
                        <label>Persembahan</label>
                        <div style="display:flex; align-items:center;">
                            <span
                                style="background:#f1f5f9; padding:8px 12px; border:1px solid #cbd5e1; border-right:none; border-radius:6px 0 0 6px; color:#64748b;">Rp</span>
                            <input type="text" name="persembahan" class="form-control mask-money"
                                style="border-radius:0 6px 6px 0;"
                                value="{{ number_format(old('persembahan', 0), 0, ',', '.') }}" placeholder="0">
                        </div>
                    </div>
                </div>

                {{-- Petugas --}}
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                <div id="petugasContainer">
                    @include('admin.kebaktian.partials.petugas-row', [
                        'idx' => 0,
                        'showRemoveButton' => false
                    ])
                </div>
                <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;" onclick="tambahPetugasModal()">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </button>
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
        @php
            $gkiJemaatJson = $jemaatList->map(function ($j) {
                return [
                    'id' => $j->id,
                    'nama' => $j->nama,
                    'sektor' => $j->sektor?->nama_wilayah ?? 'Tanpa Sektor',
                ];
            })->values();

            $gkiPhmjJson = $phmjList->map(function ($p) {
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
        </script>
        <script src="{{ asset('js/admin/kebaktian.js') }}?v={{ time() }}"></script>
        <script>
            @if($errors->any())
                const openErrorModal = function () {
                    if (typeof window.openModal === 'function') {
                        window.openModal('modalTambahKebaktian');
                    }
                };
                document.addEventListener('DOMContentLoaded', openErrorModal);
                document.addEventListener('livewire:navigated', openErrorModal);
            @endif
        </script>
    @endpush
@endsection