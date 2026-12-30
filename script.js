/* =========================================
   Valery ballet — site scripts
   ========================================= */
(function () {
  'use strict';

  // Mobile menu toggle
  const toggle = document.querySelector('.nav-toggle');
  const menu = document.getElementById('nav-menu');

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

  /* ===== Language switcher (безопасный — не трогает изображения) ===== */
  const langButtons = document.querySelectorAll('.lang-btn');
  const savedLang = localStorage.getItem('valery-lang');
  const currentLang = savedLang === 'ru' || savedLang === 'en' ? savedLang : 'ru';

  function setLang(lang) {
    document.documentElement.lang = lang;

    document.querySelectorAll('[data-ru][data-en]').forEach(function (el) {
      const text = el.getAttribute('data-' + lang);
      if (!text) return;

      // Если в элементе есть img, picture, svg — меняем только текстовые узлы
      if (el.querySelector('img, picture, svg')) {
        const textNodes = Array.from(el.childNodes).filter(function (node) {
          return node.nodeType === Node.TEXT_NODE && node.textContent.trim();
        });

        if (textNodes.length > 0) {
          const plainText = text.replace(/<br\s*\/?>/gi, ' ').replace(/<[^>]+>/g, '').trim();
          textNodes[0].textContent = plainText;
          // Очищаем остальные текстовые узлы
          for (let i = 1; i < textNodes.length; i++) {
            textNodes[i].textContent = '';
          }
        }
        return;
      }

      // Обычный текст — заменяем содержимое
      el.innerHTML = text.replace(/<br\s*\/?>/gi, '<br>');
    });

    // Переключатель кнопок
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
    <p>Мы используем куки для улучшения работы сайта и анализа посещаемости. Продолжая пользоваться сайтом, вы соглашаетесь с нашей <a href="privacy.php" style="color: var(--accent); text-decoration: underline;">Политикой конфиденциальности</a>.</p>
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

  /* ===== Carousel (2 фото сразу, как в Instagram) ===== */
  (function () {
    const track = document.querySelector('.carousel-track');
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');

    if (!track || slides.length === 0) return;

    let currentPage = 0;

    function getSlidesPerView() {
      return window.innerWidth <= 640 ? 1 : 2;
    }

    function updateCarousel() {
      const spv = getSlidesPerView();
      const maxPage = Math.ceil(slides.length / spv) - 1;

      if (currentPage > maxPage) currentPage = maxPage;
      if (currentPage < 0) currentPage = 0;

      const offset = currentPage * spv * (100 / spv);
      track.style.transform = 'translateX(-' + offset + '%)';

      dots.forEach(function (dot, index) {
        dot.classList.toggle('active', index === currentPage);
      });
    }

    function nextPage() {
      const spv = getSlidesPerView();
      const maxPage = Math.ceil(slides.length / spv) - 1;
      if (currentPage < maxPage) {
        currentPage++;
        updateCarousel();
      }
    }

    function prevPage() {
      if (currentPage > 0) {
        currentPage--;
        updateCarousel();
      }
    }

    if (nextBtn) nextBtn.addEventListener('click', nextPage);
    if (prevBtn) prevBtn.addEventListener('click', prevPage);

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        currentPage = parseInt(dot.getAttribute('data-page'));
        updateCarousel();
      });
    });

    window.addEventListener('resize', function () {
      updateCarousel();
    });

    // Автопрокрутка каждые 6 секунд
    setInterval(nextPage, 6000);
  })();

})();