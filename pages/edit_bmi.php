<?php
require_once __DIR__ . '/../config/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id<=0) header("Location: {$BASE_URL}/pages/index.php");

$stmt = $conn->prepare("SELECT r.*, u.nama FROM bmi_records r JOIN users u ON u.id=r.user_id WHERE r.id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
$stmt->close();
if (!$data) header("Location: {$BASE_URL}/pages/index.php");

include_once __DIR__ . '/../components/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card card-glass p-4">
      <h4 class="mb-3">Edit BMI — <?= htmlspecialchars($data['nama']) ?></h4>

      <form action="<?= $BASE_URL ?>/actions/bmi_update.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <input type="hidden" name="user_id" value="<?= $data['user_id'] ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Berat (kg)</label>
            <input name="berat" type="number" step="0.1" min="0" class="form-control" value="<?= $data['berat'] ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tinggi (cm)</label>
            <input name="tinggi" type="number" step="0.1" min="0" class="form-control" value="<?= $data['tinggi'] ?>" required>
          </div>
        </div>

        <div class="mt-4 d-grid">
          <button class="btn btn-success">Simpan Perubahan</button>
        </div>
      </form>

      <a class="btn btn-link mt-3" href="<?= $BASE_URL ?>/pages/user.php?id=<?= $data['user_id'] ?>">Kembali</a>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../components/footer.php'; ?>
