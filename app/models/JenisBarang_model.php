<?php

class JenisBarang_model {
    private $table = 'jenis_kode_barang';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllJenis()
    {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY kode_prefix ASC");
        return $this->db->resultSet();
    }

    public function getJenisById($id)
    {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id_jenis = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function tambahDataJenis($data)
    {
        $query = "INSERT INTO " . $this->table . " (kode_prefix, keterangan) VALUES (:kode_prefix, :keterangan)";
        $this->db->query($query);
        
        $kode = strtoupper(trim($data['kode_prefix']));
        $this->db->bind('kode_prefix', $kode);
        $this->db->bind('keterangan', $data['keterangan']);
        
        try {
            $this->db->execute();
            return $this->db->rowCount();
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function ubahDataJenis($data)
    {
        $query = "UPDATE " . $this->table . " 
                  SET kode_prefix = :kode_prefix, keterangan = :keterangan 
                  WHERE id_jenis = :id_jenis";
        $this->db->query($query);
        
        $kode = strtoupper(trim($data['kode_prefix']));
        $this->db->bind('kode_prefix', $kode);
        $this->db->bind('keterangan', trim($data['keterangan']));
        $this->db->bind('id_jenis', $data['id_jenis']);
        
        try {
            $this->db->execute();
            return $this->db->rowCount();
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function hapusDataJenis($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id_jenis = :id";
        $this->db->query($query);
        $this->db->bind('id', $id);
        
        try {
            $this->db->execute();
            return $this->db->rowCount();
        } catch (PDOException $e) {
            return 0;
        }
    }
}
