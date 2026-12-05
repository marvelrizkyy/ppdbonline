<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('daftar.php');
verify_csrf();
$sessionDraft = $_SESSION['registration_draft'] ?? null;
if (($_POST['confirm'] ?? '') !== '1' || !is_array($sessionDraft)) {
    flash('error', 'Konfirmasi pendaftaran tidak valid. Silakan tinjau data kembali.');
    redirect('daftar.php');
}
$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$data = [];
foreach ($fields as $field) $data[$field] = trim((string)($_POST[$field] ?? ''));
foreach ($fields as $field) {
    if (!isset($sessionDraft[$field]) || !hash_equals((string)$sessionDraft[$field], $data[$field])) {
        flash('error', 'Data konfirmasi berubah. Silakan tinjau data kembali.');
        redirect('daftar.php');
    }
}
if (in_array('', $data, true) || !preg_match('/^\d{10}$/', $data['nisn']) ||
    !in_array($data['jenis_kelamin'], ['Laki-laki','Perempuan'], true) ||
    !in_array($data['jurusan'], ['RPL','TKJ'], true) ||
    !preg_match('/^[0-9+(). -]{8,20}$/', $data['no_hp'])) {
    flash('error', 'Data pendaftaran tidak valid. Silakan isi ulang formulir.');
    redirect('daftar.php');
}
$date = DateTime::createFromFormat('!Y-m-d', $data['tanggal_lahir']);
if (!$date || $date->format('Y-m-d') !== $data['tanggal_lahir'] || $date > new DateTime('today') ||
    strlen($data['nama_lengkap']) > 120 || strlen($data['tempat_lahir']) > 100 || strlen($data['asal_sekolah']) > 160) {
    flash('error', 'Data pendaftaran tidak valid. Silakan isi ulang formulir.');
    redirect('daftar.php');
}
$pdo = db();
try {
    $pdo->beginTransaction();
    $quota = $pdo->prepare('SELECT jumlah_kuota FROM kuota_jurusan WHERE nama_jurusan=? FOR UPDATE');
    $quota->execute([$data['jurusan']]);
    $limit = $quota->fetchColumn();
    if ($limit === false) throw new RuntimeException('Jurusan tidak tersedia.');
    $count = $pdo->prepare('SELECT COUNT(*) FROM pendaftaran WHERE jurusan=?');
    $count->execute([$data['jurusan']]);
    if ((int)$count->fetchColumn() >= (int)$limit) throw new RuntimeException('Kuota jurusan telah penuh. Silakan pilih jurusan lain.');
    $check = $pdo->prepare('SELECT id FROM pendaftaran WHERE nisn=?');
    $check->execute([$data['nisn']]);
    if ($check->fetch()) throw new RuntimeException('NISN tersebut sudah digunakan untuk pendaftaran.');
    do {
        $code = registration_code();
        $checkCode = $pdo->prepare('SELECT id FROM pendaftaran WHERE nomor_pendaftaran=?');
        $checkCode->execute([$code]);
    } while ($checkCode->fetch());
    $insert = $pdo->prepare('INSERT INTO pendaftaran (nomor_pendaftaran,nama_lengkap,nisn,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,asal_sekolah,no_hp,jurusan,status) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    $insert->execute([$code,$data['nama_lengkap'],$data['nisn'],$data['tempat_lahir'],$data['tanggal_lahir'],$data['jenis_kelamin'],$data['alamat'],$data['asal_sekolah'],$data['no_hp'],$data['jurusan'],'Menunggu']);
    $pdo->commit();
    unset($_SESSION['registration_draft']);
    $_SESSION['registration_result'] = ['nomor_pendaftaran'=>$code,'nisn'=>$data['nisn']];
    redirect('hasil.php');
} catch (RuntimeException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', $exception->getMessage());
    redirect('daftar.php');
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Pendaftaran tidak dapat disimpan. Periksa kembali NISN dan coba lagi.');
    redirect('daftar.php');
}
