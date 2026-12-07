<?php

class Saldoawal_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database();
        $this->checkAndCreateTables();
    }

    /**
     * Memastikan ketiga tabel buku pembantu saldo awal tersedia di database
     */
    private function checkAndCreateTables()
    {
        try {
            // 1. Saldo Awal Persediaan per Barang
            $this->db->query("CREATE TABLE IF NOT EXISTS saldo_awal_barang (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_barang INT NOT NULL,
                stok_awal INT NOT NULL DEFAULT 0,
                harga_pokok DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                total_nilai DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                keterangan VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX(id_barang)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();

            // 2. Saldo Awal Piutang per Konsumen
            $this->db->query("CREATE TABLE IF NOT EXISTS saldo_awal_piutang (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama_konsumen VARCHAR(150) NOT NULL,
                no_faktur VARCHAR(100) NOT NULL DEFAULT '',
                tgl_faktur DATE NOT NULL,
                jatuh_tempo DATE NULL,
                jumlah_piutang DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                detail_barang TEXT NULL,
                items_json TEXT NULL,
                keterangan VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();

            // 3. Saldo Awal Utang per Supplier
            $this->db->query("CREATE TABLE IF NOT EXISTS saldo_awal_utang (
                id INT AUTO_INCREMENT PRIMARY KEY,
                id_supplier INT NULL,
                nama_supplier VARCHAR(150) NOT NULL,
                no_faktur VARCHAR(100) NOT NULL DEFAULT '',
                tgl_faktur DATE NOT NULL,
                jatuh_tempo DATE NULL,
                jumlah_utang DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                detail_barang TEXT NULL,
                items_json TEXT NULL,
                keterangan VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $this->db->execute();

            // Pastikan kolom rincian barang tersedia pada tabel eksisting
            $this->ensureColumn('saldo_awal_piutang', 'detail_barang', 'TEXT NULL AFTER jumlah_piutang');
            $this->ensureColumn('saldo_awal_piutang', 'items_json', 'TEXT NULL AFTER detail_barang');
            $this->ensureColumn('saldo_awal_utang', 'detail_barang', 'TEXT NULL AFTER jumlah_utang');
            $this->ensureColumn('saldo_awal_utang', 'items_json', 'TEXT NULL AFTER detail_barang');
        } catch (PDOException $e) {
            // Abaikan jika tabel sudah dibuat
        }
    }

    /**
     * Tambah kolom bila belum ada pada tabel (aman untuk database eksisting)
     */
    private function ensureColumn($table, $column, $definition)
    {
        $this->db->query("SHOW COLUMNS FROM {$table} LIKE '{$column}'");
        $exists = $this->db->single();
        if (!$exists) {
            $this->db->query("ALTER TABLE {$table} ADD COLUMN {$column} {$definition}");
            $this->db->execute();
        }
    }

    /**
     * Generate kode barang otomatis unik (BRG001, BRG002, dst.)
     */
    private function generateKodeBarangOtomatis()
    {
        $this->db->query("SELECT kode_barang FROM barang WHERE kode_barang LIKE 'BRG%' ORDER BY id_barang DESC LIMIT 20");
        $rows = $this->db->resultSet();
        $maxNum = 0;
        foreach ($rows as $r) {
            if (preg_match('/^BRG(\d+)$/i', trim($r['kode_barang']), $m)) {
                $num = intval($m[1]);
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        if ($maxNum === 0) {
            $this->db->query("SELECT COUNT(*) AS total FROM barang");
            $cnt = $this->db->single();
            $maxNum = intval($cnt['total'] ?? 0);
        }
        $next = $maxNum + 1;
        while (true) {
            $candidate = 'BRG' . sprintf('%03d', $next);
            $this->db->query("SELECT id_barang FROM barang WHERE kode_barang = :kode LIMIT 1");
            $this->db->bind('kode', $candidate);
            if (!$this->db->single()) {
                return $candidate;
            }
            $next++;
        }
    }

    /**
     * Susun ringkasan teks & JSON barang yang dipilih dari Saldo Awal Persediaan
     * @param string $priceType 'hpp' (saldo awal utang) atau 'jual' (saldo awal piutang)
     */
    private function parseSelectedSaldoBarang($data, $priceType = 'hpp')
    {
        $rawIds  = isset($data['items_id_barang']) && is_array($data['items_id_barang']) ? $data['items_id_barang'] : [];
        $rawQtys = isset($data['items_qty']) && is_array($data['items_qty']) ? $data['items_qty'] : [];

        $merged = [];
        foreach ($rawIds as $idx => $rawId) {
            $idBarang = intval($rawId);
            if ($idBarang <= 0) {
                continue;
            }
            $qtyStr = $rawQtys[$idx] ?? '1';
            $qty = max(1, intval(preg_replace('/[^0-9]/', '', (string)$qtyStr)));
            if (!isset($merged[$idBarang])) {
                $merged[$idBarang] = 0;
            }
            $merged[$idBarang] += $qty;
        }

        if (empty($merged)) {
            return [
                'detail_barang' => '',
                'items_json'    => '[]',
                'total_harga'   => 0
            ];
        }

        $items = [];
        $labels = [];
        $totalHarga = 0;
        foreach ($merged as $idBarang => $qty) {
            $this->db->query("SELECT sab.id_barang, b.kode_barang, b.nama_barang, sab.harga_pokok, b.harga_jual 
                              FROM saldo_awal_barang sab 
                              JOIN barang b ON sab.id_barang = b.id_barang 
                              WHERE sab.id_barang = :id LIMIT 1");
            $this->db->bind('id', $idBarang);
            $row = $this->db->single();
            if ($row) {
                $harga = ($priceType === 'jual')
                    ? intval($row['harga_jual'] ?? 0)
                    : intval($row['harga_pokok'] ?? 0);
                $subtotal = $qty * $harga;
                $totalHarga += $subtotal;

                $items[] = [
                    'id_barang'   => intval($row['id_barang']),
                    'kode_barang' => $row['kode_barang'],
                    'nama_barang' => $row['nama_barang'],
                    'qty'         => $qty,
                    'harga'       => $harga,
                    'subtotal'    => $subtotal
                ];
                $hargaFmt = number_format($harga, 0, ',', '.');
                $subFmt   = number_format($subtotal, 0, ',', '.');
                $labels[] = "{$row['nama_barang']} ({$qty} x Rp {$hargaFmt} = Rp {$subFmt})";
            }
        }

        return [
            'detail_barang' => implode(', ', $labels),
            'items_json'    => json_encode($items, JSON_UNESCAPED_UNICODE),
            'total_harga'   => $totalHarga
        ];
    }

    /* =========================================================================
     * 1. SALDO AWAL PERSEDIAAN PER BARANG (BUKU PEMBANTU PERSEDIAAN)
     * ========================================================================= */

    /**
     * Memuat semua barang dari tabel master barang yang belum ada di saldo_awal_barang
     */
    public function muatSemuaBarangMaster()
    {
        $this->db->query("SELECT id_barang, stok, harga_beli FROM barang ORDER BY id_barang ASC");
        $allMaster = $this->db->resultSet();

        $this->db->query("SELECT id_barang FROM saldo_awal_barang");
        $existing = array_column($this->db->resultSet(), 'id_barang');

        $inserted = 0;
        foreach ($allMaster as $b) {
            if (!in_array($b['id_barang'], $existing)) {
                $stok = intval($b['stok'] ?? 0);
                $hrg = floatval($b['harga_beli'] ?? 0);
                $tot = $stok * $hrg;
                $ket = 'Saldo Awal Awal Periode Pembukuan';

                $this->db->query("INSERT INTO saldo_awal_barang (id_barang, stok_awal, harga_pokok, total_nilai, keterangan) 
                                  VALUES (:id_barang, :stok, :harga, :total, :ket)");
                $this->db->bind('id_barang', $b['id_barang']);
                $this->db->bind('stok', $stok);
                $this->db->bind('harga', $hrg);
                $this->db->bind('total', $tot);
                $this->db->bind('ket', $ket);
                $this->db->execute();
                $inserted++;
            }
        }

        $this->sinkronkanKeCoa();
        return [
            'status' => true,
            'message' => $inserted > 0 
                ? "Berhasil memuat {$inserted} barang dari master katalog ke Saldo Awal Persediaan & disinkronkan ke COA!" 
                : "Semua barang master katalog (15 barang) sudah lengkap tercatat di Saldo Awal Persediaan."
        ];
    }
    public function getAllSaldoAwalBarang()
    {
        $this->db->query("SELECT sab.*, b.kode_barang, b.nama_barang, b.harga_jual, b.stok as stok_sekarang 
                          FROM saldo_awal_barang sab 
                          JOIN barang b ON sab.id_barang = b.id_barang 
                          ORDER BY sab.id ASC");
        return $this->db->resultSet();
    }

    public function getSaldoAwalBarangById($id)
    {
        $this->db->query("SELECT sab.*, b.nama_barang, b.kode_barang 
                          FROM saldo_awal_barang sab 
                          JOIN barang b ON sab.id_barang = b.id_barang 
                          WHERE sab.id = :id LIMIT 1");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function simpanSaldoAwalBarang($data)
    {
        $id          = isset($data['id']) ? intval($data['id']) : 0;
        $id_barang   = intval($data['id_barang'] ?? 0);
        $kode_barang = trim($data['kode_barang'] ?? '');
        $nama_barang = trim($data['nama_barang'] ?? '');
        $stok_awal   = max(0, intval(preg_replace('/[^0-9]/', '', $data['stok_awal'] ?? '0')));
        $harga_pokok = floatval(preg_replace('/[^0-9]/', '', $data['harga_pokok'] ?? '0'));
        $harga_jual  = floatval(preg_replace('/[^0-9]/', '', $data['harga_jual'] ?? '0'));
        $keterangan  = trim($data['keterangan'] ?? '');
        if (empty($keterangan)) {
            $keterangan = 'Saldo Awal per 30 Oktober 2026';
        }
        $total_nilai = $stok_awal * $harga_pokok;

        if ($id <= 0 && empty($nama_barang) && $id_barang <= 0) {
            return ['status' => false, 'message' => 'Nama barang wajib diisi.'];
        }

        try {
            if ($id > 0) {
                // Ambil data lama agar sinkron dengan tabel master barang
                $this->db->query("SELECT id_barang, stok_awal FROM saldo_awal_barang WHERE id = :id LIMIT 1");
                $this->db->bind('id', $id);
                $oldSab = $this->db->single();
                if (!$oldSab) {
                    return ['status' => false, 'message' => 'Data saldo awal barang tidak ditemukan.'];
                }

                $id_barang = intval($oldSab['id_barang']);
                $selisihStok = $stok_awal - intval($oldSab['stok_awal']);

                // Perbarui data barang terkait jika nama diisi
                if (!empty($nama_barang)) {
                    $setHargaJual = $harga_jual > 0 ? ", harga_jual = :hjual" : "";
                    $setKode = !empty($kode_barang) ? ", kode_barang = :kode" : "";
                    $this->db->query("UPDATE barang 
                                      SET nama_barang = :nama, harga_beli = :hbeli, 
                                          stok = GREATEST(0, stok + :selisih){$setHargaJual}{$setKode}
                                      WHERE id_barang = :id_barang");
                    $this->db->bind('nama', $nama_barang);
                    $this->db->bind('hbeli', (int) $harga_pokok);
                    $this->db->bind('selisih', $selisihStok);
                    if ($harga_jual > 0) {
                        $this->db->bind('hjual', (int) $harga_jual);
                    }
                    if (!empty($kode_barang)) {
                        $this->db->bind('kode', $kode_barang);
                    }
                    $this->db->bind('id_barang', $id_barang);
                    $this->db->execute();
                }

                // Update saldo_awal_barang
                $sql = "UPDATE saldo_awal_barang 
                        SET id_barang = :id_barang, stok_awal = :stok, harga_pokok = :harga, 
                            total_nilai = :total, keterangan = :ket 
                        WHERE id = :id";
                $this->db->query($sql);
                $this->db->bind('id', $id);
            } else {
                // Tambah langsung seperti input master / penerimaan supplier
                if ($id_barang <= 0 && !empty($nama_barang)) {
                    $this->db->query("SELECT id_barang, harga_jual FROM barang WHERE LOWER(TRIM(nama_barang)) = LOWER(TRIM(:nama)) LIMIT 1");
                    $this->db->bind('nama', $nama_barang);
                    $existingBrg = $this->db->single();

                    if ($existingBrg) {
                        $id_barang = intval($existingBrg['id_barang']);
                        $setHargaJual = $harga_jual > 0 ? ", harga_jual = :hjual" : "";
                        $this->db->query("UPDATE barang 
                                          SET harga_beli = :hbeli, stok = stok + :stok{$setHargaJual}
                                          WHERE id_barang = :id_barang");
                        $this->db->bind('hbeli', (int) $harga_pokok);
                        $this->db->bind('stok', $stok_awal);
                        if ($harga_jual > 0) {
                            $this->db->bind('hjual', (int) $harga_jual);
                        }
                        $this->db->bind('id_barang', $id_barang);
                        $this->db->execute();
                    } else {
                        if (empty($kode_barang)) {
                            $kode_barang = $this->generateKodeBarangOtomatis();
                        }
                        $this->db->query("INSERT INTO barang (kode_barang, barcode, nama_barang, foto, harga_beli, harga_jual, harga_diskon, stok) 
                                          VALUES (:kode, NULL, :nama, NULL, :hbeli, :hjual, 0, :stok)");
                        $this->db->bind('kode', $kode_barang);
                        $this->db->bind('nama', $nama_barang);
                        $this->db->bind('hbeli', (int) $harga_pokok);
                        $this->db->bind('hjual', (int) $harga_jual);
                        $this->db->bind('stok', $stok_awal);
                        $this->db->execute();
                        $id_barang = intval($this->db->lastInsertId());
                    }
                }

                // Insert saldo_awal_barang
                $sql = "INSERT INTO saldo_awal_barang (id_barang, stok_awal, harga_pokok, total_nilai, keterangan) 
                        VALUES (:id_barang, :stok, :harga, :total, :ket)";
                $this->db->query($sql);
            }

            $this->db->bind('id_barang', $id_barang);
            $this->db->bind('stok', $stok_awal);
            $this->db->bind('harga', $harga_pokok);
            $this->db->bind('total', $total_nilai);
            $this->db->bind('ket', $keterangan);

            $this->db->execute();
            // Otomatis sinkronkan total ke akun 104 COA
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Saldo awal persediaan barang berhasil disimpan & disinkronkan ke COA!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()];
        }
    }

    public function hapusSaldoAwalBarang($id)
    {
        $this->db->query("DELETE FROM saldo_awal_barang WHERE id = :id");
        $this->db->bind('id', $id);
        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Data saldo awal persediaan berhasil dihapus.'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()];
        }
    }

    public function getTotalNilaiBarang()
    {
        $this->db->query("SELECT COALESCE(SUM(total_nilai), 0) AS total FROM saldo_awal_barang");
        return floatval($this->db->single()['total'] ?? 0);
    }

    /* =========================================================================
     * 2. SALDO AWAL PIUTANG PER KONSUMEN (BUKU PEMBANTU PIUTANG)
     * ========================================================================= */
    public function getAllSaldoAwalPiutang()
    {
        $this->db->query("SELECT * FROM saldo_awal_piutang ORDER BY tgl_faktur ASC, id ASC");
        return $this->db->resultSet();
    }

    public function getSaldoAwalPiutangById($id)
    {
        $this->db->query("SELECT * FROM saldo_awal_piutang WHERE id = :id LIMIT 1");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function simpanSaldoAwalPiutang($data)
    {
        $id             = isset($data['id']) ? intval($data['id']) : 0;
        $nama_konsumen  = trim($data['nama_konsumen'] ?? '');
        $no_faktur      = trim($data['no_faktur'] ?? '');
        $tgl_faktur     = !empty($data['tgl_faktur']) ? trim($data['tgl_faktur']) : date('Y-m-d');
        $jatuh_tempo    = !empty($data['jatuh_tempo']) ? trim($data['jatuh_tempo']) : null;
        $jumlah_piutang = floatval(preg_replace('/[^0-9]/', '', $data['jumlah_piutang'] ?? '0'));
        $keterangan     = trim($data['keterangan'] ?? '');
        $barangData     = $this->parseSelectedSaldoBarang($data, 'jual');

        if ($jumlah_piutang <= 0 && $barangData['total_harga'] > 0) {
            $jumlah_piutang = floatval($barangData['total_harga']);
        }

        if (empty($nama_konsumen)) {
            return ['status' => false, 'message' => 'Nama konsumen wajib diisi.'];
        }

        if ($id > 0) {
            $sql = "UPDATE saldo_awal_piutang 
                    SET nama_konsumen = :nama, no_faktur = :faktur, tgl_faktur = :tgl, 
                        jatuh_tempo = :jt, jumlah_piutang = :jml, 
                        detail_barang = :detail_barang, items_json = :items_json,
                        keterangan = :ket 
                    WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind('id', $id);
        } else {
            $sql = "INSERT INTO saldo_awal_piutang (nama_konsumen, no_faktur, tgl_faktur, jatuh_tempo, jumlah_piutang, detail_barang, items_json, keterangan) 
                    VALUES (:nama, :faktur, :tgl, :jt, :jml, :detail_barang, :items_json, :ket)";
            $this->db->query($sql);
        }

        $this->db->bind('nama', $nama_konsumen);
        $this->db->bind('faktur', $no_faktur);
        $this->db->bind('tgl', $tgl_faktur);
        $this->db->bind('jt', $jatuh_tempo);
        $this->db->bind('jml', $jumlah_piutang);
        $this->db->bind('detail_barang', $barangData['detail_barang']);
        $this->db->bind('items_json', $barangData['items_json']);
        $this->db->bind('ket', $keterangan);

        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Saldo awal piutang berhasil disimpan & disinkronkan ke COA!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()];
        }
    }

    public function hapusSaldoAwalPiutang($id)
    {
        $this->db->query("DELETE FROM saldo_awal_piutang WHERE id = :id");
        $this->db->bind('id', $id);
        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Data saldo awal piutang berhasil dihapus.'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()];
        }
    }

    public function getTotalPiutang()
    {
        $this->db->query("SELECT COALESCE(SUM(jumlah_piutang), 0) AS total FROM saldo_awal_piutang");
        return floatval($this->db->single()['total'] ?? 0);
    }

    /* =========================================================================
     * 3. SALDO AWAL UTANG PER SUPPLIER (BUKU PEMBANTU UTANG)
     * ========================================================================= */
    public function getAllSaldoAwalUtang()
    {
        $this->db->query("SELECT sau.*, s.no_telp, s.alamat 
                          FROM saldo_awal_utang sau 
                          LEFT JOIN supplier s ON sau.id_supplier = s.id_supplier 
                          ORDER BY sau.tgl_faktur ASC, sau.id ASC");
        return $this->db->resultSet();
    }

    public function getSaldoAwalUtangById($id)
    {
        $this->db->query("SELECT * FROM saldo_awal_utang WHERE id = :id LIMIT 1");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function simpanSaldoAwalUtang($data)
    {
        $id           = isset($data['id']) ? intval($data['id']) : 0;
        $id_supplier  = !empty($data['id_supplier']) ? intval($data['id_supplier']) : null;
        $nama_supplier = trim($data['nama_supplier'] ?? '');
        $no_faktur    = trim($data['no_faktur'] ?? '');
        $tgl_faktur   = !empty($data['tgl_faktur']) ? trim($data['tgl_faktur']) : date('Y-m-d');
        $jatuh_tempo  = !empty($data['jatuh_tempo']) ? trim($data['jatuh_tempo']) : null;
        $jumlah_utang = floatval(preg_replace('/[^0-9]/', '', $data['jumlah_utang'] ?? '0'));
        $keterangan   = trim($data['keterangan'] ?? '');

        // Jika pilih dari master supplier, lengkapi nama jika kosong
        if ($id_supplier > 0 && empty($nama_supplier)) {
            $this->db->query("SELECT nama_supplier FROM supplier WHERE id_supplier = :id LIMIT 1");
            $this->db->bind('id', $id_supplier);
            $sup = $this->db->single();
            if ($sup) {
                $nama_supplier = $sup['nama_supplier'];
            }
        }

        // Sinkronkan ke master supplier jika nama diisi tapi id_supplier belum ada
        if (!empty($nama_supplier)) {
            $this->db->query("SELECT id_supplier FROM supplier WHERE nama_supplier = :nama COLLATE utf8mb4_general_ci LIMIT 1");
            $this->db->bind('nama', $nama_supplier);
            $existingSup = $this->db->single();
            if ($existingSup) {
                $id_supplier = $existingSup['id_supplier'];
            } else {
                $this->db->query("INSERT INTO supplier (nama_supplier, no_telp) VALUES (:nama, '')");
                $this->db->bind('nama', $nama_supplier);
                $this->db->execute();
                $id_supplier = $this->db->lastInsertId();
            }
        }

        if (empty($nama_supplier)) {
            return ['status' => false, 'message' => 'Nama supplier wajib diisi.'];
        }

        $barangData = $this->parseSelectedSaldoBarang($data, 'hpp');

        if ($jumlah_utang <= 0 && $barangData['total_harga'] > 0) {
            $jumlah_utang = floatval($barangData['total_harga']);
        }

        if ($id > 0) {
            $sql = "UPDATE saldo_awal_utang 
                    SET id_supplier = :id_sup, nama_supplier = :nama, no_faktur = :faktur, 
                        tgl_faktur = :tgl, jatuh_tempo = :jt, jumlah_utang = :jml, 
                        detail_barang = :detail_barang, items_json = :items_json,
                        keterangan = :ket 
                    WHERE id = :id";
            $this->db->query($sql);
            $this->db->bind('id', $id);
        } else {
            $sql = "INSERT INTO saldo_awal_utang (id_supplier, nama_supplier, no_faktur, tgl_faktur, jatuh_tempo, jumlah_utang, detail_barang, items_json, keterangan) 
                    VALUES (:id_sup, :nama, :faktur, :tgl, :jt, :jml, :detail_barang, :items_json, :ket)";
            $this->db->query($sql);
        }

        $this->db->bind('id_sup', $id_supplier);
        $this->db->bind('nama', $nama_supplier);
        $this->db->bind('faktur', $no_faktur);
        $this->db->bind('tgl', $tgl_faktur);
        $this->db->bind('jt', $jatuh_tempo);
        $this->db->bind('jml', $jumlah_utang);
        $this->db->bind('detail_barang', $barangData['detail_barang']);
        $this->db->bind('items_json', $barangData['items_json']);
        $this->db->bind('ket', $keterangan);

        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Saldo awal utang supplier berhasil disimpan & disinkronkan ke COA!'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()];
        }
    }

    public function hapusSaldoAwalUtang($id)
    {
        $this->db->query("DELETE FROM saldo_awal_utang WHERE id = :id");
        $this->db->bind('id', $id);
        try {
            $this->db->execute();
            $this->sinkronkanKeCoa();
            return ['status' => true, 'message' => 'Data saldo awal utang berhasil dihapus.'];
        } catch (PDOException $e) {
            return ['status' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()];
        }
    }

    public function getTotalUtang()
    {
        $this->db->query("SELECT COALESCE(SUM(jumlah_utang), 0) AS total FROM saldo_awal_utang");
        return floatval($this->db->single()['total'] ?? 0);
    }

    /* =========================================================================
     * 4. SINKRONISASI BUKU PEMBANTU DENGAN COA (BUKU BESAR UMUM)
     * ========================================================================= */
    public function sinkronkanKeCoa()
    {
        $totBarang  = $this->getTotalNilaiBarang();
        $totPiutang = $this->getTotalPiutang();
        $totUtang   = $this->getTotalUtang();

        // 1. Update Akun 104 (Persediaan Barang Dagang)
        $this->db->query("UPDATE coa SET saldo_awal = :val WHERE kode_akun = '104'");
        $this->db->bind('val', $totBarang);
        $this->db->execute();

        // 2. Update Akun 103 (Piutang Dagang)
        $this->db->query("UPDATE coa SET saldo_awal = :val WHERE kode_akun = '103'");
        $this->db->bind('val', $totPiutang);
        $this->db->execute();

        // 3. Update Akun 201 (Utang Dagang)
        $this->db->query("UPDATE coa SET saldo_awal = :val WHERE kode_akun = '201'");
        $this->db->bind('val', $totUtang);
        $this->db->execute();

        return [
            'status'         => true,
            'total_barang'   => $totBarang,
            'total_piutang'  => $totPiutang,
            'total_utang'    => $totUtang,
            'message'        => 'Sinkronisasi berhasil! Saldo akun 104, 103, dan 201 di COA telah disesuaikan dengan rincian buku pembantu.'
        ];
    }

    /**
     * Mengecek perbandingan nilai rincian pembantu vs saldo_awal di tabel COA
     */
    public function getStatusSinkronisasi()
    {
        $totBarang  = $this->getTotalNilaiBarang();
        $totPiutang = $this->getTotalPiutang();
        $totUtang   = $this->getTotalUtang();

        $this->db->query("SELECT kode_akun, saldo_awal FROM coa WHERE kode_akun IN ('103', '104', '201')");
        $coaList = $this->db->resultSet();
        $coaMap = [];
        foreach ($coaList as $c) {
            $coaMap[$c['kode_akun']] = floatval($c['saldo_awal']);
        }

        $coaBarang  = $coaMap['104'] ?? 0;
        $coaPiutang = $coaMap['103'] ?? 0;
        $coaUtang   = $coaMap['201'] ?? 0;

        return [
            'barang' => [
                'rincian' => $totBarang,
                'coa'     => $coaBarang,
                'selisih' => abs($totBarang - $coaBarang),
                'sinkron' => abs($totBarang - $coaBarang) < 0.01
            ],
            'piutang' => [
                'rincian' => $totPiutang,
                'coa'     => $coaPiutang,
                'selisih' => abs($totPiutang - $coaPiutang),
                'sinkron' => abs($totPiutang - $coaPiutang) < 0.01
            ],
            'utang' => [
                'rincian' => $totUtang,
                'coa'     => $coaUtang,
                'selisih' => abs($totUtang - $coaUtang),
                'sinkron' => abs($totUtang - $coaUtang) < 0.01
            ],
            'semua_sinkron' => (abs($totBarang - $coaBarang) < 0.01 && abs($totPiutang - $coaPiutang) < 0.01 && abs($totUtang - $coaUtang) < 0.01)
        ];
    }
}
