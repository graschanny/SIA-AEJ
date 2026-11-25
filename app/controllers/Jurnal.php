<?php

class Jurnal extends Controller
{
    public function __construct()
    {
        $this->requireAuth(['admin']);
    }

    /**
     * Halaman index: daftar semua no_bukti yang sudah diposting ke jurnal
     * Default menampilkan SEMUA data tanpa batasan tanggal.
     * Filter tanggal, jenis transaksi, dan pencarian nomor bukti bersifat opsional dan independen.
     */
    public function index()
    {
        $jurnalModel = $this->model('Jurnal_model');

        // Filter dari GET (default kosong = tampilkan semua riwayat)
        $startDate = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
        $endDate   = isset($_GET['end_date'])   ? trim($_GET['end_date'])   : '';
        $keyword   = isset($_GET['keyword'])    ? trim($_GET['keyword'])    : '';
        $tipe      = isset($_GET['tipe'])       ? trim($_GET['tipe'])       : '';

        $daftarJurnal = $jurnalModel->getAllNoBukti($startDate, $endDate, $keyword, $tipe);
        $stats        = $jurnalModel->getTotalJurnal($startDate, $endDate, $keyword, $tipe);

        $data = [
            'judul'         => 'Jurnal Umum - SIA Aditya Elektronik',
            'daftar_jurnal' => $daftarJurnal,
            'stats'         => $stats,
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'keyword'       => $keyword,
            'tipe'          => $tipe,
        ];

        $this->view('jurnal/index', $data);
    }

    /**
     * Halaman detail: tampilkan semua baris jurnal untuk satu no_bukti
     * URL: /jurnal/detail/{no_bukti}
     */
    public function detail($noBuktiRaw = '')
    {
        $jurnalModel = $this->model('Jurnal_model');

        // Ambil no_bukti dari parameter URL atau GET
        $noBukti = !empty($noBuktiRaw)
            ? urldecode(trim($noBuktiRaw))
            : (isset($_GET['no_bukti']) ? trim($_GET['no_bukti']) : '');

        if (empty($noBukti)) {
            header('Location: ' . BASEURL . '/jurnal');
            exit;
        }

        $baris = $jurnalModel->getJurnalByNoBukti($noBukti);

        // Hitung total
        $totalDebet  = 0;
        $totalKredit = 0;
        foreach ($baris as $b) {
            $totalDebet  += floatval($b['debet']);
            $totalKredit += floatval($b['kredit']);
        }
        $isBalanced = (abs($totalDebet - $totalKredit) < 0.01);

        // Infer tipe dari prefix no_bukti
        $tipeLabel = 'Umum';
        if (str_starts_with($noBukti, 'INV-'))       $tipeLabel = 'Penjualan';
        elseif (str_starts_with($noBukti, 'BOP-'))  $tipeLabel = 'Biaya Operasional';
        elseif (str_starts_with($noBukti, 'PAY-'))  $tipeLabel = 'Pembayaran Supplier';
        elseif (str_starts_with($noBukti, 'ADJ-'))  $tipeLabel = 'Penyesuaian Stok';
        elseif (str_starts_with($noBukti, 'RCV-'))  $tipeLabel = 'Penerimaan Barang';
        else                                         $tipeLabel = 'Pembelian / Penerimaan';

        $data = [
            'judul'        => 'Detail Jurnal - ' . htmlspecialchars($noBukti),
            'no_bukti'     => $noBukti,
            'baris'        => $baris,
            'total_debet'  => $totalDebet,
            'total_kredit' => $totalKredit,
            'is_balanced'  => $isBalanced,
            'tipe_label'   => $tipeLabel,
        ];

        $this->view('jurnal/detail', $data);
    }
}
