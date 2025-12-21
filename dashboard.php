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
    <h1>Panel użytkownika</h1>

    <?php if (!empty($_SESSION['flash_message'])): ?>
    <div class="flash-message-success">
        <?= htmlspecialchars($_SESSION['flash_message']) ?>
    </div>
    <?php unset($_SESSION['flash_message']); ?>
<?php endif; ?>

    <div class="dashboard-actions">
       <a href="flashcards/create.php" class="btn primary">Stwórz fiszki</a>
        <a href="flashcards/list.php" class="btn secondary">Fiszki</a>
        <a href="flashcards/match.php" class="btn secondary">Dopasowanie</a>

    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
