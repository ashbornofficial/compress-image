<?php
/**
 * Component: Static Page Hero
 * Shared banner for content pages (About, Contact, Disclaimer, Privacy, Terms).
 * Expected variables (set before require):
 *   $page_hero_eyebrow (string)
 *   $page_hero_title   (string)
 *   $page_hero_sub     (string)
 *   $page_hero_crumb   (string) - label for the current page in breadcrumb
 * Depends on: assets/css/static-page.css
 */
$page_hero_eyebrow = $page_hero_eyebrow ?? 'Compress Image';
$page_hero_sub     = $page_hero_sub ?? '';
$page_hero_crumb   = $page_hero_crumb ?? $page_hero_title;
?>
<section class="page-hero section-pad" aria-labelledby="page-hero-heading">
  <div class="container page-hero__inner">

    <nav class="page-hero__breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page"><?php echo htmlspecialchars($page_hero_crumb); ?></span>
    </nav>

    <p class="eyebrow page-hero__eyebrow"><?php echo htmlspecialchars($page_hero_eyebrow); ?></p>
    <h1 class="page-hero__heading" id="page-hero-heading"><?php echo htmlspecialchars($page_hero_title); ?></h1>
    <?php if ($page_hero_sub): ?>
      <p class="page-hero__sub"><?php echo htmlspecialchars($page_hero_sub); ?></p>
    <?php endif; ?>

  </div>
</section>
<?php unset($page_hero_eyebrow, $page_hero_title, $page_hero_sub, $page_hero_crumb); ?>
