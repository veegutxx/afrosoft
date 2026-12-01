/**
 * Afrosoft Holdings — Custom Tailwind-Themed SweetAlert2 Cards
 * Zero gradients, minimal hairline shadows, crisp Swiss-engineering aesthetic.
 */
(function (window) {
  'use strict';

  function baseClasses(extraPopupClass) {
    return {
      popup: 'afro-swal-popup ' + (extraPopupClass || ''),
      title: 'afro-swal-title',
      htmlContainer: 'afro-swal-html',
      actions: 'afro-swal-actions',
      confirmButton: 'btn-primary text-xs uppercase tracking-wider px-5 py-2.5 cursor-pointer',
      cancelButton: 'btn-outline text-xs uppercase tracking-wider px-5 py-2.5 cursor-pointer',
      denyButton: 'btn-navy text-xs uppercase tracking-wider px-5 py-2.5 cursor-pointer',
    };
  }

  function iconMarkup(type) {
    const map = {
      success: {
        bg: 'bg-afro-blue text-white dark:bg-emerald-600',
        svg: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" d="M5 13l4 4L19 7"/></svg>',
        label: 'CONFIRMED',
      },
      error: {
        bg: 'bg-afro-red text-white',
        svg: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="square" d="M6 18L18 6M6 6l12 12"/></svg>',
        label: 'ERROR',
      },
      warning: {
        bg: 'bg-afro-red text-white',
        svg: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="square" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>',
        label: 'CONFIRM ACTION',
      },
      info: {
        bg: 'bg-afro-blue text-white',
        svg: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="square" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/></svg>',
        label: 'SYSTEM NOTICE',
      },
    };
    const item = map[type] || map.info;
      return (
      '<div class="flex items-center justify-center gap-2.5 mb-3">' +
        '<span class="inline-flex h-10 w-10 items-center justify-center rounded-lg ' + item.bg + '">' + item.svg + '</span>' +
        '<span class="font-sans text-[11px] font-semibold uppercase tracking-[0.16em] text-afro-gray">' + item.label + '</span>' +
      '</div>'
    );
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  const AfroAlert = {
    success(title, text, confirmText) {
      if (!window.Swal) {
        alert(title + '\n' + (text || ''));
        return Promise.resolve();
      }
      return window.Swal.fire({
        html: iconMarkup('success') +
          '<h3 class="font-display text-xl font-bold text-afro-blue dark:text-white">' + escapeHtml(title) + '</h3>' +
          (text ? '<p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">' + escapeHtml(text) + '</p>' : ''),
        buttonsStyling: false,
        customClass: baseClasses('afro-swal-success'),
        confirmButtonText: confirmText || 'Continue',
        showCloseButton: true,
      });
    },

    error(title, text) {
      if (!window.Swal) {
        alert(title + '\n' + (text || ''));
        return Promise.resolve();
      }
      return window.Swal.fire({
        html: iconMarkup('error') +
          '<h3 class="font-display text-xl font-bold text-afro-blue dark:text-white">' + escapeHtml(title) + '</h3>' +
          (text ? '<p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">' + escapeHtml(text) + '</p>' : ''),
        buttonsStyling: false,
        customClass: baseClasses(''),
        confirmButtonText: 'Dismiss',
        showCloseButton: true,
      });
    },

    info(title, text) {
      if (!window.Swal) return Promise.resolve();
      return window.Swal.fire({
        html: iconMarkup('info') +
          '<h3 class="font-display text-xl font-bold text-afro-blue dark:text-white">' + escapeHtml(title) + '</h3>' +
          (text ? '<p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">' + escapeHtml(text) + '</p>' : ''),
        buttonsStyling: false,
        customClass: baseClasses('afro-swal-success'),
        confirmButtonText: 'Acknowledge',
      });
    },

    confirm(title, text, confirmLabel) {
      if (!window.Swal) {
        return Promise.resolve({ isConfirmed: window.confirm(title + '\n' + (text || '')) });
      }
      return window.Swal.fire({
        html: iconMarkup('warning') +
          '<h3 class="font-display text-xl font-bold text-afro-blue dark:text-white">' + escapeHtml(title) + '</h3>' +
          (text ? '<p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">' + escapeHtml(text) + '</p>' : ''),
        buttonsStyling: false,
        customClass: baseClasses(''),
        showCancelButton: true,
        confirmButtonText: confirmLabel || 'Confirm',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
      });
    },

    toast(message, type) {
      if (!window.Swal) return;
      const dotColor = type === 'error' ? 'bg-afro-red' : 'bg-emerald-500';
      window.Swal.fire({
        toast: true,
        position: 'bottom-end',
        showConfirmButton: false,
        timer: 3400,
        timerProgressBar: true,
        buttonsStyling: false,
        html:
          '<div class="flex items-center gap-3 text-left">' +
            '<span class="h-2.5 w-2.5 rounded-full shrink-0 ' + dotColor + '"></span>' +
            '<span class="text-xs font-medium text-afro-blue dark:text-white">' + escapeHtml(message) + '</span>' +
          '</div>',
        customClass: {
          popup: 'afro-swal-popup !p-3.5 !w-auto !max-w-sm !rounded-xl',
        },
      });
    },
  };

  window.AfroAlert = AfroAlert;
})(window);
