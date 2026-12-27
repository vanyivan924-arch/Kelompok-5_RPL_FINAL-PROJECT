<?php
require_once __DIR__ . '/auth.php'; require_login();
$user=current_user($pdo);$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']??'');$class=trim($_POST['class_name']??'');$email=trim($_POST['email']??'');
    if($name!==''){$s=$pdo->prepare('UPDATE users SET name=?,class_name=?,email=? WHERE id=?');$s->execute([$name,$class,$email,$_SESSION['user_id']]);$message='Profil berhasil diperbarui.';$user=current_user($pdo);}
}
include 'header.php';
?>
<div class="section-heading page-heading"><div><h1>Profil Mahasiswa</h1><p class="muted">Informasi akun TugasKu.</p></div></div>
<section class="panel profile-panel"><?php if($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
<div class="profile-avatar"><span><?= e(strtoupper(substr($user['name']??'U',0,1))) ?></span><b><?= e($user['name']??'') ?></b><small>Mahasiswa</small></div>
<form method="post" class="profile-form">
<label>Nama Lengkap<input class="form-control" name="name" value="<?= e($user['name']??'') ?>" required></label>
<label>NPM<input class="form-control" value="<?= e($user['npm']??'') ?>" disabled></label>
<label>Kelas<input class="form-control" name="class_name" value="<?= e($user['class_name']??'') ?>"></label>
<label>Email<input class="form-control" type="email" name="email" value="<?= e($user['email']??'') ?>"></label>
<div class="form-actions"><button class="btn primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Profil</button></div>
</form></section>
<?php include 'footer.php'; ?>
