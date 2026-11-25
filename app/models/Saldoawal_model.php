<?php

class Saldoawal_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database();
        $this->checkAndCreateTables();
    }

    /**
     * Memastikan ketiga tabel buku pembantu saldo awal tersedia di database
     */
    private function checkAndCreateTables()
    {
        try {
            // 1. Saldo Awal Persediaan per Barang
            $this->db->query("CREATE TABLE IF NOT EXISTS saldo_awal_barang (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_barang INT NOT NULL,
                stok_awal INT NOT NULL DEFAULT 0,
                harga_pokok DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                total_nilai DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                keterangan VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX(id_barang)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();

            // 2. Saldo Awal Piutang per Konsumen
            $this->db->query("CREATE TABLE IF NOT EXISTS saldo_awal_piutang (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama_konsumen VARCHAR(150) NOT NULL,
                no_faktur VARCHAR(100) NOT NULL,
                tgl_faktur DATE NOT NULL,
                jatuh_tempo DATE NULL,
                jumlah_piutang DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                keterangan VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();

            // 3. Saldo Awal Utang per Supplier
            $this->db->query("CREATE TABLE IF NOT EXISTS saldo_awal_utang (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_supplier INT NULL,
                nama_supplier VARCHAR(150) NOT NULL,
                no_faktur VARCHAR(100) NOT NULL,
                tgl_faktur DATE NOT NULL,
                jatuh_tempo DATE NULL,
                jumlah_utang DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                keterangan VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();
        } catch (PDOException $e) {
            // Abaikan jika tabel sudah dibuat
        }
    }

    /* =========================================================================
     * 1. SALDO AWAL PERSEDIAAN PER BARANG (BUKU PEMBANTU PERSEDIAAN)
     * ========================================================================= */

    /**
     * Memuat semua barang dari tabel master barang yang belum ada di saldo_awal_barang
     */
    public function muatSemuaBarangMaster()
    {
        $this->db->query("SELECT id_barang, stok, harga_beli FROM barang ORDER BY id_barang ASC");
        $allMaster = $this->db->resultSet();

        $this->db->query("SELECT id_barang FROM saldo_awal_barang");
        $existing = array_column($this->db->resultSet(), 'id_barang');

        $inserted = 0;
        foreach ($allMaster as $b) {
            if (!in_array($b['id_barang'], $existing)) {
                $stok = intval($b['stok'] ?? 0);
                $hrg = floatval($b['harga_beli'] ?? 0);
                $tot = $stok * $hrg;
                $ket = 'Saldo Awal Awal Periode Pembukuan';

                $this->db->query("INSERT INTO saldo_awal_barang (id_barang, stok_awal, harga_pokok, total_nilai, keterangan) 
                                  VALUES (:id_barang, :stok, :harga, :total, :ket)");
                $this->db->bind('id_barang', $b['id_barang']);
                $this->db->bind('stok', $stok);
                $this->db->bind('harga', $hrg);
                $this->db->bind('total', $tot);
                $this->db->bind('ket', $ket);
                $this->db->execute();
                $inserted++;
            }
        }

        $this->sinkronkanKeCoa();
        return [
            'status' => true,
            'message' => $inserted > 0 
                ? "Berhasil memuat {$inserted} barang dari master katalog ke Saldo Awal Persediaan & disinkronkan ke COA!" 
                : "Semua barang master katalog (15 barang) sudah lengkap tercatat di Saldo Awal Persediaan."
        ];
    }
    public function getAllSaldoAwalBarang()
    {
        $this->db->query("SELECT sab.*, b.kode_barang, b.nama_barang, b.harga_jual, b.stok as stok_sekarang 
                          FROM saldo_awal_barang sab 
                          JOIN barang b ON sab.id_barang = b.id_barang 
                          ORDER BY sab.id ASC");
        return $this->db->resultSet();
    }

    public function getSaldoAwalBarangById($id)
    {
        $this->db->query("SELECT sab.*, b.nama_barang, b.kode_barang 
                          FROM saldo_awal_barang sab 
                          JOIN barang b ON sab.id_barang = b.id_barang 
                          WHERE sab.id = :id LIMIT 1");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function simpanSaldoAwalBarang($data)
    {
        $id         = isset($data['id']) ? intval($data['id']) : 0;
        $id_barang  = intval($data['id_barang'] ?? 0);
        $stok_awal  = intval(preg_replace('/[^0-9]/', '', $data['stok_awal'] ?? '0'));
        $harga_pokok = floatval(preg_replace('/[^0-9]/', '', $data['harga_pokok'] ?? '0'));
        $keterangan = trim($data['keterangan'] ?? '');
        if (empty($keterangan)) {
            $keterangan = 'Saldo Awal per 30 Oktober 2026';
        }
        $total_nilai = $stok_awal * $harga_pokok;

        if ($id_barang <= 0) {
            return ['status' => false, 'message' => 'Pilih barang terlebih dahulu.'];
        }

        if ($id > 0) {
            // Update
            $sql = "UPDATE saldo_awal_barang 
                    SET id_barang = :id_barang, stok_awal = :stok, harga_pokok = :harga, 
                        total_nilai = :total, keterangan = :ket 
                    WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind('id', $id);
        } else {
            // Insert
            $sql = "INSERT INTO saldo_awal_barang (id_barang, stok_awal, harga_pokok, total_nilai, keterangan) 
                    VALUES (:id_barang, :stok, :harga, :total, :ket)";
            $this->db->query($sql);
        }

        $this->db->bind('id_barang', $id_barang);
        $this->db->bind('stok', $stok_awal);
        $this->db->bind('harga', $harga_pokok);
        $this->db->bind('total', $total_nilai);
        $this->db->bind('ket', $keterangan);

        try {
            $this->db->execute();
            // Otomatis sinkronkan total ke akun 104 COA
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Saldo awal persediaan barang berhasil disimpan & disinkronkan ke COA!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()];
        }
    }

    public function hapusSaldoAwalBarang($id)
    {
        $this->db->query("DELETE FROM saldo_awal_barang WHERE id = :id");
        $this->db->bind('id', $id);
        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Data saldo awal persediaan berhasil dihapus.'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()];
        }
    }

    public function getTotalNilaiBarang()
    {
        $this->db->query("SELECT COALESCE(SUM(total_nilai), 0) AS total FROM saldo_awal_barang");
        return floatval($this->db->single()['total'] ?? 0);
    }

    /* =========================================================================
     * 2. SALDO AWAL PIUTANG PER KONSUMEN (BUKU PEMBANTU PIUTANG)
     * ========================================================================= */
    public function getAllSaldoAwalPiutang()
    {
        $this->db->query("SELECT * FROM saldo_awal_piutang ORDER BY tgl_faktur ASC, id ASC");
        return $this->db->resultSet();
    }

    public function getSaldoAwalPiutangById($id)
    {
        $this->db->query("SELECT * FROM saldo_awal_piutang WHERE id = :id LIMIT 1");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function simpanSaldoAwalPiutang($data)
    {
        $id             = isset($data['id']) ? intval($data['id']) : 0;
        $nama_konsumen  = trim($data['nama_konsumen'] ?? '');
        $no_faktur      = trim($data['no_faktur'] ?? '');
        $tgl_faktur     = !empty($data['tgl_faktur']) ? trim($data['tgl_faktur']) : date('Y-m-d');
        $jatuh_tempo    = !empty($data['jatuh_tempo']) ? trim($data['jatuh_tempo']) : null;
        $jumlah_piutang = floatval(preg_replace('/[^0-9]/', '', $data['jumlah_piutang'] ?? '0'));
        $keterangan     = trim($data['keterangan'] ?? '');

        if (empty($nama_konsumen) || empty($no_faktur)) {
            return ['status' => false, 'message' => 'Nama konsumen dan nomor faktur wajib diisi.'];
        }

        if ($id > 0) {
            $sql = "UPDATE saldo_awal_piutang 
                    SET nama_konsumen = :nama, no_faktur = :faktur, tgl_faktur = :tgl, 
                        jatuh_tempo = :jt, jumlah_piutang = :jml, keterangan = :ket 
                    WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind('id', $id);
        } else {
            $sql = "INSERT INTO saldo_awal_piutang (nama_konsumen, no_faktur, tgl_faktur, jatuh_tempo, jumlah_piutang, keterangan) 
                    VALUES (:nama, :faktur, :tgl, :jt, :jml, :ket)";
            $this->db->query($sql);
        }

        $this->db->bind('nama', $nama_konsumen);
        $this->db->bind('faktur', $no_faktur);
        $this->db->bind('tgl', $tgl_faktur);
        $this->db->bind('jt', $jatuh_tempo);
        $this->db->bind('jml', $jumlah_piutang);
        $this->db->bind('ket', $keterangan);

        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Saldo awal piutang berhasil disimpan & disinkronkan ke COA!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()];
        }
    }

    public function hapusSaldoAwalPiutang($id)
    {
        $this->db->query("DELETE FROM saldo_awal_piutang WHERE id = :id");
        $this->db->bind('id', $id);
        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Data saldo awal piutang berhasil dihapus.'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()];
        }
    }

    public function getTotalPiutang()
    {
        $this->db->query("SELECT COALESCE(SUM(jumlah_piutang), 0) AS total FROM saldo_awal_piutang");
        return floatval($this->db->single()['total'] ?? 0);
    }

    /* =========================================================================
     * 3. SALDO AWAL UTANG PER SUPPLIER (BUKU PEMBANTU UTANG)
     * ========================================================================= */
    public function getAllSaldoAwalUtang()
    {
        $this->db->query("SELECT sau.*, s.no_telp, s.alamat 
                          FROM saldo_awal_utang sau 
                          LEFT JOIN supplier s ON sau.id_supplier = s.id_supplier 
                          ORDER BY sau.tgl_faktur ASC, sau.id ASC");
        return $this->db->resultSet();
    }

    public function getSaldoAwalUtangById($id)
    {
        $this->db->query("SELECT * FROM saldo_awal_utang WHERE id = :id LIMIT 1");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function simpanSaldoAwalUtang($data)
    {
        $id           = isset($data['id']) ? intval($data['id']) : 0;
        $id_supplier  = !empty($data['id_supplier']) ? intval($data['id_supplier']) : null;
        $nama_supplier = trim($data['nama_supplier'] ?? '');
        $no_faktur    = trim($data['no_faktur'] ?? '');
        $tgl_faktur   = !empty($data['tgl_faktur']) ? trim($data['tgl_faktur']) : date('Y-m-d');
        $jatuh_tempo  = !empty($data['jatuh_tempo']) ? trim($data['jatuh_tempo']) : null;
        $jumlah_utang = floatval(preg_replace('/[^0-9]/', '', $data['jumlah_utang'] ?? '0'));
        $keterangan   = trim($data['keterangan'] ?? '');

        // Jika pilih dari master supplier, lengkapi nama jika kosong
        if ($id_supplier > 0 && empty($nama_supplier)) {
            $this->db->query("SELECT nama_supplier FROM supplier WHERE id_supplier = :id LIMIT 1");
            $this->db->bind('id', $id_supplier);
            $sup = $this->db->single();
            if ($sup) {
                $nama_supplier = $sup['nama_supplier'];
            }
        }

        // Sinkronkan ke master supplier jika nama diisi tapi id_supplier belum ada
        if (!empty($nama_supplier)) {
            $this->db->query("SELECT id_supplier FROM supplier WHERE nama_supplier = :nama COLLATE utf8mb4_general_ci LIMIT 1");
            $this->db->bind('nama', $nama_supplier);
            $existingSup = $this->db->single();
            if ($existingSup) {
                $id_supplier = $existingSup['id_supplier'];
            } else {
                $this->db->query("INSERT INTO supplier (nama_supplier, no_telp) VALUES (:nama, '')");
                $this->db->bind('nama', $nama_supplier);
                $this->db->execute();
                $id_supplier = $this->db->lastInsertId();
            }
        }

        if (empty($nama_supplier) || empty($no_faktur)) {
            return ['status' => false, 'message' => 'Nama supplier dan nomor faktur wajib diisi.'];
        }

        if ($id > 0) {
            $sql = "UPDATE saldo_awal_utang 
                    SET id_supplier = :id_sup, nama_supplier = :nama, no_faktur = :faktur, 
                        tgl_faktur = :tgl, jatuh_tempo = :jt, jumlah_utang = :jml, keterangan = :ket 
                    WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind('id', $id);
        } else {
            $sql = "INSERT INTO saldo_awal_utang (id_supplier, nama_supplier, no_faktur, tgl_faktur, jatuh_tempo, jumlah_utang, keterangan) 
                    VALUES (:id_sup, :nama, :faktur, :tgl, :jt, :jml, :ket)";
            $this->db->query($sql);
        }

        $this->db->bind('id_sup', $id_supplier);
        $this->db->bind('nama', $nama_supplier);
        $this->db->bind('faktur', $no_faktur);
        $this->db->bind('tgl', $tgl_faktur);
        $this->db->bind('jt', $jatuh_tempo);
        $this->db->bind('jml', $jumlah_utang);
        $this->db->bind('ket', $keterangan);

        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Saldo awal utang supplier berhasil disimpan & disinkronkan ke COA!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()];
        }
    }

    public function hapusSaldoAwalUtang($id)
    {
        $this->db->query("DELETE FROM saldo_awal_utang WHERE id = :id");
        $this->db->bind('id', $id);
        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Data saldo awal utang berhasil dihapus.'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()];
        }
    }

    public function getTotalUtang()
    {
        $this->db->query("SELECT COALESCE(SUM(jumlah_utang), 0) AS total FROM saldo_awal_utang");
        return floatval($this->db->single()['total'] ?? 0);
    }

    /* =========================================================================
     * 4. SINKRONISASI BUKU PEMBANTU DENGAN COA (BUKU BESAR UMUM)
     * ========================================================================= */
    public function sinkronkanKeCoa()
    {
        $totBarang  = $this->getTotalNilaiBarang();
        $totPiutang = $this->getTotalPiutang();
        $totUtang   = $this->getTotalUtang();

        // 1. Update Akun 104 (Persediaan Barang Dagang)
        $this->db->query("UPDATE coa SET saldo_awal = :val WHERE kode_akun = '104'");
        $this->db->bind('val', $totBarang);
        $this->db->execute();

        // 2. Update Akun 103 (Piutang Dagang)
        $this->db->query("UPDATE coa SET saldo_awal = :val WHERE kode_akun = '103'");
        $this->db->bind('val', $totPiutang);
        $this->db->execute();

        // 3. Update Akun 201 (Utang Dagang)
        $this->db->query("UPDATE coa SET saldo_awal = :val WHERE kode_akun = '201'");
        $this->db->bind('val', $totUtang);
        $this->db->execute();

        return [
            'status'         => true,
            'total_barang'   => $totBarang,
            'total_piutang'  => $totPiutang,
            'total_utang'    => $totUtang,
            'message'        => 'Sinkronisasi berhasil! Saldo akun 104, 103, dan 201 di COA telah disesuaikan dengan rincian buku pembantu.'
        ];
    }

    /**
     * Mengecek perbandingan nilai rincian pembantu vs saldo_awal di tabel COA
     */
    public function getStatusSinkronisasi()
    {
        $totBarang  = $this->getTotalNilaiBarang();
        $totPiutang = $this->getTotalPiutang();
        $totUtang   = $this->getTotalUtang();

        $this->db->query("SELECT kode_akun, saldo_awal FROM coa WHERE kode_akun IN ('103', '104', '201')");
        $coaList = $this->db->resultSet();
        $coaMap = [];
        foreach ($coaList as $c) {
            $coaMap[$c['kode_akun']] = floatval($c['saldo_awal']);
        }

        $coaBarang  = $coaMap['104'] ?? 0;
        $coaPiutang = $coaMap['103'] ?? 0;
        $coaUtang   = $coaMap['201'] ?? 0;

        return [
            'barang' => [
                'rincian' => $totBarang,
                'coa'     => $coaBarang,
                'selisih' => abs($totBarang - $coaBarang),
                'sinkron' => abs($totBarang - $coaBarang) < 0.01
            ],
            'piutang' => [
                'rincian' => $totPiutang,
                'coa'     => $coaPiutang,
                'selisih' => abs($totPiutang - $coaPiutang),
                'sinkron' => abs($totPiutang - $coaPiutang) < 0.01
            ],
            'utang' => [
                'rincian' => $totUtang,
                'coa'     => $coaUtang,
                'selisih' => abs($totUtang - $coaUtang),
                'sinkron' => abs($totUtang - $coaUtang) < 0.01
            ],
            'semua_sinkron' => (abs($totBarang - $coaBarang) < 0.01 && abs($totPiutang - $coaPiutang) < 0.01 && abs($totUtang - $coaUtang) < 0.01)
        ];
    }
}
