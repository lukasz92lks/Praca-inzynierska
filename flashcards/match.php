<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$folderId = $_GET['folder'] ?? null;
if (!$folderId) {
    die('Brak zestawu');
}

$stmt = $pdo->prepare("
    SELECT id, word_front, word_back
    FROM flashcards
    WHERE folder_id = :folder
");
$stmt->execute([':folder' => $folderId]);

$cards = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($cards) < 2) {
    die('Za mało fiszek do trybu dopasowania.');
}

$right = $cards;
shuffle($right);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dopasuj pary</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="match-container">
    <h1>Dopasuj pary</h1>
    
    <div class="match-stats">
        Błędy: <strong id="errorCount">0</strong>
    </div>

    <div class="match-board">

        <div class="match-column">
            <?php foreach ($cards as $card): ?>
                <div
                    class="match-card"
                    data-id="<?= $card['id'] ?>"
                    data-side="left"
                >
                    <?= htmlspecialchars($card['word_front']) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="match-column">
            <?php foreach ($right as $card): ?>
                <div
                    class="match-card"
                    data-id="<?= $card['id'] ?>"
                    data-side="right"
                >
                    <?= htmlspecialchars($card['word_back']) ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

    <div id="result" class="match-result"></div>

    <a href="list.php" class="btn secondary">Wróć do zestawów</a>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
