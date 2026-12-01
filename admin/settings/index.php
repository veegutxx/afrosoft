<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

$s = load_settings($pdo);

cms_render_start('Global Site Settings', 'Site Settings', 'settings', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="mb-5">
  <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">Global Site Configuration</h1>
  <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage brand identity, contact channels, external product links, and social media URLs across the entire website.</p>
</div>

<form id="settings-form" class="space-y-5">
  <!-- General Brand -->
  <div class="cms-panel overflow-hidden">
    <div class="cms-hatch-header border-b border-[#e5e7eb] px-5 py-3 text-xs font-semibold text-afro-blue dark:border-[#1f2454] dark:text-white">
      Brand &amp; SEO Metadata
    </div>
    <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Organization Name</label>
        <input name="site_name" value="<?= e(setting($s, 'site_name')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Primary Tagline</label>
        <input name="site_tagline" value="<?= e(setting($s, 'site_tagline')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div class="md:col-span-2">
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Meta Description</label>
        <textarea name="site_description" rows="2" class="arch-input py-2 text-xs"><?= e(setting($s, 'site_description')) ?></textarea>
      </div>
    </div>
  </div>

  <!-- Contact & Offices -->
  <div class="cms-panel overflow-hidden">
    <div class="cms-hatch-header border-b border-[#e5e7eb] px-5 py-3 text-xs font-semibold text-afro-blue dark:border-[#1f2454] dark:text-white">
      Contact Details &amp; Regional Footprint
    </div>
    <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Primary Email</label>
        <input name="contact_email" value="<?= e(setting($s, 'contact_email')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">HR / Recruitment Email</label>
        <input name="hr_email" value="<?= e(setting($s, 'hr_email')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Telephone</label>
        <input name="contact_phone" value="<?= e(setting($s, 'contact_phone')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Office Hours</label>
        <input name="office_hours" value="<?= e(setting($s, 'office_hours')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div class="md:col-span-2">
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Headquarters Street Address</label>
        <input name="contact_address" value="<?= e(setting($s, 'contact_address')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div class="md:col-span-2">
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Regional Offices Summary</label>
        <input name="regional_offices" value="<?= e(setting($s, 'regional_offices')) ?>" class="arch-input py-2 text-xs">
      </div>
    </div>
  </div>

  <!-- Platform & Social URLs -->
  <div class="cms-panel overflow-hidden">
    <div class="cms-hatch-header border-b border-[#e5e7eb] px-5 py-3 text-xs font-semibold text-afro-blue dark:border-[#1f2454] dark:text-white">
      Platform Links &amp; Social Profiles
    </div>
    <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Enterprise Messaging (EMS) URL</label>
        <input name="ems_url" value="<?= e(setting($s, 'ems_url')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Instapay Web Portal URL</label>
        <input name="instapay_url" value="<?= e(setting($s, 'instapay_url')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Instapay Apply as Biller URL</label>
        <input name="instapay_biller_url" value="<?= e(setting($s, 'instapay_biller_url')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Agromall URL</label>
        <input name="agromall_url" value="<?= e(setting($s, 'agromall_url')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Facebook</label>
        <input name="social_facebook" value="<?= e(setting($s, 'social_facebook')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Twitter / X</label>
        <input name="social_twitter" value="<?= e(setting($s, 'social_twitter')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">LinkedIn</label>
        <input name="social_linkedin" value="<?= e(setting($s, 'social_linkedin')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Instagram</label>
        <input name="social_instagram" value="<?= e(setting($s, 'social_instagram')) ?>" class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">YouTube</label>
        <input name="social_youtube" value="<?= e(setting($s, 'social_youtube')) ?>" class="arch-input py-2 text-xs">
      </div>
    </div>
  </div>

  <div class="flex justify-end">
    <button type="submit" id="settings-save-btn" class="btn-primary px-8 py-3 text-xs uppercase tracking-wider">
      <i data-lucide="save" class="h-4 w-4"></i>
      <span>Save Global Settings</span>
    </button>
  </div>
</form>

<?php
$extraScripts = <<<'JS'
<script>
document.getElementById('settings-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = document.getElementById('settings-save-btn');
  window.setButtonLoading(btn, true, 'Broadcasting...');
  const map = Object.fromEntries(new FormData(e.target).entries());
  try {
    const json = await window.cmsApi('save_settings', 'POST', { settings: map });
    if (json.success) {
      await window.AfroAlert.success('Settings Published', json.message, 'Done');
    } else {
      await window.AfroAlert.error('Save Error', json.message);
    }
  } finally {
    window.setButtonLoading(btn, false);
  }
});
</script>
JS;
cms_render_end($extraScripts);
