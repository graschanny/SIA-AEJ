<?php

class Laporan_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    /**
     * 1. Ambil Total Pendapatan Penjualan & Total HPP MURNI dari tabel_jurnal
     * - Pendapatan Penjualan: Akun 401 (Saldo normal Kredit => Kredit - Debet)
     * - HPP: Akun 501 (Saldo normal Debet => Debet - Kredit)
     */
    public function getPenjualanDanHPP($tgl_mulai, $tgl_selesai)
    {
        // 1. Total Pendapatan Penjualan Kotor (Akun 401)
        $queryOmset = "SELECT COALESCE(SUM(kredit) - SUM(debet), 0) AS total_pendapatan 
                       FROM tabel_jurnal 
                       WHERE kode_akun = '401' 
                         AND tgl_transaksi BETWEEN :tgl_mulai AND :tgl_selesai";
        $this->db->query($queryOmset);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $omset_kotor = floatval($this->db->single()['total_pendapatan'] ?? 0);

        // 2. Total Potongan / Diskon Penjualan (Akun 402 & 403 - Kontra Pendapatan)
        $queryPotongan = "SELECT COALESCE(SUM(debet) - SUM(kredit), 0) AS total_potongan 
                          FROM tabel_jurnal 
                          WHERE kode_akun IN ('402', '403') 
                            AND tgl_transaksi BETWEEN :tgl_mulai AND :tgl_selesai";
        $this->db->query($queryPotongan);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $potongan = floatval($this->db->single()['total_potongan'] ?? 0);

        // Pendapatan Bersih (Net Sales)
        $omset_bersih = $omset_kotor - $potongan;

        // 3. Total HPP (Akun 501)
        $queryHPP = "SELECT COALESCE(SUM(debet) - SUM(kredit), 0) AS total_hpp 
                     FROM tabel_jurnal 
                     WHERE kode_akun = '501' 
                       AND tgl_transaksi BETWEEN :tgl_mulai AND :tgl_selesai";
        $this->db->query($queryHPP);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $hpp = floatval($this->db->single()['total_hpp'] ?? 0);

        return [
            'total_pendapatan_kotor' => $omset_kotor,
            'potongan_penjualan' => $potongan,
            'total_pendapatan' => $omset_bersih,
            'total_hpp' => $hpp
        ];
    }

    /**
     * 2. Ambil Rincian Beban Operasional MURNI dari tabel_jurnal (Akun Kepala 6)
     */
    public function getBebanOperasional($tgl_mulai, $tgl_selesai)
    {
        $query = "SELECT j.kode_akun, c.nama_akun, 
                         COALESCE(SUM(j.debet) - SUM(j.kredit), 0) AS total
                  FROM tabel_jurnal j
                  JOIN coa c ON j.kode_akun = c.kode_akun
                  WHERE j.kode_akun LIKE '6%' 
                    AND j.tgl_transaksi BETWEEN :tgl_mulai AND :tgl_selesai
                  GROUP BY j.kode_akun, c.nama_akun
                  HAVING total > 0
                  ORDER BY j.kode_akun ASC";

        $this->db->query($query);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $this->db->bind('tgl_selesai', $tgl_selesai);
        return $this->db->resultSet();
    }

    /**
     * Fallback total nominal kerugian/beban operasional MURNI dari tabel_jurnal (Akun Kepala 6)
     */
    public function getKerugianStok($tgl_mulai, $tgl_selesai)
    {
        $query = "SELECT COALESCE(SUM(debet) - SUM(kredit), 0) AS total_beban 
                  FROM tabel_jurnal 
                  WHERE kode_akun LIKE '6%' 
                    AND tgl_transaksi BETWEEN :tgl_mulai AND :tgl_selesai";

        $this->db->query($query);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $res = $this->db->single();
        return floatval($res['total_beban'] ?? 0);
    }

    /**
     * 3. Ambil Rincian Item Terjual (Untuk Lampiran Audit di bawah Laporan)
     */
    public function getDetailItemTerjual($tgl_mulai, $tgl_selesai)
    {
        $query = "SELECT b.nama_barang, 
                         SUM(dp.jumlah) AS total_qty,
                         (SUM(dp.subtotal) / SUM(dp.jumlah)) AS avg_jual,
                         AVG(IF(dp.harga_beli > 0, dp.harga_beli, COALESCE(b.harga_beli, 0))) AS avg_hpp,
                         SUM(dp.subtotal) AS total_omset,
                         SUM(dp.subtotal - (dp.jumlah * IF(dp.harga_beli > 0, dp.harga_beli, COALESCE(b.harga_beli, 0)))) AS total_profit_item
                  FROM penjualan p
                  JOIN detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE DATE(p.tanggal) BETWEEN :tgl_mulai AND :tgl_selesai
                  GROUP BY dp.id_barang
                  ORDER BY total_profit_item DESC";

        $this->db->query($query);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $this->db->bind('tgl_selesai', $tgl_selesai);
        return $this->db->resultSet();
    }

    /**
     * Helper: Ambil saldo_awal dari tabel coa untuk kode akun tertentu
     */
    private function getCoaSaldoAwal($kode_akun)
    {
        $this->db->query("SELECT COALESCE(saldo_awal, 0) AS saldo_awal FROM coa WHERE kode_akun = :kode LIMIT 1");
        $this->db->bind('kode', $kode_akun);
        $res = $this->db->single();
        return floatval($res['saldo_awal'] ?? 0);
    }

    /**
     * 4. Modal Awal Bulan Berjalan: Ditarik otomatis dari coa.saldo_awal (Akun 301) + Akumulasi Laba Rugi s/d bulan lalu via tabel_jurnal
     */
    public function getModalAwal($tgl_mulai)
    {
        $modal_awal_inisial = $this->getCoaSaldoAwal('301');

        // Akumulasi Laba Rugi dari tabel_jurnal sebelum tgl_mulai:
        // Pendapatan Bersih (401 kredit - debet dikurangi Potongan 402/403) - HPP (501) - Beban (6xx)
        $query = "SELECT 
                    COALESCE(SUM(CASE 
                        WHEN kode_akun = '401' THEN kredit - debet 
                        WHEN kode_akun IN ('402', '403') THEN -(debet - kredit) 
                        ELSE 0 
                    END), 0) -
                    COALESCE(SUM(CASE WHEN kode_akun = '501' THEN debet - kredit ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN kode_akun LIKE '6%' THEN debet - kredit ELSE 0 END), 0) AS laba_lalu
                  FROM tabel_jurnal
                  WHERE tgl_transaksi < :tgl_mulai";
        $this->db->query($query);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $laba_lalu = floatval($this->db->single()['laba_lalu'] ?? 0);

        return $modal_awal_inisial + $laba_lalu;
    }

    /**
     * 4b. Menghitung Saldo Piutang Usaha (Pelanggan) dari coa.saldo_awal (103) + mutasi tabel_jurnal
     * Piutang = saldo_awal(103) + SUM(debet - kredit) s/d tgl_selesai
     */
    public function getPiutangUsaha($tgl_selesai)
    {
        $saldo_awal = $this->getCoaSaldoAwal('103');
        $this->db->query("SELECT COALESCE(SUM(debet) - SUM(kredit), 0) AS saldo_piutang 
                          FROM tabel_jurnal 
                          WHERE kode_akun = '103' AND tgl_transaksi <= :tgl_selesai");
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $mutasi = floatval($this->db->single()['saldo_piutang'] ?? 0);

        return max(0, $saldo_awal + $mutasi);
    }

    /**
     * 5. Arus Kas Berjalan (Running Balance) dari coa.saldo_awal + mutasi tabel_jurnal
     * - Akun 101: Kas di Laci (Tunai)
     * - Akun 102: Kas Bank / E-Wallet (QRIS)
     */
    public function getArusKas($tgl_mulai, $tgl_selesai)
    {
        $kas_laci_awal_inisial = $this->getCoaSaldoAwal('101');
        $kas_bank_awal_inisial = $this->getCoaSaldoAwal('102');

        // --- 1. SALDO AWAL (Arus kas s/d sebelum tgl_mulai via tabel_jurnal) ---
        // Kas Laci (101)
        $this->db->query("SELECT COALESCE(SUM(debet) - SUM(kredit), 0) AS mutasi 
                          FROM tabel_jurnal 
                          WHERE kode_akun = '101' AND tgl_transaksi < :m");
        $this->db->bind('m', $tgl_mulai);
        $mutasi_laci_lalu = floatval($this->db->single()['mutasi'] ?? 0);
        $saldo_awal_laci = $kas_laci_awal_inisial + $mutasi_laci_lalu;

        // Kas Bank (102)
        $this->db->query("SELECT COALESCE(SUM(debet) - SUM(kredit), 0) AS mutasi 
                          FROM tabel_jurnal 
                          WHERE kode_akun = '102' AND tgl_transaksi < :m");
        $this->db->bind('m', $tgl_mulai);
        $mutasi_bank_lalu = floatval($this->db->single()['mutasi'] ?? 0);
        $saldo_awal_bank = $kas_bank_awal_inisial + $mutasi_bank_lalu;

        // --- 2. ARUS KAS BULAN BERJALAN (tgl_mulai s/d tgl_selesai via tabel_jurnal) ---
        // Kas Laci (101)
        $this->db->query("SELECT COALESCE(SUM(debet), 0) AS masuk, COALESCE(SUM(kredit), 0) AS keluar 
                          FROM tabel_jurnal 
                          WHERE kode_akun = '101' AND tgl_transaksi BETWEEN :m AND :s");
        $this->db->bind('m', $tgl_mulai);
        $this->db->bind('s', $tgl_selesai);
        $resLaci = $this->db->single();
        $masuk_laci_ini = floatval($resLaci['masuk'] ?? 0);
        $keluar_laci_ini = floatval($resLaci['keluar'] ?? 0);

        // Kas Bank (102)
        $this->db->query("SELECT COALESCE(SUM(debet), 0) AS masuk, COALESCE(SUM(kredit), 0) AS keluar 
                          FROM tabel_jurnal 
                          WHERE kode_akun = '102' AND tgl_transaksi BETWEEN :m AND :s");
        $this->db->bind('m', $tgl_mulai);
        $this->db->bind('s', $tgl_selesai);
        $resBank = $this->db->single();
        $masuk_bank_ini = floatval($resBank['masuk'] ?? 0);
        $keluar_bank_ini = floatval($resBank['keluar'] ?? 0);

        // --- 3. SALDO AKHIR BULAN BERJALAN ---
        $saldo_akhir_laci = $saldo_awal_laci + $masuk_laci_ini - $keluar_laci_ini;
        $saldo_akhir_bank = $saldo_awal_bank + $masuk_bank_ini - $keluar_bank_ini;

        return [
            'laci' => [
                'saldo_awal' => $saldo_awal_laci,
                'masuk' => $masuk_laci_ini,
                'keluar' => $keluar_laci_ini,
                'saldo_akhir' => $saldo_akhir_laci
            ],
            'bank' => [
                'saldo_awal' => $saldo_awal_bank,
                'masuk' => $masuk_bank_ini,
                'keluar' => $keluar_bank_ini,
                'saldo_akhir' => $saldo_akhir_bank
            ],
            'total_kas' => $saldo_akhir_laci + $saldo_akhir_bank
        ];
    }

    /**
     * 6. Menghitung Nilai Aset Persediaan Barang dari coa.saldo_awal (Akun 104) + mutasi tabel_jurnal
     * Persediaan = saldo_awal(104) + SUM(debet - kredit) s/d tgl_selesai
     */
    public function getNilaiPersediaan($tgl_selesai)
    {
        $persediaan_awal = $this->getCoaSaldoAwal('104');

        $this->db->query("SELECT COALESCE(SUM(debet) - SUM(kredit), 0) AS mutasi_persediaan 
                          FROM tabel_jurnal 
                          WHERE kode_akun = '104' AND tgl_transaksi <= :tgl_selesai");
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $mutasi = floatval($this->db->single()['mutasi_persediaan'] ?? 0);

        return max(0, $persediaan_awal + $mutasi);
    }

    /**
     * 7. Menghitung Sisa Utang Usaha ke Supplier dari coa.saldo_awal (Akun 201) + mutasi tabel_jurnal
     * Utang Usaha (Normal Kredit) = saldo_awal(201) + SUM(kredit - debet) s/d tgl_selesai
     */
    public function getSisaUtangSupplier($tgl_selesai)
    {
        $saldo_awal = $this->getCoaSaldoAwal('201');
        $this->db->query("SELECT COALESCE(SUM(kredit) - SUM(debet), 0) AS saldo_utang 
                          FROM tabel_jurnal 
                          WHERE kode_akun = '201' AND tgl_transaksi <= :tgl_selesai");
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $mutasi = floatval($this->db->single()['saldo_utang'] ?? 0);

        return max(0, $saldo_awal + $mutasi);
    }

    /**
     * 8. Menghitung Saldo Kas Terakhir dari Penutupan Kas
     */
    public function getSaldoKas()
    {
        $query = "SELECT uang_fisik FROM tutup_kas ORDER BY tanggal DESC, waktu_tutup DESC LIMIT 1";
        $this->db->query($query);
        $res = $this->db->single();
        return $res['uang_fisik'] ?? 0;
    }

    /**
     * 9. Ambil rincian track record transaksi jurnal untuk modal audit / detail
     */
    public function getTrackRecordJurnal($kodeAkun, $tgl_mulai, $tgl_selesai)
    {
        $sql = "SELECT j.*, c.nama_akun, c.kelompok_akun, c.saldo_normal 
                FROM tabel_jurnal j
                JOIN coa c ON j.kode_akun = c.kode_akun
                WHERE j.tgl_transaksi BETWEEN :tgl_mulai AND :tgl_selesai";

        if (strpos($kodeAkun, '%') !== false) {
            $sql .= " AND j.kode_akun LIKE :kode";
        } else {
            $sql .= " AND j.kode_akun = :kode";
        }

        $sql .= " ORDER BY j.tgl_transaksi DESC, j.id_jurnal DESC";

        $this->db->query($sql);
        $this->db->bind('tgl_mulai', $tgl_mulai);
        $this->db->bind('tgl_selesai', $tgl_selesai);
        $this->db->bind('kode', $kodeAkun);

        return $this->db->resultSet();
    }

    /**
     * Helper: Ambil data konfigurasi dari tabel pengaturan
     */
    public function getPengaturan($kunci, $default = null)
    {
        try {
            $this->db->query("SELECT nilai FROM pengaturan WHERE kunci = :kunci LIMIT 1");
            $this->db->bind('kunci', $kunci);
            $res = $this->db->single();
            if ($res && isset($res['nilai'])) {
                return $res['nilai'];
            }
        } catch (Exception $e) {
            // Abaikan jika tabel belum tersedia
        }
        return $default;
    }
}
