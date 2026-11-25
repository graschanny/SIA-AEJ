<?php

class Penerimaan_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Helper untuk generate kode barang otomatis berurutan (contoh: BRG001, ELK001, dst.)
    private function generateKodeBarangOtomatis($prefix = 'BRG')
    {
        $prefix = strtoupper(trim($prefix));
        if (empty($prefix)) {
            $prefix = 'BRG';
        }

        $this->db->query("SELECT MAX(kode_barang) as kode_terbesar FROM barang WHERE kode_barang LIKE :prefix");
        $this->db->bind('prefix', $prefix . '%');
        $data = $this->db->single();
        $kodeTerbesar = $data['kode_terbesar'] ?? null;

        if ($kodeTerbesar) {
            $urutan = (int) substr($kodeTerbesar, strlen($prefix));
            $urutan++;
        } else {
            $urutan = 1;
        }

        return $prefix . sprintf('%03d', $urutan);
    }

    public function getAllPenerimaan($keyword = '', $supplier = '', $tgl_mulai = '', $tgl_selesai = '')
    {
        $query = "SELECT p.*, s.no_telp as no_telp_supplier,
                         (SELECT GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dp.jumlah, 'x @ Rp ', FORMAT(dp.harga_beli, 0, 'id_ID'), ')') SEPARATOR ', ') 
                          FROM detail_penerimaan dp 
                          JOIN barang b ON dp.id_barang = b.id_barang 
                          WHERE dp.id_penerimaan = p.id_penerimaan) as items_summary
                  FROM penerimaan p 
                  LEFT JOIN supplier s ON p.nama_supplier = s.nama_supplier
                  WHERE 1=1";

        $params = [];

        if (!empty($keyword)) {
            $query .= " AND (p.no_faktur LIKE :kw OR p.nama_supplier LIKE :kw OR p.keterangan LIKE :kw 
                             OR EXISTS (
                                 SELECT 1 FROM detail_penerimaan dp2 
                                 JOIN barang b2 ON dp2.id_barang = b2.id_barang 
                                 WHERE dp2.id_penerimaan = p.id_penerimaan AND (b2.nama_barang LIKE :kw OR b2.kode_barang LIKE :kw)
                             ))";
            $params['kw'] = "%{$keyword}%";
        }

        if (!empty($supplier)) {
            $query .= " AND LOWER(TRIM(p.nama_supplier)) = LOWER(TRIM(:supplier))";
            $params['supplier'] = $supplier;
        }

        if (!empty($tgl_mulai)) {
            $query .= " AND DATE(p.tanggal) >= :tgl_mulai";
            $params['tgl_mulai'] = $tgl_mulai;
        }

        if (!empty($tgl_selesai)) {
            $query .= " AND DATE(p.tanggal) <= :tgl_selesai";
            $params['tgl_selesai'] = $tgl_selesai;
        }

        $query .= " ORDER BY p.tanggal DESC, p.id_penerimaan DESC";
        $this->db->query($query);
        foreach ($params as $k => $v) {
            $this->db->bind($k, $v);
        }
        return $this->db->resultSet();
    }

    public function getBuktiNota($id_penerimaan)
    {
        $this->db->query("SELECT * FROM bukti_nota_penerimaan WHERE id_penerimaan = :id");
        $this->db->bind('id', $id_penerimaan);
        return $this->db->resultSet();
    }

    public function simpanPenerimaan($data)
    {
        // Handle sync data supplier & nomor telepon ke katalog supplier jika ada
        if (!empty($data['nama_supplier'])) {
            $namaSup = trim($data['nama_supplier']);
            $telpSup = trim($data['no_telp'] ?? '');

            $this->db->query("SELECT id_supplier, no_telp FROM supplier WHERE LOWER(TRIM(nama_supplier)) = LOWER(TRIM(:nama))");
            $this->db->bind('nama', $namaSup);
            $cekSup = $this->db->single();

            if (!$cekSup) {
                // Supplier baru, masukkan ke katalog supplier
                $this->db->query("INSERT INTO supplier (nama_supplier, no_telp) VALUES (:nama, :telp)");
                $this->db->bind('nama', $namaSup);
                $this->db->bind('telp', $telpSup);
                $this->db->execute();
            } else if (!empty($telpSup) && (empty($cekSup['no_telp']) || $cekSup['no_telp'] !== $telpSup)) {
                // Update nomor telepon supplier jika baru diisi atau berubah
                $this->db->query("UPDATE supplier SET no_telp = :telp WHERE id_supplier = :id");
                $this->db->bind('telp', $telpSup);
                $this->db->bind('id', $cekSup['id_supplier']);
                $this->db->execute();
            }
        }

        // 1. Simpan Header Penerimaan
        $queryHeader = "INSERT INTO penerimaan (no_faktur, tanggal, jatuh_tempo, nama_supplier, total_biaya, keterangan) 
                        VALUES (:no_faktur, :tanggal, :jatuh_tempo, :nama_supplier, :total_biaya, :keterangan)";
        
        $this->db->query($queryHeader);
        $this->db->bind('no_faktur', $data['no_faktur']);
        $this->db->bind('tanggal', $data['tanggal']);
        $this->db->bind('jatuh_tempo', $data['jatuh_tempo']);
        $this->db->bind('nama_supplier', $data['nama_supplier']);
        $this->db->bind('total_biaya', $data['total_biaya']);
        $this->db->bind('keterangan', $data['keterangan']);
        $this->db->execute();

        // Ambil ID penerimaan yang baru saja tersimpan
        $this->db->query("SELECT LAST_INSERT_ID() as id");
        $res = $this->db->single();
        $id_penerimaan = $res['id'];

        // 2. Simpan Detail Items, Handle Katalog, & Update Stok + HPP Rata-Rata
        foreach ($data['items'] as $item) {
            $id_barang = $item['id_barang'];

            // JIKA USER PILIH "+ TAMBAH BARANG BARU"
            if ($id_barang === 'NEW') {
                $namaBarangBaru = trim($item['nama_barang_baru']);

                // CEK DUPLIKAT: Cek apakah nama barang sudah ada di DB (Abaikan huruf besar/kecil)
                $queryCek = "SELECT id_barang FROM barang WHERE LOWER(TRIM(nama_barang)) = LOWER(:nama)";
                $this->db->query($queryCek);
                $this->db->bind('nama', $namaBarangBaru);
                $existing = $this->db->single();

                if ($existing) {
                    // Jika SUDAH ADA, gunakan ID barang yang lama (Mencegah Duplikat)
                    $id_barang = $existing['id_barang'];
                } else {
                    $prefix_baru = isset($item['kode_prefix_baru']) && !empty($item['kode_prefix_baru']) ? $item['kode_prefix_baru'] : 'BRG';
                    // Generate kode barang baru otomatis (misal BRG013)
                    $kodeBarangBaru = $this->generateKodeBarangOtomatis($prefix_baru);

                    // Insert ke katalog master barang beserta kode_barang-nya
                    $queryNewBarang = "INSERT INTO barang (kode_barang, nama_barang, harga_beli, harga_jual, harga_diskon, stok) 
                                       VALUES (:kode_barang, :nama_barang, :harga_beli, :harga_jual, 0, 0)";
                    $this->db->query($queryNewBarang);
                    $this->db->bind('kode_barang', $kodeBarangBaru);
                    $this->db->bind('nama_barang', $namaBarangBaru);
                    $this->db->bind('harga_beli', $item['harga_beli']);
                    $this->db->bind('harga_jual', $item['harga_jual_baru']);
                    $this->db->execute();

                    // Ambil ID barang baru yang baru di-insert
                    $this->db->query("SELECT LAST_INSERT_ID() as id");
                    $resBarang = $this->db->single();
                    $id_barang = $resBarang['id'];
                }
            }

            // Insert ke detail_penerimaan (Catat riwayat spesifik transaksi ini)
            $queryDetail = "INSERT INTO detail_penerimaan (id_penerimaan, id_barang, harga_beli, jumlah, subtotal) 
                            VALUES (:id_penerimaan, :id_barang, :harga_beli, :jumlah, :subtotal)";
            $this->db->query($queryDetail);
            $this->db->bind('id_penerimaan', $id_penerimaan);
            $this->db->bind('id_barang', $id_barang);
            $this->db->bind('harga_beli', $item['harga_beli']);
            $this->db->bind('jumlah', $item['jumlah']);
            $this->db->bind('subtotal', $item['subtotal']);
            $this->db->execute();

            // --- KALKULASI STOK & MOVING AVERAGE (HARGA BELI RATA-RATA) ---
            // A. Ambil data stok dan harga beli lama dari Master Barang
            $queryCekStok = "SELECT stok, harga_beli FROM barang WHERE id_barang = :id_barang";
            $this->db->query($queryCekStok);
            $this->db->bind('id_barang', $id_barang);
            $barangLama = $this->db->single();

            $stokLama = floatval($barangLama['stok']);
            $hargaBeliLama = floatval($barangLama['harga_beli']);

            $jumlahBaru = floatval($item['jumlah']);
            $hargaBeliBaru = floatval($item['harga_beli']);

            // B. Hitung Moving Average (Harga Rata-Rata)
            $totalStokBaru = $stokLama + $jumlahBaru;
            
            if ($totalStokBaru > 0) {
                $nilaiAsetLama = $stokLama * $hargaBeliLama;
                $nilaiAsetBaru = $jumlahBaru * $hargaBeliBaru;
                $hargaBeliAverage = round(($nilaiAsetLama + $nilaiAsetBaru) / $totalStokBaru);
            } else {
                $hargaBeliAverage = $hargaBeliBaru;
            }

            // C. Update Stok dan Harga Beli Rata-Rata di Master Barang
            $queryStok = "UPDATE barang 
                          SET stok = :total_stok, 
                              harga_beli = :harga_average 
                          WHERE id_barang = :id_barang";
            $this->db->query($queryStok);
            $this->db->bind('total_stok', $totalStokBaru);
            $this->db->bind('harga_average', $hargaBeliAverage);
            $this->db->bind('id_barang', $id_barang);
            $this->db->execute();
        }

        // 3. Simpan Bukti File / Foto Nota (Bisa > 1 foto)
        if (!empty($data['bukti_nota'])) {
            foreach ($data['bukti_nota'] as $file_nota) {
                $queryBukti = "INSERT INTO bukti_nota_penerimaan (id_penerimaan, nama_file) 
                               VALUES (:id_penerimaan, :nama_file)";
                $this->db->query($queryBukti);
                $this->db->bind('id_penerimaan', $id_penerimaan);
                $this->db->bind('nama_file', $file_nota);
                $this->db->execute();
            }
        }

                // 4. Auto-Journal Pembelian / Penerimaan Barang ke tabel_jurnal:
        // Baris 1: Persediaan Barang (104) -> Debet (sebesar total harga beli)
        // Baris 2: Kas (101) / Bank (102) / Utang Dagang (201) -> Kredit (sebesar total harga beli)
        if (floatval($data['total_biaya']) > 0) {
            require_once __DIR__ . '/Jurnal_model.php';
            $jurnalModel = new Jurnal_model();

            $no_faktur_final = !empty($data['no_faktur']) ? trim($data['no_faktur']) : 'RCV-' . date('ymd') . '-' . sprintf('%04d', $id_penerimaan);
            
            // Jika no_faktur awal kosong, update nomor faktur yang baru dibuat ke tabel penerimaan
            if (empty($data['no_faktur'])) {
                $this->db->query("UPDATE penerimaan SET no_faktur = :no_faktur WHERE id_penerimaan = :id");
                $this->db->bind('no_faktur', $no_faktur_final);
                $this->db->bind('id', $id_penerimaan);
                $this->db->execute();
            }

            $metode = strtolower($data['metode_pembayaran'] ?? 'kredit');
            if ($metode === 'tunai') {
                $akunKredit = '101'; // Kas
                $kreditLabel = 'Kas';
            } elseif ($metode === 'bank') {
                $akunKredit = '102'; // Bank
                $kreditLabel = 'Bank';
            } else {
                $akunKredit = '201'; // Utang Dagang
                $kreditLabel = 'Utang Dagang';
            }

            $entries = [
                [
                    'kode_akun' => '104', // Persediaan Barang Dagang
                    'debet' => floatval($data['total_biaya']),
                    'kredit' => 0,
                    'keterangan' => 'Persediaan barang masuk dari ' . ($data['nama_supplier'] ?? 'Supplier') . ' (' . $no_faktur_final . ')'
                ],
                [
                    'kode_akun' => $akunKredit,
                    'debet' => 0,
                    'kredit' => floatval($data['total_biaya']),
                    'keterangan' => 'Pembelian barang (' . $kreditLabel . ') - ' . ($data['nama_supplier'] ?? 'Supplier')
                ]
            ];

            $jurnalModel->catatJurnal($no_faktur_final, $data['tanggal'], $entries, 'Penerimaan Supplier ' . $no_faktur_final);
        }

        return $this->db->rowCount();
    }

    public function getPenerimaanById($id)
    {
        $this->db->query("SELECT p.*, s.no_telp as no_telp_supplier 
                          FROM penerimaan p 
                          LEFT JOIN supplier s ON p.nama_supplier = s.nama_supplier 
                          WHERE p.id_penerimaan = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getDetailPenerimaan($id)
    {
        $query = "SELECT dp.*, b.nama_barang, b.kode_barang 
                  FROM detail_penerimaan dp 
                  JOIN barang b ON dp.id_barang = b.id_barang 
                  WHERE dp.id_penerimaan = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }

    public function hapusPenerimaan($id)
    {
        // 1. Ambil detail barang untuk dikurangi stoknya
        $details = $this->getDetailPenerimaan($id);
        foreach ($details as $item) {
            $this->db->query("UPDATE barang SET stok = stok - :jumlah WHERE id_barang = :id_barang");
            $this->db->bind("jumlah", $item["jumlah"]);
            $this->db->bind("id_barang", $item["id_barang"]);
            $this->db->execute();
        }

        // 2. Hapus detail
        $this->db->query("DELETE FROM detail_penerimaan WHERE id_penerimaan = :id");
        $this->db->bind("id", $id);
        $this->db->execute();

        // 3. Hapus Bukti Nota fisik dan DB
        $notas = $this->getBuktiNota($id);
        foreach ($notas as $nota) {
            $file_path = $_SERVER["DOCUMENT_ROOT"] . "/sia/public/img/nota/" . $nota["nama_file"];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        $this->db->query("DELETE FROM bukti_nota_penerimaan WHERE id_penerimaan = :id");
        $this->db->bind("id", $id);
        $this->db->execute();

        // 4. Hapus jurnal terkait jika ada
        $p = $this->getPenerimaanById($id);
        if ($p && !empty($p["no_faktur"])) {
            require_once __DIR__ . "/Jurnal_model.php";
            $jurnalModel = new Jurnal_model();
            $jurnalModel->hapusJurnalByNoBukti($p["no_faktur"]);
        }

        // 5. Hapus header penerimaan
        $this->db->query("DELETE FROM penerimaan WHERE id_penerimaan = :id");
        $this->db->bind("id", $id);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function updatePenerimaan($data)
    {
        $query = "UPDATE penerimaan 
                  SET no_faktur = :no_faktur, 
                      tanggal = :tanggal, 
                      jatuh_tempo = :jatuh_tempo,
                      nama_supplier = :nama_supplier, 
                      keterangan = :keterangan 
                  WHERE id_penerimaan = :id_penerimaan";
        $this->db->query($query);
        $this->db->bind('no_faktur', $data['no_faktur']);
        $this->db->bind('tanggal', $data['tanggal']);
        $this->db->bind('jatuh_tempo', $data['jatuh_tempo']);
        $this->db->bind('nama_supplier', $data['nama_supplier']);
        $this->db->bind('keterangan', $data['keterangan']);
        $this->db->bind('id_penerimaan', $data['id_penerimaan']);
        $this->db->execute();

                // 4. Auto-Journal Pembelian / Penerimaan Barang ke tabel_jurnal:
        // Baris 1: Persediaan Barang (104) -> Debet (sebesar total harga beli)
        // Baris 2: Kas (101) / Bank (102) / Utang Dagang (201) -> Kredit (sebesar total harga beli)
        if (floatval($data['total_biaya']) > 0) {
            require_once __DIR__ . '/Jurnal_model.php';
            $jurnalModel = new Jurnal_model();

            $no_faktur_final = !empty($data['no_faktur']) ? trim($data['no_faktur']) : 'RCV-' . date('ymd') . '-' . sprintf('%04d', $id_penerimaan);
            
            // Jika no_faktur awal kosong, update nomor faktur yang baru dibuat ke tabel penerimaan
            if (empty($data['no_faktur'])) {
                $this->db->query("UPDATE penerimaan SET no_faktur = :no_faktur WHERE id_penerimaan = :id");
                $this->db->bind('no_faktur', $no_faktur_final);
                $this->db->bind('id', $id_penerimaan);
                $this->db->execute();
            }

            $metode = strtolower($data['metode_pembayaran'] ?? 'kredit');
            if ($metode === 'tunai') {
                $akunKredit = '101'; // Kas
                $kreditLabel = 'Kas';
            } elseif ($metode === 'bank') {
                $akunKredit = '102'; // Bank
                $kreditLabel = 'Bank';
            } else {
                $akunKredit = '201'; // Utang Dagang
                $kreditLabel = 'Utang Dagang';
            }

            $entries = [
                [
                    'kode_akun' => '104', // Persediaan Barang Dagang
                    'debet' => floatval($data['total_biaya']),
                    'kredit' => 0,
                    'keterangan' => 'Persediaan barang masuk dari ' . ($data['nama_supplier'] ?? 'Supplier') . ' (' . $no_faktur_final . ')'
                ],
                [
                    'kode_akun' => $akunKredit,
                    'debet' => 0,
                    'kredit' => floatval($data['total_biaya']),
                    'keterangan' => 'Pembelian barang (' . $kreditLabel . ') - ' . ($data['nama_supplier'] ?? 'Supplier')
                ]
            ];

            $jurnalModel->catatJurnal($no_faktur_final, $data['tanggal'], $entries, 'Penerimaan Supplier ' . $no_faktur_final);
        }

        return $this->db->rowCount();
    }
}