<?php
require_once 'app/core/Database.php';
require_once 'app/config/config.php';

$db = new Database();

$sql = "CREATE TABLE IF NOT EXISTS transaksi_biaya (
    id_biaya INT AUTO_INCREMENT PRIMARY KEY,
    no_bukti VARCHAR(50) NOT NULL UNIQUE,
    tgl_transaksi DATE NOT NULL,
    kode_akun_beban VARCHAR(20) NOT NULL,
    kode_akun_kas VARCHAR(20) NOT NULL,
    nominal DECIMAL(15, 2) NOT NULL,
    keterangan VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_biaya_beban FOREIGN KEY (kode_akun_beban) REFERENCES coa(kode_akun) ON UPDATE CASCADE,
    CONSTRAINT fk_biaya_kas FOREIGN KEY (kode_akun_kas) REFERENCES coa(kode_akun) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    $db->query($sql);
    $db->execute();
    echo "Tabel 'transaksi_biaya' berhasil dibuat.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

