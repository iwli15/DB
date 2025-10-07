<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        flash('تم تسجيل الدخول بنجاح');
        header('Location: dashboard.php');
        exit;
    } else {
        flash('بيانات الدخول غير صحيحة');
        header('Location: login.php');
        exit;
    }
}

include 'header.php';
?>
<div class="card p-4">
  <h4 class="page-title mb-3">تسجيل دخول</h4>
  <?php if ($m = flash()): ?><div class="alert alert-info"><?php echo esc($m); ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">الإيميل</label><input name="email" type="email" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">كلمة المرور</label><input name="password" type="password" class="form-control" required></div>
    <div class="d-grid"><button class="btn btn-primary">دخول</button></div>
  </form>
  <div class="mt-3"><a href="register.php">إنشاء حساب جديد</a></div>
</div>
<?php include 'footer.php'; ?>