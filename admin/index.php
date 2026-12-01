<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__) . '/includes/cms_layout.php';

cms_render_start('Dashboard Overview', 'Dashboard', 'overview', $admin, $siteSettings, $csrfToken, $pdo);
?>

<!-- Greeting & Toolbar (Kravio image.png inspired) -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">
      Hello, <?= e($admin['full_name']) ?>
    </h1>
    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
      Live telemetry and content governance across Afrosoft Holdings website modules.
    </p>
  </div>
  <div class="flex items-center gap-2.5">
    <button type="button" id="dash-refresh-btn" class="inline-flex items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-3.5 py-2 text-xs font-medium text-afro-blue hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white">
      <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
      <span>Sync Data</span>
    </button>
    <a href="<?= e(app_url('/admin/projects/')) ?>" class="btn-navy py-2 px-4 text-xs">
      <i data-lucide="plus" class="h-3.5 w-3.5"></i>
      <span>Add System</span>
    </a>
  </div>
</div>

<!-- Main Dashboard Grid: Left 8 cols (3 Hatched KPI Cards + Bar Trend Chart) | Right 4 cols (Latest Updates Timeline) -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-5">
  <div class="xl:col-span-8 space-y-5">
    <!-- 3 Hatched KPI Stat Cards with Micro-Sparklines (Inspired by image.png) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <!-- KPI 1 -->
      <div class="cms-panel overflow-hidden">
        <div class="cms-hatch-header flex items-center justify-between border-b border-[#e5e7eb] px-4 py-2.5 dark:border-[#1f2454]">
          <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Active Inquiries</span>
          <i data-lucide="inbox" class="h-3.5 w-3.5 text-slate-400"></i>
        </div>
        <div class="p-4 flex items-end justify-between gap-2">
          <div>
            <div id="kpi-inquiries" class="font-display text-3xl font-bold text-afro-blue dark:text-white">--</div>
            <div class="mt-1 text-[11px] font-medium text-emerald-600 dark:text-emerald-400">
              <span id="kpi-inquiries-open">0</span> open tickets
            </div>
          </div>
          <svg width="72" height="30" viewBox="0 0 72 30" class="shrink-0">
            <polyline fill="none" stroke="#10b981" stroke-width="1.8" points="2,24 14,18 26,22 38,10 50,14 62,6 70,11" />
          </svg>
        </div>
      </div>

      <!-- KPI 2 -->
      <div class="cms-panel overflow-hidden">
        <div class="cms-hatch-header flex items-center justify-between border-b border-[#e5e7eb] px-4 py-2.5 dark:border-[#1f2454]">
          <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Published Systems</span>
          <i data-lucide="cpu" class="h-3.5 w-3.5 text-slate-400"></i>
        </div>
        <div class="p-4 flex items-end justify-between gap-2">
          <div>
            <div id="kpi-projects" class="font-display text-3xl font-bold text-afro-blue dark:text-white">--</div>
            <div class="mt-1 text-[11px] font-medium text-slate-500 dark:text-slate-400">
              <span id="kpi-slides">4</span> active hero slides
            </div>
          </div>
          <svg width="72" height="30" viewBox="0 0 72 30" class="shrink-0">
            <polyline fill="none" stroke="#181b4c" stroke-width="1.8" points="2,22 14,20 26,15 38,17 50,11 62,9 70,5" />
          </svg>
        </div>
      </div>

      <!-- KPI 3 -->
      <div class="cms-panel overflow-hidden">
        <div class="cms-hatch-header flex items-center justify-between border-b border-[#e5e7eb] px-4 py-2.5 dark:border-[#1f2454]">
          <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Team &amp; Hiring</span>
          <i data-lucide="users" class="h-3.5 w-3.5 text-slate-400"></i>
        </div>
        <div class="p-4 flex items-end justify-between gap-2">
          <div>
            <div id="kpi-team" class="font-display text-3xl font-bold text-afro-blue dark:text-white">--</div>
            <div class="mt-1 text-[11px] font-medium text-afro-red">
              <span id="kpi-careers">0</span> open roles · <span id="kpi-apps">0</span> apps
            </div>
          </div>
          <svg width="72" height="30" viewBox="0 0 72 30" class="shrink-0">
            <polyline fill="none" stroke="#9c1c1f" stroke-width="1.8" points="2,20 14,24 26,16 38,18 50,9 62,13 70,8" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Activity & Engagement Bar Chart Panel (Kravio Highlighted Bar aesthetic) -->
    <div class="cms-panel overflow-hidden">
      <div class="cms-hatch-header flex items-center justify-between border-b border-[#e5e7eb] px-5 py-3 dark:border-[#1f2454]">
        <div class="flex items-center gap-2 text-xs font-semibold text-afro-blue dark:text-white">
          <i data-lucide="bar-chart-2" class="h-4 w-4 text-afro-red"></i>
          <span>Portal Activity &amp; Inquiry Volume Trend</span>
        </div>
        <span class="text-[11px] font-medium text-slate-500">Weekly Telemetry</span>
      </div>
      <div class="p-6">
        <div class="flex items-baseline gap-3 mb-6">
          <span id="chart-total" class="font-display text-3xl font-bold text-afro-blue dark:text-white">--</span>
          <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400">Live MySQL synchronized</span>
        </div>

        <div id="cms-bar-chart" class="grid grid-cols-7 gap-3 sm:gap-5 items-end h-52 pt-8 border-b border-[#e5e7eb] dark:border-[#1f2454] pb-2">
          <!-- Populated dynamically via AJAX -->
        </div>
      </div>
    </div>
  </div>

  <!-- Right Column: Latest Updates Activity Feed (Inspired by Kravio image.png) -->
  <div class="xl:col-span-4 cms-panel flex flex-col overflow-hidden">
    <div class="cms-hatch-header flex items-center justify-between border-b border-[#e5e7eb] px-4 py-3 dark:border-[#1f2454]">
      <span class="text-xs font-semibold text-afro-blue dark:text-white">Latest Updates</span>
      <i data-lucide="activity" class="h-3.5 w-3.5 text-slate-400"></i>
    </div>
    <div class="p-4 border-b border-[#e5e7eb] dark:border-[#1f2454] space-y-3">
      <div class="grid grid-cols-3 gap-1.5 rounded-lg bg-[#f4f5f8] p-1 dark:bg-afro-blue-dark">
        <button type="button" data-act-period="today" class="act-period-btn rounded-md bg-afro-blue text-white py-1.5 text-[11px] font-medium">Today</button>
        <button type="button" data-act-period="yesterday" class="act-period-btn rounded-md text-slate-600 dark:text-slate-300 py-1.5 text-[11px] font-medium">Yesterday</button>
        <button type="button" data-act-period="week" class="act-period-btn rounded-md text-slate-600 dark:text-slate-300 py-1.5 text-[11px] font-medium">This week</button>
      </div>
      <div class="relative">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-slate-400"></i>
        <input type="search" id="activity-filter-input" placeholder="Search activities..." class="arch-input pl-9 py-2 text-xs">
      </div>
    </div>
    <div id="latest-updates-list" class="flex-1 overflow-y-auto max-h-[380px] divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
      <div class="p-6 text-center text-xs text-slate-400">Loading activity stream...</div>
    </div>
  </div>
</div>

<!-- Bottom Full-Width Table: Recent Inquiries & Intake Monitoring (Kravio + Pathenol style) -->
<div class="cms-panel overflow-hidden">
  <div class="cms-hatch-header flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#e5e7eb] px-5 py-3 dark:border-[#1f2454]">
    <div class="flex items-center gap-2 text-xs font-semibold text-afro-blue dark:text-white">
      <i data-lucide="shield-check" class="h-4 w-4 text-afro-red"></i>
      <span>Client Inquiries &amp; Engineering Desk Queue</span>
    </div>
    <div class="flex items-center gap-2">
      <input type="search" id="dash-inq-search" placeholder="Filter ticket or subject..." class="arch-input py-1.5 px-3 text-xs w-52">
      <a href="<?= e(app_url('/admin/inquiries/')) ?>" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e5e7eb] bg-white px-3 py-1.5 text-xs font-medium text-afro-blue hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white">
        <span>Open Full Inbox</span>
        <i data-lucide="arrow-right" class="h-3 w-3"></i>
      </a>
    </div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left text-xs">
      <thead class="border-b border-[#e5e7eb] bg-[#fafbfc] font-mono text-[10px] uppercase tracking-wider text-slate-500 dark:border-[#1f2454] dark:bg-[#0d102e] dark:text-slate-400">
        <tr>
          <th class="px-5 py-3">Ticket ID</th>
          <th class="px-4 py-3">Subject &amp; Client</th>
          <th class="px-4 py-3">Priority</th>
          <th class="px-4 py-3">Assigned To</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3">Created</th>
          <th class="px-4 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody id="dash-inquiries-tbody" class="divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
        <tr><td colspan="7" class="p-6 text-center text-slate-400">Loading inquiries...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let activePeriod = 'today';
  let cachedActivities = [];
  let cachedInquiries = [];
  const basePath = window.AFRO_CMS.basePath || '';

  function statusDot(status) {
    const map = {
      'New': 'bg-afro-red',
      'In Review': 'bg-afro-blue dark:bg-blue-400',
      'In Progress': 'bg-amber-500',
      'Resolved': 'bg-emerald-500',
    };
    return '<span class="inline-flex items-center gap-1.5 font-medium"><span class="status-dot ' + (map[status] || 'bg-slate-400') + '"></span><span>' + window.cmsEsc(status) + '</span></span>';
  }

  function priorityTag(p) {
    const cls = p === 'High' ? 'text-afro-red font-semibold' : (p === 'Medium' ? 'text-amber-600 dark:text-amber-400 font-medium' : 'text-slate-500');
    return '<span class="font-mono text-[11px] ' + cls + '">' + window.cmsEsc(p) + '</span>';
  }

  function renderActivities() {
    const q = (document.getElementById('activity-filter-input').value || '').toLowerCase();
    const list = document.getElementById('latest-updates-list');
    const filtered = cachedActivities.filter((a) => !q || (a.action_title + ' ' + a.description + ' ' + a.actor).toLowerCase().includes(q));

    if (!filtered.length) {
      list.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">No activity recorded in this window.</div>';
      return;
    }

    const iconMap = { content: 'file-edit', inquiry: 'mail', career: 'briefcase', system: 'server', security: 'shield' };
    list.innerHTML = filtered.map((a) => `
      <div class="flex items-start gap-3 px-4 py-3.5 hover:bg-[#fafbfc] dark:hover:bg-[#141844] transition-colors">
        <span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-[#e5e7eb] bg-[#f8f9fb] text-afro-blue dark:border-[#242a63] dark:bg-afro-blue-dark dark:text-white">
          <i data-lucide="${iconMap[a.category] || 'activity'}" class="h-3.5 w-3.5"></i>
        </span>
        <div class="min-w-0 flex-1">
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-semibold text-afro-blue dark:text-white truncate">${window.cmsEsc(a.action_title)}</span>
            <span class="font-mono text-[10px] text-slate-400 shrink-0">${window.cmsEsc((a.created_at || '').slice(11, 16))}</span>
          </div>
          <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">${window.cmsEsc(a.description)}</p>
        </div>
      </div>
    `).join('');
    if (window.lucide) window.lucide.createIcons();
  }

  function renderInquiries() {
    const q = (document.getElementById('dash-inq-search').value || '').toLowerCase();
    const tbody = document.getElementById('dash-inquiries-tbody');
    const rows = cachedInquiries.filter((r) => !q || (r.ticket_code + ' ' + r.subject + ' ' + r.first_name + ' ' + r.last_name + ' ' + r.email).toLowerCase().includes(q));
    if (!rows.length) {
      tbody.innerHTML = '<tr><td colspan="7" class="p-6 text-center text-slate-400">No inquiries found.</td></tr>';
      return;
    }
    tbody.innerHTML = rows.map((r) => `
      <tr class="hover:bg-[#fafbfc] dark:hover:bg-[#141844] transition-colors">
        <td class="px-5 py-3.5 font-mono font-semibold text-afro-blue dark:text-white">${window.cmsEsc(r.ticket_code)}</td>
        <td class="px-4 py-3.5">
          <div class="font-semibold text-afro-blue dark:text-white">${window.cmsEsc(r.subject)}</div>
          <div class="text-[11px] text-slate-500">${window.cmsEsc(r.first_name + ' ' + r.last_name)} · ${window.cmsEsc(r.email)}</div>
        </td>
        <td class="px-4 py-3.5">${priorityTag(r.priority)}</td>
        <td class="px-4 py-3.5 text-slate-600 dark:text-slate-300">${window.cmsEsc(r.assigned_to || 'Unassigned')}</td>
        <td class="px-4 py-3.5">${statusDot(r.status)}</td>
        <td class="px-4 py-3.5 font-mono text-[11px] text-slate-500">${window.cmsEsc((r.created_at || '').slice(0, 10))}</td>
        <td class="px-4 py-3.5 text-right">
          <a href="${basePath}/admin/inquiries/?id=${r.id}" class="inline-flex items-center gap-1 font-mono text-[11px] font-semibold text-afro-red hover:underline">
            <span>Inspect</span><i data-lucide="arrow-up-right" class="h-3 w-3"></i>
          </a>
        </td>
      </tr>
    `).join('');
    if (window.lucide) window.lucide.createIcons();
  }

  function renderChart(chart) {
    const wrap = document.getElementById('cms-bar-chart');
    const maxVal = Math.max.apply(null, chart.values.concat([10]));
    const total = chart.values.reduce((a, b) => a + b, 0);
    document.getElementById('chart-total').textContent = total.toLocaleString();

    wrap.innerHTML = chart.labels.map((label, idx) => {
      const val = chart.values[idx];
      const pct = Math.max(12, Math.round((val / maxVal) * 100));
      const isToday = idx === chart.today_idx;
      return `
        <div class="flex flex-col items-center justify-end h-full group relative">
          <div class="mb-2 rounded-md px-2 py-0.5 font-mono text-[10px] font-semibold ${isToday ? 'bg-afro-blue text-white dark:bg-afro-red' : 'opacity-0 group-hover:opacity-100 bg-afro-blue text-white'} transition-opacity">
            ${label}: ${val}
          </div>
          <div class="w-full max-w-[46px] rounded-t-md transition-all duration-300 ${isToday ? 'bg-afro-blue dark:bg-afro-red' : 'bg-[#e5e8f0] group-hover:bg-afro-blue/70 dark:bg-[#1e2352] dark:group-hover:bg-afro-red/80'}" style="height:${pct}%"></div>
          <span class="mt-2 font-mono text-[10px] ${isToday ? 'font-bold text-afro-blue dark:text-white' : 'text-slate-400'}">${label}</span>
        </div>
      `;
    }).join('');
  }

  async function loadDashboard(showLoading) {
    const btn = document.getElementById('dash-refresh-btn');
    if (showLoading) window.setButtonLoading(btn, true, 'Syncing...');
    try {
      const json = await window.cmsApi('dashboard', 'GET', null, { activity_period: activePeriod });
      if (!json.success) return;
      const d = json.data;
      document.getElementById('kpi-inquiries').textContent = d.counts.inquiries_total;
      document.getElementById('kpi-inquiries-open').textContent = d.counts.inquiries_open;
      document.getElementById('kpi-projects').textContent = d.counts.projects_published;
      document.getElementById('kpi-slides').textContent = d.counts.hero_slides;
      document.getElementById('kpi-team').textContent = d.counts.team_active;
      document.getElementById('kpi-careers').textContent = d.counts.careers_open;
      document.getElementById('kpi-apps').textContent = d.counts.applications_total;

      cachedActivities = d.activities || [];
      cachedInquiries = d.recent_inquiries || [];
      renderChart(d.chart);
      renderActivities();
      renderInquiries();
    } finally {
      if (showLoading) window.setButtonLoading(btn, false);
    }
  }

  document.getElementById('dash-refresh-btn').addEventListener('click', () => loadDashboard(true));
  document.getElementById('activity-filter-input').addEventListener('input', renderActivities);
  document.getElementById('dash-inq-search').addEventListener('input', renderInquiries);

  document.querySelectorAll('.act-period-btn').forEach((b) => {
    b.addEventListener('click', () => {
      activePeriod = b.dataset.actPeriod;
      document.querySelectorAll('.act-period-btn').forEach((o) => {
        const active = o === b;
        o.classList.toggle('bg-afro-blue', active);
        o.classList.toggle('text-white', active);
        o.classList.toggle('text-slate-600', !active);
      });
      loadDashboard(false);
    });
  });

  loadDashboard(false);
})();
</script>
JS;
cms_render_end($extraScripts);
