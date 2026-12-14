<?php
// Koneksi PDO ke MySQL/MariaDB StudioMusik (XAMPP).
// Ganti placeholder di bawah dengan setting laptop kamu.
// JANGAN commit password asli ke GitHub.
declare(strict_types=1);

$DB_HOST = 'localhost';
$DB_NAME = 'db_studio_musik';
$DB_USER = 'root';            // placeholder: user MySQL XAMPP kamu
$DB_PASS = '';                // placeholder: password MySQL kamu (kosong = default XAMPP)

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Koneksi database gagal. Cek XAMPP (Apache + MySQL jalan) dan setting di api/koneksi.php.']);
    exit;
}
