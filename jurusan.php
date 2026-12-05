<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
$rows = db()->query('SELECT k.nama_jurusan,k.jumlah_kuota,COUNT(p.id) AS terdaftar FROM kuota_jurusan k LEFT JOIN pendaftaran p ON p.jurusan=k.nama_jurusan GROUP BY k.id ORDER BY k.nama_jurusan')->fetchAll();
public_header('Jurusan');
?>
<h1 class="h2 mb-4">Pilihan Jurusan</h1><div class="row g-3">
<?php foreach ($rows as $row): ?>
<div class="col-md-6"><article class="card content-card h-100"><div class="card-body"><span class="badge text-bg-primary"><?= e($row['nama_jurusan']) ?></span><h2 class="h4 mt-3"><?= $row['nama_jurusan']==='RPL'?'Rekayasa Perangkat Lunak':'Teknik Komputer dan Jaringan' ?></h2><p><?= $row['nama_jurusan']==='RPL'?'Mempelajari pemrograman, pengembangan aplikasi, dan basis data.':'Mempelajari komputer, jaringan, server, serta pemeliharaan sistem.' ?></p><p class="mb-0">Kuota: <?= (int)$row['jumlah_kuota'] ?> &middot; Terdaftar: <?= (int)$row['terdaftar'] ?></p></div></article></div>
<?php endforeach; ?>
</div>
<?php footer(); ?>
