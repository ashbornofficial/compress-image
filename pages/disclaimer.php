<?php
/**
 * Page: Disclaimer
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Disclaimer — ' . SITE_NAME;
$page_description = 'Read the disclaimer for Compress Image: limits of liability, no warranty on results, third-party links, and how our free image tools are provided "as is".';

$page_hero_eyebrow = 'Legal';
$page_hero_title   = 'Disclaimer';
$page_hero_sub     = 'Please read this page carefully before using our tools. It explains what we do and do not guarantee.';
$page_hero_crumb   = 'Disclaimer';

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
            <li><a href="#general">General disclaimer</a></li>
            <li><a href="#no-warranty">No warranty on results</a></li>
            <li><a href="#your-files">Your files &amp; backups</a></li>
            <li><a href="#external-links">External links</a></li>
            <li><a href="#no-professional-advice">Not professional advice</a></li>
            <li><a href="#fair-use">Fair &amp; acceptable use</a></li>
            <li><a href="#blog-content">Accuracy of blog content</a></li>
            <li><a href="#liability">Limitation of liability</a></li>
            <li><a href="#indemnification">Indemnification</a></li>
            <li><a href="#severability">Severability</a></li>
            <li><a href="#changes">Changes to this disclaimer</a></li>
            <li><a href="#contact">Contact us</a></li>
          </ol>
        </aside>

        <article class="prose" data-reveal>

          <p class="legal-updated">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v4l3 2" stroke="#6B7280" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="#6B7280" stroke-width="1.6"/></svg>
            Last updated: <?php echo $last_updated; ?>
          </p>

          <h2 id="general">General disclaimer</h2>
          <p>
            This Disclaimer governs your use of <?php echo SITE_NAME; ?> at
            <a href="<?php echo SITE_URL; ?>"><?php echo str_replace('https://', '', SITE_URL); ?></a>, including
            every tool listed on our <a href="/pages/all-tools.php">all tools page</a> — such as
            <a href="/compress-image">Compress Image</a>, <a href="/resize-image">Resize Image</a>,
            <a href="/crop-image">Crop Image</a>, <a href="/convert-image">Convert Image</a>,
            <a href="/image-to-pdf">Image to PDF</a>, <a href="/rotate-image">Rotate Image</a> and
            <a href="/merge-images">Merge Images</a>. By using this website, you accept this Disclaimer in full.
            If you disagree with any part of it, please do not use our tools. This page should be read alongside
            our <a href="/terms-and-conditions">Terms &amp; Conditions</a> and <a href="/privacy-policy">Privacy Policy</a>,
            which together form the full agreement between you and <?php echo SITE_NAME; ?>.
          </p>

          <h2 id="no-warranty">No warranty on results</h2>
          <p>
            <?php echo SITE_NAME; ?> is provided on an "as is" and "as available" basis. We work hard to make sure
            every tool — compression, resizing, cropping, format conversion, rotation and merging — produces an
            accurate, high-quality result, but image processing involves trade-offs between file size and visual
            quality that cannot be perfect for every single photo, device or use case. We do not guarantee that:
          </p>
          <ul>
            <li>A compressed image will always meet a specific KB or MB target exactly, in every possible case.</li>
            <li>Visual quality will be identical to the original file after significant compression.</li>
            <li>Every tool will be error-free, uninterrupted, or compatible with every browser, device or file format.</li>
            <li>Output files will always be accepted by every third-party form, portal or platform you upload them to.</li>
          </ul>
          <p>
            If a tool doesn't behave the way you expect, please <a href="/contact-us">contact us</a> so we can look
            into it — but you use every tool on this site at your own discretion and risk.
          </p>

          <h2 id="your-files">Your files &amp; backups</h2>
          <p>
            We strongly recommend keeping a backup of the original, unedited version of any photo you upload to
            <?php echo SITE_NAME; ?>. While our tools are built to process images reliably, we cannot accept
            responsibility for lost, corrupted or unsatisfactory files resulting from an upload, a browser crash,
            a network interruption, or any other technical issue outside our control. As explained in our
            <a href="/privacy-policy">Privacy Policy</a>, uploaded files are automatically deleted from our
            servers after processing — so once a file is removed, we are not able to recover or re-send it to you.
          </p>

          <h2 id="external-links">External links</h2>
          <p>
            Our <a href="/pages/blog.php">blog</a> and other pages may occasionally link to third-party websites
            for context or further reading — for example, technical explainers such as the
            <a href="https://developer.mozilla.org/en-US/docs/Web/Media/Formats/Image_types" target="_blank" rel="noopener noreferrer">MDN guide to image file formats</a>.
            These links are provided for convenience only. We do not control, and are not responsible for, the
            content, accuracy, privacy practices, or availability of any external site. Visiting a linked website
            is entirely at your own risk, and you should review that site's own terms and privacy policy.
          </p>

          <h2 id="no-professional-advice">Not professional advice</h2>
          <p>
            Any guides, blog posts, tips or explanations published on <?php echo SITE_NAME; ?> are provided for
            general informational purposes only. They do not constitute legal, technical, or professional advice
            of any kind. For example, if a government form or official application specifies exact photo
            requirements, you are responsible for verifying that our output meets those specific requirements
            before submitting it.
          </p>

          <h2 id="fair-use">Fair &amp; acceptable use</h2>
          <p>
            Our tools are intended for lawful, personal and business use in preparing your own images, or images
            you have the rights to edit. You agree not to use <?php echo SITE_NAME; ?> to process, store or
            distribute content that is illegal, infringes someone else's intellectual property or privacy rights,
            or otherwise violates our <a href="/terms-and-conditions">Terms &amp; Conditions</a>. We reserve the
            right to restrict access to anyone who misuses the service.
          </p>

          <div class="callout">
            <span class="callout__icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 9v4M12 17h.01" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round"/><path d="M10.3 4.4 2.7 18a1.7 1.7 0 0 0 1.5 2.5h15.6a1.7 1.7 0 0 0 1.5-2.5L13.7 4.4a1.7 1.7 0 0 0-3.4 0Z" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/></svg>
            </span>
            <div>
              <h3>In short</h3>
              <p>Our tools are free and built with care, but you use them at your own risk, and you're responsible for backing up your original files and checking that outputs meet any third-party requirements.</p>
            </div>
          </div>

          <h2 id="blog-content">Accuracy of blog content</h2>
          <p>
            Our <a href="/pages/blog.php">blog</a> publishes practical guides on topics like image formats,
            compression techniques, and everyday photo-editing tips. We do our best to keep these articles
            accurate and up to date, but technology, file format support, and third-party platform requirements
            change over time. We do not warrant that every guide will remain current indefinitely, and we
            recommend cross-checking anything critical — such as an official form's exact upload requirements —
            with the source requesting the file, rather than relying solely on a blog post anywhere on the web,
            including ours.
          </p>

          <h2 id="liability">Limitation of liability</h2>
          <p>
            To the fullest extent permitted by applicable law, <?php echo SITE_NAME; ?> and its team shall not be
            liable for any indirect, incidental, special or consequential damages — including but not limited to
            loss of data, loss of time, or loss of opportunity (such as a missed application deadline) — arising
            out of or in connection with your use of, or inability to use, this website or any of its tools. This
            limitation applies whether the claim is based on warranty, contract, tort, or any other legal theory.
          </p>

          <h2 id="indemnification">Indemnification</h2>
          <p>
            You agree to defend, indemnify and hold harmless <?php echo SITE_NAME; ?> and its team from any
            claims, damages, losses or expenses (including reasonable legal fees) arising out of your misuse of
            the website, your violation of these terms, or your infringement of any third party's rights through
            content you uploaded or processed using our tools.
          </p>

          <h2 id="severability">Severability</h2>
          <p>
            If any provision of this Disclaimer is found to be unenforceable or invalid under applicable law,
            that provision will be limited or removed to the minimum extent necessary, and the remaining
            provisions will continue in full force and effect. The invalidity of one clause does not affect the
            validity of the rest of this page, our <a href="/terms-and-conditions">Terms &amp; Conditions</a>, or
            our <a href="/privacy-policy">Privacy Policy</a>.
          </p>

          <h2 id="changes">Changes to this disclaimer</h2>
          <p>
            We may update this Disclaimer from time to time as our tools evolve. Any changes will be posted on
            this page with a revised "Last updated" date at the top. We encourage you to review it occasionally,
            especially before relying on our tools for time-sensitive or official submissions.
          </p>

          <hr>

          <h2 id="contact">Contact us</h2>
          <p>
            If anything on this page is unclear, or you'd like to report a problem, please reach out to us at
            <a href="mailto:support@compressimage.in">support@compressimage.in</a> or through our
            <a href="/contact-us">Contact Us</a> page. We're happy to help.
          </p>

          <ul class="related-links" aria-label="Related pages">
            <li><a href="/privacy-policy">Privacy Policy</a></li>
            <li><a href="/terms-and-conditions">Terms &amp; Conditions</a></li>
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
