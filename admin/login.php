<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
if (!empty($_SESSION['admin_id'])) redirect('admin/dashboard.php');
$error = flash('error');
public_header('Masuk Admin');
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5"><h1 class="h2">Masuk Administrator</h1><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form class="card content-card" method="post" action="<?= e(url('admin/proses_login.php')) ?>"><?= csrf_field() ?><div class="card-body p-4">
<div class="mb-3"><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" autocomplete="username" required autofocus></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><div class="input-group"><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required><button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password',this)">Tampilkan</button></div></div>
<button class="btn btn-primary w-100">Masuk</button></div></form></div></div>
<?php footer(); ?>
