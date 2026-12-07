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
            <div class="kpi-mini-card shadow-sm border-start border-4 border-warning">
                <div class="text-muted small fw-semibold text-uppercase">Penjualan Piutang</div>
                <h4 class="fw-bold text-warning-emphasis mb-0 mt-1">Rp <?= number_format($data['total_piutang'] ?? 0, 0, ',', '.'); ?></h4>
                <small class="text-muted"><i class="fas fa-hand-holding-dollar me-1 text-warning"></i> Kredit / Tempo</small>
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
                        <option value="Piutang" <?= ($data['metode'] ?? '') === 'Piutang' ? 'selected' : ''; ?>>Piutang (Kredit)</option>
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
                        <th scope="col" class="text-center" style="min-width: 190px;">Aksi</th>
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
                                $mLower = strtolower(trim($row['metode_pembayaran'] ?? ''));
                                $is_piutang = (strpos($mLower, 'piutang') !== false || strpos($mLower, 'kredit') !== false || strpos($mLower, 'tempo') !== false);
                                $is_cash = !$is_piutang && (empty($mLower) || $mLower === 'tunai' || strpos($mLower, 'cash') !== false);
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
                                    <?php if ($is_piutang): ?>
                                        <?php
                                            $dpNom = floatval($row['nominal_dp'] ?? 0);
                                            $dpMetRaw = strtolower(trim($row['metode_dp'] ?? ''));
                                            $isDpQris = ($dpNom > 0 && (strpos($dpMetRaw, 'qris') !== false || strpos($dpMetRaw, 'midtrans') !== false || strpos($dpMetRaw, 'transfer') !== false));
                                        ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="fas fa-hand-holding-dollar me-1"></i> Piutang
                                        </span>
                                        <small class="d-block text-muted mt-1" style="font-size: 0.72rem;">
                                            <?php if ($dpNom > 0): ?>
                                                DP: Rp <?= number_format($dpNom, 0, ',', '.'); ?> (<?= $isDpQris ? 'QRIS' : 'Tunai'; ?>)
                                            <?php else: ?>
                                                Tanpa DP
                                            <?php endif; ?>
                                        </small>
                                    <?php elseif ($is_cash): ?>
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
                                <td class="text-center text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 fw-semibold shadow-sm btn-detail-trx me-1" data-id="<?= $row['id_penjualan']; ?>">
                                        <i class="fas fa-eye me-1"></i> Detail & HPP
                                    </button>
                                    <a href="<?= BASEURL; ?>/penjualan/cetakStruk/<?= $row['id_penjualan']; ?>" target="_blank" 
                                       class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-1 fw-semibold shadow-sm">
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

<!-- ================= MODAL DETAIL TRANSAKSI & VERIFIKASI HPP ================= -->
<div class="modal fade" id="modalDetailPenjualan" tabindex="-1" aria-labelledby="modalDetailPenjualanLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="fas fa-receipt fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalDetailPenjualanLabel">Detail Penjualan & Verifikasi HPP</h6>
                        <small class="text-white-50" style="font-size: 0.78rem;">Lacak HPP snapshot yang digunakan saat transaksi dan margin laba kotor riil.</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <!-- Info Header Nota -->
                <div class="bg-white p-3 rounded-3 shadow-sm border mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-3">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Nomor Nota</small>
                            <h5 class="fw-bold text-dark font-monospace mb-0 mt-0.5" id="dt_no_nota">-</h5>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Waktu Transaksi</small>
                            <div class="fw-semibold text-dark" id="dt_waktu">-</div>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Kasir & Pelanggan</small>
                            <div class="fw-semibold text-dark" id="dt_kasir_pelanggan">-</div>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Metode Bayar</small>
                            <div id="dt_metode">-</div>
                        </div>
                    </div>
                </div>

                <!-- 3 KPI Cards: Omset, HPP, Laba Kotor -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-primary">
                            <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">Total Penjualan</span>
                            <h4 class="fw-bold text-primary mb-1 mt-1" id="dt_kpi_omset">Rp 0</h4>
                            <small class="text-muted">Total penerimaan dari pembeli</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-warning">
                            <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">Total HPP Terkunci (Snapshot)</span>
                            <h4 class="fw-bold text-dark mb-1 mt-1" id="dt_kpi_hpp">Rp 0</h4>
                            <small class="text-warning fw-semibold"><i class="fas fa-lock me-1"></i> Dikunci saat transaksi terjadi</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-success">
                            <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">Laba Kotor (Gross Profit)</span>
                            <h4 class="fw-bold text-success mb-1 mt-1" id="dt_kpi_laba">Rp 0</h4>
                            <small class="text-success fw-bold" id="dt_kpi_margin">Margin: 0%</small>
                        </div>
                    </div>
                </div>

                <!-- Penjelasan Garansi Akuntansi HPP Snapshot -->
                <div class="alert alert-light border border-light-subtle rounded-3 py-2 px-3 mb-3 small text-muted d-flex align-items-center gap-2">
                    <i class="fas fa-shield-halved text-success fs-5 flex-shrink-0"></i>
                    <div>
                        <strong>Catatan Akuntansi Perpetual:</strong> Nilai HPP pada setiap baris item di bawah ini telah <strong>dikunci permanen (snapshot)</strong> pada detik transaksi kasir dilakukan. Kenaikan atau penurunan harga saat restock supplier di kemudian hari <u>tidak akan mengubah HPP maupun laba transaksi ini</u>.
                    </div>
                </div>

                <!-- Tabel Detail Barang & HPP -->
                <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                    <div class="card-header bg-white border-0 py-3 px-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-boxes-stacked text-primary me-2"></i>Rincian Item Barang & HPP</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-1 rounded-pill" id="dt_total_items">0 Item</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary small text-uppercase fw-bold">
                                <tr>
                                    <th class="ps-3" style="width: 45px;">No</th>
                                    <th>Nama Barang</th>
                                    <th class="text-center" style="width: 80px;">Qty</th>
                                    <th class="text-end">Harga Jual</th>
                                    <th class="text-end">Subtotal Jual</th>
                                    <th class="text-end text-primary" style="background-color: #f8faff;">HPP Saat Transaksi</th>
                                    <th class="text-end text-primary" style="background-color: #f8faff;">Total HPP</th>
                                    <th class="text-end text-success pe-3">Laba Kotor</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-detail-penjualan">
                                <!-- Data diisi via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-0 py-2 px-4 d-flex justify-content-between align-items-center">
                <span class="small text-muted"><i class="fas fa-check-circle text-success me-1"></i> Data diverifikasi dari sistem pencatatan kasir</span>
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Tutup</button>
            </div>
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

    // ================= MODAL DETAIL PENJUALAN & VERIFIKASI HPP =================
    const modalDetailEl = document.getElementById('modalDetailPenjualan');
    let modalDetailInstance = null;
    if (modalDetailEl && typeof bootstrap !== 'undefined') {
        modalDetailInstance = new bootstrap.Modal(modalDetailEl);
    }

    function formatRupiah(val) {
        let n = Math.round(parseFloat(val) || 0);
        return 'Rp ' + n.toLocaleString('id-ID');
    }

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-detail-trx');
        if (!btn) return;
        e.preventDefault();

        const id = btn.getAttribute('data-id');
        if (!id) return;

        // Reset UI loading state
        document.getElementById('dt_no_nota').textContent = 'Memuat...';
        document.getElementById('dt_waktu').textContent = '-';
        document.getElementById('dt_kasir_pelanggan').textContent = '-';
        document.getElementById('dt_metode').innerHTML = '-';
        document.getElementById('dt_kpi_omset').textContent = 'Rp 0';
        document.getElementById('dt_kpi_hpp').textContent = 'Rp 0';
        document.getElementById('dt_kpi_laba').textContent = 'Rp 0';
        document.getElementById('dt_kpi_margin').textContent = 'Margin: 0%';
        document.getElementById('dt_total_items').textContent = 'Memuat...';

        const tbody = document.getElementById('tbody-detail-penjualan');
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat rincian item & HPP...</td></tr>';

        if (modalDetailInstance) {
            modalDetailInstance.show();
        } else if (modalDetailEl && typeof bootstrap !== 'undefined') {
            modalDetailInstance = new bootstrap.Modal(modalDetailEl);
            modalDetailInstance.show();
        }

        fetch('<?= BASEURL; ?>/penjualan/getDetailAjax/' + id)
            .then(res => res.json())
            .then(res => {
                if (!res.status || !res.data) {
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">' + (res.pesan || 'Gagal memuat detail transaksi') + '</td></tr>';
                    return;
                }

                const p = res.data.penjualan;
                const r = res.data.ringkasan;
                const items = res.data.items || [];

                document.getElementById('dt_no_nota').textContent = p.no_nota || ('TRX-' + p.id_penjualan);
                
                // Format Waktu
                let tglFormatted = p.tanggal;
                try {
                    const d = new Date(p.tanggal);
                    tglFormatted = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) + ' ' +
                                   d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
                } catch(err){}
                document.getElementById('dt_waktu').textContent = tglFormatted;

                const kasir = p.kasir ? ('Kasir: ' + p.kasir) : 'Kasir Utama';
                const cust = p.nama_pelanggan ? (' (' + p.nama_pelanggan + ')') : ' (Umum)';
                document.getElementById('dt_kasir_pelanggan').textContent = kasir + cust;

                const mLower = (p.metode_pembayaran || '').toLowerCase();
                const isPiutang = (mLower.indexOf('piutang') !== -1 || mLower.indexOf('kredit') !== -1 || mLower.indexOf('tempo') !== -1);
                const isCash = !isPiutang && (!p.metode_pembayaran || mLower.indexOf('cash') !== -1 || mLower.indexOf('tunai') !== -1);
                if (isPiutang) {
                    const dpInfo = res.data.dp_info;
                    let dpTxt = 'Tanpa DP';
                    if (dpInfo && parseFloat(dpInfo.jumlah_bayar) > 0) {
                        const isDpQris = (dpInfo.metode_bayar || '').toLowerCase().indexOf('qris') !== -1 || (dpInfo.metode_bayar || '').toLowerCase().indexOf('midtrans') !== -1;
                        dpTxt = 'DP: ' + formatRupiah(dpInfo.jumlah_bayar) + ' (' + (isDpQris ? 'QRIS' : 'Tunai') + ')';
                    }
                    document.getElementById('dt_metode').innerHTML =
                        '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-hand-holding-dollar me-1"></i> Piutang</span>' +
                        '<small class="d-block text-muted mt-1">' + dpTxt + '</small>';
                } else {
                    document.getElementById('dt_metode').innerHTML = isCash 
                        ? '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-money-bill-wave me-1"></i> Cash (Tunai)</span>'
                        : '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-qrcode me-1"></i> ' + (p.metode_pembayaran || 'QRIS') + '</span>';
                }

                // KPI Ringkasan
                document.getElementById('dt_kpi_omset').textContent = formatRupiah(r.total_penjualan);
                document.getElementById('dt_kpi_hpp').textContent = formatRupiah(r.total_hpp);
                document.getElementById('dt_kpi_laba').textContent = formatRupiah(r.total_laba);
                document.getElementById('dt_kpi_margin').textContent = 'Margin Kotor: ' + r.margin_persen + '%';
                document.getElementById('dt_total_items').textContent = items.length + ' Item Barang';

                // Render Baris Barang
                let html = '';
                items.forEach((it, idx) => {
                    const diskonLabel = (it.diskon > 0) ? '<br><small class="text-danger fw-normal">Diskon: -' + formatRupiah(it.diskon) + '</small>' : '';
                    html += `<tr>
                        <td class="ps-3 text-muted fw-bold">${idx + 1}</td>
                        <td>
                            <div class="fw-bold text-dark">${it.nama_barang}</div>
                        </td>
                        <td class="text-center fw-semibold">${it.jumlah}</td>
                        <td class="text-end fw-semibold text-secondary">${formatRupiah(it.harga_satuan)}${diskonLabel}</td>
                        <td class="text-end fw-bold text-dark">${formatRupiah(it.subtotal)}</td>
                        <td class="text-end fw-bold text-primary" style="background-color: #f8faff;">${formatRupiah(it.hpp_snapshot)}</td>
                        <td class="text-end fw-bold text-primary" style="background-color: #f8faff;">${formatRupiah(it.total_hpp)}</td>
                        <td class="text-end fw-bold pe-3 text-success">${formatRupiah(it.laba_kotor)}</td>
                    </tr>`;
                });

                tbody.innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">Terjadi kesalahan saat memuat data.</td></tr>';
            });
    });
});
</script>