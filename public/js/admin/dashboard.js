window.updateDashboardKontenStatus = function(selectElement, id) {
    const originalValue = selectElement.getAttribute('data-original-val') || selectElement.value;
    const newValue = selectElement.value;
    const updateUrl = selectElement.getAttribute('data-url') || `/admin/konten/${id}/status`;
    
    if (!selectElement.getAttribute('data-original-val')) {
        selectElement.setAttribute('data-original-val', originalValue);
    }
    
    selectElement.disabled = true;
    
    fetch(updateUrl, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            status: newValue
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Terjadi kesalahan jaringan.');
        }
        return response.json();
    })
    .then(data => {
        selectElement.disabled = false;
        if (data.success) {
            selectElement.classList.remove('published', 'draft');
            const dotElement = document.getElementById(`dot-konten-${id}`);
            
            if (data.status === 'publish') {
                selectElement.classList.add('published');
                if (dotElement) {
                    dotElement.style.backgroundColor = '#10B981';
                }
            } else {
                selectElement.classList.add('draft');
                if (dotElement) {
                    dotElement.style.backgroundColor = '#F59E0B';
                }
            }
            
            selectElement.setAttribute('data-original-val', data.status);
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonColor: '#8C643E',
                timer: 2000,
                timerProgressBar: true
            });
        } else {
            throw new Error(data.message || 'Gagal memperbarui status.');
        }
    })
    .catch(error => {
        selectElement.disabled = false;
        selectElement.value = selectElement.getAttribute('data-original-val');
        
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.message,
            confirmButtonColor: '#8C643E'
        });
    });
};
