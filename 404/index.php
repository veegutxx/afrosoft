<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$pageTitle = '404 Not Found — Afrosoft Holdings';
$activeNav = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="bg-afro-blue-dark text-white min-h-[82vh] flex items-center pt-28 pb-20">
  <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 text-center">
    <p class="section-kicker-light mb-5">HTTP 404 · ROUTE UNRESOLVED</p>
    <h1 class="font-display text-6xl sm:text-8xl font-bold tracking-tight">404</h1>
    <p class="mt-5 text-base sm:text-lg text-white/75">
      The requested endpoint does not exist on Afrosoft Holdings. Return to the main architecture index or explore our deployed systems.
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-4">
      <a href="<?= e(app_url('/')) ?>" class="btn-primary">Return Home</a>
      <a href="<?= e(app_url('/our-work/')) ?>" class="btn-outline-light">View Our Work</a>
    </div>
  </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
