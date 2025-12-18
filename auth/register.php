<?php
session_start();

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    die('Nieprawidłowe dane rejestracji.');
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare(
        'INSERT INTO users (email, password_hash) VALUES (:email, :password)'
    );

    $stmt->execute([
        'email' => $email,
        'password' => $passwordHash
    ]);

    $_SESSION['user_id'] = $pdo->lastInsertId();
    header('Location: ../dashboard.php');
    exit;

} catch (PDOException $e) {

    if ($e->getCode() == 23000) {
        die('Konto z tym adresem e-mail już istnieje.');
    }

    die('Błąd rejestracji.');
}