<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$folderId = (int)($_POST['folder_id'] ?? 0);
$userId   = $_SESSION['user_id'];

if (!$folderId) {
    header('Location: list.php');
    exit;
}

// bezpieczeństwo: usuwamy TYLKO folder należący do użytkownika
$stmt = $pdo->prepare("
    DELETE FROM folders
    WHERE id = :id AND user_id = :user
");
$stmt->execute([
    ':id'   => $folderId,
    ':user'=> $userId
]);

header('Location: list.php?deleted=1');
exit;
