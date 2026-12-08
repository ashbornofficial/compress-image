<?php
/**
 * Component: How It Works
 * A real three-step sequence, so numbered markers are justified here.
 * Depends on: assets/css/how-it-works.css
 */
$steps = [
    ['num' => '01', 'title' => 'Upload', 'desc' => 'Drag an image in or choose it from your device — JPG, PNG, WebP and more.'],
    ['num' => '02', 'title' => 'Choose a tool', 'desc' => 'Compress, resize, crop or convert. Adjust settings if you need to.'],
    ['num' => '03', 'title' => 'Download', 'desc' => 'Your finished image is ready in seconds, with nothing left on our servers.'],
];
?>
<section class="how section-pad" id="how-it-works" aria-labelledby="how-heading">
  <div class="container">

    <div class="section-head center" data-reveal>
      <p class="eyebrow">Three steps, no learning curve</p>
      <h2 class="section-heading" id="how-heading">How it works</h2>
    </div>

    <ol class="how__timeline">
      <?php foreach ($steps as $i => $step): ?>
        <li class="how__step" data-reveal>
          <span class="how__num"><?php echo $step['num']; ?></span>
          <h3 class="how__title"><?php echo htmlspecialchars($step['title']); ?></h3>
          <p class="how__desc"><?php echo htmlspecialchars($step['desc']); ?></p>
        </li>
        <?php if ($i < count($steps) - 1): ?>
          <li class="how__connector" aria-hidden="true">
            <svg width="28" height="12" viewBox="0 0 28 12" fill="none"><path d="M1 6h22M17 1l6 5-6 5" stroke="#77C8BE" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ol>

  </div>
</section>
