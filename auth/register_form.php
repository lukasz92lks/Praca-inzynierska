<form action="auth/register.php" method="post" class="form-box">
    <?= csrfField() ?>
    <h2>Rejestracja</h2>

    <?php renderFlash(); ?>

    <label for="email">Adres e-mail</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Hasło</label>
    <input type="password" name="password" id="password" minlength="8" required><br><br>

    <button type="submit" class="btn primary">Zarejestruj się</button>
</form>
