<?php
require_once __DIR__ . '/auth.php';
require_login();
$user = current_user($pdo);
$page = basename($_SERVER['PHP_SELF']);
$initial = strtoupper(substr($user['name'] ?? 'U', 0, 1));
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(ucfirst(str_replace('.php','',$page))) ?> - TugasKu</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></head><body>
<div class="app-layout">
<aside class="sidebar">
    <a class="brand" href="dashboard.php"><span class="brand-icon"><i class="fa-solid fa-graduation-cap"></i></span><b>TugasKu</b></a>
    <nav class="side-nav">
        <a class="<?= $page==='dashboard.php'?'active':'' ?>" href="dashboard.php"><i class="fa-solid fa-house"></i>Dashboard</a>
        <a class="<?= in_array($page,['tasks.php','task_form.php'])?'active':'' ?>" href="tasks.php"><i class="fa-solid fa-list-check"></i>Tugas</a>
        <a class="<?= $page==='calendar.php'?'active':'' ?>" href="calendar.php"><i class="fa-solid fa-calendar-days"></i>Kalender</a>
        <a class="<?= $page==='profile.php'?'active':'' ?>" href="profile.php"><i class="fa-solid fa-user"></i>Profil</a>
    </nav>
    <a class="logout-link" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
</aside>
<main class="main-content">
<header class="topbar"><div class="mobile-brand"><i class="fa-solid fa-graduation-cap"></i> TugasKu</div><div></div><div class="user-chip"><span><?= e($initial) ?></span></div></header>
