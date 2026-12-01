<?php
/**
 * Afrosoft Holdings — Shared Public Header & Transparent-to-Solid Navbar
 * Expected optional vars before include:
 *   $pageTitle, $pageDescription, $activeNav, $isHeroPage (bool)
 */
$pageTitle       = $pageTitle ?? 'Afrosoft Holdings — The Home of Software Solutions';
$pageDescription = $pageDescription ?? setting($siteSettings, 'site_description', 'Enterprise software engineering, fintech payments, and messaging across Africa.');
$activeNav       = $activeNav ?? 'home';
$isHeroPage      = $isHeroPage ?? true;
$siteName        = setting($siteSettings, 'site_name', 'Afrosoft Holdings');
$contentVersion  = setting($siteSettings, 'content_version', '1');
$navLinks = [
    ['key' => 'home',           'label' => 'Home',           'href' => app_url('/')],
    ['key' => 'about',          'label' => 'About Us',       'href' => app_url('/about/')],
    ['key' => 'our-work',       'label' => 'Our Work',       'href' => app_url('/our-work/')],
    ['key' => 'our-team',       'label' => 'Our Team',       'href' => app_url('/our-team/')],
    ['key' => 'careers',        'label' => 'Careers',        'href' => app_url('/careers/')],
    ['key' => 'quality-policy', 'label' => 'Quality Policy', 'href' => app_url('/quality-policy/')],
    ['key' => 'contact',        'label' => 'Contact Us',     'href' => app_url('/contact/')],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#181b4c">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="keywords" content="Afrosoft Holdings, software development Zimbabwe, Instapay, Bulk SMS Zimbabwe, Core Banking, E-Government Africa, ISO 9001 software engineering">

  <!-- Flash-free Dark/Light theme bootstrap -->
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('afrosoft-theme');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (saved === 'dark' || (!saved && prefersDark)) {
          document.documentElement.classList.add('dark');
        }
      } catch (e) {}
    })();
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(app_url('/assets/css/app.css')) ?>?v=<?= e($contentVersion) ?>">

  <script>
    window.AFROSOFT_CONFIG = <?= json_encode([
        'basePath'       => APP_BASE_PATH,
        'csrfToken'      => $csrfToken,
        'contentVersion' => $contentVersion,
    ], JSON_UNESCAPED_SLASHES) ?>;
  </script>
</head>
<body class="min-h-screen flex flex-col bg-white text-afro-blue antialiased dark:bg-afro-blue-deep dark:text-slate-100">

  <!-- Crisp 2px solid crimson scroll reading progress indicator -->
  <div id="scroll-progress-bar" aria-hidden="true"></div>

  <!-- Seamless Transparent-before-scroll Fixed Header (zero dividing line before scroll) -->
  <header id="site-navbar" class="site-navbar is-transparent fixed top-0 inset-x-0 z-50 border-b border-transparent">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="nav-inner-row flex h-24 [.is-scrolled_&]:h-[72px] items-center justify-between gap-4">
        <!-- Brand Logo (Swaps white <-> color cleanly based on scroll & theme) -->
        <a href="<?= e(app_url('/')) ?>" class="flex items-center gap-3 shrink-0 group" aria-label="<?= e($siteName) ?> Home">
          <img
            src="<?= e(app_url('/assets/images/brand/afrosoft-logo-white.png')) ?>"
            alt="Afrosoft Holdings"
            class="h-9 w-auto object-contain block [.is-scrolled_&]:hidden dark:[.is-scrolled_&]:block"
          >
          <img
            src="<?= e(app_url('/assets/images/brand/afrosoft-logo-color.png')) ?>"
            alt="Afrosoft Holdings"
            class="h-9 w-auto object-contain hidden [.is-scrolled_&]:block dark:[.is-scrolled_&]:hidden"
          >
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-1" aria-label="Primary Navigation">
          <?php foreach ($navLinks as $item):
            $isActive = ($activeNav === $item['key']);
          ?>
            <a
              href="<?= e($item['href']) ?>"
              class="relative rounded-lg px-3.5 py-2 text-[13.5px] font-medium tracking-wide transition-colors
                <?= $isActive
                  ? 'text-white [.is-scrolled_&]:text-afro-red dark:[.is-scrolled_&]:text-[#f06568] font-semibold'
                  : 'text-white/85 hover:text-white [.is-scrolled_&]:text-afro-blue/80 [.is-scrolled_&]:hover:text-afro-red dark:[.is-scrolled_&]:text-slate-300 dark:[.is-scrolled_&]:hover:text-white' ?>"
            >
              <?= e($item['label']) ?>
              <?php if ($isActive): ?>
                <span class="absolute bottom-0.5 left-3.5 right-3.5 h-[2px] rounded-full bg-afro-red"></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </nav>

        <!-- Right Controls: Theme Switcher + CMS Portal + Mobile Toggle -->
        <div class="flex items-center gap-2.5">
          <button
            type="button"
            data-theme-toggle
            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/25 text-white transition-colors hover:border-white hover:bg-white/10 [.is-scrolled_&]:border-afro-gray-border [.is-scrolled_&]:text-afro-blue [.is-scrolled_&]:hover:border-afro-blue dark:[.is-scrolled_&]:border-[#242a63] dark:[.is-scrolled_&]:text-slate-200 dark:[.is-scrolled_&]:hover:border-white"
            title="Toggle Dark / Light Mode"
          >
            <i data-lucide="sun" data-theme-sun class="hidden h-4 w-4"></i>
            <i data-lucide="moon" data-theme-moon class="h-4 w-4"></i>
          </button>

          <a
            href="<?= e(app_url('/admin/')) ?>"
            class="hidden sm:inline-flex items-center gap-2 rounded-lg border border-white/30 px-4 py-2 text-xs font-semibold tracking-wide text-white transition-colors hover:border-afro-red hover:bg-afro-red [.is-scrolled_&]:border-afro-blue/30 [.is-scrolled_&]:text-afro-blue [.is-scrolled_&]:hover:border-afro-blue [.is-scrolled_&]:hover:bg-afro-blue [.is-scrolled_&]:hover:text-white dark:[.is-scrolled_&]:border-slate-500 dark:[.is-scrolled_&]:text-slate-100 dark:[.is-scrolled_&]:hover:border-afro-red dark:[.is-scrolled_&]:hover:bg-afro-red"
          >
            <i data-lucide="layout-dashboard" class="h-3.5 w-3.5"></i>
            <span>CMS Portal</span>
          </a>

          <button
            type="button"
            id="mobile-menu-toggle"
            aria-expanded="false"
            aria-label="Open menu"
            class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/25 text-white [.is-scrolled_&]:border-afro-gray-border [.is-scrolled_&]:text-afro-blue dark:[.is-scrolled_&]:border-[#242a63] dark:[.is-scrolled_&]:text-white"
          >
            <i data-lucide="menu" class="h-5 w-5"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu-drawer" class="hidden lg:hidden border-t border-afro-gray-border bg-white px-4 py-5 dark:border-[#202558] dark:bg-afro-blue-deep">
      <nav class="flex flex-col space-y-1">
        <?php foreach ($navLinks as $item):
          $isActive = ($activeNav === $item['key']);
        ?>
          <a
            href="<?= e($item['href']) ?>"
            class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-sm font-medium transition-colors <?= $isActive ? 'bg-afro-gray-light text-afro-red font-semibold dark:bg-afro-blue-surface dark:text-white' : 'text-afro-blue hover:bg-afro-gray-light dark:text-slate-300 dark:hover:bg-afro-blue-surface' ?>"
          >
            <span><?= e($item['label']) ?></span>
            <i data-lucide="arrow-right" class="h-4 w-4 opacity-50"></i>
          </a>
        <?php endforeach; ?>
        <div class="pt-3 mt-2 border-t border-afro-gray-border dark:border-[#202558]">
          <a href="<?= e(app_url('/admin/')) ?>" class="btn-navy w-full text-xs uppercase tracking-wider">
            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
            <span>Open CMS Portal</span>
          </a>
        </div>
      </nav>
    </div>
  </header>

  <main class="flex-1">
