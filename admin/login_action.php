<?php
// admin/login_action.php
session_start();
include __DIR__ . '/../koneksi.php';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: login.php?err=1');
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id, username, password FROM admin WHERE username = ? ORDER BY id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$row) {
    header('Location: login.php?err=1');
    exit;
}

$dbPass = $row['password'];
$ok = false;
if (is_string($dbPass) && (strpos($dbPass, '$2y$') === 0 || strpos($dbPass, '$2a$') === 0 || strlen($dbPass) >= 60)) {
    if (password_verify($password, $dbPass)) $ok = true;
} else {
    if ($password === $dbPass) $ok = true;
}

if ($ok) {
    session_regenerate_id(true);
    $_SESSION['admin_logged'] = $row['username'];
    $_SESSION['admin_id'] = (int)$row['id'];
    header('Location: admin.php');
    exit;
} else {
    header('Location: login.php?err=1');
    exit;
}
