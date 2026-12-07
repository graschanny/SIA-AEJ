<!-- CDN Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    .select2-container {
        width: 100% !important;
    }
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
        padding-top: 4px;
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        z-index: 1060;
    }
</style>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h3><?= $data['judul']; ?></h3>
            <hr>

            <form action="<?= BASEURL; ?>/penerimaan/simpan" method="post" enctype="multipart/form-data" id="form-penerimaan">
                <!-- HEADER FAKTUR -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <strong class="fs-6"><i class="fas fa-file-invoice me-2"></i>Informasi Faktur & Supplier</strong>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="no_faktur" class="form-label fw-semibold">No. Faktur / Nota</label>
                                <input type="text" class="form-control" id="no_faktur" name="no_faktur" placeholder="(Kosongkan jika tidak ada)">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal Masuk</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="jatuh_tempo" class="form-label fw-semibold">Jatuh Tempo <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="jatuh_tempo" name="jatuh_tempo" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="nama_supplier" class="form-label fw-semibold">Nama Supplier <span class="text-danger">*</span></label>
                                <select class="form-select" id="nama_supplier" name="nama_supplier" required>
                                    <option value="">-- Cari / Pilih Supplier --</option>
                                    <?php if (!empty($data['supplier'])) : ?>
                                        <?php foreach ($data['supplier'] as $sup) : ?>
                                            <option value="<?= htmlspecialchars($sup['nama_supplier']); ?>" data-telp="<?= htmlspecialchars($sup['no_telp'] ?? ''); ?>">
                                                <?= htmlspecialchars($sup['nama_supplier']); ?><?= !empty($sup['no_telp']) ? ' (' . htmlspecialchars($sup['no_telp']) . ')' : ''; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                    <i class="fas fa-info-circle me-1"></i>Pilih supplier atau ketik nama baru
                                </small>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="no_telp" class="form-label fw-semibold">No. Telp Supplier</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fas fa-phone"></i></span>
                                    <input type="text" class="form-control bg-light" id="no_telp" name="no_telp" placeholder="Otomatis / ketik">
                                </div>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                                <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Catatan transaksi penerimaan (opsional)">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="metode_pembayaran" class="form-label fw-semibold">Jenis Pembelian / Jurnal <span class="text-danger">*</span></label>
                                <select class="form-select" id="metode_pembayaran" name="metode_pembayaran">
                                    <option value="kredit" selected>Kredit (Utang Dagang - Akun 201)</option>
                                    <option value="tunai">Tunai / Cash (Kas - Akun 101)</option>
                                    <option value="bank">Transfer Bank (Bank - Akun 102)</option>
                                </select>
                            </div>
                            
                            <!-- UPLOAD & WEBCAM LAPTOP / HP -->
                            <div class="col-md-12 mb-2">
                                <label class="form-label fw-bold">
                                    Upload / Foto Nota (Bisa > 1 foto)
                                </label>
                                
                                <div class="row">
                                    <div class="col-md-8 mb-2">
                                        <input type="file" class="form-control" id="bukti_nota" name="bukti_nota[]" multiple accept="image/*" capture="environment">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <button type="button" class="btn btn-outline-primary w-100" id="btn-toggle-webcam">
                                            📷 Ambil Foto via Webcam Laptop
                                        </button>
                                    </div>
                                </div>

                                <!-- CONTAINER STREAM WEBCAM -->
                                <div id="box-webcam" class="card card-body bg-light text-center mt-2" style="display: none;">
                                    <h6 class="mb-2">Preview Webcam Laptop</h6>
                                    <div class="d-flex justify-content-center">
                                        <video id="webcam-video" width="400" height="300" autoplay playsinline style="border: 2px solid #ccc; border-radius: 8px; background: #000;"></video>
                                    </div>
                                    <canvas id="webcam-canvas" width="640" height="480" style="display: none;"></canvas>
                                    
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-success me-2" id="btn-snap-webcam">
                                            📸 Jepret Foto
                                        </button>
                                        <button type="button" class="btn btn-secondary" id="btn-close-webcam">
                                            Tutup Kamera
                                        </button>
                                    </div>
                                </div>

                                <!-- PREVIEW FOTO SEBELUM SUBMIT -->
                                <div id="container-preview-nota" class="row mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DAFTAR BARANG MASUK -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center py-3">
                        <strong class="fs-6"><i class="fas fa-boxes me-2"></i>Daftar Barang Masuk</strong>
                        <button type="button" class="btn btn-sm btn-light fw-bold" id="btn-tambah-baris">
                            <i class="fas fa-plus me-1"></i> Tambah Baris Barang
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 align-middle" id="tabel-barang">
                                <thead class="table-light">
                                    <tr>
                                        <th width="36%">Nama Barang</th>
                                        <th width="18%">Harga Beli (Satuan)</th>
                                        <th width="12%">Jumlah (Qty)</th>
                                        <th width="20%">Subtotal</th>
                                        <th width="8%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-barang">
                                    <tr>
                                        <td>
                                            <select class="form-select pilih-barang" name="id_barang[]" required>
                                                <option value="">-- Cari / Pilih Barang --</option>
                                                <option value="NEW" class="fw-bold text-primary">+ TAMBAH BARANG BARU (KATALOG BARU)</option>
                                                <optgroup label="Katalog Barang Existing">
                                                    <?php foreach ($data['barang'] as $brg) : ?>
                                                        <option value="<?= $brg['id_barang']; ?>">
                                                            <?= $brg['nama_barang']; ?> (Stok: <?= $brg['stok']; ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </optgroup>
                                            </select>

                                            <div class="box-barang-baru mt-2 p-3 bg-light border border-primary-subtle rounded-3" style="display: none;">
                                                <div class="fw-semibold small text-primary mb-2">
                                                    <i class="fas fa-cube me-1"></i> Detail Master Barang Baru
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small mb-1 fw-semibold text-muted">Jenis Kode Barang <small class="fw-normal">(Opsional)</small>:</label>
                                                    <select class="form-select kode-prefix-baru" name="kode_prefix_baru[]">
                                                        <option value="">-- Cari / Pilih Jenis Kode (Default: BRG) --</option>
                                                        <?php foreach ($data['jenis_kode'] as $jk) : ?>
                                                            <option value="<?= $jk['kode_prefix']; ?>"><?= $jk['kode_prefix']; ?> - <?= $jk['keterangan']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small mb-1 fw-semibold text-muted">Nama Barang:</label>
                                                    <input type="text" class="form-control form-control-sm nama-baru" name="nama_barang_baru[]" placeholder="Ketik nama barang baru...">
                                                </div>
                                                <div>
                                                    <label class="form-label small mb-1 fw-semibold text-muted">Harga Jual Kasir (Rp):</label>
                                                    <input type="text" inputmode="numeric" class="form-control form-control-sm harga-jual-baru" name="harga_jual_baru[]" placeholder="0">
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light text-muted small">Rp</span>
                                                <input type="text" inputmode="numeric" class="form-control text-end fw-semibold harga-beli" name="harga_beli[]" required placeholder="0">
                                            </div>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control text-center fw-semibold jumlah" name="jumlah[]" min="1" required placeholder="1">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control text-end fw-bold subtotal bg-light" readonly value="Rp 0">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm hapus-baris" title="Hapus Baris">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="table-light font-weight-bold">
                                        <td colspan="3" class="text-end fw-bold">Total Keseluruhan:</td>
                                        <td>
                                            <input type="text" class="form-control text-end font-weight-bold fs-6 fw-bold text-primary bg-light" id="total-semua" readonly value="Rp 0">
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mb-5 gap-2">
                    <a href="<?= BASEURL; ?>/penerimaan" class="btn btn-secondary px-4 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-success px-4 rounded-pill shadow-sm">
                        <i class="fas fa-check-circle me-1"></i> Simpan Penerimaan & Update Katalog
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JQUERY & SELECT2 JS CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    
    // Inisialisasi Select2 pada Dropdown Supplier
    $('#nama_supplier').select2({
        theme: 'bootstrap-5',
        placeholder: '-- Cari / Pilih Supplier --',
        allowClear: true,
        tags: true, // Bisa pilih atau ketik nama supplier baru langsung
        width: '100%'
    });

    // Otomatis isi No. Telp jika supplier dipilih dari katalog database
    $('#nama_supplier').on('select2:select change', function() {
        const selected = $(this).find('option:selected');
        const telp = selected.attr('data-telp') || '';
        if (telp) {
            $('#no_telp').val(telp);
        } else if (!$(this).val()) {
            $('#no_telp').val('');
        }
    });

    // Inisialisasi Select2 pada Dropdown Barang
    function initSelect2Barang(element) {
        $(element).select2({
            theme: 'bootstrap-5',
            placeholder: '-- Cari / Pilih Barang --',
            allowClear: true,
            width: '100%'
        });
    }

    // Inisialisasi Select2 pada Dropdown Jenis Kode Barang Baru
    function initSelect2Kode(element) {
        $(element).select2({
            theme: 'bootstrap-5',
            placeholder: '-- Cari / Pilih Jenis Kode --',
            allowClear: true,
            width: '100%'
        });
    }

    // Inisialisasi awal Select2
    initSelect2Barang('.pilih-barang');
    initSelect2Kode('.kode-prefix-baru');

    // Event saat opsi barang dipilih / diubah via Select2
    $(document).on('change', '.pilih-barang', function() {
        const tr = $(this).closest('tr');
        const boxBaru = tr.find('.box-barang-baru');
        const inputKode = tr.find('.kode-prefix-baru');
        const inputNama = tr.find('.nama-baru');
        const inputJual = tr.find('.harga-jual-baru');

        if ($(this).val() === 'NEW') {
            boxBaru.show();
            initSelect2Kode(inputKode);
            inputKode.prop('required', false);
            inputNama.prop('required', true);
            inputJual.prop('required', true);
        } else {
            boxBaru.hide();
            inputKode.prop('required', false);
            inputNama.prop('required', false);
            inputJual.prop('required', false);
        }
    });

    // --- FORMAT ANGKA DENGAN TITIK (RIBUAN) ---
    function formatRibuan(angka) {
        let clean = angka.toString().replace(/[^0-9]/g, '');
        if (!clean) return '';
        return clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Input format titik otomatis untuk harga beli & harga jual kasir
    $(document).on('input', '.harga-beli, .harga-jual-baru', function() {
        let val = $(this).val();
        $(this).val(formatRibuan(val));
        hitungTotal();
    });

    // --- TAMBAH BARIS BARANG BARU ---
    $('#btn-tambah-baris').on('click', function() {
        const tbody = $('#tbody-barang');
        
        // Hancurkan Select2 sementara sebelum clone agar tidak duplikasi instance
        tbody.find('.pilih-barang').select2('destroy');
        tbody.find('.kode-prefix-baru').select2('destroy');

        const barisPertama = tbody.find('tr:first');
        const barisBaru = barisPertama.clone();

        // Reset Nilai pada baris baru
        barisBaru.find('.pilih-barang').val('');
        barisBaru.find('.box-barang-baru').hide();
        barisBaru.find('.kode-prefix-baru').val('').prop('required', false);
        barisBaru.find('.nama-baru').val('').prop('required', false);
        barisBaru.find('.harga-jual-baru').val('').prop('required', false);
        barisBaru.find('.harga-beli').val('');
        barisBaru.find('.jumlah').val('1');
        barisBaru.find('.subtotal').val('Rp 0');

        // Append ke tbody
        tbody.append(barisBaru);

        // Re-inisialisasi Select2 ke semua baris
        initSelect2Barang('.pilih-barang');
        initSelect2Kode('.kode-prefix-baru');
        hitungTotal();
    });

    // --- HAPUS BARIS ---
    $(document).on('click', '.hapus-baris', function() {
        if ($('#tbody-barang tr').length > 1) {
            $(this).closest('tr').remove();
            hitungTotal();
        } else {
            alert('Minimal harus ada satu baris barang!');
        }
    });

    // --- HITUNG SUBTOTAL & TOTAL KESELURUHAN ---
    function hitungTotal() {
        let total = 0;
        $('#tbody-barang tr').each(function() {
            const rawHarga = $(this).find('.harga-beli').val() || '0';
            const harga = parseFloat(rawHarga.replace(/\./g, '')) || 0;
            const jumlah = parseFloat($(this).find('.jumlah').val()) || 0;
            const subtotal = harga * jumlah;
            $(this).find('.subtotal').val('Rp ' + subtotal.toLocaleString('id-ID'));
            total += subtotal;
        });
        $('#total-semua').val('Rp ' + total.toLocaleString('id-ID'));
    }

    $(document).on('input', '.jumlah', function() {
        hitungTotal();
    });

    // ================= WEBCAM & PREVIEW LOGIC =================
    const inputNota = document.getElementById('bukti_nota');
    const containerPreview = document.getElementById('container-preview-nota');
    const btnToggleWebcam = document.getElementById('btn-toggle-webcam');
    const boxWebcam = document.getElementById('box-webcam');
    const video = document.getElementById('webcam-video');
    const canvas = document.getElementById('webcam-canvas');
    const btnSnap = document.getElementById('btn-snap-webcam');
    const btnCloseWebcam = document.getElementById('btn-close-webcam');
    let webcamStream = null;
    let selectedFiles = [];

    if (inputNota) {
        inputNota.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    selectedFiles.push(file);
                }
            });
            updatePreviewAndInput();
        });
    }

    if (btnToggleWebcam) {
        btnToggleWebcam.addEventListener('click', async function() {
            if (boxWebcam.style.display === 'none') {
                try {
                    webcamStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                    video.srcObject = webcamStream;
                    boxWebcam.style.display = 'block';
                } catch (err) {
                    alert('Tidak dapat mengakses webcam laptop. Pastikan izin kamera di browser sudah diberikan!');
                }
            } else {
                stopWebcam();
            }
        });
    }

    if (btnCloseWebcam) btnCloseWebcam.addEventListener('click', stopWebcam);

    function stopWebcam() {
        if (webcamStream) {
            webcamStream.getTracks().forEach(track => track.stop());
        }
        boxWebcam.style.display = 'none';
    }

    if (btnSnap) {
        btnSnap.addEventListener('click', function() {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            canvas.toBlob(function(blob) {
                const fileName = 'WEBCAM_' + Date.now() + '.jpg';
                const file = new File([blob], fileName, { type: 'image/jpeg' });
                selectedFiles.push(file);
                updatePreviewAndInput();
            }, 'image/jpeg', 0.9);
        });
    }

    function updatePreviewAndInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        inputNota.files = dataTransfer.files;

        containerPreview.innerHTML = '';
        
        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3 mb-3';
                
                col.innerHTML = `
                    <div class="card h-100 shadow-sm border-secondary">
                        <img src="${e.target.result}" class="card-img-top p-1" style="height: 140px; object-fit: cover;" alt="Preview Nota">
                        <div class="card-body p-2 text-center bg-light">
                            <small class="text-truncate d-block text-muted" title="${file.name}">${file.name}</small>
                            <button type="button" class="btn btn-danger btn-sm w-100 mt-1 btn-hapus-foto" data-index="${index}">
                                Hapus Foto
                            </button>
                        </div>
                    </div>
                `;
                containerPreview.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    }

    if (containerPreview) {
        containerPreview.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-hapus-foto')) {
                const indexToRemove = parseInt(e.target.getAttribute('data-index'));
                selectedFiles.splice(indexToRemove, 1);
                updatePreviewAndInput();
            }
        });
    }
});
</script>