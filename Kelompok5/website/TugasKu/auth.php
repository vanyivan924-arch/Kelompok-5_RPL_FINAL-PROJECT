<?php
require_once __DIR__ . '/config.php';

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function current_user(PDO $pdo): array {
    $stmt = $pdo->prepare('SELECT id, name, npm, email, class_name FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: [];
}
