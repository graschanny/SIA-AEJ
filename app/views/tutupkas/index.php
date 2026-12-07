<style>
    .tutupkas-card {
        border-radius: 14px;
        border: none;
    }
    .badge-soft-success {
        background-color: #dcfce7;
        color: #15803d;
    }
    .badge-soft-warning {
        background-color: #fef3c7;
        color: #b45309;
    }
    .badge-soft-danger {
        background-color: #fee2e2;
        color: #dc2626;
    }
    .rekap-highlight {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 10px;
        border: 1px dashed #cbd5e1;
    }
</style>

<?php
$rekap = $data['rekap_shift'] ?? [
    'tunai' => [],
    'qris' => [],
    'piutang' => [],
    'total_tunai' => 0,
    'qty_tunai' => 0,
    'total_qris' => 0,
    'qty_qris' => 0,
    'total_piutang' => 0,
    'total_dp_tunai' => 0,
    'total_dp_qris' => 0,
    'total_sisa_piutang' => 0,
    'qty_piutang' => 0,
    'target_kas_laci' => 0,
    'total_omset_shift' => 0,
    'total_qty_shift' => 0,
];

$target_laci = floatval($rekap['target_kas_laci'] ?? 0);

// Cek status hari ini & status apakah kas sudah ditutup di database
$hari_ini = date('Y-m-d');
$is_hari_ini = ($data['tanggal_aktif'] == $hari_ini);
$sudah_tutup = !empty($data['sudah_tutup']);

// Ambil data riwayat jika sudah ditutup sebelumnya
$nominal_fisik_tersimpan = $sudah_tutup ? intval($data['sudah_tutup']['uang_fisik'] ?? $data['sudah_tutup']['total_fisik'] ?? 0) : 0;
$selisih_tersimpan = $sudah_tutup ? intval($data['sudah_tutup']['selisih'] ?? 0) : 0;
$waktu_tutup = $sudah_tutup && !empty($data['sudah_tutup']['waktu_tutup']) ? date('H:i:s', strtotime($data['sudah_tutup']['waktu_tutup'])) : null;
?>

<div class="container-fluid px-3 mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i><?= $data['judul']; ?>
            </h3>
            <small class="text-muted">Penyelarasan kas tunai laci kasir berdasarkan rincian transaksi shift (Tunai, QRIS, & Piutang).</small>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="<?= BASEURL; ?>/tutupkas/cetakTutupKasPdf/<?= $data['tanggal_aktif']; ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 fw-semibold shadow-sm">
                <i class="fas fa-print me-1"></i> Cetak Struk PDF
            </a>
            <?php if ($sudah_tutup) : ?>
                <div class="badge badge-soft-success border border-success border-opacity-25 fs-6 py-2 px-3 rounded-pill shadow-sm d-flex align-items-center gap-2">
                    <i class="fas fa-check-double text-success"></i>
                    <span>Ditutup Pukul: <strong><?= $waktu_tutup; ?> WIB</strong></span>
                </div>
            <?php else : ?>
                <div class="badge badge-soft-warning border border-warning border-opacity-25 fs-6 py-2 px-3 rounded-pill shadow-sm d-flex align-items-center gap-2">
                    <i class="fas fa-clock text-warning"></i>
                    <span>Shift Aktif / Belum Ditutup</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 1. RINCIAN PENJUALAN TUNAI -->
    <div class="card tutupkas-card shadow-sm mb-4 bg-white">
        <div class="card-header bg-white py-3 border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="p-2 rounded-3 bg-success bg-opacity-10 text-success d-inline-flex">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">1. Rincian Penjualan Tunai (Masuk Laci)</h6>
                    <small class="text-muted">Shift: <?= date('d/m/Y', strtotime($data['tanggal_aktif'])); ?> &bull; Uang tunai dari penjualan cash masuk langsung ke laci kasir.</small>
                </div>
            </div>
            <div class="text-end">
                <span class="text-muted small d-block" style="font-size: 0.72rem;">Total Penjualan Tunai</span>
                <span class="fw-bold text-success fs-5">Rp <?= number_format($rekap['total_tunai'], 0, ',', '.'); ?></span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light text-secondary" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4" style="width: 18%;">No. Nota</th>
                        <th style="width: 12%;">Waktu</th>
                        <th>Barang Terjual</th>
                        <th class="text-center" style="width: 10%;">Qty</th>
                        <th class="text-end pe-4" style="width: 18%;">Total Tunai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap['tunai'])) : ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-money-bill-wave opacity-25 fs-3 d-block mb-1"></i>
                                Tidak ada penjualan tunai pada tanggal shift ini.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($rekap['tunai'] as $row) : ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace px-2 py-1"><?= htmlspecialchars($row['no_nota']); ?></span>
                                </td>
                                <td class="text-muted small fw-semibold"><?= date('H:i', strtotime($row['tanggal'])); ?> WIB</td>
                                <td class="fw-medium text-dark small"><?= htmlspecialchars($row['daftar_barang'] ?: '-'); ?></td>
                                <td class="text-center fw-bold"><?= intval($row['total_qty']); ?></td>
                                <td class="text-end pe-4 fw-bold text-success">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. RINCIAN PENJUALAN QRIS -->
    <div class="card tutupkas-card shadow-sm mb-4 bg-white">
        <div class="card-header bg-white py-3 border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="p-2 rounded-3 bg-primary bg-opacity-10 text-primary d-inline-flex">
                    <i class="fas fa-qrcode"></i>
                </span>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold mb-0 text-dark">2. Rincian Penjualan QRIS (Midtrans)</h6>
                        <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">Non-Tunai (Tidak Ikut Diselaraskan)</span>
                    </div>
                    <small class="text-muted">Dana langsung masuk ke rekening bank/Midtrans, tidak berada di laci uang tunai.</small>
                </div>
            </div>
            <div class="text-end">
                <span class="text-muted small d-block" style="font-size: 0.72rem;">Total Penjualan QRIS</span>
                <span class="fw-bold text-primary fs-5">Rp <?= number_format($rekap['total_qris'], 0, ',', '.'); ?></span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light text-secondary" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4" style="width: 18%;">No. Nota</th>
                        <th style="width: 12%;">Waktu</th>
                        <th>Barang Terjual</th>
                        <th class="text-center" style="width: 10%;">Qty</th>
                        <th class="text-end pe-4" style="width: 18%;">Total QRIS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap['qris'])) : ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-qrcode opacity-25 fs-3 d-block mb-1"></i>
                                Tidak ada penjualan QRIS pada tanggal shift ini.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($rekap['qris'] as $row) : ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace px-2 py-1"><?= htmlspecialchars($row['no_nota']); ?></span>
                                </td>
                                <td class="text-muted small fw-semibold"><?= date('H:i', strtotime($row['tanggal'])); ?> WIB</td>
                                <td class="fw-medium text-dark small"><?= htmlspecialchars($row['daftar_barang'] ?: '-'); ?></td>
                                <td class="text-center fw-bold"><?= intval($row['total_qty']); ?></td>
                                <td class="text-end pe-4 fw-bold text-primary">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. RINCIAN PENJUALAN PIUTANG -->
    <div class="card tutupkas-card shadow-sm mb-4 bg-white">
        <div class="card-header bg-white py-3 border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="p-2 rounded-3 bg-warning bg-opacity-15 text-warning d-inline-flex">
                    <i class="fas fa-hand-holding-dollar"></i>
                </span>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold mb-0 text-dark">3. Rincian Penjualan Piutang (Kredit / Tempo)</h6>
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 0.7rem;">Hanya DP Tunai Masuk Laci</span>
                    </div>
                    <small class="text-muted">DP via QRIS & sisa piutang tidak ikut diselaraskan ke uang fisik laci.</small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 text-end">
                <div>
                    <span class="text-muted small d-block" style="font-size: 0.72rem;">DP Tunai (Laci)</span>
                    <span class="fw-bold text-success">Rp <?= number_format($rekap['total_dp_tunai'], 0, ',', '.'); ?></span>
                </div>
                <div>
                    <span class="text-muted small d-block" style="font-size: 0.72rem;">DP QRIS (Non-Laci)</span>
                    <span class="fw-bold text-primary">Rp <?= number_format($rekap['total_dp_qris'], 0, ',', '.'); ?></span>
                </div>
                <div>
                    <span class="text-muted small d-block" style="font-size: 0.72rem;">Total Sisa Piutang</span>
                    <span class="fw-bold text-danger">Rp <?= number_format($rekap['total_sisa_piutang'], 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light text-secondary" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4" style="width: 16%;">No. Nota</th>
                        <th style="width: 10%;">Waktu</th>
                        <th style="width: 16%;">Pelanggan</th>
                        <th>Barang Terjual</th>
                        <th class="text-end" style="width: 13%;">Total Nota</th>
                        <th class="text-end" style="width: 16%;">Uang Muka (DP)</th>
                        <th class="text-end pe-4" style="width: 13%;">Sisa Piutang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap['piutang'])) : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-hand-holding-dollar opacity-25 fs-3 d-block mb-1"></i>
                                Tidak ada penjualan piutang pada tanggal shift ini.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($rekap['piutang'] as $row) : ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace px-2 py-1"><?= htmlspecialchars($row['no_nota']); ?></span>
                                </td>
                                <td class="text-muted small fw-semibold"><?= date('H:i', strtotime($row['tanggal'])); ?> WIB</td>
                                <td class="fw-bold text-dark small"><?= htmlspecialchars($row['nama_pelanggan'] ?: 'Pelanggan'); ?></td>
                                <td class="fw-medium text-dark small"><?= htmlspecialchars($row['daftar_barang'] ?: '-'); ?></td>
                                <td class="text-end fw-semibold text-dark">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                <td class="text-end">
                                    <?php if ($row['dp_nominal'] > 0): ?>
                                        <span class="fw-bold <?= $row['is_dp_qris'] ? 'text-primary' : 'text-success'; ?>">
                                            Rp <?= number_format($row['dp_nominal'], 0, ',', '.'); ?>
                                        </span>
                                        <span class="badge <?= $row['is_dp_qris'] ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success'; ?> ms-1" style="font-size: 0.68rem;">
                                            <?= $row['dp_metode_label']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">Rp 0 (Tanpa DP)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4 fw-bold text-danger">Rp <?= number_format($row['sisa_piutang_awal'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. PENYELARASAN UANG FISIK KASIR -->
    <div class="row g-4 mb-4">
        <!-- Filter Tanggal -->
        <div class="col-lg-4 col-md-5">
            <div class="card tutupkas-card shadow-sm h-100 bg-white p-3">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-light-subtle">
                    <div class="p-2 rounded-3 bg-secondary bg-opacity-10 text-secondary">
                        <i class="fas fa-calendar-days"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Pilih Tanggal Shift</h6>
                        <small class="text-muted">Akses arsip atau shift hari ini</small>
                    </div>
                </div>

                <form action="<?= BASEURL; ?>/tutupkas" method="GET" class="mb-3">
                    <label for="tanggal" class="form-label small fw-bold text-secondary">Hari Penjualan:</label>
                    <input type="date" class="form-control fw-semibold mb-2 py-2" name="tanggal" id="tanggal"
                           value="<?= $data['tanggal_aktif']; ?>" onchange="this.form.submit()">
                    <small class="text-muted d-block">Pilih tanggal lain untuk meninjau status tutup kas sebelumnya.</small>
                </form>

                <div class="p-3 rekap-highlight small mt-auto">
                    <div class="fw-bold text-dark mb-2"><i class="fas fa-calculator me-1 text-primary"></i> Rincian Target Kas Laci:</div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Penjualan Tunai:</span>
                        <span class="fw-bold text-success">Rp <?= number_format($rekap['total_tunai'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">DP Piutang (Tunai):</span>
                        <span class="fw-bold text-success">Rp <?= number_format($rekap['total_dp_tunai'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-1.5 mt-1.5">
                        <span class="fw-bold text-dark">Target Uang di Laci:</span>
                        <span class="fw-bold text-danger">Rp <?= number_format($target_laci, 0, ',', '.'); ?></span>
                    </div>
                    <div class="text-muted mt-2" style="font-size: 0.72rem;">
                        <i class="fas fa-info-circle me-1"></i>Penjualan QRIS (Rp <?= number_format($rekap['total_qris'], 0, ',', '.'); ?>), DP QRIS (Rp <?= number_format($rekap['total_dp_qris'], 0, ',', '.'); ?>), dan Sisa Piutang (Rp <?= number_format($rekap['total_sisa_piutang'], 0, ',', '.'); ?>) tidak masuk laci tunai.
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Eksekusi Tutup Kas -->
        <div class="col-lg-8 col-md-7">
            <div class="card tutupkas-card shadow-sm h-100 bg-white">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-3 <?= $sudah_tutup ? 'bg-success bg-opacity-10 text-success' : 'bg-primary bg-opacity-10 text-primary'; ?>">
                            <i class="fas fa-vault"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">4. Penyelarasan Uang Fisik Kasir (Hanya Uang Tunai Laci)</h6>
                            <small class="text-muted">Hitung total uang tunai riil yang ada di laci kasir saat ini</small>
                        </div>
                    </div>
                    <span class="badge <?= $sudah_tutup ? 'badge-soft-success' : 'badge-soft-warning'; ?> rounded-pill px-3 py-1 fw-semibold">
                        <?= $sudah_tutup ? "Terkunci: {$waktu_tutup} WIB" : 'Menunggu Eksekusi'; ?>
                    </span>
                </div>

                <div class="card-body px-4 pt-0">
                    <?php if ($sudah_tutup) : ?>
                        <div class="alert alert-success border-0 bg-success bg-opacity-10 d-flex align-items-center gap-2 py-2 px-3 rounded-3 small mb-3 text-success">
                            <i class="fas fa-circle-check fs-6"></i>
                            <span>Kas telah ditutup pada <strong><?= date('d M Y', strtotime($data['sudah_tutup']['tanggal'])); ?></strong> pukul <strong><?= $waktu_tutup; ?> WIB</strong>.</span>
                        </div>
                    <?php elseif (!$is_hari_ini) : ?>
                        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 d-flex align-items-center gap-2 py-2 px-3 rounded-3 small mb-3 text-warning-emphasis">
                            <i class="fas fa-lock fs-6"></i>
                            <span>Riwayat masa lalu terkunci otomatis dan tidak dapat disubmit ulang.</span>
                        </div>
                    <?php endif; ?>

                    <form action="<?= BASEURL; ?>/tutupkas/simpan" method="POST" id="form-simpan-tutup-kas">
                        <input type="hidden" name="tanggal_tutup" value="<?= $data['tanggal_aktif']; ?>">

                        <div class="row g-3 mb-3">
                            <!-- Target Uang Tunai Sistem (Laci) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Target Uang Tunai Laci (Sistem):</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold bg-light text-muted border-light-subtle">Rp</span>
                                    <input type="text" class="form-control fw-bold fs-5 bg-light text-danger border-light-subtle"
                                           id="uang-sistem-tampil" value="<?= number_format($target_laci, 0, ',', '.'); ?>" readonly>
                                    <input type="hidden" name="total_sistem" id="uang-sistem-asli" value="<?= (int)$target_laci; ?>">
                                </div>
                                <small class="text-muted" style="font-size: 0.74rem;">Akumulasi Penjualan Tunai + DP Piutang Tunai</small>
                            </div>

                            <!-- Input Uang Fisik Tunai Laci (dengan titik pemisah ribuan) -->
                            <div class="col-md-6">
                                <label for="uang_fisik" class="form-label small fw-bold text-dark">Uang Fisik Tunai Dihitung (Laci):</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold <?= ($is_hari_ini && !$sudah_tutup) ? 'bg-primary text-white' : 'bg-light text-muted'; ?>">Rp</span>
                                    <input type="text" inputmode="numeric"
                                           class="form-control fw-bold fs-5 text-end <?= ($is_hari_ini && !$sudah_tutup) ? 'border-primary text-primary' : 'bg-light text-secondary border-light-subtle'; ?>"
                                           name="uang_fisik" id="uang_fisik" placeholder="0"
                                           value="<?= $sudah_tutup ? number_format($nominal_fisik_tersimpan, 0, ',', '.') : ''; ?>"
                                           required autocomplete="off"
                                           <?= (!$is_hari_ini || $sudah_tutup) ? 'readonly' : ''; ?>>
                                </div>
                                <small class="text-muted" style="font-size: 0.74rem;">Ketik nominal tanpa .00 (otomatis berformat titik ribuan, misal 200.000)</small>
                            </div>
                        </div>

                        <!-- FOOTER ACTION & HASIL SELISIH -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 border-top border-light-subtle gap-3">
                            <div>
                                <span class="small text-muted d-block fw-semibold">Status Selisih Kas Laci:</span>
                                <?php if ($sudah_tutup) : ?>
                                    <h4 class="fw-bold mb-0 <?= $selisih_tersimpan == 0 ? 'text-success' : ($selisih_tersimpan > 0 ? 'text-primary' : 'text-danger'); ?>">
                                        <?= $selisih_tersimpan >= 0 ? 'Rp ' . number_format($selisih_tersimpan, 0, ',', '.') : '- Rp ' . number_format(abs($selisih_tersimpan), 0, ',', '.'); ?>
                                        <span class="fs-6 fw-normal">(<?= $selisih_tersimpan == 0 ? 'Cocok / Pas' : ($selisih_tersimpan > 0 ? 'Surplus' : 'Minus'); ?>)</span>
                                    </h4>
                                <?php else : ?>
                                    <h4 class="fw-bold mb-0 text-muted" id="txt-selisih">Rp 0</h4>
                                <?php endif; ?>
                                <input type="hidden" name="selisih" id="input-selisih" value="<?= $selisih_tersimpan; ?>">
                            </div>

                            <div>
                                <?php if ($sudah_tutup) : ?>
                                    <button type="button" class="btn btn-success fw-bold px-4 py-2 rounded-3 shadow-sm" disabled>
                                        <i class="fas fa-lock me-1"></i> Kas Selesai Ditutup
                                    </button>
                                <?php elseif ($is_hari_ini) : ?>
                                    <button type="submit" class="btn btn-danger fw-bold px-4 py-2 rounded-3 shadow-sm" onclick="return confirm('Apakah hitungan uang tunai di laci sudah selesai diperiksa? Setelah disimpan, shift akan terkunci.');">
                                        <i class="fas fa-box-archive me-1"></i> Simpan & Tutup Kas
                                    </button>
                                <?php else : ?>
                                    <button type="button" class="btn btn-secondary fw-bold px-4 py-2 rounded-3" disabled>
                                        <i class="fas fa-lock me-1"></i> Terkunci
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputUangFisik = document.getElementById('uang_fisik');
    if (!inputUangFisik || inputUangFisik.readOnly) return;

    const inputUangSistem = parseInt(document.getElementById('uang-sistem-asli').value, 10) || 0;
    const txtSelisih = document.getElementById('txt-selisih');
    const inputSelisih = document.getElementById('input-selisih');

    function formatRibuan(val) {
        const clean = (val || '').toString().replace(/[^0-9]/g, '').replace(/^0+(?=\d)/, '');
        return clean ? clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    }

    function updateSelisih() {
        const raw = (inputUangFisik.value || '').replace(/[^0-9]/g, '');
        const uangFisik = parseInt(raw, 10) || 0;
        const selisih = uangFisik - inputUangSistem;
        inputSelisih.value = selisih;

        if (selisih === 0) {
            txtSelisih.innerText = 'Rp 0 (Cocok / Pas)';
            txtSelisih.className = 'fw-bold mb-0 text-success';
        } else if (selisih > 0) {
            txtSelisih.innerText = '+ Rp ' + selisih.toLocaleString('id-ID') + ' (Surplus)';
            txtSelisih.className = 'fw-bold mb-0 text-primary';
        } else {
            txtSelisih.innerText = '- Rp ' + Math.abs(selisih).toLocaleString('id-ID') + ' (Minus)';
            txtSelisih.className = 'fw-bold mb-0 text-danger';
        }
    }

    inputUangFisik.addEventListener('input', function() {
        this.value = formatRibuan(this.value);
        updateSelisih();
    });

    updateSelisih();
});
</script>