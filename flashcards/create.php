<?php
require_once __DIR__ . '/../includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Tworzenie fiszek</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="container">
    

<form action="../api/upload.php" method="post" enctype="multipart/form-data" class="form-box">
    <?= csrfField() ?>

    <h1 style="text-align: center;">Utwórz nowy zestaw fiszek</h1>

    <?php renderFlash(); ?>

    <label>
        Nazwa zestawu:
        <input type="text" name="folder_name" maxlength="255" placeholder="Np. Podróże – angielski" required>
    </label>

    <label>
        Język:
        <select name="language" required>
            <option value="eng">Angielski</option>
            <option value="deu">Niemiecki</option>
            <option value="spa">Hiszpański</option>
            <option value="fra">Francuski</option>
        </select>
    </label>

    <div class="file-upload">
    <label for="image" class="file-label">
        📷 Wybierz obraz
    </label>
    <span class="file-name" id="fileName">Nie wybrano pliku</span>

    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" hidden required>
    </div>

    <label>
        <button type="submit" class="btn primary">
            Utwórz fiszki
        </button>
    </label>

    <label>
        <a href="../dashboard.php" class="btn secondary">Wróć</a>
    </label>
</form>
    
</main>
    
<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>