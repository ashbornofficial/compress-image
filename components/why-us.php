<?php
/**
 * Component: Why Choose Us
 * Static feature grid — no JS interactivity required.
 * Depends on: assets/css/why-us.css
 */
$why_us_items = [
    [
        'icon' => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
        'title' => 'Fast',
        'desc'  => 'Every tool runs in seconds — no waiting on slow servers or long queues.',
    ],
    [
        'icon' => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'title' => 'Secure',
        'desc'  => 'Files travel over an encrypted connection and are removed automatically.',
    ],
    [
        'icon' => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'title' => 'Free',
        'desc'  => 'The tools you use every day stay free — no watermark, no hidden paywall.',
    ],
    [
        'icon' => '<rect x="3" y="4" width="18" height="12" rx="2" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M8 20h8M12 16v4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round"/>',
        'title' => 'Works Everywhere',
        'desc'  => 'Desktop, tablet or phone — any modern browser, no installs.',
    ],
    [
        'icon' => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" fill="none"/><circle cx="12" cy="11" r="2" stroke="#0F766E" stroke-width="1.6" fill="none"/><path d="M12 13v2.5" stroke="#0F766E" stroke-width="1.6" stroke-linecap="round"/>',
        'title' => 'Privacy First',
        'desc'  => 'We never read, sell or store your documents beyond processing them.',
    ],
];
?>
<section class="why-us section-pad" id="why-us" aria-labelledby="why-us-heading">
  <div class="container">

    <div class="section-head center" data-reveal>
      <p class="eyebrow">Built to be trusted</p>
      <h2 class="section-heading" id="why-us-heading">Why choose <?php echo SITE_NAME; ?></h2>
      <p class="section-sub">Everything you'd expect from a premium tool — without the premium price tag.</p>
    </div>

    <div class="why-us__grid">
      <?php foreach ($why_us_items as $item): ?>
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
