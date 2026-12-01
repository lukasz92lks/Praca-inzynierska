<?php

// Wspólne funkcje: sesja, komunikaty, CSRF, odczyt formularzy i dostęp do zestawów.

require_once __DIR__ . '/../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

/** Przekierowuje na stronę aplikacji, np. redirect('/dashboard.php'). */
function redirect(string $path): never
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** Zapisuje komunikat o błędzie i przekierowuje na podaną stronę. */
function redirectWithError(string $path, string $message): never
{
    $_SESSION['flash_error'] = $message;
    redirect($path);
}

/** Wyświetla zapisane komunikaty (tylko raz). */
function renderFlash(): void
{
    foreach (['flash_error' => 'error', 'flash_message' => 'success'] as $key => $class) {
        if (!empty($_SESSION[$key])) {
            echo '<div class="alert ' . $class . '">'
                . htmlspecialchars($_SESSION[$key])
                . '</div>';
            unset($_SESSION[$key]);
        }
    }
}

/** Pole tekstowe z formularza. Zwraca '' dla tablic i niepoprawnego UTF-8. */
function postString(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
}

/** Ukryte pole z tokenem CSRF do wstawienia w formularzu POST. */
function csrfField(): string
{
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

/** Przerywa żądanie, jeśli token CSRF jest niepoprawny. */
function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token)
        || empty($_SESSION['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Formularz wygasł. Wróć do poprzedniej strony, odśwież ją i spróbuj ponownie.');
    }
}

/**
 * Loguje użytkownika w nowej sesji. Zmiana ID sesji chroni przed session fixation,
 * a wyczyszczenie danych usuwa pozostałości po poprzednim użytkowniku.
 */
function loginUser(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $userId];
}

/**
 * Zwraca zestaw zalogowanego użytkownika. Cudzy i nieistniejący zestaw dają
 * ten sam komunikat, żeby nie zdradzać, które ID istnieją.
 */
function requireUserFolder(PDO $pdo, int $folderId): array
{
    $stmt = $pdo->prepare('SELECT * FROM folders WHERE id = :id AND user_id = :user');
    $stmt->execute([
        ':id'   => $folderId,
        ':user' => $_SESSION['user_id'],
    ]);

    $folder = $stmt->fetch();

    if (!$folder) {
        redirectWithError('/flashcards/list.php', 'Nie znaleziono zestawu.');
    }

    return $folder;
}
