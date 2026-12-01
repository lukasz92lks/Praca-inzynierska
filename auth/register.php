<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

const REGISTER_PAGE = '/index.php?action=register';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

verifyCsrf();

$email = postString('email');
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    redirectWithError(REGISTER_PAGE, 'Podaj poprawny adres e-mail.');
}

if (!is_string($password) || mb_strlen($password) < 8) {
    redirectWithError(REGISTER_PAGE, 'Hasło musi mieć co najmniej 8 znaków.');
}

// bcrypt uwzględnia tylko pierwsze 72 bajty hasła
if (strlen($password) > 72) {
    redirectWithError(REGISTER_PAGE, 'Hasło jest za długie (maksymalnie 72 bajty).');
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO users (email, password_hash) VALUES (:email, :password)'
    );

    $stmt->execute([
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        redirectWithError(REGISTER_PAGE, 'Konto z tym adresem e-mail już istnieje.');
    }

    error_log('Rejestracja: ' . $e->getMessage());
    redirectWithError(REGISTER_PAGE, 'Nie udało się utworzyć konta. Spróbuj ponownie.');
}

loginUser((int)$pdo->lastInsertId());
$_SESSION['flash_message'] = 'Konto zostało utworzone.';
redirect('/dashboard.php');
