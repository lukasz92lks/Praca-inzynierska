<?php if (isset($_SESSION['user_id'])): ?>
    <header class="topbar">
    <div class="topbar-left">
        <span class="logo">Flashcards AI</span>
    </div>

    <div class="topbar-right">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/auth/logout.php" class="logout-link">Wyloguj</a>
        <?php endif; ?>
    </div>
    </header>
<?php else: ?>
    <!-- menu dla niezalogowanego -->
<?php endif; ?>