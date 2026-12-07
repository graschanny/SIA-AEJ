<?php

class Dashboard extends Controller
{
    public function __construct()
    {
        $this->requireAuth(['admin', 'kasir', 'gudang']);
    }

    public function index()
    {
        $role = $_SESSION['role'] ?? '';
        $data['judul'] = ($role === 'kasir') ? 'Dashboard Kasir & POS' : (($role === 'gudang') ? 'Dashboard Gudang & Pengadaan' : 'Dashboard Executive SIA');

        $stat = $this->model('Dashboard_model')->getStatistikHariIni();
        $data['omset_hari_ini'] = floatval($stat['omset_hari_ini'] ?? 0);
        $data['laba_hari_ini'] = floatval($stat['laba_hari_ini'] ?? 0);
        $data['total_transaksi'] = intval($stat['total_transaksi'] ?? 0);
        $data['total_item_hari_ini'] = intval($stat['total_item_hari_ini'] ?? 0);

        // Riwayat transaksi terakhir (untuk Kasir & Admin)
        $data['transaksi_terakhir'] = $this->model('Dashboard_model')->getTransaksiTerakhir(5);

        // Khusus Kasir: Cek status tutup kas shift hari ini
        if ($role === 'kasir') {
            $tutupKasModel = $this->model('Tutupkas_model');
            $data['status_tutup_kas'] = $tutupKasModel->cekTutupKasByTanggal(date('Y-m-d'));
        }

        // Khusus Gudang: Ambil data ringkasan stok & penerimaan barang supplier
        if ($role === 'gudang') {
            $data['stat_gudang'] = $this->model('Dashboard_model')->getStatistikGudang();
            $data['penerimaan_terakhir'] = $this->model('Dashboard_model')->getPenerimaanTerakhir(6);
        }

        $data['total_hutang'] = $this->model('Dashboard_model')->getTotalHutang();
        $data['stok_tipis'] = $this->model('Dashboard_model')->getStokTipis();
        $data['grafik_bulanan'] = $this->model('Dashboard_model')->getGrafikBulanan();
        $data['grafik_tahunan'] = $this->model('Dashboard_model')->getGrafikTahunan();
        $data['grafik'] = $data['grafik_bulanan'];
        $data['top_barang_mingguan'] = $this->model('Dashboard_model')->getTopBarangMingguan(5);
        $data['top_barang_bulanan'] = $this->model('Dashboard_model')->getTopBarangBulanan(5);

        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            $pembayaranModel = $this->model('Pembayaran_model');
            $data['jatuh_tempo_warning'] = $pembayaranModel->getJatuhTempoWarning();

            $data['pertumbuhan_bisnis'] = $this->model('Dashboard_model')->getPertumbuhanBisnis();
        }

        $this->view('templates/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('templates/footer');
    }
}