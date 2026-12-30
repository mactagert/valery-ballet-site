<?php
session_start();
require_once '../config.php';
requireAdmin();

$pdo = getDb();

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_image') {
        if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/gallery/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $fileName = uniqid('gallery_', true) . '_' . basename($_FILES['gallery_image']['name']);
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $uploadPath)) {
                $stmt = $pdo->prepare("INSERT INTO carousel_images (image_url, alt_text, alt_text_en, position, is_active) VALUES (?, ?, ?, ?, 1)");
                $stmt->execute([
                    'assets/gallery/' . $fileName,
                    $_POST['alt_ru'] ?? 'Изображение галереи',
                    $_POST['alt_en'] ?? 'Gallery image',
                    $_POST['pos'] ?? 0
                ]);
                $message = 'Изображение загружено';
            } else {
                $message = 'Ошибка загрузки изображения';
                $messageType = 'error';
            }
        } else {
            $message = 'Выберите изображение для загрузки';
            $messageType = 'error';
        }
    }

    if ($action === 'delete_image' && isset($_POST['id'])) {
        // Get image path before deleting
        $stmt = $pdo->query("SELECT image_url FROM carousel_images WHERE id=" . (int)$_POST['id']);
        $img = $stmt->fetch();
        if ($img && file_exists('../' . $img['image_url'])) {
            unlink('../' . $img['image_url']);
        }
        $pdo->prepare("DELETE FROM carousel_images WHERE id=?")->execute([$_POST['id']]);
        $message = 'Изображение удалено';
    }

    if ($action === 'update_image' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE carousel_images SET alt_text=?, alt_text_en=?, position=?, is_active=? WHERE id=?");
        $stmt->execute([
            $_POST['alt_ru'],
            $_POST['alt_en'],
            $_POST['pos'],
            $_POST['is_active'] ?? 0,
            $_POST['id']
        ]);
        $message = 'Изображение обновлено';
    }

    if ($action === 'reorder_images' && isset($_POST['order'])) {
        $order = json_decode($_POST['order'], true);
        foreach ($order as $index => $id) {
            $pdo->prepare("UPDATE carousel_images SET position=? WHERE id=?")->execute([$index, $id]);
        }
        $message = 'Порядок изображений обновлен';
    }
}

$carousel = $pdo->query("SELECT * FROM carousel_images ORDER BY position ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Редактирование галереи | Valery ballet</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/svg+xml" href="../assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
  .admin-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 24px;
  }

  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
  }

  .page-header h1 {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
    color: #0f172a;
  }

  .page-subtitle {
    font-size: 15px;
    color: #64748b;
    margin: 0 0 24px 0;
  }

  .form-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 32px;
    margin-bottom: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  }

  .form-section {
    margin-bottom: 32px;
  }

  .form-section:last-child {
    margin-bottom: 0;
  }

  .section-label {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 16px 0;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .section-label svg {
    width: 20px;
    height: 20px;
    color: #2e5dcf;
  }

  .upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 32px;
    text-align: center;
    background: #f8fafc;
    cursor: pointer;
    transition: 0.2s;
    margin-bottom: 16px;
  }

  .upload-area:hover {
    border-color: #2e5dcf;
    background: rgba(46, 93, 207, 0.05);
  }

  .upload-area input[type="file"] {
    display: none;
  }

  .upload-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(46, 93, 207, 0.1);
    color: #2e5dcf;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 12px;
  }

  .upload-text {
    font-size: 16px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 8px;
  }

  .upload-hint {
    font-size: 13px;
    color: #64748b;
  }

  .gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
  }

  .gallery-item {
    position: relative;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
  }

  .gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .gallery-item-actions {
    position: absolute;
    top: 8px;
    right: 8px;
    display: flex;
    gap: 4px;
    opacity: 0;
    transition: 0.2s;
  }

  .gallery-item:hover .gallery-item-actions {
    opacity: 1;
  }

  .gallery-item-btn {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    border: none;
    background: rgba(255, 255, 255, 0.9);
    color: #0f172a;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  .gallery-item-btn:hover {
    background: #2e5dcf;
    color: #ffffff;
  }

  .gallery-item-info {
    padding: 12px;
    font-size: 12px;
    color: #64748b;
  }

  .toggle-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
  }

  .toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }

  .toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.4s;
    border-radius: 24px;
  }

  .toggle-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
    border-radius: 50%;
  }

  input:checked + .toggle-slider {
    background-color: #2e5dcf;
  }

  input:checked + .toggle-slider:before {
    transform: translateX(20px);
  }

  .alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 500;
  }

  .alert.success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
  }

  .alert.error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
  }

  .empty-gallery {
    text-align: center;
    padding: 48px 24px;
    color: #64748b;
  }

  .empty-gallery svg {
    width: 64px;
    height: 64px;
    margin-bottom: 16px;
    opacity: 0.3;
  }

  .empty-gallery h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 8px 0;
    color: #0f172a;
  }
</style>
</head>
<body>

<div class="admin-page">
  <?php if ($message): ?>
    <div class="alert <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1>Фотогалерея</h1>
      <p class="page-subtitle">Загружайте и управляйте изображениями для карусели на сайте</p>
    </div>
    <a href="dashboard.php" style="text-decoration: none; color: #64748b; font-size: 14px;">← Назад к обзору</a>
  </div>

  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add_image">
    <input type="hidden" name="pos" value="<?php echo count($carousel); ?>">

    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Загрузить новое изображение
      </h2>

      <div class="upload-area">
        <input type="file" name="gallery_image" accept="image/*">
        <div class="upload-icon">📷</div>
        <div class="upload-text">Выберите изображение для загрузки</div>
        <div class="upload-hint">Поддерживаются форматы: JPG, PNG, WEBP. Рекомендуемый размер: 1200x800 или больше</div>
      </div>

      <div class="bilingual-fields" style="margin-top: 16px;">
        <div class="input-wrapper">
          <label class="field-label">
            Описание
            <span class="lang-badge lang-ru">RU</span>
          </label>
          <input type="text" name="alt_ru" placeholder="Описание изображения на русском">
        </div>
        <div class="input-wrapper">
          <label class="field-label">
            Описание
            <span class="lang-badge lang-en">EN</span>
          </label>
          <input type="text" name="alt_en" placeholder="Image description in English">
        </div>
      </div>

      <div class="input-wrapper">
        <label class="field-label">Позиция (порядок отображения)</label>
        <input type="number" name="pos" value="0" min="0">
      </div>

      <button type="submit" class="btn-save">Загрузить изображение</button>
    </div>
  </form>

  <?php if (!empty($carousel)): ?>
    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Существующие изображения (<?php echo count($carousel); ?>)
      </h2>

      <div class="gallery-grid">
        <?php foreach ($carousel as $img): ?>
          <form method="POST" style="margin: 0;" class="gallery-item">
            <input type="hidden" name="action" value="update_image">
            <input type="hidden" name="id" value="<?php echo $img['id']; ?>">
            <input type="hidden" name="pos" value="<?php echo $img['position']; ?>">

            <img src="<?php echo htmlspecialchars($img['image_url']); ?>" alt="<?php echo htmlspecialchars($img['alt_text']); ?>">

            <div class="gallery-item-actions">
              <button type="button" class="gallery-item-btn" title="Удалить" onclick="if(confirm('Удалить это изображение?')){ this.form.action.value='delete_image'; this.form.submit(); }">🗑️</button>
            </div>

            <div class="gallery-item-info">
              <div style="font-size: 11px; font-weight: 600; color: #0f172a;">
                <?php echo htmlspecialchars($img['alt_text']); ?>
              </div>
              <div style="font-size: 10px; color: #94a3b8;">
                Позиция: <?php echo $img['position'] + 1; ?>
              </div>
            </div>

            <div style="padding: 8px; border-top: 1px solid #e2e8f0;">
              <label class="toggle-switch">
                <input type="checkbox" name="is_active" <?php echo $img['is_active'] ? 'checked' : ''; ?> onchange="this.form.submit()">
                <span class="toggle-slider"></span>
              </label>
              <span style="font-size: 11px; color: #64748b; margin-left: 8px;">
                <?php echo $img['is_active'] ? 'Показывается' : 'Скрыто'; ?>
              </span>
            </div>
          </form>
        <?php endforeach; ?>
      </div>
    </div>
  <?php else: ?>
    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Нет изображений в галерее
      </h2>
      <div class="empty-gallery">
        <svg viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2" opacity="0.3"/></svg>
        <h3>Еще нет изображений</h3>
        <p>Загрузите первые фотографии для карусели на главной странице</p>
      </div>
    </div>
  <?php endif; ?>
</div>

</body>
</html>