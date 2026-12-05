<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$labels = ['nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP','jurusan'=>'Jurusan'];
$values = $_SESSION['registration_draft'] ?? array_fill_keys($fields, '');
$errors = [];
$quotas = db()->query('SELECT k.nama_jurusan,k.jumlah_kuota,COUNT(p.id) AS jumlah_pendaftar FROM kuota_jurusan k LEFT JOIN pendaftaran p ON p.jurusan=k.nama_jurusan GROUP BY k.id ORDER BY k.nama_jurusan')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($fields as $field) $values[$field] = trim((string)($_POST[$field] ?? ''));
    foreach ($fields as $field) if ($values[$field] === '') $errors[] = $labels[$field] . ' wajib diisi.';
    if ($values['nisn'] !== '' && !preg_match('/^\d{10}$/', $values['nisn'])) $errors[] = 'NISN harus tepat 10 digit.';
    if ($values['no_hp'] !== '' && (!preg_match('/^[0-9+(). -]+$/', $values['no_hp']) || strlen($values['no_hp']) < 8 || strlen($values['no_hp']) > 20)) $errors[] = 'Nomor HP harus berisi 8–20 karakter angka/format telepon yang valid.';
    if (!in_array($values['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors[] = 'Jenis kelamin tidak valid.';
    if (!in_array($values['jurusan'], ['RPL','TKJ'], true)) $errors[] = 'Jurusan harus RPL atau TKJ.';
    $date = DateTime::createFromFormat('!Y-m-d', $values['tanggal_lahir']);
    if ($values['tanggal_lahir'] !== '' && (!$date || $date->format('Y-m-d') !== $values['tanggal_lahir'] || $date > new DateTime('today'))) $errors[] = 'Tanggal lahir tidak valid.';
    foreach (['nama_lengkap'=>120,'tempat_lahir'=>100,'asal_sekolah'=>160] as $field=>$max) if (strlen($values[$field]) > $max) $errors[] = $labels[$field] . ' terlalu panjang.';
    if (!$errors) {
        $check = db()->prepare('SELECT COUNT(*) FROM pendaftaran WHERE nisn=?');
        $check->execute([$values['nisn']]);
        if ($check->fetchColumn()) $errors[] = 'NISN tersebut sudah digunakan untuk pendaftaran.';
        else {
            $_SESSION['registration_draft'] = $values;
            redirect('konfirmasi.php');
        }
    }
}
public_header('Formulir Pendaftaran');
?>
<h1 class="h2">Formulir Pendaftaran</h1>
<p>Lengkapi sembilan data wajib di bawah ini. Data belum disimpan sampai Anda mengonfirmasi.</p>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card content-card" id="registration-form" onsubmit="return validateRegistration(this)">
<?= csrf_field() ?><div class="card-body row g-3">
<div class="col-md-8"><label class="form-label" for="nama_lengkap">Nama lengkap *</label><input class="form-control" id="nama_lengkap" name="nama_lengkap" maxlength="120" required value="<?= e($values['nama_lengkap']) ?>" oninput="this.value=this.value.trimStart()"></div>
<div class="col-md-4"><label class="form-label" for="nisn">NISN (10 digit) *</label><input class="form-control" id="nisn" name="nisn" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required value="<?= e($values['nisn']) ?>" oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)"></div>
<div class="col-md-6"><label class="form-label" for="tempat_lahir">Tempat lahir *</label><input class="form-control" id="tempat_lahir" name="tempat_lahir" maxlength="100" required value="<?= e($values['tempat_lahir']) ?>"></div>
<div class="col-md-3"><label class="form-label" for="tanggal_lahir">Tanggal lahir *</label><input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" max="<?= date('Y-m-d') ?>" required value="<?= e($values['tanggal_lahir']) ?>"></div>
<div class="col-md-3"><label class="form-label" for="jenis_kelamin">Jenis kelamin *</label><select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required><option value="">Pilih</option><?php foreach(['Laki-laki','Perempuan'] as $g): ?><option value="<?= e($g) ?>" <?= $values['jenis_kelamin']===$g?'selected':'' ?>><?= e($g) ?></option><?php endforeach; ?></select></div>
<div class="col-12"><label class="form-label" for="alamat">Alamat *</label><textarea class="form-control" id="alamat" name="alamat" rows="2" required><?= e($values['alamat']) ?></textarea></div>
<div class="col-md-6"><label class="form-label" for="asal_sekolah">Asal sekolah *</label><input class="form-control" id="asal_sekolah" name="asal_sekolah" maxlength="160" required value="<?= e($values['asal_sekolah']) ?>"></div>
<div class="col-md-6"><label class="form-label" for="no_hp">Nomor HP *</label><input class="form-control" id="no_hp" name="no_hp" maxlength="20" required value="<?= e($values['no_hp']) ?>" oninput="this.value=this.value.replace(/[^0-9+(). -]/g,'').slice(0,20)"></div>
<div class="col-md-6"><label class="form-label" for="jurusan">Jurusan *</label><select class="form-select" id="jurusan" name="jurusan" required onchange="updateQuotaHint(this)"><option value="">Pilih jurusan</option><?php foreach($quotas as $q): ?><option value="<?= e($q['nama_jurusan']) ?>" data-kuota="<?= (int)$q['jumlah_kuota'] ?>" data-daftar="<?= (int)$q['jumlah_pendaftar'] ?>" <?= $values['jurusan']===$q['nama_jurusan']?'selected':'' ?>><?= e($q['nama_jurusan']) ?> — <?= $q['nama_jurusan']==='RPL'?'Rekayasa Perangkat Lunak':'Teknik Komputer dan Jaringan' ?></option><?php endforeach; ?></select><div id="quota-hint" class="form-text"></div></div>
<div class="col-12"><button class="btn btn-primary btn-lg" type="submit">Tinjau dan Konfirmasi</button></div>
</div></form>
<?php footer(); ?>
