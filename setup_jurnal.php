<?php
require_once 'app/core/Database.php';
require_once 'app/config/config.php';

$db = new Database();

// Buat tabel tabel_jurnal dengan relasi Foreign Key ke coa(kode_akun)
$sql = "CREATE TABLE IF NOT EXISTS tabel_jurnal (
    id_jurnal INT AUTO_INCREMENT PRIMARY KEY,
    no_bukti VARCHAR(50) NOT NULL,
    tgl_transaksi DATE NOT NULL,
    tgl_posting TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    kode_akun VARCHAR(20) NOT NULL,
    keterangan VARCHAR(255) NULL,
    debet DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    kredit DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_no_bukti (no_bukti),
    INDEX idx_tgl_transaksi (tgl_transaksi),
    INDEX idx_kode_akun (kode_akun),
    CONSTRAINT fk_jurnal_coa FOREIGN KEY (kode_akun) 
        REFERENCES coa(kode_akun) 
        ON UPDATE CASCADE 
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    $db->query($sql);
    $db->execute();
    echo "Tabel 'tabel_jurnal' berhasil dibuat/disesuaikan dengan foreign key ke 'coa(kode_akun)'.\n";
} catch (PDOException $e) {
    echo "Terjadi error saat membuat tabel: " . $e->getMessage() . "\n";
}

