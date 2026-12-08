<?php
/**
 * Page: Resize Image to KB
 * Exact width × height + maximum file size (KB) → JPG, 100% in the browser.
 * Re-uses the Resize Image workspace design (same #resize-image-app styles
 * from resize-image.css) plus a few extras in resize-image-to-kb.css.
 * Drop screen = shared upload-layout component, like every other tool.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Resize Image to KB Online Free — Exact Pixels & Size — ' . SITE_NAME;
$page_description = 'Resize an image to exact width and height in pixels and compress it under a maximum size in KB (for example 200×220 px under 35 KB). Free, private, runs in your browser.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/resize-image.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/resize-image.css'); ?>">
  <link rel="stylesheet" href="/assets/css/resize-image-to-kb.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/resize-image-to-kb.css'); ?>">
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
    <!-- id is shared with Resize Image so the existing workspace styles apply; this tool has its own JS file -->
    <div id="resize-image-app">

      <noscript>
        <div class="upload-layout__empty-state">
          <div class="hero-icon"><i class="ti ti-alert-triangle" aria-hidden="true"></i></div>
          <h1>JavaScript required</h1>
          <p>Resize Image to KB runs entirely in your browser, so please enable JavaScript to use this tool.</p>
        </div>
      </noscript>

      <?php
        $upload_tool_name = 'Resize Image to KB';
        $upload_desc_html = 'Resize <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a> or <a href="javascript:void(0)">WebP</a> to exact pixels and a maximum file size.';
        $upload_desc_sub  = 'Set width, height and a KB limit — you get a JPG, free and private, right in your browser.';
        $upload_accept    = '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp';
        $upload_multiple  = false;
        $upload_cta       = 'Select image';
        $upload_hint      = 'or drop an image here';
        require __DIR__ . '/../components/upload-layout.php';
      ?>

      <!-- WORKSPACE -->
      <div id="workspace-page">
        <div class="layout">
          <div class="main">
            <div class="main-title" id="file-name-label">Image settings</div>
            <div id="settings-slot-mobile"></div>

            <div class="preview-section">
              <div class="preview-head-row">
                <div class="preview-title">Preview</div>
                <div class="zoom-controls" id="zoom-controls">
                  <button data-zoom="fit" class="active" type="button">Fit</button>
                  <button data-zoom="100" type="button">100%</button>
                </div>
              </div>

              <div class="compare-wrap" id="compare-wrap">
                <div class="empty-preview" id="empty-preview">
                  <i class="ti ti-photo" aria-hidden="true"></i>
                  Upload an image to see the before / after preview
                </div>
                <div class="layer before-layer" id="before-layer"></div>
                <div class="layer after-layer" id="after-layer"></div>
                <span class="compare-tag tag-before" id="tag-before">Before</span>
                <span class="compare-tag tag-after" id="tag-after">After</span>
                <div class="compare-handle" id="compare-handle">
                  <div class="knob"><i class="ti ti-arrows-horizontal" aria-hidden="true"></i></div>
                </div>
              </div>

              <div class="size-est" id="size-est" style="display:none;">
                <div class="size-card"><div class="lbl">Output size</div><div class="val" id="est-dims">—</div></div>
                <div class="size-card"><div class="lbl">File size</div><div class="val" id="est-file">—</div></div>
                <div class="size-card reduction"><div class="lbl">Change</div><div class="val" id="est-reduction">—</div></div>
              </div>
            </div>

            <div class="rk-status" id="fail-box" role="alert"></div>
            <div class="error-msg" id="error-msg" role="alert"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Resize Image to KB</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Enter the exact pixel size and the maximum KB. The tool finds the best JPG quality that fits under your limit. Everything runs locally — your image is never uploaded.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing…</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Done! Image resized</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your image is ready.</p>
                <button class="btn-again" id="btn-again" type="button">Resize another image</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-main" disabled type="button">
                <span id="btn-label">Resize &amp; Compress</span>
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

      <!-- SETTINGS TEMPLATE: cloned into desktop sidebar or mobile slot by resize-image-to-kb.js -->
      <template id="settings-block-template">
        <div class="settings-block" id="settings-block">

          <div class="setting-card">
            <div class="setting-label">Exact size (pixels)</div>
            <div class="field-row">
              <div class="field">
                <label for="width-input">Width (px)</label>
                <input type="number" id="width-input" min="1" step="1" inputmode="numeric" placeholder="200">
              </div>
              <div class="field">
                <label for="height-input">Height (px)</label>
                <input type="number" id="height-input" min="1" step="1" inputmode="numeric" placeholder="220">
              </div>
              <button class="lock-btn" id="lock-btn" type="button" title="Keep aspect ratio" aria-pressed="false" aria-label="Keep aspect ratio">
                <i class="ti ti-lock" aria-hidden="true"></i>
              </button>
            </div>
            <label class="check-row" for="lock-check">
              <input type="checkbox" id="lock-check">
              Keep aspect ratio
            </label>
            <p class="rk-warn" id="stretch-warn" role="status">This size has a different ratio from your original, so the image will look stretched. It is resized to exactly your width and height and never cropped.</p>
          </div>

          <div class="setting-card">
            <div class="setting-label">Maximum file size</div>
            <div class="field-row">
              <div class="field">
                <label for="kb-input">Size limit</label>
                <input type="number" id="kb-input" min="1" step="any" inputmode="decimal" placeholder="35" value="35">
              </div>
              <span class="rk-unit">KB</span>
            </div>
            <div class="chip-row">
              <button class="chip" data-kb="20" type="button">20</button>
              <button class="chip" data-kb="30" type="button">30</button>
              <button class="chip active" data-kb="35" type="button">35</button>
              <button class="chip" data-kb="50" type="button">50</button>
              <button class="chip" data-kb="100" type="button">100</button>
            </div>
            <p class="rk-help">The result will be at or under this size. 1 KB = 1024 bytes.</p>
          </div>

          <div class="setting-card">
            <div class="setting-label">Output format</div>
            <div class="fmt-group">
              <span class="fmt-btn active rk-fixed" aria-disabled="true">JPG</span>
            </div>
            <p class="rk-help">PNG and WebP images are converted to JPG so the file size can be controlled.</p>
          </div>

          <div class="setting-card">
            <div class="setting-label">Background</div>
            <div class="color-swatches">
              <button class="swatch active" data-bg="#FFFFFF" style="background:#fff;" type="button" title="White" aria-label="White background"></button>
              <button class="swatch" data-bg="#000000" style="background:#000;" type="button" title="Black" aria-label="Black background"></button>
              <button class="swatch" data-bg="#9AA5B4" style="background:#9AA5B4;" type="button" title="Gray" aria-label="Gray background"></button>
              <button class="swatch" data-bg="#e8294f" style="background:#e8294f;" type="button" title="Red" aria-label="Red background"></button>
              <input type="color" class="swatch-picker" id="bg-picker" value="#0F766E" title="Custom color" aria-label="Custom background color">
            </div>
            <p class="rk-help">JPG has no transparency, so transparent areas of PNG/WebP images are filled with this color.</p>
          </div>

        </div>
      </template>

    </div>

  <?php
    $features_eyebrow = 'Why use this tool';
    $features_heading = 'Exact pixels, under your KB limit';
    $features_sub     = 'Built for forms, portals and uploads that ask for a specific image size and file size.';
    $features_id      = 'features';
    $features = [
      [
        'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
        'title' => 'Exact Width &amp; Height',
        'desc'  => 'Your output is exactly the pixel size you enter. The tool never silently changes your dimensions to hit a file size.',
      ],
      [
        'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
        'title' => 'Maximum KB Limit',
        'desc'  => 'Set 20, 35, 50, 100 KB or any value. The tool finds the highest JPG quality that stays within your limit.',
      ],
      [
        'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'title' => 'Private by Design',
        'desc'  => 'Resizing and compression happen inside your browser. Your photo is never uploaded to a server.',
      ],
      [
        'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'title' => 'Verified Result',
        'desc'  => 'The download unlocks only after the real file size and pixel dimensions of the final JPG have been checked.',
      ],
    ];
    require __DIR__ . '/../components/tool-features.php';
  ?>

  <?php
    $howto_eyebrow = 'Get it done in seconds';
    $howto_heading = 'How to use Resize Image to KB';
    $howto_id      = 'how-to-use';
    $howto_steps = [
      ['title' => 'Upload your image',      'desc' => 'Drag and drop or choose a JPG, PNG or WebP image.'],
      ['title' => 'Enter width and height', 'desc' => 'Type the exact pixel size you need, for example 200 × 220. Turn on the aspect-ratio lock to keep proportions.'],
      ['title' => 'Set the maximum KB',     'desc' => 'Enter a limit such as 35 KB, or tap a preset, then press Resize &amp; Compress.'],
      ['title' => 'Download your JPG',      'desc' => 'Compare before and after, check the final size, and download the JPG.'],
    ];
    require __DIR__ . '/../components/tool-how-to.php';
  ?>

  <?php
    $article_eyebrow = 'Learn more';
    $article_heading = 'Resize Image to KB: the complete guide';
    $article_id      = 'article';
    $article_intro   = 'Many online forms, exam portals and job sites ask for a photo with an exact pixel size and a maximum file size, such as 200 × 220 px under 35 KB. This tool does both in one step, entirely inside your browser, and tells you honestly when a combination is not possible.';
    $article_svg_alt = 'A large photo resized to exact pixels and a small KB limit';
    $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="A large image being resized to an exact pixel size under a KB limit">
  <rect x="10" y="20" width="100" height="90" rx="8" fill="#fff" stroke="#0F766E" stroke-width="2"/>
  <circle cx="34" cy="60" r="9" fill="none" stroke="#0F766E" stroke-width="1.8"/>
  <path d="M20 92l16-16 12 11 18-20 14 25" fill="none" stroke="#77C8BE" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
  <text x="60" y="128" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="700" fill="#6B7280">3 MB</text>
  <path d="M120 65h28M138 57l10 8-10 8" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="160" y="45" width="46" height="40" rx="6" fill="#fff" stroke="#0F766E" stroke-width="2"/>
  <circle cx="172" cy="63" r="4" fill="none" stroke="#0F766E" stroke-width="1.4"/>
  <path d="M164 78l7-7 6 5 8-9 6 11" fill="none" stroke="#77C8BE" stroke-width="1.4" stroke-linejoin="round" stroke-linecap="round"/>
  <text x="183" y="100" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="800" fill="#111827">200 × 220</text>
  <text x="183" y="114" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="800" fill="#059669">≤ 35 KB</text>
</svg>
SVG;
    $article_sections = [
      [
        'heading' => 'Pixels and KB are two different limits',
        'body'    => 'Pixel dimensions describe how wide and tall an image is. File size, measured in KB, describes how much storage the saved file takes. A portal can ask for both at once. This tool first resizes the image to your exact width and height, then lowers the JPG quality step by step until the file fits under your KB limit.',
      ],
      [
        'heading' => 'How the maximum size works',
        'body'    => 'The size you enter is a ceiling, not an exact target. With a 35 KB limit, a 34 KB or 32 KB result is fine and a 36 KB result is not. The tool measures the real size of the final file, using 1 KB = 1024 bytes, and unlocks the download only if it is within the limit.',
      ],
      [
        'heading' => 'When a size limit cannot be met',
        'body'    => 'JPG file size depends on the picture and the number of pixels. A detailed image at large dimensions may stay above a very small limit even at the lowest quality. In that case the tool tells you the smallest size it could reach instead of quietly changing your dimensions. Raise the KB limit or reduce the width and height and try again.',
        'list'    => [
          'Raise the maximum size a little, for example from 20 KB to 35 KB.',
          'Use smaller pixel dimensions if the portal allows it.',
          'Try a simpler photo with a plain background; these compress much better.',
        ],
      ],
      [
        'heading' => 'Why the result is always a JPG',
        'body'    => 'JPG lets quality be tuned to hit a file size, which PNG cannot do in the same way. PNG and WebP images are converted to JPG, and transparent areas are filled with the background color you choose so they never turn unexpectedly black.',
      ],
    ];
    require __DIR__ . '/../components/tool-article.php';
  ?>

  <?php
    $faq_eyebrow = 'Still curious?';
    $faq_heading = 'Frequently asked questions';
    $faq_id      = 'faq';
    $tool_faqs = [
      ['q' => 'Is this Resize Image to KB tool free?', 'a' => 'Yes. There are no hidden fees, watermarks or account requirements.'],
      ['q' => 'Is my image uploaded to a server?', 'a' => 'No. Decoding, resizing, compression and download all happen locally in your browser.'],
      ['q' => 'What does the maximum KB limit mean?', 'a' => 'The output file will be at or under the size you enter. For a 35 KB limit, 32 KB or 34 KB is fine, but 36 KB is not. 1 KB is counted as 1024 bytes.'],
      ['q' => 'Will the image have exactly the width and height I enter?', 'a' => 'Yes. The output is resized to exactly your pixel dimensions. If the ratio differs from the original, the image will look stretched; it is never cropped.'],
      ['q' => 'Why can\'t my image reach the KB limit?', 'a' => 'JPG size depends on the picture and its pixel count. Some detailed images stay above a very small limit even at the lowest quality. Raise the limit or reduce the dimensions and try again.'],
      ['q' => 'Why is the output always JPG?', 'a' => 'JPG quality can be tuned to fit a file size. PNG and WebP images are converted, and transparent areas are filled with the background color you pick.'],
      ['q' => 'Which formats can I upload?', 'a' => 'JPG, PNG and WebP.'],
      ['q' => 'Does this tool work on mobile phones?', 'a' => 'Yes. It works in modern mobile browsers, and you can pick photos straight from your phone gallery.'],
    ];
    require __DIR__ . '/../components/tool-faq.php';
  ?>

  <?php
    $related_eyebrow = 'Keep going';
    $related_heading = 'Related tools';
    $related_sub     = 'More free image tools that pair well with Resize Image to KB.';
    $related_id      = 'related-tools';
    $related_tools = [
      ['name' => 'Resize Image',         'desc' => 'Change dimensions without losing quality.',        'icon' => 'organize',               'href' => '/resize-image'],
      ['name' => 'Compress Image',       'desc' => 'Shrink an image down to an exact target size.',    'icon' => 'compress',               'href' => '/compress-image'],
      ['name' => 'Image Size Increaser', 'desc' => 'Pad a file up to an exact KB or MB size.',         'icon' => 'image-size-increaser',   'href' => '/image-size-increaser'],
      ['name' => 'Crop Image',           'desc' => 'Trim an image down to exactly what you need.',     'icon' => 'split',                  'href' => '/crop-image'],
      ['name' => 'Convert Image',        'desc' => 'Switch between JPG, PNG and WebP instantly.',      'icon' => 'pdf-to-jpg',             'href' => '/convert-image'],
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

  <script src="/assets/js/header.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/header.js'); ?>" defer></script>
  <script src="/assets/js/upload-layout.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/upload-layout.js'); ?>" defer></script>
  <script src="/assets/js/resize-image-to-kb.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/resize-image-to-kb.js'); ?>" defer></script>
  <script src="/assets/js/faq.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/faq.js'); ?>" defer></script>
  <script src="/assets/js/popular-tools.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/popular-tools.js'); ?>" defer></script>
  <script src="/assets/js/main.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/main.js'); ?>" defer></script>

</body>
</html>
