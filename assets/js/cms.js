/**
 * Afrosoft Holdings — CMS Core Client Controller
 * Handles AJAX API calls, loading button states, ⌘K global search,
 * Tailwind SweetAlert2 confirmations, image uploads, and dark/light mode.
 */
(function (window, document) {
  'use strict';

  const cfg = window.AFRO_CMS || { basePath: '', csrfToken: '' };

  function setButtonLoading(btn, isLoading, loadingText) {
    if (!btn) return;
    if (isLoading) {
      if (!btn.dataset.originalHtml) btn.dataset.originalHtml = btn.innerHTML;
      btn.disabled = true;
      btn.classList.add('btn-loading');
      btn.innerHTML = '<span class="btn-spinner"></span><span>' + (loadingText || 'Saving...') + '</span>';
    } else {
      btn.disabled = false;
      btn.classList.remove('btn-loading');
      if (btn.dataset.originalHtml) btn.innerHTML = btn.dataset.originalHtml;
      if (window.lucide) window.lucide.createIcons();
    }
  }
  window.setButtonLoading = setButtonLoading;

  async function cmsApi(action, method, payload, queryParams) {
    const qs = new URLSearchParams(Object.assign({ action: action }, queryParams || {}));
    const url = cfg.basePath + '/api/admin.php?' + qs.toString();
    const opts = {
      method: method || 'GET',
      headers: { 'X-CSRF-Token': cfg.csrfToken },
    };
    if (method && method !== 'GET') {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(Object.assign({ csrf_token: cfg.csrfToken }, payload || {}));
    }
    const res = await fetch(url, opts);
    const json = await res.json();
    if (res.status === 401) {
      window.location.href = cfg.basePath + '/admin/login/';
      throw new Error('Unauthorized');
    }
    return json;
  }
  window.cmsApi = cmsApi;

  async function cmsDelete(resource, id, label, onSuccess) {
    const result = await window.AfroAlert.confirm(
      'Delete Record?',
      'Permanently delete "' + label + '"? This updates the live Afrosoft website immediately.',
      'Delete'
    );
    if (!result.isConfirmed) return;
    try {
      const json = await cmsApi('delete', 'POST', { resource: resource, id: id });
      if (json.success) {
        window.AfroAlert.toast(json.message || 'Deleted successfully.', 'success');
        if (typeof onSuccess === 'function') onSuccess();
      } else {
        window.AfroAlert.error('Delete Failed', json.message);
      }
    } catch (e) {
      window.AfroAlert.error('Network Error', 'Could not delete record.');
    }
  }
  window.cmsDelete = cmsDelete;

  async function cmsToggleStatus(resource, id, newStatus, onSuccess) {
    try {
      const json = await cmsApi('toggle_status', 'POST', { resource: resource, id: id, status: newStatus });
      if (json.success) {
        window.AfroAlert.toast(json.message, 'success');
        if (typeof onSuccess === 'function') onSuccess();
      } else {
        window.AfroAlert.error('Update Failed', json.message);
      }
    } catch (e) {
      window.AfroAlert.error('Network Error', 'Could not update status.');
    }
  }
  window.cmsToggleStatus = cmsToggleStatus;

  async function cmsUploadImage(fileInput, targetInput) {
    if (!fileInput.files || !fileInput.files[0]) return;
    const fd = new FormData();
    fd.append('image', fileInput.files[0]);
    fd.append('csrf_token', cfg.csrfToken);
    try {
      const res = await fetch(cfg.basePath + '/api/admin.php?action=upload_image', {
        method: 'POST',
        headers: { 'X-CSRF-Token': cfg.csrfToken },
        body: fd,
      });
      const json = await res.json();
      if (json.success) {
        targetInput.value = json.url;
        window.AfroAlert.toast('Image uploaded successfully.', 'success');
      } else {
        window.AfroAlert.error('Upload Error', json.message);
      }
    } catch (e) {
      window.AfroAlert.error('Upload Error', 'Failed to upload image.');
    }
  }
  window.cmsUploadImage = cmsUploadImage;

  function esc(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }
  window.cmsEsc = esc;

  document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) window.lucide.createIcons();

    // Mobile sidebar toggle
    const sidebar = document.getElementById('cms-sidebar');
    const openBtn = document.getElementById('cms-sidebar-open');
    const closeBtn = document.getElementById('cms-sidebar-close');
    if (openBtn && sidebar) openBtn.addEventListener('click', () => sidebar.classList.remove('-translate-x-full'));
    if (closeBtn && sidebar) closeBtn.addEventListener('click', () => sidebar.classList.add('-translate-x-full'));

    // Dark / Light mode toggle
    const themeBtn = document.getElementById('cms-theme-toggle');
    const sun = document.getElementById('cms-sun');
    const moon = document.getElementById('cms-moon');
    const syncThemeIcons = () => {
      const dark = document.documentElement.classList.contains('dark');
      if (sun && moon) {
        sun.classList.toggle('hidden', !dark);
        moon.classList.toggle('hidden', dark);
      }
    };
    if (themeBtn) {
      themeBtn.addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('afrosoft-theme', dark ? 'dark' : 'light'); } catch (e) {}
        syncThemeIcons();
      });
    }
    syncThemeIcons();

    // Logout button
    const logoutBtn = document.getElementById('cms-logout-btn');
    if (logoutBtn) {
      logoutBtn.addEventListener('click', async () => {
        const res = await window.AfroAlert.confirm('Sign Out?', 'End your active Afrosoft CMS session?', 'Sign Out');
        if (!res.isConfirmed) return;
        const json = await cmsApi('logout', 'POST', {});
        window.location.href = (json && json.redirect) || (cfg.basePath + '/admin/login/');
      });
    }

    // Global ⌘K Command Palette
    const cmdModal = document.getElementById('cms-cmd-modal');
    const cmdTrigger = document.getElementById('cms-cmd-trigger');
    const cmdInput = document.getElementById('cms-cmd-input');
    const cmdClose = document.getElementById('cms-cmd-close');
    const cmdResults = document.getElementById('cms-cmd-results');
    let searchTimer = null;

    function openCmd() {
      if (!cmdModal) return;
      cmdModal.classList.remove('hidden');
      cmdModal.classList.add('flex');
      if (cmdInput) { cmdInput.value = ''; cmdInput.focus(); }
    }
    function closeCmd() {
      if (!cmdModal) return;
      cmdModal.classList.add('hidden');
      cmdModal.classList.remove('flex');
    }

    if (cmdTrigger) cmdTrigger.addEventListener('click', openCmd);
    if (cmdClose) cmdClose.addEventListener('click', closeCmd);
    if (cmdModal) cmdModal.addEventListener('click', (e) => { if (e.target === cmdModal) closeCmd(); });

    document.addEventListener('keydown', (e) => {
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        openCmd();
      } else if (e.key === 'Escape') {
        closeCmd();
      }
    });

    if (cmdInput) {
      cmdInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        const q = cmdInput.value.trim();
        if (!q) {
          cmdResults.innerHTML = '<div class="p-4 text-xs text-slate-500">Type to search across Afrosoft CMS records...</div>';
          return;
        }
        searchTimer = setTimeout(async () => {
          const json = await cmsApi('global_search', 'GET', null, { q: q });
          if (!json.success || !json.data.length) {
            cmdResults.innerHTML = '<div class="p-4 text-xs text-slate-500">No matching records found.</div>';
            return;
          }
          cmdResults.innerHTML = json.data.map((r) => `
            <a href="${esc(r.url)}" class="flex items-center justify-between px-4 py-3 hover:bg-[#f8f9fb] dark:hover:bg-[#171b48] transition-colors">
              <div>
                <div class="text-xs font-semibold text-afro-blue dark:text-white">${esc(r.title)}</div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">${esc(r.subtitle)}</div>
              </div>
              <span class="font-mono text-[10px] uppercase tracking-wider text-afro-red">${esc(r.type)}</span>
            </a>
          `).join('');
        }, 200);
      });
    }
  });
})(window, document);
