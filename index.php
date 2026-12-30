<?php
session_start();
require_once 'config.php';
$pdo = getDb();

// ===== Загрузка данных из базы =====
$hero = [];
$stmt = $pdo->query("SELECT setting_key, setting_value, setting_value_en FROM site_settings");
while ($row = $stmt->fetch()) {
    $hero[$row['setting_key']] = [
        'ru' => $row['setting_value'],
        'en' => $row['setting_value_en']
    ];
}

$pricing = $pdo->query("SELECT * FROM pricing_tiers ORDER BY position ASC")->fetchAll();
$about = $pdo->query("SELECT * FROM about_cards ORDER BY position ASC")->fetchAll();
$contact = $pdo->query("SELECT * FROM contact_info WHERE id=1")->fetch();

// Fallback значения если база пустая
$hero_title_ru = $hero['hero_title']['ru'] ?? 'школа балета';
$hero_title_en = $hero['hero_title']['en'] ?? 'Ballet school';
$hero_subtitle_ru = $hero['hero_subtitle']['ru'] ?? 'Творю на стыке балета конTEMporari и театра';
$hero_subtitle_en = $hero['hero_subtitle']['en'] ?? 'Creating at the intersection of ballet, contemporary and theater';
$hero_cta_ru = $hero['hero_cta']['ru'] ?? 'Записаться на пробное занятие';
$hero_cta_en = $hero['hero_cta']['en'] ?? 'Book a trial class';
$hero_cta_url_ru = $hero['hero_cta_url']['ru'] ?? 'https://api.whatsapp.com/send/?phone=996776950005';
$hero_cta_url_en = $hero['hero_cta_url']['en'] ?? 'https://api.whatsapp.com/send/?phone=996776950005';
$hero_image_url = $hero['hero_image']['ru'] ?? 'assets/bg-video.webm';

$whatsapp_phone = $contact['whatsapp'] ?? '+996 776 950 005';
$whatsapp_digits = preg_replace('/[^0-9]/', '', $whatsapp_phone);
$instagram = $contact['instagram'] ?? '@valery_ballet.kg';
$youtube = $contact['youtube'] ?? 'https://www.youtube.com/@valery_ballet';
$map_url = $contact['map_url'] ?? 'https://2gis.kg/bishkek/firm/70000001091857697';
$hours_ru = nl2br(htmlspecialchars($contact['hours'] ?? 'Пн–Пт: 10:00 — 20:00<br>Сб: 11:00 — 18:00<br>Вс: выходной'));
$hours_en = nl2br(htmlspecialchars($contact['hours_en'] ?? 'Mon–Fri: 10:00 — 20:00<br>Sat: 11:00 — 18:00<br>Sun: closed'));

$address1_ru = htmlspecialchars($contact['address_line1'] ?? 'Улица Чуйкова, 136/3');
$address1_en = htmlspecialchars($contact['address_line1_en'] ?? 'Chuykova St, 136/3');
$address2_ru = htmlspecialchars($contact['address_line2'] ?? 'Valery ballet');
$address2_en = htmlspecialchars($contact['address_line2_en'] ?? 'Valery ballet');
$address3_ru = htmlspecialchars($contact['address_line3'] ?? 'Студия балета для взрослых');
$address3_en = htmlspecialchars($contact['address_line3_en'] ?? 'Adult ballet studio');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title id="page-title" data-ru="Valery ballet | школа балета — Валерия Пак" data-en="Valery ballet | Ballet school — Valeria Pak">Valery ballet | школа балета — Валерия Пак</title>
<meta name="description" content="Валерия Пак — школа балета для взрослых. Балет, конTEMporari, театр. Хореография, пластический перформанс, режиссура движения. Записывайтесь на пробное занятие.">
<link rel="canonical" href="<?php echo SITE_URL; ?>">
<link rel="icon" type="image/svg+xml" href="assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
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
    <?php if ($hero_image_url && strpos($hero_image_url, '.webm') !== false): ?>
      <video class="hero-video" src="<?php echo $hero_image_url; ?>" autoplay muted loop playsinline></video>
    <?php else: ?>
      <img class="hero-video" src="<?php echo $hero_image_url; ?>" alt="Главное изображение" style="width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;z-index:1;">
    <?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="hero-title" id="heroTitleEl" data-ru="<?php echo htmlspecialchars($hero_title_ru); ?>" data-en="<?php echo htmlspecialchars($hero_title_en); ?>"><?php echo htmlspecialchars($hero_title_ru); ?></h1>
      <h2 class="hero-disc" id="heroSubtitleEl" data-ru="<?php echo htmlspecialchars($hero_subtitle_ru); ?>" data-en="<?php echo htmlspecialchars($hero_subtitle_en); ?>"><?php echo htmlspecialchars($hero_subtitle_ru); ?></h2>
      <div class="hero-cta">
        <a href="<?php echo htmlspecialchars($hero_cta_url_ru); ?>" class="btn btn-primary" id="heroCtaBtn" data-ru="<?php echo htmlspecialchars($hero_cta_ru); ?>" data-en="<?php echo htmlspecialchars($hero_cta_en); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($hero_cta_ru); ?></a>
      </div>
    </div>
  </div>
</section>

<!-- About -->
<section class="section reveal" id="about-me">
  <div class="container">
    <div class="section-head">
      <span class="page-tag" data-ru="Обо мне" data-en="About me">Обо мне</span>
      <h2 class="section-title" data-ru="Создаю хореографию и визуальные концепты" data-en="I create choreography and visual concepts">Создаю хореографию и визуальные концепты</h2>
      <p class="section-subtitle" data-ru="для сцены и видео, где точность, музыкальность и экспрессия стоят на первом месте" data-en="for stage and video, where precision, musicality and expression come first">для сцены и видео, где точность, музыкальность и экспрессия стоят на первом месте</p>
    </div>
    <div class="about-cards" id="aboutCardsContainer">
      <?php foreach ($about as $card): ?>
      <div class="about-card reveal">
        <h3 class="about-card-title" data-ru="<?php echo htmlspecialchars($card['title']); ?>" data-en="<?php echo htmlspecialchars($card['title_en'] ?? $card['title']); ?>"><?php echo htmlspecialchars($card['title']); ?></h3>
        <p class="about-card-desc" data-ru="<?php echo htmlspecialchars($card['description']); ?>" data-en="<?php echo htmlspecialchars($card['description_en'] ?? $card['description']); ?>"><?php echo htmlspecialchars($card['description']); ?></p>
        <div class="about-card-image"><img src="<?php echo htmlspecialchars($card['image_url'] ?? 'assets/about-2.webp'); ?>" alt="<?php echo htmlspecialchars($card['title']); ?>" data-ru="<?php echo htmlspecialchars($card['title']); ?>" data-en="<?php echo htmlspecialchars($card['title_en'] ?? $card['title']); ?>"></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Classes -->
<section class="section reveal classes-section" id="classes-me">
  <div class="container">
    <div class="section-head">
      <span class="page-tag" data-ru="Классы" data-en="Classes">Классы</span>
      <h2 class="section-title" data-ru="балет + работа с телом" data-en="Ballet + body work">балет + работа с телом</h2>
    </div>

    <div class="photo-carousel">
      <div class="carousel-track">
        <?php 
        $carousel = $pdo->query("SELECT * FROM carousel_images WHERE is_active=1 ORDER BY position ASC")->fetchAll();
        if (!empty($carousel)):
            foreach ($carousel as $img): 
        ?>
        <div class="carousel-slide">
          <img src="<?php echo htmlspecialchars($img['image_url']); ?>" alt="<?php echo htmlspecialchars($img['alt_text'] ?? ''); ?>" data-ru="<?php echo htmlspecialchars($img['alt_text'] ?? ''); ?>" data-en="<?php echo htmlspecialchars($img['alt_text_en'] ?? $img['alt_text'] ?? ''); ?>">
        </div>
        <?php 
            endforeach;
        else: 
        ?>
        <div class="carousel-slide">
          <img src="assets/aurora-1.webp" alt="Современный балет" data-ru="Современный балет" data-en="Modern ballet">
        </div>
        <div class="carousel-slide">
          <img src="assets/aurora-2.webp" alt="Современный балет" data-ru="Современный балет" data-en="Modern ballet">
        </div>
        <?php endif; ?>
      </div>

      <button class="carousel-btn carousel-prev">‹</button>
      <button class="carousel-btn carousel-next">›</button>

      <div class="carousel-dots">
        <?php 
        $slidesPerView = 2;
        $totalPages = ceil(count($carousel) / $slidesPerView);
        for ($p = 0; $p < $totalPages; $p++): 
        ?>
        <span class="carousel-dot <?php echo $p === 0 ? 'active' : ''; ?>" data-page="<?php echo $p; ?>"></span>
        <?php endfor; ?>
      </div>
    </div>

    <div class="pricing-grid" id="pricingGridContainer">
      <?php foreach ($pricing as $tier): $isFeatured = $tier['is_featured'] ? ' price-card--featured' : ''; ?>
      <div class="price-card<?php echo $isFeatured; ?>">
        <?php if ($tier['is_featured']): ?>
        <div class="price-badge" data-ru="ВЫГОДНОЕ ПРЕДЛОЖЕНИЕ" data-en="GREAT OFFER">ВЫГОДНОЕ ПРЕДЛОЖЕНИЕ</div>
        <?php endif; ?>
        <div class="price-head">
          <span class="price-count" data-ru="<?php echo htmlspecialchars($tier['name']); ?>" data-en="<?php echo htmlspecialchars($tier['name_en'] ?? $tier['name']); ?>"><?php echo htmlspecialchars($tier['name']); ?></span>
          <span class="price-unit" data-ru="занятий" data-en="classes">занятий</span>
        </div>
        <p class="price-desc" data-ru="<?php echo htmlspecialchars($tier['description']); ?>" data-en="<?php echo htmlspecialchars($tier['description_en'] ?? $tier['description']); ?>"><?php echo htmlspecialchars($tier['description']); ?></p>
        <div class="price-cost" data-ru="<?php echo htmlspecialchars($tier['price']); ?>" data-en="<?php echo htmlspecialchars($tier['price_en'] ?? $tier['price']); ?>"><?php echo htmlspecialchars($tier['price']); ?></div>
        <a href="<?php echo htmlspecialchars($whatsapp_digits ? 'https://api.whatsapp.com/send/?phone=' . $whatsapp_digits . '&text&type=phone_number&app_absent=0' : '#'); ?>" class="btn btn-outline price-btn<?php echo $tier['is_featured'] ? ' price-btn--primary' : ''; ?>" target="_blank" rel="noopener" data-ru="Записаться" data-en="Book">Записаться</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Projects -->
<section class="section reveal projects-section" id="projects-me">
  <div class="container">
    <div class="section-head">
      <span class="page-tag" data-ru="проекты" data-en="Projects">проекты</span>
      <h2 class="section-title" data-ru="какие проекты?" data-en="What projects?">какие проекты?</h2>
    </div>
    <div class="video-grid">
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/tNLd2BTvjxk" loading="eager" allowfullscreen></iframe>
      </div>
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/wHmLq2kw5H8" loading="eager" allowfullscreen></iframe>
      </div>
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/TGCFt5tz3Ko" loading="eager" allowfullscreen></iframe>
      </div>
      <div class="video-card">
        <iframe class="video-embed" src="https://www.youtube.com/embed/PdkamAFavZo?start=5" loading="eager" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<!-- Contact -->
<section class="section reveal contact-section" id="contact-me">
  <div class="container">
    <div class="contact-inner">
      <div class="contact-text">
        <span class="page-tag" data-ru="Контакты" data-en="Contacts">Контакты</span>
        <h2 class="section-title" data-ru="СВЯЗАТЬСЯ СО МНОЙ" data-en="CONTACT ME">СВЯЗАТЬСЯ СО МНОЙ</h2>
      </div>
      <div class="socials">
        <a href="https://api.whatsapp.com/send/?phone=<?php echo $whatsapp_digits; ?>&text&type=phone_number&app_absent=0" class="social" data-ru="WhatsApp" data-en="WhatsApp" target="_blank" rel="noopener" aria-label="WhatsApp">
          <img src="assets/ic-whatsapp.png" alt="WhatsApp" class="social-icon whatsapp-icon"> WhatsApp
        </a>
        <a href="https://www.youtube.com/@valery_ballet?si=g0DTxCipRtQwj3gx" class="social" data-ru="YouTube" data-en="YouTube" target="_blank" rel="noopener" aria-label="YouTube">
          <img src="assets/ic-youtube.png" alt="YouTube" class="social-icon youtube-icon"> YouTube
        </a>
        <a href="https://www.instagram.com/valery_ballet.kg?igsh=MWhjbmdpeTJwanpsdA%3D%3D&utm_source=qr" class="social" data-ru="Instagram" data-en="Instagram" target="_blank" rel="noopener" aria-label="Instagram">
          <img src="assets/ic-instagram.png" alt="Instagram" class="social-icon instagram-icon"> Instagram
        </a>
      </div>
      <div class="map-section">
        <div class="map-title" data-ru="Как нас найти" data-en="How to find us">Как нас найти</div>
        <div class="contact-map">
          <div class="map-address" data-ru="<?php echo $address1_ru; ?><br><?php echo $address2_ru; ?><br><?php echo $address3_ru; ?>" data-en="<?php echo $address1_en; ?><br><?php echo $address2_en; ?><br><?php echo $address3_en; ?>">
            <div style="margin-bottom: 8px;"><?php echo $address1_ru; ?></div>
            <div style="margin-bottom: 8px;"><?php echo $address2_ru; ?></div>
            <div><?php echo $address3_ru; ?></div>
          </div>
          <a href="<?php echo $map_url; ?>" class="map-link" data-ru="Открыть на 2GIS" data-en="Open on 2GIS" target="_blank" rel="noopener noreferrer">
            <img src="assets/map-2gis.webp" alt="Карта 2GIS" class="map-img">
          </a>
        </div>
      </div>
      <div class="contact-hours">
        <div class="hours-title" data-ru="Часы работы" data-en="Working hours">Часы работы</div>
        <p class="hours-desc" data-ru="<?php echo $hours_ru; ?>" data-en="<?php echo $hours_en; ?>">
          <?php echo $hours_ru; ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand" data-ru="Valery ballet" data-en="Valery ballet">Valery ballet</div>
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