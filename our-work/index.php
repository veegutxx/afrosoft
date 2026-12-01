<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$projects   = $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY sort_order ASC, id ASC")->fetchAll();
$categories = $pdo->query("SELECT DISTINCT category FROM projects WHERE status = 'published' ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle       = 'Our Work — ' . setting($siteSettings, 'site_name', 'Afrosoft Holdings');
$pageDescription = 'Explore Afrosoft Holdings enterprise software portfolio: Zimbabwe Immigration System, Core Banking, Instapay, Agromall, Bulk SMS, Pensions, and BI Analytics.';
$activeNav       = 'our-work';

require dirname(__DIR__) . '/includes/header.php';
?>

<!-- Page Header -->
<section id="top" class="bg-afro-blue-dark text-white pt-36 pb-20 border-b border-white/10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="section-kicker-light mb-5">PORTFOLIO &amp; DEPLOYED SYSTEMS</p>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-[-0.03em]">
      Our Work Across Africa
    </h1>
    <p class="mt-6 max-w-3xl text-base sm:text-lg text-white/75 leading-relaxed">
      Over the past two decades, Afrosoft has engineered and deployed robust, secure, scalable, and customisable software products for both public and private sector institutions across Zimbabwe and Africa.
    </p>
  </div>
</section>

<!-- Live AJAX Filter Bar + Projects Grid -->
<section class="py-20 bg-white dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <!-- Filter & Live Search Toolbar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-8 mb-10 border-b border-afro-gray-border dark:border-[#1e2352]">
      <div class="flex flex-wrap items-center gap-2" id="project-category-filters" role="group" aria-label="Filter by domain">
        <button type="button" data-cat="all" class="project-filter-btn rounded-lg px-4 py-2 border border-afro-blue bg-afro-blue text-white text-xs font-semibold tracking-wide transition-colors dark:border-afro-red dark:bg-afro-red">
          All Systems (<?= count($projects) ?>)
        </button>
        <?php foreach ($categories as $cat): ?>
          <button type="button" data-cat="<?= e($cat) ?>" class="project-filter-btn rounded-lg px-4 py-2 border border-afro-gray-border bg-white text-afro-blue text-xs font-medium tracking-wide transition-colors hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-slate-200 dark:hover:border-afro-red">
            <?= e($cat) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="relative w-full lg:w-72">
        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400"></i>
        <input
          type="search"
          id="project-live-search"
          placeholder="Filter by system or tech..."
          class="arch-input pl-10 py-2.5 text-xs"
        >
      </div>
    </div>

    <!-- Live Projects Grid -->
    <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($projects as $idx => $proj): ?>
        <article class="arch-card overflow-hidden flex flex-col justify-between group reveal-up" data-delay="<?= ($idx % 3) * 60 ?>">
          <div>
            <div class="relative h-56 overflow-hidden bg-afro-blue-dark border-b border-afro-gray-border dark:border-[#1e2352]">
              <img
                src="<?= e(app_url($proj['image_url'])) ?>"
                alt="<?= e($proj['title']) ?>"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
              >
              <div class="absolute top-3 left-3 rounded-md bg-afro-blue/95 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-white">
                <?= e($proj['category']) ?>
              </div>
            </div>
            <div class="p-6">
              <div class="text-xs font-medium text-afro-gray mb-1.5">
                <?= e($proj['sector'] ?: 'Enterprise System') ?>
              </div>
              <h2 class="font-display text-xl font-bold text-afro-blue dark:text-white group-hover:text-afro-red dark:group-hover:text-[#f06568] transition-colors">
                <?= e($proj['title']) ?>
              </h2>
              <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                <?= e($proj['summary']) ?>
              </p>
            </div>
          </div>

          <div class="px-6 pb-6 pt-4 border-t border-afro-gray-border dark:border-[#1e2352] flex items-center justify-between gap-3">
            <button
              type="button"
              class="inline-flex items-center gap-1.5 text-xs font-semibold text-afro-blue hover:text-afro-red dark:text-white transition-colors"
              data-inspect-project='<?= e(json_encode($proj, JSON_UNESCAPED_SLASHES)) ?>'
            >
              <i data-lucide="cpu" class="h-3.5 w-3.5"></i>
              <span>Architecture</span>
            </button>

            <?php if (!empty($proj['cta_url'])): ?>
              <a
                href="<?= e($proj['cta_url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1 text-xs font-semibold text-afro-red hover:underline"
              >
                <span><?= e($proj['cta_label'] ?: 'Launch') ?></span>
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
              </a>
            <?php else: ?>
              <a href="<?= e(app_url('/contact/')) ?>" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-afro-blue dark:text-slate-400 dark:hover:text-white">
                <span>Request Demo</span>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Engineering Stack Matrix -->
<section class="py-24 bg-afro-gray-light dark:bg-[#0b0e29]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mb-14 reveal-up">
      <p class="section-kicker mb-4">ENGINEERING STACK</p>
      <h2 class="font-display text-3xl sm:text-4xl font-bold text-afro-blue dark:text-white">
        Built by Industry-Recognised Software Engineers
      </h2>
      <p class="mt-4 text-sm sm:text-base text-slate-600 dark:text-slate-300">
        Our team comprises industry-recognised experts solving mission-critical enterprise and financial engineering challenges using proven modern technologies.
      </p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
      <?php
        $stack = [
          ['Java & Spring Boot', 'Core Banking & APIs'],
          ['PHP 8 & MySQL', 'Enterprise Web & CMS'],
          ['.NET & C#', 'Payment Gateways'],
          ['Angular & React', 'Modern SPAs & Portals'],
          ['Android & Kotlin', 'Instapay Mobile Apps'],
          ['Kafka & RabbitMQ', 'Event-Driven Systems'],
          ['ISO 8583 & SMPP', 'Switching & MNO VAS'],
          ['PostgreSQL & Oracle', 'High-Integrity Ledgers'],
          ['Python & ETL BI', 'Data Warehousing'],
          ['Docker & Linux', 'Resilient Cloud Ops'],
          ['REST & GraphQL', 'Interoperable APIs'],
          ['ISO 9001 SDLC', 'Audited QA Pipeline'],
        ];
        foreach ($stack as $i => $tech):
      ?>
        <div class="arch-card p-5 reveal-up" data-delay="<?= ($i % 6) * 45 ?>">
          <div class="font-mono text-[10px] text-afro-red font-semibold uppercase tracking-widest mb-2"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></div>
          <div class="font-display text-sm font-bold text-afro-blue dark:text-white"><?= e($tech[0]) ?></div>
          <div class="mt-1 text-xs text-slate-500 dark:text-slate-400"><?= e($tech[1]) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Architecture Detail Modal -->
<div id="project-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/75 p-4" role="dialog" aria-modal="true">
  <div class="w-full max-w-2xl rounded-xl border border-afro-gray-border bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between border-b border-afro-gray-border bg-afro-blue px-6 py-4 text-white dark:border-[#262c66]">
      <div>
        <span id="pm-category" class="text-[11px] font-medium uppercase tracking-wider text-white/75">SYSTEM</span>
        <h3 id="pm-title" class="font-display text-xl font-bold mt-0.5">Project Title</h3>
      </div>
      <button type="button" id="pm-close" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/25 text-white hover:bg-afro-red hover:border-afro-red">
        <i data-lucide="x" class="h-4 w-4"></i>
      </button>
    </div>
    <div class="p-6 sm:p-8 space-y-6 max-h-[75vh] overflow-y-auto">
      <div>
        <div class="text-xs font-semibold uppercase tracking-wider text-afro-red mb-2">Overview</div>
        <p id="pm-summary" class="text-sm leading-relaxed text-slate-700 dark:text-slate-200"></p>
      </div>
      <div class="border-t border-afro-gray-border dark:border-[#242a63] pt-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-afro-red mb-2">Technical Architecture</div>
        <p id="pm-arch" class="text-sm leading-relaxed text-slate-600 dark:text-slate-300"></p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-afro-gray-border dark:border-[#242a63] pt-5">
        <div>
          <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray mb-1">Sector</div>
          <div id="pm-sector" class="text-sm font-semibold text-afro-blue dark:text-white"></div>
        </div>
        <div>
          <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray mb-1">Core Technologies</div>
          <div id="pm-stack" class="font-mono text-xs text-afro-blue dark:text-slate-200"></div>
        </div>
      </div>
    </div>
    <div class="flex items-center justify-end gap-3 border-t border-afro-gray-border bg-afro-gray-light px-6 py-4 dark:border-[#262c66] dark:bg-afro-blue-dark">
      <a id="pm-ext-link" href="#" target="_blank" rel="noopener noreferrer" class="hidden btn-primary text-xs py-2.5 px-5">
        <span id="pm-ext-label">Visit Site</span>
        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
      </a>
      <a href="<?= e(app_url('/contact/')) ?>" class="btn-navy text-xs py-2.5 px-5">
        <span>Request Architecture Brief</span>
      </a>
    </div>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  const basePath = (window.AFROSOFT_CONFIG && window.AFROSOFT_CONFIG.basePath) || '';
  const grid = document.getElementById('projects-grid');
  const filterBtns = document.querySelectorAll('.project-filter-btn');
  const searchInput = document.getElementById('project-live-search');
  const modal = document.getElementById('project-modal');
  let activeCategory = 'all';
  let timer = null;

  function esc(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function openProjectModal(proj) {
    document.getElementById('pm-category').textContent = proj.category || 'SYSTEM';
    document.getElementById('pm-title').textContent = proj.title || '';
    document.getElementById('pm-summary').textContent = proj.summary || '';
    document.getElementById('pm-arch').textContent = proj.architecture_notes || 'Engineered to ISO 9001 enterprise quality standards with modular service architecture and auditable security controls.';
    document.getElementById('pm-sector').textContent = proj.sector || 'Enterprise';
    document.getElementById('pm-stack').textContent = proj.tech_stack || 'Java, PHP, MySQL, REST APIs';
    const extLink = document.getElementById('pm-ext-link');
    if (proj.cta_url) {
      extLink.href = proj.cta_url;
      document.getElementById('pm-ext-label').textContent = proj.cta_label || 'Launch Platform';
      extLink.classList.remove('hidden');
    } else {
      extLink.classList.add('hidden');
    }
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (window.lucide) window.lucide.createIcons();
  }

  function bindInspectButtons() {
    document.querySelectorAll('[data-inspect-project]').forEach((btn) => {
      btn.addEventListener('click', () => {
        try {
          openProjectModal(JSON.parse(btn.getAttribute('data-inspect-project')));
        } catch (e) {}
      });
    });
  }

  document.getElementById('pm-close').addEventListener('click', () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  });
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  });

  async function fetchProjects() {
    const q = searchInput ? searchInput.value.trim() : '';
    grid.classList.add('opacity-50');
    try {
      const url = basePath + '/api/public.php?action=projects&category=' + encodeURIComponent(activeCategory) + '&search=' + encodeURIComponent(q);
      const res = await fetch(url);
      const json = await res.json();
      if (!json.success) return;

      if (!json.data.length) {
        grid.innerHTML = '<div class="col-span-full rounded-xl border border-afro-gray-border p-12 text-center dark:border-[#242a63]"><p class="font-display text-lg font-bold text-afro-blue dark:text-white">No systems matched your filter.</p><p class="mt-1 text-sm text-slate-500">Try selecting another domain or clearing your search query.</p></div>';
      } else {
        grid.innerHTML = json.data.map((p) => {
          const payload = esc(JSON.stringify(p));
          const ctaHtml = p.cta_url
            ? `<a href="${esc(p.cta_url)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-afro-red hover:underline"><span>${esc(p.cta_label || 'Launch')}</span><i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i></a>`
            : `<a href="${basePath}/contact/" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-afro-blue dark:text-slate-400 dark:hover:text-white"><span>Request Demo</span><i data-lucide="chevron-right" class="h-3.5 w-3.5"></i></a>`;
          return `
            <article class="arch-card overflow-hidden flex flex-col justify-between group">
              <div>
                <div class="relative h-56 overflow-hidden bg-afro-blue-dark border-b border-afro-gray-border dark:border-[#1e2352]">
                  <img src="${esc(basePath + p.image_url)}" alt="${esc(p.title)}" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                  <div class="absolute top-3 left-3 rounded-md bg-afro-blue/95 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-white">${esc(p.category)}</div>
                </div>
                <div class="p-6">
                  <div class="text-xs font-medium text-afro-gray mb-1.5">${esc(p.sector || 'Enterprise System')}</div>
                  <h2 class="font-display text-xl font-bold text-afro-blue dark:text-white group-hover:text-afro-red transition-colors">${esc(p.title)}</h2>
                  <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">${esc(p.summary)}</p>
                </div>
              </div>
              <div class="px-6 pb-6 pt-4 border-t border-afro-gray-border dark:border-[#1e2352] flex items-center justify-between gap-3">
                <button type="button" class="inline-flex items-center gap-1.5 text-xs font-semibold text-afro-blue hover:text-afro-red dark:text-white" data-inspect-project="${payload}">
                  <i data-lucide="cpu" class="h-3.5 w-3.5"></i><span>Architecture</span>
                </button>
                ${ctaHtml}
              </div>
            </article>`;
        }).join('');
      }
      bindInspectButtons();
      if (window.lucide) window.lucide.createIcons();
    } finally {
      grid.classList.remove('opacity-50');
    }
  }

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      activeCategory = btn.dataset.cat;
      filterBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('bg-afro-blue', active);
        b.classList.toggle('text-white', active);
        b.classList.toggle('border-afro-blue', active);
        b.classList.toggle('dark:bg-afro-red', active);
        b.classList.toggle('dark:border-afro-red', active);
        b.classList.toggle('bg-white', !active);
        b.classList.toggle('text-afro-blue', !active);
        b.classList.toggle('dark:bg-afro-blue-surface', !active);
      });
      fetchProjects();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(fetchProjects, 240);
    });
  }

  window.onAfroLiveReload = fetchProjects;
  bindInspectButtons();
})();
</script>
JS;
require dirname(__DIR__) . '/includes/footer.php';
?>
