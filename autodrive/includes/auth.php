<?php

require_once __DIR__ . '/functions.php';

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return is_logged_in() && current_user()['role'] === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('Перегляд каталогу доступний лише зареєстрованим користувачам. Увійдіть або зареєструйтесь.', 'error');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        flash('Доступ до панелі адміністратора заборонено.', 'error');
        redirect('catalog.php');
    }
}

function login_user(string $login, string $password): bool
{
    $stmt = db()->prepare('SELECT id, login, full_name, password, role FROM users WHERE login = ? OR email = ?');
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    unset($user['password']);
    $_SESSION['user'] = $user;
    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    session_destroy();
}
