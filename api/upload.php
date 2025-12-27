<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/tesseract.php';
require_once __DIR__ . '/../config/database.php';

/* -------------------------
   DANE UŻYTKOWNIKA I FORMULARZA
------------------------- */

$userId       = $_SESSION['user_id'];
$folderName   = $_POST['folder_name'] ?? 'Nowy zestaw';
$selectedLang = $_POST['language'] ?? 'eng';

/* -------------------------
   MAPOWANIE JĘZYKÓW OCR
------------------------- */

$languageMap = [
    'eng' => 'pol+eng',
    'deu' => 'pol+deu',
    'spa' => 'pol+spa',
    'fra' => 'pol+fra',
];

$lang = $languageMap[$selectedLang] ?? 'pol+eng';

/* -------------------------
   KONFIGURACJA PLIKÓW
------------------------- */

$uploadDir = __DIR__ . '/../uploads/';
$ocrDir    = __DIR__ . '/../ocr/';

$imagePath = $uploadDir . 'input.jpg';
$textPath  = $ocrDir . 'output';

/* -------------------------
   WALIDACJA
------------------------- */

if (!isset($_FILES['image'])) {
    die('Nie przesłano pliku.');
}

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!is_dir($ocrDir)) {
    mkdir($ocrDir, 0777, true);
}

/* -------------------------
   ZAPIS OBRAZU
------------------------- */

move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);

/* -------------------------
   OCR
------------------------- */

$command = TESSERACT_PATH . ' '
         . escapeshellarg($imagePath) . ' '
         . escapeshellarg($textPath)
         . ' -l ' . escapeshellarg($lang)
         . ' --psm 1 --dpi 300';

exec($command, $out, $code);

if ($code !== 0 || !file_exists($textPath . '.txt')) {
    die('Błąd OCR.');
}

$text = file_get_contents($textPath . '.txt');
$text = iconv('UTF-8', 'UTF-8//IGNORE', $text);
$text = trim($text);

/* -------------------------
   NORMALIZACJA TEKSTU
------------------------- */

$lines = array_filter(
    array_map('trim', explode("\n", $text))
);

/* -------------------------
   SCALANIE LINII
------------------------- */

$separators  = ['–', '—', '-'];
$mergedLines = [];
$buffer      = '';

function hasSeparator($line, $seps) {
    foreach ($seps as $s) {
        if (strpos($line, $s) !== false) {
            return true;
        }
    }
    return false;
}

foreach ($lines as $line) {
    if (hasSeparator($line, $separators)) {
        if ($buffer !== '') {
            $mergedLines[] = $buffer;
        }
        $buffer = $line;
    } else {
        $buffer .= ' ' . $line;
    }
}

if ($buffer !== '') {
    $mergedLines[] = $buffer;
}

/* -------------------------
   PARSOWANIE PAR
------------------------- */

$pairs = [];

foreach ($mergedLines as $line) {
    foreach ($separators as $sep) {
        if (strpos($line, $sep) !== false) {
            [$left, $right] = explode($sep, $line, 2);

            $left  = trim($left);
            $right = trim($right);

            if ($left && $right) {
                $pairs[] = [
                    'lang1' => $left,
                    'lang2' => $right
                ];
            }
            break;
        }
    }
}

/* -------------------------
   ZAPIS DO BAZY (TRANSAKCJA)
------------------------- */

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO folders (user_id, name, language)
        VALUES (:user_id, :name, :language)
    ");

    $stmt->execute([
        ':user_id'  => $userId,
        ':name'     => $folderName,
        ':language' => $selectedLang
    ]);

    $folderId = $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        INSERT INTO flashcards (folder_id, word_front, word_back)
        VALUES (:folder_id, :front, :back)
    ");

    foreach ($pairs as $pair) {
        $stmt->execute([
            ':folder_id' => $folderId,
            ':front'     => $pair['lang1'],
            ':back'      => $pair['lang2'],
        ]);
    }

    $pdo->commit();

} catch (Exception $e) {
    $pdo->rollBack();
    die('Błąd zapisu fiszek: ' . $e->getMessage());
}

/* -------------------------
   PRZEKIEROWANIE
------------------------- */

$_SESSION['flash_message'] = 'Pomyślnie utworzono zestaw fiszek.';
header('Location: ../dashboard.php');
exit;
