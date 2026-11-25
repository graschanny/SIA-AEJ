<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-lg-6">
            <h3 class="fw-bold text-dark"><i class="fas fa-truck-loading text-primary me-2"></i>Katalog Supplier</h3>
            <p class="text-muted">Kelola data supplier dan pantau status tagihan pembayaran.</p>
        </div>
        <div class="col-lg-6 text-end">
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-toggle="modal" data-bs-target="#formModal">
                <i class="fas fa-plus me-1"></i> Tambah Supplier Baru
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <!-- Flash messages could go here if implemented -->
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mt-2">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="text-center" width="5%">No</th>
                            <th scope="col">Nama Supplier</th>
                            <th scope="col">No. Telepon</th>
                            <th scope="col" class="text-center">Tagihan Belum Lunas</th>
                            <th scope="col" class="text-end">Total Nilai Tagihan</th>
                            <th scope="col" class="text-center" width="16%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($data['supplier'] as $sup) : ?>
                            <tr>
                                <td class="text-center fw-semibold"><?= $no++; ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($sup['nama_supplier']); ?></td>
                                <td><?= htmlspecialchars($sup['no_telp'] ?: '-'); ?></td>
                                <td class="text-center">
                                    <?php if ($sup['jumlah_faktur_belum_lunas'] > 0) : ?>
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                            <?= $sup['jumlah_faktur_belum_lunas']; ?> Faktur
                                        </span>
                                        <?php if (!empty($sup['jumlah_faktur_saldo_awal']) && $sup['jumlah_faktur_saldo_awal'] > 0) : ?>
                                            <div class="mt-1">
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25" style="font-size: 0.7rem;">
                                                    <i class="fas fa-file-invoice me-1"></i><?= $sup['jumlah_faktur_saldo_awal']; ?> Saldo Awal
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                            Tidak Ada
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="fw-bold <?= $sup['total_tagihan'] > 0 ? 'text-danger' : 'text-muted' ?>">
                                        Rp <?= number_format($sup['total_tagihan'], 0, ',', '.'); ?>
                                    </div>
                                    <?php if (!empty($sup['total_tagihan_saldo_awal']) && $sup['total_tagihan_saldo_awal'] > 0 && !empty($sup['total_tagihan_penerimaan']) && $sup['total_tagihan_penerimaan'] > 0) : ?>
                                        <small class="text-muted d-block" style="font-size: 0.72rem;">
                                            (Termasuk Saldo Awal: Rp <?= number_format($sup['total_tagihan_saldo_awal'], 0, ',', '.'); ?>)
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-edit-supplier" 
                                                data-id="<?= $sup['id_supplier']; ?>"
                                                data-nama="<?= htmlspecialchars($sup['nama_supplier']); ?>"
                                                data-telp="<?= htmlspecialchars($sup['no_telp'] ?? ''); ?>"
                                                title="Edit">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </button>
                                        <a href="<?= BASEURL; ?>/supplier/hapus/<?= $sup['id_supplier']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus data supplier <?= htmlspecialchars($sup['nama_supplier']); ?>?');"
                                           title="Hapus">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($data['supplier'])) : ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-folder-open fs-3 mb-2 opacity-50"></i><br>
                                    Belum ada data supplier di katalog.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Supplier -->
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="judulModal">Tambah Data Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/supplier/tambah" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_supplier" class="form-label fw-semibold">Nama Supplier / PT <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3" id="nama_supplier" name="nama_supplier" required placeholder="Contoh: PT Sumber Makmur">
                        <div class="form-text">Pastikan nama persis dengan yang ada di faktur penerimaan agar sinkron dengan data tagihan.</div>
                    </div>
                    <div class="mb-3">
                        <label for="no_telp" class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                        <input type="text" class="form-control rounded-3" id="no_telp" name="no_telp" placeholder="Contoh: 08123456789">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Supplier -->
<div class="modal fade" id="modalEditSupplier" tabindex="-1" aria-labelledby="judulModalEditSupplier" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="judulModalEditSupplier">Edit Data Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/supplier/ubah" method="post">
                <input type="hidden" name="id_supplier" id="edit_id_supplier">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_nama_supplier" class="form-label fw-semibold">Nama Supplier / PT <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3" id="edit_nama_supplier" name="nama_supplier" required placeholder="Contoh: PT Sumber Makmur">
                        <div class="form-text">Mengubah nama supplier otomatis memperbarui data riwayat faktur terkait.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_no_telp" class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                        <input type="text" class="form-control rounded-3" id="edit_no_telp" name="no_telp" placeholder="Contoh: 08123456789">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 shadow-sm fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('modalEditSupplier'));
    const btnEdits = document.querySelectorAll('.btn-edit-supplier');

    btnEdits.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const telp = this.getAttribute('data-telp');

            document.getElementById('edit_id_supplier').value = id;
            document.getElementById('edit_nama_supplier').value = nama;
            document.getElementById('edit_no_telp').value = telp;

            editModal.show();
        });
    });
});
</script>
