<style>
    .card-penerimaan {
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
</style>

<div class="container mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-truck-ramp-box text-primary me-2"></i>Riwayat Penerimaan Supplier
            </h3>
            <small class="text-muted">Kelola riwayat faktur masuk, pengadaan stok barang baru, cetak bukti barang masuk, dan pantau harga beli supplier.</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= BASEURL; ?>/penerimaan/cetakLaporanPdf?keyword=<?= urlencode($data['keyword'] ?? ''); ?>&supplier=<?= urlencode($data['supplier'] ?? ''); ?>&tgl_mulai=<?= urlencode($data['tgl_mulai'] ?? ''); ?>&tgl_selesai=<?= urlencode($data['tgl_selesai'] ?? ''); ?>" 
               target="_blank" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="fas fa-file-pdf me-1"></i> Cetak Rekap (PDF)
            </a>
            <a href="<?= BASEURL; ?>/penerimaan/tambah" class="btn btn-primary rounded-pill px-3 py-2 fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> Input Penerimaan Baru
            </a>
        </div>
    </div>

    <!-- FILTER & PENCARIAN -->
    <div class="card card-penerimaan shadow-sm bg-white mb-3 p-3">
        <form action="<?= BASEURL; ?>/penerimaan" method="GET" class="row g-2 align-items-center">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="keyword" class="form-control border-start-0" 
                           placeholder="Cari faktur, barang, atau catatan..." 
                           value="<?= htmlspecialchars($data['keyword'] ?? ''); ?>">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <select name="supplier" class="form-select">
                    <option value="">Semua Supplier</option>
                    <?php if (!empty($data['supplier_list'])): ?>
                        <?php foreach ($data['supplier_list'] as $sup): ?>
                            <option value="<?= htmlspecialchars($sup['nama_supplier']); ?>" <?= ($data['supplier'] ?? '') === $sup['nama_supplier'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($sup['nama_supplier']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <input type="date" name="tgl_mulai" class="form-control" title="Tanggal Mulai" value="<?= htmlspecialchars($data['tgl_mulai'] ?? ''); ?>">
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <input type="date" name="tgl_selesai" class="form-control" title="Tanggal Selesai" value="<?= htmlspecialchars($data['tgl_selesai'] ?? ''); ?>">
            </div>
            <div class="col-lg-2 col-md-4 col-12 d-flex gap-1">
                <button type="submit" class="btn btn-primary rounded-pill w-100 fw-semibold">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <?php if (!empty($data['keyword']) || !empty($data['supplier']) || !empty($data['tgl_mulai']) || !empty($data['tgl_selesai'])): ?>
                    <a href="<?= BASEURL; ?>/penerimaan" class="btn btn-outline-secondary rounded-pill" title="Reset Filter">
                        <i class="fas fa-rotate-left"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- KARTU TABEL UTAMA -->
    <div class="card card-penerimaan shadow-sm bg-white mb-4">
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-center" style="width: 50px;">No</th>
                        <th scope="col" style="width: 130px;">Tanggal</th>
                        <th scope="col" style="width: 170px;">Supplier</th>
                        <th scope="col">Barang Diterima</th>
                        <th scope="col" class="text-end" style="width: 150px;">Total Biaya</th>
                        <th scope="col" class="text-center" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['penerimaan'])) : ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                Belum ada data riwayat penerimaan barang.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php $no = 1; foreach ($data['penerimaan'] as $row) : ?>
                            <tr>
                                <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                                <td class="text-secondary fw-semibold">
                                    <div class="mb-1"><i class="far fa-calendar me-1 text-muted"></i><?= date('d-m-Y', strtotime($row['tanggal'])); ?></div>
                                    <?php if(!empty($row['no_faktur'])) : ?>
                                        <small class="badge-faktur d-inline-block" style="font-size:0.75rem;"><i class="fas fa-file-invoice me-1"></i><?= htmlspecialchars($row['no_faktur']); ?></small>
                                    <?php else: ?>
                                        <small class="badge bg-light text-secondary border d-inline-block" style="font-size:0.75rem;">Tanpa Faktur</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge-supplier d-inline-block text-truncate mb-1" style="max-width: 150px;">
                                        <i class="fas fa-building me-1"></i><?= htmlspecialchars($row['nama_supplier']); ?>
                                    </span>
                                    <?php if (!empty($row['no_telp_supplier'])) : ?>
                                        <div class="text-muted small" style="font-size: 0.8rem;">
                                            <i class="fas fa-phone-alt me-1 text-primary opacity-75"></i><?= htmlspecialchars($row['no_telp_supplier']); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-dark small fw-medium" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.5;">
                                        <?= htmlspecialchars($row['items_summary'] ?? '-'); ?>
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-dark fs-6">
                                    Rp <?= number_format($row['total_biaya'], 0, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?= BASEURL; ?>/penerimaan/cetak/<?= $row['id_penerimaan']; ?>" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1" title="Cetak Bukti Penerimaan (PDF)">
                                            <i class="fas fa-print me-1"></i> Cetak
                                        </a>
                                        <a href="<?= BASEURL; ?>/penerimaan/detail/<?= $row['id_penerimaan']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1" title="Detail">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL POPUP LIHAT NOTA -->
<div class="modal fade" id="modalNota" tabindex="-1" aria-labelledby="modalNotaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold" id="modalNotaLabel">
                    <i class="fas fa-file-invoice me-2 text-warning"></i>Bukti Nota Faktur
                </h6>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center" id="konten-nota">
                <p class="text-muted mb-0">Memuat gambar nota...</p>
            </div>
            <div class="modal-footer bg-light py-2 border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-semibold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnLihatNota = document.querySelectorAll('.btn-lihat-nota');
    const modalNotaElement = document.getElementById('modalNota');
    const modalNota = new bootstrap.Modal(modalNotaElement);
    const kontenNota = document.getElementById('konten-nota');
    const modalLabel = document.getElementById('modalNotaLabel');

    btnLihatNota.forEach(btn => {
        btn.addEventListener('click', function() {
            const idPenerimaan = this.getAttribute('data-id');
            const noFaktur = this.getAttribute('data-faktur');
            
            modalLabel.innerHTML = '<i class="fas fa-file-invoice me-2 text-warning"></i>Bukti Nota Faktur: <strong>' + noFaktur + '</strong>';
            kontenNota.innerHTML = '<div class="py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat gambar nota...</div>';
            modalNota.show();

            // Fetch AJAX data nota
            fetch('<?= BASEURL; ?>/penerimaan/getNotaJson/' + idPenerimaan)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        let html = '<div class="row g-3 justify-content-center">';
                        data.forEach(item => {
                            const urlGambar = '<?= BASEURL; ?>/img/nota/' + item.nama_file;
                            html += `
                                <div class="col-md-6">
                                    <div class="card border border-light-subtle shadow-sm rounded-3 overflow-hidden">
                                        <a href="${urlGambar}" target="_blank">
                                            <img src="${urlGambar}" class="card-img-top p-2" style="max-height: 280px; object-fit: contain; background: #f8f9fa;" alt="Nota">
                                        </a>
                                        <div class="card-body p-2 bg-light border-top">
                                            <a href="${urlGambar}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold">
                                                <i class="fas fa-up-right-from-square me-1"></i> Buka Ukuran Penuh
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        html += '</div>';
                        kontenNota.innerHTML = html;
                    } else {
                        kontenNota.innerHTML = '<div class="alert alert-warning border-0 mb-0 py-3">Tidak ada gambar nota yang diunggah untuk transaksi ini.</div>';
                    }
                })
                .catch(error => {
                    kontenNota.innerHTML = '<div class="alert alert-danger border-0 mb-0 py-3">Gagal memuat gambar nota. Pastikan file tersedia di direktori.</div>';
                });
        });
    });


});
</script>