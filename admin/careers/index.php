<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

cms_render_start('Careers & Hiring', 'Careers & Hiring', 'careers', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">Careers &amp; Candidate Pipeline</h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Post openings to /careers/ and review live incoming job applications.</p>
  </div>
  <button type="button" id="job-add-btn" class="btn-navy py-2 px-4 text-xs self-start">
    <i data-lucide="plus" class="h-3.5 w-3.5"></i><span>Post Role</span>
  </button>
</div>

<!-- Tabs -->
<div class="flex items-center gap-6 border-b border-[#e5e7eb] mb-5 text-xs font-semibold dark:border-[#1f2454]">
  <button type="button" data-ctab="roles" class="ctab-btn border-b-2 border-afro-red pb-3 text-afro-blue dark:text-white">Open &amp; Draft Roles</button>
  <button type="button" data-ctab="apps" class="ctab-btn border-b-2 border-transparent pb-3 text-slate-500 hover:text-afro-blue">Candidate Applications</button>
</div>

<!-- Roles Table -->
<div id="tab-roles" class="cms-panel overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#e5e7eb] bg-[#fafbfc] font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:border-[#1f2454] dark:bg-[#0d102e]">
        <tr>
          <th class="px-5 py-3">Role Title</th>
          <th class="px-4 py-3">Department &amp; Discipline</th>
          <th class="px-4 py-3">Type &amp; Location</th>
          <th class="px-4 py-3">Applicants</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody id="roles-tbody" class="divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <tr><td colspan="6" class="p-6 text-center text-slate-400">Loading roles...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Applications Table -->
<div id="tab-apps" class="hidden cms-panel overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#e5e7eb] bg-[#fafbfc] font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:border-[#1f2454] dark:bg-[#0d102e]">
        <tr>
          <th class="px-5 py-3">Candidate</th>
          <th class="px-4 py-3">Applied Role</th>
          <th class="px-4 py-3">Cover Note</th>
          <th class="px-4 py-3">Stage</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody id="apps-tbody" class="divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <tr><td colspan="5" class="p-6 text-center text-slate-400">Loading applications...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add/Edit Role Modal -->
<div id="role-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/70 p-4">
  <div class="w-full max-w-2xl rounded-xl border border-[#dce0e8] bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <h2 id="rm-heading" class="font-display text-lg font-bold">Post Career Role</h2>
      <button type="button" id="rm-close"><i data-lucide="x" class="h-4 w-4"></i></button>
    </div>
    <form id="role-form" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
      <input type="hidden" name="id" id="rf-id">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Role Title *</label>
          <input name="title" id="rf-title" required class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Department</label>
          <input name="department" id="rf-dept" value="Engineering" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Employment Type</label>
          <select name="employment_type" id="rf-type" class="arch-input py-2 text-xs">
            <option value="Full Time">Full Time</option>
            <option value="Contract">Contract</option>
            <option value="Internship">Internship</option>
          </select>
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Discipline</label>
          <select name="discipline" id="rf-disc" class="arch-input py-2 text-xs">
            <option value="Back-end">Back-end</option>
            <option value="Front-end">Front-end</option>
            <option value="Mobile">Mobile</option>
            <option value="Full-stack">Full-stack</option>
            <option value="Infrastructure">Infrastructure</option>
            <option value="Business & Sales">Business &amp; Sales</option>
          </select>
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Status</label>
          <select name="status" id="rf-status" class="arch-input py-2 text-xs">
            <option value="open">Open</option>
            <option value="closed">Closed</option>
            <option value="draft">Draft</option>
          </select>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Location</label>
          <input name="location" id="rf-loc" value="Harare, Zimbabwe" class="arch-input py-2 text-xs">
        </div>
        <div>
          <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Closing Date</label>
          <input type="date" name="closing_date" id="rf-date" class="arch-input py-2 text-xs">
        </div>
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Summary *</label>
        <textarea name="summary" id="rf-summary" rows="3" required class="arch-input py-2 text-xs"></textarea>
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">Key Requirements</label>
        <textarea name="requirements" id="rf-reqs" rows="4" class="arch-input py-2 text-xs"></textarea>
      </div>
      <div>
        <label class="block font-mono text-[10px] uppercase tracking-wider text-slate-500 mb-1">How To Apply</label>
        <input name="how_to_apply" id="rf-how" value="Apply directly via our careers portal or email hr@afrosoft.co.zw." class="arch-input py-2 text-xs">
      </div>
      <div class="pt-4 border-t border-[#e5e7eb] dark:border-[#242a63] flex justify-end gap-2.5">
        <button type="button" id="rm-cancel" class="btn-outline py-2 px-4 text-xs">Cancel</button>
        <button type="submit" id="rf-save" class="btn-primary py-2 px-5 text-xs">Save Role</button>
      </div>
    </form>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let roles = [];
  let apps = [];
  const modal = document.getElementById('role-modal');
  const form = document.getElementById('role-form');

  function openModal(r) {
    form.reset();
    document.getElementById('rm-heading').textContent = r ? 'Edit Career Role' : 'Post Career Role';
    document.getElementById('rf-id').value = r ? r.id : '';
    document.getElementById('rf-title').value = r ? r.title : '';
    document.getElementById('rf-dept').value = r ? r.department : 'Engineering';
    document.getElementById('rf-type').value = r ? r.employment_type : 'Full Time';
    document.getElementById('rf-disc').value = r ? r.discipline : 'Back-end';
    document.getElementById('rf-status').value = r ? r.status : 'open';
    document.getElementById('rf-loc').value = r ? r.location : 'Harare, Zimbabwe';
    document.getElementById('rf-date').value = r ? (r.closing_date || '') : '';
    document.getElementById('rf-summary').value = r ? r.summary : '';
    document.getElementById('rf-reqs').value = r ? r.requirements : '';
    document.getElementById('rf-how').value = r ? r.how_to_apply : 'Apply online or email hr@afrosoft.co.zw.';
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

  async function loadAll() {
    const [rJson, aJson] = await Promise.all([
      window.cmsApi('list', 'GET', null, { resource: 'careers' }),
      window.cmsApi('list', 'GET', null, { resource: 'job_applications' }),
    ]);

    if (rJson.success) {
      roles = rJson.data || [];
      const tbody = document.getElementById('roles-tbody');
      tbody.innerHTML = roles.map((r) => {
        const dot = r.status === 'open' ? 'bg-emerald-500' : (r.status === 'draft' ? 'bg-amber-500' : 'bg-slate-400');
        const next = r.status === 'open' ? 'closed' : 'open';
        return `
          <tr class="hover:bg-[#fafbfc] dark:hover:bg-[#141844]">
            <td class="px-5 py-3.5 font-semibold text-afro-blue dark:text-white">${window.cmsEsc(r.title)}</td>
            <td class="px-4 py-3.5 text-slate-600 dark:text-slate-300">${window.cmsEsc(r.department)} · <span class="font-mono text-[11px]">${window.cmsEsc(r.discipline)}</span></td>
            <td class="px-4 py-3.5 text-slate-500">${window.cmsEsc(r.employment_type)} · ${window.cmsEsc(r.location)}</td>
            <td class="px-4 py-3.5 font-mono font-semibold text-afro-blue dark:text-white">${r.applications_count || 0}</td>
            <td class="px-4 py-3.5">
              <button type="button" data-toggle="${r.id}" data-next="${next}" class="inline-flex items-center gap-1.5 font-medium capitalize">
                <span class="status-dot ${dot}"></span>${window.cmsEsc(r.status)}
              </button>
            </td>
            <td class="px-4 py-3.5 text-right space-x-2">
              <button type="button" data-edit="${r.id}" class="font-mono text-[11px] text-afro-blue hover:text-afro-red dark:text-slate-200">Edit</button>
              <button type="button" data-del="${r.id}" data-name="${window.cmsEsc(r.title)}" class="font-mono text-[11px] text-afro-red hover:underline">Delete</button>
            </td>
          </tr>`;
      }).join('');
      tbody.querySelectorAll('[data-edit]').forEach((b) => b.addEventListener('click', () => openModal(roles.find((x) => x.id == b.dataset.edit))));
      tbody.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', () => window.cmsDelete('careers', Number(b.dataset.del), b.dataset.name, loadAll)));
      tbody.querySelectorAll('[data-toggle]').forEach((b) => b.addEventListener('click', () => window.cmsToggleStatus('careers', Number(b.dataset.toggle), b.dataset.next, loadAll)));
    }

    if (aJson.success) {
      apps = aJson.data || [];
      const atbody = document.getElementById('apps-tbody');
      atbody.innerHTML = apps.map((a) => `
        <tr class="hover:bg-[#fafbfc] dark:hover:bg-[#141844]">
          <td class="px-5 py-3.5">
            <div class="font-semibold text-afro-blue dark:text-white">${window.cmsEsc(a.applicant_name)}</div>
            <div class="text-[11px] text-slate-500">${window.cmsEsc(a.email)}${a.phone ? ' · ' + window.cmsEsc(a.phone) : ''}</div>
            ${a.portfolio_url ? `<a href="${window.cmsEsc(a.portfolio_url)}" target="_blank" class="font-mono text-[10px] text-afro-red hover:underline">Portfolio / CV Link ↗</a>` : ''}
          </td>
          <td class="px-4 py-3.5 font-medium text-afro-blue dark:text-slate-200">${window.cmsEsc(a.job_title)}</td>
          <td class="px-4 py-3.5 text-slate-600 dark:text-slate-300 max-w-md">${window.cmsEsc(a.cover_letter)}</td>
          <td class="px-4 py-3.5">
            <select data-app-status="${a.id}" class="arch-input py-1 px-2 text-xs w-auto">
              ${['new','reviewing','shortlisted','rejected'].map((st) => `<option value="${st}" ${a.status === st ? 'selected' : ''}>${st}</option>`).join('')}
            </select>
          </td>
          <td class="px-4 py-3.5 text-right">
            <button type="button" data-del-app="${a.id}" data-name="${window.cmsEsc(a.applicant_name)}" class="font-mono text-[11px] text-afro-red hover:underline">Remove</button>
          </td>
        </tr>
      `).join('') || '<tr><td colspan="5" class="p-8 text-center text-slate-400">No applications received yet. Applications submitted on /careers/ appear here live.</td></tr>';

      atbody.querySelectorAll('[data-app-status]').forEach((sel) => sel.addEventListener('change', () => {
        window.cmsToggleStatus('job_applications', Number(sel.dataset.appStatus), sel.value, loadAll);
      }));
      atbody.querySelectorAll('[data-del-app]').forEach((b) => b.addEventListener('click', () => {
        window.cmsDelete('job_applications', Number(b.dataset.delApp), b.dataset.name, loadAll);
      }));
    }
  }

  document.querySelectorAll('.ctab-btn').forEach((b) => b.addEventListener('click', () => {
    const isRoles = b.dataset.ctab === 'roles';
    document.getElementById('tab-roles').classList.toggle('hidden', !isRoles);
    document.getElementById('tab-apps').classList.toggle('hidden', isRoles);
    document.querySelectorAll('.ctab-btn').forEach((o) => {
      const a = o === b;
      o.classList.toggle('border-afro-red', a);
      o.classList.toggle('text-afro-blue', a);
      o.classList.toggle('dark:text-white', a);
      o.classList.toggle('border-transparent', !a);
      o.classList.toggle('text-slate-500', !a);
    });
  }));

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('rf-save');
    window.setButtonLoading(btn, true, 'Saving...');
    const payload = Object.fromEntries(new FormData(form).entries());
    payload.resource = 'careers';
    try {
      const json = await window.cmsApi('save', 'POST', payload);
      if (json.success) { closeModal(); window.AfroAlert.toast(json.message, 'success'); loadAll(); }
      else window.AfroAlert.error('Error', json.message);
    } finally { window.setButtonLoading(btn, false); }
  });

  document.getElementById('job-add-btn').addEventListener('click', () => openModal(null));
  document.getElementById('rm-close').addEventListener('click', closeModal);
  document.getElementById('rm-cancel').addEventListener('click', closeModal);
  loadAll();
})();
</script>
JS;
cms_render_end($extraScripts);
