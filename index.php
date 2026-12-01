<?php
require_once __DIR__ . '/includes/helpers.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$action = $_GET['action'] ?? '';
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Aplikacja do nauki języków obcych</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="landing">

<?php if ($action === ''): ?>

    <!-- STRONA STARTOWA -->
    <section class="hero">
        <h1>Aplikacja do nauki języków obcych</h1>
        <p>
            Automatyczne tworzenie fiszek językowych
            na podstawie zdjęć z wykorzystaniem OCR.
        </p>

        <div class="cta-buttons">
            <a href="index.php?action=login" class="btn primary">Zaloguj się</a>
            <a href="index.php?action=register" class="btn secondary">Zarejestruj się</a>
        </div>
    </section>

<?php elseif ($action === 'login'): ?>

    <!-- FORMULARZ LOGOWANIA -->
    <?php include 'auth/login_form.php'; ?>

<?php elseif ($action === 'register'): ?>

    <!-- FORMULARZ REJESTRACJI -->
    <?php include 'auth/register_form.php'; ?>

<?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>