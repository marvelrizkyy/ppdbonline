<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM pendaftaran WHERE id=?');
$stmt->execute([$id ?: 0]);
$row = $stmt->fetch();
if (!$row) { http_response_code(404); exit('Data pendaftar tidak ditemukan.'); }
admin_header('Edit Pendaftar');
?>
<h1 class="h2">Edit Data Pendaftar</h1>
<form class="card content-card" method="post" action="<?= e(url('admin/proses_edit.php')) ?>" onsubmit="return validateRegistration(this)"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><div class="card-body row g-3">
<?php foreach(['nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP'] as $field=>$label): ?><div class="<?= $field==='alamat'?'col-12':'col-md-6' ?>"><label class="form-label" for="<?= e($field) ?>"><?= e($label) ?></label><?php if($field==='alamat'): ?><textarea class="form-control" id="<?= e($field) ?>" name="<?= e($field) ?>" required><?= e($row[$field]) ?></textarea><?php elseif($field==='jenis_kelamin'): ?><select class="form-select" id="<?= e($field) ?>" name="<?= e($field) ?>" required><?php foreach(['Laki-laki','Perempuan'] as $v): ?><option value="<?= e($v) ?>" <?= $row[$field]===$v?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select><?php else: ?><input class="form-control" id="<?= e($field) ?>" name="<?= e($field) ?>" value="<?= e($row[$field]) ?>" <?= $field==='tanggal_lahir'?'type="date"':'type="text"' ?> required><?php endif; ?></div><?php endforeach; ?>
<div class="col-md-6"><label class="form-label" for="jurusan">Jurusan</label><select class="form-select" id="jurusan" name="jurusan" required><?php foreach(['RPL','TKJ'] as $v): ?><option value="<?= e($v) ?>" <?= $row['jurusan']===$v?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
<div class="col-12"><button class="btn btn-primary">Simpan Perubahan</button> <a class="btn btn-outline-secondary" href="<?= e(url('admin/detail_pendaftar.php?id='.(int)$row['id'])) ?>">Batal</a></div></div></form>
<?php footer(); ?>
