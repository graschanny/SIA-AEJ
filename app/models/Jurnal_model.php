<?php

class Jurnal_model {
    private $table = 'tabel_jurnal';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
        $this->checkAndCreateTable();
    }

    /**
     * Memastikan tabel tabel_jurnal sudah ada
     */
    private function checkAndCreateTable()
    {
        try {
            $this->db->query("CREATE TABLE IF NOT EXISTS " . $this->table . " (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();
        } catch (PDOException $e) {
            // Fail silently jika tabel sudah ada
        }
    }

    /**
     * Mengambil data jurnal umum dengan filter tanggal atau akun
     */
    public function getAllJurnal($startDate = null, $endDate = null, $kodeAkun = null)
    {
        $sql = "SELECT j.*, c.nama_akun, c.kelompok_akun, c.saldo_normal 
                FROM " . $this->table . " j
                LEFT JOIN coa c ON j.kode_akun = c.kode_akun
                WHERE 1=1";
        
        if (!empty($startDate)) {
            $sql .= " AND j.tgl_transaksi >= :start_date";
        }
        if (!empty($endDate)) {
            $sql .= " AND j.tgl_transaksi <= :end_date";
        }
        if (!empty($kodeAkun)) {
            $sql .= " AND j.kode_akun = :kode_akun";
        }

        $sql .= " ORDER BY j.tgl_transaksi DESC, j.no_bukti DESC, j.id_jurnal ASC";

        $this->db->query($sql);

        if (!empty($startDate)) {
            $this->db->bind('start_date', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->bind('end_date', $endDate);
        }
        if (!empty($kodeAkun)) {
            $this->db->bind('kode_akun', $kodeAkun);
        }

        return $this->db->resultSet();
    }

    /**
     * Mengambil entri jurnal berdasarkan nomor bukti
     */
    public function getJurnalByNoBukti($noBukti)
    {
        $sql = "SELECT j.*, c.nama_akun, c.kelompok_akun 
                FROM " . $this->table . " j
                LEFT JOIN coa c ON j.kode_akun = c.kode_akun
                WHERE j.no_bukti = :no_bukti
                ORDER BY j.id_jurnal ASC";
        $this->db->query($sql);
        $this->db->bind('no_bukti', trim($noBukti));
        return $this->db->resultSet();
    }

    /**
     * Mencatat multi-entri jurnal untuk satu nomor bukti transaksi
     * @param string $noBukti Nomor bukti/faktur
     * @param string $tglTransaksi Format Y-m-d
     * @param array $entries Array baris jurnal [['kode_akun'=>'101', 'debet'=>10000, 'kredit'=>0, 'keterangan'=>'...'], ...]
     * @param string|null $keteranganDefault Keterangan jika entri tidak memiliki keterangan
     * @return array [status => bool, message => string]
     */
    public function catatJurnal($noBukti, $tglTransaksi, array $entries, $keteranganDefault = '')
    {
        $noBukti = trim($noBukti);
        $tglTransaksi = !empty($tglTransaksi) ? trim($tglTransaksi) : date('Y-m-d');

        if (empty($noBukti)) {
            return ['status' => false, 'message' => 'Nomor bukti transaksi wajib diisi.'];
        }

        if (empty($entries)) {
            return ['status' => false, 'message' => 'Entri baris jurnal tidak boleh kosong.'];
        }

        // 1. Validasi keseimbangan (Balance Check: Total Debet == Total Kredit)
        $totalDebet = 0;
        $totalKredit = 0;

        foreach ($entries as $e) {
            $d = isset($e['debet']) ? floatval($e['debet']) : 0;
            $k = isset($e['kredit']) ? floatval($e['kredit']) : 0;
            $totalDebet += $d;
            $totalKredit += $k;
        }

        // Batas toleransi floating point
        if (abs($totalDebet - $totalKredit) > 0.01) {
            return [
                'status' => false,
                'message' => 'Jurnal tidak seimbang (Unbalanced)! Total Debet (Rp ' . number_format($totalDebet, 2) . ') tidak sama dengan Total Kredit (Rp ' . number_format($totalKredit, 2) . ').'
            ];
        }

        try {
            // Hapus entri lama jika nomor bukti ini sebelumnya pernah diposting (mencegah duplikasi data saat edit/re-posting)
            $this->hapusJurnalByNoBukti($noBukti);

            // Masukkan setiap baris entri
            foreach ($entries as $entry) {
                $kodeAkun = trim($entry['kode_akun']);
                $debet = isset($entry['debet']) ? floatval($entry['debet']) : 0;
                $kredit = isset($entry['kredit']) ? floatval($entry['kredit']) : 0;
                $ket = !empty($entry['keterangan']) ? trim($entry['keterangan']) : $keteranganDefault;

                // Lewati baris jika debet dan kredit nol
                if ($debet == 0 && $kredit == 0) {
                    continue;
                }

                $query = "INSERT INTO " . $this->table . " 
                          (no_bukti, tgl_transaksi, kode_akun, keterangan, debet, kredit)
                          VALUES (:no_bukti, :tgl_transaksi, :kode_akun, :keterangan, :debet, :kredit)";
                $this->db->query($query);
                $this->db->bind('no_bukti', $noBukti);
                $this->db->bind('tgl_transaksi', $tglTransaksi);
                $this->db->bind('kode_akun', $kodeAkun);
                $this->db->bind('keterangan', $ket);
                $this->db->bind('debet', $debet);
                $this->db->bind('kredit', $kredit);
                $this->db->execute();
            }

            return [
                'status' => true,
                'message' => "Jurnal untuk nomor bukti {$noBukti} berhasil dicatat (Total: Rp " . number_format($totalDebet, 0, ',', '.') . ")."
            ];
        } catch (PDOException $e) {
            return [
                'status' => false,
                'message' => 'Gagal mencatat jurnal: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Hapus seluruh baris jurnal berdasarkan nomor bukti
     */
    public function hapusJurnalByNoBukti($noBukti)
    {
        $this->db->query("DELETE FROM " . $this->table . " WHERE no_bukti = :no_bukti");
        $this->db->bind('no_bukti', trim($noBukti));
        $this->db->execute();
        return $this->db->rowCount();
    }

    /**
     * Mengambil daftar no_bukti yang unik, dikelompokkan, dengan total debet & kredit
     * Untuk halaman index Jurnal Umum
     */
    public function getAllNoBukti($startDate = null, $endDate = null, $keyword = '', $tipe = '')
    {
        $sql = "SELECT 
                    no_bukti,
                    MIN(tgl_transaksi) AS tgl_transaksi,
                    MIN(tgl_posting)   AS tgl_posting,
                    COUNT(id_jurnal)   AS jumlah_baris,
                    SUM(debet)         AS total_debet,
                    SUM(kredit)        AS total_kredit,
                    GROUP_CONCAT(DISTINCT keterangan ORDER BY id_jurnal SEPARATOR ' | ') AS keterangan_gabung
                FROM " . $this->table . "
                WHERE 1=1";

        if (!empty($startDate)) {
            $sql .= " AND tgl_transaksi >= :start_date";
        }
        if (!empty($endDate)) {
            $sql .= " AND tgl_transaksi <= :end_date";
        }
        if (!empty($keyword)) {
            $sql .= " AND (no_bukti LIKE :keyword OR keterangan LIKE :keyword)";
        }
        if (!empty($tipe)) {
            switch ($tipe) {
                case 'penjualan':
                    $sql .= " AND no_bukti LIKE 'INV-%'";
                    break;
                case 'penerimaan':
                    $sql .= " AND (no_bukti LIKE 'RCV-%' OR (no_bukti NOT LIKE 'INV-%' AND no_bukti NOT LIKE 'BOP-%' AND no_bukti NOT LIKE 'PAY-%' AND no_bukti NOT LIKE 'ADJ-%'))";
                    break;
                case 'biaya':
                    $sql .= " AND no_bukti LIKE 'BOP-%'";
                    break;
                case 'pembayaran':
                    $sql .= " AND no_bukti LIKE 'PAY-%'";
                    break;
                case 'penyesuaian':
                    $sql .= " AND no_bukti LIKE 'ADJ-%'";
                    break;
            }
        }

        $sql .= " GROUP BY no_bukti ORDER BY tgl_transaksi DESC, tgl_posting DESC, no_bukti DESC";

        $this->db->query($sql);

        if (!empty($startDate)) {
            $this->db->bind('start_date', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->bind('end_date', $endDate);
        }
        if (!empty($keyword)) {
            $this->db->bind('keyword', '%' . $keyword . '%');
        }

        return $this->db->resultSet();
    }

    /**
     * Statistik ringkasan jurnal untuk stat cards
     */
    public function getTotalJurnal($startDate = null, $endDate = null, $keyword = '', $tipe = '')
    {
        $sql = "SELECT 
                    COUNT(DISTINCT no_bukti) AS total_transaksi,
                    COUNT(id_jurnal)         AS total_baris,
                    COALESCE(SUM(debet), 0)  AS grand_total_debet,
                    COALESCE(SUM(kredit), 0) AS grand_total_kredit
                FROM " . $this->table . "
                WHERE 1=1";

        if (!empty($startDate)) {
            $sql .= " AND tgl_transaksi >= :start_date";
        }
        if (!empty($endDate)) {
            $sql .= " AND tgl_transaksi <= :end_date";
        }
        if (!empty($keyword)) {
            $sql .= " AND (no_bukti LIKE :keyword OR keterangan LIKE :keyword)";
        }
        if (!empty($tipe)) {
            switch ($tipe) {
                case 'penjualan':
                    $sql .= " AND no_bukti LIKE 'INV-%'";
                    break;
                case 'penerimaan':
                    $sql .= " AND (no_bukti LIKE 'RCV-%' OR (no_bukti NOT LIKE 'INV-%' AND no_bukti NOT LIKE 'BOP-%' AND no_bukti NOT LIKE 'PAY-%' AND no_bukti NOT LIKE 'ADJ-%'))";
                    break;
                case 'biaya':
                    $sql .= " AND no_bukti LIKE 'BOP-%'";
                    break;
                case 'pembayaran':
                    $sql .= " AND no_bukti LIKE 'PAY-%'";
                    break;
                case 'penyesuaian':
                    $sql .= " AND no_bukti LIKE 'ADJ-%'";
                    break;
            }
        }

        $this->db->query($sql);

        if (!empty($startDate)) {
            $this->db->bind('start_date', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->bind('end_date', $endDate);
        }
        if (!empty($keyword)) {
            $this->db->bind('keyword', '%' . $keyword . '%');
        }

        return $this->db->single();
    }

    /**
     * Mengambil data Buku Besar untuk 1 akun spesifik
     * Menghitung Saldo Awal, Mutasi Debet/Kredit per transaksi, dan Running Balance
     */
    public function getBukuBesar($kodeAkun, $startDate = null, $endDate = null)
    {
        // 1. Ambil data COA
        $this->db->query("SELECT * FROM coa WHERE kode_akun = :kode LIMIT 1");
        $this->db->bind('kode', trim($kodeAkun));
        $coa = $this->db->single();

        if (!$coa) {
            return null;
        }

        $saldoNormal = $coa['saldo_normal']; // 'Debet' atau 'Kredit'
        $saldoAwalCoa = floatval($coa['saldo_awal'] ?? 0);

        // 2. Hitung Saldo Awal Periode (Saldo Awal COA + mutasi transaksi sebelum startDate)
        $saldoAwalPeriode = $saldoAwalCoa;
        if (!empty($startDate)) {
            $sqlLalu = "SELECT COALESCE(SUM(debet), 0) as tot_debet, COALESCE(SUM(kredit), 0) as tot_kredit 
                        FROM " . $this->table . " 
                        WHERE kode_akun = :kode AND tgl_transaksi < :start_date";
            $this->db->query($sqlLalu);
            $this->db->bind('kode', trim($kodeAkun));
            $this->db->bind('start_date', $startDate);
            $lalu = $this->db->single();

            $d_lalu = floatval($lalu['tot_debet']);
            $k_lalu = floatval($lalu['tot_kredit']);

            if ($saldoNormal === 'Debet') {
                $saldoAwalPeriode += ($d_lalu - $k_lalu);
            } else {
                $saldoAwalPeriode += ($k_lalu - $d_lalu);
            }
        }

        // 3. Ambil mutasi transaksi dalam periode
        $sqlMutasi = "SELECT j.* 
                      FROM " . $this->table . " j 
                      WHERE j.kode_akun = :kode";
        if (!empty($startDate)) {
            $sqlMutasi .= " AND j.tgl_transaksi >= :start_date";
        }
        if (!empty($endDate)) {
            $sqlMutasi .= " AND j.tgl_transaksi <= :end_date";
        }
        $sqlMutasi .= " ORDER BY j.tgl_transaksi ASC, j.id_jurnal ASC";

        $this->db->query($sqlMutasi);
        $this->db->bind('kode', trim($kodeAkun));
        if (!empty($startDate)) {
            $this->db->bind('start_date', $startDate);
        }
        if (!empty($endDate)) {
            $this->db->bind('end_date', $endDate);
        }
        $rows = $this->db->resultSet();

        // 4. Hitung Running Balance (Saldo Berjalan)
        $mutasi = [];
        $runningSaldo = $saldoAwalPeriode;
        $totalDebet = 0;
        $totalKredit = 0;

        foreach ($rows as $r) {
            $d = floatval($r['debet']);
            $k = floatval($r['kredit']);
            $totalDebet += $d;
            $totalKredit += $k;

            if ($saldoNormal === 'Debet') {
                $runningSaldo += ($d - $k);
            } else {
                $runningSaldo += ($k - $d);
            }

            $r['saldo'] = $runningSaldo;
            $mutasi[] = $r;
        }

        return [
            'coa'                 => $coa,
            'kode_akun'           => $coa['kode_akun'],
            'nama_akun'           => $coa['nama_akun'],
            'kelompok_akun'       => $coa['kelompok_akun'],
            'saldo_normal'        => $saldoNormal,
            'saldo_awal_periode'  => $saldoAwalPeriode,
            'mutasi'              => $mutasi,
            'total_debet'         => $totalDebet,
            'total_kredit'        => $totalKredit,
            'saldo_akhir'         => $runningSaldo,
            'jumlah_transaksi'    => count($mutasi)
        ];
    }

    /**
     * Mengambil data Buku Besar untuk SELURUH akun yang ada transaksi / saldo
     */
    public function getAllBukuBesar($startDate = null, $endDate = null)
    {
        $this->db->query("SELECT * FROM coa ORDER BY kode_akun ASC");
        $allCoa = $this->db->resultSet();

        $result = [];
        foreach ($allCoa as $c) {
            $bb = $this->getBukuBesar($c['kode_akun'], $startDate, $endDate);
            if ($bb && ($bb['jumlah_transaksi'] > 0 || abs($bb['saldo_awal_periode']) > 0 || abs($bb['saldo_akhir']) > 0)) {
                $result[] = $bb;
            }
        }
        return $result;
    }
}
