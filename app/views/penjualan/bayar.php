<script src="<?= MIDTRANS_SNAP_JS ?>" data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header bg-success text-white fw-bold text-center py-3">
                    <h4 class="mb-0"><i class="bi bi-wallet2 me-2"></i>Konfirmasi Pembayaran Kasir</h4>
                </div>
                <div class="card-body p-4">

                    <?php
                    $diskon_akhir = (int)($data['diskon_akhir'] ?? 0);
                    $total_akhir  = max(0, $data['total_harga'] - $diskon_akhir);
                    ?>

                    <div class="alert alert-info text-center fs-4 fw-bold mb-4 rounded-3 border-0 shadow-sm" style="background: rgba(14, 165, 233, 0.12); color: #0369a1;">
                        <span class="small d-block text-secondary fs-6 text-uppercase fw-semibold mb-1">Total Tagihan Kasir</span>
                        Rp <?= number_format($total_akhir, 0, ',', '.'); ?>
                    </div>

                    <form action="<?= BASEURL; ?>/penjualan/prosesBayar" method="POST" id="formPembayaran">
                        <input type="hidden" id="total_harga_asli" value="<?= $data['total_harga']; ?>">
                        <input type="hidden" name="total_harga" id="total_harga" value="<?= $total_akhir; ?>">
                        <input type="hidden" name="diskon" id="diskon" value="<?= $diskon_akhir; ?>">
                        <input type="hidden" name="midtrans_success" id="midtrans_success" value="0">

                        <div class="mb-3">
                            <label for="metode_pembayaran" class="form-label fw-bold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-select form-select-lg rounded-3" onchange="toggleTunaiInput()">
                                <option value="Tunai">Tunai (Cash di Kasir)</option>
                                <option value="Midtrans">QRIS (Midtrans Gateway)</option>
                                <option value="Piutang">Piutang (Kredit / Tempo)</option>
                            </select>
                        </div>

                        <!-- 1. FORM METODE TUNAI -->
                        <div id="div_bayar_tunai">
                            <div class="mb-3">
                                <label for="uang_bayar" class="form-label fw-bold">Uang Pembeli (Rp)</label>
                                <input type="text" inputmode="numeric" class="form-control form-control-lg text-end fs-5 rounded-3"
                                       name="uang_bayar" id="uang_bayar" required
                                       placeholder="0" autocomplete="off" autofocus>
                                <div class="form-text text-danger" id="peringatan" style="display:none;">Uang bayar kurang dari total tagihan!</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Kembalian (Rp)</label>
                                <input type="text" class="form-control form-control-lg text-end fs-5 bg-light fw-bold text-success rounded-3"
                                       id="kembalian" value="0" readonly>
                            </div>
                        </div>

                        <!-- 2. FORM METODE PIUTANG (KREDIT / TEMPO) -->
                        <div id="div_bayar_piutang" style="display: none;">
                            <div class="alert alert-warning py-2 px-3 small mb-3 rounded-3 border-0" style="background: rgba(245, 158, 11, 0.15); color: #92400e;">
                                <i class="fas fa-hand-holding-dollar me-1"></i> Penjualan ini akan dicatat sebagai <b>Piutang Usaha</b> dan otomatis masuk ke <b>Daftar Piutang Pelanggan</b>.
                            </div>

                            <div class="mb-3">
                                <label for="nama_pelanggan" class="form-label fw-bold">Nama Instansi / Pelanggan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg rounded-3" name="nama_pelanggan" id="nama_pelanggan" placeholder="Contoh: PT Sumber Makmur / Toko Sinar Jaya" autocomplete="off">
                                <div class="form-text text-muted">Nama instansi, perusahaan, kantor, atau nama pelanggan yang berutang.</div>
                            </div>

                            <div class="mb-3">
                                <label for="no_telp" class="form-label fw-bold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" pattern="[0-9]*" class="form-control form-control-lg rounded-3 font-monospace" name="no_telp" id="no_telp" placeholder="Contoh: 081234567890" autocomplete="off">
                                <div class="form-text text-muted">Hanya angka (contoh: 081234567890) untuk keperluan konfirmasi penagihan.</div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="jatuh_tempo" class="form-label fw-bold">Jatuh Tempo <span class="text-muted small fw-normal">(Opsional)</span></label>
                                    <input type="date" class="form-control rounded-3" name="jatuh_tempo" id="jatuh_tempo" value="">
                                </div>
                                <div class="col-6">
                                    <label for="uang_muka" class="form-label fw-bold">Uang Muka / DP (Rp)</label>
                                    <input type="text" inputmode="numeric" class="form-control text-end fw-semibold rounded-3" name="uang_muka" id="uang_muka" placeholder="0" value="0" autocomplete="off">
                                </div>
                            </div>

                            <div class="mb-3" id="wrapper_metode_dp" style="display: none;">
                                <label for="metode_dp" class="form-label fw-bold">Metode Pembayaran DP</label>
                                <select name="metode_dp" id="metode_dp" class="form-select rounded-3">
                                    <option value="Tunai">Tunai (Cash di Kasir)</option>
                                    <option value="QRIS">QRIS (Midtrans Gateway)</option>
                                </select>
                                <div class="form-text text-muted small" id="hint_metode_dp">Pilih cara pembayaran Uang Muka (DP) oleh pembeli.</div>
                            </div>

                            <div class="mb-3 p-3 bg-light rounded-3 border">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Total Tagihan:</span>
                                    <span class="fw-bold">Rp <?= number_format($total_akhir, 0, ',', '.'); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted small">Uang Muka (DP):</span>
                                    <span class="fw-bold text-success" id="piutang_dp_tampil">Rp 0</span>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-2 mt-1">
                                    <span class="fw-bold text-danger">Sisa Piutang Ditagihkan:</span>
                                    <span class="fw-bold text-danger fs-5" id="piutang_sisa_tampil">Rp <?= number_format($total_akhir, 0, ',', '.'); ?></span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="keterangan_piutang" class="form-label fw-semibold small text-muted">Keterangan / Catatan Transaksi (Opsional)</label>
                                <textarea class="form-control rounded-3" name="keterangan_piutang" id="keterangan_piutang" rows="2" placeholder="Catatan tempo, nomor PO, atau keterangan nota dinas"></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="<?= BASEURL; ?>/penjualan" class="btn btn-secondary w-50 fw-bold rounded-pill py-2.5">Kembali</a>
                            <button type="submit" class="btn btn-success w-50 fw-bold rounded-pill py-2.5 shadow-sm" id="btnSimpan" disabled>Selesaikan Pembayaran</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Hitung Kembalian Otomatis & Validasi Piutang -->
<script>
const totalAkhir = parseInt(document.getElementById('total_harga').value, 10) || 0;
const inputBayar = document.getElementById('uang_bayar');
const outputKembalian = document.getElementById('kembalian');
const btnSimpan = document.getElementById('btnSimpan');
const peringatan = document.getElementById('peringatan');

const divTunai = document.getElementById('div_bayar_tunai');
const divPiutang = document.getElementById('div_bayar_piutang');
const inputNamaPelanggan = document.getElementById('nama_pelanggan');
const inputNoTelp = document.getElementById('no_telp');
const inputJatuhTempo = document.getElementById('jatuh_tempo');
const inputUangMuka = document.getElementById('uang_muka');
const wrapperMetodeDp = document.getElementById('wrapper_metode_dp');
const selectMetodeDp = document.getElementById('metode_dp');
const tampilDp = document.getElementById('piutang_dp_tampil');
const tampilSisa = document.getElementById('piutang_sisa_tampil');

function formatRibuan(val) {
    const clean = (val || '').toString().replace(/[^0-9]/g, '').replace(/^0+(?=\d)/, '');
    return clean ? clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
}

function parseRibuan(val) {
    return parseInt((val || '').toString().replace(/[^0-9]/g, ''), 10) || 0;
}

function updatePiutangButtonLabel() {
    const metode = document.getElementById('metode_pembayaran').value;
    if (metode !== 'Piutang') return;
    const dp = parseRibuan(inputUangMuka.value);
    const metodeDp = selectMetodeDp ? selectMetodeDp.value : 'Tunai';
    if (dp > 0 && metodeDp === 'QRIS') {
        btnSimpan.innerHTML = '<i class="fas fa-qrcode me-1"></i> Bayar DP via QRIS (Midtrans)';
    } else {
        btnSimpan.innerHTML = '<i class="fas fa-hand-holding-dollar me-1"></i> Simpan Transaksi Piutang';
    }
}

function toggleTunaiInput() {
    let metode = document.getElementById('metode_pembayaran').value;
    document.getElementById('midtrans_success').value = '0';

    if (metode === 'Tunai') {
        divTunai.style.display = 'block';
        divPiutang.style.display = 'none';
        inputBayar.setAttribute('required', 'required');
        inputNamaPelanggan.removeAttribute('required');
        inputNoTelp.removeAttribute('required');
        inputJatuhTempo.removeAttribute('required');
        btnSimpan.innerHTML = 'Selesaikan Pembayaran';
        hitungKembalian();
    } else if (metode === 'Piutang') {
        divTunai.style.display = 'none';
        divPiutang.style.display = 'block';
        inputBayar.removeAttribute('required');
        inputNamaPelanggan.setAttribute('required', 'required');
        inputNoTelp.setAttribute('required', 'required');
        inputJatuhTempo.removeAttribute('required');
        hitungPiutang();
        validatePiutang();
        updatePiutangButtonLabel();
    } else { // Midtrans / QRIS
        divTunai.style.display = 'none';
        divPiutang.style.display = 'none';
        inputBayar.removeAttribute('required');
        inputNamaPelanggan.removeAttribute('required');
        inputNoTelp.removeAttribute('required');
        inputJatuhTempo.removeAttribute('required');
        btnSimpan.innerHTML = 'Bayar via QRIS (Midtrans)';
        btnSimpan.disabled = false;
    }
}

function hitungKembalian() {
    let uangBayar = parseRibuan(inputBayar.value);
    let kembalian = uangBayar - totalAkhir;

    if (kembalian < 0) {
        outputKembalian.value = "Kurang!";
        outputKembalian.classList.replace('text-success', 'text-danger');
        btnSimpan.disabled = true;
        peringatan.style.display = 'block';
    } else {
        outputKembalian.value = kembalian.toLocaleString('id-ID');
        outputKembalian.classList.replace('text-danger', 'text-success');
        btnSimpan.disabled = false;
        peringatan.style.display = 'none';
    }
}

function hitungPiutang() {
    let dp = parseRibuan(inputUangMuka.value);
    if (dp < 0) dp = 0;
    if (dp > totalAkhir) {
        dp = totalAkhir;
        inputUangMuka.value = formatRibuan(dp);
    }

    if (wrapperMetodeDp) {
        wrapperMetodeDp.style.display = (dp > 0) ? 'block' : 'none';
    }

    let sisa = totalAkhir - dp;
    const metodeDp = (dp > 0 && selectMetodeDp) ? (' (' + selectMetodeDp.value + ')') : '';
    tampilDp.textContent = 'Rp ' + dp.toLocaleString('id-ID') + metodeDp;
    tampilSisa.textContent = 'Rp ' + sisa.toLocaleString('id-ID');
    updatePiutangButtonLabel();
}

function validatePiutang() {
    let metode = document.getElementById('metode_pembayaran').value;
    if (metode !== 'Piutang') return;

    let nama = inputNamaPelanggan.value.trim();
    let telp = inputNoTelp.value.replace(/[^0-9]/g, '');

    if (nama.length >= 2 && telp.length >= 4) {
        btnSimpan.disabled = false;
    } else {
        btnSimpan.disabled = true;
    }
}

inputBayar.addEventListener('input', function() {
    this.value = formatRibuan(this.value);
    hitungKembalian();
});

if (inputUangMuka) {
    inputUangMuka.addEventListener('input', function() {
        this.value = this.value === '' ? '' : formatRibuan(this.value);
        hitungPiutang();
        validatePiutang();
    });
}
if (selectMetodeDp) {
    selectMetodeDp.addEventListener('change', function() {
        document.getElementById('midtrans_success').value = '0';
        hitungPiutang();
    });
}
if (inputNamaPelanggan) {
    inputNamaPelanggan.addEventListener('input', validatePiutang);
}
if (inputNoTelp) {
    inputNoTelp.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        validatePiutang();
    });
}

// Inisialisasi awal saat halaman dimuat
toggleTunaiInput();
if (!inputBayar.value) {
    outputKembalian.value = "0";
    outputKembalian.classList.replace('text-danger', 'text-success');
    peringatan.style.display = 'none';
    btnSimpan.disabled = true;
}

document.getElementById('formPembayaran').addEventListener('submit', function(e) {
    let metode = document.getElementById('metode_pembayaran').value;
    let midtransSuccess = document.getElementById('midtrans_success').value;

    if (metode === 'Tunai') {
        let uangBayar = parseRibuan(inputBayar.value);
        if (uangBayar < totalAkhir) {
            e.preventDefault();
            peringatan.style.display = 'block';
            return false;
        }
    }

    if (metode === 'Piutang') {
        let nama = inputNamaPelanggan.value.trim();
        let telp = inputNoTelp.value.replace(/[^0-9]/g, '');
        if (!nama || !telp) {
            e.preventDefault();
            alert('Untuk metode Piutang, Nama Instansi/Pelanggan dan Nomor Telepon (angka) wajib diisi!');
            return false;
        }
    }

    const dpNominal = parseRibuan(inputUangMuka ? inputUangMuka.value : '0');
    const metodeDp = selectMetodeDp ? selectMetodeDp.value : 'Tunai';
    const isPiutangDpQris = (metode === 'Piutang' && dpNominal > 0 && metodeDp === 'QRIS');

    if ((metode === 'Midtrans' || isPiutangDpQris) && midtransSuccess === "0") {
        e.preventDefault(); // Stop normal submission

        let originalText = btnSimpan.innerHTML;
        btnSimpan.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
        btnSimpan.disabled = true;

        fetch('<?= BASEURL; ?>/penjualan/getSnapToken', {
            method: 'POST',
            body: new FormData(this)
        })
        .then(response => response.json())
        .then(data => {
            btnSimpan.innerHTML = originalText;
            btnSimpan.disabled = false;

            if (data.status && data.token) {
                snap.pay(data.token, {
                    onSuccess: function(result){
                        document.getElementById('midtrans_success').value = "1";
                        document.getElementById('formPembayaran').submit();
                    },
                    onPending: function(result){
                        alert("Menunggu pembayaran Anda!");
                    },
                    onError: function(result){
                        alert("Pembayaran gagal!");
                    },
                    onClose: function(){
                        alert('Anda menutup popup sebelum menyelesaikan pembayaran');
                    }
                });
            } else {
                alert("Error: " + (data.error || "Gagal menghubungi Midtrans"));
            }
        })
        .catch(error => {
            btnSimpan.innerHTML = originalText;
            btnSimpan.disabled = false;
            alert("Terjadi kesalahan sistem/jaringan.");
            console.error(error);
        });
    }
});
</script>