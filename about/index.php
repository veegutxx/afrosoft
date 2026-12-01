<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$sectionsStmt = $pdo->query("SELECT section_key, title, content, meta_json FROM page_sections WHERE page_slug IN ('about', 'quality-policy')");
$sections = [];
foreach ($sectionsStmt->fetchAll() as $row) {
    $sections[$row['section_key']] = $row;
}

$pageTitle       = 'About Us — ' . setting($siteSettings, 'site_name', 'Afrosoft Holdings');
$pageDescription = 'Learn about Afrosoft Holdings — established in April 1999 in Zimbabwe and serving Africa with ISO 9001 certified enterprise software solutions.';
$activeNav       = 'about';

require dirname(__DIR__) . '/includes/header.php';

$story = $sections['about_story'] ?? ['title' => 'Our Story', 'content' => ''];
$exp   = $sections['about_experience'] ?? ['title' => 'Our Experience', 'content' => ''];
$vis   = $sections['about_vision'] ?? ['title' => 'Vision', 'content' => 'The leading enterprise business solutions provider for Africa.'];
$mis   = $sections['about_mission'] ?? ['title' => 'Mission', 'content' => 'We transform Africa through enterprise business solutions.'];
$qp    = $sections['quality_policy_intro'] ?? ['title' => 'Our Quality Policy', 'content' => ''];
?>

<!-- Architectural Page Banner (Solid Afrosoft Navy for transparent navbar) -->
<section id="top" class="bg-afro-blue-dark text-white pt-36 pb-20 border-b border-white/10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="section-kicker-light mb-5">ABOUT AFROSOFT HOLDINGS · EST. APRIL 1999</p>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-[-0.03em] max-w-4xl">
      Two Decades Engineering Software That Moves Africa Forward
    </h1>
    <p class="mt-6 max-w-2xl text-base sm:text-lg text-white/75 leading-relaxed">
      Founded as a banking &amp; financial services software research initiative in Harare, Afrosoft Holdings has evolved into an ISO 9001 certified enterprise technology engineering group spanning Zimbabwe, Zambia, and Tanzania.
    </p>
  </div>
</section>

<!-- Our Story & Milestones -->
<section class="py-24 bg-white dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-14">
      <div class="lg:col-span-7 space-y-6 reveal-up">
        <p class="section-kicker">01 / HERITAGE &amp; EVOLUTION</p>
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-afro-blue dark:text-white">
          <?= e($story['title']) ?>
        </h2>
        <div class="space-y-4 text-base leading-relaxed text-slate-600 dark:text-slate-300">
          <?php foreach (array_filter(explode("\n\n", $story['content'])) as $para): ?>
            <p><?= nl2br(e(trim($para))) ?></p>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Timeline Rail -->
      <div class="lg:col-span-5 reveal-up" data-delay="120">
        <div class="rounded-xl border border-afro-gray-border bg-afro-gray-light p-8 dark:border-[#202558] dark:bg-afro-blue-surface space-y-8">
          <div class="text-xs font-semibold uppercase tracking-[0.16em] text-afro-red">Corporate Milestones</div>

          <div class="border-l-2 border-afro-blue/25 dark:border-white/25 pl-5 space-y-7">
            <div>
              <div class="font-mono text-xs font-bold text-afro-red">APRIL 1999</div>
              <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white mt-1">Founded in Harare</h3>
              <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">Established by banking &amp; allied industry leaders as a software research &amp; commercial engineering venture.</p>
            </div>
            <div>
              <div class="font-mono text-xs font-bold text-afro-red">2009 – 2012</div>
              <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white mt-1">Continental &amp; National ICT Honours</h3>
              <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">Winner of African ICT Achievers Award (Top ICT Innovative Company), KMFS CEO Achievers Trophy, and Consumer’s Choice Awards.</p>
            </div>
            <div>
              <div class="font-mono text-xs font-bold text-afro-red">2014</div>
              <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white mt-1">Strategic Rebrand &amp; Product Expansion</h3>
              <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">Redefined core product lines — Instapay, Enterprise Messaging, Core Banking, E-Government — with a unified corporate identity.</p>
            </div>
            <div>
              <div class="font-mono text-xs font-bold text-afro-red">REGIONAL SCALE</div>
              <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white mt-1">Zimbabwe · Zambia · Tanzania</h3>
              <p class="text-xs text-slate-600 dark:text-slate-300 mt-1">Expanded operations into Zambia (Afrosoft) and Tanzania (Breakthrough Technologies Africa) serving public and private institutions.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Vision & Mission Corporate Cards -->
<section class="py-16 bg-afro-gray-light dark:bg-afro-blue-deep border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="rounded-xl bg-afro-blue text-white p-10 sm:p-14 shadow-subtle reveal-up">
      <p class="section-kicker-light mb-5">02 / VISION</p>
      <h2 class="font-display text-2xl sm:text-3xl font-bold tracking-tight leading-snug">
        <?= e($vis['content']) ?>
      </h2>
    </div>
    <div class="rounded-xl bg-afro-red text-white p-10 sm:p-14 shadow-subtle reveal-up" data-delay="100">
      <p class="inline-flex items-center gap-3 border-l-2 border-white pl-3 font-sans text-xs font-semibold uppercase tracking-[0.16em] text-white/90 mb-5">03 / MISSION</p>
      <h2 class="font-display text-2xl sm:text-3xl font-bold tracking-tight leading-snug">
        <?= e($mis['content']) ?>
      </h2>
    </div>
  </div>
</section>

<!-- Our Experience & Regional Footprint -->
<section class="py-24 bg-afro-gray-light dark:bg-[#0b0e29] border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <div class="lg:col-span-6 space-y-5 reveal-up">
        <p class="section-kicker">04 / EXPERIENCE</p>
        <h2 class="font-display text-3xl font-bold text-afro-blue dark:text-white"><?= e($exp['title']) ?></h2>
        <div class="space-y-4 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
          <?php foreach (array_filter(explode("\n\n", $exp['content'])) as $para): ?>
            <p><?= nl2br(e(trim($para))) ?></p>
          <?php endforeach; ?>
        </div>
        <div class="pt-4">
          <a href="<?= e(app_url('/our-work/')) ?>" class="btn-navy">
            <span>Inspect Our Portfolio</span>
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-4 reveal-up" data-delay="100">
        <div class="arch-card p-6">
          <span class="font-mono text-xs font-bold text-afro-red">HQ // ZW</span>
          <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white mt-2">Zimbabwe</h3>
          <p class="mt-2 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
            Afrosoft Holdings Headquarters — Beverly Court, Harare. Core R&amp;D, Fintech, and E-Government engineering hub.
          </p>
        </div>
        <div class="arch-card p-6">
          <span class="font-mono text-xs font-bold text-afro-red">REGIONAL // ZM</span>
          <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white mt-2">Zambia</h3>
          <p class="mt-2 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
            Trading as Afrosoft — supporting financial institutions, microfinance lenders, and corporate ICT transformation.
          </p>
        </div>
        <div class="arch-card p-6">
          <span class="font-mono text-xs font-bold text-afro-red">EAST AFRICA // TZ</span>
          <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white mt-2">Tanzania</h3>
          <p class="mt-2 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
            Trading as Breakthrough Technologies Africa — delivering payment, messaging, and enterprise software platforms.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Quality Policy Summary CTA -->
<section class="py-20 bg-white dark:bg-afro-blue-deep">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="arch-card p-8 sm:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 reveal-up">
      <div class="max-w-3xl">
        <p class="section-kicker mb-4">05 / ISO 9001 QUALITY MANAGEMENT SYSTEM</p>
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-afro-blue dark:text-white">
          <?= e($qp['title']) ?>
        </h2>
        <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
          <?= e(explode("\n\n", $qp['content'])[0] ?? '') ?>
        </p>
      </div>
      <div class="flex flex-wrap gap-3 shrink-0">
        <a href="<?= e(app_url('/quality-policy/')) ?>" class="btn-primary">
          <span>Read Full Quality Policy</span>
          <i data-lucide="file-check" class="h-4 w-4"></i>
        </a>
        <a href="<?= e(app_url('/our-team/')) ?>" class="btn-outline">
          <span>Meet The Team</span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
