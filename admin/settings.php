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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_settings') {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value, setting_value_en, setting_type) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_value_en = VALUES(setting_value_en)");

        $stmt->execute(['site_name_ru', $_POST['site_name_ru'] ?? 'Valery ballet', $_POST['site_name_en'] ?? 'Valery ballet', 'text']);
        $stmt->execute(['site_description_ru', $_POST['site_description_ru'] ?? '', $_POST['site_description_en'] ?? '', 'text']);
        $stmt->execute(['admin_email', $_POST['admin_email'] ?? '', $_POST['admin_email'] ?? '', 'text']);

        $message = 'Настройки сохранены';
    }
}

// Load current settings
$site_name_ru = $hero['site_name_ru']['ru'] ?? 'Valery ballet';
$site_name_en = $hero['site_name_ru']['en'] ?? 'Valery ballet';
$site_description_ru = $hero['site_description_ru']['ru'] ?? 'Школа балета для взрослых';
$site_description_en = $hero['site_description_ru']['en'] ?? 'Adult ballet school';
$admin_email = $hero['admin_email']['ru'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Настройки | Панель управления Valery ballet</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/svg+xml" href="../assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
  .admin-page {
    max-width: 800px;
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
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  }
  .section-label {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 20px 0;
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
  .form-group {
    margin-bottom: 24px;
  }
  .field-label {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
    display: block;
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
  .btn-group {
    display: flex;
    gap: 12px;
    margin-top: 24px;
  }
  .btn-save {
    background: #2e5dcf;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
  }
  .btn-save:hover {
    background: #1d4ed8;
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
</style>
</head>
<body>

<div class="admin-page">
  <?php if ($message): ?>
    <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1>Общие настройки</h1>
      <p class="page-subtitle">Настройте основные параметры сайта</p>
    </div>
    <a href="dashboard.php" style="text-decoration: none; color: #64748b; font-size: 14px;">← Назад к обзору</a>
  </div>

  <form method="POST">
    <input type="hidden" name="action" value="save_settings">

    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Общая информация о сайте
      </h2>

      <div class="form-group">
        <label class="field-label">
          Название сайта
          <span class="lang-badge lang-ru">RU</span>
        </label>
        <input type="text" name="site_name_ru" value="<?php echo htmlspecialchars($site_name_ru); ?>" placeholder="Valery ballet">
      </div>

      <div class="form-group">
        <label class="field-label">
          Название сайта
          <span class="lang-badge lang-en">EN</span>
        </label>
        <input type="text" name="site_name_en" value="<?php echo htmlspecialchars($site_name_en); ?>" placeholder="Valery ballet">
      </div>

      <div class="form-group">
        <label class="field-label">
          Описание сайта
          <span class="lang-badge lang-ru">RU</span>
        </label>
        <textarea name="site_description_ru" rows="3" placeholder="Описание школы балета на русском"><?php echo htmlspecialchars($site_description_ru); ?></textarea>
      </div>

      <div class="form-group">
        <label class="field-label">
          Описание сайта
          <span class="lang-badge lang-en">EN</span>
        </label>
        <textarea name="site_description_en" rows="3" placeholder="Ballet school description in English"><?php echo htmlspecialchars($site_description_en); ?></textarea>
      </div>

      <div class="form-group">
        <label class="field-label">Email администратора</label>
        <input type="email" name="admin_email" value="<?php echo htmlspecialchars($admin_email); ?>" placeholder="admin@example.com">
      </div>

      <div class="btn-group">
        <button type="submit" class="btn-save">Сохранить настройки</button>
      </div>
    </div>
  </form>
</div>

</body>
</html>