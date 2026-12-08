<?php
/**
 * Page: Terms & Conditions
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Terms & Conditions — ' . SITE_NAME;
$page_description = 'Read the Terms & Conditions for using Compress Image\'s free online image tools, including acceptable use, intellectual property, and liability.';

$page_hero_eyebrow = 'Legal';
$page_hero_title   = 'Terms & Conditions';
$page_hero_sub     = 'The rules for using Compress Image. Please read them before you upload your first photo.';
$page_hero_crumb   = 'Terms & Conditions';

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
            <li><a href="#acceptance">Acceptance of terms</a></li>
            <li><a href="#the-service">Description of the service</a></li>
            <li><a href="#user-responsibilities">Your responsibilities</a></li>
            <li><a href="#acceptable-use">Acceptable use</a></li>
            <li><a href="#intellectual-property">Intellectual property</a></li>
            <li><a href="#fees">Fees</a></li>
            <li><a href="#availability">Service availability</a></li>
            <li><a href="#third-party-links">Third-party links</a></li>
            <li><a href="#liability">Limitation of liability</a></li>
            <li><a href="#indemnification">Indemnification</a></li>
            <li><a href="#termination">Termination</a></li>
            <li><a href="#governing-law">Governing law</a></li>
            <li><a href="#entire-agreement">Entire agreement &amp; severability</a></li>
            <li><a href="#changes">Changes to these terms</a></li>
            <li><a href="#contact">Contact us</a></li>
          </ol>
        </aside>

        <article class="prose" data-reveal>

          <p class="legal-updated">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v4l3 2" stroke="#6B7280" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="#6B7280" stroke-width="1.6"/></svg>
            Last updated: <?php echo $last_updated; ?>
          </p>

          <h2 id="acceptance">Acceptance of terms</h2>
          <p>
            These Terms &amp; Conditions ("Terms") govern your access to and use of
            <?php echo SITE_NAME; ?>, available at <a href="<?php echo SITE_URL; ?>"><?php echo str_replace('https://', '', SITE_URL); ?></a>,
            and all tools offered on it, including <a href="/compress-image">Compress Image</a>,
            <a href="/resize-image">Resize Image</a>, <a href="/crop-image">Crop Image</a>,
            <a href="/convert-image">Convert Image</a>, <a href="/image-to-pdf">Image to PDF</a>,
            <a href="/rotate-image">Rotate Image</a> and <a href="/merge-images">Merge Images</a>. By accessing
            or using the website, you agree to be bound by these Terms. If you do not agree, please discontinue
            use of the site immediately. These Terms should be read together with our
            <a href="/privacy-policy">Privacy Policy</a> and <a href="/disclaimer">Disclaimer</a>.
          </p>

          <h2 id="the-service">Description of the service</h2>
          <p>
            <?php echo SITE_NAME; ?> provides free, browser-based tools that let users compress, resize, crop,
            convert, rotate and merge digital images, along with related utilities listed on our
            <a href="/pages/all-tools.php">all tools page</a>. The service is offered free of charge for everyday,
            personal and business use. We reserve the right to introduce paid tiers, usage limits, or additional
            features for specific use cases in the future, and will communicate any such changes clearly.
          </p>

          <h2 id="user-responsibilities">Your responsibilities</h2>
          <p>As a user of <?php echo SITE_NAME; ?>, you agree that:</p>
          <ul>
            <li>You will only upload images that you own, or that you have the legal right to edit and process.</li>
            <li>You are responsible for verifying that the output files meet the requirements of wherever you intend to submit or use them (job portals, government forms, print services, etc.).</li>
            <li>You will not attempt to disrupt, overload, reverse-engineer, or interfere with the operation or security of the website.</li>
            <li>You will not use automated scripts or bots to abuse our tools in a way that degrades service for other users.</li>
          </ul>

          <h2 id="acceptable-use">Acceptable use</h2>
          <p>
            You may not use <?php echo SITE_NAME; ?> to process, generate, store or distribute any content that:
          </p>
          <ul>
            <li>Is illegal, defamatory, obscene, or infringes on the intellectual property or privacy rights of any third party.</li>
            <li>Contains malware, malicious code, or is intended to compromise the security of our systems or other users.</li>
            <li>Depicts or facilitates harm to any individual, including minors.</li>
            <li>Violates any applicable local, national or international law or regulation.</li>
          </ul>
          <p>
            We reserve the right to suspend or restrict access to anyone found to be violating this acceptable use
            policy, without prior notice.
          </p>

          <div class="callout">
            <span class="callout__icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><rect x="4" y="4" width="16" height="16" rx="3" stroke="#0F766E" stroke-width="1.6"/></svg>
            </span>
            <div>
              <h3>In plain language</h3>
              <p>Use our tools for your own legitimate photos, don't try to break the site, and double-check that your output file meets whatever requirement sent you here in the first place.</p>
            </div>
          </div>

          <h2 id="intellectual-property">Intellectual property</h2>
          <p>
            All website design, branding, logos, source code and content on <?php echo SITE_NAME; ?> — excluding
            files you upload — are the property of <?php echo SITE_NAME; ?> or its licensors and are protected by
            applicable copyright and trademark law. You retain full ownership of any images you upload and any
            output files you download; we claim no ownership rights over your content at any point. You may not
            copy, reproduce, or repackage our tools, source code, or branding without prior written permission.
          </p>

          <h2 id="fees">Fees</h2>
          <p>
            Our core tools — compression, resizing, cropping, conversion, rotation and merging — are free to use
            for everyday personal and business needs, and we intend to keep it that way. If we ever introduce
            optional paid plans for high-volume or advanced use cases, participation will be entirely voluntary,
            pricing will be displayed clearly before any payment, and free access to our standard tools will not
            be removed as a result.
          </p>

          <h2 id="availability">Service availability</h2>
          <p>
            We aim to keep <?php echo SITE_NAME; ?> available and performing well at all times, but we do not
            guarantee uninterrupted access. The service may occasionally be unavailable due to maintenance,
            technical issues, or circumstances outside our control. We are not liable for any inconvenience or
            loss resulting from downtime. For details on data handling during outages, see our
            <a href="/privacy-policy">Privacy Policy</a>.
          </p>

          <h2 id="third-party-links">Third-party links</h2>
          <p>
            Our website and <a href="/pages/blog.php">blog</a> may contain links to third-party resources, such as
            the <a href="https://www.w3.org/WAI/fundamentals/accessibility-intro/" target="_blank" rel="noopener noreferrer">W3C's introduction to web accessibility</a>,
            included purely for informational value. We are not responsible for the content, policies, or
            practices of any linked third-party website, as detailed further in our <a href="/disclaimer">Disclaimer</a>.
          </p>

          <h2 id="liability">Limitation of liability</h2>
          <p>
            To the maximum extent permitted by law, <?php echo SITE_NAME; ?> is not liable for any direct,
            indirect, incidental, or consequential damages arising from your use of, or inability to use, our
            tools — including any loss of data, files, time, or business opportunity. Our tools are provided
            "as is" without warranties of any kind, express or implied, as further explained in our
            <a href="/disclaimer">Disclaimer</a>.
          </p>

          <h2 id="indemnification">Indemnification</h2>
          <p>
            You agree to indemnify and hold <?php echo SITE_NAME; ?>, its team, and its affiliates harmless from
            any claim, liability, loss or expense (including reasonable legal costs) arising from your breach of
            these Terms, your misuse of any tool, or your violation of any third-party right through content you
            uploaded, processed, or distributed using <?php echo SITE_NAME; ?>.
          </p>

          <h2 id="termination">Termination</h2>
          <p>
            We reserve the right to suspend or terminate access to <?php echo SITE_NAME; ?>, for any user, at our
            discretion, particularly in cases of suspected abuse, violation of these Terms, or activity that
            threatens the security or availability of the service for others.
          </p>

          <h2 id="governing-law">Governing law</h2>
          <p>
            These Terms are governed by and construed in accordance with applicable law, without regard to
            conflict-of-law principles. Any disputes arising from the use of this website shall be subject to the
            exclusive jurisdiction of the competent courts in the relevant jurisdiction where
            <?php echo SITE_NAME; ?> operates.
          </p>

          <h2 id="entire-agreement">Entire agreement &amp; severability</h2>
          <p>
            These Terms, together with our <a href="/privacy-policy">Privacy Policy</a> and
            <a href="/disclaimer">Disclaimer</a>, constitute the entire agreement between you and
            <?php echo SITE_NAME; ?> regarding your use of the website, superseding any prior agreements. If any
            individual provision of these Terms is held to be invalid or unenforceable by a court of competent
            jurisdiction, that provision will be modified to the minimum extent necessary or severed, and the
            remaining provisions will continue in full force and effect.
          </p>

          <h2 id="changes">Changes to these terms</h2>
          <p>
            We may revise these Terms from time to time to reflect changes in our tools, legal requirements, or
            business practices. The updated version will be posted on this page with a revised "Last updated"
            date. Continued use of <?php echo SITE_NAME; ?> after changes are posted constitutes your acceptance
            of the revised Terms.
          </p>

          <hr>

          <h2 id="contact">Contact us</h2>
          <p>
            Questions about these Terms &amp; Conditions? Email us at
            <a href="mailto:support@compressimage.in">support@compressimage.in</a> or reach out through our
            <a href="/contact-us">Contact Us</a> page.
          </p>

          <ul class="related-links" aria-label="Related pages">
            <li><a href="/privacy-policy">Privacy Policy</a></li>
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
