<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 fw-bold">Tambah Master Barang</h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?= BASEURL; ?>/barang/simpan" method="POST" enctype="multipart/form-data">

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="kode_barang" class="form-label fw-medium">Kode Barang <small class="text-muted">(Opsional)</small></label>
                                <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="Otomatis jika kosong (BRG...)">
                            </div>
                            <div class="col-md-8">
                                <label for="barcode" class="form-label fw-medium">Barcode Produk <small
                                        class="text-muted">(Scan dengan alat atau ketik manual)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary"><i
                                            class="fas fa-barcode"></i></span>
                                    <input type="text" class="form-control font-monospace" id="barcode" name="barcode"
                                        placeholder="Arahkan alat scanner kapan saja..." autocomplete="off">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.78rem;">
                                    <i class="fas fa-magic text-primary me-1"></i> Scanner aktif otomatis: Scan kapan
                                    saja, kode langsung masuk ke sini.
                                </small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label fw-medium">Nama Barang <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" required
                                placeholder="Masukkan nama barang">
                        </div>

                        <!-- Foto Barang -->
                        <div class="mb-3">
                            <label for="foto" class="form-label fw-medium">Foto Barang <small
                                    class="text-muted">(Opsional, format: JPG/PNG/WEBP)</small></label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*"
                                onchange="previewImage(this)">
                            <div class="mt-2 d-none" id="preview-wrapper">
                                <img id="preview-img" src="#" alt="Preview Foto" class="img-thumbnail rounded shadow-sm"
                                    style="max-height: 140px; object-fit: contain; background: #f8fafc;">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="harga_beli" class="form-label fw-medium">Harga Beli <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" inputmode="numeric"
                                        class="form-control text-end fw-semibold format-ribuan-barang" id="harga_beli"
                                        name="harga_beli" required placeholder="0" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="harga_jual" class="form-label fw-medium">Harga Jual <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" inputmode="numeric"
                                        class="form-control text-end fw-semibold format-ribuan-barang" id="harga_jual"
                                        name="harga_jual" required placeholder="0" autocomplete="off">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="stok" class="form-label fw-medium">Stok Awal Sistem <span class="text-danger">*</span></label>
                            <div class="input-group" style="width: 220px;">
                                <input type="number" class="form-control" id="stok" name="stok" required min="0"
                                    max="999999" value="0">
                                <span class="input-group-text">Unit</span>
                            </div>
                            <small class="text-muted" style="font-size:0.75rem;">Maksimal 999.999 unit. (Pastikan
                                barcode tidak dimasukkan ke kolom stok ini)</small>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= BASEURL; ?>/barang" class="btn btn-secondary fw-semibold">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold" id="btn-simpan-barang">
                                <i class="fas fa-save me-1"></i> Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const previewWrapper = document.getElementById('preview-wrapper');
        const previewImg = document.getElementById('preview-img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewWrapper.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            previewWrapper.classList.add('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const barcodeInput = document.getElementById('barcode');
        const stokInput = document.getElementById('stok');
        const namaInput = document.getElementById('nama_barang');

        // 1. Mencegah Enter pada input barcode mengirim form secara tidak sengaja
        if (barcodeInput) {
            barcodeInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    flashBarcodeInput();
                    if (namaInput) namaInput.focus();
                }
            });
        }

        // 2. Proteksi jika barcode ter-scan ke input stok (misal kursor sedang di stok)
        if (stokInput) {
            stokInput.addEventListener('input', function () {
                const val = this.value.trim();
                // Jika panjang digit > 7 atau nilai > 1000000, hampir pasti ini barcode yang salah masuk
                if (val.length >= 8 || parseInt(val) > 1000000) {
                    if (barcodeInput) {
                        barcodeInput.value = val;
                        flashBarcodeInput();
                    }
                    this.value = 0; // Kembalikan stok ke 0
                    if (namaInput) namaInput.focus();
                }
            });
        }

        // 3. Global Hardware Barcode Scanner Listener
        // Tangkap pembacaan cepat dari alat scanner iware USB di mana saja pada halaman ini
        let buffer = '';
        let lastKeyTime = Date.now();

        window.addEventListener('keydown', function (e) {
            const activeTag = (document.activeElement ? document.activeElement.tagName : '').toUpperCase();
            const activeId = document.activeElement ? document.activeElement.id : '';

            // Jika user sedang mengetik manual di nama barang, abaikan global listener
            if (activeId === 'nama_barang' && activeTag === 'INPUT') {
                return;
            }

            const currentTime = Date.now();
            const timeDiff = currentTime - lastKeyTime;
            lastKeyTime = currentTime;

            if (timeDiff > 100) {
                buffer = '';
            }

            if (e.key === 'Enter') {
                const scanned = buffer.trim();
                buffer = '';

                if (scanned.length >= 3) {
                    e.preventDefault();
                    e.stopPropagation();

                    // Masukkan hasil scan langsung ke input barcode
                    if (barcodeInput) {
                        barcodeInput.value = scanned;
                        flashBarcodeInput();
                    }

                    // Jika stok sempat kemasukan sebagian karakter scanner, bersihkan
                    if (activeId === 'stok' && stokInput) {
                        stokInput.value = 0;
                    }

                    if (namaInput) {
                        namaInput.focus();
                    }
                    return;
                }
                return;
            }

            if (e.key && e.key.length === 1) {
                buffer += e.key;
            }
        }, true);

        document.querySelectorAll('.format-ribuan-barang').forEach(function (el) {
            el.addEventListener('input', function () {
                const clean = this.value.replace(/[^0-9]/g, '').replace(/^0+(?=\d)/, '');
                this.value = clean ? clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
            });
        });

        function flashBarcodeInput() {
            if (!barcodeInput) return;
            barcodeInput.style.transition = 'all 0.3s ease';
            barcodeInput.style.backgroundColor = '#ecfdf5';
            barcodeInput.style.borderColor = '#10b981';
            barcodeInput.style.boxShadow = '0 0 0 4px rgba(16, 185, 129, 0.2)';
            setTimeout(function () {
                barcodeInput.style.backgroundColor = '';
                barcodeInput.style.borderColor = '';
                barcodeInput.style.boxShadow = '';
            }, 800);
        }
    });
</script>