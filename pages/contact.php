<?php
/**
 * Page: Contact Us
 * Support email, contact form (mailto-based, no backend required) and FAQs.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Contact Us — Get Help & Support | ' . SITE_NAME;
$page_description = 'Contact the Compress Image support team for help with image compression, bug reports, feature requests or business enquiries. Email support@compressimage.in.';

$page_hero_eyebrow = 'We\'d love to hear from you';
$page_hero_title   = 'Contact Us';
$page_hero_sub     = 'Questions, bug reports, feature ideas or partnership enquiries — send them over and our team will get back to you.';
$page_hero_crumb   = 'Contact Us';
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
      <div class="container">

        <div class="contact-grid">
          <div class="card contact-card" data-reveal>
            <span class="contact-card__icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4V6Z" stroke="#0F766E" stroke-width="1.6"/><path d="M4 7l8 6 8-6" stroke="#0F766E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <h3>Email support</h3>
            <p>The fastest way to reach us. We typically reply within 24–48 hours on business days.</p>
            <a class="btn btn-secondary btn-sm" href="mailto:support@compressimage.in">support@compressimage.in</a>
          </div>

          <div class="card contact-card" data-reveal>
            <span class="contact-card__icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9Z" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/></svg>
            </span>
            <h3>Feedback &amp; feature requests</h3>
            <p>Tell us which tool you wish existed, or how we can make an existing one better. We read everything.</p>
            <a class="btn btn-secondary btn-sm" href="mailto:support@compressimage.in?subject=Feature%20request">Suggest a feature</a>
          </div>

          <div class="card contact-card" data-reveal>
            <span class="contact-card__icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 9v4M12 17h.01" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round"/><path d="M10.3 4.4 2.7 18a1.7 1.7 0 0 0 1.5 2.5h15.6a1.7 1.7 0 0 0 1.5-2.5L13.7 4.4a1.7 1.7 0 0 0-3.4 0Z" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/></svg>
            </span>
            <h3>Report a bug</h3>
            <p>Something not working as expected? Let us know the tool, browser and what happened, and we'll dig in.</p>
            <a class="btn btn-secondary btn-sm" href="mailto:support@compressimage.in?subject=Bug%20report">Report an issue</a>
          </div>
        </div>

        <div class="contact-layout">
          <div class="contact-form" data-reveal>
            <h2>Send us a message</h2>
            <p>Fill in the form below — it opens a pre-filled email in your default mail app addressed to <strong>support@compressimage.in</strong>, so nothing gets lost and you keep a copy in your Sent folder.</p>

            <form id="contact-form" novalidate>
              <div class="form-row">
                <label for="cf-name">Full name</label>
                <input type="text" id="cf-name" name="name" placeholder="Your name" required>
              </div>
              <div class="form-row">
                <label for="cf-email">Email address</label>
                <input type="email" id="cf-email" name="email" placeholder="you@example.com" required>
              </div>
              <div class="form-row">
                <label for="cf-topic">Topic</label>
                <select id="cf-topic" name="topic">
                  <option value="General question">General question</option>
                  <option value="Bug report">Bug report</option>
                  <option value="Feature request">Feature request</option>
                  <option value="Business / partnership">Business / partnership</option>
                  <option value="Privacy or data request">Privacy or data request</option>
                </select>
              </div>
              <div class="form-row">
                <label for="cf-message">Message</label>
                <textarea id="cf-message" name="message" placeholder="How can we help?" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Open email to send</button>
              <p class="form-status" id="cf-status" role="status"></p>
              <p class="form-note">This form does not store any data on our servers — it simply prepares an email in your own mail app for you to send to <a href="mailto:support@compressimage.in">support@compressimage.in</a>.</p>
            </form>
          </div>

          <aside class="contact-side">
            <div class="card" data-reveal>
              <h3>Prefer to email directly?</h3>
              <p style="color:var(--color-text-secondary); font-size: var(--fs-small); margin-bottom: var(--space-4);">
                Skip the form and write to us any time at:
              </p>
              <a class="contact-email-btn" href="mailto:support@compressimage.in">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16v12H4V6Z" stroke="#0F766E" stroke-width="1.6"/><path d="M4 7l8 6 8-6" stroke="#0F766E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                support@compressimage.in
              </a>
            </div>

            <div class="card" data-reveal>
              <h3>Before you write in</h3>
              <p style="color:var(--color-text-secondary); font-size: var(--fs-small); margin-bottom: var(--space-3);">
                Many questions are already answered in our guides:
              </p>
              <ul>
                <li><a href="/#faq">Frequently asked questions</a></li>
                <li><a href="/pages/blog.php">How-to guides on our blog</a></li>
                <li><a href="/privacy-policy">How we handle your images</a></li>
                <li><a href="/terms-and-conditions">Terms of using our tools</a></li>
              </ul>
            </div>
          </aside>
        </div>

        <article class="prose" data-reveal style="margin-top: var(--space-9);">
          <h2 id="response-times">Response times</h2>
          <p>
            Our support team is small but responsive. General questions and bug reports are usually answered
            within 24–48 hours on business days. Business, press and partnership enquiries may take a little
            longer as they're routed to the right person. If your request is urgent — for example, a privacy or
            data-removal request — please say so clearly in your subject line so we can prioritise it.
          </p>
          <p>
            We don't use ticketing software that buries your message in a queue behind a bot — every email to
            <a href="mailto:support@compressimage.in">support@compressimage.in</a> is read by an actual person on
            our team. If you've written in before about the same issue, feel free to reply to that same email
            thread rather than starting a new one; it helps us keep the full context in one place and get back to
            you faster.
          </p>

          <h2 id="our-commitment">Our commitment when you write to us</h2>
          <p>
            We take every message seriously, whether it's a one-line bug report or a detailed partnership
            proposal. When you contact <?php echo SITE_NAME; ?>, here's what you can expect from us:
          </p>
          <ul>
            <li>A human reply, not an automated canned response, within our stated response window.</li>
            <li>Your message and any details you share are used only to respond to your enquiry — never sold or shared for marketing, consistent with our <a href="/privacy-policy">Privacy Policy</a>.</li>
            <li>If we can't solve your problem immediately, we'll tell you honestly what we're doing about it and roughly when to expect an update.</li>
            <li>If you report a genuine bug, we'll let you know once it's fixed rather than leaving you wondering.</li>
          </ul>

          <h2 id="what-to-include">What to include in a bug report</h2>
          <p>
            To help us fix problems quickly, please include as much of the following as you can when you
            <a href="mailto:support@compressimage.in?subject=Bug%20report">email us about a bug</a>:
          </p>
          <ul>
            <li>Which tool you were using (for example, <a href="/compress-image">Compress Image</a> or <a href="/resize-image">Resize Image</a>).</li>
            <li>Your browser and device (for example, Chrome on Windows, Safari on iPhone).</li>
            <li>The file format and approximate size of the image you uploaded.</li>
            <li>What you expected to happen, and what happened instead.</li>
          </ul>

          <h2 id="community">Follow along &amp; stay updated</h2>
          <p>
            Beyond direct support, the easiest way to keep up with new tools, format updates and tips is to check
            back on our <a href="/pages/blog.php">blog</a> every so often, or bookmark our
            <a href="/pages/all-tools.php">all tools</a> page. We announce new releases there before anywhere
            else, and many of the questions we get by email are already answered in a recent post. If you're
            searching for a specific how-to — say, how to hit an exact KB target when compressing, or which
            format to pick between JPG, PNG and WebP — it's worth a quick search there first.
          </p>

          <h2 id="other-ways">Other ways to reach us</h2>
          <p>
            You can also find us on social media, linked in the footer of every page, for announcements and
            quick updates. For anything related to how your data and images are handled, our
            <a href="/privacy-policy">Privacy Policy</a> and <a href="/disclaimer">Disclaimer</a> pages have the
            full details, and cover most data-related questions before you even need to ask.
          </p>

          <h2 id="business-enquiries">Business, press &amp; partnership enquiries</h2>
          <p>
            If you represent a business, publication, or organisation and want to talk about integrations, bulk
            licensing, sponsorships, or a press mention, please email
            <a href="mailto:support@compressimage.in?subject=Business%20enquiry">support@compressimage.in</a>
            with "Business enquiry" in the subject line. Include a short description of your organisation, what
            you're looking to do, and the best way to reach you back — this helps us route your message to the
            right person the first time, instead of going back and forth over email.
          </p>

          <h2 id="careers">Careers &amp; collaboration</h2>
          <p>
            We occasionally work with freelance writers, translators and developers who care about building
            fast, honest, privacy-respecting tools. If that sounds like you, send a short introduction and a link
            to relevant work to <a href="mailto:support@compressimage.in?subject=Careers">support@compressimage.in</a>.
            We keep a small team on purpose, so we can't promise a role for every enquiry, but we do read and
            reply to every message.
          </p>

          <h2 id="languages-hours">Languages &amp; support hours</h2>
          <p>
            Our support team primarily replies in English, though we're often able to help in a handful of other
            languages depending on who's available — feel free to write to us in your preferred language and
            we'll do our best. We monitor <a href="mailto:support@compressimage.in">support@compressimage.in</a>
            during standard business hours on weekdays; messages sent over the weekend or on public holidays are
            picked up on the next working day.
          </p>

          <?php
            $contact_faqs = [
              [
                'q' => 'Do I need an account to use the tools?',
                'a' => 'No. Every core tool on ' . SITE_NAME . ' works without signing up — see our About Us page for more on how the site works.',
              ],
              [
                'q' => 'Is my photo stored after I use a tool?',
                'a' => 'No, uploaded files are processed and then automatically deleted — details are in our Privacy Policy.',
              ],
              [
                'q' => 'Can I request a new tool or format?',
                'a' => "Yes — that's exactly what our feature-request channel above is for. We prioritise requests we hear about often.",
              ],
              [
                'q' => 'Something looks broken on mobile — who do I tell?',
                'a' => 'Please use the "Report a bug" option above and mention your device and browser so we can reproduce the issue quickly.',
              ],
            ];
          ?>
          <h2 id="contact-faq">Quick answers before you write in</h2>
          <p><strong>Do I need an account to use the tools?</strong> No. Every core tool on <?php echo SITE_NAME; ?> works without signing up — see our <a href="/about-us">About Us</a> page for more on how the site works.</p>
          <p><strong>Is my photo stored after I use a tool?</strong> No, uploaded files are processed and then automatically deleted — details are in our <a href="/privacy-policy">Privacy Policy</a>.</p>
          <p><strong>Can I request a new tool or format?</strong> Yes — that's exactly what our feature-request channel above is for. We prioritise requests we hear about often.</p>
          <p><strong>Something looks broken on mobile — who do I tell?</strong> Please use the "Report a bug" option above and mention your device and browser so we can reproduce the issue quickly.</p>

          <script type="application/ld+json">
          {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
              <?php foreach ($contact_faqs as $i => $item): ?>
              {
                "@type": "Question",
                "name": <?php echo json_encode($item['q']); ?>,
                "acceptedAnswer": {
                  "@type": "Answer",
                  "text": <?php echo json_encode($item['a']); ?>
                }
              }<?php echo $i < count($contact_faqs) - 1 ? ',' : ''; ?>
              <?php endforeach; ?>
            ]
          }
          </script>
        </article>

      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/header.js" defer></script>
  <script src="/assets/js/main.js" defer></script>
  <script>
    (function () {
      var form = document.getElementById('contact-form');
      var status = document.getElementById('cf-status');
      if (!form) return;

      form.addEventListener('submit', function (e) {
        e.preventDefault();

        var name = document.getElementById('cf-name').value.trim();
        var email = document.getElementById('cf-email').value.trim();
        var topic = document.getElementById('cf-topic').value;
        var message = document.getElementById('cf-message').value.trim();

        if (!name || !email || !message) {
          status.textContent = 'Please fill in your name, email and message before sending.';
          status.classList.add('is-visible');
          return;
        }

        var subject = encodeURIComponent('[' + topic + '] Message from ' + name);
        var body = encodeURIComponent(
          message + '\n\n---\nName: ' + name + '\nEmail: ' + email + '\nTopic: ' + topic
        );

        window.location.href = 'mailto:support@compressimage.in?subject=' + subject + '&body=' + body;

        status.textContent = 'Opening your email app with the message pre-filled — just hit send.';
        status.classList.add('is-visible');
      });
    })();
  </script>

</body>
</html>
