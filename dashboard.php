<?php
require_once __DIR__ . '/includes/auth_check.php';
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel użytkownika</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="dashboard">
    <h1>Panel użytkownika</h1>
    <p>Zostałeś pomyślnie zalogowany.</p>

    <div class="dashboard-actions">
        <a href="flashcards/create.php" class="btn primary">Stwórz fiszki</a>
        <a href="flashcards/study.php" class="btn secondary">Fiszki</a>
        <a href="flashcards/match.php" class="btn secondary">Dopasowanie</a>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
