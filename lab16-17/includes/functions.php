<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $text): void
{
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

function takeFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function getRandomFileName(string $prefix = 'img'): string
{
    do {
        $name = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3));
        $exists = glob(UPLOAD_DIR . $name . '.*');
    } while (!empty($exists));

    return $name;
}

function uploadImage(array $file, string $prefix = 'goods'): array
{
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE   => 'Розмір файлу перевищив значення upload_max_filesize в конфігурації PHP.',
        UPLOAD_ERR_FORM_SIZE  => 'Розмір завантажуваного файлу перевищив значення MAX_FILE_SIZE в HTML-формі.',
        UPLOAD_ERR_PARTIAL    => 'Завантажуваний файл було отримано лише частково.',
        UPLOAD_ERR_NO_FILE    => 'Файл не був завантажений.',
        UPLOAD_ERR_NO_TMP_DIR => 'Відсутня тимчасова папка.',
        UPLOAD_ERR_CANT_WRITE => 'Не вдалося записати файл на диск.',
        UPLOAD_ERR_EXTENSION  => 'PHP-розширення зупинило завантаження файлу.',
    ];

    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    $tmp = $file['tmp_name'] ?? '';

    if ($code !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
        return [false, $errorMessages[$code] ?? 'При завантаженні файлу виникла невідома помилка.'];
    }

    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = (string)finfo_file($fi, $tmp);
    finfo_close($fi);

    if (strpos($mime, 'image') !== 0) {
        return [false, 'Можна завантажувати лише зображення.'];
    }

    $info = getimagesize($tmp);
    if ($info === false) {
        return [false, 'Файл не є коректним зображенням.'];
    }

    if (filesize($tmp) > MAX_IMAGE_SIZE) {
        return [false, 'Розмір зображення не повинен перевищувати 5 Мбайт.'];
    }

    $extension = str_replace('jpeg', 'jpg', image_type_to_extension($info[2], false));
    $name = getRandomFileName($prefix) . '.' . $extension;

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }

    if (!move_uploaded_file($tmp, UPLOAD_DIR . $name)) {
        return [false, 'Помилка запису на диск.'];
    }

    return [true, $name];
}

function deleteImage(?string $name): void
{
    if ($name && basename($name) === $name && is_file(UPLOAD_DIR . $name)) {
        unlink(UPLOAD_DIR . $name);
    }
}

function printResult(mysqli_result $result): void
{
    $headerPrinted = false;
    echo '<table class="data">';
    while ($row = $result->fetch_assoc()) {
        if (!$headerPrinted) {
            echo '<tr>';
            foreach (array_keys($row) as $column) {
                echo '<th>' . e($column) . '</th>';
            }
            echo '</tr>';
            $headerPrinted = true;
        }
        echo '<tr>';
        foreach ($row as $value) {
            $text = (string)$value;
            if (mb_strlen($text) > 60) {
                $text = mb_substr($text, 0, 60) . '...';
            }
            echo '<td>' . e($text) . '</td>';
        }
        echo '</tr>';
    }
    if (!$headerPrinted) {
        echo '<tr><td>Таблиця порожня</td></tr>';
    }
    echo '</table>';
}

function printTable(mysqli $db, string $table): void
{
    $allowed = ['categories', 'goods'];
    if (!in_array($table, $allowed, true)) {
        return;
    }
    printResult($db->query('SELECT * FROM `' . $table . '`'));
}
