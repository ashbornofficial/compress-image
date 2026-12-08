<?php
/**
 * Component: Hero
 * The page's single most important section — headline, upload zone,
 * and trust signals. Depends on assets/css/hero.css, assets/js/hero.js
 */
?>
<section class="hero section-pad" id="hero-upload" aria-labelledby="hero-heading">
  <div class="container hero__inner">

    <div class="hero__copy">
      <p class="eyebrow">100% free · no signup needed</p>
      <h1 class="hero__heading" id="hero-heading">
        Compress Images Without Losing Quality
      </h1>
      <p class="hero__sub">
        Compress JPG, PNG, WebP and AVIF images online in seconds. Reduce image size while maintaining excellent quality. Fast, secure and completely free.
      </p>

      <ul class="hero__trust" aria-label="Trust signals">
        <li><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8.5 6 12l8-8" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> 100% Secure Processing</li>
        <li><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8.5 6 12l8-8" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> No Signup Required
</li>
        <li><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8.5 6 12l8-8" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Works on Any Device</li>
      </ul>
    </div>

    <div class="hero__upload-wrap">
      <div class="hero__dropzone" data-dropzone tabindex="0" role="button"
           aria-label="Upload an image — click to browse or drag and drop">

        <div class="hero__stack" aria-hidden="true" data-stack>
          <span class="hero__page hero__page--1"></span>
          <span class="hero__page hero__page--2"></span>
          <span class="hero__page hero__page--3"></span>
        </div>

        <svg class="hero__upload-icon" width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true">
          <path d="M18 24V10M18 10 12 16M18 10l6 6" stroke="#0F766E" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M8 26v3a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-3" stroke="#0F766E" stroke-width="2.4" stroke-linecap="round"/>
        </svg>

        <p class="hero__dropzone-title">Drop an image here, or click to browse</p>
        <p class="hero__dropzone-hint">Supports JPG, PNG, WebP and AVIF images.</p>

        <input type="file" id="hero-file-input" class="sr-only" data-file-input
               accept="image/*" aria-hidden="true" tabindex="-1">

        <span class="btn btn-primary hero__browse-btn">Choose File</span>
      </div>

      <p class="hero__dropzone-error" data-dropzone-error role="alert" hidden></p>

      <p class="hero__formats">
         <strong>• Fast & Secure </strong> Processing.
      </p>
    </div>

  </div>
</section>
