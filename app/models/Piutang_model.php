<?php

class Piutang_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Mengambil seluruh daftar piutang gabungan dari Penjualan POS (Kredit) & Saldo Awal Piutang Konsumen
     */
    public function getAllPiutang($keyword = '', $status = '', $tgl_mulai = '', $tgl_selesai = '', $instansi = '')
    {
        $sql = "SELECT * FROM (
                    -- 1. Piutang dari Transaksi POS Kasir
                    SELECT 
                        p.id_penjualan AS id_referensi,
                        'penjualan' AS sumber,
                        p.no_nota AS no_faktur,
                        p.tanggal,
                        p.jatuh_tempo,
                        p.nama_pelanggan,
                        p.no_telp,
                        p.total_harga AS total_piutang,
                        p.total_dibayar,
                        GREATEST(0, (p.total_harga - p.total_dibayar)) AS sisa_piutang,
                        p.status_piutang,
                        p.keterangan_piutang AS keterangan,
                        (
                            SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ')
                            FROM detail_penjualan dp
                            JOIN barang b ON dp.id_barang = b.id_barang
                            WHERE dp.id_penjualan = p.id_penjualan
                        ) AS barang_dijual,
                        DATEDIFF(p.jatuh_tempo, CURDATE()) AS sisa_hari_tempo
                    FROM penjualan p
                    WHERE p.metode_pembayaran = 'Piutang'

                    UNION ALL

                    -- 2. Piutang dari Saldo Awal Konsumen Lampau
                    SELECT 
                        sap.id AS id_referensi,
                        'saldo_awal' AS sumber,
                        COALESCE(NULLIF(sap.no_faktur, ''), '-') AS no_faktur,
                        sap.tgl_faktur AS tanggal,
                        sap.jatuh_tempo,
                        sap.nama_konsumen AS nama_pelanggan,
                        sap.no_telp,
                        sap.jumlah_piutang AS total_piutang,
                        sap.total_dibayar,
                        GREATEST(0, (sap.jumlah_piutang - sap.total_dibayar)) AS sisa_piutang,
                        sap.status_piutang,
                        sap.keterangan,
                        COALESCE(NULLIF(sap.detail_barang, ''), NULLIF(sap.keterangan, ''), '-') AS barang_dijual,
                        DATEDIFF(sap.jatuh_tempo, CURDATE()) AS sisa_hari_tempo
                    FROM saldo_awal_piutang sap
                ) AS q
                WHERE 1=1";

        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (q.no_faktur LIKE :kw OR q.nama_pelanggan LIKE :kw OR q.no_telp LIKE :kw OR q.barang_dijual LIKE :kw)";
            $params['kw'] = "%{$keyword}%";
        }

        if (!empty($status)) {
            $sql .= " AND q.status_piutang = :status";
            $params['status'] = $status;
        }

        if (!empty($tgl_mulai)) {
            $sql .= " AND DATE(q.tanggal) >= :tgl_mulai";
            $params['tgl_mulai'] = $tgl_mulai;
        }

        if (!empty($tgl_selesai)) {
            $sql .= " AND DATE(q.tanggal) <= :tgl_selesai";
            $params['tgl_selesai'] = $tgl_selesai;
        }

        if (!empty($instansi)) {
            $sql .= " AND LOWER(TRIM(q.nama_pelanggan)) = LOWER(TRIM(:instansi))";
            $params['instansi'] = $instansi;
        }

        $sql .= " ORDER BY q.tanggal DESC, q.id_referensi DESC";

        $this->db->query($sql);
        foreach ($params as $key => $val) {
            $this->db->bind($key, $val);
        }

        return $this->db->resultSet();
    }

    /**
     * Mengambil daftar seluruh nama instansi / pelanggan unik yang memiliki transaksi piutang
     */
    public function getDaftarInstansi()
    {
        $sql = "SELECT DISTINCT nama_pelanggan FROM (
                    SELECT TRIM(nama_pelanggan) AS nama_pelanggan 
                    FROM penjualan 
                    WHERE metode_pembayaran = 'Piutang' AND nama_pelanggan IS NOT NULL AND TRIM(nama_pelanggan) != ''
                    UNION
                    SELECT TRIM(nama_konsumen) AS nama_pelanggan 
                    FROM saldo_awal_piutang 
                    WHERE nama_konsumen IS NOT NULL AND TRIM(nama_konsumen) != ''
                ) AS t 
                ORDER BY nama_pelanggan ASC";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    /**
     * Mengambil rincian barang yang dibeli untuk transaksi penjualan kasir POS
     */
    public function getDetailBarangPenjualan($id_penjualan)
    {
        $sql = "SELECT dp.*, b.nama_barang, b.kode_barang 
                FROM detail_penjualan dp 
                JOIN barang b ON dp.id_barang = b.id_barang 
                WHERE dp.id_penjualan = :id";
        $this->db->query($sql);
        $this->db->bind('id', $id_penjualan);
        return $this->db->resultSet();
    }

    /**
     * Mengambil ringkasan metrik statistik KPI piutang
     */
    public function getSummary()
    {
        $all = $this->getAllPiutang();
        $total_piutang = 0;
        $total_dibayar = 0;
        $total_sisa = 0;
        $total_belum_lunas = 0;

        foreach ($all as $row) {
            $total_piutang += floatval($row['total_piutang']);
            $total_dibayar += floatval($row['total_dibayar']);
            $total_sisa    += floatval($row['sisa_piutang']);
            if ($row['status_piutang'] !== 'Lunas') {
                $total_belum_lunas++;
            }
        }

        return [
            'total_piutang'     => $total_piutang,
            'total_dibayar'     => $total_dibayar,
            'total_sisa'        => $total_sisa,
            'total_belum_lunas' => $total_belum_lunas,
            'total_faktur'      => count($all)
        ];
    }

    /**
     * Ambil 1 data piutang spesifik berdasarkan ID dan sumbernya
     */
    public function getPiutangById($id, $sumber = 'penjualan')
    {
        if ($sumber === 'saldo_awal') {
            $this->db->query("SELECT id AS id_referensi, 'saldo_awal' AS sumber, COALESCE(NULLIF(no_faktur, ''), '-') AS no_faktur, tgl_faktur AS tanggal, jatuh_tempo, 
                                     nama_konsumen AS nama_pelanggan, no_telp, jumlah_piutang AS total_piutang, total_dibayar, 
                                     GREATEST(0, (jumlah_piutang - total_dibayar)) AS sisa_piutang, status_piutang, keterangan,
                                     COALESCE(NULLIF(detail_barang, ''), NULLIF(keterangan, ''), '-') AS barang_dijual
                              FROM saldo_awal_piutang WHERE id = :id LIMIT 1");
        } else {
            $this->db->query("SELECT id_penjualan AS id_referensi, 'penjualan' AS sumber, no_nota AS no_faktur, tanggal, jatuh_tempo, 
                                     nama_pelanggan, no_telp, total_harga AS total_piutang, total_dibayar, 
                                     GREATEST(0, (total_harga - total_dibayar)) AS sisa_piutang, status_piutang, keterangan_piutang AS keterangan,
                                     (SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ')
                                      FROM detail_penjualan dp JOIN barang b ON dp.id_barang = b.id_barang
                                      WHERE dp.id_penjualan = penjualan.id_penjualan) AS barang_dijual
                              FROM penjualan WHERE id_penjualan = :id LIMIT 1");
        }
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    /**
     * Ambil riwayat pembayaran / cicilan untuk 1 faktur tertentu
     */
    public function getRiwayatPembayaran($id, $sumber = 'penjualan')
    {
        if ($sumber === 'saldo_awal') {
            $this->db->query("SELECT * FROM pembayaran_piutang WHERE id_saldo_awal_piutang = :id ORDER BY tanggal_bayar DESC, id_pembayaran DESC");
        } else {
            $this->db->query("SELECT * FROM pembayaran_piutang WHERE id_penjualan = :id ORDER BY tanggal_bayar DESC, id_pembayaran DESC");
        }
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    /**
     * Simpan pembayaran / pelunasan piutang dan otomatis catat Jurnal Umum:
     * Debet: Kas (101) atau Bank (102)
     * Kredit: Piutang Dagang (103)
     */
    public function simpanPembayaran($data, $namaFileBukti = null)
    {
        $id_referensi  = intval($data['id_referensi'] ?? 0);
        $sumber        = trim($data['sumber'] ?? 'penjualan');
        $tanggal_bayar = !empty($data['tanggal_bayar']) ? trim($data['tanggal_bayar']) : date('Y-m-d');
        $jumlah_bayar  = floatval(preg_replace('/[^0-9]/', '', $data['jumlah_bayar'] ?? '0'));
        $metode_bayar  = trim($data['metode_bayar'] ?? 'Tunai / Cash');
        $keterangan    = trim($data['keterangan'] ?? '');

        if ($id_referensi <= 0 || $jumlah_bayar <= 0) {
            return 0;
        }

        // 1. Ambil data piutang sebelum update
        $piutang = $this->getPiutangById($id_referensi, $sumber);
        if (!$piutang) {
            $_SESSION['flash_piutang'] = ['type' => 'danger', 'message' => 'Data piutang tidak ditemukan.'];
            return 0;
        }

        $sisa_piutang_saat_ini = max(0, round(floatval($piutang['total_piutang']) - floatval($piutang['total_dibayar']), 2));
        if ($sisa_piutang_saat_ini <= 0) {
            $_SESSION['flash_piutang'] = ['type' => 'danger', 'message' => 'Tagihan piutang ini sudah lunas, tidak dapat menerima pembayaran lagi.'];
            return 0;
        }
        if ($jumlah_bayar > $sisa_piutang_saat_ini) {
            $_SESSION['flash_piutang'] = [
                'type' => 'danger',
                'message' => 'Gagal menyimpan: Nominal penerimaan (Rp ' . number_format($jumlah_bayar, 0, ',', '.') . ') tidak boleh melebihi sisa piutang (Rp ' . number_format($sisa_piutang_saat_ini, 0, ',', '.') . ').'
            ];
            return 0;
        }

        // 2. Insert ke tabel pembayaran_piutang
        $queryInsert = "INSERT INTO pembayaran_piutang 
                        (id_penjualan, id_saldo_awal_piutang, tanggal_bayar, jumlah_bayar, metode_bayar, keterangan, bukti_bayar) 
                        VALUES (:id_penjualan, :id_saldo_awal, :tanggal_bayar, :jumlah_bayar, :metode_bayar, :keterangan, :bukti_bayar)";
        $this->db->query($queryInsert);
        $this->db->bind('id_penjualan', ($sumber === 'penjualan') ? $id_referensi : null);
        $this->db->bind('id_saldo_awal', ($sumber === 'saldo_awal') ? $id_referensi : null);
        $this->db->bind('tanggal_bayar', $tanggal_bayar);
        $this->db->bind('jumlah_bayar', $jumlah_bayar);
        $this->db->bind('metode_bayar', $metode_bayar);
        $this->db->bind('keterangan', $keterangan);
        $this->db->bind('bukti_bayar', $namaFileBukti);
        $this->db->execute();

        // 3. Hitung total yang sudah dibayar sampai saat ini
        if ($sumber === 'saldo_awal') {
            $this->db->query("SELECT IFNULL(SUM(jumlah_bayar), 0) AS total FROM pembayaran_piutang WHERE id_saldo_awal_piutang = :id");
        } else {
            $this->db->query("SELECT IFNULL(SUM(jumlah_bayar), 0) AS total FROM pembayaran_piutang WHERE id_penjualan = :id");
        }
        $this->db->bind('id', $id_referensi);
        $resSum = $this->db->single();
        $total_dibayar = floatval($resSum['total'] ?? 0);
        $total_piutang = floatval($piutang['total_piutang']);

        // 4. Tentukan status pembayaran piutang
        if ($total_dibayar >= $total_piutang) {
            $status_piutang = 'Lunas';
        } elseif ($total_dibayar > 0) {
            $status_piutang = 'Sebagian';
        } else {
            $status_piutang = 'Belum Lunas';
        }

        // 5. Update tabel penjualan atau saldo_awal_piutang
        if ($sumber === 'saldo_awal') {
            $this->db->query("UPDATE saldo_awal_piutang 
                              SET total_dibayar = :tot, status_piutang = :status 
                              WHERE id = :id");
        } else {
            $this->db->query("UPDATE penjualan 
                              SET total_dibayar = :tot, status_piutang = :status 
                              WHERE id_penjualan = :id");
        }
        $this->db->bind('tot', $total_dibayar);
        $this->db->bind('status', $status_piutang);
        $this->db->bind('id', $id_referensi);
        $this->db->execute();

        // 6. Catat Jurnal Umum Otomatis:
        // Debet: Kas (101) atau Bank (102)
        // Kredit: Piutang Dagang (103)
        require_once __DIR__ . '/Jurnal_model.php';
        $jurnalModel = new Jurnal_model();

        $akunDebet = (stripos($metode_bayar, 'transfer') !== false || stripos($metode_bayar, 'bank') !== false || stripos($metode_bayar, 'qris') !== false) ? '102' : '101';
        $noBukti = 'RCV-' . date('YmdHis');
        $namaPelanggan = $piutang['nama_pelanggan'] ?: 'Pelanggan';
        $noFaktur = $piutang['no_faktur'] ?: '-';

        $entries = [
            [
                'kode_akun' => $akunDebet, // Kas / Bank
                'debet'     => $jumlah_bayar,
                'kredit'    => 0,
                'keterangan'=> 'Penerimaan Piutang ' . $noFaktur . ' (' . $namaPelanggan . ') via ' . $metode_bayar
            ],
            [
                'kode_akun' => '103', // Piutang Dagang
                'debet'     => 0,
                'kredit'    => $jumlah_bayar,
                'keterangan'=> 'Pelunasan Piutang ' . $noFaktur . ' (' . $namaPelanggan . ')'
            ]
        ];

        $jurnalModel->catatJurnal($noBukti, $tanggal_bayar, $entries, 'Pelunasan Piutang Konsumen ' . $noFaktur . ' - ' . $namaPelanggan);

        $_SESSION['flash_piutang'] = [
            'type' => 'success',
            'message' => 'Penerimaan cicilan piutang sebesar Rp ' . number_format($jumlah_bayar, 0, ',', '.') . ' berhasil disimpan.'
        ];

        return 1;
    }

    /**
     * Mengambil seluruh riwayat transaksi pembayaran / cicilan piutang dari semua pelanggan
     */
    public function getAllRiwayatPembayaran($keyword = '', $instansi = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $sql = "SELECT 
                    pp.id_pembayaran,
                    pp.id_penjualan,
                    pp.id_saldo_awal_piutang,
                    pp.tanggal_bayar,
                    pp.jumlah_bayar,
                    pp.metode_bayar,
                    pp.keterangan,
                    pp.bukti_bayar,
                    pp.created_at,
                    CASE 
                        WHEN pp.id_penjualan IS NOT NULL THEN 'penjualan'
                        ELSE 'saldo_awal'
                    END AS sumber,
                    COALESCE(NULLIF(pj.no_nota, ''), NULLIF(sap.no_faktur, ''), '-') AS no_faktur,
                    COALESCE(pj.nama_pelanggan, sap.nama_konsumen, 'Pelanggan Umum') AS nama_pelanggan,
                    COALESCE(pj.no_telp, sap.no_telp, '-') AS no_telp,
                    COALESCE(pj.total_harga, sap.jumlah_piutang, 0) AS total_piutang,
                    COALESCE(
                        (SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ')
                         FROM detail_penjualan dp JOIN barang b ON dp.id_barang = b.id_barang
                         WHERE dp.id_penjualan = pj.id_penjualan),
                        NULLIF(sap.detail_barang, ''),
                        NULLIF(sap.keterangan, ''),
                        '-'
                    ) AS barang_dijual,
                    SUM(pp.jumlah_bayar) OVER (
                        PARTITION BY COALESCE(pp.id_penjualan, CONCAT('sa_', pp.id_saldo_awal_piutang)) 
                        ORDER BY pp.tanggal_bayar ASC, pp.id_pembayaran ASC
                    ) AS total_dibayar,
                    GREATEST(0, (COALESCE(pj.total_harga, sap.jumlah_piutang, 0) - SUM(pp.jumlah_bayar) OVER (
                        PARTITION BY COALESCE(pp.id_penjualan, CONCAT('sa_', pp.id_saldo_awal_piutang)) 
                        ORDER BY pp.tanggal_bayar ASC, pp.id_pembayaran ASC
                    ))) AS sisa_piutang,
                    CASE 
                        WHEN (COALESCE(pj.total_harga, sap.jumlah_piutang, 0) - SUM(pp.jumlah_bayar) OVER (
                            PARTITION BY COALESCE(pp.id_penjualan, CONCAT('sa_', pp.id_saldo_awal_piutang)) 
                            ORDER BY pp.tanggal_bayar ASC, pp.id_pembayaran ASC
                        )) <= 0 THEN 'Lunas' 
                        ELSE 'Sebagian' 
                    END AS status_piutang
                FROM pembayaran_piutang pp
                LEFT JOIN penjualan pj ON pp.id_penjualan = pj.id_penjualan
                LEFT JOIN saldo_awal_piutang sap ON pp.id_saldo_awal_piutang = sap.id
                WHERE 1=1";

        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (COALESCE(pj.no_nota, sap.no_faktur, '') LIKE :kw 
                       OR COALESCE(pj.nama_pelanggan, sap.nama_konsumen, '') LIKE :kw 
                       OR COALESCE(pj.no_telp, sap.no_telp, '') LIKE :kw 
                       OR pp.keterangan LIKE :kw)";
            $params['kw'] = "%{$keyword}%";
        }

        if (!empty($instansi)) {
            $sql .= " AND LOWER(TRIM(COALESCE(pj.nama_pelanggan, sap.nama_konsumen, ''))) = LOWER(TRIM(:instansi))";
            $params['instansi'] = $instansi;
        }

        if (!empty($tgl_mulai)) {
            $sql .= " AND DATE(pp.tanggal_bayar) >= :tgl_mulai";
            $params['tgl_mulai'] = $tgl_mulai;
        }

        if (!empty($tgl_selesai)) {
            $sql .= " AND DATE(pp.tanggal_bayar) <= :tgl_selesai";
            $params['tgl_selesai'] = $tgl_selesai;
        }

        $sql .= " ORDER BY pp.tanggal_bayar DESC, pp.id_pembayaran DESC";

        $this->db->query($sql);
        foreach ($params as $k => $v) {
            $this->db->bind($k, $v);
        }

        return $this->db->resultSet();
    }

    /**
     * Ringkasan KPI histori riwayat penerimaan piutang
     */
    public function getSummaryRiwayat($keyword = '', $instansi = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $rows = $this->getAllRiwayatPembayaran($keyword, $instansi, $tgl_mulai, $tgl_selesai);
        $total_nominal = 0;
        foreach ($rows as $r) {
            $total_nominal += floatval($r['jumlah_bayar']);
        }
        return [
            'total_transaksi' => count($rows),
            'total_nominal'   => $total_nominal
        ];
    }
}
