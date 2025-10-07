<?php

if (session_status() === PHP_SESSION_NONE) session_start();

function isLogged() {
    return !empty($_SESSION['user_id']);
}

function currentUser($conn) {
    if (!isLogged()) return null;
    $id = intval($_SESSION['user_id']);
    $stmt = mysqli_prepare($conn, "SELECT id, name, email FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function flash($msg = null) {
    if ($msg === null) {
        if (!empty($_SESSION['flash'])) {
            $m = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $m;
        }
        return null;
    } else {
        $_SESSION['flash'] = $msg;
    }
}
?>