<?php
session_start();
require_once '../config.php';
requireAdmin();

$pdo = getDb();

$welcomeText = '';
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

// Get stats
$stats = [];
try {
    $stats['about_count'] = (int) $pdo->query("SELECT COUNT(*) FROM about_cards")->fetchColumn();
    $stats['pricing_count'] = (int) $pdo->query("SELECT COUNT(*) FROM pricing_tiers")->fetchColumn();
    $stats['carousel_count'] = (int) $pdo->query("SELECT COUNT(*) FROM carousel_images WHERE is_active=1")->fetchColumn();
    $stats['contact_exists'] = (int) $pdo->query("SELECT COUNT(*) FROM contact_info WHERE id=1")->fetchColumn();
} catch (PDOException $e) {
    $stats = ['about_count' => 0, 'pricing_count' => 0, 'carousel_count' => 0, 'contact_exists' => 0];
}

// Get recent activity (simulated from last updates)
$recent_updates = [];
try {
    $stmt = $pdo->query("SELECT 'hero' as type, updated_at FROM site_settings WHERE setting_key='hero_title' ORDER BY updated_at DESC LIMIT 1");
    $hero_update = $stmt->fetch();
    if ($hero_update) {
        $recent_updates[] = ['type' => 'Главная страница', 'time' => $hero_update['updated_at']];
    }
    $stmt2 = $pdo->query("SELECT 'pricing' as type, updated_at FROM pricing_tiers ORDER BY updated_at DESC LIMIT 1");
    $pricing_update = $stmt2->fetch();
    if ($pricing_update) {
        $recent_updates[] = ['type' => 'Классы и цены', 'time' => $pricing_update['updated_at']];
    }
    $stmt3 = $pdo->query("SELECT 'about' as type, updated_at FROM about_cards ORDER BY updated_at DESC LIMIT 1");
    $about_update = $stmt3->fetch();
    if ($about_update) {
        $recent_updates[] = ['type' => 'Обо мне', 'time' => $about_update['updated_at']];
    }
    $stmt4 = $pdo->query("SELECT 'contact' as type, updated_at FROM contact_info WHERE id=1 ORDER BY updated_at DESC LIMIT 1");
    $contact_update = $stmt4->fetch();
    if ($contact_update) {
        $recent_updates[] = ['type' => 'Контакты', 'time' => $contact_update['updated_at']];
    }
    usort($recent_updates, function($a, $b) {
        return strtotime($b['time']) - strtotime($a['time']);
    });
    $recent_updates = array_slice($recent_updates, 0, 3);
} catch (PDOException $e) {
    $recent_updates = [];
}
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
<link rel="stylesheet" href="layout.php">
<style>
  .quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }

  .quick-action-card {
    background: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-radius);
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    text-decoration: none;
    color: var(--admin-text);
    transition: 0.2s;
    box-shadow: var(--admin-shadow);
  }

  .quick-action-card:hover {
    border-color: var(--admin-accent);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(46, 93, 207, 0.1);
    color: var(--admin-accent);
  }

  .quick-action-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(46, 93, 207, 0.1);
    color: var(--admin-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }

  .quick-action-info h3 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 4px 0;
    color: var(--admin-text);
  }

  .quick-action-info p {
    font-size: 13px;
    color: var(--admin-text-muted);
    margin: 0;
  }

  .recent-activity {
    background: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-radius);
    padding: 24px;
    box-shadow: var(--admin-shadow);
  }

  .recent-activity h3 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 16px 0;
    color: var(--admin-text);
  }

  .activity-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .activity-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 8px;
    background: rgba(46, 93, 207, 0.02);
  }

  .activity-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(46, 93, 207, 0.1);
    color: var(--admin-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }

  .activity-info h4 {
    font-size: 14px;
    font-weight: 600;
    margin: 0 0 4px 0;
    color: var(--admin-text);
  }

  .activity-info p {
    font-size: 13px;
    color: var(--admin-text-muted);
    margin: 0;
  }

  .activity-time {
    font-size: 12px;
    color: var(--admin-text-muted);
    margin-left: auto;
    font-weight: 500;
  }

  .empty-activity {
    text-align: center;
    padding: 32px 24px;
    color: var(--admin-text-muted);
  }

  .empty-activity svg {
    width: 48px;
    height: 48px;
    margin-bottom: 12px;
    opacity: 0.3;
  }
</style>
</head>
<body>

<!-- Topbar -->
<header class="admin-topbar">
  <div class="admin-topbar-left">
    <img src="../assets/logo.svg" alt="Valery ballet">
    <h1>Панель управления</h1>
  </div>
  <div class="admin-welcome"><?php echo htmlspecialchars($welcomeText); ?></div>
  <div class="admin-topbar-right">
    <a href="../index.php" class="btn-logout">Посмотреть сайт</a>
    <a href="logout.php" class="btn-logout">Выйти</a>
  </div>
</header>

<div class="admin-layout">
  <!-- Sidebar -->
  <nav class="admin-sidebar">
    <nav class="admin-nav">
      <a href="dashboard.php" class="admin-nav-item active">
        <svg viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 011 1M7 20v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Обзор
      </a>
      <a href="homepage.php" class="admin-nav-item">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a1 1 0 01-1 1H4a1 1 0 01-1-1z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Главная страница
      </a>
      <a href="about.php" class="admin-nav-item">
        <svg viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Обо мне
      </a>
      <a href="classes.php" class="admin-nav-item">
        <svg viewBox="0 0 24 24"><path d="M12 6V4m0 2v12m-6 4h6" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Классы и цены
      </a>
      <a href="gallery.php" class="admin-nav-item">
        <svg viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Фотогалерея
      </a>
      <a href="schedule.php" class="admin-nav-item">
        <svg viewBox="0 0 24 24"><path d="M12 8V4m0 12h.1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Расписание и часы
      </a>
      <a href="contacts.php" class="admin-nav-item">
        <svg viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Контакты и соцсети
      </a>
      <a href="settings.php" class="admin-nav-item">
        <svg viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.772 2.812-1.772 3.238 0M5.636 17.066 5.636 17.067.001 21.019l5.636 3.998l14.23-10.006L22 15.286l-4.807-3.324zM12 22c4.714 0 9-4.286 9-9s-4.286-9-9-9-9 4.286-9 9c0 4.187 2.949 7.725 7 8.816v1.314A10 10 0 0022 22c0-4.714-4.286-9-9-9s-9 4.286-9 9" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Общие настройки
      </a>
    </nav>
  </nav>

  <!-- Main content -->
  <main class="admin-main">
    <div class="admin-header">
      <h2>Обзор</h2>
      <p>Вот что происходит на вашем сайте прямо сейчас</p>
    </div>

    <?php if (!empty($message)): ?>
      <div class="admin-message success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="admin-stats">
      <div class="admin-stat-card">
        <div class="admin-stat-icon">👤</div>
        <div class="admin-stat-info">
          <h3><?php echo $stats['about_count']; ?></h3>
          <p>Карточек «Обо мне»</p>
        </div>
      </div>
      <div class="admin-stat-card">
        <div class="admin-stat-icon">💰</div>
        <div class="admin-stat-info">
          <h3><?php echo $stats['pricing_count']; ?></h3>
          <p>Тарифов занятий</p>
        </div>
      </div>
      <div class="admin-stat-card">
        <div class="admin-stat-icon">🖼️</div>
        <div class="admin-stat-info">
          <h3><?php echo $stats['carousel_count']; ?></h3>
          <p>Фото в галерее</p>
        </div>
      </div>
      <div class="admin-stat-card">
        <div class="admin-stat-icon">📞</div>
        <div class="admin-stat-info">
          <h3><?php echo $stats['contact_exists'] ? '1' : '0'; ?></h3>
          <p>Набор контактов</p>
        </div>
      </div>
    </div>

    <!-- Quick actions -->
    <div class="quick-actions">
      <a href="homepage.php" class="quick-action-card">
        <div class="quick-action-icon">🏠</div>
        <div class="quick-action-info">
          <h3>Редактировать главную</h3>
          <p>Заголовок, subtitle, кнопка CTA</p>
        </div>
      </a>
      <a href="about.php" class="quick-action-card">
        <div class="quick-action-icon">👤</div>
        <div class="quick-action-info">
          <h3>Редактировать «Обо мне»</h3>
          <p>Биография и карточки достижений</p>
        </div>
      </a>
      <a href="classes.php" class="quick-action-card">
        <div class="quick-action-icon">💰</div>
        <div class="quick-action-info">
          <h3>Редактировать классы</h3>
          <p>Тарифы, цены, описания</p>
        </div>
      </a>
      <a href="gallery.php" class="quick-action-card">
        <div class="quick-action-icon">🖼️</div>
        <div class="quick-action-info">
          <h3>Загрузить фото</h3>
          <p>Добавить изображения в галерею</p>
        </div>
      </a>
      <a href="schedule.php" class="quick-action-card">
        <div class="quick-action-icon">📅</div>
        <div class="quick-action-info">
          <h3>Редактировать расписание</h3>
          <p>Часы работы и расписание</p>
        </div>
      </a>
      <a href="contacts.php" class="quick-action-card">
        <div class="quick-action-icon">📞</div>
        <div class="quick-action-info">
          <h3>Редактировать контакты</h3>
          <p>Адрес, соцсети, WhatsApp</p>
        </div>
      </a>
    </div>

    <!-- Recent activity -->
    <div class="recent-activity">
      <h3>Недавние изменения</h3>
      <?php if (empty($recent_updates)): ?>
        <div class="empty-activity">
          <svg viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
          <h3>Еще нет изменений</h3>
          <p>Начните редактирование контента сайта</p>
        </div>
      <?php else: ?>
        <div class="activity-list">
          <?php foreach ($recent_updates as $update): ?>
            <div class="activity-item">
              <div class="activity-icon">📝</div>
              <div class="activity-info">
                <h4><?php echo htmlspecialchars($update['type']); ?></h4>
                <p>Контент был обновлен</p>
              </div>
              <div class="activity-time"><?php echo date('d.m.Y H:i', strtotime($update['time'])); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

</body>
</html>