<?php
/**
 * Page: Image to PDF
 * Browser-only tool that combines one or more JPG/PNG/WebP/GIF images into
 * a single PDF file. Same self-contained pattern as pages/convert-image.php:
 * upload-layout for the drop screen, then a workspace app that appears once
 * files are selected — everything (reordering, rotating, PDF generation)
 * happens client-side with jsPDF, so no image is ever uploaded to a server.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Image to PDF Free — JPG, PNG to PDF Converter — ' . SITE_NAME;
$page_description = 'Turn one or more images into a single PDF document in your browser. Free, private, no signup, no watermark.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/image-to-pdf.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/image-to-pdf.css'); ?>">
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
    <div id="image-to-pdf-app">
      <?php
        $upload_tool_name = 'Image to PDF';
        $upload_desc_html = 'Turn <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a>, <a href="javascript:void(0)">WebP</a> or <a href="javascript:void(0)">GIF</a> images into a single PDF.';
        $upload_desc_sub  = 'Combine one or more images, in the order you choose — free, private, in your browser.';
        $upload_accept    = '.jpg,.jpeg,.png,.webp,.gif';
        $upload_multiple  = true;
        $upload_cta       = 'Select images';
        require __DIR__ . '/../components/upload-layout.php';
      ?>

      <!-- WORKSPACE -->
      <div id="workspace-page">
        <div class="layout">
          <div class="main">
            <div class="main-title" id="file-name-label">Add images to build your PDF</div>
            <div id="settings-slot-mobile"></div>

            <div class="preview-section">
              <div class="preview-title-row">
                <div class="preview-title">Pages <span style="font-weight:400">(drag to reorder)</span></div>
                <button class="btn-add-more" id="btn-add-more" type="button">
                  <i class="ti ti-plus" aria-hidden="true"></i> Add more images
                </button>
                <input type="file" id="add-more-input" accept=".jpg,.jpeg,.png,.webp,.gif" multiple style="display:none">
              </div>
              <div class="pages-grid" id="pages-grid"></div>

              <div class="match-badge" id="match-badge"></div>
              <div class="stats-row" id="stats-row" style="display:none">
                <div class="stat-card"><div class="stat-val" style="color:#0F766E" id="st-pages">-</div><div class="stat-label">Pages</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#e8294f" id="st-orig">-</div><div class="stat-label">Images total</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#28a745" id="st-out">-</div><div class="stat-label">PDF size</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#8b5cf6" id="st-size">-</div><div class="stat-label">Page size</div></div>
              </div>
            </div>
            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Image to PDF</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Pick a page size, orientation and margin. The tool builds your PDF right here in your browser.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing...</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Done! PDF ready</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your PDF is ready.</p>
                <button class="btn-again" id="btn-again" type="button">Start over</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-main" disabled type="button">
                <span id="btn-label">Convert to PDF</span>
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
            <div class="setting-label">Page size</div>
            <div class="fmt-group">
              <button class="fmt-btn active" data-size="a4" type="button">A4</button>
              <button class="fmt-btn" data-size="letter" type="button">Letter</button>
              <button class="fmt-btn" data-size="fit" type="button">Fit image</button>
            </div>
          </div>
          <div class="setting-card" id="orientation-card">
            <div class="setting-label">Orientation</div>
            <div class="fmt-group">
              <button class="fmt-btn active" data-orient="auto" type="button">Auto</button>
              <button class="fmt-btn" data-orient="portrait" type="button">Portrait</button>
              <button class="fmt-btn" data-orient="landscape" type="button">Landscape</button>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Margin</div>
            <div class="fmt-group">
              <button class="fmt-btn" data-margin="none" type="button">None</button>
              <button class="fmt-btn active" data-margin="small" type="button">Small</button>
              <button class="fmt-btn" data-margin="large" type="button">Large</button>
            </div>
          </div>
        </div>
      </template>
    </div>

    <?php
      $features_eyebrow = 'Why use this tool';
      $features_heading = 'Built for quick, reliable PDFs';
      $features_sub     = 'Everything you need to turn photos into a document, without the hassle.';
      $features_id      = 'features';
      $features = [
        [
          'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
          'title' => 'Fast Processing',
          'desc'  => 'Your images are laid out and combined into a PDF in seconds.',
        ],
        [
          'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Secure',
          'desc'  => 'Everything runs locally in your browser, so your images are never uploaded anywhere.',
        ],
        [
          'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Free',
          'desc'  => 'Combine as many images as you like — no signup, no subscription, no paywall.',
        ],
        [
          'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5M12 13v7" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
          'title' => 'No Watermark',
          'desc'  => 'Your PDF is clean — no logo, no branding, no watermark added.',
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
      $howto_heading = 'How to use Image to PDF';
      $howto_id      = 'how-to-use';
      $howto_steps = [
        ['title' => 'Upload your images',      'desc' => 'Drag and drop or choose one or more JPG, PNG, WebP or GIF files.'],
        ['title' => 'Arrange the pages',       'desc' => 'Drag pages into order, rotate any image, or add more before converting.'],
        ['title' => 'Click Convert to PDF',    'desc' => 'Pick a page size, orientation and margin, then hit the button.'],
        ['title' => 'Download the PDF',        'desc' => 'Save your combined PDF straight to your device — ready to share.'],
      ];
      require __DIR__ . '/../components/tool-how-to.php';
    ?>

    <?php
      $article_eyebrow = 'Learn more';
      $article_heading = 'Image to PDF: the complete guide';
      $article_id      = 'article';
      $article_intro   = 'Photos are easy to take but awkward to send as a set — a form or an email often expects one tidy file, not five loose pictures. Image to PDF was built to combine any number of photos or scans into a single, properly ordered PDF document in seconds, without installing any software or sending a single file to a server.';
      $article_svg_alt = 'Image to PDF';
      $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Several image files being combined into one PDF document">
  <rect x="14" y="30" width="46" height="60" rx="6" fill="#fff" stroke="#77C8BE" stroke-width="1.6" transform="rotate(-6 37 60)"/>
  <rect x="30" y="40" width="46" height="60" rx="6" fill="#fff" stroke="#0F766E" stroke-width="1.8"/>
  <circle cx="45" cy="58" r="6" fill="none" stroke="#0F766E" stroke-width="1.5"/>
  <path d="M35 82l9-9 8 7 11-13 8 15" fill="none" stroke="#77C8BE" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"/>
  <path d="M92 78h30M114 70l10 8-10 8" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="144" y="32" width="62" height="96" rx="8" fill="#fff" stroke="#0F766E" stroke-width="2"/>
  <path d="M188 32v16a4 4 0 0 0 4 4h14" fill="none" stroke="#0F766E" stroke-width="2" stroke-linejoin="round"/>
  <line x1="156" y1="70" x2="194" y2="70" stroke="#D5F0EB" stroke-width="4" stroke-linecap="round"/>
  <line x1="156" y1="84" x2="194" y2="84" stroke="#D5F0EB" stroke-width="4" stroke-linecap="round"/>
  <line x1="156" y1="98" x2="180" y2="98" stroke="#D5F0EB" stroke-width="4" stroke-linecap="round"/>
  <circle cx="198" cy="38" r="11" fill="#059669"/>
  <path d="M193 38h10M198 33v10" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
  <text x="175" y="120" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="12" font-weight="800" fill="#111827">.PDF</text>
</svg>
SVG;
      $article_sections = [
        [
          'heading' => 'What is Image to PDF?',
          'body'    => [
            'Image to PDF is a browser-based tool that combines one or more JPG, PNG, WebP or GIF files into a single, ordered PDF document, so a whole set of photos or scans can be shared, printed or archived as one file instead of many.',
            'Because everything runs inside your own browser using the HTML5 Canvas API and a client-side PDF library, no image is ever uploaded to a server. You choose your images, arrange them, pick a page size, and the whole document is assembled on your own device — no queue, no waiting on a remote server, and no risk of your photos sitting on someone else\'s storage.',
            'Under the hood, the tool draws each picture onto an in-memory canvas — rotating it first if you asked it to — and then places that canvas onto its own page in the PDF, sized and centered according to the page size, orientation and margin you chose.',
          ],
        ],
        [
          'heading' => 'When should you use it?',
          'body'    => 'Turning images into a PDF solves a handful of everyday annoyances that come up whenever more than one picture needs to travel together as a single file.',
          'list'    => [
            'A form, portal or email only accepts a single PDF attachment, but you have several photos to submit.',
            'You scanned or photographed multiple pages of a document and need them in the right reading order.',
            'You want one shareable file instead of a folder of loose images for a report, receipt set or ID upload.',
            'A printer or archive expects a proper document rather than a batch of separate image files.',
            'You need to quickly rotate a sideways photo before it goes into the final file.',
          ],
        ],
        [
          'heading' => 'The benefits',
          'body'    => 'Desktop office suites can build a PDF from images too, but that usually means opening an application, inserting pictures one at a time, and fighting with page setup. A dedicated online tool keeps things far simpler:',
          'list'    => [
            'Drop in as many images as you need and drag them into the exact order you want.',
            'Rotate any page, remove one, or add more images without starting over.',
            'Choose A4, Letter or a page that exactly fits each image, with the margin you prefer.',
            'Nothing leaves your device, so private photos and documents stay private throughout.',
            'Completely free, with no watermark added to your output file.',
          ],
        ],
        [
          'heading' => 'Supported formats',
          'body'    => 'Image to PDF accepts JPG, PNG, WebP and GIF files as input, and always outputs a standard PDF document. JPG and PNG are the most common choices for photos and scans, WebP works well for images saved from the web, and a GIF is used as a single still frame. Any transparent areas in a PNG or WebP are filled with white so the page still looks correct once printed.',
        ],
        [
          'heading' => 'Common mistakes to avoid',
          'body'    => 'A little care goes a long way when combining images into a PDF:',
          'list'    => [
            'Forgetting to check page order before converting — drag pages into place first, since the download happens instantly.',
            'Leaving a sideways photo un-rotated, which looks fine as a thumbnail but reads wrong once printed as a page.',
            'Picking "Fit image" for a mixed batch of very different image sizes, which can produce oddly sized pages.',
            'Using a large margin with small images, which can make the picture look tiny in the middle of the page.',
          ],
        ],
        [
          'heading' => 'Tips for best results',
          'body'    => 'A few small habits make the whole process smoother:',
          'list'    => [
            'Use A4 or Letter with Auto orientation for a normal, print-ready document.',
            'Use "Fit image" when you want each page sized exactly to its picture, with no white border.',
            'Rotate any sideways photo before converting rather than after — it is much quicker to fix here than in a PDF reader.',
            'Add all your images first, then drag them into final order, so you only convert once.',
            'Keep your original photos in case you want to rebuild the PDF later with different settings.',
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
        ['q' => 'Is Image to PDF really free to use?', 'a' => 'Yes. The tool is completely free, with no signup, no watermark and no limit on how many images you combine.'],
        ['q' => 'Are my images kept private and secure?', 'a' => 'Yes. Your images are processed entirely inside your own browser using JavaScript — they are never uploaded to any server, so they stay on your device the whole time.'],
        ['q' => 'What image formats can I upload?', 'a' => 'You can upload JPG, PNG, WebP or GIF files, and mix formats in the same PDF.'],
        ['q' => 'Can I change the order of the pages?', 'a' => 'Yes. Drag any page thumbnail to reorder it before you convert.'],
        ['q' => 'Can I rotate an image before converting?', 'a' => 'Yes. Use the rotate button on any page thumbnail to turn it 90 degrees at a time.'],
        ['q' => 'What page sizes are supported?', 'a' => 'You can choose A4, Letter, or "Fit image" to size each page exactly to its picture.'],
        ['q' => 'Does this tool work on mobile devices?', 'a' => 'Yes. It works on any modern browser on Android, iPhone, tablet or desktop — no app installation required.'],
        ['q' => 'Will converting my images reduce their quality?', 'a' => 'Images are placed at high quality, so the PDF looks close to the original photo at any reasonable page size.'],
        ['q' => 'What happens to transparent areas in a PNG or WebP?', 'a' => 'Transparent areas are filled with white so the page still looks correct once printed or viewed.'],
        ['q' => 'Does the output PDF have a watermark?', 'a' => 'No. Your downloaded file has no watermark, logo or branding added to it.'],
        ['q' => 'Do I need to install any software or app?', 'a' => 'No installation is needed. Image to PDF runs directly in your web browser.'],
        ['q' => 'Do you store or view my uploaded images?', 'a' => 'No. Since processing happens locally in your browser, we never receive, view or store your images on any server.'],
      ];
      require __DIR__ . '/../components/tool-faq.php';
    ?>

    <?php
      $related_eyebrow = 'Keep going';
      $related_heading = 'Related tools';
      $related_sub     = 'More free image tools that pair well with Image to PDF.';
      $related_id      = 'related-tools';
      $related_tools = [
        ['name' => 'Convert Image',          'desc' => 'Switch a photo between JPG, PNG and WebP.',        'icon' => 'jpg-to-pdf',             'href' => '/convert-image'],
        ['name' => 'Compress Image',         'desc' => 'Shrink an image down to an exact target size.',     'icon' => 'compress',              'href' => '/compress-image'],
        ['name' => 'Resize Image',           'desc' => 'Change dimensions without losing quality.',          'icon' => 'organize',               'href' => '/resize-image'],
        ['name' => 'Rotate Image',           'desc' => 'Fix sideways or upside-down photos.',                 'icon' => 'rotate',                 'href' => '/rotate-image'],
        ['name' => 'Merge Images',           'desc' => 'Combine several photos into one image.',             'icon' => 'split',                  'href' => '/merge-images'],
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" defer></script>
  <script src="/assets/js/image-to-pdf.js" defer></script>
  <script src="/assets/js/faq.js" defer></script>
  <script src="/assets/js/popular-tools.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
