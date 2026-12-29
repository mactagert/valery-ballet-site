<?php
session_start();
require_once 'config.php';
$pdo = getDb();

// Загрузка контактов для футера и раздела контактов
$contact = $pdo->query("SELECT * FROM contact_info WHERE id=1")->fetch();
$whatsapp_phone = $contact['whatsapp'] ?? '+996 776 950 005';
$whatsapp_digits = preg_replace('/[^0-9]/', '', $whatsapp_phone);
$instagram = $contact['instagram'] ?? '@valery_ballet.kg';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Политика конфиденциальности | Valery ballet</title>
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

<!-- Privacy Policy Content -->
<section class="section reveal" style="padding: 100px 0;">
  <div class="container" style="max-width: 700px;">
    <h1 class="section-title" style="font-size: 2.5rem; margin-bottom: 32px;">Политика конфиденциальности</h1>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">1. Общие положения</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      Настоящая Политика конфиденциальности применяется к сайту <strong>Valery ballet</strong> (далее — Сайт), расположенному по адресу <?php echo SITE_URL; ?>, и определяет порядок сбора, обработки и защиты персональных данных пользователей.
    </p>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">2. Какие персональные данные мы собираем</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      При посещении Сайта автоматически собираются технические данные: IP-адрес, тип браузера, язык, дата и время посещения, страницы, которые вы просматривали.
    </p>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      При заполнении форм обратной связи или записи на занятие могут собираться: имя, номер телефона, адрес электронной почты, а также иная информация, которую вы указали самостоятельно.
    </p>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">3. Для каких целей мы используем персональные данные</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      Собранные данные используются для:
    </p>
    <ul style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px; padding-left: 20px;">
      <li>связи с вами и записи на пробное занятие;</li>
      <li>отправки уведомлений о занятиях, расписании и новостях школы;</li>
      <li>анализа посещаемости и улучшения работы Сайта;</li>
      <li>выполнения законодательных требований.</li>
    </ul>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">4. Способы и сроки обработки персональных данных</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      Обработка персональных данных осуществляется с использованием автоматизированных средств и без них. Срок хранения определяется необходимостью достижения целей обработки или требованиями законодательства.
    </p>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">5. Передача персональных данных третьим лицам</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      Персональные данные не передаются третьим лицам, за исключением случаев, предусмотренных законодательством Кыргызской Республики, или с вашего согласия.
    </p>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">6. Защита персональных данных</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      Мы принимаем необходимые организационные и технические меры для защиты персональных данных от несанкционированного доступа, изменения, уничтожения или раскрытия.
    </p>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">7. Права субъектов персональных данных</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      Вы имеете право:
    </p>
    <ul style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px; padding-left: 20px;">
      <li>узнавать, обрабатываются ли ваши персональные данные;</li>
      <li>требовать уточнения, блокирования или уничтожения персональных данных;</li>
      <li>отзывать согласие на обработку персональных данных;</li>
      <li>обжаловать действия оператора персональных данных в суде или уполномоченном органе.</li>
    </ul>

    <h3 style="font-size: 1.3rem; margin-top: 24px; margin-bottom: 12px; color: var(--white);">8. Контакты</h3>
    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 20px;">
      По всем вопросам, связанным с обработкой персональных данных, вы можете обращаться:<br>
      WhatsApp: <a href="https://api.whatsapp.com/send/?phone=<?php echo $whatsapp_digits; ?>" style="color: var(--accent); text-decoration: underline;"><?php echo htmlspecialchars($whatsapp_phone); ?></a><br>
      Instagram: <a href="https://www.instagram.com/valery_ballet.kg" style="color: var(--accent); text-decoration: underline;">@valery_ballet.kg</a>
    </p>

    <p style="color: var(--text-muted); line-height: 1.8; margin-top: 32px; font-size: 0.9rem; opacity: 0.7;">
      Политика вступает в силу с момента публикации на Сайте. Мы оставляем за собой право вносить изменения в настоящую Политику.
    </p>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand">Valery ballet</div>
    <div class="footer-copy">© 2027 @OKDTRZN</div>
    <div class="footer-legal">
      <a href="index.php" class="privacy">На главную</a>
    </div>
  </div>
</footer>

<?php if (isset($_SESSION['valery_admin']) && $_SESSION['valery_admin'] === true): ?>
<div class="admin-float">
  <a href="admin/dashboard.php" class="admin-btn">Редактировать сайт</a>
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