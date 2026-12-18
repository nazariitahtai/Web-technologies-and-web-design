<?php
require_once __DIR__ . '/includes/functions.php';

$uploaded = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    [$ok, $result] = uploadImage($_FILES['image'], 'test');
    if ($ok) {
        $uploaded = $result;
        setFlash('ok', 'Зображення успішно завантажене!');
    } else {
        setFlash('error', $result);
    }
    $_SESSION['uploaded'] = $uploaded;
    redirect('upload.php');
}

$uploaded = $_SESSION['uploaded'] ?? null;
unset($_SESSION['uploaded']);

$pageTitle = 'Завантаження файлу';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Завантаження зображення на сервер</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_IMAGE_SIZE ?>">
        <label for="image">Оберіть зображення (до 5 Мбайт)</label>
        <input type="file" name="image" id="image" accept="image/*" required>
        <button type="submit" class="btn" name="add">Додати</button>
        <button type="reset" class="btn light">Очистити</button>
    </form>

    <?php if ($uploaded): ?>
        <p>Ім'я файлу на сервері: <strong><?= e($uploaded) ?></strong></p>
        <img class="preview" src="<?= e(UPLOAD_URL . $uploaded) ?>" alt="Завантажене зображення">
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
