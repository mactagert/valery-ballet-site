<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title id="page-title" data-ru="404 — Страница не найдена | Valery ballet" data-en="404 — Page Not Found | Valery ballet">404 — Страница не найдена | Valery ballet</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/svg+xml" href="assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
  <div class="nav-container">
    <a href="index.php" class="logo" aria-label="Valery ballet">
      <img src="assets/logo.svg" alt="Valery ballet">
    </a>

    <button class="nav-toggle" aria-label="Открыть меню" aria-expanded="false">
      <span class="bar"></span>
      <span class="bar"></span>
      <span class="bar"></span>
    </button>

    <ul class="nav-menu" id="nav-menu">
      <li><a href="#about-me" data-ru="Обо мне" data-en="About me">Обо мне</a></li>
      <li><a href="#classes-me" data-ru="Классы" data-en="Classes">Классы</a></li>
      <li><a href="#projects-me" data-ru="проекты" data-en="Projects">проекты</a></li>
      <li><a href="#contact-me" data-ru="Контакты" data-en="Contacts">Контакты</a></li>
      <li class="lang-switcher">
        <button class="lang-btn active" data-lang="ru">RUS</button>
        <button class="lang-btn" data-lang="en">ENG</button>
      </li>
    </ul>
  </div>
</nav>

<!-- 404 Content -->
<section class="section reveal" style="padding: 120px 0 80px; text-align: center;">
  <div class="container">
    <h1 class="hero-title" style="font-size: 4rem; margin-bottom: 16px;" data-ru="404" data-en="404">404</h1>
    <h2 class="hero-disc" style="font-size: 1.5rem; margin-bottom: 16px;" data-ru="Страница не найдена" data-en="Page not found">Страница не найдена</h2>
    <p class="hero-disc" style="opacity: 0.8; margin-bottom: 24px;" data-ru="Запрашиваемая страница отсутствует или была перемещена." data-en="The requested page is missing or has been moved.">Запрашиваемая страница отсутствует или была перемещена.</p>
    <a href="index.php" class="btn btn-primary" style="margin-right: 12px;" data-ru="Вернуться на главную" data-en="Back to home">Вернуться на главную</a>
    <a href="index.php#contact-me" class="btn btn-outline" data-ru="Написать нам" data-en="Write to us">Написать нам</a>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand">Valery ballet</div>
    <div class="footer-copy" data-ru="© 2027 @OKDTRZN" data-en="© 2027 @OKDTRZN">© 2027 @OKDTRZN</div>
    <div class="footer-legal">
      <a href="privacy.php" class="privacy" data-ru="Политика конфиденциальности" data-en="Privacy policy">Политика конфиденциальности</a>
    </div>
  </div>
</footer>

<?php if (isset($_SESSION['valery_admin']) && $_SESSION['valery_admin'] === true): ?>
<div class="admin-float">
  <a href="admin/dashboard.php" class="admin-btn" data-ru="Редактировать сайт" data-en="Edit site">Редактировать сайт</a>
</div>
<style>
  .admin-float { position: fixed; bottom: 30px; right: 30px; z-index: 1000; }
  .admin-btn { background: var(--accent); color: var(--white); padding: 12px 24px; border-radius: 50px; text-decoration: none; font-weight: 700; box-shadow: 0 4px 15px rgba(46,93,207,0.4); }
  .admin-btn:hover { background: var(--accent-hover); }
</style>
<?php endif; ?>

<script src="script.js"></script>
</body>
</html>