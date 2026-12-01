  </main>

  <!-- Architectural Enterprise Footer (Solid Afrosoft Navy, Zero Gradients) -->
  <footer class="bg-afro-blue text-white border-t border-white/10 dark:bg-[#06081a]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-12">
        <!-- Brand Column -->
        <div class="lg:col-span-4 space-y-5">
          <a href="<?= e(app_url('/')) ?>" class="inline-block">
            <img src="<?= e(app_url('/assets/images/brand/afrosoft-logo-white.png')) ?>" alt="Afrosoft Holdings" class="h-10 w-auto">
          </a>
          <p class="text-sm leading-relaxed text-white/75 max-w-sm">
            <?= e(setting($siteSettings, 'site_description')) ?>
          </p>
          <div class="flex items-center gap-2 text-xs font-medium tracking-wide text-white/70">
            <span class="h-2 w-2 rounded-full bg-afro-red inline-block"></span>
            <span>ISO 9001 Certified · Est. <?= e(setting($siteSettings, 'founded_year', '1999')) ?></span>
          </div>
          <!-- Social Icons -->
          <div class="flex items-center gap-2 pt-2">
            <?php
              $socials = [
                ['key' => 'social_facebook',  'icon' => 'facebook',  'label' => 'Facebook'],
                ['key' => 'social_twitter',   'icon' => 'twitter',   'label' => 'Twitter'],
                ['key' => 'social_instagram', 'icon' => 'instagram', 'label' => 'Instagram'],
                ['key' => 'social_linkedin',  'icon' => 'linkedin',  'label' => 'LinkedIn'],
                ['key' => 'social_youtube',   'icon' => 'youtube',   'label' => 'YouTube'],
              ];
              foreach ($socials as $soc):
                $href = setting($siteSettings, $soc['key']);
                if (!$href) continue;
            ?>
              <a
                href="<?= e($href) ?>"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="<?= e($soc['label']) ?>"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/20 text-white/80 transition-all duration-200 hover:-translate-y-0.5 hover:border-afro-red hover:bg-afro-red hover:text-white"
              >
                <i data-lucide="<?= e($soc['icon']) ?>" class="h-4 w-4"></i>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Navigation -->
        <div class="lg:col-span-2 space-y-4">
          <h3 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-white/50">Navigation</h3>
          <ul class="space-y-2.5 text-sm">
            <li><a href="<?= e(app_url('/')) ?>" class="text-white/80 hover:text-white transition-colors">Home</a></li>
            <li><a href="<?= e(app_url('/about/')) ?>" class="text-white/80 hover:text-white transition-colors">About Us</a></li>
            <li><a href="<?= e(app_url('/our-work/')) ?>" class="text-white/80 hover:text-white transition-colors">Our Work</a></li>
            <li><a href="<?= e(app_url('/our-team/')) ?>" class="text-white/80 hover:text-white transition-colors">Our Team</a></li>
            <li><a href="<?= e(app_url('/careers/')) ?>" class="text-white/80 hover:text-white transition-colors">Careers</a></li>
            <li><a href="<?= e(app_url('/quality-policy/')) ?>" class="text-white/80 hover:text-white transition-colors">Quality Policy</a></li>
          </ul>
        </div>

        <!-- Flagship Platforms -->
        <div class="lg:col-span-3 space-y-4">
          <h3 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-white/50">Flagship Platforms</h3>
          <ul class="space-y-2.5 text-sm">
            <li>
              <a href="<?= e(setting($siteSettings, 'instapay_url', 'https://instapayweb.vas.co.zw')) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors">
                <span>Instapay Payment Portal</span>
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 opacity-60"></i>
              </a>
            </li>
            <li>
              <a href="<?= e(setting($siteSettings, 'instapay_biller_url', 'https://instapayweb.vas.co.zw/Account/Register.aspx')) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors">
                <span>Apply to be a Biller</span>
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 opacity-60"></i>
              </a>
            </li>
            <li>
              <a href="<?= e(setting($siteSettings, 'ems_url', 'https://www.enterprisemessaging.co.zw/')) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors">
                <span>Enterprise Messaging (Bulk SMS)</span>
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 opacity-60"></i>
              </a>
            </li>
            <li>
              <a href="<?= e(setting($siteSettings, 'agromall_url', 'https://agromall.vas.co.zw/')) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors">
                <span>Agromall Platform</span>
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5 opacity-60"></i>
              </a>
            </li>
            <li>
              <a href="<?= e(app_url('/admin/')) ?>" class="inline-flex items-center gap-1.5 text-white/80 hover:text-white transition-colors">
                <span>CMS Administration</span>
                <i data-lucide="lock" class="h-3.5 w-3.5 opacity-60"></i>
              </a>
            </li>
          </ul>
        </div>

        <!-- Contact & Regional Offices -->
        <div class="lg:col-span-3 space-y-4">
          <h3 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-white/50">Reach Out</h3>
          <ul class="space-y-3 text-sm text-white/80">
            <li class="flex items-start gap-2.5">
              <i data-lucide="map-pin" class="h-4 w-4 text-afro-red shrink-0 mt-0.5"></i>
              <span><?= e(setting($siteSettings, 'contact_address')) ?></span>
            </li>
            <li class="flex items-center gap-2.5">
              <i data-lucide="phone" class="h-4 w-4 text-afro-red shrink-0"></i>
              <a href="tel:<?= e(preg_replace('/\s+/', '', setting($siteSettings, 'contact_phone'))) ?>" class="hover:text-white"><?= e(setting($siteSettings, 'contact_phone')) ?></a>
            </li>
            <li class="flex items-center gap-2.5">
              <i data-lucide="mail" class="h-4 w-4 text-afro-red shrink-0"></i>
              <a href="mailto:<?= e(setting($siteSettings, 'contact_email')) ?>" class="hover:text-white"><?= e(setting($siteSettings, 'contact_email')) ?></a>
            </li>
            <li class="pt-2 border-t border-white/10 font-mono text-[11px] text-white/60 leading-relaxed">
              <?= e(setting($siteSettings, 'regional_offices')) ?>
            </li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/60">
        <p>Copyright &copy; <?= date('Y') ?> <?= e(setting($siteSettings, 'site_name', 'Afrosoft Holdings')) ?>. All rights reserved.</p>
        <div class="flex items-center gap-6">
          <a href="<?= e(app_url('/quality-policy/')) ?>" class="hover:text-white transition-colors">ISO 9001 Quality Policy</a>
          <a href="#top" class="inline-flex items-center gap-1.5 font-mono uppercase tracking-wider text-white/80 hover:text-white transition-colors">
            <span>Top</span>
            <i data-lucide="arrow-up" class="h-3.5 w-3.5"></i>
          </a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Plugins: Lucide Icons, SweetAlert2, GSAP + ScrollTrigger, Three.js (on hero page) -->
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <?php if (!empty($loadHeroCanvas)): ?>
    <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
    <script src="<?= e(app_url('/assets/js/hero-canvas.js')) ?>?v=<?= e($contentVersion) ?>"></script>
  <?php endif; ?>
  <script src="<?= e(app_url('/assets/js/alerts.js')) ?>?v=<?= e($contentVersion) ?>"></script>
  <script src="<?= e(app_url('/assets/js/main.js')) ?>?v=<?= e($contentVersion) ?>"></script>
  <?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
