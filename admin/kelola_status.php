<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/data_pendaftar.php');
verify_csrf();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
$status=(string)($_POST['status']??'');
if (!$id || !in_array($status,statuses(),true)) { flash('error','Status atau data tidak valid.'); redirect('admin/data_pendaftar.php'); }
$stmt=db()->prepare('UPDATE pendaftaran SET status=? WHERE id=?'); $stmt->execute([$status,$id]);
flash('success','Status pendaftar diperbarui.');
redirect('admin/detail_pendaftar.php?id='.$id);
