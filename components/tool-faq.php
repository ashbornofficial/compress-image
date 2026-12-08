<?php
/**
 * Component: Tool FAQ
 * Same markup/behavior as components/faq.php (accessible accordion,
 * reuses assets/css/faq.css and assets/js/faq.js) but reads from a
 * page-local $tool_faqs array instead of the global $faqs, so each
 * tool page can ship its own question set without clobbering the
 * homepage FAQ data.
 *
 * Expected variables (set before require):
 *   $faq_eyebrow (string)
 *   $faq_heading (string)
 *   $faq_id      (string) - section id, e.g. 'faq'
 *   $tool_faqs   (array of ['q' => '', 'a' => ''])
 */
$faq_eyebrow = $faq_eyebrow ?? 'Still curious?';
$faq_heading = $faq_heading ?? 'Frequently asked questions';
$faq_id      = $faq_id ?? 'faq';
$tool_faqs   = $tool_faqs ?? [];
?>
<section class="faq section-pad" id="<?php echo htmlspecialchars($faq_id); ?>" aria-labelledby="<?php echo htmlspecialchars($faq_id); ?>-heading">
  <div class="container faq__container">

    <div class="section-head" data-reveal>
      <p class="eyebrow"><?php echo htmlspecialchars($faq_eyebrow); ?></p>
      <h2 class="section-heading" id="<?php echo htmlspecialchars($faq_id); ?>-heading"><?php echo htmlspecialchars($faq_heading); ?></h2>
    </div>

    <div class="faq__list" data-reveal>
      <?php foreach ($tool_faqs as $i => $item): ?>
        <?php $id = $faq_id . '-' . $i; ?>
        <div class="faq__item" data-faq-item>
          <h3 class="faq__question-wrap">
            <button class="faq__question" id="<?php echo $id; ?>-btn"
                    aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                    aria-controls="<?php echo $id; ?>-panel"
                    data-faq-trigger type="button">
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
    <?php foreach ($tool_faqs as $i => $item): ?>
    {
      "@type": "Question",
      "name": <?php echo json_encode($item['q']); ?>,
      "acceptedAnswer": {
        "@type": "Answer",
        "text": <?php echo json_encode($item['a']); ?>
      }
    }<?php echo $i < count($tool_faqs) - 1 ? ',' : ''; ?>
    <?php endforeach; ?>
  ]
}
</script>
<?php
unset($faq_eyebrow, $faq_heading, $faq_id, $tool_faqs, $id);
?>
