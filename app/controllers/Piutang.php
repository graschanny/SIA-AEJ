<?php

class Piutang extends Controller
{
    public function __construct()
    {
        // Halaman ini dapat diakses oleh role Kasir dan Admin
        $this->requireAuth(['kasir', 'admin']);
    }

    public function index()
    {
        $data['judul'] = 'Daftar Piutang & Histori Penerimaan';

        $tab         = $_GET['tab'] ?? 'tagihan';
        $keyword     = $_GET['keyword'] ?? ($_POST['keyword'] ?? '');
        $status      = $_GET['status'] ?? ($_POST['status'] ?? '');
        $tgl_mulai   = $_GET['tgl_mulai'] ?? ($_POST['tgl_mulai'] ?? '');
        $tgl_selesai = $_GET['tgl_selesai'] ?? ($_POST['tgl_selesai'] ?? '');
        $instansi    = trim($_GET['instansi'] ?? ($_POST['instansi'] ?? ''));

        $piutangModel = $this->model('Piutang_model');

        $data['piutang']          = $piutangModel->getAllPiutang($keyword, $status, $tgl_mulai, $tgl_selesai, $instansi);
        $data['daftar_instansi']  = $piutangModel->getDaftarInstansi();
        $data['summary']          = $piutangModel->getSummary();

        // Data histori pembayaran / cicilan dari seluruh pelanggan
        $data['riwayat_semua']    = $piutangModel->getAllRiwayatPembayaran($keyword, $instansi, $tgl_mulai, $tgl_selesai);
        $data['summary_riwayat']  = $piutangModel->getSummaryRiwayat($keyword, $instansi, $tgl_mulai, $tgl_selesai);

        $data['tab']              = $tab;
        $data['keyword']          = $keyword;
        $data['status']           = $status;
        $data['tgl_mulai']        = $tgl_mulai;
        $data['tgl_selesai']      = $tgl_selesai;
        $data['instansi']         = $instansi;

        $this->view('templates/header', $data);
        $this->view('piutang/index', $data);
        $this->view('templates/footer');
    }

    public function getSnapToken()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'error' => 'Method not allowed']);
            exit;
        }

        $nominal = (int) preg_replace('/[^0-9]/', '', (string) ($_POST['nominal'] ?? '0'));
        $info    = trim($_POST['faktur_pelanggan'] ?? 'Pembayaran Piutang');

        if ($nominal <= 0) {
            echo json_encode(['status' => false, 'error' => 'Nominal pembayaran harus lebih dari Rp 0']);
            exit;
        }

        $transaction_details = [
            'order_id'     => 'PIU-' . time() . '-' . rand(100, 999),
            'gross_amount' => $nominal
        ];

        $item_details = [[
            'id'       => 'CICILAN-PIUTANG',
            'price'    => $nominal,
            'quantity' => 1,
            'name'     => substr('Cicilan Piutang: ' . $info, 0, 50)
        ]];

        $res = getMidtransSnapToken($transaction_details, $item_details);
        if (!empty($res['status']) && !empty($res['token'])) {
            echo json_encode(['status' => true, 'token' => $res['token']]);
        } else {
            echo json_encode(['status' => false, 'error' => 'Gagal dari Midtrans: ' . ($res['error'] ?? 'Unknown error')]);
        }
        exit;
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $namaFileBukti = null;

            // Handle upload foto bukti pelunasan transfer (opsional)
            if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] === 0) {
                $ext = pathinfo($_FILES['bukti_bayar']['name'], PATHINFO_EXTENSION);
                $namaFileBukti = 'PIUTANG_' . time() . '_' . rand(100, 999) . '.' . $ext;

                $targetDir = __DIR__ . '/../../public/img/bukti_piutang/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $targetDir . $namaFileBukti);
            }

            if ($this->model('Piutang_model')->simpanPembayaran($_POST, $namaFileBukti) > 0) {
                header('Location: ' . BASEURL . '/piutang?tab=histori');
                exit;
            }
        }
        header('Location: ' . BASEURL . '/piutang?tab=tagihan');
        exit;
    }

    public function getRiwayat()
    {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        $id = intval($_POST['id_referensi'] ?? 0);
        $sumber = trim($_POST['sumber'] ?? 'penjualan');

        $riwayat = $this->model('Piutang_model')->getRiwayatPembayaran($id, $sumber);
        echo json_encode($riwayat);
        exit;
    }

    public function cetakLaporanPdf()
    {
        $keyword     = $_GET['keyword'] ?? '';
        $status      = $_GET['status'] ?? '';
        $tgl_mulai   = $_GET['tgl_mulai'] ?? '';
        $tgl_selesai = $_GET['tgl_selesai'] ?? '';
        $instansi    = trim($_GET['instansi'] ?? '');

        $data_piutang = $this->model('Piutang_model')->getAllPiutang($keyword, $status, $tgl_mulai, $tgl_selesai, $instansi);

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

        // JIKA DICETAK PER INSTANSI KHUSUS (FORMAT SURAT / REKAP PENAGIHAN INSTANSI)
        if (!empty($instansi)) {
            $pdf = new FPDF('P', 'mm', 'A4');
            $pdf->AddPage();
            $pdf->SetMargins(15, 12, 15);
            $pdf->SetAutoPageBreak(true, 15);

            // KOP TOKO
            $pdf->SetFont('Arial', 'B', 15);
            $pdf->Cell(0, 7, 'SIA ADITYA ELEKTRONIK', 0, 1, 'C');
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(0, 5, 'Pusat Perlengkapan & Komponen Elektronik Terpercaya', 0, 1, 'C');
            $pdf->Cell(0, 4, 'Telepon: 0812-3456-7890 | Email: finance@adityaelektronik.com', 0, 1, 'C');
            $pdf->SetLineWidth(0.6);
            $pdf->Line(15, 30, 195, 30);
            $pdf->SetLineWidth(0.2);
            $pdf->Line(15, 31, 195, 31);
            $pdf->Ln(6);

            // JUDUL SURAT PENAGIHAN
            $pdf->SetFont('Arial', 'B', 13);
            $pdf->Cell(0, 6, 'SURAT REKAPITULASI PENAGIHAN PIUTANG', 0, 1, 'C');
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(0, 5, 'Nomor: ' . 'TAG/' . date('Ym') . '/' . sprintf('%03d', rand(10, 99)), 0, 1, 'C');
            $pdf->Ln(4);

            // INFORMASI INSTANSI PENERIMA
            $pdf->SetFont('Arial', '', 9);
            $telpInstansi = '-';
            foreach ($data_piutang as $p) {
                if (!empty($p['no_telp'])) {
                    $telpInstansi = $p['no_telp'];
                    break;
                }
            }

            $pdf->Cell(32, 5, 'Tanggal Cetak', 0, 0, 'L');
            $pdf->Cell(5, 5, ':', 0, 0, 'C');
            $pdf->Cell(65, 5, date('d F Y'), 0, 0, 'L');

            $pdf->Cell(25, 5, 'Kepada Yth.', 0, 0, 'L');
            $pdf->Cell(5, 5, ':', 0, 0, 'C');
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(48, 5, $instansi, 0, 1, 'L');

            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(32, 5, 'Perihal', 0, 0, 'L');
            $pdf->Cell(5, 5, ':', 0, 0, 'C');
            $pdf->Cell(65, 5, 'Tagihan Pembayaran Piutang', 0, 0, 'L');

            $pdf->Cell(25, 5, 'Kontak / Telp', 0, 0, 'L');
            $pdf->Cell(5, 5, ':', 0, 0, 'C');
            $pdf->Cell(48, 5, $telpInstansi, 0, 1, 'L');
            $pdf->Ln(4);

            $pdf->MultiCell(0, 5, 'Dengan hormat, bersama surat ini kami sampaikan rincian kewajiban faktur tempo yang tercatat pada sistem kami atas nama ' . $instansi . ' sebagai berikut:');
            $pdf->Ln(2);

            // TABEL TAGIHAN PER INSTANSI
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->SetFillColor(30, 41, 59);
            $pdf->SetTextColor(255, 255, 255);

            $pdf->Cell(8, 7, 'No', 1, 0, 'C', true);
            $pdf->Cell(32, 7, 'No. Faktur', 1, 0, 'C', true);
            $pdf->Cell(24, 7, 'Tgl Nota', 1, 0, 'C', true);
            $pdf->Cell(24, 7, 'Jatuh Tempo', 1, 0, 'C', true);
            $pdf->Cell(32, 7, 'Total Tagihan', 1, 0, 'R', true);
            $pdf->Cell(28, 7, 'Sudah Bayar', 1, 0, 'R', true);
            $pdf->Cell(32, 7, 'Sisa Tagihan (Rp)', 1, 1, 'R', true);

            $pdf->SetFont('Arial', '', 8.5);
            $pdf->SetTextColor(0, 0, 0);

            $no = 1;
            $sumTagihan = 0;
            $sumBayar = 0;
            $sumSisa = 0;

            foreach ($data_piutang as $row) {
                $sumTagihan += floatval($row['total_piutang']);
                $sumBayar   += floatval($row['total_dibayar']);
                $sumSisa    += floatval($row['sisa_piutang']);

                $pdf->Cell(8, 6.5, $no++, 1, 0, 'C');
                $pdf->Cell(32, 6.5, $row['no_faktur'], 1, 0, 'C');
                $pdf->Cell(24, 6.5, date('d/m/Y', strtotime($row['tanggal'])), 1, 0, 'C');
                $pdf->Cell(24, 6.5, !empty($row['jatuh_tempo']) ? date('d/m/Y', strtotime($row['jatuh_tempo'])) : '-', 1, 0, 'C');
                $pdf->Cell(32, 6.5, number_format($row['total_piutang'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(28, 6.5, number_format($row['total_dibayar'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(32, 6.5, number_format($row['sisa_piutang'], 0, ',', '.'), 1, 1, 'R');
            }

            // TOTAL
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->SetFillColor(241, 245, 249);
            $pdf->Cell(88, 7, 'TOTAL KEWAJIBAN TAGIHAN', 1, 0, 'R', true);
            $pdf->Cell(32, 7, 'Rp ' . number_format($sumTagihan, 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Cell(28, 7, 'Rp ' . number_format($sumBayar, 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Cell(32, 7, 'Rp ' . number_format($sumSisa, 0, ',', '.'), 1, 1, 'R', true);
            $pdf->Ln(4);

            // INSTRUKSI PEMBAYARAN
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->Cell(0, 5, 'Petunjuk & Rekening Pembayaran:', 0, 1, 'L');
            $pdf->SetFont('Arial', '', 8.5);
            $pdf->Cell(0, 4.5, '- Pembayaran transfer dapat ditujukan ke rekening Bank BCA: 873-501-9988 a.n SIA Aditya Elektronik', 0, 1, 'L');
            $pdf->Cell(0, 4.5, '- Pembayaran tunai / cash dapat dilakukan langsung di kasir toko dengan membawa lembar penagihan ini.', 0, 1, 'L');
            $pdf->Cell(0, 4.5, '- Konfirmasi pelunasan/transfer via WhatsApp ke nomor kasir: 0812-3456-7890.', 0, 1, 'L');
            $pdf->Ln(6);

            // TANDA TANGAN
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(90, 5, 'Diterima & Diverifikasi Oleh,', 0, 0, 'C');
            $pdf->Cell(90, 5, 'Hormat Kami (Finance / Kasir),', 0, 1, 'C');
            $pdf->Ln(18);
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(90, 5, '( ' . $instansi . ' )', 0, 0, 'C');
            $pdf->Cell(90, 5, '( Bagian Keuangan / Kasir )', 0, 1, 'C');

            $pdf->Output('I', 'Surat_Penagihan_' . preg_replace('/[^A-Za-z0-9]/', '_', $instansi) . '_' . date('Ymd') . '.pdf');
            exit;
        }

        // JIKA DICETAK REKAPITULASI KESELURUHAN (LANDSCAPE)
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(true, 15);

        // Header Dokumen
        $pdf->SetFont('Arial', 'B', 15);
        $pdf->Cell(277, 8, 'LAPORAN REKAPITULASI PIUTANG PELANGGAN', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9.5);
        $infoPeriode = 'SIA Aditya Elektronik - Dicetak: ' . date('d/m/Y H:i') . ' WIB';
        if (!empty($tgl_mulai) || !empty($tgl_selesai)) {
            $infoPeriode .= ' | Periode: ' . (!empty($tgl_mulai) ? date('d/m/Y', strtotime($tgl_mulai)) : 'Awal') . ' s/d ' . (!empty($tgl_selesai) ? date('d/m/Y', strtotime($tgl_selesai)) : 'Sekarang');
        }
        if (!empty($status)) {
            $infoPeriode .= ' | Status: ' . $status;
        }
        $pdf->Cell(277, 6, $infoPeriode, 0, 1, 'C');
        $pdf->Ln(4);

        // Tabel Header
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(30, 41, 59);
        $pdf->SetTextColor(255, 255, 255);

        $pdf->Cell(10, 8, 'NO', 1, 0, 'C', true);
        $pdf->Cell(35, 8, 'NO. FAKTUR', 1, 0, 'C', true);
        $pdf->Cell(25, 8, 'TGL NOTA', 1, 0, 'C', true);
        $pdf->Cell(25, 8, 'JATUH TEMPO', 1, 0, 'C', true);
        $pdf->Cell(65, 8, 'INSTANSI / PELANGGAN', 1, 0, 'L', true);
        $pdf->Cell(35, 8, 'TOTAL TAGIHAN', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'SUDAH BAYAR', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'SISA PIUTANG', 1, 0, 'R', true);
        $pdf->Cell(22, 8, 'STATUS', 1, 1, 'C', true);

        // Isi Tabel
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->SetTextColor(0, 0, 0);

        $no = 1;
        $totalTagihan = 0;
        $totalBayar = 0;
        $totalSisa = 0;

        foreach ($data_piutang as $row) {
            $totalTagihan += floatval($row['total_piutang']);
            $totalBayar   += floatval($row['total_dibayar']);
            $totalSisa    += floatval($row['sisa_piutang']);

            $pdf->Cell(10, 7, $no++, 1, 0, 'C');
            $pdf->Cell(35, 7, $row['no_faktur'], 1, 0, 'C');
            $pdf->Cell(25, 7, date('d/m/Y', strtotime($row['tanggal'])), 1, 0, 'C');
            $pdf->Cell(25, 7, !empty($row['jatuh_tempo']) ? date('d/m/Y', strtotime($row['jatuh_tempo'])) : '-', 1, 0, 'C');
            $pdf->Cell(65, 7, substr($row['nama_pelanggan'] ?: '-', 0, 35), 1, 0, 'L');
            $pdf->Cell(35, 7, 'Rp ' . number_format($row['total_piutang'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(30, 7, 'Rp ' . number_format($row['total_dibayar'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(30, 7, 'Rp ' . number_format($row['sisa_piutang'], 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(22, 7, $row['status_piutang'], 1, 1, 'C');
        }

        // Baris Total
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(241, 245, 249);
        $pdf->Cell(160, 8, 'TOTAL KESELURUHAN', 1, 0, 'R', true);
        $pdf->Cell(35, 8, 'Rp ' . number_format($totalTagihan, 0, ',', '.'), 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'Rp ' . number_format($totalBayar, 0, ',', '.'), 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'Rp ' . number_format($totalSisa, 0, ',', '.'), 1, 0, 'R', true);
        $pdf->Cell(22, 8, '', 1, 1, 'C', true);

        $pdf->Output('I', 'Laporan_Piutang_Pelanggan_' . date('YmdHis') . '.pdf');
    }

    /**
     * Cetak Surat Penagihan / Faktur Tagihan Resmi per nota
     */
    public function cetakSuratTagihan($id, $sumber = 'penjualan')
    {
        $id = intval($id);
        $sumber = trim($sumber);

        $piutang = $this->model('Piutang_model')->getPiutangById($id, $sumber);
        if (!$piutang) {
            header('Location: ' . BASEURL . '/piutang');
            exit;
        }

        $barang = [];
        if ($sumber === 'penjualan') {
            $barang = $this->model('Piutang_model')->getDetailBarangPenjualan($id);
        }

        $riwayat = $this->model('Piutang_model')->getRiwayatPembayaran($id, $sumber);

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(15, 12, 15);
        $pdf->SetAutoPageBreak(true, 15);

        // KOP TOKO
        $pdf->SetFont('Arial', 'B', 15);
        $pdf->Cell(0, 7, 'SIA ADITYA ELEKTRONIK', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, 'Pusat Perlengkapan & Komponen Elektronik Terpercaya', 0, 1, 'C');
        $pdf->Cell(0, 4, 'Telepon: 0812-3456-7890 | Email: finance@adityaelektronik.com', 0, 1, 'C');
        $pdf->SetLineWidth(0.6);
        $pdf->Line(15, 30, 195, 30);
        $pdf->SetLineWidth(0.2);
        $pdf->Line(15, 31, 195, 31);
        $pdf->Ln(6);

        // JUDUL
        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(0, 6, 'SURAT PENAGIHAN PIUTANG (INVOICE TEMPO)', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, 'No. Surat: INV-TAG/' . $piutang['no_faktur'], 0, 1, 'C');
        $pdf->Ln(3);

        // DATA TAGIHAN
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(32, 5, 'No. Faktur / Nota', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(65, 5, $piutang['no_faktur'], 0, 0, 'L');

        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(28, 5, 'Kepada Yth.', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, $piutang['nama_pelanggan'] ?: '-', 0, 1, 'L');

        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(32, 5, 'Tanggal Transaksi', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->Cell(65, 5, date('d F Y', strtotime($piutang['tanggal'])), 0, 0, 'L');

        $pdf->Cell(28, 5, 'No. Telp / WA', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->Cell(45, 5, $piutang['no_telp'] ?: '-', 0, 1, 'L');

        $pdf->Cell(32, 5, 'Jatuh Tempo', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->Cell(65, 5, !empty($piutang['jatuh_tempo']) ? date('d F Y', strtotime($piutang['jatuh_tempo'])) : 'Tanpa Batas Tempo', 0, 0, 'L');

        $pdf->Cell(28, 5, 'Status Tagihan', 0, 0, 'L');
        $pdf->Cell(5, 5, ':', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(45, 5, strtoupper($piutang['status_piutang']), 0, 1, 'L');
        $pdf->Ln(4);

        // RINCIAN BARANG PEMBELIAN (JIKA ADA DARI POS KASIR)
        if (!empty($barang)) {
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(0, 5, 'Rincian Barang yang Diterima:', 0, 1, 'L');
            $pdf->SetFillColor(241, 245, 249);

            $pdf->Cell(10, 6.5, 'No', 1, 0, 'C', true);
            $pdf->Cell(30, 6.5, 'Kode', 1, 0, 'C', true);
            $pdf->Cell(75, 6.5, 'Nama Barang', 1, 0, 'L', true);
            $pdf->Cell(18, 6.5, 'Qty', 1, 0, 'C', true);
            $pdf->Cell(25, 6.5, 'Harga (Rp)', 1, 0, 'R', true);
            $pdf->Cell(22, 6.5, 'Subtotal', 1, 1, 'R', true);

            $pdf->SetFont('Arial', '', 8.5);
            $noB = 1;
            foreach ($barang as $b) {
                $pdf->Cell(10, 6, $noB++, 1, 0, 'C');
                $pdf->Cell(30, 6, $b['kode_barang'], 1, 0, 'C');
                $pdf->Cell(75, 6, substr($b['nama_barang'], 0, 42), 1, 0, 'L');
                $pdf->Cell(18, 6, $b['jumlah'], 1, 0, 'C');
                $pdf->Cell(25, 6, number_format($b['harga_satuan'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(22, 6, number_format($b['subtotal'], 0, ',', '.'), 1, 1, 'R');
            }
            $pdf->Ln(3);
        }

        // RINCIAN PEMBAYARAN & SISA PIUTANG
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(115, 6.5, 'KETERANGAN TAGIHAN', 1, 0, 'L', true);
        $pdf->Cell(65, 6.5, 'JUMLAH (RP)', 1, 1, 'R', true);

        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(115, 6, 'Total Nilai Tagihan Awal', 1, 0, 'L');
        $pdf->Cell(65, 6, 'Rp ' . number_format($piutang['total_piutang'], 0, ',', '.'), 1, 1, 'R');

        $pdf->Cell(115, 6, 'Uang Muka (DP) & Cicilan yang Telah Dibayar', 1, 0, 'L');
        $pdf->Cell(65, 6, 'Rp ' . number_format($piutang['total_dibayar'], 0, ',', '.'), 1, 1, 'R');

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(254, 242, 242);
        $pdf->SetTextColor(185, 28, 28);
        $pdf->Cell(115, 8, 'SISA PIUTANG YANG HARUS DIBAYAR', 1, 0, 'L', true);
        $pdf->Cell(65, 8, 'Rp ' . number_format($piutang['sisa_piutang'], 0, ',', '.'), 1, 1, 'R', true);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Ln(4);

        // HISTORI PEMBAYARAN CICILAN
        if (!empty($riwayat)) {
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->Cell(0, 5, 'Histori Pembayaran Cicilan:', 0, 1, 'L');
            $pdf->SetFont('Arial', '', 8);
            foreach ($riwayat as $rw) {
                $pdf->Cell(0, 4.5, '- Tanggal ' . date('d/m/Y', strtotime($rw['tanggal_bayar'])) . ' : Diterima Rp ' . number_format($rw['jumlah_bayar'], 0, ',', '.') . ' (' . $rw['metode_bayar'] . ')' . (!empty($rw['keterangan']) ? ' - ' . $rw['keterangan'] : ''), 0, 1, 'L');
            }
            $pdf->Ln(3);
        }

        // INSTRUKSI TRANSFER
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(0, 5, 'Petunjuk & Rekening Pembayaran:', 0, 1, 'L');
        $pdf->SetFont('Arial', '', 8.5);
        $pdf->Cell(0, 4.5, '- Pembayaran dapat ditransfer ke rekening Bank BCA: 873-501-9988 a.n SIA Aditya Elektronik', 0, 1, 'L');
        $pdf->Cell(0, 4.5, '- Atau bayar langsung ke kasir toko dengan menunjukkan lembar surat penagihan ini.', 0, 1, 'L');
        $pdf->Ln(6);

        // TANDA TANGAN
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(90, 5, 'Tanda Terima Instansi,', 0, 0, 'C');
        $pdf->Cell(90, 5, 'Kasir / Bagian Keuangan,', 0, 1, 'C');
        $pdf->Ln(18);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(90, 5, '( ' . ($piutang['nama_pelanggan'] ?: 'Pelanggan') . ' )', 0, 0, 'C');
        $pdf->Cell(90, 5, '( SIA Aditya Elektronik )', 0, 1, 'C');

        $pdf->Output('I', 'Surat_Tagihan_' . $piutang['no_faktur'] . '.pdf');
        exit;
    }

    /**
     * Cetak Laporan PDF Riwayat Penerimaan / Pelunasan Piutang
     */
    public function cetakRiwayatPdf()
    {
        $keyword     = $_GET['keyword'] ?? '';
        $tgl_mulai   = $_GET['tgl_mulai'] ?? '';
        $tgl_selesai = $_GET['tgl_selesai'] ?? '';
        $instansi    = trim($_GET['instansi'] ?? '');

        $riwayat = $this->model('Piutang_model')->getAllRiwayatPembayaran($keyword, $instansi, $tgl_mulai, $tgl_selesai);

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(true, 15);

        // KOP PERUSAHAAN
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 7, 'SIA ADITYA ELEKTRONIK', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 6, 'LAPORAN HISTORI PENERIMAAN / PELUNASAN PIUTANG PELANGGAN', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);

        $infoPeriode = 'Dicetak: ' . date('d/m/Y H:i') . ' WIB';
        if (!empty($instansi)) {
            $infoPeriode .= ' | Instansi: ' . $instansi;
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
        $pdf->Cell(45, 8, 'PELANGGAN / INSTANSI', 1, 0, 'L', true);
        $pdf->Cell(32, 8, 'TOTAL PIUTANG', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'BAYAR INI', 1, 0, 'R', true);
        $pdf->Cell(32, 8, 'SUDAH MASUK', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'SISA KURANG', 1, 0, 'R', true);
        $pdf->Cell(40, 8, 'METODE / KET', 1, 1, 'L', true);

        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(0, 0, 0);

        if (empty($riwayat)) {
            $pdf->Cell(273, 10, 'Tidak ada data histori penerimaan piutang untuk filter ini.', 1, 1, 'C');
        } else {
            $no = 1;
            $grandBayarIni = 0;
            foreach ($riwayat as $r) {
                $grandBayarIni += floatval($r['jumlah_bayar']);
                $tglFormatted = date('d/m/Y', strtotime($r['tanggal_bayar']));
                $pelanggan = $r['nama_pelanggan'] . (!empty($r['no_telp']) && $r['no_telp'] !== '-' ? ' (' . $r['no_telp'] . ')' : '');
                $metodeKet = $r['metode_bayar'] . (!empty($r['keterangan']) ? ' - ' . $r['keterangan'] : '');

                $pdf->Cell(8, 7, $no++, 1, 0, 'C');
                $pdf->Cell(22, 7, $tglFormatted, 1, 0, 'C');
                $pdf->Cell(34, 7, $r['no_faktur'], 1, 0, 'C');
                $pdf->Cell(45, 7, substr($pelanggan, 0, 26), 1, 0, 'L');
                $pdf->Cell(32, 7, 'Rp ' . number_format($r['total_piutang'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(30, 7, 'Rp ' . number_format($r['jumlah_bayar'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(32, 7, 'Rp ' . number_format($r['total_dibayar'], 0, ',', '.'), 1, 0, 'R');
                $pdf->Cell(30, 7, ($r['sisa_piutang'] <= 0 ? 'Lunas (Rp 0)' : 'Rp ' . number_format($r['sisa_piutang'], 0, ',', '.')), 1, 0, 'R');
                $pdf->Cell(40, 7, substr($metodeKet, 0, 24), 1, 1, 'L');
            }

            // TOTAL
            $pdf->SetFont('Arial', 'B', 8.5);
            $pdf->SetFillColor(241, 245, 249);
            $pdf->Cell(141, 8, 'TOTAL NOMINAL DITERIMA (BAYAR INI)', 1, 0, 'R', true);
            $pdf->Cell(30, 8, 'Rp ' . number_format($grandBayarIni, 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Cell(102, 8, '', 1, 1, 'C', true);
        }

        $pdf->Output('I', 'Histori_Penerimaan_Piutang_' . date('Ymd_His') . '.pdf');
        exit;
    }
}
