<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-warning text-dark pt-3 pb-2 rounded-top-4">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Edit Informasi Surat Jalan / Supplier</h4>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info border-0 rounded-3 mb-4">
                        <i class="fas fa-info-circle me-2"></i><strong>Penting:</strong> Anda hanya dapat mengubah informasi surat/header. Untuk mengubah daftar item dan jumlah stok, silakan <strong>Hapus</strong> penerimaan ini dan input ulang untuk menjaga integritas pembukuan stok.
                    </div>

                    <form action="<?= BASEURL; ?>/penerimaan/update" method="post">
                        <input type="hidden" name="id_penerimaan" value="<?= $data['penerimaan']['id_penerimaan']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">No. Faktur / Surat Jalan</label>
                            <input type="text" class="form-control" name="no_faktur" value="<?= htmlspecialchars($data['penerimaan']['no_faktur']); ?>" placeholder="(Kosongkan jika tidak ada)">
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Tanggal Diterima</label>
                                <input type="date" class="form-control" name="tanggal" value="<?= $data['penerimaan']['tanggal']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Jatuh Tempo <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="jatuh_tempo" value="<?= $data['penerimaan']['jatuh_tempo']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Nama Supplier</label>
                                <input type="text" class="form-control" name="nama_supplier" value="<?= htmlspecialchars($data['penerimaan']['nama_supplier']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Keterangan Tambahan</label>
                            <textarea class="form-control" name="keterangan" rows="2"><?= htmlspecialchars($data['penerimaan']['keterangan']); ?></textarea>
                        </div>

                        <div class="d-flex gap-2 justify-content-end border-top pt-4">
                            <a href="<?= BASEURL; ?>/penerimaan" class="btn btn-light border fw-semibold px-4 rounded-pill">Batal</a>
                            <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
