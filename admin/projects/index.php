<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

cms_render_start('Portfolio Systems', 'Portfolio Systems', 'projects', $admin, $siteSettings, $csrfToken, $pdo);
?>

<!-- Pathenol-inspired Header & Action Toolbar (image_3.png) -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">Portfolio Systems Database</h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage all deployed software systems showcased on Home and /our-work/.</p>
  </div>
  <div class="flex items-center gap-2.5">
    <button type="button" id="proj-refresh" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e5e7eb] bg-white px-3 py-2 text-xs font-medium text-afro-blue hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white">
      <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i><span>Refresh</span>
    </button>
    <button type="button" id="proj-add-btn" class="btn-navy py-2 px-4 text-xs">
      <i data-lucide="plus" class="h-3.5 w-3.5"></i><span>Add System</span>
    </button>
  </div>
</div>

<!-- 4 Pathenol Metric Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Total Systems</div>
    <div id="st-total" class="mt-2 font-display text-2xl font-bold text-afro-blue dark:text-white">--</div>
  </div>
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Published Live</div>
    <div id="st-pub" class="mt-2 font-display text-2xl font-bold text-emerald-600 dark:text-emerald-400">--</div>
  </div>
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Featured on Home</div>
    <div id="st-feat" class="mt-2 font-display text-2xl font-bold text-afro-red">--</div>
  </div>
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Domain Categories</div>
    <div id="st-cats" class="mt-2 font-display text-2xl font-bold text-afro-blue dark:text-white">--</div>
  </div>
</div>

<!-- Filterable Database Table -->
<div class="cms-panel overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5e7eb] px-5 py-3.5 dark:border-[#1f2454]">
    <div class="flex items-center gap-2.5 flex-wrap">
      <div class="relative">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-slate-400"></i>
        <input type="search" id="proj-search" placeholder="Search systems..." class="arch-input pl-9 py-1.5 text-xs w-56">
      </div>
      <select id="proj-cat-filter" class="arch-input py-1.5 px-3 text-xs w-auto">
        <option value="all">All Categories</option>
      </select>
    </div>
    <span id="proj-showing" class="font-mono text-[11px] text-slate-500"></span>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#e5e7eb] bg-[#fafbfc] font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:border-[#1f2454] dark:bg-[#0d102e]">
        <tr>
          <th class="px-5 py-3">Order</th>
          <th class="px-4 py-3">System</th>
          <th class="px-4 py-3">Category &amp; Sector</th>
          <th class="px-4 py-3">Tech Stack</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody id="proj-tbody" class="divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <tr><td colspan="6" class="p-6 text-center text-slate-400">Loading systems...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add / Edit System Modal -->
<div id="proj-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/70 p-4">
  <div class="w-full max-w-2xl rounded-xl border border-[#dce0e8] bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <h2 id="pm-heading" class="font-display text-lg font-bold">Add Portfolio System</h2>
      <button type="button" id="pm-close" class="p-1 hover:text-afro-red"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form id="proj-form" class="p-6 space-y-4 max-h-[78vh] overflow-y-auto">
      <input type="hidden" name="id" id="pf-id">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">System Title *</label>
          <input name="title" id="pf-title" required class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Category *</label>
          <input name="category" id="pf-category" required placeholder="Financial Services, E-Government..." class="arch-input py-2 text-xs">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Sector</label>
          <input name="sector" id="pf-sector" placeholder="Banking & Financial Services" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Technology Stack</label>
          <input name="tech_stack" id="pf-stack" placeholder="Java, Spring Boot, MySQL, React" class="arch-input py-2 text-xs">
        </div>
      </div>

      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Summary *</label>
        <textarea name="summary" id="pf-summary" rows="3" required class="arch-input py-2 text-xs"></textarea>
      </div>

      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Technical Architecture Notes</label>
        <textarea name="architecture_notes" id="pf-arch" rows="2" class="arch-input py-2 text-xs"></textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Image URL</label>
          <div class="flex gap-2">
            <input name="image_url" id="pf-image" value="/assets/images/portfolio/project-1.jpg" class="arch-input py-2 text-xs flex-1">
            <label class="cursor-pointer rounded-lg border border-[#e5e7eb] px-3 py-2 text-xs font-medium hover:border-afro-blue dark:border-[#242a63]">
              Upload<input type="file" id="pf-file" accept="image/*" class="hidden">
            </label>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Sort Order</label>
            <input type="number" name="sort_order" id="pf-order" value="1" class="arch-input py-2 text-xs">
          </div>
          <div>
            <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Status</label>
            <select name="status" id="pf-status" class="arch-input py-2 text-xs">
              <option value="published">Published</option>
              <option value="draft">Draft</option>
              <option value="archived">Archived</option>
            </select>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">External CTA Label</label>
          <input name="cta_label" id="pf-cta-label" placeholder="Go To Website" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">External CTA URL</label>
          <input name="cta_url" id="pf-cta-url" placeholder="https://..." class="arch-input py-2 text-xs">
        </div>
      </div>

      <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
        <input type="checkbox" name="featured" id="pf-featured" value="1" class="h-4 w-4 accent-afro-red">
        <span>Feature this system on the Home page</span>
      </label>

      <div class="pt-4 border-t border-[#e5e7eb] dark:border-[#242a63] flex justify-end gap-2.5">
        <button type="button" id="pm-cancel" class="btn-outline py-2 px-4 text-xs">Cancel</button>
        <button type="submit" id="pf-save" class="btn-primary py-2 px-5 text-xs">Save System</button>
      </div>
    </form>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let rows = [];
  const modal = document.getElementById('proj-modal');
  const form = document.getElementById('proj-form');
  const basePath = window.AFRO_CMS.basePath || '';

  function openModal(item) {
    form.reset();
    document.getElementById('pm-heading').textContent = item ? 'Edit Portfolio System' : 'Add Portfolio System';
    document.getElementById('pf-id').value = item ? item.id : '';
    document.getElementById('pf-title').value = item ? item.title : '';
    document.getElementById('pf-category').value = item ? item.category : 'Enterprise Systems';
    document.getElementById('pf-sector').value = item ? (item.sector || '') : '';
    document.getElementById('pf-stack').value = item ? (item.tech_stack || '') : '';
    document.getElementById('pf-summary').value = item ? item.summary : '';
    document.getElementById('pf-arch').value = item ? (item.architecture_notes || '') : '';
    document.getElementById('pf-image').value = item ? item.image_url : '/assets/images/portfolio/project-1.jpg';
    document.getElementById('pf-order').value = item ? item.sort_order : (rows.length + 1);
    document.getElementById('pf-status').value = item ? item.status : 'published';
    document.getElementById('pf-cta-label').value = item ? (item.cta_label || '') : '';
    document.getElementById('pf-cta-url').value = item ? (item.cta_url || '') : '';
    document.getElementById('pf-featured').checked = item ? Number(item.featured) === 1 : false;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

  function render() {
    const q = (document.getElementById('proj-search').value || '').toLowerCase();
    const cat = document.getElementById('proj-cat-filter').value;
    const filtered = rows.filter((r) => {
      if (cat !== 'all' && r.category !== cat) return false;
      if (q && !(r.title + ' ' + r.category + ' ' + (r.tech_stack || '')).toLowerCase().includes(q)) return false;
      return true;
    });

    document.getElementById('proj-showing').textContent = filtered.length + ' of ' + rows.length + ' systems';
    const tbody = document.getElementById('proj-tbody');
    if (!filtered.length) {
      tbody.innerHTML = '<tr><td colspan="6" class="p-6 text-center text-slate-400">No matching systems.</td></tr>';
      return;
    }

    tbody.innerHTML = filtered.map((r) => {
      const dot = r.status === 'published' ? 'bg-emerald-500' : (r.status === 'draft' ? 'bg-amber-500' : 'bg-slate-400');
      const nextStatus = r.status === 'published' ? 'draft' : 'published';
      return `
        <tr class="hover:bg-[#fafbfc] dark:hover:bg-[#141844]">
          <td class="px-5 py-3 font-mono text-slate-400">#${r.sort_order}</td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-3">
              <img src="${window.cmsEsc(basePath + r.image_url)}" alt="" class="h-10 w-14 rounded-md object-cover border border-[#e5e7eb] dark:border-[#242a63]">
              <div>
                <div class="font-semibold text-afro-blue dark:text-white">${window.cmsEsc(r.title)} ${Number(r.featured) ? '<span class="ml-1 font-mono text-[9px] uppercase text-afro-red">★ FEATURED</span>' : ''}</div>
                <div class="text-[11px] text-slate-500 line-clamp-1 max-w-xs">${window.cmsEsc(r.summary)}</div>
              </div>
            </div>
          </td>
          <td class="px-4 py-3">
            <div class="font-medium text-afro-blue dark:text-slate-200">${window.cmsEsc(r.category)}</div>
            <div class="text-[11px] text-slate-500">${window.cmsEsc(r.sector || '—')}</div>
          </td>
          <td class="px-4 py-3 font-mono text-[11px] text-slate-500 max-w-[180px] truncate">${window.cmsEsc(r.tech_stack || '—')}</td>
          <td class="px-4 py-3">
            <button type="button" data-toggle-id="${r.id}" data-next="${nextStatus}" class="inline-flex items-center gap-1.5 font-medium capitalize hover:underline">
              <span class="status-dot ${dot}"></span><span>${window.cmsEsc(r.status)}</span>
            </button>
          </td>
          <td class="px-4 py-3 text-right space-x-2">
            <button type="button" data-edit-id="${r.id}" class="font-mono text-[11px] text-afro-blue hover:text-afro-red dark:text-slate-200">Edit</button>
            <button type="button" data-del-id="${r.id}" data-del-name="${window.cmsEsc(r.title)}" class="font-mono text-[11px] text-afro-red hover:underline">Delete</button>
          </td>
        </tr>`;
    }).join('');

    tbody.querySelectorAll('[data-edit-id]').forEach((b) => b.addEventListener('click', () => {
      openModal(rows.find((x) => x.id == b.dataset.editId));
    }));
    tbody.querySelectorAll('[data-del-id]').forEach((b) => b.addEventListener('click', () => {
      window.cmsDelete('projects', Number(b.dataset.delId), b.dataset.delName, () => load(false));
    }));
    tbody.querySelectorAll('[data-toggle-id]').forEach((b) => b.addEventListener('click', () => {
      window.cmsToggleStatus('projects', Number(b.dataset.toggleId), b.dataset.next, () => load(false));
    }));
  }

  async function load(spin) {
    const btn = document.getElementById('proj-refresh');
    if (spin) window.setButtonLoading(btn, true, 'Loading...');
    try {
      const json = await window.cmsApi('list', 'GET', null, { resource: 'projects' });
      if (!json.success) return;
      rows = json.data || [];
      const cats = [...new Set(rows.map((r) => r.category))].sort();
      const sel = document.getElementById('proj-cat-filter');
      const prev = sel.value;
      sel.innerHTML = '<option value="all">All Categories</option>' + cats.map((c) => `<option value="${window.cmsEsc(c)}">${window.cmsEsc(c)}</option>`).join('');
      if (cats.includes(prev)) sel.value = prev;

      document.getElementById('st-total').textContent = rows.length;
      document.getElementById('st-pub').textContent = rows.filter((r) => r.status === 'published').length;
      document.getElementById('st-feat').textContent = rows.filter((r) => Number(r.featured) === 1).length;
      document.getElementById('st-cats').textContent = cats.length;
      render();
    } finally {
      if (spin) window.setButtonLoading(btn, false);
    }
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('pf-save');
    window.setButtonLoading(btn, true, 'Saving...');
    const payload = Object.fromEntries(new FormData(form).entries());
    payload.resource = 'projects';
    payload.featured = document.getElementById('pf-featured').checked ? 1 : 0;
    try {
      const json = await window.cmsApi('save', 'POST', payload);
      if (json.success) {
        closeModal();
        window.AfroAlert.toast(json.message, 'success');
        load(false);
      } else {
        window.AfroAlert.error('Save Error', json.message);
      }
    } finally {
      window.setButtonLoading(btn, false);
    }
  });

  document.getElementById('pf-file').addEventListener('change', (e) => window.cmsUploadImage(e.target, document.getElementById('pf-image')));
  document.getElementById('proj-add-btn').addEventListener('click', () => openModal(null));
  document.getElementById('pm-close').addEventListener('click', closeModal);
  document.getElementById('pm-cancel').addEventListener('click', closeModal);
  document.getElementById('proj-refresh').addEventListener('click', () => load(true));
  document.getElementById('proj-search').addEventListener('input', render);
  document.getElementById('proj-cat-filter').addEventListener('change', render);
  load(false);
})();
</script>
JS;
cms_render_end($extraScripts);
