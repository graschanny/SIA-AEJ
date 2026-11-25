<?php
// Kunci Zona Waktu ke WIB (Waktu Indonesia Barat)
date_default_timezone_set('Asia/Jakarta');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Menjalankan session jika nanti butuh login
if( !session_id() ) session_start();

// Memanggil semua file inti
require_once '../app/init.php';

// Menjalankan aplikasi
$app = new App();