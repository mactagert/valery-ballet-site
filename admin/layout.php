<?php
session_start();
require_once '../config.php';
requireAdmin();

$activePage = basename($_SERVER['PHP_SELF']);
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

// Get stats for overview
$stats = [];
try {
    $stats['about_count'] = $pdo->query("SELECT COUNT(*) FROM about_cards")->fetchColumn();
    $stats['pricing_count'] = $pdo->query("SELECT COUNT(*) FROM pricing_tiers")->fetchColumn();
    $stats['carousel_count'] = $pdo->query("SELECT COUNT(*) FROM carousel_images WHERE is_active=1")->fetchColumn();
    $stats['contact_exists'] = $pdo->query("SELECT COUNT(*) FROM contact_info WHERE id=1")->fetchColumn();
} catch (PDOException $e) {
    $stats = ['about_count' => 0, 'pricing_count' => 0, 'carousel_count' => 0, 'contact_exists' => 0];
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
<style>
  /* ===== ADMIN CMS STYLES ===== */
  :root {
    --admin-bg: #f8fafc;
    --admin-surface: #ffffff;
    --admin-text: #0f172a;
    --admin-text-muted: #64748b;
    --admin-accent: #2e5dcf;
    --admin-accent-hover: #1d4ed8;
    --admin-border: #e2e8f0;
    --admin-radius: 12px;
    --admin-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  }

  body { margin: 0; background: var(--admin-bg); font-family: 'Manrope', system-ui, -apple-system, sans-serif; color: var(--admin-text); }

  /* Top bar */
  .admin-topbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: var(--admin-surface);
    border-bottom: 1px solid var(--admin-border);
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
  }

  .admin-topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .admin-topbar-left img {
    width: 32px;
    height: 32px;
    border-radius: 8px;
  }

  .admin-topbar-left h1 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    color: var(--admin-text);
  }

  .admin-welcome {
    font-size: 14px;
    color: var(--admin-text-muted);
    font-weight: 500;
  }

  .admin-topbar-right {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .btn-logout {
    padding: 8px 16px;
    background: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: 8px;
    color: var(--admin-text);
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: 0.2s;
  }

  .btn-logout:hover {
    background: #f1f5f9;
    border-color: var(--admin-border);
  }

  /* Layout */
  .admin-layout {
    display: flex;
    min-height: calc(100vh - 64px);
  }

  /* Sidebar */
  .admin-sidebar {
    width: 260px;
    background: var(--admin-surface);
    border-right: 1px solid var(--admin-border);
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: calc(100vh - 64px);
    overflow-y: auto;
  }

  .admin-nav {
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .admin-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 8px;
    color: var(--admin-text-muted);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: 0.2s;
    cursor: pointer;
    border: none;
    background: transparent;
    text-align: left;
  }

  .admin-nav-item:hover {
    background: #f1f5f9;
    color: var(--admin-accent);
  }

  .admin-nav-item.active {
    background: #eef2ff;
    color: var(--admin-accent);
    border-right: 3px solid var(--admin-accent);
  }

  .admin-nav-item svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
  }

  /* Main content */
  .admin-main {
    flex: 1;
    padding: 24px;
    overflow-y: auto;
    background: var(--admin-bg);
  }

  .admin-header {
    margin-bottom: 24px;
  }

  .admin-header h2 {
    font-size: 24px;
    font-weight: 700;
    margin: 0 0 8px 0;
    color: var(--admin-text);
  }

  .admin-header p {
    font-size: 15px;
    color: var(--admin-text-muted);
    margin: 0;
  }

  /* Stats cards */
  .admin-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }

  .admin-stat-card {
    background: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-radius);
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: var(--admin-shadow);
  }

  .admin-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(46, 93, 207, 0.1);
    color: var(--admin-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
  }

  .admin-stat-info h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 4px 0;
    color: var(--admin-text);
  }

  .admin-stat-info p {
    font-size: 13px;
    color: var(--admin-text-muted);
    margin: 0;
  }

  /* Section cards */
  .admin-section {
    background: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-radius);
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: var(--admin-shadow);
  }

  .admin-section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
  }

  .admin-section-header h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    color: var(--admin-text);
  }

  .admin-section-header span {
    font-size: 13px;
    color: var(--admin-text-muted);
    font-weight: 500;
  }

  /* Bilingual fields */
  .bilingual-field {
    margin-bottom: 16px;
  }

  .bilingual-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }

  .bilingual-field-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--admin-text);
  }

  .lang-tabs {
    display: flex;
    gap: 4px;
  }

  .lang-tab {
    font-size: 11px;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 700;
    text-transform: uppercase;
  }

  .lang-tab.ru {
    background: rgba(46, 93, 207, 0.1);
    color: var(--admin-accent);
  }

  .lang-tab.en {
    background: rgba(96, 165, 250, 0.1);
    color: #2563eb;
  }

  .bilingual-inputs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }

  .input-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .input-group label {
    font-size: 12px;
    font-weight: 500;
    color: var(--admin-text-muted);
  }

  .input-group input,
  .input-group textarea {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--admin-border);
    border-radius: 8px;
    background: var(--admin-surface);
    color: var(--admin-text);
    font-family: inherit;
    font-size: 14px;
    transition: 0.2s;
  }

  .input-group input:focus,
  .input-group textarea:focus {
    outline: none;
    border-color: var(--admin-accent);
    ring: 0;
  }

  /* Buttons */
  .btn-primary {
    background: var(--admin-accent);
    color: var(--admin-white);
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
    text-decoration: none;
    display: inline-block;
  }

  .btn-primary:hover {
    background: var(--admin-accent-hover);
  }

  .btn-secondary {
    background: transparent;
    color: var(--admin-text-muted);
    border: 1px solid var(--admin-border);
    border-radius: 8px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
    text-decoration: none;
    display: inline-block;
  }

  .btn-secondary:hover {
    background: #f1f5f9;
    border-color: var(--admin-border);
    color: var(--admin-text);
  }

  .btn-danger {
    background: transparent;
    color: #ef4444;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
    display: inline-block;
  }

  .btn-danger:hover {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #dc2626;
  }

  .btn-success {
    background: #22c55e;
    color: var(--admin-white);
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
    display: inline-block;
  }

  .btn-success:hover {
    background: #16a34a;
  }

  /* Cards grid */
  .admin-card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
  }

  .admin-card {
    background: var(--admin-surface);
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-radius);
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    transition: 0.2s;
  }

  .admin-card:hover {
    border-color: var(--admin-accent);
    box-shadow: 0 4px 12px rgba(46, 93, 207, 0.1);
  }

  .admin-card-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--admin-text);
  }

  .admin-card-desc {
    font-size: 13px;
    color: var(--admin-text-muted);
    line-height: 1.4;
  }

  .admin-card-actions {
    display: flex;
    gap: 8px;
    margin-top: 8px;
  }

  .admin-card-actions button {
    flex: 1;
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 500;
    border-radius: 6px;
    border: 1px solid var(--admin-border);
    background: var(--admin-surface);
    color: var(--admin-text);
    cursor: pointer;
    transition: 0.2s;
  }

  .admin-card-actions button:hover {
    border-color: var(--admin-accent);
    color: var(--admin-accent);
  }

  /* Image upload */
  .image-upload {
    border: 2px dashed var(--admin-border);
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    background: rgba(46, 93, 207, 0.02);
    cursor: pointer;
    transition: 0.2s;
    margin-bottom: 16px;
  }

  .image-upload:hover {
    border-color: var(--admin-accent);
    background: rgba(46, 93, 207, 0.05);
  }

  .image-upload input[type="file"] {
    display: none;
  }

  .image-preview {
    width: 100%;
    max-width: 300px;
    height: 200px;
    border-radius: 12px;
    overflow: hidden;
    margin: 0 auto 12px auto;
    border: 1px solid var(--admin-border);
    background: #f1f5f9;
  }

  .image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .image-remove {
    margin-top: 8px;
    font-size: 12px;
    color: #ef4444;
    cursor: pointer;
  }

  /* Messages */
  .admin-message {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 14px;
    font-weight: 500;
  }

  .admin-message.success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
  }

  .admin-message.error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
  }

  /* Toggle switch */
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
    transition: .4s;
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
    transition: .4s;
    border-radius: 50%;
  }

  input:checked + .toggle-slider {
    background-color: var(--admin-accent);
  }

  input:checked + .toggle-slider:before {
    transform: translateX(20px);
  }

  /* Empty state */
  .admin-empty {
    text-align: center;
    padding: 48px 24px;
    color: var(--admin-text-muted);
  }

  .admin-empty svg {
    width: 64px;
    height: 64px;
    margin-bottom: 16px;
    opacity: 0.3;
  }

  .admin-empty h3 {
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 8px 0;
    color: var(--admin-text);
  }

  .admin-empty p {
    font-size: 14px;
    margin: 0;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .admin-sidebar {
      position: fixed;
      left: -260px;
      transition: left 0.3s;
      z-index: 200;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .admin-sidebar.open {
      left: 0;
    }

    .admin-main {
      padding: 16px;
    }

    .admin-topbar {
      padding: 0 16px;
    }

    .bilingual-inputs {
      grid-template-columns: 1fr;
    }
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
      <a href="dashboard.php" class="admin-nav-item <?php echo $activePage == 'dashboard.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 011 1M7 20v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Обзор
      </a>
      <a href="homepage.php" class="admin-nav-item <?php echo $activePage == 'homepage.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a1 1 0 01-1 1H4a1 1 0 01-1-1z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Главная страница
      </a>
      <a href="about.php" class="admin-nav-item <?php echo $activePage == 'about.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Обо мне
      </a>
      <a href="classes.php" class="admin-nav-item <?php echo $activePage == 'classes.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M12 6V4m0 2v12m-6 4h6" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Классы и цены
      </a>
      <a href="gallery.php" class="admin-nav-item <?php echo $activePage == 'gallery.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Фотогалерея
      </a>
      <a href="schedule.php" class="admin-nav-item <?php echo $activePage == 'schedule.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Расписание и часы
      </a>
      <a href="contacts.php" class="admin-nav-item <?php echo $activePage == 'contacts.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Контакты и соцсети
      </a>
      <a href="settings.php" class="admin-nav-item <?php echo $activePage == 'settings.php' ? 'active' : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.772 2.812-1.772 3.238 0M5.636 17.066 5.636 17.067.001 21.019l5.636 3.998l14.23-10.006L22 15.286l-4.807-3.324zM12 22c4.714 0 9-4.286 9-9s-4.286-9-9-9-9 4.286-9 9c0 4.187 2.949 7.725 7 8.816v1.314A10 10 0 0022 22c0-4.714-4.286-9-9-9s-9 4.286-9 9" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Настройки
      </a>
    </nav>
  </nav>

  <!-- Main content -->
  <main class="admin-main">
  <?php if (!empty($message)): ?>
    <div class="admin-message success"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <!-- Content will be injected by each page -->
</main>
</div>

<script>
// Mobile sidebar toggle (if needed)
console.log('Admin CMS loaded');
</script>
</body>
</html>