<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$folderId = (int)($_GET['folder'] ?? 0);
$folder = requireUserFolder($pdo, $folderId);

// pobierz fiszki
$stmt = $pdo->prepare("SELECT * FROM flashcards WHERE folder_id = :folder");
$stmt->execute([':folder' => $folderId]);
$cards = $stmt->fetchAll();

// zapis zmian
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    foreach ($_POST['cards'] ?? [] as $id => $card) {
        $stmt = $pdo->prepare("
            UPDATE flashcards
            SET word_front = :front, word_back = :back
            WHERE id = :id AND folder_id = :folder
        ");
        $stmt->execute([
            ':front' => trim($card['front']),
            ':back'  => trim($card['back']),
            ':id'    => $id,
            ':folder'=> $folderId
        ]);
    }

    $_SESSION['flash_message'] = 'Zapisano zmiany.';
    header("Location: edit.php?folder=$folderId");
    exit;
}

$pageTitle = 'Edycja zestawu';
require __DIR__ . '/../includes/header.php';
?>

<main class="edit-container">
    <h1>Edytuj zestaw: <?= htmlspecialchars($folder['name']) ?></h1>

    <?php renderFlash(); ?>

    <form method="post" class="form-box">
        <?= csrfField() ?>
        <?php foreach ($cards as $card): ?>
            <div class="edit-row">
                <input type="text" name="cards[<?= $card['id'] ?>][front]"
                       value="<?= htmlspecialchars($card['word_front']) ?>">

                <input type="text" name="cards[<?= $card['id'] ?>][back]"
                       value="<?= htmlspecialchars($card['word_back']) ?>">
            </div>
        <?php endforeach; ?>
        
        <label>
        <button class="btn primary">Zapisz zmiany</button>
        </label>

        <label>
        <a href="list.php" class="btn secondary">Wróć</a>
        </label>
        
    </form>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
