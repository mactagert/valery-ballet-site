<?php
session_start();
require_once '../config.php';
requireAdmin();

$pdo = getDb();
$message = '';

// ===== Обработка сохранения =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Сохранение настроек героя
    if ($action === 'save_hero') {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute(['hero_title', $_POST['hero_title'] ?? '']);
        $stmt->execute(['hero_subtitle', $_POST['hero_subtitle'] ?? '']);
        $stmt->execute(['hero_cta', $_POST['hero_cta'] ?? '']);
        $message = 'Главный экран сохранён';
    }

    // Сохранение контактов
    if ($action === 'save_contact') {
        $stmt = $pdo->prepare("UPDATE contact_info SET address_line1=?, address_line2=?, address_line3=?, whatsapp=?, instagram=?, map_url=?, hours=? WHERE id=1");
        $stmt->execute([
            $_POST['address1'] ?? '',
            $_POST['address2'] ?? '',
            $_POST['address3'] ?? '',
            $_POST['whatsapp'] ?? '',
            $_POST['instagram'] ?? '',
            $_POST['map_url'] ?? '',
            $_POST['hours'] ?? ''
        ]);
        $message = 'Контакты сохранены';
    }

    // Добавить тариф
    if ($action === 'add_pricing') {
        $stmt = $pdo->prepare("INSERT INTO pricing_tiers (name, price, description, position) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['p_name'] ?? 'Новый тариф',
            $_POST['p_price'] ?? '0 сом',
            $_POST['p_desc'] ?? '',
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
        $pdo->prepare("UPDATE pricing_tiers SET name=?, price=?, description=?, position=? WHERE id=?")->execute([
            $_POST['p_name'], $_POST['p_price'], $_POST['p_desc'], $_POST['p_pos'], $_POST['id']
        ]);
        $message = 'Тариф обновлён';
    }

    // Добавить карточку «Обо мне»
    if ($action === 'add_about') {
        $stmt = $pdo->prepare("INSERT INTO about_cards (title, description, position) VALUES (?, ?, ?)");
        $stmt->execute([
            $_POST['a_title'] ?? 'Новая карточка',
            $_POST['a_desc'] ?? '',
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
        $pdo->prepare("UPDATE about_cards SET title=?, description=?, position=? WHERE id=?")->execute([
            $_POST['a_title'], $_POST['a_desc'], $_POST['a_pos'], $_POST['id']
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
  .card-item { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 12px; align-items: center; padding: 14px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 8px; }
  .card-actions { display: flex; gap: 6px; }
  .btn-add-card { padding: 10px 20px; background: transparent; color: var(--accent); border: 1px solid var(--accent); border-radius: 8px; font-weight: 600; cursor: pointer; margin-top: 12px; }
  .btn-add-card:hover { background: var(--accent); color: var(--white); }
  .message { background: rgba(46, 93, 207, 0.1); border: 1px solid var(--accent); color: var(--accent); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
  @media (max-width: 640px) { .admin-dashboard { padding: 16px; } .form-row { grid-template-columns: 1fr; } .card-item { grid-template-columns: 1fr 1fr; font-size: 12px; } }
</style>
</head>
<body>
<?php if ($message): ?><div class="message"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

<div class="admin-dashboard">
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
          <label>Заголовок H1</label>
          <input type="text" name="hero_title" value="<?php echo htmlspecialchars($hero['hero_title'] ?? ''); ?>">
        </div>
        <div class="form-group full">
          <label>Подзаголовок</label>
          <textarea name="hero_subtitle"><?php echo htmlspecialchars($hero['hero_subtitle'] ?? ''); ?></textarea>
        </div>
        <div class="form-group full">
          <label>Кнопка CTA</label>
          <input type="text" name="hero_cta" value="<?php echo htmlspecialchars($hero['hero_cta'] ?? ''); ?>">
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
            <input type="text" name="p_name" value="<?php echo htmlspecialchars($tier['name']); ?>" placeholder="Название">
            <input type="text" name="p_price" value="<?php echo htmlspecialchars($tier['price']); ?>" placeholder="Цена">
            <input type="text" name="p_desc" value="<?php echo htmlspecialchars($tier['description']); ?>" placeholder="Описание">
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
        <input type="text" name="p_name" placeholder="Название тарифа" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        <input type="text" name="p_price" placeholder="Цена" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        <input type="text" name="p_desc" placeholder="Описание" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        <input type="number" name="p_pos" value="0" style="width:50px;padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        <button type="submit" class="btn-add-card">+ Добавить тариф</button>
      </form>
    </div>
  </div>

  <!-- ABOUT -->
  <div id="tab-about" class="tab-content">
    <div class="section-card">
      <h3>Карточки «Обо мне»<span>Редактируйте информацию о школе</span></h3>
      <div class="form-row">
        <div class="form-group">
          <label>Заголовок раздела</label>
          <input type="text" id="aboutSectionTitle" placeholder="Обо мне">
        </div>
        <div class="form-group">
          <label>Описание раздела</label>
          <input type="text" id="aboutSectionDesc" placeholder="Студия балета для взрослых">
        </div>
      </div>
      <div class="card-list" id="aboutList">
        <?php foreach ($about as $card): ?>
        <form method="POST" style="margin:0;">
          <input type="hidden" name="action" value="update_about">
          <input type="hidden" name="id" value="<?php echo $card['id']; ?>">
          <div class="card-item">
            <input type="text" name="a_title" value="<?php echo htmlspecialchars($card['title']); ?>" placeholder="Заголовок">
            <input type="text" name="a_desc" value="<?php echo htmlspecialchars($card['description']); ?>" placeholder="Описание">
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
        <input type="text" name="a_title" placeholder="Название карточки" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        <input type="text" name="a_desc" placeholder="Описание" style="padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
        <input type="number" name="a_pos" value="0" style="width:50px;padding:8px 12px;border:1px solid var(--border);border-radius:6px;color:var(--white);">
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
          <label>Адрес (строка 1)</label>
          <input type="text" name="address1" value="<?php echo htmlspecialchars($contact['address_line1'] ?? ''); ?>">
        </div>
        <div class="form-group full">
          <label>Адрес (строка 2)</label>
          <input type="text" name="address2" value="<?php echo htmlspecialchars($contact['address_line2'] ?? ''); ?>">
        </div>
        <div class="form-group full">
          <label>Адрес (строка 3)</label>
          <input type="text" name="address3" value="<?php echo htmlspecialchars($contact['address_line3'] ?? ''); ?>">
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
          <label>Часы работы</label>
          <textarea name="hours"><?php echo htmlspecialchars($contact['hours'] ?? ''); ?></textarea>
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