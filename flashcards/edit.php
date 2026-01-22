<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$folderId = (int)($_GET['folder'] ?? 0);
if (!$folderId) die('Brak zestawu');

// sprawdź czy zestaw należy do usera
$stmt = $pdo->prepare("SELECT * FROM folders WHERE id = :id AND user_id = :user");
$stmt->execute([
    ':id' => $folderId,
    ':user' => $_SESSION['user_id']
]);
$folder = $stmt->fetch();

if (!$folder) die('Brak dostępu');

// pobierz fiszki
$stmt = $pdo->prepare("SELECT * FROM flashcards WHERE folder_id = :folder");
$stmt->execute([':folder' => $folderId]);
$cards = $stmt->fetchAll();

// zapis zmian
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['cards'] as $id => $card) {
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
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="edit-container">
    <h1>Edytuj zestaw: <?= htmlspecialchars($folder['name']) ?></h1>

    <form method="post" class="form-box">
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

<?php include __DIR__ . '/../includes/footer.php'; ?>
