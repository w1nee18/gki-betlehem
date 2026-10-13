// ===== Define Global Functions Once =====
if (!window.adminLayoutInitialized) {
    window.toggleLaporanMenu = function () {
        const dropdown = document.getElementById('laporanDropdown');
        if (dropdown) {
            dropdown.classList.toggle('open');
        }
    };

    window.toggleNotifDropdown = function (e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('notifDropdownMenu');
        const profileDropdown = document.getElementById('profileDropdown');
        if (profileDropdown) profileDropdown.classList.remove('show');
        if (menu) menu.classList.toggle('show');
    };

    window.confirmDelete = function (form) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    };

    window.confirmCetakPdf = function (url) {
        Swal.fire({
            title: 'Cetak Laporan?',
            text: 'Data laporan sesuai filter aktif akan dicetak ke PDF.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#8C643E',
            cancelButtonColor: '#6b7280',
            confirmButtonText: '<i class="fas fa-print"></i> Ya, Cetak!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(url, '_blank');
            }
        });
        return false;
    };

    window.openModal = function (id) {
        const el = typeof id === 'string' ? document.getElementById(id) : id;
        if (el) { 
            el.classList.add('active'); 
            document.body.style.overflow = 'hidden'; 
            if (typeof window.initGkiAutocompletes === 'function') {
                window.initGkiAutocompletes(el);
            }
        }
    };

    window.closeModal = function (overlay) {
        const el = typeof overlay === 'string' ? document.getElementById(overlay) : overlay;
        if (el) { el.classList.remove('active'); document.body.style.overflow = ''; }
    };

    document.addEventListener('click', e => {
        if (e.target.classList.contains('modal-overlay')) window.closeModal(e.target);
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(o => window.closeModal(o));
        }
    });

    // Close dropdowns when clicking outside
    window.addEventListener('click', () => {
        const profileDropdown = document.getElementById('profileDropdown');
        if (profileDropdown) profileDropdown.classList.remove('show');
        const notifMenu = document.querySelector('.notif-dropdown-menu');
        if (notifMenu) notifMenu.classList.remove('show');
    });

    window.adminLayoutInitialized = true;
}

// ===== Initialize DOM Elements =====
function initAdminLayout() {
    const sidebar = document.getElementById('adminSidebar');
    const main = document.getElementById('adminMain');
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const closeBtn = document.getElementById('closeSidebarBtn');
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');
    const notifBtn = document.querySelector('.notification-btn');
    const notifMenu = document.querySelector('.notif-dropdown-menu');

    function toggleSidebar() {
        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('show');
        } else {
            sidebar.classList.toggle('collapsed');
            main.classList.toggle('expanded');
        }
    }

    if (toggleBtn) {
        const newToggle = toggleBtn.cloneNode(true);
        toggleBtn.parentNode.replaceChild(newToggle, toggleBtn);
        newToggle.addEventListener('click', toggleSidebar);
    }

    if (closeBtn) {
        const newClose = closeBtn.cloneNode(true);
        closeBtn.parentNode.replaceChild(newClose, closeBtn);
        newClose.addEventListener('click', toggleSidebar);
    }

    if (profileBtn && profileDropdown) {
        const newProfile = profileBtn.cloneNode(true);
        profileBtn.parentNode.replaceChild(newProfile, profileBtn);
        newProfile.addEventListener('click', (e) => {
            e.stopPropagation();
            if (notifMenu) notifMenu.classList.remove('show');
            profileDropdown.classList.toggle('show');
        });
    }

    // Re-create lucide icons for elements loaded via wire:navigate
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

document.addEventListener('DOMContentLoaded', initAdminLayout);
document.addEventListener('livewire:navigated', initAdminLayout);
