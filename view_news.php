<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';

$sql = "SELECT * FROM news ORDER BY created_at DESC";
$result = $conn->query($sql);

$news = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $news[] = $row;
    }
}
include 'header.php';
?>
<div class="card p-3">
  <h5 class="mb-3">قائمة الأخبار</h5>

  <?php if ($m = flash()): ?><div class="alert alert-info"><?php echo esc($m); ?></div><?php endif; ?>

  <?php if (empty($news)): ?>
    <div class="alert alert-warning">لا توجد أخبار مضافة .</div>
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>عنوان</th>
          <th>فئة</th>
          <th>صورة</th>
          <th>كاتب</th>
          <th>تاريخ الإضافة</th>
          <th>إجراءات</th>
        </tr>
      </thead>
      <tbody>
        
        <?php foreach ($news as $n): ?>
          <tr>
            <td><?php echo esc($n['id']); ?></td>
            <td><?php echo esc($n['title']); ?></td>
            <td><?php echo esc($n['category']); ?></td>
            <td><?php echo esc($n['author']); ?></td>
            <td><?php echo esc($n['created_at']); ?></td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="edit_news.php?id=<?php echo esc($n['id']); ?>">
                 تعديل
              </a>
              <a class="btn btn-sm btn-outline-danger"
                 href="delete_news.php?id=<?php echo esc($n['id']); ?>"
                 onclick="return confirm('  هل انت متأكد؟  ')">
                
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>


