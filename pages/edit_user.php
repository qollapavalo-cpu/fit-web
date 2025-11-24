
<?php
require_once __DIR__ . '/../config/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id<=0) header("Location: {$BASE_URL}/pages/index.php");
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$id);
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
      <h4 class="mb-3">Edit User</h4>

      <form action="<?= $BASE_URL ?>/actions/user_update.php" method="post">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Umur</label>
            <input name="umur" type="number" min="0" class="form-control" value="<?= $user['umur'] ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select">
              <option <?= $user['jenis_kelamin']=='Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
              <option <?= $user['jenis_kelamin']=='Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
          </div>
        </div>

        <div class="mt-4 d-grid">
          <button class="btn btn-success">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../components/footer.php'; ?>
