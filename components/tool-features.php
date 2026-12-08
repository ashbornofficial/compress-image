<?php
/**
 * Component: Tool Features
 * Generic "why this tool" feature grid for individual tool pages.
 * Reuses assets/css/why-us.css (why-us__grid / why-us__card classes)
 * so no extra stylesheet is required.
 *
 * Expected variables (set before require):
 *   $features_eyebrow (string)
 *   $features_heading (string)
 *   $features_sub     (string, optional)
 *   $features_id      (string) - section id, e.g. 'features'
 *   $features         (array of ['icon' => '<svg path markup>', 'title' => '', 'desc' => ''])
 */
$features_eyebrow = $features_eyebrow ?? 'Why use this tool';
$features_heading = $features_heading ?? 'Features';
$features_id      = $features_id ?? 'features';
$features         = $features ?? [];
?>
<section class="why-us section-pad" id="<?php echo htmlspecialchars($features_id); ?>" aria-labelledby="<?php echo htmlspecialchars($features_id); ?>-heading">
  <div class="container">

    <div class="section-head center" data-reveal>
      <p class="eyebrow"><?php echo htmlspecialchars($features_eyebrow); ?></p>
      <h2 class="section-heading" id="<?php echo htmlspecialchars($features_id); ?>-heading"><?php echo htmlspecialchars($features_heading); ?></h2>
      <?php if (!empty($features_sub)): ?>
        <p class="section-sub"><?php echo htmlspecialchars($features_sub); ?></p>
      <?php endif; ?>
    </div>

    <div class="why-us__grid">
      <?php foreach ($features as $item): ?>
        <div class="why-us__card" data-reveal>
          <span class="why-us__icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><?php echo $item['icon']; ?></svg>
          </span>
          <h3 class="why-us__title"><?php echo htmlspecialchars($item['title']); ?></h3>
          <p class="why-us__desc"><?php echo htmlspecialchars($item['desc']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
<?php
// Clear so the next include on the same page starts fresh.
unset($features_eyebrow, $features_heading, $features_sub, $features_id, $features);
?>
