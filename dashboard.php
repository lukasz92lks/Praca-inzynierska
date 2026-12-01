<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$userId = $_SESSION['user_id'];
$selectedLang = $_GET['lang'] ?? null;

$stmt = $pdo->prepare("
    SELECT DISTINCT language
    FROM folders
    WHERE user_id = :user_id
");
$stmt->execute([':user_id' => $userId]);
$languages = $stmt->fetchAll(PDO::FETCH_COLUMN);

$folders = [];

if ($selectedLang) {
    $stmt = $pdo->prepare("
        SELECT id, name, created_at
        FROM folders
        WHERE user_id = :user_id
          AND language = :language
        ORDER BY created_at DESC
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':language'=> $selectedLang
    ]);

    $folders = $stmt->fetchAll();
}

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel użytkownika</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="dashboard">

    <?php renderFlash(); ?>

    <section class="dashboard-hero">
        <h1>Panel użytkownika</h1>
        <p>
            Zarządzaj swoimi zestawami fiszek i ucz się języków
            w sposób wspomagany inteligentnym systemem powtórek.
        </p>
    </section>

    <section class="dashboard-actions-cards">

        <a href="flashcards/create.php" class="action-card primary">
            <h3>Utwórz fiszki (OCR)</h3>
            <p>Wgraj zdjęcie i automatycznie utwórz zestaw fiszek</p>
        </a>

        <a href="flashcards/list.php" class="action-card">
            <h3>Fiszki</h3>
            <p>Przeglądaj zestawy i rozpocznij naukę</p>
        </a>

        <a href="flashcards/generate.php" class="action-card">
            <h3>Generator fiszek (AI)</h3>
            <p>Wygeneruj zestaw słownictwa na wybrany temat</p>
        </a>

        <a href="flashcards/history.php" class="action-card">
            <h3>Historia nauki</h3>
            <p>Przejrzyj swoje postępy w nauce</p>
        </a>

        

    </section>

    <section class="dashboard-info">
        <h2>Jak zacząć?</h2>
        <ol>
            <li>Utwórz nowy zestaw fiszek z obrazu lub za pomocą generatora AI</li>
            <li>Rozpocznij naukę i oznacz znajomość słów</li>
            <li>System dostosuje kolejność fiszek do Twoich postępów</li>
            <li>Aby opanować słowo, musisz poprawnie je rozpoznać dwa razy z rzędu</li>
        </ol>
    </section>

</main>


<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
