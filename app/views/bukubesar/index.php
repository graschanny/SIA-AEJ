<?php $this->view('templates/header', $data); ?>

<style>
.tbl-bukubesar thead th {
    background: #1e293b;
    color: #cbd5e1;
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    border: none;
    white-space: nowrap;
}
.tbl-bukubesar tbody tr:hover { background: #f8faff; }
.tbl-bukubesar td { font-size: 0.88rem; vertical-align: middle; }

.no-bukti-link {
    font-family: monospace;
    font-weight: 700;
    font-size: 0.86rem;
    text-decoration: none;
    color: #1e40af;
    letter-spacing: 0.5px;
}
.no-bukti-link:hover { text-decoration: underline; color: #1d4ed8; }

.stat-card-bb {
    border: none;
    border-radius: 14px;
    padding: 1.1rem 1.3rem;
    background: #fff;
    box-shadow: 0 1px 8px rgba(30,41,59,0.08);
}
.stat-card-bb .stat-label { font-size: 0.72rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.stat-card-bb .stat-value { font-size: 1.4rem; font-weight: 800; color: #1e293b; line-height: 1.1; }
.stat-card-bb .stat-icon  { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }

.filter-card { border: none; border-radius: 14px; background: #fff; box-shadow: 0 1px 8px rgba(30,41,59,0.08); }
.account-card { border: none; border-radius: 14px; background: #fff; box-shadow: 0 1px 8px rgba(30,41,59,0.08); overflow: hidden; }

.badge-kelompok-aset       { background: #dbeafe; color: #1e40af; }
.badge-kelompok-kewajiban  { background: #fee2e2; color: #991b1b; }
.badge-kelompok-ekuitas    { background: #f3e8ff; color: #6b21a8; }
.badge-kelompok-pendapatan { background: #dcfce7; color: #166534; }
.badge-kelompok-hpp        { background: #fef3c7; color: #92400e; }
.badge-kelompok-beban      { background: #ffedd5; color: #9a3412; }

@media print {
    .no-print { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    .tbl-bukubesar { font-size: 0.75rem; }
}
</style>

<div class="container-fluid px-2 px-md-3 py-3">

    <!-- HEADER TITLE & BREADCRUMB -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1" style="font-size: 0.8rem;">
                    <li class="breadcrumb-item"><a href="<?= BASEURL ?>" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASEURL ?>/jurnal" class="text-decoration-none text-muted">Akuntansi</a></li>
                    <li class="breadcrumb-item active fw-semibold text-primary" aria-current="page">Buku Besar</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="fas fa-book-open text-primary me-2"></i>Laporan Buku Besar (General Ledger)
            </h4>
            <small class="text-muted">Rincian mutasi debet, kredit, dan saldo berjalan per akun rekening</small>
        </div>
        <div class="d-flex gap-2 no-print">
            <button onclick="window.print()" class="btn btn-outline-secondary rounded-3 px-3 fw-semibold">
                <i class="fas fa-print me-1"></i>Cetak Buku Besar
            </button>
            <a href="<?= BASEURL ?>/jurnal" class="btn btn-outline-primary rounded-3 px-3 fw-semibold">
                <i class="fas fa-scroll me-1"></i>Jurnal Umum
            </a>
        </div>
    </div>

    <!-- STAT SUMMARY CARDS -->
    <div class="row g-3 mb-4 no-print">
        <div class="col-6 col-lg-3">
            <div class="stat-card-bb d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;">
                    <i class="fas fa-folder-tree"></i>
                </div>
                <div>
                    <div class="stat-label">Akun Aktif</div>
                    <div class="stat-value"><?= number_format($data['total_akun_aktif']) ?></div>
                    <small class="text-muted" style="font-size:0.75rem;">Akun bersaldo/mutasi</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-bb d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                    <i class="fas fa-arrow-down-left"></i>
                </div>
                <div>
                    <div class="stat-label">Total Mutasi Debet</div>
                    <div class="stat-value text-success" style="font-size:1.2rem;">
                        Rp <?= number_format($data['total_mutasi_debet'], 0, ',', '.') ?>
                    </div>
                    <small class="text-muted" style="font-size:0.75rem;">Periode ini</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-bb d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fee2e2; color:#dc2626;">
                    <i class="fas fa-arrow-up-right"></i>
                </div>
                <div>
                    <div class="stat-label">Total Mutasi Kredit</div>
                    <div class="stat-value text-danger" style="font-size:1.2rem;">
                        Rp <?= number_format($data['total_mutasi_kredit'], 0, ',', '.') ?>
                    </div>
                    <small class="text-muted" style="font-size:0.75rem;">Periode ini</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-bb d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fef3c7; color:#d97706;">
                    <i class="fas fa-list-check"></i>
                </div>
                <div>
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-value"><?= number_format($data['total_transaksi']) ?></div>
                    <small class="text-muted" style="font-size:0.75rem;">Baris mutasi</small>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER CARD -->
    <div class="card filter-card mb-4 no-print">
        <div class="card-body p-3 p-md-4">
            <form action="<?= BASEURL ?>/bukubesar" method="GET">
                <div class="row g-3 align-items-end">
                    <!-- Dropdown Akun Rekening COA -->
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold text-secondary small mb-1">
                            <i class="fas fa-book-journal-whills me-1"></i>Pilih Rekening Akun (COA)
                        </label>
                        <select name="kode_akun" class="form-select form-select-sm rounded-3">
                            <option value="">-- Semua Akun Rekening --</option>
                            <?php foreach ($data['daftar_coa'] as $coa) : ?>
                                <option value="<?= htmlspecialchars($coa['kode_akun']) ?>"
                                    <?= ($data['kode_akun'] === $coa['kode_akun']) ? 'selected' : '' ?>>
                                    [<?= htmlspecialchars($coa['kode_akun']) ?>] <?= htmlspecialchars($coa['nama_akun']) ?> (<?= htmlspecialchars($coa['kelompok_akun']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold text-secondary small mb-1">
                            <i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai (Opsional)
                        </label>
                        <input type="date" name="start_date" class="form-control form-control-sm rounded-3"
                               value="<?= htmlspecialchars($data['start_date']) ?>">
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold text-secondary small mb-1">
                            <i class="fas fa-calendar-alt me-1"></i>Tanggal Selesai (Opsional)
                        </label>
                        <input type="date" name="end_date" class="form-control form-control-sm rounded-3"
                               value="<?= htmlspecialchars($data['end_date']) ?>">
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm rounded-3 fw-semibold flex-grow-1">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                        <a href="<?= BASEURL ?>/bukubesar" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- LIST OF GENERAL LEDGER ACCOUNTS -->
    <?php if (empty($data['ledger_data'])) : ?>
        <div class="card account-card text-center py-5">
            <div class="card-body">
                <i class="fas fa-box-open text-muted fa-3x mb-3"></i>
                <h6 class="fw-bold text-dark mb-1">Tidak Ada Data Buku Besar</h6>
                <p class="text-muted small mb-3">Tidak ditemukan transaksi atau saldo akun pada filter yang dipilih.</p>
                <a href="<?= BASEURL ?>/bukubesar" class="btn btn-sm btn-primary rounded-3 px-3">
                    <i class="fas fa-rotate me-1"></i>Tampilkan Semua Akun
                </a>
            </div>
        </div>
    <?php else : ?>
        <?php foreach ($data['ledger_data'] as $ledger) : 
            $kelompokClass = 'badge-kelompok-' . strtolower($ledger['kelompok_akun']);
            $normalBadgeClass = ($ledger['saldo_normal'] === 'Debet') ? 'bg-primary' : 'bg-success';
        ?>
            <div class="card account-card mb-4">
                <!-- CARD HEADER: DETAIL AKUN -->
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-dark font-monospace px-2 py-1 fs-6">
                            <?= htmlspecialchars($ledger['kode_akun']) ?>
                        </span>
                        <h5 class="fw-bold mb-0 text-dark">
                            <?= htmlspecialchars($ledger['nama_akun']) ?>
                        </h5>
                        <span class="badge <?= $kelompokClass ?> rounded-pill px-2 py-1" style="font-size:0.75rem;">
                            <?= htmlspecialchars($ledger['kelompok_akun']) ?>
                        </span>
                        <span class="badge <?= $normalBadgeClass ?> bg-opacity-75 rounded-pill px-2 py-1" style="font-size:0.72rem;">
                            Normal: <?= htmlspecialchars($ledger['saldo_normal']) ?>
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-secondary small fw-semibold">Saldo Akhir:</span>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-bold">
                            Rp <?= number_format($ledger['saldo_akhir'], 0, ',', '.') ?>
                        </span>
                    </div>
                </div>

                <!-- TABLE MUTASI BUKU BESAR -->
                <div class="table-responsive">
                    <table class="table tbl-bukubesar table-bordered mb-0">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 50px;">NO</th>
                                <th style="width: 120px;">TANGGAL</th>
                                <th style="width: 180px;">NO. BUKTI</th>
                                <th>KETERANGAN</th>
                                <th style="width: 150px;">DEBET (RP)</th>
                                <th style="width: 150px;">KREDIT (RP)</th>
                                <th style="width: 170px;">SALDO (RP)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- BARIS 0: SALDO AWAL -->
                            <tr class="table-light fw-semibold">
                                <td class="text-center text-muted">-</td>
                                <td class="text-center text-muted">
                                    <?= !empty($data['start_date']) ? date('d/m/Y', strtotime($data['start_date'])) : '-' ?>
                                </td>
                                <td class="text-center text-muted">-</td>
                                <td>
                                    <i class="fas fa-hourglass-start text-primary me-2"></i>
                                    <em>Saldo Awal <?= !empty($data['start_date']) ? 'per ' . date('d M Y', strtotime($data['start_date'])) : '' ?></em>
                                </td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end fw-bold text-dark font-monospace">
                                    <?= number_format($ledger['saldo_awal_periode'], 0, ',', '.') ?>
                                </td>
                            </tr>

                            <!-- BARIS-BARIS MUTASI TRANSAKSI -->
                            <?php if (empty($ledger['mutasi'])) : ?>
                                <tr>
                                    <td colspan="7" class="text-center py-3 text-muted small">
                                        <em>Tidak ada mutasi transaksi pada periode ini</em>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($ledger['mutasi'] as $row) : 
                                    $debetVal  = floatval($row['debet']);
                                    $kreditVal = floatval($row['kredit']);
                                ?>
                                    <tr>
                                        <td class="text-center text-secondary"><?= $no++ ?></td>
                                        <td class="text-center font-monospace" style="font-size:0.84rem;">
                                            <?= date('d/m/Y', strtotime($row['tgl_transaksi'])) ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= BASEURL ?>/jurnal/detail/<?= urlencode($row['no_bukti']) ?>" 
                                               class="no-bukti-link" 
                                               title="Lihat Rincian Jurnal">
                                                <i class="fas fa-file-invoice text-secondary me-1"></i><?= htmlspecialchars($row['no_bukti']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['keterangan']) ?>
                                        </td>
                                        <td class="text-end font-monospace <?= ($debetVal > 0) ? 'text-primary fw-semibold' : 'text-muted' ?>">
                                            <?= ($debetVal > 0) ? number_format($debetVal, 0, ',', '.') : '-' ?>
                                        </td>
                                        <td class="text-end font-monospace <?= ($kreditVal > 0) ? 'text-danger fw-semibold' : 'text-muted' ?>">
                                            <?= ($kreditVal > 0) ? number_format($kreditVal, 0, ',', '.') : '-' ?>
                                        </td>
                                        <td class="text-end font-monospace fw-bold text-dark" style="background:#f8fafc;">
                                            <?= number_format($row['saldo'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fw-bold" style="border-top: 2px solid #cbd5e1;">
                                <td colspan="4" class="text-center text-uppercase">
                                    TOTAL MUTASI & SALDO AKHIR
                                </td>
                                <td class="text-end font-monospace text-primary">
                                    <?= number_format($ledger['total_debet'], 0, ',', '.') ?>
                                </td>
                                <td class="text-end font-monospace text-danger">
                                    <?= number_format($ledger['total_kredit'], 0, ',', '.') ?>
                                </td>
                                <td class="text-end font-monospace text-dark bg-warning bg-opacity-10 fw-bolder fs-6">
                                    Rp <?= number_format($ledger['saldo_akhir'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php $this->view('templates/footer', $data); ?>
