<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';

if (is_admin_logged_in()) {
    header('Location: ' . app_url('/admin/'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — Afrosoft Holdings CMS</title>
  <script>
    (function () {
      try {
        if (localStorage.getItem('afrosoft-theme') === 'dark') document.documentElement.classList.add('dark');
      } catch (e) {}
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(app_url('/assets/css/app.css')) ?>">
</head>
<body class="min-h-screen bg-[#f7f8fa] dark:bg-afro-blue-deep flex items-center justify-center p-4">
  <div class="w-full max-w-md rounded-xl border border-[#e5e7eb] bg-white shadow-subtle dark:border-[#242a63] dark:bg-afro-blue-surface overflow-hidden">
    <div class="bg-afro-blue px-8 py-7 text-white border-b-2 border-afro-red">
      <div class="flex items-center justify-between">
        <img src="<?= e(app_url('/assets/images/brand/afrosoft-logo-white.png')) ?>" alt="Afrosoft" class="h-8 w-auto">
        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-white/65">CMS v2.0</span>
      </div>
      <h1 class="font-display text-2xl font-bold mt-5">Administrator Console</h1>
      <p class="mt-1 text-xs text-white/75">Sign in to manage Afrosoft Holdings website content, systems, careers, and client inquiries.</p>
    </div>

    <form id="cms-login-form" class="p-8 space-y-5">
      <div>
        <label for="login-email" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Email Address</label>
        <input id="login-email" name="email" type="email" required value="admin@afrosoft.co.zw" class="arch-input">
      </div>
      <div>
        <label for="login-pass" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Password</label>
        <input id="login-pass" name="password" type="password" required placeholder="Enter password" class="arch-input">
      </div>

      <div class="rounded-lg border border-[#e5e7eb] bg-[#f8f9fb] p-3 text-[11px] font-mono text-slate-600 dark:border-[#242a63] dark:bg-afro-blue-dark dark:text-slate-300">
        Default Admin: <strong>admin@afrosoft.co.zw</strong> / <strong>Afrosoft@2026</strong>
      </div>

      <button type="submit" id="login-submit-btn" class="btn-primary w-full py-3">
        <span>Sign In to Console</span>
        <i data-lucide="arrow-right" class="h-4 w-4"></i>
      </button>

      <div class="pt-2 text-center">
        <a href="<?= e(app_url('/')) ?>" class="font-mono text-[11px] uppercase tracking-wider text-slate-500 hover:text-afro-blue dark:text-slate-400 dark:hover:text-white">
          &larr; Return to Afrosoft Website
        </a>
      </div>
    </form>
  </div>

  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
  <script src="<?= e(app_url('/assets/js/alerts.js')) ?>"></script>
  <script>
    window.AFRO_CMS = { basePath: <?= json_encode(APP_BASE_PATH) ?>, csrfToken: <?= json_encode($csrfToken) ?> };
    if (window.lucide) window.lucide.createIcons();

    const form = document.getElementById('cms-login-form');
    const btn = document.getElementById('login-submit-btn');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const orig = btn.innerHTML;
      btn.disabled = true;
      btn.classList.add('btn-loading');
      btn.innerHTML = '<span class="btn-spinner"></span><span>Authenticating...</span>';

      const payload = Object.fromEntries(new FormData(form).entries());
      payload.csrf_token = window.AFRO_CMS.csrfToken;

      try {
        const res = await fetch(window.AFRO_CMS.basePath + '/api/admin.php?action=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.AFRO_CMS.csrfToken },
          body: JSON.stringify(payload),
        });
        const json = await res.json();
        if (json.success) {
          await window.AfroAlert.success('Authenticated', json.message, 'Enter CMS');
          window.location.href = json.redirect;
        } else {
          await window.AfroAlert.error('Access Denied', json.message);
          btn.disabled = false;
          btn.classList.remove('btn-loading');
          btn.innerHTML = orig;
        }
      } catch (err) {
        await window.AfroAlert.error('Connection Error', 'Unable to verify credentials.');
        btn.disabled = false;
        btn.classList.remove('btn-loading');
        btn.innerHTML = orig;
      }
    });
  </script>
</body>
</html>
