<style>
    .card-tagihan {
        border-radius: 12px;
        border: none;
    }

    .table-modern thead th {
        background-color: #1e293b;
        color: #f8fafc;
        font-weight: 700;
        font-size: 0.95rem;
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
        font-size: 1.02rem;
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

    .badge-supplier {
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
</style>

<div class="container mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-wallet text-primary me-2"></i><?= $data['judul']; ?>
            </h3>
            <small class="text-muted">Penyelesaian utang dagang supplier, audit riwayat cicilan/termin, dan rekap
                histori pengeluaran kas pelunasan.</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if (($data['tab'] ?? 'tagihan') === 'histori'): ?>
                <a href="<?= BASEURL; ?>/pembayaran/cetakRiwayatPdf?keyword=<?= urlencode($data['keyword'] ?? ''); ?>&supplier=<?= urlencode($data['supplier'] ?? ''); ?>&tgl_mulai=<?= urlencode($data['tgl_mulai'] ?? ''); ?>&tgl_selesai=<?= urlencode($data['tgl_selesai'] ?? ''); ?>"
                    target="_blank" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold shadow-sm">
                    <i class="fas fa-file-pdf me-1"></i> Cetak Histori Pembayaran (PDF)
                </a>
            <?php endif; ?>
            <a href="<?= BASEURL; ?>/penerimaan"
                class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="fas fa-truck-ramp-box me-1"></i> Data Penerimaan Barang
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['flash_pembayaran'])): ?>
        <?php $fp = $_SESSION['flash_pembayaran']; unset($_SESSION['flash_pembayaran']); ?>
        <div class="alert alert-<?= $fp['type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
            <i class="fas <?= $fp['type'] === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'; ?> me-2"></i>
            <?= htmlspecialchars($fp['message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- TAB NAVIGASI UTAMA -->
    <?php
    $st = $data['summary_tagihan'] ?? ['total_belum_lunas' => 0];
    $sh = $data['summary_riwayat'] ?? ['total_transaksi' => 0];
    ?>
    <div class="mb-3">
        <ul class="nav nav-pills gap-2 p-1 bg-white rounded-pill shadow-sm border d-inline-flex">
            <li class="nav-item">
                <a class="nav-link rounded-pill fw-semibold px-4 py-2 <?= (($data['tab'] ?? 'tagihan') !== 'histori') ? 'active bg-primary' : 'text-secondary'; ?>"
                    href="<?= BASEURL; ?>/pembayaran?tab=tagihan<?= !empty($data['supplier']) ? '&supplier=' . urlencode($data['supplier']) : ''; ?>">
                    <i class="fas fa-file-invoice me-2"></i>Daftar Tagihan Supplier (Utang)
                    <span
                        class="badge <?= (($data['tab'] ?? 'tagihan') !== 'histori') ? 'bg-white text-primary' : 'bg-secondary text-white'; ?> rounded-pill ms-1"><?= $st['total_belum_lunas'] ?? 0; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill fw-semibold px-4 py-2 <?= (($data['tab'] ?? 'tagihan') === 'histori') ? 'active bg-success' : 'text-secondary'; ?>"
                    href="<?= BASEURL; ?>/pembayaran?tab=histori<?= !empty($data['supplier']) ? '&supplier=' . urlencode($data['supplier']) : ''; ?>">
                    <i class="fas fa-clock-rotate-left me-2"></i>Histori Riwayat Pembayaran
                    <span
                        class="badge <?= (($data['tab'] ?? 'tagihan') === 'histori') ? 'bg-white text-success' : 'bg-secondary text-white'; ?> rounded-pill ms-1"><?= count($data['riwayat_semua'] ?? []); ?></span>
                </a>
            </li>
        </ul>
    </div>

    <?php if (($data['tab'] ?? 'tagihan') !== 'histori'): ?>
        <!-- ======================= TAB 1: TAGIHAN SUPPLIER (UTANG) ======================= -->
        <!-- KARTU SUMMARY KPI TAGIHAN -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-primary">
                    <span class="text-muted small fw-semibold text-uppercase">Total Nilai Tagihan</span>
                    <h4 class="fw-bold text-dark mb-0 mt-1">Rp <?= number_format($st['total_tagihan'] ?? 0, 0, ',', '.'); ?>
                    </h4>
                    <small class="text-muted"><i class="fas fa-file-invoice me-1 text-primary"></i>
                        <?= $st['total_faktur'] ?? 0; ?> Faktur Masuk</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-success">
                    <span class="text-muted small fw-semibold text-uppercase">Sudah Dibayar (Lunas)</span>
                    <h4 class="fw-bold text-success mb-0 mt-1">Rp
                        <?= number_format($st['total_dibayar'] ?? 0, 0, ',', '.'); ?>
                    </h4>
                    <small class="text-success fw-medium"><i class="fas fa-circle-check me-1"></i> Beban Utang
                        Berkurang</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-danger">
                    <span class="text-muted small fw-semibold text-uppercase">Sisa Utang Belum Dibayar</span>
                    <h4 class="fw-bold text-danger mb-0 mt-1">Rp <?= number_format($st['total_sisa'] ?? 0, 0, ',', '.'); ?>
                    </h4>
                    <small class="text-danger fw-medium"><i class="fas fa-clock me-1"></i> Kewajiban ke Supplier</small>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-warning">
                    <span class="text-muted small fw-semibold text-uppercase">Faktur Belum Lunas</span>
                    <h4 class="fw-bold text-warning mb-0 mt-1"><?= $st['total_belum_lunas'] ?? 0; ?> <span
                            class="fs-6 fw-normal text-muted">Faktur</span></h4>
                    <small class="text-muted"><i class="fas fa-truck-loading me-1 text-warning"></i> Perlu
                        Pembayaran</small>
                </div>
            </div>
        </div>

        <!-- FILTER & PENCARIAN TAGIHAN -->
        <div class="card card-tagihan shadow-sm bg-white mb-3 p-3">
            <form action="<?= BASEURL; ?>/pembayaran" method="GET" class="row g-2 align-items-center">
                <input type="hidden" name="tab" value="tagihan">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="keyword" class="form-control border-start-0"
                            placeholder="Cari no faktur / catatan..."
                            value="<?= htmlspecialchars($data['keyword'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <select name="supplier" class="form-select">
                        <option value="">Semua Supplier</option>
                        <?php if (!empty($data['daftar_supplier'])): ?>
                            <?php foreach ($data['daftar_supplier'] as $sup): ?>
                                <option value="<?= htmlspecialchars($sup['nama_supplier']); ?>" <?= ($data['supplier'] ?? '') === $sup['nama_supplier'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($sup['nama_supplier']); ?>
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
                        </option>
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
                    <?php if (!empty($data['keyword']) || !empty($data['status']) || !empty($data['tgl_mulai']) || !empty($data['tgl_selesai']) || !empty($data['supplier'])): ?>
                        <a href="<?= BASEURL; ?>/pembayaran?tab=tagihan" class="btn btn-outline-secondary rounded-pill"
                            title="Reset Filter">
                            <i class="fas fa-rotate-left"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- KARTU TABEL UTAMA TAGIHAN -->
        <div class="card card-tagihan shadow-sm bg-white mb-4">
            <div class="table-responsive">
                <table class="table table-modern table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 130px;">No. Faktur</th>
                            <th scope="col" style="width: 150px;">Tanggal & Tempo</th>
                            <th scope="col" style="width: 140px;">Supplier</th>
                            <th scope="col" style="min-width: 170px;">Pembelian Barang</th>
                            <th scope="col" class="text-end" style="width: 130px;">Total Tagihan</th>
                            <th scope="col" class="text-end" style="width: 130px;">Sudah Bayar</th>
                            <th scope="col" class="text-end" style="width: 130px;">Sisa Tagihan</th>
                            <th scope="col" class="text-center" style="width: 110px;">Status</th>
                            <th scope="col" class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['tagihan'])): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="fas fa-receipt fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                    Belum ada daftar tagihan supplier atau tidak sesuai filter.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($data['tagihan'] as $row): ?>
                                <?php
                                $badgeClass = 'badge-soft-danger';
                                if ($row['status_bayar'] == 'Lunas') {
                                    $badgeClass = 'badge-soft-success';
                                } elseif ($row['status_bayar'] == 'Sebagian') {
                                    $badgeClass = 'badge-soft-warning';
                                }
                                ?>
                                <tr>
                                    <td>
                                        <span
                                            class="badge-faktur"><?= htmlspecialchars($row['no_faktur']) ?: ('FAK-' . $row['id_referensi']); ?></span>
                                        <?php if (($row['sumber'] ?? '') === 'saldo_awal'): ?>
                                            <div class="mt-1">
                                                <span
                                                    class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25"
                                                    style="font-size: 0.72rem;">Saldo Awal</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-secondary fw-semibold">
                                        <div class="mb-1"><i class="far fa-calendar me-1 text-muted"></i>Masuk:
                                            <?= date('d/m/Y', strtotime($row['tanggal'])); ?>
                                        </div>
                                        <?php if (!empty($row['jatuh_tempo'])): ?>
                                            <div class="mb-1"><i class="far fa-calendar-check me-1 text-muted"></i>Tempo:
                                                <?= date('d/m/Y', strtotime($row['jatuh_tempo'])); ?>
                                            </div>
                                            <?php if ($row['status_bayar'] != 'Lunas'): ?>
                                                <?php if ($row['sisa_hari_tempo'] < 0): ?>
                                                    <small class="badge bg-danger"><i class="fas fa-exclamation-circle me-1"></i>Overdue (Telat
                                                        <?= abs($row['sisa_hari_tempo']); ?> Hari)</small>
                                                <?php elseif ($row['sisa_hari_tempo'] <= 7): ?>
                                                    <small class="badge bg-warning text-dark"><i
                                                            class="fas fa-clock me-1"></i>H-<?= $row['sisa_hari_tempo']; ?> Jatuh Tempo</small>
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
                                        <span class="badge-supplier">
                                            <i class="fas fa-building me-1"></i><?= htmlspecialchars($row['nama_supplier']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-medium"
                                            style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.4;"
                                            title="<?= htmlspecialchars($row['barang_dibeli'] ?: '-'); ?>">
                                            <i
                                                class="fas fa-boxes-stacked me-1 text-secondary opacity-75"></i><?= htmlspecialchars($row['barang_dibeli'] ?: '-'); ?>
                                        </div>
                                    </td>
                                    <td class="text-end text-dark fw-semibold">
                                        Rp <?= number_format($row['total_biaya'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-end text-success fw-semibold">
                                        Rp <?= number_format($row['total_dibayar'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-end fw-bold text-danger">
                                        Rp <?= number_format($row['sisa_tagihan'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill px-2.5 py-1 <?= $badgeClass; ?>">
                                            <?= $row['status_bayar']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <!-- Tombol Bayar -->
                                            <?php if ($row['status_bayar'] != 'Lunas'): ?>
                                                <button type="button"
                                                    class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 fw-semibold btn-modal-bayar shadow-sm"
                                                    data-id="<?= $row['id_referensi']; ?>" data-sumber="<?= $row['sumber']; ?>"
                                                    data-faktur="<?= htmlspecialchars($row['no_faktur']) ?: ('FAK-' . $row['id_referensi']); ?>"
                                                    data-supplier="<?= htmlspecialchars($row['nama_supplier']); ?>"
                                                    data-sisa="<?= round(floatval($row['sisa_tagihan'])); ?>" data-bs-toggle="modal"
                                                    data-bs-target="#modalBayar">
                                                    <i class="fas fa-credit-card me-1"></i> Bayar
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
                                                data-faktur="<?= htmlspecialchars($row['no_faktur']) ?: ('FAK-' . $row['id_referensi']); ?>"
                                                data-supplier="<?= htmlspecialchars($row['nama_supplier']); ?>"
                                                data-barang="<?= htmlspecialchars($row['barang_dibeli'] ?: '-'); ?>"
                                                data-bs-toggle="modal" data-bs-target="#modalDetail">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </button>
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
        <!-- ======================= TAB 2: HISTORI PEMBAYARAN SUPPLIER ======================= -->
        <!-- KARTU SUMMARY KPI HISTORI -->
        <div class="row g-3 mb-4">
            <div class="col-md-4 col-sm-6">
                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-danger">
                    <span class="text-muted small fw-semibold text-uppercase">Total Pengeluaran Kas/Bank</span>
                    <h4 class="fw-bold text-danger mb-0 mt-1">Rp
                        <?= number_format($sh['total_nominal'] ?? 0, 0, ',', '.'); ?>
                    </h4>
                    <small class="text-muted"><i class="fas fa-arrow-up text-danger me-1"></i> Untuk Pelunasan Utang
                        Supplier</small>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-primary">
                    <span class="text-muted small fw-semibold text-uppercase">Total Transaksi Bayar</span>
                    <h4 class="fw-bold text-primary mb-0 mt-1"><?= $sh['total_transaksi'] ?? 0; ?> <span
                            class="fs-6 fw-normal text-muted">Kali Bayar</span></h4>
                    <small class="text-muted"><i class="fas fa-receipt text-primary me-1"></i> Riwayat Pembayaran
                        Tercatat</small>
                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="p-3 bg-white rounded-3 shadow-sm border-start border-4 border-info">
                    <span class="text-muted small fw-semibold text-uppercase">Rata-rata Pembayaran</span>
                    <?php $avgBayar = ($sh['total_transaksi'] ?? 0) > 0 ? (($sh['total_nominal'] ?? 0) / $sh['total_transaksi']) : 0; ?>
                    <h4 class="fw-bold text-info mb-0 mt-1">Rp <?= number_format($avgBayar, 0, ',', '.'); ?></h4>
                    <small class="text-muted"><i class="fas fa-calculator text-info me-1"></i> Per Satu Kali Transaksi
                        Bayar</small>
                </div>
            </div>
        </div>

        <!-- FILTER & PENCARIAN HISTORI -->
        <div class="card card-tagihan shadow-sm bg-white mb-3 p-3">
            <form action="<?= BASEURL; ?>/pembayaran" method="GET" class="row g-2 align-items-center">
                <input type="hidden" name="tab" value="histori">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="keyword" class="form-control border-start-0"
                            placeholder="Cari faktur / catatan..." value="<?= htmlspecialchars($data['keyword'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <select name="supplier" class="form-select">
                        <option value="">Semua Supplier</option>
                        <?php if (!empty($data['daftar_supplier'])): ?>
                            <?php foreach ($data['daftar_supplier'] as $sup): ?>
                                <option value="<?= htmlspecialchars($sup['nama_supplier']); ?>" <?= ($data['supplier'] ?? '') === $sup['nama_supplier'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($sup['nama_supplier']); ?>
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
                    <?php if (!empty($data['keyword']) || !empty($data['tgl_mulai']) || !empty($data['tgl_selesai']) || !empty($data['supplier'])): ?>
                        <a href="<?= BASEURL; ?>/pembayaran?tab=histori" class="btn btn-outline-secondary rounded-pill"
                            title="Reset Filter">
                            <i class="fas fa-rotate-left"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- TABEL HISTORI PEMBAYARAN SUPPLIER -->
        <div class="card card-tagihan shadow-sm bg-white mb-4">
            <div class="table-responsive">
                <table class="table table-modern table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 45px;" class="text-center">No</th>
                            <th scope="col" style="width: 120px;">Tgl Bayar</th>
                            <th scope="col" style="width: 140px;">No. Faktur</th>
                            <th scope="col" style="width: 170px;">Supplier</th>
                            <th scope="col" style="min-width: 160px;">Pembelian Barang</th>
                            <th scope="col" class="text-end" style="width: 125px;">Total Tagihan</th>
                            <th scope="col" class="text-end" style="width: 125px;">Bayar Ini</th>
                            <th scope="col" class="text-end" style="width: 125px;">Total Dibayar</th>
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
                                    Belum ada data histori pembayaran ke supplier yang tercatat.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($data['riwayat_semua'] as $rh): ?>
                                <tr>
                                    <td class="text-center text-muted fw-semibold"><?= $no++; ?></td>
                                    <td class="text-secondary fw-semibold">
                                        <div><i
                                                class="far fa-calendar-check me-1 text-primary"></i><?= date('d/m/Y', strtotime($rh['tanggal_bayar'])); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            class="badge-faktur"><?= htmlspecialchars($rh['no_faktur']) ?: ('FAK-' . $rh['id_penerimaan']); ?></span>
                                        <?php if (($rh['sumber'] ?? '') === 'saldo_awal'): ?>
                                            <div class="mt-1">
                                                <span
                                                    class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25"
                                                    style="font-size: 0.72rem;">Saldo Awal</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-supplier">
                                            <i class="fas fa-building me-1"></i><?= htmlspecialchars($rh['nama_supplier']); ?>
                                        </span>
                                        <?php if (!empty($rh['no_telp_supplier'])): ?>
                                            <div class="small text-muted mt-0.5"><i
                                                    class="fas fa-phone fa-xs me-1"></i><?= htmlspecialchars($rh['no_telp_supplier']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-medium" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.4;" title="<?= htmlspecialchars($rh['barang_dibeli'] ?? '-'); ?>">
                                            <i class="fas fa-boxes-stacked me-1 text-secondary opacity-75"></i><?= htmlspecialchars($rh['barang_dibeli'] ?? '-'); ?>
                                        </div>
                                    </td>
                                    <!-- Harga Total Tagihan Pembelian -->
                                    <td class="text-end fw-semibold text-dark">
                                        Rp <?= number_format($rh['total_biaya'], 0, ',', '.'); ?>
                                    </td>
                                    <!-- Nominal Pembayaran Baris Ini -->
                                    <td class="text-end fw-bold text-danger fs-6">
                                        - Rp <?= number_format($rh['jumlah_bayar'], 0, ',', '.'); ?>
                                    </td>
                                    <!-- Total Sudah Dibayar (Termasuk DP) -->
                                    <td class="text-end fw-semibold text-primary">
                                        Rp <?= number_format($rh['total_dibayar'], 0, ',', '.'); ?>
                                    </td>
                                    <!-- Sisa Kurang -->
                                    <td class="text-end fw-bold">
                                        <?php if ($rh['sisa_tagihan'] <= 0): ?>
                                            <span class="text-success"><i class="fas fa-check-circle me-1"></i>Rp 0</span>
                                        <?php else: ?>
                                            <span class="text-danger">Rp <?= number_format($rh['sisa_tagihan'], 0, ',', '.'); ?></span>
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
                                    <!-- Bukti Transfer -->
                                    <td class="text-center">
                                        <?php if (!empty($rh['bukti_bayar'])): ?>
                                            <a href="<?= BASEURL; ?>/img/bukti_bayar/<?= $rh['bukti_bayar']; ?>" target="_blank"
                                                class="btn btn-sm btn-outline-success rounded-pill px-2 py-0.5 fw-semibold shadow-sm"
                                                title="Lihat Foto Bukti">
                                                <i class="fas fa-image"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Status Faktur -->
                                    <td class="text-center">
                                        <?php
                                        $badgeSt = ($rh['status_bayar'] === 'Lunas') ? 'badge-soft-success' : 'badge-soft-warning';
                                        ?>
                                        <span class="badge rounded-pill px-2.5 py-1 <?= $badgeSt; ?>">
                                            <?= htmlspecialchars($rh['status_bayar']); ?>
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

<!-- ================= 1. MODAL INPUT PEMBAYARAN ================= -->
<div class="modal fade" id="modalBayar" tabindex="-1" aria-labelledby="modalBayarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <form action="<?= BASEURL; ?>/pembayaran/simpan" method="post" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white py-3">
                    <h6 class="modal-title fw-bold" id="modalBayarLabel">
                        <i class="fas fa-hand-holding-dollar me-2 text-warning"></i>Input Pembayaran Supplier
                    </h6>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_penerimaan" id="modal_id_penerimaan">
                    <input type="hidden" name="sumber" id="modal_sumber" value="penerimaan">

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Faktur & Supplier</label>
                            <input type="text" class="form-control form-control-sm fw-bold bg-white text-dark"
                                id="modal_faktur_supplier" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Sisa Tagihan Belum Lunas</label>
                            <input type="text" class="form-control form-control-sm fw-bold text-danger bg-white"
                                id="modal_sisa_tampil" readonly>
                        </div>
                    </div>

                    <hr class="my-3 border-light-subtle">

                    <div class="mb-3">
                        <label for="tanggal_bayar" class="form-label small fw-bold text-dark mb-1">Tanggal Bayar</label>
                        <input type="date" class="form-control" name="tanggal_bayar" value="<?= date('Y-m-d'); ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="modal_jumlah_bayar" class="form-label small fw-bold text-dark mb-1">Nominal
                            Pembayaran (Rp) *</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold bg-light text-muted">Rp</span>
                            <input type="text" class="form-control fw-bold text-primary fs-5" name="jumlah_bayar"
                                id="modal_jumlah_bayar" placeholder="0" autocomplete="off" required>
                        </div>
                        <div id="bayar_sisa_error" class="text-danger small fw-semibold mt-1 d-none">
                            <i class="fas fa-exclamation-circle me-1"></i>Nominal tidak boleh melebihi sisa tagihan.
                        </div>
                        <div class="form-text text-muted">Ketik nominal tanpa .00 (otomatis berformat titik ribuan, maksimal sesuai sisa tagihan).
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="metode_bayar" class="form-label small fw-bold text-dark mb-1">Metode
                            Pembayaran</label>
                        <select class="form-select" name="metode_bayar" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Tunai / Cash">Tunai / Cash</option>
                            <option value="Giro / Cek">Giro / Cek</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="bukti_bayar" class="form-label small fw-bold text-dark mb-1">Bukti Transfer / Nota
                            Bayar (Opsional)</label>
                        <input type="file" class="form-control" name="bukti_bayar" accept="image/*">
                    </div>

                    <div class="mb-0">
                        <label for="keterangan" class="form-label small fw-bold text-dark mb-1">Keterangan /
                            Catatan</label>
                        <textarea class="form-control" name="keterangan" rows="2"
                            placeholder="Contoh: Cicilan ke-1 / Lunas via transfer BCA"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-semibold"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn_submit_bayar" class="btn btn-success rounded-pill px-4 btn-sm fw-bold shadow-sm">
                        <i class="fas fa-check me-1"></i> Simpan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= 2. MODAL DETAIL & RIWAYAT PEMBAYARAN ================= -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold" id="modalDetailLabel">
                    <i class="fas fa-clock-rotate-left me-2 text-info"></i>Riwayat Pembayaran Supplier
                </h6>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="p-2.5 rounded-3 bg-light border border-light-subtle mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                        <div>
                            <span class="text-muted small">No. Faktur:</span>
                            <strong class="text-dark ms-1" id="detail_faktur">-</strong>
                        </div>
                        <div>
                            <span class="text-muted small">Supplier:</span>
                            <strong class="text-primary ms-1" id="detail_supplier">-</strong>
                        </div>
                    </div>
                    <div class="border-top pt-2 mt-1">
                        <span class="text-muted small"><i class="fas fa-boxes-stacked me-1 text-secondary"></i>Pembelian
                            Barang / Keperluan:</span>
                        <strong class="text-dark ms-1 small" id="detail_barang">-</strong>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 110px;">Tanggal</th>
                                <th style="min-width: 170px;">Pembelian Barang</th>
                                <th class="text-end" style="width: 135px;">Nominal Bayar</th>
                                <th style="width: 120px;">Metode</th>
                                <th>Keterangan</th>
                                <th class="text-center" style="width: 100px;">Bukti Bayar</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-riwayat">
                            <!-- Data riwayat akan dimuat via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-semibold"
                    data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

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

        // Format titik ribuan otomatis saat mengetik nominal & validasi max sisa
        const inputJumlahBayar = document.getElementById('modal_jumlah_bayar');
        const errorSisaEl = document.getElementById('bayar_sisa_error');
        const btnSubmitBayar = document.getElementById('btn_submit_bayar');
        const formBayar = inputJumlahBayar ? inputJumlahBayar.closest('form') : null;
        let maxSisaBayar = 0;

        function validateBayarNominal() {
            if (!inputJumlahBayar) return true;
            const rawNum = parseInt((inputJumlahBayar.value || '').replace(/[^0-9]/g, ''), 10) || 0;
            if (maxSisaBayar > 0 && rawNum > maxSisaBayar) {
                inputJumlahBayar.classList.add('is-invalid');
                if (errorSisaEl) {
                    errorSisaEl.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Nominal pembayaran melebihi sisa tagihan (Maks: Rp ' + formatRibuan(maxSisaBayar) + ')!';
                    errorSisaEl.classList.remove('d-none');
                }
                if (btnSubmitBayar) btnSubmitBayar.disabled = true;
                return false;
            }
            inputJumlahBayar.classList.remove('is-invalid');
            if (errorSisaEl) errorSisaEl.classList.add('d-none');
            if (btnSubmitBayar) btnSubmitBayar.disabled = false;
            return true;
        }

        if (inputJumlahBayar) {
            inputJumlahBayar.addEventListener('input', function () {
                this.value = formatRibuan(this.value);
                validateBayarNominal();
            });
        }

        if (formBayar) {
            formBayar.addEventListener('submit', function (e) {
                const rawNum = parseInt((inputJumlahBayar.value || '').replace(/[^0-9]/g, ''), 10) || 0;
                if (rawNum <= 0) {
                    e.preventDefault();
                    inputJumlahBayar.classList.add('is-invalid');
                    if (errorSisaEl) {
                        errorSisaEl.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i>Nominal pembayaran harus lebih dari Rp 0!';
                        errorSisaEl.classList.remove('d-none');
                    }
                    return;
                }
                if (!validateBayarNominal()) {
                    e.preventDefault();
                }
            });
        }

        // Event delegation untuk tombol Bayar & Detail
        document.addEventListener('click', function (e) {
            // 1. Trigger Modal Input Pembayaran
            const btnBayar = e.target.closest('.btn-modal-bayar');
            if (btnBayar) {
                const id = btnBayar.getAttribute('data-id') || '';
                const sumber = btnBayar.getAttribute('data-sumber') || 'penerimaan';
                const faktur = btnBayar.getAttribute('data-faktur') || '-';
                const supplier = btnBayar.getAttribute('data-supplier') || '-';
                const sisaRaw = btnBayar.getAttribute('data-sisa');
                const sisa = Math.max(0, Math.round(parseFloat(sisaRaw) || 0));
                maxSisaBayar = sisa;

                document.getElementById('modal_id_penerimaan').value = id;
                document.getElementById('modal_sumber').value = sumber;
                document.getElementById('modal_faktur_supplier').value = faktur + ' - ' + supplier;
                document.getElementById('modal_sisa_tampil').value = 'Rp ' + formatRibuan(sisa);

                if (inputJumlahBayar) {
                    inputJumlahBayar.value = '';
                    validateBayarNominal();
                }
                return;
            }

            // 2. Trigger Modal Detail / Riwayat via AJAX Fetch
            const btnDetail = e.target.closest('.btn-modal-detail');
            if (btnDetail) {
                const id = btnDetail.getAttribute('data-id') || '';
                const sumber = btnDetail.getAttribute('data-sumber') || 'penerimaan';
                const faktur = btnDetail.getAttribute('data-faktur') || '-';
                const supplier = btnDetail.getAttribute('data-supplier') || '-';
                const barang = btnDetail.getAttribute('data-barang') || '-';

                document.getElementById('detail_faktur').textContent = faktur;
                document.getElementById('detail_supplier').textContent = supplier;
                document.getElementById('detail_barang').textContent = barang;

                const tbody = document.getElementById('tbody-riwayat');
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data riwayat...</td></tr>';

                const formData = new FormData();
                formData.append('id_penerimaan', id);
                formData.append('sumber', sumber);

                fetch('<?= BASEURL; ?>/pembayaran/getRiwayat', {
                    method: 'POST',
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        let html = '';

                        if (!data || data.length === 0) {
                            html = '<tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pembayaran untuk faktur ini.</td></tr>';
                        } else {
                            data.forEach(function (row) {
                                let tglFormat = row.tanggal_bayar || '-';
                                if (row.tanggal_bayar) {
                                    let parts = row.tanggal_bayar.split(' ')[0].split('-');
                                    if (parts.length === 3) {
                                        tglFormat = parts[2] + '/' + parts[1] + '/' + parts[0];
                                    }
                                }
                                let nominal = Math.round(parseFloat(row.jumlah_bayar) || 0).toLocaleString('id-ID');

                                let buktiHtml = '<span class="text-muted small">-</span>';
                                if (row.bukti_bayar && row.bukti_bayar !== '') {
                                    let urlGambar = '<?= BASEURL; ?>/img/bukti_bayar/' + encodeURIComponent(row.bukti_bayar);
                                    buktiHtml = `
                                    <a href="${urlGambar}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-0.5 fw-semibold">
                                        <i class="fas fa-image me-1"></i> Bukti
                                    </a>`;
                                }

                                html += `
                                <tr>
                                    <td class="text-secondary fw-semibold">${escapeHtml(tglFormat)}</td>
                                    <td class="text-dark small fw-medium">${escapeHtml(barang)}</td>
                                    <td class="text-end fw-bold text-success">Rp ${nominal}</td>
                                    <td><span class="badge bg-light text-dark border px-2 py-1">${escapeHtml(row.metode_bayar)}</span></td>
                                    <td class="text-muted">${escapeHtml(row.keterangan || '-')}</td>
                                    <td class="text-center">${buktiHtml}</td>
                                </tr>`;
                            });
                        }

                        tbody.innerHTML = html;
                    })
                    .catch(err => {
                        console.error('Response Error:', err);
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-4">Gagal memuat data riwayat pembayaran.</td></tr>';
                    });
            }
        });
    });
</script>