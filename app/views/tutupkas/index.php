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
// Hitung total pendapatan dari sistem
$total_sistem = 0;
$total_qty = 0;
if (!empty($data['detail_barang'])) {
    foreach ($data['detail_barang'] as $row) {
        $total_sistem += $row['subtotal'];
        $total_qty += $row['jumlah'];
    }
}

// Cek status hari ini & status apakah kas sudah ditutup di database
$hari_ini = date('Y-m-d');
$is_hari_ini = ($data['tanggal_aktif'] == $hari_ini);
$sudah_tutup = !empty($data['sudah_tutup']);

// Ambil data riwayat jika sudah ditutup sebelumnya
$nominal_fisik_tersimpan = $sudah_tutup ? ($data['sudah_tutup']['uang_fisik'] ?? $data['sudah_tutup']['total_fisik'] ?? 0) : '';
$selisih_tersimpan = $sudah_tutup ? ($data['sudah_tutup']['selisih'] ?? 0) : 0;
$waktu_tutup = $sudah_tutup && !empty($data['sudah_tutup']['waktu_tutup']) ? date('H:i:s', strtotime($data['sudah_tutup']['waktu_tutup'])) : null;
?>

<div class="container-fluid px-3 mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i><?= $data['judul']; ?>
            </h3>
            <small class="text-muted">Penyelarasan kas fisik laci kasir dengan transaksi sistem sebelum pergantian shift.</small>
        </div>
        
        <!-- Status Shift Badge -->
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

    <!-- TAHAP 1: RINCIAN PENJUALAN UNTUK AUDIT FISIK -->
    <div class="card tutupkas-card shadow-sm mb-4 bg-white">
        <div class="card-header bg-white py-3 border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-list-check me-2 text-primary"></i> 1. Rincian Penjualan (Shift: <?= date('d/m/Y', strtotime($data['tanggal_aktif'])); ?>)
                </h6>
                <small class="text-muted">Periksa seluruh transaksi sebelum menghitung uang fisik laci kasir.</small>
            </div>
            <div>
                <a href="<?= BASEURL; ?>/tutupkas/cetakTutupKasPdf/<?= $data['tanggal_aktif']; ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                    <i class="fas fa-print me-1"></i> Cetak Struk PDF
                </a>
            </div>
        </div>

        <div class="table-responsive px-3">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light rounded-3" style="font-size: 0.85rem;">
                    <tr>
                        <th width="20%" class="border-0">No. Nota</th>
                        <th width="35%" class="border-0">Nama Barang</th>
                        <th width="10%" class="text-center border-0">Qty</th>
                        <th width="15%" class="text-end border-0">Harga Satuan</th>
                        <th width="20%" class="text-end border-0 pe-3">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['detail_barang'])) : ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fas fa-receipt fs-1 text-secondary opacity-50 mb-2 d-block"></i>
                                <span class="fw-semibold">Belum ada transaksi penjualan pada tanggal shift ini.</span>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['detail_barang'] as $row) : ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 0.75rem;">
                                        <?= $row['no_nota']; ?>
                                    </span>
                                </td>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td class="text-center fw-bold"><?= $row['jumlah']; ?></td>
                                <td class="text-end text-muted">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                                <td class="text-end fw-bold text-dark pe-3">Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- REKAPITULASI SUMMARY BAR -->
        <?php if (!empty($data['detail_barang'])) : ?>
            <div class="p-3 mx-3 mb-3 rekap-highlight mt-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-secondary small text-uppercase fw-bold">Rekapitulasi:</span>
                        <span class="badge bg-primary px-3 py-1 rounded-pill fw-semibold"><?= $total_qty; ?> Pcs Terjual</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-secondary small text-uppercase fw-bold">Target Kas Sistem:</span>
                        <h4 class="mb-0 fw-bold text-danger">Rp <?= number_format($total_sistem, 0, ',', '.'); ?></h4>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- TAHAP 2: PENYELARASAN UANG FISIK & KUNCI SHIFT -->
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
                
                <form action="<?= BASEURL; ?>/tutupkas" method="GET" class="mb-0">
                    <label for="tanggal" class="form-label small fw-bold text-secondary">Hari Penjualan:</label>
                    <input type="date" class="form-control fw-semibold mb-2 py-2" name="tanggal" id="tanggal" 
                           value="<?= $data['tanggal_aktif']; ?>" onchange="this.form.submit()">
                    <small class="text-muted d-block">Pilih tanggal lain untuk meninjau status tutup kas sebelumnya.</small>
                </form>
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
                            <h6 class="fw-bold mb-0 text-dark">2. Penyelarasan Fisik Uang Kasir</h6>
                            <small class="text-muted">Masukkan uang riil di laci kasir</small>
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
                            <!-- Total Sistem -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Target Sistem (Harus Ada):</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold bg-light text-muted border-light-subtle">Rp</span>
                                    <input type="text" class="form-control fw-bold fs-5 bg-light text-danger border-light-subtle" 
                                           id="uang-sistem-tampil" value="<?= number_format($total_sistem, 0, ',', '.'); ?>" readonly>
                                    <input type="hidden" name="total_sistem" id="uang-sistem-asli" value="<?= $total_sistem; ?>">
                                </div>
                            </div>

                            <!-- Input Fisik -->
                            <div class="col-md-6">
                                <label for="uang_fisik" class="form-label small fw-bold text-dark">Uang Fisik Dihitung (Laci):</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold <?= ($is_hari_ini && !$sudah_tutup) ? 'bg-primary text-white' : 'bg-light text-muted'; ?>">Rp</span>
                                    <input type="number" class="form-control fw-bold fs-5 <?= ($is_hari_ini && !$sudah_tutup) ? 'border-primary' : 'bg-light text-secondary border-light-subtle'; ?>" 
                                           name="uang_fisik" id="uang_fisik" placeholder="0" 
                                           value="<?= $sudah_tutup ? $nominal_fisik_tersimpan : ''; ?>"
                                           required autocomplete="off" 
                                           <?= (!$is_hari_ini || $sudah_tutup) ? 'disabled readonly' : ''; ?>>
                                </div>
                            </div>
                        </div>

                        <!-- FOOTER ACTION & HASIL SELISIH -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 border-top border-light-subtle gap-3">
                            <div>
                                <span class="small text-muted d-block fw-semibold">Status Selisih Kas:</span>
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
                                    <button type="submit" class="btn btn-danger fw-bold px-4 py-2 rounded-3 shadow-sm" onclick="return confirm('Apakah hitungan uang laci sudah selesai diperiksa? Setelah disimpan, shift akan terkunci dengan jam saat ini.');">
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
    if (!inputUangFisik || inputUangFisik.disabled) return;
    
    const inputUangSistem = parseInt(document.getElementById('uang-sistem-asli').value) || 0;
    const txtSelisih = document.getElementById('txt-selisih');
    const inputSelisih = document.getElementById('input-selisih');

    inputUangFisik.addEventListener('input', function() {
        const uangFisik = parseInt(this.value) || 0;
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
    });
});
</script>