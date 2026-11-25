<?php

class Supplier_model {
    private $table = 'supplier';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllSupplier()
    {
        $query = "SELECT s.*, 
                         -- 1. Faktur dari transaksi penerimaan barang
                         (SELECT COUNT(*) 
                          FROM penerimaan p 
                          WHERE (p.nama_supplier = s.nama_supplier OR p.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci) 
                          AND p.status_bayar != 'Lunas') AS jumlah_faktur_penerimaan,
                         (SELECT IFNULL(SUM(total_biaya - total_dibayar), 0) 
                          FROM penerimaan p 
                          WHERE (p.nama_supplier = s.nama_supplier OR p.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci) 
                          AND p.status_bayar != 'Lunas') AS total_tagihan_penerimaan,

                         -- 2. Faktur dari saldo awal utang supplier
                         (SELECT COUNT(*) 
                          FROM saldo_awal_utang sau 
                          WHERE (sau.id_supplier = s.id_supplier OR sau.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci) 
                          AND sau.jumlah_utang > 0) AS jumlah_faktur_saldo_awal,
                         (SELECT IFNULL(SUM(sau.jumlah_utang), 0) 
                          FROM saldo_awal_utang sau 
                          WHERE (sau.id_supplier = s.id_supplier OR sau.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci)) AS total_tagihan_saldo_awal,

                         -- 3. Total gabungan
                         (
                            (SELECT COUNT(*) 
                             FROM penerimaan p 
                             WHERE (p.nama_supplier = s.nama_supplier OR p.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci) 
                             AND p.status_bayar != 'Lunas')
                            +
                            (SELECT COUNT(*) 
                             FROM saldo_awal_utang sau 
                             WHERE (sau.id_supplier = s.id_supplier OR sau.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci) 
                             AND sau.jumlah_utang > 0)
                         ) AS jumlah_faktur_belum_lunas,
                         (
                            (SELECT IFNULL(SUM(total_biaya - total_dibayar), 0) 
                             FROM penerimaan p 
                             WHERE (p.nama_supplier = s.nama_supplier OR p.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci) 
                             AND p.status_bayar != 'Lunas')
                            +
                            (SELECT IFNULL(SUM(sau.jumlah_utang), 0) 
                             FROM saldo_awal_utang sau 
                             WHERE (sau.id_supplier = s.id_supplier OR sau.nama_supplier = s.nama_supplier COLLATE utf8mb4_general_ci))
                         ) AS total_tagihan
                  FROM " . $this->table . " s
                  ORDER BY s.id_supplier DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getSupplierById($id)
    {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id_supplier = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataSupplier($data)
    {
        $query = "INSERT INTO " . $this->table . " (nama_supplier, no_telp) 
                  VALUES (:nama_supplier, :no_telp)";
        
        $this->db->query($query);
        $this->db->bind('nama_supplier', trim($data['nama_supplier']));
        $this->db->bind('no_telp', trim($data['no_telp'] ?? ''));

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function ubahDataSupplier($data)
    {
        // Ambil nama lama sebelum update untuk sync ke penerimaan jika nama berubah
        $this->db->query("SELECT nama_supplier FROM " . $this->table . " WHERE id_supplier = :id");
        $this->db->bind('id', $data['id_supplier']);
        $lama = $this->db->single();

        $namaBaru = trim($data['nama_supplier']);
        $query = "UPDATE " . $this->table . " 
                  SET nama_supplier = :nama_supplier, no_telp = :no_telp 
                  WHERE id_supplier = :id_supplier";
        $this->db->query($query);
        $this->db->bind('nama_supplier', $namaBaru);
        $this->db->bind('no_telp', trim($data['no_telp'] ?? ''));
        $this->db->bind('id_supplier', $data['id_supplier']);
        $this->db->execute();

        if ($lama && !empty($lama['nama_supplier']) && $lama['nama_supplier'] !== $namaBaru) {
            $this->db->query("UPDATE penerimaan SET nama_supplier = :nama_baru WHERE nama_supplier = :nama_lama");
            $this->db->bind('nama_baru', $namaBaru);
            $this->db->bind('nama_lama', $lama['nama_supplier']);
            $this->db->execute();

            $this->db->query("UPDATE saldo_awal_utang SET nama_supplier = :nama_baru WHERE id_supplier = :id OR nama_supplier = :nama_lama COLLATE utf8mb4_general_ci");
            $this->db->bind('nama_baru', $namaBaru);
            $this->db->bind('id', $data['id_supplier']);
            $this->db->bind('nama_lama', $lama['nama_supplier']);
            $this->db->execute();
        }

        return $this->db->rowCount();
    }

    public function hapusDataSupplier($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id_supplier = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
