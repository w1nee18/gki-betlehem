document.addEventListener('DOMContentLoaded', function () {
    // Mask uang
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('mask-money')) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value === '') value = '0';
            e.target.value = new Intl.NumberFormat('id-ID').format(parseInt(value));
        }
    });

    initGkiAutocompletes();
});

// Re-init on Livewire navigate or modal open
document.addEventListener('livewire:navigated', function () {
    initGkiAutocompletes();
});

window.initGkiAutocompletes = function (container = document) {
    const wrappers = container.querySelectorAll('.gki-autocomplete:not([data-initialized="true"])');
    wrappers.forEach(wrap => {
        wrap.setAttribute('data-initialized', 'true');
        setupAutocomplete(wrap);
    });
};

function setupAutocomplete(wrap) {
    const type = wrap.getAttribute('data-type'); // 'jemaat' or 'phmj'
    const input = wrap.querySelector('.gki-autocomplete-input');
    const hiddenId = wrap.querySelector('.gki-autocomplete-hidden-id');
    const dropdown = wrap.querySelector('.gki-autocomplete-dropdown');
    const clearBtn = wrap.querySelector('.gki-autocomplete-clear');

    if (!input || !dropdown) return;

    let activeIdx = -1;

    // Show initial state if value exists
    if (hiddenId && hiddenId.value && clearBtn) {
        clearBtn.style.display = 'flex';
    }

    function getData() {
        if (!window.GKI_DATA) return [];
        return window.GKI_DATA[type] || [];
    }

    function renderDropdown(query = '') {
        const data = getData();
        const q = query.trim().toLowerCase();

        let filtered = data;
        if (q) {
            filtered = data.filter(item => {
                const name = (item.nama || '').toLowerCase();
                const sub = (item.sektor || item.jabatan || '').toLowerCase();
                return name.includes(q) || sub.includes(q);
            });
        }

        if (filtered.length === 0) {
            dropdown.innerHTML = `<div class="gki-autocomplete-empty">Tidak ada data ${type === 'jemaat' ? 'jemaat' : 'PHMJ'} yang cocok</div>`;
            dropdown.style.display = 'block';
            return;
        }

        // Limit results for performance
        const displayList = filtered.slice(0, 30);
        let html = '';
        displayList.forEach((item, idx) => {
            const badge = item.sektor || item.jabatan || '';
            html += `
                <div class="gki-autocomplete-item" data-id="${item.id}" data-name="${escapeHtml(item.nama)}" data-sub="${escapeHtml(badge)}" data-idx="${idx}">
                    <div class="item-title">
                        <span>${escapeHtml(item.nama)}</span>
                    </div>
                    ${badge ? `<span class="item-badge">${escapeHtml(badge)}</span>` : ''}
                </div>
            `;
        });

        dropdown.innerHTML = html;
        dropdown.style.display = 'block';
        activeIdx = -1;
    }

    function selectItem(itemEl) {
        if (!itemEl) return;
        const id = itemEl.getAttribute('data-id');
        const name = itemEl.getAttribute('data-name');
        const sub = itemEl.getAttribute('data-sub');

        if (type === 'jemaat') {
            input.value = name + (sub && sub !== '-' ? ` (${sub})` : '');
            if (hiddenId) {
                hiddenId.value = id;
                hiddenId.dispatchEvent(new Event('change', { bubbles: true }));
            }
            // Auto-fill Tempat Kebaktian
            const form = wrap.closest('form');
            if (form) {
                const tempatInput = form.querySelector('input[name="tempat_kebaktian"]');
                if (tempatInput) {
                    tempatInput.value = 'Keluarga ' + name;
                }
            }
        } else if (type === 'phmj') {
            input.value = name;
            if (hiddenId) {
                hiddenId.value = id;
                hiddenId.dispatchEvent(new Event('change', { bubbles: true }));
            }
            // Focus on Pelayanan input in same row
            const parentRow = wrap.closest('.petugas-row');
            if (parentRow) {
                const pelInput = parentRow.querySelector('input[name*="[pelayanan_phmj]"]');
                if (pelInput && !pelInput.value) {
                    pelInput.focus();
                }
            }
        }

        if (clearBtn) clearBtn.style.display = 'flex';
        dropdown.style.display = 'none';
        activeIdx = -1;
    }

    function clearSelection() {
        input.value = '';
        if (hiddenId) {
            hiddenId.value = '';
            hiddenId.dispatchEvent(new Event('change', { bubbles: true }));
        }
        if (clearBtn) clearBtn.style.display = 'none';
        dropdown.style.display = 'none';
        input.focus();
    }

    // Input events
    input.addEventListener('focus', function () {
        renderDropdown(this.value.includes('(') ? '' : this.value);
    });

    input.addEventListener('input', function () {
        if (hiddenId) hiddenId.value = ''; // Reset ID if user types anew
        if (this.value) {
            if (clearBtn) clearBtn.style.display = 'flex';
        } else {
            if (clearBtn) clearBtn.style.display = 'none';
        }
        renderDropdown(this.value);
    });

    // Keyboard navigation
    input.addEventListener('keydown', function (e) {
        const items = dropdown.querySelectorAll('.gki-autocomplete-item');
        if (dropdown.style.display === 'none' || items.length === 0) {
            if (e.key === 'ArrowDown') {
                renderDropdown(this.value);
                e.preventDefault();
            }
            return;
        }

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIdx = (activeIdx + 1) % items.length;
            updateActiveItem(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIdx = (activeIdx - 1 + items.length) % items.length;
            updateActiveItem(items);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (activeIdx >= 0 && items[activeIdx]) {
                selectItem(items[activeIdx]);
            }
        } else if (e.key === 'Escape') {
            dropdown.style.display = 'none';
        }
    });

    function updateActiveItem(items) {
        items.forEach((it, idx) => {
            if (idx === activeIdx) {
                it.classList.add('active');
                it.scrollIntoView({ block: 'nearest' });
            } else {
                it.classList.remove('active');
            }
        });
    }

    // Click item
    dropdown.addEventListener('click', function (e) {
        const item = e.target.closest('.gki-autocomplete-item');
        if (item) {
            selectItem(item);
        }
    });

    // Clear button
    if (clearBtn) {
        clearBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            clearSelection();
        });
    }

    // Click outside to close
    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// ===== Dynamic Petugas Pelayanan Rows =====
let petugasIdx = 1;
window.tambahPetugasModal = function () {
    const container = document.getElementById('petugasContainer');
    if (!container) return;
    const i = petugasIdx;
    const html = `
        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
            <div class="form-row">
                <div class="form-group">
                    <label>PHMJ</label>
                    <div class="gki-autocomplete" data-type="phmj">
                        <div class="gki-autocomplete-wrap">
                            <i class="fas fa-search gki-autocomplete-icon"></i>
                            <input type="text" class="form-control gki-autocomplete-input" placeholder="Ketik nama majelis / PHMJ..." autocomplete="off">
                            <button type="button" class="gki-autocomplete-clear" title="Hapus"><i class="fas fa-times"></i></button>
                        </div>
                        <input type="hidden" name="petugas[${i}][id_phmj]" class="gki-autocomplete-hidden-id" value="">
                        <div class="gki-autocomplete-dropdown"></div>
                    </div>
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
    initGkiAutocompletes(container);
};

const petugasEditIndices = {};
window.tambahPetugasEditModal = function (itemId, initialCount) {
    if (petugasEditIndices[itemId] === undefined) {
        petugasEditIndices[itemId] = initialCount;
    }
    const container = document.getElementById('petugasContainerEdit' + itemId);
    if (!container) return;
    const i = petugasEditIndices[itemId];
    const html = `
        <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
            <div class="form-row">
                <div class="form-group">
                    <label>PHMJ</label>
                    <div class="gki-autocomplete" data-type="phmj">
                        <div class="gki-autocomplete-wrap">
                            <i class="fas fa-search gki-autocomplete-icon"></i>
                            <input type="text" class="form-control gki-autocomplete-input" placeholder="Ketik nama majelis / PHMJ..." autocomplete="off">
                            <button type="button" class="gki-autocomplete-clear" title="Hapus"><i class="fas fa-times"></i></button>
                        </div>
                        <input type="hidden" name="petugas[${i}][id_phmj]" class="gki-autocomplete-hidden-id" value="">
                        <div class="gki-autocomplete-dropdown"></div>
                    </div>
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
    initGkiAutocompletes(container);
};
