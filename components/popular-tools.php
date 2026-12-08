<?php
/**
 * Component: Popular Tools
 * Renders the tool grid from $popular_tools defined in includes/config.php.
 * Depends on: assets/css/popular-tools.css, assets/js/popular-tools.js
 */
?>
<section class="tools section-pad" id="tools" aria-labelledby="tools-heading">
  <div class="container">

    <div class="section-head center" data-reveal>
      <p class="eyebrow">All the essentials</p>
      <h2 class="section-heading" id="tools-heading">Popular tools</h2>
      <p class="section-sub">Pick a tool below — every one runs instantly, right in your browser.</p>
    </div>

    <div class="tools__grid">
      <?php foreach ($popular_tools as $tool): ?>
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
