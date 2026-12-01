<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slides           = $pdo->query("SELECT * FROM hero_slides WHERE status = 'published' ORDER BY sort_order ASC, id ASC")->fetchAll();
$pillars          = $pdo->query("SELECT * FROM services WHERE status = 'published' AND category = 'pillar' ORDER BY sort_order ASC, id ASC")->fetchAll();
$flagships        = $pdo->query("SELECT * FROM services WHERE status = 'published' AND category = 'flagship' ORDER BY sort_order ASC, id ASC")->fetchAll();
$featuredProjects = $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY featured DESC, sort_order ASC LIMIT 6")->fetchAll();
$accolades        = $pdo->query("SELECT * FROM accolades WHERE status = 'published' ORDER BY year DESC, sort_order ASC")->fetchAll();
$openJobsCount    = (int)$pdo->query("SELECT COUNT(*) FROM careers WHERE status = 'open'")->fetchColumn();

$pageTitle       = setting($siteSettings, 'site_name', 'Afrosoft Holdings') . ' — The Home of Software Solutions';
$pageDescription = setting($siteSettings, 'site_description');
$activeNav       = 'home';
$loadHeroCanvas  = true;

require __DIR__ . '/includes/header.php';
?>

<!-- =======================================================================
     100VH HERO CAROUSEL WITH INTERACTIVE 3D ARCHITECTURAL CANVAS
======================================================================= -->
<section id="top" class="relative h-screen min-h-[680px] w-full overflow-hidden bg-afro-blue-dark text-white" data-hero-carousel aria-label="Afrosoft Solutions Showcase">
  <!-- Distinct Three.js 3D Voxel Matrix & Orbital Telemetry Canvas -->
  <canvas id="afro-hero-canvas" class="absolute inset-0 h-full w-full pointer-events-none" aria-hidden="true"></canvas>

  <!-- Crisp Solid Alpha Framing Overlay (Zero Gradients) -->
  <div class="absolute inset-0 bg-[#080a20]/60 pointer-events-none" aria-hidden="true"></div>

  <!-- Architectural Left/Right Hairline Vertical Guides -->
  <div class="pointer-events-none absolute inset-y-0 left-8 hidden xl:block w-px bg-white/10" aria-hidden="true"></div>
  <div class="pointer-events-none absolute inset-y-0 right-8 hidden xl:block w-px bg-white/10" aria-hidden="true"></div>

  <!-- Hero Content Stage -->
  <div class="relative z-10 mx-auto flex h-full max-w-7xl flex-col justify-between px-4 pt-28 pb-10 sm:px-6 lg:px-8">
    <!-- Top Live Status Strip -->
    <div class="flex items-center justify-between border-b border-white/10 pb-4">
      <div class="flex items-center gap-2.5 text-xs font-medium tracking-wider text-white/75">
        <span class="h-2 w-2 rounded-full bg-afro-red live-indicator inline-block"></span>
        <span>SOFTWARE FOR AFRICA · HARARE · LUSAKA · DAR ES SALAAM</span>
      </div>
      <div class="hidden sm:flex items-center gap-4 font-mono text-[11px] uppercase tracking-[0.18em] text-white/65">
        <span>ISO 9001 QMS</span>
        <span class="text-white/25">|</span>
        <span data-hero-counter>01 / <?= str_pad((string)count($slides), 2, '0', STR_PAD_LEFT) ?></span>
      </div>
    </div>

    <!-- Slides Viewport -->
    <div class="relative my-auto py-8">
      <?php foreach ($slides as $i => $slide):
        $isFirst = ($i === 0);
        $pUrl = str_starts_with($slide['primary_cta_url'], 'http') || str_starts_with($slide['primary_cta_url'], '#')
          ? $slide['primary_cta_url']
          : app_url($slide['primary_cta_url']);
        $pExt = str_starts_with($slide['primary_cta_url'], 'http');
        $sUrl = $slide['secondary_cta_url']
          ? (str_starts_with($slide['secondary_cta_url'], 'http') || str_starts_with($slide['secondary_cta_url'], '#')
              ? $slide['secondary_cta_url']
              : app_url($slide['secondary_cta_url']))
          : '';
        $sExt = $slide['secondary_cta_url'] && str_starts_with($slide['secondary_cta_url'], 'http');
      ?>
        <article
          class="hero-slide <?= $isFirst ? 'is-active' : '' ?> max-w-4xl"
          data-hero-slide
          aria-hidden="<?= $isFirst ? 'false' : 'true' ?>"
        >
          <p class="section-kicker-light mb-6"><?= e($slide['kicker']) ?></p>

          <?php if ($isFirst): ?>
            <h1 class="font-display text-4xl font-bold leading-[1.08] tracking-[-0.025em] text-white sm:text-5xl lg:text-6xl xl:text-[64px]">
              <?= e($slide['title']) ?>
            </h1>
          <?php else: ?>
            <h2 class="font-display text-4xl font-bold leading-[1.08] tracking-[-0.025em] text-white sm:text-5xl lg:text-6xl xl:text-[64px]">
              <?= e($slide['title']) ?>
            </h2>
          <?php endif; ?>

          <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">
            <?= e($slide['subtitle']) ?>
          </p>

          <div class="mt-9 flex flex-wrap items-center gap-4">
            <a
              href="<?= e($pUrl) ?>"
              <?= $pExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
              class="btn-primary group"
            >
              <span><?= e($slide['primary_cta_label']) ?></span>
              <i data-lucide="<?= $pExt ? 'arrow-up-right' : 'arrow-right' ?>" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1"></i>
            </a>

            <?php if (!empty($slide['secondary_cta_label']) && $sUrl): ?>
              <a
                href="<?= e($sUrl) ?>"
                <?= $sExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                class="btn-outline-light group"
              >
                <span><?= e($slide['secondary_cta_label']) ?></span>
                <i data-lucide="<?= $sExt ? 'external-link' : 'chevron-right' ?>" class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5"></i>
              </a>
            <?php endif; ?>

            <?php if (!empty($slide['telemetry_label']) && !empty($slide['telemetry_value'])): ?>
              <div class="hidden md:flex items-center gap-3 border-l border-white/20 pl-5 ml-2">
                <div>
                  <div class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/55"><?= e($slide['telemetry_label']) ?></div>
                  <div class="text-xs font-semibold text-white mt-0.5"><?= e($slide['telemetry_value']) ?></div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Bottom Carousel Controls & Pillar Quick Bar -->
    <div class="space-y-4">
      <!-- Progress line -->
      <div class="h-[2px] w-full rounded-full bg-white/15 overflow-hidden">
        <div data-hero-progress class="h-full w-0 rounded-full bg-afro-red"></div>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
        <!-- Numbered Slide Tabs -->
        <div class="flex items-center gap-2" role="tablist" aria-label="Select Hero Slide">
          <?php foreach ($slides as $i => $slide): ?>
            <button
              type="button"
              data-hero-dot
              role="tab"
              aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
              aria-label="Slide <?= $i + 1 ?>"
              class="h-9 px-3.5 rounded-lg border font-mono text-xs font-semibold transition-colors <?= $i === 0 ? 'bg-afro-red border-afro-red text-white' : 'bg-white/10 border-white/30 text-white/75 hover:border-white hover:text-white' ?>"
            >
              <?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <!-- Prev / Next & Scroll Indicator -->
        <div class="flex items-center gap-3">
          <a href="#core-pillars" class="hidden md:inline-flex items-center gap-2 text-xs font-medium tracking-wide text-white/70 hover:text-white transition-colors mr-3">
            <span>Explore Solutions</span>
            <i data-lucide="arrow-down" class="h-3.5 w-3.5"></i>
          </a>
          <button
            type="button"
            data-hero-prev
            aria-label="Previous slide"
            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/25 bg-white/5 text-white transition-colors hover:border-white hover:bg-white hover:text-afro-blue"
          >
            <i data-lucide="chevron-left" class="h-4 w-4"></i>
          </button>
          <button
            type="button"
            data-hero-next
            aria-label="Next slide"
            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/25 bg-white/5 text-white transition-colors hover:border-white hover:bg-white hover:text-afro-blue"
          >
            <i data-lucide="chevron-right" class="h-4 w-4"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =======================================================================
     01 // CORE ENGINEERING PILLARS
======================================================================= -->
<section id="core-pillars" class="py-24 bg-white dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-14 reveal-up">
      <div class="lg:col-span-7">
        <p class="section-kicker mb-4">01 / CORE CAPABILITIES</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
          Engineered for Mission-Critical Scale Across Africa
        </h2>
      </div>
      <div class="lg:col-span-5">
        <p class="text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
          Five deeply integrated engineering disciplines delivering secure, scalable, and customisable software infrastructure for banks, governments, MNOs, and enterprises.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
      <?php foreach ($pillars as $idx => $pillar):
        $specs = json_decode((string)$pillar['specs_json'], true) ?: [];
        $href = $pillar['cta_url'] ? (str_starts_with($pillar['cta_url'], 'http') ? $pillar['cta_url'] : app_url($pillar['cta_url'])) : app_url('/our-work/');
        $isExt = $pillar['cta_url'] && str_starts_with($pillar['cta_url'], 'http');
      ?>
        <div class="arch-card p-6 flex flex-col justify-between reveal-up group" data-delay="<?= $idx * 70 ?>">
          <div>
            <div class="flex items-center justify-between mb-6">
              <span class="font-mono text-xs font-semibold text-afro-gray"><?= e($pillar['code']) ?></span>
              <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-afro-gray-border bg-afro-gray-light text-afro-blue transition-colors group-hover:border-afro-red group-hover:bg-afro-red group-hover:text-white dark:border-[#242a63] dark:bg-afro-blue-dark dark:text-white">
                <i data-lucide="<?= e($pillar['icon'] ?: 'cpu') ?>" class="h-4 w-4"></i>
              </span>
            </div>
            <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white group-hover:text-afro-red dark:group-hover:text-[#f06568] transition-colors">
              <?= e($pillar['title']) ?>
            </h3>
            <p class="mt-2.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
              <?= e($pillar['description']) ?>
            </p>
          </div>

          <div class="mt-6 pt-5 border-t border-afro-gray-border dark:border-[#1e2352]">
            <?php if (!empty($specs)): ?>
              <ul class="space-y-1.5 mb-5">
                <?php foreach (array_slice($specs, 0, 3) as $sp): ?>
                  <li class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-afro-red inline-block"></span>
                    <span><?= e($sp) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <a
              href="<?= e($href) ?>"
              <?= $isExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
              class="inline-flex items-center gap-1.5 text-xs font-semibold text-afro-blue group-hover:text-afro-red dark:text-white transition-colors"
            >
              <span><?= e($pillar['cta_label'] ?: 'Explore') ?></span>
              <i data-lucide="<?= $isExt ? 'arrow-up-right' : 'arrow-right' ?>" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1"></i>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =======================================================================
     02 // SOFTWARE FOR AFRICA — ENGINEERING TELEMETRY BAND (SOLID NAVY)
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

      <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-4 reveal-up" data-delay="120">
        <div class="rounded-xl border border-white/15 bg-white/5 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/60">Established</div>
          <div class="mt-2 font-display text-4xl font-bold text-white" data-count-to="1999">1999</div>
          <div class="mt-1 text-xs text-white/65">Harare, Zimbabwe HQ</div>
        </div>
        <div class="rounded-xl border border-white/15 bg-white/5 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/60">Track Record</div>
          <div class="mt-2 font-display text-4xl font-bold text-white" data-count-to="25" data-count-suffix="+">25+</div>
          <div class="mt-1 text-xs text-white/65">Years Enterprise Delivery</div>
        </div>
        <div class="rounded-xl border border-white/15 bg-white/5 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/60">Core Platforms</div>
          <div class="mt-2 font-display text-4xl font-bold text-white" data-count-to="12" data-count-suffix="+">12+</div>
          <div class="mt-1 text-xs text-white/65">Production Systems Deployed</div>
        </div>
        <div class="rounded-xl border border-afro-red bg-afro-red/20 p-6">
          <div class="text-[11px] font-semibold uppercase tracking-[0.14em] text-white/80">Quality Assurance</div>
          <div class="mt-2 font-display text-3xl font-bold text-white">ISO 9001</div>
          <div class="mt-1 text-xs text-white/75">ZW · ZM · TZ Regional Ops</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =======================================================================
     03 // FLAGSHIP SOLUTIONS (BULK SMS, INSTAPAY, ENTERPRISE SYSTEMS)
======================================================================= -->
<section id="flagship-solutions" class="py-24 bg-afro-gray-light dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mb-16 reveal-up">
      <p class="section-kicker mb-4">03 / FLAGSHIP ECOSYSTEM</p>
      <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
        High-Throughput Platforms Built In-House
      </h2>
      <p class="mt-4 text-sm sm:text-base text-slate-600 dark:text-slate-300">
        Production-hardened products powering enterprise messaging, biller payments, and tailored national &amp; corporate software systems.
      </p>
    </div>

    <div class="space-y-8">
      <?php foreach ($flagships as $idx => $fl):
        $specs = json_decode((string)$fl['specs_json'], true) ?: [];
        $primaryHref = $fl['cta_url'] ? (str_starts_with($fl['cta_url'], 'http') ? $fl['cta_url'] : app_url($fl['cta_url'])) : '#';
        $primaryExt = $fl['cta_url'] && str_starts_with($fl['cta_url'], 'http');
        $secondaryHref = $fl['secondary_cta_url'] ? (str_starts_with($fl['secondary_cta_url'], 'http') ? $fl['secondary_cta_url'] : app_url($fl['secondary_cta_url'])) : '';
        $secondaryExt = $fl['secondary_cta_url'] && str_starts_with($fl['secondary_cta_url'], 'http');
        $isEven = ($idx % 2 === 1);
      ?>
        <div class="arch-card grid grid-cols-1 lg:grid-cols-12 overflow-hidden reveal-up" data-delay="<?= $idx * 80 ?>">
          <!-- Technical Architecture Spec Panel -->
          <div class="<?= $isEven ? 'lg:order-2' : '' ?> lg:col-span-5 bg-afro-blue text-white p-8 sm:p-10 flex flex-col justify-between dark:bg-[#141844]">
            <div>
              <div class="flex items-center justify-between border-b border-white/15 pb-4 mb-6">
                <span class="font-mono text-xs uppercase tracking-[0.16em] text-white/65"><?= e($fl['code']) ?> · SYSTEM SPEC</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white">
                  <i data-lucide="<?= e($fl['icon'] ?: 'layers') ?>" class="h-4 w-4 text-afro-red-bright"></i>
                </span>
              </div>
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-white/60 mb-2">Production Capabilities</p>
              <ul class="space-y-3 mt-4">
                <?php foreach ($specs as $spIdx => $sp): ?>
                  <li class="flex items-start gap-3 text-sm text-white/90">
                    <span class="font-mono text-xs text-afro-red-bright font-semibold mt-0.5">0<?= $spIdx + 1 ?></span>
                    <span><?= e($sp) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="mt-8 pt-4 border-t border-white/15 flex items-center justify-between font-mono text-[11px] uppercase tracking-wider text-white/60">
              <span>STATUS: OPERATIONAL</span>
              <span class="inline-flex items-center gap-1.5 text-emerald-400">
                <span class="h-2 w-2 rounded-full bg-emerald-400 inline-block"></span> LIVE
              </span>
            </div>
          </div>

          <!-- Editorial Overview & Actions -->
          <div class="<?= $isEven ? 'lg:order-1' : '' ?> lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-afro-red mb-3">
              <?= e($fl['tagline']) ?>
            </p>
            <h3 class="font-display text-2xl sm:text-3xl font-bold text-afro-blue dark:text-white">
              <?= e($fl['title']) ?>
            </h3>
            <p class="mt-4 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
              <?= e($fl['description']) ?>
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3.5">
              <?php if (!empty($fl['cta_label'])): ?>
                <a
                  href="<?= e($primaryHref) ?>"
                  <?= $primaryExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                  class="btn-primary group"
                >
                  <span><?= e($fl['cta_label']) ?></span>
                  <i data-lucide="<?= $primaryExt ? 'arrow-up-right' : 'arrow-right' ?>" class="h-4 w-4 transition-transform group-hover:translate-x-0.5"></i>
                </a>
              <?php endif; ?>

              <?php if (!empty($fl['secondary_cta_label']) && $secondaryHref): ?>
                <a
                  href="<?= e($secondaryHref) ?>"
                  <?= $secondaryExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                  class="btn-outline"
                >
                  <span><?= e($fl['secondary_cta_label']) ?></span>
                  <i data-lucide="<?= $secondaryExt ? 'external-link' : 'arrow-right' ?>" class="h-4 w-4"></i>
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =======================================================================
     04 // FEATURED PORTFOLIO SYSTEMS
======================================================================= -->
<section class="py-24 bg-white dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14 reveal-up">
      <div>
        <p class="section-kicker mb-4">04 / DEPLOYED ARCHITECTURE</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
          Selected Systems &amp; Case Implementations
        </h2>
      </div>
      <a href="<?= e(app_url('/our-work/')) ?>" class="btn-outline self-start md:self-auto">
        <span>View All 12 Systems</span>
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

          <div class="px-6 pb-6 pt-4 border-t border-afro-gray-border dark:border-[#1e2352] flex items-center justify-between gap-3">
            <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400 truncate">
              <?= e($proj['tech_stack'] ?: 'Enterprise Stack') ?>
            </span>
            <a href="<?= e(app_url('/our-work/')) ?>" class="shrink-0 inline-flex items-center gap-1 text-xs font-semibold text-afro-blue hover:text-afro-red dark:text-white">
              <span>Inspect</span>
              <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =======================================================================
     05 // ACCOLADES & CONTINENTAL RECOGNITION
======================================================================= -->
<section class="py-24 bg-afro-gray-light dark:bg-[#0b0e29] border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-14 reveal-up">
      <div class="lg:col-span-6">
        <p class="section-kicker mb-4">05 / INDUSTRY ACCOLADES</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
          Recognised Across Zimbabwe &amp; Africa
        </h2>
      </div>
      <div class="lg:col-span-6">
        <p class="text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
          Since 1999 Afrosoft has developed relationships, systems, and skills capacity resulting in a national ICT brand honoured by the Zimbabwean Government, Private Sector, and Continental Institutions.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php foreach ($accolades as $idx => $award): ?>
        <div class="arch-card p-6 flex flex-col justify-between reveal-up" data-delay="<?= $idx * 50 ?>">
          <div>
            <div class="flex items-center justify-between border-b border-afro-gray-border dark:border-[#1e2352] pb-4 mb-5">
              <span class="font-display text-3xl font-bold text-afro-red"><?= e((string)$award['year']) ?></span>
              <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-afro-gray-light text-afro-blue dark:bg-afro-blue-dark dark:text-slate-200">
                <i data-lucide="award" class="h-4 w-4"></i>
              </span>
            </div>
            <h3 class="font-display text-base font-bold uppercase tracking-tight text-afro-blue dark:text-white">
              <?= e($award['title']) ?>
            </h3>
          </div>
          <p class="mt-5 pt-4 border-t border-afro-gray-border dark:border-[#1e2352] text-xs leading-relaxed text-slate-500 dark:text-slate-400">
            <?= e($award['awarding_body']) ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =======================================================================
     06 // CAREERS CTA BAND (SOLID NAVY)
======================================================================= -->
<section class="bg-afro-blue text-white border-b border-white/10 dark:bg-afro-blue-surface">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-8 reveal-up">
        <p class="section-kicker-light mb-4">06 / CAREERS AT AFROSOFT</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em]">
          Join Our Ever-Expanding Team of Engineers &amp; Innovators
        </h2>
        <p class="mt-4 text-sm sm:text-base text-white/75 max-w-2xl">
          Apply for the engineering, architecture, or business development role that matches your career, dreams, and qualifications.
        </p>
      </div>
      <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-4 reveal-up" data-delay="100">
        <div class="text-xs font-semibold uppercase tracking-[0.14em] text-white/75">
          <span class="text-white font-bold text-lg mr-2"><?= $openJobsCount ?></span> Active Open Positions
        </div>
        <a href="<?= e(app_url('/careers/')) ?>" class="btn-primary">
          <span>View Open Posts</span>
          <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- =======================================================================
     07 // REACH OUT — DIRECT AJAX CONTACT SECTION
======================================================================= -->
<section id="reach-out" class="py-24 bg-white dark:bg-afro-blue-deep">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
      <!-- Left Direct Contact Info -->
      <div class="lg:col-span-5 space-y-8 reveal-up">
        <div>
          <p class="section-kicker mb-4">07 / REACH OUT</p>
          <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-[-0.025em] text-afro-blue dark:text-white">
            Start an Architecture Conversation
          </h2>
          <p class="mt-4 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Whether you are modernising core banking rails, integrating Instapay billing, scaling enterprise SMS, or deploying custom e-government platforms, our engineering desk is ready.
          </p>
        </div>

        <div class="space-y-4">
          <div class="arch-card p-5 flex items-start gap-4">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-afro-blue text-white">
              <i data-lucide="mail" class="h-4 w-4"></i>
            </span>
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray">Email</div>
              <a href="mailto:<?= e(setting($siteSettings, 'contact_email')) ?>" class="mt-1 block text-sm font-semibold text-afro-blue hover:text-afro-red dark:text-white">
                <?= e(setting($siteSettings, 'contact_email')) ?>
              </a>
            </div>
          </div>

          <div class="arch-card p-5 flex items-start gap-4">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-afro-blue text-white">
              <i data-lucide="phone" class="h-4 w-4"></i>
            </span>
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray">Call Us</div>
              <a href="tel:<?= e(preg_replace('/\s+/', '', setting($siteSettings, 'contact_phone'))) ?>" class="mt-1 block text-sm font-semibold text-afro-blue hover:text-afro-red dark:text-white">
                <?= e(setting($siteSettings, 'contact_phone')) ?>
              </a>
            </div>
          </div>

          <div class="arch-card p-5 flex items-start gap-4">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-afro-red text-white">
              <i data-lucide="map-pin" class="h-4 w-4"></i>
            </span>
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray">Headquarters</div>
              <p class="mt-1 text-sm font-medium text-afro-blue dark:text-slate-200">
                <?= e(setting($siteSettings, 'contact_address')) ?>
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right AJAX Contact Form -->
      <div class="lg:col-span-7 reveal-up" data-delay="100">
        <div class="rounded-xl border border-afro-gray-border bg-afro-gray-light p-8 sm:p-10 dark:border-[#202558] dark:bg-afro-blue-surface">
          <div class="flex items-center justify-between border-b border-afro-gray-border dark:border-[#242a63] pb-5 mb-7">
            <div>
              <h3 class="font-display text-xl font-bold text-afro-blue dark:text-white">Send Message</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Routed directly into Afrosoft’s live CMS engineering intake queue.</p>
            </div>
            <span class="rounded-md bg-afro-red/10 px-2.5 py-1 text-[11px] font-semibold text-afro-red">Direct Desk</span>
          </div>

          <form data-ajax-contact class="space-y-5" novalidate>
            <input type="hidden" name="source_page" value="home">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="home-first-name" class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Name *</label>
                <input id="home-first-name" name="first_name" type="text" required placeholder="First name" class="arch-input">
              </div>
              <div>
                <label for="home-last-name" class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Surname *</label>
                <input id="home-last-name" name="last_name" type="text" required placeholder="Last name" class="arch-input">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label for="home-email" class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Email Address *</label>
                <input id="home-email" name="email" type="email" required placeholder="you@organization.co.zw" class="arch-input">
              </div>
              <div>
                <label for="home-org" class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Organization</label>
                <input id="home-org" name="organization" type="text" placeholder="Company or institution" class="arch-input">
              </div>
            </div>

            <div>
              <label for="home-subject" class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Solution Area</label>
              <select id="home-subject" name="subject" class="arch-input">
                <option value="Custom Enterprise Software">Custom Enterprise Software</option>
                <option value="Instapay & Payment Integration">Instapay &amp; Payment Integration</option>
                <option value="Enterprise Messaging / Bulk SMS">Enterprise Messaging / Bulk SMS</option>
                <option value="Core Banking & Microfinance">Core Banking &amp; Microfinance</option>
                <option value="E-Government & Statutory Systems">E-Government &amp; Statutory Systems</option>
                <option value="IT Resource Outsourcing">IT Resource Outsourcing</option>
                <option value="General Inquiry">General Inquiry</option>
              </select>
            </div>

            <div>
              <label for="home-message" class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Message *</label>
              <textarea id="home-message" name="message" rows="4" required placeholder="Tell us about your project requirements, timeline, or integration goals..." class="arch-input"></textarea>
            </div>

            <button type="submit" class="btn-primary w-full sm:w-auto px-8 py-3.5">
              <span>Send Message</span>
              <i data-lucide="send" class="h-4 w-4"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
