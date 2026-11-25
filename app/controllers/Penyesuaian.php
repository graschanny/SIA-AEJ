<?php

class Penyesuaian extends Controller {
    public function __construct() {
        $this->requireAuth(['gudang', 'admin']);
    }
    public function index()
    {
        $data['judul'] = 'Penyesuaian Stok (Stock Opname)';
        $data['riwayat'] = $this->model('Penyesuaian_model')->getAllPenyesuaian();
        $data['barang'] = $this->model('Barang_model')->getAllBarang(); // Untuk dropdown pilihan barang
        
        $this->view('templates/header', $data);
        $this->view('penyesuaian/index', $data);
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Penyesuaian_model')->simpanPenyesuaian($_POST) > 0) {
                header('Location: ' . BASEURL . '/penyesuaian');
                exit;
            }
        }
    }

    // Fungsi AJAX untuk mengambil info stok sistem saat barang dipilih di dropdown
    public function getStokSistem()
    {
        if (isset($_POST['id_barang'])) {
            $barang = $this->model('Barang_model')->getBarangById($_POST['id_barang']);
            echo json_encode($barang);
            exit;
        }
    }
}