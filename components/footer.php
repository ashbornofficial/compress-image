<?php
/**
 * Component: Footer
 * Multi-column footer with tool links, company, legal and social.
 * Depends on: assets/css/footer.css
 */
$year = date('Y');
?>
<footer class="site-footer" role="contentinfo">
  <div class="container site-footer__top">

    <div class="site-footer__brand">
      <a href="/" class="site-footer__logo" aria-label="<?php echo SITE_NAME; ?> — home">
        <img src="/assets/images/logo.svg" width="30" height="30" alt="" aria-hidden="true">
        <span><?php echo SITE_NAME; ?></span>
      </a>
      <p class="site-footer__tagline"><?php echo SITE_TAGLINE; ?></p>
    </div>

    <nav class="site-footer__col" aria-label="Tools">
      <h3>Tools</h3>
      <ul>
        <li><a href="/image-size-increaser">Image Size Increaser</a></li>
        <li><a href="/resize-image">Resize Image</a></li>
        <li><a href="/resize-image-to-kb">Resize Image to KB</a></li>
        <li><a href="/crop-image">Crop Image</a></li>
        <li><a href="/convert-image">Convert Image</a></li>
        <li><a href="/pages/all-tools.php">All tools</a></li>
      </ul>
    </nav>

    <nav class="site-footer__col" aria-label="Company">
      <h3>Company</h3>
      <ul>
        <li><a href="/about-us">About Us</a></li>
        <li><a href="/pages/blog.php">Blog</a></li>
        <li><a href="/pages/careers.php">Careers</a></li>
        <li><a href="/contact-us">Contact Us</a></li>
      </ul>
    </nav>

    <nav class="site-footer__col" aria-label="Legal">
      <h3>Legal</h3>
      <ul>
        <li><a href="/privacy-policy">Privacy Policy</a></li>
        <li><a href="/terms-and-conditions">Terms &amp; Conditions</a></li>
        <li><a href="/disclaimer">Disclaimer</a></li>
      </ul>
    </nav>

    <div class="site-footer__col">
      <h3>Follow</h3>
      <ul class="site-footer__social">
        <li>
          <a href="#" aria-label="<?php echo SITE_NAME; ?> on X (Twitter)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 3l7.5 9.5L3.5 21H6l6-6.8L17 21h4l-8-10.2L20 3h-2.5l-5.4 6L8 3H3Z" fill="#6B7280"/></svg>
          </a>
        </li>
        <li>
          <a href="#" aria-label="<?php echo SITE_NAME; ?> on LinkedIn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" fill="#6B7280"/><path d="M7.5 10v7M7.5 7.2v.1M11 17v-4.2c0-1.4.9-2.3 2.2-2.3 1.2 0 2 .9 2 2.3V17" stroke="#fff" stroke-width="1.4" stroke-linecap="round"/></svg>
          </a>
        </li>
        <li>
          <a href="#" aria-label="<?php echo SITE_NAME; ?> on YouTube">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="4" fill="#6B7280"/><path d="M10 9.5v5l4.5-2.5-4.5-2.5Z" fill="#fff"/></svg>
          </a>
        </li>
      </ul>
    </div>

  </div>

  <div class="container site-footer__bottom">
    <p>&copy; <?php echo $year; ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
    <p class="site-footer__note">Made with care for people who just need their image sorted.</p>
  </div>
</footer>
