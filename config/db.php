<?php
// config/db.php
// Sesuaikan credential jika perlu
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'bmi_app_2';

// Base URL (jika proyek tidak di root, ubah ke '/foldermu')
$BASE_URL = '/bmi-app';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
