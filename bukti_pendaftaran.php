<?php
require_once __DIR__ . '/app/includes/bootstrap.php';
$row = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $code = trim((string)($_POST['nomor_pendaftaran'] ?? ''));
    $nisn = trim((string)($_POST['nisn'] ?? ''));
    if ($code !== '' && preg_match('/^\d{10}$/', $nisn)) {
        $stmt = db()->prepare('SELECT nomor_pendaftaran,nama_lengkap,nisn,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,asal_sekolah,no_hp,jurusan,status,tanggal_daftar FROM pendaftaran WHERE nomor_pendaftaran=? AND nisn=? LIMIT 1');
        $stmt->execute([$code,$nisn]);
        $row = $stmt->fetch() ?: null;
    }
}
header('Cache-Control: no-store, private');
public_header('Bukti Pendaftaran');
?>
<?php if ($row): ?><article class="card content-card mx-auto receipt" style="max-width:800px"><div class="card-body p-4"><h1 class="h3 text-center"><?= e(SCHOOL_NAME) ?></h1><p class="text-center">Bukti Pendaftaran Peserta Didik Baru</p><hr><dl class="row"><?php foreach(['nomor_pendaftaran'=>'Nomor pendaftaran','nama_lengkap'=>'Nama lengkap','nisn'=>'NISN','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin','alamat'=>'Alamat','asal_sekolah'=>'Asal sekolah','no_hp'=>'Nomor HP','jurusan'=>'Jurusan','status'=>'Status','tanggal_daftar'=>'Tanggal daftar'] as $key=>$label): ?><dt class="col-sm-4"><?= e($label) ?></dt><dd class="col-sm-8"><?= nl2br(e(in_array($key,['tanggal_lahir','tanggal_daftar'],true)?format_date($row[$key]):$row[$key])) ?></dd><?php endforeach; ?></dl><div class="text-end mt-5">Ponorogo, <?= e(date('d-m-Y')) ?><br>Panitia PPDB</div><button class="btn btn-primary no-print" onclick="window.print()">Cetak Bukti</button></div></article><?php else: ?><div class="alert alert-warning">Bukti tidak dapat ditampilkan. Lakukan pengecekan ulang menggunakan nomor pendaftaran dan NISN.</div><a class="btn btn-primary" href="<?= e(url('cek_status.php')) ?>">Cek Status</a><?php endif; ?>
<?php footer(); ?>
