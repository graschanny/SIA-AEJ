<?php

class Supplier extends Controller {
    public function __construct() {
        $this->requireAuth(['gudang', 'admin']); // Gudang and admin can manage suppliers
    }

    public function index()
    {
        $data['judul'] = 'Katalog Supplier';
        $data['supplier'] = $this->model('Supplier_model')->getAllSupplier();
        
        $this->view('templates/header', $data);
        $this->view('supplier/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model('Supplier_model')->tambahDataSupplier($_POST);
            header('Location: ' . BASEURL . '/supplier');
            exit;
        }
    }

    public function getUbah($id)
    {
        header('Content-Type: application/json');
        echo json_encode($this->model('Supplier_model')->getSupplierById($id));
        exit;
    }

    public function ubah()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model('Supplier_model')->ubahDataSupplier($_POST);
            header('Location: ' . BASEURL . '/supplier');
            exit;
        }
    }

    public function hapus($id)
    {
        $this->model('Supplier_model')->hapusDataSupplier($id);
        header('Location: ' . BASEURL . '/supplier');
        exit;
    }
}
