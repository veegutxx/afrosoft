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
   * 3. Transparent-Before-Scroll Navbar & Scroll Progress Indicator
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

    const updateScrollState = () => {
      const y = window.scrollY || window.pageYOffset;
      if (nav) {
        const scrolled = y > 36;
        nav.classList.toggle('is-scrolled', scrolled);
        nav.classList.toggle('is-transparent', !scrolled);
      }

      if (progressBar) {
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const pct = docHeight > 0 ? Math.min(100, (y / docHeight) * 100) : 0;
        progressBar.style.width = pct + '%';
      }
    };

    window.addEventListener('scroll', updateScrollState, { passive: true });
    updateScrollState();
  }

  /* ----------------------------------------------------------------------
   * 4. 100vh Hero Carousel with Progress Timer & 3D Canvas Ripple Sync
   * ---------------------------------------------------------------------- */
  function initHeroCarousel() {
    const root = document.querySelector('[data-hero-carousel]');
    if (!root) return;

    const slides = Array.from(root.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(root.querySelectorAll('[data-hero-dot]'));
    const prevBtn = root.querySelector('[data-hero-prev]');
    const nextBtn = root.querySelector('[data-hero-next]');
    const progressFill = root.querySelector('[data-hero-progress]');
    const counterEl = root.querySelector('[data-hero-counter]');

    if (slides.length <= 1) return;

    let activeIndex = 0;
    let paused = false;
    const duration = 7000;
    let elapsed = 0;
    let lastTick = performance.now();

    function showSlide(index) {
      activeIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.classList.toggle('is-active', i === activeIndex);
        slide.setAttribute('aria-hidden', String(i !== activeIndex));
      });
      dots.forEach((dot, i) => {
        dot.classList.toggle('is-active', i === activeIndex);
        dot.classList.toggle('bg-afro-red', i === activeIndex);
        dot.classList.toggle('border-afro-red', i === activeIndex);
        dot.classList.toggle('bg-white/10', i !== activeIndex);
        dot.classList.toggle('border-white/30', i !== activeIndex);
        dot.setAttribute('aria-selected', String(i === activeIndex));
      });
      if (counterEl) {
        counterEl.textContent = String(activeIndex + 1).padStart(2, '0') + ' / ' + String(slides.length).padStart(2, '0');
      }
      elapsed = 0;
      if (window.AfroHeroCanvas && typeof window.AfroHeroCanvas.pulse === 'function') {
        window.AfroHeroCanvas.pulse(activeIndex);
      }
    }

    if (prevBtn) prevBtn.addEventListener('click', () => showSlide(activeIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showSlide(activeIndex + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));

    root.addEventListener('mouseenter', () => { paused = true; });
    root.addEventListener('mouseleave', () => { paused = false; lastTick = performance.now(); });

    function tick(now) {
      if (!paused && !document.hidden) {
        elapsed += now - lastTick;
        if (progressFill) {
          progressFill.style.width = Math.min(100, (elapsed / duration) * 100) + '%';
        }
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
    initScrollAnimations();
    initAjaxContactForms();
    initLiveReloadSync();
  });
})(window, document);
