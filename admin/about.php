<?php
session_start();
require_once '../config.php';
requireAdmin();

$pdo = getDb();

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_about') {
        $stmt = $pdo->prepare("INSERT INTO about_cards (title, title_en, description, description_en, image_url, position) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['a_title_ru'] ?? 'Новая карточка',
            $_POST['a_title_en'] ?? 'New card',
            $_POST['a_desc_ru'] ?? '',
            $_POST['a_desc_en'] ?? '',
            $_POST['a_image'] ?? '',
            $_POST['a_pos'] ?? 0
        ]);
        $message = 'Карточка добавлена';
    }

    if ($action === 'update_about') {
        $stmt = $pdo->prepare("UPDATE about_cards SET title=?, title_en=?, description=?, description_en=?, image_url=?, position=? WHERE id=?");
        $stmt->execute([
            $_POST['a_title_ru'],
            $_POST['a_title_en'],
            $_POST['a_desc_ru'],
            $_POST['a_desc_en'],
            $_POST['a_image'] ?? '',
            $_POST['a_pos'],
            $_POST['id']
        ]);
        $message = 'Карточка обновлена';
    }

    if ($action === 'delete_about' && isset($_POST['id'])) {
        $pdo->prepare("DELETE FROM about_cards WHERE id=?")->execute([$_POST['id']]);
        $message = 'Карточка удалена';
    }

    if ($action === 'reorder_about' && isset($_POST['order'])) {
        $order = json_decode($_POST['order'], true);
        foreach ($order as $index => $id) {
            $pdo->prepare("UPDATE about_cards SET position=? WHERE id=?")->execute([$index, $id]);
        }
        $message = 'Порядок карточек обновлен';
    }
}

$about = $pdo->query("SELECT * FROM about_cards ORDER BY position ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Редактирование «Обо мне» | Valery ballet</title>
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

  .card-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 20px;
    align-items: flex-start;
  }

  @media (max-width: 768px) {
    .card-item {
      grid-template-columns: 1fr;
    }
    .admin-page {
      padding: 16px;
    }
    .form-card {
      padding: 20px;
    }
  }

  .card-fields {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .bilingual-fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  @media (max-width: 640px) {
    .bilingual-fields {
      grid-template-columns: 1fr;
    }
  }

  .input-wrapper {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .field-label {
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 4px;
  }

  .input-wrapper input,
  .input-wrapper textarea {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    color: #0f172a;
    font-family: inherit;
    font-size: 14px;
  }

  .input-wrapper input:focus,
  .input-wrapper textarea:focus {
    outline: none;
    border-color: #2e5dcf;
    background: #ffffff;
  }

  .lang-badge {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 3px 8px;
    border-radius: 4px;
  }

  .lang-badge.ru {
    background: rgba(46, 93, 207, 0.1);
    color: #2e5dcf;
  }

  .lang-badge.en {
    background: rgba(96, 165, 250, 0.1);
    color: #2563eb;
  }

  .card-actions {
    display: flex;
    gap: 8px;
    align-items: flex-end;
  }

  .btn-save {
    background: #2e5dcf;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
  }

  .btn-save:hover {
    background: #1d4ed8;
  }

  .btn-delete {
    background: transparent;
    color: #ef4444;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
  }

  .btn-delete:hover {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #dc2626;
  }

  .btn-add-card {
    background: transparent;
    color: #2e5dcf;
    border: 2px dashed #2e5dcf;
    border-radius: 12px;
    padding: 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
    text-align: center;
    width: 100%;
  }

  .btn-add-card:hover {
    background: rgba(46, 93, 207, 0.05);
    border-color: #1d4ed8;
  }

  .image-upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    background: #f8fafc;
    cursor: pointer;
    transition: 0.2s;
  }

  .image-upload-area:hover {
    border-color: #2e5dcf;
    background: rgba(46, 93, 207, 0.05);
  }

  .image-upload-area input[type="file"] {
    display: none;
  }

  .image-preview {
    width: 100%;
    max-width: 150px;
    height: 150px;
    border-radius: 8px;
    overflow: hidden;
    margin: 0 auto 8px auto;
    border: 1px solid #e2e8f0;
    background: #f1f5f9;
  }

  .image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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

  .drag-handle {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    background: #e2e8f0;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: grab;
    font-size: 14px;
  }

  .drag-handle:active {
    cursor: grabbing;
    background: #cbd5e1;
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
      <h1>Редактирование «Обо мне»</h1>
      <p class="page-subtitle">Добавьте, отредактируйте или удалите карточки с информацией о школе балета</p>
    </div>
    <a href="dashboard.php" style="text-decoration: none; color: #64748b; font-size: 14px;">← Назад к обзору</a>
  </div>

  <form method="POST">
    <input type="hidden" name="action" value="add_about">
    <input type="hidden" name="a_pos" value="<?php echo count($about); ?>">

    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M12 6v4m0 0v4m0-4h3m-3 0H9M8 13a1 1 0 11-2 0 1 1 0 012 0zM15 11a1 1 0 11-2 0 1 1 0 012 0z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Добавить новую карточку
      </h2>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <label class="field-label">
            Заголовок
            <span class="lang-badge lang-ru">RU</span>
          </label>
          <input type="text" name="a_title_ru" placeholder="Например: Хореография">
        </div>
        <div class="input-wrapper">
          <label class="field-label">
            Заголовок
            <span class="lang-badge lang-en">EN</span>
          </label>
          <input type="text" name="a_title_en" placeholder="Например: Choreography">
        </div>
      </div>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <label class="field-label">
            Описание
            <span class="lang-badge lang-ru">RU</span>
          </label>
          <textarea name="a_desc_ru" rows="3" placeholder="Напишите описание на русском"></textarea>
        </div>
        <div class="input-wrapper">
          <label class="field-label">
            Описание
            <span class="lang-badge lang-en">EN</span>
          </label>
          <textarea name="a_desc_en" rows="3" placeholder="Write description in English"></textarea>
        </div>
      </div>

      <div class="input-wrapper">
        <label class="field-label">Изображение (опционально)</label>
        <input type="text" name="a_image" placeholder="assets/about-1.webp">
        <div style="font-size: 12px; color: #64748b; margin-top: 4px;">Путь к изображению относительно папки assets/, например: assets/about-1.webp</div>
      </div>

      <div class="input-wrapper">
        <label class="field-label">Позиция (порядок)</label>
        <input type="number" name="a_pos" value="0" min="0">
      </div>

      <button type="submit" class="btn-save">Добавить карточку</button>
    </div>
  </form>

  <?php if (!empty($about)): ?>
    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Существующие карточки (<?php echo count($about); ?>)
      </h2>

      <div class="card-list" id="aboutList">
        <?php foreach ($about as $card): ?>
          <form method="POST" style="margin: 0;" class="card-item" data-id="<?php echo $card['id']; ?>">
            <input type="hidden" name="action" value="update_about">
            <input type="hidden" name="id" value="<?php echo $card['id']; ?>">
            <input type="hidden" name="a_pos" value="<?php echo $card['position']; ?>">

            <div class="card-fields">
              <div class="input-wrapper">
                <label class="field-label">
                  Заголовок
                  <span class="lang-badge lang-ru">RU</span>
                </label>
                <input type="text" name="a_title_ru" value="<?php echo htmlspecialchars($card['title']); ?>" required>
              </div>
              <div class="input-wrapper">
                <label class="field-label">
                  Заголовок
                  <span class="lang-badge lang-en">EN</span>
                </label>
                <input type="text" name="a_title_en" value="<?php echo htmlspecialchars($card['title_en'] ?? ''); ?>">
              </div>
            </div>

            <div class="card-fields">
              <div class="input-wrapper">
                <label class="field-label">
                  Описание
                  <span class="lang-badge lang-ru">RU</span>
                </label>
                <textarea name="a_desc_ru" rows="2"><?php echo htmlspecialchars($card['description']); ?></textarea>
              </div>
              <div class="input-wrapper">
                <label class="field-label">
                  Описание
                  <span class="lang-badge lang-en">EN</span>
                </label>
                <textarea name="a_desc_en" rows="2"><?php echo htmlspecialchars($card['description_en'] ?? ''); ?></textarea>
              </div>
            </div>

            <div class="image-preview">
              <?php if ($card['image_url']): ?>
                <img src="<?php echo htmlspecialchars($card['image_url']); ?>" alt="<?php echo htmlspecialchars($card['title']); ?>">
              <?php else: ?>
                <div style="width: 100%; height: 100%; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 12px;">
                  Нет изображения
                </div>
              <?php endif; ?>
            </div>

            <div class="card-actions">
              <button type="submit" class="btn-save">Сохранить</button>
              <button type="button" class="btn-delete" onclick="if(confirm('Удалить эту карточку?')){ this.form.action.value='delete_about'; this.form.submit(); }">Удалить</button>
            </div>
          </form>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

</body>
</html>