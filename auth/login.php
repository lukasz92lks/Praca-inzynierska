<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

verifyCsrf();

$email = postString('email');
$password = $_POST['password'] ?? '';

if ($email === '' || !is_string($password) || $password === '') {
    redirectWithError('/index.php?action=login', 'Podaj e-mail i hasło.');
}

$stmt = $pdo->prepare(
    'SELECT id, password_hash FROM users WHERE email = :email LIMIT 1'
);
$stmt->execute(['email' => $email]);

$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    loginUser((int)$user['id']);
    $_SESSION['flash_message'] = 'Zalogowano pomyślnie.';
    redirect('/dashboard.php');
}

redirectWithError('/index.php?action=login', 'Błędny e-mail lub hasło.');
