<?php
/**
 * Page: Crop Image
 * Browser-only crop editor with exact output dimensions.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Crop Image Online Free — ' . SITE_NAME;
$page_description = 'Crop your image to an exact pixel size in your browser. Free, private, no signup, no watermark.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/crop-image.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/crop-image.css'); ?>">
  <link rel="stylesheet" href="/assets/css/tool-article.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/tool-article.css'); ?>">
  <link rel="stylesheet" href="/assets/css/cta-banner.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/cta-banner.css'); ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pica/9.0.1/pica.min.js" defer></script>
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <?php require __DIR__ . '/../components/header.php'; ?>

  <main id="main-content">
    <div id="crop-image-app">
      <?php
        $upload_tool_name = 'Crop Image';
        $upload_desc_html = 'Crop <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a> or <a href="javascript:void(0)">WebP</a> to an exact size.';
        $upload_desc_sub  = 'Set width and height — free, private, in your browser.';
        require __DIR__ . '/../components/upload-layout.php';
      ?>

      <!-- WORKSPACE -->
      <div id="workspace-page">
        <div class="layout">
          <div class="main">
            <div class="main-title" id="file-name-label">Image settings</div>
            <div id="settings-slot-mobile"></div>

            <div class="preview-section">
              <div class="viewer-card">
                <div class="viewer-toolbar">
                  <button class="zoom-btn" id="zoom-out" disabled type="button" aria-label="Zoom out">-</button>
                  <span class="zoom-readout" id="zoom-readout">-</span>
                  <button class="zoom-btn" id="zoom-in" disabled type="button" aria-label="Zoom in">+</button>
                  <button class="zoom-btn" id="fit-btn" disabled type="button">Fit</button>
                </div>
                <div class="viewport" id="viewport">
                  <div class="editor-empty" id="editor-empty">Upload an image to position the crop area</div>
                  <div class="stage" id="stage" hidden>
                    <img id="source-image" alt="Source image">
                  </div>
                  <div class="crop-box" id="crop-box" hidden>
                    <div class="crop-grid"></div>
                    <div class="crop-dim-label" id="crop-dim-label">0 x 0</div>
                    <div class="handle handle-n" data-dir="n"></div>
                    <div class="handle handle-s" data-dir="s"></div>
                    <div class="handle handle-e" data-dir="e"></div>
                    <div class="handle handle-w" data-dir="w"></div>
                    <div class="handle handle-nw" data-dir="nw"></div>
                    <div class="handle handle-ne" data-dir="ne"></div>
                    <div class="handle handle-sw" data-dir="sw"></div>
                    <div class="handle handle-se" data-dir="se"></div>
                  </div>
                  <div class="result-view" id="result-view">
                    <img id="result-inline-img" alt="Cropped result">
                    <div class="result-chip" id="result-chip">- x - px · -</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Crop Image</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Set your exact output size in px, inch, cm or mm, then drag the crop box over the part of the image you want to keep.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing...</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Crop Complete!</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your image is ready.</p>
                <button class="btn-again" id="btn-again" type="button">Crop another image</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-crop" disabled type="button">
                <span id="btn-label">Crop Image</span>
                <span class="btn-icon" id="btn-icon"><i class="ti ti-arrow-right" aria-hidden="true"></i></span>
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
            <div class="setting-label">Output size <span class="ratio-badge" id="ratio-badge">-</span></div>
            <div class="dim-row">
              <div class="dim-field">
                <input type="number" class="target-input" id="width-input" value="200" min="0.01" max="10000" step="1">
                <div class="px-label">Width</div>
              </div>
              <div class="dim-cross">x</div>
              <div class="dim-field">
                <input type="number" class="target-input" id="height-input" value="220" min="0.01" max="10000" step="1">
                <div class="px-label">Height</div>
              </div>
              <div class="unit-field">
                <select class="unit-select" id="unit-select">
                  <option value="px">px</option>
                  <option value="in">inch</option>
                  <option value="cm">cm</option>
                  <option value="mm">mm</option>
                </select>
              </div>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Output format</div>
            <div class="format-group">
              <button class="fmt-btn active" data-fmt="image/jpeg" type="button">JPEG</button>
              <button class="fmt-btn" data-fmt="image/png" type="button">PNG</button>
              <button class="fmt-btn" data-fmt="image/webp" type="button">WebP</button>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Quality</div>
            <div class="quality-row">
              <input type="range" id="quality-slider" min="1" max="100" value="90">
              <span class="quality-value" id="quality-value">90</span>
            </div>
          </div>
        </div>
      </template>
    </div>

    <?php
      $features_eyebrow = 'Why use this tool';
      $features_heading = 'A crop editor that keeps you in control';
      $features_sub     = 'Frame your shot exactly the way you want it, then export instantly.';
      $features_id      = 'features';
      $features = [
        [
          'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
          'title' => 'Fast Processing',
          'desc'  => 'Drag, resize and export your crop in seconds — no waiting around.',
        ],
        [
          'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Secure',
          'desc'  => 'Cropping happens locally in your browser — your photo never leaves your device.',
        ],
        [
          'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Free',
          'desc'  => 'Crop unlimited images, with no signup and no subscription required.',
        ],
        [
          'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5M12 13v7" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
          'title' => 'No Watermark',
          'desc'  => 'Your cropped photo downloads clean, with no logo or branding added.',
        ],
        [
          'icon'  => '<rect x="3" y="4" width="18" height="12" rx="2" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M8 20h8M12 16v4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round"/><rect x="15.5" y="8.5" width="3.5" height="5.5" rx="1" fill="#0F766E"/>',
          'title' => 'Works on Mobile/Desktop',
          'desc'  => 'Drag the crop box with a mouse or your finger — works on any modern device.',
        ],
      ];
      require __DIR__ . '/../components/tool-features.php';
    ?>

    <?php
      $howto_eyebrow = 'Get it done in seconds';
      $howto_heading = 'How to use Crop Image';
      $howto_id      = 'how-to-use';
      $howto_steps = [
        ['title' => 'Upload your image',        'desc' => 'Drag and drop or choose a JPG, PNG or WebP file from your device.'],
        ['title' => 'Enter the target size',    'desc' => 'Set your exact output width and height in px, inch, cm or mm.'],
        ['title' => 'Click the process button', 'desc' => 'Drag the crop box over the part of the image you want to keep, then hit "Crop Image".'],
        ['title' => 'Download the output image', 'desc' => 'Save your cropped photo straight to your device — ready to use anywhere.'],
      ];
      require __DIR__ . '/../components/tool-how-to.php';
    ?>

    <?php
      $article_eyebrow = 'Learn more';
      $article_heading = 'Crop Image: the complete guide';
      $article_id      = 'article';
      $article_intro   = 'Cropping is the quickest way to fix a photo without touching a single pixel of color or detail — you simply choose which part of the frame to keep. Crop Image gives you a free, precise crop editor that runs entirely in your browser, so you can trim a photo down to an exact pixel, inch, cm or mm size in a few clicks.';
      $article_svg_alt = 'A crop selection box positioned over a photo';
      $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="A photo with a crop selection box positioned over part of the image">
  <rect x="20" y="20" width="140" height="120" rx="8" fill="#E6F5F2" stroke="#77C8BE" stroke-width="1.6"/>
  <circle cx="52" cy="52" r="12" fill="none" stroke="#77C8BE" stroke-width="1.6"/>
  <path d="M20 118l32-30 22 18 34-38 32 32v22a8 8 0 0 1-8 8H28a8 8 0 0 1-8-8v-4Z" fill="#D5F0EB" stroke="#77C8BE" stroke-width="1.6" stroke-linejoin="round"/>
  <rect x="70" y="46" width="86" height="72" rx="4" fill="none" stroke="#0F766E" stroke-width="2.2" stroke-dasharray="6 5"/>
  <rect x="65" y="41" width="10" height="10" fill="#0F766E" rx="2"/>
  <rect x="151" y="41" width="10" height="10" fill="#0F766E" rx="2"/>
  <rect x="65" y="113" width="10" height="10" fill="#0F766E" rx="2"/>
  <rect x="151" y="113" width="10" height="10" fill="#0F766E" rx="2"/>
  <rect x="150" y="128" width="58" height="22" rx="11" fill="#111827"/>
  <text x="179" y="143" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="700" fill="#fff">600x400</text>
</svg>
SVG;
      $article_sections = [
        [
          'heading' => 'What is Crop Image?',
          'body'    => [
            'Crop Image is a browser-based editor that lets you trim a JPG, PNG or WebP photo down to an exact rectangle. You upload a photo, drag a crop box over the part you want to keep, and export the result at a precise width and height — in pixels, inches, centimetres or millimetres.',
            'Because the whole editor runs on the HTML5 Canvas API inside your own browser, your photo is never uploaded to a server. Everything from the live preview to the final export happens on your device.',
          ],
        ],
        [
          'heading' => 'When should you use it?',
          'body'    => 'Cropping comes up far more often than people expect — anywhere a photo needs to fit a fixed frame, focus on one subject, or match a template\'s exact proportions.',
          'list'    => [
            'Preparing a profile photo or avatar for social media, resumes or ID cards at an exact pixel size.',
            'Trimming a product photo for an online store listing or marketplace template.',
            'Removing distracting background elements so the subject fills the frame.',
            'Matching a print size in inches, cm or mm for photo prints or documents.',
            'Turning a wide landscape photo into a square or portrait crop for a specific platform.',
          ],
        ],
        [
          'heading' => 'The benefits',
          'body'    => 'A dedicated crop tool beats cropping inside a general photo editor for a few clear reasons, especially when you need the output to match a fixed size rather than just "look about right":',
          'list'    => [
            'Set the exact output width and height instead of eyeballing a freeform drag.',
            'Live preview shows precisely what will be kept before you export.',
            'Nothing leaves your device, so private or sensitive photos stay private.',
            'Completely free, with no watermark on the exported file.',
            'A ratio badge and dimension label keep you aware of the exact size as you drag.',
          ],
        ],
        [
          'heading' => 'Supported formats',
          'body'    => 'Crop Image accepts JPG, PNG and WebP photos as input, and lets you export the cropped result as JPEG, PNG or WebP. PNG is a good choice when you need a transparent background preserved, while JPEG or WebP work well for standard photos and keep the file size smaller. A quality slider also lets you balance file size against sharpness on the JPEG and WebP outputs, so you can fine-tune the result for whichever platform you\'re uploading to.',
        ],
        [
          'heading' => 'Common mistakes to avoid',
          'body'    => 'A few small oversights are responsible for most "why doesn\'t my crop look right" problems:',
          'list'    => [
            'Setting the output size after dragging the crop box, instead of before — the box will jump to match your new ratio.',
            'Cropping a low-resolution photo down to a much larger target size, which can leave the result looking soft or blurry.',
            'Forgetting to check whether a platform wants a square, portrait or landscape crop before you start dragging.',
            'Choosing PNG for a plain photo when JPEG or WebP would give a smaller, equally sharp file.',
          ],
        ],
        [
          'heading' => 'Tips for best results',
          'body'    => 'A few habits will help you get a cleaner crop every time:',
          'list'    => [
            'Decide your target width and height first, then use the ratio badge to help line up the crop box.',
            'Zoom in with the viewer toolbar for tighter, more accurate crops on small details like faces.',
            'Keep the subject slightly off-center for a more natural, professional-looking composition.',
            'If the destination site expects a specific unit — like inches for print — switch the unit selector before you set your dimensions.',
            'Start from the highest-resolution version of your photo you have, since cropping only removes pixels, it can\'t add detail back in.',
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
        ['q' => 'Is Crop Image really free to use?', 'a' => 'Yes. The tool is completely free, with no signup, no watermark and no limit on how many images you crop.'],
        ['q' => 'Are my photos kept private and secure?', 'a' => 'Yes. Your photo is processed entirely inside your own browser using JavaScript — it is never uploaded to any server, so it stays on your device the whole time.'],
        ['q' => 'What image formats are supported?', 'a' => 'You can upload JPG, PNG or WebP files, and export the cropped result as JPEG, PNG or WebP.'],
        ['q' => 'Does this tool work on mobile devices?', 'a' => 'Yes. You can drag the crop box with your finger on a phone or tablet, or with a mouse on desktop — any modern browser works.'],
        ['q' => 'Can I set an exact width and height for my crop?', 'a' => 'Yes. Enter your target width and height in px, inch, cm or mm, and the crop box will match that exact ratio.'],
        ['q' => 'Will cropping reduce the quality of my photo?', 'a' => 'Cropping itself does not blur or degrade the kept area. You can also adjust the output quality slider if you want a smaller file size.'],
        ['q' => 'Can I zoom in for a more precise crop?', 'a' => 'Yes. Use the zoom in, zoom out and "Fit" buttons in the viewer toolbar to get the exact framing you need.'],
        ['q' => 'Does the output image have a watermark?', 'a' => 'No. Your downloaded file has no watermark, logo or branding added to it.'],
        ['q' => 'Do I need to install any software or app?', 'a' => 'No installation is needed. Crop Image runs directly in your web browser.'],
        ['q' => 'Which output format should I choose?', 'a' => 'Choose PNG if you need a transparent background preserved, or JPEG/WebP for standard photos and smaller file sizes.'],
        ['q' => 'What units can I crop in besides pixels?', 'a' => 'Alongside pixels (px), you can crop directly in inches, centimetres or millimetres — useful for print-ready sizes.'],
        ['q' => 'Do you store or view my uploaded photos?', 'a' => 'No. Since processing happens locally in your browser, we never receive, view or store your images on any server.'],
      ];
      require __DIR__ . '/../components/tool-faq.php';
    ?>

    <?php
      $related_eyebrow = 'Keep going';
      $related_heading = 'Related tools';
      $related_sub     = 'More free image tools that pair well with Crop Image.';
      $related_id      = 'related-tools';
      $related_tools = [
        ['name' => 'Compress Image',        'desc' => 'Shrink an image down to an exact target size.', 'icon' => 'compress',              'href' => '/compress-image'],
        ['name' => 'Resize Image',          'desc' => 'Change dimensions without losing quality.',       'icon' => 'organize',               'href' => '/resize-image'],
        ['name' => 'Image Size Increaser',  'desc' => 'Increase an image to an exact target size.',      'icon' => 'image-size-increaser',   'href' => '/image-size-increaser'],
        ['name' => 'Rotate Image',          'desc' => 'Fix sideways or upside-down photos.',              'icon' => 'rotate',                 'href' => '/rotate-image'],
        ['name' => 'Convert Image',         'desc' => 'Switch between JPG, PNG and WebP instantly.',      'icon' => 'pdf-to-jpg',              'href' => '/convert-image'],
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
  <script src="/assets/js/crop-image.js" defer></script>
  <script src="/assets/js/faq.js" defer></script>
  <script src="/assets/js/popular-tools.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>