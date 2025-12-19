<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/tesseract.php';

/* =========================
   KONFIGURACJA
========================= */

$uploadDir = __DIR__ . '/../uploads/';
$ocrDir    = __DIR__ . '/../ocr/';

$imagePath = $uploadDir . 'input.jpg';
$textPath  = $ocrDir . 'output';

/* =========================
   WALIDACJA
========================= */

if (!isset($_FILES['image'])) {
    die('Nie przesłano pliku.');
}

if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
if (!is_dir($ocrDir)) mkdir($ocrDir, 0777, true);

/* =========================
   ZAPIS OBRAZU
========================= */

move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);

/* =========================
   OCR
========================= */

$selectedLang = $_POST['language'] ?? 'eng'; //Jezyk domyślny

$languageMap = [
    'eng' => 'pol+eng',
    'deu' => 'pol+deu',
    'spa' => 'pol+spa',
    'fra' => 'pol+fra',
];

$lang = $languageMap[$selectedLang] ?? 'pol+eng';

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

/* =========================
   NORMALIZACJA TEKSTU
========================= */

$lines = array_filter(array_map('trim', explode("\n", $text)));

/* =========================
   SCALANIE LINII (BUFORY)
========================= */

$separators = ['–', '—', '-'];
$mergedLines = [];
$buffer = '';

function hasSeparator($line, $seps) {
    foreach ($seps as $s) {
        if (strpos($line, $s) !== false) return true;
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

/* =========================
   PARSOWANIE PAR SŁÓW
========================= */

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

session_start();
$_SESSION['flashcards'] = $pairs;

header('Location: ../flashcards/study.php');
exit;