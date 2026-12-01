<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

cms_render_start('Team Directory', 'Team Directory', 'team', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">Member Database</h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage Afrosoft Holdings leadership and engineering directory displayed on /our-team/.</p>
  </div>
  <div class="flex items-center gap-2.5">
    <button type="button" id="team-refresh" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e5e7eb] bg-white px-3 py-2 text-xs font-medium text-afro-blue hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white">
      <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i><span>Refresh</span>
    </button>
    <button type="button" id="team-add-btn" class="btn-navy py-2 px-4 text-xs">
      <i data-lucide="plus" class="h-3.5 w-3.5"></i><span>Add Member</span>
    </button>
  </div>
</div>

<!-- 4 Pathenol Metric Cards (image_3.png) -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Total Members</div>
    <div id="tm-total" class="mt-2 font-display text-2xl font-bold text-afro-blue dark:text-white">--</div>
  </div>
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Active Rate</div>
    <div id="tm-active-rate" class="mt-2 font-display text-2xl font-bold text-emerald-600 dark:text-emerald-400">--</div>
  </div>
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Engineering Squad</div>
    <div id="tm-eng" class="mt-2 font-display text-2xl font-bold text-afro-blue dark:text-white">--</div>
  </div>
  <div class="cms-panel p-4">
    <div class="text-xs text-slate-500">Leadership</div>
    <div id="tm-lead" class="mt-2 font-display text-2xl font-bold text-afro-red">--</div>
  </div>
</div>

<div class="cms-panel overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5e7eb] px-5 py-3.5 dark:border-[#1f2454]">
    <div class="flex items-center gap-2.5 flex-wrap">
      <div class="relative">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-slate-400"></i>
        <input type="search" id="team-search" placeholder="Search member or role..." class="arch-input pl-9 py-1.5 text-xs w-56">
      </div>
      <select id="team-dept-filter" class="arch-input py-1.5 px-3 text-xs w-auto">
        <option value="all">All Departments</option>
      </select>
    </div>
    <span id="team-showing" class="font-mono text-[11px] text-slate-500"></span>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#e5e7eb] bg-[#fafbfc] font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:border-[#1f2454] dark:bg-[#0d102e]">
        <tr>
          <th class="px-5 py-3">No</th>
          <th class="px-4 py-3">Full Name</th>
          <th class="px-4 py-3">Member Role</th>
          <th class="px-4 py-3">Department</th>
          <th class="px-4 py-3">Work Type</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody id="team-tbody" class="divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <tr><td colspan="7" class="p-6 text-center text-slate-400">Loading team directory...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add / Edit Member Modal -->
<div id="team-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/70 p-4">
  <div class="w-full max-w-xl rounded-xl border border-[#dce0e8] bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <h2 id="tm-heading" class="font-display text-lg font-bold">Add Team Member</h2>
      <button type="button" id="tm-close" class="p-1 hover:text-afro-red"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form id="team-form" class="p-6 space-y-4">
      <input type="hidden" name="id" id="tf-id">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Full Name *</label>
          <input name="full_name" id="tf-name" required class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Role / Title *</label>
          <input name="role" id="tf-role" required class="arch-input py-2 text-xs">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Department</label>
          <input name="department" id="tf-dept" value="Engineering" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Location</label>
          <input name="location" id="tf-loc" value="Harare, Zimbabwe" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Work Type</label>
          <select name="work_type" id="tf-type" class="arch-input py-2 text-xs">
            <option value="Full Time">Full Time</option>
            <option value="Leadership">Leadership</option>
            <option value="Contract">Contract</option>
          </select>
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Status</label>
          <select name="status" id="tf-status" class="arch-input py-2 text-xs">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Order</label>
          <input type="number" name="sort_order" id="tf-order" value="21" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Portrait URL</label>
        <div class="flex gap-2">
          <input name="photo_url" id="tf-photo" value="/assets/images/team/member-1.jpg" class="arch-input py-2 text-xs flex-1">
          <label class="cursor-pointer rounded-lg border border-[#e5e7eb] px-3 py-2 text-xs font-medium hover:border-afro-blue dark:border-[#242a63]">
            Upload<input type="file" id="tf-file" accept="image/*" class="hidden">
          </label>
        </div>
      </div>
      <div class="pt-4 border-t border-[#e5e7eb] dark:border-[#242a63] flex justify-end gap-2.5">
        <button type="button" id="tm-cancel" class="btn-outline py-2 px-4 text-xs">Cancel</button>
        <button type="submit" id="tf-save" class="btn-primary py-2 px-5 text-xs">Save Member</button>
      </div>
    </form>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let rows = [];
  const modal = document.getElementById('team-modal');
  const form = document.getElementById('team-form');
  const basePath = window.AFRO_CMS.basePath || '';

  function openModal(m) {
    form.reset();
    document.getElementById('tm-heading').textContent = m ? 'Edit Team Member' : 'Add Team Member';
    document.getElementById('tf-id').value = m ? m.id : '';
    document.getElementById('tf-name').value = m ? m.full_name : '';
    document.getElementById('tf-role').value = m ? m.role : '';
    document.getElementById('tf-dept').value = m ? m.department : 'Engineering';
    document.getElementById('tf-loc').value = m ? m.location : 'Harare, Zimbabwe';
    document.getElementById('tf-type').value = m ? m.work_type : 'Full Time';
    document.getElementById('tf-status').value = m ? m.status : 'active';
    document.getElementById('tf-order').value = m ? m.sort_order : (rows.length + 1);
    document.getElementById('tf-photo').value = m ? m.photo_url : '/assets/images/team/member-1.jpg';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

  function render() {
    const q = (document.getElementById('team-search').value || '').toLowerCase();
    const dept = document.getElementById('team-dept-filter').value;
    const filtered = rows.filter((r) => {
      if (dept !== 'all' && r.department !== dept) return false;
      if (q && !(r.full_name + ' ' + r.role + ' ' + r.department).toLowerCase().includes(q)) return false;
      return true;
    });

    document.getElementById('team-showing').textContent = '1 - ' + filtered.length + ' of ' + rows.length + ' Members';
    const tbody = document.getElementById('team-tbody');
    tbody.innerHTML = filtered.map((m, idx) => {
      const active = m.status === 'active';
      return `
        <tr class="hover:bg-[#fafbfc] dark:hover:bg-[#141844]">
          <td class="px-5 py-3 font-mono text-slate-400">${idx + 1}</td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-3">
              <img src="${window.cmsEsc(basePath + m.photo_url)}" alt="" class="h-8 w-8 rounded-full object-cover object-top border border-[#e5e7eb]">
              <span class="font-semibold text-afro-blue dark:text-white">${window.cmsEsc(m.full_name)}</span>
            </div>
          </td>
          <td class="px-4 py-3 text-slate-600 dark:text-slate-300">${window.cmsEsc(m.role)}</td>
          <td class="px-4 py-3 font-mono text-[11px] text-slate-500">${window.cmsEsc(m.department)}</td>
          <td class="px-4 py-3 text-slate-600 dark:text-slate-300">${window.cmsEsc(m.work_type)}</td>
          <td class="px-4 py-3">
            <button type="button" data-toggle="${m.id}" data-next="${active ? 'inactive' : 'active'}" class="inline-flex items-center gap-1.5 font-medium capitalize hover:underline">
              <span class="status-dot ${active ? 'bg-emerald-500' : 'bg-afro-red'}"></span>
              <span>${window.cmsEsc(m.status)}</span>
            </button>
          </td>
          <td class="px-4 py-3 text-right space-x-2">
            <button type="button" data-edit="${m.id}" class="font-mono text-[11px] text-afro-blue hover:text-afro-red dark:text-slate-200">Edit</button>
            <button type="button" data-del="${m.id}" data-name="${window.cmsEsc(m.full_name)}" class="font-mono text-[11px] text-afro-red hover:underline">Delete</button>
          </td>
        </tr>`;
    }).join('') || '<tr><td colspan="7" class="p-6 text-center text-slate-400">No members found.</td></tr>';

    tbody.querySelectorAll('[data-edit]').forEach((b) => b.addEventListener('click', () => openModal(rows.find((x) => x.id == b.dataset.edit))));
    tbody.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', () => window.cmsDelete('team_members', Number(b.dataset.del), b.dataset.name, () => load(false))));
    tbody.querySelectorAll('[data-toggle]').forEach((b) => b.addEventListener('click', () => window.cmsToggleStatus('team_members', Number(b.dataset.toggle), b.dataset.next, () => load(false))));
  }

  async function load(spin) {
    const btn = document.getElementById('team-refresh');
    if (spin) window.setButtonLoading(btn, true, 'Syncing...');
    try {
      const json = await window.cmsApi('list', 'GET', null, { resource: 'team_members' });
      if (!json.success) return;
      rows = json.data || [];
      const depts = [...new Set(rows.map((r) => r.department))].sort();
      const sel = document.getElementById('team-dept-filter');
      const prev = sel.value;
      sel.innerHTML = '<option value="all">All Departments</option>' + depts.map((d) => `<option value="${window.cmsEsc(d)}">${window.cmsEsc(d)}</option>`).join('');
      if (depts.includes(prev)) sel.value = prev;

      const activeCnt = rows.filter((r) => r.status === 'active').length;
      document.getElementById('tm-total').textContent = rows.length;
      document.getElementById('tm-active-rate').textContent = rows.length ? Math.round((activeCnt / rows.length) * 100) + '%' : '0%';
      document.getElementById('tm-eng').textContent = rows.filter((r) => r.department === 'Engineering').length;
      document.getElementById('tm-lead').textContent = rows.filter((r) => r.department === 'Leadership').length;
      render();
    } finally {
      if (spin) window.setButtonLoading(btn, false);
    }
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('tf-save');
    window.setButtonLoading(btn, true, 'Saving...');
    const payload = Object.fromEntries(new FormData(form).entries());
    payload.resource = 'team_members';
    try {
      const json = await window.cmsApi('save', 'POST', payload);
      if (json.success) {
        closeModal();
        window.AfroAlert.toast(json.message, 'success');
        load(false);
      } else {
        window.AfroAlert.error('Error', json.message);
      }
    } finally {
      window.setButtonLoading(btn, false);
    }
  });

  document.getElementById('tf-file').addEventListener('change', (e) => window.cmsUploadImage(e.target, document.getElementById('tf-photo')));
  document.getElementById('team-add-btn').addEventListener('click', () => openModal(null));
  document.getElementById('tm-close').addEventListener('click', closeModal);
  document.getElementById('tm-cancel').addEventListener('click', closeModal);
  document.getElementById('team-refresh').addEventListener('click', () => load(true));
  document.getElementById('team-search').addEventListener('input', render);
  document.getElementById('team-dept-filter').addEventListener('change', render);
  load(false);
})();
</script>
JS;
cms_render_end($extraScripts);
