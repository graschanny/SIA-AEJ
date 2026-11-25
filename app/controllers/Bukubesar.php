<?php

class Bukubesar extends Controller
{
    public function __construct()
    {
        $this->requireAuth(['admin']);
    }

    /**
     * Halaman Buku Besar (General Ledger)
     * Menampilkan pergerakan saldo per akun COA (Tanggal, Keterangan, Debet, Kredit, Saldo Berjalan)
     */
    public function index()
    {
        $jurnalModel = $this->model('Jurnal_model');
        $coaModel    = $this->model('Coa_model');

        // Parameter filter dari GET
        $kodeAkun  = isset($_GET['kode_akun']) ? trim($_GET['kode_akun']) : '';
        $startDate = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
        $endDate   = isset($_GET['end_date']) ? trim($_GET['end_date']) : '';

        // Ambil daftar seluruh COA untuk dropdown filter
        $daftarCoa = $coaModel->getAllCoa();

        // Ambil data buku besar
        $ledgerData = [];
        if (!empty($kodeAkun)) {
            $singleLedger = $jurnalModel->getBukuBesar($kodeAkun, $startDate, $endDate);
            if ($singleLedger) {
                $ledgerData[] = $singleLedger;
            }
        } else {
            $ledgerData = $jurnalModel->getAllBukuBesar($startDate, $endDate);
        }

        // Ringkasan statistik
        $totalAkunAktif = count($ledgerData);
        $totalMutasiDebet = 0;
        $totalMutasiKredit = 0;
        $totalTransaksi = 0;
        foreach ($ledgerData as $acc) {
            $totalMutasiDebet += $acc['total_debet'];
            $totalMutasiKredit += $acc['total_kredit'];
            $totalTransaksi += $acc['jumlah_transaksi'];
        }

        $data = [
            'judul'               => 'Buku Besar (General Ledger) - SIA Aditya Elektronik',
            'daftar_coa'          => $daftarCoa,
            'ledger_data'         => $ledgerData,
            'kode_akun'           => $kodeAkun,
            'start_date'          => $startDate,
            'end_date'            => $endDate,
            'total_akun_aktif'    => $totalAkunAktif,
            'total_mutasi_debet'  => $totalMutasiDebet,
            'total_mutasi_kredit' => $totalMutasiKredit,
            'total_transaksi'     => $totalTransaksi,
        ];

        $this->view('bukubesar/index', $data);
    }
}
