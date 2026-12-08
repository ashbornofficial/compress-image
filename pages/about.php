<?php
/**
 * Page: About Us
 * Company story, mission, tools overview and trust signals.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'About Us — Who We Are | ' . SITE_NAME;
$page_description = 'Learn about Compress Image — a free, privacy-first toolkit to compress, resize, crop and convert JPG, PNG and WebP photos online, built for everyday people.';

$page_hero_eyebrow = 'About Compress Image';
$page_hero_title   = 'About Us';
$page_hero_sub     = 'A small team on a simple mission: make image compression fast, free and painless for everyone — no signup, no watermark, no confusion.';
$page_hero_crumb   = 'About Us';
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
            <li><a href="#who-we-are">Who we are</a></li>
            <li><a href="#our-story">Our story</a></li>
            <li><a href="#what-we-offer">What we offer</a></li>
            <li><a href="#technology-privacy">Technology &amp; privacy</a></li>
            <li><a href="#why-trust-us">Why people trust us</a></li>
            <li><a href="#our-values">Our values</a></li>
            <li><a href="#looking-ahead">Looking ahead</a></li>
            <li><a href="#get-in-touch">Get in touch</a></li>
          </ol>
        </aside>

        <article class="prose" data-reveal>

          <h2 id="who-we-are">Who we are</h2>
          <p>
            <strong><?php echo SITE_NAME; ?></strong> (<a href="<?php echo SITE_URL; ?>"><?php echo str_replace('https://', '', SITE_URL); ?></a>)
            is a free, browser-based image toolkit built for the millions of people who need to shrink a photo,
            change its dimensions, or switch its file format — right now, without installing anything. We built
            this site because we were tired of clunky desktop software, sketchy "free" converters plastered with
            ads, and tools that quietly watermark your work. Compress Image does one thing well: it takes a large,
            unwieldy photo and turns it into a small, sharp, ready-to-upload file in seconds.
          </p>
          <p>
            Every tool on this site — from our <a href="/compress-image">image compressor</a> to our
            <a href="/resize-image">resize tool</a> — runs directly in your browser tab. There is no account to
            create, no credit card to enter, and no software to download. You open the page, drop your image in,
            and download the result.
          </p>

          <figure>
            <img src="/assets/images/og-cover.webp" alt="Illustration representing Compress Image's online photo compression and resizing toolkit" loading="lazy" width="1200" height="630">
            <figcaption>Compress Image runs entirely in your browser — no installs, no watermark, no signup.</figcaption>
          </figure>

          <h2 id="our-story">Our story</h2>
          <p>
            The idea for Compress Image came from a very ordinary frustration. A friend of ours needed to upload a
            passport-style photo for a government form that capped uploads at 100KB. Her phone's camera produced
            files well over 4MB. Every "free" compressor she tried either buried the download button under
            pop-up ads, forced her to sign up with an email address, or stamped a logo across her photo. What
            should have taken thirty seconds took the better part of an hour.
          </p>
          <p>
            That experience became the founding brief for this project: build the tool we wished existed. Since
            launch, Compress Image has grown from a single compression utility into a full suite covering resizing,
            cropping, format conversion, rotation, merging, and even turning photos into PDFs — all reachable from
            our <a href="/pages/all-tools.php">all tools page</a>. We kept every tool free for everyday use because
            that was the entire point of building it in the first place.
          </p>

          <h2 id="what-we-offer">What we offer</h2>
          <p>
            Compress Image is built around a handful of tools that cover almost everything people need to do with
            a photo before sharing, uploading, printing or emailing it:
          </p>
          <ul>
            <li><a href="/compress-image">Compress Image</a> — reduce JPG, PNG and WebP file size, including compressing to an exact KB target for forms and applications.</li>
            <li><a href="/resize-image">Resize Image</a> — change pixel dimensions without stretching or distorting the photo.</li>
            <li><a href="/crop-image">Crop Image</a> — trim a photo down to exactly the frame you need.</li>
            <li><a href="/convert-image">Convert Image</a> — switch between JPG, PNG and WebP in a couple of clicks.</li>
            <li><a href="/image-to-pdf">Image to PDF</a> — combine one or more photos into a single shareable PDF.</li>
            <li><a href="/rotate-image">Rotate Image</a> — straighten a sideways or upside-down photo instantly.</li>
            <li><a href="/merge-images">Merge Images</a> — stitch several images together into one file.</li>
            <li><a href="/image-size-increaser">Image Size Increaser</a> — increase a photo to a precise target file size when a form demands a minimum.</li>
          </ul>
          <p>
            You can see the complete, always-growing list on our <a href="/pages/all-tools.php">all tools</a> page,
            and read practical, step-by-step guides on our <a href="/pages/blog.php">blog</a>.
          </p>

          <h2 id="technology-privacy">Technology &amp; our privacy promise</h2>
          <p>
            Modern image compression is a balance between file size and visual quality, and getting that balance
            right — automatically, without asking the user to understand codecs and quality sliders — is the
            hard engineering problem we spend most of our time on. Under the hood, our compressor analyses each
            photo and applies the encoding settings best suited to it, rather than a single blunt setting applied
            to every image. If you want to go deeper on how lossy and lossless compression actually work, Google's
            <a href="https://web.dev/articles/compress-images" target="_blank" rel="noopener noreferrer">web.dev guide to image compression</a>
            is an excellent technical starting point.
          </p>
          <p>
            Privacy is not an afterthought for us — it is a design constraint. Uploaded images are processed only
            to complete the task you asked for and are automatically removed from our servers shortly afterward.
            We do not browse, sell, or use your personal photos for any other purpose. For the full details on what
            we collect and why, please read our <a href="/privacy-policy">Privacy Policy</a>.
          </p>

          <div class="callout">
            <span class="callout__icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v5c0 4.5-3 8.3-7 9.5-4-1.2-7-5-7-9.5V6l7-3Z" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <div>
              <h3>Built to be trusted with your files</h3>
              <p>No watermark, no forced signup, and images are auto-deleted after processing. See our <a href="/disclaimer">Disclaimer</a> for the full terms of use.</p>
            </div>
          </div>

          <h2 id="why-trust-us">Why people trust us</h2>
          <p>
            Compress Image is used by students submitting online applications, job-seekers uploading resumes and
            photos to portals with strict size limits, small business owners preparing product photos for their
            store, and everyday people simply trying to email a photo that keeps bouncing back for being too large.
            What they have in common is that they need a result they can trust, quickly:
          </p>
          <ul>
            <li><strong>No hidden costs.</strong> Every core tool is free for everyday use — no paywall behind the download button.</li>
            <li><strong>No quality guesswork.</strong> Our compression logic protects visual quality while cutting file size.</li>
            <li><strong>Works everywhere.</strong> Desktop, tablet or mobile, in any modern browser, with no software install.</li>
            <li><strong>Straightforward by design.</strong> A clean interface with one job: get your image sorted and get out of your way.</li>
          </ul>

          <h2 id="our-values">Our values</h2>
          <p>
            We hold ourselves to a short list of principles when we design or ship anything on this site:
          </p>
          <ul>
            <li><strong>Respect your time.</strong> Every tool should work in three steps or fewer: upload, adjust, download.</li>
            <li><strong>Respect your files.</strong> Your photos belong to you. We process them and then let them go.</li>
            <li><strong>Be honest about limits.</strong> If a tool can't do something well, we'd rather say so than fake it — see our <a href="/disclaimer">Disclaimer</a> for specifics.</li>
            <li><strong>Keep it free where it matters.</strong> The tools people rely on for everyday tasks — forms, resumes, uploads — stay free.</li>
          </ul>

          <h2 id="looking-ahead">Looking ahead</h2>
          <p>
            We're actively expanding Compress Image with more format support, batch processing for people who need
            to handle dozens of photos at once, and clearer guidance baked directly into each tool so you never have
            to guess which setting to pick. Our <a href="/pages/blog.php">blog</a> is where we publish guides,
            format comparisons, and updates as new tools ship — it's a good place to check back if you want to see
            what's new before it's announced anywhere else.
          </p>

          <hr>

          <h2 id="get-in-touch">Get in touch</h2>
          <p>
            Have a question, found a bug, or want to suggest a tool we're missing? We read every message that
            comes in. Visit our <a href="/contact-us">Contact Us</a> page or email us directly at
            <a href="mailto:support@compressimage.in">support@compressimage.in</a> — we're glad to hear from you.
          </p>

          <ul class="related-links" aria-label="Related pages">
            <li><a href="/pages/all-tools.php">Explore all tools</a></li>
            <li><a href="/pages/blog.php">Read our blog</a></li>
            <li><a href="/privacy-policy">Privacy Policy</a></li>
            <li><a href="/terms-and-conditions">Terms &amp; Conditions</a></li>
          </ul>

        </article>
      </div>
    </section>

    <section class="section-pad" style="padding-top:0;">
      <div class="container">
        <div class="cta-box" data-reveal>
          <h2>Ready to shrink your first photo?</h2>
          <p>No signup, no watermark — just a smaller, sharper image in seconds.</p>
          <a href="/compress-image" class="btn btn-primary">Compress an image now</a>
        </div>
      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/header.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
