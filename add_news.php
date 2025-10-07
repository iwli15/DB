<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
if (!isLogged()) { flash('سجل دخول '); header('Location: login.php'); exit; }

$catsRes = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
$cats = []; while ($r = mysqli_fetch_assoc($catsRes)) $cats[] = $r;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category_id = intval($_POST['category_id']);
    $details = trim($_POST['details']);
    $user_id = intval($_SESSION['user_id']);
    $imagePath = null;

    if (!empty($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
       
        $safe = uniqid('img_', true) . '.' . $ext;
        $target = __DIR__ . '/uploads/' . $safe;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imagePath = 'uploads/' . $safe;
        }
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO news (title, category_id, details, image, user_id) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sissi', $title, $category_id, $details, $imagePath, $user_id);
    mysqli_stmt_execute($stmt);
    flash('تم إضافة الخبر');
    header('Location: view_news.php');
    exit;
}

include 'header.php';
?>
<a href="dashboard.php" class="btn btn-light mb-3">◀ رجوع</a>
<div class="card p-4">
  <h5 class="mb-3">إضافة خبر جديد</h5>
  <?php if ($m = flash()): ?><div class="alert alert-info"><?php echo esc($m); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3"><label class="form-label">عنوان الخبر</label><input name="title" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">الفئة</label>
      <select name="category_id" class="form-select" required>
        <?php foreach ($cats as $cat) echo "<option value=\"" . $cat['id'] . "\">" . esc($cat['name']) . "</option>"; ?>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">تفاصيل الخبر</label><textarea name="details" class="form-control" rows="6" required></textarea></div>
    <div class="mb-3"><label class="form-label">صورة الخبر</label><input type="file" name="image" class="form-control"></div>
    <div class="d-grid"><button class="btn btn-primary">حفظ الخبر</button></div>
  </form>
</div>
