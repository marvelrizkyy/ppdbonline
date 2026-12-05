<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/data_pendaftar.php');
verify_csrf();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
if ($id) { $stmt=db()->prepare('DELETE FROM pendaftaran WHERE id=?'); $stmt->execute([$id]); }
flash('success','Data pendaftar berhasil dihapus.');
redirect('admin/data_pendaftar.php');
