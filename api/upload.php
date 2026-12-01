<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/tesseract.php';
require_once __DIR__ . '/../config/database.php';

const CREATE_PAGE      = '/flashcards/create.php';
const MAX_IMAGE_SIZE   = 10 * 1024 * 1024; // 10 MB
const MAX_IMAGE_PIXELS = 40_000_000;       // 40 Mpx

const IMAGE_EXTENSIONS = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

const OCR_LANGUAGES = [
    'eng' => 'pol+eng',
    'deu' => 'pol+deu',
    'spa' => 'pol+spa',
    'fra' => 'pol+fra',
];

/* -------------------------
   FUNKCJE
------------------------- */

/** Sprawdza przesłany plik i zwraca jego rozszerzenie. Przy błędzie wraca do formularza. */
function validateImage(?array $file): string
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($error === UPLOAD_ERR_NO_FILE) {
        redirectWithError(CREATE_PAGE, 'Wybierz zdjęcie.');
    }

    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        redirectWithError(CREATE_PAGE, 'Zdjęcie jest za duże (maksymalnie 10 MB).');
    }

    // także przy wysłaniu kilku plików naraz ($error jest wtedy tablicą)
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        redirectWithError(CREATE_PAGE, 'Nie udało się przesłać zdjęcia. Spróbuj ponownie.');
    }

    if ($file['size'] > MAX_IMAGE_SIZE) {
        redirectWithError(CREATE_PAGE, 'Zdjęcie jest za duże (maksymalnie 10 MB).');
    }

    // typ ustalamy na podstawie zawartości, a nie nazwy pliku
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $size = @getimagesize($file['tmp_name']);

    if (!isset(IMAGE_EXTENSIONS[$mime]) || !$size) {
        redirectWithError(CREATE_PAGE, 'Nieobsługiwany plik. Wybierz zdjęcie JPG, PNG lub WebP.');
    }

    if ($size[0] * $size[1] > MAX_IMAGE_PIXELS) {
        redirectWithError(CREATE_PAGE, 'Zdjęcie ma za dużą rozdzielczość (maksymalnie 40 Mpx).');
    }

    return IMAGE_EXTENSIONS[$mime];
}

/** Rozpoznaje tekst ze zdjęcia. Pliki tymczasowe są zawsze usuwane. */
function recognizeText(string $tmpFile, string $extension, string $lang): string
{
    $uploadDir = __DIR__ . '/../uploads/';
    $ocrDir    = __DIR__ . '/../ocr/';

    foreach ([$uploadDir, $ocrDir] as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    // losowa nazwa, żeby równoczesne żądania nie nadpisywały sobie plików
    $name      = bin2hex(random_bytes(16));
    $imagePath = $uploadDir . $name . '.' . $extension;
    $textPath  = $ocrDir . $name;

    try {
        if (!move_uploaded_file($tmpFile, $imagePath)) {
            throw new RuntimeException('Nie udało się zapisać zdjęcia.');
        }

        $command = TESSERACT_PATH . ' '
                 . escapeshellarg($imagePath) . ' '
                 . escapeshellarg($textPath)
                 . ' -l ' . escapeshellarg($lang)
                 . ' --psm 1';

        exec($command, $out, $code);

        if ($code !== 0 || !file_exists($textPath . '.txt')) {
            throw new RuntimeException('Tesseract zakończył się kodem ' . $code . '.');
        }

        $text = file_get_contents($textPath . '.txt');

        return trim((string)iconv('UTF-8', 'UTF-8//IGNORE', $text));
    } finally {
        foreach ([$imagePath, $textPath . '.txt'] as $path) {
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}

/* -------------------------
   WALIDACJA
------------------------- */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(CREATE_PAGE);
}

// po przekroczeniu post_max_size PHP odrzuca cały formularz, także token CSRF
if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    redirectWithError(CREATE_PAGE, 'Zdjęcie jest za duże (maksymalnie 10 MB).');
}

verifyCsrf();

$userId       = $_SESSION['user_id'];
$folderName   = postString('folder_name');
$selectedLang = postString('language');

if ($folderName === '' || mb_strlen($folderName) > 255) {
    redirectWithError(CREATE_PAGE, 'Podaj nazwę zestawu (maksymalnie 255 znaków).');
}

if (!isset(OCR_LANGUAGES[$selectedLang])) {
    redirectWithError(CREATE_PAGE, 'Wybierz język z listy.');
}

$extension = validateImage($_FILES['image'] ?? null);

/* -------------------------
   OCR
------------------------- */

try {
    $text = recognizeText(
        $_FILES['image']['tmp_name'],
        $extension,
        OCR_LANGUAGES[$selectedLang]
    );
} catch (RuntimeException $e) {
    error_log('OCR: ' . $e->getMessage());
    redirectWithError(CREATE_PAGE, 'Nie udało się odczytać tekstu ze zdjęcia.');
}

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

            if ($left !== '' && $right !== '') {
                $pairs[] = [
                    // limit kolumn word_front i word_back
                    'lang1' => mb_substr($left, 0, 255),
                    'lang2' => mb_substr($right, 0, 255)
                ];
            }
            break;
        }
    }
}

if (!$pairs) {
    redirectWithError(
        CREATE_PAGE,
        'Nie znaleziono par słówek. Użyj wyraźnego zdjęcia z parami w formacie: słowo - tłumaczenie.'
    );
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
    error_log('Zapis fiszek z OCR: ' . $e->getMessage());
    redirectWithError(CREATE_PAGE, 'Nie udało się zapisać fiszek. Spróbuj ponownie.');
}

/* -------------------------
   PRZEKIEROWANIE
------------------------- */

$_SESSION['flash_message'] = 'Pomyślnie utworzono zestaw fiszek.';
redirect('/dashboard.php');
