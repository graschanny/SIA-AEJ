<?php

class Tutupkas_model {
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Menghitung total penjualan khusus hari ini
    public function getTotalPenjualanHariIni()
    {
        $tanggal_hari_ini = date('Y-m-d');
        
        $query = "SELECT SUM(total_harga) as total_hari_ini 
                  FROM penjualan 
                  WHERE DATE(tanggal) = :tanggal_hari_ini";
        
        $this->db->query($query);
        $this->db->bind('tanggal_hari_ini', $tanggal_hari_ini);
        $hasil = $this->db->single();

        // Jika belum ada penjualan, kembalikan nilai 0
        return $hasil['total_hari_ini'] ?? 0;
    }

    // Fungsi untuk menyimpan data tutup kas ke database
    public function simpanTutupKas($data)
    {
        $query = "INSERT INTO tutup_kas (tanggal, total_sistem, uang_fisik, selisih, waktu_tutup) 
                  VALUES (:tanggal, :total_sistem, :uang_fisik, :selisih, :waktu_tutup)";
        
        $this->db->query($query);
        
        // Gunakan tanggal dari form jika ada
        $tanggal_simpan = $data['tanggal_tutup'] ?? date('Y-m-d');
        
        $this->db->bind('tanggal', $tanggal_simpan);
        $this->db->bind('total_sistem', $data['total_sistem']);
        $this->db->bind('uang_fisik', $data['uang_fisik']);
        $this->db->bind('selisih', $data['selisih']);
        $this->db->bind('waktu_tutup', date('Y-m-d H:i:s'));

        $this->db->execute();
        
        return $this->db->rowCount();
    }

    // Mengambil semua riwayat tutup kas dari yang paling baru
    public function getAllRiwayat()
    {
        $query = "SELECT * FROM tutup_kas ORDER BY waktu_tutup DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function getDetailPenjualanHariIni($tanggal = null)
    {
        $tanggal_target = ($tanggal != null) ? $tanggal : date('Y-m-d');
        
        // Kita gunakan DATE() dengan pembungkus konversi string untuk memastikan waktu jam-menit-detik terpotong sempurna
        $query = "SELECT p.no_nota, p.tanggal, b.nama_barang, dp.jumlah, 
                         b.harga_jual AS harga_normal, 
                         dp.harga_satuan AS harga_jual, 
                         dp.subtotal AS subtotal
                  FROM detail_penjualan dp
                  JOIN penjualan p ON dp.id_penjualan = p.id_penjualan
                  JOIN barang b ON dp.id_barang = b.id_barang
                  WHERE DATE(p.tanggal) = :tanggal_target
                  ORDER BY p.tanggal DESC";
                  
        $this->db->query($query);
        $this->db->bind('tanggal_target', $tanggal_target);
        
        return $this->db->resultSet();
    }

    // Fungsi untuk mengambil riwayat tanggal tutup kas (dropdown shift)
    public function getRiwayatTanggalTutupKas()
    {
        // Mengambil daftar tanggal yang unik (tidak ganda) dari tabel penjualan
        $query = "SELECT DISTINCT DATE(tanggal) as tgl FROM penjualan WHERE tanggal IS NOT NULL AND tanggal > '1000-01-01' ORDER BY tgl DESC";
        $this->db->query($query);
        
        return $this->db->resultSet();
    }

    public function cekTutupKasByTanggal($tanggal)
    {
        // Asumsi nama tabel adalah 'tutup_kas' dan kolomnya 'tanggal' (sesuaikan jika berbeda)
        $this->db->query("SELECT * FROM tutup_kas WHERE DATE(tanggal) = :tanggal LIMIT 1");
        $this->db->bind('tanggal', $tanggal);
        return $this->db->single(); // Mengembalikan data jika sudah ada, atau false/null jika belum
    }
}