<?php
require_once __DIR__ . '/../app/includes/bootstrap.php';
require_admin();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $action=(string)($_POST['action']??'');
    $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
    if ($action==='delete' && $id) {
        $stmt=db()->prepare('DELETE FROM pengumuman WHERE id=?'); $stmt->execute([$id]); flash('success','Pengumuman dihapus.');
        redirect('admin/pengumuman.php');
    }
    $title=trim((string)($_POST['judul']??'')); $body=trim((string)($_POST['isi']??''));
    if (!in_array($action,['create','update'],true) || $title==='' || $body==='' || strlen($title)>180 || ($action==='update'&&!$id)) $error='Judul dan isi wajib diisi; judul maksimal 180 karakter.';
    else {
        if ($action==='create') { $stmt=db()->prepare('INSERT INTO pengumuman (judul,isi) VALUES (?,?)'); $stmt->execute([$title,$body]); }
        else { $stmt=db()->prepare('UPDATE pengumuman SET judul=?,isi=? WHERE id=?'); $stmt->execute([$title,$body,$id]); }
        flash('success','Pengumuman berhasil disimpan.');
        redirect('admin/pengumuman.php');
    }
}
$edit=null;
if (isset($_GET['edit'])) { $stmt=db()->prepare('SELECT * FROM pengumuman WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch()?:null; }
$rows=db()->query('SELECT id,judul,isi,tanggal_dibuat FROM pengumuman ORDER BY tanggal_dibuat DESC,id DESC')->fetchAll();
admin_header('Kelola Pengumuman');
?>
<h1 class="h2">Kelola Pengumuman</h1><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form class="card content-card mb-4" method="post" onsubmit="return validateAnnouncement(this)"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $edit?'update':'create' ?>"><?php if($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?><div class="card-body"><h2 class="h5"><?= $edit?'Edit':'Tambah' ?> Pengumuman</h2><div class="mb-3"><label class="form-label" for="judul">Judul</label><input class="form-control" id="judul" name="judul" maxlength="180" required value="<?= e($edit['judul']??'') ?>" oninput="updateTextCount(this,'title-count',180)"><small id="title-count"></small></div><div class="mb-3"><label class="form-label" for="isi">Isi</label><textarea class="form-control" id="isi" name="isi" rows="5" required><?= e($edit['isi']??'') ?></textarea></div><button class="btn btn-primary">Simpan Pengumuman</button><?php if($edit): ?> <a class="btn btn-outline-secondary" href="<?= e(url('admin/pengumuman.php')) ?>">Batal</a><?php endif; ?></div></form>
<div class="card content-card"><div class="card-body"><h2 class="h5">Pengumuman Aktif</h2><?php foreach($rows as $row): ?><article class="border-bottom py-3"><div class="d-flex justify-content-between gap-3"><div><h3 class="h6"><?= e($row['judul']) ?></h3><div><?= nl2br(e($row['isi'])) ?></div><small class="text-muted"><?= e(format_date($row['tanggal_dibuat'])) ?></small></div><div class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= (int)$row['id'] ?>">Edit</a><form class="d-inline" method="post" onsubmit="return confirm('Hapus pengumuman ini?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></div></div></article><?php endforeach; ?><?php if(!$rows): ?><p>Belum ada pengumuman.</p><?php endif; ?></div></div>
<?php footer(); ?>
