<?php
require_once __DIR__ . '/../config/db.php';

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$umur = (int)($_POST['umur'] ?? 0);
$jk = $_POST['jenis_kelamin'] ?? 'Laki-laki';

if ($id<=0 || !$nama) header("Location: {$BASE_URL}/pages/index.php");

$stmt = $conn->prepare("UPDATE users SET nama=?, umur=?, jenis_kelamin=? WHERE id=?");
$stmt->bind_param("sisi", $nama, $umur, $jk, $id);
$stmt->execute();
$stmt->close();

header("Location: {$BASE_URL}/pages/index.php");
exit;
