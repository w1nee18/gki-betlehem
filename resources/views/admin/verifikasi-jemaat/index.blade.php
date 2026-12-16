@extends('layouts.admin')
@section('title', 'Pendaftaran Akun Jemaat')
@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 22px; flex-wrap: nowrap;">
    <div style="flex: 1; min-width: 0;">
        <h2 class="page-greeting" style="margin: 0 0 4px 0;">Pendaftaran &amp; Manajemen Akun Jemaat</h2>
        <p style="color: #64748b; font-size: 0.88rem; margin: 0; line-height: 1.4;">
            Daftarkan akun portal secara langsung bagi warga jemaat yang melapor ke Sekretariat Gereja (tanpa OTP, password sementara otomatis).
        </p>
    </div>
    <button type="button" onclick="openModal('modalBuatAkunJemaat')" class="btn-admin-primary"
        style="flex-shrink: 0; display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 10px; font-weight: 600; font-size: 0.88rem; white-space: nowrap;">
        <i class="fas fa-user-plus"></i>
        <span>Daftarkan Akun Jemaat</span>
    </button>
</div>

@if(session('success'))
    <div style="margin-bottom: 18px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 12px; font-size: 0.9rem;">
        <div style="font-weight: 700; margin-bottom: 2px;">{{ session('success') }}</div>
        @if(session('akun_baru_kredensial'))
            @php $kred = session('akun_baru_kredensial'); @endphp
            <div style="margin-top: 10px; background: #ffffff; border: 1px dashed #10b981; border-radius: 8px; padding: 12px 14px; color: #1e293b;">
                <div style="font-size: 0.78rem; color: #059669; font-weight: 700; text-transform: uppercase; margin-bottom: 6px;">
                    Kredensial Login Jemaat (Berikan kepada Jemaat):
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 18px; font-size: 0.88rem;">
                    <div><strong>Nama:</strong> {{ $kred['nama'] }}</div>
                    <div><strong>Email Login:</strong> <span style="font-family: monospace; background: #f1f5f9; padding: 2px 6px; border-radius: 4px;">{{ $kred['email'] }}</span></div>
                    <div><strong>Password Sementara:</strong> <span style="font-family: monospace; font-weight: 700; color: #b45309; background: #fef3c7; padding: 2px 8px; border-radius: 4px;">{{ $kred['password'] }}</span></div>
                </div>
                <div style="font-size: 0.78rem; color: #64748b; margin-top: 6px;">
                    Kredensial ini juga dikirimkan ke email jemaat. Arahkan jemaat untuk mengganti password melalui menu <strong>Profil &amp; Password</strong> setelah login pertama kali.
                </div>
            </div>
        @endif
    </div>
@endif

@if(session('error'))
    <div style="margin-bottom: 18px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 10px; font-size: 0.88rem;">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div style="margin-bottom: 18px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 10px; font-size: 0.86rem;">
        <strong>Gagal mendaftarkan akun:</strong>
        <ul style="margin: 6px 0 0 18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Ringkasan Statistik --}}
<div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px;">
    <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Akun Jemaat Aktif</div>
        <div style="font-size: 1.5rem; font-weight: 700; color: #059669;">{{ $totalAktif }}</div>
    </div>
    <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Warga Jemaat Belum Punya Akun</div>
        <div style="font-size: 1.5rem; font-weight: 700; color: #2563eb;">{{ $totalBelumPunyaAkun }}</div>
    </div>
    <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Akun Non-Aktif / Ditolak</div>
        <div style="font-size: 1.5rem; font-weight: 700; color: #dc2626;">{{ $totalNonAktif }}</div>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 14px 18px;">
    <form method="GET" action="{{ route('admin.verifikasi-jemaat.index') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
            <label style="font-size: 0.84rem; color: #475569; font-weight: 600; white-space: nowrap; margin: 0;">Status Akun:</label>
            <select name="status" class="form-control" style="height: 38px; width: 200px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="" {{ $status == '' ? 'selected' : '' }}>Semua Akun Terdaftar</option>
                <option value="Aktif" {{ $status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Non-Aktif" {{ $status == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 240px;">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="height: 38px; font-size: 0.85rem; flex: 1;" placeholder="Cari nama, NIK, atau email jemaat...">
            <button type="submit" class="btn-admin-secondary" style="height: 38px; padding: 0 18px; font-size: 0.85rem; white-space: nowrap; flex-shrink: 0;">Cari</button>
        </div>
    </form>
</div>

{{-- Tabel Akun Jemaat --}}
<div class="admin-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="admin-table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 48px; text-align: center;">No</th>
                    <th>Nama &amp; Email Jemaat</th>
                    <th style="width: 185px;">NIK</th>
                    <th style="width: 110px;">Sektor</th>
                    <th style="width: 135px;">Tgl Dibuat</th>
                    <th style="width: 110px; text-align: center;">Status Akun</th>
                    <th style="width: 195px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jemaatList as $i => $item)
                    @php
                        $stAkun = $item->status_akun ?: $item->status_keanggotaan;
                        $jemaatModalData = [
                            'action_url'    => route('admin.verifikasi-jemaat.verifikasi', $item),
                            'nama'          => $item->nama,
                            'nik'           => $item->nik ?? '-',
                            'jenis_kelamin' => $item->jenis_kelamin === 'L' ? 'Laki-laki' : ($item->jenis_kelamin === 'P' ? 'Perempuan' : ($item->jenis_kelamin ?? '-')),
                            'ttl'           => ($item->tempat_lahir ?? '-') . ', ' . ($item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y') : '-'),
                            'email'         => $item->user->email ?? $item->email ?? '-',
                            'no_hp'         => $item->user?->no_hp ?? $item->no_tlp ?? '-',
                            'alamat'        => $item->alamat ?? '-',
                            'sektor'        => $item->sektor?->nama_wilayah ?? 'Jemaat Induk',
                            'status_akun'   => $stAkun,
                        ];
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $jemaatList->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.9rem; color: #1e293b;">{{ $item->nama }}</div>
                            <div style="font-size: 0.79rem; color: #64748b; margin-top: 2px;">
                                <i class="fas fa-envelope"></i> {{ $item->user->email ?? $item->email ?? '-' }}
                                @if($item->user?->no_hp || $item->no_tlp)
                                    &bull; <i class="fas fa-phone"></i> {{ $item->user?->no_hp ?? $item->no_tlp }}
                                @endif
                            </div>
                        </td>
                        <td style="font-size: 0.84rem; font-family: monospace; color: #475569; font-weight: 600; white-space: nowrap;">
                            <x-masked-nik :nik="$item->nik" />
                        </td>
                        <td style="font-size: 0.85rem; color: #475569;">{{ $item->sektor?->nama_wilayah ?? 'Jemaat Induk' }}</td>
                        <td style="font-size: 0.83rem; color: #64748b; white-space: nowrap;">
                            {{ $item->user ? $item->user->created_at->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($stAkun) {
                                'Aktif' => 'green',
                                'Menunggu Verifikasi' => 'yellow',
                                default => 'red'
                            } }}">{{ $stAkun }}</span>
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                <button type="button"
                                    onclick='openDetailJemaatModal(@json($jemaatModalData))'
                                    title="Detail & Status Akun"
                                    style="display: inline-flex; align-items: center; gap: 5px; width: auto; height: auto; padding: 5px 10px; border-radius: 7px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 0.78rem; font-weight: 600; cursor: pointer; white-space: nowrap;">
                                    <i class="fas fa-eye" style="font-size: 0.75rem;"></i>
                                    <span>Detail</span>
                                </button>
                                <form action="{{ route('admin.verifikasi-jemaat.reset-password', $item) }}" method="POST" style="display: inline; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        title="Buat Ulang Password Sementara"
                                        onclick="return confirm('Generate password sementara baru untuk {{ addslashes($item->nama) }}?')"
                                        style="display: inline-flex; align-items: center; gap: 5px; width: auto; height: auto; padding: 5px 10px; border-radius: 7px; border: 1px solid #fde68a; background: #fffbeb; color: #b45309; font-size: 0.78rem; font-weight: 600; cursor: pointer; white-space: nowrap;">
                                        <i class="fas fa-key" style="font-size: 0.75rem;"></i>
                                        <span>Reset PW</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-user-plus" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Belum ada akun jemaat yang terdaftar. Klik tombol <strong>Daftarkan Akun Jemaat</strong> di kanan atas untuk membuat akun baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jemaatList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">{{ $jemaatList->links() }}</div>
    @endif
</div>

{{-- Modal Daftarkan Akun Jemaat Baru oleh Sekretaris --}}
<x-modal id="modalBuatAkunJemaat" title="Daftarkan Akun Portal Jemaat" icon="fas fa-user-plus" maxWidth="620px">
    <form method="POST" action="{{ route('admin.verifikasi-jemaat.store') }}">
        @csrf
        <div class="modal-body">
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 11px 14px; border-radius: 8px; font-size: 0.82rem; line-height: 1.5; margin-bottom: 16px;">
                Akun langsung aktif tanpa kode OTP. Sistem akan otomatis membuatkan <strong>Password Sementara</strong> setelah Anda menyimpan formulir ini.
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label style="font-weight: 600;">Sumber Data Jemaat <span class="required">*</span></label>
                <div style="display: flex; gap: 16px; margin-top: 4px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="radio" name="mode_pendaftaran" value="existing" checked onchange="toggleModePendaftaran(this.value)">
                        Pilih dari Buku Induk Jemaat ({{ $jemaatTanpaAkun->count() }} tersedia)
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="radio" name="mode_pendaftaran" value="new" onchange="toggleModePendaftaran(this.value)">
                        Input Data Jemaat Baru
                    </label>
                </div>
            </div>

            {{-- Mode 1: Pilih dari Data Induk --}}
            <div id="wrapModeExisting" class="form-group" style="margin-bottom: 14px;">
                <label>Pilih Nama Warga Jemaat <span class="required">*</span></label>
                <select name="jemaat_id" id="selectJemaatExisting" class="form-control" onchange="isiKontakDariInduk(this)">
                    <option value="">-- Pilih warga jemaat yang belum punya akun --</option>
                    @foreach($jemaatTanpaAkun as $jm)
                        <option value="{{ $jm->id }}"
                            data-email="{{ $jm->email ?? '' }}"
                            data-hp="{{ $jm->no_tlp ?? '' }}">
                            {{ $jm->nama }} {{ $jm->nik ? '(NIK: ' . $jm->nik . ')' : '' }} &mdash; {{ $jm->sektor?->nama_wilayah ?? 'Induk' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Mode 2: Input Jemaat Baru --}}
            <div id="wrapModeNew" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; margin-bottom: 14px;">
                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                    <div class="form-group" style="margin: 0;">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap jemaat">
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label>NIK (16 Digit, Opsional)</label>
                        <input type="text" name="nik" maxlength="16" class="form-control" placeholder="9171xxxxxxxxxxxx">
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>
                    <div class="form-group" style="margin: 0; grid-column: span 2;">
                        <label>Wilayah Sektor</label>
                        <select name="id_sektor" class="form-control">
                            <option value="">-- Pilih Sektor --</option>
                            @foreach($sektorList as $sek)
                                <option value="{{ $sek->id }}">{{ $sek->nama_wilayah }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin: 0; grid-column: span 2;">
                        <label>Alamat Domisili</label>
                        <input type="text" name="alamat" class="form-control" placeholder="Alamat lengkap di Jayapura">
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
                <div class="form-group" style="margin: 0;">
                    <label>Alamat Email Aktif Jemaat <span class="required">*</span></label>
                    <input type="email" name="email" id="inputEmailAkun" class="form-control" required placeholder="nama@email.com">
                    <small style="color: #64748b; font-size: 0.74rem;">Digunakan untuk login &amp; pengiriman password.</small>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="inputHpAkun" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-admin-secondary" onclick="closeModal('modalBuatAkunJemaat')">Batal</button>
            <button type="submit" class="btn-admin-primary">Buat &amp; Aktifkan Akun</button>
        </div>
    </form>
</x-modal>

{{-- Modal Detail & Ubah Status Akun Jemaat --}}
<x-modal id="modalDetailJemaat" title="Detail & Status Akun Jemaat" icon="fas fa-user-cog" maxWidth="580px">
    <form id="formDetailJemaat" method="POST" action="">
        @csrf
        @method('PATCH')
        <div class="modal-body">
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 16px; background: #faf7f4; border: 1px solid #efe6dc; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px;">
                <div><div style="font-size: 0.72rem; color: #64748b;">Nama Lengkap</div><strong id="mdlVjNama" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">NIK</div><strong id="mdlVjNik" style="font-size: 0.88rem; color: #1e293b; font-family: monospace;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Jenis Kelamin</div><strong id="mdlVjJk" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Tempat, Tanggal Lahir</div><strong id="mdlVjTtl" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Email Login</div><strong id="mdlVjEmail" style="font-size: 0.85rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Nomor HP &amp; Sektor</div><strong id="mdlVjKontak" style="font-size: 0.85rem; color: #1e293b;">-</strong></div>
                <div style="grid-column: span 2;"><div style="font-size: 0.72rem; color: #64748b;">Alamat Domisili</div><strong id="mdlVjAlamat" style="font-size: 0.85rem; color: #1e293b;">-</strong></div>
            </div>

            <div class="form-group" style="margin-bottom: 12px;">
                <label>Status Akses Akun <span class="required">*</span></label>
                <select name="status_akun" id="mdlVjStatus" class="form-control" required>
                    <option value="Aktif">Aktif (Dapat Login)</option>
                    <option value="Non-Aktif">Non-Aktif (Tangguhkan Akses)</option>
                </select>
            </div>

            <div class="form-group" style="margin: 0;">
                <label>Catatan (Opsional)</label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan administrasi..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-admin-secondary" onclick="closeModal('modalDetailJemaat')">Tutup</button>
            <button type="submit" class="btn-admin-primary">Simpan Perubahan</button>
        </div>
    </form>
</x-modal>

@push('scripts')
<script>
    function toggleModePendaftaran(mode) {
        document.getElementById('wrapModeExisting').style.display = mode === 'existing' ? 'block' : 'none';
        document.getElementById('wrapModeNew').style.display = mode === 'new' ? 'block' : 'none';
    }

    function isiKontakDariInduk(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        if (!opt || !opt.value) return;
        const emailInput = document.getElementById('inputEmailAkun');
        const hpInput = document.getElementById('inputHpAkun');
        if (opt.dataset.email && !emailInput.value) emailInput.value = opt.dataset.email;
        if (opt.dataset.hp && !hpInput.value) hpInput.value = opt.dataset.hp;
    }

    function openDetailJemaatModal(data) {
        document.getElementById('formDetailJemaat').action = data.action_url;
        document.getElementById('mdlVjNama').textContent = data.nama;
        document.getElementById('mdlVjNik').textContent = data.nik;
        document.getElementById('mdlVjJk').textContent = data.jenis_kelamin;
        document.getElementById('mdlVjTtl').textContent = data.ttl;
        document.getElementById('mdlVjEmail').textContent = data.email;
        document.getElementById('mdlVjKontak').textContent = data.no_hp + ' • ' + data.sektor;
        document.getElementById('mdlVjAlamat').textContent = data.alamat;
        document.getElementById('mdlVjStatus').value = (data.status_akun === 'Aktif') ? 'Aktif' : 'Non-Aktif';
        openModal('modalDetailJemaat');
    }
</script>
@endpush
@endsection