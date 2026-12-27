<?php
require_once __DIR__ . '/auth.php'; require_login();
$stmt=$pdo->prepare('SELECT * FROM tasks WHERE user_id=? ORDER BY deadline ASC'); $stmt->execute([$_SESSION['user_id']]); $tasks=$stmt->fetchAll();
include 'header.php';
?>
<div class="section-heading page-heading"><div><h1>Daftar Tugas</h1><p class="muted">Atur dan pantau semua tugas kuliahmu.</p></div><a class="btn primary" href="task_form.php"><i class="fa-solid fa-plus"></i> Tambah Tugas</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>No</th><th>Mata Kuliah</th><th>Nama Tugas</th><th>Deadline</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$tasks): ?><tr><td colspan="6" class="empty-cell">Belum ada data tugas.</td></tr><?php endif; ?>
<?php foreach($tasks as $i=>$t): ?><tr><td><?= $i+1 ?></td><td><?= e($t['course']) ?></td><td><b><?= e($t['title']) ?></b></td><td><?= date('d M Y',strtotime($t['deadline'])) ?></td><td><span class="status <?= $t['status']==='Selesai'?'done':'pending' ?>"><?= e($t['status']) ?></span></td><td class="actions"><a class="icon-btn edit" title="Edit" href="task_form.php?id=<?= (int)$t['id'] ?>"><i class="fa-solid fa-pen"></i></a><a class="icon-btn delete" title="Hapus" onclick="return confirm('Yakin ingin menghapus tugas ini?')" href="task_delete.php?id=<?= (int)$t['id'] ?>"><i class="fa-solid fa-trash"></i></a></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php include 'footer.php'; ?>
