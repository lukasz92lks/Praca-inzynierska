<?php
session_start();

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/ai_generator.php';

/* =========================
   1️⃣ DANE UŻYTKOWNIKA
========================= */

$userId = $_SESSION['user_id'];

/* =========================
   2️⃣ POBRANIE DANYCH Z FORMULARZA
========================= */

$folderName = trim($_POST['folder_name'] ?? '');
$language   = $_POST['language'] ?? 'eng';
$topic      = trim($_POST['topic'] ?? '');
$amount     = (int)($_POST['amount'] ?? 10);

/* =========================
   3️⃣ WALIDACJA
========================= */

if ($topic === '') {
    $_SESSION['flash_error'] = 'Podaj temat zestawu.';
    header('Location: ../generate.php');
    exit;
}

if ($amount < 5 || $amount > 20) {
    $_SESSION['flash_error'] = 'Liczba fiszek musi być w zakresie 5–20.';
    header('Location: ../generate.php');
    exit;
}

/* =========================
   4️⃣ GENEROWANIE FISZEK
========================= */

$generatedPairs = generatePairsFromAI(
    $language,
    'pol',
    $topic,
    $amount
);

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
        ':user' => $userId,
        ':name' => $folderName !== '' ? $folderName : 'Zestaw: ' . ucfirst($topic),
        ':lang' => $language
    ]);

    $folderId = $pdo->lastInsertId();

    // fiszki
    $stmt = $pdo->prepare("
        INSERT INTO flashcards (folder_id, word_front, word_back)
        VALUES (:folder, :front, :back)
    ");

    foreach ($generatedPairs as $pair) {
        $stmt->execute([
            ':folder' => $folderId,
            ':front'  => $pair['front'],
            ':back'   => $pair['back'],
        ]);
    }

    $pdo->commit();

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash_error'] = 'Wystąpił błąd podczas zapisu zestawu.';
    header('Location: ../generate.php');
    exit;
}

/* =========================
   6️⃣ SUKCES
========================= */

$_SESSION['flash_message'] = 'Zestaw został wygenerowany.';
header('Location: ../flashcards/list.php');
exit;
