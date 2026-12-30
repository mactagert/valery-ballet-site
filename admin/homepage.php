<?php
session_start();
require_once '../config.php';
requireAdmin();

$pdo = getDb();

$message = '';
$messageType = 'success';

$hero = [];
$stmt = $pdo->query("SELECT setting_key, setting_value, setting_value_en FROM site_settings");
while ($row = $stmt->fetch()) {
    $hero[$row['setting_key']] = [
        'ru' => $row['setting_value'],
        'en' => $row['setting_value_en']
    ];
}

$hero_title_ru = $hero['hero_title']['ru'] ?? 'школа балета';
$hero_title_en = $hero['hero_title']['en'] ?? 'Ballet school';
$hero_subtitle_ru = $hero['hero_subtitle']['ru'] ?? 'Творю на стыке балета конTEMporari и театра';
$hero_subtitle_en = $hero['hero_subtitle']['en'] ?? 'Creating at the intersection of ballet, contemporary and theater';
$hero_cta_ru = $hero['hero_cta']['ru'] ?? 'Записаться на пробное занятие';
$hero_cta_en = $hero['hero_cta']['en'] ?? 'Book a trial class';
$hero_cta_url = $hero['hero_cta_url']['ru'] ?? 'https://api.whatsapp.com/send/?phone=996776950005';
$hero_image_url = $hero['hero_image']['ru'] ?? 'assets/bg-video.webm';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_hero') {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value, setting_value_en, setting_type) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_value_en = VALUES(setting_value_en)");

        $stmt->execute(['hero_title', $_POST['hero_title_ru'] ?? '', $_POST['hero_title_en'] ?? '', 'text']);
        $stmt->execute(['hero_subtitle', $_POST['hero_subtitle_ru'] ?? '', $_POST['hero_subtitle_en'] ?? '', 'text']);
        $stmt->execute(['hero_cta', $_POST['hero_cta_ru'] ?? '', $_POST['hero_cta_en'] ?? '', 'text']);
        $stmt->execute(['hero_cta_url', $_POST['hero_cta_url'] ?? '', $_POST['hero_cta_url_en'] ?? '', 'url']);

        // Handle image upload
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            
            $fileName = uniqid('hero_', true) . '_' . basename($_FILES['hero_image']['name']);
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $uploadPath)) {
                $stmt->execute(['hero_image', $uploadPath, $uploadPath, 'url']);
                $message = 'Главная страница сохранена, включая новое изображение';
            } else {
                $message = 'Ошибка загрузки изображения';
                $messageType = 'error';
            }
        } else {
            $message = 'Главная страница сохранена';
        }
    }
}

// Refresh data after save
$hero = [];
$stmt = $pdo->query("SELECT setting_key, setting_value, setting_value_en FROM site_settings");
while ($row = $stmt->fetch()) {
    $hero[$row['setting_key']] = [
        'ru' => $row['setting_value'],
        'en' => $row['setting_value_en']
    ];
}

$hero_title_ru = $hero['hero_title']['ru'] ?? 'школа балета';
$hero_title_en = $hero['hero_title']['en'] ?? 'Ballet school';
$hero_subtitle_ru = $hero['hero_subtitle']['ru'] ?? 'Творю на стыке балета конTEMporari и театра';
$hero_subtitle_en = $hero['hero_subtitle']['en'] ?? 'Creating at the intersection of ballet, contemporary and theater';
$hero_cta_ru = $hero['hero_cta']['ru'] ?? 'Записаться на пробное занятие';
$hero_cta_en = $hero['hero_cta']['en'] ?? 'Book a trial class';
$hero_cta_url_ru = $hero['hero_cta_url']['ru'] ?? 'https://api.whatsapp.com/send/?phone=996776950005';
$hero_cta_url_en = $hero['hero_cta_url']['en'] ?? 'https://api.whatsapp.com/send/?phone=996776950005';
$current_hero_image = $hero['hero_image']['ru'] ?? 'assets/bg-video.webm';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Редактирование главной страницы | Valery ballet</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/svg+xml" href="../assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
  .admin-page {
    max-width: 900px;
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

  .field-group {
    margin-bottom: 20px;
  }

  .field-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }

  .field-name {
    font-size: 14px;
    font-weight: 600;
    color: #334155;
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

  .input-wrapper {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .input-wrapper input,
  .input-wrapper textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    color: #0f172a;
    font-family: inherit;
    font-size: 14px;
    transition: 0.2s;
  }

  .input-wrapper input:focus,
  .input-wrapper textarea:focus {
    outline: none;
    border-color: #2e5dcf;
    background: #ffffff;
  }

  .input-wrapper textarea {
    resize: vertical;
    min-height: 100px;
    font-family: inherit;
  }

  .bilingual-fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  @media (max-width: 768px) {
    .bilingual-fields {
      grid-template-columns: 1fr;
    }
    .admin-page {
      padding: 16px;
    }
    .form-card {
      padding: 20px;
    }
  }

  .btn-group {
    display: flex;
    gap: 12px;
    margin-top: 24px;
  }

  .preview-box {
    margin-top: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    background: #f1f5f9;
  }

  .preview-content {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }

  .file-hint {
    font-size: 12px;
    color: #64748b;
    margin-top: 6px;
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
</style>
</head>
<body>

<div class="admin-page">
  <?php if ($message): ?>
    <div class="alert <?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1>Редактирование главной страницы</h1>
      <p class="page-subtitle">Измените заголовок, подзаголовок, кнопку и изображение на главной странице сайта</p>
    </div>
    <a href="dashboard.php" style="text-decoration: none; color: #64748b; font-size: 14px;">← Назад к обзору</a>
  </div>

  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="save_hero">

    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Главный экран (Hero)
      </h2>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Заголовок H1</span>
            <span class="lang-badge lang-ru">RU</span>
          </div>
          <input type="text" name="hero_title_ru" value="<?php echo htmlspecialchars($hero_title_ru); ?>" placeholder="Например: школа балета">
        </div>
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Заголовок H1</span>
            <span class="lang-badge lang-en">EN</span>
          </div>
          <input type="text" name="hero_title_en" value="<?php echo htmlspecialchars($hero_title_en); ?>" placeholder="Например: Ballet school">
        </div>
      </div>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Подзаголовок</span>
            <span class="lang-badge lang-ru">RU</span>
          </div>
          <textarea name="hero_subtitle_ru" placeholder="Напишите подзаголовок на русском"><?php echo htmlspecialchars($hero_subtitle_ru); ?></textarea>
        </div>
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Подзаголовок</span>
            <span class="lang-badge lang-en">EN</span>
          </div>
          <textarea name="hero_subtitle_en" placeholder="Write subtitle in English"><?php echo htmlspecialchars($hero_subtitle_en); ?></textarea>
        </div>
      </div>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Текст кнопки</span>
            <span class="lang-badge lang-ru">RU</span>
          </div>
          <input type="text" name="hero_cta_ru" value="<?php echo htmlspecialchars($hero_cta_ru); ?>" placeholder="Например: Записаться на пробное занятие">
        </div>
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Текст кнопки</span>
            <span class="lang-badge lang-en">EN</span>
          </div>
          <input type="text" name="hero_cta_en" value="<?php echo htmlspecialchars($hero_cta_en); ?>" placeholder="Например: Book a trial class">
        </div>
      </div>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Ссылка кнопки</span>
            <span class="lang-badge lang-ru">RU</span>
          </div>
          <input type="url" name="hero_cta_url_ru" value="<?php echo htmlspecialchars($hero_cta_url_ru); ?>" placeholder="https://api.whatsapp.com/send/?phone=...">
        </div>
        <div class="input-wrapper">
          <div class="field-label">
            <span class="field-name">Ссылка кнопки</span>
            <span class="lang-badge lang-en">EN</span>
          </div>
          <input type="url" name="hero_cta_url_en" value="<?php echo htmlspecialchars($hero_cta_url_en); ?>" placeholder="https://api.whatsapp.com/send/?phone=...">
        </div>
      </div>

      <div class="input-wrapper">
        <div class="field-label">
          <span class="field-name">Главное изображение (видео/фон)</span>
          <span class="lang-badge lang-ru">RU/EN</span>
        </div>
        <input type="file" name="hero_image" accept="image/*,video/*">
        <div class="file-hint">Загрузите новое изображение или видео для главного экрана. Рекомендуемый размер: 1920x1080 или больше.</div>
        
        <?php if ($current_hero_image): ?>
          <div class="preview-box">
            <?php if (strpos($current_hero_image, '.webm') !== false || strpos($current_hero_image, '.mp4') !== false): ?>
              <video class="preview-content" controls>
                <source src="<?php echo $current_hero_image; ?>" type="video/mp4">
                Ваш браузер не поддерживает видео.
              </video>
            <?php else: ?>
              <img class="preview-content" src="<?php echo $current_hero_image; ?>" alt="Текущее изображение">
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="btn-group">
        <button type="submit" class="btn-primary">Сохранить изменения</button>
      </div>
    </div>
  </form>
</div>

</body>
</html>