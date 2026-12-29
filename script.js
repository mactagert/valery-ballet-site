/* =========================================
   Valery ballet — site scripts
   ========================================= */
(function () {
  const toggle = document.querySelector('.nav-toggle');
  const menu = document.getElementById('nav-menu');

  // Mobile menu toggle
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      const isOpen = menu.classList.toggle('open');
      toggle.classList.toggle('open', isOpen);
      toggle.setAttribute('aria-expanded', String(isOpen));
    });

    // Close menu when clicking a link
    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        menu.classList.remove('open');
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });

    // Close menu when clicking outside
    document.addEventListener('click', function (e) {
      if (!menu.contains(e.target) && !toggle.contains(e.target) && menu.classList.contains('open')) {
        menu.classList.remove('open');
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // Highlight active nav link on scroll
  const sections = ['hero', 'about-me', 'classes-me', 'projects-me', 'contact-me'];
  const links = document.querySelectorAll('.nav-menu li a[href^="#"]');

  function onScroll() {
    let current = '';
    sections.forEach(function (id) {
      const el = document.getElementById(id);
      if (el && window.pageYOffset >= el.offsetTop - 100) {
        current = id;
      }
    });
    links.forEach(function (link) {
      link.classList.toggle('active', link.getAttribute('href') === '#' + current);
    });
  }

  window.addEventListener('scroll', onScroll);
  window.addEventListener('load', onScroll);
  onScroll();

  /* ===== Language switcher ===== */
  const langButtons = document.querySelectorAll('.lang-btn');
  const savedLang = localStorage.getItem('valery-lang');
  const browserLanguages = navigator.languages && navigator.languages.length
    ? navigator.languages
    : [navigator.language || 'ru'];
  const detectedLang = browserLanguages.some(function (language) {
    return language.toLowerCase().startsWith('en');
  }) ? 'en' : 'ru';
  const currentLang = savedLang === 'ru' || savedLang === 'en'
    ? savedLang
    : detectedLang;

  function setLang(lang) {
    document.documentElement.lang = lang;
    document.querySelectorAll('[data-ru][data-en]').forEach(function (el) {
      const text = el.getAttribute('data-' + lang);

      if (el.querySelector('img, picture, svg')) {
        const textNodes = Array.from(el.childNodes).filter(function (node) {
          return node.nodeType === Node.TEXT_NODE && node.textContent.trim();
        });

        if (textNodes.length) {
          const plainText = text.replace(/<br\s*\/?>/gi, ' ').replace(/<[^>]+>/g, '').trim();
          textNodes[0].textContent = ' ' + plainText;
        }
        return;
      }

      el.innerHTML = text.replace(/<br\s*\/?>/gi, '<br>');
    });

    langButtons.forEach(function (btn) {
      if (btn.getAttribute('data-lang') === lang) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });

    localStorage.setItem('valery-lang', lang);
  }

  langButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const lang = btn.getAttribute('data-lang');
      setLang(lang);
    });
  });

  // Initialize with saved language
  setLang(currentLang);

  /* ===== Cookie consent ===== */
  const cookieBanner = document.createElement('div');
  cookieBanner.className = 'cookie-banner';
  cookieBanner.innerHTML = `
    <p>Мы используем куки для улучшения работы сайта и анализа посещаемости. Продолжая пользоваться сайтом, вы соглашаетесь с нашей <a href="privacy.html" style="color: var(--accent); text-decoration: underline;">Политикой конфиденциальности</a>.</p>
    <div class="cookie-actions">
      <button class="cookie-btn cookie-btn--decline">Отклонить</button>
      <button class="cookie-btn cookie-btn--accept">Принять</button>
    </div>
  `;
  document.body.appendChild(cookieBanner);

  const accepted = localStorage.getItem('valery-cookies');
  if (accepted === 'true') {
    cookieBanner.style.display = 'none';
  }

  document.querySelector('.cookie-btn--accept').addEventListener('click', function () {
    localStorage.setItem('valery-cookies', 'true');
    cookieBanner.style.display = 'none';
  });

  document.querySelector('.cookie-btn--decline').addEventListener('click', function () {
    localStorage.setItem('valery-cookies', 'false');
    cookieBanner.style.display = 'none';
  });

  /* ===== Page transitions ===== */
  const transition = document.getElementById('page-transition');

  function startTransition(href) {
    if (!transition) return;
    transition.classList.add('is-active');
    setTimeout(function () {
      window.location.href = href;
    }, 400);
  }

  document.querySelectorAll('a[href]').forEach(function (link) {
    const href = link.getAttribute('href');
    if (!href) return;
    // Skip external links, mailto, tel, and anchors on same page
    if (href.startsWith('http') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('#')) return;
    link.addEventListener('click', function (e) {
      e.preventDefault();
      startTransition(href);
    });
  });

  // Fade in transition overlay on page load, then remove
  window.addEventListener('load', function () {
    if (transition) {
      transition.classList.remove('is-active');
    }
  });

  /* ===== Scroll reveal animations ===== */
  const revealElements = document.querySelectorAll('.reveal');

  function revealOnScroll() {
    const windowHeight = window.innerHeight;
    const elementVisible = 100;

    revealElements.forEach(function (el) {
      const elementTop = el.getBoundingClientRect().top;
      if (elementTop < windowHeight - elementVisible) {
        el.classList.add('is-visible');
      }
    });
  }

  window.addEventListener('scroll', revealOnScroll);
  window.addEventListener('load', revealOnScroll);
  revealOnScroll();

  /* ===== Dynamic content from admin panel ===== */
  const STORAGE_KEY = 'valery-admin-data';

  function getData(key) {
    const stored = localStorage.getItem(STORAGE_KEY);
    if (stored) {
      try {
        const parsed = JSON.parse(stored);
        return parsed[key];
      } catch (e) { return null; }
    }
    return null;
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  function renderHero() {
    const data = getData('hero');
    if (!data) return;

    const titleEl = document.getElementById('heroTitleEl');
    const subtitleEl = document.getElementById('heroSubtitleEl');
    const ctaBtn = document.querySelector('.btn-primary[data-ru]');

    if (titleEl && data.title) titleEl.textContent = data.title;
    if (subtitleEl && data.subtitle) subtitleEl.textContent = data.subtitle;
    if (ctaBtn && data.cta) {
      ctaBtn.textContent = data.cta;
      ctaBtn.setAttribute('data-ru', data.cta);
      ctaBtn.setAttribute('data-en', data.cta);
    }
  }

  function renderAboutCards() {
    const data = getData('about');
    if (!data || !Array.isArray(data)) return;

    const container = document.getElementById('aboutCardsContainer');
    if (!container) return;

    const cardImages = [
      'assets/about-2.webp',
      'assets/about-1.webp',
      'assets/about-3.webp',
      'assets/about-4.webp',
      'assets/about-2.webp',
      'assets/about-1.webp'
    ];

    container.innerHTML = '';
    data.forEach(function (item, i) {
      const card = document.createElement('div');
      card.className = 'about-card reveal';
      const imgSrc = cardImages[i % cardImages.length];
      const altText = item.title || 'About card';
      card.innerHTML = `
        <h3 class="about-card-title">${escapeHtml(item.title)}</h3>
        <p class="about-card-desc">${escapeHtml(item.desc)}</p>
        <div class="about-card-image"><img src="${imgSrc}" alt="${escapeHtml(altText)}"></div>
      `;
      container.appendChild(card);
    });

    // Re-init scroll reveal for new cards
    setTimeout(function () {
      revealOnScroll();
    }, 100);
  }

  function renderPricingCards() {
    const data = getData('pricing');
    if (!data || !Array.isArray(data)) return;

    const container = document.getElementById('pricingGridContainer');
    if (!container) return;

    container.innerHTML = '';
    data.forEach(function (item, i) {
      const isFeatured = i === 2 ? ' price-card--featured' : '';
      const badge = i === 2 ? '<div class="price-badge" data-ru="ВЫГОДНОЕ ПРЕДЛОЖЕНИЕ" data-en="GREAT OFFER">ВЫГОДНОЕ ПРЕДЛОЖЕНИЕ</div>' : '';
      cardHtml = `
        <div class="price-card${isFeatured}">
          ${badge}
          <div class="price-head">
            <span class="price-count">${escapeHtml(item.name)}</span>
            <span class="price-unit"></span>
          </div>
          <p class="price-desc">${escapeHtml(item.description)}</p>
          <div class="price-cost">${escapeHtml(item.price)}</div>
          <a href="https://api.whatsapp.com/send/?phone=996776950005&text&type=phone_number&app_absent=0" class="btn btn-outline price-btn" target="_blank" rel="noopener">Записаться</a>
        </div>
      `;
      container.insertAdjacentHTML('beforeend', cardHtml);
    });
  }

  function renderContactInfo() {
    const data = getData('contact');
    if (!data) return;

    // Update address
    const addrEls = document.querySelectorAll('.map-address');
    if (addrEls.length && (data.address1 || data.address2 || data.address3)) {
      addrEls[0].innerHTML = [
        data.address1 ? data.address1 : '',
        data.address2 ? data.address2 : '',
        data.address3 ? data.address3 : ''
      ].filter(Boolean).join('<br>');
    }

    // Update WhatsApp links
    const whatsappLinks = document.querySelectorAll('a[href*="api.whatsapp.com"]');
    if (whatsappLinks.length && data.whatsapp) {
      const phone = data.whatsapp.replace(/[^0-9]/g, '');
      whatsappLinks.forEach(function (link) {
        link.href = 'https://api.whatsapp.com/send/?phone=' + phone + '&text&type=phone_number&app_absent=0';
        link.textContent = data.whatsapp;
      });
    }

    // Update Instagram links
    const instagramLinks = document.querySelectorAll('a[href*="instagram.com"]');
    if (instagramLinks.length && data.instagram) {
      instagramLinks.forEach(function (link) {
        link.textContent = data.instagram;
      });
    }

    // Update hours
    const hoursEls = document.querySelectorAll('.hours-desc');
    if (hoursEls.length && data.hours) {
      hoursEls.forEach(function (el) {
        el.innerHTML = data.hours.replace(/\n/g, '<br>');
      });
    }

    // Update map link
    const mapLinks = document.querySelectorAll('.map-link');
    if (mapLinks.length && data.mapUrl) {
      mapLinks.forEach(function (link) {
        link.href = data.mapUrl;
      });
    }
  }

  // Initialize dynamic content on load
  window.addEventListener('load', function () {
    renderHero();
    renderAboutCards();
    renderPricingCards();
    renderContactInfo();
  });

})();
