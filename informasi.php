<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
public_header('Informasi PPDB');
?>
<h1 class="h2">Informasi Pendaftaran</h1>
<p>Pendaftaran peserta didik baru <?= e(SCHOOL_NAME) ?> dilakukan melalui formulir daring. Isi sembilan data wajib secara benar dan pastikan NISN terdiri dari 10 digit.</p>
<ol class="list-group list-group-numbered content-card">
    <li class="list-group-item">Pilih jurusan RPL atau TKJ, dengan memperhatikan ketersediaan kuota.</li>
    <li class="list-group-item">Lengkapi semua data calon peserta didik.</li>
    <li class="list-group-item">Tinjau seluruh data pada halaman konfirmasi lalu konfirmasi untuk menyimpan.</li>
    <li class="list-group-item">Simpan nomor pendaftaran untuk mengecek status dan mencetak bukti.</li>
</ol>
<a class="btn btn-primary mt-3" href="<?= e(url('daftar.php')) ?>">Isi Formulir</a>
<?php footer(); ?>
