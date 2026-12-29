<?php
session_start();
require_once 'config.php';
$pdo = getDb();

// ===== Загрузка данных из базы =====
$hero = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
while ($row = $stmt->fetch()) {
    $hero[$row['setting_key']] = $row['setting_value'];
}

$pricing = $pdo->query("SELECT * FROM pricing_tiers ORDER BY position ASC")->fetchAll();
$about = $pdo->query("SELECT * FROM about_cards ORDER BY position ASC")->fetchAll();
$contact = $pdo->query("SELECT * FROM contact_info WHERE id=1")->fetch();

// Fallback значения если база пустая
$hero_title = $hero['hero_title'] ?? 'школа балета';
$hero_subtitle = $hero['hero_subtitle'] ?? 'Творю на стыке балета контемпорари и театра';
$hero_cta = $hero['hero_cta'] ?? 'Записаться на пробное занятие';
$whatsapp_phone = $contact['whatsapp'] ?? '+996 776 950 005';
$whatsapp_digits = preg_replace('/[^0-9]/', '', $whatsapp_phone);
$instagram = $contact['instagram'] ?? '@valery_ballet.kg';
$map_url = $contact['map_url'] ?? 'https://2gis.kg/bishkek/firm/70000001091857697';
$hours = nl2br(htmlspecialchars($contact['hours'] ?? 'Пн–Пт: 10:00 — 20:00<br>Сб: 11:00 — 18:00<br>Вс: выходной'));
$address1 = htmlspecialchars($contact['address_line1'] ?? 'Улица Чуйкова, 136/3');
$address2 = htmlspecialchars($contact['address_line2'] ?? 'Valery ballet');
$address3 = htmlspecialchars($contact['address_line3'] ?? 'Студия балета для взрослых');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Valery ballet | школа балета — Валерия Пак</title>
<meta name="description" content="Валерия Пак — школа балета для взрослых. Балет, контемпорари, театр. Хореография, пластический перформанс, режиссура движения. Записывайтесь на пробное занятие.">
<link rel="canonical" href="<?php echo SITE_URL; ?>">
<link rel="icon" type="image/svg+xml" href="assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<!-- Open Graph -->
<meta property="og:title" content="Valery ballet | школа балета — Валерия Пак">
<meta property="og:description" content="Валерия Пак — школа балета для взрослых. Балет, контемпорари, театр. Хореография, пластический перформанс, режиссура движения.">
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo SITE_URL; ?>">
<meta property="og:image" content="<?php echo SITE_URL; ?>/assets/about-4.webp">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="Valery ballet">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Valery ballet | школа балета — Валерия Пак">
<meta name="twitter:description" content="Валерия Пак — школа балета для взрослых. Балет, контемпорари, театр.">
<meta name="twitter:image" content="<?php echo SITE_URL; ?>/assets/about-4.webp">

<!-- Schema.org Organization -->
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "PerformingArtsTheater",
  "name": "Valery ballet",
  "alternateName": "школа балета Валерия Пак",
  "url": "<?php echo SITE_URL; ?>",
  "logo": "<?php echo SITE_URL; ?>/assets/logo.svg",
  "image": "<?php echo SITE_URL; ?>/assets/about-4.webp",
  "description": "Школа балета для взрослых. Балет, контемпорари, театр. Хореография, пластический перформанс, режиссура движения.",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<?php echo $address1; ?>",
    "addressLocality": "Бишкек",
    "addressCountry": "KG"
  },
  "telephone": "<?php echo $whatsapp_digits; ?>",
  "priceRange": "4000-8000 сом",
  "openingHours": "Mo-Fr 10:00-20:00, Sa 11:00-18:00",
  "sameAs": [
    "https://www.instagram.com/valery_ballet.kg",
    "https://www.youtube.com/@valery_ballet",
    "https://api.whatsapp.com/send/?phone=<?php echo $whatsapp_digits; ?>"
  ]
}
</script>
</head>
<body>

<!-- Page transition overlay -->
<div class="page-transition" id="page-transition"></div>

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

<!-- Hero -->
<section class="hero reveal" id="hero">
  <div class="container">
    <video class="hero-video" src="assets/bg-video.webm" autoplay muted loop playsinline></video>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="hero-title"><?php echo htmlspecialchars($hero_title); ?></h1>
      <h2 class="hero-disc"><?php echo htmlspecialchars($hero_subtitle); ?></h2>
      <div class="hero-cta">
        <a href="https://api.whatsapp.com/send/?phone=<?php echo $whatsapp_digits; ?>&text&type=phone_number&app_absent=0" class="btn btn-primary" target="_blank" rel="noopener"><?php echo htmlspecialchars($hero_cta); ?></a>
      </div>
    </div>
  </div>
</section>

<!-- About -->
<section class="section reveal" id="about-me">
  <div class="container">
    <div class="section-head">
      <span class="page-tag">Обо мне</span>
      <h2 class="section-title">Создаю хореографию и визуальные концепты</h2>
      <p class="section-subtitle">для сцены и видео, где точность, музыкальность и экспрессия стоят на первом месте</p>
    </div>
    <div class="about-cards">
      <?php foreach ($about as $card): ?>
      <div class="about-card">
        <h3 class="about-card-title"><?php echo htmlspecialchars($card['title']); ?></h3>
        <p class="about-card-desc"><?php echo htmlspecialchars($card['description']); ?></p>
        <div class="about-card-image"><img src="<?php echo htmlspecialchars($card['image_url'] ?? 'assets/about-2.webp'); ?>" alt="<?php echo htmlspecialchars($card['title']); ?>"></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Classes -->
<section class="section reveal classes-section" id="classes-me">
  <div class="container">
    <div class="section-head">
      <span class="page-tag">Классы</span>
      <h2 class="section-title">балет + работа с телом</h2>
    </div>

    <div class="photo-carousel">
      <div class="carousel-track">
        <img src="assets/aurora-1.webp" alt="Современный балет">
        <img src="assets/aurora-2.webp" alt="Современный балет">
      </div>
    </div>

    <div class="pricing-grid">
      <?php foreach ($pricing as $tier): $isFeatured = $tier['is_featured'] ? ' price-card--featured' : ''; ?>
      <div class="price-card<?php echo $isFeatured; ?>">
        <?php if ($tier['is_featured']): ?>
        <div class="price-badge">ВЫГОДНОЕ ПРЕДЛОЖЕНИЕ</div>
        <?php endif; ?>
        <div class="price-head">
          <span class="price-count"><?php echo htmlspecialchars($tier['name']); ?></span>
          <span class="price-unit">занятий</span>
        </div>
        <p class="price-desc"><?php echo htmlspecialchars($tier['description']); ?></p>
        <div class="price-cost"><?php echo htmlspecialchars($tier['price']); ?></div>
        <a href="https://api.whatsapp.com/send/?phone=<?php echo $whatsapp_digits; ?>&text&type=phone_number&app_absent=0" class="btn btn-outline price-btn<?php echo $tier['is_featured'] ? ' price-btn--primary' : ''; ?>" target="_blank" rel="noopener">Записаться</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Projects -->
<section class="section reveal projects-section" id="projects-me">
  <div class="container">
    <div class="section-head">
      <span class="page-tag">проекты</span>
      <h2 class="section-title">какие проекты?</h2>
    </div>
    <div class="video-grid">
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/tNLd2BTvjxk" loading="eager" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/wHmLq2kw5H8" loading="eager" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/TGCFt5tz3Ko" loading="eager" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/PdkamAFavZo?start=5" loading="eager" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<!-- Contact -->
<section class="section reveal contact-section" id="contact-me">
  <div class="container">
    <div class="contact-inner">
      <div class="contact-text">
        <span class="page-tag">Контакты</span>
        <h2 class="section-title">СВЯЗАТЬСЯ СО МНОЙ</h2>
      </div>
      <div class="socials">
        <a href="https://api.whatsapp.com/send/?phone=<?php echo $whatsapp_digits; ?>&text&type=phone_number&app_absent=0" class="social" target="_blank" rel="noopener" aria-label="WhatsApp">
          <img src="assets/ic-whatsapp.png" alt="WhatsApp" class="social-icon whatsapp-icon"> WhatsApp
        </a>
        <a href="https://www.youtube.com/@valery_ballet?si=g0DTxCipRtQwj3gx" class="social" target="_blank" rel="noopener" aria-label="YouTube">
          <img src="assets/ic-youtube.png" alt="YouTube" class="social-icon youtube-icon"> YouTube
        </a>
        <a href="https://www.instagram.com/valery_ballet.kg?igsh=MWhjbmdpeTJwanpsdA%3D%3D&utm_source=qr" class="social" target="_blank" rel="noopener" aria-label="Instagram">
          <img src="assets/ic-instagram.png" alt="Instagram" class="social-icon instagram-icon"> Instagram
        </a>
      </div>
      <div class="map-section">
        <div class="map-title">Как нас найти</div>
        <div class="contact-map">
          <div class="map-address"><?php echo $address1; ?><br><?php echo $address2; ?><br><?php echo $address3; ?></div>
          <a href="<?php echo $map_url; ?>" class="map-link" target="_blank" rel="noopener noreferrer">
            <img src="assets/map-2gis.webp" alt="Карта 2GIS" class="map-img">
          </a>
        </div>
      </div>
      <div class="contact-hours">
        <div class="hours-title">Часы работы</div>
        <p class="hours-desc"><?php echo $hours; ?></p>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand">Valery ballet</div>
    <div class="footer-copy">© 2027 @OKDTRZN</div>
    <div class="footer-legal">
      <a href="privacy.php" class="privacy">Политика конфиденциальности</a>
    </div>
  </div>
</footer>

<?php if (isset($_SESSION['valery_admin']) && $_SESSION['valery_admin'] === true): ?>
<!-- Админ-кнопка (только для авторизованных) -->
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