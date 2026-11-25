<?php
// Menjalankan session jika nanti butuh login/menyimpan data sementara
if( !session_id() ) session_start();

// Memanggil semua file inti
require_once '../app/init.php';

// Menjalankan aplikasi
$app = new App();