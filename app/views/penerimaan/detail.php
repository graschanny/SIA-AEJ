<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-eye text-primary me-2"></i><?= $data['judul']; ?></h3>
        <div class="d-flex gap-2">
            <a href="<?= BASEURL; ?>/penerimaan/cetak/<?= $data['penerimaan']['id_penerimaan']; ?>" target="_blank" class="btn btn-danger rounded-pill px-4 shadow-sm fw-semibold">
                <i class="fas fa-print me-1"></i> Cetak Bukti Penerimaan (PDF)
            </a>
            <a href="<?= BASEURL; ?>/penerimaan" class="btn btn-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 mb-4 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold"><i class="fas fa-file-invoice text-warning me-2"></i>Informasi Faktur</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted" width="130">No. Faktur</td>
                            <td class="fw-bold">: <?= htmlspecialchars($data['penerimaan']['no_faktur']) ?: '<em class="text-muted">Tidak ada</em>'; ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal</td>
                            <td class="fw-bold">: <?= date('d F Y', strtotime($data['penerimaan']['tanggal'])); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Supplier</td>
                            <td class="fw-bold">: <span class="badge bg-primary rounded-pill px-3"><?= htmlspecialchars($data['penerimaan']['nama_supplier']); ?></span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">No. Telp</td>
                            <td class="fw-semibold">: <?= !empty($data['penerimaan']['no_telp_supplier']) ? htmlspecialchars($data['penerimaan']['no_telp_supplier']) : '<em class="text-muted">Tidak ada data</em>'; ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Keterangan</td>
                            <td>: <?= htmlspecialchars($data['penerimaan']['keterangan']) ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Biaya</td>
                            <td class="fw-bold fs-5 text-dark">: Rp <?= number_format($data['penerimaan']['total_biaya'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php 
                            $totBiaya = floatval($data['penerimaan']['total_biaya']);
                            $totDibayar = floatval($data['penerimaan']['total_dibayar']);
                            $sisaTagihan = max(0, $totBiaya - $totDibayar);
                            $badgeSt = ($data['penerimaan']['status_bayar'] === 'Lunas') ? 'bg-success' : (($data['penerimaan']['status_bayar'] === 'Sebagian') ? 'bg-warning text-dark' : 'bg-danger');
                        ?>
                        <tr>
                            <td class="text-muted">Sudah Dibayar</td>
                            <td class="fw-bold text-success">: Rp <?= number_format($totDibayar, 0, ',', '.'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Sisa Tagihan</td>
                            <td class="fw-bold text-danger">: Rp <?= number_format($sisaTagihan, 0, ',', '.'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status Bayar</td>
                            <td>: <span class="badge <?= $badgeSt; ?> rounded-pill px-3 py-1"><?= $data['penerimaan']['status_bayar']; ?></span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- KARTU HISTORI PEMBAYARAN KEPADA SUPPLIER -->
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-1 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="fas fa-clock-rotate-left text-primary me-2"></i>Histori Pembayaran</h5>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="<?= BASEURL; ?>/pembayaran" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1">
                            <i class="fas fa-wallet me-1"></i> Ke Modul Bayar
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-3">
                    <?php if (empty($data['riwayat_bayar'])): ?>
                        <div class="text-muted text-center py-3">
                            <i class="fas fa-circle-info me-1 text-secondary"></i> Belum ada pembayaran untuk faktur ini.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tgl Bayar</th>
                                        <th class="text-end">Nominal</th>
                                        <th>Metode</th>
                                        <th class="text-center">Bukti</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data['riwayat_bayar'] as $rb): ?>
                                        <tr>
                                            <td class="fw-semibold text-secondary"><?= date('d/m/Y', strtotime($rb['tanggal_bayar'])); ?></td>
                                            <td class="text-end fw-bold text-success">Rp <?= number_format($rb['jumlah_bayar'], 0, ',', '.'); ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($rb['metode_bayar']); ?></span></td>
                                            <td class="text-center">
                                                <?php if (!empty($rb['bukti_bayar'])): ?>
                                                    <a href="<?= BASEURL; ?>/img/bukti_bayar/<?= $rb['bukti_bayar']; ?>" target="_blank" class="btn btn-xs btn-outline-success py-0 px-2 rounded" title="Lihat Bukti Transfer">
                                                        <i class="fas fa-image"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold"><i class="fas fa-images text-info me-2"></i>Bukti Nota</h5>
                </div>
                <div class="card-body text-center">
                    <?php if(empty($data['nota'])): ?>
                        <div class="text-muted py-4">
                            <i class="fas fa-image fs-1 mb-2 opacity-25"></i>
                            <p class="mb-0">Tidak ada gambar bukti nota.</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-2 justify-content-center">
                            <?php foreach($data['nota'] as $nota): ?>
                                <div class="col-6">
                                    <a href="<?= BASEURL; ?>/img/nota/<?= $nota['nama_file']; ?>" target="_blank">
                                        <img src="<?= BASEURL; ?>/img/nota/<?= $nota['nama_file']; ?>" class="img-fluid rounded border shadow-sm mb-2" style="max-height:150px; object-fit:cover;">
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-2">
                    <h5 class="fw-bold"><i class="fas fa-box-open text-success me-2"></i>Daftar Barang Diterima</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga Beli</th>
                                    <th class="text-end pe-4">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach($data['detail'] as $dt): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?= $no++; ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($dt['kode_barang']); ?></span></td>
                                    <td class="fw-bold"><?= htmlspecialchars($dt['nama_barang']); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-success rounded-pill px-3 py-1 fs-6"><?= $dt['jumlah']; ?></span>
                                    </td>
                                    <td class="text-end">Rp <?= number_format($dt['harga_beli'], 0, ',', '.'); ?></td>
                                    <td class="text-end pe-4 fw-bold text-dark">Rp <?= number_format($dt['subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
