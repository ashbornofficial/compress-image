<?php
/**
 * Component: Upload Layout
 * ─────────────────────────────────────────────────────────────────────
 * Shared "select / drop an image" screen used by every image tool EXCEPT
 * Compress Image (which keeps its own homepage hero design in
 * components/hero.php). This is the same interface Crop Image and Image
 * Size Increaser already use — now centralised so every tool shares one
 * markup/CSS/JS instead of each page re-styling its own copy.
 *
 * Depends on:
 *   /assets/css/upload-layout.css
 *   /assets/js/upload-layout.js   (exposes window.UploadLayout.bindDropZone)
 *
 * How to use in a tool page:
 *   1. In <head>, after includes/head.php, add:
 *      <link rel="stylesheet" href="/assets/css/upload-layout.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/upload-layout.css'); ?>">
 *
 *   2. Before requiring this file, set the variables below as needed.
 *
 *   3. require this file where the drop screen should render:
 *      <?php require __DIR__ . '/../components/upload-layout.php'; ?>
 *
 *   4. Before your tool's own script tag, load the shared JS:
 *      <script src="/assets/js/upload-layout.js" defer></script>
 *
 * Variables the including page can set (all optional except $upload_tool_name):
 *   $upload_tool_name   string  e.g. "Crop Image"                       (required)
 *   $upload_heading     string  H1 text, defaults to $upload_tool_name
 *   $upload_desc_html   string  RAW HTML for the format-links line,
 *                                e.g. 'Crop <a href="javascript:void(0)">JPG</a>...'
 *   $upload_desc_sub    string  Plain text sub-line under the line above
 *   $upload_accept      string  <input accept="..."> value
 *                                default: "image/jpeg,image/png,image/webp"
 *   $upload_multiple    bool    allow selecting more than one file, default false
 *   $upload_cta         string  button label, default "Select image"
 *   $upload_hint        string  text under the button, default "or drop image here"
 *   $upload_noscript    string  message shown when JavaScript is disabled
 *
 * Renders #drop-page / #drop-zone / #file-input with the same IDs the
 * existing tool scripts already look for, so only the drag & drop wiring
 * itself needs to move over to UploadLayout.bindDropZone() — everything
 * else in a tool's own JS file (validation, preview, processing) stays
 * exactly as it was.
 */

$upload_heading   = $upload_heading   ?? $upload_tool_name;
$upload_desc_html = $upload_desc_html ?? '';
$upload_desc_sub  = $upload_desc_sub  ?? '';
$upload_accept    = $upload_accept    ?? 'image/jpeg,image/png,image/webp';
$upload_multiple  = $upload_multiple  ?? false;
$upload_cta       = $upload_cta       ?? 'Select image';
$upload_hint      = $upload_hint      ?? 'or drop image here';
$upload_noscript  = $upload_noscript  ?? ($upload_tool_name . ' runs entirely in your browser, so please enable JavaScript to use this tool.');
?>
<noscript>
  <div class="upload-layout__empty-state">
    <div class="hero-icon"><i class="ti ti-alert-triangle" aria-hidden="true"></i></div>
    <h1>JavaScript required</h1>
    <p><?php echo htmlspecialchars($upload_noscript); ?></p>
  </div>
</noscript>

<div id="drop-page" class="upload-layout">
  <nav class="upload-layout__breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a>
    <span aria-hidden="true">/</span>
    <a href="/#tools">Tools</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page"><?php echo htmlspecialchars($upload_tool_name); ?></span>
  </nav>

  <h1><?php echo htmlspecialchars($upload_heading); ?></h1>

  <?php if ($upload_desc_html !== ''): ?>
    <p class="drop-desc"><?php echo $upload_desc_html; ?></p>
  <?php endif; ?>
  <?php if ($upload_desc_sub !== ''): ?>
    <p class="drop-desc-sub"><?php echo htmlspecialchars($upload_desc_sub); ?></p>
  <?php endif; ?>

  <div class="drop-zone" id="drop-zone">
    <input type="file" id="file-input"
           accept="<?php echo htmlspecialchars($upload_accept); ?>"
           <?php echo $upload_multiple ? 'multiple' : ''; ?>>

    <div class="cta-row">
      <div class="btn-select"><?php echo htmlspecialchars($upload_cta); ?></div>
    </div>

    <p class="drop-hint"><?php echo htmlspecialchars($upload_hint); ?></p>
  </div>
</div>
