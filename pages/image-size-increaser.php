<?php
/**
 * Page: Image Size Increaser
 * Uploads to /api/image-size-increaser.php, which performs all image
 * processing server-side and returns the padded file for download.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helper.php';

$page_title       = 'Image Size Increaser Online Free — ' . SITE_NAME;
$page_description = 'Increase your image file to an exact KB or MB size. Free, private, no signup, no watermark.';
$isi_csrf_token    = isi_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
  <link rel="stylesheet" href="/assets/css/image-size-increaser.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/image-size-increaser.css'); ?>">
  <link rel="stylesheet" href="/assets/css/tool-article.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/tool-article.css'); ?>">
  <link rel="stylesheet" href="/assets/css/cta-banner.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/cta-banner.css'); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <?php require __DIR__ . '/../components/header.php'; ?>

  <main id="main-content">
    <div id="image-size-increaser-app" data-csrf-token="<?php echo htmlspecialchars($isi_csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
      <?php
        $upload_tool_name = 'Image Size Increaser';
        $upload_desc_html = 'Increase <a href="javascript:void(0)">JPG</a>, <a href="javascript:void(0)">PNG</a> or <a href="javascript:void(0)">WebP</a> to an exact target size.';
        $upload_desc_sub  = 'Pad your image file to any KB or MB — free, fast, and private.';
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
                    <div class="preview-placeholder" id="out-placeholder"><i class="ti ti-photo-up" aria-hidden="true"></i><span>Output</span></div>
                    <img id="out-img" style="display:none" alt="Increased output image">
                  </div>
                  <div class="preview-info">
                    <div class="preview-tag">Increased</div>
                    <div class="preview-size output" id="out-size">-</div>
                  </div>
                </div>
              </div>
              <div class="match-badge" id="match-badge"></div>
              <div class="stats-row" id="stats-row" style="display:none">
                <div class="stat-card"><div class="stat-val" style="color:#e8294f" id="st-orig">-</div><div class="stat-label">Original</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#28a745" id="st-out">-</div><div class="stat-label">Output</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#f59e0b" id="st-inc">-</div><div class="stat-label">Increased</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#8b5cf6" id="st-added">-</div><div class="stat-label">Added</div></div>
              </div>
            </div>
            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Increase Image Size</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Set your desired target file size and output format. The tool will pad your image file to exactly match the target size.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing...</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Done! Size increased</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your image is ready.</p>
                <button class="btn-again" id="btn-again" type="button">Increase another image</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-main" disabled type="button">
                <span id="btn-label">Increase Size</span>
                <span class="btn-icon-wrap" id="btn-icon-wrap"><i class="ti ti-arrow-right" aria-hidden="true"></i></span>
              </button>
              <div class="privacy-note">
                <i class="ti ti-shield-lock" aria-hidden="true" style="vertical-align:-2px;margin-right:3px"></i>
                Processed securely &amp; deleted immediately
              </div>
            </div>
          </div>
        </div>
      </div>

      <template id="settings-block-template">
        <div class="settings-block" id="settings-block">
          <div class="setting-card">
            <div class="setting-label">Target size</div>
            <div class="target-row">
              <input type="number" class="target-input" id="target-size" value="500" min="1" max="100000">
              <div class="unit-group">
                <button class="unit-btn active" data-unit="kb" type="button">KB</button>
                <button class="unit-btn" data-unit="mb" type="button">MB</button>
              </div>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Output format</div>
            <div class="fmt-group">
              <button class="fmt-btn active" data-fmt="image/jpeg" type="button">JPEG</button>
              <button class="fmt-btn" data-fmt="image/webp" type="button">WebP</button>
            </div>
          </div>
        </div>
      </template>

      <canvas id="work-canvas" style="display:none"></canvas>
    </div>

    <?php
      $features_eyebrow = 'Why use this tool';
      $features_heading = 'Built for quick, reliable results';
      $features_sub     = 'Everything you need to hit an exact file size, without the hassle.';
      $features_id      = 'features';
      $features = [
        [
          'icon'  => '<path d="M13 2 4 14h7l-1 8 10-13h-7l1-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" fill="none"/>',
          'title' => 'Fast Processing',
          'desc'  => 'Your image is padded to the target size in seconds, right as you click.',
        ],
        [
          'icon'  => '<path d="M12 2 4 5.5v6c0 6 3.4 9.7 8 10.5 4.6-.8 8-4.5 8-10.5v-6L12 2Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M9 12l2 2 4-4" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Secure',
          'desc'  => 'Processed over an encrypted connection and permanently deleted from our server right after.',
        ],
        [
          'icon'  => '<circle cx="12" cy="12" r="9" stroke="#0F766E" stroke-width="1.8" fill="none"/><path d="M9 12.5l2 2 4-4.5" stroke="#0F766E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
          'title' => 'Free',
          'desc'  => 'Increase as many images as you like — no signup, no subscription, no paywall.',
        ],
        [
          'icon'  => '<path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round" fill="none"/><path d="M4 8.5 12 13l8-4.5M12 13v7" stroke="#0F766E" stroke-width="1.6" stroke-linejoin="round"/>',
          'title' => 'No Watermark',
          'desc'  => 'Your output image is clean — no logo, no branding, no watermark added.',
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
      $howto_heading = 'How to use Image Size Increaser';
      $howto_id      = 'how-to-use';
      $howto_steps = [
        ['title' => 'Upload your image',      'desc' => 'Drag and drop or choose a JPG, PNG or WebP file from your device.'],
        ['title' => 'Enter the target size',  'desc' => 'Type the exact KB or MB size you need your final image to reach.'],
        ['title' => 'Click the process button', 'desc' => 'Hit "Increase Size" and the tool pads your file to the target instantly.'],
        ['title' => 'Download the output image', 'desc' => 'Save the resized file straight to your device — ready to upload anywhere.'],
      ];
      require __DIR__ . '/../components/tool-how-to.php';
    ?>

    <?php
      $article_eyebrow = 'Learn more';
      $article_heading = 'Image Size Increaser: the complete guide';
      $article_id      = 'article';
      $article_intro   = 'Most tools online help you shrink an image — but sometimes you need the opposite. Certain government portals, exam-board upload forms and job application systems reject a file for being too small, and demand a minimum size in KB or MB before they will accept it. Image Size Increaser was built to solve exactly that problem, quickly and without installing any software.';
      $article_svg_alt = 'Image Size Increaser';
      $article_svg     = <<<'SVG'
<svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="A small image file growing to a larger target file size">
  <rect x="18" y="55" width="46" height="58" rx="6" fill="#fff" stroke="#0F766E" stroke-width="1.8"/>
  <path d="M52 55v14a4 4 0 0 0 4 4h8" fill="none" stroke="#0F766E" stroke-width="1.8" stroke-linejoin="round"/>
  <circle cx="34" cy="86" r="5" fill="none" stroke="#0F766E" stroke-width="1.6"/>
  <path d="M22 104l10-10 8 7 12-14 8 17" fill="none" stroke="#77C8BE" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/>
  <text x="41" y="128" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="700" fill="#6B7280">120 KB</text>
  <path d="M78 84h30M100 76l10 8-10 8" fill="none" stroke="#0F766E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  <rect x="140" y="34" width="66" height="82" rx="8" fill="#fff" stroke="#0F766E" stroke-width="2"/>
  <path d="M186 34v18a5 5 0 0 0 5 5h15" fill="none" stroke="#0F766E" stroke-width="2" stroke-linejoin="round"/>
  <circle cx="160" cy="72" r="7" fill="none" stroke="#0F766E" stroke-width="1.8"/>
  <path d="M146 100l14-14 11 10 17-19 12 23" fill="none" stroke="#77C8BE" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
  <circle cx="196" cy="42" r="11" fill="#059669"/>
  <path d="M191 42h10M196 37v10" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
  <text x="173" y="132" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="12" font-weight="800" fill="#111827">500 KB</text>
</svg>
SVG;
      $article_sections = [
        [
          'heading' => 'What is Image Size Increaser?',
          'body'    => [
            'Image Size Increaser is a tool that pads a JPG, PNG or WebP file so its size in KB or MB matches an exact target you set. Unlike compression tools, it does not shrink or degrade the picture — it adds harmless extra data to the file so the file size grows to the number you need, while the image itself still opens and displays normally.',
            'You choose a file, pick a target size and format, and the tool processes it on our server over an encrypted connection and sends the result straight back to you. Your image is only ever held for the moment it takes to process, then it is permanently deleted — there is no queue, no account, and no image left sitting in storage afterward.',
            'Under the hood, the tool first re-encodes your picture at high quality in your chosen output format, then appends extra bytes until the file lands exactly on your target size. Because this padding lives outside the actual pixel data, opening the file in any photo viewer, browser or upload form shows the same picture you started with.',
          ],
        ],
        [
          'heading' => 'When should you use it?',
          'body'    => 'This tool is most useful whenever an online form checks a minimum file size instead of a maximum one — a rule that trips people up far more often than you would expect, because almost every other tool online is built to shrink files, not grow them.',
          'list'    => [
            'Government or exam portals (like scholarship, recruitment or admission forms) that reject photos or signatures below a set KB size.',
            'University or job application systems asking for a document image within a specific size range.',
            'Testing an upload form\'s size validation during web development or QA.',
            'Meeting a client or vendor\'s file-size requirement before sending assets.',
            'Matching a minimum size requirement set by a printing service or stock photo marketplace.',
          ],
        ],
        [
          'heading' => 'The benefits',
          'body'    => 'Increasing a file\'s size manually with desktop software is fiddly and often changes the image quality as a side effect, since most editors only expose quality or compression sliders rather than a direct file-size target. A dedicated online tool keeps things far simpler:',
          'list'    => [
            'Reach an exact KB or MB target instead of guessing with export-quality sliders.',
            'No visible change to the image — it looks identical to the original once opened.',
            'Nothing leaves your device, so private photos and documents stay private throughout.',
            'Completely free, with no watermark added to your output file.',
            'Works the same way every time, so repeat uploads to the same portal stay consistent.',
          ],
        ],
        [
          'heading' => 'Supported formats',
          'body'    => 'Image Size Increaser accepts JPG, PNG and WebP files as input, and lets you export the padded result as JPEG or WebP. Both output formats are widely supported by browsers, apps and upload portals, so you can pick whichever one the destination form expects. JPEG remains the safest default when a form\'s accepted format isn\'t explicitly stated, since it is the most universally recognised image format across older and newer systems alike. WebP is a good alternative when a portal specifically lists it as accepted, since it can hold the same visual quality in a smaller base file before padding is applied.',
        ],
        [
          'heading' => 'Common mistakes to avoid',
          'body'    => 'A little care goes a long way when you\'re trying to satisfy a strict upload form:',
          'list'    => [
            'Confusing KB and MB — a form asking for "at least 200 KB" is a very different target from "at least 200 MB".',
            'Ignoring pixel-dimension rules while focusing only on file size — some forms check both at once.',
            'Re-uploading the same padded file to a different portal that expects a different exact size.',
            'Forgetting to keep the original image safe before experimenting with a new target size.',
          ],
        ],
        [
          'heading' => 'Tips for best results',
          'body'    => 'A few small habits make the whole process smoother:',
          'list'    => [
            'Double-check whether the form wants a minimum size in KB or MB before you set your target — the two units aren\'t interchangeable.',
            'If a portal also checks maximum dimensions in pixels, increase the file size first and confirm the width/height still meets the rules.',
            'Keep a copy of your original file in case you need to start over with a different target size.',
            'If your form is strict about format, set the output to JPEG for the smallest, most compatible file, or WebP for slightly better efficiency.',
            'Set your target a little above the stated minimum (for example, 505 KB for a "500 KB minimum" rule) to leave a small safety margin.',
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
        ['q' => 'Is Image Size Increaser really free to use?', 'a' => 'Yes. The tool is completely free, with no signup, no watermark and no limit on how many images you increase.'],
        ['q' => 'Are my images kept private and secure?', 'a' => 'Yes. Your image is sent over an encrypted connection, processed on our server, and permanently deleted immediately afterward. We never view, share or keep your files.'],
        ['q' => 'What image formats are supported?', 'a' => 'You can upload JPG, PNG or WebP files, and export the result as JPEG or WebP.'],
        ['q' => 'Does this tool work on mobile devices?', 'a' => 'Yes. It works on any modern browser on Android, iPhone, tablet or desktop — no app installation required.'],
        ['q' => 'Will increasing the file size blur or damage my image?', 'a' => 'No. The tool adds extra data to the file rather than changing the pixels, so the image you see stays visually the same as the original.'],
        ['q' => 'Why would I need to increase an image\'s file size in the first place?', 'a' => 'Some upload forms — like exam boards, government portals or job applications — reject files that are smaller than a required minimum size in KB or MB. This tool helps you clear that requirement.'],
        ['q' => 'Is there a limit to how much I can increase the file size?', 'a' => 'You can set a target of up to 100,000 KB (roughly 100 MB), which covers virtually every upload form\'s requirement.'],
        ['q' => 'Does the output image have a watermark?', 'a' => 'No. Your downloaded file has no watermark, logo or branding added to it.'],
        ['q' => 'Do I need to install any software or app?', 'a' => 'No installation is needed. Image Size Increaser runs directly in your web browser.'],
        ['q' => 'Can I choose between KB and MB as my target unit?', 'a' => 'Yes. You can switch between KB and MB with a single click before processing your image.'],
        ['q' => 'Which output format should I pick, JPEG or WebP?', 'a' => 'JPEG is the safest choice for compatibility with almost any upload form, while WebP can offer slightly better efficiency if the destination site accepts it.'],
        ['q' => 'Do you store or view my uploaded images?', 'a' => 'No. Your image is processed automatically and deleted from our server immediately afterward — nobody views or stores it.'],
      ];
      require __DIR__ . '/../components/tool-faq.php';
    ?>

    <?php
      $related_eyebrow = 'Keep going';
      $related_heading = 'Related tools';
      $related_sub     = 'More free image tools that pair well with Image Size Increaser.';
      $related_id      = 'related-tools';
      $related_tools = [
        ['name' => 'Compress Image',  'desc' => 'Shrink an image down to an exact target size.', 'icon' => 'compress',              'href' => '/compress-image'],
        ['name' => 'Resize Image',    'desc' => 'Change dimensions without losing quality.',       'icon' => 'organize',               'href' => '/resize-image'],
        ['name' => 'Crop Image',      'desc' => 'Trim an image down to exactly what you need.',    'icon' => 'split',                  'href' => '/crop-image'],
        ['name' => 'Rotate Image',    'desc' => 'Fix sideways or upside-down photos.',              'icon' => 'rotate',                 'href' => '/rotate-image'],
        ['name' => 'Convert Image',   'desc' => 'Switch between JPG, PNG and WebP instantly.',      'icon' => 'pdf-to-jpg',              'href' => '/convert-image'],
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
  <script src="/assets/js/image-size-increaser.js" defer></script>
  <script src="/assets/js/faq.js" defer></script>
  <script src="/assets/js/popular-tools.js" defer></script>
  <script src="/assets/js/main.js" defer></script>

</body>
</html>