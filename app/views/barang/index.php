<style>
    .card-master-barang {
        border-radius: 12px;
        border: none;
    }
    .table-modern thead th {
        background-color: #1e293b;
        color: #f8fafc;
        font-weight: 700;
        font-size: 0.95rem; /* Font Header Diperbesar */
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
        padding-top: 9px !important;    /* Jarak vertikal dipadatkan */
        padding-bottom: 9px !important;
        padding-left: 12px;
        padding-right: 12px;
        vertical-align: middle;
        font-size: 1.02rem;             /* Font Isi Tabel Diperbesar */
        border-color: #f1f5f9;
    }
    .search-wrapper-barang {
        position: relative;
    }
    .search-wrapper-barang i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    .search-wrapper-barang input {
        padding-left: 40px;
        border-radius: 10px;
        height: 44px;
        font-size: 0.95rem;
        border: 1px solid #cbd5e1;
    }
    .search-wrapper-barang input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .badge-stok-aman {
        background-color: #dcfce7;
        color: #15803d;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .badge-stok-kritis {
        background-color: #fee2e2;
        color: #dc2626;
        font-size: 0.9rem;
        font-weight: 700;
    }
    .badge-kode-barang {
        background-color: #f1f5f9;
        color: #1e293b;
        font-family: monospace;
        font-size: 0.92rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
    }
</style>

<div class="container mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-boxes-stacked text-primary me-2"></i>Daftar Master Barang
            </h3>
            <small class="text-muted">Kelola katalog produk, HPP moving average, harga jual, dan persediaan toko.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= BASEURL; ?>/barang/cetak" class="btn btn-outline-success rounded-pill px-3 fw-bold shadow-sm" target="_blank">
                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
            </a>
            <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'gudang'])) : ?>
            <a href="<?= BASEURL; ?>/barang/tambah" class="btn btn-primary rounded-pill px-3 fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Barang
            </a>
            <a href="<?= BASEURL; ?>/penerimaan/tambah" class="btn btn-outline-primary rounded-pill px-3 fw-bold shadow-sm" title="Input penerimaan supplier untuk menambah barang baru ke katalog">
                <i class="fas fa-truck-ramp-box me-1"></i> Tambah Barang Melalui Penerimaan Supplier
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- FLASH NOTIFIKASI -->
    <?php if (isset($_SESSION['flash_barang'])) : ?>
        <div class="alert alert-<?= $_SESSION['flash_barang']['type']; ?> alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="fas fa-<?= $_SESSION['flash_barang']['type'] === 'success' ? 'circle-check' : 'circle-exclamation'; ?> fs-5"></i>
            <div><?= $_SESSION['flash_barang']['pesan']; ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_barang']); ?>
    <?php endif; ?>

    <!-- KARTU TABEL UTAMA -->
    <div class="card card-master-barang shadow-sm bg-white mb-4">
        <!-- Live Search Bar -->
        <div class="p-3 border-bottom border-light-subtle">
            <div class="row">
                <div class="col-md-5 col-lg-4">
                    <div class="search-wrapper-barang">
                        <i class="fas fa-search"></i>
                        <input type="text" id="keyword" class="form-control" 
                               placeholder="Cari barcode, kode, atau nama barang..." 
                               autocomplete="off" value="<?= $data['keyword'] ?? ''; ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Master Barang -->
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-center" style="width: 50px;">No</th>
                        <th scope="col" class="text-center" style="width: 75px;">Foto</th>
                        <th scope="col" style="width: 140px;">Kode & Barcode</th>
                        <th scope="col" style="width: 220px;">Nama Barang</th>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'kasir') : ?>
                        <th scope="col" class="text-end" style="width: 140px;">Harga Beli (HPP)</th>
                        <?php endif; ?>
                        <th scope="col" class="text-end" style="width: 130px;">Harga Jual</th>
                        <th scope="col" class="text-center" style="width: 100px;">Stok</th>
                        <th scope="col" class="text-center" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <!-- Target penggantian data tabel oleh Live Search JavaScript -->
                <tbody id="tabel-barang">
                    <?php if (empty($data['barang'])) : ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="fas fa-box-open fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                Data barang tidak ditemukan.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($data['barang'] as $brg) : ?>
                            <?php 
                                $stok = $brg['stok'] ?? 0;
                                $isKritis = ($stok <= 5);
                                $hasFoto = !empty($brg['foto']) && file_exists(__DIR__ . '/../../../public/img/barang/' . $brg['foto']);
                                $fotoUrl = $hasFoto ? (BASEURL . '/img/barang/' . $brg['foto']) : '';
                            ?>
                            <tr>
                                <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                                <td class="text-center">
                                    <?php if ($hasFoto) : ?>
                                        <a href="<?= $fotoUrl; ?>" target="_blank" class="d-inline-block position-relative" title="Klik untuk lihat foto ukuran penuh">
                                            <img src="<?= $fotoUrl; ?>" alt="<?= htmlspecialchars($brg['nama_barang']); ?>" 
                                                 class="rounded-3 border shadow-sm" 
                                                 style="width: 48px; height: 48px; object-fit: cover; background: #f8fafc; transition: transform 0.15s ease;"
                                                 onmouseover="this.style.transform='scale(1.1)'" 
                                                 onmouseout="this.style.transform='scale(1)'">
                                        </a>
                                    <?php else : ?>
                                        <div class="rounded-3 border d-inline-flex align-items-center justify-content-center bg-light text-secondary opacity-50" 
                                             style="width: 48px; height: 48px;" title="Belum ada foto">
                                            <i class="fas fa-image fa-lg"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-kode-barang px-2.5 py-1 rounded">
                                        <?= !empty($brg['kode_barang']) ? $brg['kode_barang'] : '-'; ?>
                                    </span>
                                    <?php if (!empty($brg['barcode'])) : ?>
                                        <div class="mt-1 small text-muted d-flex align-items-center gap-1" title="Barcode: <?= htmlspecialchars($brg['barcode']); ?>">
                                            <i class="fas fa-barcode text-primary"></i>
                                            <span class="font-monospace fw-semibold text-dark" style="font-size:0.82rem;"><?= htmlspecialchars($brg['barcode']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark fs-6"><?= htmlspecialchars($brg['nama_barang']); ?></span>
                                </td>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'kasir') : ?>
                                <td class="text-end text-secondary fw-semibold">
                                    Rp <?= number_format($brg['harga_beli'] ?? 0, 0, ',', '.'); ?>
                                </td>
                                <?php endif; ?>
                                <td class="text-end text-primary fw-bold">
                                    Rp <?= number_format($brg['harga_jual'] ?? 0, 0, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill px-3 py-1 <?= $isKritis ? 'badge-stok-kritis' : 'badge-stok-aman'; ?>">
                                        <?= $stok; ?> Unit
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?= BASEURL; ?>/barang/ubah/<?= $brg['id_barang']; ?>" 
                                           class="btn btn-sm btn-outline-warning rounded-2 px-2 py-1" title="Ubah Data / Foto">
                                            <i class="fas fa-pen-to-square fs-6"></i>
                                        </a>
                                        <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'gudang'])) : ?>
                                        <a href="<?= BASEURL; ?>/barang/hapus/<?= $brg['id_barang']; ?>" 
                                           class="btn btn-sm btn-outline-danger rounded-2 px-2 py-1" 
                                           onclick="return confirm('Yakin ingin menghapus data barang ini?');" title="Hapus Data">
                                            <i class="fas fa-trash-can fs-6"></i>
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputKeyword = document.getElementById('keyword');
    const tbodyBarang = document.getElementById('tabel-barang');

    if (inputKeyword && tbodyBarang) {
        inputKeyword.oninput = function () {
            const query = this.value.trim();

            fetch('<?= BASEURL; ?>/barang/liveCari/' + encodeURIComponent(query))
                .then(response => response.text())
                .then(html => {
                    tbodyBarang.innerHTML = html;
                })
                .catch(err => console.error('Error Live Search:', err));
        };
    }
});
</script>