<?php
/**
 * Component: FAQ
 * Accessible accordion. $faqs comes from includes/config.php.
 * Depends on: assets/css/faq.css, assets/js/faq.js
 */
?>
<section class="faq section-pad" id="faq" aria-labelledby="faq-heading">
  <div class="container faq__container">

    <div class="section-head" data-reveal>
      <p class="eyebrow">Still curious?</p>
      <h2 class="section-heading" id="faq-heading">Frequently asked questions</h2>
    </div>

    <div class="faq__list" data-reveal>
      <?php foreach ($faqs as $i => $item): ?>
        <?php $id = 'faq-' . $i; ?>
        <div class="faq__item" data-faq-item>
          <h3 class="faq__question-wrap">
            <button class="faq__question" id="<?php echo $id; ?>-btn"
                    aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                    aria-controls="<?php echo $id; ?>-panel"
                    data-faq-trigger>
              <?php echo htmlspecialchars($item['q']); ?>
              <svg class="faq__chevron" width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                <path d="M4.5 7l4.5 4.5L13.5 7" stroke="#6B7280" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </h3>
          <div class="faq__panel" id="<?php echo $id; ?>-panel" role="region"
               aria-labelledby="<?php echo $id; ?>-btn"
               <?php echo $i === 0 ? '' : 'hidden'; ?>>
            <p><?php echo htmlspecialchars($item['a']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    <?php foreach ($faqs as $i => $item): ?>
    {
      "@type": "Question",
      "name": <?php echo json_encode($item['q']); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode($item['a']); ?>
      }
    }<?php echo $i < count($faqs) - 1 ? ',' : ''; ?>
    <?php endforeach; ?>
  ]
}
</script>
