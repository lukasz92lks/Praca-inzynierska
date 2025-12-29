<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

/* =========================
   DANE Z FORMULARZA
========================= */

$userId = $_SESSION['user_id'];

$folderName = trim($_POST['folder_name'] ?? '');
$language   = $_POST['language'] ?? 'eng';
$count      = (int)($_POST['count'] ?? 10);
$topic      = trim($_POST['topic'] ?? '');

/* =========================
   WALIDACJA
========================= */

if ($folderName === '') {
    die('Brak nazwy zestawu.');
}

if ($count < 5 || $count > 30) {
    die('Nieprawidłowa liczba fiszek.');
}

$allowedLanguages = ['eng', 'deu', 'spa', 'fra'];
if (!in_array($language, $allowedLanguages, true)) {
    die('Nieprawidłowy język.');
}

/* =========================
   PRZYGOTOWANIE DANYCH DLA AI
========================= */

/*
 Tu docelowo:
 - budujemy prompt
 - wywołujemy API AI
 - parsujemy odpowiedź
*/

// ⛔ NA RAZIE SYMULACJA ODPOWIEDZI AI
$generatedPairs = [];

for ($i = 1; $i <= $count; $i++) {
    $generatedPairs[] = [
        'front' => "Word $i",
        'back'  => "Translation $i"
    ];
}

/* =========================
   ZAPIS DO BAZY
========================= */

try {
    $pdo->beginTransaction();

    // 1️⃣ folder
    $stmt = $pdo->prepare("
        INSERT INTO folders (user_id, name, language)
        VALUES (:user, :name, :language)
    ");

    $stmt->execute([
        ':user'     => $userId,
        ':name'     => $folderName,
        ':language' => $language
    ]);

    $folderId = $pdo->lastInsertId();

    // 2️⃣ fiszki
    $stmt = $pdo->prepare("
        INSERT INTO flashcards (folder_id, word_front, word_back)
        VALUES (:folder, :front, :back)
    ");

    foreach ($generatedPairs as $pair) {
        $stmt->execute([
            ':folder' => $folderId,
            ':front'  => $pair['front'],
            ':back'   => $pair['back']
        ]);
    }

    $pdo->commit();

} catch (Exception $e) {
    $pdo->rollBack();
    die('Błąd generowania fiszek: ' . $e->getMessage());
}

/* =========================
   REDIRECT
========================= */

$_SESSION['flash_message'] = 'Zestaw fiszek został wygenerowany.';
header('Location: ../list.php');
exit;
