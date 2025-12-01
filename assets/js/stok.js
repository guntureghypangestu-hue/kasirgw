document.addEventListener('DOMContentLoaded', () => {
    const produkTbody = document.getElementById('produk-tbody');
    const formContainer = document.getElementById('form-produk-container');
    const formTitle = document.getElementById('form-title');
    const formProduk = document.getElementById('form-produk');
    const btnTambah = document.getElementById('btn-tambah-produk');
    const btnBatal = document.getElementById('btn-batal');
    const notificationDiv = document.getElementById('notification');

    let isEditMode = false;

    function showNotification(message, type) {
        notificationDiv.textContent = message;
        notificationDiv.className = `notification ${type}`;
        notificationDiv.style.display = 'block';
        setTimeout(() => { notificationDiv.style.display = 'none'; }, 4000);
    }

    async function loadProducts() {
        console.log('Memuat ulang data produk...');
        try {
            // PATH YANG BENAR: ../api/
            const response = await fetch(`../api/get_all_produk.php?t=${new Date().getTime()}`);
            const result = await response.json();

            if (result.success) {
                const products = result.data;
                produkTbody.innerHTML = '';
                if (products.length === 0) {
                    produkTbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">Belum ada produk.</td></tr>';
                    return;
                }
                products.forEach(product => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${product.NamaProduk}</td>
                        <td>Rp ${product.Harga.toLocaleString('id-ID')}</td>
                        <td>${product.Stok}</td>
                        <td class="actions">
                            <button onclick="editProduct(${product.ProdukID})">Edit</button>
                            <button onclick="deleteProduct(${product.ProdukID})">Hapus</button>
                        </td>
                    `;
                    produkTbody.appendChild(row);
                });
            } else {
                throw new Error(result.message || 'API mengembalikan error yang tidak diketahui.');
            }
        } catch (error) {
            showNotification('Gagal memuat data produk.', 'error');
            console.error('Error loading products:', error);
        }
    }

    function showForm(editMode = false) {
        isEditMode = editMode;
        formContainer.style.display = 'block';
        formTitle.textContent = editMode ? 'Edit Produk' : 'Tambah Produk Baru';
        if (!editMode) {
            formProduk.reset();
            document.getElementById('produk-id').value = '';
        }
    }

    function hideForm() {
        formContainer.style.display = 'none';
        formProduk.reset();
    }

    window.editProduct = async (id) => {
        const rows = produkTbody.querySelectorAll('tr');
        let productData = null;
        rows.forEach(row => {
            if (row.innerHTML.includes(`editProduct(${id})`)) {
                const cells = row.getElementsByTagName('td');
                productData = {
                    id: id,
                    nama: cells[0].textContent,
                    harga: parseFloat(cells[1].textContent.replace(/[^\d.-]/g, '')),
                    stok: parseInt(cells[2].textContent)
                };
            }
        });

        if (productData) {
            document.getElementById('produk-id').value = productData.id;
            document.getElementById('nama-produk').value = productData.nama;
            document.getElementById('harga').value = productData.harga;
            document.getElementById('stok').value = productData.stok;
            showForm(true);
        }
    };

    window.deleteProduct = async (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
            try {
                // PATH YANG BENAR: ../api/
                const response = await fetch('../api/hapus_produk.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ produkID: id })
                });
                const result = await response.json();
                if (result.success) {
                    showNotification(result.message, 'success');
                    loadProducts();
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

    formProduk.addEventListener('submit', async (e) => {
        e.preventDefault();
        const produkID = document.getElementById('produk-id').value;
        const formData = {
            NamaProduk: document.getElementById('nama-produk').value,
            Harga: parseFloat(document.getElementById('harga').value),
            Stok: parseInt(document.getElementById('stok').value)
        };

        // PATH YANG BENAR: ../api/
        const url = isEditMode ? '../api/update_produk.php' : '../api/tambah_produk.php';
        const bodyData = isEditMode ? { ...formData, ProdukID: parseInt(produkID) } : formData;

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
                loadProducts();
            } else {
                showNotification(result.message, 'error');
            }
        } catch (error) {
            showNotification('Terjadi kesalahan saat menyimpan.', 'error');
        }
    });

    // Inisialisasi
    loadProducts();
});