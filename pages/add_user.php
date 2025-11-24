<?php
require_once __DIR__ . '/../config/db.php';
include_once __DIR__ . '/../components/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card card-glass p-4">
      <h4 class="mb-3">Tambah User Baru</h4>

      <form action="<?= $BASE_URL ?>/actions/user_create.php" method="post">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input name="nama" class="form-control" required>
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Umur</label>
            <input name="umur" type="number" min="0" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select">
              <option>Laki-laki</option>
              <option>Perempuan</option>
            </select>
          </div>
        </div>

        <div class="mt-4 d-grid">
          <button class="btn btn-primary">Simpan User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../components/footer.php'; ?>
