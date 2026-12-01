<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
$admin = require_admin();
require_once dirname(__DIR__, 2) . '/includes/cms_layout.php';

cms_render_start('Inquiries & Inbox', 'Inquiries & Inbox', 'inquiries', $admin, $siteSettings, $csrfToken, $pdo);
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
  <div>
    <h1 class="font-display text-2xl font-bold text-afro-blue dark:text-white">Inquiries &amp; Ticket Workspace</h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage live contact submissions, log responses, internal notes, and ticket workflow statuses.</p>
  </div>
  <button type="button" id="inq-refresh-btn" class="inline-flex items-center gap-2 rounded-lg border border-[#e5e7eb] bg-white px-3.5 py-2 text-xs font-medium text-afro-blue hover:border-afro-blue dark:border-[#242a63] dark:bg-afro-blue-surface dark:text-white self-start">
    <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
    <span>Refresh Inbox</span>
  </button>
</div>

<!-- Fikri Studio / Kirridesk Inspired Split Inbox Workspace (image_2.png) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 min-h-[620px]">
  <!-- Left Ticket Queue -->
  <div class="lg:col-span-4 cms-panel flex flex-col overflow-hidden">
    <div class="p-3.5 border-b border-[#e5e7eb] dark:border-[#1f2454] space-y-2.5">
      <div class="relative">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-slate-400"></i>
        <input type="search" id="inbox-search" placeholder="Search ticket, sender, subject..." class="arch-input pl-9 py-2 text-xs">
      </div>
      <div class="flex items-center gap-1.5 overflow-x-auto text-[11px]">
        <button type="button" data-status="all" class="inbox-status-btn rounded-md bg-afro-blue text-white px-2.5 py-1 font-medium">All</button>
        <button type="button" data-status="New" class="inbox-status-btn rounded-md border border-[#e5e7eb] px-2.5 py-1 text-slate-600 dark:border-[#242a63] dark:text-slate-300">New</button>
        <button type="button" data-status="In Review" class="inbox-status-btn rounded-md border border-[#e5e7eb] px-2.5 py-1 text-slate-600 dark:border-[#242a63] dark:text-slate-300">In Review</button>
        <button type="button" data-status="Resolved" class="inbox-status-btn rounded-md border border-[#e5e7eb] px-2.5 py-1 text-slate-600 dark:border-[#242a63] dark:text-slate-300">Resolved</button>
      </div>
    </div>
    <div id="inbox-list" class="flex-1 overflow-y-auto divide-y divide-[#eef0f4] dark:divide-[#1f2454]">
      <div class="p-6 text-center text-xs text-slate-400">Loading tickets...</div>
    </div>
  </div>

  <!-- Right Conversation & Workflow Detail Pane -->
  <div class="lg:col-span-8 cms-panel flex flex-col overflow-hidden">
    <div id="inbox-empty" class="flex-1 flex flex-col items-center justify-center p-12 text-center">
      <i data-lucide="inbox" class="h-10 w-10 text-slate-300 dark:text-slate-600 mb-3"></i>
      <h2 class="font-display text-lg font-bold text-afro-blue dark:text-white">Select an Inquiry Ticket</h2>
      <p class="mt-1 text-xs text-slate-500 max-w-sm">Choose any client inquiry from the left queue to inspect the thread, assign an engineer, or log an internal note.</p>
    </div>

    <div id="inbox-detail" class="hidden flex-1 flex flex-col">
      <!-- Ticket Header -->
      <div class="border-b border-[#e5e7eb] px-6 py-4 dark:border-[#1f2454]">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div>
            <div class="flex items-center gap-2.5">
              <span id="td-code" class="rounded-md font-mono text-xs font-bold bg-afro-blue text-white px-2 py-0.5">#AF-0000</span>
              <h2 id="td-subject" class="font-display text-lg font-bold text-afro-blue dark:text-white">Ticket Subject</h2>
            </div>
            <p id="td-sender" class="mt-1 text-xs text-slate-500 dark:text-slate-400"></p>
          </div>
          <button type="button" id="td-delete-btn" class="inline-flex items-center gap-1.5 rounded-lg border border-[#e5e7eb] px-3 py-1.5 text-xs text-afro-red hover:border-afro-red dark:border-[#242a63]">
            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
            <span>Delete</span>
          </button>
        </div>

        <!-- Tabs + Inline Workflow Controls (Fikri Studio inspired) -->
        <div class="mt-4 pt-4 border-t border-[#eef0f4] dark:border-[#1f2454] flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-5 text-xs font-medium">
            <button type="button" data-tab="all" class="td-tab border-b-2 border-afro-red pb-2 text-afro-blue dark:text-white">Conversation</button>
            <button type="button" data-tab="note" class="td-tab border-b-2 border-transparent pb-2 text-slate-500 hover:text-afro-blue">Internal Notes</button>
            <button type="button" data-tab="status_change" class="td-tab border-b-2 border-transparent pb-2 text-slate-500 hover:text-afro-blue">Activity Logs</button>
          </div>

          <form id="td-workflow-form" class="flex flex-wrap items-center gap-2">
            <select id="td-status" class="arch-input py-1.5 px-2.5 text-xs w-auto">
              <option value="New">New</option>
              <option value="In Review">In Review</option>
              <option value="In Progress">In Progress</option>
              <option value="Resolved">Resolved</option>
            </select>
            <select id="td-priority" class="arch-input py-1.5 px-2.5 text-xs w-auto">
              <option value="Low">Low</option>
              <option value="Medium">Medium</option>
              <option value="High">High</option>
            </select>
            <input type="text" id="td-assignee" placeholder="Assignee" class="arch-input py-1.5 px-2.5 text-xs w-36">
            <button type="submit" id="td-save-workflow" class="btn-navy py-1.5 px-3 text-xs">Update</button>
          </form>
        </div>
      </div>

      <!-- Thread Timeline -->
      <div id="td-thread" class="flex-1 overflow-y-auto p-6 space-y-4 bg-[#fafbfc] dark:bg-[#0d102e]"></div>

      <!-- Reply / Internal Note Composer -->
      <form id="td-composer" class="border-t border-[#e5e7eb] bg-white p-4 dark:border-[#1f2454] dark:bg-afro-blue-surface space-y-3">
        <div class="flex items-center gap-4 text-xs">
          <label class="inline-flex items-center gap-1.5 cursor-pointer font-medium">
            <input type="radio" name="note_type" value="reply" checked class="accent-afro-red">
            <span>Log Client Reply</span>
          </label>
          <label class="inline-flex items-center gap-1.5 cursor-pointer font-medium">
            <input type="radio" name="note_type" value="note" class="accent-afro-blue">
            <span>Internal Engineering Note</span>
          </label>
        </div>
        <div class="flex gap-3">
          <textarea id="td-body" rows="2" required placeholder="Write a response or internal engineering note..." class="arch-input flex-1 text-xs"></textarea>
          <button type="submit" id="td-send-btn" class="btn-primary px-5 self-end text-xs">
            <span>Send</span>
            <i data-lucide="send" class="h-3.5 w-3.5"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  let tickets = [];
  let activeId = Number(new URLSearchParams(window.location.search).get('id') || 0);
  let activeStatus = 'all';
  let activeTab = 'all';
  let currentDetail = null;

  function renderList() {
    const q = (document.getElementById('inbox-search').value || '').toLowerCase();
    const el = document.getElementById('inbox-list');
    const filtered = tickets.filter((t) => {
      if (activeStatus !== 'all' && t.status !== activeStatus) return false;
      if (q && !(t.ticket_code + ' ' + t.subject + ' ' + t.first_name + ' ' + t.last_name + ' ' + t.email).toLowerCase().includes(q)) return false;
      return true;
    });

    if (!filtered.length) {
      el.innerHTML = '<div class="p-6 text-center text-xs text-slate-400">No tickets match this filter.</div>';
      return;
    }

    el.innerHTML = filtered.map((t) => {
      const sel = t.id == activeId;
      const dot = t.status === 'New' ? 'bg-afro-red' : (t.status === 'Resolved' ? 'bg-emerald-500' : 'bg-amber-500');
      return `
        <button type="button" data-open-ticket="${t.id}" class="w-full text-left p-4 transition-colors ${sel ? 'bg-[#f1f3f8] border-l-2 border-afro-red dark:bg-[#181d4d]' : 'hover:bg-[#fafbfc] dark:hover:bg-[#141844]'}">
          <div class="flex items-center justify-between gap-2">
            <span class="font-mono text-[11px] font-semibold text-afro-blue dark:text-white">${window.cmsEsc(t.ticket_code)}</span>
            <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-slate-500"><span class="status-dot ${dot}"></span>${window.cmsEsc(t.status)}</span>
          </div>
          <div class="mt-1 text-xs font-semibold text-afro-blue dark:text-white truncate">${window.cmsEsc(t.subject)}</div>
          <div class="mt-1 flex items-center justify-between text-[11px] text-slate-500">
            <span class="truncate">${window.cmsEsc(t.first_name + ' ' + t.last_name)}</span>
            <span class="font-mono text-[10px]">${window.cmsEsc((t.created_at || '').slice(0, 10))}</span>
          </div>
        </button>`;
    }).join('');

    el.querySelectorAll('[data-open-ticket]').forEach((b) => {
      b.addEventListener('click', () => loadTicketDetail(Number(b.dataset.openTicket)));
    });
  }

  function renderThread() {
    if (!currentDetail) return;
    const inq = currentDetail.inquiry;
    const notes = currentDetail.notes || [];
    const wrap = document.getElementById('td-thread');

    let items = [];
    if (activeTab === 'all') {
      items.push(`
        <div class="rounded-xl border border-[#e5e7eb] bg-white p-5 dark:border-[#242a63] dark:bg-afro-blue-surface">
          <div class="flex items-center justify-between border-b border-[#eef0f4] pb-3 mb-3 dark:border-[#1f2454]">
            <div class="flex items-center gap-2.5">
              <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-afro-blue font-mono text-xs font-bold text-white">${window.cmsEsc((inq.first_name || 'C')[0] + (inq.last_name || '')[0])}</span>
              <div>
                <div class="text-xs font-bold text-afro-blue dark:text-white">${window.cmsEsc(inq.first_name + ' ' + inq.last_name)}</div>
                <div class="text-[11px] text-slate-500">${window.cmsEsc(inq.email)}${inq.organization ? ' · ' + window.cmsEsc(inq.organization) : ''}</div>
              </div>
            </div>
            <span class="font-mono text-[10px] text-slate-400">${window.cmsEsc(inq.created_at)}</span>
          </div>
          <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-200 whitespace-pre-line">${window.cmsEsc(inq.message)}</p>
        </div>
      `);
    }

    notes.forEach((n) => {
      if (activeTab !== 'all' && n.note_type !== activeTab) return;
      if (n.note_type === 'status_change') {
        items.push(`
          <div class="flex items-center gap-2 text-[11px] text-slate-500 px-2">
            <span class="h-1.5 w-1.5 rounded-full bg-afro-gray inline-block"></span>
            <span class="font-semibold text-afro-blue dark:text-slate-200">${window.cmsEsc(n.author_name)}</span>
            <span>${window.cmsEsc(n.body)}</span>
            <span class="ml-auto font-mono text-[10px]">${window.cmsEsc(n.created_at)}</span>
          </div>
        `);
      } else {
        const isNote = n.note_type === 'note';
        items.push(`
          <div class="rounded-xl border ${isNote ? 'border-amber-300 bg-amber-50/70 dark:border-amber-700/50 dark:bg-amber-950/20' : 'border-afro-blue/20 bg-white dark:border-[#2c3375] dark:bg-afro-blue-surface'} p-4">
            <div class="flex items-center justify-between text-[11px] mb-2">
              <span class="font-semibold text-afro-blue dark:text-white">${window.cmsEsc(n.author_name)} <span class="font-mono text-[10px] uppercase text-afro-red ml-1.5">${isNote ? 'INTERNAL NOTE' : 'REPLY'}</span></span>
              <span class="font-mono text-[10px] text-slate-400">${window.cmsEsc(n.created_at)}</span>
            </div>
            <p class="text-xs leading-relaxed text-slate-700 dark:text-slate-200 whitespace-pre-line">${window.cmsEsc(n.body)}</p>
          </div>
        `);
      }
    });

    wrap.innerHTML = items.join('') || '<div class="text-center text-xs text-slate-400 py-8">No entries in this tab yet.</div>';
  }

  async function loadTicketDetail(id) {
    activeId = id;
    renderList();
    const json = await window.cmsApi('inquiry_detail', 'GET', null, { id: id });
    if (!json.success) return;
    currentDetail = json.data;
    const inq = currentDetail.inquiry;

    document.getElementById('inbox-empty').classList.add('hidden');
    document.getElementById('inbox-detail').classList.remove('hidden');
    document.getElementById('td-code').textContent = inq.ticket_code;
    document.getElementById('td-subject').textContent = inq.subject;
    document.getElementById('td-sender').textContent = inq.first_name + ' ' + inq.last_name + ' <' + inq.email + '> · Source: ' + inq.source_page;
    document.getElementById('td-status').value = inq.status;
    document.getElementById('td-priority').value = inq.priority;
    document.getElementById('td-assignee').value = inq.assigned_to || '';
    renderThread();
    if (window.lucide) window.lucide.createIcons();
  }

  async function loadList(showSpin) {
    const btn = document.getElementById('inq-refresh-btn');
    if (showSpin) window.setButtonLoading(btn, true, 'Syncing...');
    try {
      const json = await window.cmsApi('list', 'GET', null, { resource: 'inquiries' });
      if (!json.success) return;
      tickets = json.data || [];
      renderList();
      if (activeId && tickets.some((t) => t.id == activeId)) {
        loadTicketDetail(activeId);
      } else if (tickets.length && !currentDetail) {
        loadTicketDetail(tickets[0].id);
      }
    } finally {
      if (showSpin) window.setButtonLoading(btn, false);
    }
  }

  document.getElementById('td-workflow-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!activeId) return;
    const btn = document.getElementById('td-save-workflow');
    window.setButtonLoading(btn, true, 'Saving...');
    try {
      const json = await window.cmsApi('inquiry_update', 'POST', {
        id: activeId,
        status: document.getElementById('td-status').value,
        priority: document.getElementById('td-priority').value,
        assigned_to: document.getElementById('td-assignee').value,
      });
      if (json.success) {
        window.AfroAlert.toast(json.message, 'success');
        await loadList(false);
      }
    } finally {
      window.setButtonLoading(btn, false);
    }
  });

  document.getElementById('td-composer').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!activeId) return;
    const btn = document.getElementById('td-send-btn');
    const bodyEl = document.getElementById('td-body');
    const type = document.querySelector('input[name="note_type"]:checked').value;
    window.setButtonLoading(btn, true, 'Sending...');
    try {
      const json = await window.cmsApi('inquiry_note', 'POST', {
        inquiry_id: activeId,
        note_type: type,
        body: bodyEl.value.trim(),
      });
      if (json.success) {
        bodyEl.value = '';
        window.AfroAlert.toast(json.message, 'success');
        await loadTicketDetail(activeId);
      } else {
        window.AfroAlert.error('Error', json.message);
      }
    } finally {
      window.setButtonLoading(btn, false);
    }
  });

  document.getElementById('td-delete-btn').addEventListener('click', () => {
    if (!currentDetail) return;
    window.cmsDelete('inquiries', activeId, currentDetail.inquiry.ticket_code, () => {
      activeId = 0;
      currentDetail = null;
      document.getElementById('inbox-detail').classList.add('hidden');
      document.getElementById('inbox-empty').classList.remove('hidden');
      loadList(false);
    });
  });

  document.querySelectorAll('.td-tab').forEach((t) => {
    t.addEventListener('click', () => {
      activeTab = t.dataset.tab;
      document.querySelectorAll('.td-tab').forEach((o) => {
        const a = o === t;
        o.classList.toggle('border-afro-red', a);
        o.classList.toggle('text-afro-blue', a);
        o.classList.toggle('dark:text-white', a);
        o.classList.toggle('border-transparent', !a);
        o.classList.toggle('text-slate-500', !a);
      });
      renderThread();
    });
  });

  document.querySelectorAll('.inbox-status-btn').forEach((b) => {
    b.addEventListener('click', () => {
      activeStatus = b.dataset.status;
      document.querySelectorAll('.inbox-status-btn').forEach((o) => {
        const a = o === b;
        o.classList.toggle('bg-afro-blue', a);
        o.classList.toggle('text-white', a);
      });
      renderList();
    });
  });

  document.getElementById('inbox-search').addEventListener('input', renderList);
  document.getElementById('inq-refresh-btn').addEventListener('click', () => loadList(true));
  loadList(false);
})();
</script>
JS;
cms_render_end($extraScripts);
