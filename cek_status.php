<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
public_header('Cek Status Pendaftaran');
?>
<div class="row justify-content-center"><div class="col-md-7"><h1 class="h2">Cek Status Pendaftaran</h1><p>Masukkan nomor pendaftaran dan NISN. Data hanya ditampilkan setelah kedua informasi cocok.</p>
<form class="card content-card" method="post" action="<?= e(url('detail_status.php')) ?>"><?= csrf_field() ?><div class="card-body"><div class="mb-3"><label class="form-label" for="nomor_pendaftaran">Nomor pendaftaran</label><input class="form-control" id="nomor_pendaftaran" name="nomor_pendaftaran" maxlength="24" required></div><div class="mb-3"><label class="form-label" for="nisn">NISN</label><input class="form-control" id="nisn" name="nisn" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)"></div><button class="btn btn-primary">Periksa Status</button></div></form></div></div>
<?php footer(); ?>
