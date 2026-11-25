<?php

class Penyesuaian_model {
    private $table = 'penyesuaian_stok';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
        $this->checkColumnNoBukti();
    }

    private function checkColumnNoBukti()
    {
        try {
            $this->db->query("SHOW COLUMNS FROM " . $this->table . " LIKE 'no_bukti'");
            $col = $this->db->single();
            if (empty($col)) {
                $this->db->query("ALTER TABLE " . $this->table . " ADD COLUMN no_bukti VARCHAR(50) NULL AFTER id_penyesuaian");
                $this->db->execute();
            }
        } catch (PDOException $e) {
            // Fail silently
        }
    }

    public function generateNoBukti()
    {
        $prefix = 'ADJ-' . date('ymd') . '-';
        $this->db->query("SELECT no_bukti FROM " . $this->table . " WHERE no_bukti LIKE :prefix ORDER BY id_penyesuaian DESC LIMIT 1");
        $this->db->bind('prefix', $prefix . '%');
        $last = $this->db->single();
        if ($last && !empty($last['no_bukti'])) {
            $lastNumber = intval(substr($last['no_bukti'], -4));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    // Ambil semua riwayat penyesuaian + Nama Barang
    public function getAllPenyesuaian()
    {
        $query = "SELECT p.*, b.nama_barang 
                  FROM " . $this->table . " p 
                  JOIN barang b ON p.id_barang = b.id_barang 
                  ORDER BY p.tanggal DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // Simpan penyesuaian dan update stok master barang + auto-journal ke tabel_jurnal
    public function simpanPenyesuaian($data)
    {
        // 1. Ambil data barang (Stok Sistem & HPP Rata-Rata saat ini)
        $this->db->query("SELECT stok, harga_beli, nama_barang FROM barang WHERE id_barang = :id_barang");
        $this->db->bind('id_barang', $data['id_barang']);
        $barang = $this->db->single();

        $stok_sistem = intval($barang['stok']);
        $stok_fisik  = intval($data['stok_fisik']);
        $selisih     = $stok_fisik - $stok_sistem;
        $hpp         = floatval($barang['harga_beli']);
        $nominal_selisih = $selisih * $hpp;
        $tgl_transaksi = date('Y-m-d');
        $no_bukti    = $this->generateNoBukti();

        // 2. Insert ke tabel penyesuaian_stok (Audit Trail)
        $queryInsert = "INSERT INTO " . $this->table . " 
                        (no_bukti, id_barang, stok_sistem, stok_fisik, selisih, harga_hpp, nominal_selisih, jenis_penyesuaian, keterangan) 
                        VALUES 
                        (:no_bukti, :id_barang, :stok_sistem, :stok_fisik, :selisih, :harga_hpp, :nominal_selisih, :jenis, :keterangan)";
        
        $this->db->query($queryInsert);
        $this->db->bind('no_bukti', $no_bukti);
        $this->db->bind('id_barang', $data['id_barang']);
        $this->db->bind('stok_sistem', $stok_sistem);
        $this->db->bind('stok_fisik', $stok_fisik);
        $this->db->bind('selisih', $selisih);
        $this->db->bind('harga_hpp', $hpp);
        $this->db->bind('nominal_selisih', $nominal_selisih);
        $this->db->bind('jenis', $data['jenis_penyesuaian']);
        $this->db->bind('keterangan', $data['keterangan']);
        $this->db->execute();

        // 3. Update stok di Master Barang sesuai Stok Fisik realita
        $queryUpdate = "UPDATE barang SET stok = :stok_fisik WHERE id_barang = :id_barang";
        $this->db->query($queryUpdate);
        $this->db->bind('stok_fisik', $stok_fisik);
        $this->db->bind('id_barang', $data['id_barang']);
        $this->db->execute();

        // 4. Auto-journal jika nominal selisih != 0
        $absNominal = abs($nominal_selisih);
        if ($absNominal > 0) {
            require_once __DIR__ . '/Jurnal_model.php';
            $jurnalModel = new Jurnal_model();
            $namaBarang  = $barang['nama_barang'] ?? 'Barang';
            $jenis       = $data['jenis_penyesuaian'] ?? 'Penyesuaian';
            $ketJurnal   = "Penyesuaian Stok ($jenis) - $namaBarang";
            if (!empty($data['keterangan'])) {
                $ketJurnal .= " (" . trim($data['keterangan']) . ")";
            }

            if ($selisih < 0) {
                // Stok berkurang: Beban Lain-Lain (603) Debet, Persediaan (104) Kredit
                $entries = [
                    ['kode_akun' => '603', 'debet' => $absNominal, 'kredit' => 0, 'keterangan' => $ketJurnal],
                    ['kode_akun' => '104', 'debet' => 0, 'kredit' => $absNominal, 'keterangan' => $ketJurnal]
                ];
            } else {
                // Stok bertambah: Persediaan (104) Debet, Beban Lain-Lain (603) Kredit
                $entries = [
                    ['kode_akun' => '104', 'debet' => $absNominal, 'kredit' => 0, 'keterangan' => $ketJurnal],
                    ['kode_akun' => '603', 'debet' => 0, 'kredit' => $absNominal, 'keterangan' => $ketJurnal]
                ];
            }

            $jurnalModel->catatJurnal($no_bukti, $tgl_transaksi, $entries, $ketJurnal);
        }

        return $this->db->rowCount();
    }
}
