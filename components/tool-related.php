<?php
/**
 * Component: Related Tools
 * Same markup/style as components/popular-tools.php (reuses
 * assets/css/popular-tools.css and assets/js/popular-tools.js) but takes
 * a page-local $related_tools array so each tool page can point to a
 * curated set of "you might also need" tools instead of the full grid.
 *
 * Expected variables (set before require):
 *   $related_eyebrow (string)
 *   $related_heading (string)
 *   $related_sub     (string, optional)
 *   $related_id      (string) - section id, e.g. 'related-tools'
 *   $related_tools   (array of ['name','desc','icon','href','tag' (optional)])
 */
$related_eyebrow = $related_eyebrow ?? 'Keep going';
$related_heading = $related_heading ?? 'Related tools';
$related_id       = $related_id ?? 'related-tools';
$related_tools    = $related_tools ?? [];
?>
<section class="tools section-pad" id="<?php echo htmlspecialchars($related_id); ?>" aria-labelledby="<?php echo htmlspecialchars($related_id); ?>-heading">
  <div class="container">

    <div class="section-head center" data-reveal>
      <p class="eyebrow"><?php echo htmlspecialchars($related_eyebrow); ?></p>
      <h2 class="section-heading" id="<?php echo htmlspecialchars($related_id); ?>-heading"><?php echo htmlspecialchars($related_heading); ?></h2>
      <?php if (!empty($related_sub)): ?>
        <p class="section-sub"><?php echo htmlspecialchars($related_sub); ?></p>
      <?php endif; ?>
    </div>

    <div class="tools__grid">
      <?php foreach ($related_tools as $tool): ?>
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
<?php
unset($related_eyebrow, $related_heading, $related_sub, $related_id, $related_tools);
?>
