<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slides           = $pdo->query("SELECT * FROM hero_slides WHERE status = 'published' ORDER BY sort_order ASC, id ASC")->fetchAll();
$pillars          = $pdo->query("SELECT * FROM services WHERE status = 'published' AND category = 'pillar' ORDER BY sort_order ASC, id ASC")->fetchAll();
$featuredProjects = $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY featured DESC, sort_order ASC LIMIT 6")->fetchAll();
$accolades        = $pdo->query("SELECT * FROM accolades WHERE status = 'published' ORDER BY year DESC, sort_order ASC")->fetchAll();

$pageTitle       = setting($siteSettings, 'site_name', 'Afrosoft Holdings') . ' — The Home of Software Solutions';
$pageDescription = setting($siteSettings, 'site_description');
$activeNav       = 'home';
$loadHeroCanvas  = true;

require __DIR__ . '/includes/header.php';
?>

<!-- =======================================================================
     100VH HERO CAROUSEL — FLOWING 3D SILK WAVE CANVAS & CENTERED EDITORIAL
======================================================================= -->
<section id="top" class="relative h-screen min-h-[680px] w-full overflow-hidden bg-afro-blue-dark text-white" data-hero-carousel aria-label="Afrosoft Solutions Showcase">
  <!-- Flowing 3D Harmonic Silk Wave Ribbon Canvas (Afrosoft Navy / Crimson / Slate) -->
  <canvas id="afro-hero-canvas" class="absolute inset-0 h-full w-full pointer-events-none" aria-hidden="true"></canvas>

  <!-- Subtle Solid Alpha Readability Veil (Zero Gradients) -->
  <div class="absolute inset-0 bg-[#080a20]/35 pointer-events-none" aria-hidden="true"></div>

  <!-- Hero Content Stage -->
  <div class="relative z-10 mx-auto flex h-full max-w-6xl flex-col justify-between px-4 pt-28 pb-10 sm:px-6 lg:px-8">
    <!-- Top Spacer for Visual Centering -->
    <div aria-hidden="true"></div>

    <!-- Centered Slides Stage -->
    <div class="relative my-auto py-8 text-center">
      <?php foreach ($slides as $i => $slide):
        $isFirst = ($i === 0);
        $rawPrimary = $slide['primary_cta_url'] === '#flagship-solutions' ? '#core-pillars' : $slide['primary_cta_url'];
        $pUrl = str_starts_with($rawPrimary, 'http') || str_starts_with($rawPrimary, '#')
          ? $rawPrimary
          : app_url($rawPrimary);
        $pExt = str_starts_with($rawPrimary, 'http');

        $rawSecondary = $slide['secondary_cta_url'] ?? '';
        $sUrl = $rawSecondary
          ? (str_starts_with($rawSecondary, 'http') || str_starts_with($rawSecondary, '#')
              ? $rawSecondary
              : app_url($rawSecondary))
          : '';
        $sExt = $rawSecondary && str_starts_with($rawSecondary, 'http');
      ?>
        <article
          class="hero-slide <?= $isFirst ? 'is-active' : '' ?> mx-auto max-w-4xl items-center text-center"
          data-hero-slide
          aria-hidden="<?= $isFirst ? 'false' : 'true' ?>"
        >
          <?php if ($isFirst): ?>
            <h1 class="font-display text-4xl font-bold leading-[1.1] tracking-[-0.025em] text-white sm:text-5xl lg:text-6xl xl:text-[64px]">
              <?= e($slide['title']) ?>
            </h1>
          <?php else: ?>
            <h2 class="font-display text-4xl font-bold leading-[1.1] tracking-[-0.025em] text-white sm:text-5xl lg:text-6xl xl:text-[64px]">
              <?= e($slide['title']) ?>
            </h2>
          <?php endif; ?>

          <p class="mt-6 mx-auto max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">
            <?= e($slide['subtitle']) ?>
          </p>

          <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
            <a
              href="<?= e($pUrl) ?>"
              <?= $pExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
              class="btn-primary group px-7 py-3.5"
            >
              <span><?= e($slide['primary_cta_label']) ?></span>
              <i data-lucide="<?= $pExt ? 'arrow-up-right' : 'arrow-right' ?>" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1"></i>
            </a>

            <?php if (!empty($slide['secondary_cta_label']) && $sUrl): ?>
              <a
                href="<?= e($sUrl) ?>"
                <?= $sExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                class="btn-outline-light group px-7 py-3.5"
              >
                <span><?= e($slide['secondary_cta_label']) ?></span>
                <i data-lucide="<?= $sExt ? 'external-link' : 'chevron-right' ?>" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5"></i>
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Bottom Centered Explore Solutions Cue -->
    <div class="flex justify-center pb-2">
      <a
        href="#core-pillars"
        class="inline-flex items-center gap-2 text-xs font-medium tracking-wider uppercase text-white/75 transition-all duration-300 hover:text-white group"
      >
        <span>Explore Solutions</span>
        <i data-lucide="arrow-down" class="h-4 w-4 transition-transform duration-300 group-hover:translate-y-1"></i>
      </a>
    </div>
  </div>
</section>

<!-- =======================================================================
     01 // CORE CAPABILITIES — STATIC MANUAL CAROUSEL (3 FULL + 20% PEEK)
======================================================================= -->
<section id="core-pillars" class="py-24 bg-white dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]" data-static-carousel>
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-14 reveal-up">
      <div class="max-w-2xl">
        <p class="section-kicker mb-4">01 / CORE CAPABILITIES</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
          Engineered for Mission-Critical Scale Across Africa
        </h2>
        <p class="mt-4 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
          Deeply integrated engineering disciplines delivering secure, scalable, and customisable software infrastructure for banks, governments, MNOs, and enterprises.
        </p>
      </div>

      <!-- Manual Static Carousel Controls -->
      <div class="flex items-center gap-2.5 shrink-0">
        <button
          type="button"
          data-carousel-prev
          aria-label="Previous services"
          class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-afro-gray-border bg-white text-afro-blue transition-colors hover:border-afro-blue hover:bg-afro-blue hover:text-white dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white dark:hover:border-afro-red dark:hover:bg-afro-red"
        >
          <i data-lucide="chevron-left" class="h-5 w-5"></i>
        </button>
        <button
          type="button"
          data-carousel-next
          aria-label="Next services"
          class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-afro-gray-border bg-white text-afro-blue transition-colors hover:border-afro-blue hover:bg-afro-blue hover:text-white dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white dark:hover:border-afro-red dark:hover:bg-afro-red"
        >
          <i data-lucide="chevron-right" class="h-5 w-5"></i>
        </button>
      </div>
    </div>

    <!-- 3 Full Cards + ~20% Peek Static Carousel -->
    <div class="carousel-viewport py-2" data-carousel-viewport>
      <div class="carousel-track" data-carousel-track>
        <?php foreach ($pillars as $idx => $pillar):
          $href = $pillar['cta_url'] ? (str_starts_with($pillar['cta_url'], 'http') ? $pillar['cta_url'] : app_url($pillar['cta_url'])) : app_url('/our-work/');
          $isExt = $pillar['cta_url'] && str_starts_with($pillar['cta_url'], 'http');
        ?>
          <article class="service-carousel-card arch-card p-8 sm:p-9 flex flex-col items-center text-center justify-between group">
            <div class="flex flex-col items-center">
              <span class="mb-7 inline-flex h-16 w-16 items-center justify-center rounded-xl border border-afro-gray-border bg-afro-gray-light text-afro-blue transition-colors duration-300 group-hover:border-afro-red group-hover:bg-afro-red group-hover:text-white dark:border-[#242a63] dark:bg-afro-blue-dark dark:text-white">
                <i data-lucide="<?= e($pillar['icon'] ?: 'cpu') ?>" class="h-8 w-8"></i>
              </span>
              <h3 class="font-display text-xl font-bold text-afro-blue dark:text-white group-hover:text-afro-red dark:group-hover:text-[#f06568] transition-colors">
                <?= e($pillar['title']) ?>
              </h3>
              <p class="mt-3.5 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                <?= e($pillar['description']) ?>
              </p>
            </div>

            <div class="mt-8 pt-5 w-full border-t border-afro-gray-border dark:border-[#1e2352] flex justify-center">
              <a
                href="<?= e($href) ?>"
                <?= $isExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-afro-blue group-hover:text-afro-red dark:text-white transition-colors"
              >
                <span><?= e($pillar['cta_label'] ?: 'Explore') ?></span>
                <i data-lucide="<?= $isExt ? 'arrow-up-right' : 'arrow-right' ?>" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- =======================================================================
     02 // SOFTWARE FOR AFRICA — ENTERPRISE FOOTPRINT BAND (SOLID NAVY)
======================================================================= -->
<section class="bg-afro-blue text-white py-20 border-b border-white/10 dark:bg-afro-blue-surface">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-5 reveal-up">
        <p class="section-kicker-light">02 / SOFTWARE · SOLUTIONS · SYNERGIES</p>
        <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-[-0.025em]">
          SOFTWARE FOR AFRICA
        </h2>
        <p class="text-sm sm:text-base leading-relaxed text-white/75 max-w-xl">
          Established in April 1999 in Harare and expanded across Zambia and Tanzania, Afrosoft Holdings engineers commercial and public-sector systems anchored by an ISO 9001 Quality Management System.
        </p>
        <div class="pt-2 flex flex-wrap gap-4">
          <a href="<?= e(app_url('/about/')) ?>" class="btn-primary">
            <span>Our Story &amp; Footprint</span>
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </a>
          <a href="<?= e(app_url('/quality-policy/')) ?>" class="btn-outline-light">
            <span>ISO 9001 Policy</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4 reveal-up" data-delay="120">
        <div class="rounded-xl border border-white/15 bg-white/5 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/60">Heritage</div>
          <div class="mt-2 font-display text-3xl font-bold text-white">Est. 1999</div>
          <div class="mt-1 text-xs text-white/65">Harare, Zimbabwe Headquarters</div>
        </div>
        <div class="rounded-xl border border-white/15 bg-white/5 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/60">Regional Reach</div>
          <div class="mt-2 font-display text-3xl font-bold text-white">ZW · ZM · TZ</div>
          <div class="mt-1 text-xs text-white/65">Serving Southern &amp; East Africa</div>
        </div>
        <div class="rounded-xl border border-white/15 bg-white/5 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/60">Enterprise Focus</div>
          <div class="mt-2 font-display text-2xl font-bold text-white">Public &amp; Private</div>
          <div class="mt-1 text-xs text-white/65">Banking, GovTech, Telecoms &amp; Health</div>
        </div>
        <div class="rounded-xl border border-afro-red bg-afro-red/20 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/80">Quality Standard</div>
          <div class="mt-2 font-display text-3xl font-bold text-white">ISO 9001</div>
          <div class="mt-1 text-xs text-white/75">Certified Quality Management</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =======================================================================
     03 // DEPLOYED ARCHITECTURE — SELECTED SYSTEMS
======================================================================= -->
<section class="py-24 bg-white dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14 reveal-up">
      <div>
        <p class="section-kicker mb-4">03 / DEPLOYED ARCHITECTURE</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
          Selected Systems &amp; Case Implementations
        </h2>
      </div>
      <a href="<?= e(app_url('/our-work/')) ?>" class="btn-outline self-start md:self-auto">
        <span>View our Work</span>
        <i data-lucide="arrow-right" class="h-4 w-4"></i>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($featuredProjects as $idx => $proj): ?>
        <article class="arch-card overflow-hidden flex flex-col justify-between group reveal-up" data-delay="<?= $idx * 70 ?>">
          <div>
            <div class="relative h-52 overflow-hidden bg-afro-blue-dark border-b border-afro-gray-border dark:border-[#1e2352]">
              <img
                src="<?= e(app_url($proj['image_url'])) ?>"
                alt="<?= e($proj['title']) ?>"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
              >
              <div class="absolute top-3 left-3 rounded-md bg-afro-blue/95 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-white">
                <?= e($proj['category']) ?>
              </div>
            </div>
            <div class="p-6">
              <div class="text-xs font-medium text-afro-gray mb-1.5">
                <?= e($proj['sector'] ?: 'Enterprise Solution') ?>
              </div>
              <h3 class="font-display text-xl font-bold text-afro-blue dark:text-white group-hover:text-afro-red dark:group-hover:text-[#f06568] transition-colors">
                <?= e($proj['title']) ?>
              </h3>
              <p class="mt-2.5 text-sm leading-relaxed text-slate-600 dark:text-slate-300 line-clamp-3">
                <?= e($proj['summary']) ?>
              </p>
            </div>
          </div>

          <div class="px-6 pb-6 pt-4 border-t border-afro-gray-border dark:border-[#1e2352] flex items-center justify-end">
            <a href="<?= e(app_url('/our-work/')) ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-afro-blue hover:text-afro-red dark:text-white transition-colors">
              <span>Inspect System</span>
              <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =======================================================================
     04 // INDUSTRY ACCOLADES — HORIZONTAL CAROUSEL
======================================================================= -->
<section class="py-24 bg-afro-gray-light dark:bg-[#0b0e29] border-b border-afro-gray-border dark:border-[#1e2352]" data-static-carousel>
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-14 reveal-up">
      <div class="max-w-2xl">
        <p class="section-kicker mb-4">04 / INDUSTRY ACCOLADES</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
          Recognised Across Zimbabwe &amp; Africa
        </h2>
        <p class="mt-4 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
          Since 1999 Afrosoft has developed relationships, systems, and skills capacity resulting in a national ICT brand honoured by the Zimbabwean Government, Private Sector, and Continental Institutions.
        </p>
      </div>

      <div class="flex items-center gap-2.5 shrink-0">
        <button
          type="button"
          data-carousel-prev
          aria-label="Previous accolades"
          class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-afro-gray-border bg-white text-afro-blue transition-colors hover:border-afro-blue hover:bg-afro-blue hover:text-white dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white dark:hover:border-afro-red dark:hover:bg-afro-red"
        >
          <i data-lucide="chevron-left" class="h-5 w-5"></i>
        </button>
        <button
          type="button"
          data-carousel-next
          aria-label="Next accolades"
          class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-afro-gray-border bg-white text-afro-blue transition-colors hover:border-afro-blue hover:bg-afro-blue hover:text-white dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white dark:hover:border-afro-red dark:hover:bg-afro-red"
        >
          <i data-lucide="chevron-right" class="h-5 w-5"></i>
        </button>
      </div>
    </div>

    <div class="carousel-viewport py-2" data-carousel-viewport>
      <div class="carousel-track" data-carousel-track>
        <?php foreach ($accolades as $award): ?>
          <article class="accolade-carousel-card arch-card p-7 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between border-b border-afro-gray-border dark:border-[#1e2352] pb-4 mb-5">
                <span class="font-display text-3xl font-bold text-afro-red"><?= e((string)$award['year']) ?></span>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-afro-gray-light text-afro-blue dark:bg-afro-blue-dark dark:text-slate-200">
                  <i data-lucide="award" class="h-5 w-5"></i>
                </span>
              </div>
              <h3 class="font-display text-lg font-bold uppercase tracking-tight text-afro-blue dark:text-white">
                <?= e($award['title']) ?>
              </h3>
            </div>
            <p class="mt-6 pt-4 border-t border-afro-gray-border dark:border-[#1e2352] text-xs leading-relaxed text-slate-500 dark:text-slate-400">
              <?= e($award['awarding_body']) ?>
            </p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- =======================================================================
     05 // CAREERS CTA BAND (SOLID NAVY)
======================================================================= -->
<section class="bg-afro-blue text-white dark:bg-afro-blue-surface">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
      <div class="max-w-2xl reveal-up">
        <p class="section-kicker-light mb-4">05 / CAREERS AT AFROSOFT</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em]">
          Join Our Ever-Expanding Team of Engineers &amp; Innovators
        </h2>
        <p class="mt-4 text-sm sm:text-base text-white/75">
          Apply for the engineering, architecture, or business development role that matches your career, dreams, and qualifications.
        </p>
      </div>
      <div class="shrink-0 reveal-up" data-delay="100">
        <a href="<?= e(app_url('/careers/')) ?>" class="btn-primary px-8 py-3.5">
          <span>View Open Posts</span>
          <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
