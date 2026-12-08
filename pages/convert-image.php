<?php
/**
 * Page: Convert Image
 * Browser-only tool that converts a JPG/PNG/WebP/GIF file to JPG, PNG or
 * WebP. Same self-contained pattern as pages/image-size-increaser.php:
 * upload-layout for the drop screen, then a workspace app that appears
 * once a file is selected.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Convert Image Online Free — JPG, PNG, WebP Converter — ' . SITE_NAME;
$page_description = 'Convert JPG, PNG, WebP and GIF images to the format you need in your browser. Free, private, no signup, no watermark.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/convert-image.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/convert-image.css'); ?>">
  <link rel="stylesheet" href="/assets/css/tool-article.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/tool-article.css'); ?>">
  <link rel="stylesheet" href="/assets/css/cta-banner.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/cta-banner.css'); ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <?php require __DIR__ . '/../components/header.php'; ?>

  <main id="main-content">
    <div id="convert-image-app">
      <?php
        $upload_tool_name = 'Convert Image';
        $upload_desc_html = 'Convert <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a>, <a href="javascript:void(0)">WebP</a> or <a href="javascript:void(0)">GIF</a> to the format you need.';
        $upload_desc_sub  = 'Switch your image between formats — free, private, in your browser.';
        $upload_accept    = '.jpg,.jpeg,.png,.webp,.gif';
        $upload_multiple  = false;
        $upload_cta       = 'Select image';
        require __DIR__ . '/../components/upload-layout.php';
      ?>

      <!-- WORKSPACE -->
      <div id="workspace-page">
        <div class="layout">
          <div class="main">
            <div class="main-title" id="file-name-label">Image settings</div>
            <div id="settings-slot-mobile"></div>

            <div class="preview-section">
              <div class="preview-title">Preview</div>
              <div class="preview-row">
                <div class="preview-card">
                  <div class="preview-img-wrap">
                    <div class="preview-placeholder" id="orig-placeholder"><i class="ti ti-photo" aria-hidden="true"></i><span>Original</span></div>
                    <img id="orig-img" style="display:none" alt="Original image">
                  </div>
                  <div class="preview-info">
                    <div class="preview-tag">Original</div>
                    <div class="preview-size original" id="orig-size">-</div>
                  </div>
                </div>
                <div class="preview-card">
                  <div class="preview-img-wrap">
                    <div class="preview-placeholder" id="out-placeholder"><i class="ti ti-photo-up" aria-hidden="true"></i><span>Converted</span></div>
                    <img id="out-img" style="display:none" alt="Converted output image">
                  </div>
                  <div class="preview-info">
                    <div class="preview-tag">Converted</div>
                    <div class="preview-size output" id="out-size">-</div>
                  </div>
                </div>
              </div>
              <div class="match-badge" id="match-badge"></div>
              <div class="stats-row" id="stats-row" style="display:none">
                <div class="stat-card"><div class="stat-val" style="color:#e8294f" id="st-orig">-</div><div class="stat-label">Original</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#28a745" id="st-out">-</div><div class="stat-label">Converted</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#f59e0b" id="st-inc">-</div><div class="stat-label">Change</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#8b5cf6" id="st-added">-</div><div class="stat-label">Difference</div></div>
              </div>
            </div>
            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Convert Image</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Pick your output format and quality. The tool converts your image right here in your browser.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing...</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Done! Image converted</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your image is ready.</p>
                <button class="btn-again" id="btn-again" type="button">Convert another image</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-main" disabled type="button">
                <span id="btn-label">Convert Image</span>
                <span class="btn-icon-wrap" id="btn-icon-wrap"><i class="ti ti-arrow-right" aria-hidden="true"></i></span>
              </button>
              <div class="privacy-note">
                <i class="ti ti-shield-lock" aria-hidden="true" style="vertical-align:-2px;margin-right:3px"></i>
                Files never leave your browser
              </div>
            </div>
          </div>
        </div>
      </div>

      <template id="settings-block-template">
        <div class="settings-block" id="settings-block">
          <div class="setting-card">
            <div class="setting-label">Output format</div>
            <div class="fmt-group">
              <button class="fmt-btn active" data-fmt="image/jpeg" data-ext="jpg" type="button">JPG</button>
              <button class="fmt-btn" data-fmt="image/png" data-ext="png" type="button">PNG</button>
              <button class="fmt-btn" data-fmt="image/webp" data-ext="webp" type="button">WebP</button>
              <button class="fmt-btn" data-fmt="image/avif" data-ext="avif" type="button">AVIF</button>
              <button class="fmt-btn" data-fmt="image/gif" data-ext="gif" type="button">GIF</button>
            </div>
            <p class="fmt-note" id="fmt-note" style="display:none">Some browsers can't encode this format yet — if yours can't, the file is saved as PNG instead.</p>
          </div>
          <div class="setting-card" id="quality-card">
            <div class="setting-label">Quality <span id="quality-value">90</span>%</div>
            <input type="range" class="quality-slider" id="quality-slider" min="10" max="100" value="90">
            <div class="quality-scale"><span>Smaller file</span><span>Best quality</span></div>
          </div>
          <div class="setting-card" id="bg-card">
            <div class="setting-label">Background</div>
            <div class="bg-group">
              <button class="bg-swatch active" data-bg="#ffffff" style="background:#ffffff" type="button" aria-label="White background"></button>
              <button class="bg-swatch" data-bg="#000000" style="background:#000000" type="button" aria-label="Black background"></button>
              <button class="bg-swatch" data-bg="#f3f4f6" style="background:#f3f4f6" type="button" aria-label="Light gray background"></button>
              <label class="bg-swatch bg-custom" for="bg-custom" aria-label="Custom background color">
                <input type="color" id="bg-custom" value="#ffffff">
              </label>
            </div>
            <p class="bg-hint">Fills transparent areas when converting a transparent PNG or WebP to JPG.</p>
          </div>
        </div>
      </template>

      <canvas id="work-canvas" style="display:none"></canvas>
    </div>

    <?php
      $features_eyebrow = 'Why use this tool';
      $features_heading = 'Built for quick, reliable conversions';
      $features_sub     = 'Everything you need to switch image formats, without the hassle.';
      $features_id      = 'features';
      $features = [
        [
          'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
          'title' => 'Fast Processing',
          'desc'  => 'Your image is converted to the new format in seconds, right as you click.',
        ],
        [
          'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Secure',
          'desc'  => 'Everything runs locally in your browser, so your image is never uploaded anywhere.',
        ],
        [
          'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Free',
          'desc'  => 'Convert as many images as you like — no signup, no subscription, no paywall.',
        ],
        [
          'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5M12 13v7" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
          'title' => 'No Watermark',
          'desc'  => 'Your converted image is clean — no logo, no branding, no watermark added.',
        ],
        [
          'icon'  => '<rect x="3" y="4" width="18" height="12" rx="2" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M8 20h8M12 16v4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round"/><rect x="15.5" y="8.5" width="3.5" height="5.5" rx="1" fill="#0F766E"/>',
          'title' => 'Works on Mobile/Desktop',
          'desc'  => 'Use it on your phone, tablet or computer — any modern browser works.',
        ],
      ];
      require __DIR__ . '/../components/tool-features.php';
    ?>

    <?php
      $howto_eyebrow = 'Get it done in seconds';
      $howto_heading = 'How to use Convert Image';
      $howto_id      = 'how-to-use';
      $howto_steps = [
        ['title' => 'Upload your image',        'desc' => 'Drag and drop or choose a JPG, PNG, WebP or GIF file from your device.'],
        ['title' => 'Pick the output format',   'desc' => 'Choose JPG, PNG or WebP and set the quality that suits your needs.'],
        ['title' => 'Click Convert Image',      'desc' => 'Hit the button and the tool converts your file instantly in your browser.'],
        ['title' => 'Download the new file',    'desc' => 'Save the converted image straight to your device — ready to use anywhere.'],
      ];
      require __DIR__ . '/../components/tool-how-to.php';
    ?>

    <?php
      $article_eyebrow = 'Learn more';
      $article_heading = 'Convert Image: the complete guide';
      $article_id      = 'article';
      $article_intro   = 'Not every website, app or printer accepts every image format. A photo saved as WebP might not upload to an older form, and a PNG full of transparency might turn out huge when all you need is a small JPG thumbnail. Convert Image was built to switch a picture between formats in seconds, without installing any software or sending the file anywhere.';
      $article_svg_alt = 'Convert Image';
      $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="An image file being converted from one format to another">
  <rect x="18" y="40" width="60" height="76" rx="8" fill="#fff" stroke="#0F766E" stroke-width="1.8"/>
  <path d="M60 40v16a4 4 0 0 0 4 4h14" fill="none" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round"/>
  <circle cx="38" cy="76" r="7" fill="none" stroke="#0F766E" stroke-width="1.6"/>
  <path d="M26 100l12-12 10 9 14-16 10 19" fill="none" stroke="#77C8BE" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/>
  <text x="48" y="130" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="12" font-weight="800" fill="#6B7280">.PNG</text>
  <path d="M90 78h30M112 70l10 8-10 8" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="142" y="40" width="60" height="76" rx="8" fill="#fff" stroke="#0F766E" stroke-width="2"/>
  <path d="M184 40v16a4 4 0 0 0 4 4h14" fill="none" stroke="#0F766E" stroke-width="2" stroke-linejoin="round"/>
  <circle cx="162" cy="76" r="7" fill="none" stroke="#0F766E" stroke-width="1.8"/>
  <path d="M150 100l12-12 10 9 14-16 10 19" fill="none" stroke="#77C8BE" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
  <circle cx="196" cy="46" r="11" fill="#059669"/>
  <path d="M191 46h10M196 41v10" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
  <text x="172" y="130" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="12" font-weight="800" fill="#111827">.JPG</text>
</svg>
SVG;
      $article_sections = [
        [
          'heading' => 'What is Convert Image?',
          'body'    => [
            'Convert Image is a browser-based tool that switches a JPG, PNG, WebP or GIF file into JPG, PNG or WebP format, so it opens and works wherever the original file did not. Instead of shrinking or padding a file, it re-encodes the picture in a new container format while keeping the visual content the same.',
            'Because everything runs inside your own browser using the HTML5 Canvas API, no file is ever uploaded to a server. You choose a file, pick an output format and quality, and the whole process happens on your own device — there is no queue, no waiting on a remote server, and no risk of your image sitting on someone else\'s storage.',
            'Under the hood, the tool draws your picture onto an in-memory canvas at full resolution and then re-encodes that canvas into the format you chose. For formats without transparency, like JPG, a background color is used to flatten any see-through areas so the result still looks correct.',
          ],
        ],
        [
          'heading' => 'When should you use it?',
          'body'    => 'Converting between formats solves a handful of everyday annoyances that come up whenever a file needs to move between different tools, sites or devices.',
          'list'    => [
            'A website or upload form only accepts JPG or PNG, but your photo was saved as WebP.',
            'A screenshot or graphic saved as PNG is far larger than it needs to be for a photo-heavy use case.',
            'You need a flat, opaque background behind a logo or icon that currently has transparency.',
            'A printer, older app or client requires a specific, more universally supported format.',
            'You want a smaller WebP copy of a photo to use on a web page or in an email.',
          ],
        ],
        [
          'heading' => 'The benefits',
          'body'    => 'Desktop photo editors can convert formats too, but they usually mean opening a full application, exporting through several menus, and hoping the settings you picked did not quietly change the quality. A dedicated online tool keeps things far simpler:',
          'list'    => [
            'Switch between JPG, PNG and WebP in a couple of clicks, no software to install.',
            'Fine-tune quality directly with a single slider instead of digging through export dialogs.',
            'Choose a background color so transparent images still look right once flattened to JPG.',
            'Nothing leaves your device, so private photos and documents stay private throughout.',
            'Completely free, with no watermark added to your output file.',
          ],
        ],
        [
          'heading' => 'Supported formats',
          'body'    => 'Convert Image accepts JPG, PNG, WebP and GIF files as input, and lets you export the result as JPEG, PNG, WebP, AVIF or GIF. JPG remains the safest default for photographs and for forms that do not specify a format, since it is supported almost everywhere. PNG is the better choice when you need to keep transparency or crisp edges on graphics, logos and screenshots. WebP is a good middle ground for the web, often producing a smaller file than JPG or PNG at a similar visual quality. AVIF can shrink photos even further, though encoding it depends on your browser supporting it. GIF output is best for simple, flat-color graphics; if your browser cannot encode GIF directly, the tool automatically falls back to PNG so you still get a usable file.',
        ],
        [
          'heading' => 'Common mistakes to avoid',
          'body'    => 'A little care goes a long way when converting between formats:',
          'list'    => [
            'Converting a transparent PNG or WebP to JPG without checking the background color first — JPG has no transparency, so see-through areas get filled in.',
            'Setting quality too low for a format like JPG or WebP, which can introduce visible blur or blocky artifacts on detailed photos.',
            'Forgetting that PNG is lossless, so the quality slider has no visible effect on a PNG output.',
            'Re-converting the same file back and forth between lossy formats, which can slowly reduce image quality with each pass.',
          ],
        ],
        [
          'heading' => 'Tips for best results',
          'body'    => 'A few small habits make the whole process smoother:',
          'list'    => [
            'Pick JPG for photographs you want to keep small, and PNG for graphics, text or anything that needs transparency.',
            'When converting to JPG from a transparent image, choose a background color that matches where the image will be used.',
            'Start around 85–95% quality for JPG or WebP — it is usually indistinguishable from the original but noticeably smaller.',
            'Keep a copy of your original file in case you want to convert it again with different settings later.',
            'If a destination site does not say which format it wants, JPG is the most broadly compatible choice.',
          ],
        ],
      ];
      require __DIR__ . '/../components/tool-article.php';
    ?>

    <?php
      $faq_eyebrow = 'Still curious?';
      $faq_heading = 'Frequently asked questions';
      $faq_id      = 'faq';
      $tool_faqs = [
        ['q' => 'Is Convert Image really free to use?', 'a' => 'Yes. The tool is completely free, with no signup, no watermark and no limit on how many images you convert.'],
        ['q' => 'Are my images kept private and secure?', 'a' => 'Yes. Your image is processed entirely inside your own browser using JavaScript — it is never uploaded to any server, so it stays on your device the whole time.'],
        ['q' => 'What image formats can I upload?', 'a' => 'You can upload JPG, PNG, WebP or GIF files.'],
        ['q' => 'What formats can I convert to?', 'a' => 'You can export the result as JPEG, PNG, WebP, AVIF or GIF. AVIF support depends on your browser, and if a browser can\'t encode AVIF or GIF it will automatically save as PNG instead.'],
        ['q' => 'Does this tool work on mobile devices?', 'a' => 'Yes. It works on any modern browser on Android, iPhone, tablet or desktop — no app installation required.'],
        ['q' => 'Will converting my image reduce its quality?', 'a' => 'Converting to a lossless format like PNG keeps quality identical. Converting to JPG or WebP uses the quality slider you set, so higher values keep more detail.'],
        ['q' => 'What happens to transparency when I convert to JPG?', 'a' => 'JPG does not support transparency, so any see-through areas are filled with the background color you choose before conversion.'],
        ['q' => 'Does the output image have a watermark?', 'a' => 'No. Your downloaded file has no watermark, logo or branding added to it.'],
        ['q' => 'Do I need to install any software or app?', 'a' => 'No installation is needed. Convert Image runs directly in your web browser.'],
        ['q' => 'Which format should I choose, JPG, PNG or WebP?', 'a' => 'JPG is best for photos and maximum compatibility, PNG is best when you need transparency or sharp graphics, and WebP is a good balance of small size and quality for the web.'],
        ['q' => 'Can I convert an animated GIF?', 'a' => 'You can upload a GIF, but the converted output captures a single still frame rather than preserving the animation.'],
        ['q' => 'Do you store or view my uploaded images?', 'a' => 'No. Since processing happens locally in your browser, we never receive, view or store your images on any server.'],
      ];
      require __DIR__ . '/../components/tool-faq.php';
    ?>

    <?php
      $related_eyebrow = 'Keep going';
      $related_heading = 'Related tools';
      $related_sub     = 'More free image tools that pair well with Convert Image.';
      $related_id      = 'related-tools';
      $related_tools = [
        ['name' => 'Compress Image',        'desc' => 'Shrink an image down to an exact target size.',     'icon' => 'compress',              'href' => '/compress-image'],
        ['name' => 'Resize Image',          'desc' => 'Change dimensions without losing quality.',          'icon' => 'organize',               'href' => '/resize-image'],
        ['name' => 'Crop Image',            'desc' => 'Trim an image down to exactly what you need.',       'icon' => 'split',                  'href' => '/crop-image'],
        ['name' => 'Rotate Image',          'desc' => 'Fix sideways or upside-down photos.',                 'icon' => 'rotate',                 'href' => '/rotate-image'],
        ['name' => 'Image Size Increaser',  'desc' => 'Pad a file up to an exact KB or MB target.',          'icon' => 'image-size-increaser',   'href' => '/image-size-increaser'],
      ];
      require __DIR__ . '/../components/tool-related.php';
    ?>

    <?php
      $cta_heading = 'Try our other free image tools.';
      $cta_text    = 'Compress, resize, crop, rotate and convert — all in your browser, all free.';
      $cta_href    = '/all-tools';
      $cta_label   = 'Explore all tools';
      require __DIR__ . '/../components/cta-banner.php';
    ?>
  </main>

  <?php require __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/header.js" defer></script>
  <script src="/assets/js/upload-layout.js" defer></script>
  <script src="/assets/js/convert-image.js" defer></script>
  <script src="/assets/js/faq.js" defer></script>
  <script src="/assets/js/popular-tools.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
