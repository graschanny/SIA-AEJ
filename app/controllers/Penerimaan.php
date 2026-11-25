<?php

class Penerimaan extends Controller {
    public function __construct() {
        $this->requireAuth(['gudang', 'admin']);
    }
    
    public function index()
    {
        $data['judul'] = 'Riwayat Penerimaan Supplier';
        $keyword = $_GET['keyword'] ?? ($_POST['keyword'] ?? '');
        $supplier = trim($_GET['supplier'] ?? ($_POST['supplier'] ?? ''));
        $tgl_mulai = $_GET['tgl_mulai'] ?? ($_POST['tgl_mulai'] ?? '');
        $tgl_selesai = $_GET['tgl_selesai'] ?? ($_POST['tgl_selesai'] ?? '');

        $data['penerimaan'] = $this->model('Penerimaan_model')->getAllPenerimaan($keyword, $supplier, $tgl_mulai, $tgl_selesai);
        $data['supplier_list'] = $this->model('Supplier_model')->getAllSupplier();
        $data['keyword'] = $keyword;
        $data['supplier'] = $supplier;
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;
        
        $this->view('templates/header', $data);
        $this->view('penerimaan/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = 'Input Penerimaan Barang Masuk';
        $data['barang'] = $this->model('Barang_model')->getAllBarang(); 
        $data['supplier'] = $this->model('Supplier_model')->getAllSupplier();
        
        // Fetch Jenis Kode Barang
        require_once '../app/models/JenisBarang_model.php';
        $jenisModel = new JenisBarang_model();
        $data['jenis_kode'] = $jenisModel->getAllJenis();
        
        $this->view('templates/header', $data);
        $this->view('penerimaan/tambah', $data);
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $items = [];
            $total_biaya = 0;

            $id_barang_list = $_POST['id_barang'];
            $harga_beli_list = $_POST['harga_beli'];
            $jumlah_list = $_POST['jumlah'];

            $nama_baru_list = $_POST['nama_barang_baru'] ?? [];
            $harga_jual_list = $_POST['harga_jual_baru'] ?? [];
            $kode_prefix_list = $_POST['kode_prefix_baru'] ?? [];

            for ($i = 0; $i < count($id_barang_list); $i++) {
                // Bersihkan titik format ribuan agar menjadi angka murni
                $raw_harga_beli = str_replace('.', '', $harga_beli_list[$i]);
                $harga_beli = floatval($raw_harga_beli);
                $jumlah = floatval($jumlah_list[$i]);
                $subtotal = $harga_beli * $jumlah;
                $total_biaya += $subtotal;

                $raw_harga_jual = isset($harga_jual_list[$i]) ? str_replace('.', '', $harga_jual_list[$i]) : 0;
                $harga_jual = floatval($raw_harga_jual);

                $items[] = [
                    'id_barang' => $id_barang_list[$i],
                    'kode_prefix_baru' => $kode_prefix_list[$i] ?? 'BRG',
                    'nama_barang_baru' => $nama_baru_list[$i] ?? '',
                    'harga_jual_baru' => $harga_jual,
                    'harga_beli' => $harga_beli,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal
                ];
            }

            // --- UPLOAD FILE MULTIPLE NOTA ---
            $uploaded_files = [];
            if (!empty($_FILES['bukti_nota']['name'][0])) {
                $total_files = count($_FILES['bukti_nota']['name']);
                
                // Gunakan absolute path server untuk memastikan folder pasti ketemu
                $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/sia/public/img/nota/';
                
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                for ($i = 0; $i < $total_files; $i++) {
                    if ($_FILES['bukti_nota']['error'][$i] === UPLOAD_ERR_OK) {
                        $tmp_name = $_FILES['bukti_nota']['tmp_name'][$i];
                        $ext = pathinfo($_FILES['bukti_nota']['name'][$i], PATHINFO_EXTENSION);
                        $new_name = 'NOTA_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        
                        if (move_uploaded_file($tmp_name, $target_dir . $new_name)) {
                            $uploaded_files[] = $new_name;
                        }
                    }
                }
            }

            $data = [
                'no_faktur' => $_POST['no_faktur'],
                'tanggal' => $_POST['tanggal'],
                'jatuh_tempo' => $_POST['jatuh_tempo'],
                'nama_supplier' => $_POST['nama_supplier'],
                'no_telp' => $_POST['no_telp'] ?? '',
                'keterangan' => $_POST['keterangan'] ?? '',
                'total_biaya' => $total_biaya,
                'items' => $items,
                'bukti_nota' => $uploaded_files,
                'metode_pembayaran' => $_POST['metode_pembayaran'] ?? 'kredit'
            ];

            if ($this->model('Penerimaan_model')->simpanPenerimaan($data) > 0) {
                header('Location: ' . BASEURL . '/penerimaan');
                exit;
            } else {
                header('Location: ' . BASEURL . '/penerimaan/tambah');
                exit;
            }
        }
    }

    public function getNotaJson($id_penerimaan)
    {
        // Set header response ke JSON
        header('Content-Type: application/json');
        
        // Ambil data bukti nota dari model
        $dataNota = $this->model('Penerimaan_model')->getBuktiNota($id_penerimaan);
        
        // Output-kan dalam format JSON
        echo json_encode($dataNota);
        exit;
    }

    public function detail($id)
    {
        $data['judul'] = 'Detail Penerimaan Barang';
        $data['penerimaan'] = $this->model('Penerimaan_model')->getPenerimaanById($id);
        
        if (!$data['penerimaan']) {
            header('Location: ' . BASEURL . '/penerimaan');
            exit;
        }

        $data['detail'] = $this->model('Penerimaan_model')->getDetailPenerimaan($id);
        $data['nota'] = $this->model('Penerimaan_model')->getBuktiNota($id);
        $data['riwayat_bayar'] = $this->model('Pembayaran_model')->getRiwayatByPenerimaan($id);
        
        $this->view('templates/header', $data);
        $this->view('penerimaan/detail', $data);
        $this->view('templates/footer');
    }

    public function hapus($id)
    {
        if ($this->model('Penerimaan_model')->hapusPenerimaan($id) > 0) {
            header('Location: ' . BASEURL . '/penerimaan');
            exit;
        } else {
            header('Location: ' . BASEURL . '/penerimaan');
            exit;
        }
    }

    public function edit($id)
    {
        $data['judul'] = 'Edit Data Surat Penerimaan';
        $data['penerimaan'] = $this->model('Penerimaan_model')->getPenerimaanById($id);
        
        if (!$data['penerimaan']) {
            header('Location: ' . BASEURL . '/penerimaan');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('penerimaan/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Penerimaan_model')->updatePenerimaan($_POST) >= 0) {
                header('Location: ' . BASEURL . '/penerimaan');
                exit;
            } else {
                header('Location: ' . BASEURL . '/penerimaan');
                exit;
            }
        }
    }

    public function cetak($id)
    {
        $id = intval($id);
        $penerimaan = $this->model('Penerimaan_model')->getPenerimaanById($id);
        if (!$penerimaan) {
            header('Location: ' . BASEURL . '/penerimaan');
            exit;
        }

        $detail = $this->model('Penerimaan_model')->getDetailPenerimaan($id);

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(15, 12, 15);
        $pdf->SetAutoPageBreak(true, 15);

        // KOP
        $pdf->SetFont('Arial', 'B', 15);
        $pdf->Cell(0, 7, 'SIA ADITYA ELEKTRONIK', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, 'Pergudangan & Manajemen Inventaris Barang Masuk', 0, 1, 'C');
        $pdf->Cell(0, 4, 'Telepon: 0812-3456-7890 | Logistik Toko', 0, 1, 'C');
        $pdf->SetLineWidth(0.6);
        $pdf->Line(15, 30, 195, 30);
        $pdf->SetLineWidth(0.2);
        $pdf->Line(15, 31, 195, 31);
        $pdf->Ln(6);

        // JUDUL
        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(0, 6, 'BUKTI PENERIMAAN BARANG SUPPLIER (GOODS RECEIPT)', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, 'No. Bukti Penerimaan: ' . ($penerimaan['no_faktur'] ?: ('RCV-' . $penerimaan['id_penerimaan'])), 0, 1, 'C');
        $pdf->Ln(4);

        // DATA HEADER PENERIMAAN
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(35, 5, 'No. Faktur Pembelian', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(60, 5, $penerimaan['no_faktur'] ?: 'Tanpa Faktur', 0, 0, 'L');

        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(30, 5, 'Supplier', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, $penerimaan['nama_supplier'], 0, 1, 'L');

        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(35, 5, 'Tanggal Diterima', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->Cell(60, 5, date('d F Y', strtotime($penerimaan['tanggal'])), 0, 0, 'L');

        $pdf->Cell(30, 5, 'No. Telp Supplier', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->Cell(45, 5, $penerimaan['no_telp_supplier'] ?: '-', 0, 1, 'L');

        $pdf->Cell(35, 5, 'Jatuh Tempo Faktur', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->Cell(60, 5, !empty($penerimaan['jatuh_tempo']) ? date('d F Y', strtotime($penerimaan['jatuh_tempo'])) : 'Tunai / Cash', 0, 0, 'L');

        $pdf->Cell(30, 5, 'Keterangan', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->Cell(45, 5, $penerimaan['keterangan'] ?: '-', 0, 1, 'L');
        $pdf->Ln(4);

        // TABEL BARANG MASUK DARI SUPPLIER
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(30, 41, 59);
        $pdf->SetTextColor(255, 255, 255);

        $pdf->Cell(10, 7, 'No', 1, 0, 'C', true);
        $pdf->Cell(28, 7, 'Kode Barang', 1, 0, 'C', true);
        $pdf->Cell(72, 7, 'Nama Barang Masuk', 1, 0, 'L', true);
        $pdf->Cell(18, 7, 'Qty Unit', 1, 0, 'C', true);
        $pdf->Cell(28, 7, 'Harga Beli (Rp)', 1, 0, 'R', true);
        $pdf->Cell(30, 7, 'Subtotal (Rp)', 1, 1, 'R', true);

        $pdf->SetFont('Arial', '', 8.5);
        $pdf->SetTextColor(0, 0, 0);

        $no = 1;
        $totalBiaya = 0;
        $totalQty = 0;

        foreach ($detail as $d) {
            $totalBiaya += floatval($d['subtotal']);
            $totalQty += intval($d['jumlah']);

            $pdf->Cell(10, 6.5, $no++, 1, 0, 'C');
            $pdf->Cell(28, 6.5, $d['kode_barang'], 1, 0, 'C');
            $pdf->Cell(72, 6.5, substr($d['nama_barang'], 0, 40), 1, 0, 'L');
            $pdf->Cell(18, 6.5, $d['jumlah'], 1, 0, 'C');
            $pdf->Cell(28, 6.5, number_format($d['harga_beli'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(30, 6.5, number_format($d['subtotal'], 0, ',', '.'), 1, 1, 'R');
        }

        // BARIS TOTAL
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(241, 245, 249);
        $pdf->Cell(110, 7.5, 'TOTAL BARANG DITERIMA', 1, 0, 'R', true);
        $pdf->Cell(18, 7.5, $totalQty . ' Unit', 1, 0, 'C', true);
        $pdf->Cell(28, 7.5, 'TOTAL NILAI', 1, 0, 'R', true);
        $pdf->Cell(30, 7.5, 'Rp ' . number_format($penerimaan['total_biaya'], 0, ',', '.'), 1, 1, 'R', true);
        $pdf->Ln(5);

        // KETERANGAN
        $pdf->SetFont('Arial', 'I', 8.5);
        $pdf->MultiCell(0, 4.5, 'Catatan: Barang-barang di atas telah diperiksa kondisi fisik, spesifikasi teknis, serta kuantitasnya secara seksama sesuai surat jalan/faktur pengiriman supplier dan telah dimasukkan ke inventaris stok toko.');
        $pdf->Ln(6);

        // TANDA TANGAN 3 KOLOM
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(60, 5, 'Petugas Gudang / Penerima,', 0, 0, 'C');
        $pdf->Cell(65, 5, 'Pengantar / Supir Supplier,', 0, 0, 'C');
        $pdf->Cell(60, 5, 'Mengetahui (Pimpinan / Admin),', 0, 1, 'C');
        $pdf->Ln(18);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(60, 5, '( Bagian Gudang Toko )', 0, 0, 'C');
        $pdf->Cell(65, 5, '( ' . $penerimaan['nama_supplier'] . ' )', 0, 0, 'C');
        $pdf->Cell(60, 5, '( Pimpinan / Admin )', 0, 1, 'C');

        $pdf->Output('I', 'Bukti_Penerimaan_' . ($penerimaan['no_faktur'] ?: $penerimaan['id_penerimaan']) . '.pdf');
        exit;
    }

    public function cetakLaporanPdf()
    {
        $keyword     = $_GET['keyword'] ?? '';
        $supplier    = trim($_GET['supplier'] ?? '');
        $tgl_mulai   = $_GET['tgl_mulai'] ?? '';
        $tgl_selesai = $_GET['tgl_selesai'] ?? '';

        $list = $this->model('Penerimaan_model')->getAllPenerimaan($keyword, $supplier, $tgl_mulai, $tgl_selesai);

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(true, 15);

        // Header Dokumen
        $pdf->SetFont('Arial', 'B', 15);
        $pdf->Cell(0, 8, 'LAPORAN REKAPITULASI PENERIMAAN BARANG SUPPLIER', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9.5);
        
        $infoPeriode = 'SIA Aditya Elektronik - Dicetak: ' . date('d/m/Y H:i') . ' WIB';
        if (!empty($supplier)) {
            $infoPeriode .= ' | Supplier: ' . $supplier;
        }
        if (!empty($tgl_mulai) || !empty($tgl_selesai)) {
            $infoPeriode .= ' | Periode: ' . (!empty($tgl_mulai) ? date('d/m/Y', strtotime($tgl_mulai)) : 'Awal') . ' s/d ' . (!empty($tgl_selesai) ? date('d/m/Y', strtotime($tgl_selesai)) : 'Sekarang');
        }
        $pdf->Cell(0, 6, $infoPeriode, 0, 1, 'C');
        $pdf->Ln(4);

        // Tabel Header (Total Lebar = 273mm)
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(30, 41, 59);
        $pdf->SetTextColor(255, 255, 255);

        $pdf->Cell(10, 8, 'NO', 1, 0, 'C', true);
        $pdf->Cell(25, 8, 'TANGGAL', 1, 0, 'C', true);
        $pdf->Cell(35, 8, 'NO. FAKTUR', 1, 0, 'C', true);
        $pdf->Cell(45, 8, 'NAMA SUPPLIER', 1, 0, 'L', true);
        $pdf->Cell(120, 8, 'RINCIAN BARANG MASUK (QTY & HARGA BELI)', 1, 0, 'L', true);
        $pdf->Cell(38, 8, 'TOTAL BIAYA (RP)', 1, 1, 'R', true);

        // Isi Tabel
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->SetTextColor(0, 0, 0);

        $no = 1;
        $grandTotal = 0;

        if (empty($list)) {
            $pdf->Cell(273, 10, 'Tidak ada data penerimaan supplier yang sesuai filter.', 1, 1, 'C');
        } else {
            foreach ($list as $row) {
                $grandTotal += floatval($row['total_biaya']);

                $summary = $row['items_summary'] ?: '-';
                if (strlen($summary) > 75) {
                    $summary = substr($summary, 0, 75) . '...';
                }

                $pdf->Cell(10, 7, $no++, 1, 0, 'C');
                $pdf->Cell(25, 7, date('d/m/Y', strtotime($row['tanggal'])), 1, 0, 'C');
                $pdf->Cell(35, 7, $row['no_faktur'] ?: 'Tanpa Faktur', 1, 0, 'C');
                $pdf->Cell(45, 7, substr($row['nama_supplier'], 0, 24), 1, 0, 'L');
                $pdf->Cell(120, 7, $summary, 1, 0, 'L');
                $pdf->Cell(38, 7, number_format($row['total_biaya'], 0, ',', '.'), 1, 1, 'R');
            }
        }

        // Total Row
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(241, 245, 249);
        $pdf->Cell(235, 8, 'TOTAL NILAI PENGADAAN BARANG MASUK', 1, 0, 'R', true);
        $pdf->Cell(38, 8, 'Rp ' . number_format($grandTotal, 0, ',', '.'), 1, 1, 'R', true);

        $pdf->Output('I', 'Laporan_Penerimaan_Supplier_' . date('YmdHis') . '.pdf');
        exit;
    }
}