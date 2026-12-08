<?php
/**
 * Compress Image — <head> include
 * Meta tags, Open Graph, Twitter Card, canonical, and critical CSS loading.
 * Include this once per page, inside <head>...</head>.
 */
$page_title       = $page_title       ?? SITE_NAME . ' — Compress, Resize & Convert Images Free';
$page_description = $page_description ?? SITE_DESCRIPTION;
$canonical_url = SITE_URL . strtok($_SERVER['REQUEST_URI'], '?');
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
<link rel="canonical" href="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">

<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="author" content="CompressImage.in">
<meta name="referrer" content="strict-origin-when-cross-origin">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?php echo htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image" content="<?php echo SITE_URL; ?>/assets/images/og-cover.webp">

<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:type" content="image/webp">
<meta property="og:image:alt" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:locale" content="en_US">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:image" content="<?php echo SITE_URL; ?>/assets/images/og-cover.webp">
<meta name="twitter:image:alt" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>">

<meta name="theme-color" content="#0F766E">
<meta name="color-scheme" content="light">
<link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">

<!-- Global styles (order matters: tokens → reset → utilities → components) -->

<link rel="stylesheet" href="/assets/css/variables.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/variables.css'); ?>">

<link rel="stylesheet" href="/assets/css/reset.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/reset.css'); ?>">

<link rel="stylesheet" href="/assets/css/main.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/main.css'); ?>">

<link rel="stylesheet" href="/assets/css/header.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/header.css'); ?>">

<link rel="stylesheet" href="/assets/css/hero.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/hero.css'); ?>">

<link rel="stylesheet" href="/assets/css/tool-hero.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/tool-hero.css'); ?>">

<link rel="stylesheet" href="/assets/css/popular-tools.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/popular-tools.css'); ?>">

<link rel="stylesheet" href="/assets/css/about.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/about.css'); ?>">

<link rel="stylesheet" href="/assets/css/why-us.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/why-us.css'); ?>">

<link rel="stylesheet" href="/assets/css/how-it-works.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/how-it-works.css'); ?>">

<link rel="stylesheet" href="/assets/css/faq.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/faq.css'); ?>">

<link rel="stylesheet" href="/assets/css/latest-blog.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/latest-blog.css'); ?>">

<link rel="stylesheet" href="/assets/css/footer.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/footer.css'); ?>">

<link rel="stylesheet" href="/assets/css/static-page.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/css/static-page.css'); ?>">

<!-- Structured data: Organization + WebSite (safe to duplicate per page) -->
<?php require_once __DIR__ . '/schema.php'; ?>
