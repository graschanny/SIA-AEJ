<?php
// pos.php
require 'config.php';
require 'midtrans_config.php';
$stmt = $pdo->query("SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
$daftar_barang = $stmt->fetchAll();

require 'app/views/templates/header.php';
?>
<script src="<?= MIDTRANS_SNAP_JS ?>" data-client-key="<?= MIDTRANS_CLIENT_KEY ?>"></script>
<script>document.getElementById('pageTitle').innerText = 'Point of Sales (Kasir)';</script>

<div class="row g-4">
    <!-- Kolom Kiri: Input Barang (lg-8 agar lega di PC, turun di tablet) -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 rounded-3 shadow-sm h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-cart-shopping text-primary me-2"></i>Input Barang Belanja</h6>
            </div>
            <div class="card-body p-0">
                <form method="POST" action="proses_pos.php" id="formKasir">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="min-width: 500px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3">Nama Barang</th>
                                    <th class="px-4 py-3 text-center" style="width: 180px;">Qty</th>
                                </tr>
                            </thead>
                            <tbody id="itemRows">
                                <tr>
                                    <td class="px-4 py-3">
                                        <select name="id_barang[]" class="form-select" required>
                                            <option value="">-- Pilih Barang --</option>
                                            <?php foreach($daftar_barang as $brg): ?>
                                                <option value="<?= $brg['id_barang'] ?>">
                                                    <?= htmlspecialchars($brg['nama_barang']) ?> - Rp <?= number_format($brg['harga_jual'], 0, ',', '.') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="number" name="qty[]" class="form-control text-center fw-bold" value="1" min="1" required>
                                    </td>
                                </tr>
                                <!-- Jika butuh baris kedua, copy tr di atas -->
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>
    </div>
    
    <!-- Kolom Kanan: Pembayaran (lg-4) -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 rounded-3 shadow-sm h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="mb-0 fw-bold">Ringkasan Pembayaran</h6>
            </div>
            <div class="card-body bg-light p-4 rounded-bottom-3">
                <div class="mb-3">
                    <label class="text-muted fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">TOTAL TAGIHAN (RP)</label>
                    <input type="number" name="total_tagihan" class="form-control form-control-lg text-primary fw-bolder fs-2 border-primary border-opacity-50 shadow-sm" value="25000" required readonly style="background-color: #eff6ff;">
                </div>
                <div class="mb-3">
                    <label class="text-muted fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">METODE PEMBAYARAN</label>
                    <select name="metode_pembayaran" id="metode_pembayaran" class="form-select form-select-lg fw-bold shadow-sm" onchange="toggleTunaiInput()">
                        <option value="Tunai">Tunai</option>
                        <option value="Midtrans">Midtrans Gateway</option>
                    </select>
                </div>
                <div class="mb-4" id="div_bayar_tunai">
                    <label class="text-muted fw-bold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">DITERIMA TUNAI (RP)</label>
                    <input type="number" name="bayar_tunai" id="bayar_tunai" class="form-control form-control-lg fw-bold shadow-sm" placeholder="Contoh: 50000" required>
                </div>
                <input type="hidden" name="midtrans_success" id="midtrans_success" value="0">
                <button type="submit" name="bayar_transaksi" class="btn btn-primary w-100 py-3 fw-bold fs-6 shadow-sm">
                    <i class="fa-solid fa-print me-2"></i> Bayar & Cetak Struk
                </button>
                </form> <!-- Penutup Form -->
            </div>
        </div>
    </div>
</div>

<script>
function toggleTunaiInput() {
    var metode = document.getElementById('metode_pembayaran').value;
    var divTunai = document.getElementById('div_bayar_tunai');
    var inputTunai = document.getElementById('bayar_tunai');
    
    if (metode === 'Midtrans') {
        divTunai.style.display = 'none';
        inputTunai.removeAttribute('required');
    } else {
        divTunai.style.display = 'block';
        inputTunai.setAttribute('required', 'required');
    }
}

document.getElementById('formKasir').addEventListener('submit', function(e) {
    var metode = document.getElementById('metode_pembayaran').value;
    var midtransSuccess = document.getElementById('midtrans_success').value;
    
    // Check total tagihan so it's not empty/0
    var totalTagihan = document.querySelector('input[name="total_tagihan"]').value;
    
    if (metode === 'Midtrans' && midtransSuccess === "0") {
        e.preventDefault(); // Stop normal submission
        
        if (totalTagihan <= 0) {
            alert("Keranjang kosong!");
            return;
        }
        
        var btn = this.querySelector('button[type="submit"]');
        var originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Memproses...';
        btn.disabled = true;
        
        var formData = new FormData(this);
        
        fetch('get_snap_token.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            
            if (data.token) {
                snap.pay(data.token, {
                    onSuccess: function(result){
                        // Berhasil
                        document.getElementById('midtrans_success').value = "1";
                        // Let's create an input to pass the midtrans transaction_id if we want
                        var inputTrxId = document.createElement("input");
                        inputTrxId.type = "hidden";
                        inputTrxId.name = "midtrans_transaction_id";
                        inputTrxId.value = result.transaction_id || "";
                        document.getElementById('formKasir').appendChild(inputTrxId);
                        
                        document.getElementById('formKasir').submit();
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
            btn.innerHTML = originalText;
            btn.disabled = false;
            alert("Terjadi kesalahan sistem/jaringan.");
            console.error(error);
        });
    }
});
</script>

<?php require 'app/views/templates/footer.php'; ?>