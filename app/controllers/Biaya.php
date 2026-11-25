<?php

class Biaya extends Controller {
    public function __construct() {
        $this->requireAuth(['admin']);
    }

    public function index()
    {
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;

        $data['judul'] = 'Transaksi Biaya Operasional';
        $data['biaya'] = $this->model('Biaya_model')->getAllBiaya($startDate, $endDate);
        $data['akun_beban'] = $this->model('Biaya_model')->getAkunBeban();
        $data['akun_kas'] = $this->model('Biaya_model')->getAkunKasBank();
        $data['no_bukti_otomatis'] = $this->model('Biaya_model')->generateNoBukti();
        $data['summary'] = $this->model('Biaya_model')->getSummary();
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;

        $this->view('templates/header', $data);
        $this->view('biaya/index', $data);
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('Biaya_model')->tambahBiaya($_POST);
            $_SESSION['flash_biaya'] = [
                'type' => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
            header('Location: ' . BASEURL . '/biaya');
            exit;
        }
        header('Location: ' . BASEURL . '/biaya');
        exit;
    }

    public function hapus($id = '')
    {
        if (!empty($id)) {
            $result = $this->model('Biaya_model')->hapusBiaya($id);
            $_SESSION['flash_biaya'] = [
                'type' => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
        }
        header('Location: ' . BASEURL . '/biaya');
        exit;
    }
}

