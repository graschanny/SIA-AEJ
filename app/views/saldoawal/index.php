<style>
.card-stat-saldo {
    border-radius: 14px;
    border: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    background: #fff;
}
.card-stat-saldo:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
}
.nav-saldo .nav-link {
    color: #475569;
    font-weight: 600;
    font-size: 0.9rem;
    border-radius: 10px;
    padding: 10px 22px;
    transition: all 0.2s ease;
}
.nav-saldo .nav-link.active {
    background-color: #1e293b;
    color: #ffffff;
    box-shadow: 0 3px 10px rgba(30, 41, 59, 0.2);
}
.table-saldo thead th {
    background-color: #1e293b;
    color: #f8fafc;
    font-weight: 600;
    font-size: 0.82rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding-top: 12px;
    padding-bottom: 12px;
    border: none;
    white-space: nowrap;
}
.table-saldo tbody tr:hover {
    background-color: #f8faff;
}
.table-saldo tbody td {
    vertical-align: middle;
    font-size: 0.88rem;
    padding: 10px 12px;
    border-color: #f1f5f9;
}
</style>

<div class="container-fluid px-3 mt-3">

    <!-- HEADER TITLE & ACTION BUTTONS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1" style="font-size: 0.8rem;">
                    <li class="breadcrumb-item"><a href="<?= BASEURL ?>" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASEURL ?>/coa" class="text-decoration-none text-muted">Akuntansi</a></li>
                    <li class="breadcrumb-item active fw-semibold text-primary" aria-current="page">Saldo Awal Pembantu</li>
                </ol>
            </nav>
            <h3 class="fw-bold mb-1 text-dark d-flex align-items-center flex-wrap gap-2">
                <span><i class="fas fa-layer-group text-primary me-2"></i>Rincian Saldo Awal (Buku Pembantu)</span>
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill fs-7 fw-semibold">
                    <i class="fas fa-calendar-check me-1"></i> Cut-off: Per 30 Oktober 2026
                </span>
            </h3>
            <small class="text-muted">
                Daftar perincian saldo awal per barang (persediaan), per konsumen (piutang), dan per supplier (utang lampau) yang otomatis menyinkronkan saldo awal akun di COA.
            </small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= BASEURL; ?>/saldoawal/sinkronkan?tab=<?= $data['tab_aktif'] ?>" class="btn btn-success rounded-pill px-3 fw-semibold shadow-sm">
                <i class="fas fa-rotate me-1"></i> Sinkronkan ke COA
            </a>
            <a href="<?= BASEURL; ?>/coa" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold shadow-sm">
                <i class="fas fa-book-journal-whills me-1"></i> Buka COA
            </a>
        </div>
    </div>

    <!-- FLASH NOTIFIKASI -->
    <?php if (isset($_SESSION['flash_saldo'])) : ?>
        <div class="alert alert-<?= $_SESSION['flash_saldo']['type']; ?> alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="fas fa-<?= $_SESSION['flash_saldo']['type'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?> fs-5"></i>
            <div><?= $_SESSION['flash_saldo']['pesan']; ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_saldo']); ?>
    <?php endif; ?>

    <!-- STAT SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <!-- 1. Persediaan Barang (104) -->
        <div class="col-12 col-md-4">
            <div class="card card-stat-saldo shadow-sm p-3 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Akun 104 • Persediaan</div>
                        <h5 class="fw-bold text-dark mb-0 font-monospace">Rp <?= number_format($data['total_barang'], 0, ',', '.'); ?></h5>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 fs-7 fw-bold">
                        <?= count($data['saldo_barang']) ?> Item
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light">
                    <small class="text-muted">COA: Rp <?= number_format($data['status_sinkron']['barang']['coa'], 0, ',', '.'); ?></small>
                    <?php if ($data['status_sinkron']['barang']['sinkron']): ?>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 font-monospace" style="font-size:0.7rem;">
                            <i class="fas fa-check-circle me-1"></i>Sinkron COA
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 font-monospace" style="font-size:0.7rem;">
                            <i class="fas fa-triangle-exclamation me-1"></i>Selisih Rp <?= number_format($data['status_sinkron']['barang']['selisih'], 0, ',', '.'); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 2. Piutang Dagang (103) -->
        <div class="col-12 col-md-4">
            <div class="card card-stat-saldo shadow-sm p-3 border-start border-4 border-info">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Akun 103 • Piutang</div>
                        <h5 class="fw-bold text-dark mb-0 font-monospace">Rp <?= number_format($data['total_piutang'], 0, ',', '.'); ?></h5>
                    </div>
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2 py-1 fs-7 fw-bold">
                        <?= count($data['saldo_piutang']) ?> Faktur
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light">
                    <small class="text-muted">COA: Rp <?= number_format($data['status_sinkron']['piutang']['coa'], 0, ',', '.'); ?></small>
                    <?php if ($data['status_sinkron']['piutang']['sinkron']): ?>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 font-monospace" style="font-size:0.7rem;">
                            <i class="fas fa-check-circle me-1"></i>Sinkron COA
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 font-monospace" style="font-size:0.7rem;">
                            <i class="fas fa-triangle-exclamation me-1"></i>Selisih Rp <?= number_format($data['status_sinkron']['piutang']['selisih'], 0, ',', '.'); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 3. Utang Dagang (201) -->
        <div class="col-12 col-md-4">
            <div class="card card-stat-saldo shadow-sm p-3 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Akun 201 • Utang Supplier</div>
                        <h5 class="fw-bold text-dark mb-0 font-monospace">Rp <?= number_format($data['total_utang'], 0, ',', '.'); ?></h5>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2 py-1 fs-7 fw-bold">
                        <?= count($data['saldo_utang']) ?> Faktur
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light">
                    <small class="text-muted">COA: Rp <?= number_format($data['status_sinkron']['utang']['coa'], 0, ',', '.'); ?></small>
                    <?php if ($data['status_sinkron']['utang']['sinkron']): ?>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 font-monospace" style="font-size:0.7rem;">
                            <i class="fas fa-check-circle me-1"></i>Sinkron COA
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 font-monospace" style="font-size:0.7rem;">
                            <i class="fas fa-triangle-exclamation me-1"></i>Selisih Rp <?= number_format($data['status_sinkron']['utang']['selisih'], 0, ',', '.'); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB NAVIGATION -->
    <ul class="nav nav-pills nav-saldo gap-2 mb-3" id="saldoAwalTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= ($data['tab_aktif'] === 'barang') ? 'active' : '' ?>" id="tab-barang-btn" data-bs-toggle="pill" data-bs-target="#tab-barang" type="button" role="tab">
                <i class="fas fa-boxes-stacked me-2"></i>1. Saldo Awal Persediaan Barang
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= ($data['tab_aktif'] === 'piutang') ? 'active' : '' ?>" id="tab-piutang-btn" data-bs-toggle="pill" data-bs-target="#tab-piutang" type="button" role="tab">
                <i class="fas fa-hand-holding-dollar me-2"></i>2. Saldo Awal Piutang Konsumen
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= ($data['tab_aktif'] === 'utang') ? 'active' : '' ?>" id="tab-utang-btn" data-bs-toggle="pill" data-bs-target="#tab-utang" type="button" role="tab">
                <i class="fas fa-file-invoice-dollar me-2"></i>3. Saldo Awal Utang Supplier
            </button>
        </li>
    </ul>

    <!-- TAB CONTENT WRAPPER -->
    <div class="tab-content" id="saldoAwalTabContent">

        <!-- ===================================================================
             TAB 1: PERSEDIAAN PER BARANG
             =================================================================== -->
        <div class="tab-pane fade <?= ($data['tab_aktif'] === 'barang') ? 'show active' : '' ?>" id="tab-barang" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="fas fa-boxes-stacked text-primary me-2"></i>Buku Pembantu Persediaan (Saldo Awal per 30 Oktober 2026)
                            </h6>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill font-monospace" style="font-size:0.7rem;">
                                Cut-Off: 30 Okt 2026
                            </span>
                        </div>
                        <small class="text-muted">
                            Rincian stok & nilai persediaan barang fisik per cut-off 30 Oktober 2026. Pembelian atau penambahan barang setelah 30 Oktober 2026 otomatis dicatat lewat <strong>Penerimaan Supplier</strong> (bukan Saldo Awal).
                        </small>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                        <i class="fas fa-plus me-1"></i> Tambah Saldo Awal Barang
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-saldo table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">NO</th>
                                <th style="width: 120px;">KODE BARANG</th>
                                <th>NAMA BARANG</th>
                                <th style="width: 130px;" class="text-center">STOK AWAL (QTY)</th>
                                <th style="width: 170px;" class="text-end">HARGA BELI / HPP (RP)</th>
                                <th style="width: 180px;" class="text-end">TOTAL NILAI (RP)</th>
                                <th>KETERANGAN</th>
                                <th style="width: 100px;" class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['saldo_barang'])) : ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <em>Belum ada rincian saldo awal persediaan barang. Klik tombol "Tambah Saldo Awal Barang" untuk menginput.</em>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($data['saldo_barang'] as $sb) : ?>
                                    <tr>
                                        <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($sb['kode_barang']) ?></span>
                                        </td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($sb['nama_barang']) ?></td>
                                        <td class="text-center font-monospace fw-semibold"><?= number_format($sb['stok_awal']) ?> pcs</td>
                                        <td class="text-end font-monospace"><?= number_format($sb['harga_pokok'], 0, ',', '.') ?></td>
                                        <td class="text-end font-monospace fw-bold text-primary">
                                            <?= number_format($sb['total_nilai'], 0, ',', '.') ?>
                                        </td>
                                        <td><small class="text-muted"><?= htmlspecialchars($sb['keterangan'] ?: '-') ?></small></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-warning btn-edit-barang"
                                                        data-id="<?= $sb['id'] ?>"
                                                        data-idbarang="<?= $sb['id_barang'] ?>"
                                                        data-kode="<?= htmlspecialchars($sb['kode_barang']) ?>"
                                                        data-nama="<?= htmlspecialchars($sb['nama_barang']) ?>"
                                                        data-hargajual="<?= (int)($sb['harga_jual'] ?? 0) ?>"
                                                        data-stok="<?= (int)$sb['stok_awal'] ?>"
                                                        data-harga="<?= (int)$sb['harga_pokok'] ?>"
                                                        data-ket="<?= htmlspecialchars($sb['keterangan'] ?? '') ?>"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?= BASEURL ?>/saldoawal/hapusBarang/<?= $sb['id'] ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Hapus saldo awal untuk <?= htmlspecialchars($sb['nama_barang']) ?>?');"
                                                   title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fw-bold">
                                <td colspan="5" class="text-center text-uppercase">TOTAL SALDO AWAL PERSEDIAAN BARANG (AKUN 104)</td>
                                <td class="text-end font-monospace text-primary fs-6">
                                    Rp <?= number_format($data['total_barang'], 0, ',', '.') ?>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===================================================================
             TAB 2: PIUTANG PER KONSUMEN
             =================================================================== -->
        <div class="tab-pane fade <?= ($data['tab_aktif'] === 'piutang') ? 'show active' : '' ?>" id="tab-piutang" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-hand-holding-dollar text-info me-2"></i>Buku Pembantu Piutang (Rincian Saldo Awal per Konsumen)
                        </h6>
                        <small class="text-muted">Total piutang konsumen dari faktur lampau yang belum lunas otomatis disinkronkan ke Akun 103 (Piutang Dagang) di COA.</small>
                    </div>
                    <button type="button" class="btn btn-info btn-sm text-white rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahPiutang">
                        <i class="fas fa-plus me-1"></i> Tambah Saldo Awal Piutang
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-saldo table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">NO</th>
                                <th>NAMA KONSUMEN / PELANGGAN</th>
                                <th style="width: 150px;">NO. FAKTUR LAMPAU</th>
                                <th>DETAIL BARANG</th>
                                <th style="width: 110px;" class="text-center">TGL FAKTUR</th>
                                <th style="width: 110px;" class="text-center">JATUH TEMPO</th>
                                <th style="width: 160px;" class="text-end">SISA PIUTANG (RP)</th>
                                <th>KETERANGAN</th>
                                <th style="width: 100px;" class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['saldo_piutang'])) : ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <em>Belum ada rincian saldo awal piutang konsumen. Klik tombol "Tambah Saldo Awal Piutang" untuk menginput.</em>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($data['saldo_piutang'] as $sp) : ?>
                                    <tr>
                                        <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                        <td class="fw-bold text-dark">
                                            <i class="fas fa-user text-secondary me-1"></i><?= htmlspecialchars($sp['nama_konsumen']) ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($sp['no_faktur'])) : ?>
                                                <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($sp['no_faktur']) ?></span>
                                            <?php else : ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($sp['detail_barang'])) : ?>
                                                <small class="text-dark fw-semibold"><i class="fas fa-box-open text-info me-1"></i><?= htmlspecialchars($sp['detail_barang']) ?></small>
                                            <?php else : ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center font-monospace" style="font-size:0.84rem;">
                                            <?= date('d/m/Y', strtotime($sp['tgl_faktur'])) ?>
                                        </td>
                                        <td class="text-center font-monospace" style="font-size:0.84rem;">
                                            <?= !empty($sp['jatuh_tempo']) ? date('d/m/Y', strtotime($sp['jatuh_tempo'])) : '-' ?>
                                        </td>
                                        <td class="text-end font-monospace fw-bold text-info">
                                            <?= number_format($sp['jumlah_piutang'], 0, ',', '.') ?>
                                        </td>
                                        <td><small class="text-muted"><?= htmlspecialchars($sp['keterangan'] ?: '-') ?></small></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-warning btn-edit-piutang"
                                                        data-id="<?= $sp['id'] ?>"
                                                        data-nama="<?= htmlspecialchars($sp['nama_konsumen']) ?>"
                                                        data-faktur="<?= htmlspecialchars($sp['no_faktur']) ?>"
                                                        data-tgl="<?= $sp['tgl_faktur'] ?>"
                                                        data-jt="<?= $sp['jatuh_tempo'] ?>"
                                                        data-jml="<?= (int)$sp['jumlah_piutang'] ?>"
                                                        data-items="<?= htmlspecialchars($sp['items_json'] ?? '[]', ENT_QUOTES) ?>"
                                                        data-ket="<?= htmlspecialchars($sp['keterangan'] ?? '') ?>"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?= BASEURL ?>/saldoawal/hapusPiutang/<?= $sp['id'] ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Hapus saldo awal piutang <?= htmlspecialchars(!empty($sp['no_faktur']) ? 'faktur ' . $sp['no_faktur'] : $sp['nama_konsumen']) ?>?');"
                                                   title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fw-bold">
                                <td colspan="6" class="text-center text-uppercase">TOTAL SALDO AWAL PIUTANG DAGANG (AKUN 103)</td>
                                <td class="text-end font-monospace text-info fs-6">
                                    Rp <?= number_format($data['total_piutang'], 0, ',', '.') ?>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- ===================================================================
             TAB 3: UTANG PER SUPPLIER
             =================================================================== -->
        <div class="tab-pane fade <?= ($data['tab_aktif'] === 'utang') ? 'show active' : '' ?>" id="tab-utang" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-file-invoice-dollar text-warning me-2"></i>Buku Pembantu Utang (Rincian Saldo Awal per Supplier)
                        </h6>
                        <small class="text-muted">
                            Faktur utang lampau yang belum lunas sebelum sistem dimulai. Berdiri sendiri dan tidak menambah persediaan. Totalnya menyinkronkan Akun 201 (Utang Dagang) di COA.
                        </small>
                    </div>
                    <button type="button" class="btn btn-warning btn-sm text-dark rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahUtang">
                        <i class="fas fa-plus me-1"></i> Tambah Saldo Awal Utang
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-saldo table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">NO</th>
                                <th>NAMA SUPPLIER</th>
                                <th style="width: 150px;">NO. FAKTUR PEMBELIAN</th>
                                <th>DETAIL BARANG</th>
                                <th style="width: 110px;" class="text-center">TGL FAKTUR</th>
                                <th style="width: 110px;" class="text-center">JATUH TEMPO</th>
                                <th style="width: 160px;" class="text-end">SISA UTANG (RP)</th>
                                <th>KETERANGAN</th>
                                <th style="width: 100px;" class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['saldo_utang'])) : ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <em>Belum ada rincian saldo awal utang supplier. Klik tombol "Tambah Saldo Awal Utang" untuk menginput.</em>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($data['saldo_utang'] as $su) : ?>
                                    <tr>
                                        <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                        <td class="fw-bold text-dark">
                                            <i class="fas fa-truck-loading text-secondary me-1"></i><?= htmlspecialchars($su['nama_supplier']) ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($su['no_faktur'])) : ?>
                                                <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($su['no_faktur']) ?></span>
                                            <?php else : ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($su['detail_barang'])) : ?>
                                                <small class="text-dark fw-semibold"><i class="fas fa-box-open text-warning me-1"></i><?= htmlspecialchars($su['detail_barang']) ?></small>
                                            <?php else : ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center font-monospace" style="font-size:0.84rem;">
                                            <?= date('d/m/Y', strtotime($su['tgl_faktur'])) ?>
                                        </td>
                                        <td class="text-center font-monospace" style="font-size:0.84rem;">
                                            <?= !empty($su['jatuh_tempo']) ? date('d/m/Y', strtotime($su['jatuh_tempo'])) : '-' ?>
                                        </td>
                                        <td class="text-end font-monospace fw-bold text-warning text-dark">
                                            <?= number_format($su['jumlah_utang'], 0, ',', '.') ?>
                                        </td>
                                        <td><small class="text-muted"><?= htmlspecialchars($su['keterangan'] ?: '-') ?></small></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-warning btn-edit-utang"
                                                        data-id="<?= $su['id'] ?>"
                                                        data-idsup="<?= $su['id_supplier'] ?>"
                                                        data-nama="<?= htmlspecialchars($su['nama_supplier']) ?>"
                                                        data-faktur="<?= htmlspecialchars($su['no_faktur']) ?>"
                                                        data-tgl="<?= $su['tgl_faktur'] ?>"
                                                        data-jt="<?= $su['jatuh_tempo'] ?>"
                                                        data-jml="<?= (int)$su['jumlah_utang'] ?>"
                                                        data-items="<?= htmlspecialchars($su['items_json'] ?? '[]', ENT_QUOTES) ?>"
                                                        data-ket="<?= htmlspecialchars($su['keterangan'] ?? '') ?>"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?= BASEURL ?>/saldoawal/hapusUtang/<?= $su['id'] ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Hapus saldo awal utang <?= htmlspecialchars(!empty($su['no_faktur']) ? 'faktur ' . $su['no_faktur'] : $su['nama_supplier']) ?>?');"
                                                   title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fw-bold">
                                <td colspan="6" class="text-center text-uppercase">TOTAL SALDO AWAL UTANG DAGANG (AKUN 201)</td>
                                <td class="text-end font-monospace text-dark fs-6" style="background:#fffbeb;">
                                    Rp <?= number_format($data['total_utang'], 0, ',', '.') ?>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ===========================================================================
     MODAL 1: FORM SALDO AWAL BARANG
     =========================================================================== -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold" id="titleModalBarang">
                    <i class="fas fa-boxes-stacked text-primary me-2"></i>Input Saldo Awal Persediaan Barang
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL ?>/saldoawal/simpanBarang" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="barang_id" value="0">
                    <input type="hidden" name="id_barang" id="barang_id_barang" value="0">
                    
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold small text-secondary">Kode Barang</label>
                            <input type="text" name="kode_barang" id="barang_kode" class="form-control rounded-3 font-monospace" placeholder="Auto (BRG...)">
                        </div>
                        <div class="col-8">
                            <label class="form-label fw-semibold small text-secondary">Nama Barang *</label>
                            <input type="text" name="nama_barang" id="barang_nama" class="form-control rounded-3" placeholder="Contoh: Lampu LED Philips 9W" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Stok Awal (Qty) *</label>
                            <input type="text" inputmode="numeric" name="stok_awal" id="barang_stok" class="form-control rounded-3 format-angka" placeholder="Contoh: 10" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Harga Pokok / Beli (Rp) *</label>
                            <input type="text" inputmode="numeric" name="harga_pokok" id="barang_harga" class="form-control rounded-3 format-rupiah" placeholder="Contoh: 40.000" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Harga Jual (Rp) <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" inputmode="numeric" name="harga_jual" id="barang_harga_jual" class="form-control rounded-3 format-rupiah" placeholder="Contoh: 55.000">
                    </div>

                    <div class="mb-3 p-3 rounded-3 bg-light border">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-secondary fw-semibold">Estimasi Total Nilai Awal:</small>
                            <span class="fw-bold font-monospace text-primary fs-6" id="barang_total_preview">Rp 0</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small text-secondary">Keterangan</label>
                        <input type="text" name="keterangan" id="barang_keterangan" class="form-control rounded-3" value="Saldo Awal per 30 Oktober 2026">
                        <small class="text-muted d-block mt-1" style="font-size:0.75rem;">
                            <i class="fas fa-info-circle me-1"></i>Barang yang diinput otomatis terdaftar di katalog Master Barang dan menjadi pilihan rincian barang untuk Saldo Awal Piutang/Utang.
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Simpan & Sinkronkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===========================================================================
     MODAL 2: FORM SALDO AWAL PIUTANG
     =========================================================================== -->
<div class="modal fade" id="modalTambahPiutang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold" id="titleModalPiutang">
                    <i class="fas fa-hand-holding-dollar text-info me-2"></i>Input Saldo Awal Piutang Konsumen
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL ?>/saldoawal/simpanPiutang" method="POST" id="formSaldoPiutang">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="piutang_id" value="0">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Nama Konsumen / Pelanggan *</label>
                        <input type="text" name="nama_konsumen" id="piutang_nama" class="form-control rounded-3" placeholder="Contoh: Toko Barokah / Bpk. Rudi" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Nomor Faktur Lampau <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="no_faktur" id="piutang_faktur" class="form-control rounded-3" placeholder="Kosongkan jika tidak ada">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Sisa Piutang (Rp) *</label>
                            <input type="text" inputmode="numeric" name="jumlah_piutang" id="piutang_jumlah" class="form-control rounded-3 format-rupiah" placeholder="1.500.000" required>
                        </div>
                    </div>

                    <div class="mb-3 p-3 rounded-3 bg-light border">
                        <label class="form-label fw-semibold small text-secondary mb-2">
                            <i class="fas fa-boxes-stacked text-info me-1"></i>Pilih Barang dari Saldo Awal Persediaan <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <?php if (empty($data['saldo_barang'])) : ?>
                            <div class="small text-muted fst-italic">
                                Belum ada data barang di Tab 1 (Saldo Awal Persediaan). Tambahkan barang di Tab 1 terlebih dahulu untuk memilih rincian barang.
                            </div>
                        <?php else : ?>
                            <div class="row g-2 align-items-center mb-2">
                                <div class="col-7">
                                    <select id="piutang_picker_barang" class="form-select form-select-sm rounded-3">
                                        <option value="">-- Pilih Barang Persediaan --</option>
                                        <?php foreach ($data['saldo_barang'] as $sb) : ?>
                                            <option value="<?= $sb['id_barang'] ?>"
                                                    data-kode="<?= htmlspecialchars($sb['kode_barang']) ?>"
                                                    data-nama="<?= htmlspecialchars($sb['nama_barang']) ?>"
                                                    data-harga="<?= (int)($sb['harga_jual'] ?? 0) ?>">
                                                [<?= htmlspecialchars($sb['kode_barang']) ?>] <?= htmlspecialchars($sb['nama_barang']) ?> — Jual: Rp <?= number_format($sb['harga_jual'] ?? 0, 0, ',', '.') ?> (Stok: <?= number_format($sb['stok_awal']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-3">
                                    <input type="text" inputmode="numeric" id="piutang_picker_qty" class="form-control form-control-sm rounded-3 text-center format-angka" value="1" placeholder="Qty">
                                </div>
                                <div class="col-2 d-grid">
                                    <button type="button" id="piutang_btn_add_barang" class="btn btn-sm btn-info text-white rounded-3" title="Tambah Barang">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div id="piutang_selected_items" class="d-flex flex-column gap-1 mt-1"></div>
                        <div id="piutang_items_total_bar" class="d-none justify-content-between align-items-center mt-2 pt-2 border-top small">
                            <span class="text-secondary fw-semibold">Total Harga Jual Barang:</span>
                            <span class="fw-bold font-monospace text-info" id="piutang_items_total_text">Rp 0</span>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Tanggal Faktur *</label>
                            <input type="date" name="tgl_faktur" id="piutang_tgl" class="form-control rounded-3" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Jatuh Tempo (Opsional)</label>
                            <input type="date" name="jatuh_tempo" id="piutang_jt" class="form-control rounded-3">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small text-secondary">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" id="piutang_keterangan" class="form-control rounded-3" placeholder="Piutang penjualan kredit tempo 30 hari">
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white rounded-pill px-4 fw-semibold">Simpan & Sinkronkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===========================================================================
     MODAL 3: FORM SALDO AWAL UTANG
     =========================================================================== -->
<div class="modal fade" id="modalTambahUtang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h6 class="modal-title fw-bold" id="titleModalUtang">
                    <i class="fas fa-file-invoice-dollar text-warning me-2"></i>Input Saldo Awal Utang Supplier
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL ?>/saldoawal/simpanUtang" method="POST" id="formSaldoUtang">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="utang_id" value="0">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Pilih Supplier atau Ketik Nama *</label>
                        <div class="input-group mb-1">
                            <select id="select_supplier" class="form-select rounded-start-3">
                                <option value="">-- Pilih dari Master Supplier --</option>
                                <?php foreach ($data['master_supplier'] as $ms) : ?>
                                    <option value="<?= $ms['id_supplier'] ?>" data-nama="<?= htmlspecialchars($ms['nama_supplier']) ?>">
                                        <?= htmlspecialchars($ms['nama_supplier']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <input type="hidden" name="id_supplier" id="utang_id_sup" value="">
                        <input type="text" name="nama_supplier" id="utang_nama_sup" class="form-control rounded-3 mt-1" placeholder="Atau ketik nama supplier..." required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Nomor Faktur Lampau <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="no_faktur" id="utang_faktur" class="form-control rounded-3" placeholder="Kosongkan jika tidak ada">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Sisa Utang (Rp) *</label>
                            <input type="text" inputmode="numeric" name="jumlah_utang" id="utang_jumlah" class="form-control rounded-3 format-rupiah" placeholder="3.500.000" required>
                        </div>
                    </div>

                    <div class="mb-3 p-3 rounded-3 bg-light border">
                        <label class="form-label fw-semibold small text-secondary mb-2">
                            <i class="fas fa-boxes-stacked text-warning me-1"></i>Pilih Barang dari Saldo Awal Persediaan <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <?php if (empty($data['saldo_barang'])) : ?>
                            <div class="small text-muted fst-italic">
                                Belum ada data barang di Tab 1 (Saldo Awal Persediaan). Tambahkan barang di Tab 1 terlebih dahulu untuk memilih rincian barang.
                            </div>
                        <?php else : ?>
                            <div class="row g-2 align-items-center mb-2">
                                <div class="col-7">
                                    <select id="utang_picker_barang" class="form-select form-select-sm rounded-3">
                                        <option value="">-- Pilih Barang Persediaan --</option>
                                        <?php foreach ($data['saldo_barang'] as $sb) : ?>
                                            <option value="<?= $sb['id_barang'] ?>"
                                                    data-kode="<?= htmlspecialchars($sb['kode_barang']) ?>"
                                                    data-nama="<?= htmlspecialchars($sb['nama_barang']) ?>"
                                                    data-harga="<?= (int)$sb['harga_pokok'] ?>">
                                                [<?= htmlspecialchars($sb['kode_barang']) ?>] <?= htmlspecialchars($sb['nama_barang']) ?> — HPP: Rp <?= number_format($sb['harga_pokok'], 0, ',', '.') ?> (Stok: <?= number_format($sb['stok_awal']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-3">
                                    <input type="text" inputmode="numeric" id="utang_picker_qty" class="form-control form-control-sm rounded-3 text-center format-angka" value="1" placeholder="Qty">
                                </div>
                                <div class="col-2 d-grid">
                                    <button type="button" id="utang_btn_add_barang" class="btn btn-sm btn-warning text-dark rounded-3" title="Tambah Barang">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div id="utang_selected_items" class="d-flex flex-column gap-1 mt-1"></div>
                        <div id="utang_items_total_bar" class="d-none justify-content-between align-items-center mt-2 pt-2 border-top small">
                            <span class="text-secondary fw-semibold">Total Harga HPP Barang:</span>
                            <span class="fw-bold font-monospace text-dark" id="utang_items_total_text">Rp 0</span>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Tanggal Faktur *</label>
                            <input type="date" name="tgl_faktur" id="utang_tgl" class="form-control rounded-3" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small text-secondary">Jatuh Tempo (Opsional)</label>
                            <input type="date" name="jatuh_tempo" id="utang_jt" class="form-control rounded-3">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small text-secondary">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" id="utang_keterangan" class="form-control rounded-3" placeholder="Sisa utang faktur barang sebelum sistem dimulai">
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-semibold">Simpan & Sinkronkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JAVASCRIPT LOGIC -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Helper: format angka dengan pemisah ribuan titik (1.000.000)
    function formatRupiah(val) {
        if (val === undefined || val === null || val === '') return '';
        var clean = val.toString().replace(/[^0-9]/g, '');
        if (!clean) return '';
        return parseInt(clean, 10).toLocaleString('id-ID');
    }

    function cleanNumber(val) {
        if (val === undefined || val === null || val === '') return 0;
        var clean = val.toString().replace(/[^0-9]/g, '');
        return parseInt(clean, 10) || 0;
    }

    // Pasang live input formatter untuk setiap input berkelas .format-rupiah dan .format-angka
    document.querySelectorAll('.format-rupiah, .format-angka').forEach(function(input) {
        input.addEventListener('input', function() {
            var val = this.value;
            this.value = formatRupiah(val);
        });
    });

    // 1. Hitung preview total nilai barang otomatis
    const inputStok = document.getElementById('barang_stok');
    const inputHarga = document.getElementById('barang_harga');
    const previewTotal = document.getElementById('barang_total_preview');

    function hitungPreview() {
        const stok = cleanNumber(inputStok.value);
        const harga = cleanNumber(inputHarga.value);
        const tot = stok * harga;
        previewTotal.innerText = 'Rp ' + tot.toLocaleString('id-ID');
    }

    if (inputStok && inputHarga) {
        inputStok.addEventListener('input', hitungPreview);
        inputHarga.addEventListener('input', hitungPreview);
    }

    // Helper: Widget multi-item barang dari Saldo Awal Persediaan untuk Piutang & Utang
    function createBarangPicker(prefix, formId, amountInputId) {
        const selectEl = document.getElementById(prefix + '_picker_barang');
        const qtyEl = document.getElementById(prefix + '_picker_qty');
        const btnAddEl = document.getElementById(prefix + '_btn_add_barang');
        const containerEl = document.getElementById(prefix + '_selected_items');
        const totalBarEl = document.getElementById(prefix + '_items_total_bar');
        const totalTextEl = document.getElementById(prefix + '_items_total_text');
        const amountEl = document.getElementById(amountInputId);
        const formEl = document.getElementById(formId);
        let items = [];

        function getOptionHarga(idBarang) {
            if (!selectEl) return 0;
            for (let i = 0; i < selectEl.options.length; i++) {
                if (parseInt(selectEl.options[i].value, 10) === idBarang) {
                    return parseInt(selectEl.options[i].getAttribute('data-harga') || '0', 10) || 0;
                }
            }
            return 0;
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function updateTotalSummary(syncAmount) {
            const total = items.reduce(function(sum, it) {
                return sum + (it.qty * it.harga);
            }, 0);

            if (totalBarEl && totalTextEl) {
                if (items.length > 0) {
                    totalBarEl.classList.remove('d-none');
                    totalBarEl.classList.add('d-flex');
                    totalTextEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
                } else {
                    totalBarEl.classList.add('d-none');
                    totalBarEl.classList.remove('d-flex');
                    totalTextEl.textContent = 'Rp 0';
                }
            }

            if (syncAmount && amountEl) {
                amountEl.value = items.length > 0 ? (total > 0 ? formatRupiah(total) : '0') : '';
            }
        }

        function render(syncAmount) {
            if (!containerEl) return;
            containerEl.innerHTML = '';
            items.forEach(function(item, idx) {
                const subtotal = item.qty * item.harga;
                const row = document.createElement('div');
                row.className = 'd-flex align-items-center justify-content-between bg-white border rounded-3 px-2 py-1 gap-2';

                const labelWrap = document.createElement('div');
                labelWrap.className = 'small text-dark text-truncate';
                const prefixKode = item.kode_barang ? '[' + escapeHtml(item.kode_barang) + '] ' : '';
                labelWrap.innerHTML = '<span class="fw-semibold">' + prefixKode + escapeHtml(item.nama_barang) + '</span>' +
                    ' <span class="text-muted">(' + item.qty + ' × Rp ' + item.harga.toLocaleString('id-ID') + ')</span>';

                const rightWrap = document.createElement('div');
                rightWrap.className = 'd-flex align-items-center gap-2 flex-shrink-0';

                const subBadge = document.createElement('span');
                subBadge.className = 'small font-monospace fw-bold text-dark';
                subBadge.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

                const hidId = document.createElement('input');
                hidId.type = 'hidden';
                hidId.name = 'items_id_barang[]';
                hidId.value = item.id_barang;

                const hidQty = document.createElement('input');
                hidQty.type = 'hidden';
                hidQty.name = 'items_qty[]';
                hidQty.value = item.qty;

                const btnDel = document.createElement('button');
                btnDel.type = 'button';
                btnDel.className = 'btn btn-sm btn-link text-danger p-0 px-1 text-decoration-none';
                btnDel.innerHTML = '<i class="fas fa-times"></i>';
                btnDel.title = 'Hapus barang';
                btnDel.addEventListener('click', function() {
                    items.splice(idx, 1);
                    render(true);
                });

                rightWrap.appendChild(subBadge);
                rightWrap.appendChild(hidId);
                rightWrap.appendChild(hidQty);
                rightWrap.appendChild(btnDel);
                row.appendChild(labelWrap);
                row.appendChild(rightWrap);
                containerEl.appendChild(row);
            });
            updateTotalSummary(syncAmount);
        }

        function addFromPicker() {
            if (!selectEl || !selectEl.value) return false;
            const opt = selectEl.options[selectEl.selectedIndex];
            const idBarang = parseInt(selectEl.value, 10);
            const kode = opt.getAttribute('data-kode') || '';
            const nama = opt.getAttribute('data-nama') || opt.text.trim();
            const harga = parseInt(opt.getAttribute('data-harga') || '0', 10) || 0;
            const qty = Math.max(1, cleanNumber(qtyEl ? qtyEl.value : '1'));

            const existing = items.find(function(x) { return x.id_barang === idBarang; });
            if (existing) {
                existing.qty += qty;
                existing.harga = harga;
            } else {
                items.push({ id_barang: idBarang, kode_barang: kode, nama_barang: nama, qty: qty, harga: harga });
            }
            selectEl.value = '';
            if (qtyEl) qtyEl.value = '1';
            render(true);
            return true;
        }

        if (btnAddEl) {
            btnAddEl.addEventListener('click', function() {
                if (!addFromPicker() && selectEl) {
                    selectEl.focus();
                }
            });
        }

        if (formEl) {
            formEl.addEventListener('submit', function() {
                // Otomatis sertakan barang yang masih dipilih di dropdown jika belum menekan +
                if (selectEl && selectEl.value) {
                    addFromPicker();
                }
            });
        }

        return {
            clear: function() {
                items = [];
                if (selectEl) selectEl.value = '';
                if (qtyEl) qtyEl.value = '1';
                render(false);
            },
            setItems: function(rawJson) {
                items = [];
                try {
                    const parsed = typeof rawJson === 'string' ? JSON.parse(rawJson || '[]') : (rawJson || []);
                    if (Array.isArray(parsed)) {
                        parsed.forEach(function(it) {
                            if (it && it.id_barang) {
                                const idBrg = parseInt(it.id_barang, 10);
                                const harga = (it.harga !== undefined && it.harga !== null)
                                    ? (parseInt(it.harga, 10) || 0)
                                    : getOptionHarga(idBrg);
                                items.push({
                                    id_barang: idBrg,
                                    kode_barang: it.kode_barang || '',
                                    nama_barang: it.nama_barang || '',
                                    qty: Math.max(1, parseInt(it.qty || 1, 10)),
                                    harga: harga
                                });
                            }
                        });
                    }
                } catch (e) {
                    items = [];
                }
                render(false);
            }
        };
    }

    const piutangPicker = createBarangPicker('piutang', 'formSaldoPiutang', 'piutang_jumlah');
    const utangPicker = createBarangPicker('utang', 'formSaldoUtang', 'utang_jumlah');

    // 2. Select master supplier auto-fill
    const selSup = document.getElementById('select_supplier');
    const txtSup = document.getElementById('utang_nama_sup');
    const hidSup = document.getElementById('utang_id_sup');
    if (selSup && txtSup && hidSup) {
        selSup.addEventListener('change', function() {
            const opt = selSup.options[selSup.selectedIndex];
            if (opt.value) {
                hidSup.value = opt.value;
                txtSup.value = opt.getAttribute('data-nama') || opt.text.trim();
            } else {
                hidSup.value = '';
            }
        });
    }

    // 3. Edit modal barang
    document.querySelectorAll('.btn-edit-barang').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('titleModalBarang').innerHTML = '<i class="fas fa-edit text-warning me-2"></i>Edit Saldo Awal Barang';
            document.getElementById('barang_id').value = btn.getAttribute('data-id');
            document.getElementById('barang_id_barang').value = btn.getAttribute('data-idbarang') || '0';
            document.getElementById('barang_kode').value = btn.getAttribute('data-kode') || '';
            document.getElementById('barang_nama').value = btn.getAttribute('data-nama') || '';
            document.getElementById('barang_harga_jual').value = parseInt(btn.getAttribute('data-hargajual') || '0', 10) > 0
                ? formatRupiah(btn.getAttribute('data-hargajual'))
                : '';
            document.getElementById('barang_stok').value = formatRupiah(btn.getAttribute('data-stok'));
            document.getElementById('barang_harga').value = formatRupiah(btn.getAttribute('data-harga'));
            document.getElementById('barang_keterangan').value = btn.getAttribute('data-ket');
            hitungPreview();
            const modal = new bootstrap.Modal(document.getElementById('modalTambahBarang'));
            modal.show();
        });
    });

    // 4. Edit modal piutang
    document.querySelectorAll('.btn-edit-piutang').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('titleModalPiutang').innerHTML = '<i class="fas fa-edit text-warning me-2"></i>Edit Saldo Awal Piutang';
            document.getElementById('piutang_id').value = btn.getAttribute('data-id');
            document.getElementById('piutang_nama').value = btn.getAttribute('data-nama');
            document.getElementById('piutang_faktur').value = btn.getAttribute('data-faktur');
            document.getElementById('piutang_tgl').value = btn.getAttribute('data-tgl');
            document.getElementById('piutang_jt').value = btn.getAttribute('data-jt') || '';
            document.getElementById('piutang_jumlah').value = formatRupiah(btn.getAttribute('data-jml'));
            document.getElementById('piutang_keterangan').value = btn.getAttribute('data-ket');
            piutangPicker.setItems(btn.getAttribute('data-items') || '[]');
            const modal = new bootstrap.Modal(document.getElementById('modalTambahPiutang'));
            modal.show();
        });
    });

    // 5. Edit modal utang
    document.querySelectorAll('.btn-edit-utang').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('titleModalUtang').innerHTML = '<i class="fas fa-edit text-warning me-2"></i>Edit Saldo Awal Utang';
            document.getElementById('utang_id').value = btn.getAttribute('data-id');
            document.getElementById('utang_id_sup').value = btn.getAttribute('data-idsup') || '';
            document.getElementById('utang_nama_sup').value = btn.getAttribute('data-nama');
            document.getElementById('utang_faktur').value = btn.getAttribute('data-faktur');
            document.getElementById('utang_tgl').value = btn.getAttribute('data-tgl');
            document.getElementById('utang_jt').value = btn.getAttribute('data-jt') || '';
            document.getElementById('utang_jumlah').value = formatRupiah(btn.getAttribute('data-jml'));
            document.getElementById('utang_keterangan').value = btn.getAttribute('data-ket');
            utangPicker.setItems(btn.getAttribute('data-items') || '[]');
            const modal = new bootstrap.Modal(document.getElementById('modalTambahUtang'));
            modal.show();
        });
    });

    // Reset modal saat dibuka tambah baru
    const modalBarangEl = document.getElementById('modalTambahBarang');
    if (modalBarangEl) {
        modalBarangEl.addEventListener('hidden.bs.modal', function() {
            document.getElementById('titleModalBarang').innerHTML = '<i class="fas fa-boxes-stacked text-primary me-2"></i>Input Saldo Awal Persediaan Barang';
            document.getElementById('barang_id').value = '0';
            document.getElementById('barang_id_barang').value = '0';
            document.getElementById('barang_kode').value = '';
            document.getElementById('barang_nama').value = '';
            document.getElementById('barang_harga_jual').value = '';
            document.getElementById('barang_stok').value = '';
            document.getElementById('barang_harga').value = '';
            document.getElementById('barang_keterangan').value = 'Saldo Awal per 30 Oktober 2026';
            previewTotal.innerText = 'Rp 0';
        });
    }

    const modalPiutangEl = document.getElementById('modalTambahPiutang');
    if (modalPiutangEl) {
        modalPiutangEl.addEventListener('hidden.bs.modal', function() {
            document.getElementById('titleModalPiutang').innerHTML = '<i class="fas fa-hand-holding-dollar text-info me-2"></i>Input Saldo Awal Piutang Konsumen';
            document.getElementById('piutang_id').value = '0';
            document.getElementById('piutang_nama').value = '';
            document.getElementById('piutang_faktur').value = '';
            document.getElementById('piutang_jumlah').value = '';
            document.getElementById('piutang_keterangan').value = '';
            piutangPicker.clear();
        });
    }

    const modalUtangEl = document.getElementById('modalTambahUtang');
    if (modalUtangEl) {
        modalUtangEl.addEventListener('hidden.bs.modal', function() {
            document.getElementById('titleModalUtang').innerHTML = '<i class="fas fa-file-invoice-dollar text-warning me-2"></i>Input Saldo Awal Utang Supplier';
            document.getElementById('utang_id').value = '0';
            document.getElementById('utang_id_sup').value = '';
            document.getElementById('utang_nama_sup').value = '';
            document.getElementById('utang_faktur').value = '';
            document.getElementById('utang_jumlah').value = '';
            document.getElementById('utang_keterangan').value = '';
            utangPicker.clear();
        });
    }
});
</script>
