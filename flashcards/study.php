<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$folderId = $_GET['folder'] ?? $_SESSION['study_folder'] ?? null;
if (!$folderId) die('Brak zestawu');

/* === START SESJI NAUKI === */
if (!isset($_SESSION['study_cards'])) {
    $_SESSION['study_folder'] = $folderId;

    $stmt = $pdo->prepare("
        SELECT id, word_front, word_back
        FROM flashcards
        WHERE folder_id = :folder_id
    ");
    $stmt->execute([':folder_id' => $folderId]);

    $_SESSION['study_cards'] = $stmt->fetchAll();

    // STATYSTYKI (INICJALIZACJA TYLKO RAZ)
    $_SESSION['card_evaluated'] = [];
    $_SESSION['total_cards'] = count($_SESSION['study_cards']);
    $_SESSION['known_cards'] = 0;
}

/* === OBSŁUGA ODPOWIEDZI === */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['study_cards'])) {
    $answer = $_POST['answer'] ?? null;

    if ($answer) {
        $currentCard = array_shift($_SESSION['study_cards']);
        $cardId = $currentCard['id'];

        // LICZYMY TYLKO PIERWSZE PODEJŚCIE DO FISZKI
        if (!isset($_SESSION['card_evaluated'][$cardId])) {
            $_SESSION['card_evaluated'][$cardId] = true;

            if ($answer === 'known') {
                $_SESSION['known_cards']++;
            }
        }

        // LOGIKA KOLEJKI
        if ($answer === 'unknown') {
            $_SESSION['study_cards'][] = $currentCard;
        }
    }
}

/* === SPRAWDZENIE KOŃCA SESJI === */
$finished = false;
$summary = [];

if (empty($_SESSION['study_cards'])) {
    $finished = true;

    $total = $_SESSION['total_cards'];
    $known = $_SESSION['known_cards'];

    $percentage = $total > 0
        ? round(($known / $total) * 100)
        : 0;

    $summary = [
        'total' => $total,
        'known' => $known,
        'percentage' => $percentage
    ];


    // === ZAPIS SESJI DO BAZY ===

    // 1. historia sesji
    $stmt = $pdo->prepare("
        INSERT INTO flashcard_sessions
        (user_id, folder_id, total_cards, known_cards, percentage)
        VALUES (:user, :folder, :total, :known, :percent)
    ");

    $stmt->execute([
        ':user'   => $_SESSION['user_id'],
        ':folder'=> $folderId,
        ':total' => $summary['total'],
        ':known' => $summary['known'],
        ':percent' => $summary['percentage']
    ]);

    // 2. statystyki zagregowane
    $stmt = $pdo->prepare("
        INSERT INTO flashcard_stats
        (user_id, folder_id, last_percentage, best_percentage, sessions_count)
        VALUES (:user, :folder, :last, :best, 1)
        ON DUPLICATE KEY UPDATE
            last_percentage = VALUES(last_percentage),
            best_percentage = GREATEST(best_percentage, VALUES(best_percentage)),
            sessions_count = sessions_count + 1,
            last_studied = NOW()
    ");

    $stmt->execute([
        ':user'   => $_SESSION['user_id'],
        ':folder'=> $folderId,
        ':last'  => $summary['percentage'],
        ':best'  => $summary['percentage']
    ]);



    // SPRZĄTANIE SESJI NAUKI (NIE LOGOWANIA!)
    unset(
    $_SESSION['study_cards'],
    $_SESSION['study_folder'],
    $_SESSION['card_evaluated'],
    $_SESSION['total_cards'],
    $_SESSION['known_cards']
);

}

$currentCard = !$finished ? $_SESSION['study_cards'][0] : null;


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

<div class="container-study">
    <h1>Nauka – fiszki</h1>

    <?php if ($finished): ?>

        <div class="study-summary">
            <h2>Podsumowanie sesji</h2>

            <p>Łączna liczba fiszek: <strong><?= $summary['total'] ?></strong></p>
            <p>Poprawnie rozpoznane: <strong><?= $summary['known'] ?></strong></p>

            <div class="summary-percent">
                <?= $summary['percentage'] ?>%
            </div>

            <a href="list.php" class="btn primary">Wróć do zestawów</a>
        </div>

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
