<?php

class Coa extends Controller {
    public function __construct() {
        // Hanya user dengan role admin yang diizinkan mengakses COA
        $this->requireAuth(['admin']);
    }

    public function index()
    {
        $kelompok = isset($_GET['kelompok']) ? trim($_GET['kelompok']) : null;

        $data['judul'] = 'Chart of Accounts (COA)';
        $data['coa'] = $this->model('Coa_model')->getAllCoa($kelompok);
        $data['summary'] = $this->model('Coa_model')->getSummary();
        $data['kelompok_aktif'] = $kelompok;

        $this->view('templates/header', $data);
        $this->view('coa/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('Coa_model')->tambahDataCoa($_POST);
            $_SESSION['flash_coa'] = [
                'type' => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
            header('Location: ' . BASEURL . '/coa');
            exit;
        }
        header('Location: ' . BASEURL . '/coa');
        exit;
    }

    public function getDetail($kode_akun = '')
    {
        header('Content-Type: application/json');
        $akun = $this->model('Coa_model')->getCoaByKode($kode_akun);
        echo json_encode($akun);
        exit;
    }

    public function ubah()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('Coa_model')->ubahDataCoa($_POST);
            $_SESSION['flash_coa'] = [
                'type' => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
            header('Location: ' . BASEURL . '/coa');
            exit;
        }
        header('Location: ' . BASEURL . '/coa');
        exit;
    }

    public function hapus($kode_akun = '')
    {
        if (!empty($kode_akun)) {
            $result = $this->model('Coa_model')->hapusDataCoa($kode_akun);
            $_SESSION['flash_coa'] = [
                'type' => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
        }
        header('Location: ' . BASEURL . '/coa');
        exit;
    }
}

