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
    <h1 style="text-align: center;">Utwórz nowy zestaw fiszek</h1>
        <label>
            Nazwa zestawu:
            <input type="text" name="folder_name" required>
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

        <label>
            Obraz ze słówkami:
            <input type="file" name="image" accept="image/*" required>
        </label>

        <label>
        <button type="submit" class="btn primary">
            Utwórz fiszki
        </button>
        <a href="../dashboard.php" class="btn secondary">Wróć</a>
        </label>
    </form>
    
</main>
    
<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>