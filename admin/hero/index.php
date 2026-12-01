<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

cms_render_start('Hero Carousel Slides', 'Hero Carousel', 'hero', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">100vh Hero Carousel Manager</h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Control the slides, headlines, telemetry badges, and CTAs rendered over the 3D WebGL hero canvas.</p>
  </div>
  <button type="button" id="hero-add-btn" class="btn-navy py-2 px-4 text-xs self-start">
    <i data-lucide="plus" class="h-3.5 w-3.5"></i><span>Add Slide</span>
  </button>
</div>

<div id="hero-cards-grid" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
  <div class="cms-panel p-8 text-center text-xs text-slate-400 col-span-full">Loading hero slides...</div>
</div>

<!-- Modal -->
<div id="hero-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/70 p-4">
  <div class="w-full max-w-2xl rounded-xl border border-[#dce0e8] bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <h2 id="hm-title" class="font-display text-lg font-bold">Edit Hero Slide</h2>
      <button type="button" id="hm-close"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form id="hero-form" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
      <input type="hidden" name="id" id="hf-id">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Architectural Kicker</label>
          <input name="kicker" id="hf-kicker" placeholder="01 // SOFTWARE FOR AFRICA" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Sort Order</label>
          <input type="number" name="sort_order" id="hf-order" value="1" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Slide Headline *</label>
        <input name="title" id="hf-title" required class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Subtitle *</label>
        <textarea name="subtitle" id="hf-subtitle" rows="3" required class="arch-input py-2 text-xs"></textarea>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Primary CTA Label</label>
          <input name="primary_cta_label" id="hf-p-label" value="Discover Tomorrow" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Primary CTA URL</label>
          <input name="primary_cta_url" id="hf-p-url" value="#flagship-solutions" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Secondary CTA Label</label>
          <input name="secondary_cta_label" id="hf-s-label" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Secondary CTA URL</label>
          <input name="secondary_cta_url" id="hf-s-url" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Telemetry Label</label>
          <input name="telemetry_label" id="hf-t-label" placeholder="CERTIFICATION" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Telemetry Value</label>
          <input name="telemetry_value" id="hf-t-val" placeholder="ISO 9001 QMS" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Status</label>
          <select name="status" id="hf-status" class="arch-input py-2 text-xs">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
          </select>
        </div>
      </div>
      <div class="pt-4 border-t border-[#e5e7eb] dark:border-[#242a63] flex justify-end gap-2.5">
        <button type="button" id="hm-cancel" class="btn-outline py-2 px-4 text-xs">Cancel</button>
        <button type="submit" id="hf-save" class="btn-primary py-2 px-5 text-xs">Publish Slide</button>
      </div>
    </form>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let rows = [];
  const modal = document.getElementById('hero-modal');
  const form = document.getElementById('hero-form');

  function openModal(s) {
    form.reset();
    document.getElementById('hm-title').textContent = s ? 'Edit Hero Slide' : 'Create Hero Slide';
    document.getElementById('hf-id').value = s ? s.id : '';
    document.getElementById('hf-kicker').value = s ? s.kicker : '';
    document.getElementById('hf-order').value = s ? s.sort_order : (rows.length + 1);
    document.getElementById('hf-title').value = s ? s.title : '';
    document.getElementById('hf-subtitle').value = s ? s.subtitle : '';
    document.getElementById('hf-p-label').value = s ? s.primary_cta_label : 'Discover Tomorrow';
    document.getElementById('hf-p-url').value = s ? s.primary_cta_url : '#flagship-solutions';
    document.getElementById('hf-s-label').value = s ? (s.secondary_cta_label || '') : '';
    document.getElementById('hf-s-url').value = s ? (s.secondary_cta_url || '') : '';
    document.getElementById('hf-t-label').value = s ? (s.telemetry_label || '') : '';
    document.getElementById('hf-t-val').value = s ? (s.telemetry_value || '') : '';
    document.getElementById('hf-status').value = s ? s.status : 'published';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

  async function load() {
    const json = await window.cmsApi('list', 'GET', null, { resource: 'hero_slides' });
    if (!json.success) return;
    rows = json.data || [];
    const grid = document.getElementById('hero-cards-grid');
    grid.innerHTML = rows.map((s) => {
      const pub = s.status === 'published';
      return `
        <div class="cms-panel overflow-hidden flex flex-col justify-between">
          <div>
            <div class="cms-hatch-header flex items-center justify-between border-b border-[#e5e7eb] px-5 py-3 dark:border-[#1f2454]">
              <span class="font-mono text-[11px] font-semibold text-afro-blue dark:text-white">SLIDE #${s.sort_order} · ${window.cmsEsc(s.kicker)}</span>
              <button type="button" data-toggle="${s.id}" data-next="${pub ? 'draft' : 'published'}" class="inline-flex items-center gap-1.5 text-xs font-medium capitalize">
                <span class="status-dot ${pub ? 'bg-emerald-500' : 'bg-amber-500'}"></span>${window.cmsEsc(s.status)}
              </button>
            </div>
            <div class="p-5 space-y-2.5">
              <h3 class="font-display text-lg font-bold text-afro-blue dark:text-white">${window.cmsEsc(s.title)}</h3>
              <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300">${window.cmsEsc(s.subtitle)}</p>
              <div class="pt-2 flex flex-wrap gap-2 font-mono text-[10px] text-slate-500">
                <span class="rounded-md border border-[#e5e7eb] px-2 py-1 dark:border-[#242a63]">CTA 1: ${window.cmsEsc(s.primary_cta_label)}</span>
                ${s.secondary_cta_label ? `<span class="rounded-md border border-[#e5e7eb] px-2 py-1 dark:border-[#242a63]">CTA 2: ${window.cmsEsc(s.secondary_cta_label)}</span>` : ''}
                ${s.telemetry_value ? `<span class="rounded-md border border-afro-red/30 px-2 py-1 text-afro-red">${window.cmsEsc(s.telemetry_label + ': ' + s.telemetry_value)}</span>` : ''}
              </div>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 border-t border-[#e5e7eb] bg-[#fafbfc] px-5 py-3 dark:border-[#1f2454] dark:bg-[#0d102e]">
            <button type="button" data-edit="${s.id}" class="font-mono text-xs text-afro-blue hover:text-afro-red dark:text-slate-200">Edit Slide</button>
            <button type="button" data-del="${s.id}" data-name="${window.cmsEsc(s.title)}" class="font-mono text-xs text-afro-red hover:underline">Delete</button>
          </div>
        </div>`;
    }).join('');

    grid.querySelectorAll('[data-edit]').forEach((b) => b.addEventListener('click', () => openModal(rows.find((x) => x.id == b.dataset.edit))));
    grid.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', () => window.cmsDelete('hero_slides', Number(b.dataset.del), b.dataset.name, load)));
    grid.querySelectorAll('[data-toggle]').forEach((b) => b.addEventListener('click', () => window.cmsToggleStatus('hero_slides', Number(b.dataset.toggle), b.dataset.next, load)));
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('hf-save');
    window.setButtonLoading(btn, true, 'Publishing...');
    const payload = Object.fromEntries(new FormData(form).entries());
    payload.resource = 'hero_slides';
    try {
      const json = await window.cmsApi('save', 'POST', payload);
      if (json.success) { closeModal(); window.AfroAlert.toast(json.message, 'success'); load(); }
      else window.AfroAlert.error('Error', json.message);
    } finally { window.setButtonLoading(btn, false); }
  });

  document.getElementById('hero-add-btn').addEventListener('click', () => openModal(null));
  document.getElementById('hm-close').addEventListener('click', closeModal);
  document.getElementById('hm-cancel').addEventListener('click', closeModal);
  load();
})();
</script>
JS;
cms_render_end($extraScripts);
