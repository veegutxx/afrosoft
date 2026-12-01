<?php
/**
 * Afrosoft Holdings — Enterprise CMS Layout Shell
 * Inspired by Kravio, Fikri Studio, and Pathenol clean enterprise interfaces.
 * Zero gradients, hairline borders, minimal shadows, light & dark mode.
 */

function cms_render_start(string $title, string $breadcrumb, string $activeKey, array $admin, array $siteSettings, string $csrfToken, PDO $pdo): void
{
    $openInquiries = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status != 'Resolved'")->fetchColumn();
    $openApps      = (int)$pdo->query("SELECT COUNT(*) FROM job_applications WHERE status = 'new'")->fetchColumn();
    $contentVer    = setting($siteSettings, 'content_version', '1');

    $navGroups = [
        'MAIN NAVIGATION' => [
            ['key' => 'overview',  'label' => 'Overview',          'icon' => 'layout-grid', 'href' => app_url('/admin/')],
            ['key' => 'inquiries', 'label' => 'Inquiries & Inbox', 'icon' => 'inbox',       'href' => app_url('/admin/inquiries/'), 'badge' => $openInquiries],
        ],
        'CONTENT MODULES' => [
            ['key' => 'hero',      'label' => 'Hero Carousel',     'icon' => 'monitor-play','href' => app_url('/admin/hero/')],
            ['key' => 'services',  'label' => 'Services & Products','icon' => 'layers',     'href' => app_url('/admin/services/')],
            ['key' => 'projects',  'label' => 'Portfolio Systems', 'icon' => 'database',    'href' => app_url('/admin/projects/')],
            ['key' => 'accolades', 'label' => 'Accolades & Awards','icon' => 'award',       'href' => app_url('/admin/accolades/')],
            ['key' => 'pages',     'label' => 'About & ISO Policy','icon' => 'file-text',   'href' => app_url('/admin/pages/')],
        ],
        'PEOPLE & CAREERS' => [
            ['key' => 'team',      'label' => 'Team Directory',    'icon' => 'users',       'href' => app_url('/admin/team/')],
            ['key' => 'careers',   'label' => 'Careers & Hiring',  'icon' => 'briefcase',   'href' => app_url('/admin/careers/'), 'badge' => $openApps],
        ],
        'SYSTEM' => [
            ['key' => 'settings',  'label' => 'Site Settings',     'icon' => 'settings',    'href' => app_url('/admin/settings/')],
        ],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> — Afrosoft CMS</title>
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('afrosoft-theme');
        if (saved === 'dark') document.documentElement.classList.add('dark');
      } catch (e) {}
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('/assets/css/app.css')) ?>?v=<?= e($contentVer) ?>">
  <script>
    window.AFRO_CMS = <?= json_encode([
        'basePath'  => APP_BASE_PATH,
        'csrfToken' => $csrfToken,
        'adminName' => $admin['full_name'],
    ], JSON_UNESCAPED_SLASHES) ?>;
  </script>
</head>
<body class="bg-[#f7f8fa] text-afro-blue antialiased dark:bg-afro-blue-deep dark:text-slate-100">
  <div class="flex min-h-screen">
    <!-- Left Sidebar (Kravio / Pathenol Crisp White Surface) -->
    <aside id="cms-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full lg:translate-x-0 transition-transform duration-200 flex flex-col border-r border-[#e5e7eb] bg-white dark:border-[#1f2454] dark:bg-[#0c0e2b]">
      <!-- Brand Workspace Header -->
      <div class="flex h-16 items-center justify-between border-b border-[#e5e7eb] px-4 dark:border-[#1f2454]">
        <a href="<?= e(app_url('/admin/')) ?>" class="flex items-center gap-2.5">
          <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-afro-blue text-white font-display font-bold text-sm dark:bg-afro-red">A</span>
          <div>
            <div class="font-display text-sm font-bold leading-tight text-afro-blue dark:text-white">Afrosoft CMS</div>
            <div class="text-[10px] font-medium uppercase tracking-wider text-afro-gray">Enterprise Console</div>
          </div>
        </a>
        <button type="button" id="cms-sidebar-close" class="lg:hidden rounded-lg p-1.5 text-slate-500 hover:text-afro-blue dark:text-slate-400">
          <i data-lucide="x" class="h-4 w-4"></i>
        </button>
      </div>

      <!-- Command Search Trigger (⌘K) -->
      <div class="p-3.5">
        <button
          type="button"
          id="cms-cmd-trigger"
          class="flex w-full items-center justify-between rounded-lg border border-[#e5e7eb] bg-[#f8f9fb] px-3 py-2 text-xs text-slate-500 transition-colors hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-slate-400"
        >
          <span class="inline-flex items-center gap-2">
            <i data-lucide="search" class="h-3.5 w-3.5"></i>
            <span>Search anything</span>
          </span>
          <kbd class="rounded-md border border-[#dce0e8] bg-white px-1.5 py-0.5 font-mono text-[10px] text-slate-500 dark:border-[#2c3375] dark:bg-[#0c0e2b]">⌘K</kbd>
        </button>
      </div>

      <!-- Categorized Navigation -->
      <nav class="flex-1 overflow-y-auto px-3 pb-4 space-y-5" aria-label="CMS Navigation">
        <?php foreach ($navGroups as $groupLabel => $items): ?>
          <div>
            <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400 dark:text-slate-500">
              <?= e($groupLabel) ?>
            </div>
            <div class="space-y-0.5">
              <?php foreach ($items as $item):
                $active = ($activeKey === $item['key']);
              ?>
                <a href="<?= e($item['href']) ?>" class="cms-nav-link <?= $active ? 'is-active' : '' ?>">
                  <i data-lucide="<?= e($item['icon']) ?>" class="h-4 w-4 shrink-0 <?= $active ? 'text-afro-red' : 'text-slate-400' ?>"></i>
                  <span class="flex-1 truncate"><?= e($item['label']) ?></span>
                  <?php if (!empty($item['badge']) && $item['badge'] > 0): ?>
                    <span class="rounded-md bg-afro-red px-1.5 py-0.5 font-mono text-[10px] font-semibold text-white">
                      <?= (int)$item['badge'] ?>
                    </span>
                  <?php endif; ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="pt-3 border-t border-[#e5e7eb] dark:border-[#1f2454]">
          <a href="<?= e(app_url('/')) ?>" target="_blank" class="cms-nav-link">
            <i data-lucide="external-link" class="h-4 w-4 text-slate-400"></i>
            <span>View Live Website</span>
          </a>
        </div>
      </nav>

      <!-- Bottom Admin Profile Card -->
      <div class="border-t border-[#e5e7eb] p-3.5 dark:border-[#1f2454]">
        <div class="flex items-center justify-between gap-2.5 rounded-lg border border-[#e5e7eb] bg-[#f8f9fb] p-2.5 dark:border-[#242a63] dark:bg-afro-blue-surface">
          <div class="flex items-center gap-2.5 min-w-0">
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-afro-blue font-mono text-xs font-bold text-white dark:bg-afro-red">
              <?= e($admin['avatar_initials'] ?? 'AF') ?>
            </span>
            <div class="min-w-0">
              <div class="truncate text-xs font-semibold text-afro-blue dark:text-white"><?= e($admin['full_name']) ?></div>
              <div class="truncate text-[10px] text-slate-500 dark:text-slate-400"><?= e($admin['email']) ?></div>
            </div>
          </div>
          <button type="button" id="cms-logout-btn" title="Sign Out" class="rounded-md p-1.5 text-slate-400 hover:text-afro-red transition-colors">
            <i data-lucide="log-out" class="h-4 w-4"></i>
          </button>
        </div>
      </div>
    </aside>

    <!-- Main Workspace Column -->
    <div class="flex-1 flex flex-col lg:pl-64 min-w-0">
      <!-- Top Utility Bar -->
      <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-[#e5e7eb] bg-white px-4 sm:px-6 dark:border-[#1f2454] dark:bg-[#0c0e2b]">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" id="cms-sidebar-open" class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#e5e7eb] text-slate-600 dark:border-[#242a63] dark:text-slate-300">
            <i data-lucide="menu" class="h-4 w-4"></i>
          </button>
          <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 truncate">
            <i data-lucide="layout-grid" class="h-3.5 w-3.5 shrink-0"></i>
            <span>Afrosoft CMS</span>
            <span>/</span>
            <span class="font-semibold text-afro-blue dark:text-white truncate"><?= e($breadcrumb) ?></span>
          </div>
        </div>

        <div class="flex items-center gap-2.5">
          <span class="hidden sm:inline-flex items-center gap-1.5 rounded-lg border border-[#e5e7eb] bg-[#f8f9fb] px-2.5 py-1.5 font-mono text-[10px] uppercase tracking-wider text-slate-600 dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-slate-300">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 inline-block"></span>
            LIVE SYNC
          </span>

          <button
            type="button"
            id="cms-theme-toggle"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#e5e7eb] bg-white text-slate-600 hover:border-afro-blue hover:text-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-slate-200"
            title="Toggle Light / Dark Mode"
          >
            <i data-lucide="sun" id="cms-sun" class="hidden h-4 w-4"></i>
            <i data-lucide="moon" id="cms-moon" class="h-4 w-4"></i>
          </button>

          <a href="<?= e(app_url('/admin/inquiries/')) ?>" class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#e5e7eb] bg-white text-slate-600 hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-slate-200" title="Inquiries Inbox">
            <i data-lucide="bell" class="h-4 w-4"></i>
            <?php if ($openInquiries > 0): ?>
              <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-afro-red"></span>
            <?php endif; ?>
          </a>
        </div>
      </header>

      <!-- Page Content Container -->
      <main class="flex-1 p-4 sm:p-6 lg:p-7 max-w-[1440px] w-full mx-auto">
    <?php
}

function cms_render_end(string $extraScripts = ''): void
{
    ?>
      </main>
    </div>
  </div>

  <!-- Global ⌘K Command Palette Modal -->
  <div id="cms-cmd-modal" class="fixed inset-0 z-50 hidden items-start justify-center bg-[#080a20]/60 pt-24 p-4">
    <div class="w-full max-w-xl rounded-xl border border-[#dce0e8] bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
      <div class="flex items-center gap-3 border-b border-[#e5e7eb] px-4 py-3 dark:border-[#242a63]">
        <i data-lucide="search" class="h-4 w-4 text-slate-400"></i>
        <input type="text" id="cms-cmd-input" placeholder="Search projects, team members, inquiries, careers..." class="w-full bg-transparent text-sm text-afro-blue placeholder:text-slate-400 focus:outline-none dark:text-white">
        <button type="button" id="cms-cmd-close" class="rounded-md font-mono text-[10px] uppercase border border-[#e5e7eb] px-1.5 py-0.5 text-slate-500 dark:border-[#242a63]">ESC</button>
      </div>
      <div id="cms-cmd-results" class="max-h-80 overflow-y-auto divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <div class="p-4 text-xs text-slate-500">Type to search across Afrosoft CMS records...</div>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
  <script src="<?= e(app_url('/assets/js/alerts.js')) ?>"></script>
  <script src="<?= e(app_url('/assets/js/cms.js')) ?>"></script>
  <?= $extraScripts ?>
</body>
</html>
    <?php
}
