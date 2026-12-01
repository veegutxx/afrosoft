<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

cms_render_start('Services & Flagship Products', 'Services & Products', 'services', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">Services &amp; Flagship Solutions</h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage Afrosoft’s 5 core pillars and flagship products (Bulk SMS Services, Instapay, Enterprise Systems).</p>
  </div>
  <button type="button" id="srv-add-btn" class="btn-navy py-2 px-4 text-xs self-start">
    <i data-lucide="plus" class="h-3.5 w-3.5"></i><span>Add Service / Product</span>
  </button>
</div>

<div class="cms-panel overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#e5e7eb] bg-[#fafbfc] font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:border-[#1f2454] dark:bg-[#0d102e]">
        <tr>
          <th class="px-5 py-3">Code</th>
          <th class="px-4 py-3">Title &amp; Tagline</th>
          <th class="px-4 py-3">Placement</th>
          <th class="px-4 py-3">Primary CTA</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody id="srv-tbody" class="divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <tr><td colspan="6" class="p-6 text-center text-slate-400">Loading services...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="srv-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/70 p-4">
  <div class="w-full max-w-2xl rounded-xl border border-[#dce0e8] bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <h2 id="sm-heading" class="font-display text-lg font-bold">Edit Service</h2>
      <button type="button" id="sm-close"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form id="srv-form" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
      <input type="hidden" name="id" id="sf-id">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Code</label>
          <input name="code" id="sf-code" value="01" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Category</label>
          <select name="category" id="sf-cat" class="arch-input py-2 text-xs">
            <option value="pillar">Core Pillar</option>
            <option value="flagship">Flagship Product</option>
          </select>
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Lucide Icon</label>
          <input name="icon" id="sf-icon" value="cpu" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Title *</label>
          <input name="title" id="sf-title" required class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Tagline</label>
          <input name="tagline" id="sf-tagline" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Description *</label>
        <textarea name="description" id="sf-desc" rows="3" required class="arch-input py-2 text-xs"></textarea>
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Technical Specs (one per line)</label>
        <textarea name="specs" id="sf-specs" rows="3" placeholder="Multi-Access Online Portal&#10;Encrypted API & Webhooks" class="arch-input py-2 text-xs"></textarea>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Primary CTA Label</label>
          <input name="cta_label" id="sf-cta1-l" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Primary CTA URL</label>
          <input name="cta_url" id="sf-cta1-u" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Secondary CTA Label</label>
          <input name="secondary_cta_label" id="sf-cta2-l" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Secondary CTA URL</label>
          <input name="secondary_cta_url" id="sf-cta2-u" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Status &amp; Order</label>
          <div class="flex gap-2">
            <select name="status" id="sf-status" class="arch-input py-2 text-xs">
              <option value="published">Published</option>
              <option value="draft">Draft</option>
            </select>
            <input type="number" name="sort_order" id="sf-order" value="1" class="arch-input py-2 text-xs w-16">
          </div>
        </div>
      </div>
      <div class="pt-4 border-t border-[#e5e7eb] dark:border-[#242a63] flex justify-end gap-2.5">
        <button type="button" id="sm-cancel" class="btn-outline py-2 px-4 text-xs">Cancel</button>
        <button type="submit" id="sf-save" class="btn-primary py-2 px-5 text-xs">Save Service</button>
      </div>
    </form>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let rows = [];
  const modal = document.getElementById('srv-modal');
  const form = document.getElementById('srv-form');

  function openModal(s) {
    form.reset();
    document.getElementById('sm-heading').textContent = s ? 'Edit Service / Product' : 'Add Service / Product';
    document.getElementById('sf-id').value = s ? s.id : '';
    document.getElementById('sf-code').value = s ? s.code : '0' + (rows.length + 1);
    document.getElementById('sf-cat').value = s ? s.category : 'pillar';
    document.getElementById('sf-icon').value = s ? s.icon : 'cpu';
    document.getElementById('sf-title').value = s ? s.title : '';
    document.getElementById('sf-tagline').value = s ? s.tagline : '';
    document.getElementById('sf-desc').value = s ? s.description : '';
    let specs = [];
    try { specs = JSON.parse(s && s.specs_json ? s.specs_json : '[]'); } catch (e) {}
    document.getElementById('sf-specs').value = Array.isArray(specs) ? specs.join('\n') : '';
    document.getElementById('sf-cta1-l').value = s ? (s.cta_label || '') : '';
    document.getElementById('sf-cta1-u').value = s ? (s.cta_url || '') : '';
    document.getElementById('sf-cta2-l').value = s ? (s.secondary_cta_label || '') : '';
    document.getElementById('sf-cta2-u').value = s ? (s.secondary_cta_url || '') : '';
    document.getElementById('sf-status').value = s ? s.status : 'published';
    document.getElementById('sf-order').value = s ? s.sort_order : (rows.length + 1);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

  async function load() {
    const json = await window.cmsApi('list', 'GET', null, { resource: 'services' });
    if (!json.success) return;
    rows = json.data || [];
    const tbody = document.getElementById('srv-tbody');
    tbody.innerHTML = rows.map((s) => {
      const pub = s.status === 'published';
      return `
        <tr class="hover:bg-[#fafbfc] dark:hover:bg-[#141844]">
          <td class="px-5 py-3.5 font-mono font-semibold text-afro-red">${window.cmsEsc(s.code)}</td>
          <td class="px-4 py-3.5">
            <div class="font-semibold text-afro-blue dark:text-white">${window.cmsEsc(s.title)}</div>
            <div class="text-[11px] text-slate-500">${window.cmsEsc(s.tagline)}</div>
          </td>
          <td class="px-4 py-3.5 font-mono text-[10px] uppercase tracking-wider">${s.category === 'flagship' ? '<span class="rounded-md bg-afro-blue text-white px-2 py-0.5">FLAGSHIP</span>' : '<span class="rounded-md border border-[#e5e7eb] px-2 py-0.5 dark:border-[#242a63]">PILLAR</span>'}</td>
          <td class="px-4 py-3.5 text-slate-500">${window.cmsEsc(s.cta_label || '—')}</td>
          <td class="px-4 py-3.5">
            <button type="button" data-toggle="${s.id}" data-next="${pub ? 'draft' : 'published'}" class="inline-flex items-center gap-1.5 font-medium capitalize">
              <span class="status-dot ${pub ? 'bg-emerald-500' : 'bg-amber-500'}"></span>${window.cmsEsc(s.status)}
            </button>
          </td>
          <td class="px-4 py-3.5 text-right space-x-2">
            <button type="button" data-edit="${s.id}" class="font-mono text-[11px] text-afro-blue hover:text-afro-red dark:text-slate-200">Edit</button>
            <button type="button" data-del="${s.id}" data-name="${window.cmsEsc(s.title)}" class="font-mono text-[11px] text-afro-red hover:underline">Delete</button>
          </td>
        </tr>`;
    }).join('');

    tbody.querySelectorAll('[data-edit]').forEach((b) => b.addEventListener('click', () => openModal(rows.find((x) => x.id == b.dataset.edit))));
    tbody.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', () => window.cmsDelete('services', Number(b.dataset.del), b.dataset.name, load)));
    tbody.querySelectorAll('[data-toggle]').forEach((b) => b.addEventListener('click', () => window.cmsToggleStatus('services', Number(b.dataset.toggle), b.dataset.next, load)));
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('sf-save');
    window.setButtonLoading(btn, true, 'Saving...');
    const payload = Object.fromEntries(new FormData(form).entries());
    payload.resource = 'services';
    try {
      const json = await window.cmsApi('save', 'POST', payload);
      if (json.success) { closeModal(); window.AfroAlert.toast(json.message, 'success'); load(); }
      else window.AfroAlert.error('Error', json.message);
    } finally { window.setButtonLoading(btn, false); }
  });

  document.getElementById('srv-add-btn').addEventListener('click', () => openModal(null));
  document.getElementById('sm-close').addEventListener('click', closeModal);
  document.getElementById('sm-cancel').addEventListener('click', closeModal);
  load();
})();
</script>
JS;
cms_render_end($extraScripts);
