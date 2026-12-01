<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

$sections = $pdo->query('SELECT * FROM page_sections ORDER BY page_slug ASC, section_key ASC')->fetchAll();

cms_render_start('About & Quality Policy Editor', 'About & ISO Policy', 'pages', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="mb-5">
  <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">About Us &amp; ISO 9001 Policy Content</h1>
  <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Edit structured content blocks rendered on /about/ and /quality-policy/ with instant live-reload sync.</p>
</div>

<div class="space-y-5">
  <?php foreach ($sections as $sec): ?>
    <form class="cms-panel overflow-hidden page-section-form" data-key="<?= e($sec['section_key']) ?>">
      <div class="cms-hatch-header flex items-center justify-between border-b border-[#e5e7eb] px-5 py-3 dark:border-[#1f2454]">
        <div class="flex items-center gap-2.5">
          <span class="rounded-md bg-afro-blue px-2 py-0.5 font-mono text-[10px] uppercase tracking-wider text-white">/<?= e($sec['page_slug']) ?>/</span>
          <span class="font-mono text-xs font-semibold text-afro-blue dark:text-white"><?= e($sec['section_key']) ?></span>
        </div>
        <button type="submit" class="btn-primary py-1.5 px-4 text-xs">
          <i data-lucide="save" class="h-3.5 w-3.5"></i><span>Save Block</span>
        </button>
      </div>
      <div class="p-5 space-y-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Heading Title</label>
          <input type="text" name="title" value="<?= e($sec['title']) ?>" required class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">
            Body Content <?= $sec['section_key'] === 'quality_policy_objectives' ? '(JSON array or one objective per line)' : '' ?>
          </label>
          <textarea name="content" rows="<?= $sec['section_key'] === 'about_vision' || $sec['section_key'] === 'about_mission' ? '2' : '5' ?>" class="arch-input py-2 text-xs font-mono leading-relaxed"><?= e($sec['content']) ?></textarea>
        </div>
      </div>
    </form>
  <?php endforeach; ?>
</div>

<?php
$extraScripts = <<<'JS'
<script>
document.querySelectorAll('.page-section-form').forEach((form) => {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    window.setButtonLoading(btn, true, 'Publishing...');
    const fd = new FormData(form);
    try {
      const json = await window.cmsApi('save_page_section', 'POST', {
        section_key: form.dataset.key,
        title: fd.get('title'),
        content: fd.get('content'),
      });
      if (json.success) {
        window.AfroAlert.toast(json.message, 'success');
      } else {
        window.AfroAlert.error('Update Failed', json.message);
      }
    } finally {
      window.setButtonLoading(btn, false);
    }
  });
});
</script>
JS;
cms_render_end($extraScripts);
