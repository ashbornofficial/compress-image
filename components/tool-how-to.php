<?php
/**
 * Component: Tool How-To Steps
 * Generic numbered step timeline for individual tool pages.
 * Reuses assets/css/how-it-works.css (how__timeline / how__step classes)
 * so no extra stylesheet is required.
 *
 * Expected variables (set before require):
 *   $howto_eyebrow (string)
 *   $howto_heading (string)
 *   $howto_id      (string) - section id, e.g. 'how-to-use'
 *   $howto_steps   (array of ['title' => '', 'desc' => ''])
 */
$howto_eyebrow = $howto_eyebrow ?? 'Get it done in seconds';
$howto_heading = $howto_heading ?? 'How to use';
$howto_id      = $howto_id ?? 'how-to-use';
$howto_steps   = $howto_steps ?? [];
?>
<section class="how section-pad" id="<?php echo htmlspecialchars($howto_id); ?>" aria-labelledby="<?php echo htmlspecialchars($howto_id); ?>-heading">
  <div class="container">

    <div class="section-head center" data-reveal>
      <p class="eyebrow"><?php echo htmlspecialchars($howto_eyebrow); ?></p>
      <h2 class="section-heading" id="<?php echo htmlspecialchars($howto_id); ?>-heading"><?php echo htmlspecialchars($howto_heading); ?></h2>
    </div>

    <ol class="how__timeline">
      <?php foreach ($howto_steps as $i => $step): ?>
        <li class="how__step" data-reveal>
          <span class="how__num"><?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
          <h3 class="how__title"><?php echo htmlspecialchars($step['title']); ?></h3>
          <p class="how__desc"><?php echo htmlspecialchars($step['desc']); ?></p>
        </li>
        <?php if ($i < count($howto_steps) - 1): ?>
          <li class="how__connector" aria-hidden="true">
            <svg width="28" height="12" viewBox="0 0 28 12" fill="none"><path d="M1 6h22M17 1l6 5-6 5" stroke="#77C8BE" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ol>

  </div>
</section>
<?php
unset($howto_eyebrow, $howto_heading, $howto_id, $howto_steps);
?>
