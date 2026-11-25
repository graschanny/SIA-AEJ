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

        // 2. Ambil data transaksi penjualan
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

        $detail_barang = $this->model('Tutupkas_model')->getDetailPenjualanHariIni($tanggal);
        
        // Hitung total pendapatan dan akumulasi akumulatif diskon
        $total_sistem = 0;
        $total_diskon = 0; 
        
        foreach ($detail_barang as $row) {
            $total_sistem += $row['subtotal'];
            if ($row['harga_jual'] < $row['harga_normal']) {
                // Diskon per item dikali jumlah Qty terjual
                $total_diskon += ($row['harga_normal'] - $row['harga_jual']) * $row['jumlah'];
            }
        }

        // Tinggi kertas dinamis (kita tambah ruang untuk baris diskon per item agar tidak terpotong)
        $tinggi_kertas = 110 + (count($detail_barang) * 10);
        
        $pdf = new FPDF('P', 'mm', [80, $tinggi_kertas]);
        $pdf->SetMargins(4, 4, 4);
        $pdf->AddPage();
        
        // --- HEADER NOTA ---
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(72, 5, 'LAPORAN TUTUP KAS', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(72, 4, 'Tanggal Shift: ' . date('d-m-Y', strtotime($tanggal)), 0, 1, 'C');
        $pdf->Cell(72, 4, 'Waktu Cetak: ' . date('H:i:s'), 0, 1, 'C');
        
        $pdf->Cell(72, 2, '------------------------------------------------------------------', 0, 1, 'C');

        // --- DAFTAR ITEM ---
        $pdf->SetFont('Arial', 'B', 7.5);
        $pdf->Cell(35, 4, 'Nama Item', 0, 0, 'L');
        $pdf->Cell(8, 4, 'Qty', 0, 0, 'C');
        $pdf->Cell(13, 4, 'Harga', 0, 0, 'R');
        $pdf->Cell(16, 4, 'Subtotal', 0, 1, 'R');
        $pdf->Cell(72, 1, '------------------------------------------------------------------', 0, 1, 'C');
        
        $pdf->SetFont('Arial', '', 7.5);
        if (empty($detail_barang)) {
            $pdf->Cell(72, 6, '[Tidak Ada Transaksi Penjualan]', 0, 1, 'C');
        } else {
            foreach ($detail_barang as $item) {
                // Cetak baris item utama
                $pdf->Cell(35, 4, substr($item['nama_barang'], 0, 20), 0, 0, 'L');
                $pdf->Cell(8, 4, $item['jumlah'], 0, 0, 'C');
                $pdf->Cell(13, 4, number_format($item['harga_jual'], 0, '', '.'), 0, 0, 'R');
                $pdf->Cell(16, 4, number_format($item['subtotal'], 0, '', '.'), 0, 1, 'R');
                
                // Jika item memiliki potongan harga / diskon, cetak rinciannya tepat di bawahnya
                if ($item['harga_jual'] < $item['harga_normal']) {
                    $potongan = $item['harga_normal'] - $item['harga_jual'];
                    $pdf->SetFont('Arial', 'I', 7);
                    $pdf->SetTextColor(0, 128, 0); // Ubah warna teks jadi hijau untuk keterangan diskon
                    $pdf->Cell(72, 3.5, '   *Disc: Rp ' . number_format($potongan, 0, '', '.') . ' x' . $item['jumlah'], 0, 1, 'L');
                    $pdf->SetFont('Arial', '', 7.5); // Kembalikan ke font awal
                    $pdf->SetTextColor(0, 0, 0);    // Kembalikan ke warna hitam
                }
            }
        }

        // --- FOOTER NOTA ACCUMULATION ---
        $pdf->Cell(72, 2, '------------------------------------------------------------------', 0, 1, 'C');
        
        // Jika hari ini ada diskon terdeteksi, tampilkan summary total diskonnya
        if ($total_diskon > 0) {
            $pdf->SetFont('Arial', '', 8);
            $pdf->Cell(45, 4, 'Total Diskon Hari Ini:', 0, 0, 'R');
            $pdf->Cell(27, 4, '- Rp ' . number_format($total_diskon, 0, ',', '.'), 0, 1, 'R');
        }
        
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->Cell(45, 5, 'TOTAL BERSIH (SISTEM):', 0, 0, 'R');
        $pdf->Cell(27, 5, 'Rp ' . number_format($total_sistem, 0, ',', '.'), 0, 1, 'R');
        $pdf->Cell(72, 2, '------------------------------------------------------------------', 0, 1, 'C');

        $pdf->SetFont('Arial', 'I', 7);
        $pdf->Cell(72, 5, 'Terima Kasih - Sistem POS Manajemen Kasir', 0, 1, 'C');

        $pdf->Output('I', 'Struk_Tutup_Kas_' . $tanggal . '.pdf');
    }
}

