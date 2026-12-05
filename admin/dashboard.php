<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
$stats = ['RPL'=>0,'TKJ'=>0,'Menunggu'=>0,'Diterima'=>0,'Ditolak'=>0];
$counts = db()->query('SELECT jurusan,COUNT(*) jumlah FROM pendaftaran GROUP BY jurusan')->fetchAll();
foreach ($counts as $item) $stats[$item['jurusan']] = (int)$item['jumlah'];
$counts = db()->query('SELECT status,COUNT(*) jumlah FROM pendaftaran GROUP BY status')->fetchAll();
foreach ($counts as $item) $stats[$item['status']] = (int)$item['jumlah'];
$latest = db()->query('SELECT id,nomor_pendaftaran,nama_lengkap,nisn,jurusan,status,tanggal_daftar FROM pendaftaran ORDER BY tanggal_daftar DESC,id DESC LIMIT 8')->fetchAll();
admin_header('Dashboard');
?>
<h1 class="h2">Dashboard PPDB</h1><p class="text-muted">Ringkasan pendaftaran <?= e(SCHOOL_NAME) ?>.</p>
<div class="row g-3 mb-4"><?php foreach($stats as $label=>$number): ?><div class="col-6 col-lg"><div class="card content-card stat-card"><div class="card-body"><div class="text-muted"><?= e($label) ?></div><div class="display-6 fw-semibold"><?= (int)$number ?></div></div></div></div><?php endforeach; ?></div>
<div class="card content-card mb-4"><div class="card-body"><h2 class="h5">Grafik pendaftar per jurusan</h2><canvas id="registrationChart" height="90" aria-label="Grafik jumlah pendaftar RPL dan TKJ"></canvas><script>window.ppdbChartData={labels:['RPL','TKJ'],values:[<?= (int)$stats['RPL'] ?>,<?= (int)$stats['TKJ'] ?>]};</script></div></div>
<div class="d-flex gap-2 flex-wrap mb-3"><a class="btn btn-primary" href="<?= e(url('admin/data_pendaftar.php')) ?>">Kelola Pendaftar</a><a class="btn btn-outline-primary" href="<?= e(url('admin/kuota.php')) ?>">Kelola Kuota</a><a class="btn btn-outline-primary" href="<?= e(url('admin/pengumuman.php')) ?>">Kelola Pengumuman</a></div>
<section class="card content-card"><div class="card-body"><h2 class="h5">Pendaftar Terbaru</h2><div class="table-responsive"><table class="table"><thead><tr><th>Nomor</th><th>Nama</th><th>NISN</th><th>Jurusan</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($latest as $row): ?><tr><td><?= e($row['nomor_pendaftaran']) ?></td><td><?= e($row['nama_lengkap']) ?></td><td><?= e($row['nisn']) ?></td><td><?= e($row['jurusan']) ?></td><td><?= e($row['status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/detail_pendaftar.php?id='.(int)$row['id'])) ?>">Detail</a></td></tr><?php endforeach; ?><?php if(!$latest): ?><tr><td colspan="6">Belum ada pendaftar.</td></tr><?php endif; ?></tbody></table></div></div></section>
<?php footer(); ?>
