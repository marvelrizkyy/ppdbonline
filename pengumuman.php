<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
$rows = db()->query('SELECT judul,isi,tanggal_dibuat FROM pengumuman ORDER BY tanggal_dibuat DESC,id DESC')->fetchAll();
public_header('Pengumuman');
?>
<h1 class="h2 mb-4">Pengumuman</h1>
<?php foreach ($rows as $row): ?><article class="card content-card mb-3"><div class="card-body"><h2 class="h5"><?= e($row['judul']) ?></h2><p class="text-muted small"><?= e(format_date($row['tanggal_dibuat'])) ?></p><div class="announcement-body"><?= nl2br(e($row['isi'])) ?></div></div></article><?php endforeach; ?>
<?php if (!$rows): ?><div class="alert alert-info">Belum ada pengumuman.</div><?php endif; ?>
<?php footer(); ?>
