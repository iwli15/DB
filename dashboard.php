<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
if (!isLogged()) { flash('سجل دخول '); header('Location: login.php'); exit; }


$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM news WHERE deleted=0"))[0] ?? 0;
$deleted = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM news WHERE deleted=1"))[0] ?? 0;


$sql = "SELECT n.*, c.name AS category, u.name AS author FROM news n
        JOIN categories c ON n.category_id = c.id
        JOIN users u ON n.user_id = u.id
        WHERE n.deleted = 0
        ORDER BY n.created_at DESC
        LIMIT 6";
$res = mysqli_query($conn, $sql);
$latest = [];


include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="page-title">لوحة التحكم</h2>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-3">
      <h6>إجمالي الأخبار</h6>
      <div class="display-6"><?php echo esc($total); ?></div>
      <small class="text-muted">أجمالي الأخبار في النظام</small>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <h6>الأخبار المحذوفة</h6>
      <div class="display-6 text-danger"><?php echo esc($deleted); ?></div>
      <small class="text-muted">أخبار محذوفة </small>
    </div>
  </div>

  <div class="col-12">
    <div class="card p-3">
      <h6 class="mb-3">آخر الأخبار</h6>
      <div class="row">
        <?php foreach ($latest as $it): ?>
          <div class="col-md-4 mb-3">
            <div class="card p-2">
              <h6 class="mb-1"><?php echo esc($it['title']); ?></h6>
              <small class="text-muted">فئة: <?php echo esc($it['category']); ?> — بواسطة: <?php echo esc($it['author']); ?></small>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

