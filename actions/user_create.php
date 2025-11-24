<?php
require_once __DIR__ . '/../config/db.php';

$nama = trim($_POST['nama'] ?? '');
$umur = (int)($_POST['umur'] ?? 0);
$jk = $_POST['jenis_kelamin'] ?? 'Laki-laki';

if (!$nama) header("Location: {$BASE_URL}/pages/add_user.php");

$stmt = $conn->prepare("INSERT INTO users (nama, umur, jenis_kelamin) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $nama, $umur, $jk);
$stmt->execute();
$stmt->close();

header("Location: {$BASE_URL}/pages/index.php");
exit;

