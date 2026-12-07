<?php


class Penjualan extends Controller
{
    public function __construct()
    {
        $this->requireAuth(['kasir', 'admin']);
    }

    public function index()
    {
        if (($_SESSION['role'] ?? '') !== 'kasir') {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Point of Sale (Kasir)';

        // Inisialisasi session keranjang belanja
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $data['cart'] = $_SESSION['cart'];
        $data['diskon_akhir'] = $_SESSION['diskon_akhir'] ?? 0;

        // Mengambil data barang untuk pilihan input kasir
        $data['barang'] = $this->model('Barang_model')->getAllBarang();

        $this->view('templates/header', $data);
        $this->view('penjualan/index', $data);
        $this->view('templates/footer');
    }

    public function scan()
    {
        if (($_SESSION['role'] ?? '') !== 'kasir') {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data['judul'] = 'Scan Foto Barang (AI Visual Search)';
        $data['barang'] = $this->model('Barang_model')->getAllBarang();

        $this->view('templates/header', $data);
        $this->view('penjualan/scan', $data);
        $this->view('templates/footer');
    }


    public function tambahCart()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_barang = $_POST['id_barang'];
            $jumlah = (int) $_POST['jumlah'];

            $barang = $this->model('Barang_model')->getBarangById($id_barang);

            if ($barang) {
                $harga_final = $barang['harga_jual'];
                $stok = (int) ($barang['stok'] ?? 0);

                $index = array_search($id_barang, array_column($_SESSION['cart'], 'id_barang'));

                if ($index !== false) {
                    $new_jumlah = $_SESSION['cart'][$index]['jumlah'] + $jumlah;
                    // Batasi tidak melebihi stok
                    if ($new_jumlah > $stok)
                        $new_jumlah = $stok;
                    $_SESSION['cart'][$index]['jumlah'] = $new_jumlah;
                    $_SESSION['cart'][$index]['subtotal'] = $new_jumlah * $_SESSION['cart'][$index]['harga_satuan'];
                } else {
                    $jumlah = min($jumlah, $stok);
                    $item = [
                        'id_barang' => $barang['id_barang'],
                        'nama_barang' => $barang['nama_barang'],
                        'barcode' => $barang['barcode'] ?? '',
                        'kode_barang' => $barang['kode_barang'] ?? '',
                        'harga_asli' => $barang['harga_jual'],
                        'stok' => $stok,
                        'diskon' => 0,
                        'harga_satuan' => $harga_final,
                        'jumlah' => $jumlah,
                        'subtotal' => $harga_final * $jumlah
                    ];
                    $_SESSION['cart'][] = $item;
                }
            }

            header('Location: ' . BASEURL . '/penjualan');
            exit;
        }
    }

    /**
     * Endpoint AJAX untuk scan barcode barang dan langsung memasukkan ke keranjang kasir
     */
    public function scanBarcodeAjax()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid']);
            return;
        }

        $barcode = trim($_POST['barcode'] ?? '');
        if (empty($barcode)) {
            echo json_encode(['status' => 'empty', 'message' => 'Silakan scan atau ketikkan barcode produk']);
            return;
        }

        // Cari data barang berdasarkan barcode fisik atau kode barang
        $barang = $this->model('Barang_model')->getBarangByBarcodeOrKode($barcode);

        if (!$barang) {
            echo json_encode([
                'status' => 'not_found',
                'message' => 'Barang dengan barcode/kode "' . $barcode . '" tidak terdaftar di sistem.'
            ]);
            return;
        }

        $stok = (int) ($barang['stok'] ?? 0);
        if ($stok <= 0) {
            echo json_encode([
                'status' => 'out_of_stock',
                'message' => 'Stok barang "' . $barang['nama_barang'] . '" sudah habis (0 Unit)!',
                'barang' => $barang
            ]);
            return;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $id_barang = $barang['id_barang'];
        $harga_final = (int) $barang['harga_jual'];

        // Cek apakah item sudah ada di dalam keranjang
        $index = array_search($id_barang, array_column($_SESSION['cart'], 'id_barang'));

        if ($index !== false) {
            $currentQty = (int) $_SESSION['cart'][$index]['jumlah'];
            if ($currentQty >= $stok) {
                echo json_encode([
                    'status' => 'max_stock',
                    'message' => 'Jumlah "' . $barang['nama_barang'] . '" di keranjang sudah mencapai stok maksimum (' . $stok . ' Unit)!',
                    'barang' => $barang,
                    'cart_item' => $_SESSION['cart'][$index],
                    'index' => $index
                ]);
                return;
            }

            $newQty = $currentQty + 1;
            $_SESSION['cart'][$index]['jumlah'] = $newQty;
            $_SESSION['cart'][$index]['subtotal'] = $newQty * $_SESSION['cart'][$index]['harga_satuan'];
            $targetIndex = $index;
            $aksi = 'increment';
        } else {
            $item = [
                'id_barang' => $barang['id_barang'],
                'nama_barang' => $barang['nama_barang'],
                'barcode' => $barang['barcode'] ?? '',
                'kode_barang' => $barang['kode_barang'] ?? '',
                'harga_asli' => $harga_final,
                'stok' => $stok,
                'diskon' => 0,
                'harga_satuan' => $harga_final,
                'jumlah' => 1,
                'subtotal' => $harga_final * 1
            ];
            $_SESSION['cart'][] = $item;
            $targetIndex = count($_SESSION['cart']) - 1;
            $aksi = 'added';
        }

        // Hitung Grand Total
        $grand_total = 0;
        foreach ($_SESSION['cart'] as $c) {
            $grand_total += $c['subtotal'];
        }

        if (isset($_SESSION['diskon_akhir']) && $_SESSION['diskon_akhir'] > 0) {
            $grand_total = max(0, $grand_total - $_SESSION['diskon_akhir']);
        }

        echo json_encode([
            'status' => 'success',
            'message' => '"' . $barang['nama_barang'] . '" berhasil dimasukkan ke keranjang (' . $_SESSION['cart'][$targetIndex]['jumlah'] . 'x)',
            'aksi' => $aksi,
            'target_index' => $targetIndex,
            'cart_item' => $_SESSION['cart'][$targetIndex],
            'barang' => [
                'id_barang' => $barang['id_barang'],
                'nama_barang' => $barang['nama_barang'],
                'barcode' => $barang['barcode'] ?? '',
                'kode_barang' => $barang['kode_barang'] ?? '',
                'harga_jual' => (int) $barang['harga_jual'],
                'stok' => $stok
            ],
            'grand_total' => $grand_total,
            'total_items' => count($_SESSION['cart'])
        ]);
    }

    /**
     * Fallback standard POST jika kasir submit scan tanpa AJAX
     */
    public function scanBarcode()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $barcode = trim($_POST['barcode'] ?? '');
            if (!empty($barcode)) {
                $barang = $this->model('Barang_model')->getBarangByBarcodeOrKode($barcode);
                if ($barang && (int) $barang['stok'] > 0) {
                    $_POST['id_barang'] = $barang['id_barang'];
                    $_POST['jumlah'] = 1;
                    $this->tambahCart();
                    return;
                }
            }
        }
        header('Location: ' . BASEURL . '/penjualan');
        exit;
    }

    public function hapusCart($index)
    {
        if (isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }

        // DISESUAIKAN: Redirect kembali ke /penjualan
        header('Location: ' . BASEURL . '/penjualan');
        exit;
    }

    // Method AJAX untuk menambah atau mengurangi kuantitas dari keranjang (tidak reload halaman)
    public function updateQtyAjax()
    {
        header('Content-Type: application/json');
        $index = (int) $_POST['index'];
        $aksi = $_POST['aksi'] ?? '';

        if (!isset($_SESSION['cart'][$index])) {
            echo json_encode(['status' => 'error', 'message' => 'Item tidak ditemukan']);
            return;
        }

        // Ambil data stok aktual
        $id_barang = $_SESSION['cart'][$index]['id_barang'];
        $barang = $this->model('Barang_model')->getBarangById($id_barang);
        $stok_max = (int) ($barang['stok'] ?? 9999);

        if ($aksi === 'tambah') {
            $new_jumlah = $_SESSION['cart'][$index]['jumlah'] + 1;
            if ($new_jumlah > $stok_max) {
                echo json_encode(['status' => 'maxstock', 'message' => 'Stok tidak mencukupi', 'jumlah' => $_SESSION['cart'][$index]['jumlah']]);
                return;
            }
            $_SESSION['cart'][$index]['jumlah'] = $new_jumlah;
        } elseif ($aksi === 'kurang') {
            $new_jumlah = $_SESSION['cart'][$index]['jumlah'] - 1;
            if ($new_jumlah <= 0) {
                unset($_SESSION['cart'][$index]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                echo json_encode(['status' => 'removed']);
                return;
            }
            $_SESSION['cart'][$index]['jumlah'] = $new_jumlah;
        }

        $_SESSION['cart'][$index]['subtotal'] = $_SESSION['cart'][$index]['jumlah'] * $_SESSION['cart'][$index]['harga_satuan'];

        // Hitung ulang grand total
        $grand_total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $grand_total += $item['subtotal'];
        }

        echo json_encode([
            'status' => 'ok',
            'jumlah' => $_SESSION['cart'][$index]['jumlah'],
            'subtotal' => $_SESSION['cart'][$index]['subtotal'],
            'grand_total' => $grand_total
        ]);
    }

    // Method untuk menghapus item dari keranjang via AJAX
    public function hapusCartAjax()
    {
        header('Content-Type: application/json');
        $index = (int) $_POST['index'];
        if (isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
        $grand_total = 0;
        foreach ($_SESSION['cart'] as $item)
            $grand_total += $item['subtotal'];
        echo json_encode(['status' => 'ok', 'grand_total' => $grand_total, 'count' => count($_SESSION['cart'])]);
    }

    // Method AJAX untuk set diskon per item ATAU diskon akhir
    public function updateDiskonAjax()
    {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error']);
            return;
        }

        $tipe = $_POST['tipe'] ?? 'item';   // 'item' atau 'akhir'
        $index = (int) ($_POST['index_cart'] ?? 0);
        $diskon = max(0, (int) $_POST['diskon_rp']);

        if ($tipe === 'item') {
            if (!isset($_SESSION['cart'][$index])) {
                echo json_encode(['status' => 'error', 'message' => 'Item tidak ada']);
                return;
            }
            $harga_asli = $_SESSION['cart'][$index]['harga_asli'] ?? $_SESSION['cart'][$index]['harga_satuan'];
            if ($diskon > $harga_asli)
                $diskon = $harga_asli;
            $harga_baru = $harga_asli - $diskon;
            $_SESSION['cart'][$index]['diskon'] = $diskon;
            $_SESSION['cart'][$index]['harga_satuan'] = $harga_baru;
            $_SESSION['cart'][$index]['subtotal'] = $harga_baru * $_SESSION['cart'][$index]['jumlah'];
        } elseif ($tipe === 'akhir') {
            // Hapus dulu semua diskon per item agar tidak tumpang tindih
            foreach ($_SESSION['cart'] as &$ci) {
                $ci['harga_satuan'] = $ci['harga_asli'];
                $ci['diskon'] = 0;
                $ci['subtotal'] = $ci['harga_asli'] * $ci['jumlah'];
            }
            unset($ci);
            $_SESSION['diskon_akhir'] = $diskon;
        }

        $grand_total = 0;
        foreach ($_SESSION['cart'] as $item)
            $grand_total += $item['subtotal'];
        if (isset($_SESSION['diskon_akhir']) && $tipe === 'akhir') {
            $grand_total = max(0, $grand_total - $_SESSION['diskon_akhir']);
        }

        echo json_encode(['status' => 'ok', 'grand_total' => $grand_total]);
    }

    // Method untuk menambah atau mengurangi kuantitas langsung dari keranjang (non-AJAX fallback)
    public function updateQty($index, $aksi)
    {
        if (isset($_SESSION['cart'][$index])) {
            $id_barang = $_SESSION['cart'][$index]['id_barang'];
            $barang = $this->model('Barang_model')->getBarangById($id_barang);
            $stok_max = (int) ($barang['stok'] ?? 9999);

            if ($aksi === 'tambah') {
                $new_jumlah = $_SESSION['cart'][$index]['jumlah'] + 1;
                if ($new_jumlah <= $stok_max) {
                    $_SESSION['cart'][$index]['jumlah'] = $new_jumlah;
                }
            } elseif ($aksi === 'kurang') {
                $_SESSION['cart'][$index]['jumlah'] -= 1;
                if ($_SESSION['cart'][$index]['jumlah'] <= 0) {
                    unset($_SESSION['cart'][$index]);
                    $_SESSION['cart'] = array_values($_SESSION['cart']);
                    header('Location: ' . BASEURL . '/penjualan');
                    exit;
                }
            }

            if (isset($_SESSION['cart'][$index])) {
                $_SESSION['cart'][$index]['subtotal'] = $_SESSION['cart'][$index]['jumlah'] * $_SESSION['cart'][$index]['harga_satuan'];
            }
        }

        header('Location: ' . BASEURL . '/penjualan');
        exit;
    }

    // Method untuk memberikan diskon pada item spesifik di dalam keranjang
    public function updateDiskonCart()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $index = $_POST['index_cart'];
            $diskon = (int) $_POST['diskon_rp'];

            if (isset($_SESSION['cart'][$index])) {
                $harga_asli = $_SESSION['cart'][$index]['harga_asli'] ?? $_SESSION['cart'][$index]['harga_satuan'];
                if ($diskon > $harga_asli)
                    $diskon = $harga_asli;
                $harga_baru = $harga_asli - $diskon;
                if ($harga_baru < 0)
                    $harga_baru = 0;

                $_SESSION['cart'][$index]['diskon'] = $diskon;
                $_SESSION['cart'][$index]['harga_satuan'] = $harga_baru;
                $_SESSION['cart'][$index]['subtotal'] = $harga_baru * $_SESSION['cart'][$index]['jumlah'];
            }
        }
        header('Location: ' . BASEURL . '/penjualan');
        exit;
    }

    // Menampilkan halaman form pembayaran
    public function bayar()
    {
        // Cek apakah keranjang kosong
        if (empty($_SESSION['cart'])) {
            header('Location: ' . BASEURL . '/penjualan');
            exit;
        }

        $data['judul'] = 'Pembayaran Kasir';
        $data['cart'] = $_SESSION['cart'];
        $data['diskon_akhir'] = (int) ($_SESSION['diskon_akhir'] ?? 0);

        // Hitung grand total
        $data['total_harga'] = 0;
        foreach ($data['cart'] as $item) {
            $data['total_harga'] += $item['subtotal'];
        }
        $data['total_akhir'] = max(0, $data['total_harga'] - $data['diskon_akhir']);

        $this->view('templates/header', $data);
        $this->view('penjualan/bayar', $data);
        $this->view('templates/footer');
    }

    // Mencetak struk transaksi menggunakan FPDF (Thermal Receipt Style)
    public function cetakStruk($id)
    {
        $penjualan = $this->model('Penjualan_model')->getPenjualanById($id);
        $detail = $this->model('Penjualan_model')->getDetailPenjualan($id);

        if (!$penjualan) {
            header('Location: ' . BASEURL . '/penjualan');
            exit;
        }

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

        // === Ukuran struk thermal: lebar 80mm ===
        $pageW = 80;   // mm
        $pageH = 297;  // cukup panjang, akan di-trim oleh printer thermal
        $pdf = new FPDF('P', 'mm', [$pageW, $pageH]);
        $pdf->SetMargins(4, 4, 4);
        $pdf->SetAutoPageBreak(true, 4);
        $pdf->AddPage();

        $w = $pageW - 8; // 8 = margin kiri + kanan

        // ── HELPER: garis putus-putus ──
        $drawDash = function () use ($pdf, $w) {
            $pdf->SetFont('Courier', '', 7);
            $pdf->Cell($w, 4, str_repeat('-', 48), 0, 1, 'C');
        };

        // ── HEADER ──
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell($w, 6, 'SIA Aditya Elektronik', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 7);
        $pdf->Cell($w, 4, 'Faktur Penjualan', 0, 1, 'C');
        $pdf->Ln(1);

        $drawDash();

        // ── INFO NOTA ──
        $metode = $penjualan['metode_pembayaran'] ?? 'Tunai';
        $is_piutang = (stripos($metode, 'piutang') !== false);
        $is_cash = (!$is_piutang && (empty($metode) || $metode === 'Tunai' || stripos($metode, 'cash') !== false));
        $label_bayar = $is_piutang ? 'Piutang (Tempo)' : ($is_cash ? 'Tunai (Cash)' : 'QRIS (Midtrans)');

        // Format tanggal
        $tgl_raw = $penjualan['tanggal'] ?? '';
        $tgl_fmt = $tgl_raw;
        if ($tgl_raw) {
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', $tgl_raw);
            if ($dt)
                $tgl_fmt = $dt->format('d/m/Y H:i');
        }

        $pdf->SetFont('Courier', '', 7);
        $pdf->Cell($w, 4, 'No. Nota : ' . $penjualan['no_nota'], 0, 1, 'L');
        $pdf->Cell($w, 4, 'Tanggal  : ' . $tgl_fmt, 0, 1, 'L');
        $pdf->Cell($w, 4, 'Bayar Via: ' . $label_bayar, 0, 1, 'L');
        if ($is_piutang && !empty($penjualan['nama_pelanggan'])) {
            $pdf->Cell($w, 4, 'Instansi : ' . substr($penjualan['nama_pelanggan'], 0, 22), 0, 1, 'L');
            if (!empty($penjualan['no_telp'])) {
                $pdf->Cell($w, 4, 'No. Telp : ' . $penjualan['no_telp'], 0, 1, 'L');
            }
            if (!empty($penjualan['jatuh_tempo'])) {
                $pdf->Cell($w, 4, 'Jth Tempo: ' . date('d/m/Y', strtotime($penjualan['jatuh_tempo'])), 0, 1, 'L');
            }
        }
        $pdf->Ln(1);

        $drawDash();

        // ── DAFTAR ITEM ──
        $subtotal_kotor = 0;
        $total_hemat = 0;

        foreach ($detail as $d) {
            $nama = $d['nama_barang'];
            $qty = (int) $d['jumlah'];
            $harga_ori = (int) ($d['harga_satuan'] ?? 0);   // harga ASLI tersimpan (setelah update model)
            $diskon_item = (int) ($d['diskon'] ?? 0);
            $harga_jual = $harga_ori - $diskon_item;       // harga setelah diskon per item
            $sub = $qty * $harga_jual;              // = subtotal tersimpan

            $subtotal_kotor += $qty * $harga_ori;
            $total_hemat += $qty * $diskon_item;

            // Baris nama barang (bold)
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell($w, 5, $nama, 0, 1, 'L');

            // Baris qty x harga + subtotal di kanan
            $pdf->SetFont('Courier', '', 7);
            $line_detail = $qty . ' x ' . number_format($harga_ori, 0, ',', '.');
            $sub_str = 'Rp ' . number_format($sub, 0, ',', '.');
            $gap = $w - $pdf->GetStringWidth($line_detail) - $pdf->GetStringWidth($sub_str);
            if ($gap < 1)
                $gap = 1;
            $pdf->Cell($pdf->GetStringWidth($line_detail), 4, $line_detail, 0, 0, 'L');
            $pdf->Cell($gap, 4, '', 0, 0);
            $pdf->Cell($pdf->GetStringWidth($sub_str), 4, $sub_str, 0, 1, 'R');

            // Baris diskon per item (jika ada)
            if ($diskon_item > 0) {
                $pdf->SetFont('Courier', 'I', 6.5);
                $diskon_label = 'Diskon(-Rp ' . number_format($diskon_item, 0, ',', '.') . '/pcs)';
                $pdf->SetTextColor(180, 0, 0);
                $pdf->Cell($w, 4, $diskon_label, 0, 1, 'R');
                $pdf->SetTextColor(0, 0, 0);
            }
        }

        $pdf->Ln(1);
        $drawDash();

        // ── RINGKASAN ──
        $pdf->SetFont('Courier', '', 8);

        // Subtotal (sebelum diskon per item)
        if ($total_hemat > 0) {
            $pdf->Cell($w / 2, 5, 'Sub Total', 0, 0, 'L');
            $pdf->Cell($w / 2, 5, 'Rp ' . number_format($subtotal_kotor, 0, ',', '.'), 0, 1, 'R');

            $pdf->SetTextColor(180, 0, 0);
            $pdf->Cell($w / 2, 4, 'Diskon Item', 0, 0, 'L');
            $pdf->Cell($w / 2, 4, '- Rp ' . number_format($total_hemat, 0, ',', '.'), 0, 1, 'R');
            $pdf->SetTextColor(0, 0, 0);
        }

        // Diskon akhir (selisih total_harga vs subtotal setelah item discount)
        $subtotal_setelah_item = $subtotal_kotor - $total_hemat;
        $diskon_akhir = $subtotal_setelah_item - (int) $penjualan['total_harga'];
        if ($diskon_akhir > 0) {
            $pdf->SetTextColor(180, 0, 0);
            $pdf->Cell($w / 2, 4, 'Diskon Akhir', 0, 0, 'L');
            $pdf->Cell($w / 2, 4, '- Rp ' . number_format($diskon_akhir, 0, ',', '.'), 0, 1, 'R');
            $pdf->SetTextColor(0, 0, 0);
        }

        // Total (bold)
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell($w / 2, 6, 'TOTAL', 0, 0, 'L');
        $pdf->Cell($w / 2, 6, 'Rp ' . number_format($penjualan['total_harga'], 0, ',', '.'), 0, 1, 'R');

        // Metode pembayaran
        $pdf->SetFont('Courier', '', 7.5);
        if ($is_piutang) {
            $total_dibayar = floatval($penjualan['total_dibayar'] ?? 0);
            $sisa_piutang = max(0, (float) $penjualan['total_harga'] - $total_dibayar);
            $dpInfo = $this->model('Penjualan_model')->getInfoDpPenjualan($id);
            $dpLabel = 'Uang Muka (DP)';
            if (!empty($dpInfo['metode_bayar'])) {
                $isDpQris = (stripos($dpInfo['metode_bayar'], 'qris') !== false || stripos($dpInfo['metode_bayar'], 'midtrans') !== false);
                $dpLabel = 'DP (' . ($isDpQris ? 'QRIS' : 'Tunai') . ')';
            }
            $pdf->Cell($w / 2, 4, $dpLabel, 0, 0, 'L');
            $pdf->Cell($w / 2, 4, 'Rp ' . number_format($total_dibayar, 0, ',', '.'), 0, 1, 'R');
            $pdf->SetTextColor(180, 0, 0);
            $pdf->Cell($w / 2, 4, 'Sisa Piutang', 0, 0, 'L');
            $pdf->Cell($w / 2, 4, 'Rp ' . number_format($sisa_piutang, 0, ',', '.'), 0, 1, 'R');
            $pdf->SetTextColor(0, 0, 0);
        } else {
            $pdf->Cell($w / 2, 4, 'Bayar (' . ($is_cash ? 'Cash' : 'QRIS') . ')', 0, 0, 'L');
            $pdf->Cell($w / 2, 4, 'Rp ' . number_format($penjualan['total_harga'], 0, ',', '.'), 0, 1, 'R');
        }

        $pdf->Ln(2);
        $drawDash();

        // ── FOOTER ──
        $pdf->SetFont('Arial', 'I', 7);
        $pdf->Cell($w, 4, 'Terima kasih atas kunjungan Anda!', 0, 1, 'C');
        $pdf->Cell($w, 4, 'Barang yang sudah dibeli tidak dapat dikembalikan.', 0, 1, 'C');

        $pdf->Output('I', 'Struk_' . $penjualan['no_nota'] . '.pdf');
    }

    // Mendapatkan token Midtrans (Dipanggil via AJAX)
    public function getSnapToken()
    {
        header('Content-Type: application/json');

        if (empty($_SESSION['cart'])) {
            echo json_encode(['status' => false, 'error' => 'Keranjang kosong']);
            return;
        }

        $diskon_akhir = (int) ($_POST['diskon'] ?? ($_SESSION['diskon_akhir'] ?? 0));
        $total_tagihan = 0;
        $item_details = [];

        foreach ($_SESSION['cart'] as $item) {
            $total_tagihan += $item['subtotal'];
            $item_details[] = [
                'id' => $item['id_barang'],
                'price' => $item['harga_satuan'],
                'quantity' => $item['jumlah'],
                'name' => substr($item['nama_barang'], 0, 50)
            ];
        }

        if ($diskon_akhir > 0) {
            $total_tagihan = max(0, $total_tagihan - $diskon_akhir);
            $item_details[] = [
                'id' => 'DISCOUNT',
                'price' => -$diskon_akhir,
                'quantity' => 1,
                'name' => 'Diskon Akhir'
            ];
        }

        if ($total_tagihan <= 0) {
            echo json_encode(['status' => false, 'error' => 'Total tagihan tidak valid']);
            return;
        }

        $metode_pembayaran = trim($_POST['metode_pembayaran'] ?? 'Midtrans');
        $metode_dp = trim($_POST['metode_dp'] ?? 'Tunai');
        $gross_amount = $total_tagihan;

        // Jika transaksi Piutang dengan DP via QRIS, tagihkan ke Midtrans hanya sebesar nominal DP-nya
        if ($metode_pembayaran === 'Piutang' && stripos($metode_dp, 'qris') !== false) {
            $dp = (int) preg_replace('/[^0-9]/', '', (string) ($_POST['uang_muka'] ?? '0'));
            if ($dp <= 0 || $dp > $total_tagihan) {
                echo json_encode(['status' => false, 'error' => 'Nominal DP QRIS tidak valid']);
                return;
            }
            $gross_amount = $dp;
            $item_details = [[
                'id' => 'DP-PIUTANG',
                'price' => $dp,
                'quantity' => 1,
                'name' => 'Uang Muka (DP) Penjualan Piutang'
            ]];
        }

        $order_id = "TRX-MD-" . date('ymdHis') . "-" . rand(100, 999);

        $transaction_details = [
            'order_id' => $order_id,
            'gross_amount' => $gross_amount
        ];

        $res = getMidtransSnapToken($transaction_details, $item_details);

        if ($res['status']) {
            echo json_encode(['status' => true, 'token' => $res['token'], 'order_id' => $order_id]);
        } else {
            echo json_encode(['status' => false, 'error' => 'Gagal dari Midtrans: ' . $res['error']]);
        }
    }

    // Memproses data pembayaran ke database dan cetak struk
    public function prosesBayar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $total_harga = (int) ($_POST['total_harga'] ?? 0);
            $metode_pembayaran = $_POST['metode_pembayaran'] ?? 'Tunai';

            $piutangData = [];
            if ($metode_pembayaran === 'Piutang') {
                $uang_muka_clean = floatval(preg_replace('/[^0-9]/', '', (string) ($_POST['uang_muka'] ?? '0')));
                if ($uang_muka_clean > $total_harga) $uang_muka_clean = $total_harga;
                $piutangData = [
                    'nama_pelanggan' => trim($_POST['nama_pelanggan'] ?? ''),
                    'no_telp' => preg_replace('/[^0-9]/', '', trim($_POST['no_telp'] ?? '')),
                    'jatuh_tempo' => !empty($_POST['jatuh_tempo']) ? trim($_POST['jatuh_tempo']) : null,
                    'uang_muka' => $uang_muka_clean,
                    'metode_dp' => trim($_POST['metode_dp'] ?? 'Tunai'),
                    'keterangan_piutang' => trim($_POST['keterangan_piutang'] ?? '')
                ];
            }

            // Simpan transaksi dan ambil ID-nya
            $id_penjualan = $this->model('Penjualan_model')->simpanTransaksi($total_harga, $_SESSION['cart'], $metode_pembayaran, $piutangData);

            if ($id_penjualan > 0) {
                // Kosongkan keranjang belanja & diskon akhir
                unset($_SESSION['cart']);
                unset($_SESSION['diskon_akhir']);

                // Buka tab baru dan kembali ke kasir, disertai pengecekan pop-up blocker
                echo "<script>
                        alert('Transaksi Berhasil! Stok telah dikurangi.');
                        
                        // Buka PDF di tab baru
                        let struk = window.open('" . BASEURL . "/penjualan/cetakStruk/" . $id_penjualan . "', '_blank');
                        
                        // Cek apakah browser memblokir tab baru tersebut
                        if (!struk || struk.closed || typeof struk.closed == 'undefined') {
                            alert('Browser memblokir struk! Silakan lihat di pojok kanan atas browser (Address Bar), klik ikon peringatan pop-up, lalu pilih \"Always allow pop-ups\" agar ke depannya struk otomatis terbuka.');
                        }
                        
                        // Redirect halaman utama kembali ke kasir
                        window.location.href = '" . BASEURL . "/penjualan';
                      </script>";
                exit;
            }
        }
    }

    // Menampilkan halaman laporan riwayat penjualan
    public function laporan()
    {
        // Tangkap parameter filter (mendukung GET maupun POST)
        $keyword = $_GET['keyword'] ?? ($_POST['keyword'] ?? '');
        $tgl_mulai = $_GET['tgl_mulai'] ?? ($_POST['tgl_mulai'] ?? '');
        $tgl_selesai = $_GET['tgl_selesai'] ?? ($_POST['tgl_selesai'] ?? '');
        $metode = $_GET['metode'] ?? ($_POST['metode'] ?? '');

        $data['judul'] = 'Laporan Penjualan';
        $data['laporan'] = $this->model('Penjualan_model')->getAllPenjualan($keyword, $tgl_mulai, $tgl_selesai, $metode);
        $data['keyword'] = $keyword;
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;
        $data['metode'] = $metode;

        // Statistik Ringkasan Periode Terfilter
        $total_omset = 0;
        $total_cash = 0;
        $total_qris = 0;
        $total_piutang = 0;
        foreach ($data['laporan'] as $row) {
            $total_omset += $row['total_harga'];
            $m = strtolower(trim($row['metode_pembayaran'] ?? ''));
            $is_piutang = (strpos($m, 'piutang') !== false || strpos($m, 'kredit') !== false || strpos($m, 'tempo') !== false);
            $is_cash = !$is_piutang && (empty($m) || $m === 'tunai' || strpos($m, 'cash') !== false);
            if ($is_piutang) {
                $total_piutang += $row['total_harga'];
            } elseif ($is_cash) {
                $total_cash += $row['total_harga'];
            } else {
                $total_qris += $row['total_harga'];
            }
        }
        $data['total_omset'] = $total_omset;
        $data['total_cash'] = $total_cash;
        $data['total_qris'] = $total_qris;
        $data['total_piutang'] = $total_piutang;
        $data['total_trx'] = count($data['laporan']);

        $this->view('templates/header', $data);
        $this->view('penjualan/laporan', $data);
        $this->view('templates/footer');
    }

    // Mencetak Rekap Seluruh Penjualan menggunakan FPDF
    public function cetakLaporanPdf()
    {
        $keyword = $_GET['keyword'] ?? '';
        $tgl_mulai = $_GET['tgl_mulai'] ?? '';
        $tgl_selesai = $_GET['tgl_selesai'] ?? '';
        $metode = $_GET['metode'] ?? '';

        $laporan = $this->model('Penjualan_model')->getAllPenjualan($keyword, $tgl_mulai, $tgl_selesai, $metode);

        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();

        $pdf->SetFont('Arial', 'B', 15);
        $pdf->Cell(0, 8, 'LAPORAN REKAPITULASI PENJUALAN', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, 'SIA Aditya Elektronik', 0, 1, 'C');

        // Keterangan Filter
        $infoFilter = 'Tanggal Cetak: ' . date('d/m/Y H:i');
        if (!empty($tgl_mulai) || !empty($tgl_selesai)) {
            $infoFilter .= ' | Periode: ' . (!empty($tgl_mulai) ? date('d/m/Y', strtotime($tgl_mulai)) : 'Awal') . ' s/d ' . (!empty($tgl_selesai) ? date('d/m/Y', strtotime($tgl_selesai)) : 'Sekarang');
        }
        if (!empty($metode)) {
            $infoFilter .= ' | Metode: ' . $metode;
        }
        if (!empty($keyword)) {
            $infoFilter .= ' | Kata Kunci: "' . $keyword . '"';
        }

        $pdf->SetFont('Arial', 'I', 8.5);
        $pdf->Cell(0, 6, $infoFilter, 0, 1, 'C');
        $pdf->Ln(3);

        // Header Tabel (Total Lebar = 190mm)
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(220, 230, 245);
        $pdf->Cell(8, 8, 'No', 1, 0, 'C', true);
        $pdf->Cell(34, 8, 'No. Nota', 1, 0, 'C', true);
        $pdf->Cell(28, 8, 'Waktu', 1, 0, 'C', true);
        $pdf->Cell(22, 8, 'Metode', 1, 0, 'C', true);
        $pdf->Cell(68, 8, 'Barang Terjual', 1, 0, 'C', true);
        $pdf->Cell(30, 8, 'Total (Rp)', 1, 1, 'C', true);

        // Isi Tabel
        $pdf->SetFont('Arial', '', 8.5);
        $no = 1;
        $grand_total = 0;
        $total_cash = 0;
        $total_qris = 0;
        $total_piutang = 0;

        if (empty($laporan)) {
            $pdf->Cell(190, 10, 'Tidak ada transaksi penjualan yang sesuai.', 1, 1, 'C');
        } else {
            foreach ($laporan as $row) {
                $grand_total += $row['total_harga'];
                $m = strtolower(trim($row['metode_pembayaran'] ?? ''));
                $is_piutang = (strpos($m, 'piutang') !== false || strpos($m, 'kredit') !== false || strpos($m, 'tempo') !== false);
                $is_cash = !$is_piutang && (empty($m) || $m === 'tunai' || strpos($m, 'cash') !== false);
                if ($is_piutang) {
                    $dpNom = floatval($row['nominal_dp'] ?? 0);
                    $dpMetRaw = strtolower(trim($row['metode_dp'] ?? ''));
                    $dpLbl = ($dpNom > 0) ? ((strpos($dpMetRaw, 'qris') !== false || strpos($dpMetRaw, 'midtrans') !== false) ? 'DP QRIS' : 'DP Tunai') : 'No DP';
                    $label_metode = 'Piutang (' . $dpLbl . ')';
                    $total_piutang += $row['total_harga'];
                } elseif ($is_cash) {
                    $label_metode = 'Cash';
                    $total_cash += $row['total_harga'];
                } else {
                    $label_metode = 'QRIS (Midtrans)';
                    $total_qris += $row['total_harga'];
                }

                $barang = $row['daftar_barang'] ?? '-';
                if (strlen($barang) > 38) {
                    $barang = substr($barang, 0, 38) . '...';
                }

                $pdf->Cell(8, 7, $no++, 1, 0, 'C');
                $pdf->Cell(34, 7, $row['no_nota'], 1, 0, 'C');
                $pdf->Cell(28, 7, date('d/m/Y H:i', strtotime($row['tanggal'])), 1, 0, 'C');
                $pdf->Cell(22, 7, $label_metode, 1, 0, 'C');
                $pdf->Cell(68, 7, $barang, 1, 0, 'L');
                $pdf->Cell(30, 7, number_format($row['total_harga'], 0, ',', '.'), 1, 1, 'R');
            }
        }

        // Baris Total Breakdown
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Cell(160, 7, 'TOTAL PENJUALAN TUNAI (CASH)', 1, 0, 'R', true);
        $pdf->Cell(30, 7, 'Rp ' . number_format($total_cash, 0, ',', '.'), 1, 1, 'R', true);

        $pdf->Cell(160, 7, 'TOTAL PENJUALAN QRIS (MIDTRANS GATEWAY)', 1, 0, 'R', true);
        $pdf->Cell(30, 7, 'Rp ' . number_format($total_qris, 0, ',', '.'), 1, 1, 'R', true);

        $pdf->Cell(160, 7, 'TOTAL PENJUALAN PIUTANG (KREDIT)', 1, 0, 'R', true);
        $pdf->Cell(30, 7, 'Rp ' . number_format($total_piutang, 0, ',', '.'), 1, 1, 'R', true);

        $pdf->SetFillColor(215, 230, 255);
        $pdf->Cell(160, 8, 'GRAND TOTAL PENJUALAN', 1, 0, 'R', true);
        $pdf->Cell(30, 8, 'Rp ' . number_format($grand_total, 0, ',', '.'), 1, 1, 'R', true);

        $pdf->Output('I', 'Laporan_Penjualan.pdf');
    }

    // Fungsi khusus untuk Live Search / Filter via AJAX
    public function cariLaporanAjax()
    {
        $keyword = $_POST['keyword'] ?? '';
        $tgl_mulai = $_POST['tgl_mulai'] ?? '';
        $tgl_selesai = $_POST['tgl_selesai'] ?? '';
        $metode = $_POST['metode'] ?? '';

        $laporan = $this->model('Penjualan_model')->getAllPenjualan($keyword, $tgl_mulai, $tgl_selesai, $metode);

        $no = 1;
        if (empty($laporan)) {
            echo '<tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="fas fa-receipt fs-2 text-secondary opacity-50 mb-2 d-block"></i>
                        Tidak ada transaksi yang cocok dengan filter pencarian.
                    </td>
                  </tr>';
            return;
        }

        foreach ($laporan as $row) {
            $tanggal = date('d M Y', strtotime($row['tanggal']));
            $jam = date('H:i', strtotime($row['tanggal']));
            $barang = !empty($row['daftar_barang']) ? htmlspecialchars($row['daftar_barang']) : '-';
            $total = number_format($row['total_harga'], 0, ',', '.');
            $urlStruk = BASEURL . '/penjualan/cetakStruk/' . $row['id_penjualan'];
            $nota = htmlspecialchars($row['no_nota']);

            $m = strtolower(trim($row['metode_pembayaran'] ?? ''));
            $is_piutang = (strpos($m, 'piutang') !== false || strpos($m, 'kredit') !== false || strpos($m, 'tempo') !== false);
            $is_cash = !$is_piutang && (empty($m) || $m === 'tunai' || strpos($m, 'cash') !== false);
            if ($is_piutang) {
                $dpNom = floatval($row['nominal_dp'] ?? 0);
                $dpMetRaw = strtolower(trim($row['metode_dp'] ?? ''));
                $isDpQris = ($dpNom > 0 && (strpos($dpMetRaw, 'qris') !== false || strpos($dpMetRaw, 'midtrans') !== false || strpos($dpMetRaw, 'transfer') !== false));
                $dpText = ($dpNom > 0)
                    ? ('DP: Rp ' . number_format($dpNom, 0, ',', '.') . ' (' . ($isDpQris ? 'QRIS' : 'Tunai') . ')')
                    : 'Tanpa DP';
                $badgeMetode = '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fw-semibold"><i class="fas fa-hand-holding-dollar me-1"></i> Piutang</span>'
                             . '<small class="d-block text-muted mt-1" style="font-size: 0.72rem;">' . $dpText . '</small>';
            } elseif ($is_cash) {
                $badgeMetode = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill fw-semibold"><i class="fas fa-money-bill-wave me-1"></i> Cash</span>';
            } else {
                $badgeMetode = '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill fw-semibold"><i class="fas fa-qrcode me-1"></i> QRIS (Midtrans)</span>';
            }

            echo '<tr>
                    <td class="text-center text-muted fw-bold">' . $no++ . '</td>
                    <td>
                        <span class="badge-nota">
                            <i class="fas fa-receipt text-secondary"></i> ' . $nota . '
                        </span>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">
                            <i class="far fa-calendar me-1 text-muted"></i>' . $tanggal . '
                        </div>
                        <small class="text-muted">
                            <i class="far fa-clock me-1"></i>' . $jam . ' WIB
                        </small>
                    </td>
                    <td class="text-center">' . $badgeMetode . '</td>
                    <td>
                        <span class="text-dark fw-medium" style="line-height: 1.4;">' . $barang . '</span>
                    </td>
                    <td class="text-end fw-bold text-dark fs-6">Rp ' . $total . '</td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 fw-semibold shadow-sm btn-detail-trx me-1" data-id="' . $row['id_penjualan'] . '">
                            <i class="fas fa-eye me-1"></i> Detail & HPP
                        </button>
                        <a href="' . $urlStruk . '" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-1 fw-semibold shadow-sm">
                            <i class="fas fa-print me-1"></i> Struk
                        </a>
                    </td>
                  </tr>';
        }
    }

    /**
     * Endpoint AJAX untuk mengambil rincian penjualan, HPP snapshot terkunci, dan laba kotor
     */
    public function getDetailAjax($id)
    {
        header('Content-Type: application/json; charset=utf-8');
        $id = (int)$id;
        $penjualan = $this->model('Penjualan_model')->getPenjualanById($id);
        if (!$penjualan) {
            echo json_encode(['status' => false, 'pesan' => 'Transaksi tidak ditemukan']);
            return;
        }

        $items = $this->model('Penjualan_model')->getDetailPenjualan($id);
        $totalHpp = 0;
        $detailList = [];

        foreach ($items as $it) {
            $qty = (int) $it['jumlah'];
            $hargaSatuan = (float) $it['harga_satuan'];
            $diskon = (float) ($it['diskon'] ?? 0);
            $subtotal = (float) $it['subtotal'];
            $hppPerUnit = (float) ($it['harga_beli'] ?? 0);
            $totalHppItem = $hppPerUnit * $qty;
            $labaItem = $subtotal - $totalHppItem;

            $totalHpp += $totalHppItem;

            $detailList[] = [
                'id_detail'     => $it['id_detail'],
                'nama_barang'   => $it['nama_barang'],
                'jumlah'        => $qty,
                'harga_satuan'  => $hargaSatuan,
                'diskon'        => $diskon,
                'subtotal'      => $subtotal,
                'hpp_snapshot'  => $hppPerUnit,
                'total_hpp'     => $totalHppItem,
                'laba_kotor'    => $labaItem,
            ];
        }

        $totalPenjualan = (float) $penjualan['total_harga'];
        $labaKotorTotal = $totalPenjualan - $totalHpp;
        $marginPersen = ($totalPenjualan > 0) ? round(($labaKotorTotal / $totalPenjualan) * 100, 1) : 0;

        $dpInfo = (stripos($penjualan['metode_pembayaran'] ?? '', 'piutang') !== false)
            ? $this->model('Penjualan_model')->getInfoDpPenjualan($id)
            : null;

        echo json_encode([
            'status' => true,
            'data'   => [
                'penjualan' => $penjualan,
                'dp_info'   => $dpInfo,
                'items'     => $detailList,
                'ringkasan' => [
                    'total_penjualan' => $totalPenjualan,
                    'total_hpp'       => $totalHpp,
                    'total_laba'      => $labaKotorTotal,
                    'margin_persen'   => $marginPersen
                ]
            ]
        ]);
    }

    /**
     * Endpoint Kasir untuk AI Visual Search / Scan Foto Barang
     */
    public function scanBarangAi()
    {
        // Pastikan response berupa JSON
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => false, 'message' => 'Metode request tidak diizinkan.']);
            return;
        }

        $base64Image = '';
        $mimeType = 'image/jpeg';

        // 1. Ambil file gambar (upload file atau webcam base64)
        if (isset($_FILES['foto_barang']) && $_FILES['foto_barang']['error'] === UPLOAD_ERR_OK) {
            $tmpPath = $_FILES['foto_barang']['tmp_name'];
            $fileData = file_get_contents($tmpPath);
            $mimeType = mime_content_type($tmpPath) ?: 'image/jpeg';
            $base64Image = base64_encode($fileData);
        } elseif (!empty($_POST['image_base64'])) {
            $raw = $_POST['image_base64'];
            if (preg_match('/^data:(image\/[a-zA-Z0-9\+\-\.]+);base64,(.*)$/', $raw, $matches)) {
                $mimeType = $matches[1];
                $base64Image = $matches[2];
            } else {
                $base64Image = $raw;
            }
        }

        if (empty($base64Image)) {
            echo json_encode(['status' => false, 'message' => 'Foto barang tidak ditemukan. Silakan upload atau ambil foto.']);
            return;
        }

        // 2. Ambil semua barang dari database toko agar AI tahu persis apa saja yang kita jual
        $allBarang = $this->model('Barang_model')->getAllBarang();
        $namaBarangList = [];
        foreach ($allBarang as $b) {
            $namaBarangList[] = [
                'id_barang' => $b['id_barang'],
                'nama' => $b['nama_barang'],
                'kode' => $b['kode_barang'],
                'stok' => $b['stok'],
                'harga' => $b['harga_jual']
            ];
        }

        // 3. Ambil API Key Gemini (dari constant atau inputan kasir)
        $apiKey = defined('GEMINI_API_KEY') && !empty(GEMINI_API_KEY) ? GEMINI_API_KEY : '';
        if (!empty($_POST['custom_api_key'])) {
            $apiKey = trim($_POST['custom_api_key']);
        }

        $analysis = null;
        $geminiError = '';

        // 4. Jika API key tersedia, panggil Gemini API dengan katalog database toko
        if (!empty($apiKey)) {
            $resultAi = $this->callGeminiVision($base64Image, $mimeType, $apiKey, $namaBarangList);
            if (isset($resultAi['error'])) {
                $geminiError = $resultAi['error'];
            } else {
                $analysis = $resultAi;
            }
        }

        // 5. Jika API Gemini gagal atau mode pencocokan cerdas database toko
        if (!$analysis || empty($analysis['kategori'])) {
            $simulasiTargetId = !empty($_POST['simulasi_barang_id']) ? (int) $_POST['simulasi_barang_id'] : 0;
            $customKeyword = !empty($_POST['custom_keyword']) ? trim($_POST['custom_keyword']) : '';
            $fileName = !empty($_POST['file_name']) ? trim($_POST['file_name']) : '';

            // Deteksi apakah nama file adalah foto dari kamera (Foto_Kamera_Kasir_xxx) - jika iya, abaikan
            $isKameraFile = (stripos($fileName, 'Foto_Kamera') !== false || stripos($fileName, 'kamera') !== false);

            $selectedItem = null;

            // 5a. Prioritas 1: Jika kasir memilih barang dari dropdown
            if ($simulasiTargetId > 0) {
                $selectedItem = $this->model('Barang_model')->getBarangById($simulasiTargetId);
            }

            // 5b. Prioritas 2: Jika kasir mengetik kata kunci barang
            if (!$selectedItem && !empty($customKeyword)) {
                $foundKeyword = $this->model('Barang_model')->cariDataBarang($customKeyword);
                if (!empty($foundKeyword)) {
                    $selectedItem = $foundKeyword[0];
                }
            }

            // 5c. Prioritas 3: Deteksi dari nama file HANYA jika bukan file kamera generik
            if (!$selectedItem && !empty($fileName) && !$isKameraFile) {
                $cleanName = strtolower(preg_replace('/[^a-zA-Z0-9\s]/', ' ', pathinfo($fileName, PATHINFO_FILENAME)));
                foreach ($allBarang as $b) {
                    $namaB = strtolower($b['nama_barang']);
                    $tokensB = explode(' ', $namaB);
                    foreach ($tokensB as $tb) {
                        if (strlen($tb) >= 3 && strpos($cleanName, $tb) !== false) {
                            $selectedItem = $b;
                            break 2;
                        }
                    }
                }
            }

            // Susun analysis
            if ($selectedItem) {
                $analysis = [
                    'kategori' => 'Katalog Toko',
                    'tipe' => $selectedItem['nama_barang'],
                    'merk' => '',
                    'warna' => 'Sesuai Fisik Produk',
                    'deskripsi' => 'Dicocokkan sesuai katalog toko: ' . $selectedItem['nama_barang'] . ' (Kode: ' . $selectedItem['kode_barang'] . ')',
                    'keywords' => array_filter(explode(' ', strtolower($selectedItem['nama_barang']))),
                    'matched_item_id' => $selectedItem['id_barang']
                ];
                $analysisSource = 'Pencocokan Katalog Toko';
            } else if (!empty($customKeyword)) {
                $analysis = [
                    'kategori' => 'Produk Tidak Tersedia',
                    'tipe' => ucfirst($customKeyword),
                    'merk' => '',
                    'warna' => 'Sesuai Foto',
                    'deskripsi' => 'Barang "' . htmlspecialchars($customKeyword) . '" saat ini tidak ditemukan di stok toko.',
                    'keywords' => [$customKeyword],
                    'matched_item_id' => 0
                ];
                $analysisSource = 'Pencocokan Katalog Toko';
            } else {
                // Tidak ada keyword sama sekali (foto langsung dari kamera tanpa keyword)
                // Tampilkan semua barang toko sebagai alternatif pencarian
                $analysis = [
                    'kategori' => 'Pemindaian Foto',
                    'tipe' => 'Analisis Visual',
                    'merk' => '',
                    'warna' => 'Sesuai Foto',
                    'deskripsi' => 'Foto berhasil dipindai. Masukkan kata kunci atau pilih barang dari dropdown untuk memperhalus pencarian.',
                    'keywords' => array_map(function ($b) {
                        return strtolower($b['nama_barang']);
                    }, array_slice($allBarang, 0, 15)),
                    'matched_item_id' => 0
                ];
                $analysisSource = 'Pencocokan Katalog Toko';
            }
        } else {
            $usedModel = $analysis['_model_used'] ?? 'Online';
            $analysisSource = 'Google Gemini AI (' . $usedModel . ')';

            // Perbaikan post-processing: jika AI tidak menemukan matched_item_id tapi
            // keywords / tipe / kategori nya cocok dengan nama barang di katalog -> bantu cocokkan
            if (empty($analysis['matched_item_id']) || $analysis['matched_item_id'] == 0) {
                $aiKeywords = $analysis['keywords'] ?? [];
                if (!empty($analysis['tipe']))
                    $aiKeywords[] = $analysis['tipe'];
                if (!empty($analysis['kategori']))
                    $aiKeywords[] = $analysis['kategori'];

                // Cari dari katalog berdasarkan setiap keyword dari AI
                foreach ($aiKeywords as $akw) {
                    $akwClean = strtolower(trim($akw));
                    if (strlen($akwClean) < 3)
                        continue;
                    foreach ($allBarang as $b) {
                        $namaB = strtolower($b['nama_barang']);
                        // Cocokkan jika nama barang mengandung keyword AI atau sebaliknya
                        if (strpos($namaB, $akwClean) !== false || strpos($akwClean, $namaB) !== false) {
                            $analysis['matched_item_id'] = $b['id_barang'];
                            if (empty($analysis['tipe']) || stripos($analysis['tipe'], 'foto') !== false || stripos($analysis['tipe'], 'kamera') !== false) {
                                $analysis['tipe'] = $b['nama_barang'];
                            }
                            break 2;
                        }
                    }
                }
            }

            // Bersihkan field tipe/merk jika masih mengandung nama file kamera
            foreach (['tipe', 'merk'] as $field) {
                if (
                    !empty($analysis[$field]) &&
                    (stripos($analysis[$field], 'Foto_Kamera') !== false ||
                        stripos($analysis[$field], 'kamera') !== false ||
                        preg_match('/^[A-Z0-9_]{15,}$/i', $analysis[$field]))
                ) {
                    $analysis[$field] = '';
                }
            }
        }



        // 6. Pencarian barang di database kasir berdasarkan rekomendasi AI
        $keywords = $analysis['keywords'] ?? [];
        if (!empty($analysis['kategori']))
            $keywords[] = $analysis['kategori'];
        if (!empty($analysis['tipe']))
            $keywords[] = $analysis['tipe'];
        if (!empty($analysis['warna']))
            $keywords[] = $analysis['warna'];
        if (!empty($analysis['merk']))
            $keywords[] = $analysis['merk'];

        $hasilCari = $this->model('Barang_model')->cariBarangByAiKeywords(
            $keywords,
            $analysis['kategori'] ?? '',
            $analysis['merk'] ?? ''
        );

        // Jika AI sudah menemukan rekomendasi id_barang spesifik dari katalog kita
        if (!empty($analysis['matched_item_id'])) {
            $matchedBarang = $this->model('Barang_model')->getBarangById($analysis['matched_item_id']);
            if ($matchedBarang) {
                // Pastikan berada di posisi paling atas exact
                $filteredExact = array_filter($hasilCari['exact'], function ($x) use ($matchedBarang) {
                    return $x['id_barang'] != $matchedBarang['id_barang'];
                });
                array_unshift($filteredExact, $matchedBarang);
                $hasilCari['exact'] = $filteredExact;
            }
        }

        // Pastikan tidak ada duplikasi antara Opsi 1 (Sama Persis) dan Opsi 2 (Alternatif)
        $exactIds = array_column($hasilCari['exact'], 'id_barang');
        $hasilCari['alternatives'] = array_values(array_filter($hasilCari['alternatives'], function ($x) use ($exactIds) {
            return !in_array($x['id_barang'], $exactIds);
        }));

        echo json_encode([
            'status' => true,
            'source' => $analysisSource,
            'analysis' => $analysis,
            'exact' => array_values($hasilCari['exact']),
            'alternatives' => array_values($hasilCari['alternatives'])
        ]);
        exit;
    }

    private function callGeminiVision($base64Image, $mimeType, $apiKey, $katalogToko = [])
    {
        $katalogJson = json_encode(array_slice($katalogToko, 0, 150));

        $prompt = "Anda adalah sistem AI kasir toko serba ada / toko elektrik / toko bangunan Indonesia yang sangat cerdas.

TUGAS UTAMA:
1. Identifikasi SECARA VISUAL objek di foto: nama barang dalam Bahasa Indonesia, kategori fungsional, merk (jika terlihat), warna, dan bentuk fisiknya.
2. Cocokkan objek tersebut ke KATALOG PRODUK TOKO berikut:
{$katalogJson}

ATURAN PENCOCOKAN (SANGAT PENTING - BACA DENGAN CERMAT):
- Gunakan PENCOCOKAN VISUAL FUZZY, bukan kesamaan nama persis.
- Jika foto menunjukkan senter/flashlight -> cari item katalog yang mengandung kata: senter, flashlight, lampu senter, torch
- Jika foto menunjukkan saklar/stop kontak -> cari: saklar, stop kontak, switch, colokan
- Jika foto menunjukkan kabel -> cari: kabel, NYA, NYM, wire
- Jika foto menunjukkan lampu bohlam -> cari: lampu, bohlam, bulb, LED, TL
- Intinya: COCOKKAN BERDASARKAN FUNGSI DAN BENTUK VISUAL, bukan merk persis.
- Jika ada barang di katalog yang MIRIP bentuk/fungsi/kategorinya dengan objek di foto, WAJIB isi matched_item_id dengan id_barang tersebut dan is_sold_in_store = true.
- Hanya isi matched_item_id = 0 jika benar-benar tidak ada produk serupa SAMA SEKALI di katalog.
- Untuk field 'keywords': isi dengan kata-kata umum Bahasa Indonesia yang mendeskripsikan fungsi barang (contoh: senter, lampu portabel, penerangan genggam).
- Untuk field 'tipe': isi nama jenis barang yang deskriptif seperti 'Senter LED', 'Saklar Dinding', 'Kabel NYA 2.5mm' - JANGAN pernah isi dengan nama file gambar atau karakter random.
- Untuk field 'merk': isi nama merk yang terlihat di foto, atau kosongkan jika tidak terlihat jelas. JANGAN isi dengan nama file.

FORMAT OUTPUT (JSON valid, tanpa markdown/kode blok, tanpa teks tambahan):
{
  \"kategori\": \"kategori fungsional barang di foto (contoh: Alat Penerangan)\",
  \"tipe\": \"nama jenis barang deskriptif (contoh: Senter LED Tactical)\",
  \"merk\": \"nama merk jika terlihat, kosong jika tidak\",
  \"warna\": \"warna dominan fisik objek\",
  \"deskripsi\": \"deskripsi singkat 1 kalimat tentang barang di foto\",
  \"keywords\": [\"kata kunci fungsi 1\", \"kata kunci fungsi 2\", \"kata kunci fungsi 3\"],
  \"matched_item_id\": 0,
  \"is_sold_in_store\": false
}";

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data' => $base64Image
                            ]
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.1,
                'response_mime_type' => 'application/json'
            ]
        ];

        // Model generasi Gemini yang didukung dan aktif
        $candidateModels = [
            'gemini-3.5-flash',
            'gemini-3.5-flash-lite',
            'gemini-3.8-flash',
            'gemini-3-flash-preview',
            'gemini-2.5-flash',
            'gemini-flash-latest'
        ];

        $lastError = '';

        foreach ($candidateModels as $modelName) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key=" . urlencode($apiKey);

            $headers = [
                'Content-Type: application/json',
                'x-goog-api-key: ' . $apiKey
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_TIMEOUT, 25);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                return ['error' => 'Koneksi cURL gagal: ' . $curlErr];
            }

            if ($httpCode === 200 && $response) {
                $data = json_decode($response, true);
                $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $cleanJson = trim(preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($rawText)));
                $parsed = json_decode($cleanJson, true);
                if (is_array($parsed)) {
                    $parsed['_model_used'] = $modelName;
                    return $parsed;
                }
            }

            $resErr = json_decode($response, true);
            $lastError = $resErr['error']['message'] ?? ('HTTP ' . $httpCode);

            // Jika error autentikasi fatal atau invalid key, hentikan percobaan
            if (strpos($lastError, 'API key not valid') !== false) {
                break;
            }
        }

        return ['error' => 'Semua model Gemini gagal dihubungi. Error terakhir: ' . $lastError];
    }
}
