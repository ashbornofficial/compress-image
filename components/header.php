<?php
/**
 * Component: Header
 * Sticky navigation — transparent at top, solid on scroll.
 * Depends on: assets/css/header.css, assets/js/header.js
 */
?>
<header class="site-header" id="site-header" data-header>
  <div class="container site-header__inner">

    <a href="/" class="site-header__logo" aria-label="<?php echo SITE_NAME; ?> — home">
      <img src="/assets/images/logo.svg"
           alt=""
           aria-hidden="true"
           class="site-header__logo-img">
      <span><?php echo SITE_NAME; ?></span>
    </a>

    <nav class="site-header__nav" aria-label="Primary">
      <ul>
        <li><a href="/#tools">Tools</a></li>
        <li><a href="/#about">About</a></li>
        <li><a href="/#why-us">Why Us</a></li>
        <li><a href="/#how-it-works">How It Works</a></li>
        <li><a href="/#faq">FAQ</a></li>
        <li><a href="/pages/blog.php">Blog</a></li>
      </ul>
    </nav>

    <div class="site-header__actions">


      <button class="site-header__toggle" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <div class="mobile-menu" id="mobile-menu" data-mobile-menu hidden>
    <nav aria-label="Mobile">
      <ul>
        <li><a href="/#tools" data-menu-link>Tools</a></li>
        <li><a href="/#about" data-menu-link>About</a></li>
        <li><a href="/#why-us" data-menu-link>Why Us</a></li>
        <li><a href="/#how-it-works" data-menu-link>How It Works</a></li>
        <li><a href="/#faq" data-menu-link>FAQ</a></li>
        <li><a href="/pages/blog.php" data-menu-link>Blog</a></li>
      </ul>
    </nav>

  </div>
</header>
