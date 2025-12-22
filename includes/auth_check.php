<?php
if (session_status() === PHP_SESSION_NONE) { //sesje włączone ale nieaktywne
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}