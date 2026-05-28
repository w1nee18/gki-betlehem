@php
    $idx = $idx ?? 0;
    $pt = $pt ?? null;
    $showRemoveButton = $showRemoveButton ?? false;
@endphp

<div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
    <div class="form-row">
        <div class="form-group">
            <label>PHMJ</label>
            <select name="petugas[{{ $idx }}][id_phmj]" class="form-control">
                <option value="">-- Pilih PHMJ --</option>
                @foreach($phmjList as $p)
                    <option value="{{ $p->id }}" {{ ($pt && $pt->id_phmj == $p->id) ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Pelayanan</label>
            <input type="text" name="petugas[{{ $idx }}][pelayanan_phmj]" class="form-control"
                value="{{ $pt && $pt->id_phmj ? $pt->pelayanan : '' }}" placeholder="cth: Liturgi">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Atau Nama Petugas (Non-PHMJ)</label>
            <input type="text" name="petugas[{{ $idx }}][nama_petugas]" class="form-control"
                value="{{ $pt ? old('petugas.' . $idx . '.nama_petugas', $pt->nama_petugas) : '' }}"
                placeholder="cth: Pdt. John Doe">
        </div>
        <div class="form-group">
            <label>Pelayanan</label>
            <input type="text" name="petugas[{{ $idx }}][pelayanan_nama]" class="form-control"
                value="{{ $pt && !$pt->id_phmj ? $pt->pelayanan : '' }}" placeholder="cth: Firman">
        </div>
        @if($showRemoveButton)
            <button type="button" onclick="this.closest('.petugas-row').remove()"
                class="btn-remove-petugas"
                style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                <i class="fas fa-times-circle"></i>
            </button>
        @endif
    </div>
</div>
