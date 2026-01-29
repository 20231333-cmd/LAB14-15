<?php

$isLocal = str_contains($_SERVER['HTTP_HOST'], 'localhost');

// Sửa đường dẫn: Thêm "/.." để lùi ra khỏi thư mục 'app' tìm về thư mục gốc
$config = $isLocal
    ? require __DIR__ . '/../config/config.local.php'
    : require __DIR__ . '/../config/config.prod.php';

try {
    $db = new PDO(
        "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4",
        $config['user'],
        $config['pass']
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Không kết nối được DB: " . $e->getMessage());
}