<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
$q = trim((string)($_GET['q'] ?? ''));
$jurusan = (string)($_GET['jurusan'] ?? '');
$status = (string)($_GET['status'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(nama_lengkap LIKE ? OR nisn LIKE ? OR nomor_pendaftaran LIKE ?)';
    array_push($params, '%'.$q.'%', '%'.$q.'%', '%'.$q.'%');
}
if (in_array($jurusan,['RPL','TKJ'],true)) { $where[] = 'jurusan=?'; $params[] = $jurusan; }
if (in_array($status,statuses(),true)) { $where[] = 'status=?'; $params[] = $status; }
$clause = $where ? ' WHERE '.implode(' AND ',$where) : '';
$countStmt = db()->prepare('SELECT COUNT(*) FROM pendaftaran'.$clause);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1,(int)ceil($total/$perPage));
$page = min($page,$pages);
$stmt = db()->prepare('SELECT id,nomor_pendaftaran,nama_lengkap,nisn,jurusan,status,tanggal_daftar FROM pendaftaran'.$clause.' ORDER BY tanggal_daftar DESC,id DESC LIMIT '.$perPage.' OFFSET '.(($page-1)*$perPage));
$stmt->execute($params);
$rows = $stmt->fetchAll();
admin_header('Data Pendaftar');
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h2">Data Pendaftar</h1><a class="btn btn-outline-secondary" href="<?= e(url('admin/dashboard.php')) ?>">Dashboard</a></div>
<form class="card content-card mb-3" method="get" id="admin-filter-form"><div class="card-body row g-2 align-items-end">
<div class="col-md-5"><label class="form-label" for="q">Cari nama, NISN, nomor</label><input class="form-control" id="q" name="q" value="<?= e($q) ?>" onkeyup="liveFilterRows()"></div>
<div class="col-md-3"><label class="form-label" for="jurusan">Jurusan</label><select class="form-select" id="jurusan" name="jurusan" onchange="this.form.submit()"><option value="">Semua jurusan</option><?php foreach(['RPL','TKJ'] as $j): ?><option <?= $jurusan===$j?'selected':'' ?>><?= e($j) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status" onchange="this.form.submit()"><option value="">Semua status</option><?php foreach(statuses() as $s): ?><option value="<?= e($s) ?>" <?= $status===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
<div class="col-md-1"><button class="btn btn-primary">Cari</button></div></div></form>
<div class="card content-card"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle" id="registrants-table"><thead><tr><th>Nomor</th><th>Nama</th><th>NISN</th><th>Jurusan</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= e($row['nomor_pendaftaran']) ?></td><td><?= e($row['nama_lengkap']) ?></td><td><?= e($row['nisn']) ?></td><td><?= e($row['jurusan']) ?></td><td><?= e($row['status']) ?></td><td><?= e(format_date($row['tanggal_daftar'])) ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/detail_pendaftar.php?id='.(int)$row['id'])) ?>">Detail</a> <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/edit_pendaftar.php?id='.(int)$row['id'])) ?>">Edit</a></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="7" class="text-center">Data pendaftar tidak ditemukan.</td></tr><?php endif; ?></tbody></table></div>
<nav aria-label="Halaman data"><ul class="pagination"><?php for($i=1;$i<=$pages;$i++): $paramsUrl=$_GET; $paramsUrl['page']=$i; ?><li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="?<?= e(http_build_query($paramsUrl)) ?>"><?= $i ?></a></li><?php endfor; ?></ul></nav>
</div></div>
<?php footer(); ?>
