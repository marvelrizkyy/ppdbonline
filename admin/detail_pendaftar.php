<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM pendaftaran WHERE id=?');
$stmt->execute([$id ?: 0]);
$row = $stmt->fetch();
if (!$row) { http_response_code(404); exit('Data pendaftar tidak ditemukan.'); }
admin_header('Detail Pendaftar');
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h2">Detail Pendaftar</h1><a class="btn btn-outline-secondary" href="<?= e(url('admin/data_pendaftar.php')) ?>">Kembali</a></div>
<div class="card content-card"><div class="card-body"><dl class="row"><?php foreach(['nomor_pendaftaran'=>'Nomor pendaftaran','nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP','jurusan'=>'Jurusan','status'=>'Status','tanggal_daftar'=>'Tanggal daftar'] as $key=>$label): ?><dt class="col-sm-4"><?= e($label) ?></dt><dd class="col-sm-8"><?= nl2br(e(in_array($key,['tanggal_lahir','tanggal_daftar'],true)?format_date($row[$key]):$row[$key])) ?></dd><?php endforeach; ?></dl>
<form class="row gy-2 align-items-end mb-3" method="post" action="<?= e(url('admin/kelola_status.php')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><div class="col-auto"><label class="form-label" for="status">Ubah status</label><select class="form-select" name="status" id="status"><?php foreach(statuses() as $s): ?><option value="<?= e($s) ?>" <?= $row['status']===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></div><div class="col-auto"><button class="btn btn-primary">Simpan Status</button></div></form>
<a class="btn btn-outline-primary" href="<?= e(url('admin/edit_pendaftar.php?id='.(int)$row['id'])) ?>">Edit Data</a>
<form class="d-inline" method="post" action="<?= e(url('admin/hapus_pendaftar.php')) ?>" onsubmit="return confirm('Hapus data pendaftar ini secara permanen?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn btn-danger">Hapus Pendaftar</button></form></div></div>
<?php footer(); ?>
