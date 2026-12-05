<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
header('Cache-Control: no-store, private');
$row = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $code = trim((string)($_POST['nomor_pendaftaran'] ?? ''));
    $nisn = trim((string)($_POST['nisn'] ?? ''));
    if ($code !== '' && preg_match('/^\d{10}$/', $nisn)) {
        $stmt = db()->prepare('SELECT nomor_pendaftaran,nama_lengkap,nisn,jurusan,status,tanggal_daftar FROM pendaftaran WHERE nomor_pendaftaran=? AND nisn=? LIMIT 1');
        $stmt->execute([$code,$nisn]);
        $row = $stmt->fetch() ?: null;
    }
    if (!$row) $error = 'Data tidak ditemukan. Periksa kembali nomor pendaftaran dan NISN.';
}
public_header('Detail Status');
?>
<h1 class="h2">Status Pendaftaran</h1>
<?php if ($error): ?><div class="alert alert-warning"><?= e($error) ?></div><?php endif; ?>
<?php if ($row): ?><div class="card content-card"><div class="card-body"><dl class="row mb-3"><dt class="col-sm-4">Nomor pendaftaran</dt><dd class="col-sm-8"><?= e($row['nomor_pendaftaran']) ?></dd><dt class="col-sm-4">Nama</dt><dd class="col-sm-8"><?= e($row['nama_lengkap']) ?></dd><dt class="col-sm-4">Jurusan</dt><dd class="col-sm-8"><?= e($row['jurusan']) ?></dd><dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge text-bg-primary"><?= e($row['status']) ?></span></dd><dt class="col-sm-4">Tanggal daftar</dt><dd class="col-sm-8"><?= e(format_date($row['tanggal_daftar'])) ?></dd></dl><form method="post" action="<?= e(url('bukti_pendaftaran.php')) ?>"><?= csrf_field() ?><input type="hidden" name="nomor_pendaftaran" value="<?= e($row['nomor_pendaftaran']) ?>"><input type="hidden" name="nisn" value="<?= e($row['nisn']) ?>"><button class="btn btn-outline-primary">Lihat / Cetak Bukti</button></form></div></div><?php else: ?><a class="btn btn-primary" href="<?= e(url('cek_status.php')) ?>">Kembali ke Cek Status</a><?php endif; ?>
<?php footer(); ?>
