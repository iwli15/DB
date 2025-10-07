<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
if (!isLogged()) { flash('سجل دخول '); header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if ($name === '') { flash('اسم الفئة مطلوب'); header('Location: add_category.php'); exit; }
    $stmt = mysqli_prepare($conn, "INSERT INTO categories (name) VALUES (?)");
    mysqli_stmt_bind_param($stmt, 's', $name);
    mysqli_stmt_execute($stmt);
    flash('تم حفظ الفئة');
    header('Location: view_categories.php');
    exit;
}
include 'header.php';
?>
<a href="dashboard.php" class="btn btn-light mb-3">◀ رجوع</a>
<div class="card p-4">
  <h5 class="mb-3">إضافة فئة جديدة</h5>
  <?php if ($m = flash()): ?><div class="alert alert-info"><?php echo esc($m); ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">اسم الفئة</label><input name="name" class="form-control" required></div>
    <div class="d-grid"><button class="btn btn-primary">حفظ الفئة</button></div>
  </form>
</div>
