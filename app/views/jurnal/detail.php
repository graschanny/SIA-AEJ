<?php $this->view('templates/header', $data); ?>

<style>
.detail-header-card {
    background: #1e293b;
    color: #fff;
    border-radius: 16px;
    padding: 1.4rem 1.8rem;
    box-shadow: 0 4px 20px rgba(30,41,59,0.18);
    position: relative;
    overflow: hidden;
}
.detail-header-card::before {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 130px; height: 130px;
    background: rgba(99,102,241,0.2);
    border-radius: 50%;
}
.no-bukti-badge {
    font-family: 'Courier New', monospace;
    font-size: 1.4rem;
    font-weight: 900;
    letter-spacing: 1px;
    color: #fff;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 10px;
    padding: 6px 18px;
    display: inline-block;
    margin-top: 6px;
}

.tbl-detail thead th {
    background: #1e293b;
    color: #cbd5e1;
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    border: none;
    white-space: nowrap;
}
.tbl-detail tbody tr:hover { background: #f8faff; }
.tbl-detail td { font-size: 0.88rem; vertical-align: middle; }
.tbl-detail .row-debet  td { border-left: 3px solid #3b82f6; }
.tbl-detail .row-kredit td { border-left: 3px solid #10b981; padding-left: calc(1rem + 20px) !important; }

.total-row td {
    font-weight: 800;
    font-size: 0.92rem;
    background: #fef9c3 !important;
    color: #1e293b;
}
.total-row-unbalanced td {
    background: #fee2e2 !important;
    color: #991b1b;
}

.info-pill {
    background: rgba(255,255,255,0.12);
    border-radius: 8px;
    padding: 6px 14px;
    font-size: 0.8rem;
}
.info-pill .label { color: #94a3b8; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; }
.info-pill .value { color: #fff; font-weight: 700; }

.balanced-banner {
    background: #dcfce7;
    border: 1px solid #86efac;
    color: #166534;
    border-radius: 12px;
    padding: 10px 18px;
    font-weight: 700;
    font-size: 0.9rem;
}
.unbalanced-banner {
    background: #fee2e2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    border-radius: 12px;
    padding: 10px 18px;
    font-weight: 700;
    font-size: 0.9rem;
}

@media print {
    .no-print { display: none !important; }
    .detail-header-card { background: #f1f5f9 !important; color: #1e293b !important; box-shadow: none; border: 2px solid #1e293b; }
    .no-bukti-badge { color: #1e293b !important; background: #e2e8f0 !important; }
    .info-pill { background: #f1f5f9 !important; border: 1px solid #e2e8f0; }
    .info-pill .label, .info-pill .value { color: #1e293b !important; }
}
</style>

<?php
$noBukti    = $data['no_bukti']    ?? '';
$baris      = $data['baris']       ?? [];
$tDebet     = $data['total_debet'] ?? 0;
$tKredit    = $data['total_kredit'] ?? 0;
$isBalanced = $data['is_balanced'] ?? false;
$tipeLabel  = $data['tipe_label']  ?? 'Umum';

$tglTrx     = !empty($baris) ? $baris[0]['tgl_transaksi'] : null;
$tglPosting = !empty($baris) ? $baris[0]['tgl_posting']   : null;
?>

<!-- BREADCRUMB -->
<nav aria-label="breadcrumb" class="mb-3 no-print">
    <ol class="breadcrumb" style="font-size:0.82rem;">
        <li class="breadcrumb-item"><a href="<?= BASEURL ?>/jurnal" class="text-decoration-none"><i class="fas fa-scroll me-1"></i>Jurnal Umum</a></li>
        <li class="breadcrumb-item active"><?= htmlspecialchars($noBukti) ?></li>
    </ol>
</nav>

<!-- HEADER CARD -->
<div class="detail-header-card mb-4">
    <div class="row align-items-center g-3">
        <div class="col-md-5">
            <div style="color:#94a3b8;font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;">
                <i class="fas fa-file-invoice me-1"></i>Jurnal Transaksi Sdh Posting
            </div>
            <div class="no-bukti-badge mt-2"><?= htmlspecialchars($noBukti) ?></div>
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-wrap gap-2">
                <div class="info-pill">
                    <div class="label">Jenis</div>
                    <div class="value"><?= htmlspecialchars($tipeLabel) ?></div>
                </div>
                <?php if ($tglTrx): ?>
                <div class="info-pill">
                    <div class="label">Tgl Transaksi</div>
                    <div class="value"><?= date('d-m-Y', strtotime($tglTrx)) ?></div>
                </div>
                <?php endif; ?>
                <?php if ($tglPosting): ?>
                <div class="info-pill">
                    <div class="label">Tgl Posting</div>
                    <div class="value"><?= date('d-m-Y H:i', strtotime($tglPosting)) ?></div>
                </div>
                <?php endif; ?>
                <div class="info-pill">
                    <div class="label">Jml Baris</div>
                    <div class="value"><?= count($baris) ?> baris</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BALANCE STATUS -->
<div class="mb-3 no-print">
    <?php if ($isBalanced): ?>
    <div class="balanced-banner d-flex align-items-center gap-2">
        <i class="fas fa-check-circle fa-lg"></i>
        JURNAL SEIMBANG (BALANCED) — Total Debet = Total Kredit = Rp <?= number_format($tDebet, 0, ',', '.') ?>
    </div>
    <?php else: ?>
    <div class="unbalanced-banner d-flex align-items-center gap-2">
        <i class="fas fa-triangle-exclamation fa-lg"></i>
        PERINGATAN: JURNAL TIDAK SEIMBANG — Selisih Rp <?= number_format(abs($tDebet - $tKredit), 0, ',', '.') ?>
    </div>
    <?php endif; ?>
</div>

<!-- TABEL BARIS JURNAL -->
<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-header border-0 py-3 px-4 d-flex align-items-center justify-content-between no-print" style="background:#f8fafc;border-radius:16px 16px 0 0;">
        <span class="fw-bold" style="color:#1e293b;font-size:0.92rem;">
            <i class="fas fa-table-list me-2 text-muted"></i>Rincian Baris Akun
        </span>
        <div class="d-flex gap-2">
            <a href="<?= BASEURL ?>/jurnal" class="btn btn-sm btn-outline-secondary rounded-3">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-primary rounded-3">
                <i class="fas fa-print me-1"></i>Cetak
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 tbl-detail" id="tabelDetailJurnal">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:46px;">No</th>
                        <th style="width:90px;">No. Rek</th>
                        <th>Keterangan Rekening</th>
                        <th>Keterangan Transaksi</th>
                        <th class="text-end" style="width:160px;">Debet (Rp)</th>
                        <th class="text-end pe-4" style="width:160px;">Kredit (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($baris)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 d-block" style="opacity:0.3;"></i>
                            Tidak ada data jurnal untuk nomor bukti ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($baris as $i => $b):
                        $isDebet  = floatval($b['debet'])  > 0;
                        $isKredit = floatval($b['kredit']) > 0;
                        $rowClass = $isDebet ? 'row-debet' : ($isKredit ? 'row-kredit' : '');
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                        <td>
                            <span class="badge bg-light text-dark border fw-bold" style="font-family:monospace;font-size:0.82rem;letter-spacing:0.5px;">
                                <?= htmlspecialchars($b['kode_akun']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold" style="color:#1e293b;">
                                <?php if (!empty($b['nama_akun'])): ?>
                                    <?= htmlspecialchars($b['nama_akun']) ?>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">Akun tidak ditemukan</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($b['kelompok_akun'])): ?>
                            <small class="text-muted" style="font-size:0.72rem;"><?= htmlspecialchars($b['kelompok_akun']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td style="color:#475569;"><?= htmlspecialchars($b['keterangan'] ?? '-') ?></td>
                        <td class="text-end fw-semibold" style="color:#1d4ed8;font-size:0.88rem;">
                            <?= floatval($b['debet']) > 0 ? number_format(floatval($b['debet']), 0, ',', '.') : '<span class="text-muted">—</span>' ?>
                        </td>
                        <td class="text-end pe-4 fw-semibold" style="color:#0f766e;font-size:0.88rem;">
                            <?= floatval($b['kredit']) > 0 ? number_format(floatval($b['kredit']), 0, ',', '.') : '<span class="text-muted">—</span>' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
                <!-- TOTAL ROW -->
                <?php if (!empty($baris)): ?>
                <tfoot>
                    <tr class="<?= $isBalanced ? 'total-row' : 'total-row total-row-unbalanced' ?>">
                        <td colspan="4" class="ps-4 text-end">
                            <i class="fas fa-sigma me-2"></i>
                            <strong>TOTAL</strong>
                            <?php if (!$isBalanced): ?>
                                &nbsp;<span style="font-size:0.78rem;font-weight:400;">(⚠ Tidak Seimbang! Selisih: Rp <?= number_format(abs($tDebet - $tKredit), 0, ',', '.') ?>)</span>
                            <?php else: ?>
                                &nbsp;<span style="font-size:0.78rem;font-weight:400;color:#166534;">✓ Seimbang</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end" style="font-size:0.95rem;color:#1d4ed8;">
                            <?= number_format($tDebet, 0, ',', '.') ?>
                        </td>
                        <td class="text-end pe-4" style="font-size:0.95rem;color:#0f766e;">
                            <?= number_format($tKredit, 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Navigasi bawah -->
<div class="d-flex justify-content-between align-items-center mt-3 no-print">
    <a href="<?= BASEURL ?>/jurnal" class="btn btn-outline-secondary rounded-3">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Jurnal
    </a>
    <button onclick="window.print()" class="btn rounded-3 fw-semibold" style="background:#6366f1;color:#fff;">
        <i class="fas fa-print me-2"></i>Cetak Jurnal
    </button>
</div>

<?php $this->view('templates/footer', $data); ?>

