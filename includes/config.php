<?php
/**
 * Compress Image — Site configuration
 * Central place for site-wide values used across components/pages.
 * Keep this framework-agnostic (plain PHP arrays/constants) so it can
 * later be swapped for values pulled from a database or .env loader.
 */

define('SITE_NAME', 'Compress Image');
define('SITE_TAGLINE', 'Your image toolkit — fast, free, and private.');
define('SITE_URL', 'https://compressimage.in');
define('SITE_DESCRIPTION', 'Compress image online free — reduce JPG, PNG and WebP size in KB without losing quality. Free image compressor, no signup, no watermark.');

// Base path helper so components work regardless of nesting depth.
define('ASSET_PATH', '/assets');

/**
 * Image Size Increaser - server-side processing configuration.
 * All image processing for this tool happens in api/image-size-increaser.php.
 * These constants are intentionally centralised here (and never exposed to
 * the browser) so limits can be tuned in one place.
 */
define('ISI_TEMP_DIR', __DIR__ . '/../temp/');                 // scratch space for uploads, always cleaned up
define('ISI_MAX_UPLOAD_BYTES', 15 * 1024 * 1024);              // 15 MB - max original image accepted
define('ISI_MAX_TARGET_BYTES', 100000 * 1024);                 // ~97.6 MB - matches the tool's UI cap (100000 KB)
define('ISI_ALLOWED_MIME_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ISI_ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);
define('ISI_ALLOWED_OUTPUT_FORMATS', ['image/jpeg', 'image/webp']);
define('ISI_JPEG_QUALITY', 95);
define('ISI_WEBP_QUALITY', 95);

// Single shared session, used for CSRF token issuance/verification across
// all AJAX-backed tools (currently: Image Size Increaser).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Popular tools shown in the "Popular Tools" grid.
 * icon => filename inside assets/icons/ (without extension assumptions)
 * tag  => optional badge shown on the card (e.g. "Popular", "New")
 */
$popular_tools = [
    ['name' => 'Image Size Increaser', 'desc' => 'Increase an image to an exact target size.', 'icon' => 'image-size-increaser', 'href' => '/image-size-increaser', 'tag' => 'Popular'],
    ['name' => 'Resize Image',   'desc' => 'Change dimensions without losing quality.', 'icon' => 'organize', 'href' => '/resize-image', 'tag' => 'Popular'],
    ['name' => 'Resize Image to KB', 'desc' => 'Exact pixels and a maximum KB size, as JPG.', 'icon' => 'compress', 'href' => '/resize-image-to-kb', 'tag' => 'New'],
    ['name' => 'Crop Image',     'desc' => 'Trim an image down to exactly what you need.', 'icon' => 'split', 'href' => '/crop-image'],
    ['name' => 'Convert Image',  'desc' => 'Switch between JPG, PNG and WebP instantly.', 'icon' => 'pdf-to-jpg', 'href' => '/convert-image'],
    ['name' => 'Image to PDF',   'desc' => 'Turn one or more images into a single PDF.', 'icon' => 'jpg-to-pdf', 'href' => '/image-to-pdf'],
    ['name' => 'Rotate Image',   'desc' => 'Fix sideways or upside-down photos.', 'icon' => 'rotate', 'href' => '/rotate-image'],
    ['name' => 'Merge Images',   'desc' => 'Combine several photos into one image.', 'icon' => 'merge', 'href' => '/merge-images', 'tag' => 'New'],
    ['name' => 'More tools',     'desc' => 'See every tool Compress Image offers.', 'icon' => 'more', 'href' => '/all-tools'],
];

/**
 * FAQ entries — reused by the faq component and safe to reuse
 * for FAQPage schema markup.
 */
$faqs = [
    [
        'q' => 'How do I compress an image online for free?',
        'a' => 'Drop your photo into the upload box at the top of this page, and Compress Image will shrink it automatically. It\'s completely free, works in your browser, and needs no signup or software install.',
    ],
    [
        'q' => 'How do I compress an image to a specific size in KB?',
        'a' => 'After uploading, open the compress tool and enter your target size in KB (for example, 50KB or 100KB for forms and job applications). We adjust the compression level automatically to hit that size while keeping the image as sharp as possible.',
    ],
    [
        'q' => 'How can I reduce the size of a JPG file?',
        'a' => 'Upload your JPG and choose the compress tool — it removes unnecessary data from the file while keeping the picture looking sharp, so you can reduce JPG size by up to 90% in most cases.',
    ],
    [
        'q' => 'How do I reduce PNG file size without losing quality?',
        'a' => 'Our compressor optimizes PNG images using smart, lossless-friendly compression, so you can reduce PNG size significantly while keeping transparency and sharp edges intact — ideal for logos and graphics.',
    ],
    [
        'q' => 'Can I compress a WebP image?',
        'a' => 'Yes. Compress Image fully supports WebP, so you can compress WebP files the same way you compress JPG or PNG — just upload and download the smaller version in seconds.',
    ],
    [
        'q' => 'Is Compress Image really free to use?',
        'a' => 'Yes. Every core tool — compress, resize, crop and convert — is free with no watermark and no signup required for everyday use.',
    ],
    [
        'q' => 'Are my photos kept private?',
        'a' => 'Your images are processed to complete your task and then automatically removed from our servers within a short window. We never view or share your files.',
    ],
    [
        'q' => 'Do I need to install any software?',
        'a' => 'No installation needed. Compress Image runs entirely in your browser and works on desktop, tablet and mobile.',
    ],
    [
        'q' => 'What is the maximum file size I can upload?',
        'a' => 'Free users can upload images up to a generous limit that covers the vast majority of everyday photos. Larger limits are available on paid plans.',
    ],
    [
        'q' => 'Which file formats are supported?',
        'a' => 'Compress Image supports JPG, PNG, WebP and GIF for compressing, resizing and converting your images.',
    ],
];

/**
 * Latest blog posts — placeholder content, wire up to a real
 * data source or CMS later.
 */
$blog_posts = [
    [
        'title'    => 'How to compress a photo without losing quality',
        'excerpt'  => 'A quick walkthrough of shrinking image file size while keeping every detail sharp.',
        'date'     => 'July 2, 2026',
        'category' => 'Guides',
        'image'    => '/assets/images/blog-merge.webp',
        'href'     => '/pages/blog/compress-image-quality-guide.php',
    ],
    [
        'title'    => 'Compress Image: how much can you shrink a photo?',
        'excerpt'  => 'What actually happens when an image gets compressed, and how to pick the right target size.',
        'date'     => 'June 24, 2026',
        'category' => 'Tips',
        'image'    => '/assets/images/blog-compress.webp',
        'href'     => '/pages/blog/compress-image-tips.php',
    ],
    [
        'title'    => 'JPG vs PNG vs WebP: which format should you use?',
        'excerpt'  => 'The small format details that make or break an image conversion.',
        'date'     => 'June 15, 2026',
        'category' => 'Guides',
        'image'    => '/assets/images/blog-pdf-to-word.webp',
        'href'     => '/pages/blog/image-format-guide.php',
    ],
];
