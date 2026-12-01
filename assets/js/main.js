/**
 * Afrosoft Holdings — Public Site Interaction & AJAX Live-Reload Engine
 */
(function (window, document) {
  'use strict';

  const cfg = window.AFROSOFT_CONFIG || { basePath: '', csrfToken: '', contentVersion: '1' };

  /* ----------------------------------------------------------------------
   * 1. Button Loading Animation Utility
   * ---------------------------------------------------------------------- */
  function setButtonLoading(btn, isLoading, loadingText) {
    if (!btn) return;
    if (isLoading) {
      if (!btn.dataset.originalHtml) {
        btn.dataset.originalHtml = btn.innerHTML;
      }
      btn.disabled = true;
      btn.classList.add('btn-loading');
      btn.innerHTML =
        '<span class="btn-spinner" aria-hidden="true"></span>' +
        '<span>' + (loadingText || 'Processing...') + '</span>';
    } else {
      btn.disabled = false;
      btn.classList.remove('btn-loading');
      if (btn.dataset.originalHtml) {
        btn.innerHTML = btn.dataset.originalHtml;
      }
      if (window.lucide) window.lucide.createIcons();
    }
  }
  window.setButtonLoading = setButtonLoading;

  /* ----------------------------------------------------------------------
   * 2. Theme Toggle (Light / Dark Mode)
   * ---------------------------------------------------------------------- */
  function initThemeToggle() {
    const buttons = document.querySelectorAll('[data-theme-toggle]');
    const updateIcons = () => {
      const isDark = document.documentElement.classList.contains('dark');
      buttons.forEach((btn) => {
        btn.setAttribute('aria-label', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
        const sun = btn.querySelector('[data-theme-sun]');
        const moon = btn.querySelector('[data-theme-moon]');
        if (sun && moon) {
          sun.classList.toggle('hidden', !isDark);
          moon.classList.toggle('hidden', isDark);
        }
      });
    };

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        try {
          localStorage.setItem('afrosoft-theme', isDark ? 'dark' : 'light');
        } catch (e) {}
        updateIcons();
      });
    });

    updateIcons();
  }

  /* ----------------------------------------------------------------------
   * 3. Smooth RAF-Optimized Transparent-to-Solid Navbar & Scroll Progress
   * ---------------------------------------------------------------------- */
  function initNavbarAndScroll() {
    const nav = document.getElementById('site-navbar');
    const progressBar = document.getElementById('scroll-progress-bar');
    const mobileBtn = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');

    if (mobileBtn && mobileDrawer) {
      mobileBtn.addEventListener('click', () => {
        const open = mobileDrawer.classList.toggle('hidden');
        mobileBtn.setAttribute('aria-expanded', String(!open));
      });
    }

    let isScrolled = false;
    let ticking = false;

    const applyScrollState = () => {
      ticking = false;
      const y = window.scrollY || window.pageYOffset;

      if (nav) {
        // Hysteresis prevents rapid flicker around the threshold
        if (!isScrolled && y > 48) {
          isScrolled = true;
          nav.classList.add('is-scrolled');
          nav.classList.remove('is-transparent');
        } else if (isScrolled && y < 20) {
          isScrolled = false;
          nav.classList.remove('is-scrolled');
          nav.classList.add('is-transparent');
        }
      }

      if (progressBar) {
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const pct = docHeight > 0 ? Math.min(100, (y / docHeight) * 100) : 0;
        progressBar.style.width = pct + '%';
      }
    };

    const onScroll = () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(applyScrollState);
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    applyScrollState();
  }

  /* ----------------------------------------------------------------------
   * 4. 100vh Seamless Hero Carousel (Autoplay + 3D Silk Wave Pulse Sync)
   * ---------------------------------------------------------------------- */
  function initHeroCarousel() {
    const root = document.querySelector('[data-hero-carousel]');
    if (!root) return;

    const slides = Array.from(root.querySelectorAll('[data-hero-slide]'));
    if (slides.length <= 1) return;

    let activeIndex = 0;
    let paused = false;
    const duration = 6800;
    let elapsed = 0;
    let lastTick = performance.now();

    function showSlide(index) {
      activeIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === activeIndex);
        slide.setAttribute('aria-hidden', String(i !== activeIndex));
      });
      elapsed = 0;
      if (window.AfroHeroCanvas && typeof window.AfroHeroCanvas.pulse === 'function') {
        window.AfroHeroCanvas.pulse(activeIndex);
      }
    }

    root.addEventListener('mouseenter', () => { paused = true; });
    root.addEventListener('mouseleave', () => { paused = false; lastTick = performance.now(); });

    function tick(now) {
      if (!paused && !document.hidden) {
        elapsed += now - lastTick;
        if (elapsed >= duration) {
          showSlide(activeIndex + 1);
        }
      }
      lastTick = now;
      requestAnimationFrame(tick);
    }

    showSlide(0);
    requestAnimationFrame(tick);
  }

  /* ----------------------------------------------------------------------
   * 4B. Manual Static Carousels (Services 3+20% peek & Accolades Carousel)
   * ---------------------------------------------------------------------- */
  function initStaticCarousels() {
    document.querySelectorAll('[data-static-carousel]').forEach((root) => {
      const viewport = root.querySelector('[data-carousel-viewport]');
      const track = root.querySelector('[data-carousel-track]');
      const prevBtn = root.querySelector('[data-carousel-prev]');
      const nextBtn = root.querySelector('[data-carousel-next]');
      if (!viewport || !track) return;

      const cards = Array.from(track.children);
      if (!cards.length) return;

      let currentIndex = 0;

      function getStepAndMax() {
        const cardRect = cards[0].getBoundingClientRect();
        const style = window.getComputedStyle(track);
        const gap = parseFloat(style.columnGap || style.gap || '24') || 24;
        const step = cardRect.width + gap;
        const maxOffset = Math.max(0, track.scrollWidth - viewport.clientWidth);
        const maxIndex = step > 0 ? Math.ceil(maxOffset / step) : 0;
        return { step, maxOffset, maxIndex };
      }

      function update() {
        const { step, maxOffset, maxIndex } = getStepAndMax();
        currentIndex = Math.max(0, Math.min(currentIndex, maxIndex));
        const offset = Math.min(currentIndex * step, maxOffset);
        track.style.transform = 'translate3d(-' + offset + 'px, 0, 0)';

        if (prevBtn) {
          const atStart = offset <= 1;
          prevBtn.disabled = atStart;
          prevBtn.classList.toggle('opacity-40', atStart);
          prevBtn.classList.toggle('cursor-not-allowed', atStart);
        }
        if (nextBtn) {
          const atEnd = offset >= maxOffset - 2;
          nextBtn.disabled = atEnd;
          nextBtn.classList.toggle('opacity-40', atEnd);
          nextBtn.classList.toggle('cursor-not-allowed', atEnd);
        }
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', () => {
          currentIndex -= 1;
          update();
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', () => {
          currentIndex += 1;
          update();
        });
      }

      window.addEventListener('resize', update);
      requestAnimationFrame(update);
    });
  }

  /* ----------------------------------------------------------------------
   * 5. Scroll Reveal Animations (IntersectionObserver + GSAP Enhancement)
   * ---------------------------------------------------------------------- */
  function initScrollAnimations() {
    document.documentElement.classList.add('js-animate');
    const items = document.querySelectorAll('.reveal-up');

    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const delay = Number(entry.target.dataset.delay || 0);
              setTimeout(() => {
                entry.target.classList.add('is-visible');
              }, delay);
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
      );
      items.forEach((el) => observer.observe(el));
    } else {
      items.forEach((el) => el.classList.add('is-visible'));
    }

    // Animated telemetry counters
    const counters = document.querySelectorAll('[data-count-to]');
    if (counters.length && 'IntersectionObserver' in window) {
      const cObs = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = parseInt(el.dataset.countTo, 10);
            const suffix = el.dataset.countSuffix || '';
            if (isNaN(target)) return;
            let start = 0;
            const step = Math.max(1, Math.ceil(target / 36));
            const timer = setInterval(() => {
              start += step;
              if (start >= target) {
                el.textContent = target + suffix;
                clearInterval(timer);
              } else {
                el.textContent = start + suffix;
              }
            }, 24);
            cObs.unobserve(el);
          });
        },
        { threshold: 0.3 }
      );
      counters.forEach((c) => cObs.observe(c));
    }
  }

  /* ----------------------------------------------------------------------
   * 6. AJAX Contact Forms (Home & /contact/)
   * ---------------------------------------------------------------------- */
  function initAjaxContactForms() {
    const forms = document.querySelectorAll('[data-ajax-contact]');
    forms.forEach((form) => {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = form.querySelector('button[type="submit"]');
        setButtonLoading(submitBtn, true, 'Transmitting...');

        const fd = new FormData(form);
        const payload = Object.fromEntries(fd.entries());
        payload.csrf_token = cfg.csrfToken;

        try {
          const res = await fetch(cfg.basePath + '/api/contact.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': cfg.csrfToken,
            },
            body: JSON.stringify(payload),
          });
          const data = await res.json();
          if (data.success) {
            form.reset();
            await window.AfroAlert.success('Transmission Received', data.message, 'Done');
          } else {
            await window.AfroAlert.error('Validation Required', data.message || 'Please review your inputs.');
          }
        } catch (err) {
          await window.AfroAlert.error('Network Error', 'Could not reach Afrosoft servers. Please retry.');
        } finally {
          setButtonLoading(submitBtn, false);
        }
      });
    });
  }

  /* ----------------------------------------------------------------------
   * 7. Live-Reload Polling (Detects CMS updates & refreshes seamlessly)
   * ---------------------------------------------------------------------- */
  function initLiveReloadSync() {
    let knownVersion = String(cfg.contentVersion || '');
    if (!knownVersion) return;

    setInterval(async () => {
      if (document.hidden) return;
      try {
        const res = await fetch(cfg.basePath + '/api/public.php?action=version', { cache: 'no-store' });
        const json = await res.json();
        if (json.success && json.version && String(json.version) !== knownVersion) {
          knownVersion = String(json.version);
          if (typeof window.onAfroLiveReload === 'function') {
            window.onAfroLiveReload(knownVersion);
            if (window.AfroAlert) {
              window.AfroAlert.toast('Live content synchronized from Afrosoft CMS.', 'success');
            }
          } else {
            if (window.AfroAlert) {
              window.AfroAlert.toast('New CMS update published — refreshing page...', 'success');
            }
            setTimeout(() => window.location.reload(), 1200);
          }
        }
      } catch (e) {
        // Silent retry on next poll
      }
    }, 15000);
  }

  /* ----------------------------------------------------------------------
   * 8. Initialize Lucide Icons & All Modules
   * ---------------------------------------------------------------------- */
  document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
      window.lucide.createIcons();
    }
    initThemeToggle();
    initNavbarAndScroll();
    initHeroCarousel();
    initStaticCarousels();
    initScrollAnimations();
    initAjaxContactForms();
    initLiveReloadSync();
  });
})(window, document);
