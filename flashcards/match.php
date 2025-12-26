<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$folderId = $_GET['folder'] ?? null;
if (!$folderId) die('Brak zestawu');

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

// lewa kolumna
$left = $cards;

// prawa kolumna – tasujemy
$right = $cards;
shuffle($right);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dopasowanie</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="match-container">
    <h1>Dopasuj pary</h1>

<div class="match-board">

    <div class="match-column">
        <h3>Angielski</h3>
        <?php foreach ($cards as $card): ?>
            <div
                class="match-card"
                data-id="<?= $card['id'] ?>"
                data-side="front"
            >
                <?= htmlspecialchars($card['word_front']) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="match-column">
        <h3>Polski</h3>
        <?php
        $shuffled = $cards;
        shuffle($shuffled);
        foreach ($shuffled as $card):
        ?>
            <div
                class="match-card"
                data-id="<?= $card['id'] ?>"
                data-side="back"
            >
                <?= htmlspecialchars($card['word_back']) ?>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<a href="list.php" class="btn secondary">Wróć do zestawów</a>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
