<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $data['judul']; ?></title>

    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        html,
        body {
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box;
            background-color: #f8fafc;
        }

        *,
        *:before,
        *:after {
            box-sizing: inherit;
        }

        .bg-sidebar-custom {
            background: #1e293b !important;
            /* Slate Dark Modern */
        }

        .konten-utama-sia {
            padding-top: 70px !important;
        }

        /* Styling Item Sidebar Modern */
        .sidebar-item-link {
            display: flex;
            align-items: center;
            padding: 9px 14px;
            color: #cbd5e1 !important;
            font-size: 0.92rem;
            font-weight: 500;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s ease-in-out;
            margin-bottom: 3px;
        }

        .sidebar-item-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff !important;
            transform: translateX(4px);
        }

        .sidebar-icon-box {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 0.88rem;
            transition: transform 0.2s ease;
        }

        .sidebar-item-link:hover .sidebar-icon-box {
            transform: scale(1.1);
        }

        /* Warna Aksen Ikon per Kategori Modul */
        .icon-dashboard {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
        }

        .icon-pos {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
        }

        .icon-tutupkas {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
        }

        .icon-barang {
            background: rgba(139, 92, 246, 0.15);
            color: #a78bfa;
        }

        .icon-supplier {
            background: rgba(14, 165, 233, 0.15);
            color: #38bdf8;
        }

        .icon-bayar {
            background: rgba(236, 72, 153, 0.15);
            color: #f472b6;
        }

        .icon-stok {
            background: rgba(234, 179, 8, 0.15);
            color: #facc15;
        }

        .icon-laporan {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
        }

        .icon-scan {
            background: rgba(14, 165, 233, 0.2);
            color: #38bdf8;
        }

        .icon-coa {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
        }

        .icon-biaya {
            background: rgba(244, 63, 94, 0.15);
            color: #fb7185;
        }

        .icon-jurnal {
            background: rgba(99, 102, 241, 0.15);
            color: #6366f1;
        }

        .sidebar-section-title {
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 14px 14px 6px 14px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR ATAS (FIXED) -->
    <nav class="navbar navbar-dark bg-sidebar-custom shadow-sm"
        style="position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; width: 100% !important; z-index: 1030 !important;">
        <div class="container-fluid px-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <button class="navbar-toggler border-0 px-0" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarSIA" aria-controls="sidebarSIA">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand ms-2 fw-bold fs-6 d-flex align-items-center mb-0" href="<?= BASEURL; ?>">
                    <i class="fas fa-cube text-primary me-2"></i>SIA Aditya Elektronik
                </a>
            </div>
            <!-- Jam Digital di Header Sejajar SIA Aditya -->
            <div class="d-flex align-items-center">
                <div class="bg-white bg-opacity-10 px-3 py-1 rounded-pill border border-white border-opacity-10 d-flex align-items-center gap-2 text-white">
                    <i class="far fa-clock text-warning"></i>
                    <span id="realtime-clock" class="fw-semibold small">Memuat Waktu...</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- MODERN OFFCANVAS SIDEBAR -->
    <div class="offcanvas offcanvas-start bg-sidebar-custom text-white border-0" tabindex="-1" id="sidebarSIA"
        aria-labelledby="sidebarSIALabel" style="width: 290px; z-index: 1050;">

        <!-- Header Sidebar dengan Brand Card -->
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25 py-3 px-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center shadow-sm"
                    style="width: 38px; height: 38px;">
                    <i class="fas fa-store fs-6"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-white" id="sidebarSIALabel">Aditya Elektronik</h6>
                    <small class="text-success fw-semibold text-uppercase" style="font-size: 0.72rem;">
                        <i class="fas fa-circle fa-2xs me-1"></i><?= $_SESSION['role'] ?? 'Guest'; ?>
                    </small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>

        <!-- Body Menu Sidebar -->
        <div class="offcanvas-body px-3 py-3" style="overflow-y: auto;">

            <!-- Dashboard Menu -->
            <a href="<?= BASEURL; ?>/dashboard" class="sidebar-item-link">
                <span class="sidebar-icon-box icon-dashboard"><i class="fas fa-gauge-high"></i></span>
                Dashboard
            </a>

            <?php $role = $_SESSION['role'] ?? ''; ?>

            <!-- Kategori: Modul Kasir (Hanya untuk Kasir) -->
            <?php if ($role == 'kasir'): ?>
                <div class="sidebar-section-title">Modul Kasir & Penjualan</div>
                <a href="<?= BASEURL; ?>/penjualan" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-pos"><i class="fas fa-cash-register"></i></span>
                    POS / Kasir
                </a>
                <!-- [DINONAKTIFKAN SEMENTARA - SCAN FOTO BARANG (AI)]
                     Hapus tanda komentar pembuka dan penutup di baris ini jika ingin mengaktifkan kembali:
                <a href="<?= BASEURL; ?>/penjualan/scan" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-scan"><i class="fas fa-camera"></i></span>
                    <span>Scan Foto Barang (AI)</span>
                    <span class="badge bg-primary ms-auto" style="font-size:0.65rem;">AI</span>
                </a>
                -->
                <a href="<?= BASEURL; ?>/piutang" class="sidebar-item-link">
                    <span class="sidebar-icon-box" style="background: rgba(14, 165, 233, 0.15); color: #0284c7;"><i class="fas fa-hand-holding-dollar"></i></span>
                    Daftar Piutang Pelanggan
                </a>
                <a href="<?= BASEURL; ?>/penjualan/laporan" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-laporan"><i class="fas fa-file-invoice-dollar"></i></span>
                    Laporan Penjualan
                </a>
                <a href="<?= BASEURL; ?>/tutupkas" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-tutupkas"><i class="fas fa-receipt"></i></span>
                    Tutup Kas (Shift)
                </a>
            <?php endif; ?>


            <!-- Kategori: Inventaris & Pengadaan -->
            <div class="sidebar-section-title">Pembelian & Gudang</div>
            <?php if (in_array($role, ['admin', 'kasir', 'gudang'])): ?>
                <a href="<?= BASEURL; ?>/barang" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-barang"><i class="fas fa-boxes-stacked"></i></span>
                    Katalog Master Barang
                </a>
            <?php endif; ?>

            <?php if ($role == 'gudang'): ?>
                <a href="<?= BASEURL; ?>/jenisbarang" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-barang"
                        style="background: rgba(168, 85, 247, 0.15); color: #a855f7;"><i class="fas fa-tags"></i></span>
                    Jenis Kode Barang
                </a>
            <?php endif; ?>

            <?php if (in_array($role, ['admin', 'gudang'])): ?>
                <a href="<?= BASEURL; ?>/supplier" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-supplier"
                        style="background: rgba(20, 184, 166, 0.15); color: #14b8a6;"><i
                            class="fas fa-truck-loading"></i></span>
                    Katalog Supplier
                </a>
            <?php endif; ?>

            <?php if (in_array($role, ['gudang', 'admin'])): ?>
                <a href="<?= BASEURL; ?>/penerimaan" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-supplier"><i class="fas fa-truck-ramp-box"></i></span>
                    Penerimaan Supplier
                </a>
            <?php endif; ?>

            <?php if ($role == 'admin'): ?>
                <a href="<?= BASEURL; ?>/pembayaran" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-bayar"><i class="fas fa-wallet"></i></span>
                    Pembayaran Supplier
                </a>
            <?php endif; ?>

            <?php if ($role == 'gudang'): ?>
                <a href="<?= BASEURL; ?>/penyesuaian" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-stok"><i class="fas fa-sliders"></i></span>
                    Penyesuaian Stok
                </a>
            <?php endif; ?>

            <!-- Kategori: Akuntansi & Master COA -->
            <?php if ($role == 'admin'): ?>
                <div class="sidebar-section-title">Akuntansi & Keuangan</div>
                <a href="<?= BASEURL; ?>/coa" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-coa"><i class="fas fa-book-journal-whills"></i></span>
                    Chart of Account (COA)
                </a>
                <a href="<?= BASEURL; ?>/saldoawal" class="sidebar-item-link">
                    <span class="sidebar-icon-box" style="background: rgba(99, 102, 241, 0.15); color: #6366f1;"><i
                            class="fas fa-layer-group"></i></span>
                    Saldo Awal Pembantu
                </a>
                <a href="<?= BASEURL; ?>/piutang" class="sidebar-item-link">
                    <span class="sidebar-icon-box" style="background: rgba(14, 165, 233, 0.15); color: #0284c7;"><i
                            class="fas fa-hand-holding-dollar"></i></span>
                    Daftar Piutang Pelanggan
                </a>
                <a href="<?= BASEURL; ?>/biaya" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-biaya"><i class="fas fa-hand-holding-dollar"></i></span>
                    Biaya Operasional
                </a>
                <a href="<?= BASEURL; ?>/jurnal" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-jurnal"><i class="fas fa-scroll"></i></span>
                    Jurnal Umum
                </a>
                <a href="<?= BASEURL; ?>/bukubesar" class="sidebar-item-link">
                    <span class="sidebar-icon-box" style="background: rgba(14, 165, 233, 0.15); color: #0ea5e9;"><i
                            class="fas fa-book-open"></i></span>
                    Buku Besar
                </a>
            <?php endif; ?>

            <!-- Kategori: Laporan Keuangan -->
            <?php if ($role == 'admin'): ?>
                <div class="sidebar-section-title">Laporan Keuangan</div>
                <a href="<?= BASEURL; ?>/penjualan/laporan" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-laporan"><i class="fas fa-file-invoice-dollar"></i></span>
                    Laporan Penjualan
                </a>
                <a href="<?= BASEURL; ?>/laporan" class="sidebar-item-link">
                    <span class="sidebar-icon-box icon-laporan"><i class="fas fa-file-waveform"></i></span>
                    Laba Rugi & Neraca
                </a>
            <?php endif; ?>

            <!-- Tombol Logout -->
            <div class="mt-4 border-top border-secondary border-opacity-25 pt-3">
                <a href="<?= BASEURL; ?>/login/logout" class="sidebar-item-link text-danger">
                    <span class="sidebar-icon-box bg-danger bg-opacity-10 text-danger"><i
                            class="fas fa-sign-out-alt"></i></span>
                    Logout
                </a>
            </div>

        </div>
    </div>

    <!-- Kontainer Pembuka Konten Halaman -->
    <div class="container-fluid px-3 konten-utama-sia mb-5">