<?php

class Dashboard_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // 1. Ambil Omset & Laba Hari Ini
    public function getStatistikHariIni()
    {
        $hari_ini = date('Y-m-d');
        $query = "SELECT 
                    IFNULL(SUM(dp.subtotal), 0) AS omset_hari_ini,
                    IFNULL(SUM(dp.subtotal - (dp.jumlah * IF(dp.harga_beli > 0, dp.harga_beli, b.harga_beli))), 0) AS laba_hari_ini,
                    COUNT(DISTINCT p.id_penjualan) AS total_transaksi,
                    IFNULL(SUM(dp.jumlah), 0) AS total_item_hari_ini
                  FROM penjualan p
                  JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE DATE(p.tanggal) = :hari_ini";

        $this->db->query($query);
        $this->db->bind('hari_ini', $hari_ini);
        return $this->db->single();
    }

    // Ambil Total Hutang Supplier (Berdasarkan tabel penerimaan & saldo awal utang)
    public function getTotalHutang()
    {
        $query = "SELECT 
                    (
                      (SELECT IFNULL(SUM(total_biaya - total_dibayar), 0) FROM penerimaan WHERE status_bayar != 'Lunas')
                      +
                      (SELECT IFNULL(SUM(jumlah_utang - total_dibayar), 0) FROM saldo_awal_utang WHERE status_utang != 'Lunas')
                    ) AS sisa_hutang";

        $this->db->query($query);
        $res = $this->db->single();
        return floatval($res['sisa_hutang']);
    }

    // 3. Ambil Barang yang Stoknya Tipis (misal <= 5 pcs)
    public function getStokTipis($limit = 5)
    {
        $query = "SELECT id_barang, nama_barang, stok 
                  FROM barang 
                  WHERE stok <= 5 
                  ORDER BY stok ASC 
                  LIMIT " . $limit;
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // 4. Data Grafik Tren Penjualan & Laba Bulanan (30 Hari Terakhir)
    public function getGrafikBulanan()
    {
        $query = "SELECT 
                    DATE(p.tanggal) AS tanggal,
                    DATE_FORMAT(p.tanggal, '%d/%m') AS label,
                    IFNULL(SUM(dp.subtotal), 0) AS omset,
                    IFNULL(SUM(dp.subtotal - (dp.jumlah * IF(dp.harga_beli > 0, dp.harga_beli, b.harga_beli))), 0) AS laba
                  FROM penjualan p
                  JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE DATE(p.tanggal) >= DATE_SUB(CURDATE(), INTERVAL 29 DAY)
                  GROUP BY DATE(p.tanggal), DATE_FORMAT(p.tanggal, '%d/%m')
                  ORDER BY DATE(p.tanggal) ASC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getGrafik1Bulan()
    {
        return $this->getGrafikBulanan();
    }

    // 4b. Data Grafik Tren Penjualan & Laba Tahunan (Per Bulan dalam 12 Bulan Terakhir)
    public function getGrafikTahunan()
    {
        $query = "SELECT 
                    DATE_FORMAT(p.tanggal, '%Y-%m') AS periode,
                    DATE_FORMAT(MIN(p.tanggal), '%b %Y') AS label,
                    IFNULL(SUM(dp.subtotal), 0) AS omset,
                    IFNULL(SUM(dp.subtotal - (dp.jumlah * IF(dp.harga_beli > 0, dp.harga_beli, b.harga_beli))), 0) AS laba
                  FROM penjualan p
                  JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE p.tanggal >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                  GROUP BY DATE_FORMAT(p.tanggal, '%Y-%m')
                  ORDER BY periode ASC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // 4c. Top Barang Paling Banyak Terjual Mingguan (7 Hari Terakhir)
    public function getTopBarangMingguan($limit = 5)
    {
        $query = "SELECT 
                    b.id_barang,
                    b.nama_barang,
                    IFNULL(SUM(dp.jumlah), 0) AS total_qty,
                    IFNULL(SUM(dp.subtotal), 0) AS total_nominal
                  FROM detail_penjualan dp
                  JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE DATE(p.tanggal) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                  GROUP BY b.id_barang, b.nama_barang
                  ORDER BY total_qty DESC
                  LIMIT " . intval($limit);
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // 4d. Top Barang Paling Banyak Terjual Bulanan (30 Hari Terakhir)
    public function getTopBarangBulanan($limit = 5)
    {
        $query = "SELECT 
                    b.id_barang,
                    b.nama_barang,
                    IFNULL(SUM(dp.jumlah), 0) AS total_qty,
                    IFNULL(SUM(dp.subtotal), 0) AS total_nominal
                  FROM detail_penjualan dp
                  JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE DATE(p.tanggal) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                  GROUP BY b.id_barang, b.nama_barang
                  ORDER BY total_qty DESC
                  LIMIT " . intval($limit);
        $this->db->query($query);
        return $this->db->resultSet();
    }

    // 5. Analisis Pertumbuhan Bisnis (Bulan Ini vs Bulan Lalu)
    public function getPertumbuhanBisnis()
    {
        // Data Bulan Ini
        $queryBulanIni = "SELECT 
                            IFNULL(SUM(dp.subtotal), 0) AS omset,
                            IFNULL(SUM(dp.subtotal - (dp.jumlah * IF(dp.harga_beli > 0, dp.harga_beli, b.harga_beli))), 0) AS laba
                          FROM penjualan p
                          JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                          JOIN barang b ON dp.id_barang = b.id_barang
                          WHERE MONTH(p.tanggal) = MONTH(CURDATE()) AND YEAR(p.tanggal) = YEAR(CURDATE())";
        $this->db->query($queryBulanIni);
        $dataBulanIni = $this->db->single();

        // Data Bulan Lalu
        $queryBulanLalu = "SELECT 
                            IFNULL(SUM(dp.subtotal), 0) AS omset,
                            IFNULL(SUM(dp.subtotal - (dp.jumlah * IF(dp.harga_beli > 0, dp.harga_beli, b.harga_beli))), 0) AS laba
                          FROM penjualan p
                          JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                          JOIN barang b ON dp.id_barang = b.id_barang
                          WHERE MONTH(p.tanggal) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) 
                            AND YEAR(p.tanggal) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))";
        $this->db->query($queryBulanLalu);
        $dataBulanLalu = $this->db->single();

        // Pertumbuhan Laba
        $pertumbuhanLaba = 0;
        if ($dataBulanLalu['laba'] > 0) {
            $pertumbuhanLaba = (($dataBulanIni['laba'] - $dataBulanLalu['laba']) / $dataBulanLalu['laba']) * 100;
        } else if ($dataBulanIni['laba'] > 0 || $dataBulanIni['laba'] < 0) {
            $pertumbuhanLaba = 100;
        }

        // Pertumbuhan Omset
        $pertumbuhanOmset = 0;
        if ($dataBulanLalu['omset'] > 0) {
            $pertumbuhanOmset = (($dataBulanIni['omset'] - $dataBulanLalu['omset']) / $dataBulanLalu['omset']) * 100;
        } else if ($dataBulanIni['omset'] > 0) {
            $pertumbuhanOmset = 100;
        }

        return [
            'bulan_ini' => [
                'omset' => floatval($dataBulanIni['omset']),
                'laba' => floatval($dataBulanIni['laba'])
            ],
            'bulan_lalu' => [
                'omset' => floatval($dataBulanLalu['omset']),
                'laba' => floatval($dataBulanLalu['laba'])
            ],
            'pertumbuhan' => [
                'omset' => round($pertumbuhanOmset, 1),
                'laba' => round($pertumbuhanLaba, 1)
            ]
        ];
    }

    // 6. Ambil Riwayat Transaksi Terakhir (untuk Dashboard Kasir & Admin)
    public function getTransaksiTerakhir($limit = 5)
    {
        $query = "SELECT p.id_penjualan, p.no_nota, p.tanggal, p.total_harga, p.metode_pembayaran,
                         GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ') as ringkasan_barang,
                         COUNT(dp.id_detail) as total_item,
                         (
                             SELECT pp.metode_bayar
                             FROM pembayaran_piutang pp
                             WHERE pp.id_penjualan = p.id_penjualan
                               AND (pp.keterangan LIKE '%Uang Muka%' OR pp.keterangan LIKE '%DP%')
                             ORDER BY pp.id_pembayaran ASC
                             LIMIT 1
                         ) AS metode_dp,
                         (
                             SELECT COALESCE(SUM(pp.jumlah_bayar), 0)
                             FROM pembayaran_piutang pp
                             WHERE pp.id_penjualan = p.id_penjualan
                               AND (pp.keterangan LIKE '%Uang Muka%' OR pp.keterangan LIKE '%DP%')
                         ) AS nominal_dp
                  FROM penjualan p
                  LEFT JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                  LEFT JOIN barang b ON dp.id_barang = b.id_barang
                  GROUP BY p.id_penjualan
                  ORDER BY p.tanggal DESC, p.id_penjualan DESC
                  LIMIT " . intval($limit);

        $this->db->query($query);
        return $this->db->resultSet();
    }

    // 7. Ambil Statistik Khusus Gudang & Logistik
    public function getStatistikGudang()
    {
        $this->db->query("SELECT COUNT(*) as total_jenis, 
                                 IFNULL(SUM(stok), 0) as total_fisik_stok, 
                                 SUM(IF(stok <= 0, 1, 0)) as total_stok_habis, 
                                 SUM(IF(stok > 0 AND stok <= 5, 1, 0)) as total_stok_kritis 
                          FROM barang");
        $statBarang = $this->db->single();

        $this->db->query("SELECT COUNT(*) as total_supplier FROM supplier");
        $statSupplier = $this->db->single();

        return [
            'total_jenis' => intval($statBarang['total_jenis'] ?? 0),
            'total_fisik_stok' => intval($statBarang['total_fisik_stok'] ?? 0),
            'total_stok_habis' => intval($statBarang['total_stok_habis'] ?? 0),
            'total_stok_kritis' => intval($statBarang['total_stok_kritis'] ?? 0),
            'total_supplier' => intval($statSupplier['total_supplier'] ?? 0),
        ];
    }

    // 8. Ambil Riwayat Penerimaan Barang Terakhir dari Supplier
    public function getPenerimaanTerakhir($limit = 6)
    {
        $query = "SELECT p.*,
                         (SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ') 
                          FROM detail_penerimaan dp 
                          JOIN barang b ON dp.id_barang = b.id_barang 
                          WHERE dp.id_penerimaan = p.id_penerimaan) as items_summary,
                         (SELECT COUNT(dp.id_detail) FROM detail_penerimaan dp WHERE dp.id_penerimaan = p.id_penerimaan) as total_item
                  FROM penerimaan p 
                  ORDER BY p.tanggal DESC, p.id_penerimaan DESC
                  LIMIT " . intval($limit);

        $this->db->query($query);
        return $this->db->resultSet();
    }
}