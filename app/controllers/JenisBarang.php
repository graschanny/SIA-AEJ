<?php

class JenisBarang extends Controller {
    public function __construct() {
        $this->requireAuth(['admin', 'gudang']); 
    }

    public function index()
    {
        $data['judul'] = 'Kategori & Jenis Kode Barang';
        $data['jenis'] = $this->model('JenisBarang_model')->getAllJenis();
        
        $this->view('templates/header', $data);
        $this->view('jenisbarang/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model('JenisBarang_model')->tambahDataJenis($_POST);
            header('Location: ' . BASEURL . '/jenisbarang');
            exit;
        }
    }

    public function getUbah($id)
    {
        header('Content-Type: application/json');
        echo json_encode($this->model('JenisBarang_model')->getJenisById($id));
        exit;
    }

    public function ubah()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model('JenisBarang_model')->ubahDataJenis($_POST);
            header('Location: ' . BASEURL . '/jenisbarang');
            exit;
        }
    }

    public function hapus($id)
    {
        $this->model('JenisBarang_model')->hapusDataJenis($id);
        header('Location: ' . BASEURL . '/jenisbarang');
        exit;
    }
}
