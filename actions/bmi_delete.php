<?php
require_once __DIR__ . '/../config/db.php';
$id = (int)($_GET['id'] ?? 0);
$user_id = (int)($_GET['user_id'] ?? 0);

if ($id>0) {
    $stmt = $conn->prepare("DELETE FROM bmi_records WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
}

header("Location: {$BASE_URL}/pages/user.php?id={$user_id}");
exit;
