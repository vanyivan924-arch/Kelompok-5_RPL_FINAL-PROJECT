<?php
require_once __DIR__ . '/config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $npm = trim($_POST['npm'] ?? '');
    $class = trim($_POST['class_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $npm === '' || $password === '') {
        $error = 'Nama, NPM, dan password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name,npm,class_name,email,password) VALUES (?,?,?,?,?)');
            $stmt->execute([$name,$npm,$class,$email,password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            header('Location: dashboard.php'); exit;
        } catch (PDOException $e) {
            $error = 'NPM tersebut sudah terdaftar atau data tidak valid.';
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - TugasKu</title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></head>
<body class="login-page"><div class="login-shell register-shell"><section class="login-art"><div class="big-icon"><i class="fa-solid fa-graduation-cap"></i></div><h1>TugasKu</h1><p>Mulai atur tugas kuliahmu<br>dengan lebih teratur.</p></section>
<section class="login-panel"><div class="brand-mark"><i class="fa-solid fa-graduation-cap"></i></div><h2>Buat Akun</h2><p class="muted">Daftar untuk menggunakan TugasKu</p>
<?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="login-form">
<input class="form-control" name="name" placeholder="Nama lengkap" required>
<input class="form-control" name="npm" placeholder="NPM" required>
<input class="form-control" name="class_name" placeholder="Kelas, contoh TI-2">
<input class="form-control" type="email" name="email" placeholder="Email">
<input class="form-control" type="password" name="password" placeholder="Password (min. 6 karakter)" required>
<button class="btn primary full">Daftar</button></form><p class="small center">Sudah punya akun? <a href="index.php">Login</a></p></section></div></body></html>
