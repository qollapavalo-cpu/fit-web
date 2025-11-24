<?php
require_once __DIR__ . '/../config/db.php';

$id = (int)($_POST['id'] ?? 0);
$user_id = (int)($_POST['user_id'] ?? 0);
$berat = (float)($_POST['berat'] ?? 0);
$tinggi_cm = (float)($_POST['tinggi'] ?? 0);
$gender = $user['jenis_kelamin'];
$umur = $user['umur'];

if ($user_id<=0 || $berat<=0 || $tinggi_cm<=0) {
    header("Location: {$BASE_URL}/pages/user.php?id={$user_id}");
    exit;
}

$tinggi_m = $tinggi_cm / 100;
$bmi = $berat / ($tinggi_m * $tinggi_m);  
if ($gender === 'Laki-laki') {
    $bmi *= 0.98;
} else {
    $bmi *= 1.02;
}

if ($umur < 18) {
    $bmi *= 0.95;
} elseif ($umur >= 65) {
    $bmi *= 1.07;
}

$bmi = round($bmi, 2);
if ($bmi < 18.5) $kategori = 'Kurus';
elseif ($bmi < 24.9) $kategori = 'Normal';
elseif ($bmi < 29.9) $kategori = 'Gemuk';
else $kategori = 'Obesitas';

$stmt = $conn->prepare("UPDATE bmi_records SET berat=?, tinggi=?, bmi=?, kategori=? WHERE id=?");
$stmt->bind_param("ddssi", $berat, $tinggi_cm, $bmi, $kategori, $id);
$stmt->execute();
$stmt->close();

header("Location: {$BASE_URL}/pages/user.php?id={$user_id}");
exit;
