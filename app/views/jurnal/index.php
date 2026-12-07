<?php $this->view('templates/header', $data); ?>

<style>
.badge-penjualan    { background: #dcfce7; color: #166534; }
.badge-penerimaan   { background: #dbeafe; color: #1e40af; }
.badge-biaya        { background: #fee2e2; color: #991b1b; }
.badge-pembayaran   { background: #f3e8ff; color: #6b21a8; }
.badge-penyesuaian  { background: #fef3c7; color: #92400e; }
.badge-lainnya      { background: #f1f5f9; color: #475569; }

.tbl-jurnal thead th {
    background: #1e293b;
    color: #cbd5e1;
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    border: none;
    white-space: nowrap;
}
.tbl-jurnal tbody tr:hover { background: #f8faff; }
.tbl-jurnal td { font-size: 0.88rem; vertical-align: middle; }

.no-bukti-link {
    font-family: monospace;
    font-weight: 700;
    font-size: 0.88rem;
    text-decoration: none;
    color: #1e40af;
    letter-spacing: 0.5px;
}
.no-bukti-link:hover { text-decoration: underline; color: #1d4ed8; }

.stat-card-jurnal {
    border: none;
    border-radius: 14px;
    padding: 1.1rem 1.3rem;
    background: #fff;
    box-shadow: 0 1px 8px rgba(30,41,59,0.08);
}
.stat-card-jurnal .stat-label { font-size: 0.72rem; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.stat-card-jurnal .stat-value { font-size: 1.5rem; font-weight: 800; color: #1e293b; line-height: 1.1; }
.stat-card-jurnal .stat-icon  { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }

.filter-card { border: none; border-radius: 14px; background: #fff; box-shadow: 0 1px 8px rgba(30,41,59,0.08); }

@media print {
    .no-print { display: none !important; }
    .tbl-jurnal { font-size: 0.75rem; }
}
</style>

<div class="row g-3 mb-3 no-print">
    <!-- Header -->
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-0" style="color:#1e293b;">
                    <i class="fas fa-scroll me-2 text-indigo-600" style="color:#6366f1;"></i>Jurnal Umum Terpusat
                </h5>
                <small class="text-muted">Seluruh entri double-entry (Penjualan, Penerimaan, Biaya, Pembayaran & Penyesuaian Stok)</small>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-sm btn-outline-secondary rounded-3">
                    <i class="fas fa-print me-1"></i>Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- STAT CARDS -->
<?php
$stats        = $data['stats'] ?? [];
$totalTrx     = $stats['total_transaksi'] ?? 0;
$totalBaris   = $stats['total_baris'] ?? 0;
$grandDebet   = $stats['grand_total_debet'] ?? 0;
$grandKredit  = $stats['grand_total_kredit'] ?? 0;
$isGrandBalanced = (abs($grandDebet - $grandKredit) < 0.01);
?>
<div class="row g-3 mb-3 no-print">
    <div class="col-6 col-md-3">
        <div class="stat-card-jurnal d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(99,102,241,0.12);color:#6366f1;"><i class="fas fa-file-invoice"></i></div>
            <div>
                <div class="stat-label">Total Bukti</div>
                <div class="stat-value"><?= number_format($totalTrx) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card-jurnal d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(16,185,129,0.12);color:#10b981;"><i class="fas fa-list-ol"></i></div>
            <div>
                <div class="stat-label">Total Baris Akun</div>
                <div class="stat-value"><?= number_format($totalBaris) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card-jurnal d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(59,130,246,0.12);color:#3b82f6;"><i class="fas fa-arrow-up-right-dots"></i></div>
            <div>
                <div class="stat-label">Total Debet</div>
                <div class="stat-value" style="font-size:1.05rem;">Rp <?= number_format($grandDebet, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card-jurnal d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:rgba(<?= $isGrandBalanced ? '34,197,94' : '239,68,68' ?>,0.12);color:<?= $isGrandBalanced ? '#22c55e' : '#ef4444' ?>;"><i class="fas fa-scale-balanced"></i></div>
            <div>
                <div class="stat-label">Status Total</div>
                <div class="stat-value" style="font-size:0.95rem;color:<?= $isGrandBalanced ? '#16a34a' : '#dc2626' ?>;">
                    <?= $isGrandBalanced ? '✓ Balance' : '⚠ Unbalanced' ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTER -->
<div class="filter-card p-3 mb-3 no-print">
    <form method="GET" action="<?= BASEURL ?>/jurnal" class="row g-2 align-items-end">
        <div class="col-12 col-md-3">
            <label class="form-label fw-semibold mb-1" style="font-size:0.78rem;">
                <i class="fas fa-search me-1 text-primary"></i>Cari No. Bukti / Keterangan
            </label>
            <div class="input-group input-group-sm">
                <input type="text" name="keyword" class="form-control rounded-3"
                       placeholder="Misal: INV-..., BOP-..., RCV-..., ADJ-..."
                       value="<?= htmlspecialchars($data['keyword'] ?? '') ?>">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label fw-semibold mb-1" style="font-size:0.78rem;">
                <i class="fas fa-layer-group me-1 text-primary"></i>Jenis Transaksi
            </label>
            <select name="tipe" class="form-select form-select-sm rounded-3">
                <option value="" <?= ($data['tipe'] ?? '') == '' ? 'selected' : '' ?>>Semua Jenis Transaksi</option>
                <option value="penjualan"   <?= ($data['tipe'] ?? '') == 'penjualan'   ? 'selected' : '' ?>>Penjualan (INV)</option>
                <option value="penerimaan"  <?= ($data['tipe'] ?? '') == 'penerimaan'  ? 'selected' : '' ?>>Penerimaan Barang (RCV/Nota)</option>
                <option value="biaya"       <?= ($data['tipe'] ?? '') == 'biaya'       ? 'selected' : '' ?>>Biaya Operasional (BOP)</option>
                <option value="pembayaran"  <?= ($data['tipe'] ?? '') == 'pembayaran'  ? 'selected' : '' ?>>Pembayaran Supplier (PAY)</option>
                <option value="penyesuaian" <?= ($data['tipe'] ?? '') == 'penyesuaian' ? 'selected' : '' ?>>Penyesuaian Stok (ADJ)</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold mb-1" style="font-size:0.78rem;">
                <i class="far fa-calendar me-1 text-muted"></i>Dari Tanggal <small class="text-muted fw-normal">(Opsional)</small>
            </label>
            <input type="date" name="start_date" class="form-control form-control-sm rounded-3"
                   value="<?= htmlspecialchars($data['start_date'] ?? '') ?>">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label fw-semibold mb-1" style="font-size:0.78rem;">
                <i class="far fa-calendar-check me-1 text-muted"></i>Sampai Tanggal <small class="text-muted fw-normal">(Opsional)</small>
            </label>
            <input type="date" name="end_date" class="form-control form-control-sm rounded-3"
                   value="<?= htmlspecialchars($data['end_date'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-3 flex-fill fw-semibold">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
            <a href="<?= BASEURL ?>/jurnal" class="btn btn-outline-secondary btn-sm rounded-3" title="Reset Filter">
                <i class="fas fa-rotate-left"></i>
            </a>
        </div>
    </form>
</div>

<!-- TABEL DAFTAR JURNAL -->
<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-header border-0 py-3 px-4" style="background:#f8fafc;border-radius:16px 16px 0 0;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="fw-bold" style="color:#1e293b;font-size:0.92rem;">
                    <i class="fas fa-table me-2 text-muted"></i>
                    Daftar Transaksi Terposting
                </span>
                <span class="badge bg-primary rounded-pill fw-semibold" style="font-size:0.75rem;">
                    <?= number_format(count($data['daftar_jurnal'])) ?> transaksi
                </span>
                <?php if (!empty($data['keyword'])): ?>
                    <span class="badge bg-secondary rounded-pill fw-normal" style="font-size:0.72rem;">
                        Pencarian: "<?= htmlspecialchars($data['keyword']) ?>"
                    </span>
                <?php endif; ?>
                <?php if (!empty($data['tipe'])): ?>
                    <span class="badge bg-info text-dark rounded-pill fw-semibold text-uppercase" style="font-size:0.72rem;">
                        Filter: <?= htmlspecialchars($data['tipe']) ?>
                    </span>
                <?php endif; ?>
            </div>
            <small class="text-muted" style="font-size:0.75rem;">
                <?php if (!empty($data['start_date']) && !empty($data['end_date'])): ?>
                    Periode: <?= date('d M Y', strtotime($data['start_date'])) ?> – <?= date('d M Y', strtotime($data['end_date'])) ?>
                <?php elseif (!empty($data['start_date'])): ?>
                    Mulai: <?= date('d M Y', strtotime($data['start_date'])) ?>
                <?php elseif (!empty($data['end_date'])): ?>
                    Sampai: <?= date('d M Y', strtotime($data['end_date'])) ?>
                <?php else: ?>
                    <i class="fas fa-infinity me-1 text-primary"></i>Semua Riwayat Transaksi
                <?php endif; ?>
            </small>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 tbl-jurnal">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:40px;">No</th>
                        <th>No. Bukti</th>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th class="text-center">Baris Akun</th>
                        <th class="text-end">Total Debet</th>
                        <th class="text-end">Total Kredit</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($data['daftar_jurnal'])): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block" style="opacity:0.3;"></i>
                            Tidak ada data jurnal untuk filter yang dipilih.
                            <div class="mt-2">
                                <a href="<?= BASEURL ?>/jurnal" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="fas fa-rotate-left me-1"></i>Tampilkan Semua Transaksi
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['daftar_jurnal'] as $i => $j):
                        $nb        = $j['no_bukti'];
                        $tDebet    = floatval($j['total_debet']);
                        $tKredit   = floatval($j['total_kredit']);
                        $balanced  = (abs($tDebet - $tKredit) < 0.01);

                        // Tipe Badge
                        if (str_starts_with($nb, 'INV-')) {
                            $tipeCls = 'badge-penjualan';    $tipeIcon = 'fa-cash-register';       $tipeTxt = 'Penjualan';
                        } elseif (str_starts_with($nb, 'BOP-')) {
                            $tipeCls = 'badge-biaya';         $tipeIcon = 'fa-hand-holding-dollar'; $tipeTxt = 'Biaya Operasional';
                        } elseif (str_starts_with($nb, 'PAY-')) {
                            $tipeCls = 'badge-pembayaran';    $tipeIcon = 'fa-wallet';              $tipeTxt = 'Pembayaran Supplier';
                        } elseif (str_starts_with($nb, 'ADJ-')) {
                            $tipeCls = 'badge-penyesuaian';   $tipeIcon = 'fa-sliders';             $tipeTxt = 'Penyesuaian Stok';
                        } elseif (str_starts_with($nb, 'RCV-')) {
                            if (stripos($j['keterangan_gabung'] ?? '', 'Piutang') !== false) {
                                $tipeCls = 'badge-penjualan';     $tipeIcon = 'fa-hand-holding-dollar'; $tipeTxt = 'Penerimaan Piutang';
                            } else {
                                $tipeCls = 'badge-penerimaan';    $tipeIcon = 'fa-truck-ramp-box';      $tipeTxt = 'Penerimaan Barang';
                            }
                        } else {
                            $tipeCls = 'badge-penerimaan';    $tipeIcon = 'fa-truck-ramp-box';      $tipeTxt = 'Pembelian/Penerimaan';
                        }
                    ?>
                    <tr>
                        <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                        <td>
                            <a href="<?= BASEURL ?>/jurnal/detail/<?= urlencode($nb) ?>" class="no-bukti-link">
                                <i class="fas fa-file-lines me-1" style="color:#94a3b8;font-size:0.8rem;"></i><?= htmlspecialchars($nb) ?>
                            </a>
                            <?php if (!empty($j['keterangan_gabung'])): ?>
                            <div class="text-muted" style="font-size:0.72rem;max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($j['keterangan_gabung']) ?>">
                                <?= htmlspecialchars(mb_substr($j['keterangan_gabung'], 0, 70)) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-size:0.85rem;font-weight:600;color:#334155;"><?= date('d M Y', strtotime($j['tgl_transaksi'])) ?></div>
                            <div style="font-size:0.72rem;color:#94a3b8;"><?= date('H:i', strtotime($j['tgl_posting'])) ?> WIB</div>
                        </td>
                        <td>
                            <span class="badge <?= $tipeCls ?> rounded-pill px-3 py-1" style="font-size:0.75rem;">
                                <i class="fas <?= $tipeIcon ?> me-1"></i><?= $tipeTxt ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border fw-semibold" style="font-size:0.78rem;"><?= $j['jumlah_baris'] ?> baris</span>
                        </td>
                        <td class="text-end fw-semibold" style="color:#1d4ed8;font-size:0.85rem;">
                            <?= number_format($tDebet, 0, ',', '.') ?>
                        </td>
                        <td class="text-end fw-semibold" style="color:#0f766e;font-size:0.85rem;">
                            <?= number_format($tKredit, 0, ',', '.') ?>
                        </td>
                        <td class="text-center">
                            <?php if ($balanced): ?>
                                <span class="badge" style="background:#dcfce7;color:#166534;font-size:0.72rem;border-radius:20px;">
                                    <i class="fas fa-check-circle me-1"></i>Balance
                                </span>
                            <?php else: ?>
                                <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:0.72rem;border-radius:20px;">
                                    <i class="fas fa-triangle-exclamation me-1"></i>Tidak Balance
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center pe-4">
                            <a href="<?= BASEURL ?>/jurnal/detail/<?= urlencode($nb) ?>"
                               class="btn btn-sm rounded-3 fw-semibold"
                               style="background:#6366f1;color:#fff;font-size:0.78rem;padding:4px 12px;"
                               title="Lihat Detail Jurnal">
                                <i class="fas fa-eye me-1"></i>Detail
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

<?php $this->view('templates/footer', $data); ?>
