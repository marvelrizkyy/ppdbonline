<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/login.php');
verify_csrf();
$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$stmt = db()->prepare('SELECT id,username,password,nama_lengkap FROM admin WHERE username=? LIMIT 1');
$stmt->execute([$username]);
$account = $stmt->fetch();
if (!$account || !password_verify($password, $account['password'])) {
    flash('error', 'Username atau password salah.');
    redirect('admin/login.php');
}
session_regenerate_id(true);
$_SESSION['admin_id'] = (int)$account['id'];
$_SESSION['admin_name'] = $account['nama_lengkap'];
redirect('admin/dashboard.php');
