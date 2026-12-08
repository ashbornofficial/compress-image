<?php
/**
 * Page: Merge Images
 * Browser-only tool that combines two or more JPG/PNG/WebP/GIF images into
 * a single image — side by side, stacked, or in an auto grid. Same
 * self-contained pattern as pages/image-to-pdf.php: upload-layout for the
 * drop screen, then a workspace app that appears once files are selected —
 * everything (reordering, rotating, layout, merging) happens client-side
 * via Canvas, so no image is ever uploaded to a server.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Merge Images Online Free — ' . SITE_NAME;
$page_description = 'Combine multiple photos into a single image in seconds — side by side, stacked, or in a grid. Free, private, no signup, no watermark.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/merge-images.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/merge-images.css'); ?>">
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
    <div id="merge-images-app">
      <?php
        $upload_tool_name = 'Merge Images';
        $upload_desc_html = 'Combine <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a>, <a href="javascript:void(0)">WebP</a> or <a href="javascript:void(0)">GIF</a> photos into one image.';
        $upload_desc_sub  = 'Side by side, stacked, or in a grid — free, private, in your browser.';
        $upload_accept    = '.jpg,.jpeg,.png,.webp,.gif';
        $upload_multiple  = true;
        $upload_cta       = 'Select images';
        require __DIR__ . '/../components/upload-layout.php';
      ?>

      <!-- WORKSPACE -->
      <div id="workspace-page">
        <div class="layout">
          <div class="main">
            <div class="main-title" id="file-name-label">Add images to merge</div>
            <div id="settings-slot-mobile"></div>

            <div class="preview-section">
              <div class="preview-title-row">
                <div class="preview-title">Your images <span style="font-weight:400">(drag to reorder)</span></div>
                <button class="btn-add-more" id="btn-add-more" type="button">
                  <i class="ti ti-plus" aria-hidden="true"></i> Add more images
                </button>
                <input type="file" id="add-more-input" accept=".jpg,.jpeg,.png,.webp,.gif" multiple style="display:none">
              </div>
              <div class="merge-grid" id="merge-grid"></div>

              <div class="merged-preview" id="merged-preview">
                <div class="preview-title">Merged preview</div>
                <div class="merged-preview-wrap">
                  <div class="merged-placeholder" id="merged-placeholder"><i class="ti ti-photo" aria-hidden="true"></i><span>Add 2 or more images to see a preview</span></div>
                  <img id="merged-img" style="display:none" alt="Merged output image">
                </div>
                <div class="preview-info">
                  <div class="preview-tag">Output size</div>
                  <div class="preview-size output" id="out-size">-</div>
                </div>
              </div>

              <div class="match-badge" id="match-badge"></div>
              <div class="stats-row" id="stats-row" style="display:none">
                <div class="stat-card"><div class="stat-val" style="color:#0F766E" id="st-count">-</div><div class="stat-label">Images</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#e8294f" id="st-orig">-</div><div class="stat-label">Total before</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#28a745" id="st-out">-</div><div class="stat-label">Merged size</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#8b5cf6" id="st-dims">-</div><div class="stat-label">Dimensions</div></div>
              </div>
            </div>
            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Merge Images</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Pick a layout, spacing and background. The preview updates instantly, right here in your browser.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing...</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Done! Images merged</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your image is ready.</p>
                <button class="btn-again" id="btn-again" type="button">Merge another set</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-main" disabled type="button">
                <span id="btn-label">Merge Images</span>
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
            <div class="setting-label">Layout</div>
            <div class="fmt-group">
              <button class="fmt-btn active" data-layout="horizontal" type="button"><i class="ti ti-columns" aria-hidden="true"></i> Side by side</button>
              <button class="fmt-btn" data-layout="vertical" type="button"><i class="ti ti-rows" aria-hidden="true"></i> Stacked</button>
              <button class="fmt-btn" data-layout="grid" type="button"><i class="ti ti-grid-dots" aria-hidden="true"></i> Grid</button>
            </div>
          </div>
          <div class="setting-card" id="align-card">
            <div class="setting-label">Alignment</div>
            <div class="fmt-group">
              <button class="fmt-btn" data-align="start" type="button">Start</button>
              <button class="fmt-btn active" data-align="center" type="button">Center</button>
              <button class="fmt-btn" data-align="end" type="button">End</button>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Spacing</div>
            <div class="fmt-group">
              <button class="fmt-btn active" data-spacing="none" type="button">None</button>
              <button class="fmt-btn" data-spacing="small" type="button">Small</button>
              <button class="fmt-btn" data-spacing="large" type="button">Large</button>
            </div>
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
            <p class="bg-hint">Fills any gaps left when images differ in size.</p>
          </div>
        </div>
      </template>
    </div>

    <?php
      $features_eyebrow = 'Why use this tool';
      $features_heading = 'Built for quick, flexible merging';
      $features_sub     = 'Everything you need to combine photos into one image, without the hassle.';
      $features_id      = 'features';
      $features = [
        [
          'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
          'title' => 'Instant Preview',
          'desc'  => 'See the merged result update live as you adjust layout and spacing.',
        ],
        [
          'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Secure',
          'desc'  => 'Everything runs locally in your browser, so your images are never uploaded anywhere.',
        ],
        [
          'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Free',
          'desc'  => 'Merge as many images as you like — no signup, no subscription, no paywall.',
        ],
        [
          'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5M12 13v7" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
          'title' => 'No Watermark',
          'desc'  => 'Your merged image is clean — no logo, no branding, no watermark added.',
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
      $howto_heading = 'How to use Merge Images';
      $howto_id      = 'how-to-use';
      $howto_steps = [
        ['title' => 'Upload your images',    'desc' => 'Drag and drop or choose two or more JPG, PNG, WebP or GIF files.'],
        ['title' => 'Arrange and style',     'desc' => 'Drag to reorder, rotate any image, then pick a layout, spacing and background.'],
        ['title' => 'Click Merge Images',    'desc' => 'Hit the button and the tool combines everything instantly in your browser.'],
        ['title' => 'Download the new file', 'desc' => 'Save the merged image straight to your device — ready to use anywhere.'],
      ];
      require __DIR__ . '/../components/tool-how-to.php';
    ?>

    <?php
      $article_eyebrow = 'Learn more';
      $article_heading = 'Merge Images: the complete guide';
      $article_id      = 'article';
      $article_intro   = 'Sometimes one photo does not tell the whole story — a before-and-after, a set of product shots, or a handful of screenshots all make more sense side by side. Merge Images was built to combine any number of pictures into a single file in seconds, without installing any software or sending a single file to a server.';
      $article_svg_alt = 'Merge Images';
      $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Three separate photos combining into one merged image">
  <rect x="10" y="34" width="44" height="56" rx="7" fill="#fff" stroke="#77C8BE" stroke-width="1.6" transform="rotate(-8 32 62)"/>
  <rect x="10" y="70" width="44" height="56" rx="7" fill="#fff" stroke="#77C8BE" stroke-width="1.6" transform="rotate(8 32 98)"/>
  <rect x="22" y="52" width="44" height="56" rx="7" fill="#fff" stroke="#0F766E" stroke-width="1.9"/>
  <circle cx="38" cy="70" r="6" fill="none" stroke="#0F766E" stroke-width="1.5"/>
  <path d="M28 94l9-9 8 7 11-13 8 15" fill="none" stroke="#77C8BE" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"/>
  <path d="M86 80h30M108 72l10 8-10 8" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="140" y="40" width="34" height="80" rx="7" fill="#fff" stroke="#059669" stroke-width="2"/>
  <rect x="176" y="40" width="34" height="80" rx="7" fill="#fff" stroke="#059669" stroke-width="2"/>
  <circle cx="157" cy="60" r="5.5" fill="none" stroke="#059669" stroke-width="1.6"/>
  <circle cx="193" cy="60" r="5.5" fill="none" stroke="#059669" stroke-width="1.6"/>
  <path d="M146 100l7-8 6 5 8-10 7 13" fill="none" stroke="#6EE7B7" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/>
  <path d="M182 100l7-8 6 5 8-10 7 13" fill="none" stroke="#6EE7B7" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/>
</svg>
SVG;
      $article_sections = [
        [
          'heading' => 'What is Merge Images?',
          'body'    => [
            'Merge Images is a browser-based tool that combines two or more JPG, PNG, WebP or GIF files into a single image — placed side by side, stacked one above another, or arranged automatically in a grid — so a whole set of photos ends up as one shareable file instead of many.',
            'Because everything runs inside your own browser using the HTML5 Canvas API, no file is ever uploaded to a server. You choose your images, arrange and style them, and the whole process happens on your own device — there is no queue, no waiting on a remote server, and no risk of your photos sitting on someone else\'s storage.',
            'Under the hood, the tool draws each picture onto a single in-memory canvas sized to fit your chosen layout, spacing and alignment, then re-encodes that canvas back into a downloadable file.',
          ],
        ],
        [
          'heading' => 'When should you use it?',
          'body'    => 'Combining images into one file solves a handful of everyday annoyances that come up whenever more than one picture needs to be viewed or shared together.',
          'list'    => [
            'You want a before-and-after comparison as a single image instead of two separate files.',
            'You have several product photos and need one clean image for a listing or social post.',
            'A form, chat or email only accepts a single image attachment, but you have more than one to send.',
            'You took a few screenshots and want them stacked in order as one reference image.',
            'You want a simple photo grid or collage without opening a full design app.',
          ],
        ],
        [
          'heading' => 'The benefits',
          'body'    => 'Desktop photo editors can combine images too, but that usually means opening a full application and manually placing each picture. A dedicated online tool keeps things far simpler:',
          'list'    => [
            'Drop in as many images as you need and drag them into the exact order you want.',
            'Choose side-by-side, stacked, or an automatic grid layout in one click.',
            'Control spacing, alignment and background color so the result looks clean either way.',
            'Nothing leaves your device, so private photos and documents stay private throughout.',
            'Completely free, with no watermark added to your output file.',
          ],
        ],
        [
          'heading' => 'Supported formats',
          'body'    => 'Merge Images accepts JPG, PNG, WebP and GIF files as input, and you can freely mix formats in the same merge. A JPG output is always flattened onto the background color you choose, since JPG has no transparency. Choosing PNG-style transparent background keeps any gaps between differently sized images see-through instead of filled in.',
        ],
        [
          'heading' => 'Common mistakes to avoid',
          'body'    => 'A little care goes a long way when merging images:',
          'list'    => [
            'Forgetting to check image order before merging — drag thumbnails into place first, since the download happens instantly.',
            'Mixing very different image sizes in side-by-side mode without picking a background color, which can leave odd gaps.',
            'Leaving a sideways photo un-rotated, which looks fine as a thumbnail but reads wrong once merged.',
            'Choosing grid layout for just two images, when side-by-side or stacked usually looks cleaner.',
          ],
        ],
        [
          'heading' => 'Tips for best results',
          'body'    => 'A few small habits make the whole process smoother:',
          'list'    => [
            'Use side-by-side for comparisons and stacked for a vertical sequence like screenshots.',
            'Use grid layout once you have four or more images of similar size.',
            'Pick a background color that matches where the merged image will be used.',
            'Rotate any sideways photo before merging rather than after — it is much quicker to fix here.',
            'Keep your original photos in case you want to rebuild the merge later with different settings.',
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
        ['q' => 'Is Merge Images really free to use?', 'a' => 'Yes. The tool is completely free, with no signup, no watermark and no limit on how many images you merge.'],
        ['q' => 'Are my images kept private and secure?', 'a' => 'Yes. Your images are processed entirely inside your own browser using JavaScript — they are never uploaded to any server, so they stay on your device the whole time.'],
        ['q' => 'What image formats can I upload?', 'a' => 'You can upload JPG, PNG, WebP or GIF files, and mix formats in the same merge.'],
        ['q' => 'How many images can I merge at once?', 'a' => 'You can add as many images as you like — two, ten, or more.'],
        ['q' => 'Can I change the order of the images?', 'a' => 'Yes. Drag any thumbnail to reorder it before you merge.'],
        ['q' => 'Can I rotate an image before merging?', 'a' => 'Yes. Use the rotate button on any thumbnail to turn it 90 degrees at a time.'],
        ['q' => 'What layouts are available?', 'a' => 'You can arrange images side by side, stacked vertically, or in an automatic grid.'],
        ['q' => 'What happens if my images are different sizes?', 'a' => 'The tool aligns each image based on your chosen alignment setting and fills any remaining space with your chosen background color.'],
        ['q' => 'Does this tool work on mobile devices?', 'a' => 'Yes. It works on any modern browser on Android, iPhone, tablet or desktop — no app installation required.'],
        ['q' => 'Does the output image have a watermark?', 'a' => 'No. Your downloaded file has no watermark, logo or branding added to it.'],
        ['q' => 'Do I need to install any software or app?', 'a' => 'No installation is needed. Merge Images runs directly in your web browser.'],
        ['q' => 'Do you store or view my uploaded images?', 'a' => 'No. Since processing happens locally in your browser, we never receive, view or store your images on any server.'],
      ];
      require __DIR__ . '/../components/tool-faq.php';
    ?>

    <?php
      $related_eyebrow = 'Keep going';
      $related_heading = 'Related tools';
      $related_sub     = 'More free image tools that pair well with Merge Images.';
      $related_id      = 'related-tools';
      $related_tools = [
        ['name' => 'Image to PDF',    'desc' => 'Combine images into a single PDF file.',        'icon' => 'jpg-to-pdf', 'href' => '/image-to-pdf'],
        ['name' => 'Rotate Image',    'desc' => 'Fix sideways or upside-down photos.',            'icon' => 'rotate',     'href' => '/rotate-image'],
        ['name' => 'Crop Image',      'desc' => 'Trim an image down to exactly what you need.',   'icon' => 'split',      'href' => '/crop-image'],
        ['name' => 'Resize Image',    'desc' => 'Change dimensions without losing quality.',       'icon' => 'organize',   'href' => '/resize-image'],
        ['name' => 'Compress Image',  'desc' => 'Shrink an image down to an exact target size.',   'icon' => 'compress',   'href' => '/compress-image'],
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
  <script src="/assets/js/merge-images.js" defer></script>
  <script src="/assets/js/faq.js" defer></script>
  <script src="/assets/js/popular-tools.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>
