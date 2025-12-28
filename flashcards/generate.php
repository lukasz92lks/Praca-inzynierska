<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$userId = $_SESSION['user_id'];

/* =========================
   OBSŁUGA FORMULARZA
========================= */

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $folderName   = trim($_POST['folder_name'] ?? '');
    $language     = $_POST['language'] ?? 'eng';
    $topic        = trim($_POST['topic'] ?? '');
    $amount       = (int)($_POST['amount'] ?? 10);

    // --- WALIDACJA ---
    if ($topic === '') {
        $error = 'Podaj temat zestawu.';
    } elseif ($amount < 5 || $amount > 30) {
        $error = 'Liczba fiszek musi być w zakresie 5–30.';
    }

    if (!$error) {


        // ⛔ TU PÓŹNIEJ PODMIENISZ NA API AI
        $generatedPairs = [
            ['front' => 'mountain', 'back' => 'góra'],
            ['front' => 'river', 'back' => 'rzeka'],
            ['front' => 'forest', 'back' => 'las'],
            ['front' => 'lake', 'back' => 'jezioro'],
            ['front' => 'path', 'back' => 'ścieżka'],
        ];

        // skrócenie / wydłużenie do żądanej liczby
        $generatedPairs = array_slice($generatedPairs, 0, $amount);

        /* =========================
           ZAPIS DO BAZY
        ========================= */

        try {
            $pdo->beginTransaction();

            // folder
            $stmt = $pdo->prepare("
                INSERT INTO folders (user_id, name, language)
                VALUES (:user, :name, :lang)
            ");
            $stmt->execute([
                ':user' => $userId,
                ':name' => $folderName ?: 'Zestaw: ' . ucfirst($topic),
                ':lang' => $language
            ]);

            $folderId = $pdo->lastInsertId();

            // fiszki
            $stmt = $pdo->prepare("
                INSERT INTO flashcards (folder_id, word_front, word_back)
                VALUES (:folder, :front, :back)
            ");

            foreach ($generatedPairs as $pair) {
                $stmt->execute([
                    ':folder' => $folderId,
                    ':front'  => $pair['front'],
                    ':back'   => $pair['back'],
                ]);
            }

            $pdo->commit();

            $_SESSION['flash_message'] = 'Zestaw został wygenerowany.';
            header('Location: list.php');
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Błąd zapisu zestawu.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Generator słówek</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="container">

    <h1>Generator słówek</h1>
    <p>Wygeneruj zestaw fiszek na wybrany temat.</p>

    <?php if ($error): ?>
        <div class="flash-message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-box">

        <label>
            Nazwa zestawu (opcjonalnie)
            <input type="text" name="folder_name" placeholder="Np. Podróże – angielski">
        </label>

        <label>
            Język
            <select name="language">
                <option value="eng">Angielski</option>
                <option value="deu">Niemiecki</option>
                <option value="spa">Hiszpański</option>
                <option value="fra">Francuski</option>
            </select>
        </label>

        <label>
            Tematyka
            <input type="text" name="topic" placeholder="Np. podróże, jedzenie, sport" required>
        </label>

        <label>
            Liczba fiszek
            <select name="amount">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="15">15</option>
                <option value="20">20</option>
            </select>
        </label>

        <button type="submit" class="btn primary">
            Wygeneruj zestaw
        </button>

    </form>

    <a href="dashboard.php" class="btn secondary">Wróć</a>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
