<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/ai.php';

const GENERATE_PAGE   = '/flashcards/generate.php';
const AI_LANGUAGES    = ['eng', 'deu', 'spa', 'fra'];
const ALLOWED_AMOUNTS = [5, 10, 15, 20];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(GENERATE_PAGE);
}

verifyCsrf();

$folderName = postString('folder_name');
$language   = postString('language');
$topic      = postString('topic');
$amount     = (int)postString('amount');

// bez znaków sterujących, np. nowych linii, które mogłyby dopisać coś do promptu
if ($topic === '' || mb_strlen($topic) > 100 || preg_match('/[\x00-\x1F\x7F]/', $topic)) {
    redirectWithError(GENERATE_PAGE, 'Podaj temat (jedna linia, maksymalnie 100 znaków).');
}

if (!in_array($language, AI_LANGUAGES, true)) {
    redirectWithError(GENERATE_PAGE, 'Wybierz język z listy.');
}

if (!in_array($amount, ALLOWED_AMOUNTS, true)) {
    redirectWithError(GENERATE_PAGE, 'Wybierz liczbę fiszek z listy.');
}

if (mb_strlen($folderName) > 255) {
    redirectWithError(GENERATE_PAGE, 'Nazwa zestawu może mieć maksymalnie 255 znaków.');
}

if ($folderName === '') {
    $folderName = 'Zestaw: ' . mb_strtoupper(mb_substr($topic, 0, 1)) . mb_substr($topic, 1);
}

if (!isOpenAIConfigured()) {
    redirectWithError(
        GENERATE_PAGE,
        'Generator AI nie jest skonfigurowany. Uzupełnij klucz API w pliku config/openai.php.'
    );
}

try {
    $pairs = generatePairsFromAI($language, 'pol', $topic, $amount);
} catch (Exception $e) {
    // szczegóły tylko w logu, bo odpowiedź API może zawierać fragment klucza
    error_log('Generator AI: ' . $e->getMessage());
    redirectWithError(GENERATE_PAGE, 'Nie udało się wygenerować fiszek. Spróbuj ponownie później.');
}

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
    error_log('Zapis fiszek z AI: ' . $e->getMessage());
    redirectWithError(GENERATE_PAGE, 'Nie udało się zapisać zestawu. Spróbuj ponownie.');
}

/* =========================
   6️⃣ SUKCES
========================= */

$_SESSION['flash_message'] = 'Zestaw został wygenerowany.';
redirect('/flashcards/list.php');
