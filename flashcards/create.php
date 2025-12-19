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
    <h1>Stwórz nowy zestaw fiszek</h1>

    <form action="../api/upload.php" method="post" enctype="multipart/form-data" class="form">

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

        <button type="submit" class="btn primary">
            Utwórz fiszki
        </button>

    </form>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>