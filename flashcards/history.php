<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->prepare("
    SELECT
        s.created_at,
        s.total_cards,
        s.known_cards,
        s.percentage,
        s.mode,
        f.name AS folder_name
    FROM flashcard_sessions s
    JOIN folders f ON f.id = s.folder_id
    WHERE s.user_id = :user
    ORDER BY s.created_at DESC
");

$stmt->execute([
    ':user' => $_SESSION['user_id']
]);

$sessions = $stmt->fetchAll();

$pageTitle = 'Historia nauki';
require __DIR__ . '/../includes/header.php';
?>

<main class="flashcards-container">

    <h1>Historia nauki</h1>

    <?php if (empty($sessions)): ?>
        <p>Nie masz jeszcze żadnych zapisanych sesji nauki.</p>
    <?php else: ?>

        <table class="history-table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Zestaw</th>
                    <th>Tryb</th>
                    <th>Wynik</th>
                    <th>Poprawne</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $s): ?>
                <tr>
                    <td data-label="Data"><?= date('d.m.Y H:i', strtotime($s['created_at'])) ?></td>
                    <td data-label="Zestaw"><?= htmlspecialchars($s['folder_name']) ?></td>
                    <td data-label="Tryb"><?= $s['mode'] === 'weak' ? 'Nieopanowane' : 'Wszystkie' ?></td>
                    <td data-label="Wynik"><strong><?= $s['percentage'] ?>%</strong></td>
                    <td data-label="Poprawne"><?= $s['known_cards'] ?> / <?= $s['total_cards'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</main>
<div class="back-button">
    <a href="../dashboard.php" class="btn secondary">Wróć</a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
