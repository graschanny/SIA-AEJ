<?php

class Pembayaran_model {
    private $table = 'pembayaran_supplier';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Ambil daftar penerimaan beserta sisa tagihannya (bisa difilter)
    public function getAllTagihan($keyword = '', $supplier = '', $status = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $query = "SELECT p.*, s.no_telp as no_telp_supplier,
                         (p.total_biaya - p.total_dibayar) AS sisa_tagihan,
                         DATEDIFF(p.jatuh_tempo, CURDATE()) AS sisa_hari_tempo
                  FROM penerimaan p
                  LEFT JOIN supplier s ON p.nama_supplier = s.nama_supplier
                  WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $query .= " AND (p.no_faktur LIKE :kw OR p.nama_supplier LIKE :kw OR p.keterangan LIKE :kw)";
            $params['kw'] = "%{$keyword}%";
        }

        if (!empty($supplier)) {
            $query .= " AND LOWER(TRIM(p.nama_supplier)) = LOWER(TRIM(:supplier))";
            $params['supplier'] = $supplier;
        }

        if (!empty($status)) {
            $query .= " AND p.status_bayar = :status";
            $params['status'] = $status;
        }

        if (!empty($tgl_mulai)) {
            $query .= " AND DATE(p.tanggal) >= :tgl_mulai";
            $params['tgl_mulai'] = $tgl_mulai;
        }

        if (!empty($tgl_selesai)) {
            $query .= " AND DATE(p.tanggal) <= :tgl_selesai";
            $params['tgl_selesai'] = $tgl_selesai;
        }

        $query .= " ORDER BY p.id_penerimaan DESC";
        $this->db->query($query);
        foreach ($params as $k => $v) {
            $this->db->bind($k, $v);
        }
        return $this->db->resultSet();
    }

    // Ambil seluruh nama supplier unik dari penerimaan
    public function getDaftarSupplier()
    {
        $this->db->query("SELECT DISTINCT nama_supplier 
                          FROM penerimaan 
                          WHERE nama_supplier IS NOT NULL AND TRIM(nama_supplier) != '' 
                          ORDER BY nama_supplier ASC");
        return $this->db->resultSet();
    }

    // Ambil ringkasan KPI tagihan utang supplier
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
            $total_sisa    += floatval($r['sisa_tagihan']);
            if ($r['status_bayar'] !== 'Lunas') {
                $total_belum_lunas++;
            }
        }

        return [
            'total_tagihan'     => $total_tagihan,
            'total_dibayar'     => $total_dibayar,
            'total_sisa'        => $total_sisa,
            'total_belum_lunas' => $total_belum_lunas,
            'total_faktur'      => count($all)
        ];
    }

    // Ambil seluruh histori pembayaran / pengeluaran kas pelunasan ke supplier
    public function getAllRiwayatPembayaran($keyword = '', $supplier = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $query = "SELECT 
                    ps.id_pembayaran,
                    ps.id_penerimaan,
                    ps.tanggal_bayar,
                    ps.jumlah_bayar,
                    ps.metode_bayar,
                    ps.keterangan,
                    ps.bukti_bayar,
                    p.no_faktur,
                    p.tanggal AS tgl_faktur,
                    p.jatuh_tempo,
                    p.nama_supplier,
                    p.total_biaya,
                    SUM(ps.jumlah_bayar) OVER (
                        PARTITION BY ps.id_penerimaan 
                        ORDER BY ps.tanggal_bayar ASC, ps.id_pembayaran ASC
                    ) AS total_dibayar,
                    GREATEST(0, (p.total_biaya - SUM(ps.jumlah_bayar) OVER (
                        PARTITION BY ps.id_penerimaan 
                        ORDER BY ps.tanggal_bayar ASC, ps.id_pembayaran ASC
                    ))) AS sisa_tagihan,
                    CASE 
                        WHEN (p.total_biaya - SUM(ps.jumlah_bayar) OVER (
                            PARTITION BY ps.id_penerimaan 
                            ORDER BY ps.tanggal_bayar ASC, ps.id_pembayaran ASC
                        )) <= 0 THEN 'Lunas' 
                        ELSE 'Sebagian' 
                    END AS status_bayar,
                    s.no_telp AS no_telp_supplier
                  FROM " . $this->table . " ps
                  LEFT JOIN penerimaan p ON ps.id_penerimaan = p.id_penerimaan
                  LEFT JOIN supplier s ON p.nama_supplier = s.nama_supplier
                  WHERE 1=1";

        $params = [];

        if (!empty($keyword)) {
            $query .= " AND (p.no_faktur LIKE :kw OR p.nama_supplier LIKE :kw OR ps.keterangan LIKE :kw)";
            $params['kw'] = "%{$keyword}%";
        }

        if (!empty($supplier)) {
            $query .= " AND LOWER(TRIM(p.nama_supplier)) = LOWER(TRIM(:supplier))";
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
            'total_nominal'   => $total_nominal
        ];
    }

    // Ambil tagihan yang akan jatuh tempo dalam 14 hari atau sudah lewat (belum lunas)
    public function getJatuhTempoWarning()
    {
        $query = "SELECT p.*, s.no_telp as no_telp_supplier,
                         (p.total_biaya - p.total_dibayar) AS sisa_tagihan,
                         DATEDIFF(p.jatuh_tempo, CURDATE()) AS sisa_hari_tempo
                  FROM penerimaan p 
                  LEFT JOIN supplier s ON p.nama_supplier = s.nama_supplier
                  WHERE p.status_bayar != 'Lunas' 
                  AND p.jatuh_tempo IS NOT NULL 
                  AND DATEDIFF(p.jatuh_tempo, CURDATE()) <= 14
                  ORDER BY p.jatuh_tempo ASC, sisa_tagihan DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // Ambil riwayat pembayaran untuk 1 faktur tertentu
    public function getRiwayatByPenerimaan($id_penerimaan)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id_penerimaan = :id ORDER BY tanggal_bayar DESC";
        $this->db->query($query);
        $this->db->bind('id', $id_penerimaan);
        return $this->db->resultSet();
    }

    // Simpan pembayaran dan otomatis update status penerimaan
    public function simpanPembayaran($data, $namaFileBukti = null)
    {
        $jumlah_bayar = floatval(preg_replace('/[^0-9]/', '', $data['jumlah_bayar'] ?? '0'));
        if ($jumlah_bayar <= 0) {
            return 0;
        }

        // 1. Catat transaksi pembayaran baru
        $query = "INSERT INTO " . $this->table . " 
                  (id_penerimaan, tanggal_bayar, jumlah_bayar, metode_bayar, keterangan, bukti_bayar) 
                  VALUES (:id_penerimaan, :tanggal_bayar, :jumlah_bayar, :metode_bayar, :keterangan, :bukti_bayar)";
        
        $this->db->query($query);
        $this->db->bind('id_penerimaan', $data['id_penerimaan']);
        $this->db->bind('tanggal_bayar', $data['tanggal_bayar']);
        $this->db->bind('jumlah_bayar', $jumlah_bayar);
        $this->db->bind('metode_bayar', $data['metode_bayar']);
        $this->db->bind('keterangan', $data['keterangan']);
        $this->db->bind('bukti_bayar', $namaFileBukti);
        $this->db->execute();

        // 2. Hitung total yang sudah dibayar sampai saat ini untuk faktur tersebut
        $querySum = "SELECT SUM(jumlah_bayar) AS total FROM " . $this->table . " WHERE id_penerimaan = :id";
        $this->db->query($querySum);
        $this->db->bind('id', $data['id_penerimaan']);
        $result = $this->db->single();
        $total_dibayar = floatval($result['total']);

        // 3. Ambil total biaya asli dari faktur penerimaan
        $this->db->query("SELECT total_biaya FROM penerimaan WHERE id_penerimaan = :id");
        $this->db->bind('id', $data['id_penerimaan']);
        $penerimaan = $this->db->single();
        $total_biaya = floatval($penerimaan['total_biaya']);

        // 4. Tentukan status pembayaran secara logis
        if ($total_dibayar >= $total_biaya) {
            $status = 'Lunas';
        } elseif ($total_dibayar > 0) {
            $status = 'Sebagian';
        } else {
            $status = 'Belum Lunas';
        }

        // 5. Update tabel penerimaan
        $queryUpdate = "UPDATE penerimaan 
                        SET total_dibayar = :total_dibayar, 
                            status_bayar = :status_bayar 
                        WHERE id_penerimaan = :id_penerimaan";
        $this->db->query($queryUpdate);

        // Catat Jurnal Pelunasan Utang Dagang:
        // Debet: Utang Dagang (201)
        // Kredit: Kas (101) atau Bank (102)
        if ($jumlah_bayar > 0) {
            require_once __DIR__ . '/Jurnal_model.php';
            $jurnalModel = new Jurnal_model();
            $metodeBayar = strtolower($data['metode_bayar'] ?? 'transfer bank');
            $akunKredit = (strpos($metodeBayar, 'tunai') !== false || strpos($metodeBayar, 'cash') !== false) ? '101' : '102';
            $noFakturRef = !empty($penerimaan['no_faktur']) ? $penerimaan['no_faktur'] : ('FAK-' . $data['id_penerimaan']);
            $noBuktiBayar = 'PAY-' . $noFakturRef . '-' . date('ymdHis');
            $entriesBayar = [
                ['kode_akun' => '201', 'debet' => $jumlah_bayar, 'kredit' => 0, 'keterangan' => 'Pelunasan Utang ' . $noFakturRef . ' (' . ($penerimaan['nama_supplier'] ?? '') . ')'],
                ['kode_akun' => $akunKredit, 'debet' => 0, 'kredit' => $jumlah_bayar, 'keterangan' => 'Pembayaran ke ' . ($penerimaan['nama_supplier'] ?? 'Supplier') . ' via ' . ($data['metode_bayar'] ?? 'Bank')]
            ];
            $jurnalModel->catatJurnal($noBuktiBayar, $data['tanggal_bayar'], $entriesBayar, 'Pembayaran Tagihan Supplier ' . $noFakturRef);
        }
        $this->db->bind('total_dibayar', $total_dibayar);
        $this->db->bind('status_bayar', $status);
        $this->db->bind('id_penerimaan', $data['id_penerimaan']);
        $this->db->execute();

        return $this->db->rowCount();
    }
}