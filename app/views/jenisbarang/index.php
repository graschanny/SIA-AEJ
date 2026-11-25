<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-lg-6">
            <h3 class="fw-bold text-dark"><i class="fas fa-tags text-primary me-2"></i>Kategori & Jenis Kode Barang</h3>
            <p class="text-muted">Kelola daftar prefix/awalan kode untuk auto-generate kode barang baru.</p>
        </div>
        <div class="col-lg-6 text-end">
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#formModalJenis">
                <i class="fas fa-plus me-1"></i> Tambah Jenis Kode Baru
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mt-2">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="text-center" width="8%">No</th>
                            <th scope="col" width="25%">Jenis Kode (Prefix)</th>
                            <th scope="col">Keterangan / Kategori</th>
                            <th scope="col" class="text-center" width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($data['jenis'] as $jns) : ?>
                            <tr>
                                <td class="text-center fw-semibold"><?= $no++; ?></td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary fs-6 px-3 py-2 border border-primary border-opacity-25 rounded-pill">
                                        <?= htmlspecialchars($jns['kode_prefix']); ?>
                                    </span>
                                </td>
                                <td class="fw-medium text-dark"><?= htmlspecialchars($jns['keterangan']); ?></td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-edit-jenis" 
                                                data-id="<?= $jns['id_jenis']; ?>"
                                                data-prefix="<?= htmlspecialchars($jns['kode_prefix']); ?>"
                                                data-keterangan="<?= htmlspecialchars($jns['keterangan']); ?>"
                                                title="Edit">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </button>
                                        <a href="<?= BASEURL; ?>/jenisbarang/hapus/<?= $jns['id_jenis']; ?>" 
                                           class="btn btn-sm btn-outline-danger btn-hapus-jenis" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus jenis kode <?= htmlspecialchars($jns['kode_prefix']); ?>?');"
                                           title="Hapus">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($data['jenis'])) : ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada data jenis kode barang.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Jenis Kode -->
<div class="modal fade" id="formModalJenis" tabindex="-1" aria-labelledby="judulModalJenis" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="judulModalJenis">Tambah Jenis Kode Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/jenisbarang/tambah" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode_prefix" class="form-label fw-semibold">Kode Prefix <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 text-uppercase" id="kode_prefix" name="kode_prefix" required placeholder="Contoh: ELK" maxlength="10">
                        <div class="form-text">Kode ini akan menjadi awalan auto-generate (contoh: ELK001, ELK002).</div>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold">Keterangan / Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3" id="keterangan" name="keterangan" required placeholder="Contoh: Barang Elektronik">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Kode</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Jenis Kode -->
<div class="modal fade" id="modalEditJenis" tabindex="-1" aria-labelledby="judulModalEditJenis" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="judulModalEditJenis">Edit Jenis Kode Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/jenisbarang/ubah" method="post">
                <input type="hidden" name="id_jenis" id="edit_id_jenis">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_kode_prefix" class="form-label fw-semibold">Kode Prefix <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 text-uppercase" id="edit_kode_prefix" name="kode_prefix" required placeholder="Contoh: ELK" maxlength="10">
                        <div class="form-text">Mengubah prefix kode akan memengaruhi format generate barang baru berikutnya.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_keterangan" class="form-label fw-semibold">Keterangan / Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3" id="edit_keterangan" name="keterangan" required placeholder="Contoh: Barang Elektronik">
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
    const editModal = new bootstrap.Modal(document.getElementById('modalEditJenis'));
    const btnEdits = document.querySelectorAll('.btn-edit-jenis');

    btnEdits.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const prefix = this.getAttribute('data-prefix');
            const ket = this.getAttribute('data-keterangan');

            document.getElementById('edit_id_jenis').value = id;
            document.getElementById('edit_kode_prefix').value = prefix;
            document.getElementById('edit_keterangan').value = ket;

            editModal.show();
        });
    });
});
</script>
