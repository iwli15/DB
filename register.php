<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '' || $email === '' || $password === '') {
        flash('املأ جميع الحقول');
        header('Location: register.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);

    if (mysqli_stmt_execute($stmt)) {
        flash('تم إنشاء الحساب. يمكنك تسجيل الدخول.');
        header('Location: login.php');
        exit;
    } else {
        flash('خطأ: ' . mysqli_error($conn));
        header('Location: register.php');
        exit;
    }
}

include 'header.php';
?>
<div class="card p-4">
  <h4 class="page-title mb-3">إنشاء حساب</h4>
  <?php if ($m = flash()): ?><div class="alert alert-info"><?php echo esc($m); ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">الاسم</label><input name="name" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">الإيميل</label><input name="email" type="email" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">كلمة المرور</label><input name="password" type="password" class="form-control" required></div>
    <div class="d-grid"><button class="btn btn-primary">تسجيل</button></div>
  </form>
  <div class="mt-3"><a href="login.php">لدي حساب — تسجيل الدخول</a></div>
</div>
