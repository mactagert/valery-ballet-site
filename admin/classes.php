<?php
session_start();
require_once '../config.php';
requireAdmin();

$pdo = getDb();

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_pricing') {
        $stmt = $pdo->prepare("INSERT INTO pricing_tiers (name, name_en, price, price_en, description, description_en, position, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['p_name_ru'] ?? 'Новый тариф',
            $_POST['p_name_en'] ?? 'New tariff',
            $_POST['p_price_ru'] ?? '0 сом',
            $_POST['p_price_en'] ?? '0 som',
            $_POST['p_desc_ru'] ?? '',
            $_POST['p_desc_en'] ?? '',
            $_POST['p_pos'] ?? 0,
            $_POST['p_featured'] ?? 0
        ]);
        $message = 'Тариф добавлен';
    }

    if ($action === 'update_pricing') {
        $stmt = $pdo->prepare("UPDATE pricing_tiers SET name=?, name_en=?, price=?, price_en=?, description=?, description_en=?, position=?, is_featured=? WHERE id=?");
        $stmt->execute([
            $_POST['p_name_ru'],
            $_POST['p_name_en'],
            $_POST['p_price_ru'],
            $_POST['p_price_en'],
            $_POST['p_desc_ru'],
            $_POST['p_desc_en'],
            $_POST['p_pos'],
            $_POST['p_featured'] ?? 0,
            $_POST['id']
        ]);
        $message = 'Тариф обновлен';
    }

    if ($action === 'delete_pricing' && isset($_POST['id'])) {
        $pdo->prepare("DELETE FROM pricing_tiers WHERE id=?")->execute([$_POST['id']]);
        $message = 'Тариф удален';
    }

    if ($action === 'reorder_pricing' && isset($_POST['order'])) {
        $order = json_decode($_POST['order'], true);
        foreach ($order as $index => $id) {
            $pdo->prepare("UPDATE pricing_tiers SET position=? WHERE id=?")->execute([$index, $id]);
        }
        $message = 'Порядок тарифов обновлен';
    }
}

$pricing = $pdo->query("SELECT * FROM pricing_tiers ORDER BY position ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Редактирование классов и цен | Valery ballet</title>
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
    gap: 16px;
    align-items: start;
  }

  @media (max-width: 768px) {
    .admin-page {
      padding: 16px;
    }
    .form-card {
      padding: 20px;
    }
    .card-item {
      grid-template-columns: 1fr;
    }
  }

  .card-fields {
    display: flex;
    flex-direction: column;
    gap: 12px;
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
  }

  .input-wrapper input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    color: #0f172a;
    font-family: inherit;
    font-size: 14px;
  }

  .input-wrapper input:focus {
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

  .featured-badge {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 3px 8px;
    border-radius: 4px;
    background: rgba(46, 93, 207, 0.1);
    color: #2e5dcf;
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
      <h1>Классы и цены</h1>
      <p class="page-subtitle">Редактируйте тарифы занятий, которые отображаются на сайте</p>
    </div>
    <a href="dashboard.php" style="text-decoration: none; color: #64748b; font-size: 14px;">← Назад к обзору</a>
  </div>

  <form method="POST">
    <input type="hidden" name="action" value="add_pricing">
    <input type="hidden" name="p_pos" value="<?php echo count($pricing); ?>">

    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M12 6V4m0 2v12m-6 4h6" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Добавить новый тариф
      </h2>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <label class="field-label">
            Название тарифа
            <span class="lang-badge lang-ru">RU</span>
          </label>
          <input type="text" name="p_name_ru" placeholder="Например: 8 занятий">
        </div>
        <div class="input-wrapper">
          <label class="field-label">
            Название тарифа
            <span class="lang-badge lang-en">EN</span>
          </label>
          <input type="text" name="p_name_en" placeholder="Например: 8 classes">
        </div>
      </div>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <label class="field-label">
            Цена
            <span class="lang-badge lang-ru">RU</span>
          </label>
          <input type="text" name="p_price_ru" placeholder="Например: 4500 сом">
        </div>
        <div class="input-wrapper">
          <label class="field-label">
            Цена
            <span class="lang-badge lang-en">EN</span>
          </label>
          <input type="text" name="p_price_en" placeholder="Например: 4500 som">
        </div>
      </div>

      <div class="bilingual-fields">
        <div class="input-wrapper">
          <label class="field-label">
            Описание
            <span class="lang-badge lang-ru">RU</span>
          </label>
          <textarea name="p_desc_ru" rows="2" placeholder="Например: 1 ЗАМОРОЗКА + КОМФОРТНЫЙ БАЗОВЫЙ РИТМ"></textarea>
        </div>
        <div class="input-wrapper">
          <label class="field-label">
            Описание
            <span class="lang-badge lang-en">EN</span>
          </label>
          <textarea name="p_desc_en" rows="2" placeholder="Write description in English"></textarea>
        </div>
      </div>

      <div class="input-wrapper">
        <label class="field-label">Позиция (порядок отображения)</label>
        <input type="number" name="p_pos" value="0" min="0">
      </div>

      <div class="input-wrapper">
        <label class="field-label">Особое предложение?</label>
        <input type="checkbox" name="p_featured" value="1" style="width: auto;">
        <span style="font-size: 13px; color: #64748b; margin-left: 6px;">Отметить как "Выгодное предложение"</span>
      </div>

      <button type="submit" class="btn-save">Добавить тариф</button>
    </div>
  </form>

  <?php if (!empty($pricing)): ?>
    <div class="form-card">
      <h2 class="section-label">
        <svg viewBox="0 0 24 24"><path d="M12 6V4m0 2v12m-6 4h6" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Существующие тарифы (<?php echo count($pricing); ?>)
      </h2>

      <div class="card-list" id="pricingList">
        <?php foreach ($pricing as $tier): ?>
          <form method="POST" style="margin: 0;" class="card-item">
            <input type="hidden" name="action" value="update_pricing">
            <input type="hidden" name="id" value="<?php echo $tier['id']; ?>">
            <input type="hidden" name="p_pos" value="<?php echo $tier['position']; ?>">

            <div class="card-fields">
              <div class="input-wrapper">
                <label class="field-label">
                  Название
                  <span class="lang-badge lang-ru">RU</span>
                </label>
                <input type="text" name="p_name_ru" value="<?php echo htmlspecialchars($tier['name']); ?>">
              </div>
              <div class="input-wrapper">
                <label class="field-label">
                  Название
                  <span class="lang-badge lang-en">EN</span>
                </label>
                <input type="text" name="p_name_en" value="<?php echo htmlspecialchars($tier['name_en'] ?? ''); ?>">
              </div>
            </div>

            <div class="card-fields">
              <div class="input-wrapper">
                <label class="field-label">
                  Цена
                  <span class="lang-badge lang-ru">RU</span>
                </label>
                <input type="text" name="p_price_ru" value="<?php echo htmlspecialchars($tier['price']); ?>">
              </div>
              <div class="input-wrapper">
                <label class="field-label">
                  Цена
                  <span class="lang-badge lang-en">EN</span>
                </label>
                <input type="text" name="p_price_en" value="<?php echo htmlspecialchars($tier['price_en'] ?? ''); ?>">
              </div>
            </div>

            <div class="card-fields">
              <div class="input-wrapper">
                <label class="field-label">
                  Описание
                  <span class="lang-badge lang-ru">RU</span>
                </label>
                <textarea name="p_desc_ru" rows="2"><?php echo htmlspecialchars($tier['description']); ?></textarea>
              </div>
              <div class="input-wrapper">
                <label class="field-label">
                  Описание
                  <span class="lang-badge lang-en">EN</span>
                </label>
                <textarea name="p_desc_en" rows="2"><?php echo htmlspecialchars($tier['description_en'] ?? ''); ?></textarea>
              </div>
            </div>

            <div class="card-actions">
              <label style="font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 6px;">Особое предложение</label>
              <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                <input type="checkbox" name="p_featured" value="1" <?php echo $tier['is_featured'] ? 'checked' : ''; ?> style="width: auto;">
                <span>Выгодное предложение</span>
              </label>
              <button type="submit" class="btn-save">Сохранить</button>
              <button type="button" class="btn-delete" onclick="if(confirm('Удалить этот тариф?')){ this.form.action.value='delete_pricing'; this.form.submit(); }">Удалить</button>
            </div>
          </form>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

</body>
</html>