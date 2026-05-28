document.addEventListener('DOMContentLoaded', function () {
    // Rupiah Masking
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('mask-money')) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value === '') value = '0';
            e.target.value = new Intl.NumberFormat('id-ID').format(parseInt(value));
        }
    });
});

let petugasIdx = 1;
window.tambahPetugasModal = function() {
    const container = document.getElementById('petugasContainer');
    if (!container) return;
    const firstSelect = container.querySelector('select');
    const opts = firstSelect ? firstSelect.innerHTML : '';
    const i = petugasIdx;
    const html = `
        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
            <div class="form-row">
                <div class="form-group">
                    <label>PHMJ</label>
                    <select name="petugas[${i}][id_phmj]" class="form-control">${opts}</select>
                </div>
                <div class="form-group">
                    <label>Pelayanan</label>
                    <input type="text" name="petugas[${i}][pelayanan_phmj]" class="form-control" placeholder="cth: Liturgi">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Atau Nama Petugas (Non-PHMJ)</label>
                    <input type="text" name="petugas[${i}][nama_petugas]" class="form-control" placeholder="cth: Pdt. John Doe">
                </div>
                <div class="form-group">
                    <label>Pelayanan</label>
                    <input type="text" name="petugas[${i}][pelayanan_nama]" class="form-control" placeholder="cth: Firman">
                </div>
                <button type="button" onclick="this.closest('.petugas-row').remove()"
                    style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    petugasIdx++;
};

const petugasEditIndices = {};
window.tambahPetugasEditModal = function(itemId, initialCount) {
    if (petugasEditIndices[itemId] === undefined) {
        petugasEditIndices[itemId] = initialCount;
    }
    const container = document.getElementById('petugasContainerEdit' + itemId);
    if (!container) return;
    const firstSelect = container.querySelector('select');
    const opts = firstSelect ? firstSelect.innerHTML : '';
    const i = petugasEditIndices[itemId];
    const html = `
        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
            <div class="form-row">
                <div class="form-group">
                    <label>PHMJ</label>
                    <select name="petugas[${i}][id_phmj]" class="form-control">${opts}</select>
                </div>
                <div class="form-group">
                    <label>Pelayanan</label>
                    <input type="text" name="petugas[${i}][pelayanan_phmj]" class="form-control" placeholder="cth: Liturgi">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Atau Nama Petugas (Non-PHMJ)</label>
                    <input type="text" name="petugas[${i}][nama_petugas]" class="form-control" placeholder="cth: Pdt. John Doe">
                </div>
                <div class="form-group">
                    <label>Pelayanan</label>
                    <input type="text" name="petugas[${i}][pelayanan_nama]" class="form-control" placeholder="cth: Firman">
                </div>
                <button type="button" onclick="this.closest('.petugas-row').remove()"
                    style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    petugasEditIndices[itemId]++;
};
