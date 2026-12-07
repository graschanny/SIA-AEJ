<?php

class Tutupkas extends Controller {
    public function __construct() {
        $this->requireAuth(['kasir', 'admin']);
    }
    
    // Fungsi ini dipanggil pertama kali saat menu Tutup Kas dibuka
    public function index() {
        $data['judul'] = 'Laporan Tutup Kas (Shift)';
        $tanggal_pilihan = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
        $data['tanggal_aktif'] = $tanggal_pilihan;

        // 1. Cek apakah tanggal yang dipilih sudah pernah ditutup kasnya
        $data['sudah_tutup'] = $this->model('Tutupkas_model')->cekTutupKasByTanggal($tanggal_pilihan);

        // 2. Ambil rekap shift 3 kategori (Tunai, QRIS, Piutang) & detail barang hari ini
        $data['rekap_shift'] = $this->model('Tutupkas_model')->getRekapShiftByTanggal($tanggal_pilihan);
        $data['detail_barang'] = $this->model('Tutupkas_model')->getDetailPenjualanHariIni($tanggal_pilihan);
        $data['riwayat_tanggal'] = $this->model('Tutupkas_model')->getRiwayatTanggalTutupKas();

        $this->view('templates/header', $data);
        $this->view('tutupkas/index', $data);
        $this->view('templates/footer');
    }

    // Fungsi ini dipanggil saat tombol Simpan Tutup Kas diklik
    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ambil tanggal dari 'tanggal_tutup' (sesuai name di view index.php)
            $tanggal = $_POST['tanggal_tutup'] ?? date('Y-m-d');

            // Cek apakah tanggal ini sudah pernah ditutup
            $sudahTutup = $this->model('Tutupkas_model')->cekTutupKasByTanggal($tanggal);
            if ($sudahTutup) {
                // Jika sudah ada, jangan simpan lagi, langsung redirect
                header('Location: ' . BASEURL . '/tutupkas?tanggal=' . $tanggal);
                exit;
            }

            // Jalankan simpan jika data uang fisik ada
            if (isset($_POST['uang_fisik'])) {
                $this->model('Tutupkas_model')->simpanTutupKas($_POST);
            }

            // Redirect kembali ke tanggal yang baru saja ditutup
            header('Location: ' . BASEURL . '/tutupkas?tanggal=' . $tanggal);
            exit;
        }

        header('Location: ' . BASEURL . '/tutupkas');
        exit;
    }    
    public function cetakTutupKasPdf($tanggal)
    {
        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

        $rekap = $this->model('Tutupkas_model')->getRekapShiftByTanggal($tanggal);
        $sudah_tutup = $this->model('Tutupkas_model')->cekTutupKasByTanggal($tanggal);

        $total_trx = count($rekap['tunai']) + count($rekap['qris']) + count($rekap['piutang']);
        $tinggi_kertas = 145 + ($total_trx * 9);

        $pdf = new FPDF('P', 'mm', [80, $tinggi_kertas]);
        $pdf->SetMargins(4, 4, 4);
        $pdf->AddPage();

        // --- HEADER NOTA ---
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(72, 5, 'LAPORAN TUTUP KAS (SHIFT)', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(72, 4, 'Tanggal Shift: ' . date('d-m-Y', strtotime($tanggal)), 0, 1, 'C');
        $pdf->Cell(72, 4, 'Waktu Cetak: ' . date('H:i:s'), 0, 1, 'C');
        $pdf->Cell(72, 2, '------------------------------------------------------------------', 0, 1, 'C');

        $printSection = function ($title, $rows, $isPiutang = false) use ($pdf) {
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell(72, 5, $title, 0, 1, 'L');
            $pdf->SetFont('Arial', '', 7);
            if (empty($rows)) {
                $pdf->Cell(72, 4, '  [Tidak ada transaksi]', 0, 1, 'L');
            } else {
                foreach ($rows as $r) {
                    $jam = date('H:i', strtotime($r['tanggal']));
                    $pdf->Cell(46, 4, $r['no_nota'] . ' (' . $jam . ')', 0, 0, 'L');
                    $pdf->Cell(26, 4, 'Rp ' . number_format($r['total_harga'], 0, ',', '.'), 0, 1, 'R');
                    if ($isPiutang) {
                        $infoDp = $r['dp_nominal'] > 0
                            ? '  DP ' . $r['dp_metode_label'] . ': Rp ' . number_format($r['dp_nominal'], 0, ',', '.')
                            : '  Tanpa DP';
                        $pdf->SetFont('Arial', 'I', 6.5);
                        $pdf->Cell(72, 3.5, $infoDp . ' | Sisa: Rp ' . number_format($r['sisa_piutang_awal'], 0, ',', '.'), 0, 1, 'L');
                        $pdf->SetFont('Arial', '', 7);
                    }
                }
            }
            $pdf->Ln(1);
        };

        $printSection('1. PENJUALAN TUNAI', $rekap['tunai'], false);
        $printSection('2. PENJUALAN QRIS (MIDTRANS)', $rekap['qris'], false);
        $printSection('3. PENJUALAN PIUTANG (TEMPO)', $rekap['piutang'], true);

        // --- RINGKASAN & PENYELARASAN LACI ---
        $pdf->Cell(72, 2, '------------------------------------------------------------------', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->Cell(44, 4, 'Total Penjualan Tunai:', 0, 0, 'L');
        $pdf->Cell(28, 4, 'Rp ' . number_format($rekap['total_tunai'], 0, ',', '.'), 0, 1, 'R');

        $pdf->Cell(44, 4, 'Total DP Piutang (Tunai):', 0, 0, 'L');
        $pdf->Cell(28, 4, 'Rp ' . number_format($rekap['total_dp_tunai'], 0, ',', '.'), 0, 1, 'R');

        $pdf->Cell(44, 4, 'QRIS & DP QRIS (Non-Laci):', 0, 0, 'L');
        $pdf->Cell(28, 4, 'Rp ' . number_format($rekap['total_qris'] + $rekap['total_dp_qris'], 0, ',', '.'), 0, 1, 'R');

        $pdf->Cell(72, 2, '------------------------------------------------------------------', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(44, 5, 'TARGET KAS LACI (TUNAI):', 0, 0, 'L');
        $pdf->Cell(28, 5, 'Rp ' . number_format($rekap['target_kas_laci'], 0, ',', '.'), 0, 1, 'R');

        if (!empty($sudah_tutup)) {
            $pdf->SetFont('Arial', '', 8);
            $pdf->Cell(44, 4, 'Uang Fisik Laci:', 0, 0, 'L');
            $pdf->Cell(28, 4, 'Rp ' . number_format($sudah_tutup['uang_fisik'], 0, ',', '.'), 0, 1, 'R');
            $sel = intval($sudah_tutup['selisih']);
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell(44, 4, 'Selisih Kas:', 0, 0, 'L');
            $pdf->Cell(28, 4, ($sel >= 0 ? '' : '- ') . 'Rp ' . number_format(abs($sel), 0, ',', '.'), 0, 1, 'R');
        }

        $pdf->Cell(72, 2, '------------------------------------------------------------------', 0, 1, 'C');
        $pdf->SetFont('Arial', 'I', 7);
        $pdf->Cell(72, 5, 'Terima Kasih - Sistem POS Manajemen Kasir', 0, 1, 'C');

        $pdf->Output('I', 'Struk_Tutup_Kas_' . $tanggal . '.pdf');
    }
}

