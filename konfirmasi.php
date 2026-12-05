<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
$fields = ['nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP','jurusan'=>'Jurusan'];
$data = $_SESSION['registration_draft'] ?? null;
if (!$data) redirect('daftar.php');
public_header('Konfirmasi Pendaftaran');
?>
<h1 class="h2">Konfirmasi Data Pendaftaran</h1>
<p>Periksa semua data berikut. Data baru disimpan setelah Anda menekan tombol konfirmasi.</p>
<div class="modal show d-block" id="confirmModal" tabindex="-1" aria-modal="true" role="dialog" style="background:rgba(0,0,0,.15)">
 <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h2 class="modal-title h5">Pastikan Data Sudah Benar</h2></div>
 <div class="modal-body"><dl class="row"><?php foreach($fields as $key=>$label): ?><dt class="col-sm-4"><?= e($label) ?></dt><dd class="col-sm-8"><?= nl2br(e($data[$key]??'')) ?></dd><?php endforeach; ?></dl></div>
 <div class="modal-footer"><a class="btn btn-outline-secondary" href="<?= e(url('daftar.php')) ?>">Periksa Kembali</a><form method="post" action="<?= e(url('proses_daftar.php')) ?>"><?= csrf_field() ?><input type="hidden" name="confirm" value="1"><?php foreach($fields as $key=>$label): ?><input type="hidden" name="<?= e($key) ?>" value="<?= e($data[$key]??'') ?>"><?php endforeach; ?><button class="btn btn-primary" type="submit">Konfirmasi dan Simpan</button></form></div>
 </div></div>
</div>
<?php footer(); ?>
