<?php

class Pembayaran_model
{
    private $table = 'pembayaran_supplier';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Ambil daftar penerimaan & saldo awal utang beserta sisa tagihannya (bisa difilter)
    public function getAllTagihan($keyword = '', $supplier = '', $status = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $query = "SELECT * FROM (
                    -- 1. Utang dari Penerimaan Barang Masuk Supplier
                    SELECT 
                        p.id_penerimaan AS id_referensi,
                        p.id_penerimaan,
                        'penerimaan' AS sumber,
                        p.no_faktur,
                        p.tanggal,
                        p.jatuh_tempo,
                        p.nama_supplier,
                        s.no_telp AS no_telp_supplier,
                        p.total_biaya,
                        p.total_dibayar,
                        (p.total_biaya - p.total_dibayar) AS sisa_tagihan,
                        p.status_bayar,
                        p.keterangan,
                        (
                            SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ')
                            FROM detail_penerimaan dp
                            JOIN barang b ON dp.id_barang = b.id_barang
                            WHERE dp.id_penerimaan = p.id_penerimaan
                        ) AS barang_dibeli,
                        DATEDIFF(p.jatuh_tempo, CURDATE()) AS sisa_hari_tempo
                    FROM penerimaan p
                    LEFT JOIN supplier s ON p.nama_supplier = s.nama_supplier

                    UNION ALL

                    -- 2. Utang dari Saldo Awal Utang Supplier Lampau
                    SELECT 
                        sau.id AS id_referensi,
                        sau.id AS id_penerimaan,
                        'saldo_awal' AS sumber,
                        COALESCE(NULLIF(sau.no_faktur, ''), '-') AS no_faktur,
                        sau.tgl_faktur AS tanggal,
                        sau.jatuh_tempo,
                        sau.nama_supplier,
                        s.no_telp AS no_telp_supplier,
                        sau.jumlah_utang AS total_biaya,
                        sau.total_dibayar,
                        (sau.jumlah_utang - sau.total_dibayar) AS sisa_tagihan,
                        sau.status_utang AS status_bayar,
                        sau.keterangan,
                        COALESCE(NULLIF(sau.detail_barang, ''), NULLIF(sau.keterangan, ''), '-') AS barang_dibeli,
                        DATEDIFF(sau.jatuh_tempo, CURDATE()) AS sisa_hari_tempo
                    FROM saldo_awal_utang sau
                    LEFT JOIN supplier s ON sau.nama_supplier = s.nama_supplier
                ) AS tagihan
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $query .= " AND (tagihan.no_faktur LIKE :kw OR tagihan.nama_supplier LIKE :kw OR tagihan.keterangan LIKE :kw OR tagihan.barang_dibeli LIKE :kw)";
            $params['kw'] = "%{$keyword}%";
        }

        if (!empty($supplier)) {
            $query .= " AND LOWER(TRIM(tagihan.nama_supplier)) = LOWER(TRIM(:supplier))";
            $params['supplier'] = $supplier;
        }

        if (!empty($status)) {
            $query .= " AND tagihan.status_bayar = :status";
            $params['status'] = $status;
        }

        if (!empty($tgl_mulai)) {
            $query .= " AND DATE(tagihan.tanggal) >= :tgl_mulai";
            $params['tgl_mulai'] = $tgl_mulai;
        }

        if (!empty($tgl_selesai)) {
            $query .= " AND DATE(tagihan.tanggal) <= :tgl_selesai";
            $params['tgl_selesai'] = $tgl_selesai;
        }

        $query .= " ORDER BY tagihan.tanggal DESC, tagihan.id_referensi DESC";
        $this->db->query($query);
        foreach ($params as $k => $v) {
            $this->db->bind($k, $v);
        }
        return $this->db->resultSet();
    }

    // Ambil seluruh nama supplier unik dari penerimaan dan saldo awal utang
    public function getDaftarSupplier()
    {
        $this->db->query("SELECT DISTINCT nama_supplier FROM (
                            SELECT TRIM(nama_supplier) AS nama_supplier 
                            FROM penerimaan 
                            WHERE nama_supplier IS NOT NULL AND TRIM(nama_supplier) != ''
                            UNION
                            SELECT TRIM(nama_supplier) AS nama_supplier 
                            FROM saldo_awal_utang 
                            WHERE nama_supplier IS NOT NULL AND TRIM(nama_supplier) != ''
                          ) AS t 
                          ORDER BY nama_supplier ASC");
        return $this->db->resultSet();
    }

    // Ambil ringkasan KPI tagihan utang supplier (gabungan penerimaan & saldo awal utang)
    public function getSummaryTagihan()
    {
        $all = $this->getAllTagihan();
        $total_tagihan = 0;
        $total_dibayar = 0;
        $total_sisa = 0;
        $total_belum_lunas = 0;

        foreach ($all as $r) {
            $total_tagihan += floatval($r['total_biaya']);
            $total_dibayar += floatval($r['total_dibayar']);
            $total_sisa += floatval($r['sisa_tagihan']);
            if ($r['status_bayar'] !== 'Lunas') {
                $total_belum_lunas++;
            }
        }

        return [
            'total_tagihan' => $total_tagihan,
            'total_dibayar' => $total_dibayar,
            'total_sisa' => $total_sisa,
            'total_belum_lunas' => $total_belum_lunas,
            'total_faktur' => count($all)
        ];
    }

    // Ambil 1 data tagihan spesifik berdasarkan ID dan sumbernya
    public function getTagihanById($id, $sumber = 'penerimaan')
    {
        if ($sumber === 'saldo_awal') {
            $this->db->query("SELECT sau.id AS id_referensi, sau.id AS id_penerimaan, 'saldo_awal' AS sumber,
                                     COALESCE(NULLIF(sau.no_faktur, ''), '-') AS no_faktur, sau.tgl_faktur AS tanggal, sau.jatuh_tempo,
                                     sau.nama_supplier, s.no_telp AS no_telp_supplier,
                                     sau.jumlah_utang AS total_biaya, sau.total_dibayar,
                                     (sau.jumlah_utang - sau.total_dibayar) AS sisa_tagihan,
                                     sau.status_utang AS status_bayar, sau.keterangan,
                                     COALESCE(NULLIF(sau.detail_barang, ''), NULLIF(sau.keterangan, ''), '-') AS barang_dibeli
                              FROM saldo_awal_utang sau
                              LEFT JOIN supplier s ON sau.nama_supplier = s.nama_supplier
                              WHERE sau.id = :id LIMIT 1");
        } else {
            $this->db->query("SELECT p.id_penerimaan AS id_referensi, p.id_penerimaan, 'penerimaan' AS sumber,
                                     p.no_faktur, p.tanggal, p.jatuh_tempo,
                                     p.nama_supplier, s.no_telp AS no_telp_supplier,
                                     p.total_biaya, p.total_dibayar,
                                     (p.total_biaya - p.total_dibayar) AS sisa_tagihan,
                                     p.status_bayar, p.keterangan,
                                     (
                                         SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ')
                                         FROM detail_penerimaan dp
                                         JOIN barang b ON dp.id_barang = b.id_barang
                                         WHERE dp.id_penerimaan = p.id_penerimaan
                                     ) AS barang_dibeli
                              FROM penerimaan p
                              LEFT JOIN supplier s ON p.nama_supplier = s.nama_supplier
                              WHERE p.id_penerimaan = :id LIMIT 1");
        }
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // Ambil seluruh histori pembayaran / pengeluaran kas pelunasan ke supplier
    public function getAllRiwayatPembayaran($keyword = '', $supplier = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $query = "SELECT 
                    ps.id_pembayaran,
                    ps.id_penerimaan,
                    ps.id_saldo_awal_utang,
                    ps.tanggal_bayar,
                    ps.jumlah_bayar,
                    ps.metode_bayar,
                    ps.keterangan,
                    ps.bukti_bayar,
                    CASE 
                        WHEN ps.id_penerimaan IS NOT NULL THEN 'penerimaan'
                        ELSE 'saldo_awal'
                    END AS sumber,
                    COALESCE(NULLIF(p.no_faktur, ''), NULLIF(sau.no_faktur, ''), '-') AS no_faktur,
                    COALESCE(p.tanggal, sau.tgl_faktur) AS tgl_faktur,
                    COALESCE(p.jatuh_tempo, sau.jatuh_tempo) AS jatuh_tempo,
                    COALESCE(p.nama_supplier, sau.nama_supplier, 'Supplier') AS nama_supplier,
                    COALESCE(p.total_biaya, sau.jumlah_utang, 0) AS total_biaya,
                    COALESCE(
                        (SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ')
                         FROM detail_penerimaan dp JOIN barang b ON dp.id_barang = b.id_barang
                         WHERE dp.id_penerimaan = p.id_penerimaan),
                        NULLIF(sau.detail_barang, ''),
                        NULLIF(sau.keterangan, ''),
                        '-'
                    ) AS barang_dibeli,
                    SUM(ps.jumlah_bayar) OVER (
                        PARTITION BY COALESCE(ps.id_penerimaan, CONCAT('sa_', ps.id_saldo_awal_utang)) 
                        ORDER BY ps.tanggal_bayar ASC, ps.id_pembayaran ASC
                    ) AS total_dibayar,
                    GREATEST(0, (COALESCE(p.total_biaya, sau.jumlah_utang, 0) - SUM(ps.jumlah_bayar) OVER (
                        PARTITION BY COALESCE(ps.id_penerimaan, CONCAT('sa_', ps.id_saldo_awal_utang)) 
                        ORDER BY ps.tanggal_bayar ASC, ps.id_pembayaran ASC
                    ))) AS sisa_tagihan,
                    CASE 
                        WHEN (COALESCE(p.total_biaya, sau.jumlah_utang, 0) - SUM(ps.jumlah_bayar) OVER (
                            PARTITION BY COALESCE(ps.id_penerimaan, CONCAT('sa_', ps.id_saldo_awal_utang)) 
                            ORDER BY ps.tanggal_bayar ASC, ps.id_pembayaran ASC
                        )) <= 0 THEN 'Lunas' 
                        ELSE 'Sebagian' 
                    END AS status_bayar,
                    COALESCE(s_p.no_telp, s_sau.no_telp) AS no_telp_supplier
                  FROM " . $this->table . " ps
                  LEFT JOIN penerimaan p ON ps.id_penerimaan = p.id_penerimaan
                  LEFT JOIN supplier s_p ON p.nama_supplier = s_p.nama_supplier
                  LEFT JOIN saldo_awal_utang sau ON ps.id_saldo_awal_utang = sau.id
                  LEFT JOIN supplier s_sau ON sau.nama_supplier = s_sau.nama_supplier
                  WHERE 1=1";

        $params = [];

        if (!empty($keyword)) {
            $query .= " AND (COALESCE(p.no_faktur, sau.no_faktur, '') LIKE :kw 
                         OR COALESCE(p.nama_supplier, sau.nama_supplier, '') LIKE :kw 
                         OR ps.keterangan LIKE :kw 
                         OR COALESCE(sau.keterangan, '') LIKE :kw)";
            $params['kw'] = "%{$keyword}%";
        }

        if (!empty($supplier)) {
            $query .= " AND LOWER(TRIM(COALESCE(p.nama_supplier, sau.nama_supplier, ''))) = LOWER(TRIM(:supplier))";
            $params['supplier'] = $supplier;
        }

        if (!empty($tgl_mulai)) {
            $query .= " AND DATE(ps.tanggal_bayar) >= :tgl_mulai";
            $params['tgl_mulai'] = $tgl_mulai;
        }

        if (!empty($tgl_selesai)) {
            $query .= " AND DATE(ps.tanggal_bayar) <= :tgl_selesai";
            $params['tgl_selesai'] = $tgl_selesai;
        }

        $query .= " ORDER BY ps.tanggal_bayar DESC, ps.id_pembayaran DESC";

        $this->db->query($query);
        foreach ($params as $k => $v) {
            $this->db->bind($k, $v);
        }

        return $this->db->resultSet();
    }

    // Ringkasan KPI histori pembayaran supplier
    public function getSummaryRiwayat($keyword = '', $supplier = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $rows = $this->getAllRiwayatPembayaran($keyword, $supplier, $tgl_mulai, $tgl_selesai);
        $total_nominal = 0;
        foreach ($rows as $r) {
            $total_nominal += floatval($r['jumlah_bayar']);
        }
        return [
            'total_transaksi' => count($rows),
            'total_nominal' => $total_nominal
        ];
    }

    // Ambil tagihan yang akan jatuh tempo dalam 14 hari atau sudah lewat (belum lunas)
    public function getJatuhTempoWarning()
    {
        $all = $this->getAllTagihan();
        $warning = [];
        foreach ($all as $row) {
            if ($row['status_bayar'] !== 'Lunas' && !empty($row['jatuh_tempo']) && $row['sisa_hari_tempo'] <= 14) {
                $warning[] = $row;
            }
        }
        // Urutkan berdasarkan jatuh tempo ASC, lalu sisa tagihan DESC
        usort($warning, function ($a, $b) {
            if ($a['jatuh_tempo'] === $b['jatuh_tempo']) {
                return $b['sisa_tagihan'] <=> $a['sisa_tagihan'];
            }
            return strtotime($a['jatuh_tempo']) <=> strtotime($b['jatuh_tempo']);
        });
        return $warning;
    }

    // Ambil riwayat pembayaran untuk 1 faktur tertentu (penerimaan atau saldo awal utang)
    public function getRiwayatByPenerimaan($id, $sumber = 'penerimaan')
    {
        if ($sumber === 'saldo_awal') {
            $query = "SELECT * FROM " . $this->table . " WHERE id_saldo_awal_utang = :id ORDER BY tanggal_bayar DESC, id_pembayaran DESC";
        } else {
            $query = "SELECT * FROM " . $this->table . " WHERE id_penerimaan = :id ORDER BY tanggal_bayar DESC, id_pembayaran DESC";
        }
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    // Simpan pembayaran dan otomatis update status penerimaan / saldo_awal_utang
    public function simpanPembayaran($data, $namaFileBukti = null)
    {
        $id_referensi = intval($data['id_penerimaan'] ?? $data['id_referensi'] ?? 0);
        $sumber = trim($data['sumber'] ?? 'penerimaan');
        $tanggal_bayar = !empty($data['tanggal_bayar']) ? trim($data['tanggal_bayar']) : date('Y-m-d');
        $jumlah_bayar = floatval(preg_replace('/[^0-9]/', '', $data['jumlah_bayar'] ?? '0'));
        $metode_bayar = trim($data['metode_bayar'] ?? 'Transfer Bank');
        $keterangan = trim($data['keterangan'] ?? '');

        if ($id_referensi <= 0 || $jumlah_bayar <= 0) {
            return 0;
        }

        // 1. Ambil data tagihan sebelum update
        $tagihan = $this->getTagihanById($id_referensi, $sumber);
        if (!$tagihan) {
            $_SESSION['flash_pembayaran'] = ['type' => 'danger', 'message' => 'Data tagihan tidak ditemukan.'];
            return 0;
        }

        $sisa_tagihan_saat_ini = max(0, round(floatval($tagihan['total_biaya']) - floatval($tagihan['total_dibayar']), 2));
        if ($sisa_tagihan_saat_ini <= 0) {
            $_SESSION['flash_pembayaran'] = ['type' => 'danger', 'message' => 'Tagihan ini sudah lunas, tidak dapat menambah pembayaran lagi.'];
            return 0;
        }
        if ($jumlah_bayar > $sisa_tagihan_saat_ini) {
            $_SESSION['flash_pembayaran'] = [
                'type' => 'danger',
                'message' => 'Gagal menyimpan: Nominal pembayaran (Rp ' . number_format($jumlah_bayar, 0, ',', '.') . ') tidak boleh melebihi sisa tagihan (Rp ' . number_format($sisa_tagihan_saat_ini, 0, ',', '.') . ').'
            ];
            return 0;
        }

        // 2. Insert ke tabel pembayaran_supplier
        $query = "INSERT INTO " . $this->table . " 
                  (id_penerimaan, id_saldo_awal_utang, tanggal_bayar, jumlah_bayar, metode_bayar, keterangan, bukti_bayar) 
                  VALUES (:id_penerimaan, :id_saldo_awal, :tanggal_bayar, :jumlah_bayar, :metode_bayar, :keterangan, :bukti_bayar)";

        $this->db->query($query);
        $this->db->bind('id_penerimaan', ($sumber === 'penerimaan') ? $id_referensi : null);
        $this->db->bind('id_saldo_awal', ($sumber === 'saldo_awal') ? $id_referensi : null);
        $this->db->bind('tanggal_bayar', $tanggal_bayar);
        $this->db->bind('jumlah_bayar', $jumlah_bayar);
        $this->db->bind('metode_bayar', $metode_bayar);
        $this->db->bind('keterangan', $keterangan);
        $this->db->bind('bukti_bayar', $namaFileBukti);
        $this->db->execute();

        // 3. Hitung total yang sudah dibayar sampai saat ini untuk faktur tersebut
        if ($sumber === 'saldo_awal') {
            $querySum = "SELECT IFNULL(SUM(jumlah_bayar), 0) AS total FROM " . $this->table . " WHERE id_saldo_awal_utang = :id";
        } else {
            $querySum = "SELECT IFNULL(SUM(jumlah_bayar), 0) AS total FROM " . $this->table . " WHERE id_penerimaan = :id";
        }
        $this->db->query($querySum);
        $this->db->bind('id', $id_referensi);
        $result = $this->db->single();
        $total_dibayar = floatval($result['total'] ?? 0);
        $total_biaya = floatval($tagihan['total_biaya']);

        // 4. Tentukan status pembayaran secara logis
        if ($total_dibayar >= $total_biaya) {
            $status = 'Lunas';
        } elseif ($total_dibayar > 0) {
            $status = 'Sebagian';
        } else {
            $status = 'Belum Lunas';
        }

        // 5. Update tabel terkait (penerimaan atau saldo_awal_utang)
        if ($sumber === 'saldo_awal') {
            $queryUpdate = "UPDATE saldo_awal_utang 
                            SET total_dibayar = :total_dibayar, 
                                status_utang = :status_bayar 
                            WHERE id = :id";
            $this->db->query($queryUpdate);
            $this->db->bind('total_dibayar', $total_dibayar);
            $this->db->bind('status_bayar', $status);
            $this->db->bind('id', $id_referensi);
            $this->db->execute();
        } else {
            $queryUpdate = "UPDATE penerimaan 
                            SET total_dibayar = :total_dibayar, 
                                status_bayar = :status_bayar 
                            WHERE id_penerimaan = :id";
            $this->db->query($queryUpdate);
            $this->db->bind('total_dibayar', $total_dibayar);
            $this->db->bind('status_bayar', $status);
            $this->db->bind('id', $id_referensi);
            $this->db->execute();
        }

        // 6. Catat Jurnal Pelunasan Utang Dagang
        // Debet: Utang Dagang (201)
        // Kredit: Kas (101) atau Bank (102)
        if ($jumlah_bayar > 0) {
            require_once __DIR__ . '/Jurnal_model.php';
            $jurnalModel = new Jurnal_model();
            $metodeBayar = strtolower($metode_bayar);
            $akunKredit = (strpos($metodeBayar, 'tunai') !== false || strpos($metodeBayar, 'cash') !== false) ? '101' : '102';
            $noFakturRef = !empty($tagihan['no_faktur']) ? $tagihan['no_faktur'] : ('FAK-' . $id_referensi);
            $noBuktiBayar = 'PAY-' . $noFakturRef . '-' . date('ymdHis');
            $namaSupplier = $tagihan['nama_supplier'] ?? 'Supplier';
            $entriesBayar = [
                ['kode_akun' => '201', 'debet' => $jumlah_bayar, 'kredit' => 0, 'keterangan' => 'Pelunasan Utang ' . $noFakturRef . ' (' . $namaSupplier . ')'],
                ['kode_akun' => $akunKredit, 'debet' => 0, 'kredit' => $jumlah_bayar, 'keterangan' => 'Pembayaran ke ' . $namaSupplier . ' via ' . $metode_bayar]
            ];
            $jurnalModel->catatJurnal($noBuktiBayar, $tanggal_bayar, $entriesBayar, 'Pembayaran Tagihan Supplier ' . $noFakturRef);
        }

        $_SESSION['flash_pembayaran'] = [
            'type' => 'success',
            'message' => 'Pembayaran tagihan supplier sebesar Rp ' . number_format($jumlah_bayar, 0, ',', '.') . ' berhasil disimpan.'
        ];

        return 1;
    }
}
