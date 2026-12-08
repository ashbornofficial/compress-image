<?php
/**
 * Page: Rotate Image
 * Browser-only tool that rotates (90°/180°/fine-angle) and flips a single
 * JPG/PNG/WebP/GIF image. Same self-contained pattern as
 * pages/convert-image.php: upload-layout for the drop screen, then a
 * workspace app that appears once a file is selected — the rotated/flipped
 * preview updates live as settings change, all client-side via Canvas.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Rotate Image Online Free — ' . SITE_NAME;
$page_description = 'Fix a sideways or upside-down photo in seconds, right in your browser. Free, private, no signup, no watermark.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/rotate-image.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/rotate-image.css'); ?>">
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
    <div id="rotate-image-app">
      <?php
        $upload_tool_name = 'Rotate Image';
        $upload_desc_html = 'Rotate <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a>, <a href="javascript:void(0)">WebP</a> or <a href="javascript:void(0)">GIF</a> photos the right way up.';
        $upload_desc_sub  = 'Fix sideways or upside-down photos in one click — free, private, in your browser.';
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
                    <div class="preview-placeholder" id="out-placeholder"><i class="ti ti-rotate-clockwise" aria-hidden="true"></i><span>Rotated</span></div>
                    <img id="out-img" style="display:none" alt="Rotated output image">
                  </div>
                  <div class="preview-info">
                    <div class="preview-tag">Rotated</div>
                    <div class="preview-size output" id="out-size">-</div>
                  </div>
                </div>
              </div>
              <div class="match-badge" id="match-badge"></div>
              <div class="stats-row" id="stats-row" style="display:none">
                <div class="stat-card"><div class="stat-val" style="color:#e8294f" id="st-orig">-</div><div class="stat-label">Original</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#28a745" id="st-out">-</div><div class="stat-label">Output</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#0F766E" id="st-angle">-</div><div class="stat-label">Angle</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#8b5cf6" id="st-flip">-</div><div class="stat-label">Flip</div></div>
              </div>
            </div>
            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Rotate Image</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Use quick rotate, flip, or the fine-tune slider. The preview updates instantly, right here in your browser.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing...</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Done! Image rotated</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your image is ready.</p>
                <button class="btn-again" id="btn-again" type="button">Rotate another image</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-main" disabled type="button">
                <span id="btn-label">Rotate Image</span>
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
            <div class="setting-label">Quick rotate</div>
            <div class="action-group">
              <button class="action-btn" data-action="left" type="button"><i class="ti ti-rotate-2" aria-hidden="true"></i>Left 90°</button>
              <button class="action-btn" data-action="right" type="button"><i class="ti ti-rotate-clockwise" aria-hidden="true"></i>Right 90°</button>
              <button class="action-btn" data-action="180" type="button"><i class="ti ti-refresh" aria-hidden="true"></i>180°</button>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Flip</div>
            <div class="toggle-group">
              <button class="toggle-btn" data-flip="h" type="button"><i class="ti ti-flip-horizontal" aria-hidden="true"></i> Horizontal</button>
              <button class="toggle-btn" data-flip="v" type="button"><i class="ti ti-flip-vertical" aria-hidden="true"></i> Vertical</button>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Fine-tune angle <span id="angle-value">0</span>°</div>
            <input type="range" class="angle-slider" id="angle-slider" min="-180" max="180" value="0" step="1">
            <div class="angle-scale"><span>-180°</span><span>180°</span></div>
            <button class="btn-reset-angle" id="btn-reset-angle" type="button">Reset rotation and flip</button>
          </div>
          <div class="setting-card" id="bg-card">
            <div class="setting-label">Background</div>
            <div class="bg-group">
              <button class="bg-swatch active" data-bg="#ffffff" style="background:#ffffff" type="button" aria-label="White background"></button>
              <button class="bg-swatch" data-bg="#000000" style="background:#000000" type="button" aria-label="Black background"></button>
              <button class="bg-swatch" data-bg="#f3f4f6" style="background:#f3f4f6" type="button" aria-label="Light gray background"></button>
              <button class="bg-swatch bg-transparent" data-bg="transparent" type="button" aria-label="Transparent background"></button>
              <label class="bg-swatch bg-custom" for="bg-custom" aria-label="Custom background color">
                <input type="color" id="bg-custom" value="#ffffff">
              </label>
            </div>
            <p class="bg-hint">Fills the corners exposed when rotating by an angle that isn't a multiple of 90°.</p>
          </div>
        </div>
      </template>
    </div>

    <?php
      $features_eyebrow = 'Why use this tool';
      $features_heading = 'Built for quick, precise rotation';
      $features_sub     = 'Everything you need to fix a sideways photo, without the hassle.';
      $features_id      = 'features';
      $features = [
        [
          'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
          'title' => 'Instant Preview',
          'desc'  => 'See the rotated and flipped result update live as you adjust it.',
        ],
        [
          'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Secure',
          'desc'  => 'Everything runs locally in your browser, so your image is never uploaded anywhere.',
        ],
        [
          'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Free',
          'desc'  => 'Rotate as many images as you like — no signup, no subscription, no paywall.',
        ],
        [
          'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5M12 13v7" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
          'title' => 'No Watermark',
          'desc'  => 'Your rotated image is clean — no logo, no branding, no watermark added.',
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
      $howto_heading = 'How to use Rotate Image';
      $howto_id      = 'how-to-use';
      $howto_steps = [
        ['title' => 'Upload your image',       'desc' => 'Drag and drop or choose a JPG, PNG, WebP or GIF file from your device.'],
        ['title' => 'Rotate or flip it',        'desc' => 'Use quick 90°/180° rotate, flip horizontal or vertical, or fine-tune the exact angle.'],
        ['title' => 'Click Rotate Image',       'desc' => 'Hit the button and the tool applies the change instantly in your browser.'],
        ['title' => 'Download the new file',    'desc' => 'Save the corrected image straight to your device — ready to use anywhere.'],
      ];
      require __DIR__ . '/../components/tool-how-to.php';
    ?>

    <?php
      $article_eyebrow = 'Learn more';
      $article_heading = 'Rotate Image: the complete guide';
      $article_id      = 'article';
      $article_intro   = 'Photos land sideways or upside-down more often than they should — a phone held the wrong way, a scanner that fed the page in at an angle, or an old picture scanned without checking orientation first. Rotate Image was built to fix that in seconds, without installing any software or sending the file anywhere.';
      $article_svg_alt = 'Rotate Image';
      $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="A sideways photo being rotated the right way up">
  <rect x="24" y="46" width="76" height="56" rx="8" fill="#fff" stroke="#0F766E" stroke-width="1.8" transform="rotate(-90 62 74)"/>
  <circle cx="50" cy="74" r="7" fill="none" stroke="#0F766E" stroke-width="1.6" transform="rotate(-90 62 74)"/>
  <path d="M38 98l12-12 10 9 14-16 10 19" fill="none" stroke="#77C8BE" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round" transform="rotate(-90 62 74)"/>
  <path d="M112 78a26 26 0 1 1 8 19" fill="none" stroke="#0F766E" stroke-width="2.2" stroke-linecap="round"/>
  <path d="M114 90l6 9 10-4" fill="none" stroke="#0F766E" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="150" y="46" width="56" height="76" rx="8" fill="#fff" stroke="#059669" stroke-width="2"/>
  <circle cx="170" cy="70" r="7" fill="none" stroke="#059669" stroke-width="1.8"/>
  <path d="M158 100l12-12 10 9 14-16 8 19" fill="none" stroke="#6EE7B7" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
</svg>
SVG;
      $article_sections = [
        [
          'heading' => 'What is Rotate Image?',
          'body'    => [
            'Rotate Image is a browser-based tool that turns a JPG, PNG, WebP or GIF file 90 degrees left or right, spins it a full 180 degrees, flips it horizontally or vertically, or nudges it to any exact angle in between — so a sideways or upside-down photo ends up the right way round.',
            'Because everything runs inside your own browser using the HTML5 Canvas API, no file is ever uploaded to a server. You choose an image, adjust rotation and flip, and the whole process happens on your own device — there is no queue, no waiting on a remote server, and no risk of your photo sitting on someone else\'s storage.',
            'Under the hood, the tool draws your picture onto an in-memory canvas that is rotated and mirrored by the amounts you chose, resizing the canvas as needed so the full image still fits, then re-encodes that canvas back into a downloadable file.',
          ],
        ],
        [
          'heading' => 'When should you use it?',
          'body'    => 'Fixing orientation solves a handful of everyday annoyances that come up whenever a photo or scan does not line up the way it should.',
          'list'    => [
            'A photo taken on a phone shows up sideways once it is viewed somewhere else.',
            'A scanned document or receipt was fed into the scanner at the wrong angle.',
            'You want a mirror-flipped version of a logo or graphic for a specific layout.',
            'An old photo was scanned upside-down and needs a quick 180-degree turn.',
            'A picture is very slightly crooked and needs a small angle nudge to look level.',
          ],
        ],
        [
          'heading' => 'The benefits',
          'body'    => 'Desktop photo editors can rotate images too, but they usually mean opening a full application and digging through menus for a simple fix. A dedicated online tool keeps things far simpler:',
          'list'    => [
            'Rotate 90 or 180 degrees with a single click, or fine-tune to an exact angle with a slider.',
            'Flip horizontally or vertically independently of rotation.',
            'Choose a background color so the corners exposed by an angled rotation still look right.',
            'Nothing leaves your device, so private photos and documents stay private throughout.',
            'Completely free, with no watermark added to your output file.',
          ],
        ],
        [
          'heading' => 'Supported formats',
          'body'    => 'Rotate Image accepts JPG, PNG, WebP and GIF files as input. A JPG output is always flattened onto the background color you choose, since JPG has no transparency. PNG and WebP outputs keep transparency where possible, or you can pick the transparent swatch so the exposed corners from an angled rotation stay see-through instead of filled in.',
        ],
        [
          'heading' => 'Common mistakes to avoid',
          'body'    => 'A little care goes a long way when rotating an image:',
          'list'    => [
            'Rotating by a small, uneven angle without picking a background color first, which can leave odd-colored corners on a JPG.',
            'Flipping an image that has readable text in it, which mirrors the text and makes it unreadable.',
            'Forgetting that quick rotate and the fine-tune slider both change the same angle — check the reset button if the two seem out of sync.',
            'Rotating a photo multiple times in small steps instead of resetting first, which can make it harder to land back on a clean 90-degree angle.',
          ],
        ],
        [
          'heading' => 'Tips for best results',
          'body'    => 'A few small habits make the whole process smoother:',
          'list'    => [
            'Use the 90-degree quick buttons for sideways photos — they keep edges perfectly straight.',
            'Use the fine-tune slider only for small corrections, like leveling a slightly tilted horizon.',
            'Pick a background color that matches where the image will be used before rotating at an angle.',
            'Use the reset button if you want to start over from the original orientation.',
            'Keep a copy of your original file in case you want to rotate it again a different way later.',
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
        ['q' => 'Is Rotate Image really free to use?', 'a' => 'Yes. The tool is completely free, with no signup, no watermark and no limit on how many images you rotate.'],
        ['q' => 'Are my images kept private and secure?', 'a' => 'Yes. Your image is processed entirely inside your own browser using JavaScript — it is never uploaded to any server, so it stays on your device the whole time.'],
        ['q' => 'What image formats can I upload?', 'a' => 'You can upload JPG, PNG, WebP or GIF files.'],
        ['q' => 'Can I rotate by an exact angle, not just 90 degrees?', 'a' => 'Yes. Use the fine-tune slider to rotate to any angle between -180 and 180 degrees.'],
        ['q' => 'Can I flip an image instead of rotating it?', 'a' => 'Yes. Use the flip buttons to mirror the image horizontally, vertically, or both.'],
        ['q' => 'Does this tool work on mobile devices?', 'a' => 'Yes. It works on any modern browser on Android, iPhone, tablet or desktop — no app installation required.'],
        ['q' => 'Will rotating my image reduce its quality?', 'a' => 'Rotating by 90 or 180 degrees keeps every pixel intact. Rotating by another angle re-samples the image slightly, the same as any photo editor.'],
        ['q' => 'What happens to the corners when I rotate at an angle?', 'a' => 'The corners exposed by the rotation are filled with the background color you choose, or left transparent if your file format and swatch support it.'],
        ['q' => 'Does the output image have a watermark?', 'a' => 'No. Your downloaded file has no watermark, logo or branding added to it.'],
        ['q' => 'Do I need to install any software or app?', 'a' => 'No installation is needed. Rotate Image runs directly in your web browser.'],
        ['q' => 'Can I undo my changes?', 'a' => 'Yes. Use the reset button to return to the original rotation and flip at any time before you download.'],
        ['q' => 'Do you store or view my uploaded images?', 'a' => 'No. Since processing happens locally in your browser, we never receive, view or store your images on any server.'],
      ];
      require __DIR__ . '/../components/tool-faq.php';
    ?>

    <?php
      $related_eyebrow = 'Keep going';
      $related_heading = 'Related tools';
      $related_sub     = 'More free image tools that pair well with Rotate Image.';
      $related_id      = 'related-tools';
      $related_tools = [
        ['name' => 'Image to PDF',          'desc' => 'Combine images into a single PDF file.',            'icon' => 'jpg-to-pdf',            'href' => '/image-to-pdf'],
        ['name' => 'Crop Image',            'desc' => 'Trim an image down to exactly what you need.',       'icon' => 'split',                  'href' => '/crop-image'],
        ['name' => 'Resize Image',          'desc' => 'Change dimensions without losing quality.',          'icon' => 'organize',               'href' => '/resize-image'],
        ['name' => 'Convert Image',         'desc' => 'Switch a photo between JPG, PNG and WebP.',          'icon' => 'jpg-to-pdf',             'href' => '/convert-image'],
        ['name' => 'Compress Image',        'desc' => 'Shrink an image down to an exact target size.',      'icon' => 'compress',              'href' => '/compress-image'],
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
  <script src="/assets/js/rotate-image.js" defer></script>
  <script src="/assets/js/faq.js" defer></script>
  <script src="/assets/js/popular-tools.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
