<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
if (!isLogged()) { flash('سجل دخول '); header('Location: login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
$itemRes = mysqli_prepare($conn, "SELECT * FROM news WHERE id = ?");
mysqli_stmt_bind_param($itemRes, 'i', $id);
mysqli_stmt_execute($itemRes);
$item = mysqli_fetch_assoc(mysqli_stmt_get_result($itemRes));
if (!$item) { flash('الخبر غير موجود'); header('Location: view_news.php'); exit; }

$catsRes = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
$cats = []; while ($r = mysqli_fetch_assoc($catsRes)) $cats[] = $r;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category_id = intval($_POST['category_id']);
    $details = trim($_POST['details']);
    $imagePath = $item['image'];

    if (!empty($_FILES['image']) && $_FILES['image']['error'] === 0) {
        if ($imagePath && file_exists(__DIR__ . '/' . $imagePath)) @unlink(__DIR__ . '/' . $imagePath);

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $safe = uniqid('img_', true) . '.' . $ext;
        $target = __DIR__ . '/uploads/' . $safe;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $imagePath = 'uploads/' . $safe;
    }

    $stmt = mysqli_prepare($conn, "UPDATE news SET title=?, category_id=?, details=?, image=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'sissi', $title, $category_id, $details, $imagePath, $id);
    mysqli_stmt_execute($stmt);
    flash('تم تعديل الخبر');
    header('Location: view_news.php');
    exit;
}
include 'header.php';
?>
<a href="view_news.php" class="btn btn-light mb-3">◀ رجوع</a>
<div class="card p-4">
  <h5 class="mb-3">تعديل الخبر</h5>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3"><label class="form-label">عنوان الخبر</label><input name="title" value="<?php echo esc($item['title']); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">الفئة</label>
      <select name="category_id" class="form-select" required>
        <?php foreach ($cats as $cat) echo "<option value=\"" . $cat['id'] . "\" " . ($cat['id']==$item['category_id']?'selected':'') . ">" . esc($cat['name']) . "</option>"; ?>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">تفاصيل الخبر</label><textarea name="details" class="form-control" rows="6" required><?php echo esc($item['details']); ?></textarea></div>
    <div class="mb-3"><label class="form-label">الصورة الحالية</label><div><img src="<?php echo $item['image'] ? esc($item['image']) : 'https://via.placeholder.com/200x120'; ?>" class="rounded mb-2" style="max-width:200px"></div></div>
    <div class="mb-3"><label class="form-label">رفع صورة جديدة (اختياري)</label><input type="file" name="image" class="form-control"></div>
    <div class="d-grid"><button class="btn btn-primary">حفظ التعديلات</button></div>
  </form>
</div>