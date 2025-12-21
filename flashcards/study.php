<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$folderId = $_GET['folder'] ?? $_SESSION['study_folder'] ?? null;

if (!$folderId) {
    die('Brak zestawu.');
}


/* === START SESJI NAUKI === */
if (!isset($_SESSION['study_cards'])) {
    $_SESSION['study_folder'] = $folderId;

    $stmt = $pdo->prepare("
        SELECT id, word_front, word_back
        FROM flashcards
        WHERE folder_id = :folder_id
        ORDER BY id ASC
    ");
    $stmt->execute([':folder_id' => $folderId]);

    $_SESSION['study_cards'] = $stmt->fetchAll();
    $_SESSION['study_index'] = 0;
    $_SESSION['study_results'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answer = $_POST['answer'] ?? null;

    if ($answer) {
        $currentIndex = $_SESSION['study_index'];
        $cardId = $_SESSION['study_cards'][$currentIndex]['id'];

        $_SESSION['study_results'][] = [
            'card_id' => $cardId,
            'result'  => $answer // known / unknown
        ];

        $_SESSION['study_index']++;
    }
}


$index = $_SESSION['study_index'];
$cards = $_SESSION['study_cards'];

if ($index >= count($cards)) {
    // Koniec nauki
    unset($_SESSION['study_cards'], $_SESSION['study_index'], $_SESSION['study_folder']);
    $finished = true;
} else {
    $currentCard = $cards[$index];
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

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <h1>Nauka – fiszki</h1>

    <?php if (!empty($finished)): ?>

        <p>Koniec sesji nauki!</p>
        <a href="list.php" class="btn primary">Wróć do zestawów</a>

    <?php else: ?>

        <div class="single-flashcard" onclick="this.classList.toggle('flipped')">
            <div class="card-front">
                <?= htmlspecialchars($currentCard['word_front']) ?>
            </div>
            <div class="card-back">
                <?= htmlspecialchars($currentCard['word_back']) ?>
            </div>
        </div>

        <form method="post" class="study-actions">
            <button name="answer" value="known" class="btn success">Znałem</button>
            <button name="answer" value="unknown" class="btn danger">Nie znałem</button>
        </form>

    <?php endif; ?>
</div>


<script src="../js/script.js"></script>
</body>
</html>
