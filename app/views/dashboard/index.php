<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .metric-card {
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .metric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08) !important;
    }

    .icon-shape {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .badge-soft-danger {
        background-color: #fee2e2;
        color: #dc2626;
    }

    .badge-soft-warning {
        background-color: #fef3c7;
        color: #b45309;
    }

    .quick-menu-card {
        border-radius: 14px;
        transition: all 0.25s ease;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        display: block;
        background: #ffffff;
    }

    .quick-menu-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08) !important;
        border-color: #cbd5e1;
    }

    .quick-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
</style>

<div class="container-fluid px-3 mt-3">
    <?php $role = $_SESSION['role'] ?? ''; ?>

    <?php if ($role === 'kasir'): ?>
        <!-- HEADER HERO: KASIR WELCOME BANNER -->
        <div class="p-4 mb-4 text-white shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3"
            style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border-radius: 16px;">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-white bg-opacity-20 px-2.5 py-1 rounded-pill small fw-semibold text-white">
                        <i class="fas fa-cash-register me-1"></i> Modul Kasir & POS
                    </span>
                    <h4 class="fw-bold mb-0 text-white">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Kasir'); ?> 👋
                    </h4>
                </div>
                <p class="text-white-50 mb-0 small">
                    Selamat bertugas! Pantau transaksi harian, operasikan mesin kasir, dan kelola aktivitas shift kasir Anda
                    di sini.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="<?= BASEURL; ?>/penjualan"
                    class="btn btn-warning text-dark fw-bold rounded-pill px-3 py-2 shadow-sm">
                    <i class="fas fa-cart-shopping me-1"></i> Buka Kasir (POS)
                </a>
            </div>
        </div>
<?php elseif ($role === 'gudang'): ?>
    <!-- HEADER HERO: GUDANG WELCOME BANNER -->
    <div class="p-4 mb-4 text-white shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3"
        style="background: linear-gradient(135deg, #3730a3 0%, #1e1b4b 100%); border-radius: 16px;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-white bg-opacity-20 px-2.5 py-1 rounded-pill small fw-semibold text-white">
                    <i class="fas fa-boxes-stacked me-1"></i> Modul Pengadaan & Inventaris Gudang
                </span>
                <h4 class="fw-bold mb-0 text-white">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Staf Gudang'); ?>
                    📦</h4>
            </div>
            <p class="text-white-50 mb-0 small">
                Monitoring persediaan fisik toko, alarm stok kritis, dan pencatatan penerimaan barang masuk dari supplier.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="<?= BASEURL; ?>/penerimaan" class="btn btn-primary fw-bold rounded-pill px-3 py-2 shadow-sm">
                <i class="fas fa-truck-ramp-box me-1"></i> Input Penerimaan
            </a>
        </div>
    </div>
<?php endif; ?>

    <!-- ZONA 1: FINANCIAL KPI CARDS -->
    <div class="row g-3 mb-4">
        <?php if ($role == 'kasir'): ?>
            <!-- Card Kasir 1: Omzet Hari Ini -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/penjualan/laporan" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-primary border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Omzet Hari Ini</span>
                                <h4 class="fw-bold text-dark mt-2 mb-1">
                                    Rp <?= number_format($data['omset_hari_ini'], 0, ',', '.'); ?>
                                </h4>
                                <small class="text-primary fw-medium"><i class="fas fa-money-bill-wave me-1"></i> Total
                                    penerimaan shift</small>
                            </div>
                            <div class="icon-shape bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-cash-register"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card Kasir 2: Transaksi Hari Ini -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/penjualan/laporan" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-success border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Transaksi Hari Ini</span>
                                <h4 class="fw-bold text-success mt-2 mb-1">
                                    <?= $data['total_transaksi']; ?> <span class="fs-6 fw-normal text-muted">Nota</span>
                                </h4>
                                <small class="text-success fw-medium"><i class="fas fa-receipt me-1"></i> Struk berhasil
                                    dicatat</small>
                            </div>
                            <div class="icon-shape bg-success bg-opacity-10 text-success">
                                <i class="fas fa-receipt"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card Kasir 3: Produk Terjual Hari Ini -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/penjualan/laporan" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-info border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Produk Terjual</span>
                                <h4 class="fw-bold text-info mt-2 mb-1">
                                    <?= $data['total_item_hari_ini']; ?> <span class="fs-6 fw-normal text-muted">Pcs</span>
                                </h4>
                                <small class="text-muted"><i class="fas fa-boxes-stacked me-1 text-info"></i> Unit barang
                                    keluar toko</small>
                            </div>
                            <div class="icon-shape bg-info bg-opacity-10 text-info">
                                <i class="fas fa-box-open"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card Kasir 4: Status Shift / Tutup Kas -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/tutupkas" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-warning border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Tutup Kas (Shift)</span>
                                <div class="mt-2 mb-1">
                                    <?php if (!empty($data['status_tutup_kas'])): ?>
                                        <span class="badge bg-success rounded-pill px-2.5 py-1.5 fw-bold"
                                            style="font-size: 0.8rem;">
                                            <i class="fas fa-check-circle me-1"></i>Sudah Tutup Kas
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1.5 fw-bold"
                                            style="font-size: 0.8rem;">
                                            <i class="fas fa-clock me-1"></i>Shift Sedang Aktif
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted"><i class="fas fa-arrow-right me-1 text-warning"></i> Rekap laci
                                    kas harian</small>
                            </div>
                            <div class="icon-shape bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-vault"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php elseif ($role == 'gudang'): ?>
            <?php
            $statG = $data['stat_gudang'] ?? [
                'total_jenis' => 0,
                'total_fisik_stok' => 0,
                'total_stok_habis' => 0,
                'total_stok_kritis' => 0,
                'total_supplier' => 0
            ];
            $totalRestock = $statG['total_stok_habis'] + $statG['total_stok_kritis'];
            ?>
            <!-- Card Gudang 1: Total Item Katalog -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/barang" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-primary border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Item Master Katalog</span>
                                <h4 class="fw-bold text-dark mt-2 mb-1">
                                    <?= $statG['total_jenis']; ?> <span class="fs-6 fw-normal text-muted">Produk</span>
                                </h4>
                                <small class="text-primary fw-medium"><i class="fas fa-boxes-stacked me-1"></i> Terdaftar di
                                    katalog</small>
                            </div>
                            <div class="icon-shape bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-boxes-stacked"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card Gudang 2: Total Fisik Stok Gudang -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/barang" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-success border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Total Stok Fisik</span>
                                <h4 class="fw-bold text-success mt-2 mb-1">
                                    <?= number_format($statG['total_fisik_stok'], 0, ',', '.'); ?> <span
                                        class="fs-6 fw-normal text-muted">Pcs</span>
                                </h4>
                                <small class="text-success fw-medium"><i class="fas fa-warehouse me-1"></i> Kuantitas fisik
                                    toko</small>
                            </div>
                            <div class="icon-shape bg-success bg-opacity-10 text-success">
                                <i class="fas fa-warehouse"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card Gudang 3: Perlu Restock / Kritis & Habis -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/barang" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-danger border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Perlu Restock</span>
                                <h4 class="fw-bold text-danger mt-2 mb-1">
                                    <?= $totalRestock; ?> <span class="fs-6 fw-normal text-muted">Item</span>
                                </h4>
                                <small class="text-danger fw-medium">
                                    <i class="fas fa-triangle-exclamation me-1"></i> <?= $statG['total_stok_habis']; ?>
                                    Habis, <?= $statG['total_stok_kritis']; ?> Menipis
                                </small>
                            </div>
                            <div class="icon-shape bg-danger bg-opacity-10 text-danger">
                                <i class="fas fa-triangle-exclamation"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card Gudang 4: Mitra Supplier -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/supplier" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-info border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Mitra Supplier</span>
                                <h4 class="fw-bold text-info mt-2 mb-1">
                                    <?= $statG['total_supplier']; ?> <span class="fs-6 fw-normal text-muted">Vendor</span>
                                </h4>
                                <small class="text-muted"><i class="fas fa-truck-loading me-1 text-info"></i> Distributor
                                    terdaftar</small>
                            </div>
                            <div class="icon-shape bg-info bg-opacity-10 text-info">
                                <i class="fas fa-truck-fast"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php else: ?>
            <!-- Card 1: Omset Hari Ini -> Laporan Penjualan (ADMIN) -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/penjualan/laporan" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-primary border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Omset Hari Ini</span>
                                <h4 class="fw-bold text-dark mt-2 mb-1">
                                    Rp <?= number_format($data['omset_hari_ini'], 0, ',', '.'); ?>
                                </h4>
                                <small class="text-muted"><i class="fas fa-receipt me-1 text-primary"></i>
                                    <?= $data['total_transaksi']; ?> Transaksi Kasir</small>
                            </div>
                            <div class="icon-shape bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-cash-register"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 2: Laba Kotor Hari Ini -> Laporan Laba Rugi -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/laporan" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-success border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Laba Kotor Hari Ini</span>
                                <h4 class="fw-bold text-success mt-2 mb-1">
                                    Rp <?= number_format($data['laba_hari_ini'], 0, ',', '.'); ?>
                                </h4>
                                <small class="text-success"><i class="fas fa-chart-line me-1"></i> HPP Moving Avg</small>
                            </div>
                            <div class="icon-shape bg-success bg-opacity-10 text-success">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 3: Total Hutang Supplier -> Menu Pembayaran Supplier -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/pembayaran" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-warning border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Hutang Supplier</span>
                                <h4 class="fw-bold text-warning mt-2 mb-1">
                                    Rp <?= number_format($data['total_hutang'], 0, ',', '.'); ?>
                                </h4>
                                <small class="text-muted"><i class="fas fa-clock me-1 text-warning"></i> Kewajiban Belum
                                    Lunas</small>
                            </div>
                            <div class="icon-shape bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Card 4: Alarm Stok Kritis -> Katalog Master Barang -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= BASEURL; ?>/barang" class="text-decoration-none">
                    <div class="card metric-card shadow-sm h-100 p-3 bg-white border-start border-danger border-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-secondary small text-uppercase fw-bold"
                                    style="letter-spacing: 0.5px;">Perlu Restock</span>
                                <h4 class="fw-bold text-danger mt-2 mb-1">
                                    <?= count($data['stok_tipis']); ?> Item Barang
                                </h4>
                                <small class="text-danger"><i class="fas fa-triangle-exclamation me-1"></i> Batas Kritis
                                    &le; 5 Unit</small>
                            </div>
                            <div class="icon-shape bg-danger bg-opacity-10 text-danger">
                                <i class="fas fa-triangle-exclamation"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($role === 'kasir'): ?>
        <!-- ZONA MENU CEPAT KASIR -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <span class="badge bg-warning bg-opacity-15 text-warning p-2 rounded-3">
                                <i class="fas fa-bolt fs-6"></i>
                            </span>
                            Menu Cepat Kasir
                        </h5>
                        <small class="text-muted">Akses kilat ke modul kerja operasional harian kasir</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="row g-3">
                    <!-- 1. Buka Kasir POS -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/penjualan" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-primary text-white shadow-sm">
                                    <i class="fas fa-cash-register"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark d-flex align-items-center gap-1">
                                        Transaksi Baru (POS)
                                        <span class="badge bg-primary text-white" style="font-size: 0.65rem;">Utama</span>
                                    </div>
                                    <small class="text-muted">Buka mesin kasir & input nota</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- 2. Daftar Piutang Pelanggan -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/piutang" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-info text-white shadow-sm">
                                    <i class="fas fa-hand-holding-dollar"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark d-flex align-items-center gap-1">
                                        Daftar Piutang
                                        <span class="badge bg-info text-white" style="font-size: 0.65rem;">Tempo</span>
                                    </div>
                                    <small class="text-muted">Cek & tagih piutang pelanggan</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- [DINONAKTIFKAN SEMENTARA - SCAN FOTO BARANG (AI)]
                         Hapus tanda komentar pembuka dan penutup jika ingin mengaktifkan kembali, 
                         serta ubah class kolom lain dari col-lg-4 kembali menjadi col-lg-3:
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/penjualan/scan" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-info text-white shadow-sm">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark d-flex align-items-center gap-1">
                                        Scan Foto Barang
                                        <span class="badge bg-info text-white" style="font-size: 0.65rem;">AI</span>
                                    </div>
                                    <small class="text-muted">Cari otomatis via foto/kamera</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    -->

                    <!-- 3. Riwayat Penjualan & Cetak Struk -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/penjualan/laporan" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-success text-white shadow-sm">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Riwayat & Struk</div>
                                    <small class="text-muted">Cari nota & reprint cetak struk</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- 4. Tutup Kas Shift -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/tutupkas" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-warning text-dark shadow-sm">
                                    <i class="fas fa-vault"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Tutup Kas (Shift)</div>
                                    <small class="text-muted">Rekap setoran & uang fisik laci</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ZONA RIWAYAT AKTIVITAS TERAKHIR (KASIR) -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden;">
            <div
                class="card-header bg-white border-bottom border-light-subtle py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="p-2 rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex">
                        <i class="fas fa-clock-rotate-left fs-6"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold text-dark mb-0">Riwayat Aktivitas Terakhir Kasir</h5>
                        <small class="text-muted">Daftar transaksi penjualan terbaru yang diproses di sistem</small>
                    </div>
                </div>
                <a href="<?= BASEURL; ?>/penjualan/laporan"
                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                    <i class="fas fa-list me-1"></i> Lihat Semua Penjualan
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($data['transaksi_terakhir'])): ?>
                    <div class="text-center text-muted py-5 px-3">
                        <div class="icon-shape bg-light text-secondary rounded-circle mx-auto mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-receipt fs-3"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Belum Ada Transaksi Kasir</h6>
                        <p class="text-muted small mb-3">Klik tombol di bawah untuk melayani transaksi kasir pertama.</p>
                        <a href="<?= BASEURL; ?>/penjualan" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="fas fa-plus me-1"></i> Buka Kasir Sekarang
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-secondary"
                                style="font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                <tr>
                                    <th scope="col" class="text-center ps-4" style="width: 50px;">NO</th>
                                    <th scope="col" style="width: 180px;">NO. NOTA</th>
                                    <th scope="col" style="width: 150px;">WAKTU</th>
                                    <th scope="col">ITEM BARANG DIBELI</th>
                                    <th scope="col" class="text-center" style="width: 130px;">METODE</th>
                                    <th scope="col" class="text-end" style="width: 150px;">TOTAL BAYAR</th>
                                    <th scope="col" class="text-center pe-4" style="width: 120px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($data['transaksi_terakhir'] as $trx): ?>
                                    <?php
                                    $metode = strtolower(trim($trx['metode_pembayaran'] ?? 'tunai'));
                                    $is_tunai = ($metode === 'tunai' || strpos($metode, 'cash') !== false);
                                    ?>
                                    <tr>
                                        <td class="text-center ps-4 fw-semibold text-muted"><?= $no++; ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace px-2 py-1 fw-bold">
                                                <i
                                                    class="fas fa-file-invoice text-primary me-1"></i><?= htmlspecialchars($trx['no_nota']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-dark small fw-semibold">
                                                <?= date('d M Y', strtotime($trx['tanggal'])); ?>
                                            </div>
                                            <small class="text-muted" style="font-size: 0.78rem;">
                                                <i class="far fa-clock me-1"></i><?= date('H:i', strtotime($trx['tanggal'])); ?> WIB
                                            </small>
                                        </td>
                                        <td>
                                            <div class="text-dark fw-medium" style="font-size: 0.88rem; max-width: 380px;">
                                                <?= htmlspecialchars($trx['ringkasan_barang'] ?: 'Barang Penjualan'); ?>
                                            </div>
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                <?= $trx['total_item']; ?> jenis barang
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($is_tunai): ?>
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1 font-monospace">
                                                    <i class="fas fa-money-bill-wave me-1"></i>Tunai
                                                </span>
                                            <?php else: ?>
                                                <span
                                                    class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2.5 py-1 font-monospace">
                                                    <i class="fas fa-qrcode me-1"></i>QRIS
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end fw-bold text-primary font-monospace fs-6">
                                            Rp <?= number_format($trx['total_harga'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-center pe-4">
                                            <a href="<?= BASEURL; ?>/penjualan/cetakStruk/<?= $trx['id_penjualan']; ?>"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold shadow-sm"
                                                title="Cetak Ulang Struk">
                                                <i class="fas fa-print me-1"></i> Struk
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($role === 'gudang'): ?>
        <!-- ZONA MENU CEPAT GUDANG -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <span class="badge bg-primary bg-opacity-15 text-primary p-2 rounded-3">
                                <i class="fas fa-bolt fs-6"></i>
                            </span>
                            Menu Cepat Gudang & Pengadaan
                        </h5>
                        <small class="text-muted">Akses kilat ke modul kerja operasional inventaris toko</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="row g-3">
                    <!-- 1. Input Penerimaan Supplier -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/penerimaan" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-primary text-white shadow-sm">
                                    <i class="fas fa-truck-ramp-box"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark d-flex align-items-center gap-1">
                                        Penerimaan Supplier
                                        <span class="badge bg-primary text-white" style="font-size: 0.65rem;">Masuk</span>
                                    </div>
                                    <small class="text-muted">Catat nota & tambah stok</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- 2. Katalog Master Barang -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/barang" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-success text-white shadow-sm">
                                    <i class="fas fa-boxes-stacked"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Katalog Master Barang</div>
                                    <small class="text-muted">Kelola stok fisik & harga beli</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- 3. Jenis Kode Barang -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/jenisbarang" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box text-white shadow-sm" style="background:#7c3aed;">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Jenis Kode Barang</div>
                                    <small class="text-muted">Kelola prefix barcode & kategori</small>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- 4. Katalog Supplier -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="<?= BASEURL; ?>/supplier" class="quick-menu-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="quick-icon-box bg-info text-white shadow-sm">
                                    <i class="fas fa-truck-fast"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">Katalog Supplier</div>
                                    <small class="text-muted">Daftar vendor & kontak pemasok</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ZONA OPERASIONAL GUDANG (2 KOLOM: BARANG MASUK + ALARM STOK KRITIS) -->
        <div class="row g-4 mb-4">
            <!-- Kolom Kiri: Riwayat Barang Masuk dari Supplier (8 Kolom) -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; overflow: hidden;">
                    <div
                        class="card-header bg-white border-bottom border-light-subtle py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="p-2 rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex">
                                <i class="fas fa-truck-ramp-box fs-6"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold text-dark mb-0">Barang Masuk Terakhir dari Supplier</h5>
                                <small class="text-muted">Daftar faktur penerimaan stok barang terbaru</small>
                            </div>
                        </div>
                        <a href="<?= BASEURL; ?>/penerimaan"
                            class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="fas fa-list me-1"></i> Semua Penerimaan
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($data['penerimaan_terakhir'])): ?>
                            <div class="text-center text-muted py-5 px-3">
                                <div class="icon-shape bg-light text-secondary rounded-circle mx-auto mb-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fas fa-truck-loading fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Riwayat Penerimaan</h6>
                                <p class="text-muted small mb-3">Klik tombol di bawah untuk mencatat barang masuk dari supplier.
                                </p>
                                <a href="<?= BASEURL; ?>/penerimaan"
                                    class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                                    <i class="fas fa-plus me-1"></i> Input Penerimaan Barang
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light text-secondary"
                                        style="font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <tr>
                                            <th scope="col" class="text-center ps-4" style="width: 50px;">NO</th>
                                            <th scope="col" style="width: 150px;">NO. FAKTUR</th>
                                            <th scope="col" style="width: 120px;">TANGGAL</th>
                                            <th scope="col">SUPPLIER & RINGKASAN BARANG</th>
                                            <th scope="col" class="text-end" style="width: 140px;">TOTAL NILAI</th>
                                            <th scope="col" class="text-center pe-4" style="width: 110px;">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($data['penerimaan_terakhir'] as $p): ?>
                                            <?php
                                            $is_lunas = (strtolower($p['status_bayar'] ?? '') === 'lunas');
                                            ?>
                                            <tr>
                                                <td class="text-center ps-4 fw-semibold text-muted"><?= $no++; ?></td>
                                                <td>
                                                    <span class="badge bg-light text-dark border font-monospace px-2 py-1 fw-bold">
                                                        <i
                                                            class="fas fa-file-invoice me-1 text-primary"></i><?= htmlspecialchars($p['no_faktur'] ?: 'Tanpa Faktur'); ?>
                                                    </span>
                                                </td>
                                                <td class="text-dark small fw-medium">
                                                    <?= date('d/m/Y', strtotime($p['tanggal'])); ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($p['nama_supplier']); ?>
                                                    </div>
                                                    <small class="text-muted d-block text-truncate" style="max-width: 320px;">
                                                        <i
                                                            class="fas fa-box-open me-1 text-secondary"></i><?= htmlspecialchars($p['items_summary'] ?: 'Item barang'); ?>
                                                    </small>
                                                </td>
                                                <td class="text-end fw-bold text-primary font-monospace fs-6">
                                                    Rp <?= number_format($p['total_biaya'], 0, ',', '.'); ?>
                                                </td>
                                                <td class="text-center pe-4">
                                                    <span
                                                        class="badge <?= $is_lunas ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25'; ?> rounded-pill px-2.5 py-1 font-monospace"
                                                        style="font-size:0.75rem;">
                                                        <?= htmlspecialchars($p['status_bayar'] ?: 'Belum Lunas'); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Alarm Stok Kritis (4 Kolom) -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                    <div
                        class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="p-2 rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex">
                                <i class="fas fa-triangle-exclamation fs-6"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Alarm Stok Kritis</h6>
                                <small class="text-muted">Perlu restock segera</small>
                            </div>
                        </div>
                        <a href="<?= BASEURL; ?>/barang"
                            class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 fw-semibold small">
                            Semua
                        </a>
                    </div>
                    <div class="card-body px-4 py-2">
                        <div class="d-flex flex-column gap-2 mt-2">
                            <?php if (empty($data['stok_tipis'])): ?>
                                <div class="text-center text-muted py-5">
                                    <i class="fas fa-circle-check fs-2 mb-2 text-success opacity-75"></i>
                                    <p class="small mb-0">Semua stok barang aman 👍</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($data['stok_tipis'] as $brg): ?>
                                    <?php
                                    $stok = $brg['stok'] ?? 0;
                                    $is_habis = ($stok <= 0);
                                    ?>
                                    <div
                                        class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light border border-light-subtle">
                                        <div>
                                            <div class="fw-bold text-dark mb-1 small"><?= htmlspecialchars($brg['nama_barang']); ?>
                                            </div>
                                            <span
                                                class="badge <?= $is_habis ? 'badge-soft-danger' : 'badge-soft-warning'; ?> rounded-pill px-2.5 py-1 small fw-semibold">
                                                <?= $is_habis ? 'Stok Habis (0 pcs)' : "Sisa: {$stok} pcs"; ?>
                                            </span>
                                        </div>
                                        <a href="<?= BASEURL; ?>/penerimaan"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                            <i class="fas fa-plus me-1"></i> Restock
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 text-center py-3">
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Batas stok kritis sistem: &le; 5
                            unit</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- ZONA 1.5: DAFTAR TAGIHAN JATUH TEMPO & MENDEKATI TEMPO (ADMIN ONLY) -->
    <?php if ($role == 'admin'): ?>
        <?php
        $tagihan_warning = $data['jatuh_tempo_warning'] ?? [];
        $total_nominal_warning = 0;
        foreach ($tagihan_warning as $tw) {
            $total_nominal_warning += $tw['sisa_tagihan'];
        }
        $total_items_warning = count($tagihan_warning);
        ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                    <div
                        class="card-header bg-white border-bottom border-light-subtle py-2.5 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div
                                class="icon-shape <?= !empty($tagihan_warning) ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success'; ?> rounded-3"
                                style="width: 38px; height: 38px; font-size: 1rem;">
                                <i
                                    class="fas <?= !empty($tagihan_warning) ? 'fa-calendar-xmark' : 'fa-calendar-check'; ?>"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="fw-bold text-dark mb-0">Tagihan Jatuh Tempo & Mendekati Tempo</h6>
                                    <?php if (!empty($tagihan_warning)): ?>
                                        <span
                                            class="badge bg-danger rounded-pill px-2.5 py-0.5 small" style="font-size: 0.75rem;"><?= $total_items_warning; ?>
                                            Faktur Perlu Perhatian</span>
                                    <?php else: ?>
                                        <span class="badge bg-success rounded-pill px-2.5 py-0.5 small" style="font-size: 0.75rem;">Aman</span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted" style="font-size: 0.78rem;">Faktur supplier belum lunas yang telah lewat atau akan jatuh tempo dalam 14 hari.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <?php if (!empty($tagihan_warning)): ?>
                                <div class="text-end d-none d-md-block">
                                    <small class="text-muted d-block" style="font-size: 0.72rem;">Total Tagihan Kritis:</small>
                                    <span class="fw-bold text-danger fs-6">Rp
                                        <?= number_format($total_nominal_warning, 0, ',', '.'); ?></span>
                                </div>
                            <?php endif; ?>
                            <a href="<?= BASEURL; ?>/pembayaran"
                                class="btn btn-primary rounded-pill px-3 py-1.5 fw-semibold shadow-sm small" style="font-size: 0.82rem;">
                                <i class="fas fa-wallet me-1"></i> Kelola di Menu Pembayaran
                            </a>
                        </div>
                    </div>

                    <?php if (empty($tagihan_warning)): ?>
                        <div class="card-body p-4 text-center text-muted">
                            <i class="fas fa-check-circle fs-2 text-success opacity-75 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark mb-1">Semua Tagihan Supplier Terkendali</h6>
                            <small class="text-muted">Tidak ada tagihan supplier yang lewat jatuh tempo atau mendekati batas
                                waktu
                                dalam 14 hari ini.</small>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tableTagihanTempo">
                                <thead class="table-light text-secondary"
                                    style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <tr>
                                        <th scope="col" class="text-center ps-4 py-2" style="width: 45px;">No</th>
                                        <th scope="col" class="py-2">Supplier</th>
                                        <th scope="col" class="py-2">Jatuh Tempo</th>
                                        <th scope="col" class="text-end py-2">Sisa Tagihan</th>
                                        <th scope="col" class="text-center pe-4 py-2" style="width: 110px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($tagihan_warning as $row): ?>
                                        <?php
                                        $sisa_hari = intval($row['sisa_hari_tempo']);
                                        $is_overdue = $sisa_hari < 0;
                                        ?>
                                        <tr class="tempo-row <?= $is_overdue ? 'bg-danger bg-opacity-10' : ''; ?>">
                                            <td class="text-center ps-4 fw-bold text-muted py-2" style="font-size: 0.85rem;"><?= $no++; ?></td>
                                            <td class="py-2">
                                                <div class="fw-bold text-dark lh-sm" style="font-size: 0.88rem;"><?= htmlspecialchars($row['nama_supplier']); ?></div>
                                                <?php if (!empty($row['no_telp_supplier'])): ?>
                                                    <small class="text-muted d-block" style="font-size: 0.74rem;">
                                                        <i class="fas fa-phone-alt me-1 text-success"></i><?= htmlspecialchars($row['no_telp_supplier']); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td class="fw-bold py-2 <?= $is_overdue ? 'text-danger' : 'text-dark'; ?>" style="font-size: 0.88rem;">
                                                <?= date('d/m/Y', strtotime($row['jatuh_tempo'])); ?>
                                                <?php if ($is_overdue): ?>
                                                    <span class="badge rounded-circle bg-danger p-0 ms-1 d-inline-flex align-items-center justify-content-center shadow-sm"
                                                          style="width: 10px; height: 10px; cursor: pointer; vertical-align: middle;" 
                                                          data-bs-toggle="tooltip" data-bs-placement="top" 
                                                          title="<?= abs($sisa_hari); ?> hari"
                                                          onclick="alert('Telat <?= abs($sisa_hari); ?> hari')">
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end fw-bold text-danger py-2" style="font-size: 0.9rem;">
                                                Rp <?= number_format($row['sisa_tagihan'], 0, ',', '.'); ?>
                                            </td>
                                            <td class="text-center pe-4 py-2">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold btn-modal-bayar-tempo shadow-sm"
                                                        data-id="<?= $row['id_referensi'] ?? $row['id_penerimaan']; ?>"
                                                        data-sumber="<?= $row['sumber'] ?? 'penerimaan'; ?>"
                                                        data-faktur="<?= htmlspecialchars($row['no_faktur']) ?: ('FAK-' . ($row['id_referensi'] ?? $row['id_penerimaan'])); ?>"
                                                        data-supplier="<?= htmlspecialchars($row['nama_supplier']); ?>"
                                                        data-sisa="<?= round(floatval($row['sisa_tagihan'])); ?>"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalBayarSupplierDashboard"
                                                        style="font-size: 0.8rem;">
                                                    <i class="fas fa-hand-holding-dollar me-1"></i> Bayar
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINASI PER 5 BARIS -->
                        <div class="card-footer bg-white border-top border-light-subtle py-2 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <small class="text-muted" id="tempoPageInfo" style="font-size: 0.78rem;">
                                Menampilkan 1-5 dari <?= $total_items_warning; ?> tagihan
                            </small>
                            <nav aria-label="Navigasi Halaman Tagihan">
                                <ul class="pagination pagination-sm mb-0 gap-1" id="tempoPagination">
                                    <!-- Diisi oleh JavaScript -->
                                </ul>
                            </nav>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- ZONA 1.6: INSIGHT PERTUMBUHAN BISNIS (ADMIN ONLY) -->
    <?php if ($role == 'admin' && isset($data['pertumbuhan_bisnis'])): ?>
        <?php
        $pertumbuhan = $data['pertumbuhan_bisnis'];

        $omsetBulanIni = $pertumbuhan['bulan_ini']['omset'];
        $labaBulanIni = $pertumbuhan['bulan_ini']['laba'];

        $omsetTrend = $pertumbuhan['pertumbuhan']['omset'];
        $labaTrend = $pertumbuhan['pertumbuhan']['laba'];

        $omsetTrendClass = $omsetTrend >= 0 ? 'text-success' : 'text-danger';
        $omsetTrendIcon = $omsetTrend >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down';

        $labaTrendClass = $labaTrend >= 0 ? 'text-success' : 'text-danger';
        $labaTrendIcon = $labaTrend >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down';
        ?>
        <div class="row g-3 mb-4">
            <!-- Insight Pertumbuhan Omset -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0">Total Omset (Bulan Ini)</h6>
                            <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle"
                                style="width: 40px; height: 40px;">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold text-dark mb-2">Rp <?= number_format($omsetBulanIni, 0, ',', '.'); ?></h3>
                        <p class="mb-0 small text-muted">
                            <span class="<?= $omsetTrendClass ?> fw-bold me-1">
                                <i class="fas <?= $omsetTrendIcon ?>"></i> <?= abs($omsetTrend); ?>%
                            </span>
                            vs Bulan Lalu
                        </p>
                    </div>
                </div>
            </div>

            <!-- Insight Pertumbuhan Laba -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0">Total Laba Kotor (Bulan Ini)</h6>
                            <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle"
                                style="width: 40px; height: 40px;">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                        </div>
                        <h3 class="fw-bold text-dark mb-2">Rp <?= number_format($labaBulanIni, 0, ',', '.'); ?></h3>
                        <p class="mb-0 small text-muted">
                            <span class="<?= $labaTrendClass ?> fw-bold me-1">
                                <i class="fas <?= $labaTrendIcon ?>"></i> <?= abs($labaTrend); ?>%
                            </span>
                            vs Bulan Lalu
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- ZONA 2: GRAFIK & WIDGET (ADMIN ONLY) -->
    <?php if ($role == 'admin'): ?>
        <div class="row g-4 mb-4">
            <!-- 1. Grafik Penjualan (Tren Omset & Laba) -->
            <div class="col-xl-7 col-lg-12">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                    <div
                        class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">📈 Tren Omset & Laba</h6>
                            <small class="text-muted" id="chartSubtitle">Perbandingan harian pendapatan dan laba kotor toko (30 hari terakhir)</small>
                        </div>
                        <!-- Filter Switcher Bulanan & Tahunan -->
                        <div class="btn-group btn-group-sm rounded-pill p-1 bg-light border" role="group">
                            <button type="button" class="btn btn-sm rounded-pill fw-semibold bg-white text-primary shadow-sm active" 
                                    id="btnFilterBulanan" onclick="setChartMode('bulanan')">
                                <i class="fas fa-calendar-day me-1"></i> Bulanan
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill fw-semibold text-secondary" 
                                    id="btnFilterTahunan" onclick="setChartMode('tahunan')">
                                <i class="fas fa-calendar-alt me-1"></i> Tahunan
                            </button>
                        </div>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div style="height: 330px; position: relative;">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Barang Paling Banyak Terjual (Mingguan & Bulanan - Bentuk List/Tabel) -->
            <div class="col-xl-5 col-lg-12">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                    <div
                        class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="p-2 rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex">
                                <i class="fas fa-trophy fs-6"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Barang Terlaris</h6>
                                <small class="text-muted">Top 5 produk paling banyak terjual</small>
                            </div>
                        </div>
                        <!-- Tab switcher Mingguan / Bulanan -->
                        <ul class="nav nav-pills small" id="topSellingTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active rounded-pill px-3 py-1 fw-semibold" id="tab-mingguan-btn" 
                                        data-bs-toggle="pill" data-bs-target="#tab-mingguan" type="button" role="tab" style="font-size: 0.8rem;">
                                    Mingguan
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill px-3 py-1 fw-semibold" id="tab-bulanan-btn" 
                                        data-bs-toggle="pill" data-bs-target="#tab-bulanan" type="button" role="tab" style="font-size: 0.8rem;">
                                    Bulanan
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body px-4 py-2">
                        <div class="tab-content" id="topSellingTabContent">
                            <!-- TAB MINGGUAN (7 HARI TERAKHIR) -->
                            <div class="tab-pane fade show active" id="tab-mingguan" role="tabpanel">
                                <?php if (empty($data['top_barang_mingguan'])): ?>
                                    <div class="text-center text-muted py-5">
                                        <i class="fas fa-box-open fs-2 mb-2 text-secondary opacity-50"></i>
                                        <p class="small mb-0">Belum ada barang terjual dalam 7 hari terakhir.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <tbody>
                                                <?php foreach ($data['top_barang_mingguan'] as $idx => $brg): ?>
                                                    <?php
                                                    $rank = $idx + 1;
                                                    $badgeStyle = ($rank == 1) ? 'background: #fef08a; color: #854d0e; border: 1px solid #fde047;' : 
                                                                  (($rank == 2) ? 'background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;' : 
                                                                  (($rank == 3) ? 'background: #ffedd5; color: #9a3412; border: 1px solid #fed7aa;' : 
                                                                  'background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0;'));
                                                    ?>
                                                    <tr>
                                                        <td style="width: 38px;" class="ps-0 py-2.5">
                                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" 
                                                                  style="width: 28px; height: 28px; font-size: 0.78rem; <?= $badgeStyle; ?>">
                                                                <?= $rank; ?>
                                                            </span>
                                                        </td>
                                                        <td class="py-2.5">
                                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= htmlspecialchars($brg['nama_barang']); ?></div>
                                                            <small class="text-muted">Total: Rp <?= number_format($brg['total_nominal'], 0, ',', '.'); ?></small>
                                                        </td>
                                                        <td class="text-end pe-0 py-2.5">
                                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1 fw-bold">
                                                                <?= number_format($brg['total_qty'], 0, ',', '.'); ?> pcs
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- TAB BULANAN (30 HARI TERAKHIR) -->
                            <div class="tab-pane fade" id="tab-bulanan" role="tabpanel">
                                <?php if (empty($data['top_barang_bulanan'])): ?>
                                    <div class="text-center text-muted py-5">
                                        <i class="fas fa-box-open fs-2 mb-2 text-secondary opacity-50"></i>
                                        <p class="small mb-0">Belum ada barang terjual dalam 30 hari terakhir.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <tbody>
                                                <?php foreach ($data['top_barang_bulanan'] as $idx => $brg): ?>
                                                    <?php
                                                    $rank = $idx + 1;
                                                    $badgeStyle = ($rank == 1) ? 'background: #fef08a; color: #854d0e; border: 1px solid #fde047;' : 
                                                                  (($rank == 2) ? 'background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;' : 
                                                                  (($rank == 3) ? 'background: #ffedd5; color: #9a3412; border: 1px solid #fed7aa;' : 
                                                                  'background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0;'));
                                                    ?>
                                                    <tr>
                                                        <td style="width: 38px;" class="ps-0 py-2.5">
                                                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" 
                                                                  style="width: 28px; height: 28px; font-size: 0.78rem; <?= $badgeStyle; ?>">
                                                                <?= $rank; ?>
                                                            </span>
                                                        </td>
                                                        <td class="py-2.5">
                                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= htmlspecialchars($brg['nama_barang']); ?></div>
                                                            <small class="text-muted">Total: Rp <?= number_format($brg['total_nominal'], 0, ',', '.'); ?></small>
                                                        </td>
                                                        <td class="text-end pe-0 py-2.5">
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold">
                                                                <?= number_format($brg['total_qty'], 0, ',', '.'); ?> pcs
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 text-center py-2 text-muted" style="font-size: 0.78rem;">
                        Peringkat berdasarkan kuantitas fisik (pcs) produk yang terjual
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ================= MODAL POP-UP BAYAR SUPPLIER (LANGSUNG DARI DASHBOARD) ================= -->
<div class="modal fade" id="modalBayarSupplierDashboard" tabindex="-1" aria-labelledby="modalBayarSupplierDashboardLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <form action="<?= BASEURL; ?>/pembayaran/simpan" method="post" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white py-3 px-4">
                    <h6 class="modal-title fw-bold mb-0" id="modalBayarSupplierDashboardLabel">
                        <i class="fas fa-hand-holding-dollar me-2 text-warning"></i>Input Pembayaran Tagihan Supplier
                    </h6>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_penerimaan" id="tempo_modal_id_penerimaan">
                    <input type="hidden" name="sumber" id="tempo_modal_sumber" value="penerimaan">
                    <input type="hidden" name="redirect" value="dashboard">
                    
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Faktur & Supplier</label>
                            <input type="text" class="form-control form-control-sm fw-bold bg-light" id="tempo_modal_faktur_supplier" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Sisa Tagihan Belum Lunas</label>
                            <input type="text" class="form-control form-control-sm fw-bold text-danger bg-light" id="tempo_modal_sisa_tampil" readonly disabled>
                        </div>
                    </div>

                    <hr class="my-3 border-light-subtle">

                    <div class="mb-3">
                        <label for="tempo_tanggal_bayar" class="form-label small fw-bold text-dark mb-1">Tanggal Bayar *</label>
                        <input type="date" class="form-control rounded-3" name="tanggal_bayar" id="tempo_tanggal_bayar" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="tempo_modal_jumlah_bayar" class="form-label small fw-bold text-dark mb-1">Nominal Pembayaran (Rp) *</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold bg-light text-muted">Rp</span>
                            <input type="text" class="form-control fw-bold text-primary fs-5 rounded-end" name="jumlah_bayar" id="tempo_modal_jumlah_bayar" placeholder="0" autocomplete="off" required>
                        </div>
                        <div class="form-text text-muted" style="font-size: 0.78rem;">Ketik nominal tanpa .00 (otomatis berformat titik ribuan).</div>
                    </div>

                    <div class="mb-3">
                        <label for="tempo_metode_bayar" class="form-label small fw-bold text-dark mb-1">Metode Pembayaran</label>
                        <select class="form-select rounded-3" name="metode_bayar" id="tempo_metode_bayar" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Tunai / Cash">Tunai / Cash</option>
                            <option value="Giro / Cek">Giro / Cek</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tempo_bukti_bayar" class="form-label small fw-bold text-dark mb-1">Bukti Transfer / Nota Bayar (Opsional)</label>
                        <input type="file" class="form-control rounded-3" name="bukti_bayar" id="tempo_bukti_bayar" accept="image/*">
                    </div>

                    <div class="mb-0">
                        <label for="tempo_keterangan" class="form-label small fw-bold text-dark mb-1">Keterangan / Catatan</label>
                        <textarea class="form-control rounded-3" name="keterangan" id="tempo_keterangan" rows="2" placeholder="Contoh: Cicilan / Pelunasan via transfer BCA"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2.5 px-4 border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3 btn-sm fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow-sm">
                        <i class="fas fa-check me-1"></i> Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DATA & SCRIPT CHART.JS (BULANAN & TAHUNAN) -->
<script>
    const rawBulanan = <?= json_encode($data['grafik_bulanan'] ?? []); ?>;
    const rawTahunan = <?= json_encode($data['grafik_tahunan'] ?? []); ?>;

    const chartDataBulanan = {
        labels: rawBulanan.length > 0 ? rawBulanan.map(item => item.label || item.tanggal) : ['Belum ada data'],
        omset: rawBulanan.length > 0 ? rawBulanan.map(item => parseFloat(item.omset) || 0) : [0],
        laba: rawBulanan.length > 0 ? rawBulanan.map(item => parseFloat(item.laba) || 0) : [0]
    };

    const chartDataTahunan = {
        labels: rawTahunan.length > 0 ? rawTahunan.map(item => item.label || item.periode) : ['Belum ada data'],
        omset: rawTahunan.length > 0 ? rawTahunan.map(item => parseFloat(item.omset) || 0) : [0],
        laba: rawTahunan.length > 0 ? rawTahunan.map(item => parseFloat(item.laba) || 0) : [0]
    };

    let salesChartInstance = null;

    function renderSalesChart(mode) {
        const chartEl = document.getElementById('salesChart');
        if (!chartEl) return;

        const activeData = (mode === 'tahunan') ? chartDataTahunan : chartDataBulanan;
        const ctx = chartEl.getContext('2d');

        if (salesChartInstance) {
            salesChartInstance.destroy();
        }

        salesChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: activeData.labels,
                datasets: [
                    {
                        label: 'Omset Penjualan (Rp)',
                        data: activeData.omset,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.08)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#2563eb',
                        fill: true,
                        tension: 0.35
                    },
                    {
                        label: 'Laba Kotor (Rp)',
                        data: activeData.laba,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.05)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#16a34a',
                        fill: true,
                        tension: 0.35
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { weight: '600' }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += 'Rp ' + Number(context.parsed.y).toLocaleString('id-ID');
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            borderDash: [4, 4],
                            color: '#f1f5f9'
                        },
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    function setChartMode(mode) {
        const btnBulanan = document.getElementById('btnFilterBulanan');
        const btnTahunan = document.getElementById('btnFilterTahunan');
        const subtitle = document.getElementById('chartSubtitle');

        if (mode === 'tahunan') {
            if (btnBulanan) {
                btnBulanan.classList.remove('bg-white', 'text-primary', 'shadow-sm', 'active');
                btnBulanan.classList.add('text-secondary');
            }
            if (btnTahunan) {
                btnTahunan.classList.add('bg-white', 'text-primary', 'shadow-sm', 'active');
                btnTahunan.classList.remove('text-secondary');
            }
            if (subtitle) {
                subtitle.textContent = 'Perbandingan bulanan pendapatan dan laba kotor toko (12 bulan terakhir)';
            }
            renderSalesChart('tahunan');
        } else {
            if (btnTahunan) {
                btnTahunan.classList.remove('bg-white', 'text-primary', 'shadow-sm', 'active');
                btnTahunan.classList.add('text-secondary');
            }
            if (btnBulanan) {
                btnBulanan.classList.add('bg-white', 'text-primary', 'shadow-sm', 'active');
                btnBulanan.classList.remove('text-secondary');
            }
            if (subtitle) {
                subtitle.textContent = 'Perbandingan harian pendapatan dan laba kotor toko (30 hari terakhir)';
            }
            renderSalesChart('bulanan');
        }
    }

    // ---------------------------------------------------------------------
    // PAGINASI TABEL TAGIHAN JATUH TEMPO (5 BARIS PER HALAMAN)
    // ---------------------------------------------------------------------
    const tempoPageSize = 5;
    let currentTempoPage = 1;

    function getTempoRows() {
        return document.querySelectorAll('#tableTagihanTempo .tempo-row');
    }

    function showTempoPage(page) {
        const rows = getTempoRows();
        const totalRows = rows.length;
        if (totalRows === 0) return;

        const totalPages = Math.ceil(totalRows / tempoPageSize);
        if (page < 1) page = 1;
        if (page > totalPages) page = totalPages;
        currentTempoPage = page;

        const start = (currentTempoPage - 1) * tempoPageSize;
        const end = start + tempoPageSize;

        rows.forEach((row, idx) => {
            row.style.display = (idx >= start && idx < end) ? '' : 'none';
        });

        const infoEl = document.getElementById('tempoPageInfo');
        if (infoEl) {
            const actualStart = start + 1;
            const actualEnd = Math.min(end, totalRows);
            infoEl.textContent = `Menampilkan ${actualStart}-${actualEnd} dari ${totalRows} tagihan`;
        }

        renderTempoPagination(totalPages);
    }

    function renderTempoPagination(totalPages) {
        const ul = document.getElementById('tempoPagination');
        if (!ul) return;

        if (totalPages <= 1) {
            ul.innerHTML = '';
            return;
        }

        let html = '';

        // Tombol Sebelumnya
        html += `<li class="page-item ${currentTempoPage === 1 ? 'disabled' : ''}">
            <button type="button" class="page-link rounded-pill px-2.5 py-0.5" onclick="showTempoPage(${currentTempoPage - 1})" aria-label="Previous" style="font-size: 0.75rem;">
                <i class="fas fa-chevron-left"></i>
            </button>
        </li>`;

        for (let i = 1; i <= totalPages; i++) {
            const activeClass = (i === currentTempoPage) ? 'active' : '';
            html += `<li class="page-item ${activeClass}">
                <button type="button" class="page-link rounded-pill px-2.5 py-0.5 fw-bold" onclick="showTempoPage(${i})" style="font-size: 0.78rem;">
                    ${i}
                </button>
            </li>`;
        }

        // Tombol Selanjutnya
        html += `<li class="page-item ${currentTempoPage === totalPages ? 'disabled' : ''}">
            <button type="button" class="page-link rounded-pill px-2.5 py-0.5" onclick="showTempoPage(${currentTempoPage + 1})" aria-label="Next" style="font-size: 0.75rem;">
                <i class="fas fa-chevron-right"></i>
            </button>
        </li>`;

        ul.innerHTML = html;
    }

    // ---------------------------------------------------------------------
    // MODAL BAYAR LANGSUNG DARI DASHBOARD
    // ---------------------------------------------------------------------
    function formatRibuanTempo(val) {
        if (val === undefined || val === null || val === '') return '';
        var str = val.toString().trim();
        if (/^\d+\.\d+$/.test(str)) {
            str = Math.round(parseFloat(str)).toString();
        }
        var clean = str.replace(/[^0-9]/g, '');
        if (!clean) return '';
        return clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    document.addEventListener("DOMContentLoaded", function () {
        // Render Chart Default
        renderSalesChart('bulanan');

        // Inisialisasi Paginasi Tabel Tempo
        showTempoPage(1);

        // Auto-format ribuan saat mengetik nominal bayar
        const inputBayarTempo = document.getElementById('tempo_modal_jumlah_bayar');
        if (inputBayarTempo) {
            inputBayarTempo.addEventListener('input', function() {
                this.value = formatRibuanTempo(this.value);
            });
        }

        // Listener klik tombol "Bayar" di tabel tempo
        document.querySelectorAll('.btn-modal-bayar-tempo').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const sumber = this.getAttribute('data-sumber') || 'penerimaan';
                const faktur = this.getAttribute('data-faktur');
                const supplier = this.getAttribute('data-supplier');
                const sisaRaw = this.getAttribute('data-sisa');
                const sisa = Math.round(parseFloat(sisaRaw) || 0);

                const idField = document.getElementById('tempo_modal_id_penerimaan');
                const sumberField = document.getElementById('tempo_modal_sumber');
                const fakturSupplierField = document.getElementById('tempo_modal_faktur_supplier');
                const sisaField = document.getElementById('tempo_modal_sisa_tampil');
                const inputBayar = document.getElementById('tempo_modal_jumlah_bayar');

                if (idField) idField.value = id;
                if (sumberField) sumberField.value = sumber;
                if (fakturSupplierField) fakturSupplierField.value = faktur + ' - ' + supplier;
                if (sisaField) sisaField.value = 'Rp ' + formatRibuanTempo(sisa);
                if (inputBayar) inputBayar.value = '';
            });
        });
    });
</script>