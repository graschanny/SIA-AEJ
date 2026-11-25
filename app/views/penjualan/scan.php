<style>
    .ai-card {
        border-radius: 16px;
        border: none;
        transition: all 0.25s ease;
    }
    .upload-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .upload-dropzone:hover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .badge-soft-success {
        background: #dcfce7;
        color: #15803d;
    }
    .badge-soft-warning {
        background: #fef3c7;
        color: #b45309;
    }
    .badge-soft-primary {
        background: #e0f2fe;
        color: #0369a1;
    }
    .product-res-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    .product-res-card:hover {
        border-color: #38bdf8;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    }
</style>

<div class="container-fluid px-3 mt-3">
    <!-- HEADER HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary px-3 py-2 rounded-pill fw-bold">
                    <i class="fas fa-wand-magic-sparkles me-1"></i> AI Vision Scanner
                </span>
                <span class="badge bg-light text-secondary border rounded-pill">Kasir Assistance</span>
            </div>
            <h3 class="fw-bold mb-0 text-dark mt-2">
                Scan & Identifikasi Barang dari Foto Pelanggan
            </h3>
            <small class="text-muted">Pelanggan membawa/menunjukkan foto &rarr; AI mendeteksi spesifikasi fisik barang &rarr; Sistem mencari ketersediaan stok & alternatif di toko.</small>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= BASEURL; ?>/penjualan" class="btn btn-outline-primary btn-sm px-3 rounded-pill fw-semibold">
                <i class="fas fa-cash-register me-1"></i> Buka Layar Kasir (POS)
            </a>
            <a href="<?= BASEURL; ?>/penjualan/laporan" class="btn btn-outline-secondary btn-sm px-3 rounded-pill fw-semibold">
                <i class="fas fa-clock-rotate-left me-1"></i> Riwayat Transaksi
            </a>
        </div>
    </div>

    <!-- MAIN GRID DEDICATED PAGE -->
    <div class="row g-4">
        <!-- ===== KOLOM KIRI: INPUT FOTO & PENGATURAN KAMERA ===== -->
        <div class="col-lg-5 col-xl-4">
            <div class="card ai-card shadow-sm bg-white p-3">
                <div class="card-header bg-white border-0 px-2 py-2 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">
                        <i class="fas fa-camera text-primary me-2"></i> Input Foto Barang
                    </span>
                    <span class="badge bg-light text-muted border">Langkah 1</span>
                </div>

                <div class="card-body px-2 pt-2">
                    <!-- DROPZONE / UPLOAD FILE -->
                    <div class="upload-dropzone p-4 text-center mb-3" onclick="document.getElementById('page-ai-input-foto').click();">
                        <input type="file" id="page-ai-input-foto" class="d-none" accept="image/*">
                        <div class="text-primary mb-2">
                            <i class="fas fa-cloud-arrow-up fa-3x"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Pilih File Foto Pelanggan</h6>
                        <small class="text-muted d-block">Klik di sini untuk upload foto dari HP / WhatsApp (JPG, PNG, WEBP)</small>
                    </div>

                    <!-- TOMBOL AKSI INPUT -->
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill flex-fill" id="page-btn-kamera">
                            <i class="fas fa-camera me-1"></i> Buka Kamera / Webcam
                        </button>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold shadow-sm" id="page-btn-proses">
                            <i class="fas fa-sparkles me-1"></i> Scan dengan AI
                        </button>
                    </div>

                    <!-- WEBCAM LIVE CONTAINER -->
                    <div id="page-webcam-container" class="mb-3 text-center d-none p-2 bg-dark rounded-3">
                        <video id="page-webcam-video" autoplay playsinline class="rounded-3 w-100" style="max-height: 230px; object-fit: cover;"></video>
                        <div class="mt-2 d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-bold" id="page-btn-capture">
                                <i class="fas fa-circle-dot me-1"></i> Ambil Foto
                            </button>
                            <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" id="page-btn-close-webcam">Tutup</button>
                        </div>
                        <canvas id="page-webcam-canvas" class="d-none"></canvas>
                    </div>

                    <!-- PRATINJAU FOTO -->
                    <div id="page-preview-container" class="mb-3 d-none">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success-subtle text-success fw-bold">
                                    <i class="fas fa-check me-1"></i> Foto Siap Dianalisis
                                </span>
                                <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" id="page-btn-hapus-foto">
                                    <i class="fas fa-trash me-1"></i> Hapus
                                </button>
                            </div>
                            <div class="text-center">
                                <img id="page-img-preview" src="" alt="Foto Pelanggan" class="rounded-3 border img-fluid shadow-sm" style="max-height: 260px; object-fit: contain;">
                            </div>
                            <small class="text-secondary d-block mt-2 text-center text-truncate" id="page-preview-name"></small>
                        </div>
                    </div>

                    <!-- INPUT KATA KUNCI / NAMA BARANG DARI FOTO (OPSIONAL / MEMUDAHKAN KASIR) -->
                    <div class="border-top pt-3 mb-2">
                        <label class="form-label fw-semibold small text-dark mb-1">
                            <i class="fas fa-magnifying-glass text-primary me-1"></i> Bantuan Kata Kunci (Opsional)
                        </label>
                        <input type="text" id="page-input-keyword" class="form-control form-control-sm" placeholder="Biarkan kosong agar AI mengenali murni dari foto...">
                        <small class="text-muted d-block mt-1" style="font-size:0.7rem;">
                            Biarkan kosong agar AI mendeteksi otomatis dari fisik foto. Isi hanya jika foto buram atau ingin mencari kata kunci spesifik.
                        </small>
                    </div>

                    <!-- PILIHAN TARGET DARI DATABASE TOKO -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold small text-dark mb-1">
                            <i class="fas fa-boxes-stacked text-primary me-1"></i> Atau Pilih Langsung dari Katalog Toko:
                        </label>
                        <select id="page-simulasi-barang" class="form-select form-select-sm">
                            <option value="0">-- Biarkan AI / Sistem Mencari Otomatis --</option>
                            <?php foreach ($data['barang'] as $b): ?>
                                <option value="<?= $b['id_barang']; ?>">
                                    <?= htmlspecialchars($b['nama_barang']); ?> (Stok: <?= $b['stok']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <!-- PENGATURAN API KEY GEMINI (OPSIONAL) -->
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-dark"><i class="fas fa-key text-warning me-1"></i> Google Gemini API Key</span>
                            <?php if (defined('GEMINI_API_KEY') && !empty(GEMINI_API_KEY)): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;"><i class="fas fa-check-circle me-1"></i>Tersimpan di .env</span>
                            <?php else: ?>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">Opsional</span>
                            <?php endif; ?>
                        </div>
                        <div class="input-group input-group-sm mb-1">
                            <input type="password" id="page-ai-custom-key" class="form-control" placeholder="<?= (defined('GEMINI_API_KEY') && !empty(GEMINI_API_KEY)) ? 'Memakai kunci .env (isi jika ingin ganti)...' : 'Masukkan Gemini API Key (bila ada)...'; ?>">
                            <button type="button" class="btn btn-outline-secondary" id="page-btn-toggle-key" title="Lihat Key">
                                <i class="fas fa-eye" id="page-icon-toggle-key"></i>
                            </button>
                        </div>
                        <small class="text-muted d-block" style="font-size:0.72rem;">
                            <?php if (defined('GEMINI_API_KEY') && !empty(GEMINI_API_KEY)): ?>
                                Model aktif: <b>gemini-3.5-flash / gemini-3.5-flash-lite</b>. Kunci permanen dari <kbd>.env</kbd> sudah aktif otomatis.
                            <?php else: ?>
                                Simpan API Key di file <kbd>.env</kbd> (<kbd>GEMINI_API_KEY=AIzaSy...</kbd>) agar tidak perlu input manual tiap refresh.
                            <?php endif; ?>
                        </small>
                    </div>



                </div>
            </div>
        </div>

        <!-- ===== KOLOM KANAN: STATUS, DESKRIPSI TEKNIS & HASIL PENCARIAN DI TOKO ===== -->
        <div class="col-lg-7 col-xl-8">
            <!-- STATE AWAL SEBELUM SCAN -->
            <div id="page-ai-placeholder" class="card ai-card shadow-sm bg-white p-5 text-center">
                <div class="py-4">
                    <div class="mb-3 text-secondary">
                        <i class="fas fa-camera-retro fa-4x text-primary opacity-25"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Foto Belum Diproses</h5>
                    <p class="text-muted col-md-8 mx-auto small">
                        Pilih foto barang dari pelanggan di panel sebelah kiri lalu klik tombol <b>"Scan dengan AI"</b>. Sistem akan otomatis mendeteksi merk, bentuk, dan mencari stok persis atau alternatifnya di database toko Anda.
                    </p>
                </div>
            </div>

            <!-- LOADING SPINNER ANIMATION -->
            <div id="page-ai-loading" class="card ai-card shadow-sm bg-white p-5 text-center d-none">
                <div class="py-5">
                    <div class="spinner-grow text-primary mb-3" style="width: 3.5rem; height: 3.5rem;" role="status"></div>
                    <h5 class="fw-bold text-dark mb-1">AI Sedang Menganalisis Foto Barang...</h5>
                    <p class="text-muted small">
                        Mengenali detail fisik (kategori, inbow/outbow, jenis arde, merk Schneider/Panasonic, warna frame) dan mencari ketersediaan di stok toko...
                    </p>
                </div>
            </div>

            <!-- HASIL KETIKA SELESAI SCAN -->
            <div id="page-ai-result" class="d-none">
                <!-- KARTU 1: HASIL ANALISIS AI (DESKRIPSI TEKNIS) -->
                <div class="card ai-card shadow-sm mb-4 border-0" style="background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 100%); border-left: 5px solid #0284c7 !important;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <span class="badge bg-primary px-3 py-2 rounded-pill fw-semibold">
                                <i class="fas fa-microchip me-1"></i> <span id="page-res-source">AI Menganalisis Foto</span>
                            </span>
                            <span class="text-success fw-bold small">
                                <i class="fas fa-circle-check me-1"></i> Analisis Fisik Berhasil Dikenali
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6 col-md-3">
                                <div class="text-secondary small">Kategori:</div>
                                <div class="fw-bold text-dark fs-6" id="page-res-kategori">-</div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="text-secondary small">Tipe / Spesifikasi:</div>
                                <div class="fw-bold text-dark fs-6" id="page-res-tipe">-</div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="text-secondary small">Estimasi Merk / Seri:</div>
                                <div class="fw-bold text-primary fs-6" id="page-res-merk">-</div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="text-secondary small">Warna Fisik:</div>
                                <div class="fw-bold text-dark fs-6" id="page-res-warna">-</div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 bg-white bg-opacity-75 rounded-3 border">
                                    <div class="small fw-semibold text-primary mb-1">
                                        <i class="fas fa-circle-info me-1"></i> Deskripsi Teknis Barang:
                                    </div>
                                    <div id="page-res-deskripsi" class="text-secondary small fst-italic"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KARTU 2: REKOMENDASI STOK TOKO -->
                <div class="card ai-card shadow-sm bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fas fa-store text-primary me-2"></i> Hasil di Layar Kasir
                        </h5>
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill" id="page-res-total">0 Produk Ditemukan</span>
                    </div>

                    <!-- SECTION: OPSI 1 (SAMA PERSIS) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge badge-soft-success border border-success-subtle px-3 py-2 fw-bold rounded-pill">
                                <i class="fas fa-circle-check me-1"></i> Opsi 1 (Sama Persis)
                            </span>
                            <small class="text-muted">Merk, tipe, dan warna barang cocok dengan foto pelanggan</small>
                        </div>
                        <div id="page-list-exact">
                            <!-- Injeksi item exact -->
                        </div>
                    </div>

                    <!-- SECTION: OPSI 2 (ALTERNATIF / SUBSTITUSI) -->
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge badge-soft-warning border border-warning-subtle px-3 py-2 fw-bold rounded-pill">
                                <i class="fas fa-shuffle me-1"></i> Opsi 2 (Alternatif / Substitusi)
                            </span>
                            <small class="text-muted">Fungsi sama, merk/varian lain yang tersedia di toko Anda</small>
                        </div>
                        <div id="page-list-alternatives">
                            <!-- Injeksi item alternatif -->
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var inputFoto = document.getElementById('page-ai-input-foto');
    var btnKamera = document.getElementById('page-btn-kamera');
    var btnProses = document.getElementById('page-btn-proses');
    var previewCont = document.getElementById('page-preview-container');
    var imgPreview = document.getElementById('page-img-preview');
    var previewName = document.getElementById('page-preview-name');
    var btnHapus = document.getElementById('page-btn-hapus-foto');
    var webcamCont = document.getElementById('page-webcam-container');
    var videoEl = document.getElementById('page-webcam-video');
    var btnCapture = document.getElementById('page-btn-capture');
    var btnCloseWebcam = document.getElementById('page-btn-close-webcam');
    var canvasEl = document.getElementById('page-webcam-canvas');
    var placeholderEl = document.getElementById('page-ai-placeholder');
    var loadingEl = document.getElementById('page-ai-loading');
    var resultEl = document.getElementById('page-ai-result');
    var mediaStream = null;
    var currentBase64 = '';

    // Handle Upload File
    if (inputFoto) {
        inputFoto.addEventListener('change', function(e) {
            var file = e.target.files[0];
            if (!file) return;

            var reader = new FileReader();
            reader.onload = function(evt) {
                currentBase64 = evt.target.result;
                imgPreview.src = currentBase64;
                previewName.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                previewCont.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    // Handle Hapus Foto
    if (btnHapus) {
        btnHapus.addEventListener('click', function() {
            currentBase64 = '';
            if (inputFoto) inputFoto.value = '';
            previewCont.classList.add('d-none');
            resultEl.classList.add('d-none');
            placeholderEl.classList.remove('d-none');
        });
    }

    // Handle Webcam
    if (btnKamera) {
        btnKamera.addEventListener('click', async function() {
            try {
                webcamCont.classList.remove('d-none');
                mediaStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                videoEl.srcObject = mediaStream;
            } catch (err) {
                alert('Tidak dapat menyalakan webcam/kamera: ' + err.message);
                webcamCont.classList.add('d-none');
            }
        });
    }

    function stopWebcam() {
        if (mediaStream) {
            mediaStream.getTracks().forEach(function(t) { t.stop(); });
            mediaStream = null;
        }
        if (webcamCont) webcamCont.classList.add('d-none');
    }

    if (btnCloseWebcam) btnCloseWebcam.addEventListener('click', stopWebcam);

    if (btnCapture) {
        btnCapture.addEventListener('click', function() {
            if (!videoEl.videoWidth) return;
            canvasEl.width = videoEl.videoWidth;
            canvasEl.height = videoEl.videoHeight;
            var ctx = canvasEl.getContext('2d');
            ctx.drawImage(videoEl, 0, 0);
            currentBase64 = canvasEl.toDataURL('image/jpeg', 0.85);

            imgPreview.src = currentBase64;
            previewName.textContent = 'Foto_Kamera_Kasir_' + Date.now() + '.jpg';
            previewCont.classList.remove('d-none');
            stopWebcam();
        });
    }

    var inputKey = document.getElementById('page-ai-custom-key');
    var btnToggleKey = document.getElementById('page-btn-toggle-key');
    var iconToggleKey = document.getElementById('page-icon-toggle-key');

    // Muat API Key tersimpan dari browser
    if (inputKey) {
        var savedKey = localStorage.getItem('sia_gemini_api_key');
        if (savedKey) {
            inputKey.value = savedKey;
        }
        inputKey.addEventListener('input', function() {
            localStorage.setItem('sia_gemini_api_key', inputKey.value.trim());
        });
    }

    if (btnToggleKey && inputKey) {
        btnToggleKey.addEventListener('click', function() {
            if (inputKey.type === 'password') {
                inputKey.type = 'text';
                iconToggleKey.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                inputKey.type = 'password';
                iconToggleKey.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    }

    // Eksekusi Analisis AI
    if (btnProses) {
        btnProses.addEventListener('click', function() {
            if (!currentBase64 && (!inputFoto.files || !inputFoto.files[0])) {
                alert('Silakan pilih foto barang atau ambil lewat kamera terlebih dahulu.');
                return;
            }

            var customKey = inputKey ? inputKey.value.trim() : '';
            var selectBarangEl = document.getElementById('page-simulasi-barang');
            var selectedBarangId = selectBarangEl ? selectBarangEl.value : '0';

            var customKeyword = document.getElementById('page-input-keyword') ? document.getElementById('page-input-keyword').value.trim() : '';

            placeholderEl.classList.add('d-none');
            resultEl.classList.add('d-none');
            loadingEl.classList.remove('d-none');

            var formData = new FormData();
            var fileName = '';
            if (currentBase64) {
                formData.append('image_base64', currentBase64);
                fileName = previewName ? previewName.textContent : '';
            } else if (inputFoto.files[0]) {
                formData.append('foto_barang', inputFoto.files[0]);
                fileName = inputFoto.files[0].name;
            }

            formData.append('file_name', fileName);

            if (customKey) {
                formData.append('custom_api_key', customKey);
            }

            if (selectedBarangId) {
                formData.append('simulasi_barang_id', selectedBarangId);
            }

            if (customKeyword) {
                formData.append('custom_keyword', customKeyword);
            }

            fetch('<?= BASEURL; ?>/penjualan/scanBarangAi', {
                method: 'POST',
                body: formData
            })


            .then(function(res) { return res.json(); })
            .then(function(data) {
                loadingEl.classList.add('d-none');
                if (!data.status) {
                    alert(data.message || 'Gagal memproses gambar');
                    placeholderEl.classList.remove('d-none');
                    return;
                }

                resultEl.classList.remove('d-none');

                // Tampilkan deskripsi fisik teknis dari AI
                document.getElementById('page-res-source').textContent = data.source || 'AI Visual Scanner';
                document.getElementById('page-res-kategori').textContent = data.analysis.kategori || '-';
                document.getElementById('page-res-tipe').textContent = data.analysis.tipe || '-';
                document.getElementById('page-res-merk').textContent = (data.analysis.merk || '-') + (data.analysis.warna ? ' / Frame ' + data.analysis.warna : '');
                document.getElementById('page-res-warna').textContent = data.analysis.warna || '-';
                document.getElementById('page-res-deskripsi').textContent = data.analysis.deskripsi || '-';

                var totalCount = (data.exact ? data.exact.length : 0) + (data.alternatives ? data.alternatives.length : 0);
                document.getElementById('page-res-total').textContent = totalCount + ' Produk Ditemukan';

                // Render list opsi 1 dan opsi 2
                renderProductCards('page-list-exact', data.exact, 'success', 'Sama Persis');
                renderProductCards('page-list-alternatives', data.alternatives, 'warning', 'Alternatif');
            })
            .catch(function(err) {
                loadingEl.classList.add('d-none');
                placeholderEl.classList.remove('d-none');
                alert('Terjadi kesalahan komunikasi server: ' + err.message);
            });
        });
    }

    function renderProductCards(targetId, items, type, label) {
        var el = document.getElementById(targetId);
        if (!items || items.length === 0) {
            el.innerHTML = '<div class="p-3 bg-light rounded-3 text-muted small text-center"><i class="fas fa-circle-exclamation me-1"></i> Tidak ada barang ' + label.toLowerCase() + ' di stok toko saat ini.</div>';
            return;
        }

        var html = '';
        var baseImgUrl = '<?= BASEURL; ?>/img/barang/';
        items.forEach(function(item) {
            var stok = parseInt(item.stok) || 0;
            var isHabis = (stok <= 0);
            var harga = new Intl.NumberFormat('id-ID').format(item.harga_jual || 0);
            var imgHtml = '';
            if (item.foto) {
                imgHtml = '<img src="' + baseImgUrl + escapeHtml(item.foto) + '" alt="' + escapeHtml(item.nama_barang) + '" class="rounded-3 border shadow-sm me-3" style="width: 52px; height: 52px; object-fit: cover; background: #f8fafc;">';
            } else {
                imgHtml = '<div class="rounded-3 border d-inline-flex align-items-center justify-content-center bg-light text-secondary opacity-50 me-3" style="width: 52px; height: 52px;"><i class="fas fa-image"></i></div>';
            }

            html += '<div class="product-res-card p-3 mb-2 bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">';
            html += '  <div class="d-flex align-items-center">';
            html += imgHtml;
            html += '    <div>';
            html += '      <div class="fw-bold text-dark fs-6 mb-1">' + escapeHtml(item.nama_barang) + '</div>';
            html += '      <div class="d-flex align-items-center gap-2 flex-wrap">';
            html += '        <span class="badge bg-light text-secondary border" style="font-size:0.75rem;">' + (item.kode_barang || '-') + '</span>';
            html += '        <span class="badge ' + (isHabis ? 'bg-danger-subtle text-danger' : 'badge-soft-primary') + ' rounded-pill px-3 py-1" style="font-size:0.75rem;">Stok: ' + stok + '</span>';
            html += '        <span class="fw-bold text-primary fs-6 ms-2">Rp ' + harga + '</span>';
            html += '      </div>';
            html += '    </div>';
            html += '  </div>';
            html += '  <div class="d-flex gap-2">';
            html += '    <form action="<?= BASEURL; ?>/penjualan/tambahCart" method="POST" class="m-0">';
            html += '      <input type="hidden" name="id_barang" value="' + item.id_barang + '">';
            html += '      <input type="hidden" name="jumlah" value="1">';
            html += '      <button type="submit" class="btn btn-' + (type === 'success' ? 'success' : 'primary') + ' btn-sm px-3 py-2 fw-bold rounded-pill shadow-sm" ' + (isHabis ? 'disabled' : '') + '>';
            html += '        <i class="fas fa-cart-plus me-1"></i>' + (isHabis ? 'Habis' : '+ Tambah ke Kasir');
            html += '      </button>';
            html += '    </form>';
            html += '  </div>';
            html += '</div>';
        });

        el.innerHTML = html;
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
});
</script>
