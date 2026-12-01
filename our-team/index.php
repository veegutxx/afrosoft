<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$team        = $pdo->query("SELECT * FROM team_members WHERE status = 'active' ORDER BY sort_order ASC, id ASC")->fetchAll();
$departments = $pdo->query("SELECT DISTINCT department FROM team_members WHERE status = 'active' ORDER BY department ASC")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle       = 'Our Team — ' . setting($siteSettings, 'site_name', 'Afrosoft Holdings');
$pageDescription = 'Meet the leadership and engineering professionals driving Afrosoft Holdings across Africa.';
$activeNav       = 'our-team';

require dirname(__DIR__) . '/includes/header.php';
?>

<!-- Page Header -->
<section id="top" class="bg-afro-blue-dark text-white pt-36 pb-20 border-b border-white/10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="section-kicker-light mb-5">LEADERSHIP &amp; ENGINEERING SPECIALISTS</p>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-[-0.03em]">
      The Team Behind Afrosoft
    </h1>
    <p class="mt-6 max-w-2xl text-base sm:text-lg text-white/75 leading-relaxed">
      Afrosoft continues to thrive because of the passion, architectural discipline, and dedication of its leadership and engineering teams.
    </p>
  </div>
</section>

<!-- Live AJAX Department Filter & Directory -->
<section class="py-20 bg-white dark:bg-afro-blue-deep">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-8 mb-10 border-b border-afro-gray-border dark:border-[#1e2352]">
      <div class="flex flex-wrap items-center gap-2" id="team-dept-filters">
        <button type="button" data-dept="all" class="team-filter-btn rounded-lg px-4 py-2 border border-afro-blue bg-afro-blue text-white text-xs font-semibold tracking-wide dark:border-afro-red dark:bg-afro-red">
          All (<?= count($team) ?>)
        </button>
        <?php foreach ($departments as $dept): ?>
          <button type="button" data-dept="<?= e($dept) ?>" class="team-filter-btn rounded-lg px-4 py-2 border border-afro-gray-border bg-white text-afro-blue text-xs font-medium tracking-wide hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-slate-200">
            <?= e($dept) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="relative w-full lg:w-72">
        <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400"></i>
        <input type="search" id="team-live-search" placeholder="Search name or role..." class="arch-input pl-10 py-2.5 text-xs">
      </div>
    </div>

    <div id="team-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php foreach ($team as $idx => $member): ?>
        <article class="arch-card overflow-hidden group reveal-up" data-delay="<?= ($idx % 4) * 55 ?>">
          <div class="relative aspect-[4/4.2] overflow-hidden bg-afro-gray-light dark:bg-afro-blue-dark border-b border-afro-gray-border dark:border-[#1e2352]">
            <img
              src="<?= e(app_url($member['photo_url'])) ?>"
              alt="<?= e($member['full_name']) ?>"
              loading="lazy"
              class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
            >
            <div class="absolute bottom-3 left-3 rounded-md bg-afro-blue/90 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-white">
              <?= e($member['department']) ?>
            </div>
          </div>
          <div class="p-5">
            <h2 class="font-display text-lg font-bold text-afro-blue dark:text-white group-hover:text-afro-red dark:group-hover:text-[#f06568] transition-colors">
              <?= e($member['full_name']) ?>
            </h2>
            <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-300">
              <?= e($member['role']) ?>
            </p>
            <div class="mt-3 pt-3 border-t border-afro-gray-border dark:border-[#1e2352] flex items-center justify-between text-[11px] text-afro-gray">
              <span><?= e($member['location']) ?></span>
              <span><?= e($member['work_type']) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  const basePath = (window.AFROSOFT_CONFIG && window.AFROSOFT_CONFIG.basePath) || '';
  const grid = document.getElementById('team-grid');
  const btns = document.querySelectorAll('.team-filter-btn');
  const search = document.getElementById('team-live-search');
  let dept = 'all';
  let timer = null;

  function esc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  async function loadTeam() {
    grid.classList.add('opacity-50');
    try {
      const url = basePath + '/api/public.php?action=team&department=' + encodeURIComponent(dept) + '&q=' + encodeURIComponent(search.value.trim());
      const res = await fetch(url);
      const json = await res.json();
      if (!json.success) return;

      if (!json.data.length) {
        grid.innerHTML = '<div class="col-span-full rounded-xl border border-afro-gray-border p-12 text-center dark:border-[#242a63]"><p class="font-display font-bold text-afro-blue dark:text-white">No team members found.</p></div>';
      } else {
        grid.innerHTML = json.data.map((m) => `
          <article class="arch-card overflow-hidden group">
            <div class="relative aspect-[4/4.2] overflow-hidden bg-afro-gray-light dark:bg-afro-blue-dark border-b border-afro-gray-border dark:border-[#1e2352]">
              <img src="${esc(basePath + m.photo_url)}" alt="${esc(m.full_name)}" loading="lazy" class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
              <div class="absolute bottom-3 left-3 rounded-md bg-afro-blue/90 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-white">${esc(m.department)}</div>
            </div>
            <div class="p-5">
              <h2 class="font-display text-lg font-bold text-afro-blue dark:text-white group-hover:text-afro-red transition-colors">${esc(m.full_name)}</h2>
              <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-300">${esc(m.role)}</p>
              <div class="mt-3 pt-3 border-t border-afro-gray-border dark:border-[#1e2352] flex items-center justify-between text-[11px] text-afro-gray">
                <span>${esc(m.location)}</span><span>${esc(m.work_type)}</span>
              </div>
            </div>
          </article>
        `).join('');
      }
    } finally {
      grid.classList.remove('opacity-50');
    }
  }

  btns.forEach((b) => {
    b.addEventListener('click', () => {
      dept = b.dataset.dept;
      btns.forEach((o) => {
        const a = o === b;
        o.classList.toggle('bg-afro-blue', a);
        o.classList.toggle('text-white', a);
        o.classList.toggle('border-afro-blue', a);
        o.classList.toggle('dark:bg-afro-red', a);
        o.classList.toggle('dark:border-afro-red', a);
        o.classList.toggle('bg-white', !a);
        o.classList.toggle('text-afro-blue', !a);
        o.classList.toggle('dark:bg-afro-blue-surface', !a);
      });
      loadTeam();
    });
  });

  search.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(loadTeam, 240);
  });

  window.onAfroLiveReload = loadTeam;
})();
</script>
JS;
require dirname(__DIR__) . '/includes/footer.php';
?>
