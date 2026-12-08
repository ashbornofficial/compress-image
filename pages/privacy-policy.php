<?php
/**
 * Page: Privacy Policy
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Privacy Policy — How We Handle Your Data | ' . SITE_NAME;
$page_description = 'Compress Image Privacy Policy: what data we collect, how uploaded images are processed and deleted, cookies, third-party services, and your privacy rights.';

$page_hero_eyebrow = 'Legal';
$page_hero_title   = 'Privacy Policy';
$page_hero_sub     = 'A clear explanation of what information we collect, how your images are handled, and the choices you have.';
$page_hero_crumb   = 'Privacy Policy';

$last_updated = 'July 19, 2026';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <?php require __DIR__ . '/../components/header.php'; ?>

  <main id="main-content">

    <?php require __DIR__ . '/../components/page-hero.php'; ?>

    <section class="section-pad" style="padding-top:0;">
      <div class="container static-page__layout">

        <aside class="toc" data-reveal aria-label="Table of contents">
          <h2>On this page</h2>
          <ol>
            <li><a href="#introduction">Introduction</a></li>
            <li><a href="#information-we-collect">Information we collect</a></li>
            <li><a href="#uploaded-images">How we handle uploaded images</a></li>
            <li><a href="#cookies">Cookies &amp; similar technologies</a></li>
            <li><a href="#third-party">Third-party services</a></li>
            <li><a href="#data-retention">Data retention</a></li>
            <li><a href="#data-security">Data security</a></li>
            <li><a href="#do-not-track">Do Not Track signals</a></li>
            <li><a href="#your-rights">Your rights &amp; choices</a></li>
            <li><a href="#childrens-privacy">Children's privacy</a></li>
            <li><a href="#international">International users</a></li>
            <li><a href="#changes">Changes to this policy</a></li>
            <li><a href="#contact">Contact us</a></li>
          </ol>
        </aside>

        <article class="prose" data-reveal>

          <p class="legal-updated">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v4l3 2" stroke="#6B7280" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="#6B7280" stroke-width="1.6"/></svg>
            Last updated: <?php echo $last_updated; ?>
          </p>

          <h2 id="introduction">Introduction</h2>
          <p>
            This Privacy Policy explains how <?php echo SITE_NAME; ?> ("we", "us", "our"), available at
            <a href="<?php echo SITE_URL; ?>"><?php echo str_replace('https://', '', SITE_URL); ?></a>, collects,
            uses and protects information when you use our website and tools, including
            <a href="/compress-image">Compress Image</a>, <a href="/resize-image">Resize Image</a>,
            <a href="/crop-image">Crop Image</a>, <a href="/convert-image">Convert Image</a>,
            <a href="/image-to-pdf">Image to PDF</a>, <a href="/rotate-image">Rotate Image</a> and
            <a href="/merge-images">Merge Images</a>. We built this policy to be as plain and readable as
            possible — privacy notices shouldn't need a law degree to understand.
          </p>
          <p>
            By using <?php echo SITE_NAME; ?>, you agree to the collection and use of information as described
            here. This policy should be read together with our <a href="/terms-and-conditions">Terms &amp; Conditions</a>
            and <a href="/disclaimer">Disclaimer</a>.
          </p>

          <h2 id="information-we-collect">Information we collect</h2>
          <p>We collect two broad categories of information:</p>
          <ul>
            <li><strong>Images and files you upload</strong> so a tool can compress, resize, crop, convert, rotate or merge them.</li>
            <li><strong>Technical and usage data</strong> such as browser type, device type, approximate location (country/city level), pages visited, and general usage patterns, typically gathered through standard analytics.</li>
          </ul>
          <p>
            We do not require an account, email address or payment detail for everyday use of our core tools, so
            for most visitors we never collect personal contact information at all unless you choose to
            <a href="/contact-us">email us directly</a>.
          </p>

          <h2 id="uploaded-images">How we handle uploaded images</h2>
          <p>
            When you upload a photo to any tool on this site, the file is transferred securely and processed only
            to perform the action you requested — for example, shrinking a JPG to a target size, or converting a
            PNG to WebP. We do not view, browse, catalogue, or use your images for training, marketing, or any
            purpose beyond completing your request.
          </p>
          <p>
            Uploaded and processed files are automatically deleted from our servers within a short window after
            processing completes. We do not keep a long-term copy of your images. Because of this, please make
            sure to download your result promptly, and keep a backup of your original file — once a file is
            deleted from our systems, we cannot retrieve it, as also noted in our <a href="/disclaimer">Disclaimer</a>.
          </p>

          <figure>
            <img src="/assets/images/og-cover.webp" alt="Diagram-style illustration representing secure, temporary image processing on Compress Image" loading="lazy" width="1200" height="630">
            <figcaption>Images are processed to complete your request, then automatically removed from our servers.</figcaption>
          </figure>

          <h2 id="cookies">Cookies &amp; similar technologies</h2>
          <p>
            Like most websites, we may use cookies and similar local-storage technologies to remember basic
            preferences, keep the site functioning correctly, and understand how our tools are used in aggregate
            so we can improve them. These are not used to identify you personally. You can control or delete
            cookies at any time through your browser settings; doing so may affect some optional site features
            but will not prevent you from using our core image tools.
          </p>

          <h2 id="third-party">Third-party services</h2>
          <p>
            We may use trusted third-party services for analytics, performance monitoring and, on some pages,
            advertising, to help keep <?php echo SITE_NAME; ?> free to use. These providers may collect
            information such as your IP address and device information under their own privacy policies. We
            choose providers that follow recognised privacy and security standards, and we encourage you to review
            frameworks like the <a href="https://gdpr.eu/" target="_blank" rel="noopener noreferrer">EU's official GDPR overview</a>
            if you'd like to understand the broader legal standards that shape how responsible services like ours
            are expected to handle data.
          </p>

          <h2 id="data-retention">Data retention</h2>
          <p>
            We follow a simple rule: keep as little as possible, for as short a time as possible. Uploaded images
            are retained only for the duration needed to process your request, plus a short buffer to allow you
            to download the result, after which they are automatically and permanently deleted from our active
            storage. Technical logs used for security and troubleshooting (such as error logs) may be retained
            separately for a limited period, but these are not linked to the visual content of your images.
          </p>

          <h2 id="data-security">Data security</h2>
          <p>
            We use industry-standard measures — including encrypted transfer (HTTPS) and access-restricted
            infrastructure — to protect your files and data while they are on our systems. However, no method of
            transmission or storage over the internet is 100% secure, and we cannot guarantee absolute security.
            Combined with our short data-retention window for uploaded images, our goal is to minimise the amount
            of time any of your data exists on our servers at all.
          </p>

          <div class="callout">
            <span class="callout__icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><rect x="5" y="10" width="14" height="10" rx="2" stroke="#0F766E" stroke-width="1.6"/><path d="M8 10V7a4 4 0 0 1 8 0v3" stroke="#0F766E" stroke-width="1.6"/></svg>
            </span>
            <div>
              <h3>The short version</h3>
              <p>We collect the minimum needed to run our tools, delete your images automatically after processing, and never sell your personal photos.</p>
            </div>
          </div>

          <h2 id="do-not-track">Do Not Track signals</h2>
          <p>
            Some browsers offer a "Do Not Track" (DNT) setting that sends a signal to websites you visit. There
            is currently no single, universal industry standard for how sites should respond to DNT signals, so
            <?php echo SITE_NAME; ?>, like many websites, does not currently change its behaviour based on DNT
            signals alone. Instead, we focus on minimising data collection by design — for example, by not
            requiring an account for everyday tool use and by automatically deleting uploaded images, as
            described above.
          </p>

          <h2 id="your-rights">Your rights &amp; choices</h2>
          <p>
            Depending on where you live, you may have rights to access, correct, delete, or restrict how your
            personal data is used, and to object to certain processing. You can exercise these rights, or ask any
            question about your data, by emailing us at <a href="mailto:support@compressimage.in">support@compressimage.in</a>
            with the subject "Privacy request" — see our <a href="/contact-us">Contact Us</a> page for more ways
            to reach us. Because we don't retain uploaded images beyond the short processing window, most image
            data will already have been deleted automatically before any request is even received.
          </p>

          <h2 id="childrens-privacy">Children's privacy</h2>
          <p>
            <?php echo SITE_NAME; ?> is not directed at children under 13, and we do not knowingly collect
            personal information from children. If you believe a child has provided us with personal information,
            please <a href="/contact-us">contact us</a> so we can remove it promptly.
          </p>

          <h2 id="international">International users</h2>
          <p>
            <?php echo SITE_NAME; ?> is available to users worldwide, and your information may be processed on
            servers located outside your own country. By using our tools, you consent to this processing in
            accordance with this Privacy Policy and applicable law.
          </p>

          <h2 id="changes">Changes to this policy</h2>
          <p>
            We may update this Privacy Policy periodically to reflect changes in our practices, tools, or legal
            requirements. Material changes will be reflected by an updated "Last updated" date at the top of this
            page. We encourage you to review this page occasionally.
          </p>

          <hr>

          <h2 id="contact">Contact us</h2>
          <p>
            If you have any questions about this Privacy Policy or how your data is handled, please email
            <a href="mailto:support@compressimage.in">support@compressimage.in</a> or visit our
            <a href="/contact-us">Contact Us</a> page.
          </p>

          <ul class="related-links" aria-label="Related pages">
            <li><a href="/terms-and-conditions">Terms &amp; Conditions</a></li>
            <li><a href="/disclaimer">Disclaimer</a></li>
            <li><a href="/about-us">About Us</a></li>
            <li><a href="/contact-us">Contact Us</a></li>
          </ul>

        </article>
      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/header.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
