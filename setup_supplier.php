<?php
require_once 'app/core/Database.php';
require_once 'app/config/config.php';

$db = new Database();
$db->query("CREATE TABLE IF NOT EXISTS supplier (
    id_supplier INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    kontak VARCHAR(50),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$db->execute();
echo "Tabel supplier berhasil dibuat atau sudah ada.";
?>
