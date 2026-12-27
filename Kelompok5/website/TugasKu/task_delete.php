<?php
require_once __DIR__ . '/auth.php'; require_login();
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare('DELETE FROM tasks WHERE id=? AND user_id=?');$stmt->execute([$id,$_SESSION['user_id']]);
header('Location: tasks.php');exit;
