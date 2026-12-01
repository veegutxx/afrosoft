<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

cms_render_start('Accolades & Awards', 'Accolades & Awards', 'accolades', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">Accolades &amp; Industry Awards</h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage Afrosoft’s national and continental ICT awards displayed on the homepage.</p>
  </div>
  <button type="button" id="acc-add-btn" class="btn-navy py-2 px-4 text-xs self-start">
    <i data-lucide="plus" class="h-3.5 w-3.5"></i><span>Add Accolade</span>
  </button>
</div>

<div class="cms-panel overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#e5e7eb] bg-[#fafbfc] font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:border-[#1f2454] dark:bg-[#0d102e]">
        <tr>
          <th class="px-5 py-3">Year</th>
          <th class="px-4 py-3">Award Title</th>
          <th class="px-4 py-3">Awarding Institution</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody id="acc-tbody" class="divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <tr><td colspan="5" class="p-6 text-center text-slate-400">Loading accolades...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="acc-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/70 p-4">
  <div class="w-full max-w-lg rounded-xl border border-[#dce0e8] bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <h2 id="am-heading" class="font-display text-lg font-bold">Add Accolade</h2>
      <button type="button" id="am-close"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form id="acc-form" class="p-6 space-y-4">
      <input type="hidden" name="id" id="af-id">
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Award Title *</label>
        <input name="title" id="af-title" required class="arch-input py-2 text-xs">
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Awarding Body *</label>
        <input name="awarding_body" id="af-body" required class="arch-input py-2 text-xs">
      </div>
      <div class="grid grid-cols-3 gap-3">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Year *</label>
          <input type="number" name="year" id="af-year" required value="<?= date('Y') ?>" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Order</label>
          <input type="number" name="sort_order" id="af-order" value="1" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Status</label>
          <select name="status" id="af-status" class="arch-input py-2 text-xs">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
          </select>
        </div>
      </div>
      <div class="pt-4 border-t border-[#e5e7eb] dark:border-[#242a63] flex justify-end gap-2.5">
        <button type="button" id="am-cancel" class="btn-outline py-2 px-4 text-xs">Cancel</button>
        <button type="submit" id="af-save" class="btn-primary py-2 px-5 text-xs">Save Award</button>
      </div>
    </form>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let rows = [];
  const modal = document.getElementById('acc-modal');
  const form = document.getElementById('acc-form');

  function openModal(a) {
    form.reset();
    document.getElementById('am-heading').textContent = a ? 'Edit Accolade' : 'Add Accolade';
    document.getElementById('af-id').value = a ? a.id : '';
    document.getElementById('af-title').value = a ? a.title : '';
    document.getElementById('af-body').value = a ? a.awarding_body : '';
    document.getElementById('af-year').value = a ? a.year : new Date().getFullYear();
    document.getElementById('af-order').value = a ? a.sort_order : (rows.length + 1);
    document.getElementById('af-status').value = a ? a.status : 'published';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

  async function load() {
    const json = await window.cmsApi('list', 'GET', null, { resource: 'accolades' });
    if (!json.success) return;
    rows = json.data || [];
    const tbody = document.getElementById('acc-tbody');
    tbody.innerHTML = rows.map((a) => {
      const pub = a.status === 'published';
      return `
        <tr class="hover:bg-[#fafbfc] dark:hover:bg-[#141844]">
          <td class="px-5 py-3.5 font-display text-base font-bold text-afro-red">${a.year}</td>
          <td class="px-4 py-3.5 font-semibold text-afro-blue dark:text-white">${window.cmsEsc(a.title)}</td>
          <td class="px-4 py-3.5 text-slate-600 dark:text-slate-300">${window.cmsEsc(a.awarding_body)}</td>
          <td class="px-4 py-3.5">
            <button type="button" data-toggle="${a.id}" data-next="${pub ? 'draft' : 'published'}" class="inline-flex items-center gap-1.5 font-medium capitalize">
              <span class="status-dot ${pub ? 'bg-emerald-500' : 'bg-amber-500'}"></span>${window.cmsEsc(a.status)}
            </button>
          </td>
          <td class="px-4 py-3.5 text-right space-x-2">
            <button type="button" data-edit="${a.id}" class="font-mono text-[11px] text-afro-blue hover:text-afro-red dark:text-slate-200">Edit</button>
            <button type="button" data-del="${a.id}" data-name="${window.cmsEsc(a.title)}" class="font-mono text-[11px] text-afro-red hover:underline">Delete</button>
          </td>
        </tr>`;
    }).join('');

    tbody.querySelectorAll('[data-edit]').forEach((b) => b.addEventListener('click', () => openModal(rows.find((x) => x.id == b.dataset.edit))));
    tbody.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', () => window.cmsDelete('accolades', Number(b.dataset.del), b.dataset.name, load)));
    tbody.querySelectorAll('[data-toggle]').forEach((b) => b.addEventListener('click', () => window.cmsToggleStatus('accolades', Number(b.dataset.toggle), b.dataset.next, load)));
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('af-save');
    window.setButtonLoading(btn, true, 'Saving...');
    const payload = Object.fromEntries(new FormData(form).entries());
    payload.resource = 'accolades';
    try {
      const json = await window.cmsApi('save', 'POST', payload);
      if (json.success) { closeModal(); window.AfroAlert.toast(json.message, 'success'); load(); }
      else window.AfroAlert.error('Error', json.message);
    } finally { window.setButtonLoading(btn, false); }
  });

  document.getElementById('acc-add-btn').addEventListener('click', () => openModal(null));
  document.getElementById('am-close').addEventListener('click', closeModal);
  document.getElementById('am-cancel').addEventListener('click', closeModal);
  load();
})();
</script>
JS;
cms_render_end($extraScripts);
