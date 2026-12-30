<?php
session_start();
require_once '../config.php';
requireAdmin();

$pdo = getDb();
$message = '';

// Welcome text based on time
$hour = date('H');
if ($hour >= 6 && $hour < 12) {
    $welcomeText = 'Доброе утро, Валерия';
} elseif ($hour >= 12 && $hour < 18) {
    $welcomeText = 'Добрый день, Валерия';
} elseif ($hour >= 18 && $hour < 23) {
    $welcomeText = 'Добрый вечер, Валерия';
} else {
    $welcomeText = 'Доброй ночи, Валерия';
}

// ===== Обработка сохранения =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Сохранение настроек героя
    if ($action === 'save_hero') {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute(['hero_title', $_POST['hero_title_ru'] ?? '']);
        $stmt->execute(['hero_title_en', $_POST['hero_title_en'] ?? '']);
        $stmt->execute(['hero_subtitle', $_POST['hero_subtitle_ru'] ?? '']);
        $stmt->execute(['hero_subtitle_en', $_POST['hero_subtitle_en'] ?? '']);
        $stmt->execute(['hero_cta', $_POST['hero_cta_ru'] ?? '']);
        $stmt->execute(['hero_cta_en', $_POST['hero_cta_en'] ?? '']);
        $message = 'Главный экран сохранён';
    }

    // Сохранение контактов
    if ($action === 'save_contact') {
        $stmt = $pdo->prepare("UPDATE contact_info SET address_line1=?, address_line1_en=?, address_line2=?, address_line2_en=?, address_line3=?, address_line3_en=?, whatsapp=?, instagram=?, map_url=?, hours=?, hours_en=? WHERE id=1");
        $stmt->execute([
            $_POST['address1_ru'] ?? '',
            $_POST['address1_en'] ?? '',
            $_POST['address2_ru'] ?? '',
            $_POST['address2_en'] ?? '',
            $_POST['address3_ru'] ?? '',
            $_POST['address3_en'] ?? '',
            $_POST['whatsapp'] ?? '',
            $_POST['instagram'] ?? '',
            $_POST['map_url'] ?? '',
            $_POST['hours_ru'] ?? '',
            $_POST['hours_en'] ?? ''
        ]);
        $message = 'Контакты сохранены';
    }

    // Добавить тариф
    if ($action === 'add_pricing') {
        $stmt = $pdo->prepare("INSERT INTO pricing_tiers (name, name_en, price, price_en, description, description_en, position) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['p_name_ru'] ?? 'Новый тариф',
            $_POST['p_name_en'] ?? 'New tariff',
            $_POST['p_price_ru'] ?? '0 сом',
            $_POST['p_price_en'] ?? '0 som',
            $_POST['p_desc_ru'] ?? '',
            $_POST['p_desc_en'] ?? '',
            $_POST['p_pos'] ?? 0
        ]);
        $message = 'Тариф добавлен';
    }

    // Удалить тариф
    if ($action === 'delete_pricing' && isset($_POST['id'])) {
        $pdo->prepare("DELETE FROM pricing_tiers WHERE id=?")->execute([$_POST['id']]);
        $message = 'Тариф удалён';
    }

    // Обновить тариф
    if ($action === 'update_pricing') {
        $pdo->prepare("UPDATE pricing_tiers SET name=?, name_en=?, price=?, price_en=?, description=?, description_en=?, position=? WHERE id=?")->execute([
            $_POST['p_name_ru'], $_POST['p_name_en'], $_POST['p_price_ru'], $_POST['p_price_en'], $_POST['p_desc_ru'], $_POST['p_desc_en'], $_POST['p_pos'], $_POST['id']
        ]);
        $message = 'Тариф обновлён';
    }

    // Добавить карточку «Обо мне»
    if ($action === 'add_about') {
        $stmt = $pdo->prepare("INSERT INTO about_cards (title, title_en, description, description_en, position) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['a_title_ru'] ?? 'Новая карточка',
            $_POST['a_title_en'] ?? 'New card',
            $_POST['a_desc_ru'] ?? '',
            $_POST['a_desc_en'] ?? '',
            $_POST['a_pos'] ?? 0
        ]);
        $message = 'Карточка добавлена';
    }

    // Удалить карточку «Обо мне»
    if ($action === 'delete_about' && isset($_POST['id'])) {
        $pdo->prepare("DELETE FROM about_cards WHERE id=?")->execute([$_POST['id']]);
        $message = 'Карточка удалена';
    }

    // Обновить карточку «Обо мне»
    if ($action === 'update_about') {
        $pdo->prepare("UPDATE about_cards SET title=?, title_en=?, description=?, description_en=?, position=? WHERE id=?")->execute([
            $_POST['a_title_ru'], $_POST['a_title_en'], $_POST['a_desc_ru'], $_POST['a_desc_en'], $_POST['a_pos'], $_POST['id']
        ]);
        $message = 'Карточка обновлена';
    }
}

// ===== Загрузка данных =====
$hero = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
while ($row = $stmt->fetch()) {
    $hero[$row['setting_key']] = $row['setting_value'];
}

$pricing = $pdo->query("SELECT * FROM pricing_tiers ORDER BY position ASC")->fetchAll();
$about = $pdo->query("SELECT * FROM about_cards ORDER BY position ASC")->fetchAll();
$contact = $pdo->query("SELECT * FROM contact_info WHERE id=1")->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Панель управления | Valery ballet</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/svg+xml" href="../assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
  body { margin: 0; background: var(--bg-alt); font-family: 'Manrope', sans-serif; color: var(--white); }
  .admin-dashboard { max-width: 1200px; margin: 0 auto; padding: 24px; }
  .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; padding-bottom: 20px; border-bottom: 1px solid var(--border); }
  .admin-header h1 { font-size: 22px !important; font-weight: 700 !important; margin: 0 !important; }
  .admin-actions { display: flex; gap: 12px; align-items: center; }
  .btn-logout { padding: 10px 20px; background: rgba(255,255,255,0.1); border: 1px solid var(--border); border-radius: 8px; color: var(--white); font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; }
  .btn-logout:hover { border-color: var(--accent); }
  .tabs { display: flex; gap: 8px; margin-bottom: 32px; border-bottom: 1px solid var(--border); }
  .tab { padding: 12px 20px; background: transparent; border: none; border-bottom: 2px solid transparent; color: var(--text-muted); font-size: 14px; font-weight: 600; cursor: pointer; }
  .tab.active { color: var(--accent); border-bottom-color: var(--accent); }
  .tab-content { display: none; }
  .tab-content.active { display: block; }
  .section-card { background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; margin-bottom: 24px; }
  .section-card h3 { font-size: 16px !important; font-weight: 700 !important; margin: 0 0 20px !important; display: flex; justify-content: space-between; align-items: center; }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
  .form-group { margin-bottom: 16px; }
  .form-group.full { grid-column: 1 / -1; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 8px; }
  .form-group input, .form-group textarea { width: 100%; padding: 10px 14px; background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 8px; color: var(--white); font-size: 14px; box-sizing: border-box; }
  .form-group textarea { resize: vertical; min-height: 80px; }
  .btn-save { padding: 12px 24px; background: var(--accent); color: var(--white); border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }
  .btn-save:hover { background: var(--accent-hover); }
  .btn-delete { padding: 8px 14px; background: transparent; color: var(--text-muted); border: 1px solid var(--border); border-radius: 6px; font-size: 13px; cursor: pointer; }
  .btn-delete:hover { border-color: #ff4444; color: #ff4444; }
  .card-list { display: flex; flex-direction: column; gap: 12px; }
  .card-item { display: grid; grid-template-columns: 1fr 1fr auto; gap: 12px; align-items: center; padding: 14px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 8px; }
  .card-actions { display: flex; gap: 6px; }
  .btn-add-card { padding: 10px 20px; background: transparent; color: var(--accent); border: 1px solid var(--accent); border-radius: 8px; font-weight: 600; cursor: pointer; margin-top: 12px; }
  .btn-add-card:hover { background: var(--accent); color: var(--white); }
  .message { background: rgba(46, 93, 207, 0.1); border: 1px solid var(--accent); color: var(--accent); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
  .welcome-text { background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 16px 24px; margin-bottom: 24px; font-size: 18px; font-weight: 700; color: var(--white); text-align: center; }
  .lang-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-top: 4px; }
  .lang-ru { color: #4ade80; }
  .lang-en { color: #60a5fa; }
  @media (max-width: 640px) {
    .admin-dashboard { padding: 16px; }
    .form-row { grid-template-columns: 1fr; }
    .card-item { grid-template-columns: 1fr; font-size: 12px; }
    .card-item input { font-size: 12px; padding: 8px 10px; }
    .admin-header { flex-direction: column; gap: 16px; align-items: stretch; }
    .admin-actions { flex-direction: column; width: 100%; gap: 10px; }
    .admin-actions .btn-logout { width: 100%; text-align: center; }
    .tabs { overflow-x: auto; white-space: nowrap; padding-bottom: 10px; }
    .tab { white-space: nowrap; padding: 12px 16px; font-size: 14px; }
    .btn-add-card { width: 100%; justify-content: center; }
    .section-card { padding: 20px 16px; }
    .section-card h3 { font-size: 16px !important; flex-direction: column; align-items: flex-start; gap: 8px; }
  }
</style>
</head>
<body>
<?php if ($message): ?><div class="message"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

<div class="admin-dashboard">
  <!-- Welcome text -->
  <div class="welcome-text"><?php echo htmlspecialchars($welcomeText); ?></div>

  <div class="admin-header">
    <h1>Панель управления</h1>
    <div class="admin-actions">
      <a href="../index.php" class="btn-logout">Посмотреть сайт</a>
      <a href="logout.php" class="btn-logout">Выйти</a>
    </div>
  </div>

  <div class="tabs">
    <button class="tab active" onclick="showTab('hero')">Главный экран</button>
    <button class="tab" onclick="showTab('pricing')">Цены</button>
    <button class="tab" onclick="showTab('about')">Карточки «Обо мне»</button>
    <button class="tab" onclick="showTab('contact')">Контакты</button>
  </div>

  <!-- HERO -->
  <div id="tab-hero" class="tab-content active">
    <div class="section-card">
      <h3>Главный экран<span>Редактируйте заголовок и кнопку</span></h3>
      <form method="POST">
        <input type="hidden" name="action" value="save_hero">
        <div class="form-group full">
          <label>Заголовок H1 <span class="lang-label lang-ru">RU</span><span class="lang-label lang-en">EN</span></label>
          <input type="text" name="hero_title_ru" value="<?php echo htmlspecialchars($hero['hero_title'] ?? ''); ?>" placeholder="На русском">
          <input type="text" name="hero_title_en" value="<?php echo htmlspecialchars($hero['hero_title_en'] ?? ''); ?>" placeholder="На английском">
        </div>
        <div class="form-group full">
          <label>Подзаголовок <span class="lang-label lang-ru">RU</span><span class="lang-label lang-en">EN</span></label>
          <textarea name="hero_subtitle_ru" placeholder="На русском"><?php echo htmlspecialchars($hero['hero_subtitle'] ?? ''); ?></textarea>
          <textarea name="hero_subtitle_en" placeholder="На английском"><?php echo htmlspecialchars($hero['hero_subtitle_en'] ?? ''); ?></textarea>
        </div>
        <div class="form-group full">
          <label>Кнопка CTA <span class="lang-label lang-ru">RU</span><span class="lang-label lang-en">EN</span></label>
          <input type="text" name="hero_cta_ru" value="<?php echo htmlspecialchars($hero['hero_cta'] ?? ''); ?>" placeholder="На русском">
          <input type="text" name="hero_cta_en" value="<?php echo htmlspecialchars($hero['hero_cta_en'] ?? ''); ?>" placeholder="На английском">
        </div>
        <button type="submit" class="btn-save">Сохранить главный экран</button>
      </form>
    </div>
  </div>

  <!-- PRICING -->
  <div id="tab-pricing" class="tab-content">
    <div class="section-card">
      <h3>Карточки цен<span>Редактируйте тарифы занятий</span></h3>
      <div class="card-list" id="pricingList">
        <?php foreach ($pricing as $tier): ?>
        <form method="POST" style="margin:0;">
          <input type="hidden" name="action" value="update_pricing">
          <input type="hidden" name="id" value="<?php echo $tier['id']; ?>">
          <div class="card-item">
            <input type="text" name="p_name_ru" value="<?php echo htmlspecialchars($tier['name']); ?>" placeholder="Название RU">
            <input type="text" name="p_name_en" value="<?php echo htmlspecialchars($tier['name_en'] ?? ''); ?>" placeholder="Название EN">
            <input type="text" name="p_price_ru" value="<?php echo htmlspecialchars($tier['price']); ?>" placeholder="Цена RU">
            <input type="text" name="p_price_en" value="<?php echo htmlspecialchars($tier['price_en'] ?? ''); ?>" placeholder="Цена EN">
            <input type="text" name="p_desc_ru" value="<?php echo htmlspecialchars($tier['description']); ?>" placeholder="Описание RU">
            <input type="text" name="p_desc_en" value="<?php echo htmlspecialchars($tier['description_en'] ?? ''); ?>" placeholder="Описание EN">
            <input type="number" name="p_pos" value="<?php echo $tier['position']; ?>" style="width:60px;" placeholder="Позиция">
            <div class="card-actions">
              <button type="submit" class="btn-save" style="padding:6px 12px;font-size:12px;">Сохранить</button>
              <button type="button" class="btn-delete" onclick="if(confirm('Удалить тариф?')){ this.form.action.value='delete_pricing'; this.form.submit(); }">Удалить</button>
            </div>
          </div>
        </form>
        <?php endforeach; ?>
      </div>
      <form method="POST" style="margin-top:12px;">
        <input type="hidden" name="action" value="add_pricing">
        <div class="form-row">
          <input type="text" name="p_name_ru" placeholder="Название RU" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="p_name_en" placeholder="Название EN" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="p_price_ru" placeholder="Цена RU" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="p_price_en" placeholder="Цена EN" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="p_desc_ru" placeholder="Описание RU" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="p_desc_en" placeholder="Описание EN" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="number" name="p_pos" value="0" style="width:50px;padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        </div>
        <button type="submit" class="btn-add-card">+ Добавить тариф</button>
      </form>
    </div>
  </div>

  <!-- ABOUT -->
  <div id="tab-about" class="tab-content">
    <div class="section-card">
      <h3>Карточки «Обо мне»<span>Редактируйте информацию о школе</span></h3>
      <div class="card-list" id="aboutList">
        <?php foreach ($about as $card): ?>
        <form method="POST" style="margin:0;">
          <input type="hidden" name="action" value="update_about">
          <input type="hidden" name="id" value="<?php echo $card['id']; ?>">
          <div class="card-item">
            <input type="text" name="a_title_ru" value="<?php echo htmlspecialchars($card['title']); ?>" placeholder="Заголовок RU">
            <input type="text" name="a_title_en" value="<?php echo htmlspecialchars($card['title_en'] ?? ''); ?>" placeholder="Заголовок EN">
            <input type="text" name="a_desc_ru" value="<?php echo htmlspecialchars($card['description']); ?>" placeholder="Описание RU">
            <input type="text" name="a_desc_en" value="<?php echo htmlspecialchars($card['description_en'] ?? ''); ?>" placeholder="Описание EN">
            <div class="card-actions">
              <button type="submit" class="btn-save" style="padding:6px 12px;font-size:12px;">Сохранить</button>
              <button type="button" class="btn-delete" onclick="if(confirm('Удалить карточку?')){ this.form.action.value='delete_about'; this.form.submit(); }">Удалить</button>
            </div>
          </div>
        </form>
        <?php endforeach; ?>
      </div>
      <form method="POST" style="margin-top:12px;">
        <input type="hidden" name="action" value="add_about">
        <div class="form-row">
          <input type="text" name="a_title_ru" placeholder="Название RU" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="a_title_en" placeholder="Название EN" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="a_desc_ru" placeholder="Описание RU" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="text" name="a_desc_en" placeholder="Описание EN" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
          <input type="number" name="a_pos" value="0" style="width:50px;padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        </div>
        <button type="submit" class="btn-add-card">+ Добавить карточку</button>
      </form>
    </div>
  </div>

  <!-- CONTACT -->
  <div id="tab-contact" class="tab-content">
    <div class="section-card">
      <h3>Контактная информация<span>Адрес, время работы, соцсети</span></h3>
      <form method="POST">
        <input type="hidden" name="action" value="save_contact">
        <div class="form-group full">
          <label>Адрес (строка 1) <span class="lang-label lang-ru">RU</span><span class="lang-label lang-en">EN</span></label>
          <input type="text" name="address1_ru" value="<?php echo htmlspecialchars($contact['address_line1'] ?? ''); ?>" placeholder="RU">
          <input type="text" name="address1_en" value="<?php echo htmlspecialchars($contact['address_line1_en'] ?? ''); ?>" placeholder="EN">
        </div>
        <div class="form-group full">
          <label>Адрес (строка 2) <span class="lang-label lang-ru">RU</span><span class="lang-label lang-en">EN</span></label>
          <input type="text" name="address2_ru" value="<?php echo htmlspecialchars($contact['address_line2'] ?? ''); ?>" placeholder="RU">
          <input type="text" name="address2_en" value="<?php echo htmlspecialchars($contact['address_line2_en'] ?? ''); ?>" placeholder="EN">
        </div>
        <div class="form-group full">
          <label>Адрес (строка 3) <span class="lang-label lang-ru">RU</span><span class="lang-label lang-en">EN</span></label>
          <input type="text" name="address3_ru" value="<?php echo htmlspecialchars($contact['address_line3'] ?? ''); ?>" placeholder="RU">
          <input type="text" name="address3_en" value="<?php echo htmlspecialchars($contact['address_line3_en'] ?? ''); ?>" placeholder="EN">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>WhatsApp номер</label>
            <input type="text" name="whatsapp" value="<?php echo htmlspecialchars($contact['whatsapp'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>Instagram</label>
            <input type="text" name="instagram" value="<?php echo htmlspecialchars($contact['instagram'] ?? ''); ?>">
          </div>
        </div>
        <div class="form-group full">
          <label>2GIS ссылка</label>
          <input type="text" name="map_url" value="<?php echo htmlspecialchars($contact['map_url'] ?? ''); ?>">
        </div>
        <div class="form-group full">
          <label>Часы работы <span class="lang-label lang-ru">RU</span><span class="lang-label lang-en">EN</span></label>
          <textarea name="hours_ru" placeholder="RU"><?php echo htmlspecialchars($contact['hours'] ?? ''); ?></textarea>
          <textarea name="hours_en" placeholder="EN"><?php echo htmlspecialchars($contact['hours_en'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn-save">Сохранить контакты</button>
      </form>
    </div>
  </div>
</div>

<script>
  function showTab(tabName) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    event.currentTarget.classList.add('active');
    document.getElementById('tab-' + tabName).classList.add('active');
  }
</script>
</body>
</html>