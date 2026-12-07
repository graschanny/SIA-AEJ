<script src="<?= MIDTRANS_SNAP_JS ?>" data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
<style>
    .card-piutang {
        border-radius: 14px;
        border: none;
    }

    .table-modern thead th {
        background-color: #1e293b;
        color: #f8fafc;
        font-weight: 700;
        font-size: 0.93rem;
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
        font-size: 1.01rem;
        border-color: #f1f5f9;
    }

    .badge-faktur {
        background-color: #f1f5f9;
        color: #1e293b;
        font-weight: 700;
        font-size: 0.92rem;
        border: 1px solid #cbd5e1;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .badge-instansi {
        background-color: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.92rem;
    }

    .badge-soft-success {
        background-color: #dcfce7;
        color: #15803d;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .badge-soft-warning {
        background-color: #fef3c7;
        color: #b45309;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .badge-soft-danger {
        background-color: #fee2e2;
        color: #dc2626;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .kpi-mini-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #fff;
        padding: 16px 20px;
    }
</style>

<div class="container mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-hand-holding-dollar text-primary me-2"></i><?= $data['judul']; ?>
            </h3>
            <small class="text-muted">Manajemen penagihan piutang kredit kasir, audit pembayaran, dan pelacakan riwayat
                pelunasan.</small>
        </div>

        <div class="d-flex align-items-center gap-2">
            <?php if (($data['tab'] ?? 'tagihan') === 'histori'): ?>
                <a href="<?= BASEURL; ?>/piutang/cetakRiwayatPdf?keyword=<?= urlencode($data['keyword'] ?? ''); ?>&instansi=<?= urlencode($data['instansi'] ?? ''); ?>&tgl_mulai=<?= urlencode($data['tgl_mulai'] ?? ''); ?>&tgl_selesai=<?= urlencode($data['tgl_selesai'] ?? ''); ?>"
                    target="_blank" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold shadow-sm">
                    <i class="fas fa-file-pdf me-1"></i> Cetak Histori Penerimaan (PDF)
                </a>
            <?php else: ?>
                <!-- Tombol Cetak PDF (Otomatis menyesuaikan jika difilter per instansi) -->
                <?php if (!empty($data['instansi'])): ?>
                    <a href="<?= BASEURL; ?>/piutang/cetakLaporanPdf?keyword=<?= urlencode($data['keyword'] ?? ''); ?>&status=<?= urlencode($data['status'] ?? ''); ?>&tgl_mulai=<?= urlencode($data['tgl_mulai'] ?? ''); ?>&tgl_selesai=<?= urlencode($data['tgl_selesai'] ?? ''); ?>&instansi=<?= urlencode($data['instansi'] ?? ''); ?>"
                        target="_blank" class="btn btn-danger rounded-pill px-3 py-2 fw-semibold shadow-sm">
                        <i class="fas fa-file-invoice me-1"></i> Cetak Penagihan: <?= htmlspecialchars($data['instansi']); ?>
                        (PDF)
                    </a>
                <?php else: ?>
                    <a href="<?= BASEURL; ?>/piutang/cetakLaporanPdf?keyword=<?= urlencode($data['keyword'] ?? ''); ?>&status=<?= urlencode($data['status'] ?? ''); ?>&tgl_mulai=<?= urlencode($data['tgl_mulai'] ?? ''); ?>&tgl_selesai=<?= urlencode($data['tgl_selesai'] ?? ''); ?>"
                        target="_blank" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold shadow-sm">
                        <i class="fas fa-file-pdf me-1"></i> Cetak Rekap Piutang (PDF)
                    </a>
                <?php endif; ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'kasir'): ?>
                <a href="<?= BASEURL; ?>/penjualan" class="btn btn-primary rounded-pill px-3 py-2 fw-bold shadow-sm">
                    <i class="fas fa-cash-register me-1"></i> Buka Kasir POS
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($_SESSION['flash_piutang'])): ?>
        <?php $fp = $_SESSION['flash_piutang']; unset($_SESSION['flash_piutang']); ?>
        <div class="alert alert-<?= $fp['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
            <i class="fas <?= $fp['type'] === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'; ?> me-2"></i>
            <?= htmlspecialchars($fp['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- TAB NAVIGASI UTAMA -->
    <?php $s = $data['summary']; ?>
    <div class="mb-3">
        <ul class="nav nav-pills gap-2 p-1 bg-white rounded-pill shadow-sm border d-inline-flex">
            <li class="nav-item">
                <a class="nav-link rounded-pill fw-semibold px-4 py-2 <?= (($data['tab'] ?? 'tagihan') !== 'histori') ? 'active bg-primary' : 'text-secondary'; ?>"
                    href="<?= BASEURL; ?>/piutang?tab=tagihan<?= !empty($data['instansi']) ? '&instansi=' . urlencode($data['instansi']) : ''; ?>">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Daftar Tagihan Piutang
                    <span
                        class="badge <?= (($data['tab'] ?? 'tagihan') !== 'histori') ? 'bg-white text-primary' : 'bg-secondary text-white'; ?> rounded-pill ms-1"><?= $s['total_belum_lunas']; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill fw-semibold px-4 py-2 <?= (($data['tab'] ?? 'tagihan') === 'histori') ? 'active bg-success' : 'text-secondary'; ?>"
                    href="<?= BASEURL; ?>/piutang?tab=histori<?= !empty($data['instansi']) ? '&instansi=' . urlencode($data['instansi']) : ''; ?>">
                    <i class="fas fa-clock-rotate-left me-2"></i>Histori Riwayat Penerimaan
                    <span
                        class="badge <?= (($data['tab'] ?? 'tagihan') === 'histori') ? 'bg-white text-success' : 'bg-secondary text-white'; ?> rounded-pill ms-1"><?= count($data['riwayat_semua'] ?? []); ?></span>
                </a>
            </li>
        </ul>
    </div>

    <?php if (($data['tab'] ?? 'tagihan') !== 'histori'): ?>
        <!-- KARTU SUMMARY KPI -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="kpi-mini-card shadow-sm border-start border-4 border-primary">
                    <span class="text-muted small fw-semibold text-uppercase">Total Nilai Piutang</span>
                    <h4 class="fw-bold text-dark mb-0 mt-1">Rp <?= number_format($s['total_piutang'], 0, ',', '.'); ?></h4>
                    <small class="text-muted"><i class="fas fa-file-invoice me-1 text-primary"></i>
                        <?= $s['total_faktur']; ?> Tagihan Terbit</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="kpi-mini-card shadow-sm border-start border-4 border-success">
                    <span class="text-muted small fw-semibold text-uppercase">Sudah Diterima (Lunas)</span>
                    <h4 class="fw-bold text-success mb-0 mt-1">Rp <?= number_format($s['total_dibayar'], 0, ',', '.'); ?>
                    </h4>
                    <small class="text-success fw-medium"><i class="fas fa-circle-check me-1"></i> Uang Masuk
                        Kas/Bank</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="kpi-mini-card shadow-sm border-start border-4 border-danger">
                    <span class="text-muted small fw-semibold text-uppercase">Sisa Piutang Aktif</span>
                    <h4 class="fw-bold text-danger mb-0 mt-1">Rp <?= number_format($s['total_sisa'], 0, ',', '.'); ?></h4>
                    <small class="text-danger fw-medium"><i class="fas fa-clock me-1"></i> Hak Tagih Belum Diterima</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="kpi-mini-card shadow-sm border-start border-4 border-warning">
                    <span class="text-muted small fw-semibold text-uppercase">Tagihan Belum Lunas</span>
                    <h4 class="fw-bold text-warning mb-0 mt-1"><?= $s['total_belum_lunas']; ?> <span
                            class="fs-6 fw-normal text-muted">Faktur</span></h4>
                    <small class="text-muted"><i class="fas fa-users me-1 text-warning"></i> Perlu Penagihan</small>
                </div>
            </div>
        </div>

        <!-- FILTER & PENCARIAN -->
        <div class="card card-piutang shadow-sm bg-white mb-3 p-3">
            <form action="<?= BASEURL; ?>/piutang" method="GET" class="row g-2 align-items-center">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="keyword" class="form-control border-start-0"
                            placeholder="Cari no nota / telp..." value="<?= htmlspecialchars($data['keyword'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <select name="instansi" class="form-select">
                        <option value="">Semua Instansi / Pelanggan</option>
                        <?php if (!empty($data['daftar_instansi'])): ?>
                            <?php foreach ($data['daftar_instansi'] as $ins): ?>
                                <option value="<?= htmlspecialchars($ins['nama_pelanggan']); ?>" <?= ($data['instansi'] ?? '') === $ins['nama_pelanggan'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($ins['nama_pelanggan']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Belum Lunas" <?= ($data['status'] ?? '') === 'Belum Lunas' ? 'selected' : ''; ?>>Belum
                            Lunas</option>
                        <option value="Sebagian" <?= ($data['status'] ?? '') === 'Sebagian' ? 'selected' : ''; ?>>Sebagian
                            (Dicicil)</option>
                        <option value="Lunas" <?= ($data['status'] ?? '') === 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <input type="date" name="tgl_mulai" class="form-control" title="Tanggal Mulai"
                        value="<?= htmlspecialchars($data['tgl_mulai'] ?? ''); ?>">
                </div>
                <div class="col-lg-2 col-md-4 col-12 d-flex gap-1">
                    <button type="submit" class="btn btn-primary rounded-pill w-100 fw-semibold">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <?php if (!empty($data['keyword']) || !empty($data['status']) || !empty($data['tgl_mulai']) || !empty($data['tgl_selesai']) || !empty($data['instansi'])): ?>
                        <a href="<?= BASEURL; ?>/piutang" class="btn btn-outline-secondary rounded-pill" title="Reset Filter">
                            <i class="fas fa-rotate-left"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- KARTU TABEL UTAMA -->
        <div class="card card-piutang shadow-sm bg-white mb-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-modern table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 140px;">No. Faktur</th>
                            <th scope="col" style="width: 150px;">Tanggal & Tempo</th>
                            <th scope="col" style="width: 180px;">Instansi / Pelanggan</th>
                            <th scope="col" style="min-width: 170px;">Penjualan Barang</th>
                            <th scope="col" class="text-end" style="width: 125px;">Total Tagihan</th>
                            <th scope="col" class="text-end" style="width: 125px;">Sudah Bayar</th>
                            <th scope="col" class="text-end" style="width: 130px;">Sisa Piutang</th>
                            <th scope="col" class="text-center" style="width: 105px;">Status</th>
                            <th scope="col" class="text-center" style="min-width: 240px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['piutang'])): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="fas fa-hand-holding-dollar fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                    Belum ada daftar piutang pelanggan atau tidak ditemukan data yang sesuai.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['piutang'] as $row): ?>
                                <?php
                                $badgeClass = 'badge-soft-danger';
                                if ($row['status_piutang'] === 'Lunas') {
                                    $badgeClass = 'badge-soft-success';
                                } elseif ($row['status_piutang'] === 'Sebagian') {
                                    $badgeClass = 'badge-soft-warning';
                                }
                                ?>
                                <tr>
                                    <td>
                                        <span class="badge-faktur"><?= htmlspecialchars($row['no_faktur']) ?: '-'; ?></span>
                                        <?php if ($row['sumber'] === 'saldo_awal'): ?>
                                            <div class="mt-1">
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border"
                                                    style="font-size: 0.68rem;">Saldo Awal</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-secondary fw-semibold">
                                        <div class="mb-1"><i class="far fa-calendar me-1 text-muted"></i>Nota:
                                            <?= date('d/m/Y', strtotime($row['tanggal'])); ?>
                                        </div>
                                        <?php if (!empty($row['jatuh_tempo'])): ?>
                                            <div class="mb-1"><i class="far fa-calendar-check me-1 text-muted"></i>Tempo:
                                                <?= date('d/m/Y', strtotime($row['jatuh_tempo'])); ?>
                                            </div>
                                            <?php if ($row['status_piutang'] !== 'Lunas'): ?>
                                                <?php if ($row['sisa_hari_tempo'] < 0): ?>
                                                    <small class="badge bg-danger"><i class="fas fa-exclamation-circle me-1"></i>Overdue
                                                        (<?= abs($row['sisa_hari_tempo']); ?> Hari)</small>
                                                <?php elseif ($row['sisa_hari_tempo'] <= 7): ?>
                                                    <small class="badge bg-warning text-dark"><i
                                                            class="fas fa-clock me-1"></i>H-<?= $row['sisa_hari_tempo']; ?> Tempo</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <small class="badge bg-light text-success border"><i
                                                        class="fas fa-check me-1"></i>Lunas</small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <small class="badge bg-light text-secondary border">Tanpa Tempo</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6">
                                            <i
                                                class="fas fa-building text-primary me-1"></i><?= htmlspecialchars($row['nama_pelanggan'] ?: 'Pelanggan Umum'); ?>
                                        </div>
                                        <?php if (!empty($row['no_telp'])): ?>
                                            <?php
                                            // Format nomor WA
                                            $wa = preg_replace('/[^0-9]/', '', $row['no_telp']);
                                            if (str_starts_with($wa, '0')) {
                                                $wa = '62' . substr($wa, 1);
                                            }
                                            ?>
                                            <div class="mt-1">
                                                <a href="https://wa.me/<?= $wa; ?>?text=Halo%20<?= urlencode($row['nama_pelanggan']); ?>,%20kami%20dari%20SIA%20Aditya%20Elektronik%20ingin%20mengonfirmasi%20tagihan%20faktur%20<?= urlencode($row['no_faktur']); ?>%20sebesar%20Rp%20<?= number_format($row['sisa_piutang'], 0, ',', '.'); ?>"
                                                    target="_blank"
                                                    class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none px-2 py-1 rounded-pill">
                                                    <i class="fab fa-whatsapp me-1"></i><?= htmlspecialchars($row['no_telp']); ?>
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <small class="text-muted">-</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-medium" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.4;" title="<?= htmlspecialchars($row['barang_dijual'] ?: '-'); ?>">
                                            <i class="fas fa-boxes-stacked me-1 text-secondary opacity-75"></i><?= htmlspecialchars($row['barang_dijual'] ?: '-'); ?>
                                        </div>
                                    </td>
                                    <td class="text-end text-dark fw-semibold">
                                        Rp <?= number_format($row['total_piutang'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-end text-success fw-semibold">
                                        Rp <?= number_format($row['total_dibayar'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-end fw-bold text-danger fs-6">
                                        Rp <?= number_format($row['sisa_piutang'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill px-2.5 py-1 <?= $badgeClass; ?>">
                                            <?= $row['status_piutang']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <!-- Tombol Bayar / Terima Pelunasan -->
                                            <?php if ($row['status_piutang'] !== 'Lunas'): ?>
                                                <button type="button"
                                                    class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 fw-semibold btn-modal-bayar shadow-sm"
                                                    data-id="<?= $row['id_referensi']; ?>" data-sumber="<?= $row['sumber']; ?>"
                                                    data-faktur="<?= htmlspecialchars($row['no_faktur']); ?>"
                                                    data-pelanggan="<?= htmlspecialchars($row['nama_pelanggan'] ?: 'Pelanggan'); ?>"
                                                    data-sisa="<?= round(floatval($row['sisa_piutang'])); ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalBayarPiutang">
                                                    <i class="fas fa-hand-holding-dollar me-1"></i> Dibayar
                                                </button>
                                            <?php else: ?>
                                                <span
                                                    class="badge badge-soft-success rounded-pill px-2.5 py-1 me-1 d-inline-flex align-items-center">
                                                    <i class="fas fa-check-circle me-1"></i> Lunas
                                                </span>
                                            <?php endif; ?>

                                            <!-- Tombol Detail / Riwayat -->
                                            <button type="button"
                                                class="btn btn-sm btn-outline-info rounded-pill px-2.5 py-1 fw-semibold btn-modal-detail shadow-sm"
                                                data-id="<?= $row['id_referensi']; ?>" data-sumber="<?= $row['sumber']; ?>"
                                                data-faktur="<?= htmlspecialchars($row['no_faktur']); ?>"
                                                data-pelanggan="<?= htmlspecialchars($row['nama_pelanggan'] ?: 'Pelanggan'); ?>"
                                                data-barang="<?= htmlspecialchars($row['barang_dijual'] ?: '-'); ?>"
                                                data-bs-toggle="modal" data-bs-target="#modalDetailPiutang">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </button>

                                            <!-- Tombol Cetak Surat Penagihan Resmi -->
                                            <a href="<?= BASEURL; ?>/piutang/cetakSuratTagihan/<?= $row['id_referensi']; ?>/<?= $row['sumber']; ?>"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 shadow-sm"
                                                title="Cetak Surat Penagihan Resmi (PDF)">
                                                <i class="fas fa-file-invoice me-1"></i> Tagihan
                                            </a>

                                            <!-- Tombol Cetak Struk (jika dari penjualan POS) -->
                                            <?php if ($row['sumber'] === 'penjualan'): ?>
                                                <a href="<?= BASEURL; ?>/penjualan/cetakStruk/<?= $row['id_referensi']; ?>"
                                                    target="_blank"
                                                    class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 shadow-sm"
                                                    title="Cetak Struk Kasir">
                                                    <i class="fas fa-receipt me-1"></i> Struk
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <!-- ======================= TAB 2: HISTORI PENERIMAAN PIUTANG ======================= -->
        <?php $hr = $data['summary_riwayat']; ?>
        <!-- KARTU SUMMARY KPI HISTORI -->
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-sm-6">
                <div class="kpi-mini-card shadow-sm border-start border-4 border-success">
                    <span class="text-muted small fw-semibold text-uppercase">Total Uang Masuk Diterima</span>
                    <h4 class="fw-bold text-success mb-0 mt-1">Rp <?= number_format($hr['total_nominal'], 0, ',', '.'); ?>
                    </h4>
                    <small class="text-muted"><i class="fas fa-arrow-down text-success me-1"></i> Dari Pelunasan & Cicilan
                        Piutang</small>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="kpi-mini-card shadow-sm border-start border-4 border-primary">
                    <span class="text-muted small fw-semibold text-uppercase">Total Transaksi Diterima</span>
                    <h4 class="fw-bold text-primary mb-0 mt-1"><?= $hr['total_transaksi']; ?> <span
                            class="fs-6 fw-normal text-muted">Kali Transaksi</span></h4>
                    <small class="text-muted"><i class="fas fa-receipt text-primary me-1"></i> Riwayat Setoran / Transfer
                        Masuk</small>
                </div>
            </div>
        </div>

        <!-- FILTER & PENCARIAN HISTORI -->
        <div class="card card-piutang shadow-sm bg-white mb-3 p-3">
            <form action="<?= BASEURL; ?>/piutang" method="GET" class="row g-2 align-items-center">
                <input type="hidden" name="tab" value="histori">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="keyword" class="form-control border-start-0"
                            placeholder="Cari faktur, pelanggan, catatan..."
                            value="<?= htmlspecialchars($data['keyword'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <select name="instansi" class="form-select">
                        <option value="">Semua Instansi / Pelanggan</option>
                        <?php if (!empty($data['daftar_instansi'])): ?>
                            <?php foreach ($data['daftar_instansi'] as $ins): ?>
                                <option value="<?= htmlspecialchars($ins['nama_pelanggan']); ?>" <?= ($data['instansi'] ?? '') === $ins['nama_pelanggan'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($ins['nama_pelanggan']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <input type="date" name="tgl_mulai" class="form-control" title="Tanggal Mulai"
                        value="<?= htmlspecialchars($data['tgl_mulai'] ?? ''); ?>">
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <input type="date" name="tgl_selesai" class="form-control" title="Tanggal Selesai"
                        value="<?= htmlspecialchars($data['tgl_selesai'] ?? ''); ?>">
                </div>
                <div class="col-lg-2 col-md-4 col-12 d-flex gap-1">
                    <button type="submit" class="btn btn-success rounded-pill w-100 fw-semibold">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <?php if (!empty($data['keyword']) || !empty($data['tgl_mulai']) || !empty($data['tgl_selesai']) || !empty($data['instansi'])): ?>
                        <a href="<?= BASEURL; ?>/piutang?tab=histori" class="btn btn-outline-secondary rounded-pill"
                            title="Reset Filter">
                            <i class="fas fa-rotate-left"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- TABEL HISTORI PENERIMAAN -->
        <div class="card card-piutang shadow-sm bg-white mb-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-modern table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 45px;" class="text-center">No</th>
                            <th scope="col" style="width: 120px;">Tgl Bayar</th>
                            <th scope="col" style="width: 140px;">No. Faktur</th>
                            <th scope="col" style="width: 170px;">Instansi / Pelanggan</th>
                            <th scope="col" style="min-width: 160px;">Penjualan Barang</th>
                            <th scope="col" class="text-end" style="width: 125px;">Total Piutang</th>
                            <th scope="col" class="text-end" style="width: 125px;">Bayar Ini</th>
                            <th scope="col" class="text-end" style="width: 125px;">Sudah Masuk</th>
                            <th scope="col" class="text-end" style="width: 125px;">Sisa Kurang</th>
                            <th scope="col" style="width: 150px;">Metode &amp; Catatan</th>
                            <th scope="col" class="text-center" style="width: 80px;">Bukti</th>
                            <th scope="col" class="text-center" style="width: 95px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['riwayat_semua'])): ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted py-5">
                                    <i class="fas fa-clock-rotate-left fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                    Belum ada data riwayat penerimaan / pembayaran piutang yang tercatat.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($data['riwayat_semua'] as $rh): ?>
                                <tr>
                                    <td class="text-center text-muted fw-semibold"><?= $no++; ?></td>
                                    <td class="text-secondary fw-semibold">
                                        <div><i
                                                class="far fa-calendar-check me-1 text-success"></i><?= date('d/m/Y', strtotime($rh['tanggal_bayar'])); ?>
                                        </div>
                                        <?php if (!empty($rh['created_at']) && strpos($rh['created_at'], ' ') !== false): ?>
                                            <div class="small text-muted font-monospace"><i
                                                    class="far fa-clock me-1"></i><?= date('H:i', strtotime($rh['created_at'])); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-faktur"><?= htmlspecialchars($rh['no_faktur']); ?></span>
                                        <?php if ($rh['sumber'] === 'saldo_awal'): ?>
                                            <div class="mt-1">
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border"
                                                    style="font-size: 0.68rem;">Saldo Awal</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6">
                                            <i
                                                class="fas fa-building text-primary me-1"></i><?= htmlspecialchars($rh['nama_pelanggan']); ?>
                                        </div>
                                        <?php if (!empty($rh['no_telp']) && $rh['no_telp'] !== '-'): ?>
                                            <?php
                                            $waHist = preg_replace('/[^0-9]/', '', $rh['no_telp']);
                                            if (str_starts_with($waHist, '0'))
                                                $waHist = '62' . substr($waHist, 1);
                                            ?>
                                            <div class="mt-1">
                                                <a href="https://wa.me/<?= $waHist; ?>" target="_blank"
                                                    class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none px-2 py-0.5 rounded-pill">
                                                    <i class="fab fa-whatsapp me-1"></i><?= htmlspecialchars($rh['no_telp']); ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-medium" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.4;" title="<?= htmlspecialchars($rh['barang_dijual'] ?? '-'); ?>">
                                            <i class="fas fa-boxes-stacked me-1 text-secondary opacity-75"></i><?= htmlspecialchars($rh['barang_dijual'] ?? '-'); ?>
                                        </div>
                                    </td>
                                    <!-- Harga Total Piutang -->
                                    <td class="text-end fw-semibold text-dark">
                                        Rp <?= number_format($rh['total_piutang'], 0, ',', '.'); ?>
                                    </td>
                                    <!-- Nominal Pembayaran Baris Ini -->
                                    <td class="text-end fw-bold text-success fs-6">
                                        + Rp <?= number_format($rh['jumlah_bayar'], 0, ',', '.'); ?>
                                    </td>
                                    <!-- Total Sudah Dibayar / Masuk (Termasuk DP) -->
                                    <td class="text-end fw-semibold text-primary">
                                        Rp <?= number_format($rh['total_dibayar'] ?? 0, 0, ',', '.'); ?>
                                    </td>
                                    <!-- Sisa Kurang -->
                                    <td class="text-end fw-bold">
                                        <?php if ($rh['sisa_piutang'] <= 0): ?>
                                            <span class="text-success"><i class="fas fa-check-circle me-1"></i>Rp 0</span>
                                        <?php else: ?>
                                            <span class="text-danger">Rp <?= number_format($rh['sisa_piutang'], 0, ',', '.'); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Metode & Catatan -->
                                    <td>
                                        <div><span
                                                class="badge bg-light text-dark border px-2 py-0.5"><?= htmlspecialchars($rh['metode_bayar']); ?></span>
                                        </div>
                                        <small
                                            class="text-muted d-block mt-0.5"><?= htmlspecialchars($rh['keterangan']) ?: '-'; ?></small>
                                    </td>
                                    <!-- Bukti Bayar -->
                                    <td class="text-center">
                                        <?php if (!empty($rh['bukti_bayar'])): ?>
                                            <a href="<?= BASEURL; ?>/img/bukti_piutang/<?= $rh['bukti_bayar']; ?>" target="_blank"
                                                class="btn btn-sm btn-outline-success rounded-pill px-2 py-0.5 fw-semibold shadow-sm"
                                                title="Lihat Foto Bukti">
                                                <i class="fas fa-image"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Status Terkini -->
                                    <td class="text-center">
                                        <?php
                                        $badgeSt = ($rh['status_piutang'] === 'Lunas') ? 'badge-soft-success' : 'badge-soft-warning';
                                        ?>
                                        <span class="badge rounded-pill px-2.5 py-1 <?= $badgeSt; ?>">
                                            <?= htmlspecialchars($rh['status_piutang']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ================= 1. MODAL INPUT PEMBAYARAN PIUTANG ================= -->
<div class="modal fade" id="modalBayarPiutang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <form action="<?= BASEURL; ?>/piutang/simpan" method="post" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white py-3">
                    <h6 class="modal-title fw-bold">
                        <i class="fas fa-hand-holding-dollar me-2 text-warning"></i>Terima Pembayaran / Cicilan Piutang
                    </h6>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_referensi" id="modal_id_referensi">
                    <input type="hidden" name="sumber" id="modal_sumber">
                    <input type="hidden" id="piutang_midtrans_success" value="0">

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Faktur & Pelanggan</label>
                            <input type="text" class="form-control form-control-sm fw-bold bg-white text-dark"
                                id="modal_faktur_pelanggan" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Sisa Piutang Ditagih</label>
                            <input type="text" class="form-control form-control-sm fw-bold text-danger bg-white"
                                id="modal_sisa_tampil" readonly>
                        </div>
                    </div>

                    <hr class="my-3 border-light-subtle">

                    <div class="mb-3">
                        <label for="tanggal_bayar" class="form-label small fw-bold text-dark mb-1">Tanggal Terima
                            Pembayaran *</label>
                        <input type="date" class="form-control rounded-3" name="tanggal_bayar"
                            value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_bayar" class="form-label small fw-bold text-dark mb-1">Nominal Yang Diterima
                            (Rp) *</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold bg-light text-muted">Rp</span>
                            <input type="text" class="form-control fw-bold text-primary fs-5 rounded-end" name="jumlah_bayar" id="modal_jumlah_bayar" placeholder="0" autocomplete="off" required>
                        </div>
                        <div id="piutang_sisa_error" class="text-danger small fw-semibold mt-1 d-none">
                            <i class="fas fa-exclamation-circle me-1"></i>Nominal tidak boleh melebihi sisa piutang.
                        </div>
                        <div class="form-text text-muted">Ketik nominal tanpa .00 (otomatis berformat titik ribuan, maksimal sesuai sisa piutang).</div>
                    </div>

                    <div class="mb-3">
                        <label for="metode_bayar" class="form-label small fw-bold text-dark mb-1">Metode Penerimaan
                            Uang</label>
                        <select class="form-select rounded-3" name="metode_bayar" id="modal_metode_bayar" required>
                            <option value="Tunai / Cash">Tunai / Cash di Kasir</option>
                            <option value="QRIS (Midtrans)">QRIS (Midtrans Gateway)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label small fw-bold text-dark mb-1">Bukti Transfer /
                            Kwitansi (Opsional)</label>
                        <input type="file" class="form-control rounded-3" name="bukti_bayar" accept="image/*">
                    </div>

                    <div class="mb-0">
                        <label for="keterangan" class="form-label small fw-bold text-dark mb-1">Keterangan / Catatan
                            Pelunasan</label>
                        <input type="text" class="form-control rounded-3" name="keterangan"
                            placeholder="Contoh: Pelunasan termin 1 via transfer Mandiri">
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-3 fw-semibold"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn_submit_piutang" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan Penerimaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= 2. MODAL RIWAYAT PEMBAYARAN ================= -->
<div class="modal fade" id="modalDetailPiutang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold">
                    <i class="fas fa-clock-rotate-left me-2 text-info"></i>Riwayat Penerimaan Cicilan Piutang
                </h6>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="bg-light p-3 rounded-3 mb-3 border">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                        <div>
                            <span class="text-muted small">No. Faktur:</span>
                            <strong class="text-dark ms-1 font-monospace fs-6" id="detail_faktur">-</strong>
                        </div>
                        <div>
                            <span class="text-muted small">Pelanggan / Instansi:</span>
                            <strong class="text-primary ms-1" id="detail_pelanggan">-</strong>
                        </div>
                    </div>
                    <div class="border-top pt-2 mt-1">
                        <span class="text-muted small"><i class="fas fa-boxes-stacked me-1 text-secondary"></i>Penjualan Barang / Keperluan:</span>
                        <strong class="text-dark ms-1 small" id="detail_barang">-</strong>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-secondary text-uppercase small text-center fw-bold">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 14%;">Tanggal</th>
                                <th style="width: 24%;">Penjualan Barang</th>
                                <th style="width: 18%;">Nominal Diterima</th>
                                <th style="width: 14%;">Metode</th>
                                <th style="width: 16%;">Keterangan</th>
                                <th style="width: 9%;">Bukti</th>
                            </tr>
                        </thead>
                        <tbody id="detail_body">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT EVENT HANDLERS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    function formatRibuan(val) {
        if (val === undefined || val === null || val === '') return '';
        var clean = val.toString().replace(/[^0-9]/g, '').replace(/^0+(?=\d)/, '');
        if (!clean) return '';
        return clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    const inputJumlahBayar = document.getElementById('modal_jumlah_bayar');
    const errorPiutangEl = document.getElementById('piutang_sisa_error');
    const btnSubmitPiutang = document.getElementById('btn_submit_piutang');
    const formPiutang = inputJumlahBayar ? inputJumlahBayar.closest('form') : null;
    let maxSisaPiutang = 0;

    function validatePiutangNominal() {
        if (!inputJumlahBayar) return true;
        const rawNum = parseInt((inputJumlahBayar.value || '').replace(/[^0-9]/g, ''), 10) || 0;
        if (maxSisaPiutang > 0 && rawNum > maxSisaPiutang) {
            inputJumlahBayar.classList.add('is-invalid');
            if (errorPiutangEl) {
                errorPiutangEl.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Nominal penerimaan melebihi sisa piutang (Maks: Rp ' + formatRibuan(maxSisaPiutang) + ')!';
                errorPiutangEl.classList.remove('d-none');
            }
            if (btnSubmitPiutang) btnSubmitPiutang.disabled = true;
            return false;
        }
        inputJumlahBayar.classList.remove('is-invalid');
        if (errorPiutangEl) errorPiutangEl.classList.add('d-none');
        if (btnSubmitPiutang) btnSubmitPiutang.disabled = false;
        return true;
    }

    if (inputJumlahBayar) {
        inputJumlahBayar.addEventListener('input', function () {
            this.value = formatRibuan(this.value);
            validatePiutangNominal();
        });
    }

    if (formPiutang) {
        formPiutang.addEventListener('submit', function (e) {
            const rawNum = parseInt((inputJumlahBayar.value || '').replace(/[^0-9]/g, ''), 10) || 0;
            if (rawNum <= 0) {
                e.preventDefault();
                inputJumlahBayar.classList.add('is-invalid');
                if (errorPiutangEl) {
                    errorPiutangEl.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Nominal penerimaan harus lebih dari Rp 0!';
                    errorPiutangEl.classList.remove('d-none');
                }
                return;
            }
            if (!validatePiutangNominal()) {
                e.preventDefault();
                return;
            }

            const metodeSelect = document.getElementById('modal_metode_bayar');
            const midtransSuccessEl = document.getElementById('piutang_midtrans_success');
            const btnSubmit = document.getElementById('btn_submit_piutang');
            if (metodeSelect && metodeSelect.value === 'QRIS (Midtrans)' && midtransSuccessEl && midtransSuccessEl.value === '0') {
                e.preventDefault();
                if (typeof snap === 'undefined') {
                    alert('Midtrans Snap belum siap. Pastikan koneksi internet aktif lalu muat ulang halaman.');
                    return;
                }

                const origHtml = btnSubmit ? btnSubmit.innerHTML : '';
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses QRIS...';
                }

                const nominalClean = parseInt((inputJumlahBayar ? inputJumlahBayar.value : '0').replace(/[^0-9]/g, ''), 10) || 0;
                const fd = new FormData();
                fd.append('nominal', String(nominalClean));
                fd.append('faktur_pelanggan', (document.getElementById('modal_faktur_pelanggan') || {}).value || 'Piutang');

                const controller = new AbortController();
                const timerId = setTimeout(function () { controller.abort(); }, 15000);

                fetch('<?= BASEURL; ?>/piutang/getSnapToken', {
                    method: 'POST',
                    body: fd,
                    signal: controller.signal
                })
                .then(function (r) { return r.text(); })
                .then(function (rawText) {
                    clearTimeout(timerId);
                    let res = null;
                    try {
                        res = JSON.parse(rawText);
                    } catch (e) {
                        alert('Respons server tidak valid: ' + rawText.substring(0, 150));
                        if (btnSubmit) { btnSubmit.disabled = false; btnSubmit.innerHTML = origHtml; }
                        return;
                    }

                    if (res && res.status && res.token) {
                        if (btnSubmit) { btnSubmit.disabled = false; btnSubmit.innerHTML = origHtml; }
                        const modalEl = document.getElementById('modalBayarPiutang');
                        const modalInst = modalEl ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;

                        const launchSnap = function () {
                            try {
                                snap.pay(res.token, {
                                    onSuccess: function () {
                                        midtransSuccessEl.value = '1';
                                        formPiutang.submit();
                                    },
                                    onPending: function () {
                                        alert('Menunggu pembayaran QRIS diselesaikan.');
                                        if (modalInst) { modalInst.show(); }
                                    },
                                    onError: function () {
                                        alert('Pembayaran QRIS gagal.');
                                        if (modalInst) { modalInst.show(); }
                                    },
                                    onClose: function () {
                                        if (modalInst) { modalInst.show(); }
                                    }
                                });
                            } catch (err) {
                                alert('Gagal membuka popup Midtrans: ' + (err && err.message ? err.message : err));
                                if (modalInst) { modalInst.show(); }
                            }
                        };

                        if (modalEl && modalInst && modalEl.classList.contains('show')) {
                            let launched = false;
                            const runOnce = function () {
                                if (launched) return;
                                launched = true;
                                launchSnap();
                            };
                            modalEl.addEventListener('hidden.bs.modal', runOnce, { once: true });
                            setTimeout(runOnce, 350);
                            modalInst.hide();
                        } else {
                            launchSnap();
                        }
                    } else {
                        alert((res && res.error) ? res.error : 'Gagal menghubungi Midtrans');
                        if (btnSubmit) { btnSubmit.disabled = false; btnSubmit.innerHTML = origHtml; }
                    }
                })
                .catch(function (err) {
                    clearTimeout(timerId);
                    alert(err && err.name === 'AbortError'
                        ? 'Koneksi ke Midtrans timeout (lebih dari 15 detik). Silakan coba lagi.'
                        : 'Gagal terhubung ke server Midtrans.');
                    if (btnSubmit) { btnSubmit.disabled = false; btnSubmit.innerHTML = origHtml; }
                });
            }
        });
    }

    const selectMetodePiutang = document.getElementById('modal_metode_bayar');
    function updatePiutangSubmitLabel() {
        const btn = document.getElementById('btn_submit_piutang');
        if (!btn || !selectMetodePiutang) return;
        if (selectMetodePiutang.value === 'QRIS (Midtrans)') {
            btn.innerHTML = '<i class="fas fa-qrcode me-1"></i> Bayar via QRIS (Midtrans)';
        } else {
            btn.innerHTML = '<i class="fas fa-save me-1"></i> Simpan Penerimaan';
        }
    }
    if (selectMetodePiutang) {
        selectMetodePiutang.addEventListener('change', function () {
            const ms = document.getElementById('piutang_midtrans_success');
            if (ms) ms.value = '0';
            updatePiutangSubmitLabel();
        });
        updatePiutangSubmitLabel();
    }

    // 1. Tombol Buka Modal Bayar
    document.querySelectorAll('.btn-modal-bayar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const sumber = this.getAttribute('data-sumber');
            const faktur = this.getAttribute('data-faktur');
            const pelanggan = this.getAttribute('data-pelanggan');
            const sisaRaw = this.getAttribute('data-sisa');
            const sisa = Math.max(0, Math.round(parseFloat(sisaRaw) || 0));
            maxSisaPiutang = sisa;

            document.getElementById('modal_id_referensi').value = id;
            document.getElementById('modal_sumber').value = sumber;
            document.getElementById('modal_faktur_pelanggan').value = faktur + ' - ' + pelanggan;
            document.getElementById('modal_sisa_tampil').value = 'Rp ' + formatRibuan(sisa);
            const msReset = document.getElementById('piutang_midtrans_success');
            if (msReset) msReset.value = '0';

            // Dikosongkan agar diinput sendiri secara manual oleh pengguna
            if (inputJumlahBayar) {
                inputJumlahBayar.value = '';
                validatePiutangNominal();
            }
        });
    });

    // 2. Tombol Buka Modal Detail Riwayat
    document.querySelectorAll('.btn-modal-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const sumber = this.getAttribute('data-sumber');
            const faktur = this.getAttribute('data-faktur') || '-';
            const pelanggan = this.getAttribute('data-pelanggan') || '-';
            const barang = this.getAttribute('data-barang') || '-';

            document.getElementById('detail_faktur').textContent = faktur;
            document.getElementById('detail_pelanggan').textContent = pelanggan;
            document.getElementById('detail_barang').textContent = barang;

            const tbody = document.getElementById('detail_body');
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin me-2"></i>Memuat riwayat pembayaran...</td></tr>';

            const formData = new FormData();
            formData.append('id_referensi', id);
            formData.append('sumber', sumber);

            fetch('<?= BASEURL; ?>/piutang/getRiwayat', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    tbody.innerHTML = '';
                    if (!data || data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-circle-info me-1"></i>Belum ada riwayat cicilan pelunasan untuk tagihan ini.</td></tr>';
                        return;
                    }

                    data.forEach((row, idx) => {
                        let buktiBtn = '<span class="text-muted small">-</span>';
                        if (row.bukti_bayar) {
                            buktiBtn = `<a href="<?= BASEURL; ?>/img/bukti_piutang/${encodeURIComponent(row.bukti_bayar)}" target="_blank" class="btn btn-xs btn-outline-primary py-0 px-2 rounded" title="Lihat Foto Bukti"><i class="fas fa-image"></i></a>`;
                        }

                        let tgl = row.tanggal_bayar || '-';
                        if (row.tanggal_bayar) {
                            const parts = row.tanggal_bayar.split(' ')[0].split('-');
                            if (parts.length === 3) {
                                tgl = `${parts[2]}/${parts[1]}/${parts[0]}`;
                            }
                        }

                        const nominal = Math.round(parseFloat(row.jumlah_bayar) || 0).toLocaleString('id-ID');

                        const tr = `
                            <tr>
                                <td class="text-center fw-semibold">${idx + 1}</td>
                                <td class="text-center font-monospace">${escapeHtml(tgl)}</td>
                                <td class="small text-dark fw-medium">${escapeHtml(barang)}</td>
                                <td class="text-end fw-bold text-success">Rp ${nominal}</td>
                                <td class="text-center"><span class="badge bg-light text-dark border">${escapeHtml(row.metode_bayar || 'Tunai')}</span></td>
                                <td><small class="text-muted">${escapeHtml(row.keterangan || '-')}</small></td>
                                <td class="text-center">${buktiBtn}</td>
                            </tr>
                        `;
                        tbody.innerHTML += tr;
                    });
                })
                .catch(err => {
                    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger py-4">Gagal memuat data riwayat pembayaran.</td></tr>';
                    console.error(err);
                });
        });
    });
});
</script>