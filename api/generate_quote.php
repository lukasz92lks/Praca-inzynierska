<?php
session_start();

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/ai.php';

$userId     = $_SESSION['user_id'];
$folderName = $_POST['folder_name'] ?? '';
$language   = $_POST['language'] ?? 'eng';
$topic      = $_POST['topic'] ?? '';
$amount     = (int)($_POST['amount'] ?? 10);

if ($folderName === '') {
    $folderName = 'Zestaw: ' . ucfirst($topic);
}


$pairs = generatePairsFromAI(
    $language,
    'pol',
    $topic,
    $amount
);

if (count($pairs) < 3) {
    throw new Exception('AI wygenerowało za mało fiszek');
}

// zapis do bazy


/* =========================
   5️⃣ ZAPIS DO BAZY (TRANSAKCJA)
========================= */

try {
    $pdo->beginTransaction();

    // folder
    $stmt = $pdo->prepare("
    INSERT INTO folders (user_id, name, language)
    VALUES (:user, :name, :lang)
    ");

    $stmt->execute([
        ':user' => $_SESSION['user_id'],
        ':name' => $folderName,
        ':lang' => $language
    ]);

    $folderId = $pdo->lastInsertId();

    // fiszki
    $stmt = $pdo->prepare("
        INSERT INTO flashcards (folder_id, word_front, word_back)
        VALUES (:folder, :front, :back)
    ");

    foreach ($pairs as $pair) {
        $stmt->execute([
            ':folder' => $folderId,
            ':front'  => $pair['front_word'],
            ':back'   => $pair['back_word'],
        ]);
    }

    $pdo->commit();

} catch (Exception $e) {
    $pdo->rollBack();
    die(
        'Błąd zapisu zestawu:<br><pre>' .
        htmlspecialchars($e->getMessage()) .
        '</pre>'
    );
}

/* =========================
   6️⃣ SUKCES
========================= */

$_SESSION['flash_message'] = 'Zestaw został wygenerowany.';
header('Location: ../flashcards/list.php');
exit;
