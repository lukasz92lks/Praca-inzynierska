<?php
$isLogged = isset($_SESSION['user_id']);
$homeUrl = $isLogged ? '/dashboard.php' : '/index.php';
?>

<header class="topbar">
    <div class="topbar-left">
        <a href="<?= $homeUrl ?>" class="logo">Flashcards AI</a>
    </div>

    <div class="topbar-right">
        <?php if ($isLogged): ?>
            <a href="/auth/logout.php" class="logout-link">Wyloguj</a>
        <?php endif; ?>
    </div>
</header>
