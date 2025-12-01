document.addEventListener('DOMContentLoaded', () => {
    const riwayatTbody = document.getElementById('riwayat-tbody');
    const paginationControls = document.getElementById('pagination-controls');
    const notificationDiv = document.getElementById('notification');

    let currentPage = 1;
    const limit = 10;

    function showNotification(message, type) {
        notificationDiv.textContent = message;
        notificationDiv.className = `notification ${type}`;
        notificationDiv.style.display = 'block';
        setTimeout(() => { notificationDiv.style.display = 'none'; }, 3000);
    }

    // Fungsi untuk membuka nota
    window.cetakNota = (id) => {
        window.open(`cetak_nota.php?penjualanID=${id}`, '_blank');
    };

    async function loadTransactions(page = 1) {
        currentPage = page;
        try {
            riwayatTbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Memuat data...</td></tr>';
            
            const response = await fetch(`../api/get_riwayat_transaksi.php?page=${page}&limit=${limit}`);
            const result = await response.json();

            if (result.success) {
                renderTable(result.data);
                renderPagination(result.pagination);
            } else {
                throw new Error(result.message || 'Gagal memuat data.');
            }
        } catch (error) {
            showNotification('Gagal memuat riwayat transaksi.', 'error');
            console.error('Error loading transactions:', error);
            riwayatTbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Gagal memuat data.</td></tr>';
        }
    }

    function renderTable(transactions) {
        riwayatTbody.innerHTML = '';
        if (transactions.length === 0) {
            riwayatTbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Belum ada transaksi.</td></tr>';
            return;
        }

        transactions.forEach(trans => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${trans.PenjualanID}</td>
                <td>${new Date(trans.TanggalPenjualan).toLocaleString('id-ID')}</td>
                <td>${trans.NamaPelanggan || 'Pelanggan Umum'}</td>
                <td>Rp ${parseInt(trans.TotalHarga).toLocaleString('id-ID')}</td>
                <td class="actions">
                    <button onclick="cetakNota(${trans.PenjualanID})">Cetak</button>
                </td>
            `;
            riwayatTbody.appendChild(row);
        });
    }

    function renderPagination(pagination) {
        const { current_page, total_pages } = pagination;
        paginationControls.innerHTML = '';

        const prevBtn = document.createElement('button');
        prevBtn.textContent = 'Sebelumnya';
        prevBtn.disabled = current_page === 1;
        prevBtn.onclick = () => loadTransactions(current_page - 1);
        paginationControls.appendChild(prevBtn);

        const pageInfo = document.createElement('span');
        pageInfo.textContent = `Halaman ${current_page} dari ${total_pages}`;
        pageInfo.style.margin = '0 15px';
        paginationControls.appendChild(pageInfo);

        const nextBtn = document.createElement('button');
        nextBtn.textContent = 'Berikutnya';
        nextBtn.disabled = current_page === total_pages;
        nextBtn.onclick = () => loadTransactions(current_page + 1);
        paginationControls.appendChild(nextBtn);
    }

    // Initial load
    loadTransactions();
});