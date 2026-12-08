<?php
/**
 * Page: Resize Image
 * Drop screen uses the shared upload-layout component (PHP), exactly like
 * Image Size Increaser / Crop Image. The workspace that appears after
 * upload follows the same design system (setting-card / preview-card /
 * sticky sidebar) as Image Size Increaser, extended with the full set of
 * resize controls: pixels, percentage, presets, canvas padding, quality,
 * format, background, DPI, sharpen/smooth, before-after compare preview
 * and batch (multi-image) processing with ZIP download.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Resize Image Online Free — ' . SITE_NAME;
$page_description = 'Resize JPG, PNG or WebP images by exact pixels, percentage or ready-made presets — free, private, no signup, no watermark.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/resize-image.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/resize-image.css'); ?>">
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
    <div id="resize-image-app">

      <noscript>
        <div class="upload-layout__empty-state">
          <div class="hero-icon"><i class="ti ti-alert-triangle" aria-hidden="true"></i></div>
          <h1>JavaScript required</h1>
          <p>Resize Image runs entirely in your browser, so please enable JavaScript to use this tool.</p>
        </div>
      </noscript>

      <?php
        $upload_tool_name = 'Resize Image';
        $upload_desc_html = 'Resize <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a> or <a href="javascript:void(0)">WebP</a> to the dimensions you need.';
        $upload_desc_sub  = 'Change width and height, scale by percentage, or pick a preset — free, private, in your browser.';
        $upload_accept    = '.jpg,.jpeg,.png,.webp,.avif,.bmp,.gif,.tiff,.tif,image/jpeg,image/png,image/webp,image/avif,image/bmp,image/gif,image/tiff';
        $upload_multiple  = true;
        $upload_cta       = 'Select images';
        $upload_hint       = 'or drop images here — multiple files supported';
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
                  <button data-zoom="200" type="button">200%</button>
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
                <div class="size-card"><div class="lbl">Est. file size</div><div class="val" id="est-file">—</div></div>
                <div class="size-card reduction"><div class="lbl">Change</div><div class="val" id="est-reduction">—</div></div>
              </div>
            </div>

            <div class="batch-section" id="batch-section" style="display:none;">
              <div class="batch-head">
                <div class="preview-title">Batch (<span id="batch-count">0</span> images)</div>
                <button class="btn-chip" id="download-zip-btn" type="button"><i class="ti ti-file-zip" aria-hidden="true"></i> Download all (.zip)</button>
              </div>
              <div class="batch-list" id="batch-list"></div>
            </div>

            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Resize Image</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Choose exact pixels, a percentage, or a ready-made preset. Everything runs locally — your images are never uploaded to a server.</span>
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
                <span id="btn-label">Resize Image</span>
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

      <!-- SETTINGS TEMPLATE: cloned into desktop sidebar or mobile slot by resize-image.js -->
      <template id="settings-block-template">
        <div class="settings-block" id="settings-block">

          <div class="setting-card">
            <div class="setting-label">Resize method</div>
            <div class="ri-tabs" role="tablist" aria-label="Resize method">
              <button class="ri-tab active" data-tab="pixels" type="button">Pixels</button>
              <button class="ri-tab" data-tab="percent" type="button">Percent</button>
              <button class="ri-tab" data-tab="preset" type="button">Presets</button>
              <button class="ri-tab" data-tab="canvas" type="button">Canvas</button>
            </div>

            <div class="ri-tab-panel active" data-panel="pixels">
              <div class="field-row">
                <div class="field">
                  <label for="width-input">Width (px)</label>
                  <input type="number" id="width-input" min="1" placeholder="1920">
                </div>
                <div class="field">
                  <label for="height-input">Height (px)</label>
                  <input type="number" id="height-input" min="1" placeholder="1080">
                </div>
                <button class="lock-btn on" id="lock-btn" type="button" title="Keep aspect ratio" aria-pressed="true">
                  <i class="ti ti-lock" aria-hidden="true"></i>
                </button>
              </div>
              <label class="check-row" for="lock-check">
                <input type="checkbox" id="lock-check" checked>
                Keep aspect ratio
              </label>
            </div>

            <div class="ri-tab-panel" data-panel="percent">
              <div class="chip-row">
                <button class="chip" data-pct="25" type="button">25%</button>
                <button class="chip active" data-pct="50" type="button">50%</button>
                <button class="chip" data-pct="75" type="button">75%</button>
                <button class="chip" data-pct="100" type="button">100%</button>
              </div>
              <div class="field" style="margin-top:10px;">
                <label for="pct-input">Custom percentage</label>
                <input type="number" id="pct-input" min="1" max="500" value="50">
              </div>
            </div>

            <div class="ri-tab-panel" data-panel="preset">
              <div class="preset-grid" id="preset-grid"></div>
            </div>

            <div class="ri-tab-panel" data-panel="canvas">
              <p style="font-size:.72rem;color:#6c757d;margin:0 0 10px;">Place the image, unscaled, on a new canvas — useful for adding padding.</p>
              <div class="field-row">
                <div class="field">
                  <label for="canvas-w">Canvas width</label>
                  <input type="number" id="canvas-w" min="1" placeholder="1200">
                </div>
                <div class="field">
                  <label for="canvas-h">Canvas height</label>
                  <input type="number" id="canvas-h" min="1" placeholder="1200">
                </div>
              </div>
            </div>
          </div>

          <div class="setting-card">
            <div class="setting-label">Output format</div>
            <div class="fmt-group">
              <button class="fmt-btn" data-fmt="image/jpeg" type="button">JPEG</button>
              <button class="fmt-btn" data-fmt="image/png" type="button">PNG</button>
              <button class="fmt-btn active" data-fmt="image/webp" type="button">WebP</button>
            </div>
          </div>

          <div class="setting-card">
            <div class="setting-label">Quality <b id="quality-val">85%</b></div>
            <input type="range" id="quality-slider" min="10" max="100" value="85">
            <div class="quality-labels"><span>Smaller file</span><span>Balanced</span><span>High quality</span></div>
          </div>

          <div class="setting-card">
            <div class="setting-label">Background</div>
            <div class="color-swatches">
              <button class="swatch transparent active" data-bg="transparent" type="button" title="Transparent" aria-label="Transparent background"></button>
              <button class="swatch" data-bg="#FFFFFF" style="background:#fff;" type="button" title="White" aria-label="White background"></button>
              <button class="swatch" data-bg="#000000" style="background:#000;" type="button" title="Black" aria-label="Black background"></button>
              <button class="swatch" data-bg="#e8294f" style="background:#e8294f;" type="button" title="Red" aria-label="Red background"></button>
              <button class="swatch" data-bg="#9AA5B4" style="background:#9AA5B4;" type="button" title="Gray" aria-label="Gray background"></button>
              <input type="color" class="swatch-picker" id="bg-picker" value="#0F766E" title="Custom color" aria-label="Custom background color">
            </div>
            <p style="font-size:.68rem;color:#adb5bd;margin:2px 0 0;">Used for Canvas padding, or as the JPEG backdrop for transparent images.</p>
          </div>

          <details class="adv">
            <summary>Advanced options</summary>
            <div class="adv-grid">
              <label class="check-row" for="opt-sharpen"><input type="checkbox" id="opt-sharpen">Sharpen</label>
              <label class="check-row" for="opt-smooth"><input type="checkbox" id="opt-smooth">Smooth / denoise</label>
              <label class="check-row" for="opt-auto-orient"><input type="checkbox" id="opt-auto-orient" checked>Auto-orient (EXIF)</label>
              <label class="check-row" for="opt-web"><input type="checkbox" id="opt-web" checked>Optimize for web</label>
            </div>
            <div class="field" style="margin-top:10px;">
              <label for="dpi-select">DPI (print reference only)</label>
              <select id="dpi-select">
                <option value="72" selected>72</option>
                <option value="96">96</option>
                <option value="150">150</option>
                <option value="300">300</option>
              </select>
            </div>
          </details>

        </div>
      </template>

    </div>

  <?php
    $features_eyebrow = 'Why use this tool';
    $features_heading = 'Built for fast, precise resizing';
    $features_sub     = 'Everything you need to hit the exact dimensions, without the hassle.';
    $features_id      = 'features';
    $features = [
      [
        'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
        'title' => 'Pixels, Percent or Presets',
        'desc'  => 'Type exact dimensions, scale by a percentage, or pick a ready-made size for Instagram, YouTube, WhatsApp and more.',
      ],
      [
        'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'title' => 'Private by Design',
        'desc'  => 'Every resize happens locally in your browser — your photos are never uploaded to a server.',
      ],
      [
        'icon'  => '<rect x="3" y="4" width="18" height="12" rx="2" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M8 20h8M12 16v4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round"/><rect x="15.5" y="8.5" width="3.5" height="5.5" rx="1" fill="#0F766E"/>',
        'title' => 'Batch Resize',
        'desc'  => 'Upload several images at once and download every result together in a single ZIP file.',
      ],
      [
        'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'title' => 'No Quality Loss',
        'desc'  => 'A quality slider, sharpen/smooth filters and high-quality scaling keep results crisp and clean.',
      ],
      [
        'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
        'title' => 'Live Before/After',
        'desc'  => 'Drag the compare slider to see the resized result against your original before you download.',
      ],
      [
        'icon'  => '<path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" stroke="#0F766E" stroke-width="1.8" fill="none"/>',
        'title' => 'JPEG, PNG &amp; WebP',
        'desc'  => 'Convert as you resize — export any image as JPEG, PNG or WebP, whichever your destination needs.',
      ],
    ];
    require __DIR__ . '/../components/tool-features.php';
  ?>

  <?php
    $howto_eyebrow = 'Get it done in seconds';
    $howto_heading = 'How to use Resize Image';
    $howto_id      = 'how-to-use';
    $howto_steps = [
      ['title' => 'Upload your image(s)',   'desc' => 'Drag and drop or choose one or more JPG, PNG, WebP, AVIF, BMP, GIF or TIFF files.'],
      ['title' => 'Pick a resize method',   'desc' => 'Set exact pixels, a percentage, a social-media preset, or pad it onto a new canvas.'],
      ['title' => 'Fine-tune the output',   'desc' => 'Adjust quality, output format and background, then compare before and after.'],
      ['title' => 'Download your image(s)', 'desc' => 'Save a single file, or grab every resized image at once as a ZIP.'],
    ];
    require __DIR__ . '/../components/tool-how-to.php';
  ?>

  <?php
    $article_eyebrow = 'Learn more';
    $article_heading = 'Resize Image: the complete guide';
    $article_id      = 'article';
    $article_intro   = 'Resizing a photo sounds simple until it comes out blurry, the file is still too big for a form upload, or the colors shift after saving. This free tool handles the pixel math for you, entirely inside your browser, so a passport photo, a product shot, or a batch of blog images all come out the correct dimensions without a visible drop in quality.';
    $article_svg_alt = 'A large photo being scaled down to an exact pixel size';
    $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="A large image being resized down to a smaller exact size">
  <rect x="10" y="20" width="100" height="90" rx="8" fill="#fff" stroke="#0F766E" stroke-width="2"/>
  <path d="M62 20v22a6 6 0 0 0 6 6h22" fill="none" stroke="#0F766E" stroke-width="2" stroke-linejoin="round"/>
  <circle cx="34" cy="60" r="9" fill="none" stroke="#0F766E" stroke-width="1.8"/>
  <path d="M20 92l16-16 12 11 18-20 14 25" fill="none" stroke="#77C8BE" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
  <text x="60" y="128" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="700" fill="#6B7280">4000 × 3000</text>
  <path d="M120 65h28M138 57l10 8-10 8" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="160" y="45" width="46" height="40" rx="6" fill="#fff" stroke="#0F766E" stroke-width="2"/>
  <path d="M186 45v10a3 3 0 0 0 3 3h9" fill="none" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>
  <circle cx="172" cy="63" r="4" fill="none" stroke="#0F766E" stroke-width="1.4"/>
  <path d="M164 78l7-7 6 5 8-9 6 11" fill="none" stroke="#77C8BE" stroke-width="1.4" stroke-linejoin="round" stroke-linecap="round"/>
  <circle cx="200" cy="50" r="10" fill="#059669"/>
  <path d="M195 50h10M200 45v10" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
  <text x="183" y="100" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="800" fill="#111827">1080 × 1080</text>
</svg>
SVG;
    $article_sections = [
      [
        'heading' => 'What does "resize image" actually mean?',
        'body'    => 'Resizing changes the pixel dimensions of a photo — how many pixels wide and tall it is — which in turn changes its file size and how it displays on screen or in print. This is different from cropping, which removes part of the image, and different from compressing, which reduces file size at the same dimensions. This tool can set an exact width and height, scale by a percentage, or drop the photo into a ready-made preset sized for a specific platform or document.',
      ],
      [
        'heading' => 'Why resizing images matters',
        'body'    => 'A photo straight off a phone or camera is often far larger than any website, form or platform actually needs.',
        'list'    => [
          'Faster websites — a huge photo slows down page loads; resizing it to the display size cuts that down.',
          'Platform requirements — Instagram, YouTube and LinkedIn each expect specific dimensions.',
          'Form and document rules — passport photos and government portals often reject the wrong pixel size.',
          'Storage and bandwidth — smaller, correctly sized images take up less space and cost less to transfer.',
        ],
      ],
      [
        'heading' => 'How this tool works',
        'body'    => 'Everything happens on your device using the browser\'s built-in Canvas and image-decoding APIs. When you drop in a photo, it is decoded locally, redrawn at the target dimensions using high-quality interpolation, and re-encoded in the format you choose. Because the file never has to travel to a server, there is nothing to upload and nothing stored anywhere outside your session.',
      ],
      [
        'heading' => 'Resizing for specific platforms',
        'body'    => 'Rather than looking up dimensions each time, the Presets tab includes common sizes for Instagram posts and stories, Facebook posts and covers, YouTube thumbnails and banners, a WhatsApp profile photo, X (Twitter) and LinkedIn posts, Pinterest pins, A4 documents, and passport photos. Pick a preset and the tool scales and pads the image to fit — no manual calculation required.',
      ],
      [
        'heading' => 'Resizing without losing visible quality',
        'body'    => 'Some quality loss is unavoidable any time an image is made smaller and re-compressed, but it can be kept invisible to the eye. Keep the quality slider around 80–90%, avoid enlarging a photo far beyond its original size, and leave "Keep aspect ratio" turned on so the image isn\'t stretched. The Sharpen option can help recover a touch of crispness after a large reduction.',
      ],
      [
        'heading' => 'Batch resizing',
        'body'    => 'Upload multiple files at once and the same settings apply to every image in the batch. Each file shows its own progress and result, and the whole set can be downloaded together as a single ZIP file — useful for preparing a folder of product photos or a gallery of blog images in one pass.',
      ],
    ];
    require __DIR__ . '/../components/tool-article.php';
  ?>

  <?php
    $faq_eyebrow = 'Still curious?';
    $faq_heading = 'Frequently asked questions';
    $faq_id      = 'faq';
    $tool_faqs = [
      ['q' => 'Is this Resize Image tool really free?', 'a' => 'Yes. There are no hidden fees, watermarks, or account requirements — resize as many images as you like.'],
      ['q' => 'Are my photos uploaded to a server?', 'a' => 'No. Every resize happens locally in your browser. Files are never transmitted anywhere.'],
      ['q' => 'Will resizing reduce image quality?', 'a' => 'Some quality change is inherent to any resize, but it stays visually invisible if you keep the quality slider around 80–90% and avoid stretching the image far beyond its original size.'],
      ['q' => 'What image formats can I resize?', 'a' => 'JPG, PNG, WebP, AVIF, BMP, GIF and TIFF can be uploaded, and you can export as JPEG, PNG or WebP.'],
      ['q' => 'Can I resize an image to an exact pixel size?', 'a' => 'Yes — use the Pixels tab, enter a width and height, and toggle "Keep aspect ratio" off if you need an exact, non-proportional size.'],
      ['q' => 'How do I resize a photo for a passport application?', 'a' => 'Choose the Passport Photo preset, which sets standard square dimensions; check your specific country\'s exact size and background requirements before submitting.'],
      ['q' => 'Can I resize multiple images at once?', 'a' => 'Yes, upload several files at once for batch resizing, then download each individually or as a single ZIP file.'],
      ['q' => 'What is the difference between resizing and compressing?', 'a' => 'Resizing changes the pixel dimensions of an image; compressing reduces file size at the same dimensions by adjusting encoding quality.'],
      ['q' => 'Can I make an image bigger without it looking blurry?', 'a' => 'You can enlarge an image, but pixels have to be invented through interpolation, so quality loss becomes more visible the further past the original size you go.'],
      ['q' => 'How do I keep a transparent background when resizing a PNG?', 'a' => 'Select "Transparent" under Background before resizing, and keep PNG or WebP as the output format, since JPEG does not support transparency.'],
      ['q' => 'Does this tool work on mobile phones?', 'a' => 'Yes, the interface and processing both work on modern mobile browsers, and you can upload photos directly from your phone\'s gallery.'],
      ['q' => 'Does the output image have a watermark?', 'a' => 'No. Your downloaded file has no watermark, logo or branding added to it.'],
    ];
    require __DIR__ . '/../components/tool-faq.php';
  ?>

  <?php
    $related_eyebrow = 'Keep going';
    $related_heading = 'Related tools';
    $related_sub     = 'More free image tools that pair well with Resize Image.';
    $related_id      = 'related-tools';
    $related_tools = [
      ['name' => 'Image Size Increaser', 'desc' => 'Pad a file up to an exact KB or MB size.', 'icon' => 'image-size-increaser', 'href' => '/image-size-increaser'],
      ['name' => 'Compress Image',       'desc' => 'Shrink an image down to an exact target size.', 'icon' => 'compress',              'href' => '/compress-image'],
      ['name' => 'Crop Image',           'desc' => 'Trim an image down to exactly what you need.',    'icon' => 'split',                  'href' => '/crop-image'],
      ['name' => 'Rotate Image',         'desc' => 'Fix sideways or upside-down photos.',              'icon' => 'rotate',                 'href' => '/rotate-image'],
      ['name' => 'Convert Image',        'desc' => 'Switch between JPG, PNG and WebP instantly.',      'icon' => 'pdf-to-jpg',              'href' => '/convert-image'],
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js" defer></script>
  <script src="/assets/js/resize-image.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/resize-image.js'); ?>" defer></script>
  <script src="/assets/js/faq.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/faq.js'); ?>" defer></script>
  <script src="/assets/js/popular-tools.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/popular-tools.js'); ?>" defer></script>
  <script src="/assets/js/main.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/main.js'); ?>" defer></script>

</body>
</html>
