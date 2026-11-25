<?php
// Siapkan data cart sebagai JSON untuk dipakai JS
$cartJson = json_encode($data['cart'] ?? []);
?>
<style>
    .pos-card { border-radius: 14px; border: none; }
    .item-barang-pos {
        transition: all 0.2s ease;
        border-radius: 10px !important;
        margin-bottom: 8px;
        border: 1px solid #e2e8f0;
    }
    .item-barang-pos:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .search-pos-wrapper { position: relative; }
    .search-pos-wrapper i {
        position: absolute; left: 14px; top: 50%;
        transform: translateY(-50%); color: #94a3b8;
    }
    .search-pos-wrapper input { padding-left: 40px; border-radius: 10px; height: 44px; }
    .btn-qty-pos {
        width: 28px; height: 28px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 6px; padding: 0; font-weight: bold;
    }
    .badge-soft-stok  { background: #e0f2fe; color: #0369a1; font-size: 0.75rem; }
    .badge-soft-danger{ background: #fee2e2; color: #dc2626;  font-size: 0.75rem; }
    .qty-loading      { opacity: 0.5; pointer-events: none; }
    .tab-diskon-btn.active {
        background: #0d6efd !important;
        color: #fff !important;
        border-color: #0d6efd !important;
    }
</style>

<div class="container-fluid px-3 mt-3">
    <!-- TITLE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h3 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-cash-register me-2 text-primary"></i><?= $data['judul']; ?>
                </h3>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1" style="font-size:0.75rem;" title="Alat Scanner Barcode Siap Digunakan">
                    <i class="fas fa-barcode me-1"></i> Alat Scanner Aktif
                </span>
            </div>
            <small class="text-muted">Kelola transaksi kasir, scan barcode langsung dengan alat scanner, dan diskon langsung.</small>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button type="button" class="btn btn-outline-secondary btn-sm px-2.5 py-1.5 rounded-pill" id="btn-sound-toggle" title="Suara Beep Kasir Aktif">
                <i class="fas fa-volume-high text-warning" id="icon-sound"></i>
            </button>
            <a href="<?= BASEURL; ?>/penjualan/laporan" class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold">
                <i class="fas fa-clock-rotate-left me-1"></i> Riwayat Transaksi
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- ===== KIRI: KATALOG PRODUK ===== -->
        <div class="col-lg-5 col-md-6 mb-4">
            <div class="card pos-card shadow-sm h-100 bg-white">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">
                        <i class="fas fa-boxes-stacked me-2 text-primary"></i> Katalog Produk
                    </span>
                    <span class="badge bg-light text-secondary rounded-pill border"><?= count($data['barang']); ?> Item</span>
                </div>
                <div class="card-body px-3 pt-0">
                    <div class="search-pos-wrapper mb-3">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control shadow-none" id="search-barang"
                               placeholder="Cari barcode, nama barang atau kode item..." autocomplete="off">
                    </div>

                    <div class="overflow-auto pe-1" style="max-height: 520px;" id="daftar-tombol-barang">
                        <?php foreach($data['barang'] as $brg):
                            $stok = $brg['stok'] ?? 0;
                            $isKritis = ($stok <= 5);
                        ?>
                        <div class="p-3 bg-white item-barang-pos d-flex justify-content-between align-items-center"
                             data-nama="<?= strtolower($brg['nama_barang']); ?>"
                             data-kode="<?= strtolower($brg['kode_barang'] ?? ''); ?>"
                             data-barcode="<?= strtolower($brg['barcode'] ?? ''); ?>">
                            <div class="pe-2">
                                <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($brg['nama_barang']); ?></div>
                                <div class="d-flex align-items-center gap-1.5 flex-wrap mb-1">
                                    <span class="badge bg-light text-muted border" style="font-size:0.7rem;"><?= $brg['kode_barang'] ?? '-'; ?></span>
                                    <?php if(!empty($brg['barcode'])): ?>
                                        <span class="badge bg-light text-secondary border font-monospace" style="font-size:0.7rem;" title="Barcode: <?= htmlspecialchars($brg['barcode']); ?>">
                                            <i class="fas fa-barcode text-primary me-1"></i><?= htmlspecialchars($brg['barcode']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="badge <?= $isKritis ? 'badge-soft-danger' : 'badge-soft-stok'; ?> rounded-pill fw-semibold">
                                        Stok: <?= $stok; ?>
                                    </span>
                                </div>
                                <div class="text-primary fw-bold">Rp <?= number_format($brg['harga_jual'] ?? 0, 0, ',', '.'); ?></div>
                            </div>
                            <form action="<?= BASEURL; ?>/penjualan/tambahCart" method="POST" class="m-0">
                                <input type="hidden" name="id_barang" value="<?= $brg['id_barang']; ?>">
                                <input type="hidden" name="jumlah" value="1">
                                <button type="submit" class="btn btn-primary btn-sm px-3 py-2 fw-semibold rounded-3 shadow-sm"
                                        <?= ($stok <= 0) ? 'disabled' : ''; ?>>
                                    <i class="fas fa-plus me-1"></i><?= ($stok <= 0) ? 'Habis' : 'Pilih'; ?>
                                </button>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== KANAN: KERANJANG ===== -->
        <div class="col-lg-7 col-md-6">
            <div class="card pos-card shadow-sm h-100 bg-white d-flex flex-column justify-content-between">
                <div>
                    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark fs-6">
                            <i class="fas fa-cart-shopping me-2 text-primary"></i> Keranjang Transaksi
                        </span>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-1 rounded-pill" id="badge-jenis-item" style="<?= empty($data['cart']) ? 'display: none !important;' : ''; ?>">
                            <?= count($data['cart'] ?? []); ?> Jenis Item
                        </span>
                    </div>

                    <div class="table-responsive px-3">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light" style="font-size:0.85rem;">
                                <tr>
                                    <th width="5%"  class="border-0">#</th>
                                    <th class="border-0">Barang</th>
                                    <th class="border-0 text-end">Harga</th>
                                    <th width="24%" class="text-center border-0">Qty</th>
                                    <th class="border-0 text-end">Subtotal</th>
                                    <th width="7%"  class="text-center border-0">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-cart">
                            <?php
                            $no = 1;
                            $total_harga = 0;
                            if(empty($data['cart'])):
                            ?>
                                <tr id="row-empty-cart">
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <div class="opacity-50 mb-2"><i class="fas fa-basket-shopping fs-1 text-secondary"></i></div>
                                        <p class="mb-0 fw-semibold">Keranjang masih kosong</p>
                                        <small>Scan barcode produk dengan alat scanner atau pilih produk di katalog.</small>
                                    </td>
                                </tr>
                            <?php
                            else:
                                foreach($data['cart'] as $idx => $item):
                                    $total_harga += $item['subtotal'];
                                    $stok_item = $item['stok'] ?? 9999;
                                    $at_max    = ($item['jumlah'] >= $stok_item);
                            ?>
                                <tr id="cart-row-<?= $idx; ?>" data-index="<?= $idx; ?>">
                                    <td class="text-muted small"><?= $no++; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($item['nama_barang']); ?></div>
                                        <?php if(!empty($item['diskon']) && $item['diskon'] > 0): ?>
                                            <span class="badge bg-success-subtle text-success btn-edit-diskon-item" 
                                                  data-index="<?= $idx; ?>" 
                                                  data-diskon="<?= $item['diskon']; ?>"
                                                  data-harga="<?= $item['harga_asli'] ?? $item['harga_satuan']; ?>"
                                                  style="font-size:0.65rem; cursor:pointer;" 
                                                  title="Klik untuk edit diskon item ini">
                                                <i class="fas fa-pen-to-square me-1" style="font-size:9px;"></i>Diskon Rp <?= number_format($item['diskon'],0,',','.'); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-semibold text-secondary">
                                        Rp <?= number_format($item['harga_satuan'],0,',','.'); ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary btn-qty-pos btn-qty-kurang"
                                                    data-index="<?= $idx; ?>">-</button>
                                            <span class="form-control form-control-sm text-center fw-bold border-0 bg-light qty-display"
                                                  id="qty-<?= $idx; ?>" style="max-width:45px;"><?= $item['jumlah']; ?></span>
                                            <button type="button" class="btn btn-sm btn-outline-secondary btn-qty-pos btn-qty-tambah"
                                                    data-index="<?= $idx; ?>"
                                                    data-stok="<?= $stok_item; ?>"
                                                    <?= $at_max ? 'disabled' : ''; ?>>
                                                <?= $at_max ? '<i class="fas fa-ban" style="font-size:10px;"></i>' : '+'; ?>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold text-dark" id="subtotal-<?= $idx; ?>">
                                        Rp <?= number_format($item['subtotal'],0,',','.'); ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-light text-danger rounded-circle p-1 btn-hapus-ajax"
                                                data-index="<?= $idx; ?>" title="Hapus Item">
                                            <i class="fas fa-trash-can"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php
                                endforeach;
                            endif;
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="card-footer bg-white border-top border-light-subtle p-4 mt-3">

                    <?php
                    // Hitung rincian diskon
                    $diskon_akhir   = $data['diskon_akhir'] ?? 0;
                    $ada_diskon_item = false;
                    $total_diskon_item = 0;
                    $items_diskon = [];
                    if (!empty($data['cart'])) {
                        foreach ($data['cart'] as $c_idx => $ci) {
                            if (!empty($ci['diskon']) && $ci['diskon'] > 0) {
                                $ada_diskon_item = true;
                                $total_diskon_item += $ci['diskon'] * $ci['jumlah'];
                                $ci['cart_index'] = $c_idx;
                                $items_diskon[] = $ci;
                            }
                        }
                    }
                    $ada_diskon = $ada_diskon_item || $diskon_akhir > 0;
                    $subtotal_kotor = 0;
                    if (!empty($data['cart'])) {
                        foreach ($data['cart'] as $ci) {
                            $subtotal_kotor += ($ci['harga_asli'] ?? $ci['harga_satuan']) * $ci['jumlah'];
                        }
                    }
                    ?>

                    <?php if ($ada_diskon && !empty($data['cart'])): ?>
                    <div class="mb-3 p-3 rounded-3" style="background:#fef9ef; border:1px solid #fde68a;">
                        <!-- Subtotal sebelum diskon -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Subtotal</span>
                            <span class="fw-semibold small">Rp <?= number_format($subtotal_kotor, 0, ',', '.'); ?></span>
                        </div>

                        <?php if ($ada_diskon_item): ?>
                        <div class="mb-2">
                            <span class="text-muted small fw-bold d-block mb-1">
                                <i class="fas fa-tag text-warning me-1"></i>Diskon Per Item:
                            </span>
                            <?php foreach ($items_diskon as $di): ?>
                            <div class="d-flex justify-content-between align-items-center ps-2 mb-1 py-1 rounded hover-bg-light">
                                <div class="small text-dark text-truncate me-2" style="max-width: 170px;" title="<?= htmlspecialchars($di['nama_barang']); ?>">
                                    <?= htmlspecialchars($di['nama_barang']); ?>
                                    <?php if ($di['jumlah'] > 1): ?>
                                        <span class="text-muted small">(×<?= $di['jumlah']; ?>)</span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="small text-danger fw-semibold">
                                        - Rp <?= number_format($di['diskon'] * $di['jumlah'], 0, ',', '.'); ?>
                                    </span>
                                    <button type="button" class="btn btn-sm btn-link text-primary p-0 px-1 ms-1 btn-edit-diskon-item" 
                                            data-index="<?= $di['cart_index']; ?>" 
                                            data-diskon="<?= $di['diskon']; ?>"
                                            data-harga="<?= $di['harga_asli'] ?? $di['harga_satuan']; ?>"
                                            title="Edit Diskon Item">
                                        <i class="fas fa-pen-to-square" style="font-size: 11px;"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 px-1 btn-hapus-diskon-item" 
                                            data-index="<?= $di['cart_index']; ?>" 
                                            title="Hapus Diskon Item">
                                        <i class="fas fa-xmark" style="font-size: 12px;"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ($diskon_akhir > 0): ?>
                        <div class="d-flex justify-content-between align-items-center mb-1 ps-2 py-1">
                            <span class="small fw-bold text-dark">
                                <i class="fas fa-percent text-warning me-1"></i>Diskon Akhir
                            </span>
                            <div class="d-flex align-items-center gap-1">
                                <span class="small text-danger fw-semibold">
                                    - Rp <?= number_format($diskon_akhir, 0, ',', '.'); ?>
                                </span>
                                <button type="button" class="btn btn-sm btn-link text-primary p-0 px-1 ms-1 btn-edit-diskon-akhir" 
                                        data-diskon="<?= $diskon_akhir; ?>"
                                        title="Edit Diskon Akhir">
                                    <i class="fas fa-pen-to-square" style="font-size: 11px;"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-link text-danger p-0 px-1 btn-hapus-diskon-akhir" 
                                        title="Hapus Diskon Akhir">
                                    <i class="fas fa-xmark" style="font-size: 12px;"></i>
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>

                        <hr class="my-2" style="border-color:#fde68a;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small fw-bold text-muted">Total Potongan</span>
                            <span class="fw-bold text-danger">
                                - Rp <?= number_format($total_diskon_item + $diskon_akhir, 0, ',', '.'); ?>
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php $total_final = max(0, $total_harga - $diskon_akhir); ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted fw-semibold">Total Tagihan:</span>
                        <h3 class="mb-0 fw-bold text-danger" id="grand-total-display">
                            Rp <?= number_format($total_final, 0, ',', '.'); ?>
                        </h3>
                    </div>

                    <div id="cart-actions-wrapper" style="<?= empty($data['cart']) ? 'display: none !important;' : ''; ?>">
                        <div class="mb-3 text-end">
                            <button type="button" class="btn btn-sm btn-outline-warning rounded-pill fw-semibold px-3" id="btn-buka-diskon">
                                <i class="fas fa-tag me-1"></i> Atur Diskon
                            </button>
                        </div>
                        <div class="d-grid">
                            <a href="<?= BASEURL; ?>/penjualan/bayar" class="btn btn-success fw-bold py-3 rounded-3 shadow-sm fs-6" id="btn-checkout-bayar">
                                <i class="fas fa-wallet me-2"></i> Lanjut ke Pembayaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- ===== MODAL DISKON (Per Item + Diskon Akhir) ===== -->
<div class="modal fade" id="modalDiskon" tabindex="-1" aria-labelledby="modalDiskonLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header border-bottom border-light-subtle">
                <div>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="modalDiskonLabel">
                        <i class="fas fa-tag me-1 text-warning"></i> Atur Diskon
                    </h6>
                    <small class="text-muted">Pilih jenis diskon yang ingin diterapkan</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">

                <!-- Tab toggle -->
                <div class="d-flex gap-2 mb-4">
                    <button type="button" class="btn btn-sm btn-outline-primary w-50 fw-semibold tab-diskon-btn active" data-tab="item">
                        <i class="fas fa-tag me-1"></i> Per Item
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary w-50 fw-semibold tab-diskon-btn" data-tab="akhir">
                        <i class="fas fa-percent me-1"></i> Diskon Akhir
                    </button>
                </div>

                <!-- Panel Per Item -->
                <div id="panel-per-item">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Pilih Item</label>
                        <select class="form-select" id="select-item-diskon">
                            <option value="">-- Pilih item --</option>
                            <?php foreach($data['cart'] as $idx => $item): ?>
                            <option value="<?= $idx; ?>"
                                    data-harga="<?= $item['harga_asli'] ?? $item['harga_satuan']; ?>"
                                    data-diskon="<?= $item['diskon'] ?? 0; ?>">
                                <?= htmlspecialchars($item['nama_barang']); ?>
                                (Rp <?= number_format($item['harga_asli'] ?? $item['harga_satuan'],0,',','.'); ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted">Diskon Per Item (Rp)</label>
                        <input type="text" class="form-control form-control-lg" id="input-diskon-item"
                               placeholder="Masukkan nominal diskon" autocomplete="off">
                        <div class="form-text text-danger" id="err-diskon-item" style="display:none;">
                            Diskon tidak boleh melebihi harga item!
                        </div>
                    </div>
                </div>

                <!-- Panel Diskon Akhir -->
                <div id="panel-diskon-akhir" style="display:none;">
                    <div class="p-3 rounded-3 bg-warning-subtle text-center mb-3">
                        <span class="text-muted small d-block">Total saat ini:</span>
                        <h5 class="fw-bold text-dark mb-0" id="label-total-akhir"></h5>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted">Diskon Akhir (Rp)</label>
                        <input type="text" class="form-control form-control-lg" id="input-diskon-akhir"
                               placeholder="Masukkan nominal diskon" autocomplete="off">
                        <div class="form-text text-danger" id="err-diskon-akhir" style="display:none;">
                            Diskon tidak boleh melebihi total tagihan!
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-warning w-100 py-2 fw-bold rounded-3 mt-2 shadow-sm" id="btn-terapkan-diskon">
                    <i class="fas fa-check me-1"></i> Terapkan Diskon
                </button>
                <button type="button" class="btn btn-sm btn-link text-danger w-100 mt-2 text-decoration-none" id="btn-reset-diskon-aktif" style="display:none;">
                    <i class="fas fa-trash-can me-1"></i> Hapus Diskon Ini (Set ke Rp 0)
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast notif -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1100;">
    <div id="toastPOS" class="toast align-items-center text-bg-danger border-0" role="alert" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMsg">Stok tidak mencukupi!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
const BASE = '<?= BASEURL; ?>';

document.addEventListener('DOMContentLoaded', function() {

    // ---- 1. Live Search (Nama, Kode, & Barcode) ----
    const searchInput = document.getElementById('search-barang');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const kw = this.value.toLowerCase().trim();
            document.querySelectorAll('.item-barang-pos').forEach(el => {
                const show = (el.dataset.nama || '').includes(kw) || 
                             (el.dataset.kode || '').includes(kw) || 
                             (el.dataset.barcode || '').includes(kw);
                el.style.setProperty('display', show ? 'flex' : 'none', 'important');
            });
        });

        // Jika kasir men-scan saat kursor berada di search input
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const val = this.value.trim();
                if (val.length >= 3) {
                    e.preventDefault();
                    handleScanBarcode(val);
                    this.value = '';
                    document.querySelectorAll('.item-barang-pos').forEach(el => {
                        el.style.setProperty('display', 'flex', 'important');
                    });
                }
            }
        });
    }

    // ---- 2. Helpers ----
    function fmt(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Audio Feedback Beep Synthesizer (Web Audio API)
    let soundEnabled = true;
    const btnSoundToggle = document.getElementById('btn-sound-toggle');
    const iconSound = document.getElementById('icon-sound');
    if (btnSoundToggle) {
        btnSoundToggle.addEventListener('click', function() {
            soundEnabled = !soundEnabled;
            if (soundEnabled) {
                if (iconSound) iconSound.className = 'fas fa-volume-high text-warning';
                btnSoundToggle.title = 'Suara Beep Kasir Aktif';
                playBeep('success');
            } else {
                if (iconSound) iconSound.className = 'fas fa-volume-xmark text-muted';
                btnSoundToggle.title = 'Suara Beep Dimatikan';
            }
        });
    }

    function playBeep(type) {
        if (!soundEnabled) return;
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();
            osc.connect(gainNode);
            gainNode.connect(audioCtx.destination);

            if (type === 'success') {
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, audioCtx.currentTime); // 880Hz crisp beep
                gainNode.gain.setValueAtTime(0.18, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.12);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.12);
            } else {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(240, audioCtx.currentTime); // 240Hz warning buzz
                gainNode.gain.setValueAtTime(0.2, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.25);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.25);
            }
        } catch (e) {}
    }

    function showToast(msg, type) {
        type = type || 'danger';
        const t = document.getElementById('toastPOS');
        if (!t) return;
        t.className = 'toast align-items-center text-bg-' + type + ' border-0';
        document.getElementById('toastMsg').textContent = msg;
        bootstrap.Toast.getOrCreateInstance(t, { delay: 2500 }).show();
    }

    function getGrandTotal() {
        const el = document.getElementById('grand-total-display');
        return el ? parseInt(el.textContent.replace(/[^0-9]/g, '')) || 0 : 0;
    }

    function setGrandTotal(val) {
        const el = document.getElementById('grand-total-display');
        if (el) el.textContent = fmt(val);
    }

    function reNomor() {
        let n = 1;
        document.querySelectorAll('#tbody-cart tr[id^="cart-row-"]').forEach(r => {
            const td = r.querySelector('td:first-child');
            if (td) td.textContent = n++;
        });
    }

    function cekKosong(grandTotal) {
        const actionsWrapper = document.getElementById('cart-actions-wrapper');
        const badgeJenis = document.getElementById('badge-jenis-item');

        if (!document.querySelector('#tbody-cart tr[id^="cart-row-"]')) {
            document.getElementById('tbody-cart').innerHTML =
                '<tr><td colspan="6" class="text-center text-muted py-5">' +
                '<div class="opacity-50 mb-2"><i class="fas fa-basket-shopping fs-1 text-secondary"></i></div>' +
                '<p class="mb-0 fw-semibold">Keranjang masih kosong</p>' +
                '<small>Scan barcode produk dengan alat scanner atau pilih produk di katalog.</small></td></tr>';
            setGrandTotal(0);
            if (actionsWrapper) actionsWrapper.style.setProperty('display', 'none', 'important');
            if (badgeJenis) badgeJenis.style.setProperty('display', 'none', 'important');
        } else {
            setGrandTotal(grandTotal);
            if (actionsWrapper) actionsWrapper.style.setProperty('display', 'block', 'important');
            if (badgeJenis) {
                const count = document.querySelectorAll('#tbody-cart tr[id^="cart-row-"]').length;
                badgeJenis.textContent = count + ' Jenis Item';
                badgeJenis.style.setProperty('display', 'inline-block', 'important');
            }
        }
    }

    // ---- 2.1. HARDWARE USB BARCODE SCANNER LISTENER (iware ULT-669-2D) ----
    let barcodeBuffer = '';
    let lastKeyTime = Date.now();

    window.addEventListener('keydown', function(e) {
        // Jangan tangkap jika kasir sedang mengetik di input modal diskon
        const activeId = document.activeElement ? document.activeElement.id : '';
        if (['input-diskon-item', 'input-diskon-akhir', 'bayar'].includes(activeId)) {
            return;
        }

        const currentTime = Date.now();
        const timeDiff = currentTime - lastKeyTime;
        lastKeyTime = currentTime;

        // Alat barcode hardware mengetik sangat cepat (< 60ms antar karakter)
        // Jika jeda antar karakter lebih dari 120ms dan bukan awal, reset buffer
        if (timeDiff > 120) {
            barcodeBuffer = '';
        }

        if (e.key === 'Enter') {
            const isSearchFocused = (document.activeElement === searchInput);
            let code = barcodeBuffer.trim();

            if (!code && isSearchFocused && searchInput.value.trim().length >= 3) {
                code = searchInput.value.trim();
            }

            if (code.length >= 3) {
                e.preventDefault();
                e.stopPropagation();

                if (isSearchFocused) {
                    searchInput.value = '';
                    document.querySelectorAll('.item-barang-pos').forEach(el => {
                        el.style.setProperty('display', 'flex', 'important');
                    });
                }

                handleScanBarcode(code);
                barcodeBuffer = '';
                return;
            }
            barcodeBuffer = '';
            return;
        }

        // Kumpulkan karakter yang dicetak
        if (e.key && e.key.length === 1) {
            barcodeBuffer += e.key;
        }
    }, true);

    function handleScanBarcode(barcode) {
        barcode = (barcode || '').trim();
        if (!barcode) return;

        const fd = new FormData();
        fd.append('barcode', barcode);

        fetch(BASE + '/penjualan/scanBarcodeAjax', {
            method: 'POST',
            body: fd
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.status === 'success') {
                playBeep('success');
                showToast(res.message, 'success');
                updateOrInsertCartRow(res);

            } else if (res.status === 'max_stock') {
                playBeep('error');
                showToast(res.message, 'warning');

            } else if (res.status === 'out_of_stock') {
                playBeep('error');
                showToast(res.message, 'danger');

            } else {
                playBeep('error');
                showToast(res.message || 'Barang tidak terdaftar!', 'danger');
            }
        })
        .catch(function(err) {
            playBeep('error');
            showToast('Terjadi kesalahan koneksi saat memproses barcode.', 'danger');
        });
    }

    function updateOrInsertCartRow(res) {
        const idx = res.target_index;
        const item = res.cart_item;
        const existingRow = document.getElementById('cart-row-' + idx);

        // Hapus placeholder kosong jika ada
        const emptyRow = document.getElementById('row-empty-cart');
        if (emptyRow) emptyRow.remove();

        if (existingRow) {
            const qtyEl = document.getElementById('qty-' + idx);
            if (qtyEl) qtyEl.textContent = item.jumlah;

            const subEl = document.getElementById('subtotal-' + idx);
            if (subEl) subEl.textContent = fmt(item.subtotal);

            const btnPlus = existingRow.querySelector('.btn-qty-tambah');
            if (btnPlus) {
                const stok = parseInt(btnPlus.getAttribute('data-stok')) || item.stok;
                if (item.jumlah >= stok) {
                    btnPlus.disabled = true;
                    btnPlus.innerHTML = '<i class="fas fa-ban" style="font-size:10px;"></i>';
                } else {
                    btnPlus.disabled = false;
                    btnPlus.innerHTML = '+';
                }
            }

            // Animasi flash hijau lembut
            existingRow.style.transition = 'background-color 0.3s ease';
            existingRow.style.backgroundColor = '#ecfdf5';
            setTimeout(function() { existingRow.style.backgroundColor = ''; }, 600);

        } else {
            const stok = item.stok || 9999;
            const atMax = item.jumlah >= stok;
            const tr = document.createElement('tr');
            tr.id = 'cart-row-' + idx;
            tr.setAttribute('data-index', idx);
            tr.innerHTML = 
                '<td class="text-muted small"></td>' +
                '<td>' +
                    '<div class="fw-bold text-dark">' + escapeHtml(item.nama_barang) + '</div>' +
                '</td>' +
                '<td class="text-end fw-semibold text-secondary">' +
                    fmt(item.harga_satuan) +
                '</td>' +
                '<td>' +
                    '<div class="d-flex align-items-center justify-content-center gap-1">' +
                        '<button type="button" class="btn btn-sm btn-outline-secondary btn-qty-pos btn-qty-kurang" data-index="' + idx + '">-</button>' +
                        '<span class="form-control form-control-sm text-center fw-bold border-0 bg-light qty-display" id="qty-' + idx + '" style="max-width:45px;">' + item.jumlah + '</span>' +
                        '<button type="button" class="btn btn-sm btn-outline-secondary btn-qty-pos btn-qty-tambah" data-index="' + idx + '" data-stok="' + stok + '" ' + (atMax ? 'disabled' : '') + '>' +
                            (atMax ? '<i class="fas fa-ban" style="font-size:10px;"></i>' : '+') +
                        '</button>' +
                    '</div>' +
                '</td>' +
                '<td class="text-end fw-bold text-dark" id="subtotal-' + idx + '">' +
                    fmt(item.subtotal) +
                '</td>' +
                '<td class="text-center">' +
                    '<button type="button" class="btn btn-sm btn-light text-danger rounded-circle p-1 btn-hapus-ajax" data-index="' + idx + '" title="Hapus Item">' +
                        '<i class="fas fa-trash-can"></i>' +
                    '</button>' +
                '</td>';

            document.getElementById('tbody-cart').appendChild(tr);

            // Tambahkan option ke select modal diskon jika belum ada
            const selItem = document.getElementById('select-item-diskon');
            if (selItem) {
                let optExists = false;
                for (let i = 0; i < selItem.options.length; i++) {
                    if (selItem.options[i].value == idx) { optExists = true; break; }
                }
                if (!optExists) {
                    const opt = document.createElement('option');
                    opt.value = idx;
                    opt.setAttribute('data-harga', item.harga_asli || item.harga_satuan);
                    opt.setAttribute('data-diskon', 0);
                    opt.textContent = item.nama_barang + ' (' + fmt(item.harga_asli || item.harga_satuan) + ')';
                    selItem.appendChild(opt);
                }
            }

            tr.style.transition = 'background-color 0.3s ease';
            tr.style.backgroundColor = '#ecfdf5';
            setTimeout(function() { tr.style.backgroundColor = ''; }, 600);
        }

        reNomor();
        setGrandTotal(res.grand_total);

        // Tampilkan container tombol checkout / pembayaran & atur diskon
        const actionsWrapper = document.getElementById('cart-actions-wrapper');
        if (actionsWrapper) {
            actionsWrapper.style.setProperty('display', 'block', 'important');
        }

        // Update badge jenis item
        const badgeJenis = document.getElementById('badge-jenis-item');
        if (badgeJenis) {
            badgeJenis.textContent = res.total_items + ' Jenis Item';
            badgeJenis.style.setProperty('display', 'inline-block', 'important');
        }
    }

    // ---- 3. AJAX: Qty ----
    function updateQty(index, aksi) {
        const row = document.getElementById('cart-row-' + index);
        if (row) row.classList.add('qty-loading');

        const fd = new FormData();
        fd.append('index', index);
        fd.append('aksi', aksi);

        fetch(BASE + '/penjualan/updateQtyAjax', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (row) row.classList.remove('qty-loading');

            if (res.status === 'removed') {
                if (row) row.remove();
                reNomor();
                cekKosong(res.grand_total || 0);
                return;
            }
            if (res.status === 'maxstock') {
                showToast('Stok habis! Maks: ' + res.jumlah + ' item.');
                return;
            }
            if (res.status === 'ok') {
                var qtyEl = document.getElementById('qty-' + index);
                if (qtyEl) qtyEl.textContent = res.jumlah;

                var subEl = document.getElementById('subtotal-' + index);
                if (subEl) subEl.textContent = fmt(res.subtotal);

                var btnPlus = row ? row.querySelector('.btn-qty-tambah') : null;
                if (btnPlus) {
                    var stok = parseInt(btnPlus.getAttribute('data-stok')) || 9999;
                    if (res.jumlah >= stok) {
                        btnPlus.disabled = true;
                        btnPlus.innerHTML = '<i class="fas fa-ban" style="font-size:10px;"></i>';
                    } else {
                        btnPlus.disabled = false;
                        btnPlus.innerHTML = '+';
                    }
                }
                setGrandTotal(res.grand_total);
            }
        })
        .catch(function() {
            if (row) row.classList.remove('qty-loading');
            showToast('Terjadi kesalahan jaringan.');
        });
    }

    // ---- 4. AJAX: Hapus ----
    function hapusItem(index) {
        const fd = new FormData();
        fd.append('index', index);
        fetch(BASE + '/penjualan/hapusCartAjax', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            const row = document.getElementById('cart-row-' + index);
            if (row) row.remove();
            reNomor();
            cekKosong(res.grand_total || 0);
        });
    }

    // ---- 5. Event Delegation pada tbody ----
    document.getElementById('tbody-cart').addEventListener('click', function(e) {
        var kurang = e.target.closest('.btn-qty-kurang');
        var tambah = e.target.closest('.btn-qty-tambah');
        var hapus  = e.target.closest('.btn-hapus-ajax');

        if (kurang) updateQty(kurang.getAttribute('data-index'), 'kurang');
        if (tambah) {
            if (tambah.disabled) { showToast('Stok sudah maksimal!'); return; }
            updateQty(tambah.getAttribute('data-index'), 'tambah');
        }
        if (hapus) hapusItem(hapus.getAttribute('data-index'));
    });

    // ---- 6. Modal Diskon ----
    var modalEl  = document.getElementById('modalDiskon');
    var modalObj = modalEl ? new bootstrap.Modal(modalEl) : null;
    var currentTab = 'item';

    // Format angka dengan titik saat input
    function attachFmt(elId) {
        var el = document.getElementById(elId);
        if (!el) return;
        el.addEventListener('input', function() {
            var raw = this.value.replace(/\./g, '').replace(/[^0-9]/g, '');
            this.value = raw ? parseInt(raw).toLocaleString('id-ID') : '';
        });
    }
    attachFmt('input-diskon-item');
    attachFmt('input-diskon-akhir');

    // Helper kirim diskon AJAX
    function kirimDiskon(tipe, indexCart, diskonRp) {
        var fd = new FormData();
        fd.append('tipe', tipe);
        fd.append('index_cart', indexCart);
        fd.append('diskon_rp', diskonRp);

        fetch(BASE + '/penjualan/updateDiskonAjax', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.status === 'ok') {
                if (modalObj) modalObj.hide();
                window.location.href = BASE + '/penjualan';
            } else {
                showToast(res.message || 'Gagal mengubah diskon.');
            }
        })
        .catch(function() { showToast('Terjadi kesalahan jaringan.'); });
    }

    // Tab switch
    document.querySelectorAll('.tab-diskon-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            currentTab = this.getAttribute('data-tab');
            document.querySelectorAll('.tab-diskon-btn').forEach(function(b) {
                b.classList.toggle('active', b.getAttribute('data-tab') === currentTab);
            });
            document.getElementById('panel-per-item').style.display    = (currentTab === 'item')  ? '' : 'none';
            document.getElementById('panel-diskon-akhir').style.display = (currentTab === 'akhir') ? '' : 'none';

            // Update total label
            if (currentTab === 'akhir') {
                document.getElementById('label-total-akhir').textContent = fmt(getGrandTotal());
                var diskonAkhirVal = parseInt(document.getElementById('input-diskon-akhir').value.replace(/\./g, '')) || 0;
                document.getElementById('btn-reset-diskon-aktif').style.display = diskonAkhirVal > 0 ? '' : 'none';
            } else {
                var selOpt = selItem ? selItem.options[selItem.selectedIndex] : null;
                var dVal = selOpt ? (parseInt(selOpt.getAttribute('data-diskon')) || 0) : 0;
                document.getElementById('btn-reset-diskon-aktif').style.display = dVal > 0 ? '' : 'none';
            }
        });
    });

    // Saat select item berubah, isi nilai diskon lama (jika ada)
    var selItem = document.getElementById('select-item-diskon');
    if (selItem) {
        selItem.addEventListener('change', function() {
            var opt = this.options[this.selectedIndex];
            var diskonLama = parseInt(opt.getAttribute('data-diskon')) || 0;
            var inputEl = document.getElementById('input-diskon-item');
            inputEl.value = diskonLama > 0 ? diskonLama.toLocaleString('id-ID') : '';
            document.getElementById('err-diskon-item').style.display = 'none';
            document.getElementById('btn-reset-diskon-aktif').style.display = diskonLama > 0 ? '' : 'none';
        });
    }

    // Fungsi buka modal diskon dengan opsi tab & preset
    function bukaModalDiskon(tab, itemIndex, itemDiskon) {
        document.getElementById('err-diskon-item').style.display  = 'none';
        document.getElementById('err-diskon-akhir').style.display = 'none';
        document.getElementById('label-total-akhir').textContent = fmt(getGrandTotal());

        currentTab = tab || 'item';
        document.querySelectorAll('.tab-diskon-btn').forEach(function(b) {
            b.classList.toggle('active', b.getAttribute('data-tab') === currentTab);
        });
        document.getElementById('panel-per-item').style.display    = (currentTab === 'item')  ? '' : 'none';
        document.getElementById('panel-diskon-akhir').style.display = (currentTab === 'akhir') ? '' : 'none';

        var titleEl = document.getElementById('modalDiskonLabel');

        if (currentTab === 'item') {
            if (titleEl) titleEl.innerHTML = '<i class="fas fa-tag me-1 text-warning"></i> ' + (itemIndex !== undefined ? 'Edit Diskon Item' : 'Atur Diskon');
            if (itemIndex !== undefined && selItem) {
                selItem.value = itemIndex;
                var opt = selItem.options[selItem.selectedIndex];
                var diskonVal = itemDiskon !== undefined ? itemDiskon : (opt ? parseInt(opt.getAttribute('data-diskon')) || 0 : 0);
                document.getElementById('input-diskon-item').value = diskonVal > 0 ? diskonVal.toLocaleString('id-ID') : '';
                document.getElementById('btn-reset-diskon-aktif').style.display = diskonVal > 0 ? '' : 'none';
            } else {
                document.getElementById('input-diskon-item').value = '';
                if (selItem) selItem.selectedIndex = 0;
                document.getElementById('btn-reset-diskon-aktif').style.display = 'none';
            }
        } else {
            if (titleEl) titleEl.innerHTML = '<i class="fas fa-percent me-1 text-warning"></i> ' + (itemDiskon !== undefined ? 'Edit Diskon Akhir' : 'Atur Diskon Akhir');
            var diskonAkhirVal = itemDiskon !== undefined ? itemDiskon : (parseInt(document.getElementById('input-diskon-akhir').dataset.current) || 0);
            document.getElementById('input-diskon-akhir').value = diskonAkhirVal > 0 ? diskonAkhirVal.toLocaleString('id-ID') : '';
            document.getElementById('btn-reset-diskon-aktif').style.display = diskonAkhirVal > 0 ? '' : 'none';
        }

        if (modalObj) {
            modalObj.show();
            setTimeout(function() {
                if (currentTab === 'item') {
                    var inItem = document.getElementById('input-diskon-item');
                    if (inItem) inItem.focus();
                } else {
                    var inAkhir = document.getElementById('input-diskon-akhir');
                    if (inAkhir) inAkhir.focus();
                }
            }, 300);
        }
    }

    // Buka modal dari tombol Atur Diskon footer
    var btnBukaDiskon = document.getElementById('btn-buka-diskon');
    if (btnBukaDiskon) {
        btnBukaDiskon.addEventListener('click', function() {
            bukaModalDiskon('item');
        });
    }

    // Klik Edit Diskon Per Item di Rincian
    document.querySelectorAll('.btn-edit-diskon-item').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idx = this.getAttribute('data-index');
            var dVal = parseInt(this.getAttribute('data-diskon')) || 0;
            bukaModalDiskon('item', idx, dVal);
        });
    });

    // Klik Hapus Diskon Per Item di Rincian
    document.querySelectorAll('.btn-hapus-diskon-item').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var idx = this.getAttribute('data-index');
            if (confirm('Hapus diskon pada item ini?')) {
                kirimDiskon('item', idx, 0);
            }
        });
    });

    // Klik Edit Diskon Akhir di Rincian
    document.querySelectorAll('.btn-edit-diskon-akhir').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var dVal = parseInt(this.getAttribute('data-diskon')) || 0;
            bukaModalDiskon('akhir', null, dVal);
        });
    });

    // Klik Hapus Diskon Akhir di Rincian
    document.querySelectorAll('.btn-hapus-diskon-akhir').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Hapus diskon akhir?')) {
                kirimDiskon('akhir', 0, 0);
            }
        });
    });

    // Reset / Hapus Diskon Aktif di dalam modal
    var btnResetAktif = document.getElementById('btn-reset-diskon-aktif');
    if (btnResetAktif) {
        btnResetAktif.addEventListener('click', function() {
            if (currentTab === 'item') {
                var opt = selItem ? selItem.options[selItem.selectedIndex] : null;
                if (!opt || !opt.value) {
                    showToast('Pilih item terlebih dahulu!', 'warning');
                    return;
                }
                kirimDiskon('item', opt.value, 0);
            } else {
                kirimDiskon('akhir', 0, 0);
            }
        });
    }

    // Terapkan diskon
    var btnTerapkan = document.getElementById('btn-terapkan-diskon');
    if (btnTerapkan) {
        btnTerapkan.addEventListener('click', function() {
            if (currentTab === 'item') {
                var opt = selItem ? selItem.options[selItem.selectedIndex] : null;
                if (!opt || !opt.value) {
                    showToast('Pilih item terlebih dahulu!', 'warning');
                    return;
                }
                var hargaItem = parseInt(opt.getAttribute('data-harga')) || 0;
                var diskon    = parseInt(document.getElementById('input-diskon-item').value.replace(/\./g, '')) || 0;
                var errEl     = document.getElementById('err-diskon-item');

                if (diskon > hargaItem) {
                    errEl.style.display = 'block';
                    return;
                }
                errEl.style.display = 'none';
                kirimDiskon('item', opt.value, diskon);

            } else {
                var diskonA = parseInt(document.getElementById('input-diskon-akhir').value.replace(/\./g, '')) || 0;
                var errA    = document.getElementById('err-diskon-akhir');

                // Hitung total sebelum diskon akhir untuk validasi
                var totalSebelumDiskonAkhir = getGrandTotal();
                <?php if (!empty($data['diskon_akhir'])): ?>
                totalSebelumDiskonAkhir += <?= (int)$data['diskon_akhir']; ?>;
                <?php endif; ?>

                if (diskonA > totalSebelumDiskonAkhir) {
                    errA.style.display = 'block';
                    return;
                }
                errA.style.display = 'none';
                kirimDiskon('akhir', 0, diskonA);
            }
        });
    }

});
</script>