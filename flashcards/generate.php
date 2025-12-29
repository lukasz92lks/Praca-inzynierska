<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Generator słówek AI</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="generate-container">
    <h1>Generator zestawu fiszek</h1>

    <p class="generate-description">
        Automatycznie wygeneruj zestaw fiszek na wybrany temat
        przy użyciu sztucznej inteligencji.
    </p>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message error">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <form method="post" action="/../api/generate_quote.php" class="form-box">

        <label>
            Nazwa zestawu
            <input
                type="text"
                name="folder_name"
                placeholder="Np. Podróże – angielski"
            >
        </label>

        <label>
            Język
            <select name="language">
                <option value="eng">Angielski</option>
                <option value="deu">Niemiecki</option>
                <option value="spa">Hiszpański</option>
                <option value="fra">Francuski</option>
            </select>
        </label>

        <label>
            Tematyka
            <input
                type="text"
                name="topic"
                placeholder="Np. podróże, jedzenie, sport"
                required
            >
        </label>

        <label>
            Liczba fiszek
            <select name="amount">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="15">15</option>
                <option value="20">20</option>
            </select>
        </label>

        <div class="generate-buttons">
            <button type="submit" class="btn primary">
                Wygeneruj zestaw
            </button>

            <a href="dashboard.php" class="btn secondary">
                Wróć
            </a>
        </div>

    </form>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
