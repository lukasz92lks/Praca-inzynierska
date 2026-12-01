<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';


$folderId = (int)($_GET['folder'] ?? $_SESSION['study_folder'] ?? 0);
$mode = $_GET['mode'] ?? (isset($_GET['folder']) ? 'all' : ($_SESSION['study_mode'] ?? 'all'));
$mode = $mode === 'weak' ? 'weak' : 'all';
$noCards = false;
$noCardsMessage = null;

requireUserFolder($pdo, $folderId);

// nowa sesja nauki: pierwsze wejście albo zmiana zestawu lub trybu
$isNewSession =
    empty($_SESSION['study_cards']) ||
    ($_SESSION['study_folder'] ?? null) !== $folderId ||
    ($_SESSION['study_mode'] ?? null) !== $mode;

if ($isNewSession) {
    $_SESSION['study_folder'] = $folderId;
    $_SESSION['study_mode'] = $mode;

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

        unset(
            $_SESSION['study_cards'],
            $_SESSION['study_folder'],
            $_SESSION['study_mode'],
            $_SESSION['session_total'],
            $_SESSION['session_known']
        );
    } else {
        $_SESSION['session_total'] = count($_SESSION['study_cards']);
        $_SESSION['session_known'] = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $answer = postString('answer');
    $cardId = (int)postString('card_id');

    // Odpowiedź musi dotyczyć bieżącej fiszki. Dzięki temu odświeżenie strony
    // (ponowne wysłanie formularza) nie ocenia kolejnej fiszki.
    if (
        !$isNewSession &&
        in_array($answer, ['known', 'unknown'], true) &&
        (int)$_SESSION['study_cards'][0]['id'] === $cardId
    ) {
        $answeredCard = array_shift($_SESSION['study_cards']);

        if ($answer === 'known') {
            $newLevel = min((int)$answeredCard['level'] + 1, 3);
            $_SESSION['session_known']++;
        } else {
            $newLevel = 0;
        }

        $stmt = $pdo->prepare("
            UPDATE flashcards
            SET level = :level
            WHERE id = :id AND folder_id = :folder
        ");
        $stmt->execute([
            ':level'  => $newLevel,
            ':id'     => $cardId,
            ':folder' => $folderId
        ]);
    }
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
        $_SESSION['study_mode'],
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
            <?= csrfField() ?>
            <input type="hidden" name="card_id" value="<?= $currentCard['id'] ?>">
            <button name="answer" value="known" class="btn success">Znałem</button>
            <button name="answer" value="unknown" class="btn danger">Nie znałem</button>
        </form>

    <?php endif; ?>
</div>

<script src="../js/script.js"></script>
</body>
</html>
