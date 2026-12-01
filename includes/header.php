<?php
require_once __DIR__ . '/../config/app.php';

$isLogged = isset($_SESSION['user_id']);
$homeUrl = BASE_URL . ($isLogged ? '/dashboard.php' : '/index.php');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Flashcards AI') ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="topbar-left">
        <a href="<?= $homeUrl ?>" class="logo">Flashcards</a>
    </div>

    <nav class="topbar-nav">
    <a href="<?= BASE_URL ?>/about.php">O stronie</a>
    </nav>  

    <div class="topbar-right">
        <?php if ($isLogged): ?>
            <a href="<?= BASE_URL ?>/auth/logout.php" class="logout-link">Wyloguj</a>
        <?php endif; ?>
    </div>
</header>
