<?php
/**
 * Component: Footer CTA Banner
 * Full-width call-to-action band placed right before the footer.
 * Depends on: assets/css/cta-banner.css
 *
 * Expected variables (set before require):
 *   $cta_heading (string)
 *   $cta_text    (string)
 *   $cta_href    (string)
 *   $cta_label   (string)
 */
$cta_heading = $cta_heading ?? 'Try our other free image tools.';
$cta_text    = $cta_text ?? 'Compress, resize, crop, rotate and convert — all in your browser, all free.';
$cta_href    = $cta_href ?? '/all-tools';
$cta_label   = $cta_label ?? 'Explore all tools';
?>
<section class="cta-banner" aria-labelledby="cta-banner-heading">
  <div class="container cta-banner__inner">
    <div class="cta-banner__text" data-reveal>
      <h2 class="cta-banner__heading" id="cta-banner-heading"><?php echo htmlspecialchars($cta_heading); ?></h2>
      <p class="cta-banner__sub"><?php echo htmlspecialchars($cta_text); ?></p>
    </div>
    <a class="btn btn-primary cta-banner__btn" href="<?php echo htmlspecialchars($cta_href); ?>" data-reveal>
      <?php echo htmlspecialchars($cta_label); ?>
      <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M4 9h10M9.5 4.5 14 9l-4.5 4.5" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
  </div>
</section>
<?php
unset($cta_heading, $cta_text, $cta_href, $cta_label);
?>
