<?php
// get_snap_token.php
require 'config.php';
require 'midtrans_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $items = $_POST['id_barang'] ?? [];
    $qtys  = $_POST['qty'] ?? [];
    
    if (empty($items)) {
        echo json_encode(['error' => 'Keranjang kosong']);
        exit;
    }

    $total_tagihan = 0;
    $item_details = [];
    
    $stmtCekBarang = $pdo->prepare("SELECT nama_barang, harga_jual FROM barang WHERE id_barang = ?");
    
    for ($i = 0; $i < count($items); $i++) {
        $id_brg  = $items[$i];
        $qty_brg = (int)$qtys[$i];
        
        if (empty($id_brg) || $qty_brg <= 0) continue;
        
        $stmtCekBarang->execute([$id_brg]);
        $rowBrg = $stmtCekBarang->fetch();
        
        if ($rowBrg) {
            $harga = (int)$rowBrg['harga_jual'];
            $total_tagihan += ($harga * $qty_brg);
            
            $item_details[] = [
                'id'       => $id_brg,
                'price'    => $harga,
                'quantity' => $qty_brg,
                'name'     => substr($rowBrg['nama_barang'], 0, 50) // Midtrans limit
            ];
        }
    }
    
    if ($total_tagihan <= 0) {
        echo json_encode(['error' => 'Total tagihan tidak valid']);
        exit;
    }
    
    // Generate order ID unik untuk Midtrans
    $order_id = "TRX-MD-" . date('ymd') . "-" . rand(100, 999);
    
    $transaction_details = [
        'order_id'     => $order_id,
        'gross_amount' => $total_tagihan
    ];
    
    $res = getMidtransSnapToken($transaction_details, $item_details);
    
    if ($res['status']) {
        echo json_encode(['token' => $res['token'], 'order_id' => $order_id]);
    } else {
        echo json_encode(['error' => 'Gagal dari Midtrans: ' . $res['error']]);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
