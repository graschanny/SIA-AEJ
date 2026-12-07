<?php

class Tutupkas_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Menghitung total penjualan khusus hari ini
    public function getTotalPenjualanHariIni()
    {
        $tanggal_hari_ini = date('Y-m-d');
        
        $query = "SELECT SUM(total_harga) as total_hari_ini 
                  FROM penjualan 
                  WHERE DATE(tanggal) = :tanggal_hari_ini";
        
        $this->db->query($query);
        $this->db->bind('tanggal_hari_ini', $tanggal_hari_ini);
        $hasil = $this->db->single();

        // Jika belum ada penjualan, kembalikan nilai 0
        return $hasil['total_hari_ini'] ?? 0;
    }

    // Fungsi untuk menyimpan data tutup kas ke database (hanya uang tunai laci)
    public function simpanTutupKas($data)
    {
        $tanggal_simpan = $data['tanggal_tutup'] ?? date('Y-m-d');
        $uang_fisik = intval(preg_replace('/[^0-9]/', '', (string) ($data['uang_fisik'] ?? '0')));

        // Hitung target kas laci aktual di server (Penjualan Tunai + DP Piutang Tunai)
        $rekap = $this->getRekapShiftByTanggal($tanggal_simpan);
        $total_sistem = intval($rekap['target_kas_laci'] ?? preg_replace('/[^0-9]/', '', (string) ($data['total_sistem'] ?? '0')));
        $selisih = $uang_fisik - $total_sistem;

        $query = "INSERT INTO tutup_kas (tanggal, total_sistem, uang_fisik, selisih, waktu_tutup) 
                  VALUES (:tanggal, :total_sistem, :uang_fisik, :selisih, :waktu_tutup)";
        
        $this->db->query($query);
        $this->db->bind('tanggal', $tanggal_simpan);
        $this->db->bind('total_sistem', $total_sistem);
        $this->db->bind('uang_fisik', $uang_fisik);
        $this->db->bind('selisih', $selisih);
        $this->db->bind('waktu_tutup', date('Y-m-d H:i:s'));

        $this->db->execute();
        
        return $this->db->rowCount();
    }

    /**
     * Ambil seluruh transaksi penjualan pada tanggal shift dan kelompokkan ke Tunai, QRIS, & Piutang
     */
    public function getRekapShiftByTanggal($tanggal = null)
    {
        $tanggal_target = ($tanggal != null) ? $tanggal : date('Y-m-d');

        $query = "SELECT 
                    p.id_penjualan,
                    p.no_nota,
                    p.tanggal,
                    p.total_harga,
                    p.metode_pembayaran,
                    p.nama_pelanggan,
                    p.no_telp,
                    p.total_dibayar,
                    p.status_piutang,
                    (
                        SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, ')') SEPARATOR ', ')
                        FROM detail_penjualan dp
                        JOIN barang b ON dp.id_barang = b.id_barang
                        WHERE dp.id_penjualan = p.id_penjualan
                    ) AS daftar_barang,
                    (
                        SELECT COALESCE(SUM(dp.jumlah), 0)
                        FROM detail_penjualan dp
                        WHERE dp.id_penjualan = p.id_penjualan
                    ) AS total_qty,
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
                  WHERE DATE(p.tanggal) = :tanggal_target
                  ORDER BY p.tanggal DESC, p.id_penjualan DESC";

        $this->db->query($query);
        $this->db->bind('tanggal_target', $tanggal_target);
        $rows = $this->db->resultSet();

        $tunai = [];
        $qris = [];
        $piutang = [];

        $total_tunai = 0;
        $qty_tunai = 0;

        $total_qris = 0;
        $qty_qris = 0;

        $total_piutang = 0;
        $total_dp_tunai = 0;
        $total_dp_qris = 0;
        $total_sisa_piutang = 0;
        $qty_piutang = 0;

        foreach ($rows as $row) {
            $m = strtolower(trim($row['metode_pembayaran'] ?? ''));
            $is_piutang = (strpos($m, 'piutang') !== false || strpos($m, 'kredit') !== false || strpos($m, 'tempo') !== false);
            $is_tunai = (!$is_piutang && (empty($m) || $m === 'tunai' || strpos($m, 'cash') !== false));

            $nominal = floatval($row['total_harga'] ?? 0);
            $qty = intval($row['total_qty'] ?? 0);

            if ($is_piutang) {
                $dp = floatval($row['nominal_dp'] ?? 0);
                $metodeDpRaw = strtolower(trim($row['metode_dp'] ?? ''));
                $isDpQris = ($dp > 0 && (strpos($metodeDpRaw, 'qris') !== false || strpos($metodeDpRaw, 'midtrans') !== false || strpos($metodeDpRaw, 'transfer') !== false));

                $row['dp_nominal'] = $dp;
                $row['dp_metode_label'] = $dp > 0 ? ($isDpQris ? 'QRIS' : 'Tunai') : 'Tanpa DP';
                $row['is_dp_qris'] = $isDpQris;
                $row['sisa_piutang_awal'] = max(0, $nominal - $dp);

                $piutang[] = $row;
                $total_piutang += $nominal;
                $qty_piutang += $qty;
                if ($dp > 0) {
                    if ($isDpQris) {
                        $total_dp_qris += $dp;
                    } else {
                        $total_dp_tunai += $dp;
                    }
                }
                $total_sisa_piutang += $row['sisa_piutang_awal'];
            } elseif ($is_tunai) {
                $tunai[] = $row;
                $total_tunai += $nominal;
                $qty_tunai += $qty;
            } else {
                $qris[] = $row;
                $total_qris += $nominal;
                $qty_qris += $qty;
            }
        }

        $target_kas_laci = $total_tunai + $total_dp_tunai;

        return [
            'tunai'              => $tunai,
            'qris'               => $qris,
            'piutang'            => $piutang,
            'total_tunai'        => $total_tunai,
            'qty_tunai'          => $qty_tunai,
            'total_qris'         => $total_qris,
            'qty_qris'           => $qty_qris,
            'total_piutang'      => $total_piutang,
            'total_dp_tunai'     => $total_dp_tunai,
            'total_dp_qris'      => $total_dp_qris,
            'total_sisa_piutang' => $total_sisa_piutang,
            'qty_piutang'        => $qty_piutang,
            'target_kas_laci'    => $target_kas_laci,
            'total_omset_shift'  => $total_tunai + $total_qris + $total_piutang,
            'total_qty_shift'    => $qty_tunai + $qty_qris + $qty_piutang,
        ];
    }

    // Mengambil semua riwayat tutup kas dari yang paling baru
    public function getAllRiwayat()
    {
        $query = "SELECT * FROM tutup_kas ORDER BY waktu_tutup DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getDetailPenjualanHariIni($tanggal = null)
    {
        $tanggal_target = ($tanggal != null) ? $tanggal : date('Y-m-d');
        
        // Kita gunakan DATE() dengan pembungkus konversi string untuk memastikan waktu jam-menit-detik terpotong sempurna
        $query = "SELECT p.no_nota, p.tanggal, b.nama_barang, dp.jumlah, 
                         b.harga_jual AS harga_normal, 
                         dp.harga_satuan AS harga_jual, 
                         dp.subtotal AS subtotal
                  FROM detail_penjualan dp
                  JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE DATE(p.tanggal) = :tanggal_target
                  ORDER BY p.tanggal DESC";
                  
        $this->db->query($query);
        $this->db->bind('tanggal_target', $tanggal_target);
        
        return $this->db->resultSet();
    }

    // Fungsi untuk mengambil riwayat tanggal tutup kas (dropdown shift)
    public function getRiwayatTanggalTutupKas()
    {
        // Mengambil daftar tanggal yang unik (tidak ganda) dari tabel penjualan
        $query = "SELECT DISTINCT DATE(tanggal) as tgl FROM penjualan WHERE tanggal IS NOT NULL AND tanggal > '1000-01-01' ORDER BY tgl DESC";
        $this->db->query($query);
        
        return $this->db->resultSet();
    }

    public function cekTutupKasByTanggal($tanggal)
    {
        // Asumsi nama tabel adalah 'tutup_kas' dan kolomnya 'tanggal' (sesuaikan jika berbeda)
        $this->db->query("SELECT * FROM tutup_kas WHERE DATE(tanggal) = :tanggal LIMIT 1");
        $this->db->bind('tanggal', $tanggal);
        return $this->db->single(); // Mengembalikan data jika sudah ada, atau false/null jika belum
    }
}