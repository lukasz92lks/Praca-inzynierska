<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<form action="auth/login.php" method="post" class="form-box">
    <h2>Logowanie</h2>

    <?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-error">
        <?= $_SESSION['flash_error'] ?>
    </div>
    <?php 
    unset($_SESSION['flash_error']);
    endif;
    ?>

    <?php if (!empty($_SESSION['flash_message'])): ?>
    <div class="alert alert-success">
        <?= $_SESSION['flash_message'] ?>
    </div>
    <?php 
    unset($_SESSION['flash_message']);
    endif; 
    ?>
    

    <label for="email">Adres e-mail</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Hasło</label>
    <input type="password" name="password" id="password" required>
    <br><br>

    <button type="submit" class="btn primary">Zaloguj się</button>
</form>