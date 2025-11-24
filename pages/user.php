<?php
require_once __DIR__ . '/../config/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id<=0) header("Location: {$BASE_URL}/pages/index.php");

// ambil user
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();
if (!$user) header("Location: {$BASE_URL}/pages/index.php");

// ambil riwayat
$stmt = $conn->prepare("SELECT * FROM bmi_records WHERE user_id=? ORDER BY tanggal_input ASC");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
$stmt->close();

include '../helpers/health_advice.php';

$umur   = $user['umur'];
$gender = $user['jenis_kelamin'];
$latest_bmi = count($rows) > 0 ? $rows[count($rows)-1]['bmi'] : null;
$advice = getHealthAdvice($latest_bmi, $umur, $gender);

include_once __DIR__ . '/../components/header.php';
?>

<div class="row">
  <div class="col-lg-5">
    <div class="card card-glass p-4 mb-4">
      <h4><?= htmlspecialchars($user['nama']) ?></h4>
      <p class="text-muted mb-1">Umur: <?= $user['umur'] ?></p>
      <p class="text-muted">Jenis Kelamin: <?= $user['jenis_kelamin'] ?></p>

      <div class="mt-3">
        <a href="<?= $BASE_URL ?>/pages/add_bmi.php?user_id=<?= $user['id'] ?>" class="btn btn-primary mb-2 w-100">+ Tambah Data BMI</a>
        <a href="<?= $BASE_URL ?>/pages/edit_user.php?id=<?= $user['id'] ?>" class="btn btn-outline-secondary w-100">Edit User</a>
      </div>
    </div>

    <div class="card card-glass p-3">
      <h5 class="mb-3">Riwayat Terakhir</h5>
      <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered">
          <thead class="table-light">
            <tr><th>Tanggal</th><th>BMI</th><th>Kategori</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php if (count($rows)===0): ?>
              <tr><td colspan="4" class="text-center text-muted">Belum ada data BMI</td></tr>
            <?php else: ?>
              <?php foreach (array_reverse($rows) as $r): ?>
              <tr>
                <td><?= date('d M Y H:i', strtotime($r['tanggal_input'])) ?></td>
                <td><?= number_format($r['bmi'],2) ?></td>
                <td><?= $r['kategori'] ?></td>
                <td>
                  <a class="btn btn-sm btn-outline-warning" href="<?= $BASE_URL ?>/pages/edit_bmi.php?id=<?= $r['id'] ?>">Edit</a>
                  <a class="btn btn-sm btn-outline-danger" href="<?= $BASE_URL ?>/actions/bmi_delete.php?id=<?= $r['id'] ?>&user_id=<?= $user['id'] ?>" onclick="return confirm('Hapus record?')">Hapus</a>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card card-glass p-4">
      <h5 class="mb-3">Grafik BMI</h5>
      <canvas id="bmiLineChart" height="220"></canvas>
    </div>
    <div class="card card-glass p-4 mt-4">
      <h5 class="mb-3">Saran Kesehatan</h5>
      <?php if ($latest_bmi === null): ?>
        <p class="text-muted">Tambahkan data BMI untuk melihat saran kesehatan.</p>
      <?php else: ?>
        <p><?= htmlspecialchars($advice) ?></p>
      <?php endif; ?>
  </div>
</div>

<script>
const rows = <?= json_encode($rows) ?>;
const labels = rows.map(r => new Date(r.tanggal_input).toLocaleString());
const bmiValues = rows.map(r => parseFloat(r.bmi));
</script>

<script>
const ctx = document.getElementById('bmiLineChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: labels,
    datasets: [{
      label: 'BMI',
      data: bmiValues,
      fill: true,
      tension: 0.3,
      borderColor: 'rgb(99,102,241)',
      backgroundColor: 'rgba(99,102,241,0.08)',
      pointRadius: 4
    }]
  },
  options: {
    responsive: true,
    scales: { y: { beginAtZero: true } },
    plugins: { legend: { display: false } }
  }
});
</script>

<?php include_once __DIR__ . '/../components/footer.php'; ?>
