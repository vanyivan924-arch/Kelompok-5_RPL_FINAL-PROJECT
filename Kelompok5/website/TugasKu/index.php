<?php
require_once __DIR__ . '/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm = trim($_POST['npm'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE npm = ? LIMIT 1');
    $stmt->execute([$npm]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'NPM atau password belum benar.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - TugasKu</title><link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="login-page">
<div class="login-shell">
    <section class="login-art">
        <div class="big-icon"><i class="fa-solid fa-clipboard-check"></i></div>
        <h1>TugasKu</h1><p>Kelola tugas kuliah<br>lebih mudah dan rapi!</p>
    </section>
    <section class="login-panel">
        <div class="brand-mark"><i class="fa-solid fa-graduation-cap"></i></div>
        <h2>TugasKu</h2><p class="muted">Silakan login untuk melanjutkan</p>
        <?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="login-form">
            <label class="input-icon"><i class="fa-solid fa-user"></i><input name="npm" placeholder="NPM" required></label>
            <label class="input-icon"><i class="fa-solid fa-lock"></i><input type="password" name="password" placeholder="Password" required></label>
            <button class="btn primary full" type="submit">Login</button>
        </form>
        <div class="or-line"><span>atau</span></div>
        <p class="small center">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </section>
</div>
</body></html>
