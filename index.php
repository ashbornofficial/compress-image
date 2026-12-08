<?php
/**
 * Compress Image — Homepage
 * Assembles all homepage components. Each component is a self-contained
 * PHP partial with its own CSS (assets/css/) and JS (assets/js/) files.
 */

require_once __DIR__ . '/includes/config.php';

$page_title       = SITE_NAME . ' – Free Online Tool to Compress, Resize & Convert JPG, PNG, WebP';
$page_description = SITE_DESCRIPTION;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/includes/head.php'; ?>
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <?php require __DIR__ . '/components/header.php'; ?>

  <main id="main-content">
    <?php require __DIR__ . '/components/hero.php'; ?>
    <?php require __DIR__ . '/components/popular-tools.php'; ?>
    <?php require __DIR__ . '/components/about.php'; ?>
    <?php require __DIR__ . '/components/why-us.php'; ?>
    <?php require __DIR__ . '/components/how-it-works.php'; ?>
    <?php require __DIR__ . '/components/faq.php'; ?>
    <?php require __DIR__ . '/components/latest-blog.php'; ?>
  </main>

  <?php require __DIR__ . '/components/footer.php'; ?>

  <!-- Scripts loaded at end of body — deferred so they never block render -->
  <script src="/assets/js/header.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/header.js'); ?>" defer></script>

<script src="/assets/js/file-transfer.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/file-transfer.js'); ?>" defer></script>

<script src="/assets/js/hero.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/hero.js'); ?>" defer></script>

<script src="/assets/js/popular-tools.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/popular-tools.js'); ?>" defer></script>

<script src="/assets/js/faq.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/faq.js'); ?>" defer></script>

<script src="/assets/js/main.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/main.js'); ?>" defer></script>

</body>
</html>
