<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$selectedLang = $_GET['lang'] ?? null;
$search = $_GET['q'] ?? null;


$langNames = [
    'eng' => 'Angielski',
    'deu' => 'Niemiecki',
    'spa' => 'Hiszpański',
    'fra' => 'Francuski'
];


$sql = "
    SELECT 
        f.id,
        f.name,
        f.language,
        f.created_at,

        COUNT(fc.id) AS flashcard_count,
        SUM(CASE WHEN fc.level >= 2 THEN 1 ELSE 0 END) AS known_cards,

        fs.last_percentage,
        fs.best_percentage,
        fs.sessions_count

    FROM folders f
    LEFT JOIN flashcards fc 
        ON fc.folder_id = f.id

    LEFT JOIN flashcard_stats fs
        ON fs.folder_id = f.id
        AND fs.user_id = :stats_user_id

    WHERE f.user_id = :folders_user_id
";


$params = [
    ':stats_user_id'   => $_SESSION['user_id'],
    ':folders_user_id' => $_SESSION['user_id']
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
    <?php renderFlash(); ?>
<?php if (isset($_GET['deleted'])): ?>
    <div class="alert success" id="close-alert">
        Zestaw fiszek został usunięty ✔
    </div>
<?php endif; ?>

<div class="lang-select">
    <a href="list.php"
       class="lang-btn <?= !$selectedLang ? 'active' : '' ?>">
        Wszystkie
    </a>

    <?php foreach ($langNames as $code => $name): ?>
        <a href="list.php?lang=<?= $code ?>"
           class="lang-btn <?= $selectedLang === $code ? 'active' : '' ?>">

            <img
                src="../assets/icons/<?= $code ?>.svg"
                alt="<?= $name ?>"
                class="flag"
            >

            <?= $name ?>
        </a>
    <?php endforeach; ?>
</div>

    <form method="get" class="filter-form">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input
                type="text"
                name="q"
                placeholder="Szukaj zestawu..."
                value="<?= htmlspecialchars($search ?? '') ?>"
            >

            <?php if ($selectedLang): ?>
                <input type="hidden" name="lang" value="<?= htmlspecialchars($selectedLang) ?>">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn secondary search-btn">Szukaj</button>
    </form>

    


    <?php if (empty($folders)): ?>
        <p>Nie masz jeszcze żadnych zestawów fiszek.</p>
    <?php else: ?>

        <div class="folder-list">
            <?php foreach ($folders as $folder): 
                $known = (int)($folder['known_cards'] ?? 0);
                $total = (int)($folder['flashcard_count'] ?? 0);
                $progress = $total > 0 ? round(($known / $total) * 100) : 0;
            ?>
        <div class="folder-card">
        
        <h3><?= htmlspecialchars($folder['name']) ?></h3>
         <a href="edit.php?folder=<?= $folder['id'] ?>" class="settingsButton" title="Edytuj zestaw">
            <img src="../assets/icons/settings.svg" alt="Edytuj" width="20" height="20">
        </a>

        <div class="folder-meta">
            <span class="folder-lang">
            <img
                src="../assets/icons/<?= htmlspecialchars($folder['language']) ?>.svg"
                alt="<?= htmlspecialchars($folder['language']) ?>"
                class="flag small"
            >
            <?= $langNames[$folder['language']] ?? strtoupper($folder['language']) ?>
            </span>
            
            <span>Łącznie: <?= $folder['flashcard_count'] ?></span>

        </div>

        <div class="folder-stats">
            <span>
                Ostatni:
                <strong><?= $folder['last_percentage'] !== null ? $folder['last_percentage'].'%' : '—' ?></strong>
            </span>

            <span>
                Najlepszy:
                <strong><?= $folder['best_percentage'] !== null ? $folder['best_percentage'].'%' : '—' ?></strong>
            </span>

            <span>
                Sesje:
                <strong><?= $folder['sessions_count'] ?? 0 ?></strong>
            </span>

            <span>
                Opanowane:
                <strong><?= $known ?> / <?= $total ?></strong>
            </span>
        </div>
            <span>
            Postęp:
            <div class="progress-bar">
            <div class="progress-fill" style="width: <?= $progress ?>%"></div>
            </div>
            </span>
        
        
        <div class="study-buttons">
            <a href="study.php?folder=<?= $folder['id'] ?>"
            class="btn primary full">
                Nauka wszystkich
            </a>

            <a href="study.php?folder=<?= $folder['id'] ?>&mode=weak"
            class="btn secondary full">
                Nauka nieopanowanych
            </a>

            <a href="match.php?folder=<?= $folder['id'] ?>"
            class="btn secondary full">
                Tryb dopasowania
            </a>
        </div>
       

        <form method="post"
            action="delete_folder.php"
            class="delete-form"
            onsubmit="return confirm('Czy na pewno chcesz usunąć ten zestaw?')">
            <?= csrfField() ?>
            <input type="hidden" name="folder_id" value="<?= $folder['id'] ?>">
            <button type="submit" class="btn danger">
                Usuń zestaw
            </button>
        </form>
        </div>
        <?php endforeach; ?>
        </div>

    <?php endif; ?>

</main>
    <div class="back-button">
    <a href="../dashboard.php" class="btn secondary">Wróć</a>
    </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
