<?php
/**
 * Page: All Tools
 * Full directory of every tool, reusing $popular_tools from config.php
 * and the same .tool-card styling as the homepage grid (popular-tools.css).
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'All Image Tools — ' . SITE_NAME;
$page_description = 'Every image tool in one place: compress, resize, crop, convert, rotate and merge.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <?php require __DIR__ . '/../components/header.php'; ?>

  <main id="main-content">
    <section class="tools section-pad" aria-labelledby="all-tools-heading">
      <div class="container">
        <div class="section-head center" data-reveal>
          <p class="eyebrow">Everything in one place</p>
          <h2 class="section-heading" id="all-tools-heading">All image tools</h2>
          <p class="section-sub">Every tool <?php echo SITE_NAME; ?> offers — free, and ready whenever you need it.</p>
        </div>

        <div class="tools__grid">
          <?php foreach ($popular_tools as $tool): ?>
            <?php if ($tool['name'] === 'More tools') continue; ?>
            <a class="tool-card card" href="<?php echo htmlspecialchars($tool['href']); ?>" data-reveal>
              <?php if (!empty($tool['tag'])): ?>
                <span class="tool-card__tag"><?php echo htmlspecialchars($tool['tag']); ?></span>
              <?php endif; ?>
              <span class="tool-card__icon">
                <img src="/assets/icons/<?php echo htmlspecialchars($tool['icon']); ?>.svg"
                     alt="" width="40" height="40" loading="lazy">
              </span>
              <span class="tool-card__name"><?php echo htmlspecialchars($tool['name']); ?></span>
              <span class="tool-card__desc"><?php echo htmlspecialchars($tool['desc']); ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/header.js" defer></script>
  <script src="/assets/js/popular-tools.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
