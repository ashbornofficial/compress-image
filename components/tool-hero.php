<?php
/**
 * Component: Tool Page Hero
 * Shared upload UI for every individual tool page (compress, resize, crop...).
 * Expects these variables to be set by the including page:
 *   $tool_name        e.g. "Resize Image"
 *   $tool_description e.g. "Change the dimensions of a photo."
 *   $tool_accept      e.g. ".jpg,.jpeg,.png,.webp,.gif"
 *   $tool_multiple    bool — whether multiple files can be selected
 *   $tool_cta         e.g. "Resize Image" (button label)
 *
 * Reuses hero.css / hero.js for the dropzone — no duplicate styling.
 */
$tool_multiple = $tool_multiple ?? false;
$tool_cta      = $tool_cta ?? $tool_name;
?>
<section class="tool-hero section-pad" aria-labelledby="tool-hero-heading">
  <div class="container tool-hero__inner">

    <nav class="tool-hero__breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a>
      <span aria-hidden="true">/</span>
      <a href="/#tools">Tools</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page"><?php echo htmlspecialchars($tool_name); ?></span>
    </nav>

    <h1 class="tool-hero__heading" id="tool-hero-heading"><?php echo htmlspecialchars($tool_name); ?></h1>
    <p class="tool-hero__sub"><?php echo htmlspecialchars($tool_description); ?></p>

    <div class="hero__upload-wrap tool-hero__upload-wrap">
      <div class="hero__dropzone" data-dropzone tabindex="0" role="button"
           aria-label="Upload a file for <?php echo htmlspecialchars($tool_name); ?> — click to browse or drag and drop">

        <div class="hero__stack" aria-hidden="true" data-stack>
          <span class="hero__page hero__page--1"></span>
          <span class="hero__page hero__page--2"></span>
          <span class="hero__page hero__page--3"></span>
        </div>

        <svg class="hero__upload-icon" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true">
          <path d="M18 24V10M18 10 12 16M18 10l6 6" stroke="#0F766E" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M8 26v3a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-3" stroke="#0F766E" stroke-width="2.4" stroke-linecap="round"/>
        </svg>

        <p class="hero__dropzone-title">Drop a file here, or click to browse</p>
        <p class="hero__dropzone-hint">Supports <?php echo htmlspecialchars(str_replace(['.', ','], ['', ' · '], strtoupper($tool_accept))); ?></p>

        <input type="file" id="tool-file-input" class="sr-only" data-file-input
               accept="<?php echo htmlspecialchars($tool_accept); ?>"
               <?php echo $tool_multiple ? 'multiple' : ''; ?>
               aria-hidden="true" tabindex="-1">

        <span class="btn btn-primary hero__browse-btn"><?php echo htmlspecialchars($tool_cta); ?></span>
      </div>
      <p class="hero__dropzone-error" data-dropzone-error role="alert" hidden></p>
    </div>

  </div>
</section>
