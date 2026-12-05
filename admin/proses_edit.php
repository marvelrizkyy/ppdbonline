<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/data_pendaftar.php');
verify_csrf();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$data = [];
foreach ($fields as $field) $data[$field] = trim((string)($_POST[$field] ?? ''));
if (!$id || in_array('', $data, true) || !preg_match('/^\d{10}$/',$data['nisn']) || !in_array($data['jenis_kelamin'],['Laki-laki','Perempuan'],true) || !in_array($data['jurusan'],['RPL','TKJ'],true) || !preg_match('/^[0-9+(). -]{8,20}$/',$data['no_hp'])) {
    flash('error','Data tidak valid.'); redirect('admin/edit_pendaftar.php?id='.(int)$id);
}
$date=DateTime::createFromFormat('!Y-m-d',$data['tanggal_lahir']);
if (!$date || $date->format('Y-m-d')!==$data['tanggal_lahir'] || $date>new DateTime('today')) { flash('error','Tanggal lahir tidak valid.'); redirect('admin/edit_pendaftar.php?id='.(int)$id); }
$exists=db()->prepare('SELECT id FROM pendaftaran WHERE nisn=? AND id<>?'); $exists->execute([$data['nisn'],$id]);
if ($exists->fetch()) { flash('error','NISN sudah digunakan pendaftar lain.'); redirect('admin/edit_pendaftar.php?id='.(int)$id); }
$stmt=db()->prepare('UPDATE pendaftaran SET nama_lengkap=?,nisn=?,tempat_lahir=?,tanggal_lahir=?,jenis_kelamin=?,alamat=?,asal_sekolah=?,no_hp=?,jurusan=? WHERE id=?');
$stmt->execute([$data['nama_lengkap'],$data['nisn'],$data['tempat_lahir'],$data['tanggal_lahir'],$data['jenis_kelamin'],$data['alamat'],$data['asal_sekolah'],$data['no_hp'],$data['jurusan'],$id]);
flash('success','Data pendaftar berhasil diperbarui.');
redirect('admin/detail_pendaftar.php?id='.$id);
