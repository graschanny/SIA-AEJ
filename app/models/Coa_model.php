<?php

class Coa_model {
    private $table = 'coa';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
        $this->checkAndCreateTable();
    }

    /**
     * Memastikan tabel coa sudah ada
     */
    private function checkAndCreateTable()
    {
        try {
            $this->db->query("CREATE TABLE IF NOT EXISTS " . $this->table . " (
                kode_akun VARCHAR(20) NOT NULL PRIMARY KEY,
                nama_akun VARCHAR(150) NOT NULL,
                kelompok_akun ENUM('Aset', 'Kewajiban', 'Ekuitas', 'Pendapatan', 'HPP', 'Beban') NOT NULL,
                saldo_normal ENUM('Debet', 'Kredit') NOT NULL,
                saldo_awal DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
                keterangan VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();
        } catch (PDOException $e) {
            // Fail silently if table already exists
        }
    }

    /**
     * Mengambil seluruh data akun COA, opsional berdasarkan kelompok_akun
     */
    public function getAllCoa($kelompok = null)
    {
        if (!empty($kelompok) && in_array($kelompok, ['Aset', 'Kewajiban', 'Ekuitas', 'Pendapatan', 'HPP', 'Beban'])) {
            $this->db->query("SELECT * FROM " . $this->table . " 
                              WHERE kelompok_akun = :kelompok 
                              ORDER BY CAST(kode_akun AS UNSIGNED) ASC, kode_akun ASC");
            $this->db->bind('kelompok', $kelompok);
        } else {
            $this->db->query("SELECT * FROM " . $this->table . " 
                              ORDER BY CAST(kode_akun AS UNSIGNED) ASC, kode_akun ASC");
        }
        return $this->db->resultSet();
    }

    /**
     * Mengambil satu akun berdasarkan kode_akun
     */
    public function getCoaByKode($kode_akun)
    {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE kode_akun = :kode_akun");
        $this->db->bind('kode_akun', trim($kode_akun));
        return $this->db->single();
    }

    /**
     * Menghitung ringkasan akun per kelompok
     */
    public function getSummary()
    {
        $this->db->query("SELECT 
                            COUNT(*) as total_akun,
                            SUM(CASE WHEN kelompok_akun = 'Aset' THEN 1 ELSE 0 END) as total_aset,
                            SUM(CASE WHEN kelompok_akun = 'Kewajiban' THEN 1 ELSE 0 END) as total_kewajiban,
                            SUM(CASE WHEN kelompok_akun = 'Ekuitas' THEN 1 ELSE 0 END) as total_ekuitas,
                            SUM(CASE WHEN kelompok_akun = 'Pendapatan' THEN 1 ELSE 0 END) as total_pendapatan,
                            SUM(CASE WHEN kelompok_akun = 'HPP' THEN 1 ELSE 0 END) as total_hpp,
                            SUM(CASE WHEN kelompok_akun = 'Beban' THEN 1 ELSE 0 END) as total_beban,
                            SUM(saldo_awal) as total_saldo_awal
                          FROM " . $this->table);
        return $this->db->single();
    }

    /**
     * Tambah data akun baru
     */
    public function tambahDataCoa($data)
    {
        $kode_akun = trim($data['kode_akun']);
        $nama_akun = trim($data['nama_akun']);
        $kelompok_akun = trim($data['kelompok_akun']);
        $saldo_normal = trim($data['saldo_normal']);
        $saldo_awal = floatval(str_replace(['.', ','], ['', '.'], $data['saldo_awal'] ?? '0'));
        $keterangan = !empty($data['keterangan']) ? trim($data['keterangan']) : null;

        // Cek apakah kode_akun sudah ada
        if ($this->getCoaByKode($kode_akun)) {
            return [
                'status' => false,
                'message' => 'Kode Akun "' . htmlspecialchars($kode_akun) . '" sudah digunakan. Silakan gunakan kode lain.'
            ];
        }

        $query = "INSERT INTO " . $this->table . " (kode_akun, nama_akun, kelompok_akun, saldo_normal, saldo_awal, keterangan) 
                  VALUES (:kode_akun, :nama_akun, :kelompok_akun, :saldo_normal, :saldo_awal, :keterangan)";
        $this->db->query($query);
        $this->db->bind('kode_akun', $kode_akun);
        $this->db->bind('nama_akun', $nama_akun);
        $this->db->bind('kelompok_akun', $kelompok_akun);
        $this->db->bind('saldo_normal', $saldo_normal);
        $this->db->bind('saldo_awal', $saldo_awal);
        $this->db->bind('keterangan', $keterangan);

        try {
            $this->db->execute();
            return [
                'status' => true,
                'message' => 'Akun "' . htmlspecialchars($kode_akun) . ' - ' . htmlspecialchars($nama_akun) . '" berhasil ditambahkan!'
            ];
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Gagal menambahkan akun: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Ubah data akun
     */
    public function ubahDataCoa($data)
    {
        $kode_akun = trim($data['kode_akun']);
        $nama_akun = trim($data['nama_akun']);
        $kelompok_akun = trim($data['kelompok_akun']);
        $saldo_normal = trim($data['saldo_normal']);
        $saldo_awal = floatval(str_replace(['.', ','], ['', '.'], $data['saldo_awal'] ?? '0'));
        $keterangan = !empty($data['keterangan']) ? trim($data['keterangan']) : null;

        $query = "UPDATE " . $this->table . " 
                  SET nama_akun = :nama_akun,
                      kelompok_akun = :kelompok_akun,
                      saldo_normal = :saldo_normal,
                      saldo_awal = :saldo_awal,
                      keterangan = :keterangan
                  WHERE kode_akun = :kode_akun";
        
        $this->db->query($query);
        $this->db->bind('nama_akun', $nama_akun);
        $this->db->bind('kelompok_akun', $kelompok_akun);
        $this->db->bind('saldo_normal', $saldo_normal);
        $this->db->bind('saldo_awal', $saldo_awal);
        $this->db->bind('keterangan', $keterangan);
        $this->db->bind('kode_akun', $kode_akun);

        try {
            $this->db->execute();
            return [
                'status' => true,
                'message' => 'Data akun "' . htmlspecialchars($kode_akun) . ' - ' . htmlspecialchars($nama_akun) . '" berhasil diperbarui!'
            ];
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Gagal mengubah akun: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Hapus data akun
     */
    public function hapusDataCoa($kode_akun)
    {
        $kode_akun = trim($kode_akun);
        
        // Cek keberadaan akun
        $akun = $this->getCoaByKode($kode_akun);
        if (!$akun) {
            return [
                'status' => false,
                'message' => 'Akun tidak ditemukan!'
            ];
        }

        $query = "DELETE FROM " . $this->table . " WHERE kode_akun = :kode_akun";
        $this->db->query($query);
        $this->db->bind('kode_akun', $kode_akun);

        try {
            $this->db->execute();
            return [
                'status' => true,
                'message' => 'Akun "' . htmlspecialchars($kode_akun) . ' - ' . htmlspecialchars($akun['nama_akun']) . '" berhasil dihapus!'
            ];
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Gagal menghapus akun: ' . $e->getMessage()
            ];
        }
    }
}

