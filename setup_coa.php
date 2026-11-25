<?php
require_once 'app/core/Database.php';
require_once 'app/config/config.php';

$db = new Database();

// Buat tabel coa jika belum ada
$sql = "CREATE TABLE IF NOT EXISTS coa (
    kode_akun VARCHAR(20) NOT NULL PRIMARY KEY,
    nama_akun VARCHAR(150) NOT NULL,
    kelompok_akun ENUM('Aset', 'Kewajiban', 'Ekuitas', 'Pendapatan', 'HPP', 'Beban') NOT NULL,
    saldo_normal ENUM('Debet', 'Kredit') NOT NULL,
    saldo_awal DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    keterangan VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$db->query($sql);
$db->execute();

// Data awal Akun / COA yang diminta
$initialAccounts = [
    // Kelompok Aset / Aktiva (Kepala 1)
    [
        'kode_akun' => '101',
        'nama_akun' => 'Kas',
        'kelompok_akun' => 'Aset',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Aset Lancar'
    ],
    [
        'kode_akun' => '102',
        'nama_akun' => 'Bank',
        'kelompok_akun' => 'Aset',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Aset Lancar'
    ],
    [
        'kode_akun' => '103',
        'nama_akun' => 'Piutang Dagang',
        'kelompok_akun' => 'Aset',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Aset Lancar'
    ],
    [
        'kode_akun' => '104',
        'nama_akun' => 'Persediaan Barang Dagang',
        'kelompok_akun' => 'Aset',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Aset Lancar'
    ],
    [
        'kode_akun' => '122',
        'nama_akun' => 'Akumulasi Penyusutan Peralatan',
        'kelompok_akun' => 'Aset',
        'saldo_normal' => 'Kredit',
        'saldo_awal' => 0,
        'keterangan' => 'Kontra Aset'
    ],

    // Kelompok Kewajiban / Utang (Kepala 2)
    [
        'kode_akun' => '201',
        'nama_akun' => 'Utang Dagang',
        'kelompok_akun' => 'Kewajiban',
        'saldo_normal' => 'Kredit',
        'saldo_awal' => 0,
        'keterangan' => 'Kewajiban Lancar'
    ],
    [
        'kode_akun' => '202',
        'nama_akun' => 'Utang Beban',
        'kelompok_akun' => 'Kewajiban',
        'saldo_normal' => 'Kredit',
        'saldo_awal' => 0,
        'keterangan' => 'Kewajiban Lancar (misal: gaji yang belum dibayar)'
    ],

    // Kelompok Ekuitas / Modal (Kepala 3)
    [
        'kode_akun' => '301',
        'nama_akun' => 'Modal Pemilik',
        'kelompok_akun' => 'Ekuitas',
        'saldo_normal' => 'Kredit',
        'saldo_awal' => 0,
        'keterangan' => 'Modal Pemilik'
    ],
    [
        'kode_akun' => '302',
        'nama_akun' => 'Prive Pemilik',
        'kelompok_akun' => 'Ekuitas',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Penarikan modal untuk kepentingan pribadi'
    ],

    // Kelompok Pendapatan (Kepala 4)
    [
        'kode_akun' => '401',
        'nama_akun' => 'Pendapatan Penjualan',
        'kelompok_akun' => 'Pendapatan',
        'saldo_normal' => 'Kredit',
        'saldo_awal' => 0,
        'keterangan' => 'Pendapatan Penjualan'
    ],
    [
        'kode_akun' => '402',
        'nama_akun' => 'Potongan Penjualan',
        'kelompok_akun' => 'Pendapatan',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Kontra Pendapatan'
    ],
    [
        'kode_akun' => '403',
        'nama_akun' => 'Retur Penjualan',
        'kelompok_akun' => 'Pendapatan',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Kontra Pendapatan'
    ],

    // Kelompok Beban Pokok Penjualan (Kepala 5)
    [
        'kode_akun' => '501',
        'nama_akun' => 'Harga Pokok Penjualan (HPP)',
        'kelompok_akun' => 'HPP',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Beban Pokok Penjualan'
    ],

    // Kelompok Beban / Biaya Operasional (Kepala 6)
    [
        'kode_akun' => '601',
        'nama_akun' => 'Beban Listrik, Air & Internet',
        'kelompok_akun' => 'Beban',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Beban Operasional'
    ],
    [
        'kode_akun' => '602',
        'nama_akun' => 'Beban Penyusutan Peralatan',
        'kelompok_akun' => 'Beban',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Beban Operasional'
    ],
    [
        'kode_akun' => '603',
        'nama_akun' => 'Beban Lain-Lain / Operasional',
        'kelompok_akun' => 'Beban',
        'saldo_normal' => 'Debet',
        'saldo_awal' => 0,
        'keterangan' => 'Beban Operasional'
    ]
];

$insertCount = 0;
foreach ($initialAccounts as $acc) {
    // Cek apakah kode_akun sudah ada
    $db->query("SELECT COUNT(*) AS total FROM coa WHERE kode_akun = :kode_akun");
    $db->bind('kode_akun', $acc['kode_akun']);
    $res = $db->single();

    if ($res['total'] == 0) {
        $db->query("INSERT INTO coa (kode_akun, nama_akun, kelompok_akun, saldo_normal, saldo_awal, keterangan) 
                    VALUES (:kode_akun, :nama_akun, :kelompok_akun, :saldo_normal, :saldo_awal, :keterangan)");
        $db->bind('kode_akun', $acc['kode_akun']);
        $db->bind('nama_akun', $acc['nama_akun']);
        $db->bind('kelompok_akun', $acc['kelompok_akun']);
        $db->bind('saldo_normal', $acc['saldo_normal']);
        $db->bind('saldo_awal', $acc['saldo_awal']);
        $db->bind('keterangan', $acc['keterangan']);
        $db->execute();
        $insertCount++;
    }
}

echo "Tabel coa berhasil dibuat/diverifikasi. $insertCount akun berhasil di-insert.\n";

