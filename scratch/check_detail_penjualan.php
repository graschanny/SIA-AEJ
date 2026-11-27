<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';

$db = new Database();

$db->query("DESCRIBE detail_penjualan");
print_r($db->resultSet());

$db->query("SELECT * FROM detail_penjualan ORDER BY id_detail DESC LIMIT 5");
print_r($db->resultSet());
