<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
if (!isLogged()) { header('Location: login.php'); exit; }

$sql = "SELECT n.*, c.name AS category, u.name AS author FROM news n
        JOIN categories c ON n.category_id = c.id
        JOIN users u ON n.user_id = u.id
        WHERE n.deleted = 1
        ORDER BY n.deleted_at DESC";

$res = mysqli_query($conn, $sql);


include 'header.php';
?>
<a href="dashboard.php" class="btn btn-light mb-3">◀ رجوع</a>
<div class="card p-3">
  <h5 class="mb-3">الأخبار المحذوفة</h5>
  <?php if ($m = flash()): ?><div class="alert alert-info"><?php echo esc($m); ?></div><?php endif; ?>

  <?php if (empty($deleted)): ?>
    <div class="alert alert-warning">لا توجد أخبار محذوفة .</div>
  <?php else: ?>
  <table class="table align-middle">
    <thead><tr><th>#</th><th>عنوان</th><th>فئة</th><th>كاتب</th><th>تاريخ الحذف</th><th>إجراءات</th></tr></thead>
    <tbody>
      <?php foreach ($deleted as $n): ?>
        <tr>
          <td><?php echo $n['id']; ?></td>
          <td><?php echo esc($n['title']); ?></td>
          <td><?php echo esc($n['category']); ?></td>
          <td><?php echo esc($n['author']); ?></td>
          <td><?php echo esc($n['deleted_at']); ?></td>
          <td>
            <a class="btn btn-sm btn-outline-success" href="restore_news.php?id=<?php echo $n['id']; ?>">استرجاع</a>
            <a class="btn btn-sm btn-outline-danger" href="permanent_delete.php?id=<?php echo $n['id']; ?>" onclick="return confirm('سيتم الحذف نهائيًا. هل أنت متأكد؟')">حذف نهائي</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

