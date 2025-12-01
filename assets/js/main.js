document.addEventListener('DOMContentLoaded', () => {
    // --- Selektor Elemen Kasir ---
    const productGrid = document.getElementById('product-grid');
    const cartBody = document.getElementById('cart-body');
    const totalHargaSpan = document.getElementById('total-harga');
    const pelangganSelect = document.getElementById('pelanggan-select');
    const btnLanjutBayar = document.getElementById('btn-lanjut-bayar');
    const btnClearCart = document.getElementById('btn-clear-cart');
    const notificationDiv = document.getElementById('notification');

    // --- Selektor Elemen Modal ---
    const paymentModal = document.getElementById('payment-modal');
    const modalTotalHarga = document.getElementById('modal-total-harga');
    const modalTotalHargaQris = document.getElementById('modal-total-harga-qris');
    const uangBayarInput = document.getElementById('uang-bayar');
    const kembalianSpan = document.getElementById('kembalian');
    const btnKonfirmasiCetak = document.getElementById('btn-konfirmasi-cetak');
    const paymentMethodRadios = document.querySelectorAll('input[name="payment-method"]');
    const cashDetails = document.getElementById('cash-payment-details');
    const qrisDetails = document.getElementById('qris-payment-details');
    const searchInput = document.getElementById('search-input');

    // --- State Aplikasi ---
    let keranjang = [];
    let allProducts = [];

    // --- Fungsi Utilitas ---
    function showNotification(message, type) {
        notificationDiv.textContent = message;
        notificationDiv.className = `notification ${type}`;
        notificationDiv.style.display = 'block';
        setTimeout(() => { notificationDiv.style.display = 'none'; }, 4000);
    }

    // --- Fungsi Kasir ---
    function filterProducts(searchTerm) {
        const filtered = allProducts.filter(product => 
            product.NamaProduk.toLowerCase().includes(searchTerm.toLowerCase())
        );
        renderProducts(filtered);
    }

    function renderProducts(products) {
        productGrid.innerHTML = '';
        if (products.length === 0) {
            productGrid.innerHTML = '<p style="grid-column: 1/-1; text-align:center;">Produk tidak ditemukan.</p>';
            return;
        }
        products.forEach(product => {
            const stockClass = product.Stok <= 5 ? 'low' : (product.Stok <= 20 ? 'medium' : 'high');
            const card = document.createElement('div');
            card.className = 'product-card';
            card.innerHTML = `
                <div>
                    <h4>${product.NamaProduk}</h4>
                    <p class="price">Rp ${parseInt(product.Harga).toLocaleString('id-ID')}</p>
                    <p class="stock ${stockClass}">Stok: ${product.Stok}</p>
                </div>
                <button onclick="addToCart(${product.ProdukID}, '${product.NamaProduk}', ${product.Harga}, ${product.Stok})">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            `;
            productGrid.appendChild(card);
        });
    }

    function showPaymentModal() {
        if (keranjang.length === 0) {
            showNotification('Keranjang belanja kosong!', 'error');
            return;
        }
        const total = keranjang.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
        
        document.getElementById('payment-cash').checked = true;
        cashDetails.classList.add('active');
        qrisDetails.classList.remove('active');
        
        uangBayarInput.value = '';
        kembalianSpan.textContent = '0';
        
        modalTotalHarga.textContent = total.toLocaleString('id-ID');
        modalTotalHargaQris.textContent = total.toLocaleString('id-ID');

        paymentModal.style.display = 'block';
        uangBayarInput.focus();
    }
    window.hidePaymentModal = () => paymentModal.style.display = 'none';

    async function loadProducts() {
        try {
            const response = await fetch(`../api/get_produk.php?t=${new Date().getTime()}`);
            const products = await response.json();
            allProducts = products;
            renderProducts(allProducts);
        } catch (error) {
            showNotification('Gagal memuat produk: ' + error.message, 'error');
            console.error('Error di fungsi loadProducts (kasir):', error);
        }
    }

    async function loadCustomers() {
        try {
            const response = await fetch(`../api/get_pelanggan.php?t=${new Date().getTime()}`);
            const result = await response.json();
            const customers = result.data || [];
            pelangganSelect.innerHTML = '<option value="">-- Pelanggan Umum --</option>';
            customers.forEach(customer => {
                const option = document.createElement('option');
                option.value = customer.PelangganID;
                option.textContent = customer.NamaPelanggan;
                pelangganSelect.appendChild(option);
            });
        } catch (error) {
            showNotification('Gagal memuat pelanggan: ' + error.message, 'error');
        }
    }

    window.addToCart = (id, nama, harga, stok) => {
        const existingItem = keranjang.find(item => item.id === id);
        if (existingItem) {
            if (existingItem.jumlah < stok) {
                existingItem.jumlah++;
            } else {
                showNotification('Stok tidak mencukupi!', 'error');
                return;
            }
        } else {
            keranjang.push({ id, nama, harga, jumlah: 1, stok });
        }
        updateCartView();
    };

    window.increaseQuantity = (id) => {
        const item = keranjang.find(item => item.id === id);
        if (item && item.jumlah < item.stok) {
            item.jumlah++;
            updateCartView();
        } else {
            showNotification('Stok tidak mencukupi!', 'error');
        }
    };

    window.decreaseQuantity = (id) => {
        const itemIndex = keranjang.findIndex(item => item.id === id);
        if (itemIndex > -1) {
            if (keranjang[itemIndex].jumlah > 1) {
                keranjang[itemIndex].jumlah--;
            } else {
                keranjang.splice(itemIndex, 1);
            }
            updateCartView();
        }
    };
    
    window.clearCart = () => {
        if (confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
            keranjang = [];
            updateCartView();
        }
    };

    function updateCartView() {
        cartBody.innerHTML = '';
        let total = 0;
        if (keranjang.length === 0) {
            cartBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Keranjang belanja kosong.</td></tr>';
        } else {
            keranjang.forEach(item => {
                const subtotal = item.harga * item.jumlah;
                total += subtotal;
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.nama}</td>
                    <td>Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                    <td>
                        <div class="quantity-control">
                            <button onclick="decreaseQuantity(${item.id})"><i class="fas fa-minus"></i></button>
                            <span class="quantity-value">${item.jumlah}</span>
                            <button onclick="increaseQuantity(${item.id})"><i class="fas fa-plus"></i></button>
                        </div>
                    </td>
                    <td>Rp ${subtotal.toLocaleString('id-ID')}</td>
                    <td><button onclick="decreaseQuantity(${item.id})" title="Hapus"><i class="fas fa-trash"></i></button></td>
                `;
                cartBody.appendChild(row);
            });
        }
        totalHargaSpan.textContent = total.toLocaleString('id-ID');
    }

    // --- Event Listeners ---
    btnLanjutBayar.addEventListener('click', showPaymentModal);
    btnClearCart.addEventListener('click', clearCart);
    searchInput.addEventListener('input', (e) => filterProducts(e.target.value));

    paymentMethodRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            cashDetails.classList.remove('active');
            qrisDetails.classList.remove('active');
            if (radio.value === 'Cash') {
                cashDetails.classList.add('active');
                uangBayarInput.focus();
            } else if (radio.value === 'QRIS') {
                qrisDetails.classList.add('active');
            }
        });
    });

    uangBayarInput.addEventListener('input', () => {
        const total = parseInt(keranjang.reduce((sum, item) => sum + (item.harga * item.jumlah), 0));
        const uangBayar = parseInt(uangBayarInput.value) || 0;
        const kembalian = uangBayar - total;
        kembalianSpan.textContent = kembalian.toLocaleString('id-ID');
    });

    btnKonfirmasiCetak.addEventListener('click', async () => {
        const total = parseInt(keranjang.reduce((sum, item) => sum + (item.harga * item.jumlah), 0));
        const selectedMethod = document.querySelector('input[name="payment-method"]:checked').value;
        
        let uangBayar = 0;
        if (selectedMethod === 'Cash') {
            uangBayar = parseInt(uangBayarInput.value) || 0;
            if (uangBayar < total) {
                showNotification('Uang bayar tidak mencukupi!', 'error');
                return;
            }
        } else {
            uangBayar = total;
        }

        const pelangganID = pelangganSelect.value;
        const transaksiData = {
            pelangganID: pelangganID ? parseInt(pelangganID) : null,
            totalHarga: total,
            uangBayar: uangBayar,
            metodePembayaran: selectedMethod,
            items: keranjang.map(item => ({
                produkID: item.id,
                jumlah: item.jumlah
            }))
        };

        try {
            const response = await fetch('../api/proses_transaksi.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(transaksiData)
            });
            const result = await response.json();

            if (result.success) {
                const nota = result.nota;
                const params = new URLSearchParams({
                    penjualanID: nota.penjualanID,
                    namaPelanggan: nota.namaPelanggan,
                    items: JSON.stringify(nota.items),
                    totalHarga: nota.totalHarga,
                    uangBayar: nota.uangBayar,
                    kembalian: nota.kembalian,
                    metodePembayaran: nota.metodePembayaran,
                    TanggalPenjualan: nota.tanggal
                });
                
                window.open(`../pages/cetak_nota.php?${params.toString()}`, '_blank');

                hidePaymentModal();
                keranjang = [];
                updateCartView();
                loadProducts();
                
                showNotification('Transaksi berhasil! Nota sedang disiapkan.', 'success');
            } else {
                showNotification(`Pembayaran gagal: ${result.message}`, 'error');
            }
        } catch (error) {
            showNotification('Terjadi kesalahan saat memproses transaksi.', 'error');
            console.error('Transaction error:', error);
        }
    });

    // --- Inisialisasi Halaman ---
    loadProducts();
    loadCustomers();
});