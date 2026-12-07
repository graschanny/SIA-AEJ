<?php

class Pembayaran extends Controller
{
    public function __construct()
    {
        $this->requireAuth(['admin']);
    }
    public function index()
    {
        $data['judul'] = 'Pembayaran Supplier & Histori Pelunasan';

        $tab = $_GET['tab'] ?? 'tagihan';
        $keyword = $_GET['keyword'] ?? '';
        $supplier = trim($_GET['supplier'] ?? '');
        $status = $_GET['status'] ?? '';
        $tgl_mulai = $_GET['tgl_mulai'] ?? '';
        $tgl_selesai = $_GET['tgl_selesai'] ?? '';

        $pembayaranModel = $this->model('Pembayaran_model');

        $data['tagihan'] = $pembayaranModel->getAllTagihan($keyword, $supplier, $status, $tgl_mulai, $tgl_selesai);
        $data['riwayat_semua'] = $pembayaranModel->getAllRiwayatPembayaran($keyword, $supplier, $tgl_mulai, $tgl_selesai);
        $data['daftar_supplier'] = $pembayaranModel->getDaftarSupplier();
        $data['summary_tagihan'] = $pembayaranModel->getSummaryTagihan();
        $data['summary_riwayat'] = $pembayaranModel->getSummaryRiwayat($keyword, $supplier, $tgl_mulai, $tgl_selesai);

        $data['tab'] = $tab;
        $data['keyword'] = $keyword;
        $data['supplier'] = $supplier;
        $data['status'] = $status;
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;

        $this->view('templates/header', $data);
        $this->view('pembayaran/index', $data);
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $namaFileBukti = null;

            // Handle upload foto bukti transfer (opsional)
            if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] === 0) {
                $ext = pathinfo($_FILES['bukti_bayar']['name'], PATHINFO_EXTENSION);
                $namaFileBukti = 'BAYAR_' . time() . '_' . rand(100, 999) . '.' . $ext;

                // Buat folder otomatis jika belum ada (path absolut ke public/img/bukti_bayar)
                $targetDir = __DIR__ . '/../../public/img/bukti_bayar/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $targetDir . $namaFileBukti);
            }

            if ($this->model('Pembayaran_model')->simpanPembayaran($_POST, $namaFileBukti) > 0) {
                $redirect = !empty($_POST['redirect']) ? trim($_POST['redirect']) : 'pembayaran?tab=histori';
                header('Location: ' . BASEURL . '/' . ltrim($redirect, '/'));
                exit;
            }
        }
        $redirect = !empty($_POST['redirect']) ? trim($_POST['redirect']) : 'pembayaran?tab=tagihan';
        header('Location: ' . BASEURL . '/' . ltrim($redirect, '/'));
        exit;
    }

    public function getRiwayat()
    {
        // Bersihkan output buffer jika ada string/HTML lain yang tersangkut
        if (ob_get_length())
            ob_clean();

        header('Content-Type: application/json');

        $id = $_POST['id_penerimaan'] ?? $_POST['id_referensi'] ?? null;
        $sumber = trim($_POST['sumber'] ?? 'penerimaan');

        if ($id) {
            $riwayat = $this->model('Pembayaran_model')->getRiwayatByPenerimaan($id, $sumber);
            echo json_encode($riwayat);
            exit; // Pastikan script berhenti di sini agar tidak merusak JSON
        }

        echo json_encode([]);
        exit;
    }

    /**
     * Cetak PDF Rekap Riwayat Pembayaran ke Supplier
     */
    public function cetakRiwayatPdf()
    {
        $keyword = $_GET['keyword'] ?? '';
        $supplier = trim($_GET['supplier'] ?? '');
        $tgl_mulai = $_GET['tgl_mulai'] ?? '';
        $tgl_selesai = $_GET['tgl_selesai'] ?? '';

        $riwayat = $this->model('Pembayaran_model')->getAllRiwayatPembayaran($keyword, $supplier, $tgl_mulai, $tgl_selesai);

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(true, 15);

        // KOP PERUSAHAAN
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 7, 'SIA ADITYA ELEKTRONIK', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 6, 'LAPORAN HISTORI PEMBAYARAN KEPADA SUPPLIER (PELUNASAN UTANG)', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);

        $infoPeriode = 'Dicetak: ' . date('d/m/Y H:i') . ' WIB';
        if (!empty($supplier)) {
            $infoPeriode .= ' | Supplier: ' . $supplier;
        }
        if (!empty($tgl_mulai) || !empty($tgl_selesai)) {
            $infoPeriode .= ' | Periode: ' . (!empty($tgl_mulai) ? date('d/m/Y', strtotime($tgl_mulai)) : 'Awal') . ' s/d ' . (!empty($tgl_selesai) ? date('d/m/Y', strtotime($tgl_selesai)) : 'Sekarang');
        }
        $pdf->Cell(0, 5, $infoPeriode, 0, 1, 'C');
        $pdf->SetLineWidth(0.5);
        $pdf->Line(12, 28, 285, 28);
        $pdf->Ln(5);

        // HEADER TABEL (Total Lebar = 273mm)
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->SetFillColor(30, 41, 59);
        $pdf->SetTextColor(255, 255, 255);

        $pdf->Cell(8, 8, 'NO', 1, 0, 'C', true);
        $pdf->Cell(22, 8, 'TGL BAYAR', 1, 0, 'C', true);
        $pdf->Cell(34, 8, 'NO. FAKTUR', 1, 0, 'C', true);
        $pdf->Cell(45, 8, 'NAMA SUPPLIER', 1, 0, 'L', true);
        $pdf->Cell(32, 8, 'TOTAL TAGIHAN', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'BAYAR INI', 1, 0, 'R', true);
        $pdf->Cell(32, 8, 'SUDAH DIBAYAR', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'SISA KURANG', 1, 0, 'R', true);
        $pdf->Cell(40, 8, 'METODE / KET', 1, 1, 'L', true);

        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(0, 0, 0);

        if (empty($riwayat)) {
            $pdf->Cell(273, 10, 'Tidak ada data histori pembayaran supplier untuk filter ini.', 1, 1, 'C');
        } else {
            $no = 1;
            $grandBayarIni = 0;
            foreach ($riwayat as $r) {
                $grandBayarIni += floatval($r['jumlah_bayar']);
                $tglFormatted = date('d/m/Y', strtotime($r['tanggal_bayar']));
                $noFaktur = !empty($r['no_faktur']) ? $r['no_faktur'] : ('FAK-' . $r['id_penerimaan']);
                $supplierInfo = $r['nama_supplier'] . (!empty($r['no_telp_supplier']) ? ' (' . $r['no_telp_supplier'] . ')' : '');
                $metodeKet = $r['metode_bayar'] . (!empty($r['keterangan']) ? ' - ' . $r['keterangan'] : '');

                $pdf->Cell(8, 7, $no++, 1, 0, 'C');
                $pdf->Cell(22, 7, $tglFormatted, 1, 0, 'C');
                $pdf->Cell(34, 7, $noFaktur, 1, 0, 'C');
                $pdf->Cell(45, 7, substr($supplierInfo, 0, 26), 1, 0, 'L');
                $pdf->Cell(32, 7, 'Rp ' . number_format($r['total_biaya'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(30, 7, 'Rp ' . number_format($r['jumlah_bayar'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(32, 7, 'Rp ' . number_format($r['total_dibayar'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(30, 7, ($r['sisa_tagihan'] <= 0 ? 'Lunas (Rp 0)' : 'Rp ' . number_format($r['sisa_tagihan'], 0, ',', '.')), 1, 0, 'R');
                $pdf->Cell(40, 7, substr($metodeKet, 0, 24), 1, 1, 'L');
            }

            // TOTAL
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->SetFillColor(241, 245, 249);
            $pdf->Cell(141, 8, 'TOTAL NOMINAL DIBAYAR (BAYAR INI)', 1, 0, 'R', true);
            $pdf->Cell(30, 8, 'Rp ' . number_format($grandBayarIni, 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Cell(102, 8, '', 1, 1, 'C', true);
        }

        $pdf->Output('I', 'Histori_Pembayaran_Supplier_' . date('Ymd_His') . '.pdf');
        exit;
    }
}