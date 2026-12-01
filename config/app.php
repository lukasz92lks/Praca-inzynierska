<?php

// Adres bazowy aplikacji, np. '/Praca-inzynierska' albo '' (katalog główny serwera).
// Wyliczany automatycznie, więc projekt działa w dowolnym podfolderze htdocs.
if (!defined('BASE_URL')) {
    $appRoot    = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $scriptFile = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));

    // ścieżka uruchomionego pliku względem projektu, np. '/flashcards/list.php'
    $scriptPath = substr($scriptFile, strlen($appRoot));

    define('BASE_URL', substr($_SERVER['SCRIPT_NAME'], 0, -strlen($scriptPath)));
}
