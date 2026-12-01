<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$pageTitle       = 'Contact Us — ' . setting($siteSettings, 'site_name', 'Afrosoft Holdings');
$pageDescription = 'Reach Afrosoft Holdings in Harare, Zimbabwe — email info@afrosoft.co.zw or call +263 242 796 941.';
$activeNav       = 'contact';

require dirname(__DIR__) . '/includes/header.php';
?>

<section id="top" class="bg-afro-blue-dark text-white pt-36 pb-20 border-b border-white/10">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="section-kicker-light mb-5">DIRECT ENGINEERING DESK</p>
    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold tracking-[-0.03em]">
      Contact Us
    </h1>
    <p class="mt-6 max-w-2xl text-base sm:text-lg text-white/75 leading-relaxed">
      Connect with our Harare headquarters or regional teams in Zambia and Tanzania to discuss custom software, Instapay billing, Bulk SMS, or enterprise integrations.
    </p>
  </div>
</section>

<section class="py-20 bg-white dark:bg-afro-blue-deep">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
      <!-- Contact Channels -->
      <div class="lg:col-span-5 space-y-5 reveal-up">
        <div class="arch-card p-6">
          <div class="flex items-start gap-4">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-afro-blue text-white">
              <i data-lucide="mail" class="h-5 w-5"></i>
            </span>
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray">General &amp; Sales Email</div>
              <a href="mailto:<?= e(setting($siteSettings, 'contact_email')) ?>" class="mt-1 block font-display text-lg font-bold text-afro-blue hover:text-afro-red dark:text-white">
                <?= e(setting($siteSettings, 'contact_email')) ?>
              </a>
              <div class="mt-1 text-xs text-slate-500">Careers &amp; HR: <?= e(setting($siteSettings, 'hr_email', 'hr@afrosoft.co.zw')) ?></div>
            </div>
          </div>
        </div>

        <div class="arch-card p-6">
          <div class="flex items-start gap-4">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-afro-blue text-white">
              <i data-lucide="phone" class="h-5 w-5"></i>
            </span>
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray">Telephone</div>
              <a href="tel:<?= e(preg_replace('/\s+/', '', setting($siteSettings, 'contact_phone'))) ?>" class="mt-1 block font-display text-lg font-bold text-afro-blue hover:text-afro-red dark:text-white">
                <?= e(setting($siteSettings, 'contact_phone')) ?>
              </a>
              <div class="mt-1 text-xs text-slate-500"><?= e(setting($siteSettings, 'office_hours', 'Mon – Fri: 08:00 – 17:00 CAT')) ?></div>
            </div>
          </div>
        </div>

        <div class="arch-card p-6">
          <div class="flex items-start gap-4">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-afro-red text-white">
              <i data-lucide="map-pin" class="h-5 w-5"></i>
            </span>
            <div>
              <div class="text-xs font-semibold uppercase tracking-wider text-afro-gray">Head Office Address</div>
              <p class="mt-1 text-sm font-semibold leading-relaxed text-afro-blue dark:text-white">
                <?= e(setting($siteSettings, 'contact_address')) ?>
              </p>
            </div>
          </div>
        </div>

        <div class="rounded-xl border border-afro-gray-border bg-afro-gray-light p-6 dark:border-[#202558] dark:bg-afro-blue-surface">
          <div class="text-xs font-semibold uppercase tracking-wider text-afro-red mb-3">Regional Operations</div>
          <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300">
            <?= e(setting($siteSettings, 'regional_offices')) ?>
          </p>
        </div>
      </div>

      <!-- AJAX Form -->
      <div class="lg:col-span-7 reveal-up" data-delay="100">
        <div class="rounded-xl border border-afro-gray-border bg-afro-gray-light p-8 sm:p-10 dark:border-[#202558] dark:bg-afro-blue-surface">
          <p class="section-kicker mb-3">REACH OUT</p>
          <h2 class="font-display text-2xl sm:text-3xl font-bold text-afro-blue dark:text-white mb-6">
            Send a Direct Message
          </h2>

          <form data-ajax-contact class="space-y-5" novalidate>
            <input type="hidden" name="source_page" value="contact">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Name *</label>
                <input name="first_name" type="text" required placeholder="First name" class="arch-input">
              </div>
              <div>
                <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Surname *</label>
                <input name="last_name" type="text" required placeholder="Last name" class="arch-input">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div>
                <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Email Address *</label>
                <input name="email" type="email" required placeholder="name@company.co.zw" class="arch-input">
              </div>
              <div>
                <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Organization</label>
                <input name="organization" type="text" placeholder="Organization name" class="arch-input">
              </div>
            </div>

            <div>
              <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Subject *</label>
              <input name="subject" type="text" required placeholder="e.g. Core Banking Demo, Instapay Biller Onboarding, Bulk SMS API" class="arch-input">
            </div>

            <div>
              <label class="block font-mono text-[11px] uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">Message *</label>
              <textarea name="message" rows="5" required placeholder="Share details of your engineering or business requirements..." class="arch-input"></textarea>
            </div>

            <button type="submit" class="btn-primary px-8 py-3.5">
              <span>Transmit Inquiry</span>
              <i data-lucide="send" class="h-4 w-4"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
