<?php
require_once 'app/core/Database.php';
require_once 'app/config/config.php';

$db = new Database();
$db->query("CREATE TABLE IF NOT EXISTS jenis_kode_barang (
    id_jenis INT AUTO_INCREMENT PRIMARY KEY,
    kode_prefix VARCHAR(10) NOT NULL UNIQUE,
    keterangan VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$db->execute();

$db->query("SELECT COUNT(*) as total FROM jenis_kode_barang");
$res = $db->single();
if ($res['total'] == 0) {
    $db->query("INSERT INTO jenis_kode_barang (kode_prefix, keterangan) VALUES ('BRG', 'Barang Umum'), ('ELK', 'Elektronik')");
    $db->execute();
}

echo "Tabel jenis_kode_barang berhasil dibuat.";
?>
