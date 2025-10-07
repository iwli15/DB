<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
if (!isLogged()) { flash('سجل دخول '); header('Location: login.php'); exit; }

$res = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
$cats = [];
while ($r = mysqli_fetch_assoc($res)) $cats[] = $r;

include 'header.php';
?>
<a href="dashboard.php" class="btn btn-light mb-3">◀ رجوع</a>
<div class="card p-3">
  <h5 class="mb-3">قائمة الفئات</h5>
  <table class="table">
    <thead><tr><th>#</th><th>اسم الفئة</th></tr></thead>
    <tbody>
      <?php foreach ($cats as $c): ?>
        <tr><td><?php echo $c['id']; ?></td><td><?php echo esc($c['name']); ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
