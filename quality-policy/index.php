<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$stmt = $pdo->query("SELECT section_key, title, content, meta_json FROM page_sections WHERE page_slug = 'quality-policy'");
$sec = [];
foreach ($stmt->fetchAll() as $row) {
    $sec[$row['section_key']] = $row;
}

$intro      = $sec['quality_policy_intro'] ?? ['title' => 'Afrosoft Holdings Quality Policy', 'content' => '', 'meta_json' => '{}'];
$compliance = $sec['quality_policy_compliance'] ?? ['title' => 'Compliance', 'content' => ''];
$objRow     = $sec['quality_policy_objectives'] ?? ['title' => 'Quality Objectives', 'content' => '[]'];
$meta       = json_decode((string)($intro['meta_json'] ?? '{}'), true) ?: ['standard' => 'ISO 9001', 'signed_by' => 'Afrosoft GCEO', 'signed_date' => '21.06.2024'];
$objectives = json_decode((string)$objRow['content'], true);
if (!is_array($objectives)) {
    $objectives = array_values(array_filter(array_map('trim', explode("\n", (string)$objRow['content']))));
}

$pageTitle       = 'ISO 9001 Quality Policy — ' . setting($siteSettings, 'site_name', 'Afrosoft Holdings');
$pageDescription = 'Afrosoft Holdings ISO 9001 Quality Management System Policy, regulatory compliance statement, and seven core quality objectives.';
$activeNav       = 'quality-policy';

require dirname(__DIR__) . '/includes/header.php';
?>

<section id="top" class="bg-afro-blue-dark text-white pt-36 pb-20 border-b border-white/10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="section-kicker-light mb-5">GOVERNANCE · <?= e($meta['standard'] ?? 'ISO 9001') ?> QMS</p>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-[-0.03em]">
      <?= e($intro['title']) ?>
    </h1>
    <p class="mt-6 max-w-2xl text-base text-white/75 leading-relaxed">
      Total Quality Management System implementation across all commercial and public-sector enterprise technology solutions delivered by Team AFROSOFT.
    </p>
  </div>
</section>

<section class="py-20 bg-white dark:bg-afro-blue-deep">
  <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-12">
    <!-- Mandate & Scope -->
    <div class="arch-card p-8 sm:p-12 reveal-up">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-afro-gray-border dark:border-[#242a63] pb-5 mb-7">
        <p class="section-kicker">01 / POLICY STATEMENT &amp; SCOPE</p>
        <button type="button" onclick="window.print()" class="btn-outline text-xs uppercase tracking-wider py-2 px-4 print:hidden">
          <i data-lucide="printer" class="h-3.5 w-3.5"></i>
          <span>Print Policy</span>
        </button>
      </div>
      <div class="space-y-4 text-base leading-relaxed text-slate-700 dark:text-slate-200">
        <?php foreach (array_filter(explode("\n\n", $intro['content'])) as $p): ?>
          <p><?= nl2br(e(trim($p))) ?></p>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Seven Quality Objectives -->
    <div class="arch-card p-8 sm:p-12 reveal-up" data-delay="80">
      <p class="section-kicker mb-5">02 / MEASURABLE OBJECTIVES</p>
      <h2 class="font-display text-2xl sm:text-3xl font-bold text-afro-blue dark:text-white mb-6">
        Afrosoft Undertakes to Meet the Following Objectives
      </h2>
      <div class="divide-y divide-afro-gray-border dark:divide-[#242a63]">
        <?php foreach ($objectives as $i => $obj): ?>
          <div class="py-4 flex items-start gap-4">
            <span class="font-mono text-xs font-bold text-afro-red mt-1 shrink-0"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed"><?= e($obj) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="mt-6 pt-5 border-t border-afro-gray-border dark:border-[#242a63] font-mono text-xs uppercase tracking-wider text-afro-gray">
        These Quality objectives shall be reviewed for continuing suitability.
      </p>
    </div>

    <!-- Compliance & Executive Sign-Off -->
    <div class="rounded-xl bg-afro-blue text-white p-8 sm:p-12 shadow-subtle reveal-up" data-delay="120">
      <p class="section-kicker-light mb-5">03 / COMPLIANCE &amp; EXECUTIVE COMMITMENT</p>
      <div class="space-y-4 text-sm sm:text-base leading-relaxed text-white/85">
        <?php foreach (array_filter(explode("\n\n", $compliance['content'])) as $p): ?>
          <p><?= nl2br(e(trim($p))) ?></p>
        <?php endforeach; ?>
      </div>

      <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="font-mono text-[11px] uppercase tracking-[0.2em] text-white/55">SIGNED</div>
          <div class="font-display text-xl font-bold mt-1"><?= e($meta['signed_by'] ?? 'Afrosoft GCEO') ?></div>
        </div>
        <div class="sm:text-right">
          <div class="font-mono text-[11px] uppercase tracking-[0.2em] text-white/55">EFFECTIVE DATE</div>
          <div class="font-mono text-base font-semibold mt-1"><?= e($meta['signed_date'] ?? '21.06.2024') ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
