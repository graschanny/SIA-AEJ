<?php

class Barang extends Controller
{
    public function __construct()
    {
        $this->requireAuth(['admin', 'kasir', 'gudang']);
    }

    // Menampilkan halaman daftar barang
    public function index()
    {
        $data['judul'] = 'Daftar Master Barang';

        // Memanggil model dan dimasukkan ke key 'barang'
        $data['barang'] = $this->model('Barang_model')->getAllBarang();

        // Memuat tampilan
        $this->view('templates/header', $data);
        $this->view('barang/index', $data);
        $this->view('templates/footer');
    }

    // Menampilkan form tambah barang
    public function tambah()
    {
        $data['judul'] = 'Tambah Barang';

        $this->view('templates/header', $data);
        $this->view('barang/tambah', $data);
        $this->view('templates/footer');
    }

    // Memproses penyimpanan data barang baru
    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $fotoName = null;
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                if (in_array($ext, $allowed)) {
                    $fotoName = 'brg_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $targetDir = __DIR__ . '/../../public/img/barang/';
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    move_uploaded_file($_FILES['foto']['tmp_name'], $targetDir . $fotoName);
                }
            }

            // Sanitasi input barcode dan deteksi jika barcode tidak sengaja ter-scan ke kolom stok
            $barcode = trim($_POST['barcode'] ?? '');
            $rawStok = trim((string) ($_POST['stok'] ?? '0'));

            if (strlen($rawStok) >= 8 || (is_numeric($rawStok) && (float) $rawStok > 1000000)) {
                // User tidak sengaja men-scan barcode ke input stok
                if (empty($barcode)) {
                    $barcode = $rawStok;
                }
                $stok = 0;
            } else {
                $stok = max(0, min(1000000, (int) $rawStok));
            }

            $rawHargaBeli = preg_replace('/[^0-9]/', '', (string) ($_POST['harga_beli'] ?? ''));
            $rawHargaJual = preg_replace('/[^0-9]/', '', (string) ($_POST['harga_jual'] ?? ''));
            $namaBarang   = trim($_POST['nama_barang'] ?? '');

            if ($namaBarang === '' || $rawHargaBeli === '' || $rawHargaJual === '' || $rawStok === '') {
                $_SESSION['flash_barang'] = [
                    'type' => 'danger',
                    'pesan' => 'Nama barang, harga beli, harga jual, dan stok awal wajib diisi.'
                ];
                header('Location: ' . BASEURL . '/barang/tambah');
                exit;
            }

            $harga_beli = max(0, min(2000000000, (int) $rawHargaBeli));
            $harga_jual = max(0, min(2000000000, (int) $rawHargaJual));
            $harga_diskon = max(0, min(2000000000, (int) preg_replace('/[^0-9]/', '', (string) ($_POST['harga_diskon'] ?? 0))));

            // Petakan semua data dari form ke dalam array $data
            $data = [
                'kode_barang' => trim($_POST['kode_barang'] ?? ''),
                'barcode' => $barcode,
                'nama_barang' => $namaBarang,
                'foto' => $fotoName,
                'harga_beli' => $harga_beli,
                'harga_jual' => $harga_jual,
                'harga_diskon' => $harga_diskon,
                'stok' => $stok
            ];

            try {
                if ($this->model('Barang_model')->tambahDataBarang($data) > 0) {
                    $_SESSION['flash_barang'] = [
                        'type' => 'success',
                        'pesan' => 'Data barang <strong>' . htmlspecialchars($data['nama_barang']) . '</strong> berhasil ditambahkan.'
                    ];
                } else {
                    $_SESSION['flash_barang'] = [
                        'type' => 'warning',
                        'pesan' => 'Data barang tidak tersimpan. Pastikan data terisi dengan benar.'
                    ];
                }
            } catch (\Exception $e) {
                $_SESSION['flash_barang'] = [
                    'type' => 'danger',
                    'pesan' => 'Gagal menyimpan barang: ' . htmlspecialchars($e->getMessage())
                ];
            }

            header('Location: ' . BASEURL . '/barang');
            exit;
        }
    }

    // Menampilkan form ubah data barang berdasarkan ID
    public function ubah($id)
    {
        $data['judul'] = 'Ubah Data Barang';

        // Mengambil data barang spesifik yang akan diedit
        $data['barang'] = $this->model('Barang_model')->getBarangById($id);

        // Memuat tampilan form ubah
        $this->view('templates/header', $data);
        $this->view('barang/ubah', $data);
        $this->view('templates/footer');
    }

    // Memproses *update* data dari form ubah barang
    public function ubahData()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id_barang'];
            $barangLama = $this->model('Barang_model')->getBarangById($id);

            // Sanitasi input barcode dan deteksi jika barcode tidak sengaja ter-scan ke kolom stok
            $barcode = trim($_POST['barcode'] ?? '');
            $rawStok = trim((string) ($_POST['stok'] ?? '0'));

            if (strlen($rawStok) >= 8 || (is_numeric($rawStok) && (float) $rawStok > 1000000)) {
                if (empty($barcode)) {
                    $barcode = $rawStok;
                }
                $stok = $barangLama['stok'] ?? 0;
            } else {
                $stok = max(0, min(1000000, (int) $rawStok));
            }

            $harga_beli = max(0, min(2000000000, (int) preg_replace('/[^0-9]/', '', (string) ($_POST['harga_beli'] ?? 0))));
            $harga_jual = max(0, min(2000000000, (int) preg_replace('/[^0-9]/', '', (string) ($_POST['harga_jual'] ?? 0))));
            $harga_diskon = max(0, min(2000000000, (int) preg_replace('/[^0-9]/', '', (string) ($_POST['harga_diskon'] ?? 0))));

            // Petakan semua data POST, termasuk id_barang untuk klausa WHERE
            $data = [
                'id_barang' => $id,
                'kode_barang' => trim($_POST['kode_barang'] ?? ''),
                'barcode' => $barcode,
                'nama_barang' => trim($_POST['nama_barang'] ?? ''),
                'harga_beli' => $harga_beli,
                'harga_jual' => $harga_jual,
                'harga_diskon' => $harga_diskon,
                'stok' => $stok
            ];

            // Cek jika kasir/admin memilih hapus foto
            if (!empty($_POST['hapus_foto']) && $_POST['hapus_foto'] == '1') {
                if ($barangLama && !empty($barangLama['foto'])) {
                    $oldPath = __DIR__ . '/../../public/img/barang/' . $barangLama['foto'];
                    if (file_exists($oldPath))
                        @unlink($oldPath);
                }
                $data['foto'] = null;
            }

            // Cek jika ada unggahan foto baru
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                if (in_array($ext, $allowed)) {
                    $fotoName = 'brg_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $targetDir = __DIR__ . '/../../public/img/barang/';
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetDir . $fotoName)) {
                        // Hapus foto lama jika ada
                        if ($barangLama && !empty($barangLama['foto'])) {
                            $oldPath = $targetDir . $barangLama['foto'];
                            if (file_exists($oldPath))
                                @unlink($oldPath);
                        }
                        $data['foto'] = $fotoName;
                    }
                }
            }

            // Jalankan model update
            try {
                $this->model('Barang_model')->ubahDataBarang($data);
                $_SESSION['flash_barang'] = [
                    'type' => 'success',
                    'pesan' => 'Data barang <strong>' . htmlspecialchars($data['nama_barang']) . '</strong> berhasil diperbarui.'
                ];
            } catch (\Exception $e) {
                $_SESSION['flash_barang'] = [
                    'type' => 'danger',
                    'pesan' => 'Gagal memperbarui barang: ' . htmlspecialchars($e->getMessage())
                ];
            }

            header('Location: ' . BASEURL . '/barang');
            exit;
        }
    }

    // Cadangan method pengolah data lama (jika form mengarah ke sini)
    public function prosesUbah()
    {
        if ($this->model('Barang_model')->ubahDataBarang($_POST) > 0) {
            header('Location: ' . BASEURL . '/barang');
            exit;
        } else {
            header('Location: ' . BASEURL . '/barang');
            exit;
        }
    }

    // Menghapus data barang
    public function hapus($id)
    {
        $result = $this->model('Barang_model')->hapusDataBarang($id);
        if ($result['status']) {
            $_SESSION['flash_barang'] = [
                'type' => 'success',
                'pesan' => $result['message']
            ];
        } else {
            $_SESSION['flash_barang'] = [
                'type' => 'danger',
                'pesan' => $result['message']
            ];
        }
        header('Location: ' . BASEURL . '/barang');
        exit;
    }

    // Mencetak dokumen PDF menggunakan library FPDF
    // Mencetak dokumen PDF dengan semua kolom data barang lengkap
    public function cetak()
    {
        // 1. Ambil SEMUA data barang dari model
        $data['brg'] = $this->model('Barang_model')->getAllBarang();

        // 2. Panggil file library FPDF
        require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

        // 3. Inisialisasi PDF (P = Portrait, mm = milimeter, A4 = ukuran kertas)
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();

        // Judul Laporan
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(190, 7, 'LAPORAN MASTER BARANG', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(190, 7, 'SIA Aditya Elektronik', 0, 1, 'C');
        $pdf->Ln(10);

        // Header Tabel (Total Lebar Kolom = 190mm sesuai lebar efektif kertas A4)
        $pdf->SetFont('Arial', 'B', 9); // Ukuran font sedikit dikecilkan agar muat
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Kode Barang', 1, 0, 'C');
        $pdf->Cell(50, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Harga Beli', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Harga Jual', 1, 0, 'C');
        $pdf->Cell(15, 8, 'Stok', 1, 1, 'C'); // Angka 1 di akhir artinya ganti baris

        // Isi Tabel (Menggunakan seluruh struktur kolom database baru)
        $pdf->SetFont('Arial', '', 9);
        $i = 1;
        foreach ($data['brg'] as $brg) {
            $pdf->Cell(10, 8, $i++, 1, 0, 'C');
            $pdf->Cell(25, 8, ($brg['kode_barang'] ?? '-'), 1, 0, 'C');

            // Batasi karakter nama barang jika terlalu panjang agar tidak merusak tabel
            $nama_barang = strlen($brg['nama_barang']) > 25 ? substr($brg['nama_barang'], 0, 22) . '...' : $brg['nama_barang'];
            $pdf->Cell(50, 8, $nama_barang, 1, 0);

            // Format nominal ke mata uang Rupiah
            $harga_beli = 'Rp ' . number_format($brg['harga_beli'] ?? 0, 0, ',', '.');
            $harga_jual = 'Rp ' . number_format($brg['harga_jual'] ?? 0, 0, ',', '.');

            $pdf->Cell(30, 8, $harga_beli, 1, 0, 'R');
            $pdf->Cell(30, 8, $harga_jual, 1, 0, 'R');

            $pdf->Cell(15, 8, ($brg['stok'] ?? 0), 1, 1, 'C');
        }

        // Cetak langsung ke preview browser
        $pdf->Output('I', 'Laporan_All_Master_Barang.pdf');
    }

    // Menampilkan hasil pencarian barang
    public function cari()
    {
        $data['judul'] = 'Daftar Master Barang';

        // Ambil keyword dari $_POST, jika kosong kembali ke index biasa
        $keyword = $_POST['keyword'] ?? '';
        if (empty($keyword)) {
            header('Location: ' . BASEURL . '/barang');
            exit;
        }

        // Jalankan model pencarian
        $data['barang'] = $this->model('Barang_model')->cariDataBarang($keyword);
        $data['keyword'] = $keyword; // Disimpan untuk mengisi kembali input search box

        // Memuat tampilan dengan data hasil pencarian
        $this->view('templates/header', $data);
        $this->view('barang/index', $data);
        $this->view('templates/footer');
    }

    // Method untuk melayani Live Search via JavaScript Fetch
    // Method untuk melayani Live Search via JavaScript Fetch
    public function liveCari($keyword = '')
    {
        // Decode URL keyword jika ada karakter khusus/spasi
        $keyword = urldecode($keyword);

        // Jika keyword kosong, ambil semua barang, jika ada ambil hasil filter
        if (trim($keyword) === '') {
            $barang = $this->model('Barang_model')->getAllBarang();
        } else {
            $barang = $this->model('Barang_model')->cariDataBarang($keyword);
        }

        // Jika data kosong
        if (empty($barang)) {
            echo '<tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-box-open fs-2 text-secondary opacity-50 mb-2 d-block"></i>Data barang tidak ditemukan.</td></tr>';
            exit;
        }

        // Susun HTML dalam 1 variable string utuh sebelum di-echo
        $html = '';
        $no = 1;

        $role = $_SESSION['role'] ?? '';
        foreach ($barang as $brg) {
            $kode = !empty($brg['kode_barang']) ? htmlspecialchars($brg['kode_barang']) : '-';
            $nama = htmlspecialchars($brg['nama_barang']);
            $hargaBeli = number_format($brg['harga_beli'] ?? 0, 0, ',', '.');
            $hargaJual = number_format($brg['harga_jual'] ?? 0, 0, ',', '.');
            $stok = $brg['stok'] ?? 0;
            $isKritis = ($stok <= 5);
            $badgeStokClass = $isKritis ? 'badge-stok-kritis' : 'badge-stok-aman';
            $baseurl = BASEURL;

            // Foto check
            $hasFoto = !empty($brg['foto']) && file_exists(__DIR__ . '/../../public/img/barang/' . $brg['foto']);
            if ($hasFoto) {
                $fotoUrl = $baseurl . '/img/barang/' . htmlspecialchars($brg['foto']);
                $fotoHtml = "<a href='{$fotoUrl}' target='_blank' class='d-inline-block' title='Lihat Foto'>
                                <img src='{$fotoUrl}' alt='{$nama}' class='rounded-3 border shadow-sm' style='width: 48px; height: 48px; object-fit: cover; background: #f8fafc;'>
                             </a>";
            } else {
                $fotoHtml = "<div class='rounded-3 border d-inline-flex align-items-center justify-content-center bg-light text-secondary opacity-50' style='width: 48px; height: 48px;' title='Belum ada foto'>
                                <i class='fas fa-image fa-lg'></i>
                             </div>";
            }

            $aksiHtml = "<a href='{$baseurl}/barang/ubah/{$brg['id_barang']}' class='btn btn-sm btn-outline-warning rounded-2 px-2 py-1' title='Ubah Data / Foto'>
                            <i class='fas fa-pen-to-square fs-6'></i>
                         </a>";
            if (in_array($role, ['admin', 'gudang'])) {
                $aksiHtml .= " <a href='{$baseurl}/barang/hapus/{$brg['id_barang']}' class='btn btn-sm btn-outline-danger rounded-2 px-2 py-1' onclick=\"return confirm('Yakin ingin menghapus data ini?');\" title='Hapus Data'>
                                <i class='fas fa-trash-can fs-6'></i>
                               </a>";
            }

            if ($role !== 'kasir') {
                $aksiHtml .= " <button type='button' class='btn btn-sm btn-outline-info rounded-2 px-2 py-1 btn-histori-hpp' data-id='{$brg['id_barang']}' title='Histori Pembelian & Tracking HPP'>
                                <i class='fas fa-clock-rotate-left fs-6'></i>
                               </button>";
            }

            $barcode = !empty($brg['barcode']) ? htmlspecialchars($brg['barcode']) : '';
            $barcodeHtml = $barcode !== '' ? "<div class='mt-1 small text-muted d-flex align-items-center gap-1' title='Barcode: {$barcode}'><i class='fas fa-barcode text-primary'></i><span class='font-monospace fw-semibold text-dark' style='font-size:0.82rem;'>{$barcode}</span></div>" : '';

            $html .= "<tr>
                        <td class='text-center text-muted fw-bold'>{$no}</td>
                        <td class='text-center'>{$fotoHtml}</td>
                        <td>
                            <span class='badge badge-kode-barang px-2.5 py-1 rounded'>{$kode}</span>
                            {$barcodeHtml}
                        </td>
                        <td><span class='fw-bold text-dark fs-6'>{$nama}</span></td>";

            if ($role !== 'kasir') {
                $html .= "<td class='text-end'>
                            <a href='javascript:void(0)' class='text-decoration-none text-dark fw-bold btn-histori-hpp' data-id='{$brg['id_barang']}' title='Klik untuk detail histori HPP'>
                                Rp {$hargaBeli} <i class='fas fa-chart-line text-primary ms-1' style='font-size:0.8rem;'></i>
                            </a>
                          </td>";
            }

            $html .= "  <td class='text-end text-primary fw-bold'>Rp {$hargaJual}</td>
                        <td class='text-center'>
                            <span class='badge rounded-pill px-3 py-1 {$badgeStokClass}'>{$stok} Unit</span>
                        </td>
                        <td class='text-center'>
                            <div class='d-inline-flex gap-1'>
                                {$aksiHtml}
                            </div>
                        </td>
                      </tr>";
            $no++;
        }

        // Kirimkan HTML utuh sekaligus
        echo $html;
        exit;
    }

    // Endpoint AJAX untuk mengambil rincian histori pembelian supplier & pelacakan HPP
    public function getHistoriHpp($id = null)
    {
        if (ob_get_length())
            ob_clean();
        header('Content-Type: application/json');

        if (!$id) {
            echo json_encode(['status' => false, 'pesan' => 'ID barang tidak valid']);
            exit;
        }

        $histori = $this->model('Barang_model')->getHistoriPembelianBarang($id);
        if (!$histori) {
            echo json_encode(['status' => false, 'pesan' => 'Data barang tidak ditemukan']);
            exit;
        }

        echo json_encode(['status' => true, 'data' => $histori]);
        exit;
    }
}