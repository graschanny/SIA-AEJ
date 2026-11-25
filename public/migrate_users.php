<?php
require_once '../app/config/config.php';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Koneksi ke database berhasil.\n";

    // Create table
    $query = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'kasir', 'gudang') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ";
    $pdo->exec($query);
    echo "Tabel 'users' berhasil dibuat atau sudah ada.\n";

    // Clear existing data (optional, but good for resetting)
    $pdo->exec("TRUNCATE TABLE users;");

    // Insert users
    // password defaultnya disamakan, pakai password_hash
    $users = [
        ['username' => 'admin', 'password' => password_hash('admin', PASSWORD_DEFAULT), 'role' => 'admin'],
        ['username' => 'kasir', 'password' => password_hash('kasir', PASSWORD_DEFAULT), 'role' => 'kasir'],
        ['username' => 'gudang', 'password' => password_hash('gudang', PASSWORD_DEFAULT), 'role' => 'gudang'],
    ];

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
    
    foreach ($users as $u) {
        $stmt->execute($u);
        echo "User '{$u['username']}' berhasil ditambahkan.\n";
    }

    echo "Migrasi Selesai!\n";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
