<?php

class Penjualan_model
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function simpanTransaksi($total_harga, $keranjang, $metode_pembayaran = 'Tunai', $piutangData = [])
    {
        // 1. Generate Nomor Nota unik (Misal: INV-20260718143000)
        $no_nota = 'INV-' . date('YmdHis');
        $tanggal = date('Y-m-d H:i:s'); // Mengambil tanggal dan jam saat ini

        // Ekstrak data piutang jika ada
        $nama_pelanggan     = !empty($piutangData['nama_pelanggan']) ? trim($piutangData['nama_pelanggan']) : null;
        $no_telp            = !empty($piutangData['no_telp']) ? preg_replace('/[^0-9]/', '', trim($piutangData['no_telp'])) : null;
        $jatuh_tempo        = !empty($piutangData['jatuh_tempo']) ? trim($piutangData['jatuh_tempo']) : null;
        $uang_muka          = floatval($piutangData['uang_muka'] ?? 0);
        if ($uang_muka > $total_harga) $uang_muka = $total_harga;
        $metode_dp_raw      = trim($piutangData['metode_dp'] ?? 'Tunai');
        $is_dp_qris         = (stripos($metode_dp_raw, 'qris') !== false || stripos($metode_dp_raw, 'midtrans') !== false);
        $metode_dp_label    = $is_dp_qris ? 'QRIS' : 'Tunai';
        $metode_dp_bayar    = $is_dp_qris ? 'QRIS (Midtrans)' : 'Tunai / Cash';
        $keterangan_piutang = !empty($piutangData['keterangan_piutang']) ? trim($piutangData['keterangan_piutang']) : null;

        $status_piutang = 'Lunas';
        if ($metode_pembayaran === 'Piutang') {
            if ($uang_muka >= $total_harga) {
                $status_piutang = 'Lunas';
            } elseif ($uang_muka > 0) {
                $status_piutang = 'Sebagian';
            } else {
                $status_piutang = 'Belum Lunas';
            }
        }

        // 2. Insert ke tabel `penjualan` (termasuk kolom piutang jika ada)
        $queryPenjualan = "INSERT INTO penjualan (no_nota, tanggal, total_harga, metode_pembayaran, nama_pelanggan, no_telp, jatuh_tempo, total_dibayar, status_piutang, keterangan_piutang) 
                           VALUES (:no_nota, :tanggal, :total_harga, :metode_pembayaran, :nama_pelanggan, :no_telp, :jatuh_tempo, :total_dibayar, :status_piutang, :keterangan_piutang)";
        $this->db->query($queryPenjualan);
        $this->db->bind('no_nota', $no_nota);
        $this->db->bind('tanggal', $tanggal);
        $this->db->bind('total_harga', $total_harga);
        $this->db->bind('metode_pembayaran', $metode_pembayaran);
        $this->db->bind('nama_pelanggan', $nama_pelanggan);
        $this->db->bind('no_telp', $no_telp);
        $this->db->bind('jatuh_tempo', $jatuh_tempo);
        $this->db->bind('total_dibayar', $uang_muka);
        $this->db->bind('status_piutang', $status_piutang);
        $this->db->bind('keterangan_piutang', $keterangan_piutang);
        $this->db->execute();

        // 3. Ambil ID Penjualan yang baru saja dimasukkan (menggunakan nomor nota agar aman)
        $this->db->query("SELECT id_penjualan FROM penjualan WHERE no_nota = :no_nota");
        $this->db->bind('no_nota', $no_nota);
        $penjualan = $this->db->single();
        $id_penjualan = $penjualan['id_penjualan'];

        // Jika transaksi Piutang ada Uang Muka (DP), catat juga di tabel pembayaran_piutang
        if ($uang_muka > 0 && $metode_pembayaran === 'Piutang') {
            $ketDp = 'Uang Muka (DP) Penjualan via ' . $metode_dp_label;
            $this->db->query("INSERT INTO pembayaran_piutang (id_penjualan, tanggal_bayar, jumlah_bayar, metode_bayar, keterangan) 
                              VALUES (:id_penjualan, :tgl, :jml, :metode_bayar, :ket)");
            $this->db->bind('id_penjualan', $id_penjualan);
            $this->db->bind('tgl', date('Y-m-d'));
            $this->db->bind('jml', $uang_muka);
            $this->db->bind('metode_bayar', $metode_dp_bayar);
            $this->db->bind('ket', $ketDp);
            $this->db->execute();
        }

        // 4. Insert ke tabel `detail_penjualan` dan kurangi stok barang
        foreach ($keranjang as $item) {
            // Ambil harga beli saat ini dari tabel barang (untuk HPP yang akurat)
            $this->db->query("SELECT harga_beli FROM barang WHERE id_barang = :id_barang LIMIT 1");
            $this->db->bind('id_barang', $item['id_barang']);
            $barangRow = $this->db->single();
            $harga_beli_saat_ini = floatval($barangRow['harga_beli'] ?? 0);

            // Insert detail dengan menyimpan harga_beli & diskon per item
            $item_diskon = (int) ($item['diskon'] ?? 0);
            $queryDetail = "INSERT INTO detail_penjualan (id_penjualan, id_barang, harga_satuan, diskon, jumlah, subtotal, harga_beli) 
                            VALUES (:id_penjualan, :id_barang, :harga_satuan, :diskon, :jumlah, :subtotal, :harga_beli)";
            $this->db->query($queryDetail);
            $this->db->bind('id_penjualan', $id_penjualan);
            $this->db->bind('id_barang', $item['id_barang']);
            $this->db->bind('harga_satuan', $item['harga_asli'] ?? $item['harga_satuan']);
            $this->db->bind('diskon', $item_diskon);
            $this->db->bind('jumlah', $item['jumlah']);
            $this->db->bind('subtotal', $item['subtotal']);
            $this->db->bind('harga_beli', $harga_beli_saat_ini);
            $this->db->execute();

            // Kurangi stok barang
            $queryStok = "UPDATE barang SET stok = stok - :jumlah WHERE id_barang = :id_barang";
            $this->db->query($queryStok);
            $this->db->bind('jumlah', $item['jumlah']);
            $this->db->bind('id_barang', $item['id_barang']);
            $this->db->execute();
        }

        // 5. AUTO-JOURNAL PERPETUAL KE tabel_jurnal:
        // Baris 1: Kas / Bank / Piutang -> Debet (total harga jual riil)
        // Baris 2: Pendapatan Penjualan -> Kredit (total harga jual riil)
        // Baris 3..N: HPP (Debet) & Persediaan Barang (Kredit) per masing-masing item barang
        require_once __DIR__ . '/Jurnal_model.php';
        $jurnalModel = new Jurnal_model();

        // Ambil seluruh detail barang yang terjual
        $this->db->query("SELECT dp.*, b.nama_barang 
                          FROM detail_penjualan dp 
                          JOIN barang b ON dp.id_barang = b.id_barang 
                          WHERE dp.id_penjualan = :id 
                          ORDER BY dp.id_detail ASC");
        $this->db->bind('id', $id_penjualan);
        $detailItems = $this->db->resultSet();

        // Bangun ringkasan nama barang, hitung total harga jual bruto & total diskon
        $totalHargaBruto = 0;  // Harga jual sebelum diskon (harga_satuan * jumlah)
        $totalDiskon = 0;  // Total potongan penjualan dari seluruh item
        $totalJualSubtotal = 0; // Harga jual netto setelah diskon (subtotal)
        $itemSummaryParts = [];
        foreach ($detailItems as $itemRow) {
            $qty = intval($itemRow['jumlah']);
            $satuan = floatval($itemRow['harga_satuan']);
            $diskon = floatval($itemRow['diskon']) * $qty; // diskon per satuan × qty
            $sub = floatval($itemRow['subtotal']);

            $totalHargaBruto += $satuan * $qty;
            $totalDiskon += $diskon;
            $totalJualSubtotal += $sub;
            $itemSummaryParts[] = $itemRow['nama_barang'] . ' (' . $qty . 'x)';
        }
        $itemSummary = implode(', ', $itemSummaryParts);

        // nominal kas/bank = jumlah yang benar-benar diterima (netto)
        $nominalKas = ($total_harga > 0) ? floatval($total_harga) : $totalJualSubtotal;
        if ($nominalKas <= 0 && $totalJualSubtotal > 0) {
            $nominalKas = $totalJualSubtotal;
        }

        // Jika ada selisih antara bruto dan kas, berarti ada potongan penjualan
        // Pastikan nilai bruto = kas + diskon (toleransi floating point)
        if ($totalHargaBruto <= 0) {
            $totalHargaBruto = $nominalKas; // fallback: tidak ada diskon
            $totalDiskon = 0;
        }
        // Re-cek konsistensi: bruto = kas + diskon
        if (abs(($nominalKas + $totalDiskon) - $totalHargaBruto) > 1) {
            // Jika tidak konsisten, hitung ulang diskon dari selisih
            $totalDiskon = max(0, $totalHargaBruto - $nominalKas);
        }

        // Tentukan akun penerimaan (Kas '101', Bank '102', atau Piutang '103')
        $metodeLower = strtolower($metode_pembayaran);
        $isPiutang = (strpos($metodeLower, 'piutang') !== false || strpos($metodeLower, 'kredit') !== false || strpos($metodeLower, 'tempo') !== false);

        $tglTransaksi = date('Y-m-d', strtotime($tanggal));
        $labelKetPelanggan = !empty($nama_pelanggan) ? ' [' . $nama_pelanggan . ']' : '';

        $entriesJurnal = [];

        if ($isPiutang) {
            // Jika ada Uang Muka (DP), pecah jadi Debet Kas/Bank (101/102 sesuai metode DP) dan Debet Piutang Dagang (103)
            $sisaPiutang = max(0, $nominalKas - $uang_muka);
            if ($uang_muka > 0) {
                $akunDp = $is_dp_qris ? '102' : '101';
                $entriesJurnal[] = [
                    'kode_akun' => $akunDp, // Kas Tunai (101) atau Bank/QRIS (102)
                    'debet' => $uang_muka,
                    'kredit' => 0,
                    'keterangan' => 'DP Penjualan (' . $metode_dp_label . ') ' . $no_nota . $labelKetPelanggan
                ];
            }
            if ($sisaPiutang > 0) {
                $entriesJurnal[] = [
                    'kode_akun' => '103', // Piutang Dagang
                    'debet' => $sisaPiutang,
                    'kredit' => 0,
                    'keterangan' => 'Piutang Penjualan ' . $no_nota . $labelKetPelanggan . (!empty($itemSummary) ? ' - ' . $itemSummary : '')
                ];
            }
        } else {
            $akunKasBank = (strpos($metodeLower, 'midtrans') !== false || strpos($metodeLower, 'transfer') !== false || strpos($metodeLower, 'qris') !== false || strpos($metodeLower, 'bank') !== false) ? '102' : '101';
            $entriesJurnal[] = [
                'kode_akun' => $akunKasBank,
                'debet' => $nominalKas,
                'kredit' => 0,
                'keterangan' => 'Penjualan ' . $no_nota . (!empty($itemSummary) ? ' - ' . $itemSummary : '')
            ];
        }

        // Baris Potongan Penjualan (402): hanya jika ada diskon
        if ($totalDiskon > 0.01) {
            $entriesJurnal[] = [
                'kode_akun' => '402', // Potongan Penjualan
                'debet' => $totalDiskon,
                'kredit' => 0,
                'keterangan' => 'Potongan Penjualan ' . $no_nota . (!empty($itemSummary) ? ' - ' . $itemSummary : '')
            ];
        }

        // Baris Pendapatan Penjualan (401): Kredit BRUTO (sebelum potongan)
        $entriesJurnal[] = [
            'kode_akun' => '401', // Pendapatan Penjualan
            'debet' => 0,
            'kredit' => $totalHargaBruto,
            'keterangan' => 'Penjualan ' . $no_nota . (!empty($itemSummary) ? ' - ' . $itemSummary : '')
        ];

        // Baris HPP dan Persediaan: dibuat per masing-masing barang yang berbeda
        foreach ($detailItems as $it) {
            $qty = intval($it['jumlah']);
            $hrgBeli = floatval($it['harga_beli']);
            $hppItem = $qty * $hrgBeli;

            if ($hppItem > 0) {
                $formattedBeli = number_format($hrgBeli, 0, ',', '.');
                $entriesJurnal[] = [
                    'kode_akun' => '501', // HPP
                    'debet' => $hppItem,
                    'kredit' => 0,
                    'keterangan' => 'HPP ' . $it['nama_barang'] . " ({$qty} pcs @ Rp {$formattedBeli}) - " . $no_nota
                ];
                $entriesJurnal[] = [
                    'kode_akun' => '104', // Persediaan Barang Dagang
                    'debet' => 0,
                    'kredit' => $hppItem,
                    'keterangan' => 'Persediaan ' . $it['nama_barang'] . " ({$qty} pcs @ Rp {$formattedBeli}) - " . $no_nota
                ];
            }
        }

        $jurnalModel->catatJurnal($no_nota, $tglTransaksi, $entriesJurnal, 'Penjualan ' . $no_nota . (!empty($itemSummary) ? ' - ' . $itemSummary : ''));

        return $id_penjualan; // Mengembalikan ID untuk cetak struk nanti
    }

    // Mengambil data utama transaksi berdasarkan ID
    public function getPenjualanById($id)
    {
        $this->db->query("SELECT * FROM penjualan WHERE id_penjualan = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getInfoDpPenjualan($id_penjualan)
    {
        $this->db->query("SELECT metode_bayar, jumlah_bayar FROM pembayaran_piutang 
                          WHERE id_penjualan = :id AND (keterangan LIKE '%Uang Muka%' OR keterangan LIKE '%DP%') 
                          ORDER BY id_pembayaran ASC LIMIT 1");
        $this->db->bind('id', $id_penjualan);
        return $this->db->single();
    }

    // Mengambil detail barang apa saja yang ada di dalam transaksi tersebut
    public function getDetailPenjualan($id_penjualan)
    {
        // Melakukan JOIN ke tabel barang untuk mendapatkan nama barang
        $this->db->query("SELECT dp.*, b.nama_barang 
                          FROM detail_penjualan dp 
                          JOIN barang b ON dp.id_barang = b.id_barang 
                          WHERE dp.id_penjualan = :id");
        $this->db->bind('id', $id_penjualan);
        return $this->db->resultSet();
    }

    // Mengambil semua riwayat penjualan dengan filter keyword, rentang tanggal, dan metode pembayaran
    public function getAllPenjualan($keyword = '', $tgl_mulai = '', $tgl_selesai = '', $metode = '')
    {
        $query = "SELECT p.*, 
                         GROUP_CONCAT(CONCAT(b.nama_barang, ' x', dp.jumlah) SEPARATOR ', ') as daftar_barang,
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
                  LEFT JOIN barang b ON dp.id_barang = b.id_barang ";

        $conditions = [];
        $params = [];

        // Filter kata kunci (nama barang, no nota, atau pelanggan)
        if (!empty($keyword)) {
            $conditions[] = "(b.nama_barang LIKE :keyword OR p.no_nota LIKE :keyword OR p.nama_pelanggan LIKE :keyword)";
            $params['keyword'] = "%$keyword%";
        }

        // Filter rentang tanggal
        if (!empty($tgl_mulai)) {
            $conditions[] = "DATE(p.tanggal) >= :tgl_mulai";
            $params['tgl_mulai'] = $tgl_mulai;
        }

        if (!empty($tgl_selesai)) {
            $conditions[] = "DATE(p.tanggal) <= :tgl_selesai";
            $params['tgl_selesai'] = $tgl_selesai;
        }

        // Filter metode pembayaran (Cash/Tunai, QRIS/Midtrans, atau Piutang)
        if (!empty($metode)) {
            $m = strtolower(trim($metode));
            if ($m === 'cash' || $m === 'tunai') {
                $conditions[] = "(p.metode_pembayaran = 'Tunai' OR p.metode_pembayaran IS NULL OR p.metode_pembayaran = '' OR p.metode_pembayaran LIKE '%Cash%')";
            } elseif ($m === 'piutang') {
                $conditions[] = "(p.metode_pembayaran LIKE '%Piutang%')";
            } elseif ($m === 'qris' || $m === 'midtrans' || $m === 'bank') {
                $conditions[] = "(p.metode_pembayaran != 'Tunai' AND p.metode_pembayaran IS NOT NULL AND p.metode_pembayaran != '' AND p.metode_pembayaran NOT LIKE '%Cash%' AND p.metode_pembayaran NOT LIKE '%Piutang%')";
            }
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " GROUP BY p.id_penjualan ORDER BY p.tanggal DESC";

        $this->db->query($query);
        foreach ($params as $key => $val) {
            $this->db->bind($key, $val);
        }

        return $this->db->resultSet();
    }
}