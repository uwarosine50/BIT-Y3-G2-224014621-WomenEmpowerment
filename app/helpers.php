<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    if (
        empty($_POST['csrf_token']) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {
        http_response_code(403);
        exit("Invalid CSRF token.");
    }
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function login_required(): void
{
    if (!is_logged_in()) {
        header("Location: index.php?page=login");
        exit;
    }
}

function admin_required(): void
{
    login_required();

    if (
        !isset($_SESSION['user']['role']) ||
        $_SESSION['user']['role'] !== 'admin'
    ) {
        http_response_code(403);
        exit("Access denied.");
    }
}

function redirect(string $page): void
{
    $parts = explode('&', $page, 2);

    $url = 'index.php?page=' . rawurlencode($parts[0]);

    if (isset($parts[1])) {
        $url .= '&' . $parts[1];
    }

    header("Location: " . $url);
    exit;
}

function flash(
    string $type,
    ?string $message = null
): ?string {
    if ($message !== null) {
        $_SESSION['flash'][$type] = $message;
        return null;
    }

    $value =
        $_SESSION['flash'][$type] ?? null;

    unset($_SESSION['flash'][$type]);

    return $value;
}