<?php
// proses_pos.php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bayar_transaksi'])) {
    
    $id_kasir      = 'Admin'; 
    $total_tagihan = $_POST['total_tagihan'];
    $items         = $_POST['id_barang']; 
    $qtys          = $_POST['qty'];
    
    // Generate ID unik untuk Nota dan Jurnal
    $no_nota   = "TRX-" . date('ymd') . "-" . rand(100, 999);
    $id_jurnal = "JRN-" . $no_nota;
    $tanggal   = date('Y-m-d');
    $waktu     = date('Y-m-d H:i:s');
    
    try {
        // Mulai database transaction untuk mengunci keamanan data keuangan
        $pdo->beginTransaction();
        
        // 1. Oprasional: Simpan Header Penjualan
        $stmtPenjualan = $pdo->prepare("INSERT INTO transaksi_penjualan (no_nota, tanggal_waktu, total_tagihan, id_kasir) VALUES (?, ?, ?, ?)");
        $stmtPenjualan->execute([$no_nota, $waktu, $total_tagihan, $id_kasir]);
        
        $total_hpp = 0;
        
        // Prepared statements untuk efisiensi di dalam perulangan
        $stmtDetail = $pdo->prepare("INSERT INTO detail_penjualan (no_nota, id_barang, qty, subtotal) VALUES (?, ?, ?, ?)");
        $stmtUpdateStok = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id_barang = ?");
        $stmtCekBarang = $pdo->prepare("SELECT harga_beli, harga_jual FROM barang WHERE id_barang = ?");
        
        // 2. Looping data barang belanjaan
        for ($i = 0; $i < count($items); $i++) {
            $id_brg  = $items[$i];
            $qty_brg = $qtys[$i];
            
            $stmtCekBarang->execute([$id_brg]);
            $rowBrg = $stmtCekBarang->fetch();
            
            $subtotal_item = $rowBrg['harga_jual'] * $qty_brg;
            $total_hpp    += ($rowBrg['harga_beli'] * $qty_brg);
            
            // Masukkan ke detail item dan potong stok fisik barang
            $stmtDetail->execute([$no_nota, $id_brg, $qty_brg, $subtotal_item]);
            $stmtUpdateStok->execute([$qty_brg, $id_brg]);
        }
        
        // 3. Akuntansi: Auto-Journaling ke Buku Besar
        $metode = $_POST['metode_pembayaran'] ?? 'Tunai';
        if ($metode === 'Midtrans') {
            $keterangan_jurnal = "Pendapatan POS (Midtrans) " . $no_nota;
            $akun_debit = '111'; // Default ke Uang Kas (111). Bisa diganti ke '112' (Kas di Bank) jika ada.
        } else {
            $keterangan_jurnal = "Pendapatan POS Kasir " . $no_nota;
            $akun_debit = '111';
        }
        
        $stmtJurnal = $pdo->prepare("INSERT INTO jurnal_header (id_jurnal, tanggal, keterangan, referensi) VALUES (?, ?, ?, ?)");
        $stmtJurnal->execute([$id_jurnal, $tanggal, $keterangan_jurnal, $no_nota]);
        
        $stmtJurnalDetail = $pdo->prepare("INSERT INTO jurnal_detail (id_jurnal, kode_akun, debit, kredit) VALUES (?, ?, ?, ?)");
        
        // Jurnal A: Uang Kas bertambah (Debit), Pendapatan Toko bertambah (Kredit)
        $stmtJurnalDetail->execute([$id_jurnal, $akun_debit, $total_tagihan, 0]);
        $stmtJurnalDetail->execute([$id_jurnal, '411', 0, $total_tagihan]);
        
        // Jurnal B: Nilai Modal HPP bertambah (Debit), Stok Persediaan di gudang berkurang (Kredit)
        $stmtJurnalDetail->execute([$id_jurnal, '511', $total_hpp, 0]);
        $stmtJurnalDetail->execute([$id_jurnal, '113', 0, $total_hpp]);
        
        // Commit perubahan jika semua query di atas berhasil tanpa error
        $pdo->commit();
        
        // Pindah otomatis ke file cetak struk di luar folder
        header("Location: cetak_struk.php?nota=" . $no_nota);
        exit;
        
    } catch(PDOException $e) {
        // Rollback data jika ada satu tabel saja yang gagal ter-insert
        $pdo->rollBack();
        die("Proses Transaksi SIA Gagal: " . $e->getMessage());
    }
}
?>