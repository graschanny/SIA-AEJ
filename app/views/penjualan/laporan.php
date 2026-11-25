<style>
    .card-laporan {
        border-radius: 12px;
        border: none;
    }
    .table-modern thead th {
        background-color: #1e293b;
        color: #f8fafc;
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding-top: 12px;
        padding-bottom: 12px;
        border: none;
    }
    .table-modern tbody tr {
        transition: background-color 0.15s ease-in-out;
    }
    .table-modern tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-modern tbody td {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        padding-left: 12px;
        padding-right: 12px;
        vertical-align: middle;
        font-size: 1.02rem;
        border-color: #f1f5f9;
    }
    .badge-nota {
        background-color: #f1f5f9;
        color: #1e293b;
        font-weight: 700;
        font-size: 0.9rem;
        border: 1px solid #cbd5e1;
        padding: 5px 10px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .search-wrapper-laporan {
        position: relative;
    }
    .search-wrapper-laporan i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    .search-wrapper-laporan input {
        padding-left: 38px;
        border-radius: 10px;
        height: 40px;
        font-size: 0.92rem;
        border: 1px solid #cbd5e1;
    }
    .search-wrapper-laporan input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .kpi-mini-card {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #fff;
        padding: 14px 18px;
    }
</style>

<div class="container mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i><?= $data['judul']; ?>
            </h3>
            <small class="text-muted">Arsip riwayat transaksi penjualan kasir, pelacakan metode bayar Cash vs QRIS (Midtrans Gateway), dan cetak ulang struk.</small>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <!-- Tombol Cetak PDF & Kasir -->
            <a href="<?= BASEURL; ?>/penjualan/cetakLaporanPdf?keyword=<?= urlencode($data['keyword'] ?? ''); ?>&tgl_mulai=<?= urlencode($data['tgl_mulai'] ?? ''); ?>&tgl_selesai=<?= urlencode($data['tgl_selesai'] ?? ''); ?>&metode=<?= urlencode($data['metode'] ?? ''); ?>" 
               id="btn-cetak-pdf" target="_blank" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
            </a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'kasir') : ?>
            <a href="<?= BASEURL; ?>/penjualan" class="btn btn-primary rounded-pill px-3 py-2 fw-bold shadow-sm">
                <i class="fas fa-cash-register me-1"></i> Kasir POS
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- KARTU SUMMARY KPI -->
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-sm-6">
            <div class="kpi-mini-card shadow-sm border-start border-4 border-primary">
                <div class="text-muted small fw-semibold text-uppercase">Total Penjualan</div>
                <h4 class="fw-bold text-primary mb-0 mt-1">Rp <?= number_format($data['total_omset'] ?? 0, 0, ',', '.'); ?></h4>
                <small class="text-muted"><?= $data['total_trx'] ?? 0; ?> Total Transaksi</small>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="kpi-mini-card shadow-sm border-start border-4 border-success">
                <div class="text-muted small fw-semibold text-uppercase">Penjualan Cash (Tunai)</div>
                <h4 class="fw-bold text-success mb-0 mt-1">Rp <?= number_format($data['total_cash'] ?? 0, 0, ',', '.'); ?></h4>
                <small class="text-success"><i class="fas fa-money-bill-wave me-1"></i> Uang di Kasir</small>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="kpi-mini-card shadow-sm border-start border-4 border-info">
                <div class="text-muted small fw-semibold text-uppercase">Penjualan QRIS (Midtrans)</div>
                <h4 class="fw-bold text-info mb-0 mt-1">Rp <?= number_format($data['total_qris'] ?? 0, 0, ',', '.'); ?></h4>
                <small class="text-info"><i class="fas fa-qrcode me-1"></i> Midtrans Gateway</small>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="kpi-mini-card shadow-sm border-start border-4 border-secondary">
                <div class="text-muted small fw-semibold text-uppercase">Porsi QRIS / Midtrans</div>
                <?php 
                    $omsetTotal = $data['total_omset'] ?? 0;
                    $persenQris = $omsetTotal > 0 ? round((($data['total_qris'] ?? 0) / $omsetTotal) * 100, 1) : 0;
                ?>
                <h4 class="fw-bold text-dark mb-0 mt-1"><?= $persenQris; ?>%</h4>
                <small class="text-muted">Adopsi Midtrans Gateway</small>
            </div>
        </div>
    </div>

    <!-- FILTER BAR TANGGAL & METODE BAYAR -->
    <div class="card card-laporan shadow-sm bg-white mb-4">
        <div class="card-body p-3">
            <form action="<?= BASEURL; ?>/penjualan/laporan" method="GET" id="form-filter-laporan" class="row g-2 align-items-end">
                <div class="col-md-3 col-sm-6">
                    <label class="form-label small fw-bold text-dark mb-1">
                        <i class="far fa-calendar-alt text-primary me-1"></i> Dari Tanggal
                    </label>
                    <input type="date" name="tgl_mulai" id="filter_tgl_mulai" class="form-control" 
                           value="<?= htmlspecialchars($data['tgl_mulai'] ?? ''); ?>">
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label small fw-bold text-dark mb-1">
                        <i class="far fa-calendar-check text-primary me-1"></i> Sampai Tanggal
                    </label>
                    <input type="date" name="tgl_selesai" id="filter_tgl_selesai" class="form-control" 
                           value="<?= htmlspecialchars($data['tgl_selesai'] ?? ''); ?>">
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-bold text-dark mb-1">
                        <i class="fas fa-credit-card text-primary me-1"></i> Metode Bayar
                    </label>
                    <select name="metode" id="filter_metode" class="form-select">
                        <option value="">Semua Metode</option>
                        <option value="Cash" <?= ($data['metode'] ?? '') === 'Cash' ? 'selected' : ''; ?>>Cash (Tunai)</option>
                        <option value="QRIS" <?= in_array($data['metode'] ?? '', ['QRIS', 'Midtrans']) ? 'selected' : ''; ?>>QRIS (Midtrans Gateway)</option>
                    </select>
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-bold text-dark mb-1">
                        <i class="fas fa-search text-primary me-1"></i> Cari Keyword
                    </label>
                    <div class="search-wrapper-laporan">
                        <i class="fas fa-search"></i>
                        <input type="text" name="keyword" id="keyword" class="form-control shadow-none" 
                               placeholder="Nota / barang..." value="<?= htmlspecialchars($data['keyword'] ?? ''); ?>" autocomplete="off">
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 d-flex gap-1">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <a href="<?= BASEURL; ?>/penjualan/laporan" class="btn btn-outline-secondary px-3" title="Reset Filter">
                        <i class="fas fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- KARTU TABEL LAPORAN -->
    <div class="card card-laporan shadow-sm bg-white mb-4">
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-center" style="width: 45px;">No</th>
                        <th scope="col" style="width: 170px;">No. Nota</th>
                        <th scope="col" style="width: 150px;">Waktu Transaksi</th>
                        <th scope="col" class="text-center" style="width: 130px;">Metode</th>
                        <th scope="col" style="width: 290px;">Barang Terjual</th>
                        <th scope="col" class="text-end" style="width: 160px;">Total Belanja</th>
                        <th scope="col" class="text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <!-- Target manipulasi live search & filter JS -->
                <tbody id="tabel-laporan">
                    <?php 
                    $no = 1;
                    if(empty($data['laporan'])) :
                    ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-receipt fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                Tidak ada transaksi yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach($data['laporan'] as $row) : ?>
                            <?php 
                                $is_cash = empty($row['metode_pembayaran']) || $row['metode_pembayaran'] === 'Tunai' || stripos($row['metode_pembayaran'], 'cash') !== false;
                            ?>
                            <tr>
                                <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                                <td>
                                    <span class="badge-nota">
                                        <i class="fas fa-receipt text-secondary"></i>
                                        <?= htmlspecialchars($row['no_faktur'] ?? $row['no_nota']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        <i class="far fa-calendar me-1 text-muted"></i><?= date('d M Y', strtotime($row['tanggal'] ?? 'now')); ?>
                                    </div>
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i><?= date('H:i', strtotime($row['tanggal'] ?? 'now')); ?> WIB
                                    </small>
                                </td>
                                <td class="text-center">
                                    <?php if ($is_cash): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill fw-semibold">
                                            <i class="fas fa-money-bill-wave me-1"></i> Cash
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill fw-semibold">
                                            <i class="fas fa-qrcode me-1"></i> QRIS (Midtrans)
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-dark fw-medium" style="line-height: 1.4;">
                                        <?= !empty($row['daftar_barang']) ? htmlspecialchars($row['daftar_barang']) : '-'; ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-dark fs-6">
                                    Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= BASEURL; ?>/penjualan/cetakStruk/<?= $row['id_penjualan']; ?>" target="_blank" 
                                       class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-semibold shadow-sm">
                                        <i class="fas fa-print me-1"></i> Struk
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script Live Search & Filter URL Dinamis -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const keywordInput    = document.getElementById('keyword');
    const tglMulaiInput   = document.getElementById('filter_tgl_mulai');
    const tglSelesaiInput = document.getElementById('filter_tgl_selesai');
    const metodeSelect    = document.getElementById('filter_metode');
    const tabelLaporan    = document.getElementById('tabel-laporan');
    const btnPdf          = document.getElementById('btn-cetak-pdf');

    function updatePdfUrl() {
        if (!btnPdf) return;
        const kw  = keywordInput ? encodeURIComponent(keywordInput.value) : '';
        const tm  = tglMulaiInput ? encodeURIComponent(tglMulaiInput.value) : '';
        const ts  = tglSelesaiInput ? encodeURIComponent(tglSelesaiInput.value) : '';
        const met = metodeSelect ? encodeURIComponent(metodeSelect.value) : '';

        btnPdf.href = '<?= BASEURL; ?>/penjualan/cetakLaporanPdf?keyword=' + kw + 
                      '&tgl_mulai=' + tm + 
                      '&tgl_selesai=' + ts + 
                      '&metode=' + met;
    }

    function doAjaxSearch() {
        if (!tabelLaporan) return;
        updatePdfUrl();

        const formData = new FormData();
        formData.append('keyword', keywordInput ? keywordInput.value : '');
        formData.append('tgl_mulai', tglMulaiInput ? tglMulaiInput.value : '');
        formData.append('tgl_selesai', tglSelesaiInput ? tglSelesaiInput.value : '');
        formData.append('metode', metodeSelect ? metodeSelect.value : '');

        fetch('<?= BASEURL; ?>/penjualan/cariLaporanAjax', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            tabelLaporan.innerHTML = data;
        })
        .catch(error => console.error('Error Search Laporan:', error));
    }

    if (keywordInput) {
        keywordInput.addEventListener('keyup', doAjaxSearch);
    }
    if (tglMulaiInput) {
        tglMulaiInput.addEventListener('change', doAjaxSearch);
    }
    if (tglSelesaiInput) {
        tglSelesaiInput.addEventListener('change', doAjaxSearch);
    }
    if (metodeSelect) {
        metodeSelect.addEventListener('change', doAjaxSearch);
    }

    updatePdfUrl();
});
</script>