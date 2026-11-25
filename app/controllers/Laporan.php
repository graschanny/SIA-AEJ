<?php

class Laporan extends Controller
{

    public function __construct()
    {
        $this->requireAuth(['admin']);
    }

    public function index()
    {
        $this->labaRugi();
    }

    public function labaRugi()
    {
        $data['judul'] = 'Laporan Laba Rugi & Neraca';

        $bulan = isset($_GET['bulan']) ? str_pad($_GET['bulan'], 2, '0', STR_PAD_LEFT) : date('m');
        $tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

        $tgl_mulai = "$tahun-$bulan-01";
        $tgl_selesai = date('Y-m-t', strtotime($tgl_mulai));

        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;

        // Tarik data akuntansi MURNI dari tabel_jurnal via Laporan_model
        $penjualan = $this->model('Laporan_model')->getPenjualanDanHPP($tgl_mulai, $tgl_selesai);
        $rincian_beban = $this->model('Laporan_model')->getBebanOperasional($tgl_mulai, $tgl_selesai);
        $total_beban = 0;
        foreach ($rincian_beban as $b) {
            $total_beban += floatval($b['total']);
        }

        $data['pendapatan_kotor']   = floatval($penjualan['total_pendapatan_kotor'] ?? $penjualan['total_pendapatan']);
        $data['potongan_penjualan'] = floatval($penjualan['potongan_penjualan'] ?? 0);
        $data['pendapatan']         = floatval($penjualan['total_pendapatan']); // Pendapatan Bersih
        $data['hpp']                = floatval($penjualan['total_hpp']);
        $data['laba_kotor']         = $data['pendapatan'] - $data['hpp'];
        $data['rincian_beban']      = $rincian_beban;
        $data['total_beban']        = $total_beban;
        $data['kerugian_stok']      = $total_beban; // fallback kompatibilitas view

        // Laba Bersih = Laba Kotor - Total Beban Operasional
        $data['laba_bersih'] = $data['laba_kotor'] - $total_beban;

        // Detail Rincian Item Terjual (Lampiran Audit)
        $data['rincian_item'] = $this->model('Laporan_model')->getDetailItemTerjual($tgl_mulai, $tgl_selesai);

        // Tarik rincian track record transaksi jurnal untuk modal detail Laba Rugi
        $data['track_pendapatan'] = $this->model('Laporan_model')->getTrackRecordJurnal('401', $tgl_mulai, $tgl_selesai);
        $data['track_potongan']   = $this->model('Laporan_model')->getTrackRecordJurnal('402', $tgl_mulai, $tgl_selesai);
        $data['track_hpp'] = $this->model('Laporan_model')->getTrackRecordJurnal('501', $tgl_mulai, $tgl_selesai);
        $data['track_beban'] = $this->model('Laporan_model')->getTrackRecordJurnal('6%', $tgl_mulai, $tgl_selesai);

        // 1. Modal Awal (Wajib ditarik dari Modal Akhir bulan sebelumnya via tabel_jurnal)
        $data['modal_awal'] = $this->model('Laporan_model')->getModalAwal($tgl_mulai);
        $data['prive'] = 0;

        // 2. Arus Kas Berjalan & Pemisahan Akun Kas di Laci vs Kas Bank/E-Wallet (via tabel_jurnal)
        $data['arus_kas'] = $this->model('Laporan_model')->getArusKas($tgl_mulai, $tgl_selesai);
        $data['kas_laci'] = $data['arus_kas']['laci']['saldo_akhir'];
        $data['kas_bank'] = $data['arus_kas']['bank']['saldo_akhir'];

        // 3. Piutang Usaha (Saldo piutang pelanggan s/d akhir bulan berjalan via tabel_jurnal Akun 103)
        $data['piutang_usaha']= $this->model('Laporan_model')->getPiutangUsaha($tgl_selesai);
        $data['track_piutang']= $this->model('Laporan_model')->getTrackRecordJurnal('103', $tgl_mulai, $tgl_selesai);

        // 4. Persediaan Barang Dagang (per tanggal akhir bulan berjalan via tabel_jurnal Akun 104)
        $data['persediaan'] = $this->model('Laporan_model')->getNilaiPersediaan($tgl_selesai);

        // 5. Utang Usaha (Saldo utang supplier s/d akhir bulan berjalan via tabel_jurnal Akun 201)
        $data['utang_usaha'] = $this->model('Laporan_model')->getSisaUtangSupplier($tgl_selesai);

        $this->view('templates/header', $data);
        $this->view('laporan/laba_rugi', $data);
        $this->view('templates/footer');
    }

    /**
     * Alias route untuk Buku Besar via Laporan
     */
    public function bukubesar()
    {
        $queryString = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
        header('Location: ' . BASEURL . '/bukubesar' . $queryString);
        exit;
    }
}
