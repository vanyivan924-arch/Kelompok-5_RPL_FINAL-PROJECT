<?php
require_once __DIR__ . '/auth.php';
require_login();

$month = filter_input(INPUT_GET, 'month', FILTER_VALIDATE_INT) ?: (int)date('n');
$year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT) ?: (int)date('Y');
if ($month < 1 || $month > 12) $month = (int)date('n');
if ($year < 2000 || $year > 2100) $year = (int)date('Y');

$first = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
$days = (int)$first->format('t');
$offset = (int)$first->format('N') - 1;
$prev = $first->modify('-1 month');
$next = $first->modify('+1 month');

$stmt = $pdo->prepare('SELECT id, title, deadline, status FROM tasks WHERE user_id = ? AND deadline BETWEEN ? AND ? ORDER BY deadline, title');
$stmt->execute([$_SESSION['user_id'], $first->format('Y-m-01'), $first->format('Y-m-t')]);
$byDay = [];
foreach ($stmt->fetchAll() as $task) {
    $byDay[(int)date('j', strtotime($task['deadline']))][] = $task;
}
$months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$today = date('Y-m-d');
include __DIR__ . '/header.php';
?>
<div class="section-heading page-heading">
  <div><h1>Kalender</h1><p class="muted">Klik tanggal untuk menambahkan tugas atau klik tugas untuk mengubahnya.</p></div>
  <a class="btn primary" href="task_form.php"><i class="fa-solid fa-plus"></i> Tambah Tugas</a>
</div>
<section class="panel calendar-panel">
  <div class="calendar-toolbar">
    <a class="icon-btn edit" aria-label="Bulan sebelumnya" href="calendar.php?month=<?= $prev->format('n') ?>&amp;year=<?= $prev->format('Y') ?>"><i class="fa-solid fa-chevron-left"></i></a>
    <h2><?= $months[$month] ?> <?= $year ?></h2>
    <a class="icon-btn edit" aria-label="Bulan berikutnya" href="calendar.php?month=<?= $next->format('n') ?>&amp;year=<?= $next->format('Y') ?>"><i class="fa-solid fa-chevron-right"></i></a>
  </div>
  <div class="calendar-grid">
    <?php foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $dayName): ?><div class="calendar-day-name"><?= $dayName ?></div><?php endforeach; ?>
    <?php for ($i=0; $i<$offset; $i++): ?><div class="calendar-cell muted-cell" aria-hidden="true"></div><?php endfor; ?>
    <?php for ($day=1; $day<=$days; $day++):
      $date = $first->setDate($year, $month, $day)->format('Y-m-d');
      $isToday = $date === $today;
    ?>
      <div class="calendar-cell <?= $isToday ? 'today' : '' ?>">
        <a class="day-number day-add-link" href="task_form.php?deadline=<?= $date ?>" aria-label="Tambah tugas tanggal <?= $day ?>"><?= $day ?></a>
        <?php if (!empty($byDay[$day])): foreach ($byDay[$day] as $event): ?>
          <a class="calendar-event <?= $event['status']==='Selesai' ? 'event-done' : '' ?>" href="task_form.php?id=<?= (int)$event['id'] ?>" title="Edit: <?= e($event['title']) ?>"><?= e($event['title']) ?></a>
        <?php endforeach; endif; ?>
      </div>
    <?php endfor; ?>
  </div>
  <div class="calendar-legend"><span><i></i> Deadline tugas (klik untuk edit)</span><span><i class="green-dot"></i> Tugas selesai</span></div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
