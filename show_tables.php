<?php
$db = new PDO('mysql:host=localhost;dbname=sia', 'root', '');
$stmt = $db->query('SHOW TABLES');
print_r($stmt->fetchAll(PDO::FETCH_COLUMN));
?>
