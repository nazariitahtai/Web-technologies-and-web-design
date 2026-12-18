<?php

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const FUEL_TYPES    = ['Бензин', 'Дизель', 'Гібрид', 'Електро'];
const TRANSMISSIONS = ['Механічна', 'Автоматична'];
const DRIVES        = ['Передній', 'Задній', 'Повний'];

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void
{
    if (!isset($_POST['csrf']) || !hash_equals(csrf_token(), $_POST['csrf'])) {
        http_response_code(400);
        exit('Недійсний запит. Оновіть сторінку та спробуйте ще раз.');
    }
}

function format_price($price): string
{
    return number_format((float)$price, 0, ',', ' ') . ' $';
}

function car_image(?string $image): string
{
    if ($image && is_file(UPLOAD_DIR . $image)) {
        return BASE_URL . 'images/cars/' . rawurlencode($image);
    }
    return BASE_URL . 'images/cars/no-photo.jpg';
}

function get_categories(): array
{
    return db()->query('SELECT id, name FROM categories ORDER BY id')->fetchAll();
}

function upload_car_image(array $file, ?string &$error): ?string
{
    $error = null;
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Помилка завантаження файлу.';
        return null;
    }
    if ($file['size'] > MAX_IMAGE_SIZE) {
        $error = 'Розмір фотографії не повинен перевищувати 3 МБ.';
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || @getimagesize($file['tmp_name']) === false) {
        $error = 'Дозволено завантажувати лише зображення JPG, PNG або WEBP.';
        return null;
    }

    $name = 'car_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
        $error = 'Не вдалося зберегти файл на сервері.';
        return null;
    }
    return $name;
}
