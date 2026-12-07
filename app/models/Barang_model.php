<?php

class Barang_model
{
    private $table = 'barang';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Mengambil semua data barang untuk ditampilkan di tabel
    public function getAllBarang()
    {
        $this->db->query('SELECT * FROM barang');
        return $this->db->resultSet(); // Mengembalikan semua baris data barang
    }


    public function tambahDataBarang($data)
    {
        // Sanitasi dan batas aman tipe data numerik (mencegah SQLSTATE 22003 Out of range)
        $stok = isset($data['stok']) && is_numeric($data['stok']) ? max(0, min(10000000, (int) $data['stok'])) : 0;
        $harga_beli = isset($data['harga_beli']) && is_numeric($data['harga_beli']) ? max(0, min(2000000000, (int) $data['harga_beli'])) : 0;
        $harga_jual = isset($data['harga_jual']) && is_numeric($data['harga_jual']) ? max(0, min(2000000000, (int) $data['harga_jual'])) : 0;
        $harga_diskon = !empty($data['harga_diskon']) && is_numeric($data['harga_diskon']) ? max(0, min(2000000000, (int) $data['harga_diskon'])) : 0;
        $foto = !empty($data['foto']) ? $data['foto'] : null;
        $barcode = !empty($data['barcode']) ? trim($data['barcode']) : null;
        $kode_barang = trim($data['kode_barang'] ?? '');
        if ($kode_barang === '') {
            $kode_barang = $this->generateKodeBarang();
        }

        $query = "INSERT INTO barang 
                    (kode_barang, barcode, nama_barang, foto, harga_beli, harga_jual, harga_diskon, stok) 
                  VALUES 
                    (:kode_barang, :barcode, :nama_barang, :foto, :harga_beli, :harga_jual, :harga_diskon, :stok)";

        $this->db->query($query);

        // Bind semua data
        $this->db->bind('kode_barang', $kode_barang);
        $this->db->bind('barcode', $barcode);
        $this->db->bind('nama_barang', $data['nama_barang']);
        $this->db->bind('foto', $foto);
        $this->db->bind('harga_beli', $harga_beli);
        $this->db->bind('harga_jual', $harga_jual);
        $this->db->bind('harga_diskon', $harga_diskon);
        $this->db->bind('stok', $stok);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataBarang($id)
    {
        // 1. Cek apakah barang memiliki relasi riwayat transaksi
        $this->db->query("SELECT COUNT(*) as total FROM detail_penjualan WHERE id_barang = :id");
        $this->db->bind('id', $id);
        $penjualan = $this->db->single();
        if (!empty($penjualan['total']) && $penjualan['total'] > 0) {
            return [
                'status' => false,
                'message' => 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi Penjualan Kasir. Untuk menjaga integritas laporan keuangan & nota, barang yang pernah terjual tidak boleh dihapus.'
            ];
        }

        $this->db->query("SELECT COUNT(*) as total FROM detail_penerimaan WHERE id_barang = :id");
        $this->db->bind('id', $id);
        $penerimaan = $this->db->single();
        if (!empty($penerimaan['total']) && $penerimaan['total'] > 0) {
            return [
                'status' => false,
                'message' => 'Barang tidak dapat dihapus karena tercatat di riwayat Penerimaan/Pengadaan Barang dari Supplier.'
            ];
        }

        $this->db->query("SELECT COUNT(*) as total FROM penyesuaian_stok WHERE id_barang = :id");
        $this->db->bind('id', $id);
        $penyesuaian = $this->db->single();
        if (!empty($penyesuaian['total']) && $penyesuaian['total'] > 0) {
            return [
                'status' => false,
                'message' => 'Barang tidak dapat dihapus karena terdapat riwayat Penyesuaian/Stock Opname.'
            ];
        }

        try {
            // Ambil data untuk hapus foto fisiknya jika ada
            $barang = $this->getBarangById($id);

            $query = "DELETE FROM barang WHERE id_barang = :id";
            $this->db->query($query);
            $this->db->bind('id', $id);
            $this->db->execute();

            if ($this->db->rowCount() > 0) {
                if ($barang && !empty($barang['foto'])) {
                    $filePath = __DIR__ . '/../../public/img/barang/' . $barang['foto'];
                    if (file_exists($filePath)) {
                        @unlink($filePath);
                    }
                }
                return ['status' => true, 'message' => 'Data barang berhasil dihapus.'];
            } else {
                return ['status' => false, 'message' => 'Data barang tidak ditemukan atau gagal dihapus.'];
            }
        } catch (\PDOException $e) {
            return [
                'status' => false,
                'message' => 'Gagal menghapus barang: Terikat dengan data transaksi lain (' . $e->getMessage() . ')'
            ];
        }
    }

    public function getBarangById($id)
    {
        $this->db->query('SELECT * FROM barang WHERE id_barang = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function ubahDataBarang($data)
    {
        $kode_barang = trim($data['kode_barang'] ?? '');
        $kode_barang = $kode_barang !== '' ? $kode_barang : null;
        $barcode = !empty($data['barcode']) ? trim($data['barcode']) : null;
        $stok = isset($data['stok']) && is_numeric($data['stok']) ? max(0, min(10000000, (int) $data['stok'])) : 0;
        $harga_beli = isset($data['harga_beli']) && is_numeric($data['harga_beli']) ? max(0, min(2000000000, (int) $data['harga_beli'])) : 0;
        $harga_jual = isset($data['harga_jual']) && is_numeric($data['harga_jual']) ? max(0, min(2000000000, (int) $data['harga_jual'])) : 0;
        $harga_diskon = !empty($data['harga_diskon']) && is_numeric($data['harga_diskon']) ? max(0, min(2000000000, (int) $data['harga_diskon'])) : 0;

        // Jika ada foto baru yang diunggah
        if (isset($data['foto'])) {
            $query = "UPDATE barang SET
                        kode_barang = :kode_barang,
                        barcode = :barcode,
                        nama_barang = :nama_barang,
                        foto = :foto,
                        harga_beli = :harga_beli,
                        harga_jual = :harga_jual,
                        harga_diskon = :harga_diskon,
                        stok = :stok
                    WHERE id_barang = :id_barang";
        } else {
            $query = "UPDATE barang SET
                        kode_barang = :kode_barang,
                        barcode = :barcode,
                        nama_barang = :nama_barang,
                        harga_beli = :harga_beli,
                        harga_jual = :harga_jual,
                        harga_diskon = :harga_diskon,
                        stok = :stok
                    WHERE id_barang = :id_barang";
        }

        $this->db->query($query);

        // Bind semua data ke query
        $this->db->bind('kode_barang', $kode_barang);
        $this->db->bind('barcode', $barcode);
        $this->db->bind('nama_barang', $data['nama_barang']);
        if (isset($data['foto'])) {
            $this->db->bind('foto', $data['foto']);
        }
        $this->db->bind('harga_beli', $harga_beli);
        $this->db->bind('harga_jual', $harga_jual);
        $this->db->bind('harga_diskon', $harga_diskon);
        $this->db->bind('stok', $stok);
        $this->db->bind('id_barang', $data['id_barang']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function cariDataBarang($keyword)
    {
        // Tambahkan DISTINCT atau GROUP BY id_barang untuk mencegah duplikasi baris
        $query = "SELECT DISTINCT * FROM barang 
                WHERE nama_barang LIKE :keyword 
                    OR kode_barang LIKE :keyword 
                    OR barcode LIKE :keyword
                ORDER BY id_barang ASC";

        $this->db->query($query);
        $this->db->bind('keyword', "%$keyword%");

        return $this->db->resultSet();
    }

    /**
     * Mencari satu data barang spesifik berdasarkan barcode fisik atau kode barang
     */
    public function getBarangByBarcodeOrKode($code)
    {
        $code = trim($code);
        if ($code === '')
            return false;

        // Cari dulu barcode yang cocok persis
        $this->db->query("SELECT * FROM barang WHERE barcode = :code LIMIT 1");
        $this->db->bind('code', $code);
        $res = $this->db->single();

        if ($res) {
            return $res;
        }

        // Jika tidak ditemukan di barcode, fallback cari berdasarkan kode_barang
        $this->db->query("SELECT * FROM barang WHERE kode_barang = :code LIMIT 1");
        $this->db->bind('code', $code);
        return $this->db->single();
    }

    /**
     * Mencari barang berdasarkan kata kunci & kriteria dari AI Vision
     * Memisahkan opsi Cocok Persis (Exact/High Relevance) & Alternatif/Substitusi
     */
    public function cariBarangByAiKeywords($keywords = [], $kategori = '', $merk = '')
    {
        $all = $this->getAllBarang();
        if (empty($all)) {
            return ['exact' => [], 'alternatives' => []];
        }

        // Siapkan kata kunci pencarian dalam bentuk token bersih
        $tokens = [];
        foreach ($keywords as $kw) {
            $parts = preg_split('/[\s,\-\/]+/', strtolower(trim($kw)));
            foreach ($parts as $p) {
                if (strlen($p) >= 2 && !in_array($p, ['dan', 'atau', 'yang', 'dengan', 'warna', 'merk'])) {
                    $tokens[] = $p;
                }
            }
        }
        $tokens = array_unique(array_filter($tokens));

        $kategoriLower = strtolower(trim($kategori));
        $merkLower = strtolower(trim($merk));

        $exactList = [];
        $altList = [];

        foreach ($all as $item) {
            $namaLower = strtolower($item['nama_barang']);
            $score = 0;
            $matchMerk = false;
            $matchKategori = false;

            // Cek kecocokan merk
            if (!empty($merkLower) && strpos($namaLower, $merkLower) !== false) {
                $matchMerk = true;
                $score += 10;
            }

            // Cek kecocokan kategori
            if (!empty($kategoriLower) && strpos($namaLower, $kategoriLower) !== false) {
                $matchKategori = true;
                $score += 8;
            }

            // Cek kecocokan token kata kunci
            $matchedTokens = 0;
            foreach ($tokens as $tok) {
                if (strpos($namaLower, $tok) !== false) {
                    $score += 3;
                    $matchedTokens++;
                }
            }

            $item['ai_score'] = $score;
            $item['matched_tokens'] = $matchedTokens;

            if ($score > 0) {
                // Jika cocok merk DAN kategori/spesifik -> Opsi Sama Persis
                if ($matchMerk && ($matchKategori || $matchedTokens >= 2)) {
                    $exactList[] = $item;
                } else if ($score >= 6) {
                    // Jika merk beda tapi jenis/kategori sama -> Alternatif / Substitusi
                    $altList[] = $item;
                } else if ($matchedTokens >= 1) {
                    $altList[] = $item;
                }
            }
        }

        // Urutkan berdasarkan score tertinggi
        usort($exactList, function ($a, $b) {
            return $b['ai_score'] <=> $a['ai_score'];
        });

        usort($altList, function ($a, $b) {
            return $b['ai_score'] <=> $a['ai_score'];
        });

        // Batasi hasil maksimal
        return [
            'exact' => array_slice($exactList, 0, 5),
            'alternatives' => array_slice($altList, 0, 8)
        ];
    }


    // Menghasilkan kode barang otomatis (contoh: BRG001, BRG002, dst.)
    public function generateKodeBarang()
    {
        $query = "SELECT MAX(kode_barang) as kode_terbesar FROM barang WHERE kode_barang LIKE 'BRG%'";
        $this->db->query($query);
        $data = $this->db->single();

        $kodeTerbesar = $data['kode_terbesar'];

        if ($kodeTerbesar) {
            // Ambil angka setelah 'BRG' (misal 'BRG007' diambil 7)
            $urutan = (int) substr($kodeTerbesar, 3);
            $urutan++;
        } else {
            $urutan = 1;
        }

        // Format menjadi 3 digit angka (BRG001, BRG002, ...)
        return 'BRG' . sprintf('%03d', $urutan);
    }

    // Ambil rincian histori pembelian supplier, harga rata-rata, dan harga sebelumnya untuk tracking HPP
    public function getHistoriPembelianBarang($id_barang)
    {
        $barang = $this->getBarangById($id_barang);
        if (!$barang) {
            return null;
        }

        // 1. Ambil data Saldo Awal Barang jika ada
        $this->db->query("SELECT * FROM saldo_awal_barang WHERE id_barang = :id LIMIT 1");
        $this->db->bind('id', $id_barang);
        $saldoAwal = $this->db->single();

        // 2. Ambil riwayat faktur penerimaan supplier
        $query = "SELECT dp.id_detail, dp.id_penerimaan, dp.jumlah, dp.harga_beli, dp.subtotal,
                         p.no_faktur, p.tanggal, p.nama_supplier, p.status_bayar
                  FROM detail_penerimaan dp
                  JOIN penerimaan p ON dp.id_penerimaan = p.id_penerimaan
                  WHERE dp.id_barang = :id_barang
                  ORDER BY p.tanggal ASC, dp.id_detail ASC";
        $this->db->query($query);
        $this->db->bind('id_barang', $id_barang);
        $raw = $this->db->resultSet();

        $allEntries = [];

        // Masukkan data awal barang (Saldo Awal) ke baris pertama riwayat jika ada
        if ($saldoAwal && floatval($saldoAwal['stok_awal']) > 0) {
            $tglAwal = !empty($saldoAwal['created_at']) ? date('Y-m-d', strtotime($saldoAwal['created_at'])) : '2026-10-30';
            $allEntries[] = [
                'id_detail' => 'sa_' . $saldoAwal['id'],
                'id_penerimaan' => null,
                'no_faktur' => 'SALDO-AWAL',
                'tanggal' => $tglAwal,
                'nama_supplier' => 'Saldo / Stok Awal Toko',
                'jumlah' => floatval($saldoAwal['stok_awal']),
                'harga_beli' => floatval($saldoAwal['harga_pokok']),
                'subtotal' => floatval($saldoAwal['total_nilai'] ?: ($saldoAwal['stok_awal'] * $saldoAwal['harga_pokok'])),
                'is_saldo_awal' => true
            ];
        } elseif (empty($raw) && floatval($barang['harga_beli']) > 0) {
            // Jika belum ada penerimaan supplier sama sekali, tampilkan input awal master barang
            $allEntries[] = [
                'id_detail' => 'master_init',
                'id_penerimaan' => null,
                'no_faktur' => 'INPUT-AWAL',
                'tanggal' => date('Y-m-d'),
                'nama_supplier' => 'Input Master Barang Awal',
                'jumlah' => floatval($barang['stok']),
                'harga_beli' => floatval($barang['harga_beli']),
                'subtotal' => floatval($barang['stok'] * $barang['harga_beli']),
                'is_saldo_awal' => true
            ];
        }

        // Masukkan riwayat penerimaan supplier berikutnya
        foreach ($raw as $r) {
            $allEntries[] = [
                'id_detail' => $r['id_detail'],
                'id_penerimaan' => $r['id_penerimaan'],
                'no_faktur' => !empty($r['no_faktur']) ? $r['no_faktur'] : ('FAK-' . $r['id_penerimaan']),
                'tanggal' => $r['tanggal'],
                'nama_supplier' => $r['nama_supplier'],
                'jumlah' => floatval($r['jumlah']),
                'harga_beli' => floatval($r['harga_beli']),
                'subtotal' => floatval($r['subtotal'] ?? ($r['jumlah'] * $r['harga_beli'])),
                'is_saldo_awal' => false
            ];
        }

        $totalQty = 0;
        $totalNilai = 0;
        $riwayat = [];

        foreach ($allEntries as $idx => $r) {
            $qty = floatval($r['jumlah']);
            $harga = floatval($r['harga_beli']);
            $totalQty += $qty;
            $totalNilai += ($qty * $harga);

            $selisih = null;
            $persen = null;
            $statusTren = 'awal';

            if ($idx > 0) {
                $prevHarga = floatval($allEntries[$idx - 1]['harga_beli']);
                $selisih = $harga - $prevHarga;
                $persen = ($prevHarga > 0) ? round(($selisih / $prevHarga) * 100, 1) : 0;
                if ($selisih > 0) {
                    $statusTren = 'naik';
                } elseif ($selisih < 0) {
                    $statusTren = 'turun';
                } else {
                    $statusTren = 'tetap';
                }
            }

            $riwayat[] = array_merge($r, [
                'selisih' => $selisih,
                'persen' => $persen,
                'status_tren' => $statusTren
            ]);
        }

        // Urutkan riwayat dari yang terbaru di atas untuk tabel
        $riwayatDesc = array_reverse($riwayat);

        $count = count($riwayat);
        $hargaTerakhir = ($count > 0) ? $riwayat[$count - 1]['harga_beli'] : floatval($barang['harga_beli']);
        $hargaSebelumnya = ($count > 1) ? $riwayat[$count - 2]['harga_beli'] : null;
        $selisihTerakhir = ($hargaSebelumnya !== null) ? ($hargaTerakhir - $hargaSebelumnya) : null;
        $persenTerakhir = ($hargaSebelumnya !== null && $hargaSebelumnya > 0) ? round(($selisihTerakhir / $hargaSebelumnya) * 100, 1) : 0;
        $statusTrenTerakhir = 'awal';

        if ($selisihTerakhir !== null) {
            if ($selisihTerakhir > 0) {
                $statusTrenTerakhir = 'naik';
            } elseif ($selisihTerakhir < 0) {
                $statusTrenTerakhir = 'turun';
            } else {
                $statusTrenTerakhir = 'tetap';
            }
        }

        $hargaRataRata = ($totalQty > 0) ? round($totalNilai / $totalQty) : floatval($barang['harga_beli']);

        return [
            'barang' => [
                'id_barang' => $barang['id_barang'],
                'kode_barang' => $barang['kode_barang'],
                'barcode' => $barang['barcode'],
                'nama_barang' => $barang['nama_barang'],
                'stok' => $barang['stok'],
                'harga_master' => floatval($barang['harga_beli']),
                'harga_jual' => floatval($barang['harga_jual'])
            ],
            'ringkasan' => [
                'total_faktur' => count($raw),
                'total_riwayat' => $count,
                'total_qty' => $totalQty,
                'total_nilai' => $totalNilai,
                'harga_master' => floatval($barang['harga_beli']),
                'harga_rata_rata' => $hargaRataRata,
                'harga_terakhir' => $hargaTerakhir,
                'harga_sebelumnya' => $hargaSebelumnya,
                'selisih_terakhir' => $selisihTerakhir,
                'persen_terakhir' => $persenTerakhir,
                'status_tren_terakhir' => $statusTrenTerakhir
            ],
            'riwayat' => $riwayatDesc
        ];
    }
}
