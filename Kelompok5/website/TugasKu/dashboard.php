<?php
require_once __DIR__ . '/auth.php'; require_login();
$user = current_user($pdo);
$stmt = $pdo->prepare("SELECT COUNT(*) total, SUM(status='Selesai') done, SUM(status='Belum') pending FROM tasks WHERE user_id=?");
$stmt->execute([$_SESSION['user_id']]); $stats = $stmt->fetch();
$recent = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? ORDER BY deadline ASC LIMIT 5'); $recent->execute([$_SESSION['user_id']]);
include 'header.php';
?>
<section class="welcome-row"><div><h1>Halo, <?= e($user['name']) ?> 👋</h1><p class="muted">Semangat mengerjakan tugas hari ini!</p></div><a class="btn primary" href="task_form.php"><i class="fa-solid fa-plus"></i> Tambah Tugas</a></section>
<div class="stats-grid">
<div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-clipboard-list"></i></div><div><strong><?= (int)($stats['total'] ?? 0) ?></strong><span>Total Tugas</span></div></div>
<div class="stat-card"><div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div><div><strong><?= (int)($stats['done'] ?? 0) ?></strong><span>Selesai</span></div></div>
<div class="stat-card"><div class="stat-icon orange"><i class="fa-solid fa-clock"></i></div><div><strong><?= (int)($stats['pending'] ?? 0) ?></strong><span>Belum Selesai</span></div></div>
</div>
<section class="hero-banner"><div><h2>Kelola Tugas<br>Lebih Mudah!</h2><p>Jangan lupa selesaikan tugas<br>sebelum deadline ya!</p><a href="tasks.php" class="banner-link">Lihat daftar tugas <i class="fa-solid fa-arrow-right"></i></a></div><div class="hero-art"><i class="fa-solid fa-calendar-check"></i></div></section>
<section class="panel"><div class="section-heading"><div><h2>Tugas Terdekat</h2><p class="muted">Daftar tugas yang perlu kamu perhatikan</p></div><a href="tasks.php" class="text-link">Lihat semua</a></div>
<?php if (!$recent->rowCount()): ?><div class="empty-state"><i class="fa-regular fa-folder-open"></i><p>Belum ada tugas. Yuk, tambahkan tugas pertamamu!</p></div>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Nama Tugas</th><th>Mata Kuliah</th><th>Deadline</th><th>Status</th></tr></thead><tbody>
<?php foreach($recent as $task): ?><tr><td><b><?= e($task['title']) ?></b></td><td><?= e($task['course']) ?></td><td><?= date('d M Y',strtotime($task['deadline'])) ?></td><td><span class="status <?= $task['status']==='Selesai'?'done':'pending' ?>"><?= e($task['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php include 'footer.php'; ?>
