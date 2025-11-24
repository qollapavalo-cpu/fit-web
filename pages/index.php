<?php
require_once __DIR__ . '/../config/db.php';
include_once __DIR__ . '/../components/header.php';

$res = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = [];
while ($r = $res->fetch_assoc()) $users[] = $r;
?>

<div class="row">
  <div class="col-12">
    <div class="card card-glass p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Daftar User</h4>
        <a href="<?= $BASE_URL ?>/pages/add_user.php" class="btn btn-primary">+ Tambah User</a>
      </div>

      <?php if (count($users) === 0): ?>
        <div class="text-center text-muted py-5">Belum ada user. Tambah user baru.</div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
          <thead>
            <tr>
              <th>Nama</th><th>Umur</th><th>Jenis Kelamin</th><th>Terdaftar</th><th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['nama']) ?></td>
              <td><?= $u['umur'] ?></td>
              <td><?= $u['jenis_kelamin'] ?></td>
              <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
              <td>
                <a class="btn btn-sm btn-outline-primary" href="<?= $BASE_URL ?>/pages/user.php?id=<?= $u['id'] ?>">Buka</a>
                <a class="btn btn-sm btn-outline-warning" href="<?= $BASE_URL ?>/pages/edit_user.php?id=<?= $u['id'] ?>">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="<?= $BASE_URL ?>/actions/user_delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini? Semua riwayat akan terhapus.')">Hapus</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../components/footer.php'; ?>
