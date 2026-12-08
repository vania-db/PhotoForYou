<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'domain' => '',
        'secure' => false, // Mettre true lorsque le site utilise HTTPS.
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
}

require_once __DIR__ . '/../classes/User.class.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function currentUser(): User
{
    if (isset($_SESSION['user']['username'], $_SESSION['user']['role'])) {
        try {
            return new User((string) $_SESSION['user']['username'], (string) $_SESSION['user']['role']);
        } catch (InvalidArgumentException $exception) {
            unset($_SESSION['user']);
        }
    }
    return new User('Visiteur', User::ROLE_VISITEUR);
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
