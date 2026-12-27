<?php
require_once __DIR__ . '/auth.php'; require_login();
$id=(int)($_GET['id']??0); $task=['course'=>'','title'=>'','description'=>'','deadline'=>'','status'=>'Belum']; $error='';
if (!$id && !empty($_GET['deadline'])) { $candidate = $_GET['deadline']; $parsed = DateTime::createFromFormat('Y-m-d', $candidate); if ($parsed && $parsed->format('Y-m-d') === $candidate) $task['deadline'] = $candidate; }
if($id){$s=$pdo->prepare('SELECT * FROM tasks WHERE id=? AND user_id=?');$s->execute([$id,$_SESSION['user_id']]);$found=$s->fetch();if(!$found){header('Location: tasks.php');exit;}$task=$found;}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $task['course']=trim($_POST['course']??'');$task['title']=trim($_POST['title']??'');$task['description']=trim($_POST['description']??'');$task['deadline']=$_POST['deadline']??'';$task['status']=($_POST['status']??'Belum')==='Selesai'?'Selesai':'Belum';
    if(!$task['course']||!$task['title']||!$task['deadline']){$error='Mata kuliah, nama tugas, dan deadline wajib diisi.';}
    else if($id){$s=$pdo->prepare('UPDATE tasks SET course=?,title=?,description=?,deadline=?,status=? WHERE id=? AND user_id=?');$s->execute([$task['course'],$task['title'],$task['description'],$task['deadline'],$task['status'],$id,$_SESSION['user_id']]);header('Location: tasks.php');exit;}
    else{$s=$pdo->prepare('INSERT INTO tasks(user_id,course,title,description,deadline,status) VALUES(?,?,?,?,?,?)');$s->execute([$_SESSION['user_id'],$task['course'],$task['title'],$task['description'],$task['deadline'],$task['status']]);header('Location: tasks.php');exit;}
}
include 'header.php';
?>
<div class="section-heading page-heading"><div><a class="back-link" href="tasks.php"><i class="fa-solid fa-arrow-left"></i> Kembali</a><h1><?= $id?'Edit Tugas':'Tambah Tugas' ?></h1></div></div>
<section class="panel form-panel"><?php if($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="task-form">
<label>Mata Kuliah<input class="form-control" name="course" value="<?= e($task['course']) ?>" placeholder="Contoh: Pemrograman Web" required></label>
<label>Nama Tugas<input class="form-control" name="title" value="<?= e($task['title']) ?>" placeholder="Masukkan nama tugas" required></label>
<label>Deskripsi<textarea class="form-control" name="description" rows="4" placeholder="Deskripsi tugas (opsional)"><?= e($task['description']) ?></textarea></label>
<label>Deadline<input class="form-control" type="date" name="deadline" value="<?= e($task['deadline']) ?>" required></label>
<label>Status<select class="form-control" name="status"><option <?= $task['status']==='Belum'?'selected':'' ?>>Belum</option><option <?= $task['status']==='Selesai'?'selected':'' ?>>Selesai</option></select></label>
<div class="form-actions"><a class="btn light" href="tasks.php">Batal</a><button class="btn primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button></div>
</form></section>
<?php include 'footer.php'; ?>
