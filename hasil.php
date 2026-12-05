<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
header('Cache-Control: no-store, private');
$result = $_SESSION['registration_result'] ?? null;
unset($_SESSION['registration_result']);
$row = null;
if ($result) {
    $stmt = db()->prepare('SELECT nomor_pendaftaran,nama_lengkap,nisn,jurusan,status,tanggal_daftar FROM pendaftaran WHERE nomor_pendaftaran=? AND nisn=?');
    $stmt->execute([$result['nomor_pendaftaran'],$result['nisn']]);
    $row = $stmt->fetch();
}
public_header('Hasil Pendaftaran');
?>
<?php if ($row): ?><section class="card content-card mx-auto" style="max-width:720px"><div class="card-body p-4 text-center"><div class="display-4 text-success">✓</div><h1 class="h2">Pendaftaran Berhasil</h1><p>Data Anda tersimpan. Simpan nomor pendaftaran untuk pengecekan dan bukti.</p><div class="alert alert-primary fs-3 fw-bold"><?= e($row['nomor_pendaftaran']) ?></div><p><?= e($row['nama_lengkap']) ?> &middot; <?= e($row['jurusan']) ?> &middot; <?= e($row['status']) ?></p><a class="btn btn-primary" href="<?= e(url('cek_status.php')) ?>">Cek Status</a></div></section><?php else: ?><div class="alert alert-info">Tidak ada hasil pendaftaran terbaru. <a href="<?= e(url('daftar.php')) ?>">Isi formulir</a> atau <a href="<?= e(url('cek_status.php')) ?>">cek status</a>.</div><?php endif; ?>
<?php footer(); ?>
