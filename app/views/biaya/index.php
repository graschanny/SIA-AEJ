<style>
    .card-stat-biaya {
        border-radius: 14px;
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-stat-biaya:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
    }
    .table-modern thead th {
        background-color: #1e293b;
        color: #f8fafc;
        font-weight: 600;
        font-size: 0.88rem;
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
        font-size: 0.95rem;
        border-color: #f1f5f9;
    }
    .badge-no-bukti {
        background-color: #f1f5f9;
        color: #0f172a;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 0.88rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .badge-beban {
        background-color: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }
    .badge-kas {
        background-color: rgba(16, 185, 129, 0.12);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .journal-preview-card {
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        padding: 12px 16px;
    }
</style>

<div class="container-fluid px-3 mt-3">

    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark">
                <i class="fas fa-hand-holding-dollar text-primary me-2"></i>Transaksi Biaya Operasional
            </h3>
            <small class="text-muted">Pencatatan pengeluaran operasional toko (gaji, listrik, air, sewa) dengan otomatisasi jurnal akuntansi.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBiaya">
                <i class="fas fa-plus me-1"></i> Catat Biaya Baru
            </button>
        </div>
    </div>

    <!-- FLASH NOTIFIKASI -->
    <?php if (isset($_SESSION['flash_biaya'])) : ?>
        <div class="alert alert-<?= $_SESSION['flash_biaya']['type']; ?> alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="fas fa-<?= $_SESSION['flash_biaya']['type'] === 'success' ? 'circle-check' : 'circle-exclamation'; ?> fs-5"></i>
            <div><?= $_SESSION['flash_biaya']['pesan']; ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_biaya']); ?>
    <?php endif; ?>

    <!-- RINGKASAN STATISTIK -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-stat-biaya shadow-sm bg-white p-3 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Total Pengeluaran Biaya</div>
                        <h4 class="fw-bold text-danger mb-0">
                            Rp <?= number_format($data['summary']['total_nominal'] ?? 0, 0, ',', '.'); ?>
                        </h4>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="fas fa-money-bill-wave fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat-biaya shadow-sm bg-white p-3 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Total Transaksi Dicatat</div>
                        <h4 class="fw-bold text-dark mb-0">
                            <?= $data['summary']['total_transaksi'] ?? 0; ?> Transaksi
                        </h4>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="fas fa-receipt fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat-biaya shadow-sm bg-white p-3 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Akun Beban Tersedia (COA 6xx)</div>
                        <h4 class="fw-bold text-success mb-0">
                            <?= count($data['akun_beban']); ?> Akun
                        </h4>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="fas fa-tags fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KARTU TABEL UTAMA -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        
        <!-- Filter Bar -->
        <div class="p-3 border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-3">
            <form action="<?= BASEURL; ?>/biaya" method="get" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-light text-muted">Dari</span>
                    <input type="date" class="form-control" name="start_date" value="<?= htmlspecialchars($data['start_date'] ?? ''); ?>">
                </div>
                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-light text-muted">Sampai</span>
                    <input type="date" class="form-control" name="end_date" value="<?= htmlspecialchars($data['end_date'] ?? ''); ?>">
                </div>
                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <?php if (!empty($data['start_date']) || !empty($data['end_date'])) : ?>
                    <a href="<?= BASEURL; ?>/biaya" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</a>
                <?php endif; ?>
            </form>

            <div style="min-width: 250px;">
                <input type="text" id="cariBiaya" class="form-control form-control-sm rounded-3" placeholder="Cari no. bukti atau keterangan..." autocomplete="off">
            </div>
        </div>

        <!-- Tabel Riwayat Biaya -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-modern align-middle mb-0" id="tabelBiaya">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="14%">No. Bukti</th>
                            <th width="11%">Tanggal</th>
                            <th width="20%">Akun Beban (Debet)</th>
                            <th width="16%">Sumber Dana (Kredit)</th>
                            <th width="14%" class="text-end">Nominal Biaya</th>
                            <th width="12%">Keterangan</th>
                            <th width="8%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($data['biaya'] as $row) : ?>
                            <tr class="baris-biaya"
                                data-bukti="<?= strtolower(htmlspecialchars($row['no_bukti'])); ?>"
                                data-ket="<?= strtolower(htmlspecialchars($row['keterangan'] ?? '')); ?>"
                                data-beban="<?= strtolower(htmlspecialchars($row['nama_akun_beban'] ?? '')); ?>">
                                <td class="text-center text-muted fw-semibold"><?= $no++; ?></td>
                                <td>
                                    <span class="badge-no-bukti"><?= htmlspecialchars($row['no_bukti']); ?></span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($row['tgl_transaksi'])); ?></td>
                                <td>
                                    <span class="badge badge-beban rounded-pill px-3 py-1 fs-7 fw-semibold">
                                        <?= htmlspecialchars($row['kode_akun_beban']); ?> - <?= htmlspecialchars($row['nama_akun_beban'] ?? 'Beban'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-kas rounded-pill px-3 py-1 fs-7 fw-semibold">
                                        <?= htmlspecialchars($row['kode_akun_kas']); ?> - <?= htmlspecialchars($row['nama_akun_kas'] ?? 'Kas/Bank'); ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-danger">
                                    Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($row['keterangan'] ?: '-'); ?></small>
                                </td>
                                <td class="text-center">
                                    <a href="<?= BASEURL; ?>/biaya/hapus/<?= $row['id_biaya']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi biaya <?= htmlspecialchars($row['no_bukti']); ?>? Data jurnal terkait juga akan dibatalkan.');"
                                       title="Hapus Transaksi">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($data['biaya'])) : ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fs-2 mb-2 text-secondary opacity-50"></i><br>
                                    Belum ada transaksi biaya operasional yang dicatat.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Total <b><?= count($data['biaya']); ?></b> transaksi biaya dicatat
            </small>
            <small class="text-muted">
                <i class="fas fa-check-double text-success me-1"></i>Setiap transaksi biaya otomatis tercatat ke <b>tabel_jurnal</b> secara seimbang (Debet = Kredit).
            </small>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL TAMBAH BIAYA OPERASIONAL             -->
<!-- ========================================== -->
<div class="modal fade" id="modalTambahBiaya" tabindex="-1" aria-labelledby="judulModalTambah" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="judulModalTambah">Input Biaya Operasional</h5>
                        <small class="text-muted">Mencatat pengeluaran operasional toko</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= BASEURL; ?>/biaya/simpan" method="post" id="formTambahBiaya">
                <div class="modal-body px-4 py-3">
                    
                    <div class="row">
                        <!-- No. Bukti -->
                        <div class="col-md-6 mb-3">
                            <label for="no_bukti" class="form-label fw-semibold">No. Bukti / Ref</label>
                            <input type="text" class="form-control rounded-3 bg-light fw-bold" id="no_bukti" name="no_bukti" value="<?= htmlspecialchars($data['no_bukti_otomatis']); ?>" required>
                        </div>

                        <!-- Tanggal Transaksi -->
                        <div class="col-md-6 mb-3">
                            <label for="tgl_transaksi" class="form-label fw-semibold">Tanggal Transaksi <span class="text-danger">*</span></label>
                            <input type="date" class="form-control rounded-3" id="tgl_transaksi" name="tgl_transaksi" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <!-- Jenis Biaya / Akun Beban (COA Kepala 6) -->
                    <div class="mb-3">
                        <label for="kode_akun_beban" class="form-label fw-semibold">
                            Jenis Biaya / Akun Beban <span class="text-danger">*</span>
                        </label>
                        <select class="form-select rounded-3" id="kode_akun_beban" name="kode_akun_beban" required>
                            <option value="" disabled selected>-- Pilih Akun Beban (COA Kepala 6) --</option>
                            <?php foreach ($data['akun_beban'] as $acc) : ?>
                                <option value="<?= htmlspecialchars($acc['kode_akun']); ?>" data-nama="<?= htmlspecialchars($acc['nama_akun']); ?>">
                                    [<?= htmlspecialchars($acc['kode_akun']); ?>] <?= htmlspecialchars($acc['nama_akun']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text" style="font-size: 0.75rem;">
                            Akun beban operasional (contoh: Beban Listrik, Beban Gaji, Beban Sewa, dll).
                        </div>
                    </div>

                    <!-- Sumber Dana / Akun Pembayaran (Kas/Bank) -->
                    <div class="mb-3">
                        <label for="kode_akun_kas" class="form-label fw-semibold">
                            Akun Pembayaran (Kas / Bank) <span class="text-danger">*</span>
                        </label>
                        <select class="form-select rounded-3" id="kode_akun_kas" name="kode_akun_kas" required>
                            <option value="" disabled>-- Pilih Akun Kas / Bank --</option>
                            <?php foreach ($data['akun_kas'] as $acc) : ?>
                                <option value="<?= htmlspecialchars($acc['kode_akun']); ?>" data-nama="<?= htmlspecialchars($acc['nama_akun']); ?>" <?= $acc['kode_akun'] === '101' ? 'selected' : ''; ?>>
                                    [<?= htmlspecialchars($acc['kode_akun']); ?>] <?= htmlspecialchars($acc['nama_akun']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text" style="font-size: 0.75rem;">
                            Kas atau rekening bank yang digunakan untuk membayar biaya.
                        </div>
                    </div>

                    <!-- Nominal Biaya -->
                    <div class="mb-3">
                        <label for="nominal" class="form-label fw-semibold">
                            Nominal Pengeluaran <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted fw-bold">Rp</span>
                            <input type="text" inputmode="numeric" class="form-control text-end fw-bold" id="nominal" name="nominal" placeholder="Contoh: 150.000" autocomplete="off" required>
                        </div>
                    </div>

                    <!-- Keterangan / Deskripsi -->
                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold">Keterangan / Catatan</label>
                        <input type="text" class="form-control rounded-3" id="keterangan" name="keterangan" placeholder="Contoh: Pembayaran tagihan listrik & wifi bulan Oktober">
                    </div>

                    <!-- Preview Jurnal Otomatis -->
                    <div class="journal-preview-card mt-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <small class="fw-bold text-dark">
                                <i class="fas fa-wand-magic-sparkles text-primary me-1"></i>Otomatisasi Jurnal Double-Entry:
                            </small>
                            <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size: 0.7rem;">Auto-Journal</span>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span><b>[Debet]</b> <span id="previewAkunBeban">Akun Beban</span></span>
                            <span class="fw-bold text-danger" id="previewNominalDebet">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between small text-muted">
                            <span class="ps-3">&bull; <b>[Kredit]</b> <span id="previewAkunKas">Kas</span></span>
                            <span class="fw-bold text-dark" id="previewNominalKredit">Rp 0</span>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">
                        <i class="fas fa-save me-1"></i> Simpan Transaksi & Jurnal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Live Search
    const inputCari = document.getElementById('cariBiaya');
    const rows = document.querySelectorAll('.baris-biaya');

    if (inputCari) {
        inputCari.addEventListener('input', function() {
            const keyword = this.value.trim().toLowerCase();
            rows.forEach(row => {
                const bukti = row.getAttribute('data-bukti');
                const ket = row.getAttribute('data-ket');
                const beban = row.getAttribute('data-beban');
                if (keyword === '' || bukti.includes(keyword) || ket.includes(keyword) || beban.includes(keyword)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // 2. Live Preview Jurnal di Modal
    const selectBeban = document.getElementById('kode_akun_beban');
    const selectKas = document.getElementById('kode_akun_kas');
    const inputNominal = document.getElementById('nominal');
    const previewBeban = document.getElementById('previewAkunBeban');
    const previewKas = document.getElementById('previewAkunKas');
    const previewNominalDebet = document.getElementById('previewNominalDebet');
    const previewNominalKredit = document.getElementById('previewNominalKredit');

    function formatRibuanBiaya(val) {
        const clean = (val || '').toString().replace(/[^0-9]/g, '').replace(/^0+(?=\d)/, '');
        return clean ? clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    }

    function updatePreview() {
        const bebanOpt = selectBeban.options[selectBeban.selectedIndex];
        const kasOpt = selectKas.options[selectKas.selectedIndex];
        const nominalVal = parseInt((inputNominal.value || '').replace(/[^0-9]/g, ''), 10) || 0;

        const formatted = 'Rp ' + nominalVal.toLocaleString('id-ID');

        previewBeban.textContent = bebanOpt && bebanOpt.value ? bebanOpt.text : 'Akun Beban';
        previewKas.textContent = kasOpt && kasOpt.value ? kasOpt.text : 'Akun Kas';
        previewNominalDebet.textContent = formatted;
        previewNominalKredit.textContent = formatted;
    }

    if (selectBeban) selectBeban.addEventListener('change', updatePreview);
    if (selectKas) selectKas.addEventListener('change', updatePreview);
    if (inputNominal) {
        inputNominal.addEventListener('input', function() {
            this.value = formatRibuanBiaya(this.value);
            updatePreview();
        });
    }
});
</script>

