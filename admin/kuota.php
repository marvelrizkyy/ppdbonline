<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $changes=[];
    foreach(['RPL','TKJ'] as $major) {
        $raw=$_POST['kuota'][$major]??null;
        if ($raw===null || filter_var($raw,FILTER_VALIDATE_INT)===false || (int)$raw<0) {$error='Kuota harus berupa bilangan bulat non-negatif.'; break;}
        $changes[$major]=(int)$raw;
    }
    if (!$error) {
        $pdo=db(); $pdo->beginTransaction();
        try {
            $update=$pdo->prepare('UPDATE kuota_jurusan SET jumlah_kuota=? WHERE nama_jurusan=?');
            foreach($changes as $major=>$amount) $update->execute([$amount,$major]);
            $pdo->commit(); flash('success','Kuota jurusan berhasil diperbarui.');
            redirect('admin/kuota.php');
        } catch(Throwable $ex) { if($pdo->inTransaction())$pdo->rollBack(); $error='Kuota gagal diperbarui.'; }
    }
}
$rows=db()->query('SELECT k.id,k.nama_jurusan,k.jumlah_kuota,COUNT(p.id) AS jumlah_pendaftar FROM kuota_jurusan k LEFT JOIN pendaftaran p ON p.jurusan=k.nama_jurusan GROUP BY k.id ORDER BY k.nama_jurusan')->fetchAll();
admin_header('Kelola Kuota');
?>
<h1 class="h2">Kelola Kuota Jurusan</h1><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form class="card content-card" method="post" onsubmit="return confirm('Simpan perubahan kuota?')"><?= csrf_field() ?><div class="card-body"><div class="table-responsive"><table class="table"><thead><tr><th>Jurusan</th><th>Kuota</th><th>Pendaftar</th><th>Sisa</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= e($row['nama_jurusan']) ?></td><td><input class="form-control" type="number" min="0" step="1" name="kuota[<?= e($row['nama_jurusan']) ?>]" value="<?= (int)$row['jumlah_kuota'] ?>" required oninput="this.value=Math.max(0,parseInt(this.value||'0',10))"></td><td><?= (int)$row['jumlah_pendaftar'] ?></td><td><?= max(0,(int)$row['jumlah_kuota']-(int)$row['jumlah_pendaftar']) ?></td></tr><?php endforeach; ?></tbody></table></div><button class="btn btn-primary">Simpan Kuota</button></div></form>
<?php footer(); ?>
