<?php
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/helpers.php';
if (!isLogged()) { header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "UPDATE news SET deleted=1, deleted_at=NOW() WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
flash('تم حذف الخبر ');
header('Location: view_news.php');
exit;