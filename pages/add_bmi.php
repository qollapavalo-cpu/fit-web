<?php
require_once __DIR__ . '/../config/db.php';
$user_id = (int)($_GET['user_id'] ?? 0);
if ($user_id <= 0) header("Location: {$BASE_URL}/pages/index.php");

// ambil user untuk tampilkan nama
$stmt = $conn->prepare("SELECT id,nama FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();
if (!$user) header("Location: {$BASE_URL}/pages/index.php");

include_once __DIR__ . '/../components/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card card-glass p-4">
      <h4 class="mb-3">Tambah Data BMI — <?= htmlspecialchars($user['nama']) ?></h4>

      <form action="<?= $BASE_URL ?>/actions/bmi_create.php" method="post">
        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Berat (kg)</label>
            <input name="berat" type="number" step="0.1" min="0" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tinggi (cm)</label>
            <input name="tinggi" type="number" step="0.1" min="0" class="form-control" required>
          </div>
        </div>

        <div class="mt-4 d-grid">
          <button class="btn btn-primary">Hitung & Simpan</button>
        </div>
      </form>

    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../components/footer.php'; ?>
