<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    die('Nieprawidłowe dane logowania.');
}

$stmt = $pdo->prepare(
    'SELECT id, password_hash FROM users WHERE email = :email LIMIT 1'
);
$stmt->execute(['email' => $email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['flash_message'] = 'Zalogowano pomyślnie.';
    header('Location: ../dashboard.php');
    exit;
}

$_SESSION['flash_error'] = 'Błędny e-mail lub hasło.';
header('Location: ../index.php?action=login');
exit;