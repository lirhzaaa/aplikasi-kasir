<?php

require 'vendor/autoload.php';

$db_config = include 'config/database.php';
$host = $db_config['connections']['mysql']['host'];
$database = $db_config['connections']['mysql']['database'];
$username = $db_config['connections']['mysql']['username'];
$password = $db_config['connections']['mysql']['password'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $hashedPassword = password_hash('123456', PASSWORD_BCRYPT);

    $now = date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, created_at, updated_at)
                          VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->execute(['Kasir1', 'kasir1@gmail.com', $hashedPassword, 'staff', $now, $now]);

    echo "User berhasil dibuat!";

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
