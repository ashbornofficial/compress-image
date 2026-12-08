<?php
/**
 * Page: Compress Image
 * Has no upload UI of its own — it's reached only by uploading an image
 * from the homepage hero dropzone (components/hero.php), which hands the
 * file off via assets/js/file-transfer.js and redirects here. If someone
 * lands on this page directly with nothing handed off, an empty state
 * points them back to the homepage.
 */

require_once __DIR__ . '/../includes/config.php';

$page_title       = 'Compress Image Online Free — ' . SITE_NAME;
$page_description = 'Compress your image to an exact target size — fast, free and private. JPG and WebP supported.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php require __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet" href="/assets/css/compress-image.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

  <a href="#main-content" class="skip-link">Skip to main content</a>

  <?php require __DIR__ . '/../components/header.php'; ?>

  <main id="main-content">
    <div id="compress-image-app">

      <noscript>
        <div class="hero-icon"><i class="ti ti-alert-triangle" aria-hidden="true"></i></div>
        <h1>JavaScript required</h1>
        <p>Compress Image runs entirely in your browser, so please enable JavaScript to use this tool.</p>
      </noscript>

      <!-- Shown briefly while we check for a handed-off image -->
      <div id="ci-loading-state" style="display:none">
        <div class="hero-icon ci-spin"><i class="ti ti-loader-2" aria-hidden="true"></i></div>
        <h1>Loading your image…</h1>
        <p>Just a moment.</p>
      </div>

      <!-- Shown only if this page is opened with no image handed off -->
      <div id="ci-empty-state" style="display:none">
        <div class="hero-icon"><i class="ti ti-photo-off" aria-hidden="true"></i></div>
        <h1>No image selected</h1>
        <p>Head back to the homepage and upload a JPG or PNG from the upload box to start compressing it.</p>
        <a href="/#hero-upload" class="btn-select">Go upload an image</a>
      </div>

      <!-- Compress workspace — filled in as soon as the handed-off image loads -->
      <div id="ci-workspace" style="display:none">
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
                    <img id="orig-img" style="display:none">
                  </div>
                  <div class="preview-info">
                    <div class="preview-tag">Original</div>
                    <div class="preview-size original" id="orig-size">—</div>
                  </div>
                </div>
                <div class="preview-card">
                  <div class="preview-img-wrap">
                    <div class="preview-placeholder" id="comp-placeholder"><i class="ti ti-photo-check" aria-hidden="true"></i><span>Compressed</span></div>
                    <img id="comp-img" style="display:none">
                  </div>
                  <div class="preview-info">
                    <div class="preview-tag">Compressed</div>
                    <div class="preview-size compressed" id="comp-size">—</div>
                  </div>
                </div>
              </div>
              <div class="match-badge" id="match-badge"></div>
              <div class="stats-row" id="stats-row" style="display:none">
                <div class="stat-card"><div class="stat-val" style="color:#e8294f" id="st-orig">—</div><div class="stat-label">Original</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#28a745" id="st-comp">—</div><div class="stat-label">Compressed</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#f59e0b" id="st-red">—</div><div class="stat-label">Reduced</div></div>
                <div class="stat-card"><div class="stat-val" style="color:#8b5cf6" id="st-saved">—</div><div class="stat-label">Saved</div></div>
              </div>
            </div>
            <div class="error-msg" id="error-msg"></div>
          </div>

          <div class="sidebar">
            <div class="sidebar-top">
              <div class="sidebar-title">Compress Image</div>
              <div id="settings-slot-desktop"></div>

              <div class="info-box">
                <i class="ti ti-info-circle info-icon" aria-hidden="true"></i>
                <span class="info-text">Set your desired target file size and output format. The tool will compress your image as close as possible to the exact size.</span>
              </div>
              <div id="progress-area">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progress-bar"></div></div>
                <div class="progress-text" id="progress-text">Processing…</div>
              </div>
              <div id="success-area">
                <div class="success-icon"><i class="ti ti-check" aria-hidden="true"></i></div>
                <h3>Compression Done! 🎉</h3>
                <p id="success-desc" style="font-size:.85rem;color:#6c757d;margin-top:6px">Your image is ready.</p>
                <button class="btn-again" id="btn-again">Compress another image</button>
              </div>
            </div>
            <div class="sidebar-bottom">
              <button id="btn-compress" disabled>
                <span id="btn-label">Compress Image</span>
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
            <div class="setting-label">Target size</div>
            <div class="target-row">
              <input type="number" class="target-input" id="target-size" value="100" min="1" max="10000">
              <div class="unit-group">
                <button class="unit-btn active" data-unit="kb">KB</button>
                <button class="unit-btn" data-unit="mb">MB</button>
              </div>
            </div>
          </div>
          <div class="setting-card">
            <div class="setting-label">Output format</div>
            <div class="format-group">
              <button class="fmt-btn active" data-fmt="image/jpeg">JPEG</button>
              <button class="fmt-btn" data-fmt="image/webp">WebP</button>
            </div>
          </div>
        </div>
      </template>

    </div>
  </main>

  <?php require __DIR__ . '/../components/footer.php'; ?>

  <script src="/assets/js/header.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/header.js'); ?>" defer></script>

<script src="/assets/js/file-transfer.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/file-transfer.js'); ?>" defer></script>

<script src="/assets/js/compress-image.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/compress-image.js'); ?>" defer></script>

<script src="/assets/js/main.js?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/js/main.js'); ?>" defer></script>

</body>
</html>
