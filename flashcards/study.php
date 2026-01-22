<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';


$folderId = $_GET['folder'] ?? $_SESSION['study_folder'] ?? null;
$mode = $_GET['mode'] ?? 'all';
$noCards = false;
$noCardsMessage = null;

if (!$folderId) die('Brak zestawu');

if (
    !isset($_SESSION['study_cards']) ||
    !isset($_SESSION['study_folder']) ||
    $_SESSION['study_folder'] != $folderId
) {
    $_SESSION['study_folder'] = $folderId;

    $sql = "
        SELECT id, word_front, word_back, level
        FROM flashcards
        WHERE folder_id = :folder
    ";

    if ($mode === 'weak') {
        $sql .= " AND level < 2";
    }

    $sql .= " ORDER BY level ASC, RAND()";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':folder' => $folderId]);

    $_SESSION['study_cards'] = $stmt->fetchAll();

    if (empty($_SESSION['study_cards'])) {
        $noCards = true;
        $noCardsMessage = $mode === 'weak'
            ? 'Wszystkie fiszki w tym zestawie są już opanowane 🎉'
            : 'Brak fiszek do nauki.';
    } else {
        $_SESSION['session_total'] = count($_SESSION['study_cards']);
        $_SESSION['session_known'] = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['study_cards'])) {

    $answer = $_POST['answer'] ?? null;
    if (!$answer) return;

    $currentCard = array_shift($_SESSION['study_cards']);
    $cardId = (int)$currentCard['id'];
    $level  = (int)$currentCard['level'];

   if ($answer === 'known') {
    $newLevel = min($level + 1, 3);
    $_SESSION['session_known']++;
    } elseif ($answer === 'unknown') {
        $newLevel = 0;
    } else {
        return;
    }


    $stmt = $pdo->prepare("
        UPDATE flashcards
        SET level = :level
        WHERE id = :id
    ");
    $stmt->execute([
        ':level' => $newLevel,
        ':id' => $cardId
    ]);
}


$finished = (
    empty($_SESSION['study_cards']) &&
    !$noCards &&
    isset($_SESSION['session_total'], $_SESSION['session_known'])
);

if ($finished) {

     $total = $_SESSION['session_total'] ?? 0;
    $known = $_SESSION['session_known'] ?? 0;

    $percentage = $total > 0
        ? round(($known / $total) * 100)
        : 0;

    $stmt = $pdo->prepare("
        INSERT INTO flashcard_sessions
        (user_id, folder_id, total_cards, known_cards, percentage, mode)
        VALUES (:user, :folder, :total, :known, :percent, :mode)
    ");

    $stmt->execute([
        ':user'   => $_SESSION['user_id'],
        ':folder' => $folderId,
        ':total'  => $total,
        ':known'  => $known,
        ':percent'=> $percentage,
        ':mode'   => $mode
    ]);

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
        ':last'  => $percentage,
        ':best'  => $percentage
    ]);

    // 3️⃣ CZYSZCZENIE SESJI NAUKI
    unset(
        $_SESSION['study_cards'],
        $_SESSION['study_folder'],
        $_SESSION['session_total'],
        $_SESSION['session_known']
    );
}


$currentCard = !$finished && !empty($_SESSION['study_cards'])
    ? $_SESSION['study_cards'][0]
    : null;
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

    <?php if ($noCards): ?>

        <p><?= $noCardsMessage ?></p>
        <a href="list.php" class="btn primary">Wróć do zestawów</a>

    <?php elseif ($finished): ?>

        <div class="study-summary">
            <h2>Podsumowanie sesji</h2>

            <p>Łączna liczba fiszek: <strong><?= $total ?></strong></p>
            <p>Poprawnie rozpoznane: <strong><?= $known ?></strong></p>

            <div class="summary-percent">
                <?= $percentage ?>%
            </div>

            <a href="list.php" class="btn primary">Wróć do zestawów</a>
        </div>

    <?php else: ?>

        <?php
        $done = ($_SESSION['session_total'] - count($_SESSION['study_cards']) + 1);
        $total = $_SESSION['session_total'];
        ?>

        <div class="study-progress">
            <span><?= $done ?> / <?= $total ?></span>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= ($done / $total) * 100 ?>%"></div>
            </div>
        </div>

        <div class="flashcard-wrapper" onclick="this.classList.toggle('flipped')">
            <div class="single-flashcard">
                <div class="card-front">
                    <?= htmlspecialchars($currentCard['word_front']) ?>
                </div>
                <div class="card-back">
                    <?= htmlspecialchars($currentCard['word_back']) ?>
                </div>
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
