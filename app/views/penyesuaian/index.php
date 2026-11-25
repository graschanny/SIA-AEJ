<!-- Select2 CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    .card-penyesuaian {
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
    .badge-soft-danger {
        background-color: #fee2e2;
        color: #dc2626;
        font-weight: 700;
        font-size: 0.85rem;
    }
    .badge-soft-success {
        background-color: #dcfce7;
        color: #15803d;
        font-weight: 700;
        font-size: 0.85rem;
    }
    .badge-jenis {
        background-color: #f1f5f9;
        color: #334155;
        font-weight: 600;
        padding: 4px 9px;
        border-radius: 6px;
        font-size: 0.85rem;
        border: 1px solid #cbd5e1;
    }
</style>

<div class="container mt-3">
    <!-- HEADER ATAS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-0 text-dark">
                <i class="fas fa-sliders text-primary me-2"></i><?= $data['judul']; ?>
            </h3>
            <small class="text-muted">Audit selisih stok gudang, koreksi barang rusak/hilang, dan sinkronisasi nilai inventaris.</small>
        </div>
        <div>
            <button type="button" class="btn btn-primary rounded-pill px-3 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPenyesuaian">
                <i class="fas fa-plus me-1"></i> Input Stock Opname / Koreksi
            </button>
        </div>
    </div>

    <!-- KARTU TABEL UTAMA -->
    <div class="card card-penyesuaian shadow-sm bg-white mb-4">
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" style="width: 140px;">Waktu</th>
                        <th scope="col" style="width: 200px;">Nama Barang</th>
                        <th scope="col" class="text-center" style="width: 100px;">Sistem</th>
                        <th scope="col" class="text-center" style="width: 100px;">Fisik</th>
                        <th scope="col" class="text-center" style="width: 90px;">Selisih</th>
                        <th scope="col" class="text-end" style="width: 140px;">Nilai Selisih</th>
                        <th scope="col" class="text-center" style="width: 110px;">Jenis</th>
                        <th scope="col">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['riwayat'])) : ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-clipboard-check fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                                Belum ada aktivitas penyesuaian stok.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($data['riwayat'] as $row) : ?>
                            <?php
                                $isMinus = ($row['selisih'] < 0);
                                $isPlus = ($row['selisih'] > 0);
                                $badgeSelisih = $isMinus ? 'badge-soft-danger' : ($isPlus ? 'badge-soft-success' : 'bg-light text-muted');
                                $textColor = $isMinus ? 'text-danger fw-bold' : ($isPlus ? 'text-success fw-bold' : 'text-secondary');
                            ?>
                            <tr>
                                <td class="text-secondary fw-semibold">
                                    <i class="far fa-clock me-1 text-muted"></i><?= date('d/m/Y H:i', strtotime($row['tanggal'])); ?>
                                    <?php if (!empty($row['no_bukti'])) : ?>
                                        <div class="mt-1">
                                            <?php if (($_SESSION['role'] ?? '') === 'admin') : ?>
                                                <a href="<?= BASEURL; ?>/jurnal/detail/<?= urlencode($row['no_bukti']); ?>" class="badge bg-light text-primary border text-decoration-none" style="font-family: monospace; font-size: 0.75rem;" title="Lihat Jurnal Transaksi">
                                                    <i class="fas fa-scroll me-1"></i><?= htmlspecialchars($row['no_bukti']); ?>
                                                </a>
                                            <?php else : ?>
                                                <span class="badge bg-light text-muted border" style="font-family: monospace; font-size: 0.75rem;"><?= htmlspecialchars($row['no_bukti']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($row['nama_barang']); ?></span>
                                </td>
                                <td class="text-center text-muted fw-semibold"><?= $row['stok_sistem']; ?></td>
                                <td class="text-center fw-bold text-dark"><?= $row['stok_fisik']; ?></td>
                                <td class="text-center">
                                    <span class="badge rounded-pill px-2.5 py-1 <?= $badgeSelisih; ?>">
                                        <?= ($isPlus ? '+' : '') . $row['selisih']; ?>
                                    </span>
                                </td>
                                <td class="text-end <?= $textColor; ?>">
                                    <?= ($isMinus ? '-' : '') . 'Rp ' . number_format(abs($row['nominal_selisih']), 0, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge-jenis">
                                        <?= htmlspecialchars($row['jenis_penyesuaian']); ?>
                                    </span>
                                </td>
                                <td class="text-muted">
                                    <?= !empty($row['keterangan']) ? htmlspecialchars($row['keterangan']) : '-'; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL INPUT PENYESUAIAN ================= -->
<div class="modal fade" id="modalPenyesuaian" tabindex="-1" aria-labelledby="modalPenyesuaianLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <form action="<?= BASEURL; ?>/penyesuaian/simpan" method="post">
                <div class="modal-header bg-primary text-white py-3">
                    <h6 class="modal-title fw-bold" id="modalPenyesuaianLabel">
                        <i class="fas fa-boxes-stacked me-2 text-warning"></i>Form Stock Opname & Koreksi
                    </h6>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- PILIH BARANG (SELECT2) -->
                    <div class="mb-3">
                        <label for="pilih_barang_opname" class="form-label small fw-bold text-dark mb-1">Pilih Produk</label>
                        <select class="form-select" name="id_barang" id="pilih_barang_opname" required style="width: 100%;">
                            <option value="">-- Cari / Pilih Barang --</option>
                            <?php foreach ($data['barang'] as $brg) : ?>
                                <option value="<?= $brg['id_barang']; ?>" data-stok="<?= $brg['stok']; ?>">
                                    <?= htmlspecialchars($brg['nama_barang']); ?> (Stok: <?= $brg['stok']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <!-- STOK SISTEM (READONLY) -->
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Stok di Sistem</label>
                            <div class="input-group">
                                <input type="number" class="form-control fw-bold bg-light" id="stok_sistem_tampil" readonly value="0">
                                <span class="input-group-text bg-light text-muted small">Pcs</span>
                            </div>
                        </div>
                        <!-- STOK FISIK -->
                        <div class="col-6">
                            <label for="stok_fisik" class="form-label small fw-bold text-dark mb-1">Stok Fisik Nyata</label>
                            <div class="input-group">
                                <input type="number" class="form-control border-primary fw-bold text-primary" name="stok_fisik" id="stok_fisik" min="0" required placeholder="0">
                                <span class="input-group-text bg-primary-subtle text-primary fw-bold small">Pcs</span>
                            </div>
                        </div>
                    </div>

                    <!-- INDIKATOR SELISIH -->
                    <div class="alert alert-info border-0 py-2 px-3 mb-3 rounded-3 small d-flex align-items-center justify-content-between" id="box_selisih" style="display: none;">
                        <span>Hasil Perhitungan Selisih:</span>
                        <strong id="angka_selisih" class="fs-6">0 unit</strong>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_penyesuaian" class="form-label small fw-bold text-dark mb-1">Jenis Koreksi / Alasan</label>
                        <select class="form-select" name="jenis_penyesuaian" required>
                            <option value="Rusak">Barang Rusak / Cacat</option>
                            <option value="Hilang">Barang Hilang / Shrinkage</option>
                            <option value="Koreksi Lebih">Koreksi Lebih (Bonus / Lupa Input)</option>
                            <option value="Penggunaan Internal">Penggunaan Operasional Toko</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label for="keterangan" class="form-label small fw-bold text-dark mb-1">Keterangan Tambahan</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Contoh: 1 pcs kemasan sobek / unit tidak bisa menyala"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 btn-sm fw-bold shadow-sm">
                        <i class="fas fa-check me-1"></i> Simpan & Update Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // 1. Inisialisasi Select2 di dalam Modal
    $('#modalPenyesuaian').on('shown.bs.modal', function () {
        $('#pilih_barang_opname').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modalPenyesuaian'),
            placeholder: '-- Cari / Pilih Barang --',
            allowClear: true
        });
    });

    // 2. Isi Stok Sistem saat Barang Dipilih
    $('#pilih_barang_opname').on('change', function() {
        const stokSistem = $(this).find(':selected').data('stok') || 0;
        $('#stok_sistem_tampil').val(stokSistem);
        hitungSelisih();
    });

    // 3. Kalkulasi Selisih Real-Time
    $('#stok_fisik').on('input', function() {
        hitungSelisih();
    });

    function hitungSelisih() {
        const sistem = parseInt($('#stok_sistem_tampil').val()) || 0;
        const fisikVal = $('#stok_fisik').val();
        const fisik = parseInt(fisikVal);
        
        if (fisikVal !== '' && !isNaN(fisik)) {
            const selisih = fisik - sistem;
            const tanda = selisih > 0 ? '+' : '';
            $('#angka_selisih').text(tanda + selisih + ' Unit');

            const box = $('#box_selisih');
            box.removeClass('alert-info alert-success alert-danger alert-secondary');

            if (selisih < 0) {
                box.addClass('alert-danger text-danger');
            } else if (selisih > 0) {
                box.addClass('alert-success text-success');
            } else {
                box.addClass('alert-secondary text-dark');
            }

            box.show();
        } else {
            $('#box_selisih').hide();
        }
    }
});
</script>