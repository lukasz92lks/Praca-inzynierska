<?php
require_once __DIR__ . '../includes/auth_check.php';

session_start();

$cards = $_SESSION['flashcards'] ?? [];

if (empty($cards)) {
    die('Brak fiszek do wyświetlenia.');
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Nauka – fiszki</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/header.php'; ?>

<div class="container">
    <h1>Nauka – fiszki</h1>

    <div class="cards">
        <?php foreach ($cards as $card): ?>
            <div class="flashcard">
                <div class="card-inner">
                    <div class="card-front">
                        <?= htmlspecialchars($card['lang1']) ?>
                    </div>
                    <div class="card-back">
                        <?= htmlspecialchars($card['lang2']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>