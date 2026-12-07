<style>
    .card-stat-coa {
        border-radius: 14px;
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-stat-coa:hover {
        transform: translateY(-3px);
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
    .search-wrapper-coa {
        position: relative;
    }
    .search-wrapper-coa i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    .search-wrapper-coa input {
        padding-left: 40px;
        border-radius: 10px;
        height: 42px;
        font-size: 0.92rem;
        border: 1px solid #cbd5e1;
    }
    .search-wrapper-coa input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .badge-kode-akun {
        background-color: #f1f5f9;
        color: #0f172a;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 0.9rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        padding: 5px 10px;
        border-radius: 6px;
    }
    .badge-kelompok-Aset {
        background-color: rgba(59, 130, 246, 0.12);
        color: #2563eb;
        border: 1px solid rgba(59, 130, 246, 0.25);
    }
    .badge-kelompok-Kewajiban {
        background-color: rgba(245, 158, 11, 0.12);
        color: #d97706;
        border: 1px solid rgba(245, 158, 11, 0.25);
    }
    .badge-kelompok-Ekuitas {
        background-color: rgba(139, 92, 246, 0.12);
        color: #7c3aed;
        border: 1px solid rgba(139, 92, 246, 0.25);
    }
    .badge-kelompok-Pendapatan {
        background-color: rgba(16, 185, 129, 0.12);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .badge-kelompok-HPP {
        background-color: rgba(234, 88, 12, 0.12);
        color: #c2410c;
        border: 1px solid rgba(234, 88, 12, 0.25);
    }
    .badge-kelompok-Beban {
        background-color: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }
    .badge-debet {
        background-color: rgba(14, 165, 233, 0.12);
        color: #0284c7;
        font-weight: 600;
    }
    .badge-kredit {
        background-color: rgba(100, 116, 139, 0.15);
        color: #334155;
        font-weight: 600;
    }
    .nav-pills .nav-link {
        color: #64748b;
        font-weight: 600;
        font-size: 0.88rem;
        border-radius: 8px;
        padding: 7px 16px;
        transition: all 0.2s ease;
    }
    .nav-pills .nav-link.active {
        background-color: #1e293b;
        color: #ffffff;
    }
</style>

<div class="container-fluid px-3 mt-3">

    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark">
                <i class="fas fa-book-journal-whills text-primary me-2"></i>Chart of Accounts (COA)
            </h3>
            <small class="text-muted">Master data bagan akun standar akuntansi untuk penjurnalan, transaksi kas/biaya, dan laporan keuangan.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= BASEURL; ?>/saldoawal" class="btn btn-outline-primary rounded-pill px-3 fw-semibold shadow-sm">
                <i class="fas fa-layer-group me-1"></i> Rincian Saldo Awal (Buku Pembantu)
            </a>
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#formModalTambahCoa">
                <i class="fas fa-plus me-1"></i> Tambah Akun COA Baru
            </button>
        </div>
    </div>

    <!-- FLASH NOTIFIKASI -->
    <?php if (isset($_SESSION['flash_coa'])) : ?>
        <div class="alert alert-<?= $_SESSION['flash_coa']['type']; ?> alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="fas fa-<?= $_SESSION['flash_coa']['type'] === 'success' ? 'circle-check' : 'circle-exclamation'; ?> fs-5"></i>
            <div><?= $_SESSION['flash_coa']['pesan']; ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_coa']); ?>
    <?php endif; ?>

    <!-- RINGKASAN STATISTIK KELOMPOK AKUN -->
    <div class="row g-3 mb-4">
        <!-- Aset -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card card-stat-coa shadow-sm bg-white p-3 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Kepala 1</div>
                        <h6 class="fw-bold text-dark mb-0">Aset</h6>
                    </div>
                    <span class="badge bg-primary rounded-pill px-2 py-1 fs-7">
                        <?= $data['summary']['total_aset'] ?? 0; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Kewajiban -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card card-stat-coa shadow-sm bg-white p-3 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Kepala 2</div>
                        <h6 class="fw-bold text-dark mb-0">Kewajiban</h6>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fs-7">
                        <?= $data['summary']['total_kewajiban'] ?? 0; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Ekuitas -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card card-stat-coa shadow-sm bg-white p-3 border-start border-4" style="border-color: #8b5cf6 !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Kepala 3</div>
                        <h6 class="fw-bold text-dark mb-0">Ekuitas</h6>
                    </div>
                    <span class="badge rounded-pill px-2 py-1 fs-7 text-white" style="background-color: #8b5cf6;">
                        <?= $data['summary']['total_ekuitas'] ?? 0; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Pendapatan -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card card-stat-coa shadow-sm bg-white p-3 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Kepala 4</div>
                        <h6 class="fw-bold text-dark mb-0">Pendapatan</h6>
                    </div>
                    <span class="badge bg-success rounded-pill px-2 py-1 fs-7">
                        <?= $data['summary']['total_pendapatan'] ?? 0; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- HPP -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card card-stat-coa shadow-sm bg-white p-3 border-start border-4" style="border-color: #ea580c !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Kepala 5</div>
                        <h6 class="fw-bold text-dark mb-0">HPP</h6>
                    </div>
                    <span class="badge rounded-pill px-2 py-1 fs-7 text-white" style="background-color: #ea580c;">
                        <?= $data['summary']['total_hpp'] ?? 0; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Beban -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card card-stat-coa shadow-sm bg-white p-3 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Kepala 6</div>
                        <h6 class="fw-bold text-dark mb-0">Beban</h6>
                    </div>
                    <span class="badge bg-danger rounded-pill px-2 py-1 fs-7">
                        <?= $data['summary']['total_beban'] ?? 0; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- KARTU TABEL UTAMA -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        
        <!-- Filter Tabs & Pencarian -->
        <div class="p-3 border-bottom border-light-subtle d-flex flex-wrap justify-content-between align-items-center gap-3">
            <!-- Filter Kategori Tabs -->
            <ul class="nav nav-pills gap-1" id="coaTabs">
                <li class="nav-item">
                    <button class="nav-link btn-filter-kelompok active" data-kelompok="ALL">
                        Semua Akun <span class="badge bg-secondary ms-1"><?= count($data['coa']); ?></span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link btn-filter-kelompok" data-kelompok="Aset">
                        Aset (1)
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link btn-filter-kelompok" data-kelompok="Kewajiban">
                        Kewajiban (2)
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link btn-filter-kelompok" data-kelompok="Ekuitas">
                        Ekuitas (3)
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link btn-filter-kelompok" data-kelompok="Pendapatan">
                        Pendapatan (4)
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link btn-filter-kelompok" data-kelompok="HPP">
                        HPP (5)
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link btn-filter-kelompok" data-kelompok="Beban">
                        Beban (6)
                    </button>
                </li>
            </ul>

            <!-- Search Bar -->
            <div class="search-wrapper-coa" style="min-width: 260px;">
                <i class="fas fa-search"></i>
                <input type="text" id="cariAkun" class="form-control" placeholder="Cari kode atau nama akun..." autocomplete="off">
            </div>
        </div>

        <!-- Tabel Data COA -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-modern align-middle mb-0" id="tabelCoa">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="12%">Kode Akun</th>
                            <th width="25%">Nama Akun / Rekening</th>
                            <th width="16%">Header / Kelompok</th>
                            <th width="13%" class="text-center">Saldo Normal</th>
                            <th width="14%" class="text-end">Saldo Awal</th>
                            <th width="15%">Keterangan</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($data['coa'] as $row) : ?>
                            <tr class="baris-coa" 
                                data-kode="<?= strtolower(htmlspecialchars($row['kode_akun'])); ?>" 
                                data-nama="<?= strtolower(htmlspecialchars($row['nama_akun'])); ?>" 
                                data-kelompok="<?= htmlspecialchars($row['kelompok_akun']); ?>">
                                <td class="text-center text-muted fw-semibold"><?= $no++; ?></td>
                                <td>
                                    <span class="badge-kode-akun">
                                        <?= htmlspecialchars($row['kode_akun']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($row['nama_akun']); ?></span>
                                </td>
                                <td>
                                    <span class="badge badge-kelompok-<?= htmlspecialchars($row['kelompok_akun']); ?> rounded-pill px-3 py-1 fw-semibold fs-7">
                                        <?= htmlspecialchars($row['kelompok_akun']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($row['saldo_normal'] === 'Debet') : ?>
                                        <span class="badge badge-debet rounded-pill px-3 py-1">
                                            <i class="fas fa-arrow-down-left me-1"></i>Debet
                                        </span>
                                    <?php else : ?>
                                        <span class="badge badge-kredit rounded-pill px-3 py-1">
                                            <i class="fas fa-arrow-up-right me-1"></i>Kredit
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end fw-semibold text-secondary">
                                    Rp <?= number_format($row['saldo_awal'], 0, ',', '.'); ?>
                                    <?php if ($row['kode_akun'] === '104') : ?>
                                        <div class="mt-1">
                                            <a href="<?= BASEURL; ?>/saldoawal?tab=barang" class="badge bg-primary bg-opacity-10 text-primary text-decoration-none" title="Lihat buku pembantu persediaan barang">
                                                <i class="fas fa-boxes-stacked me-1"></i>Rincian Barang
                                            </a>
                                        </div>
                                    <?php elseif ($row['kode_akun'] === '103') : ?>
                                        <div class="mt-1">
                                            <a href="<?= BASEURL; ?>/saldoawal?tab=piutang" class="badge bg-info bg-opacity-10 text-info text-decoration-none" title="Lihat buku pembantu piutang konsumen">
                                                <i class="fas fa-hand-holding-dollar me-1"></i>Rincian Piutang
                                            </a>
                                        </div>
                                    <?php elseif ($row['kode_akun'] === '201') : ?>
                                        <div class="mt-1">
                                            <a href="<?= BASEURL; ?>/saldoawal?tab=utang" class="badge bg-warning bg-opacity-10 text-warning text-dark text-decoration-none" title="Lihat buku pembantu utang supplier">
                                                <i class="fas fa-file-invoice-dollar me-1"></i>Rincian Utang
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($row['keterangan'] ?: '-'); ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-edit-coa"
                                                data-kode="<?= htmlspecialchars($row['kode_akun']); ?>"
                                                data-nama="<?= htmlspecialchars($row['nama_akun']); ?>"
                                                data-kelompok="<?= htmlspecialchars($row['kelompok_akun']); ?>"
                                                data-normal="<?= htmlspecialchars($row['saldo_normal']); ?>"
                                                data-awal="<?= htmlspecialchars($row['saldo_awal']); ?>"
                                                data-ket="<?= htmlspecialchars($row['keterangan'] ?? ''); ?>"
                                                title="Edit Akun">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= BASEURL; ?>/coa/hapus/<?= urlencode($row['kode_akun']); ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus akun [<?= htmlspecialchars($row['kode_akun']); ?>] <?= htmlspecialchars($row['nama_akun']); ?>?');"
                                           title="Hapus Akun">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($data['coa'])) : ?>
                            <tr id="emptyRow">
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fs-2 mb-2 text-secondary opacity-50"></i><br>
                                    Belum ada data Chart of Accounts (COA).
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center">
            <small class="text-muted" id="infoJumlahBaris">
                Menampilkan <b><?= count($data['coa']); ?></b> akun COA
            </small>
            <small class="text-muted">
                <i class="fas fa-circle-info text-primary me-1"></i>
                Struktur akun: <b>1xx</b> Aset &bull; <b>2xx</b> Kewajiban &bull; <b>3xx</b> Ekuitas &bull; <b>4xx</b> Pendapatan &bull; <b>5xx</b> HPP &bull; <b>6xx</b> Beban
            </small>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL TAMBAH DATA COA                      -->
<!-- ========================================== -->
<div class="modal fade" id="formModalTambahCoa" tabindex="-1" aria-labelledby="judulModalTambah" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="judulModalTambah">Tambah Akun COA Baru</h5>
                        <small class="text-muted">Lengkapi data master bagan akun keuangan</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= BASEURL; ?>/coa/tambah" method="post" id="formTambahCoa">
                <div class="modal-body px-4 py-3">
                    
                    <!-- Kode Akun -->
                    <div class="mb-3">
                        <label for="kode_akun" class="form-label fw-semibold">
                            Kode Akun / No. Rekening <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control rounded-3" id="kode_akun" name="kode_akun" required placeholder="Contoh: 101, 104, 501, 601" maxlength="20">
                        <div class="form-text" id="hintPrefixKode">
                            Gunakan awalan nomor sesuai kelompok (misal: 1xx Aset, 2xx Utang, dst).
                        </div>
                    </div>

                    <!-- Nama Akun -->
                    <div class="mb-3">
                        <label for="nama_akun" class="form-label fw-semibold">
                            Nama Akun / Rekening <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control rounded-3" id="nama_akun" name="nama_akun" required placeholder="Contoh: Kas, Persediaan Barang Dagang, Beban Listrik" maxlength="150">
                    </div>

                    <div class="row">
                        <!-- Header / Kelompok Akun -->
                        <div class="col-md-6 mb-3">
                            <label for="kelompok_akun" class="form-label fw-semibold">
                                Header / Kelompok Akun <span class="text-danger">*</span>
                            </label>
                            <select class="form-select rounded-3" id="kelompok_akun" name="kelompok_akun" required>
                                <option value="" disabled selected>-- Pilih Kelompok --</option>
                                <option value="Aset">Aset (Kepala 1)</option>
                                <option value="Kewajiban">Kewajiban (Kepala 2)</option>
                                <option value="Ekuitas">Ekuitas (Kepala 3)</option>
                                <option value="Pendapatan">Pendapatan (Kepala 4)</option>
                                <option value="HPP">HPP (Kepala 5)</option>
                                <option value="Beban">Beban (Kepala 6)</option>
                            </select>
                            <div class="form-text" style="font-size: 0.75rem;">
                                Menentukan klasifikasi pada Laba Rugi vs Neraca.
                            </div>
                        </div>

                        <!-- Saldo Normal -->
                        <div class="col-md-6 mb-3">
                            <label for="saldo_normal" class="form-label fw-semibold">
                                Saldo Normal <span class="text-danger">*</span>
                            </label>
                            <select class="form-select rounded-3" id="saldo_normal" name="saldo_normal" required>
                                <option value="Debet">Debet</option>
                                <option value="Kredit">Kredit</option>
                            </select>
                            <div class="form-text" style="font-size: 0.75rem;">
                                Posisi alami akun (Debet atau Kredit).
                            </div>
                        </div>
                    </div>

                    <!-- Saldo Awal -->
                    <div class="mb-3">
                        <label for="saldo_awal" class="form-label fw-semibold">
                            Saldo Awal (Opsional)
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted fw-bold">Rp</span>
                            <input type="text" inputmode="numeric" class="form-control text-end fw-semibold format-ribuan-coa" id="saldo_awal" name="saldo_awal" placeholder="0" value="0" autocomplete="off">
                        </div>
                        <div class="form-text" style="font-size: 0.75rem;">
                            Untuk mencatat saldo awal akun saat sistem pertama kali digunakan.
                        </div>
                    </div>

                    <!-- Keterangan / Sub-kategori -->
                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold">Keterangan / Catatan (Opsional)</label>
                        <input type="text" class="form-control rounded-3" id="keterangan" name="keterangan" placeholder="Contoh: Aset Lancar, Kontra Aset, Beban Operasional" maxlength="255">
                    </div>

                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">
                        <i class="fas fa-save me-1"></i> Simpan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL EDIT DATA COA                        -->
<!-- ========================================== -->
<div class="modal fade" id="modalEditCoa" tabindex="-1" aria-labelledby="judulModalEdit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-warning text-dark rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="judulModalEdit">Edit Akun COA</h5>
                        <small class="text-muted">Perbarui data informasi akun rekening</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?= BASEURL; ?>/coa/ubah" method="post" id="formEditCoa">
                <div class="modal-body px-4 py-3">
                    
                    <!-- Kode Akun (Readonly / Primary Key) -->
                    <div class="mb-3">
                        <label for="edit_kode_akun" class="form-label fw-semibold">
                            Kode Akun (Primary Key)
                        </label>
                        <input type="text" class="form-control rounded-3 bg-light fw-bold" id="edit_kode_akun" name="kode_akun" readonly>
                        <div class="form-text">
                            Kode akun bersifat unik sebagai identitas primary key akun.
                        </div>
                    </div>

                    <!-- Nama Akun -->
                    <div class="mb-3">
                        <label for="edit_nama_akun" class="form-label fw-semibold">
                            Nama Akun / Rekening <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control rounded-3" id="edit_nama_akun" name="nama_akun" required placeholder="Contoh: Kas, Piutang Dagang" maxlength="150">
                    </div>

                    <div class="row">
                        <!-- Header / Kelompok Akun -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_kelompok_akun" class="form-label fw-semibold">
                                Header / Kelompok Akun <span class="text-danger">*</span>
                            </label>
                            <select class="form-select rounded-3" id="edit_kelompok_akun" name="kelompok_akun" required>
                                <option value="Aset">Aset (Kepala 1)</option>
                                <option value="Kewajiban">Kewajiban (Kepala 2)</option>
                                <option value="Ekuitas">Ekuitas (Kepala 3)</option>
                                <option value="Pendapatan">Pendapatan (Kepala 4)</option>
                                <option value="HPP">HPP (Kepala 5)</option>
                                <option value="Beban">Beban (Kepala 6)</option>
                            </select>
                        </div>

                        <!-- Saldo Normal -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_saldo_normal" class="form-label fw-semibold">
                                Saldo Normal <span class="text-danger">*</span>
                            </label>
                            <select class="form-select rounded-3" id="edit_saldo_normal" name="saldo_normal" required>
                                <option value="Debet">Debet</option>
                                <option value="Kredit">Kredit</option>
                            </select>
                        </div>
                    </div>

                    <!-- Saldo Awal -->
                    <div class="mb-3">
                        <label for="edit_saldo_awal" class="form-label fw-semibold">
                            Saldo Awal
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted fw-bold">Rp</span>
                            <input type="text" inputmode="numeric" class="form-control text-end fw-semibold format-ribuan-coa" id="edit_saldo_awal" name="saldo_awal" placeholder="0" autocomplete="off">
                        </div>
                    </div>

                    <!-- Keterangan / Sub-kategori -->
                    <div class="mb-3">
                        <label for="edit_keterangan" class="form-label fw-semibold">Keterangan / Catatan</label>
                        <input type="text" class="form-control rounded-3" id="edit_keterangan" name="keterangan" placeholder="Contoh: Aset Lancar, Kontra Aset" maxlength="255">
                    </div>

                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 shadow-sm fw-semibold">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Auto-select Saldo Normal dan Suggest Prefix berdasarkan Kelompok Akun di Modal Tambah
    const selectKelompok = document.getElementById('kelompok_akun');
    const selectSaldoNormal = document.getElementById('saldo_normal');
    const hintPrefix = document.getElementById('hintPrefixKode');

    if (selectKelompok) {
        selectKelompok.addEventListener('change', function() {
            const kelompok = this.value;
            if (kelompok === 'Aset' || kelompok === 'HPP' || kelompok === 'Beban') {
                selectSaldoNormal.value = 'Debet';
            } else if (kelompok === 'Kewajiban' || kelompok === 'Ekuitas' || kelompok === 'Pendapatan') {
                selectSaldoNormal.value = 'Kredit';
            }

            // Panduan format prefix akun
            const prefixMap = {
                'Aset': 'Awalan disarankan: 1xx (Contoh: 101, 104, 122)',
                'Kewajiban': 'Awalan disarankan: 2xx (Contoh: 201, 202)',
                'Ekuitas': 'Awalan disarankan: 3xx (Contoh: 301, 302)',
                'Pendapatan': 'Awalan disarankan: 4xx (Contoh: 401, 402)',
                'HPP': 'Awalan disarankan: 5xx (Contoh: 501)',
                'Beban': 'Awalan disarankan: 6xx (Contoh: 601, 602, 603)'
            };
            if (prefixMap[kelompok]) {
                hintPrefix.textContent = prefixMap[kelompok];
            }
        });
    }

    function formatRibuanCoa(val) {
        const clean = (val || '').toString().replace(/[^0-9]/g, '').replace(/^0+(?=\d)/, '');
        return clean ? clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    }

    document.querySelectorAll('.format-ribuan-coa').forEach(el => {
        el.addEventListener('input', function() {
            this.value = formatRibuanCoa(this.value);
        });
    });

    // 2. Modal Edit Populator
    const modalEditEl = document.getElementById('modalEditCoa');
    const editModal = new bootstrap.Modal(modalEditEl);
    const btnEdits = document.querySelectorAll('.btn-edit-coa');

    btnEdits.forEach(btn => {
        btn.addEventListener('click', function() {
            const kode = this.getAttribute('data-kode');
            const nama = this.getAttribute('data-nama');
            const kelompok = this.getAttribute('data-kelompok');
            const normal = this.getAttribute('data-normal');
            const awal = this.getAttribute('data-awal');
            const ket = this.getAttribute('data-ket');

            document.getElementById('edit_kode_akun').value = kode;
            document.getElementById('edit_nama_akun').value = nama;
            document.getElementById('edit_kelompok_akun').value = kelompok;
            document.getElementById('edit_saldo_normal').value = normal;
            const awalNum = Math.round(parseFloat(awal) || 0);
            document.getElementById('edit_saldo_awal').value = awalNum > 0 ? formatRibuanCoa(String(awalNum)) : '0';
            document.getElementById('edit_keterangan').value = ket || '';

            editModal.show();
        });
    });

    // 3. Filter Tabs Client-Side & Live Search
    const tabButtons = document.querySelectorAll('.btn-filter-kelompok');
    const inputCari = document.getElementById('cariAkun');
    const rows = document.querySelectorAll('.baris-coa');
    const infoJumlah = document.getElementById('infoJumlahBaris');

    let currentKelompok = 'ALL';

    function filterTable() {
        const keyword = inputCari.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(row => {
            const kode = row.getAttribute('data-kode');
            const nama = row.getAttribute('data-nama');
            const kelompok = row.getAttribute('data-kelompok');

            const matchKelompok = (currentKelompok === 'ALL' || kelompok === currentKelompok);
            const matchKeyword = (keyword === '' || kode.includes(keyword) || nama.includes(keyword));

            if (matchKelompok && matchKeyword) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (infoJumlah) {
            infoJumlah.innerHTML = `Menampilkan <b>${visibleCount}</b> dari total <b>${rows.length}</b> akun COA`;
        }
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentKelompok = this.getAttribute('data-kelompok');
            filterTable();
        });
    });

    if (inputCari) {
        inputCari.addEventListener('input', filterTable);
    }
});
</script>

