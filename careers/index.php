<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$jobs = $pdo->query("SELECT * FROM careers WHERE status = 'open' ORDER BY created_at DESC, id DESC")->fetchAll();

$pageTitle       = 'Careers — ' . setting($siteSettings, 'site_name', 'Afrosoft Holdings');
$pageDescription = 'Join Afrosoft Holdings — explore open software engineering, mobile, backend, frontend, and business development roles in Zimbabwe.';
$activeNav       = 'careers';

require dirname(__DIR__) . '/includes/header.php';
?>

<!-- Page Header -->
<section id="top" class="bg-afro-blue-dark text-white pt-36 pb-20 border-b border-white/10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="section-kicker-light mb-5">CAREERS AT AFROSOFT HOLDINGS</p>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-[-0.03em]">
      Work With Us
    </h1>
    <p class="mt-6 max-w-2xl text-base sm:text-lg text-white/75 leading-relaxed">
      Join our ever-expanding team of professionals by applying for the post that suits your career, dreams, and qualifications.
    </p>
  </div>
</section>

<!-- Live AJAX Search & Filter Panel -->
<section class="py-16 bg-afro-gray-light dark:bg-[#0b0e29] border-b border-afro-gray-border dark:border-[#1e2352]">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <form id="careers-search-form" class="rounded-xl border border-afro-gray-border bg-white p-6 sm:p-8 shadow-hairline dark:border-[#202558] dark:bg-afro-blue-surface">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-5">
          <label for="job-q" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-2">Role or Keyword</label>
          <input type="text" id="job-q" name="q" placeholder="e.g. Java, Android, Angular, Full-stack..." class="arch-input">
        </div>
        <div class="md:col-span-4">
          <label for="job-loc" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-2">Location</label>
          <input type="text" id="job-loc" name="location" placeholder="Harare, Lusaka, Remote..." class="arch-input">
        </div>
        <div class="md:col-span-3 flex items-end">
          <button type="submit" id="job-search-btn" class="btn-primary w-full py-3">
            <i data-lucide="search" class="h-4 w-4"></i>
            <span>Search Roles</span>
          </button>
        </div>
      </div>

      <div class="mt-5 pt-5 border-t border-afro-gray-border dark:border-[#242a63] flex flex-wrap items-center gap-6 text-xs font-medium text-afro-blue dark:text-slate-200">
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" class="job-type-cb h-4 w-4 rounded accent-afro-red" value="Full Time">
          <span>Full Time</span>
        </label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" class="job-type-cb h-4 w-4 rounded accent-afro-red" value="Contract">
          <span>Contract</span>
        </label>
        <span class="hidden sm:inline text-afro-gray-border dark:text-[#242a63]">|</span>
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" class="job-disc-cb h-4 w-4 rounded accent-afro-red" value="Front-end">
          <span>Front-end</span>
        </label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" class="job-disc-cb h-4 w-4 rounded accent-afro-red" value="Back-end">
          <span>Back-end</span>
        </label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" class="job-disc-cb h-4 w-4 rounded accent-afro-red" value="Mobile">
          <span>Mobile</span>
        </label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input type="checkbox" class="job-disc-cb h-4 w-4 rounded accent-afro-red" value="Full-stack">
          <span>Full-stack</span>
        </label>
        <button type="button" id="job-reset-btn" class="ml-auto text-xs font-semibold text-afro-red hover:underline">
          Reset Filters
        </button>
      </div>
    </form>
  </div>
</section>

<!-- Open Positions List -->
<section class="py-16 bg-white dark:bg-afro-blue-deep">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8">
      <p class="text-xs font-semibold uppercase tracking-wider text-afro-gray">
        Showing <span id="jobs-count" class="text-afro-blue dark:text-white font-bold"><?= count($jobs) ?></span> Open Positions
      </p>
      <span class="text-xs text-slate-500">HR Desk: <?= e(setting($siteSettings, 'hr_email', 'hr@afrosoft.co.zw')) ?></span>
    </div>

    <div id="jobs-list" class="space-y-5">
      <?php foreach ($jobs as $idx => $job): ?>
        <article class="arch-card p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 reveal-up" data-delay="<?= $idx * 60 ?>">
          <div class="space-y-2.5 max-w-3xl">
            <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-afro-gray">
              <span class="text-afro-red font-semibold"><?= e($job['employment_type']) ?></span>
              <span>·</span>
              <span><?= e($job['discipline']) ?></span>
              <span>·</span>
              <span><?= e($job['department']) ?></span>
              <span>·</span>
              <span class="inline-flex items-center gap-1"><i data-lucide="map-pin" class="h-3 w-3"></i> <?= e($job['location']) ?></span>
            </div>
            <h2 class="font-display text-2xl font-bold text-afro-blue dark:text-white">
              <?= e($job['title']) ?>
            </h2>
            <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-300">
              <?= e($job['summary']) ?>
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            <button
              type="button"
              class="btn-outline text-xs py-2.5 px-5"
              data-view-job='<?= e(json_encode($job, JSON_UNESCAPED_SLASHES)) ?>'
            >
              <span>View Details</span>
            </button>
            <button
              type="button"
              class="btn-primary text-xs py-2.5 px-5"
              data-apply-job='<?= e(json_encode($job, JSON_UNESCAPED_SLASHES)) ?>'
            >
              <span>Apply Now</span>
              <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Job Details Modal -->
<div id="job-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/75 p-4" role="dialog" aria-modal="true">
  <div class="w-full max-w-2xl rounded-xl border border-afro-gray-border bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <div>
        <div id="jd-meta" class="text-[11px] font-medium uppercase tracking-wider text-white/75">ROLE</div>
        <h3 id="jd-title" class="font-display text-xl font-bold mt-0.5">Position</h3>
      </div>
      <button type="button" id="jd-close" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/25 hover:bg-afro-red">
        <i data-lucide="x" class="h-4 w-4"></i>
      </button>
    </div>
    <div class="p-6 sm:p-8 space-y-6 max-h-[70vh] overflow-y-auto">
      <div>
        <div class="text-xs font-semibold uppercase tracking-wider text-afro-red mb-2">Role Overview</div>
        <p id="jd-summary" class="text-sm leading-relaxed text-slate-700 dark:text-slate-200"></p>
      </div>
      <div class="border-t border-afro-gray-border dark:border-[#242a63] pt-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-afro-red mb-2">Key Requirements</div>
        <div id="jd-reqs" class="text-sm leading-relaxed text-slate-600 dark:text-slate-300 whitespace-pre-line"></div>
      </div>
      <div class="border-t border-afro-gray-border dark:border-[#242a63] pt-5">
        <div class="text-xs font-semibold uppercase tracking-wider text-afro-red mb-2">How to Apply</div>
        <p id="jd-how" class="text-sm leading-relaxed text-slate-600 dark:text-slate-300"></p>
      </div>
    </div>
    <div class="flex items-center justify-end gap-3 border-t border-afro-gray-border bg-afro-gray-light px-6 py-4 dark:border-[#262c66] dark:bg-afro-blue-dark">
      <button type="button" id="jd-apply-trigger" class="btn-primary text-xs py-2.5 px-6">
        <span>Submit Online Application</span>
        <i data-lucide="send" class="h-3.5 w-3.5"></i>
      </button>
    </div>
  </div>
</div>

<!-- Online Application AJAX Modal -->
<div id="job-apply-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#080a20]/75 p-4" role="dialog" aria-modal="true">
  <div class="w-full max-w-xl rounded-xl border border-afro-gray-border bg-white shadow-modal dark:border-[#262c66] dark:bg-afro-blue-surface overflow-hidden">
    <div class="flex items-center justify-between bg-afro-blue px-6 py-4 text-white">
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wider text-white/75">Direct Application</div>
        <h3 id="ja-title" class="font-display text-lg font-bold mt-0.5">Apply for Role</h3>
      </div>
      <button type="button" id="ja-close" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/25 hover:bg-afro-red">
        <i data-lucide="x" class="h-4 w-4"></i>
      </button>
    </div>
    <form id="job-apply-form" class="p-6 sm:p-8 space-y-4">
      <input type="hidden" name="career_id" id="ja-career-id">
      <div>
        <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Full Name *</label>
        <input type="text" name="applicant_name" required placeholder="Your full name" class="arch-input">
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Email Address *</label>
          <input type="email" name="email" required placeholder="you@email.com" class="arch-input">
        </div>
        <div>
          <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Phone Number</label>
          <input type="tel" name="phone" placeholder="+263 77..." class="arch-input">
        </div>
      </div>
      <div>
        <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">GitHub / LinkedIn / CV Link</label>
        <input type="url" name="portfolio_url" placeholder="https://github.com/username or LinkedIn profile" class="arch-input">
      </div>
      <div>
        <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">Cover Note &amp; Key Experience *</label>
        <textarea name="cover_letter" rows="4" required placeholder="Briefly highlight your relevant stack, systems built, and availability..." class="arch-input"></textarea>
      </div>
      <div class="pt-2 flex items-center justify-end gap-3">
        <button type="button" id="ja-cancel" class="btn-outline text-xs uppercase tracking-wider py-2.5 px-5">Cancel</button>
        <button type="submit" class="btn-primary text-xs uppercase tracking-wider py-2.5 px-6">
          <span>Submit Application</span>
          <i data-lucide="send" class="h-3.5 w-3.5"></i>
        </button>
      </div>
    </form>
  </div>
</div>

<?php
$extraScripts = <<<'JS'
<script>
(function () {
  const cfg = window.AFROSOFT_CONFIG || { basePath: '', csrfToken: '' };
  const list = document.getElementById('jobs-list');
  const countEl = document.getElementById('jobs-count');
  const form = document.getElementById('careers-search-form');
  const searchBtn = document.getElementById('job-search-btn');
  const detailModal = document.getElementById('job-detail-modal');
  const applyModal = document.getElementById('job-apply-modal');
  const applyForm = document.getElementById('job-apply-form');
  let selectedJob = null;

  function esc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function openDetails(job) {
    selectedJob = job;
    document.getElementById('jd-meta').textContent = (job.employment_type || '') + ' · ' + (job.discipline || '') + ' · ' + (job.location || '');
    document.getElementById('jd-title').textContent = job.title || '';
    document.getElementById('jd-summary').textContent = job.summary || '';
    document.getElementById('jd-reqs').textContent = job.requirements || '';
    document.getElementById('jd-how').textContent = job.how_to_apply || '';
    detailModal.classList.remove('hidden');
    detailModal.classList.add('flex');
  }

  function openApply(job) {
    selectedJob = job;
    detailModal.classList.add('hidden');
    detailModal.classList.remove('flex');
    document.getElementById('ja-career-id').value = job.id;
    document.getElementById('ja-title').textContent = 'Apply: ' + job.title;
    applyModal.classList.remove('hidden');
    applyModal.classList.add('flex');
  }

  function bindJobButtons() {
    document.querySelectorAll('[data-view-job]').forEach((b) => {
      b.addEventListener('click', () => openDetails(JSON.parse(b.getAttribute('data-view-job'))));
    });
    document.querySelectorAll('[data-apply-job]').forEach((b) => {
      b.addEventListener('click', () => openApply(JSON.parse(b.getAttribute('data-apply-job'))));
    });
  }

  document.getElementById('jd-close').addEventListener('click', () => { detailModal.classList.add('hidden'); detailModal.classList.remove('flex'); });
  document.getElementById('jd-apply-trigger').addEventListener('click', () => { if (selectedJob) openApply(selectedJob); });
  document.getElementById('ja-close').addEventListener('click', () => { applyModal.classList.add('hidden'); applyModal.classList.remove('flex'); });
  document.getElementById('ja-cancel').addEventListener('click', () => { applyModal.classList.add('hidden'); applyModal.classList.remove('flex'); });

  async function fetchJobs(showBtnSpinner) {
    const q = document.getElementById('job-q').value.trim();
    const loc = document.getElementById('job-loc').value.trim();
    const types = Array.from(document.querySelectorAll('.job-type-cb:checked')).map((c) => c.value);
    const discs = Array.from(document.querySelectorAll('.job-disc-cb:checked')).map((c) => c.value);

    if (showBtnSpinner) window.setButtonLoading(searchBtn, true, 'Searching...');
    list.classList.add('opacity-50');
    try {
      const qs = new URLSearchParams({
        action: 'careers',
        q: q,
        location: loc,
        types: types.join(','),
        disciplines: discs.join(','),
      });
      const res = await fetch(cfg.basePath + '/api/public.php?' + qs.toString());
      const json = await res.json();
      if (!json.success) return;
      countEl.textContent = json.data.length;
      if (!json.data.length) {
        list.innerHTML = '<div class="border border-afro-gray-border p-12 text-center dark:border-[#242a63]"><p class="font-display text-lg font-bold text-afro-blue dark:text-white">No open roles match your filter.</p><p class="mt-2 text-sm text-slate-500">Reset filters or send a speculative CV to hr@afrosoft.co.zw.</p></div>';
      } else {
        list.innerHTML = json.data.map((j) => {
          const payload = esc(JSON.stringify(j));
          return `
            <article class="arch-card p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
              <div class="space-y-2.5 max-w-3xl">
                <div class="flex flex-wrap items-center gap-3 font-mono text-[11px] uppercase tracking-wider text-afro-gray">
                  <span class="text-afro-red font-semibold">${esc(j.employment_type)}</span>
                  <span>/</span><span>${esc(j.discipline)}</span>
                  <span>/</span><span>${esc(j.department)}</span>
                  <span>/</span><span>${esc(j.location)}</span>
                </div>
                <h2 class="font-display text-2xl font-bold text-afro-blue dark:text-white">${esc(j.title)}</h2>
                <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-300">${esc(j.summary)}</p>
              </div>
              <div class="flex flex-wrap items-center gap-3 shrink-0">
                <button type="button" class="btn-outline text-xs uppercase tracking-wider py-2.5 px-5" data-view-job="${payload}">View Details</button>
                <button type="button" class="btn-primary text-xs uppercase tracking-wider py-2.5 px-5" data-apply-job="${payload}"><span>Apply Now</span><i data-lucide="arrow-right" class="h-3.5 w-3.5"></i></button>
              </div>
            </article>`;
        }).join('');
      }
      bindJobButtons();
      if (window.lucide) window.lucide.createIcons();
    } finally {
      if (showBtnSpinner) window.setButtonLoading(searchBtn, false);
      list.classList.remove('opacity-50');
    }
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    fetchJobs(true);
  });

  document.querySelectorAll('.job-type-cb, .job-disc-cb').forEach((cb) => {
    cb.addEventListener('change', () => fetchJobs(false));
  });

  document.getElementById('job-reset-btn').addEventListener('click', () => {
    form.reset();
    fetchJobs(false);
  });

  applyForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = applyForm.querySelector('button[type="submit"]');
    window.setButtonLoading(btn, true, 'Submitting...');
    const payload = Object.fromEntries(new FormData(applyForm).entries());
    payload.csrf_token = cfg.csrfToken;
    try {
      const res = await fetch(cfg.basePath + '/api/apply.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': cfg.csrfToken },
        body: JSON.stringify(payload),
      });
      const json = await res.json();
      if (json.success) {
        applyForm.reset();
        applyModal.classList.add('hidden');
        applyModal.classList.remove('flex');
        await window.AfroAlert.success('Application Submitted', json.message, 'Close');
      } else {
        await window.AfroAlert.error('Incomplete Application', json.message);
      }
    } catch (err) {
      await window.AfroAlert.error('Network Error', 'Unable to submit your application right now.');
    } finally {
      window.setButtonLoading(btn, false);
    }
  });

  window.onAfroLiveReload = () => fetchJobs(false);
  bindJobButtons();
})();
</script>
JS;
require dirname(__DIR__) . '/includes/footer.php';
?>
