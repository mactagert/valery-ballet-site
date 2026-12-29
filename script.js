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
})();
