<?php

class Biaya_model {
    private $table = 'transaksi_biaya';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
        $this->checkAndCreateTable();
    }

    private function checkAndCreateTable()
    {
        try {
            $this->db->query("CREATE TABLE IF NOT EXISTS " . $this->table . " (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();
        } catch (PDOException $e) {
            // Fail silently
        }
    }

    public function getAllBiaya($startDate = null, $endDate = null)
    {
        $sql = "SELECT b.*, 
                       cb.nama_akun AS nama_akun_beban, 
                       ck.nama_akun AS nama_akun_kas 
                FROM " . $this->table . " b
                LEFT JOIN coa cb ON b.kode_akun_beban = cb.kode_akun
                LEFT JOIN coa ck ON b.kode_akun_kas = ck.kode_akun
                WHERE 1=1";

        if (!empty($startDate)) {
            $sql .= " AND b.tgl_transaksi >= :start_date";
        }
        if (!empty($endDate)) {
            $sql .= " AND b.tgl_transaksi <= :end_date";
        }

        $sql .= " ORDER BY b.tgl_transaksi DESC, b.id_biaya DESC";

        $this->db->query($sql);

        if (!empty($startDate)) {
            $this->db->bind('start_date', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->bind('end_date', $endDate);
        }

        return $this->db->resultSet();
    }

    public function getBiayaById($id)
    {
        $sql = "SELECT b.*, 
                       cb.nama_akun AS nama_akun_beban, 
                       ck.nama_akun AS nama_akun_kas 
                FROM " . $this->table . " b
                LEFT JOIN coa cb ON b.kode_akun_beban = cb.kode_akun
                LEFT JOIN coa ck ON b.kode_akun_kas = ck.kode_akun
                WHERE b.id_biaya = :id";
        $this->db->query($sql);
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function generateNoBukti($tglTransaksi = null)
    {
        $prefix = 'BOP-' . date('ym', !empty($tglTransaksi) ? strtotime($tglTransaksi) : time()) . '-';
        $this->db->query("SELECT MAX(no_bukti) AS max_bukti FROM " . $this->table . " WHERE no_bukti LIKE :prefix");
        $this->db->bind('prefix', $prefix . '%');
        $res = $this->db->single();

        $maxBukti = $res['max_bukti'] ?? null;
        if ($maxBukti) {
            $nomor = (int) substr($maxBukti, strlen($prefix)) + 1;
        } else {
            $nomor = 1;
        }

        return $prefix . sprintf('%04d', $nomor);
    }

    public function getAkunBeban()
    {
        $this->db->query("SELECT * FROM coa WHERE kelompok_akun = 'Beban' OR kode_akun LIKE '6%' ORDER BY kode_akun ASC");
        return $this->db->resultSet();
    }

    public function getAkunKasBank()
    {
        $this->db->query("SELECT * FROM coa WHERE kode_akun IN ('101', '102') OR (kelompok_akun = 'Aset' AND (nama_akun LIKE '%Kas%' OR nama_akun LIKE '%Bank%')) ORDER BY kode_akun ASC");
        return $this->db->resultSet();
    }

    public function tambahBiaya($data)
    {
        $tgl_transaksi = !empty($data['tgl_transaksi']) ? trim($data['tgl_transaksi']) : date('Y-m-d');
        $no_bukti = !empty($data['no_bukti']) ? trim($data['no_bukti']) : $this->generateNoBukti($tgl_transaksi);
        $kode_akun_beban = trim($data['kode_akun_beban']);
        $kode_akun_kas = trim($data['kode_akun_kas']);
        $nominal = floatval(str_replace(['.', ','], ['', '.'], $data['nominal'] ?? '0'));
        $keterangan = !empty($data['keterangan']) ? trim($data['keterangan']) : 'Biaya Operasional Toko';

        if ($nominal <= 0) {
            return [
                'status' => false,
                'message' => 'Nominal biaya harus lebih besar dari Rp 0.'
            ];
        }

        try {
            // 1. Simpan ke tabel transaksi_biaya
            $query = "INSERT INTO " . $this->table . " 
                      (no_bukti, tgl_transaksi, kode_akun_beban, kode_akun_kas, nominal, keterangan)
                      VALUES (:no_bukti, :tgl_transaksi, :kode_akun_beban, :kode_akun_kas, :nominal, :keterangan)";
            $this->db->query($query);
            $this->db->bind('no_bukti', $no_bukti);
            $this->db->bind('tgl_transaksi', $tgl_transaksi);
            $this->db->bind('kode_akun_beban', $kode_akun_beban);
            $this->db->bind('kode_akun_kas', $kode_akun_kas);
            $this->db->bind('nominal', $nominal);
            $this->db->bind('keterangan', $keterangan);
            $this->db->execute();

            // 2. Otomatis INSERT 2 baris ke tabel_jurnal:
            // Baris 1: Akun Beban -> Debet (Nominal)
            // Baris 2: Akun Kas/Bank -> Kredit (Nominal)
            require_once __DIR__ . '/Jurnal_model.php';
            $jurnalModel = new Jurnal_model();

            $entries = [
                [
                    'kode_akun' => $kode_akun_beban,
                    'debet' => $nominal,
                    'kredit' => 0,
                    'keterangan' => $keterangan
                ],
                [
                    'kode_akun' => $kode_akun_kas,
                    'debet' => 0,
                    'kredit' => $nominal,
                    'keterangan' => $keterangan
                ]
            ];

            $resJurnal = $jurnalModel->catatJurnal($no_bukti, $tgl_transaksi, $entries, $keterangan);

            return [
                'status' => true,
                'message' => "Biaya operasional [{$no_bukti}] sebesar Rp " . number_format($nominal, 0, ',', '.') . " berhasil disimpan dan otomatis dijurnal!"
            ];
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Gagal menyimpan transaksi biaya: ' . $e->getMessage()
            ];
        }
    }

    public function hapusBiaya($id)
    {
        $biaya = $this->getBiayaById($id);
        if (!$biaya) {
            return ['status' => false, 'message' => 'Data biaya tidak ditemukan.'];
        }

        try {
            // Hapus dari transaksi_biaya
            $this->db->query("DELETE FROM " . $this->table . " WHERE id_biaya = :id");
            $this->db->bind('id', $id);
            $this->db->execute();

            // Hapus otomatis baris terkait di tabel_jurnal
            require_once __DIR__ . '/Jurnal_model.php';
            $jurnalModel = new Jurnal_model();
            $jurnalModel->hapusJurnalByNoBukti($biaya['no_bukti']);

            return [
                'status' => true,
                'message' => "Transaksi biaya [{$biaya['no_bukti']}] dan jurnal terkait berhasil dihapus."
            ];
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Gagal menghapus biaya: ' . $e->getMessage()
            ];
        }
    }

    public function getSummary()
    {
        $this->db->query("SELECT COUNT(*) AS total_transaksi, IFNULL(SUM(nominal), 0) AS total_nominal FROM " . $this->table);
        return $this->db->single();
    }
}

