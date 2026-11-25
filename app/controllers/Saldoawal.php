<?php

class Saldoawal extends Controller {

    public function __construct()
    {
        $this->requireAuth(['admin']);
    }

    /**
     * Halaman Utama Rincian Saldo Awal (Buku Pembantu Persediaan, Piutang, Utang)
     */
    public function index()
    {
        $saldoModel = $this->model('Saldoawal_model');
        $tabAktif   = isset($_GET['tab']) ? trim($_GET['tab']) : 'barang';

        $data = [
            'judul'               => 'Rincian Saldo Awal (Buku Pembantu) - SIA Aditya Elektronik',
            'tab_aktif'           => in_array($tabAktif, ['barang', 'piutang', 'utang']) ? $tabAktif : 'barang',
            'saldo_barang'        => $saldoModel->getAllSaldoAwalBarang(),
            'saldo_piutang'       => $saldoModel->getAllSaldoAwalPiutang(),
            'saldo_utang'         => $saldoModel->getAllSaldoAwalUtang(),
            'total_barang'        => $saldoModel->getTotalNilaiBarang(),
            'total_piutang'       => $saldoModel->getTotalPiutang(),
            'total_utang'         => $saldoModel->getTotalUtang(),
            'status_sinkron'      => $saldoModel->getStatusSinkronisasi(),
            'master_barang'       => $this->model('Barang_model')->getAllBarang(),
            'master_supplier'     => $this->model('Supplier_model')->getAllSupplier(),
        ];

        $this->view('templates/header', $data);
        $this->view('saldoawal/index', $data);
        $this->view('templates/footer', $data);
    }

    /* -------------------------------------------------------------------------
     * HANDLER: SALDO AWAL BARANG (PERSEDIAAN)
     * ------------------------------------------------------------------------- */
    public function simpanBarang()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('Saldoawal_model')->simpanSaldoAwalBarang($_POST);
            $_SESSION['flash_saldo'] = [
                'type'  => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
        }
        header('Location: ' . BASEURL . '/saldoawal?tab=barang');
        exit;
    }

    public function getDetailBarang($id = 0)
    {
        header('Content-Type: application/json');
        $data = $this->model('Saldoawal_model')->getSaldoAwalBarangById($id);
        echo json_encode($data);
        exit;
    }

    public function hapusBarang($id = 0)
    {
        $result = $this->model('Saldoawal_model')->hapusSaldoAwalBarang($id);
        $_SESSION['flash_saldo'] = [
            'type'  => $result['status'] ? 'success' : 'danger',
            'pesan' => $result['message']
        ];
        header('Location: ' . BASEURL . '/saldoawal?tab=barang');
        exit;
    }

    public function muatSemuaBarang()
    {
        $result = $this->model('Saldoawal_model')->muatSemuaBarangMaster();
        $_SESSION['flash_saldo'] = [
            'type'  => 'info',
            'pesan' => $result['message']
        ];
        header('Location: ' . BASEURL . '/saldoawal?tab=barang');
        exit;
    }

    /* -------------------------------------------------------------------------
     * HANDLER: SALDO AWAL PIUTANG (KONSUMEN)
     * ------------------------------------------------------------------------- */
    public function simpanPiutang()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('Saldoawal_model')->simpanSaldoAwalPiutang($_POST);
            $_SESSION['flash_saldo'] = [
                'type'  => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
        }
        header('Location: ' . BASEURL . '/saldoawal?tab=piutang');
        exit;
    }

    public function getDetailPiutang($id = 0)
    {
        header('Content-Type: application/json');
        $data = $this->model('Saldoawal_model')->getSaldoAwalPiutangById($id);
        echo json_encode($data);
        exit;
    }

    public function hapusPiutang($id = 0)
    {
        $result = $this->model('Saldoawal_model')->hapusSaldoAwalPiutang($id);
        $_SESSION['flash_saldo'] = [
            'type'  => $result['status'] ? 'success' : 'danger',
            'pesan' => $result['message']
        ];
        header('Location: ' . BASEURL . '/saldoawal?tab=piutang');
        exit;
    }

    /* -------------------------------------------------------------------------
     * HANDLER: SALDO AWAL UTANG (SUPPLIER)
     * ------------------------------------------------------------------------- */
    public function simpanUtang()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model('Saldoawal_model')->simpanSaldoAwalUtang($_POST);
            $_SESSION['flash_saldo'] = [
                'type'  => $result['status'] ? 'success' : 'danger',
                'pesan' => $result['message']
            ];
        }
        header('Location: ' . BASEURL . '/saldoawal?tab=utang');
        exit;
    }

    public function getDetailUtang($id = 0)
    {
        header('Content-Type: application/json');
        $data = $this->model('Saldoawal_model')->getSaldoAwalUtangById($id);
        echo json_encode($data);
        exit;
    }

    public function hapusUtang($id = 0)
    {
        $result = $this->model('Saldoawal_model')->hapusSaldoAwalUtang($id);
        $_SESSION['flash_saldo'] = [
            'type'  => $result['status'] ? 'success' : 'danger',
            'pesan' => $result['message']
        ];
        header('Location: ' . BASEURL . '/saldoawal?tab=utang');
        exit;
    }

    /* -------------------------------------------------------------------------
     * SINKRONISASI BUKU PEMBANTU KE COA
     * ------------------------------------------------------------------------- */
    public function sinkronkan()
    {
        $tab = isset($_GET['tab']) ? trim($_GET['tab']) : 'barang';
        $result = $this->model('Saldoawal_model')->sinkronkanKeCoa();
        $_SESSION['flash_saldo'] = [
            'type'  => 'success',
            'pesan' => $result['message']
        ];
        header('Location: ' . BASEURL . '/saldoawal?tab=' . $tab);
        exit;
    }
}
