<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>نظام الأخبار</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container-fluid">
  <div class="row g-0">
    <div class="col-lg-3 sidebar p-4">
      <div class="mb-4 d-flex align-items-center gap-3">
        <div class="logo-box">نظام الأخبار</div>
        <div>
          <div class="fw-bold"><?php echo isLogged() ? esc(currentUser($conn)['name']) : 'مرحبًا'; ?></div>
          <small class="text-muted"><?php echo isLogged() ? esc(currentUser($conn)['email']) : 'قم بتسجيل الدخول'; ?></small>
        </div>
      </div>
      <nav class="nav flex-column">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?> mb-2" href="dashboard.php">الرئيسية</a>
        <?php if (isLogged()): ?>
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='add_category.php'?'active':'' ?> mb-2" href="add_category.php">إضافة فئة</a>
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='view_categories.php'?'active':'' ?> mb-2" href="view_categories.php">عرض الفئات</a>
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='add_news.php'?'active':'' ?> mb-2" href="add_news.php">إضافة خبر</a>
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='view_news.php'?'active':'' ?> mb-2" href="view_news.php">عرض الأخبار</a>
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='deleted_news.php'?'active':'' ?> mb-2" href="deleted_news.php">الأخبار المحذوفة</a>
          <a class="nav-link mt-3 text-danger" href="logout.php">تسجيل خروج</a>
        <?php else: ?>
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='login.php'?'active':'' ?> mb-2" href="login.php">تسجيل دخول</a>
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='register.php'?'active':'' ?> mb-2" href="register.php">إنشاء حساب</a>
        <?php endif; ?>
      </nav>
    </div>

    <div class="col-lg-9 p-4">