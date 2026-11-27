<style>
    .card-master-barang {
        border-radius: 12px;
        border: none;
    }
    .table-modern thead th {
        background-color: #1e293b;
        color: #f8fafc;
        font-weight: 700;
        font-size: 0.95rem; /* Font Header Diperbesar */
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
        padding-top: 9px !important;    /* Jarak vertikal dipadatkan */
        padding-bottom: 9px !important;
        padding-left: 12px;
        padding-right: 12px;
        vertical-align: middle;
        font-size: 1.02rem;             /* Font Isi Tabel Diperbesar */
        border-color: #f1f5f9;
    }
    .search-wrapper-barang {
        position: relative;
    }
    .search-wrapper-barang i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    .search-wrapper-barang input {
        padding-left: 40px;
        border-radius: 10px;
        height: 44px;
        font-size: 0.95rem;
        border: 1px solid #cbd5e1;
    }
    .search-wrapper-barang input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .badge-stok-aman {
        background-color: #dcfce7;
        color: #15803d;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .badge-stok-kritis {
        background-color: #fee2e2;
        color: #dc2626;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .badge-kode-barang {
        background-color: #f1f5f9;
        color: #1e293b;
        font-family: monospace;
        font-size: 0.92rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
    }
</style>

<div class="container mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-boxes-stacked text-primary me-2"></i>Daftar Master Barang
            </h3>
            <small class="text-muted">Kelola katalog produk, HPP moving average, harga jual, dan persediaan toko.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= BASEURL; ?>/barang/cetak" class="btn btn-outline-success rounded-pill px-3 fw-bold shadow-sm" target="_blank">
                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
            </a>
            <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'gudang'])) : ?>
            <a href="<?= BASEURL; ?>/barang/tambah" class="btn btn-primary rounded-pill px-3 fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Barang
            </a>
            <a href="<?= BASEURL; ?>/penerimaan/tambah" class="btn btn-outline-primary rounded-pill px-3 fw-bold shadow-sm" title="Input penerimaan supplier untuk menambah barang baru ke katalog">
                <i class="fas fa-truck-ramp-box me-1"></i> Tambah Barang Melalui Penerimaan Supplier
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- FLASH NOTIFIKASI -->
    <?php if (isset($_SESSION['flash_barang'])) : ?>
        <div class="alert alert-<?= $_SESSION['flash_barang']['type']; ?> alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="fas fa-<?= $_SESSION['flash_barang']['type'] === 'success' ? 'circle-check' : 'circle-exclamation'; ?> fs-5"></i>
            <div><?= $_SESSION['flash_barang']['pesan']; ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_barang']); ?>
    <?php endif; ?>

    <!-- KARTU TABEL UTAMA -->
    <div class="card card-master-barang shadow-sm bg-white mb-4">
        <!-- Live Search Bar -->
        <div class="p-3 border-bottom border-light-subtle">
            <div class="row">
                <div class="col-md-5 col-lg-4">
                    <div class="search-wrapper-barang">
                        <i class="fas fa-search"></i>
                        <input type="text" id="keyword" class="form-control" 
                               placeholder="Cari barcode, kode, atau nama barang..." 
                               autocomplete="off" value="<?= $data['keyword'] ?? ''; ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Master Barang -->
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-center" style="width: 50px;">No</th>
                        <th scope="col" class="text-center" style="width: 75px;">Foto</th>
                        <th scope="col" style="width: 140px;">Kode & Barcode</th>
                        <th scope="col" style="width: 220px;">Nama Barang</th>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'kasir') : ?>
                        <th scope="col" class="text-end" style="width: 140px;">Harga Beli (HPP)</th>
                        <?php endif; ?>
                        <th scope="col" class="text-end" style="width: 130px;">Harga Jual</th>
                        <th scope="col" class="text-center" style="width: 100px;">Stok</th>
                        <th scope="col" class="text-center" style="width: 135px;">Aksi</th>
                    </tr>
                </thead>
                <!-- Target penggantian data tabel oleh Live Search JavaScript -->
                <tbody id="tabel-barang">
                    <?php if (empty($data['barang'])) : ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="fas fa-box-open fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                Data barang tidak ditemukan.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($data['barang'] as $brg) : ?>
                            <?php 
                                $stok = $brg['stok'] ?? 0;
                                $isKritis = ($stok <= 5);
                                $hasFoto = !empty($brg['foto']) && file_exists(__DIR__ . '/../../../public/img/barang/' . $brg['foto']);
                                $fotoUrl = $hasFoto ? (BASEURL . '/img/barang/' . $brg['foto']) : '';
                            ?>
                            <tr>
                                <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                                <td class="text-center">
                                    <?php if ($hasFoto) : ?>
                                        <a href="<?= $fotoUrl; ?>" target="_blank" class="d-inline-block position-relative" title="Klik untuk lihat foto ukuran penuh">
                                            <img src="<?= $fotoUrl; ?>" alt="<?= htmlspecialchars($brg['nama_barang']); ?>" 
                                                 class="rounded-3 border shadow-sm" 
                                                 style="width: 48px; height: 48px; object-fit: cover; background: #f8fafc; transition: transform 0.15s ease;"
                                                 onmouseover="this.style.transform='scale(1.1)'" 
                                                 onmouseout="this.style.transform='scale(1)'">
                                        </a>
                                    <?php else : ?>
                                        <div class="rounded-3 border d-inline-flex align-items-center justify-content-center bg-light text-secondary opacity-50" 
                                             style="width: 48px; height: 48px;" title="Belum ada foto">
                                            <i class="fas fa-image fa-lg"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-kode-barang px-2.5 py-1 rounded">
                                        <?= !empty($brg['kode_barang']) ? $brg['kode_barang'] : '-'; ?>
                                    </span>
                                    <?php if (!empty($brg['barcode'])) : ?>
                                        <div class="mt-1 small text-muted d-flex align-items-center gap-1" title="Barcode: <?= htmlspecialchars($brg['barcode']); ?>">
                                            <i class="fas fa-barcode text-primary"></i>
                                            <span class="font-monospace fw-semibold text-dark" style="font-size:0.82rem;"><?= htmlspecialchars($brg['barcode']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark fs-6"><?= htmlspecialchars($brg['nama_barang']); ?></span>
                                </td>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'kasir') : ?>
                                <td class="text-end">
                                    <a href="javascript:void(0)" class="text-decoration-none text-dark fw-bold btn-histori-hpp" 
                                       data-id="<?= $brg['id_barang']; ?>" title="Klik untuk lihat detail histori HPP">
                                        Rp <?= number_format($brg['harga_beli'] ?? 0, 0, ',', '.'); ?>
                                        <i class="fas fa-chart-line text-primary ms-1" style="font-size:0.8rem;"></i>
                                    </a>
                                </td>
                                <?php endif; ?>
                                <td class="text-end text-primary fw-bold">
                                    Rp <?= number_format($brg['harga_jual'] ?? 0, 0, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill px-3 py-1 <?= $isKritis ? 'badge-stok-kritis' : 'badge-stok-aman'; ?>">
                                        <?= $stok; ?> Unit
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'kasir') : ?>
                                        <button type="button" class="btn btn-sm btn-outline-info rounded-2 px-2 py-1 btn-histori-hpp" 
                                                data-id="<?= $brg['id_barang']; ?>" 
                                                title="Histori Pembelian & Tracking HPP">
                                            <i class="fas fa-clock-rotate-left fs-6"></i>
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?= BASEURL; ?>/barang/ubah/<?= $brg['id_barang']; ?>" 
                                           class="btn btn-sm btn-outline-warning rounded-2 px-2 py-1" title="Ubah Data / Foto">
                                            <i class="fas fa-pen-to-square fs-6"></i>
                                        </a>
                                        <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'gudang'])) : ?>
                                        <a href="<?= BASEURL; ?>/barang/hapus/<?= $brg['id_barang']; ?>" 
                                           class="btn btn-sm btn-outline-danger rounded-2 px-2 py-1" 
                                           onclick="return confirm('Yakin ingin menghapus data barang ini?');" title="Hapus Data">
                                            <i class="fas fa-trash-can fs-6"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL HISTORI PEMBELIAN & TRACKING HPP ================= -->
<div class="modal fade" id="modalHistoriHpp" tabindex="-1" aria-labelledby="modalHistoriHppLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="fas fa-chart-line fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalHistoriHppLabel">Histori Pembelian & Pelacakan HPP Barang</h6>
                        <small class="text-white-50" style="font-size: 0.78rem;">Pantau riwayat harga beli supplier, harga sebelumnya, dan tren HPP rata-rata.</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <!-- Info Header Barang -->
                <div class="bg-white p-3 rounded-3 shadow-sm border mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold" style="letter-spacing: 0.5px;">Barang Terpilih</span>
                            <h5 class="fw-bold text-dark mb-0 mt-1" id="hpp_nama_barang">-</h5>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-light text-dark border px-2.5 py-1.5 font-monospace" id="hpp_kode_barang">KODE: -</span>
                            <span class="badge bg-light text-dark border px-2.5 py-1.5 font-monospace" id="hpp_barcode">BARCODE: -</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2.5 py-1.5 fw-bold" id="hpp_stok">STOK: -</span>
                        </div>
                    </div>
                </div>

                <!-- 4 KPI Cards -->
                <div class="row g-3 mb-3">
                    <!-- 1. HPP Master Aktif -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-primary">
                            <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">HPP Master Aktif</span>
                            <h4 class="fw-bold text-dark mb-1 mt-1" id="hpp_kpi_master">Rp 0</h4>
                            <small class="text-primary fw-medium"><i class="fas fa-tag me-1"></i> Moving average saat ini (kasir)</small>
                        </div>
                    </div>
                    <!-- 2. Harga Pembelian Terakhir -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-info">
                            <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">Harga Beli Terakhir</span>
                            <h4 class="fw-bold text-info mb-1 mt-1" id="hpp_kpi_terakhir">-</h4>
                            <small class="text-muted"><i class="fas fa-truck-ramp-box me-1 text-info"></i> Faktur restock terbaru</small>
                        </div>
                    </div>
                    <!-- 3. Harga Beli Sebelumnya & Tren -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-warning">
                            <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">Harga Sebelumnya</span>
                            <h4 class="fw-bold text-secondary mb-1 mt-1" id="hpp_kpi_sebelumnya">-</h4>
                            <div id="hpp_kpi_tren" class="small fw-semibold text-muted">-</div>
                        </div>
                    </div>
                    <!-- 4. Rata-Rata HPP Kumulatif -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-success">
                            <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">Rata-Rata HPP Kumulatif</span>
                            <h4 class="fw-bold text-success mb-1 mt-1" id="hpp_kpi_rata">Rp 0</h4>
                            <small class="text-muted" id="hpp_kpi_total_unit"><i class="fas fa-calculator me-1 text-success"></i> Rata-rata seluruh unit masuk</small>
                        </div>
                    </div>
                </div>

                <!-- Tabel Riwayat Pembelian -->
                <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                    <div class="card-header bg-white border-0 py-3 px-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-history text-primary me-2"></i>Daftar Riwayat Faktur Masuk</h6>
                        <span class="badge bg-secondary rounded-pill px-3 py-1" id="hpp_total_transaksi">0 Transaksi</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="table-hpp-histori">
                            <thead class="table-light text-secondary small text-uppercase fw-bold">
                                <tr>
                                    <th class="ps-3" style="width: 45px;">No</th>
                                    <th>Tanggal Masuk</th>
                                    <th>No. Faktur</th>
                                    <th>Supplier</th>
                                    <th class="text-center">Qty Masuk</th>
                                    <th class="text-end">Harga Beli (HPP)</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center pe-3">Tren vs Sebelumnya</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-histori-hpp">
                                <!-- Data diisi via AJAX -->
                            </tbody>
                        </table>
                    </div>
                    <div id="hpp-empty-state" class="p-4 text-center text-muted d-none">
                        <i class="fas fa-inbox fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                        <h6 class="fw-bold text-dark mb-1">Belum Ada Riwayat Penerimaan Supplier</h6>
                        <small class="text-muted">Barang ini belum pernah dicatat dalam transaksi penerimaan barang dari supplier. HPP saat ini mengacu pada input data awal master barang.</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-0 py-2 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputKeyword = document.getElementById('keyword');
    const tbodyBarang = document.getElementById('tabel-barang');

    if (inputKeyword && tbodyBarang) {
        inputKeyword.oninput = function () {
            const query = this.value.trim();

            fetch('<?= BASEURL; ?>/barang/liveCari/' + encodeURIComponent(query))
                .then(response => response.text())
                .then(html => {
                    tbodyBarang.innerHTML = html;
                })
                .catch(err => console.error('Error Live Search:', err));
        };
    }

    // Format angka ribuan Indonesia
    function formatRupiah(val) {
        if (val === undefined || val === null || val === '') return '0';
        let n = Math.round(parseFloat(val) || 0);
        return n.toLocaleString('id-ID');
    }

    // Modal Histori HPP Instance
    let modalHistoriHppEl = document.getElementById('modalHistoriHpp');
    let modalHistoriHppInstance = null;
    if (modalHistoriHppEl && typeof bootstrap !== 'undefined') {
        modalHistoriHppInstance = new bootstrap.Modal(modalHistoriHppEl);
    }

    // Event delegation klik tombol histori HPP
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-histori-hpp');
        if (!btn) return;
        
        e.preventDefault();
        const id = btn.getAttribute('data-id');
        if (!id) return;

        // Reset isi modal ke state loading
        document.getElementById('hpp_nama_barang').textContent = 'Memuat data...';
        document.getElementById('hpp_kode_barang').textContent = 'KODE: -';
        document.getElementById('hpp_barcode').textContent = 'BARCODE: -';
        document.getElementById('hpp_stok').textContent = 'STOK: -';
        document.getElementById('hpp_kpi_master').textContent = '...';
        document.getElementById('hpp_kpi_terakhir').textContent = '...';
        document.getElementById('hpp_kpi_sebelumnya').textContent = '...';
        document.getElementById('hpp_kpi_tren').innerHTML = '...';
        document.getElementById('hpp_kpi_rata').textContent = '...';
        document.getElementById('hpp_kpi_total_unit').innerHTML = '<i class="fas fa-calculator me-1 text-success"></i> Menghitung...';
        document.getElementById('hpp_total_transaksi').textContent = 'Memuat...';

        const tbody = document.getElementById('tbody-histori-hpp');
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat histori pembelian...</td></tr>';
        document.getElementById('hpp-empty-state').classList.add('d-none');
        document.getElementById('table-hpp-histori').classList.remove('d-none');

        if (modalHistoriHppInstance) {
            modalHistoriHppInstance.show();
        } else if (modalHistoriHppEl && typeof bootstrap !== 'undefined') {
            modalHistoriHppInstance = new bootstrap.Modal(modalHistoriHppEl);
            modalHistoriHppInstance.show();
        }

        // Fetch data AJAX
        fetch('<?= BASEURL; ?>/barang/getHistoriHpp/' + id)
            .then(res => res.json())
            .then(res => {
                if (!res.status || !res.data) {
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">' + (res.pesan || 'Gagal memuat histori') + '</td></tr>';
                    return;
                }

                const data = res.data;
                const b = data.barang;
                const r = data.ringkasan;
                const list = data.riwayat || [];

                // Isi Info Header
                document.getElementById('hpp_nama_barang').textContent = b.nama_barang;
                document.getElementById('hpp_kode_barang').textContent = 'KODE: ' + (b.kode_barang || '-');
                document.getElementById('hpp_barcode').textContent = 'BARCODE: ' + (b.barcode || '-');
                document.getElementById('hpp_stok').textContent = 'STOK: ' + b.stok + ' Unit';

                // Isi KPI Cards
                document.getElementById('hpp_kpi_master').textContent = 'Rp ' + formatRupiah(r.harga_master);
                
                if (r.harga_terakhir !== null && r.harga_terakhir !== undefined) {
                    document.getElementById('hpp_kpi_terakhir').textContent = 'Rp ' + formatRupiah(r.harga_terakhir);
                } else {
                    document.getElementById('hpp_kpi_terakhir').textContent = 'Rp ' + formatRupiah(r.harga_master);
                }

                if (r.harga_sebelumnya !== null && r.harga_sebelumnya !== undefined) {
                    document.getElementById('hpp_kpi_sebelumnya').textContent = 'Rp ' + formatRupiah(r.harga_sebelumnya);
                    let badgeTren = '';
                    if (r.status_tren_terakhir === 'naik') {
                        badgeTren = `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25"><i class="fas fa-arrow-trend-up me-1"></i>Naik Rp ${formatRupiah(r.selisih_terakhir)} (+${r.persen_terakhir}%)</span>`;
                    } else if (r.status_tren_terakhir === 'turun') {
                        badgeTren = `<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><i class="fas fa-arrow-trend-down me-1"></i>Turun Rp ${formatRupiah(Math.abs(r.selisih_terakhir))} (-${Math.abs(r.persen_terakhir)}%)</span>`;
                    } else {
                        badgeTren = `<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25"><i class="fas fa-equals me-1"></i>Sama (Stabil)</span>`;
                    }
                    document.getElementById('hpp_kpi_tren').innerHTML = badgeTren;
                } else {
                    document.getElementById('hpp_kpi_sebelumnya').textContent = '-';
                    document.getElementById('hpp_kpi_tren').innerHTML = '<span class="text-muted small">Belum ada pembanding</span>';
                }

                document.getElementById('hpp_kpi_rata').textContent = 'Rp ' + formatRupiah(r.harga_rata_rata);
                document.getElementById('hpp_kpi_total_unit').innerHTML = `<i class="fas fa-calculator me-1 text-success"></i> Dari total ${formatRupiah(r.total_qty)} unit masuk`;
                document.getElementById('hpp_total_transaksi').textContent = list.length + ' Transaksi';

                // Render Tabel Riwayat
                if (list.length === 0) {
                    document.getElementById('table-hpp-histori').classList.add('d-none');
                    document.getElementById('hpp-empty-state').classList.remove('d-none');
                } else {
                    document.getElementById('table-hpp-histori').classList.remove('d-none');
                    document.getElementById('hpp-empty-state').classList.add('d-none');

                    let rowsHtml = '';
                    list.forEach((item, idx) => {
                        let tgl = new Date(item.tanggal);
                        let tglFormat = ('0' + tgl.getDate()).slice(-2) + '/' + ('0' + (tgl.getMonth() + 1)).slice(-2) + '/' + tgl.getFullYear();

                        let badgePerubahan = '<span class="badge bg-light text-secondary border">Pembelian Pertama</span>';
                        if (item.is_saldo_awal) {
                            badgePerubahan = '<span class="badge bg-secondary bg-opacity-10 text-secondary border">Stok Awal Master</span>';
                        } else if (item.status_tren === 'naik') {
                            badgePerubahan = `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25"><i class="fas fa-arrow-up me-1"></i>+Rp ${formatRupiah(item.selisih)} (+${item.persen}%)</span>`;
                        } else if (item.status_tren === 'turun') {
                            badgePerubahan = `<span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><i class="fas fa-arrow-down me-1"></i>-Rp ${formatRupiah(Math.abs(item.selisih))} (-${Math.abs(item.persen)}%)</span>`;
                        } else if (item.status_tren === 'tetap') {
                            badgePerubahan = `<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25"><i class="fas fa-equals me-1"></i>Sama</span>`;
                        }

                        let badgeFaktur = item.is_saldo_awal
                            ? `<span class="badge bg-secondary bg-opacity-10 text-secondary border font-monospace">${item.no_faktur}</span>`
                            : `<span class="badge bg-light text-dark border font-monospace">${item.no_faktur}</span>`;

                        let badgeSupplier = item.is_saldo_awal
                            ? `<span class="badge bg-secondary bg-opacity-10 text-secondary border"><i class="fas fa-warehouse me-1"></i>${item.nama_supplier}</span>`
                            : `<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25"><i class="fas fa-building me-1"></i>${item.nama_supplier}</span>`;

                        rowsHtml += `
                            <tr>
                                <td class="ps-3 text-muted fw-bold">${idx + 1}</td>
                                <td class="fw-semibold text-dark"><i class="far fa-calendar-check me-1.5 text-primary"></i>${tglFormat}</td>
                                <td>${badgeFaktur}</td>
                                <td>${badgeSupplier}</td>
                                <td class="text-center fw-bold text-dark">${formatRupiah(item.jumlah)} Unit</td>
                                <td class="text-end fw-bold text-primary">Rp ${formatRupiah(item.harga_beli)}</td>
                                <td class="text-end fw-bold text-dark">Rp ${formatRupiah(item.subtotal)}</td>
                                <td class="text-center pe-3">${badgePerubahan}</td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = rowsHtml;
                }
            })
            .catch(err => {
                console.error('Error fetching HPP history:', err);
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">Terjadi kesalahan saat memuat data riwayat.</td></tr>';
            });
    });
});
</script>