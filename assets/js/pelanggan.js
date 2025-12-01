document.addEventListener('DOMContentLoaded', () => {
    const pelangganTbody = document.getElementById('pelanggan-tbody');
    const formContainer = document.getElementById('form-pelanggan-container');
    const formTitle = document.getElementById('form-title-pelanggan');
    const formPelanggan = document.getElementById('form-pelanggan');
    const btnTambah = document.getElementById('btn-tambah-pelanggan');
    const btnBatal = document.getElementById('btn-batal-pelanggan');
    const notificationDiv = document.getElementById('notification');

    let isEditMode = false;

    function showNotification(message, type) {
        notificationDiv.textContent = message;
        notificationDiv.className = `notification ${type}`;
        notificationDiv.style.display = 'block';
        setTimeout(() => { notificationDiv.style.display = 'none'; }, 4000);
    }

    async function loadCustomers() {
        console.log('Memuat ulang data pelanggan...');
        try {
            // PATH YANG BENAR: ../api/
            const response = await fetch(`../api/get_pelanggan.php?t=${new Date().getTime()}`);
            const result = await response.json();

            if (result.success) {
                const customers = result.data;
                pelangganTbody.innerHTML = '';
                if (customers.length === 0) {
                    pelangganTbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">Belum ada pelanggan.</td></tr>';
                } else {
                    customers.forEach(customer => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${customer.NamaPelanggan}</td>
                            <td>${customer.Alamat || '-'}</td>
                            <td>${customer.NomorTelepon || '-'}</td>
                            <td class="actions">
                                <button onclick="editCustomer(${customer.PelangganID})">Edit</button>
                                <button onclick="deleteCustomer(${customer.PelangganID})">Hapus</button>
                            </td>
                        `;
                        pelangganTbody.appendChild(row);
                    });
                }
            } else {
                throw new Error(result.message || 'API mengembalikan error yang tidak diketahui.');
            }
        } catch (error) {
            showNotification('Gagal memuat data pelanggan.', 'error');
            console.error('Error loading customers:', error);
        }
    }

    function showForm(editMode = false) {
        isEditMode = editMode;
        formContainer.style.display = 'block';
        formTitle.textContent = editMode ? 'Edit Pelanggan' : 'Tambah Pelanggan Baru';
        if (!editMode) {
            formPelanggan.reset();
            document.getElementById('pelanggan-id').value = '';
        }
    }

    function hideForm() {
        formContainer.style.display = 'none';
        formPelanggan.reset();
    }

    window.editCustomer = async (id) => {
        const rows = pelangganTbody.querySelectorAll('tr');
        let customerData = null;
        rows.forEach(row => {
            if (row.innerHTML.includes(`editCustomer(${id})`)) {
                const cells = row.getElementsByTagName('td');
                customerData = {
                    id: id,
                    nama: cells[0].textContent,
                    alamat: cells[1].textContent === '-' ? '' : cells[1].textContent,
                    telepon: cells[2].textContent === '-' ? '' : cells[2].textContent
                };
            }
        });

        if (customerData) {
            document.getElementById('pelanggan-id').value = customerData.id;
            document.getElementById('nama-pelanggan').value = customerData.nama;
            document.getElementById('alamat').value = customerData.alamat;
            document.getElementById('nomor-telepon').value = customerData.telepon;
            showForm(true);
        }
    };

    window.deleteCustomer = async (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')) {
            try {
                // PATH YANG BENAR: ../api/
                const response = await fetch('../api/hapus_pelanggan.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pelangganID: id })
                });
                const result = await response.json();
                if (result.success) {
                    showNotification(result.message, 'success');
                    loadCustomers();
                } else {
                    showNotification(result.message, 'error');
                }
            } catch (error) {
                showNotification('Terjadi kesalahan.', 'error');
            }
        }
    };

    btnTambah.addEventListener('click', () => showForm(false));
    btnBatal.addEventListener('click', hideForm);

    formPelanggan.addEventListener('submit', async (e) => {
        e.preventDefault();
        const pelangganID = document.getElementById('pelanggan-id').value;
        const formData = {
            NamaPelanggan: document.getElementById('nama-pelanggan').value,
            Alamat: document.getElementById('alamat').value,
            NomorTelepon: document.getElementById('nomor-telepon').value
        };

        // PATH YANG BENAR: ../api/
        const url = isEditMode ? '../api/update_pelanggan.php' : '../api/tambah_pelanggan.php';
        const bodyData = isEditMode ? { ...formData, PelangganID: parseInt(pelangganID) } : formData;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(bodyData).toString()
            });
            const result = await response.json();
            if (result.success) {
                showNotification(result.message, 'success');
                hideForm();
                loadCustomers();
            } else {
                showNotification(result.message, 'error');
            }
        } catch (error) {
            showNotification('Terjadi kesalahan saat menyimpan.', 'error');
        }
    });

    // Inisialisasi
    loadCustomers();
});