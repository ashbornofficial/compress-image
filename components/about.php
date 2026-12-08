<?php
/**
 * Component: About Compress Image
 * Keyword-rich explainer section — what the site is, what it does, and
 * who benefits. Also carries lightweight SoftwareApplication schema.
 * Depends on: assets/css/about.css
 */
$about_stats = [
    ['num' => '90%',  'label' => 'Smaller file size, same great look'],
    ['num' => '4',    'label' => 'Formats supported — JPG, PNG, WebP, AVIF'],
    ['num' => '0 ₹',  'label' => 'Cost to compress, resize or convert'],
];
?>
<section class="about section-pad" id="about" aria-labelledby="about-heading">
  <div class="container about__inner">

    <div class="about__copy" data-reveal>
      <p class="eyebrow">About Compress Image</p>
      <h2 class="section-heading" id="about-heading">
        The Free Online Image Compressor Built for Everyday Use
      </h2>

      <p class="about__lead">
        <strong><?php echo SITE_NAME; ?></strong> is a free online tool to
        <a href="/pages/compress-image.php">compress image size in KB</a>
        without losing visual quality. Whether you need to
        <a href="/pages/compress-image.php">compress image online free</a>
        for a job application, shrink a photo for WhatsApp or email, or meet
        a website's upload limit, our compressor gets the job done in seconds
        — right inside your browser.
      </p>

      <p>
        Not sure <?php echo strtolower(SITE_NAME); ?> is what you're
        looking for? Here's what it solves: students and job seekers who need
        to know <a href="/pages/compress-image.php">how to compress image size</a>
        for online forms, bloggers and marketers who want a
        <a href="/pages/compress-image.php">free image compressor</a> for
        faster-loading pages, and photographers or designers who simply need
        to <a href="/pages/compress-image.php">reduce JPG size</a>,
        <a href="/pages/compress-image.php">reduce PNG size</a>, or
        <a href="/pages/compress-image.php">compress WebP</a> images before
        sharing or uploading them.
      </p>

      <ul class="about__points">
        <li>
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9.5 7 13.5 15 5" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Compress JPG, PNG, WebP and AVIF images to an exact target size in KB or MB
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9.5 7 13.5 15 5" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Resize, crop, rotate and convert images alongside compression — one toolkit, no juggling apps
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9.5 7 13.5 15 5" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          No signup, no watermark, no software to install — works on desktop, tablet and mobile
        </li>
        <li>
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9.5 7 13.5 15 5" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Files are processed securely and removed automatically — your images stay private
        </li>
      </ul>

      <a href="#hero-upload" class="btn btn-primary about__cta">Compress an Image Now</a>
    </div>

    <div class="about__stats" data-reveal>
      <?php foreach ($about_stats as $stat): ?>
        <div class="about__stat-card">
          <span class="about__stat-num"><?php echo htmlspecialchars($stat['num']); ?></span>
          <span class="about__stat-label"><?php echo htmlspecialchars($stat['label']); ?></span>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Structured data: describes the free web app for search engines -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "<?php echo SITE_NAME; ?>",
  "url": "<?php echo SITE_URL; ?>",
  "applicationCategory": "MultimediaApplication",
  "operatingSystem": "Any (Web-based)",
  "description": "Compress image online free — reduce JPG, PNG and WebP size in KB without losing quality. No signup, no watermark.",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  }
}
</script>
