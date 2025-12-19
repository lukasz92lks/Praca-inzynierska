<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$selectedLang = $_GET['lang'] ?? null;
$search = $_GET['q'] ?? null;


$langNames = [
    'eng' => 'Angielski',
    'deu' => 'Niemiecki',
    'spa' => 'Hiszpański',
    'fra' => 'Francuski',
    'pol' => 'Polski'
];


$sql = "
    SELECT 
        f.id,
        f.name,
        f.language,
        f.created_at,
        COUNT(fc.id) AS flashcard_count
    FROM folders f
    LEFT JOIN flashcards fc ON fc.folder_id = f.id
    WHERE f.user_id = :user_id
";

$params = [
    ':user_id' => $_SESSION['user_id']
];

if ($selectedLang) {
    $sql .= " AND f.language = :language";
    $params[':language'] = $selectedLang;
}

if ($search) {
    $sql .= " AND f.name LIKE :search";
    $params[':search'] = '%' . $search . '%';
}

$sql .= " GROUP BY f.id ORDER BY f.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$folders = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Twoje zestawy fiszek</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="flashcards-container">

    <h1>Twoje zestawy fiszek</h1>
<div class="lang-select">
    <a href="list.php" class="lang-btn <?= !$selectedLang ? 'active' : '' ?>">
        Wszystkie
    </a>

    <?php foreach ($langNames as $code => $name): ?>
        <a href="list.php?lang=<?= $code ?>"
           class="lang-btn <?= $selectedLang === $code ? 'active' : '' ?>">
            <?= $name ?>
        </a>
    <?php endforeach; ?>
</div>

    <form method="get" class="filter-form">
    <input
        type="text"
        name="q"
        placeholder="Szukaj zestawu..."
        value="<?= htmlspecialchars($search ?? '') ?>"
    >

    <?php if ($selectedLang): ?>
        <input type="hidden" name="lang" value="<?= htmlspecialchars($selectedLang) ?>">
    <?php endif; ?>

        <button type="submit" class="btn secondary">Szukaj</button>
    </form>


    <?php if (empty($folders)): ?>
        <p>Nie masz jeszcze żadnych zestawów fiszek.</p>
    <?php else: ?>

        <div class="folder-list">
            <?php foreach ($folders as $folder): ?>
                <div class="folder-card">
                    <h3><?= htmlspecialchars($folder['name']) ?></h3>

                    <div class="folder-meta">
                        <span>
                        Język:
                        <?= $langNames[$folder['language']] ?? strtoupper($folder['language']) ?>
                        </span>
                        <span>Fiszki: <?= $folder['flashcard_count'] ?></span>
                    </div>

                    <a href="study.php?folder=<?= $folder['id'] ?>" class="btn primary">
                        Ucz się
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
